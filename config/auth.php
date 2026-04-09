<?php
// ============================================
// config/auth.php  —  Helper Autentikasi & Session
// ============================================

if (!defined('ROOT_PATH')) {
    define('ROOT_PATH', dirname(dirname(__FILE__)));
}
require_once ROOT_PATH . '/config/db.php';

// ---------- Pastikan session sudah di-start ----------
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ============================================
// LOGIN  — validasi username + password
// ============================================
/**
 * @return array|false   array user jika berhasil, false jika gagal
 */
function loginUser(string $username, string $password): array|false
{
    $db   = getDB();
    $stmt = $db->prepare("SELECT * FROM users WHERE username = :username LIMIT 1");
    $stmt->execute([':username' => $username]);
    $user = $stmt->fetch();

    if (!$user) {
        return false;                           // username tidak ditemukan
    }

    if (!password_verify($password, $user['password'])) {
        return false;                           // password salah
    }

    // Simpan ke session
    $_SESSION['user_id']   = $user['id'];
    $_SESSION['user_nama'] = $user['nama'];
    $_SESSION['user_role'] = $user['role'];

    return $user;
}

// ============================================
// LOGOUT
// ============================================
function logoutUser(): void
{
    session_unset();
    session_destroy();

    // Pastikan session baru tidak tercipta lagi
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    header("Location: " . BASE_URL . "index.php");
    exit;
}

// ============================================
// GUARD  — cek apakah user sudah login
//          dan role-nya sesuai
// ============================================
/**
 * Panggil di awal setiap halaman yang dilindungi.
 * @param string|null $allowedRole  jika null, cukup cek login saja
 */
function requireAuth(?string $allowedRole = null): void
{
    if (!isset($_SESSION['user_id'])) {
        header("Location: " . BASE_URL . "index.php");
        exit;
    }

    if ($allowedRole !== null && $_SESSION['user_role'] !== $allowedRole) {
        // Role tidak cocok → redirect ke dashboard masing-masing
        $map = [
            'petani'  => 'pages/petani/dashboard.php',
            'admin'   => 'pages/admin/dashboard.php',
            'pembeli' => 'pages/pembeli/dashboard.php',
        ];
        header("Location: " . BASE_URL . ($map[$_SESSION['user_role']] ?? 'index.php'));
        exit;
    }
}

// ============================================
// HELPER kecil
// ============================================
function isLoggedIn(): bool
{
    return isset($_SESSION['user_id']);
}

function currentRole(): string
{
    return $_SESSION['user_role'] ?? '';
}

function currentUserName(): string
{
    return $_SESSION['user_nama'] ?? 'Guest';
}
?>
