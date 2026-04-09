<?php
// 1. Definisikan ROOT_PATH: Naik 2 level dari folder 'pembeli' ke 'sistem_tani_project'
define('ROOT_PATH', dirname(dirname(dirname(__FILE__))));

// 2. Muat file konfigurasi
require_once ROOT_PATH . '/config/constants.php';
require_once ROOT_PATH . '/config/auth.php';

// 3. Jalankan session start jika belum aktif (untuk menyimpan flash message)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 4. Set pesan sukses sebelum session dihancurkan
$_SESSION['flash_success'] = 'Anda telah berhasil logout.';

// 5. Simpan pesan ke variabel sementara karena logoutUser() biasanya menghancurkan $_SESSION
$message = $_SESSION['flash_success'];

// 6. Panggil fungsi logout (Pastikan di auth.php fungsi ini tidak langsung melakukan redirect)
// Jika logoutUser() di auth.php sudah melakukan redirect otomatis, 
// pastikan redirect-nya mengarah ke BASE_URL atau ../../index.php
logoutUser(); 

// 7. Jika logoutUser tidak melakukan redirect, gunakan kode manual di bawah:
session_unset();
session_destroy();

// Mulai session baru hanya untuk membawa pesan flash
session_start();
$_SESSION['flash_success'] = $message;

// 8. Redirect ke index.php di root folder
header("Location: ../../index.php");
exit;
?>