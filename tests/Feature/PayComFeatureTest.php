<?php

namespace Tests\Feature;

use App\Models\Component;
use App\Models\PcBuild;
use App\Models\User;
use App\Services\CompatibilityService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PayComFeatureTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_public_web_pages_render_without_error(): void
    {
        $this->get('/')->assertOk()->assertSee('PayCom Configurator');
        $this->get('/components')->assertOk()->assertSee('Katalog Komponen Hardware');
        $this->get('/components/create')->assertOk()->assertSee('Tambah Komponen Hardware Baru');
        $this->get('/builds')->assertOk()->assertSee('Rakitan PC Tersimpan');
        $this->get('/builds/create')->assertOk()->assertSee('Buat & Simpan Rakitan PC Baru');
        $this->get('/login')->assertOk()->assertSee('Masuk ke PayCom BLD');
        $this->get('/register')->assertOk()->assertSee('Daftar Akun Baru');
        $this->get('/rute-tidak-ada')->assertNotFound()->assertSee('Halaman Tidak Ditemukan');
    }

    public function test_retained_public_api_endpoints_work(): void
    {
        $this->getJson('/api/components')
            ->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonStructure([
                'status',
                'data' => ['cpu', 'motherboard', 'ram', 'gpu', 'storage', 'psu', 'case'],
            ]);

        $this->getJson('/api/price-estimate?query=RTX4060')
            ->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('query', 'RTX4060');
    }

    public function test_jwt_authentication_flow_register_login_me_and_rejection(): void
    {
        // Tanpa token harus ditolak 401
        $this->getJson('/api/auth/me')->assertStatus(401);

        // Token palsu harus ditolak 401
        $this->withHeader('Authorization', 'Bearer token.palsu.invalid')
            ->getJson('/api/auth/me')
            ->assertStatus(401);

        // Register via API mengembalikan JWT access_token
        $regRes = $this->postJson('/api/auth/register', [
            'name'     => 'Tester JWT',
            'email'    => 'tester.jwt@paycom.id',
            'password' => 'secret123',
        ]);
        $regRes->assertCreated()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('token_type', 'Bearer')
            ->assertJsonStructure(['access_token', 'user' => ['id', 'email', 'role']]);

        // Login via API mengembalikan JWT access_token
        $loginRes = $this->postJson('/api/auth/login', [
            'email'    => 'admin@paycom.id',
            'password' => 'password123',
        ]);
        $loginRes->assertOk()->assertJsonPath('status', 'success');
        $token = $loginRes->json('access_token');
        $this->assertNotEmpty($token);

        // Akses endpoint terproteksi dengan Bearer JWT valid
        $this->withHeader('Authorization', 'Bearer ' . $token)
            ->getJson('/api/auth/me')
            ->assertOk()
            ->assertJsonPath('user.email', 'admin@paycom.id');
    }

    private function fakePng(string $name = 'test.png'): UploadedFile
    {
        // Valid 1x1 transparent PNG binary so MIME validation passes without ext-gd
        $png = base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg=='
        );

        return UploadedFile::fake()->createWithContent($name, $png);
    }

    public function test_jwt_protected_file_upload_and_storage_api(): void
    {
        Storage::fake('public');

        // Upload tanpa JWT ditolak 401
        $this->postJson('/api/upload', [
            'file' => $this->fakePng('test.png'),
        ])->assertStatus(401);

        $token = $this->postJson('/api/auth/login', [
            'email'    => 'admin@paycom.id',
            'password' => 'password123',
        ])->json('access_token');

        // Upload dengan JWT berhasil & tersimpan di Storage::disk('public')
        $uploadRes = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->post('/api/upload', [
                'folder' => 'components',
                'file'   => $this->fakePng('gpu-sample.png'),
            ], ['Accept' => 'application/json']);

        $uploadRes->assertCreated()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.folder', 'components');

        $storedPath = $uploadRes->json('data.path');
        Storage::disk('public')->assertExists($storedPath);

        // List storage
        $this->withHeader('Authorization', 'Bearer ' . $token)
            ->getJson('/api/storage?folder=components')
            ->assertOk()
            ->assertJsonFragment(['path' => $storedPath]);

        // Delete storage
        $this->withHeader('Authorization', 'Bearer ' . $token)
            ->deleteJson('/api/storage', ['path' => $storedPath])
            ->assertOk();

        Storage::disk('public')->assertMissing($storedPath);
    }

    public function test_web_component_crud_with_file_upload_and_storage_cleanup(): void
    {
        Storage::fake('public');

        $response = $this->post('/components/store', [
            'type'          => 'gpu',
            'name'          => 'NVIDIA RTX 4060 Ti 8GB Test',
            'base_price'    => '6500000',
            'tdp'           => '160',
            'specs_summary' => '8GB GDDR6, TDP 160W, DLSS 3',
            'image'         => $this->fakePng('rtx4060ti.png'),
        ]);

        $response->assertRedirect(route('components.index'));

        $comp = Component::where('name', 'NVIDIA RTX 4060 Ti 8GB Test')->firstOrFail();
        $this->assertNotNull($comp->image_path);
        Storage::disk('public')->assertExists($comp->image_path);

        $oldPath = $comp->image_path;

        // Hapus komponen harus ikut menghapus file dari Storage
        $this->post('/components/delete', ['id' => $comp->id])
            ->assertRedirect(route('components.index'));

        $this->assertDatabaseMissing('components', ['id' => $comp->id]);
        Storage::disk('public')->assertMissing($oldPath);
    }

    public function test_web_build_store_with_upload_and_compatibility_calculation(): void
    {
        Storage::fake('public');

        $cpu = Component::where('slug', 'cpu-intel-i3-12100f')->firstOrFail();
        $mobo = Component::where('slug', 'mobo-asrock-h610m-hdv')->firstOrFail();
        $ram = Component::where('slug', 'ram-team-elite-plus-16gb-ddr4')->firstOrFail();
        $gpu = Component::where('slug', 'gpu-amd-rx-6600-8gb')->firstOrFail();
        $storage = Component::where('slug', 'storage-kioxia-exceria-g2-500gb')->firstOrFail();
        $psu = Component::where('slug', 'psu-fsp-hv-pro-550w')->firstOrFail();
        $case = Component::where('slug', 'case-paradox-gaming-trinity-matx')->firstOrFail();

        $res = $this->post('/builds/store', [
            'build_name'   => 'Rakitan Laravel Upload Test',
            'builder_name' => 'Himam_179',
            'purpose'      => 'Gaming',
            'notes'        => 'Uji simpan build dengan foto',
            'image'        => $this->fakePng('pc-rig.png'),
            'components'   => [
                'cpu'         => (string) $cpu->id,
                'motherboard' => (string) $mobo->id,
                'ram'         => (string) $ram->id,
                'gpu'         => (string) $gpu->id,
                'storage'     => (string) $storage->id,
                'psu'         => (string) $psu->id,
                'case'        => (string) $case->id,
            ],
        ]);

        $build = PcBuild::where('build_name', 'Rakitan Laravel Upload Test')->firstOrFail();
        $res->assertRedirect(route('builds.show', ['id' => $build->id]));
        $this->assertSame(7750000, $build->total_price);
        $this->assertSame(240, $build->total_wattage);
        $this->assertSame('100% Kompatibel', $build->compatibility_status);
        Storage::disk('public')->assertExists($build->image_path);
    }

    public function test_compatibility_service_detects_mismatches(): void
    {
        $eval = CompatibilityService::evaluate([
            'cpu'         => ['id' => 1, 'socket' => 'LGA1700', 'tdp' => 58, 'has_igpu' => 0, 'base_price' => 1350000],
            'motherboard' => ['id' => 13, 'socket' => 'AM4', 'ram_type' => 'DDR4', 'form_factor' => 'ATX', 'base_price' => 850000],
            'case'        => ['id' => 40, 'supported_form_factors' => 'ITX', 'base_price' => 990000],
        ]);

        $this->assertSame('Tidak Kompatibel', $eval['compatibility_status']);
        $this->assertCount(3, $eval['errors']);
    }
}
