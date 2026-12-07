<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\BuildController;
use App\Http\Controllers\ComponentController;
use App\Http\Controllers\Controller;
use App\Models\BuildItem;
use App\Models\Component;
use App\Models\PcBuild;
use App\Services\StorageService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Throwable;

class BuilderApiController extends Controller
{
    public function __construct(private readonly StorageService $storage)
    {
    }

    /**
     * Endpoint publik yang dipertahankan dari versi sebelumnya:
     * GET /api/components
     */
    public function components(): JsonResponse
    {
        try {
            $all = Component::query()
                ->orderByRaw('CASE type WHEN "cpu" THEN 1 WHEN "motherboard" THEN 2 WHEN "ram" THEN 3 WHEN "gpu" THEN 4 WHEN "storage" THEN 5 WHEN "psu" THEN 6 WHEN "case" THEN 7 ELSE 8 END')
                ->orderBy('base_price')
                ->orderBy('id')
                ->get();

            $grouped = [];
            foreach (Component::ALLOWED_TYPES as $type) {
                $grouped[$type] = [];
            }
            foreach ($all as $component) {
                $grouped[$component->type][] = $component->toBuilderPayload();
            }

            return response()->json([
                'status' => 'success',
                'data'   => $grouped,
            ]);
        } catch (Throwable $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Gagal memuat katalog komponen dari MySQL: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Endpoint publik yang dipertahankan dari versi sebelumnya:
     * GET /api/price-estimate
     */
    public function priceEstimate(Request $request): JsonResponse
    {
        return response()->json([
            'status'    => 'success',
            'query'     => trim((string) $request->query('query', '')),
            'timestamp' => date(DATE_ATOM),
            'note'      => 'API Penarikan Estimasi Harga Online Terintegrasi (Laravel 12)',
        ]);
    }

    /**
     * Endpoint terproteksi JWT: tambah komponen baru + optional file upload gambar.
     */
    public function storeComponent(Request $request, ComponentController $componentController): JsonResponse
    {
        $validator = $componentController->makeValidator($request);
        if ($validator->fails()) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Validasi komponen gagal.',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $clean = $componentController->extractCleanPayload($request);
        $clean['slug'] = Component::generateUniqueSlug($clean['type'], $clean['name']);
        $clean['is_custom'] = true;

        if ($request->hasFile('image')) {
            $clean['image_path'] = $this->storage->storeUploadedFile($request->file('image'), 'components');
        }

        $component = Component::create($clean);

        return response()->json([
            'status'  => 'success',
            'message' => 'Komponen berhasil dibuat melalui API JWT.',
            'data'    => $component->fresh(),
        ], 201);
    }

    /**
     * Endpoint terproteksi JWT: perbarui komponen + optional file upload gambar.
     */
    public function updateComponent(Request $request, int $id, ComponentController $componentController): JsonResponse
    {
        $component = Component::find($id);
        if (!$component) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Komponen tidak ditemukan.',
            ], 404);
        }

        $validator = $componentController->makeValidator($request);
        if ($validator->fails()) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Validasi perubahan komponen gagal.',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $clean = $componentController->extractCleanPayload($request);
        if ($request->hasFile('image')) {
            $this->storage->delete($component->image_path);
            $clean['image_path'] = $this->storage->storeUploadedFile($request->file('image'), 'components');
        }

        $component->update($clean);

        return response()->json([
            'status'  => 'success',
            'message' => 'Komponen berhasil diperbarui.',
            'data'    => $component->fresh(),
        ]);
    }

    /**
     * Endpoint terproteksi JWT: hapus komponen.
     */
    public function destroyComponent(int $id): JsonResponse
    {
        $component = Component::find($id);
        if (!$component) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Komponen tidak ditemukan.',
            ], 404);
        }

        if ($component->buildItems()->exists()) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Komponen tidak dapat dihapus karena sedang dipakai dalam rakitan tersimpan.',
            ], 409);
        }

        $this->storage->delete($component->image_path);
        $component->delete();

        return response()->json([
            'status'  => 'success',
            'message' => 'Komponen berhasil dihapus.',
        ]);
    }

    /**
     * Endpoint terproteksi JWT: daftar rakitan PC tersimpan.
     */
    public function builds(): JsonResponse
    {
        $builds = PcBuild::with('items.component')
            ->orderByDesc('updated_at')
            ->orderByDesc('id')
            ->get();

        return response()->json([
            'status' => 'success',
            'data'   => $builds,
        ]);
    }

    /**
     * Endpoint terproteksi JWT: simpan rakitan PC baru + optional foto upload.
     */
    public function storeBuild(Request $request, BuildController $buildController): JsonResponse
    {
        [$cleanBuild, $cleanItems, $validator] = $buildController->validateBuildPayload($request);
        if ($validator->fails()) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Validasi rakitan gagal.',
                'errors'  => $validator->errors(),
            ], 422);
        }

        if ($request->hasFile('image')) {
            $cleanBuild['image_path'] = $this->storage->storeUploadedFile($request->file('image'), 'builds');
        }
        $cleanBuild['user_id'] = $request->user()?->id;

        $build = DB::transaction(function () use ($cleanBuild, $cleanItems) {
            $created = PcBuild::create($cleanBuild);
            foreach ($cleanItems as $category => $item) {
                BuildItem::create([
                    'build_id'     => $created->id,
                    'component_id' => $item['component_id'],
                    'category'     => $category,
                    'custom_price' => $item['custom_price'],
                ]);
            }
            return $created->load('items.component');
        });

        return response()->json([
            'status'  => 'success',
            'message' => 'Rakitan berhasil disimpan melalui API JWT.',
            'data'    => $build,
        ], 201);
    }

    /**
     * Endpoint terproteksi JWT: hapus rakitan PC.
     */
    public function destroyBuild(int $id): JsonResponse
    {
        $build = PcBuild::find($id);
        if (!$build) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Rakitan tidak ditemukan.',
            ], 404);
        }

        $this->storage->delete($build->image_path);
        $build->delete();

        return response()->json([
            'status'  => 'success',
            'message' => 'Rakitan berhasil dihapus.',
        ]);
    }
}
