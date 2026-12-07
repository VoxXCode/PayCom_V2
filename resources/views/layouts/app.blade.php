@php
  $active = $activeNav ?? 'builder';
  $flash = session('flash');
@endphp
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>{{ $pageTitle ?? 'PayCom BLD - Custom PC Builder' }}</title>
  <meta name="description"
    content="Platform perakit PC modern berbasis Laravel 12 & MySQL dengan autentikasi JWT, File Upload & Storage, serta validasi kompatibilitas hardware.">

  <!-- Google Fonts: Plus Jakarta Sans & JetBrains Mono -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
    rel="stylesheet">

  <!-- Tailwind CSS v4 Browser Runtime -->
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
  <style type="text/tailwindcss">
    @theme {
      --color-brand-bg: #0c0c0e;
      --color-brand-surface: #141417;
      --color-brand-hover: #222228;
      --color-brand-primary: #7c3aed;
      --color-brand-primary-hover: #6d28d9;
      --color-brand-purple: #7c3aed;
      --color-brand-purple-hover: #6d28d9;
      --color-brand-blue: #3b82f6;
      --color-brand-success: #10b981;
      --color-brand-danger: #ef4444;
      --color-brand-warning: #f59e0b;
      --color-brand-muted: #a1a1aa;
    }
  </style>

  <!-- Stylesheets -->
  <link rel="stylesheet" href="{{ asset('src/main.css') }}">
  <link rel="stylesheet" href="{{ asset('css/styles.css') }}?v=9">
  <link rel="stylesheet" href="{{ asset('css/print.css') }}">
</head>

<body
  class="bg-[#0b0c10] text-slate-100 min-h-screen flex flex-col font-sans antialiased selection:bg-orange-600 selection:text-white">

  <!-- 1. Announcement Status Bar -->
  <aside class="nzxt-announcement-bar">
    <div class="announcement-inner">
      <span class="pulse-dot"></span>
      <span>LARAVEL 12 + MYSQL &bull; AUTENTIKASI JWT &bull; FILE UPLOAD &amp; STORAGE &bull; GARANSI KOMPATIBILITAS 100%</span>
    </div>
  </aside>

  <!-- 2. Header & Navigation Bar -->
  <header class="app-header">
    <div class="header-container">

      <!-- Brand Logo & Studio Mark -->
      <a href="{{ route('builder.index') }}" class="brand-area group" aria-label="PayCom BLD Beranda">
        <div class="brand-badge-box">NZ</div>
        <div class="brand-text-wrap">
          <div class="brand-title-row">
            <span class="brand-title">PAYCOM</span>
            <span class="brand-pill">BLD</span>
          </div>
          <span class="brand-subtitle">LARAVEL RIG STUDIO</span>
        </div>
      </a>

      <!-- Navigation Links -->
      <nav aria-label="Navigasi Utama">
        <ul class="nav-links flex items-center gap-1.5 flex-wrap">
          <li>
            <a href="{{ route('builder.index') }}"
               class="px-3.5 py-2 rounded-lg text-xs font-semibold tracking-wide transition-colors {{ $active === 'builder' ? 'bg-orange-500/15 text-amber-300 border border-orange-500/35' : 'text-slate-300 hover:text-white hover:bg-white/5' }}">
              Konfigurator
            </a>
          </li>
          <li>
            <a href="{{ route('components.index') }}"
               class="px-3.5 py-2 rounded-lg text-xs font-semibold tracking-wide transition-colors {{ $active === 'components' ? 'bg-orange-500/15 text-amber-300 border border-orange-500/35' : 'text-slate-300 hover:text-white hover:bg-white/5' }}">
              Katalog Komponen
            </a>
          </li>
          <li>
            <a href="{{ route('builds.index') }}"
               class="px-3.5 py-2 rounded-lg text-xs font-semibold tracking-wide transition-colors {{ $active === 'builds' ? 'bg-orange-500/15 text-amber-300 border border-orange-500/35' : 'text-slate-300 hover:text-white hover:bg-white/5' }}">
              Rakitan Tersimpan
            </a>
          </li>
          @auth
            <li>
              <a href="{{ route('profile') }}"
                 class="px-3.5 py-2 rounded-lg text-xs font-semibold tracking-wide transition-colors inline-flex items-center gap-1.5 {{ $active === 'auth' ? 'bg-emerald-500/15 text-emerald-300 border border-emerald-500/35' : 'text-emerald-300 hover:bg-emerald-500/10 border border-transparent' }}">
                @if (Auth::user()->avatar_url)
                  <img src="{{ Auth::user()->avatar_url }}" alt="Avatar" class="w-4 h-4 rounded-full object-cover border border-emerald-400/50">
                @endif
                <span>JWT &amp; Storage</span>
              </a>
            </li>
          @else
            <li>
              <a href="{{ route('login') }}"
                 class="px-3.5 py-2 rounded-lg text-xs font-semibold tracking-wide transition-colors {{ $active === 'auth' ? 'bg-orange-500/15 text-amber-300 border border-orange-500/35' : 'text-slate-300 hover:text-white hover:bg-white/5' }}">
                Masuk / JWT
              </a>
            </li>
          @endauth
        </ul>
      </nav>

      <!-- Header Tools & Power Gauge -->
      <div class="header-tools">
        @if ($active === 'builder')
          <div class="top-wattage-card" id="top-wattage-display" aria-live="polite">
            <svg class="ui-icon text-purple-400" width="16" height="16" viewBox="0 0 24 24" fill="none"
              stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon>
            </svg>
            <span class="wattage-val font-bold text-purple-400">0W</span>
            <span class="wattage-rec text-zinc-400 text-xs">(Pilih CPU/GPU)</span>
          </div>

          <button type="button" class="btn btn-secondary btn-sm" id="btn-toggle-api-status"
            title="Uji penanganan kegagalan API Harga sesuai PRD">
            Simulasi: API Normal
          </button>

          <a href="#builder-section" class="btn-header-cta">
            Mulai Rakit
          </a>
        @else
          <a href="{{ route('builds.create') }}" class="btn btn-secondary btn-sm">
            + Rakitan Baru
          </a>
          <a href="{{ route('builder.index') }}#builder-section" class="btn-header-cta">
            Buka Konfigurator
          </a>
        @endif
      </div>
    </div>
  </header>

  @if (!empty($flash))
    <div class="max-w-7xl mx-auto w-full px-4 sm:px-6 mt-5">
      <div role="alert"
           class="rounded-xl px-4 py-3 border text-sm flex items-center justify-between gap-3 {{ ($flash['type'] ?? '') === 'success' ? 'bg-emerald-500/10 border-emerald-500/30 text-emerald-300' : 'bg-rose-500/10 border-rose-500/30 text-rose-300' }}">
        <span>{{ $flash['message'] ?? '' }}</span>
        <button type="button" onclick="this.parentElement.parentElement.remove()" class="text-xs opacity-75 hover:opacity-100 px-2 py-1">Tutup</button>
      </div>
    </div>
  @endif

  @yield('content')

  <!-- Toast Notification untuk Umpan Balik Tindakan Pengguna -->
  <div id="app-toast" class="toast-notice hidden" role="status" aria-live="polite"></div>

  <!-- 8. Footer -->
  <footer class="app-footer">
    <div class="footer-container">
      <div class="footer-grid">
        <div>
          <div class="text-white font-bold uppercase tracking-wider mb-3">PayCom BLD</div>
          <p class="leading-relaxed text-slate-400 text-xs">
            Platform perakit PC cerdas berbasis Laravel 12 &amp; MySQL dengan Autentikasi JWT, File Upload, File Storage, dan validasi kompatibilitas otomatis.
          </p>
        </div>
        <div>
          <div class="text-white font-bold uppercase tracking-wider mb-3">Tim Pengembang</div>
          <ul class="space-y-2 text-slate-400 text-xs">
            <li><a href="{{ route('builder.index') }}#player-series" class="hover:text-purple-400 transition-colors">Dicky_208</a></li>
            <li><a href="{{ route('builder.index') }}#player-series" class="hover:text-purple-400 transition-colors">Devano_211</a></li>
            <li><a href="{{ route('builder.index') }}#player-series" class="hover:text-purple-400 transition-colors">Himam_179</a></li>
          </ul>
        </div>
        <div>
          <div class="text-white font-bold uppercase tracking-wider mb-3">Navigasi Laravel</div>
          <ul class="space-y-2 text-slate-400 text-xs">
            <li><a href="{{ route('builder.index') }}" class="hover:text-purple-400 transition-colors">Konfigurator PC Builder</a></li>
            <li><a href="{{ route('components.index') }}" class="hover:text-purple-400 transition-colors">Katalog Komponen (CRUD + Upload)</a></li>
            <li><a href="{{ route('builds.index') }}" class="hover:text-purple-400 transition-colors">Rakitan Tersimpan (CRUD + Upload)</a></li>
            <li><a href="{{ Auth::check() ? route('profile') : route('login') }}" class="hover:text-purple-400 transition-colors">Panel JWT &amp; File Storage</a></li>
          </ul>
        </div>
        <div>
          <div class="text-white font-bold uppercase tracking-wider mb-3">Topik Terimplementasi</div>
          <ul class="space-y-2 text-slate-400 text-xs">
            <li><span class="text-slate-300">Laravel 12 MVC + Eloquent ORM</span></li>
            <li><span class="text-slate-300">JWT Auth (<code class="font-mono text-amber-300">firebase/php-jwt</code>)</span></li>
            <li><span class="text-slate-300">File Upload &amp; <code class="font-mono text-amber-300">Storage::disk('public')</code></span></li>
          </ul>
        </div>
      </div>

      <div
        class="pt-6 border-t border-slate-800/60 flex flex-col sm:flex-row items-center justify-between gap-3 text-center sm:text-left text-slate-400 text-xs">
        <div>&copy; 2026 PayCom BLD Platform. Laravel 12 + MySQL + JWT + File Storage.</div>
        <div>Estimasi harga bersumber dari rata-rata online &bull; Bukan jaminan mutlak harga toko fisik.</div>
      </div>
    </div>
  </footer>

  @if ($active === 'builder')
    <script type="module" src="{{ asset('js/app.js') }}"></script>
  @endif

  @stack('scripts')
</body>

</html>
