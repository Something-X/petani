<?php
// ============================================
// pages/admin/penjualan.php  —  Laporan Penjualan
// ============================================
define('ROOT_PATH', dirname(dirname(dirname(__FILE__))));
require_once ROOT_PATH . '/config/constants.php';
require_once ROOT_PATH . '/config/db.php';
require_once ROOT_PATH . '/config/auth.php';

requireAuth('admin');

$db = getDB();

// ---------- Ambil semua penjualan ----------
$penjualans = $db->query(
    "SELECT pj.*, u.nama AS nama_pembeli, sg.komoditas
     FROM penjualan pj
     JOIN users u        ON u.id  = pj.pembeli_id
     JOIN stok_gudang sg ON sg.id = pj.stok_id
     ORDER BY pj.created_at DESC"
)->fetchAll();

// ---------- Total Pendapatan ----------
$totalPendapatan = (float)$db->query(
    "SELECT COALESCE(SUM(total_harga), 0) AS total FROM penjualan"
)->fetch()['total'];

// ---------- Tampilan ----------
$pageTitle = 'Penjualan';
require_once ROOT_PATH . '/includes/header.php';
?>

<h4 class="mb-3"><i class="bi bi-receipt"></i> Daftar Penjualan</h4>

<!-- Total Pendapatan -->
<div class="alert alert-success d-flex align-items-center mb-4" role="alert">
    <i class="bi bi-cash-coin fs-4 me-3"></i>
    <div>
        <strong>Total Pendapatan</strong><br/>
        <span class="fs-5">Rp <?= number_format($totalPendapatan, 0, ',', '.') ?></span>
    </div>
</div>

<!-- Tabel -->
<div class="card">
    <div class="card-header">
        <i class="bi bi-table"></i> Riwayat Penjualan
        <span class="badge bg-white text-dark ms-2"><?= count($penjualans) ?> transaksi</span>
    </div>
    <div class="card-body table-responsive">
        <?php if (empty($penjualans)): ?>
            <p class="text-muted text-center py-3">Belum ada transaksi penjualan.</p>
        <?else: ?>
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Pembeli</th>
                        <th>Komoditas</th>
                        <th>Jumlah (kg)</th>
                        <th>Total Harga (Rp)</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; foreach ($penjualans as $pj): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($pj['nama_pembeli']) ?></td>
                        <td><?= htmlspecialchars($pj['komoditas']) ?></td>
                        <td><?= number_format($pj['jumlah'], 1) ?></td>
                        <td>Rp <?= number_format($pj['total_harga'], 0, ',', '.') ?></td>
                        <td><?= date('d-m-Y', strtotime($pj['tanggal'])) ?></td>
                    </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>

<?php require_once ROOT_PATH . '/includes/footer.php'; ?>
