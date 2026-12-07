<?php

namespace App\Http\Controllers;

use App\Models\Component;
use App\Services\StorageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Throwable;

class ComponentController extends Controller
{
    public function __construct(private readonly StorageService $storage)
    {
    }

    public function index(Request $request): View
    {
        $selectedType = trim((string) $request->query('type', ''));
        $searchQuery = trim((string) $request->query('q', ''));
        $components = collect();
        $dbError = null;

        try {
            $query = Component::query();
            if ($selectedType !== '' && in_array($selectedType, Component::ALLOWED_TYPES, true)) {
                $query->where('type', $selectedType);
            }
            if ($searchQuery !== '') {
                $query->where(function ($q) use ($searchQuery) {
                    $like = '%' . $searchQuery . '%';
                    $q->where('name', 'like', $like)
                        ->orWhere('specs_summary', 'like', $like)
                        ->orWhere('socket', 'like', $like);
                });
            }

            $components = $query
                ->orderByRaw('CASE type WHEN "cpu" THEN 1 WHEN "motherboard" THEN 2 WHEN "ram" THEN 3 WHEN "gpu" THEN 4 WHEN "storage" THEN 5 WHEN "psu" THEN 6 WHEN "case" THEN 7 ELSE 8 END')
                ->orderBy('base_price')
                ->orderBy('id')
                ->get();
        } catch (Throwable $e) {
            $dbError = $e->getMessage();
        }

        return view('components.index', [
            'pageTitle'    => 'Katalog Komponen Hardware - PayCom BLD',
            'activeNav'    => 'components',
            'components'   => $components,
            'selectedType' => $selectedType,
            'searchQuery'  => $searchQuery,
            'typeLabels'   => Component::TYPE_LABELS,
            'dbError'      => $dbError,
        ]);
    }

    public function create(): View
    {
        return view('components.create', [
            'pageTitle'  => 'Tambah Komponen Baru - PayCom BLD',
            'activeNav'  => 'components',
            'typeLabels' => Component::TYPE_LABELS,
            'component'  => new Component(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validator = $this->makeValidator($request);
        if ($validator->fails()) {
            return redirect()
                ->route('components.create')
                ->withErrors($validator)
                ->withInput()
                ->with('flash', ['type' => 'error', 'message' => 'Validasi gagal. Mohon periksa kembali isian formulir komponen.']);
        }

        $clean = $this->extractCleanPayload($request);
        $clean['slug'] = Component::generateUniqueSlug($clean['type'], $clean['name']);
        $clean['is_custom'] = true;

        if ($request->hasFile('image')) {
            $clean['image_path'] = $this->storage->storeUploadedFile($request->file('image'), 'components');
        }

        Component::create($clean);

        return redirect()
            ->route('components.index')
            ->with('flash', ['type' => 'success', 'message' => 'Komponen "' . $clean['name'] . '" berhasil ditambahkan ke database.']);
    }

    public function edit(Request $request, ?int $id = null): View|RedirectResponse
    {
        $targetId = $id ?? (int) $request->query('id', 0);
        $component = $targetId > 0 ? Component::find($targetId) : null;

        if (!$component) {
            return redirect()
                ->route('components.index')
                ->with('flash', ['type' => 'error', 'message' => 'Komponen tidak ditemukan di database.']);
        }

        return view('components.edit', [
            'pageTitle'  => 'Edit Komponen - PayCom BLD',
            'activeNav'  => 'components',
            'component'  => $component,
            'typeLabels' => Component::TYPE_LABELS,
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $id = (int) $request->input('id', 0);
        $component = $id > 0 ? Component::find($id) : null;

        if (!$component) {
            return redirect()
                ->route('components.index')
                ->with('flash', ['type' => 'error', 'message' => 'Komponen yang ingin diubah tidak ditemukan.']);
        }

        $validator = $this->makeValidator($request);
        if ($validator->fails()) {
            return redirect()
                ->route('components.edit', ['id' => $id])
                ->withErrors($validator)
                ->withInput()
                ->with('flash', ['type' => 'error', 'message' => 'Validasi gagal. Periksa kembali kolom yang bertanda merah.']);
        }

        $clean = $this->extractCleanPayload($request);

        if ($request->boolean('remove_image')) {
            $this->storage->delete($component->image_path);
            $clean['image_path'] = null;
        }

        if ($request->hasFile('image')) {
            $this->storage->delete($component->image_path);
            $clean['image_path'] = $this->storage->storeUploadedFile($request->file('image'), 'components');
        }

        $component->update($clean);

        return redirect()
            ->route('components.index')
            ->with('flash', ['type' => 'success', 'message' => 'Data komponen "' . $clean['name'] . '" berhasil diperbarui.']);
    }

    public function destroy(Request $request): RedirectResponse
    {
        $id = (int) $request->input('id', 0);
        $component = $id > 0 ? Component::find($id) : null;

        if (!$component) {
            return redirect()
                ->route('components.index')
                ->with('flash', ['type' => 'error', 'message' => 'Komponen tidak ditemukan.']);
        }

        if ($component->buildItems()->exists()) {
            return redirect()
                ->route('components.index')
                ->with('flash', [
                    'type'    => 'error',
                    'message' => 'Komponen "' . $component->name . '" tidak dapat dihapus karena sedang digunakan pada rakitan tersimpan.',
                ]);
        }

        $this->storage->delete($component->image_path);
        $name = $component->name;
        $component->delete();

        return redirect()
            ->route('components.index')
            ->with('flash', ['type' => 'success', 'message' => 'Komponen "' . $name . '" berhasil dihapus.']);
    }

    public function makeValidator(Request $request)
    {
        $type = trim((string) $request->input('type', ''));

        $rules = [
            'type'                   => ['required', Rule::in(Component::ALLOWED_TYPES)],
            'name'                   => ['required', 'string', 'min:3', 'max:150'],
            'base_price'             => ['required', 'integer', 'min:0', 'max:500000000'],
            'tdp'                    => ['nullable', 'integer', 'min:0', 'max:1000'],
            'specs_summary'          => ['required', 'string', 'max:255'],
            'image'                  => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'socket'                 => in_array($type, ['cpu', 'motherboard'], true)
                ? ['required', 'regex:/^[A-Za-z0-9\-]{2,30}$/']
                : ['nullable', 'string', 'max:30'],
            'ram_type'               => in_array($type, ['motherboard', 'ram'], true)
                ? ['required', Rule::in(['DDR4', 'DDR5'])]
                : ['nullable'],
            'form_factor'            => $type === 'motherboard'
                ? ['required', Rule::in(['ATX', 'mATX', 'ITX'])]
                : ['nullable'],
            'capacity_gb'            => ['nullable', 'integer', 'min:1', 'max:512'],
            'speed_mhz'              => ['nullable', 'integer', 'min:800', 'max:12000'],
            'wattage'                => $type === 'psu'
                ? ['required', 'integer', 'min:200', 'max:2500']
                : ['nullable', 'integer', 'min:0', 'max:2500'],
            'supported_form_factors' => $type === 'case'
                ? ['required', 'string', 'max:100']
                : ['nullable', 'string', 'max:100'],
        ];

        $validator = Validator::make($request->all(), $rules, [
            'type.required'                   => 'Kategori komponen wajib dipilih.',
            'type.in'                         => 'Kategori komponen tidak valid.',
            'name.required'                   => 'Nama komponen wajib diisi.',
            'name.min'                        => 'Nama komponen minimal 3 karakter.',
            'base_price.required'             => 'Estimasi harga wajib diisi.',
            'base_price.integer'              => 'Estimasi harga harus berupa angka bulat positif.',
            'socket.required'                 => 'Socket wajib diisi untuk CPU & Motherboard (contoh: LGA1700, AM4, AM5).',
            'ram_type.required'               => 'Tipe RAM wajib dipilih (DDR4 atau DDR5).',
            'form_factor.required'            => 'Form factor motherboard wajib dipilih (ATX, mATX, atau ITX).',
            'wattage.required'                => 'Kapasitas PSU wajib diisi (200 - 2500 Watt).',
            'wattage.min'                     => 'Kapasitas PSU minimal 200 Watt.',
            'supported_form_factors.required' => 'Dukungan form factor casing wajib diisi (contoh: ATX,mATX,ITX).',
            'specs_summary.required'          => 'Ringkasan spesifikasi wajib diisi.',
            'image.mimes'                     => 'Gambar komponen harus berformat JPG, PNG, atau WEBP.',
            'image.max'                       => 'Ukuran gambar komponen maksimal 2 MB.',
        ]);

        $validator->after(function ($v) use ($request, $type) {
            if ($type === 'case') {
                $parts = array_values(array_filter(array_map('trim', explode(',', (string) $request->input('supported_form_factors', '')))));
                if (empty($parts) || !empty(array_diff($parts, ['ATX', 'mATX', 'ITX']))) {
                    $v->errors()->add('supported_form_factors', 'Gunakan daftar form factor valid dipisahkan koma: ATX, mATX, ITX.');
                }
            }
        });

        return $validator;
    }

    /**
     * @return array<string, mixed>
     */
    public function extractCleanPayload(Request $request): array
    {
        $type = trim((string) $request->input('type', ''));
        $supportedFf = null;
        if ($type === 'case') {
            $parts = array_values(array_filter(array_map('trim', explode(',', (string) $request->input('supported_form_factors', '')))));
            $supportedFf = implode(',', array_unique($parts));
        }

        return [
            'type'                   => $type,
            'name'                   => trim((string) $request->input('name', '')),
            'base_price'             => (int) $request->input('base_price', 0),
            'socket'                 => in_array($type, ['cpu', 'motherboard'], true)
                ? strtoupper(trim((string) $request->input('socket', '')))
                : null,
            'tdp'                    => (int) ($request->input('tdp') ?? 0),
            'has_igpu'               => $type === 'cpu' && $request->boolean('has_igpu'),
            'form_factor'            => $type === 'motherboard' ? trim((string) $request->input('form_factor', '')) : null,
            'ram_type'               => in_array($type, ['motherboard', 'ram'], true)
                ? strtoupper(trim((string) $request->input('ram_type', '')))
                : null,
            'capacity_gb'            => ($type === 'ram' && $request->filled('capacity_gb')) ? (int) $request->input('capacity_gb') : null,
            'speed_mhz'              => ($type === 'ram' && $request->filled('speed_mhz')) ? (int) $request->input('speed_mhz') : null,
            'wattage'                => ($type === 'psu' && $request->filled('wattage')) ? (int) $request->input('wattage') : null,
            'supported_form_factors' => $supportedFf,
            'specs_summary'          => trim((string) $request->input('specs_summary', '')),
        ];
    }
}
