@extends('layouts.app')

@section('content')
<main class="flex-1 w-full max-w-5xl mx-auto px-4 sm:px-6 py-10">
  <div class="mb-6">
    <a href="{{ route('builds.show', ['id' => $build->id]) }}" class="text-xs text-slate-400 hover:text-amber-400">&larr; Kembali ke Detail Rakitan</a>
    <h1 class="text-2xl font-extrabold text-white mt-2">Edit Rakitan PC</h1>
    <p class="text-sm text-slate-400 mt-1">
      Ubah metadata, foto rakitan, atau komposisi komponen untuk rakitan <strong class="text-white">{{ $build->build_name }}</strong>.
    </p>
  </div>

  @include('builds._form', ['formAction' => route('builds.update')])
</main>
@endsection
