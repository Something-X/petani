<?php
define('ROOT_PATH', dirname(dirname(dirname(__FILE__))));
require_once ROOT_PATH . '/config/constants.php';
require_once ROOT_PATH . '/config/db.php';
require_once ROOT_PATH . '/config/auth.php';

requireAuth('petani');

$db = getDB();
$userId = (int) $_SESSION['user_id'];

// --- PERBAIKAN QUERY STATISTIK ---
// Menggunakan prepared statement untuk keamanan
$stmtStats = $db->prepare("SELECT 
    COUNT(*) AS total, 
    SUM(CASE WHEN status='menunggu' THEN 1 ELSE 0 END) AS menunggu,
    SUM(CASE WHEN status='diterima' THEN 1 ELSE 0 END) AS diterima,
    SUM(CASE WHEN status='ditolak' THEN 1 ELSE 0 END) AS ditolak
    FROM panen WHERE petani_id = :pid");
$stmtStats->execute([':pid' => $userId]);
$stats = $stmtStats->fetch(PDO::FETCH_ASSOC);

// Pastikan jika data kosong, angka tetap 0 (bukan null)
$stats['total'] = $stats['total'] ?? 0;
$stats['menunggu'] = $stats['menunggu'] ?? 0;
$stats['diterima'] = $stats['diterima'] ?? 0;
$stats['ditolak'] = $stats['ditolak'] ?? 0;

// --- PERBAIKAN QUERY DAFTAR TERBARU ---
$stmt = $db->prepare("SELECT * FROM panen WHERE petani_id = :pid ORDER BY created_at DESC LIMIT 5");
$stmt->execute([':pid' => $userId]);
$recentPanen = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>

<body class="bg-slate-50 text-slate-900">

    <aside class="fixed inset-y-0 left-0 w-64 bg-white border-r border-slate-200 hidden md:flex flex-col">
        <div class="p-6">
            <div class="flex items-center gap-2 text-emerald-600 font-bold text-xl">
                <i data-lucide="leaf"></i>
                <span>TaniModern</span>
            </div>
        </div>

        <nav class="flex-1 px-4 space-y-2">
            <a href="#"
                class="flex items-center gap-3 px-4 py-3 bg-emerald-50 text-emerald-700 rounded-xl font-semibold transition-all">
                <i data-lucide="layout-dashboard" class="w-5 h-5"></i> Dashboard
            </a>
            <a href="setor_panen.php"
                class="flex items-center gap-3 px-4 py-3 text-slate-600 hover:bg-slate-50 rounded-xl transition-all">
                <i data-lucide="sprout" class="w-5 h-5"></i> Input Panen
            </a>
            <a href="status_panen.php"
                class="flex items-center gap-3 px-4 py-3 text-slate-600 hover:bg-slate-50 rounded-xl transition-all">
                <i data-lucide="history" class="w-5 h-5"></i> Riwayat
            </a>
            <a href="#"
                class="flex items-center gap-3 px-4 py-3 text-slate-600 hover:bg-slate-50 rounded-xl transition-all">
                <i data-lucide="user" class="w-5 h-5"></i> Profil
            </a>
        </nav>

        <div class="p-4 border-t border-slate-100">
            <a href="../../logout.php"
                class="flex items-center gap-3 px-4 py-3 text-red-500 hover:bg-red-50 rounded-xl transition-all">
                <i data-lucide="log-out" class="w-5 h-5"></i> Keluar
            </a>
        </div>
    </aside>

    <main class="md:ml-64 p-4 md:p-8">
        <header class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
            <div>
                <h1 class="text-2xl font-bold text-slate-800">Halo, <?= $_SESSION['nama'] ?? 'Petani' ?>! 👋</h1>
                <p class="text-slate-500">Berikut ringkasan hasil panen Anda hari ini.</p>
            </div>

        </header>

        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
            <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm">
                <div
                    class="w-10 h-10 bg-indigo-50 text-indigo-600 rounded-lg flex items-center justify-center mb-4 text-sm font-bold">
                    <i data-lucide="package" class="w-5 h-5"></i>
                </div>
                <p class="text-sm text-slate-500 font-medium">Total Setoran</p>
                <h3 class="text-2xl font-bold mt-1"><?= $stats['total'] ?></h3>
            </div>

            <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm">
                <div class="w-10 h-10 bg-amber-50 text-amber-600 rounded-lg flex items-center justify-center mb-4">
                    <i data-lucide="timer" class="w-5 h-5"></i>
                </div>
                <p class="text-sm text-slate-500 font-medium">Menunggu</p>
                <h3 class="text-2xl font-bold mt-1 text-amber-600"><?= $stats['menunggu'] ?></h3>
            </div>

            <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm">
                <div class="w-10 h-10 bg-emerald-50 text-emerald-600 rounded-lg flex items-center justify-center mb-4">
                    <i data-lucide="check-circle-2" class="w-5 h-5"></i>
                </div>
                <p class="text-sm text-slate-500 font-medium">Diterima</p>
                <h3 class="text-2xl font-bold mt-1 text-emerald-600"><?= $stats['diterima'] ?></h3>
            </div>

            <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm">
                <div class="w-10 h-10 bg-rose-50 text-rose-600 rounded-lg flex items-center justify-center mb-4">
                    <i data-lucide="x-circle" class="w-5 h-5"></i>
                </div>
                <p class="text-sm text-slate-500 font-medium">Ditolak</p>
                <h3 class="text-2xl font-bold mt-1 text-rose-600"><?= $stats['ditolak'] ?></h3>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
            <div class="p-6 border-b border-slate-50 flex items-center justify-between">
                <h3 class="font-bold text-slate-800">Setoran Terbaru</h3>
                <a href="#" class="text-sm text-emerald-600 font-semibold hover:underline">Lihat Semua</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-slate-50/50">
                        <tr>
                            <th class="px-6 py-4 text-xs uppercase tracking-wider font-bold text-slate-400">Komoditas
                            </th>
                            <th class="px-6 py-4 text-xs uppercase tracking-wider font-bold text-slate-400">Jumlah</th>
                            <th class="px-6 py-4 text-xs uppercase tracking-wider font-bold text-slate-400">Tanggal</th>
                            <th class="px-6 py-4 text-xs uppercase tracking-wider font-bold text-slate-400 text-center">
                                Status</th>
                            <th class="px-6 py-4 text-xs uppercase tracking-wider font-bold text-slate-400 text-right">
                                Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        <?php if (empty($recentPanen)): ?>
                            <tr>
                                <td colspan="5" class="px-6 py-10 text-center text-slate-400 italic">Belum ada data setoran.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($recentPanen as $p): ?>
                                <tr class="hover:bg-slate-50/80 transition-colors">
                                    <td class="px-6 py-4 font-semibold text-slate-700"><?= htmlspecialchars($p['komoditas']) ?>
                                    </td>
                                    <td class="px-6 py-4 text-slate-600"><span
                                            class="font-bold text-slate-900"><?= number_format($p['jumlah'], 1) ?></span> kg
                                    </td>
                                    <td class="px-6 py-4 text-slate-500"><?= date('d M Y', strtotime($p['tanggal_panen'])) ?>
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <?php
                                        $statusClass = [
                                            'menunggu' => 'bg-amber-100 text-amber-700',
                                            'diterima' => 'bg-emerald-100 text-emerald-700',
                                            'ditolak' => 'bg-rose-100 text-rose-700'
                                        ];
                                        $class = $statusClass[$p['status']] ?? 'bg-slate-100';
                                        ?>
                                        <span
                                            class="<?= $class ?> px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wide">
                                            <?= $p['status'] ?>
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-right text-sm">
                                        <a href="detail_panen.php?id=<?= $p['id'] ?>"
                                            class="bg-indigo-50 text-indigo-600 px-4 py-2 rounded-lg font-bold hover:bg-indigo-600 hover:text-white transition-all inline-block">
                                            Detail
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <script>
        lucide.createIcons();
    </script>
</body>

</html>