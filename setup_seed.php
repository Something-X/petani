<?php
// ============================================
// setup_seed.php  —  Jalankan SEKALI di browser
//   http://localhost/sistem_tani/setup_seed.php
// Akan membuat tabel + isi data sample users.
// ============================================
define('ROOT_PATH', dirname(__FILE__));
require_once ROOT_PATH . '/config/constants.php';
require_once ROOT_PATH . '/config/db.php';

$db = getDB();

// ---------- Buat Tabel (jika belum ada) ----------
$db->exec("
    CREATE TABLE IF NOT EXISTS users (
        id         INT AUTO_INCREMENT PRIMARY KEY,
        nama       VARCHAR(100) NOT NULL,
        username   VARCHAR(50)  NOT NULL UNIQUE,
        password   VARCHAR(255) NOT NULL,
        role       ENUM('petani','admin','pembeli') NOT NULL,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )
");

$db->exec("
    CREATE TABLE IF NOT EXISTS panen (
        id            INT AUTO_INCREMENT PRIMARY KEY,
        petani_id     INT           NOT NULL,
        komoditas     VARCHAR(100)  NOT NULL,
        jumlah        DECIMAL(10,2) NOT NULL,
        tanggal_panen DATE          NOT NULL,
        status        ENUM('menunggu','diterima','ditolak') NOT NULL DEFAULT 'menunggu',
        catatan       TEXT          NULL,
        created_at    DATETIME      DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (petani_id) REFERENCES users(id)
    )
");

$db->exec("
    CREATE TABLE IF NOT EXISTS stok_gudang (
        id        INT AUTO_INCREMENT PRIMARY KEY,
        panen_id  INT           NOT NULL,
        komoditas VARCHAR(100)  NOT NULL,
        jumlah    DECIMAL(10,2) NOT NULL,
        harga     DECIMAL(12,2) NOT NULL DEFAULT 0,
        created_at DATETIME     DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (panen_id) REFERENCES panen(id)
    )
");

$db->exec("
    CREATE TABLE IF NOT EXISTS penjualan (
        id          INT AUTO_INCREMENT PRIMARY KEY,
        pembeli_id  INT           NOT NULL,
        stok_id     INT           NOT NULL,
        jumlah      DECIMAL(10,2) NOT NULL,
        total_harga DECIMAL(14,2) NOT NULL,
        tanggal     DATE          NOT NULL,
        created_at  DATETIME      DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (pembeli_id) REFERENCES users(id),
        FOREIGN KEY (stok_id)    REFERENCES stok_gudang(id)
    )
");

// ---------- Seed Users (password: password123) ----------
$users = [
    ['nama' => 'Budi Petani',    'username' => 'petani1',  'role' => 'petani'],
    ['nama' => 'Sari Petani',    'username' => 'petani2',  'role' => 'petani'],
    ['nama' => 'Admin Gudang',   'username' => 'admin',    'role' => 'admin'],
    ['nama' => 'Pembeli Satu',   'username' => 'pembeli1', 'role' => 'pembeli'],
    ['nama' => 'Pembeli Dua',    'username' => 'pembeli2', 'role' => 'pembeli'],
];

$hash = password_hash('password123', PASSWORD_BCRYPT);

$stmt = $db->prepare(
    "INSERT IGNORE INTO users (nama, username, password, role) VALUES (:nama, :user, :pass, :role)"
);

foreach ($users as $u) {
    $stmt->execute([
        ':nama' => $u['nama'],
        ':user' => $u['username'],
        ':pass' => $hash,
        ':role' => $u['role'],
    ]);
}

// ---------- Seed contoh panen & stok (optional) ----------
// Cek apakah sudah ada data panen
$count = (int)$db->query("SELECT COUNT(*) AS c FROM panen")->fetch()['c'];
if ($count === 0) {
    // Ambil id petani1
    $petaniId = (int)$db->query("SELECT id FROM users WHERE username='petani1'")->fetch()['id'];

    $db->prepare(
        "INSERT INTO panen (petani_id, komoditas, jumlah, tanggal_panen, status)
         VALUES (:pid, 'Padi', 500, '2025-01-15', 'diterima')"
    )->execute([':pid' => $petaniId]);

    $panenId = (int)$db->lastInsertId();

    // Masuk ke stok gudang
    $db->prepare(
        "INSERT INTO stok_gudang (panen_id, komoditas, jumlah, harga) VALUES (:pid, 'Padi', 500, 8000)"
    )->execute([':pid' => $panenId]);

    // Tambah satu lagi: Jagung
    $db->prepare(
        "INSERT INTO panen (petani_id, komoditas, jumlah, tanggal_panen, status)
         VALUES (:pid, 'Jagung', 300, '2025-01-20', 'diterima')"
    )->execute([':pid' => $petaniId]);

    $panenId2 = (int)$db->lastInsertId();

    $db->prepare(
        "INSERT INTO stok_gudang (panen_id, komoditas, jumlah, harga) VALUES (:pid, 'Jagung', 300, 5000)"
    )->execute([':pid' => $panenId2]);
}

// ---------- Tampilan Konfirmasi ----------
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"/>
    <title>Setup Selesai</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"/>
</head>
<body>
<div class="container mt-5">
    <div class="alert alert-success" role="alert">
        <h4 class="alert-heading"><i class="bi bi-check-circle"></i> ✅ Setup Database Berhasil!</h4>
        <p class="mb-0">Tabel dan data sample telah dibuat.</p>
    </div>

    <div class="card">
        <div class="card-header bg-dark text-white">Akun Login (Password: <code>password123</code>)</div>
        <div class="card-body">
            <table class="table table-bordered">
                <thead class="table-dark">
                    <tr><th>Username</th><th>Role</th><th>Nama</th></tr>
                </thead>
                <tbody>
                    <tr><td>petani1</td><td>Petani</td><td>Budi Petani</td></tr>
                    <tr><td>petani2</td><td>Petani</td><td>Sari Petani</td></tr>
                    <tr><td>admin</td><td>Admin / Gudang</td><td>Admin Gudang</td></tr>
                    <tr><td>pembeli1</td><td>Pembeli</td><td>Pembeli Satu</td></tr>
                    <tr><td>pembeli2</td><td>Pembeli</td><td>Pembeli Dua</td></tr>
                </tbody>
            </table>
        </div>
    </div>

    <a href="<?= BASE_URL ?>index.php" class="btn btn-success mt-3 btn-lg">
        → Ke Halaman Login
    </a>
</div>
</body>
</html>
?>
