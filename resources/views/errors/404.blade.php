@extends('layouts.app')

@section('content')
<main class="flex-1 w-full max-w-4xl mx-auto px-4 py-20 text-center">
  <div class="bg-[#141721] border border-white/10 rounded-2xl p-10">
    <div class="inline-flex items-center justify-center px-3 py-1 rounded-full bg-rose-500/10 border border-rose-500/30 text-rose-400 text-xs font-mono mb-4">
      HTTP 404 &bull; NOT FOUND
    </div>
    <h1 class="text-3xl font-extrabold text-white mb-3">Halaman Tidak Ditemukan</h1>
    <p class="text-slate-400 text-sm mb-6">
      Halaman yang Anda minta tidak terdaftar pada router Laravel PayCom BLD.
    </p>
    <div class="flex flex-wrap justify-center gap-3">
      <a href="{{ route('builder.index') }}" class="btn btn-primary">Kembali ke Konfigurator</a>
      <a href="{{ route('components.index') }}" class="btn btn-secondary">Katalog Komponen</a>
      <a href="{{ route('builds.index') }}" class="btn btn-secondary">Rakitan Tersimpan</a>
    </div>
  </div>
</main>
@endsection
