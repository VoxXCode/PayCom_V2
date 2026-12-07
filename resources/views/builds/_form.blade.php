@php
  $isEdit = !empty($build->id);
  $val = fn (string $key, mixed $default = '') => old($key, $build->{$key} ?? $default);
  $oldComponents = old('components', []);
@endphp

<form method="POST" action="{{ $formAction }}" enctype="multipart/form-data"
      class="bg-[#141721] border border-white/10 rounded-2xl p-6 space-y-6">
  @csrf
  @if ($isEdit)
    <input type="hidden" name="id" value="{{ $build->id }}">
  @endif

  <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
    <div>
      <label for="form-build-name" class="block text-xs font-semibold text-slate-300 mb-1.5">Nama Rakitan *</label>
      <input type="text" id="form-build-name" name="build_name"
             value="{{ $val('build_name') }}"
             placeholder="Contoh: PC Gaming 1440p Ultra"
             class="w-full px-3.5 py-2.5 rounded-lg bg-[#0c0e14] border border-white/15 text-sm text-white focus:border-orange-500 focus:outline-none">
      @error('build_name')
        <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
      @enderror
    </div>

    <div>
      <label for="form-builder-name" class="block text-xs font-semibold text-slate-300 mb-1.5">Nama Perakit *</label>
      <input type="text" id="form-builder-name" name="builder_name"
             value="{{ $val('builder_name') }}"
             placeholder="Contoh: Devano_211"
             class="w-full px-3.5 py-2.5 rounded-lg bg-[#0c0e14] border border-white/15 text-sm text-white focus:border-orange-500 focus:outline-none">
      @error('builder_name')
        <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
      @enderror
    </div>

    <div>
      <label for="form-purpose" class="block text-xs font-semibold text-slate-300 mb-1.5">Tujuan Penggunaan *</label>
      <select id="form-purpose" name="purpose"
              class="w-full px-3.5 py-2.5 rounded-lg bg-[#0c0e14] border border-white/15 text-sm text-white focus:border-orange-500 focus:outline-none">
        @foreach ($purposes as $p)
          <option value="{{ $p }}" {{ $val('purpose', 'Gaming') === $p ? 'selected' : '' }}>
            {{ $p }}
          </option>
        @endforeach
      </select>
      @error('purpose')
        <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
      @enderror
    </div>
  </div>

  <div>
    <label for="form-notes" class="block text-xs font-semibold text-slate-300 mb-1.5">Catatan Rakitan (Opsional)</label>
    <textarea id="form-notes" name="notes" rows="2"
              placeholder="Catatan spesifikasi, target resolusi, atau catatan untuk teknisi toko..."
              class="w-full px-3.5 py-2.5 rounded-lg bg-[#0c0e14] border border-white/15 text-sm text-white focus:border-orange-500 focus:outline-none">{{ $val('notes') }}</textarea>
    @error('notes')
      <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
    @enderror
  </div>

  <!-- File Upload Foto Rakitan (Laravel File Storage) -->
  <div class="p-4 rounded-xl bg-[#0c0e14] border border-white/10 space-y-3">
    <label for="build-image" class="block text-xs font-semibold text-amber-400 uppercase tracking-wider">
      Foto Hasil Rakitan / Referensi (File Upload &bull; Storage `builds/`, Max 2MB)
    </label>
    <input type="file" id="build-image" name="image" accept=".jpg,.jpeg,.png,.webp"
           class="w-full text-xs text-slate-300 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-orange-500 file:text-white file:text-xs file:font-semibold hover:file:bg-orange-600 cursor-pointer">
    @error('image')
      <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
    @enderror

    @if ($isEdit && $build->image_url)
      <div class="flex items-center gap-4 pt-2">
        <img src="{{ $build->image_url }}" alt="{{ $build->build_name }}"
             class="w-20 h-16 rounded-lg object-cover border border-white/15">
        <div class="space-y-1">
          <div class="text-xs font-mono text-slate-400">{{ $build->image_path }}</div>
          <label class="inline-flex items-center gap-2 text-xs text-rose-300">
            <input type="checkbox" name="remove_image" value="1" class="accent-rose-500">
            <span>Hapus foto rakitan dari storage</span>
          </label>
        </div>
      </div>
    @endif
  </div>

  <div class="pt-2 border-t border-white/10">
    <h2 class="text-sm font-bold uppercase tracking-wider text-amber-400 mb-3">Pilih Komponen dari Katalog MySQL</h2>
    @error('components')
      <p class="text-xs text-rose-400 mb-3">{{ $message }}</p>
    @enderror

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
      @foreach ($typeLabels as $cat => $label)
        @php
          $options = $groupedComponents[$cat] ?? [];
          $selectedId = $oldComponents[$cat] ?? ($existingItems[$cat]['component_id'] ?? '');
        @endphp
        <div>
          <label for="select-comp-{{ $cat }}" class="block text-xs font-semibold text-slate-300 mb-1.5">
            {{ $label }}
          </label>
          <select id="select-comp-{{ $cat }}" name="components[{{ $cat }}]"
                  class="w-full px-3.5 py-2.5 rounded-lg bg-[#0c0e14] border border-white/15 text-sm text-white focus:border-orange-500 focus:outline-none">
            <option value="">-- Tidak Dipilih --</option>
            @foreach ($options as $opt)
              @php $dbId = (string) $opt['db_id']; @endphp
              <option value="{{ $dbId }}" {{ (string) $selectedId === $dbId || (string) $selectedId === (string) $opt['id'] ? 'selected' : '' }}>
                {{ $opt['name'] }} (Est. Rp {{ number_format((int) $opt['base_price'], 0, ',', '.') }})
              </option>
            @endforeach
          </select>
          @error('components_' . $cat)
            <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
          @enderror
        </div>
      @endforeach
    </div>
  </div>

  <div class="flex items-center gap-3 pt-2">
    <button type="submit" class="btn btn-primary">
      {{ $isEdit ? 'Simpan Perubahan Rakitan' : 'Simpan Rakitan Baru' }}
    </button>
    <a href="{{ route('builds.index') }}" class="btn btn-secondary">Batal</a>
  </div>
</form>
