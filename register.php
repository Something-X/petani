<?php
define('ROOT_PATH', dirname(__FILE__));
require_once ROOT_PATH . '/config/constants.php';
require_once ROOT_PATH . '/config/db.php';

// Mulai session untuk mengirim flash message ke halaman login
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $db = getDB();
    $nama = trim($_POST['nama']);
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $role = $_POST['role'];

    if (empty($nama) || empty($username) || empty($password)) {
        $error = "Semua field wajib diisi.";
    } else {
        // Cek duplikasi username
        $check = $db->prepare("SELECT id FROM users WHERE username = ?");
        $check->execute([$username]);
        
        if ($check->rowCount() > 0) {
            $error = "Username sudah digunakan.";
        } else {
            // Hash password sesuai standar keamanan database Anda
            $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
            
            $ins = $db->prepare("INSERT INTO users (nama, username, password, role) VALUES (?, ?, ?, ?)");
            
            if ($ins->execute([$nama, $username, $hashedPassword, $role])) {
                // SET PESAN SUKSES DI SESSION
                $_SESSION['flash_success'] = "Akun berhasil dibuat! Silakan login dengan username baru Anda.";
                
                // REDIRECT LANGSUNG KE INDEX (LOGIN)
                header("Location: index.php");
                exit;
            } else {
                $error = "Terjadi kesalahan sistem.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Registrasi | TaniModern</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body class="bg-[#f8fafc] min-h-screen flex items-center justify-center p-6 font-['Plus_Jakarta_Sans']">

    <div class="w-full max-w-md">
        <div class="bg-white rounded-[2.5rem] shadow-xl p-10 border border-slate-100">
            <h2 class="text-2xl font-bold text-slate-800 mb-2 text-center">Bergabung</h2>
            <p class="text-slate-500 text-sm mb-8 text-center">Mulai kelola hasil bumi Anda bersama kami.</p>

            <?php if($error): ?>
                <div class="mb-4 p-4 bg-red-50 text-red-600 rounded-2xl text-sm flex items-center gap-2">
                    <i data-lucide="alert-circle" class="w-4 h-4"></i> <?= $error ?>
                </div>
            <?php endif; ?>

            <form action="" method="POST" class="space-y-5">
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase mb-2 ml-1">Nama Lengkap</label>
                    <input type="text" name="nama" required placeholder="Nama asli Anda"
                           class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 outline-none transition-all">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase mb-2 ml-1">Username</label>
                    <input type="text" name="username" required placeholder="Untuk login"
                           class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 outline-none transition-all">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase mb-2 ml-1">Password</label>
                    <input type="password" name="password" required placeholder="Minimal 6 karakter"
                           class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 outline-none transition-all">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase mb-2 ml-1">Daftar Sebagai</label>
                    <select name="role" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl outline-none focus:border-emerald-500 appearance-none">
                        <option value="petani">Petani</option>
                        <option value="pembeli">Pembeli</option>
                    </select>
                </div>
                <button type="submit" class="w-full bg-slate-900 text-white font-bold py-4 rounded-xl hover:bg-emerald-600 transition-all shadow-lg shadow-slate-200 flex items-center justify-center gap-2">
                    <i data-lucide="user-plus" class="w-5 h-5"></i> Daftar Sekarang
                </button>
            </form>
            
            <p class="text-center mt-6 text-sm text-slate-500">Sudah punya akun? <a href="index.php" class="text-emerald-600 font-bold">Login di sini</a></p>
        </div>
    </div>

    <script>lucide.createIcons();</script>
</body>
</html>