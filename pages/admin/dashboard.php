<?php
// ============================================
// pages/admin/dashboard.php
// ============================================
define('ROOT_PATH', dirname(dirname(dirname(__FILE__))));
require_once ROOT_PATH . '/config/constants.php';
require_once ROOT_PATH . '/config/db.php';
require_once ROOT_PATH . '/config/auth.php';

requireAuth('admin');

$db = getDB();

// ---------- Statistik ----------
$menunggu = (int)$db->query("SELECT COUNT(*) AS c FROM panen WHERE status='menunggu'")->fetch()['c'];
$totalStok = (float)$db->query("SELECT COALESCE(SUM(jumlah),0) AS s FROM stok_gudang")->fetch()['s'];
$totalPenjualan = (int)$db->query("SELECT COUNT(*) AS c FROM penjualan")->fetch()['c'];
$totalPendapatan = (float)$db->query("SELECT COALESCE(SUM(total_harga),0) AS s FROM penjualan")->fetch()['s'];

// ---------- Setoran terbaru (5) ----------
$recentPanen = $db->query(
    "SELECT p.*, u.nama AS nama_petani
     FROM panen p
     JOIN users u ON u.id = p.petani_id
     ORDER BY p.created_at DESC LIMIT 5"
)->fetchAll();

// ---------- Tampilan ----------
$pageTitle = 'Dashboard Admin';
require_once ROOT_PATH . '/includes/header.php';
?>

<h4 class="mb-4"><i class="bi bi-speedometer2"></i> Dashboard Admin / Gudang</h4>

<!-- Stat Cards -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="stat-card stat-orange">
            <div class="stat-number"><?= $menunggu ?></div>
            <div class="stat-label">Menunggu Validasi</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card stat-green">
            <div class="stat-number"><?= number_format($totalStok, 1) ?></div>
            <div class="stat-label">Stok Gudang (kg)</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card stat-blue">
            <div class="stat-number"><?= $totalPenjualan ?></div>
            <div class="stat-label">Total Penjualan</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card stat-red">
            <div class="stat-number"><?= number_format($totalPendapatan, 0, ',', '.') ?></div>
            <div class="stat-label">Pendapatan (Rp)</div>
        </div>
    </div>
</div>

<!-- Setoran Terbaru -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-clock-history"></i> Setoran Terbaru</span>
        <a href="<?= BASE_URL ?>pages/admin/validasi_panen.php" class="btn btn-sm btn-outline-light">
            Lihat Semua →
        </a>
    </div>
    <div class="card-body table-responsive">
        <?php if (empty($recentPanen)): ?>
            <p class="text-muted text-center">Tidak ada setoran.</p>
        <?else: ?>
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Petani</th>
                        <th>Komoditas</th>
                        <th>Jumlah (kg)</th>
                        <th>Tgl Panen</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recentPanen as $p): ?>
                    <tr>
                        <td><?= htmlspecialchars($p['nama_petani']) ?></td>
                        <td><?= htmlspecialchars($p['komoditas']) ?></td>
                        <td><?= number_format($p['jumlah'], 1) ?></td>
                        <td><?= date('d-m-Y', strtotime($p['tanggal_panen'])) ?></td>
                        <td>
                            <span class="badge badge-<?= $p['status'] ?>">
                                <?= ucfirst($p['status']) ?>
                            </span>
                        </td>
                    </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>

<?php require_once ROOT_PATH . '/includes/footer.php'; ?>
