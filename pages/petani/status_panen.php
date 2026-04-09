<?php
define('ROOT_PATH', dirname(dirname(dirname(__FILE__))));
require_once ROOT_PATH . '/config/constants.php';
require_once ROOT_PATH . '/config/db.php';
require_once ROOT_PATH . '/config/auth.php';

requireAuth('petani');

$db = getDB();

$filterStatus = trim($_GET['status'] ?? '');
$validStatus  = ['', 'menunggu', 'diterima', 'ditolak'];
if (!in_array($filterStatus, $validStatus)) $filterStatus = '';

$query  = "SELECT * FROM panen WHERE petani_id = :pid";
$params = [':pid' => $_SESSION['user_id']];

if ($filterStatus !== '') {
    $query  .= " AND status = :status";
    $params[':status'] = $filterStatus;
}
$query .= " ORDER BY created_at DESC";

$stmt = $db->prepare($query);
$stmt->execute($params);
$panens = $stmt->fetchAll();

// Hitung Statistik Singkat
$totalBerat = array_sum(array_column($panens, 'jumlah'));
$pendingCount = count(array_filter($panens, fn($p) => $p['status'] === 'menunggu'));

$pageTitle = 'Status Panen';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: radial-gradient(circle at top left, #f8fafc, #eff6ff); }
        .glass { background: rgba(255, 255, 255, 0.7); backdrop-filter: blur(10px); }
    </style>
</head>
<body class="min-h-screen pb-20">

    <div class="max-w-6xl mx-auto px-4 py-10">
        
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-10">
            <div>
                <nav class="flex text-xs font-bold uppercase tracking-widest text-slate-400 mb-3 gap-2">
                    <a href="dashboard.php" class="hover:text-emerald-600 transition-colors">Utama</a>
                    <span>/</span>
                    <span class="text-emerald-600">Riwayat Panen</span>
                </nav>
                <h1 class="text-4xl font-extrabold text-slate-900 tracking-tight">
                    Laporan <span class="text-emerald-600">Panen</span>
                </h1>
                <p class="text-slate-500 mt-2 font-medium">Pantau status verifikasi hasil bumi Anda secara real-time.</p>
            </div>
            
            <a href="setor_panen.php" class="group bg-slate-900 hover:bg-emerald-600 text-white px-6 py-4 rounded-2xl font-bold shadow-xl shadow-slate-200 transition-all duration-300 flex items-center justify-center gap-3 scale-100 hover:scale-105">
                <i data-lucide="plus-circle" class="w-5 h-5 group-hover:rotate-90 transition-transform"></i>
                Setor Hasil Panen
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
            <div class="bg-white p-6 rounded-[2.5rem] border border-slate-100 shadow-sm flex items-center gap-5">
                <div class="w-14 h-14 bg-emerald-50 text-emerald-600 rounded-2xl flex items-center justify-center">
                    <i data-lucide="scale" class="w-7 h-7"></i>
                </div>
                <div>
                    <p class="text-sm font-bold text-slate-400 uppercase tracking-tight">Total Berat</p>
                    <p class="text-2xl font-black text-slate-800"><?= number_format($totalBerat, 1) ?> <span class="text-sm font-medium">kg</span></p>
                </div>
            </div>
            <div class="bg-white p-6 rounded-[2.5rem] border border-slate-100 shadow-sm flex items-center gap-5">
                <div class="w-14 h-14 bg-amber-50 text-amber-600 rounded-2xl flex items-center justify-center">
                    <i data-lucide="timer" class="w-7 h-7"></i>
                </div>
                <div>
                    <p class="text-sm font-bold text-slate-400 uppercase tracking-tight">Menunggu</p>
                    <p class="text-2xl font-black text-slate-800"><?= $pendingCount ?> <span class="text-sm font-medium">Data</span></p>
                </div>
            </div>
            <div class="bg-emerald-600 p-6 rounded-[2.5rem] shadow-lg shadow-emerald-200 flex items-center gap-5 text-white">
                <div class="w-14 h-14 bg-white/20 rounded-2xl flex items-center justify-center">
                    <i data-lucide="check-circle" class="w-7 h-7"></i>
                </div>
                <div>
                    <p class="text-sm font-bold text-emerald-100 uppercase tracking-tight">Status</p>
                    <p class="text-xl font-bold leading-tight">Sistem Online</p>
                </div>
            </div>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
            <div class="flex p-1.5 bg-slate-200/50 rounded-2xl backdrop-blur-sm w-full md:w-auto">
                <?php
                $tabs = ['' => 'Semua', 'menunggu' => 'Proses', 'diterima' => 'Berhasil', 'ditolak' => 'Gagal'];
                foreach ($tabs as $val => $label):
                    $isActive = ($filterStatus === $val);
                ?>
                    <a href="?status=<?= urlencode($val) ?>" 
                       class="flex-1 md:flex-none px-6 py-2.5 rounded-xl text-sm font-bold transition-all duration-300 flex items-center justify-center gap-2 <?= $isActive ? 'bg-white text-emerald-600 shadow-sm' : 'text-slate-500 hover:text-slate-700' ?>">
                        <?= $label ?>
                    </a>
                <?php endforeach ?>
            </div>
            <p class="text-sm text-slate-400 font-medium hidden md:block">
                Menampilkan <span class="text-slate-900 font-bold"><?= count($panens) ?></span> catatan
            </p>
        </div>

        <div class="bg-white rounded-[2.5rem] shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-slate-50/50">
                        <th class="px-8 py-5 text-[11px] font-black uppercase tracking-[0.2em] text-slate-400">Komoditas</th>
                        <th class="px-8 py-5 text-[11px] font-black uppercase tracking-[0.2em] text-slate-400">Berat Bersih</th>
                        <th class="px-8 py-5 text-[11px] font-black uppercase tracking-[0.2em] text-slate-400">Waktu Lapor</th>
                        <th class="px-8 py-5 text-[11px] font-black uppercase tracking-[0.2em] text-slate-400">Status</th>
                        <th class="px-8 py-5 text-[11px] font-black uppercase tracking-[0.2em] text-slate-400 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    <?php if (empty($panens)): ?>
                        <tr>
                            <td colspan="5" class="px-8 py-24 text-center">
                                <div class="max-w-xs mx-auto">
                                    <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4">
                                        <i data-lucide="search-x" class="w-10 h-10 text-slate-300"></i>
                                    </div>
                                    <h3 class="text-slate-800 font-bold text-lg">Data tidak ditemukan</h3>
                                    <p class="text-slate-400 text-sm mt-1">Cobalah mengganti filter status atau tambahkan setoran baru.</p>
                                </div>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($panens as $p): ?>
                        <tr class="hover:bg-slate-50/80 transition-all group">
                            <td class="px-8 py-6">
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 bg-slate-100 rounded-2xl flex items-center justify-center font-black text-slate-400 group-hover:bg-emerald-100 group-hover:text-emerald-600 transition-colors">
                                        <?= strtoupper(substr($p['komoditas'], 0, 1)) ?>
                                    </div>
                                    <div>
                                        <p class="font-bold text-slate-800 text-lg"><?= htmlspecialchars($p['komoditas']) ?></p>
                                        <p class="text-xs font-bold text-slate-400">ID #<?= str_pad($p['id'], 4, '0', STR_PAD_LEFT) ?></p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-8 py-6">
                                <div class="flex items-baseline gap-1">
                                    <span class="text-xl font-black text-slate-700"><?= number_format($p['jumlah'], 1) ?></span>
                                    <span class="text-xs font-bold text-slate-400 uppercase">Kg</span>
                                </div>
                            </td>
                            <td class="px-8 py-6">
                                <p class="text-sm font-bold text-slate-700"><?= date('d M Y', strtotime($p['tanggal_panen'])) ?></p>
                                <p class="text-[10px] text-slate-400 font-medium uppercase mt-0.5">Input: <?= date('H:i', strtotime($p['created_at'])) ?></p>
                            </td>
                            <td class="px-8 py-6">
                                <?php 
                                    $styles = [
                                        'menunggu' => 'bg-amber-50 text-amber-600 border-amber-100',
                                        'diterima' => 'bg-emerald-50 text-emerald-600 border-emerald-100',
                                        'ditolak'  => 'bg-rose-50 text-rose-600 border-rose-100'
                                    ];
                                    $style = $styles[$p['status']] ?? 'bg-slate-50 text-slate-500 border-slate-100';
                                ?>
                                <span class="<?= $style ?> border px-4 py-1.5 rounded-full text-[10px] font-black uppercase tracking-tighter">
                                    <?= $p['status'] ?>
                                </span>
                            </td>
                            <td class="px-8 py-6 text-right">
                                <button title="Detail Catatan" class="p-2 text-slate-400 hover:text-emerald-600 hover:bg-emerald-50 rounded-xl transition-all">
                                    <i data-lucide="more-horizontal" class="w-5 h-5"></i>
                                </button>
                            </td>
                        </tr>
                        <?php if($p['catatan']): ?>
                        <tr class="bg-slate-50/30">
                            <td colspan="5" class="px-8 py-3">
                                <div class="flex items-start gap-2 text-xs text-slate-400 italic">
                                    <i data-lucide="corner-down-right" class="w-4 h-4"></i>
                                    <span>Catatan Admin: "<?= htmlspecialchars($p['catatan']) ?>"</span>
                                </div>
                            </td>
                        </tr>
                        <?php endif; ?>
                        <?php endforeach ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>