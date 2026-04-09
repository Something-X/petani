<?php
// ============================================
// pages/admin/stok_gudang.php
// ============================================
define('ROOT_PATH', dirname(dirname(dirname(__FILE__))));
require_once ROOT_PATH . '/config/constants.php';
require_once ROOT_PATH . '/config/db.php';
require_once ROOT_PATH . '/config/auth.php';

requireAuth('admin');

$db = getDB();

// ---------- Edit Harga (POST) ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_stok'])) {
    $stokId = (int)($_POST['stok_id'] ?? 0);
    $harga  = (float)($_POST['harga'] ?? 0);

    if ($stokId > 0 && $harga >= 0) {
        $db->prepare("UPDATE stok_gudang SET harga = :harga WHERE id = :id")
           ->execute([':harga' => $harga, ':id' => $stokId]);
        $_SESSION['flash_success'] = 'Harga stok #' . $stokId . ' berhasil diperbarui.';
    }
    header("Location: " . BASE_URL . "pages/admin/stok_gudang.php");
    exit;
}

// ---------- Hapus Stok (POST) ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['hapus_stok'])) {
    $stokId = (int)($_POST['stok_id'] ?? 0);
    if ($stokId > 0) {
        $db->prepare("DELETE FROM stok_gudang WHERE id = :id")->execute([':id' => $stokId]);
        $_SESSION['flash_success'] = 'Stok #' . $stokId . ' berhasil dihapus.';
    }
    header("Location: " . BASE_URL . "pages/admin/stok_gudang.php");
    exit;
}

// ---------- Ambil semua stok ----------
$stoks = $db->query(
    "SELECT sg.*, p.petani_id, u.nama AS nama_petani
     FROM stok_gudang sg
     JOIN panen u2 ON u2.id = sg.panen_id
     JOIN users u  ON u.id  = u2.petani_id
     ORDER BY sg.created_at DESC"
)->fetchAll();

// ---------- Tampilan ----------
$pageTitle = 'Stok Gudang';
require_once ROOT_PATH . '/includes/header.php';
?>

<h4 class="mb-3"><i class="bi bi-archive"></i> Kelola Stok Gudang</h4>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-table"></i> Daftar Stok</span>
        <span class="badge bg-white text-dark"><?= count($stoks) ?> item</span>
    </div>
    <div class="card-body table-responsive">
        <?php if (empty($stoks)): ?>
            <p class="text-muted text-center py-3">Gudang kosong.</p>
        <?else: ?>
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Komoditas</th>
                        <th>Dari Petani</th>
                        <th>Stok (kg)</th>
                        <th>Harga / kg (Rp)</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; foreach ($stoks as $s): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($s['komoditas']) ?></td>
                        <td><?= htmlspecialchars($s['nama_petani']) ?></td>
                        <td><?= number_format($s['jumlah'], 1) ?></td>
                        <td>
                            <!-- Inline edit harga -->
                            <form method="POST" action="<?= BASE_URL ?>pages/admin/stok_gudang.php"
                                  class="d-flex align-items-center gap-1">
                                <input type="hidden" name="edit_stok" value="1"/>
                                <input type="hidden" name="stok_id"   value="<?= $s['id'] ?>"/>
                                <input type="number" name="harga"
                                       class="form-control form-control-sm" style="width:100px;"
                                       value="<?= number_format($s['harga'], 0, '.', '') ?>"
                                       min="0" step="1000" required />
                                <button type="submit" class="btn btn-success btn-sm">
                                    <i class="bi bi-floppy"></i>
                                </button>
                            </form>
                        </td>
                        <td>
                            <!-- Hapus -->
                            <form method="POST" action="<?= BASE_URL ?>pages/admin/stok_gudang.php"
                                  class="d-inline"
                                  onsubmit="return confirm('Hapus stok ini? Aksi tidak bisa dibatalkan.')">
                                <input type="hidden" name="hapus_stok" value="1"/>
                                <input type="hidden" name="stok_id"    value="<?= $s['id'] ?>"/>
                                <button type="submit" class="btn btn-danger btn-sm">
                                    <i class="bi bi-trash"></i> Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>

<?php require_once ROOT_PATH . '/includes/footer.php'; ?>
