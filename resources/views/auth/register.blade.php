@extends('layouts.app')

@section('content')
<main class="flex-1 w-full flex items-center justify-center px-4 sm:px-6 py-12">
  <div class="w-full max-w-lg bg-[#141721] border border-white/15 rounded-2xl p-7 sm:p-8 shadow-2xl space-y-6">

    <!-- Header -->
    <div class="space-y-2">
      <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-orange-500/10 border border-orange-500/30 text-[11px] font-mono font-semibold uppercase tracking-widest text-amber-400">
        <span class="w-1.5 h-1.5 rounded-full bg-orange-500"></span>
        <span>Registrasi &bull; JWT + File Upload</span>
      </div>
      <h1 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight">Daftar Akun Baru</h1>
      <p class="text-sm text-slate-400 leading-relaxed">
        Akun baru langsung memperoleh token JWT dan dapat mengunggah foto profil ke Laravel <code class="font-mono text-amber-300 text-xs">Storage::disk('public')</code>.
      </p>
    </div>

    <form method="POST" action="{{ route('register.store') }}" enctype="multipart/form-data" class="space-y-4">
      @csrf
      <div>
        <label for="reg-name" class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Nama Lengkap *</label>
        <input type="text" id="reg-name" name="name" value="{{ old('name') }}" required
               placeholder="Contoh: Himam Perakit"
               class="w-full px-3.5 py-2.5 rounded-lg bg-[#0c0e14] border border-white/15 text-sm text-white placeholder-slate-500 focus:border-orange-500 focus:outline-none">
        @error('name')
          <p class="text-xs text-rose-400 mt-1.5">{{ $message }}</p>
        @enderror
      </div>

      <div>
        <label for="reg-email" class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Email *</label>
        <input type="email" id="reg-email" name="email" value="{{ old('email') }}" required
               placeholder="nama@email.com"
               class="w-full px-3.5 py-2.5 rounded-lg bg-[#0c0e14] border border-white/15 text-sm text-white placeholder-slate-500 focus:border-orange-500 focus:outline-none">
        @error('email')
          <p class="text-xs text-rose-400 mt-1.5">{{ $message }}</p>
        @enderror
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label for="reg-pass" class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Password *</label>
          <input type="password" id="reg-pass" name="password" required minlength="6"
                 placeholder="Minimal 6 karakter"
                 class="w-full px-3.5 py-2.5 rounded-lg bg-[#0c0e14] border border-white/15 text-sm text-white placeholder-slate-500 focus:border-orange-500 focus:outline-none">
          @error('password')
            <p class="text-xs text-rose-400 mt-1.5">{{ $message }}</p>
          @enderror
        </div>
        <div>
          <label for="reg-pass-conf" class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Ulangi Password *</label>
          <input type="password" id="reg-pass-conf" name="password_confirmation" required minlength="6"
                 placeholder="Ketik ulang password"
                 class="w-full px-3.5 py-2.5 rounded-lg bg-[#0c0e14] border border-white/15 text-sm text-white placeholder-slate-500 focus:border-orange-500 focus:outline-none">
        </div>
      </div>

      <div class="p-4 rounded-xl bg-[#0c0e14] border border-white/10 space-y-2">
        <label for="reg-avatar" class="block text-xs font-semibold uppercase tracking-wider text-amber-400">
          Foto Profil / Avatar (Opsional, JPG/PNG/WEBP, Max 2MB)
        </label>
        <input type="file" id="reg-avatar" name="avatar" accept=".jpg,.jpeg,.png,.webp"
               class="w-full text-xs text-slate-300 file:mr-3 file:py-2 file:px-3.5 file:rounded-lg file:border-0 file:bg-orange-500 file:text-white file:text-xs file:font-semibold hover:file:bg-orange-600 cursor-pointer">
        @error('avatar')
          <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
        @enderror
      </div>

      <button type="submit" class="btn btn-primary btn-block">
        Daftar &amp; Aktifkan Token JWT
      </button>
    </form>

    <div class="pt-2 text-center text-xs text-slate-400">
      Sudah punya akun?
      <a href="{{ route('login') }}" class="text-amber-400 hover:text-amber-300 font-semibold underline-offset-4 hover:underline">
        Masuk di sini
      </a>
    </div>

  </div>
</main>
@endsection
