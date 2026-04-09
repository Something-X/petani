<?php
define('ROOT_PATH', dirname(__FILE__));
require_once ROOT_PATH . '/config/db.php';
$db = getDB();
$users = $db->query("SELECT id, nama, username, role, created_at FROM users ORDER BY id DESC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Pengguna | TaniModern</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 p-10 font-sans">
    <div class="max-w-4xl mx-auto">
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-2xl font-bold text-slate-800">Data Pengguna Terdaftar</h1>
            <a href="register.php" class="bg-slate-800 text-white px-4 py-2 rounded-lg text-sm italic">+ Tambah Baru</a>
        </div>

        <div class="bg-white rounded-2xl shadow-sm overflow-hidden border border-slate-200">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-100 text-slate-600 text-sm uppercase">
                        <th class="p-4">ID</th>
                        <th class="p-4">Nama</th>
                        <th class="p-4">Username</th>
                        <th class="p-4">Role</th>
                        <th class="p-4">Terdaftar</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <?php foreach($users as $u): ?>
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="p-4 font-mono text-slate-400">#<?= $u['id'] ?></td>
                        <td class="p-4 font-bold text-slate-700"><?= $u['nama'] ?></td>
                        <td class="p-4 text-slate-600">@<?= $u['username'] ?></td>
                        <td class="p-4">
                            <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase
                                <?= $u['role'] == 'admin' ? 'bg-blue-100 text-blue-600' : ($u['role'] == 'petani' ? 'bg-emerald-100 text-emerald-600' : 'bg-amber-100 text-amber-600') ?>">
                                <?= $u['role'] ?>
                            </span>
                        </td>
                        <td class="p-4 text-slate-400 text-sm"><?= $u['created_at'] ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <p class="mt-6 text-center text-slate-400 text-xs italic">Menampilkan total <?= count($users) ?> pengguna.</p>
    </div>
</body>
</html>