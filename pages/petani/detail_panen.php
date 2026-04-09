<?php
define('ROOT_PATH', dirname(dirname(dirname(__FILE__))));
require_once ROOT_PATH . '/config/constants.php';
require_once ROOT_PATH . '/config/db.php';
require_once ROOT_PATH . '/config/auth.php';

requireAuth('petani');

$db = getDB();
$userId = (int) $_SESSION['user_id'];
$panenId = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$stmt = $db->prepare("SELECT * FROM panen WHERE id = :id AND petani_id = :pid");
$stmt->execute([':id' => $panenId, ':pid' => $userId]);
$data = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$data) {
    die("Data tidak ditemukan.");
}

// Konfigurasi Warna & Ikon berdasarkan status
$statusConfig = [
    'menunggu' => ['color' => 'amber', 'icon' => 'clock', 'label' => 'Menunggu Verifikasi'],
    'diterima' => ['color' => 'emerald', 'icon' => 'check-circle', 'label' => 'Setoran Disetujui'],
    'ditolak' => ['color' => 'rose', 'icon' => 'x-circle', 'label' => 'Setoran Ditolak']
];

$conf = $statusConfig[$data['status']] ?? ['color' => 'slate', 'icon' => 'help-circle', 'label' => 'Unknown'];
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Setoran #<?= $data['id'] ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px);
        }
    </style>
</head>

<body class="bg-[#f8fafc] text-slate-900 antialiased">

    <div class="max-w-xl mx-auto min-h-screen flex flex-col py-10 px-4">

        <div class="flex items-center justify-between mb-8">
            <a href="dashboard.php"
                class="group flex items-center gap-2 text-slate-500 hover:text-emerald-600 transition-all font-bold text-sm">
                <div class="p-2 rounded-full group-hover:bg-emerald-50 transition-colors">
                    <i data-lucide="arrow-left" class="w-5 h-5"></i>
                </div>
                Kembali
            </a>

            <div class="text-right">
                <p class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">ID Transaksi</p>
                <p class="font-mono font-bold text-slate-700">#TM-<?= str_pad($data['id'], 5, '0', STR_PAD_LEFT) ?></p>
            </div>
        </div>

        <div
            class="bg-white rounded-[2.5rem] shadow-[0_20px_50px_rgba(0,0,0,0.04)] border border-slate-100 overflow-hidden relative">

            <div class="bg-<?= $conf['color'] ?>-500 p-10 text-white relative overflow-hidden">
                <div class="relative z-10">
                    <div
                        class="w-12 h-12 bg-white/20 backdrop-blur-md rounded-2xl flex items-center justify-center mb-4">
                        <i data-lucide="<?= $conf['icon'] ?>" class="w-7 h-7 text-white"></i>
                    </div>
                    <h1 class="text-2xl font-extrabold tracking-tight"><?= $conf['label'] ?></h1>
                    <p class="text-white/80 text-sm font-medium">Update terakhir:
                        <?= date('d M Y, H:i', strtotime($data['created_at'])) ?>
                    </p>
                </div>
                <div class="absolute -right-10 -bottom-10 w-40 h-40 bg-white/10 rounded-full blur-3xl"></div>
            </div>

            <div class="p-8 md:p-10">
                <div class="grid grid-cols-2 gap-8 mb-10">
                    <div>
                        <span
                            class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Komoditas</span>
                        <div class="flex items-center gap-2">
                            <span class="p-1.5 bg-emerald-50 text-emerald-600 rounded-lg">
                                <i data-lucide="leaf" class="w-4 h-4"></i>
                            </span>
                            <span
                                class="text-lg font-bold text-slate-800"><?= htmlspecialchars($data['komoditas']) ?></span>
                        </div>
                    </div>
                    <div>
                        <span class="block text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Total
                            Berat</span>
                        <div class="flex items-baseline gap-1">
                            <span
                                class="text-2xl font-black text-slate-800"><?= number_format($data['jumlah'], 1) ?></span>
                            <span class="text-sm font-bold text-slate-500">kg</span>
                        </div>
                    </div>
                </div>

                <div class="space-y-6">
                    <div
                        class="flex items-center justify-between p-4 rounded-2xl bg-slate-50/50 border border-slate-100">
                        <div class="flex items-center gap-3">
                            <i data-lucide="calendar" class="w-5 h-5 text-slate-400"></i>
                            <span class="text-sm font-semibold text-slate-600">Tanggal Panen</span>
                        </div>
                        <span
                            class="text-sm font-bold text-slate-800"><?= date('l, d F Y', strtotime($data['tanggal_panen'])) ?></span>
                    </div>

                    <div class="relative group">
                        <div
                            class="absolute -inset-1 bg-gradient-to-r from-<?= $conf['color'] ?>-100 to-transparent rounded-3xl blur opacity-25">
                        </div>
                        <div class="relative bg-white border border-slate-100 rounded-2xl p-6">
                            <div class="flex items-center gap-2 mb-3">
                                <i data-lucide="message-circle" class="w-4 h-4 text-<?= $conf['color'] ?>-500"></i>
                                <h3 class="text-xs font-black uppercase tracking-widest text-slate-400">Catatan Admin
                                </h3>
                            </div>
                            <p class="text-slate-600 leading-relaxed text-sm italic font-medium">
                                "<?= !empty($data['catatan']) ? htmlspecialchars($data['catatan']) : 'Belum ada pesan tambahan untuk laporan ini.' ?>"
                            </p>
                        </div>
                    </div>
                </div>
                <a href="cetak_pdf.php?id=<?= $data['id'] ?>" target="_blank"
                    class="mt-8 flex items-center justify-center gap-2 text-emerald-600 hover:text-emerald-700 text-xs font-bold transition-all border border-emerald-100 bg-emerald-50 py-3 rounded-xl">
                    <i data-lucide="file-text" class="w-4 h-4"></i> Unduh Bukti PDF (Struk)
                </a>

                <div class="mt-10 pt-8 border-t border-slate-100 text-center">
                    <p class="text-xs text-slate-400 font-medium italic">
                        Jika ada kesalahan data, silakan hubungi tim operasional gudang.
                    </p>
                </div>
            </div>
        </div>

        <button onclick="window.print()"
            class="mt-8 flex items-center justify-center gap-2 text-slate-400 hover:text-slate-600 text-xs font-bold transition-all">
            <i data-lucide="printer" class="w-4 h-4"></i> Cetak Bukti Setoran
        </button>
    </div>

    <script>lucide.createIcons();</script>
</body>

</html>