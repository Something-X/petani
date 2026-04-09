<?php
// ============================================
// pages/admin/laporan.php  —  Laporan Stok & Penjualan
// ============================================
define('ROOT_PATH', dirname(dirname(dirname(__FILE__))));
require_once ROOT_PATH . '/config/constants.php';
require_once ROOT_PATH . '/config/db.php';
require_once ROOT_PATH . '/config/auth.php';

requireAuth('admin');

$db = getDB();

// ---------- Laporan Stok per Komoditas ----------
$lapStok = $db->query(
    "SELECT komoditas,
            COUNT(*)                    AS jumlah_lot,
            SUM(jumlah)                 AS total_kg,
            AVG(harga)                  AS avg_harga
     FROM stok_gudang
     GROUP BY komoditas
     ORDER BY total_kg DESC"
)->fetchAll();

// ---------- Laporan Penjualan per Komoditas ----------
$lapPenjualan = $db->query(
    "SELECT sg.komoditas,
            COUNT(pj.id)               AS jumlah_transaksi,
            SUM(pj.jumlah)             AS total_kg_dijual,
            SUM(pj.total_harga)        AS total_pendapatan
     FROM penjualan pj
     JOIN stok_gudang sg ON sg.id = pj.stok_id
     GROUP BY sg.komoditas
     ORDER BY total_pendapatan DESC"
)->fetchAll();

// ---------- Ringkasan ----------
$totalSetoran  = (int)$db->query("SELECT COUNT(*) AS c FROM panen")->fetch()['c'];
$totalDiterima = (int)$db->query("SELECT COUNT(*) AS c FROM panen WHERE status='diterima'")->fetch()['c'];
$totalDitolak  = (int)$db->query("SELECT COUNT(*) AS c FROM panen WHERE status='ditolak'")->fetch()['c'];

// ---------- Tampilan ----------
$pageTitle = 'Laporan';
require_once ROOT_PATH . '/includes/header.php';
?>

<h4 class="mb-4"><i class="bi bi-bar-chart"></i> Laporan Sistem</h4>

<!-- Ringkasan Setoran -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card text-center p-3">
            <div class="text-muted small mb-1">Total Setoran Masuk</div>
            <div class="fs-4 fw-bold text-success"><?= $totalSetoran ?></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-center p-3">
            <div class="text-muted small mb-1">Diterima</div>
            <div class="fs-4 fw-bold text-primary"><?= $totalDiterima ?></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-center p-3">
            <div class="text-muted small mb-1">Ditolak</div>
            <div class="fs-4 fw-bold text-danger"><?= $totalDitolak ?></div>
        </div>
    </div>
</div>

<!-- ===== Laporan Stok ===== -->
<div class="card mb-4">
    <div class="card-header">
        <i class="bi bi-archive"></i> Laporan Stok Gudang (per Komoditas)
    </div>
    <div class="card-body table-responsive">
        <?php if (empty($lapStok)): ?>
            <p class="text-muted text-center py-2">Tidak ada data stok.</p>
        <?else: ?>
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Komoditas</th>
                        <th>Jumlah Lot</th>
                        <th>Total Stok (kg)</th>
                        <th>Harga Rata-Rata / kg (Rp)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; foreach ($lapStok as $s): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($s['komoditas']) ?></td>
                        <td><?= $s['jumlah_lot'] ?></td>
                        <td><?= number_format($s['total_kg'], 1) ?></td>
                        <td>Rp <?= number_format($s['avg_harga'], 0, ',', '.') ?></td>
                    </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>

<!-- ===== Laporan Penjualan ===== -->
<div class="card">
    <div class="card-header">
        <i class="bi bi-receipt"></i> Laporan Penjualan (per Komoditas)
    </div>
    <div class="card-body table-responsive">
        <?php if (empty($lapPenjualan)): ?>
            <p class="text-muted text-center py-2">Belum ada penjualan.</p>
        <?else: ?>
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Komoditas</th>
                        <th>Transaksi</th>
                        <th>Total Dijual (kg)</th>
                        <th>Total Pendapatan (Rp)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; foreach ($lapPenjualan as $p): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($p['komoditas']) ?></td>
                        <td><?= $p['jumlah_transaksi'] ?></td>
                        <td><?= number_format($p['total_kg_dijual'], 1) ?></td>
                        <td>Rp <?= number_format($p['total_pendapatan'], 0, ',', '.') ?></td>
                    </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>

<?php require_once ROOT_PATH . '/includes/footer.php'; ?>
