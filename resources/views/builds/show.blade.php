@extends('layouts.app')

@section('content')
@php
  $status = (string) ($evaluation['compatibility_status'] ?? $build->compatibility_status);
  $statusClass = 'bg-amber-500/10 border-amber-500/30 text-amber-300';
  if ($status === '100% Kompatibel') {
      $statusClass = 'bg-emerald-500/10 border-emerald-500/30 text-emerald-300';
  } elseif ($status === 'Tidak Kompatibel') {
      $statusClass = 'bg-rose-500/10 border-rose-500/30 text-rose-300';
  }
@endphp

<main class="flex-1 w-full max-w-5xl mx-auto px-4 sm:px-6 py-10">
  <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
    <div>
      <a href="{{ route('builds.index') }}" class="text-xs text-slate-400 hover:text-amber-400">&larr; Kembali ke Rakitan Tersimpan</a>
      <h1 class="text-3xl font-extrabold text-white mt-2">{{ $build->build_name }}</h1>
      <p class="text-sm text-slate-400 mt-1">
        Perakit: <strong class="text-slate-200">{{ $build->builder_name }}</strong> &bull;
        Kebutuhan: <strong class="text-orange-400">{{ $build->purpose }}</strong>
      </p>
    </div>

    <div class="flex flex-wrap gap-2">
      <a href="{{ route('builder.index', ['load_build' => $build->id]) }}#builder-section" class="btn btn-primary btn-sm">
        Muat di Konfigurator
      </a>
      <a href="{{ route('builds.edit', ['id' => $build->id]) }}" class="btn btn-secondary btn-sm">
        Edit Rakitan
      </a>
      <button type="button" onclick="window.print()" class="btn btn-secondary btn-sm">
        Cetak PDF
      </button>
    </div>
  </div>

  @if ($build->image_url)
    <div class="mb-6 bg-[#141721] border border-white/10 rounded-2xl p-4">
      <div class="text-xs font-bold uppercase tracking-wider text-amber-400 mb-2">Foto Rakitan (Laravel Storage)</div>
      <img src="{{ $build->image_url }}" alt="{{ $build->build_name }}" class="max-h-80 rounded-xl object-cover border border-white/10">
    </div>
  @endif

  <div class="grid grid-cols-1 sm:grid-cols-4 gap-4 mb-6">
    <div class="bg-[#141721] border border-white/10 rounded-xl p-4">
      <div class="text-xs text-slate-400">Estimasi Total Harga</div>
      <div class="text-xl font-extrabold text-amber-400 mt-1">
        Est. Rp {{ number_format((int) $build->total_price, 0, ',', '.') }}
      </div>
    </div>
    <div class="bg-[#141721] border border-white/10 rounded-xl p-4">
      <div class="text-xs text-slate-400">Total Beban Daya</div>
      <div class="text-xl font-extrabold text-white mt-1">{{ (int) $build->total_wattage }} Watt</div>
    </div>
    <div class="bg-[#141721] border border-white/10 rounded-xl p-4">
      <div class="text-xs text-slate-400">Rekomendasi PSU</div>
      <div class="text-xl font-extrabold text-amber-300 mt-1">Min {{ (int) $build->recommended_psu }} Watt</div>
    </div>
    <div class="bg-[#141721] border rounded-xl p-4 {{ $statusClass }}">
      <div class="text-xs opacity-80">Status Kompatibilitas</div>
      <div class="text-sm font-bold mt-1">{{ $status }}</div>
    </div>
  </div>

  @if (!empty($evaluation['errors']) || !empty($evaluation['warnings']))
    <div class="space-y-2 mb-6">
      @foreach ($evaluation['errors'] as $err)
        <div class="rounded-xl border border-rose-500/30 bg-rose-500/10 px-4 py-3 text-sm text-rose-300">
          <strong>Peringatan Kritis:</strong> {{ $err }}
        </div>
      @endforeach
      @foreach ($evaluation['warnings'] as $warn)
        <div class="rounded-xl border border-amber-500/30 bg-amber-500/10 px-4 py-3 text-sm text-amber-300">
          <strong>Catatan Daya:</strong> {{ $warn }}
        </div>
      @endforeach
    </div>
  @endif

  @if (!empty($build->notes))
    <div class="bg-[#141721] border border-white/10 rounded-xl p-4 mb-6 text-sm text-slate-300">
      <span class="text-xs font-bold uppercase tracking-wider text-slate-400 block mb-1">Catatan Perakit</span>
      {!! nl2br(e($build->notes)) !!}
    </div>
  @endif

  <div class="bg-[#141721] border border-white/10 rounded-2xl overflow-hidden">
    <table class="w-full text-left border-collapse text-sm">
      <thead>
        <tr class="border-b border-white/10 bg-black/30 text-xs uppercase tracking-wider text-slate-400">
          <th class="py-3.5 px-4">Kategori</th>
          <th class="py-3.5 px-4">Komponen Terpilih</th>
          <th class="py-3.5 px-4">Spesifikasi</th>
          <th class="py-3.5 px-4 text-right">Estimasi Harga</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-white/5">
        @foreach ($typeLabels as $cat => $label)
          @php $item = $items[$cat] ?? null; @endphp
          <tr>
            <td class="py-3.5 px-4 font-semibold text-slate-300">{{ $label }}</td>
            @if ($item)
              @php $price = $item['custom_price'] !== null ? (int) $item['custom_price'] : (int) $item['base_price']; @endphp
              <td class="py-3.5 px-4 text-white font-semibold">
                <div class="flex items-center gap-2.5">
                  @if (!empty($item['image_url']))
                    <img src="{{ $item['image_url'] }}" alt="{{ $item['name'] }}" class="w-8 h-8 rounded object-cover border border-white/15">
                  @endif
                  <span>{{ $item['name'] }}</span>
                </div>
              </td>
              <td class="py-3.5 px-4 text-xs text-slate-400">{{ $item['specs_summary'] }}</td>
              <td class="py-3.5 px-4 text-right font-semibold text-amber-400 whitespace-nowrap">
                Est. Rp {{ number_format($price, 0, ',', '.') }}
              </td>
            @else
              <td class="py-3.5 px-4 text-slate-500 italic" colspan="2">[Belum Dipilih]</td>
              <td class="py-3.5 px-4 text-right text-slate-500">-</td>
            @endif
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</main>
@endsection
