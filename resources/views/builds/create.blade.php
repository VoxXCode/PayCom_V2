@extends('layouts.app')

@section('content')
<main class="flex-1 w-full max-w-5xl mx-auto px-4 sm:px-6 py-10">
  <div class="mb-6">
    <a href="{{ route('builds.index') }}" class="text-xs text-slate-400 hover:text-amber-400">&larr; Kembali ke Rakitan Tersimpan</a>
    <h1 class="text-2xl font-extrabold text-white mt-2">Buat &amp; Simpan Rakitan PC Baru</h1>
    <p class="text-sm text-slate-400 mt-1">
      Laravel memvalidasi seluruh input, mengunggah foto rakitan ke File Storage, dan menghitung kompatibilitas di server.
    </p>
  </div>

  @if (!empty($dbError))
    <div class="rounded-xl border border-rose-500/30 bg-rose-500/10 p-4 text-sm text-rose-300 mb-6">
      <strong>Database belum terhubung:</strong> {{ $dbError }}
    </div>
  @endif

  @include('builds._form', ['formAction' => route('builds.store')])
</main>
@endsection
