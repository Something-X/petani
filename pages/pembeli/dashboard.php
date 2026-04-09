<?php
define('ROOT_PATH', dirname(dirname(dirname(__FILE__))));
require_once ROOT_PATH . '/config/constants.php';
require_once ROOT_PATH . '/config/db.php';
require_once ROOT_PATH . '/config/auth.php';

// Memastikan hanya pembeli yang bisa akses
requireAuth('pembeli');

$db = getDB();
$userId = $_SESSION['user_id'] ?? 0;

// Ambil Nama User dengan pengaman agar tidak Undefined Index
$displayName = $_SESSION['user_name'] ?? 'Pembeli';

try {
    // 1. Ambil total pembelian
    $stmt = $db->prepare("SELECT COUNT(*) AS c FROM penjualan WHERE pembeli_id = :pid");
    $stmt->execute([':pid' => $userId]);
    $totalPembelian = (int)$stmt->fetch()['c'];

    // 2. Ambil total belanja (Uang yang dikeluarkan)
    $stmt2 = $db->prepare("SELECT COALESCE(SUM(total_harga),0) AS s FROM penjualan WHERE pembeli_id = :pid");
    $stmt2->execute([':pid' => $userId]);
    $totalBelanja = (float)$stmt2->fetch()['s'];

    // 3. Produk tersedia di gudang
    $produkTersedia = (int)$db->query("SELECT COUNT(*) AS c FROM stok_gudang WHERE jumlah > 0")->fetch()['c'];
} catch (PDOException $e) {
    // Jika ada error database, set nilai ke 0 agar halaman tidak rusak
    $totalPembelian = $totalBelanja = $produkTersedia = 0;
}

$pageTitle = 'Dashboard Pembeli';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?> - TaniModern</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background-color: #f8fafc;
        }
        .card-hover { transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
        .card-hover:hover { transform: translateY(-5px); }
        .glass-effect { background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(10px); }
    </style>
</head>
<body class="text-slate-800">

    <nav class="sticky top-0 z-50 glass-effect border-b border-slate-200/60 px-6 py-4">
        <div class="max-w-6xl mx-auto flex justify-between items-center">
            <div class="flex items-center gap-2">
                <div class="bg-indigo-600 p-2 rounded-xl shadow-lg shadow-indigo-200">
                    <i data-lucide="leaf" class="w-5 h-5 text-white"></i>
                </div>
                <span class="font-extrabold text-xl tracking-tight text-slate-900">Tani<span class="text-indigo-600">Modern</span></span>
            </div>
            <div class="flex items-center gap-4">
                <div class="hidden md:block text-right">
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Akses Pembeli</p>
                    <p class="text-sm font-bold text-slate-700"><?= htmlspecialchars($displayName) ?></p>
                </div>
                <div class="h-8 w-[1px] bg-slate-200 mx-2 hidden md:block"></div>
                <a href="logout.php" class="p-2.5 bg-rose-50 text-rose-600 rounded-xl hover:bg-rose-100 transition-colors shadow-sm" title="Keluar">
                    <i data-lucide="log-out" class="w-5 h-5"></i>
                </a>
            </div>
        </div>
    </nav>

    <main class="max-w-6xl mx-auto px-6 py-12">
        
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-12 gap-6">
            <div>
                <h1 class="text-4xl font-extrabold text-slate-900 tracking-tight mb-2">
                    Halo, <?= explode(' ', htmlspecialchars($displayName))[0] ?>! 👋
                </h1>
                <p class="text-lg text-slate-500 font-medium italic">"Dapatkan hasil bumi kualitas terbaik langsung dari sumbernya."</p>
            </div>
            <div class="flex items-center gap-3">
                <a href="riwayat_pembelian.php" class="px-6 py-3.5 bg-white border border-slate-200 text-slate-600 rounded-2xl font-bold hover:bg-slate-50 transition-all flex items-center gap-2 shadow-sm">
                    <i data-lucide="history" class="w-5 h-5"></i> Riwayat
                </a>
                <a href="daftar_produk.php" class="px-8 py-3.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-2xl font-bold shadow-xl shadow-indigo-200 transition-all flex items-center gap-2 transform active:scale-95">
                    <i data-lucide="shopping-cart" class="w-5 h-5"></i> Mulai Belanja
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
            <div class="bg-white p-7 rounded-[2.5rem] border border-slate-100 shadow-sm card-hover flex items-center gap-6">
                <div class="w-16 h-16 bg-emerald-50 text-emerald-600 rounded-2xl flex items-center justify-center">
                    <i data-lucide="package-search" class="w-8 h-8"></i>
                </div>
                <div>
                    <p class="text-xs font-black text-slate-400 uppercase tracking-[0.2em] mb-1">Stok Tersedia</p>
                    <h3 class="text-3xl font-extrabold text-slate-800"><?= $produkTersedia ?> <span class="text-base font-medium text-slate-400">Jenis</span></h3>
                </div>
            </div>

            <div class="bg-white p-7 rounded-[2.5rem] border border-slate-100 shadow-sm card-hover flex items-center gap-6">
                <div class="w-16 h-16 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center">
                    <i data-lucide="shopping-bag" class="w-8 h-8"></i>
                </div>
                <div>
                    <p class="text-xs font-black text-slate-400 uppercase tracking-[0.2em] mb-1">Transaksi Anda</p>
                    <h3 class="text-3xl font-extrabold text-slate-800"><?= $totalPembelian ?> <span class="text-base font-medium text-slate-400">Kali</span></h3>
                </div>
            </div>

            <div class="bg-white p-7 rounded-[2.5rem] border border-slate-100 shadow-sm card-hover flex items-center gap-6">
                <div class="w-16 h-16 bg-amber-50 text-amber-600 rounded-2xl flex items-center justify-center">
                    <i data-lucide="banknote" class="w-8 h-8"></i>
                </div>
                <div>
                    <p class="text-xs font-black text-slate-400 uppercase tracking-[0.2em] mb-1">Total Belanja</p>
                    <h3 class="text-2xl font-extrabold text-slate-800">
                        <span class="text-sm font-bold text-amber-600/50 mr-0.5">Rp</span><?= number_format($totalBelanja, 0, ',', '.') ?>
                    </h3>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-5 gap-8">
            <div class="lg:col-span-3 bg-slate-900 rounded-[3rem] p-10 text-white relative overflow-hidden shadow-2xl">
                <div class="absolute -right-10 -top-10 w-64 h-64 bg-indigo-500/10 rounded-full blur-3xl"></div>
                
                <h2 class="text-2xl font-bold mb-8 flex items-center gap-3">
                    <span class="w-10 h-10 bg-indigo-500/20 border border-indigo-500/30 rounded-xl flex items-center justify-center text-indigo-400">
                        <i data-lucide="book-open" class="w-5 h-5"></i>
                    </span>
                    Panduan Cepat
                </h2>
                
                <div class="space-y-8">
                    <div class="flex gap-6">
                        <div class="flex-none w-12 h-12 rounded-2xl bg-slate-800 border border-slate-700 flex items-center justify-center font-bold text-indigo-400">1</div>
                        <div>
                            <h4 class="font-bold text-lg mb-1">Pilih Komoditas</h4>
                            <p class="text-slate-400 text-sm leading-relaxed">Buka menu belanja dan pilih produk hasil panen yang sudah melalui verifikasi kualitas gudang.</p>
                        </div>
                    </div>
                    <div class="flex gap-6">
                        <div class="flex-none w-12 h-12 rounded-2xl bg-slate-800 border border-slate-700 flex items-center justify-center font-bold text-indigo-400">2</div>
                        <div>
                            <h4 class="font-bold text-lg mb-1">Lakukan Pembayaran</h4>
                            <p class="text-slate-400 text-sm leading-relaxed">Sistem akan mengunci stok untuk Anda. Segera lakukan pembayaran agar pesanan diproses.</p>
                        </div>
                    </div>
                    <div class="flex gap-6">
                        <div class="flex-none w-12 h-12 rounded-2xl bg-slate-800 border border-slate-700 flex items-center justify-center font-bold text-indigo-400">3</div>
                        <div>
                            <h4 class="font-bold text-lg mb-1">Pengambilan Barang</h4>
                            <p class="text-slate-400 text-sm leading-relaxed">Bawa bukti transaksi ke gudang pusat untuk serah terima barang fisik.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-2 flex flex-col gap-6">
                <div class="bg-indigo-600 rounded-[3rem] p-8 text-white flex-1 flex flex-col justify-between relative overflow-hidden shadow-xl shadow-indigo-100 group">
                    <div class="relative z-10">
                        <h3 class="text-2xl font-bold mb-3">Update Stok!</h3>
                        <p class="text-indigo-100/80 text-sm leading-relaxed mb-6">Beberapa petani baru saja menyetorkan hasil panen Padi dan Jagung pagi ini.</p>
                        <a href="daftar_produk.php" class="bg-white/10 hover:bg-white/20 border border-white/20 px-6 py-3 rounded-xl inline-flex items-center gap-2 transition-all font-bold">
                            Cek Sekarang <i data-lucide="arrow-right" class="w-4 h-4"></i>
                        </a>
                    </div>
                    <i data-lucide="trending-up" class="absolute -right-4 -bottom-4 w-32 h-32 text-white/10 group-hover:scale-110 transition-transform"></i>
                </div>
                
                <div class="bg-white border border-slate-200 rounded-[2.5rem] p-8 shadow-sm flex items-center justify-between card-hover">
                    <div class="flex items-center gap-4">
                        <div class="w-14 h-14 bg-slate-50 border border-slate-100 rounded-2xl flex items-center justify-center text-indigo-600">
                            <i data-lucide="file-text" class="w-7 h-7"></i>
                        </div>
                        <div>
                            <h4 class="text-slate-800 font-bold">Laporan Belanja</h4>
                            <p class="text-slate-400 text-[10px] font-black uppercase tracking-widest">Unduh Invoice</p>
                        </div>
                    </div>
                    <a href="riwayat_pembelian.php" class="w-12 h-12 bg-slate-900 text-white rounded-2xl flex items-center justify-center hover:bg-indigo-600 transition-colors shadow-lg shadow-slate-200">
                        <i data-lucide="chevron-right" class="w-5 h-5"></i>
                    </a>
                </div>
            </div>
        </div>

    </main>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>