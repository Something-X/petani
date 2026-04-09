<?php
// ============================================
// config/db.php  —  Koneksi Database (PDO)
// ============================================

// ---------- Isi sesuai lingkungan Anda ----------
define('DB_HOST', 'localhost');
define('DB_NAME', 'sistem_tani');
define('DB_USER', 'root');          // username MySQL
define('DB_PASS', '');              // password MySQL
define('DB_CHARSET', 'utf8mb4');
// -------------------------------------------------

function getDB(): PDO
{
    static $pdo = null;             // singleton – koneksi dibuat 1x per request

    if ($pdo === null) {
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;

        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,   // native prepared statement
        ];

        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            // Di produksi, jangan tampilkan detail error
            die('<h2 style="color:red;">Gagal terkoneksi ke database.</h2><pre>' . $e->getMessage() . '</pre>');
        }
    }

    return $pdo;
}
?>
