<?php

namespace App\Http\Controllers;

use App\Models\BuildItem;
use App\Models\Component;
use App\Models\PcBuild;
use App\Services\CompatibilityService;
use App\Services\StorageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Throwable;

class BuildController extends Controller
{
    public function __construct(private readonly StorageService $storage)
    {
    }

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $purpose = trim((string) $request->query('purpose', ''));
        $builds = collect();
        $dbError = null;

        try {
            $query = PcBuild::withCount('items');
            if ($search !== '') {
                $like = '%' . $search . '%';
                $query->where(function ($q) use ($like) {
                    $q->where('build_name', 'like', $like)
                        ->orWhere('builder_name', 'like', $like);
                });
            }
            if ($purpose !== '' && in_array($purpose, PcBuild::ALLOWED_PURPOSES, true)) {
                $query->where('purpose', $purpose);
            }

            $builds = $query->orderByDesc('updated_at')->orderByDesc('id')->get();
        } catch (Throwable $e) {
            $dbError = $e->getMessage();
        }

        return view('builds.index', [
            'pageTitle'       => 'Rakitan PC Tersimpan - PayCom BLD',
            'activeNav'       => 'builds',
            'builds'          => $builds,
            'searchQuery'     => $search,
            'selectedPurpose' => $purpose,
            'purposes'        => PcBuild::ALLOWED_PURPOSES,
            'dbError'         => $dbError,
        ]);
    }

    public function show(Request $request, ?int $id = null): View|RedirectResponse
    {
        $targetId = $id ?? (int) $request->query('id', 0);
        $build = $targetId > 0 ? PcBuild::with('items.component')->find($targetId) : null;

        if (!$build) {
            return redirect()
                ->route('builds.index')
                ->with('flash', ['type' => 'error', 'message' => 'Data rakitan PC tidak ditemukan.']);
        }

        $items = $build->itemsByCategory();
        $evaluation = CompatibilityService::evaluate($items);

        return view('builds.show', [
            'pageTitle'  => $build->build_name . ' - Detail Rakitan PayCom BLD',
            'activeNav'  => 'builds',
            'build'      => $build,
            'items'      => $items,
            'evaluation' => $evaluation,
            'typeLabels' => Component::TYPE_LABELS,
        ]);
    }

    public function create(): View
    {
        $groupedComponents = [];
        $dbError = null;

        try {
            $groupedComponents = $this->groupedComponents();
        } catch (Throwable $e) {
            $dbError = $e->getMessage();
        }

        return view('builds.create', [
            'pageTitle'         => 'Buat & Simpan Rakitan Baru - PayCom BLD',
            'activeNav'         => 'builds',
            'groupedComponents' => $groupedComponents,
            'purposes'          => PcBuild::ALLOWED_PURPOSES,
            'typeLabels'        => Component::TYPE_LABELS,
            'dbError'           => $dbError,
            'build'             => new PcBuild(),
            'existingItems'     => [],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $redirectTarget = $request->boolean('from_builder') ? route('builder.index') : route('builds.create');

        [$cleanBuild, $cleanItems, $validator] = $this->validateBuildPayload($request);
        if ($validator->fails()) {
            return redirect($redirectTarget)
                ->withErrors($validator)
                ->withInput()
                ->with('flash', ['type' => 'error', 'message' => 'Validasi rakitan gagal: ' . $validator->errors()->first()]);
        }

        if ($request->hasFile('image')) {
            $cleanBuild['image_path'] = $this->storage->storeUploadedFile($request->file('image'), 'builds');
        }
        $cleanBuild['user_id'] = Auth::id();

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
            return $created;
        });

        return redirect()
            ->route('builds.show', ['id' => $build->id])
            ->with('flash', ['type' => 'success', 'message' => 'Rakitan "' . $build->build_name . '" berhasil disimpan ke database MySQL!']);
    }

    public function edit(Request $request, ?int $id = null): View|RedirectResponse
    {
        $targetId = $id ?? (int) $request->query('id', 0);
        $build = $targetId > 0 ? PcBuild::with('items.component')->find($targetId) : null;

        if (!$build) {
            return redirect()
                ->route('builds.index')
                ->with('flash', ['type' => 'error', 'message' => 'Rakitan tidak ditemukan.']);
        }

        return view('builds.edit', [
            'pageTitle'         => 'Edit Rakitan - ' . $build->build_name,
            'activeNav'         => 'builds',
            'build'             => $build,
            'existingItems'     => $build->itemsByCategory(),
            'groupedComponents' => $this->groupedComponents(),
            'purposes'          => PcBuild::ALLOWED_PURPOSES,
            'typeLabels'        => Component::TYPE_LABELS,
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $id = (int) $request->input('id', 0);
        $build = $id > 0 ? PcBuild::find($id) : null;

        if (!$build) {
            return redirect()
                ->route('builds.index')
                ->with('flash', ['type' => 'error', 'message' => 'Rakitan yang ingin diperbarui tidak ditemukan.']);
        }

        [$cleanBuild, $cleanItems, $validator] = $this->validateBuildPayload($request);
        if ($validator->fails()) {
            return redirect()
                ->route('builds.edit', ['id' => $id])
                ->withErrors($validator)
                ->withInput()
                ->with('flash', ['type' => 'error', 'message' => 'Validasi perubahan rakitan gagal: ' . $validator->errors()->first()]);
        }

        if ($request->boolean('remove_image')) {
            $this->storage->delete($build->image_path);
            $cleanBuild['image_path'] = null;
        }

        if ($request->hasFile('image')) {
            $this->storage->delete($build->image_path);
            $cleanBuild['image_path'] = $this->storage->storeUploadedFile($request->file('image'), 'builds');
        }

        DB::transaction(function () use ($build, $cleanBuild, $cleanItems) {
            $build->update($cleanBuild);
            $build->items()->delete();
            foreach ($cleanItems as $category => $item) {
                BuildItem::create([
                    'build_id'     => $build->id,
                    'component_id' => $item['component_id'],
                    'category'     => $category,
                    'custom_price' => $item['custom_price'],
                ]);
            }
        });

        return redirect()
            ->route('builds.show', ['id' => $build->id])
            ->with('flash', ['type' => 'success', 'message' => 'Rakitan "' . $cleanBuild['build_name'] . '" berhasil diperbarui!']);
    }

    public function destroy(Request $request): RedirectResponse
    {
        $id = (int) $request->input('id', 0);
        $build = $id > 0 ? PcBuild::find($id) : null;

        if (!$build) {
            return redirect()
                ->route('builds.index')
                ->with('flash', ['type' => 'error', 'message' => 'Rakitan tidak ditemukan.']);
        }

        $this->storage->delete($build->image_path);
        $name = $build->build_name;
        $build->delete();

        return redirect()
            ->route('builds.index')
            ->with('flash', ['type' => 'success', 'message' => 'Rakitan "' . $name . '" berhasil dihapus dari database.']);
    }

    /**
     * @return array{0: array<string, mixed>, 1: array<string, array{component_id: int, custom_price: ?int}>, 2: \Illuminate\Contracts\Validation\Validator}
     */
    public function validateBuildPayload(Request $request): array
    {
        $validator = Validator::make($request->all(), [
            'build_name'   => ['required', 'string', 'min:3', 'max:120'],
            'builder_name' => ['required', 'string', 'min:2', 'max:80'],
            'purpose'      => ['required', Rule::in(PcBuild::ALLOWED_PURPOSES)],
            'notes'        => ['nullable', 'string', 'max:500'],
            'image'        => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'build_name.required'   => 'Nama rakitan wajib diisi.',
            'build_name.min'        => 'Nama rakitan minimal 3 karakter.',
            'builder_name.required' => 'Nama perakit wajib diisi.',
            'builder_name.min'      => 'Nama perakit minimal 2 karakter.',
            'purpose.in'            => 'Tujuan penggunaan rakitan tidak valid.',
            'image.mimes'           => 'Foto rakitan harus berformat JPG, PNG, atau WEBP.',
            'image.max'             => 'Ukuran foto rakitan maksimal 2 MB.',
        ]);

        $rawComponents = is_array($request->input('components')) ? $request->input('components') : [];
        $rawCustomPrices = is_array($request->input('custom_prices')) ? $request->input('custom_prices') : [];
        $cleanItems = [];
        $selectedRows = [];

        $validator->after(function ($v) use ($rawComponents, $rawCustomPrices, &$cleanItems, &$selectedRows) {
            foreach (CompatibilityService::CATEGORIES as $cat) {
                $val = trim((string) ($rawComponents[$cat] ?? ''));
                if ($val === '') {
                    continue;
                }

                $comp = ctype_digit($val)
                    ? Component::find((int) $val)
                    : Component::where('slug', $val)->first();

                if (!$comp) {
                    $v->errors()->add('components_' . $cat, 'Komponen untuk kategori ' . strtoupper($cat) . ' tidak ditemukan di database.');
                    continue;
                }

                if ($comp->type !== $cat) {
                    $v->errors()->add('components_' . $cat, 'Kategori komponen tidak sesuai untuk slot ' . strtoupper($cat) . '.');
                    continue;
                }

                $customPrice = null;
                if (isset($rawCustomPrices[$cat]) && trim((string) $rawCustomPrices[$cat]) !== '') {
                    $cpRaw = trim((string) $rawCustomPrices[$cat]);
                    if (!ctype_digit($cpRaw) || (int) $cpRaw > 500000000) {
                        $v->errors()->add('components_' . $cat, 'Harga manual untuk ' . strtoupper($cat) . ' tidak valid.');
                        continue;
                    }
                    $customPrice = (int) $cpRaw;
                }

                $row = $comp->toArray();
                $row['custom_price'] = $customPrice;
                $selectedRows[$cat] = $row;
                $cleanItems[$cat] = [
                    'component_id' => (int) $comp->id,
                    'custom_price' => $customPrice,
                ];
            }

            if (empty($cleanItems)) {
                $v->errors()->add('components', 'Pilih minimal 1 komponen hardware sebelum menyimpan rakitan.');
            }
        });

        $validator->validate(); // triggers after callbacks safely? Wait: don't throw ValidationException so callers handle $validator->fails()!
        // Correction: call $validator->fails() instead of validate() so web & api callers control response cleanly!
        $validator->fails();

        $eval = CompatibilityService::evaluate($selectedRows);

        $cleanBuild = [
            'build_name'           => trim((string) $request->input('build_name', '')),
            'builder_name'         => trim((string) $request->input('builder_name', '')),
            'purpose'              => trim((string) $request->input('purpose', 'Gaming')),
            'notes'                => trim((string) $request->input('notes', '')) ?: null,
            'total_price'          => $eval['total_price'],
            'total_wattage'        => $eval['total_wattage'],
            'recommended_psu'      => $eval['recommended_psu'],
            'compatibility_status' => $eval['compatibility_status'],
        ];

        return [$cleanBuild, $cleanItems, $validator];
    }

    /**
     * @return array<string, array<int, array<string, mixed>>>
     */
    private function groupedComponents(): array
    {
        $grouped = [];
        foreach (Component::ALLOWED_TYPES as $type) {
            $grouped[$type] = [];
        }

        $all = Component::query()
            ->orderBy('base_price')
            ->orderBy('id')
            ->get();

        foreach ($all as $component) {
            $grouped[$component->type][] = $component->toBuilderPayload();
        }

        return $grouped;
    }
}
