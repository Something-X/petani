<?php
define('ROOT_PATH', dirname(dirname(dirname(__FILE__))));
require_once ROOT_PATH . '/config/constants.php';
require_once ROOT_PATH . '/config/db.php';
require_once ROOT_PATH . '/config/auth.php';

requireAuth('pembeli');
$db = getDB();

// Ambil riwayat pembelian
$stmt = $db->prepare("
    SELECT pj.*, sg.komoditas 
    FROM penjualan pj 
    JOIN stok_gudang sg ON sg.id = pj.stok_id 
    WHERE pj.pembeli_id = :pid 
    ORDER BY pj.created_at DESC
");
$stmt->execute([':pid' => $_SESSION['user_id']]);
$riwayat = $stmt->fetchAll();

// Total belanja
$stmt2 = $db->prepare("SELECT COALESCE(SUM(total_harga),0) AS total FROM penjualan WHERE pembeli_id = :pid");
$stmt2->execute([':pid' => $_SESSION['user_id']]);
$totalBelanja = (float)$stmt2->fetch()['total'];

$pageTitle = 'Riwayat Transaksi';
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
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #F8FAFC; }
    </style>
</head>
<body class="pb-12">

    <div class="max-w-4xl mx-auto px-4 py-10">
        
        <div class="flex flex-col md:flex-row md:items-center justify-between mb-8 gap-4">
            <div>
                <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Riwayat Belanja</h1>
                <p class="text-slate-500 mt-1">Pantau semua transaksi komoditas Anda di sini.</p>
            </div>
            <a href="daftar_produk.php" class="inline-flex items-center gap-2 text-indigo-600 font-bold hover:text-indigo-700 transition-colors">
                <i data-lucide="plus-circle" class="w-5 h-5"></i> Belanja Lagi
            </a>
        </div>

        <div class="bg-indigo-600 rounded-[2rem] p-8 text-white mb-10 shadow-xl shadow-indigo-100 relative overflow-hidden">
            <i data-lucide="receipt" class="absolute right-[-20px] top-[-20px] w-40 h-40 opacity-10 rotate-12"></i>
            <div class="relative z-10">
                <p class="text-indigo-100 text-sm font-medium uppercase tracking-widest mb-1">Total Pengeluaran</p>
                <div class="flex items-baseline gap-2">
                    <span class="text-4xl font-extrabold">Rp <?= number_format($totalBelanja, 0, ',', '.') ?></span>
                </div>
                <div class="mt-4 flex items-center gap-4">
                    <div class="bg-white/20 backdrop-blur-md px-4 py-1.5 rounded-full text-xs font-semibold">
                        <?= count($riwayat) ?> Transaksi Berhasil
                    </div>
                </div>
            </div>
        </div>

        <div class="space-y-4">
            <h2 class="text-sm font-bold text-slate-400 uppercase tracking-widest ml-2 mb-4">Daftar Transaksi</h2>
            
            <?php if (empty($riwayat)): ?>
                <div class="bg-white border border-dashed border-slate-200 rounded-[2rem] p-12 text-center">
                    <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i data-lucide="shopping-cart" class="w-8 h-8 text-slate-300"></i>
                    </div>
                    <p class="text-slate-500 font-medium">Belum ada catatan transaksi.</p>
                </div>
            <?php else: ?>
                <?php foreach ($riwayat as $r): ?>
                <div class="bg-white border border-slate-100 rounded-[2rem] p-6 shadow-sm hover:shadow-md transition-shadow group">
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                        
                        <div class="flex items-center gap-5">
                            <div class="w-14 h-14 bg-slate-50 rounded-2xl flex items-center justify-center group-hover:bg-indigo-50 transition-colors">
                                <i data-lucide="package" class="w-7 h-7 text-slate-400 group-hover:text-indigo-600 transition-colors"></i>
                            </div>
                            <div>
                                <h4 class="text-lg font-bold text-slate-800"><?= htmlspecialchars($r['komoditas']) ?></h4>
                                <p class="text-slate-400 text-sm flex items-center gap-1">
                                    <i data-lucide="calendar" class="w-3 h-3"></i>
                                    <?= date('d M Y, H:i', strtotime($r['created_at'])) ?>
                                </p>
                            </div>
                        </div>

                        <div class="flex items-center justify-between md:text-right gap-8 border-t md:border-t-0 pt-4 md:pt-0">
                            <div>
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-tighter">Jumlah</p>
                                <p class="text-slate-700 font-bold"><?= number_format($r['jumlah'], 1) ?> <span class="text-xs font-normal">kg</span></p>
                            </div>
                            <div>
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-tighter">Total Bayar</p>
                                <p class="text-indigo-600 font-extrabold text-lg">Rp <?= number_format($r['total_harga'], 0, ',', '.') ?></p>
                            </div>
                            <div class="hidden md:block">
                                <div class="w-10 h-10 bg-emerald-50 text-emerald-600 rounded-full flex items-center justify-center">
                                    <i data-lucide="check" class="w-5 h-5"></i>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
                <?php endforeach ?>
            <?php endif; ?>
        </div>

    </div>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>