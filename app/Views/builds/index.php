<?php
use App\Core\Controller;

$searchQuery     = $searchQuery     ?? '';
$selectedPurpose = $selectedPurpose ?? '';
$purposes        = $purposes        ?? [];
$builds          = $builds          ?? [];
$dbError         = $dbError         ?? null;
$totalBuilds     = count($builds);

$purposeMap = [
    'Gaming'      => 'bg-cyan-500/10 text-cyan-400 border-cyan-500/25',
    'Editing & 3D'=> 'bg-purple-500/10 text-purple-400 border-purple-500/25',
    'Kantor'      => 'bg-blue-500/10 text-blue-400 border-blue-500/25',
    'Sekolah'     => 'bg-emerald-500/10 text-emerald-400 border-emerald-500/25',
];
?>

<main class="flex-1 w-full max-w-7xl mx-auto px-4 sm:px-6 py-8">

  <!-- Page header -->
  <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-7">
    <div>
      <p class="text-xs font-bold uppercase tracking-widest text-purple-400 mb-1">
        CRUD &bull; Tabel `pc_builds` &amp; `build_items` &bull; PDO MySQL
      </p>
      <h1 class="text-2xl sm:text-3xl font-black text-white tracking-tight">Rakitan PC Tersimpan</h1>
      <p class="text-xs text-zinc-500 mt-1">
        Daftar seluruh rakitan beserta validasi kompatibilitas dan estimasi biaya
      </p>
    </div>
    <div class="flex items-center gap-2 shrink-0">
      <a href="<?= Controller::e(Controller::url('/builds/create')) ?>"
         class="inline-flex items-center gap-2 px-4 py-2.5 rounded-lg bg-purple-600 hover:bg-purple-500 text-white font-bold text-xs uppercase tracking-wider transition-colors shadow-lg shadow-purple-950/40">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
          <line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
        </svg>
        Buat Rakitan
      </a>
      <a href="<?= Controller::e(Controller::url('/')) ?>#builder-section"
         class="px-4 py-2.5 rounded-lg bg-zinc-900 border border-zinc-800 text-xs font-semibold text-zinc-400 hover:text-white hover:border-zinc-600 transition-colors">
        via Konfigurator
      </a>
    </div>
  </div>

  <?php if (!empty($dbError)): ?>
  <!-- Seed mode notice (subtle) -->
  <div class="flex items-center gap-2 px-3 py-2 rounded-lg bg-amber-500/8 border border-amber-500/20 text-amber-300/80 text-xs mb-5">
    <span class="w-1.5 h-1.5 rounded-full bg-amber-400 animate-pulse shrink-0"></span>
    <span>Mode Demo &bull; MySQL offline &bull; Menampilkan <?= $totalBuilds ?> rakitan referensi standar (Player Series)</span>
  </div>
  <?php endif; ?>

  <!-- Filter bar -->
  <form method="GET" action="<?= Controller::e(Controller::url('/builds')) ?>"
        class="flex flex-col sm:flex-row gap-2.5 mb-7">
    <input type="text" name="q" value="<?= Controller::e($searchQuery) ?>"
           placeholder="Cari nama rakitan atau perakit..."
           class="flex-1 px-3.5 py-2.5 rounded-lg bg-[#141417] border border-zinc-800 text-sm text-white focus:border-purple-500 focus:outline-none placeholder-zinc-600">
    <select name="purpose"
            class="sm:w-56 px-3.5 py-2.5 rounded-lg bg-[#141417] border border-zinc-800 text-sm text-white focus:border-purple-500 focus:outline-none">
      <option value="">Semua Kebutuhan</option>
      <?php foreach ($purposes as $p): ?>
        <option value="<?= Controller::e($p) ?>" <?= $selectedPurpose === $p ? 'selected' : '' ?>>
          <?= Controller::e($p) ?>
        </option>
      <?php endforeach; ?>
    </select>
    <button type="submit"
            class="px-5 py-2.5 rounded-lg bg-purple-600 hover:bg-purple-500 text-white font-bold text-xs uppercase tracking-wider transition-colors">
      Filter
    </button>
    <?php if ($selectedPurpose !== '' || $searchQuery !== ''): ?>
      <a href="<?= Controller::e(Controller::url('/builds')) ?>"
         class="px-4 py-2.5 rounded-lg bg-zinc-900 border border-zinc-800 text-xs text-zinc-400 hover:text-white transition-colors text-center">
        Reset
      </a>
    <?php endif; ?>
  </form>

  <?php if (empty($builds)): ?>
    <!-- Empty state -->
    <div class="bg-[#141417] border border-zinc-800 rounded-xl py-16 text-center">
      <div class="w-12 h-12 rounded-full bg-zinc-900 border border-zinc-800 flex items-center justify-center text-zinc-600 mx-auto mb-4">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
          <rect x="4" y="4" width="16" height="16" rx="2"/><rect x="9" y="9" width="6" height="6"/>
          <line x1="9" y1="1" x2="9" y2="4"/><line x1="15" y1="1" x2="15" y2="4"/>
        </svg>
      </div>
      <p class="text-white font-semibold text-sm">Belum ada rakitan tersimpan</p>
      <p class="text-zinc-600 text-xs mt-1 mb-5">Buat rakitan baru atau gunakan Konfigurator BLD</p>
      <a href="<?= Controller::e(Controller::url('/builds/create')) ?>"
         class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg bg-purple-600 hover:bg-purple-500 text-white font-bold text-xs uppercase tracking-wider transition-colors">
        Buat Rakitan Pertama
      </a>
    </div>
  <?php else: ?>
    <!-- Build cards grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
      <?php foreach ($builds as $b): ?>
        <?php
          $st = (string) $b['compatibility_status'];
          if ($st === '100% Kompatibel') {
              $stBadge = 'text-emerald-400 bg-emerald-500/10 border-emerald-500/25';
              $stDot   = 'bg-emerald-400';
          } elseif ($st === 'Tidak Kompatibel') {
              $stBadge = 'text-rose-400 bg-rose-500/10 border-rose-500/25';
              $stDot   = 'bg-rose-500';
          } else {
              $stBadge = 'text-amber-400 bg-amber-500/10 border-amber-500/25';
              $stDot   = 'bg-amber-400';
          }
          $pBadge = $purposeMap[$b['purpose'] ?? ''] ?? 'bg-zinc-800 text-zinc-300 border-zinc-700';
        ?>
        <article class="bg-[#141417] border border-zinc-800 rounded-xl p-5 flex flex-col gap-4 hover:border-zinc-700 hover:shadow-lg transition-all group">

          <!-- Top row: purpose + status -->
          <div class="flex items-center justify-between gap-2">
            <span class="px-2.5 py-1 rounded text-[11px] font-bold uppercase tracking-wider border <?= $pBadge ?>">
              <?= Controller::e($b['purpose']) ?>
            </span>
            <span class="inline-flex items-center gap-1.5 px-2 py-1 rounded border text-[11px] font-semibold <?= $stBadge ?>">
              <span class="w-1.5 h-1.5 rounded-full <?= $stDot ?>"></span>
              <?= Controller::e($st) ?>
            </span>
          </div>

          <!-- Build name + builder -->
          <div>
            <h2 class="text-base font-bold text-white leading-snug group-hover:text-purple-300 transition-colors">
              <?= Controller::e($b['build_name']) ?>
            </h2>
            <p class="text-xs text-zinc-500 mt-0.5">
              Perakit: <span class="text-zinc-300"><?= Controller::e($b['builder_name']) ?></span>
            </p>
          </div>

          <!-- Stats row -->
          <div class="flex items-center justify-between pt-3 border-t border-zinc-800/60">
            <div class="text-xs text-zinc-500 space-y-0.5">
              <div>Daya: <span class="text-zinc-300 font-medium"><?= (int) $b['total_wattage'] ?>W</span></div>
              <div class="text-[11px]">Min PSU: <?= (int) $b['recommended_psu'] ?>W</div>
            </div>
            <div class="text-right">
              <div class="text-[10px] text-zinc-600 uppercase tracking-wider">Total Estimasi</div>
              <div class="text-base font-black text-purple-400">
                <?= Controller::e(Controller::formatRupiah((int) $b['total_price'])) ?>
              </div>
            </div>
          </div>

          <!-- Actions -->
          <div class="flex items-center gap-2">
            <a href="<?= Controller::e(Controller::url('/builds/show?id=' . (int) $b['id'])) ?>"
               class="flex-1 py-2 px-3 rounded-lg bg-purple-600 hover:bg-purple-500 text-white font-bold text-xs text-center transition-colors">
              Detail
            </a>
            <a href="<?= Controller::e(Controller::url('/builds/edit?id=' . (int) $b['id'])) ?>"
               class="px-3 py-2 rounded-lg bg-zinc-900 border border-zinc-800 text-xs font-medium text-zinc-400 hover:text-white hover:border-zinc-600 transition-colors">
              Edit
            </a>
            <form method="POST" action="<?= Controller::e(Controller::url('/builds/delete')) ?>"
                  onsubmit="return confirm('Hapus rakitan <?= Controller::e($b['build_name']) ?>?');"
                  class="inline">
              <input type="hidden" name="id" value="<?= (int) $b['id'] ?>">
              <button type="submit"
                      class="px-3 py-2 rounded-lg bg-rose-500/10 text-rose-400 border border-rose-500/25 text-xs font-medium hover:bg-rose-500/20 transition-colors">
                Hapus
              </button>
            </form>
          </div>
        </article>
      <?php endforeach; ?>
    </div>

    <!-- Footer count -->
    <p class="text-xs text-zinc-700 mt-5 text-right">
      <?= $totalBuilds ?> rakitan ditampilkan
    </p>
  <?php endif; ?>

</main>
