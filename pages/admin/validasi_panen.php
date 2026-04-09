<?php
// ============================================
// pages/admin/validasi_panen.php
// ============================================
define('ROOT_PATH', dirname(dirname(dirname(__FILE__))));
require_once ROOT_PATH . '/config/constants.php';
require_once ROOT_PATH . '/config/db.php';
require_once ROOT_PATH . '/config/auth.php';

requireAuth('admin');

$db = getDB();

// ---------- Proses Validasi (POST) ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $panenId = (int)($_POST['panen_id']  ?? 0);
    $action  = trim($_POST['action']     ?? '');   // 'diterima' | 'ditolak'
    $catatan = trim($_POST['catatan']    ?? '');

    if ($panenId > 0 && in_array($action, ['diterima', 'ditolak'])) {

        // Update status panen
        $stmt = $db->prepare(
            "UPDATE panen SET status = :status, catatan = :catatan WHERE id = :id AND status = 'menunggu'"
        );
        $stmt->execute([
            ':status'  => $action,
            ':catatan' => $catatan,
            ':id'      => $panenId,
        ]);

        // Jika DITERIMA → otomatis masuk stok gudang (harga default 0, admin bisa edit)
        if ($action === 'diterima') {
            $panen = $db->prepare("SELECT * FROM panen WHERE id = :id")->execute([':id' => $panenId]);
            $panen = $db->prepare("SELECT * FROM panen WHERE id = :id");
            $panen->execute([':id' => $panenId]);
            $row   = $panen->fetch();

            if ($row) {
                $db->prepare(
                    "INSERT INTO stok_gudang (panen_id, komoditas, jumlah, harga)
                     VALUES (:pid, :kom, :jml, 0)"
                )->execute([
                    ':pid' => $row['id'],
                    ':kom' => $row['komoditas'],
                    ':jml' => $row['jumlah'],
                ]);
            }
            $_SESSION['flash_success'] = 'Setoran #' . $panenId . ' diterima dan masuk ke stok gudang.';
        } else {
            $_SESSION['flash_success'] = 'Setoran #' . $panenId . ' telah ditolak.';
        }

        header("Location: " . BASE_URL . "pages/admin/validasi_panen.php");
        exit;
    }
}

// ---------- Ambil data ----------
// Semua setoran (untuk tab "Semua"), default tampil yang menunggu
$filterStatus = trim($_GET['status'] ?? 'menunggu');
$validStatus  = ['menunggu', 'diterima', 'ditolak', 'semua'];
if (!in_array($filterStatus, $validStatus)) $filterStatus = 'menunggu';

$query  = "SELECT p.*, u.nama AS nama_petani FROM panen p JOIN users u ON u.id = p.petani_id";
$params = [];

if ($filterStatus !== 'semua') {
    $query  .= " WHERE p.status = :status";
    $params[':status'] = $filterStatus;
}
$query .= " ORDER BY p.created_at DESC";

$stmt = $db->prepare($query);
$stmt->execute($params);
$panens = $stmt->fetchAll();

// ---------- Tampilan ----------
$pageTitle = 'Validasi Panen';
require_once ROOT_PATH . '/includes/header.php';
?>

<h4 class="mb-3"><i class="bi bi-check-circle"></i> Validasi Setoran Panen</h4>

<!-- Filter Tabs -->
<div class="mb-3">
    <?php
    $tabs = ['menunggu'=>'⏳ Menunggu','diterima'=>'✔ Diterima','ditolak'=>'✘ Ditolak','semua'=>'📋 Semua'];
    foreach ($tabs as $val => $label):
        $cls = ($filterStatus === $val) ? 'btn-success' : 'btn-outline-success';
    ?>
        <a href="?status=<?= urlencode($val) ?>" class="btn btn-sm <?= $cls ?> me-1"><?= $label ?></a>
    <?php endforeach ?>
</div>

<!-- Tabel -->
<div class="card">
    <div class="card-header">
        <i class="bi bi-table"></i> Daftar Setoran
        <span class="badge bg-white text-dark ms-2"><?= count($panens) ?> data</span>
    </div>
    <div class="card-body table-responsive">
        <?php if (empty($panens)): ?>
            <p class="text-muted text-center py-3">Tidak ada data.</p>
        <?else: ?>
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Petani</th>
                        <th>Komoditas</th>
                        <th>Jumlah (kg)</th>
                        <th>Tgl Panen</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; foreach ($panens as $p): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($p['nama_petani']) ?></td>
                        <td><?= htmlspecialchars($p['komoditas']) ?></td>
                        <td><?= number_format($p['jumlah'], 1) ?></td>
                        <td><?= date('d-m-Y', strtotime($p['tanggal_panen'])) ?></td>
                        <td>
                            <span class="badge badge-<?= $p['status'] ?>">
                                <?= ucfirst($p['status']) ?>
                            </span>
                        </td>
                        <td>
                            <?php if ($p['status'] === 'menunggu'): ?>
                                <!-- Tombol Terima -->
                                <form method="POST" action="<?= BASE_URL ?>pages/admin/validasi_panen.php"
                                      class="d-inline" onsubmit="return confirm('Terima setoran ini?')">
                                    <input type="hidden" name="panen_id" value="<?= $p['id'] ?>"/>
                                    <input type="hidden" name="action"   value="diterima"/>
                                    <input type="hidden" name="catatan"  value="Diterima oleh admin."/>
                                    <button type="submit" class="btn btn-terima btn-sm">
                                        <i class="bi bi-check-lg"></i> Terima
                                    </button>
                                </form>
                                <!-- Tombol Tolak -->
                                <form method="POST" action="<?= BASE_URL ?>pages/admin/validasi_panen.php"
                                      class="d-inline" onsubmit="return confirm('Tolak setoran ini?')">
                                    <input type="hidden" name="panen_id" value="<?= $p['id'] ?>"/>
                                    <input type="hidden" name="action"   value="ditolak"/>
                                    <input type="hidden" name="catatan"  value="Ditolak oleh admin."/>
                                    <button type="submit" class="btn btn-tolak btn-sm">
                                        <i class="bi bi-x-lg"></i> Tolak
                                    </button>
                                </form>
                            <?php else: ?>
                                <span class="text-muted fst-italic small">—</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>

<?php require_once ROOT_PATH . '/includes/footer.php'; ?>
