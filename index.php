<?php
define('ROOT_PATH', dirname(__FILE__));
require_once ROOT_PATH . '/config/constants.php';
require_once ROOT_PATH . '/config/db.php';
require_once ROOT_PATH . '/config/auth.php';

if (isLoggedIn()) {
    $map = [
        'petani' => 'pages/petani/dashboard.php',
        'admin' => 'pages/admin/dashboard.php',
        'pembeli' => 'pages/pembeli/dashboard.php',
    ];
    header("Location: " . BASE_URL . ($map[currentRole()] ?? 'index.php'));
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Username dan password wajib diisi.';
    } else {
        $user = loginUser($username, $password);
        if ($user === false) {
            $error = 'Username atau password tidak benar.';
        } else {
            $_SESSION['flash_success'] = 'Selamat datang, ' . $user['nama'] . '!';
            $map = [
                'petani' => 'pages/petani/dashboard.php',
                'admin' => 'pages/admin/dashboard.php',
                'pembeli' => 'pages/pembeli/dashboard.php',
            ];
            header("Location: " . BASE_URL . ($map[$user['role']] ?? 'index.php'));
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login | TaniModern</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap"
        rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
        }
    </style>
</head>

<body class="bg-[#f0f4f1] min-h-screen flex items-center justify-center p-6">

    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div
            class="absolute -top-24 -left-24 w-96 h-96 bg-emerald-100 rounded-full mix-blend-multiply filter blur-3xl opacity-70">
        </div>
        <div
            class="absolute -bottom-24 -right-24 w-96 h-96 bg-blue-100 rounded-full mix-blend-multiply filter blur-3xl opacity-70">
        </div>
    </div>

    <div class="w-full max-w-[420px] relative">
        <div class="text-center mb-8">
            <div
                class="inline-flex items-center justify-center w-16 h-16 bg-emerald-600 text-white rounded-2xl shadow-xl mb-4 shadow-emerald-200">
                <i data-lucide="leaf" class="w-8 h-8 text-emerald-100"></i>
            </div>
            <h1 class="text-2xl font-extrabold text-slate-800 tracking-tight">Tani<span
                    class="text-emerald-600">Modern</span></h1>
            <p class="text-slate-500 text-sm mt-1">Sistem Distribusi Hasil Bumi</p>
        </div>

        <div class="glass-card rounded-[2.5rem] shadow-2xl shadow-emerald-900/10 border border-white p-8 md:p-10">
            <?php if (isset($_SESSION['flash_success'])): ?>
                <div
                    class="mb-6 flex items-center gap-3 bg-emerald-50 border border-emerald-100 text-emerald-600 p-4 rounded-2xl text-sm font-medium">
                    <i data-lucide="check-circle" class="w-5 h-5"></i>
                    <?= $_SESSION['flash_success'] ?>
                </div>
                <?php unset($_SESSION['flash_success']); // Hapus pesan setelah ditampilkan ?>
            <?php endif; ?>

            <form method="POST" action="<?= BASE_URL ?>index.php">
                <div class="mb-5 text-left">
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2 ml-1"
                        for="username">Username</label>
                    <div class="relative group">
                        <div
                            class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none transition-colors group-focus-within:text-emerald-500 text-slate-400">
                            <i data-lucide="user" class="w-5 h-5"></i>
                        </div>
                        <input type="text" id="username" name="username" required
                            class="w-full pl-11 pr-4 py-3.5 bg-slate-50 border border-slate-200 rounded-2xl outline-none focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 transition-all text-slate-700 placeholder-slate-400 font-medium"
                            placeholder="Contoh: petani1" value="<?= htmlspecialchars($_POST['username'] ?? '') ?>">
                    </div>
                </div>

                <div class="mb-8 text-left">
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-widest mb-2 ml-1"
                        for="password">Password</label>
                    <div class="relative group">
                        <div
                            class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none transition-colors group-focus-within:text-emerald-500 text-slate-400">
                            <i data-lucide="lock" class="w-5 h-5"></i>
                        </div>
                        <input type="password" id="password" name="password" required
                            class="w-full pl-11 pr-4 py-3.5 bg-slate-50 border border-slate-200 rounded-2xl outline-none focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 transition-all text-slate-700 placeholder-slate-400 font-medium"
                            placeholder="••••••••">
                    </div>
                </div>

                <button type="submit"
                    class="w-full bg-slate-900 hover:bg-emerald-600 text-white font-bold py-4 rounded-2xl shadow-lg shadow-slate-200 hover:shadow-emerald-200 transition-all duration-300 flex items-center justify-center gap-2 group">
                    <span>Masuk ke Sistem</span>
                    <i data-lucide="arrow-right" class="w-5 h-5 group-hover:translate-x-1 transition-transform"></i>
                </button>
            </form>
            <p class="text-center mt-4 text-sm text-slate-500">
                Belum punya akun? <a href="register.php" class="text-emerald-600 font-bold hover:underline">Daftar
                    Sekarang</a>
            </p>

            <div class="mt-10 pt-8 border-t border-slate-100">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-[0.2em] text-center mb-4">Akses
                    Tersedia Untuk</p>
                <div class="flex justify-center gap-2">
                    <span
                        class="px-3 py-1 bg-emerald-50 text-emerald-600 rounded-lg text-[10px] font-bold border border-emerald-100">PETANI</span>
                    <span
                        class="px-3 py-1 bg-blue-50 text-blue-600 rounded-lg text-[10px] font-bold border border-blue-100">ADMIN</span>
                    <span
                        class="px-3 py-1 bg-amber-50 text-amber-600 rounded-lg text-[10px] font-bold border border-amber-100">PEMBELI</span>
                </div>
            </div>
        </div>

        <p class="text-center text-slate-400 text-xs mt-8 font-medium">
            &copy; 2026 TaniModern Project. Semua Hak Dilindungi.
        </p>
    </div>

    <script>
        // Menginisialisasi icon Lucide
        lucide.createIcons();
    </script>
</body>

</html>