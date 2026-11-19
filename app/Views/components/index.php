<?php
use App\Core\Controller;

$selectedType = $selectedType ?? '';
$searchQuery  = $searchQuery  ?? '';
$typeLabels   = $typeLabels   ?? [];
$components   = $components   ?? [];
$dbError      = $dbError      ?? null;
$totalItems   = count($components);

// Map type -> one key spec label
$keySpecLabel = [
    'cpu'         => 'Socket',
    'motherboard' => 'Socket',
    'ram'         => 'Tipe RAM',
    'gpu'         => 'TDP',
    'storage'     => 'Form Factor',
    'psu'         => 'Watt',
    'case'        => 'Form Factor',
];

// Badge colour per type
$badgeMap = [
    'cpu'         => 'bg-cyan-500/10 text-cyan-400 border-cyan-500/25',
    'motherboard' => 'bg-blue-500/10 text-blue-400 border-blue-500/25',
    'ram'         => 'bg-emerald-500/10 text-emerald-400 border-emerald-500/25',
    'gpu'         => 'bg-purple-500/10 text-purple-400 border-purple-500/25',
    'storage'     => 'bg-amber-500/10 text-amber-400 border-amber-500/25',
    'psu'         => 'bg-rose-500/10 text-rose-400 border-rose-500/25',
    'case'        => 'bg-slate-500/10 text-slate-300 border-slate-500/25',
];
?>

<main class="flex-1 w-full max-w-7xl mx-auto px-4 sm:px-6 py-8">

  <!-- Page header -->
  <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-7">
    <div>
      <p class="text-xs font-bold uppercase tracking-widest text-purple-400 mb-1">
        CRUD &bull; Tabel `components` &bull; PDO MySQL
      </p>
      <h1 class="text-2xl sm:text-3xl font-black text-white tracking-tight">Katalog Komponen Hardware</h1>
      <p class="text-xs text-zinc-500 mt-1">
        CPU, Motherboard, RAM, GPU, Storage, PSU, Casing &mdash; <?= $totalItems ?> item tersedia
      </p>
    </div>
    <a href="<?= Controller::e(Controller::url('/components/create')) ?>"
       class="shrink-0 inline-flex items-center gap-2 px-4 py-2.5 rounded-lg bg-purple-600 hover:bg-purple-500 text-white font-bold text-xs uppercase tracking-wider transition-colors shadow-lg shadow-purple-950/40">
      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
        <line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
      </svg>
      Tambah Komponen
    </a>
  </div>

  <?php if (!empty($dbError)): ?>
  <!-- Seed mode notice (subtle) -->
  <div class="flex items-center gap-2 px-3 py-2 rounded-lg bg-amber-500/8 border border-amber-500/20 text-amber-300/80 text-xs mb-5">
    <span class="w-1.5 h-1.5 rounded-full bg-amber-400 animate-pulse shrink-0"></span>
    <span>Mode Demo &bull; MySQL offline &bull; Menampilkan <?= $totalItems ?> komponen seed standar</span>
  </div>
  <?php endif; ?>

  <!-- Filter bar -->
  <form method="GET" action="<?= Controller::e(Controller::url('/components')) ?>"
        class="flex flex-col sm:flex-row gap-2.5 mb-5">
    <input type="text" name="q" value="<?= Controller::e($searchQuery) ?>"
           placeholder="Cari nama, socket, DDR5, RTX..."
           class="flex-1 px-3.5 py-2.5 rounded-lg bg-[#141417] border border-zinc-800 text-sm text-white focus:border-purple-500 focus:outline-none placeholder-zinc-600">
    <select name="type"
            class="sm:w-56 px-3.5 py-2.5 rounded-lg bg-[#141417] border border-zinc-800 text-sm text-white focus:border-purple-500 focus:outline-none">
      <option value="">Semua Kategori</option>
      <?php foreach ($typeLabels as $k => $label): ?>
        <option value="<?= Controller::e($k) ?>" <?= $selectedType === $k ? 'selected' : '' ?>>
          <?= Controller::e($label) ?>
        </option>
      <?php endforeach; ?>
    </select>
    <button type="submit"
            class="px-5 py-2.5 rounded-lg bg-purple-600 hover:bg-purple-500 text-white font-bold text-xs uppercase tracking-wider transition-colors">
      Filter
    </button>
    <?php if ($selectedType !== '' || $searchQuery !== ''): ?>
      <a href="<?= Controller::e(Controller::url('/components')) ?>"
         class="px-4 py-2.5 rounded-lg bg-zinc-900 border border-zinc-800 text-xs text-zinc-400 hover:text-white transition-colors text-center">
        Reset
      </a>
    <?php endif; ?>
  </form>

  <!-- Components table -->
  <div class="bg-[#141417] border border-zinc-800 rounded-xl overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full text-left text-sm border-collapse">
        <thead>
          <tr class="bg-[#0e0e11] border-b border-zinc-800 text-[11px] uppercase tracking-wider text-zinc-500 font-semibold">
            <th class="py-3 px-4 w-28">Tipe</th>
            <th class="py-3 px-4">Nama &amp; Deskripsi</th>
            <th class="py-3 px-4 w-44">Spek Utama</th>
            <th class="py-3 px-4 w-36 text-right">Harga</th>
            <th class="py-3 px-4 w-28 text-right">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-zinc-800/60">
          <?php if (empty($components)): ?>
            <tr>
              <td colspan="5" class="py-16 text-center">
                <p class="text-zinc-400 text-sm font-medium">Tidak ada komponen yang cocok</p>
                <p class="text-zinc-600 text-xs mt-1">Coba ubah kata kunci atau hapus filter</p>
                <a href="<?= Controller::e(Controller::url('/components')) ?>"
                   class="inline-block mt-4 px-4 py-2 rounded-lg border border-zinc-700 text-xs text-zinc-400 hover:text-white transition-colors">
                  Reset Filter
                </a>
              </td>
            </tr>
          <?php else: ?>
            <?php foreach ($components as $item): ?>
              <?php
                $t = (string) $item['type'];
                $badge = $badgeMap[$t] ?? 'bg-zinc-800 text-zinc-300 border-zinc-700';

                // Determine single key spec value
                $specVal = '';
                if ($t === 'cpu' || $t === 'motherboard') {
                    $specVal = $item['socket'] ?? '';
                } elseif ($t === 'ram') {
                    $specVal = $item['ram_type'] ?? '';
                } elseif ($t === 'gpu') {
                    $specVal = (int)($item['tdp'] ?? 0) > 0 ? ((int)$item['tdp'] . 'W TDP') : '';
                } elseif ($t === 'storage' || $t === 'case') {
                    $specVal = $item['form_factor'] ?? '';
                } elseif ($t === 'psu') {
                    $specVal = (int)($item['wattage'] ?? 0) > 0 ? ((int)$item['wattage'] . 'W') : '';
                }
              ?>
              <tr class="hover:bg-zinc-900/30 transition-colors">
                <!-- Type badge -->
                <td class="py-3 px-4">
                  <span class="inline-block px-2 py-0.5 rounded text-[11px] font-mono uppercase font-bold border <?= $badge ?>">
                    <?= Controller::e($t) ?>
                  </span>
                </td>

                <!-- Name + summary -->
                <td class="py-3 px-4">
                  <div class="font-semibold text-white text-sm leading-snug">
                    <?= Controller::e($item['name']) ?>
                  </div>
                  <?php if (!empty($item['specs_summary'])): ?>
                    <div class="text-xs text-zinc-500 mt-0.5 leading-relaxed">
                      <?= Controller::e($item['specs_summary']) ?>
                    </div>
                  <?php endif; ?>
                </td>

                <!-- Single key spec -->
                <td class="py-3 px-4">
                  <?php if ($specVal !== ''): ?>
                    <span class="font-mono text-xs text-zinc-300"><?= Controller::e($specVal) ?></span>
                  <?php else: ?>
                    <span class="text-zinc-700 text-xs">-</span>
                  <?php endif; ?>
                </td>

                <!-- Price -->
                <td class="py-3 px-4 text-right font-bold text-emerald-400 text-sm whitespace-nowrap">
                  <?= Controller::e(Controller::formatRupiah((int) $item['base_price'])) ?>
                </td>

                <!-- Actions -->
                <td class="py-3 px-4 text-right whitespace-nowrap">
                  <div class="inline-flex items-center gap-1.5">
                    <a href="<?= Controller::e(Controller::url('/components/edit?id=' . (int) $item['id'])) ?>"
                       class="px-2.5 py-1.5 rounded text-xs font-medium border border-zinc-700 bg-zinc-900 text-zinc-300 hover:text-white hover:border-purple-500 transition-colors">
                      Edit
                    </a>
                    <form method="POST" action="<?= Controller::e(Controller::url('/components/delete')) ?>"
                          onsubmit="return confirm('Hapus <?= Controller::e($item['name']) ?>?');"
                          class="inline">
                      <input type="hidden" name="id" value="<?= (int) $item['id'] ?>">
                      <button type="submit"
                              class="px-2.5 py-1.5 rounded text-xs font-medium bg-rose-500/10 text-rose-400 border border-rose-500/25 hover:bg-rose-500/20 transition-colors">
                        Hapus
                      </button>
                    </form>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>

    <!-- Table footer -->
    <?php if (!empty($components)): ?>
      <div class="px-4 py-2.5 border-t border-zinc-800/60 flex items-center justify-between text-xs text-zinc-600">
        <span>Menampilkan <?= $totalItems ?> komponen</span>
        <?php if ($selectedType !== '' || $searchQuery !== ''): ?>
          <a href="<?= Controller::e(Controller::url('/components')) ?>"
             class="text-purple-400 hover:text-purple-300 transition-colors">Hapus filter</a>
        <?php endif; ?>
      </div>
    <?php endif; ?>
  </div>

</main>
