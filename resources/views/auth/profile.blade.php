@extends('layouts.app')

@section('content')
<main class="flex-1 w-full max-w-6xl mx-auto px-4 sm:px-6 py-10 space-y-8">

  <!-- Page Header -->
  <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-6 border-b border-white/10">
    <div class="space-y-1.5">
      <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-orange-500/10 border border-orange-500/30 text-[11px] font-mono font-semibold uppercase tracking-widest text-amber-400">
        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
        <span>Autentikasi JWT &bull; File Upload &bull; Laravel Storage</span>
      </div>
      <h1 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight">Panel Akun, Token JWT &amp; File Storage</h1>
      <p class="text-sm text-slate-400">
        Kelola profil + avatar, salin token JWT untuk uji API REST, dan pantau berkas tersimpan di <code class="px-1.5 py-0.5 rounded bg-[#141721] border border-white/10 text-amber-300 font-mono text-xs">storage/app/public</code>.
      </p>
    </div>

    <form method="POST" action="{{ route('logout') }}" class="shrink-0">
      @csrf
      <button type="submit"
              class="btn btn-sm bg-rose-500/10 border border-rose-500/35 text-rose-300 hover:bg-rose-500/20 px-4">
        Keluar (Logout)
      </button>
    </form>
  </div>

  <!-- Grid Utama: Profil & JWT Token -->
  <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-start">

    <!-- Kartu Kiri: Profil & Upload Avatar -->
    <section class="bg-[#141721] border border-white/15 rounded-2xl p-6 sm:p-7 shadow-xl space-y-6">
      <div class="flex items-center gap-4">
        @if ($user->avatar_url)
          <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}"
               class="w-16 h-16 rounded-full object-cover border-2 border-orange-500 shrink-0">
        @else
          <div class="w-16 h-16 rounded-full bg-orange-500/15 border border-orange-500/40 flex items-center justify-center text-xl font-black text-amber-400 shrink-0">
            {{ strtoupper(substr($user->name, 0, 2)) }}
          </div>
        @endif
        <div class="min-w-0">
          <h2 class="text-lg font-bold text-white truncate">{{ $user->name }}</h2>
          <p class="text-xs text-slate-400 truncate">{{ $user->email }}</p>
          <span class="inline-flex items-center gap-1.5 mt-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-mono uppercase bg-emerald-500/10 text-emerald-300 border border-emerald-500/30">
            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
            Role: {{ $user->role }}
          </span>
        </div>
      </div>

      <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data"
            class="space-y-4 pt-5 border-t border-white/10">
        @csrf
        <div>
          <label for="prof-name" class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Nama Pengguna *</label>
          <input type="text" id="prof-name" name="name" value="{{ old('name', $user->name) }}" required
                 class="w-full px-3.5 py-2.5 rounded-lg bg-[#0c0e14] border border-white/15 text-sm text-white focus:border-orange-500 focus:outline-none">
          @error('name')
            <p class="text-xs text-rose-400 mt-1.5">{{ $message }}</p>
          @enderror
        </div>

        <div class="p-4 rounded-xl bg-[#0c0e14] border border-white/10 space-y-2.5">
          <label for="prof-avatar" class="block text-xs font-semibold uppercase tracking-wider text-amber-400">
            Upload Avatar Baru (JPG/PNG/WEBP, Max 2MB)
          </label>
          <input type="file" id="prof-avatar" name="avatar" accept=".jpg,.jpeg,.png,.webp"
                 class="w-full text-xs text-slate-300 file:mr-3 file:py-2 file:px-3.5 file:rounded-lg file:border-0 file:bg-orange-500 file:text-white file:text-xs file:font-semibold hover:file:bg-orange-600 cursor-pointer">
          @error('avatar')
            <p class="text-xs text-rose-400 mt-1">{{ $message }}</p>
          @enderror

          @if ($user->avatar_path)
            <label class="inline-flex items-center gap-2 text-xs text-rose-300 pt-1 cursor-pointer">
              <input type="checkbox" name="remove_avatar" value="1" class="accent-rose-500">
              <span>Hapus avatar saat ini dari File Storage</span>
            </label>
          @endif
        </div>

        <button type="submit" class="btn btn-primary">
          Simpan Profil &amp; Upload Avatar
        </button>
      </form>
    </section>

    <!-- Kartu Kanan: Token JWT & Live API Tester -->
    <section class="bg-[#141721] border border-white/15 rounded-2xl p-6 sm:p-7 shadow-xl space-y-4">
      <div class="flex items-start justify-between gap-3">
        <div>
          <h2 class="text-lg font-bold text-white">JWT Bearer Token Aktif</h2>
          <p class="text-xs text-slate-400 mt-0.5">
            Algoritma <code class="font-mono text-amber-300">HS256</code> via <code class="font-mono text-slate-300">firebase/php-jwt</code>
          </p>
        </div>
        <button type="button" id="btn-copy-jwt" class="btn btn-secondary btn-sm shrink-0">
          Salin Token
        </button>
      </div>

      <textarea id="jwt-token-box" readonly rows="5"
                class="w-full p-3.5 rounded-xl bg-[#0c0e14] border border-white/10 font-mono text-[11px] leading-relaxed text-emerald-300 focus:border-orange-500 focus:outline-none">{{ $jwtToken }}</textarea>

      <div class="flex flex-wrap gap-2.5 pt-1">
        <button type="button" id="btn-test-jwt-me" class="btn btn-primary btn-sm">
          Uji GET /api/auth/me
        </button>
        <button type="button" id="btn-test-jwt-storage" class="btn btn-secondary btn-sm">
          Uji GET /api/storage
        </button>
      </div>

      <pre id="jwt-api-output"
           class="hidden p-4 rounded-xl bg-[#090b10] border border-white/10 font-mono text-[11px] leading-relaxed text-slate-200 overflow-x-auto max-h-60"></pre>
    </section>

  </div>

  <!-- Bagian Bawah: File Upload API Tester + Daftar File di Storage -->
  <section class="bg-[#141721] border border-white/15 rounded-2xl p-6 sm:p-7 shadow-xl space-y-5">
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 pb-5 border-b border-white/10">
      <div>
        <h2 class="text-lg font-bold text-white">
          Laravel File Storage (<code class="text-amber-400 text-sm font-mono">storage/app/public</code>)
        </h2>
        <p class="text-xs text-slate-400 mt-1">
          Daftar berkas komponen, foto rakitan, avatar, dan lampiran yang tersimpan di disk <code class="font-mono text-slate-300">public</code>.
        </p>
      </div>

      <form id="api-upload-form" class="flex flex-wrap items-center gap-2.5 bg-[#0c0e14] p-2.5 rounded-xl border border-white/10">
        <select id="api-upload-folder"
                class="px-3 py-2 rounded-lg bg-[#141721] border border-white/15 text-xs text-white focus:border-orange-500 focus:outline-none">
          <option value="attachments">folder: attachments</option>
          <option value="components">folder: components</option>
          <option value="builds">folder: builds</option>
        </select>
        <input type="file" id="api-upload-file" accept=".jpg,.jpeg,.png,.webp,.pdf"
               class="text-xs text-slate-300 file:mr-2.5 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-[#1a1e2b] file:text-white file:text-xs file:font-semibold hover:file:bg-orange-500 cursor-pointer">
        <button type="submit" class="btn btn-primary btn-sm">
          Upload via API JWT
        </button>
      </form>
    </div>

    <div class="overflow-x-auto border border-white/10 rounded-xl bg-[#0c0e14]">
      <table class="w-full text-left text-xs border-collapse">
        <thead>
          <tr class="bg-black/40 border-b border-white/10 text-[11px] uppercase tracking-wider text-slate-400">
            <th class="py-3.5 px-4">Preview</th>
            <th class="py-3.5 px-4">Path Storage</th>
            <th class="py-3.5 px-4">MIME Type</th>
            <th class="py-3.5 px-4 text-right">Ukuran</th>
            <th class="py-3.5 px-4 text-right">URL Publik</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-white/5" id="storage-table-body">
          @forelse ($storageFiles as $file)
            <tr class="hover:bg-white/[0.02] transition-colors">
              <td class="py-3 px-4">
                @if (str_starts_with($file['mime_type'], 'image/'))
                  <img src="{{ $file['url'] }}" alt="{{ $file['path'] }}"
                       class="w-11 h-11 rounded-lg object-cover border border-white/15">
                @else
                  <span class="inline-block px-2 py-1 rounded bg-[#141721] border border-white/10 text-amber-300 font-mono text-[10px]">FILE</span>
                @endif
              </td>
              <td class="py-3 px-4 font-mono text-white">{{ $file['path'] }}</td>
              <td class="py-3 px-4 font-mono text-slate-400">{{ $file['mime_type'] }}</td>
              <td class="py-3 px-4 text-right font-mono text-slate-300">{{ number_format($file['size_bytes'] / 1024, 1) }} KB</td>
              <td class="py-3 px-4 text-right">
                <a href="{{ $file['url'] }}" target="_blank"
                   class="text-amber-400 hover:text-amber-300 font-semibold underline-offset-4 hover:underline">
                  Buka File
                </a>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="5" class="py-10 text-center text-slate-500">
                Belum ada berkas yang diunggah. Coba unggah foto komponen, foto rakitan, avatar, atau gunakan form Upload API di atas.
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </section>

</main>
@endsection

@push('scripts')
<script>
  (function () {
    const tokenEl = document.getElementById('jwt-token-box');
    const outEl = document.getElementById('jwt-api-output');

    function showOutput(data) {
      outEl.classList.remove('hidden');
      outEl.textContent = JSON.stringify(data, null, 2);
    }

    document.getElementById('btn-copy-jwt')?.addEventListener('click', async () => {
      await navigator.clipboard.writeText(tokenEl.value);
      const btn = document.getElementById('btn-copy-jwt');
      btn.textContent = 'Tersalin!';
      setTimeout(() => { btn.textContent = 'Salin Token'; }, 1800);
    });

    async function callJwtEndpoint(url) {
      const res = await fetch(url, {
        headers: {
          'Authorization': 'Bearer ' + tokenEl.value.trim(),
          'Accept': 'application/json'
        }
      });
      const json = await res.json();
      showOutput({ http_status: res.status, response: json });
    }

    document.getElementById('btn-test-jwt-me')?.addEventListener('click', () => callJwtEndpoint('{{ url('/api/auth/me') }}'));
    document.getElementById('btn-test-jwt-storage')?.addEventListener('click', () => callJwtEndpoint('{{ url('/api/storage') }}'));

    document.getElementById('api-upload-form')?.addEventListener('submit', async (e) => {
      e.preventDefault();
      const fileInput = document.getElementById('api-upload-file');
      const folder = document.getElementById('api-upload-folder').value;
      if (!fileInput.files.length) {
        alert('Pilih file terlebih dahulu.');
        return;
      }
      const fd = new FormData();
      fd.append('folder', folder);
      fd.append('file', fileInput.files[0]);

      const res = await fetch('{{ url('/api/upload') }}', {
        method: 'POST',
        headers: {
          'Authorization': 'Bearer ' + tokenEl.value.trim(),
          'Accept': 'application/json'
        },
        body: fd
      });
      const json = await res.json();
      showOutput({ http_status: res.status, response: json });
      if (res.ok) {
        window.location.reload();
      }
    });
  })();
</script>
@endpush
