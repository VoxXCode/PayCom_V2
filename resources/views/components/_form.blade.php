@php
  $isEdit = !empty($component->id);
  $val = fn (string $key, mixed $default = '') => old($key, $component->{$key} ?? $default);
@endphp

<form method="POST" action="{{ $formAction }}" enctype="multipart/form-data"
      class="bg-[#141721] border border-white/10 rounded-2xl p-6 space-y-5">
  @csrf
  @if ($isEdit)
    <input type="hidden" name="id" value="{{ $component->id }}">
  @endif

  <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
    <div>
      <label for="comp-type" class="block text-xs font-semibold text-slate-300 mb-1.5">Kategori Komponen *</label>
      <select id="comp-type" name="type"
              class="w-full px-3.5 py-2.5 rounded-lg bg-[#0c0e14] border border-white/15 text-sm text-white focus:border-orange-500 focus:outline-none">
        <option value="">-- Pilih Kategori --</option>
        @foreach ($typeLabels as $k => $label)
          <option value="{{ $k }}" {{ $val('type') === $k ? 'selected' : '' }}>
            {{ $label }}
          </option>
        @endforeach
      </select>
      @error('type')
        <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
      @enderror
    </div>

    <div>
      <label for="comp-price" class="block text-xs font-semibold text-slate-300 mb-1.5">Estimasi Harga (Rp) *</label>
      <input type="number" id="comp-price" name="base_price" min="0" step="1000"
             value="{{ $val('base_price', '0') }}"
             placeholder="Contoh: 1950000"
             class="w-full px-3.5 py-2.5 rounded-lg bg-[#0c0e14] border border-white/15 text-sm text-white focus:border-orange-500 focus:outline-none">
      @error('base_price')
        <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
      @enderror
    </div>
  </div>

  <div>
    <label for="comp-name" class="block text-xs font-semibold text-slate-300 mb-1.5">Nama Komponen / Merek *</label>
    <input type="text" id="comp-name" name="name"
           value="{{ $val('name') }}"
           placeholder="Contoh: Intel Core i5-12400F Box"
           class="w-full px-3.5 py-2.5 rounded-lg bg-[#0c0e14] border border-white/15 text-sm text-white focus:border-orange-500 focus:outline-none">
    @error('name')
      <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
    @enderror
  </div>

  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
    <div>
      <label for="comp-socket" class="block text-xs font-semibold text-slate-300 mb-1.5">Socket (CPU / Mobo)</label>
      <input type="text" id="comp-socket" name="socket"
             value="{{ $val('socket') }}"
             placeholder="LGA1700 / AM4 / AM5"
             class="w-full px-3.5 py-2.5 rounded-lg bg-[#0c0e14] border border-white/15 text-sm text-white focus:border-orange-500 focus:outline-none">
      @error('socket')
        <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
      @enderror
    </div>

    <div>
      <label for="comp-ram-type" class="block text-xs font-semibold text-slate-300 mb-1.5">Tipe RAM (Mobo / RAM)</label>
      <select id="comp-ram-type" name="ram_type"
              class="w-full px-3.5 py-2.5 rounded-lg bg-[#0c0e14] border border-white/15 text-sm text-white focus:border-orange-500 focus:outline-none">
        <option value="">-- Tidak Perlu --</option>
        <option value="DDR4" {{ $val('ram_type') === 'DDR4' ? 'selected' : '' }}>DDR4</option>
        <option value="DDR5" {{ $val('ram_type') === 'DDR5' ? 'selected' : '' }}>DDR5</option>
      </select>
      @error('ram_type')
        <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
      @enderror
    </div>

    <div>
      <label for="comp-form-factor" class="block text-xs font-semibold text-slate-300 mb-1.5">Form Factor (Mobo)</label>
      <select id="comp-form-factor" name="form_factor"
              class="w-full px-3.5 py-2.5 rounded-lg bg-[#0c0e14] border border-white/15 text-sm text-white focus:border-orange-500 focus:outline-none">
        <option value="">-- Tidak Perlu --</option>
        <option value="ATX" {{ $val('form_factor') === 'ATX' ? 'selected' : '' }}>ATX</option>
        <option value="mATX" {{ $val('form_factor') === 'mATX' ? 'selected' : '' }}>mATX</option>
        <option value="ITX" {{ $val('form_factor') === 'ITX' ? 'selected' : '' }}>ITX</option>
      </select>
      @error('form_factor')
        <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
      @enderror
    </div>

    <div>
      <label for="comp-tdp" class="block text-xs font-semibold text-slate-300 mb-1.5">TDP (Watt)</label>
      <input type="number" id="comp-tdp" name="tdp" min="0" max="1000"
             value="{{ $val('tdp', '0') }}"
             class="w-full px-3.5 py-2.5 rounded-lg bg-[#0c0e14] border border-white/15 text-sm text-white focus:border-orange-500 focus:outline-none">
      @error('tdp')
        <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
      @enderror
    </div>
  </div>

  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 items-start">
    <div>
      <label for="comp-wattage" class="block text-xs font-semibold text-slate-300 mb-1.5">Kapasitas PSU (Watt)</label>
      <input type="number" id="comp-wattage" name="wattage" min="0" max="2500"
             value="{{ $val('wattage') }}"
             placeholder="Contoh: 650"
             class="w-full px-3.5 py-2.5 rounded-lg bg-[#0c0e14] border border-white/15 text-sm text-white focus:border-orange-500 focus:outline-none">
      @error('wattage')
        <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
      @enderror
    </div>

    <div>
      <label for="comp-cap-gb" class="block text-xs font-semibold text-slate-300 mb-1.5">Kapasitas RAM (GB)</label>
      <input type="number" id="comp-cap-gb" name="capacity_gb" min="1" max="512"
             value="{{ $val('capacity_gb') }}"
             placeholder="Contoh: 16"
             class="w-full px-3.5 py-2.5 rounded-lg bg-[#0c0e14] border border-white/15 text-sm text-white focus:border-orange-500 focus:outline-none">
      @error('capacity_gb')
        <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
      @enderror
    </div>

    <div>
      <label for="comp-speed-mhz" class="block text-xs font-semibold text-slate-300 mb-1.5">Speed RAM (MHz)</label>
      <input type="number" id="comp-speed-mhz" name="speed_mhz" min="800" max="12000"
             value="{{ $val('speed_mhz') }}"
             placeholder="Contoh: 3200"
             class="w-full px-3.5 py-2.5 rounded-lg bg-[#0c0e14] border border-white/15 text-sm text-white focus:border-orange-500 focus:outline-none">
      @error('speed_mhz')
        <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
      @enderror
    </div>

    <div>
      <label for="comp-supported-ff" class="block text-xs font-semibold text-slate-300 mb-1.5">Support Casing (Koma)</label>
      <input type="text" id="comp-supported-ff" name="supported_form_factors"
             value="{{ $val('supported_form_factors') }}"
             placeholder="ATX,mATX,ITX"
             class="w-full px-3.5 py-2.5 rounded-lg bg-[#0c0e14] border border-white/15 text-sm text-white focus:border-orange-500 focus:outline-none">
      @error('supported_form_factors')
        <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
      @enderror
    </div>
  </div>

  <div class="flex items-center gap-2.5">
    <input type="checkbox" id="comp-has-igpu" name="has_igpu" value="1"
           {{ $val('has_igpu') ? 'checked' : '' }}
           class="w-4 h-4 accent-orange-500 rounded">
    <label for="comp-has-igpu" class="text-sm text-slate-300">
      Prosesor ini memiliki grafis internal (iGPU) bawaan
    </label>
  </div>

  <div>
    <label for="comp-specs" class="block text-xs font-semibold text-slate-300 mb-1.5">Ringkasan Spesifikasi *</label>
    <textarea id="comp-specs" name="specs_summary" rows="2"
              placeholder="Contoh: 6 Core / 12 Thread, 2.5 GHz - 4.4 GHz, TDP 65W, No iGPU"
              class="w-full px-3.5 py-2.5 rounded-lg bg-[#0c0e14] border border-white/15 text-sm text-white focus:border-orange-500 focus:outline-none">{{ $val('specs_summary') }}</textarea>
    @error('specs_summary')
      <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
    @enderror
  </div>

  <!-- File Upload Gambar Komponen (Laravel File Storage) -->
  <div class="p-4 rounded-xl bg-[#0c0e14] border border-white/10 space-y-3">
    <label for="comp-image" class="block text-xs font-semibold text-amber-400 uppercase tracking-wider">
      Foto Komponen (File Upload &bull; Storage `components/`, Max 2MB)
    </label>
    <input type="file" id="comp-image" name="image" accept=".jpg,.jpeg,.png,.webp"
           class="w-full text-xs text-slate-300 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-orange-500 file:text-white file:text-xs file:font-semibold hover:file:bg-orange-600 cursor-pointer">
    @error('image')
      <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
    @enderror

    @if ($isEdit && $component->image_url)
      <div class="flex items-center gap-4 pt-2">
        <img src="{{ $component->image_url }}" alt="{{ $component->name }}"
             class="w-16 h-16 rounded-lg object-cover border border-white/15">
        <div class="space-y-1">
          <div class="text-xs font-mono text-slate-400">{{ $component->image_path }}</div>
          <label class="inline-flex items-center gap-2 text-xs text-rose-300">
            <input type="checkbox" name="remove_image" value="1" class="accent-rose-500">
            <span>Hapus gambar ini dari storage</span>
          </label>
        </div>
      </div>
    @endif
  </div>

  <div class="flex items-center gap-3 pt-2">
    <button type="submit" class="btn btn-primary">
      {{ $isEdit ? 'Simpan Perubahan Komponen' : 'Tambahkan Komponen ke Database' }}
    </button>
    <a href="{{ route('components.index') }}" class="btn btn-secondary">Batal</a>
  </div>
</form>
