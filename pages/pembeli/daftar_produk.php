<?php
define('ROOT_PATH', dirname(dirname(dirname(__FILE__))));
require_once ROOT_PATH . '/config/constants.php';
require_once ROOT_PATH . '/config/db.php';
require_once ROOT_PATH . '/config/auth.php';

requireAuth('pembeli');
$db = getDB();

// ---------- Proses Pembelian (POST) ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stokId      = (int)($_POST['stok_id']  ?? 0);
    $jumlahBeli  = (float)($_POST['jumlah'] ?? 0);

    if ($stokId <= 0 || $jumlahBeli <= 0) {
        $_SESSION['flash_error'] = 'Jumlah pembelian tidak valid.';
        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    }

    $db->beginTransaction();
    try {
        $stokStmt = $db->prepare("SELECT * FROM stok_gudang WHERE id = :id FOR UPDATE");
        $stokStmt->execute([':id' => $stokId]);
        $stok = $stokStmt->fetch();

        if (!$stok) throw new Exception('Produk sudah tidak tersedia.');
        if ($stok['jumlah'] < $jumlahBeli) {
            throw new Exception('Stok tidak mencukupi. Sisa: ' . $stok['jumlah'] . ' kg.');
        }

        $totalHarga = $jumlahBeli * $stok['harga'];
        
        $db->prepare("UPDATE stok_gudang SET jumlah = jumlah - :jml WHERE id = :id")
           ->execute([':jml' => $jumlahBeli, ':id' => $stokId]);

        $db->prepare("INSERT INTO penjualan (pembeli_id, stok_id, jumlah, total_harga, tanggal) VALUES (:pid, :sid, :jml, :total, :tgl)")
           ->execute([
                ':pid'   => $_SESSION['user_id'],
                ':sid'   => $stokId,
                ':jml'   => $jumlahBeli,
                ':total' => $totalHarga,
                ':tgl'   => date('Y-m-d')
           ]);

        $db->commit();
        $_SESSION['flash_success'] = "Berhasil membeli " . htmlspecialchars($stok['komoditas']) . "! Total: Rp " . number_format($totalHarga, 0, ',', '.');
    } catch (Exception $e) {
        $db->rollBack();
        $_SESSION['flash_error'] = $e->getMessage();
    }
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

$produk = $db->query("SELECT * FROM stok_gudang WHERE jumlah > 0 ORDER BY komoditas ASC")->fetchAll();
$pageTitle = 'Katalog Produk';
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
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #fbfcfd; }
        .product-card:hover .buy-button { transform: translateY(0); opacity: 1; }
    </style>
</head>
<body class="pb-20">

    <div class="max-w-7xl mx-auto px-4 py-10">
        
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-10 gap-4">
            <div>
                <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Katalog Komoditas</h1>
                <p class="text-slate-500 mt-1">Hasil tani terbaik langsung dari gudang pusat.</p>
            </div>
            <div class="flex items-center gap-2 text-sm font-medium text-slate-600 bg-white px-4 py-2 rounded-full border border-slate-100 shadow-sm">
                <i data-lucide="info" class="w-4 h-4 text-emerald-500"></i>
                Stok diperbarui secara real-time
            </div>
        </div>

        <?php if (empty($produk)): ?>
            <div class="bg-white rounded-[2.5rem] p-20 text-center border border-dashed border-slate-200">
                <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i data-lucide="package-search" class="w-10 h-10 text-slate-300"></i>
                </div>
                <h3 class="text-xl font-bold text-slate-800">Gudang Kosong</h3>
                <p class="text-slate-500">Belum ada komoditas yang tersedia saat ini. Kembali lagi nanti!</p>
            </div>
        <?php else: ?>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
            <?php foreach ($produk as $p): ?>
            <div class="product-card bg-white rounded-[2rem] border border-slate-100 overflow-hidden shadow-sm hover:shadow-xl hover:shadow-emerald-900/5 transition-all duration-300 flex flex-col">
                
                <div class="relative h-48 bg-gradient-to-br from-emerald-50 to-teal-50 flex items-center justify-center">
                    <div class="absolute top-4 right-4 bg-white/80 backdrop-blur-md px-3 py-1 rounded-full text-[10px] font-bold text-emerald-700 uppercase tracking-widest border border-emerald-100">
                        Fresh Stock
                    </div>
                    <i data-lucide="leaf" class="w-16 h-16 text-emerald-600/20 absolute"></i>
                    <div class="text-center relative z-10">
                        <span class="text-5xl drop-shadow-sm">🌾</span>
                        <h3 class="mt-2 text-lg font-bold text-slate-800 italic"><?= htmlspecialchars($p['komoditas']) ?></h3>
                    </div>
                </div>

                <div class="p-6 flex flex-col flex-1">
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-tighter">Harga Satuan</p>
                            <p class="text-xl font-extrabold text-emerald-600">Rp <?= number_format($p['harga'], 0, ',', '.') ?><span class="text-xs font-medium text-slate-400">/kg</span></p>
                        </div>
                        <div class="text-right">
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-tighter text-right">Tersedia</p>
                            <p class="text-sm font-bold text-slate-700"><?= number_format($p['jumlah'], 1) ?> kg</p>
                        </div>
                    </div>

                    <form method="POST" class="mt-auto space-y-3">
                        <input type="hidden" name="stok_id" value="<?= $p['id'] ?>">
                        
                        <div class="relative group">
                            <input type="number" 
                                   name="jumlah" 
                                   step="0.1" 
                                   min="0.1" 
                                   max="<?= $p['jumlah'] ?>" 
                                   placeholder="0.0"
                                   required
                                   class="w-full bg-slate-50 border-none rounded-2xl py-3 pl-4 pr-12 text-sm font-bold focus:ring-2 focus:ring-emerald-500 transition-all outline-none"
                            >
                            <span class="absolute right-4 top-1/2 -translate-y-1/2 text-xs font-bold text-slate-400 uppercase">kg</span>
                        </div>

                        <button type="submit" 
                                onclick="return confirm('Konfirmasi pembelian <?= htmlspecialchars($p['komoditas']) ?>?')"
                                class="w-full bg-slate-900 hover:bg-emerald-600 text-white font-bold py-3.5 rounded-2xl transition-all duration-300 flex items-center justify-center gap-2 shadow-lg shadow-slate-200 hover:shadow-emerald-200 group">
                            <span>Beli Sekarang</span>
                            <i data-lucide="arrow-right" class="w-4 h-4 group-hover:translate-x-1 transition-transform"></i>
                        </button>
                    </form>
                </div>
            </div>
            <?php endforeach ?>
        </div>
        <?php endif; ?>

    </div>

    <?php if (isset($_SESSION['flash_success']) || isset($_SESSION['flash_error'])): ?>
    <div class="fixed bottom-8 left-1/2 -translate-x-1/2 z-50 animate-bounce">
        <div class="<?= isset($_SESSION['flash_success']) ? 'bg-emerald-600' : 'bg-rose-600' ?> text-white px-6 py-3 rounded-full shadow-2xl flex items-center gap-3">
            <i data-lucide="<?= isset($_SESSION['flash_success']) ? 'check-circle' : 'alert-circle' ?>" class="w-5 h-5"></i>
            <span class="text-sm font-bold"><?= $_SESSION['flash_success'] ?? $_SESSION['flash_error'] ?></span>
        </div>
    </div>
    <?php 
        unset($_SESSION['flash_success'], $_SESSION['flash_error']); 
    endif; 
    ?>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>