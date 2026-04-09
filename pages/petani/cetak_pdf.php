<?php
// Definisikan ROOT_PATH terlebih dahulu
define('ROOT_PATH', dirname(dirname(dirname(__FILE__))));

// Gunakan ROOT_PATH untuk memanggil autoload
if (file_exists(ROOT_PATH . '/vendor/autoload.php')) {
    require_once ROOT_PATH . '/vendor/autoload.php';
} else {
    die("Folder 'vendor' tidak ditemukan! Anda harus menjalankan 'composer require dompdf/dompdf' di terminal proyek.");
}

use Dompdf\Dompdf;
use Dompdf\Options;

// 1. Ambil data (Logika yang sama dengan halaman detail Anda)
define('ROOT_PATH', dirname(dirname(dirname(__FILE__))));
require_once ROOT_PATH . '/config/db.php';
require_once ROOT_PATH . '/config/auth.php';
requireAuth('petani');

$db = getDB();
$userId = (int)$_SESSION['user_id'];
$panenId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = $db->prepare("SELECT * FROM panen WHERE id = :id AND petani_id = :pid");
$stmt->execute([':id' => $panenId, ':pid' => $userId]);
$data = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$data) die("Data tidak ditemukan.");

// 2. Siapkan Konten HTML untuk PDF (Gunakan CSS inline agar lebih stabil di PDF)
$html = '
<div style="font-family: sans-serif; padding: 20px; border: 1px solid #eee;">
    <h2 style="text-align: center; color: #333;">BUKTI SETORAN PANEN</h2>
    <p style="text-align: center; font-size: 12px; color: #666;">ID Transaksi: #TM-' . str_pad($data['id'], 5, '0', STR_PAD_LEFT) . '</p>
    <hr>
    <table style="width: 100%; margin-top: 20px; border-collapse: collapse;">
        <tr>
            <td style="padding: 8px; color: #666;">Komoditas</td>
            <td style="padding: 8px; font-weight: bold;">' . htmlspecialchars($data['komoditas']) . '</td>
        </tr>
        <tr>
            <td style="padding: 8px; color: #666;">Total Berat</td>
            <td style="padding: 8px; font-weight: bold;">' . number_format($data['jumlah'], 1) . ' kg</td>
        </tr>
        <tr>
            <td style="padding: 8px; color: #666;">Tanggal Panen</td>
            <td style="padding: 8px; font-weight: bold;">' . date('d F Y', strtotime($data['tanggal_panen'])) . '</td>
        </tr>
        <tr>
            <td style="padding: 8px; color: #666;">Status</td>
            <td style="padding: 8px; font-weight: bold; text-transform: uppercase;">' . $data['status'] . '</td>
        </tr>
    </table>
    <div style="margin-top: 30px; padding: 15px; background: #f9f9f9; border-radius: 5px;">
        <small style="color: #888;">Catatan Admin:</small><br>
        <p style="font-style: italic;">"' . ($data['catatan'] ?: 'Tidak ada catatan.') . '"</p>
    </div>
    <div style="margin-top: 50px; text-align: right;">
        <p style="font-size: 12px;">Dicetak pada: ' . date('d/m/Y H:i') . '</p>
    </div>
</div>';

// 3. Inisialisasi Dompdf
$options = new Options();
$options->set('isHtml5ParserEnabled', true);
$dompdf = new Dompdf($options);

$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();

// 4. Output ke Browser (Download)
$dompdf->stream("Bukti_Setoran_".$panenId.".pdf", array("Attachment" => 1));