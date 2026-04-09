<?php
define('ROOT_PATH', dirname(dirname(dirname(__FILE__))));
require_once ROOT_PATH . '/config/constants.php';
require_once ROOT_PATH . '/config/db.php';
require_once ROOT_PATH . '/config/auth.php';

requireAuth('petani');

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $komoditas     = trim($_POST['komoditas']     ?? '');
    $jumlah        = $_POST['jumlah']             ?? '';
    $tanggal_panen = trim($_POST['tanggal_panen'] ?? '');

    // Validasi
    if ($komoditas === '') $errors[] = 'Jenis komoditas wajib diisi.';
    if ($jumlah === '' || !is_numeric($jumlah) || (float)$jumlah <= 0) $errors[] = 'Jumlah harus angka positif.';
    if ($tanggal_panen === '' || !strtotime($tanggal_panen)) $errors[] = 'Tanggal panen tidak valid.';

    if (empty($errors)) {
        try {
            $db   = getDB();
            $stmt = $db->prepare("INSERT INTO panen (petani_id, komoditas, jumlah, tanggal_panen, status) VALUES (:pid, :kom, :jml, :tgl, 'menunggu')");
            $stmt->execute([
                ':pid' => $_SESSION['user_id'],
                ':kom' => $komoditas,
                ':jml' => (float)$jumlah,
                ':tgl' => $tanggal_panen,
            ]);

            // Pesan sukses untuk ditampilkan di dashboard
            $_SESSION['flash_success'] = 'Setoran panen berhasil terkirim!';
            
            // REDIRECT KE DASHBOARD
            header("Location: dashboard.php");
            exit;
        } catch (PDOException $e) {
            $errors[] = "Terjadi kesalahan sistem: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Setor Panen - TaniModern</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .input-focus-effect:focus-within { transform: translateY(-2px); transition: all 0.2s ease; }
    </style>
</head>
<body class="bg-[#F8FAFC] min-h-screen">

    <div class="max-w-4xl mx-auto px-6 py-10">
        
        <div class="flex items-center gap-5 mb-10">
            <a href="dashboard.php" class="p-3 bg-white border border-slate-200 rounded-2xl hover:bg-slate-50 transition-all shadow-sm group">
                <i data-lucide="arrow-left" class="w-5 h-5 text-slate-500 group-hover:text-emerald-600 transition-colors"></i>
            </a>
            <div>
                <h1 class="text-2xl font-extrabold text-slate-900">Setor Hasil Panen</h1>
                <p class="text-slate-500 text-sm italic">Pastikan data yang dimasukkan sudah sesuai</p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-5 gap-8">
            
            <div class="lg:col-span-3">
                <div class="bg-white rounded-[2rem] shadow-sm border border-slate-100 p-8 relative overflow-hidden">
                    <div class="absolute top-0 left-0 w-full h-1 bg-emerald-500"></div>

                    <?php if (!empty($errors)): ?>
                    <div class="mb-6 p-4 bg-rose-50 border border-rose-100 text-rose-700 rounded-2xl flex gap-3">
                        <i data-lucide="alert-circle" class="w-5 h-5 shrink-0"></i>
                        <ul class="text-sm font-medium">
                            <?php foreach ($errors as $e): ?>
                                <li><?= htmlspecialchars($e) ?></li>
                            <?php endforeach ?>
                        </ul>
                    </div>
                    <?php endif; ?>

                    <form method="POST" class="space-y-6">
                        <div class="input-focus-effect">
                            <label class="block text-sm font-bold text-slate-700 mb-2 ml-1">Nama Komoditas</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400">
                                    <i data-lucide="sprout" class="w-5 h-5"></i>
                                </div>
                                <input type="text" name="komoditas" 
                                    class="w-full pl-12 pr-4 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 transition-all outline-none"
                                    placeholder="Contoh: Padi IR64"
                                    value="<?= htmlspecialchars($_POST['komoditas'] ?? '') ?>">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="input-focus-effect">
                                <label class="block text-sm font-bold text-slate-700 mb-2 ml-1">Berat (kg)</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400">
                                        <i data-lucide="scale" class="w-5 h-5"></i>
                                    </div>
                                    <input type="number" step="0.1" name="jumlah" 
                                        class="w-full pl-12 pr-12 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 transition-all outline-none"
                                        placeholder="0.0"
                                        value="<?= htmlspecialchars($_POST['jumlah'] ?? '') ?>">
                                    <div class="absolute inset-y-0 right-4 flex items-center pointer-events-none text-slate-400 font-bold text-xs uppercase">KG</div>
                                </div>
                            </div>

                            <div class="input-focus-effect">
                                <label class="block text-sm font-bold text-slate-700 mb-2 ml-1">Tanggal</label>
                                <div class="relative">
                                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400">
                                        <i data-lucide="calendar" class="w-5 h-5"></i>
                                    </div>
                                    <input type="date" name="tanggal_panen" 
                                        class="w-full pl-12 pr-4 py-4 bg-slate-50 border border-slate-200 rounded-2xl focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 transition-all outline-none text-slate-600"
                                        value="<?= htmlspecialchars($_POST['tanggal_panen'] ?? date('Y-m-d')) ?>">
                                </div>
                            </div>
                        </div>

                        <div class="pt-4 flex flex-col md:flex-row gap-4">
                            <button type="submit" class="flex-[2] bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-4 rounded-2xl shadow-lg shadow-emerald-100 transition-all transform active:scale-[0.98] flex items-center justify-center gap-2">
                                <i data-lucide="send" class="w-5 h-5"></i> Kirim Laporan
                            </button>
                            <a href="dashboard.php" class="flex-1 bg-white border border-slate-200 text-slate-500 font-bold py-4 rounded-2xl hover:bg-slate-50 transition-all text-center">
                                Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <div class="lg:col-span-2 space-y-6">
                <div class="bg-slate-900 rounded-[2rem] p-8 text-white relative overflow-hidden">
                    <div class="absolute top-0 right-0 p-4 opacity-10">
                        <i data-lucide="help-circle" class="w-24 h-24"></i>
                    </div>
                    
                    <h3 class="text-lg font-bold mb-6 flex items-center gap-2">
                        <i data-lucide="info" class="w-5 h-5 text-emerald-400"></i> Alur Verifikasi
                    </h3>
                    
                    <ul class="space-y-6">
                        <li class="flex gap-4">
                            <span class="w-6 h-6 rounded-full bg-emerald-500 text-slate-900 text-xs font-black flex items-center justify-center shrink-0">1</span>
                            <p class="text-sm text-slate-300 leading-relaxed">Data yang Anda kirim akan masuk ke sistem antrean <strong>Admin Gudang</strong>.</p>
                        </li>
                        <li class="flex gap-4">
                            <span class="w-6 h-6 rounded-full bg-slate-700 text-slate-400 text-xs font-black flex items-center justify-center shrink-0">2</span>
                            <p class="text-sm text-slate-300 leading-relaxed">Pihak gudang akan melakukan inspeksi fisik barang di lokasi.</p>
                        </li>
                        <li class="flex gap-4">
                            <span class="w-6 h-6 rounded-full bg-slate-700 text-slate-400 text-xs font-black flex items-center justify-center shrink-0">3</span>
                            <p class="text-sm text-slate-300 leading-relaxed">Status akan diperbarui di dashboard setelah verifikasi selesai.</p>
                        </li>
                    </ul>
                </div>

                <div class="p-6 border border-dashed border-slate-300 rounded-[2rem] flex items-center gap-4">
                    <div class="w-12 h-12 bg-emerald-100 text-emerald-600 rounded-xl flex items-center justify-center">
                        <i data-lucide="phone" class="w-6 h-6"></i>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Butuh Bantuan?</p>
                        <p class="text-sm font-bold text-slate-700">Hubungi Petugas Lapangan</p>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>