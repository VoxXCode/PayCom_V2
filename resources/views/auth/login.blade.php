@extends('layouts.app')

@section('content')
<main class="flex-1 w-full flex items-center justify-center px-4 sm:px-6 py-12 relative overflow-hidden">
  <div class="w-full max-w-md bg-[#141721] border border-white/15 rounded-2xl p-7 sm:p-8 shadow-2xl space-y-6">

    <!-- Header -->
    <div class="space-y-2">
      <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-orange-500/10 border border-orange-500/30 text-[11px] font-mono font-semibold uppercase tracking-widest text-amber-400">
        <span class="w-1.5 h-1.5 rounded-full bg-orange-500"></span>
        <span>Laravel Auth &bull; JWT Bearer</span>
      </div>
      <h1 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight">Masuk ke PayCom BLD</h1>
      <p class="text-sm text-slate-400 leading-relaxed">
        Masuk untuk mendapatkan token <strong class="text-slate-200">JWT (JSON Web Token)</strong>, mengakses API terproteksi, dan mengelola File Storage.
      </p>
    </div>

    <!-- Form Login -->
    <form method="POST" action="{{ route('login.attempt') }}" class="space-y-4">
      @csrf
      <div>
        <label for="login-email" class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Email *</label>
        <input type="email" id="login-email" name="email" value="{{ old('email') }}" required
               placeholder="admin@paycom.id"
               class="w-full px-3.5 py-2.5 rounded-lg bg-[#0c0e14] border border-white/15 text-sm text-white placeholder-slate-500 focus:border-orange-500 focus:outline-none">
        @error('email')
          <p class="text-xs text-rose-400 mt-1.5">{{ $message }}</p>
        @enderror
      </div>

      <div>
        <label for="login-password" class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Password *</label>
        <input type="password" id="login-password" name="password" required
               placeholder="••••••••"
               class="w-full px-3.5 py-2.5 rounded-lg bg-[#0c0e14] border border-white/15 text-sm text-white placeholder-slate-500 focus:border-orange-500 focus:outline-none">
        @error('password')
          <p class="text-xs text-rose-400 mt-1.5">{{ $message }}</p>
        @enderror
      </div>

      <button type="submit" class="btn btn-primary btn-block">
        Masuk &amp; Buat Token JWT
      </button>
    </form>

    <!-- Quick Demo Credentials -->
    <div class="pt-5 border-t border-white/10 space-y-3">
      <div class="flex items-center justify-between">
        <span class="text-[11px] font-mono font-bold uppercase tracking-wider text-amber-400">Akun Demo Cepat</span>
        <span class="text-[11px] text-slate-400">Pass: <code class="px-1.5 py-0.5 rounded bg-[#0c0e14] border border-white/10 font-mono text-amber-300">password123</code></span>
      </div>

      <div class="grid grid-cols-2 gap-3">
        <button type="button"
                onclick="document.getElementById('login-email').value='admin@paycom.id';document.getElementById('login-password').value='password123';"
                class="p-3 rounded-xl bg-[#0c0e14] border border-white/10 hover:border-orange-500/60 text-left transition-colors cursor-pointer">
          <div class="text-xs font-bold text-white">Admin Studio</div>
          <div class="text-[11px] text-slate-400 font-mono mt-0.5 truncate">admin@paycom.id</div>
        </button>
        <button type="button"
                onclick="document.getElementById('login-email').value='user@paycom.id';document.getElementById('login-password').value='password123';"
                class="p-3 rounded-xl bg-[#0c0e14] border border-white/10 hover:border-orange-500/60 text-left transition-colors cursor-pointer">
          <div class="text-xs font-bold text-white">Member Perakit</div>
          <div class="text-[11px] text-slate-400 font-mono mt-0.5 truncate">user@paycom.id</div>
        </button>
      </div>
    </div>

    <!-- Footer Link -->
    <div class="pt-2 text-center text-xs text-slate-400">
      Belum punya akun?
      <a href="{{ route('register') }}" class="text-amber-400 hover:text-amber-300 font-semibold underline-offset-4 hover:underline">
        Daftar Akun Baru
      </a>
    </div>

  </div>
</main>
@endsection
