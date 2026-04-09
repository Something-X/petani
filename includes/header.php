<?php
// ============================================
// includes/header.php  —  Navbar & <head>
//   Gunakan: require_once ROOT_PATH . '/includes/header.php';
//   Variabel yang bisa di-set sebelum include:
//     $pageTitle = "Judul Halaman";
// ============================================
if (!isset($pageTitle)) $pageTitle = "Sistem Tani";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title><?= htmlspecialchars($pageTitle) ?> — Sistem Penyetoran & Penjualan Hasil Tani</title>

    <!-- Bootstrap 5 CDN -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"/>
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"/>
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/style.css"/>
</head>
<body>

<!-- ========== NAVBAR ========== -->
<nav class="navbar navbar-expand-lg navbar-dark shadow-sm" style="background: linear-gradient(135deg, #2e7d32, #66bb6a);">
    <div class="container">
        <!-- Brand -->
        <a class="navbar-brand fw-bold" href="<?= BASE_URL ?>index.php">
            <i class="bi bi-flower1 me-2"></i>Sistem Tani
        </a>

        <!-- Toggler (mobile) -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Menu -->
        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav ms-auto">

                <?php if (isLoggedIn()): ?>

                    <!-- ---- PETANI ---- -->
                    <?php if (currentRole() === 'petani'): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= BASE_URL ?>pages/petani/dashboard.php">
                                <i class="bi bi-house-door"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= BASE_URL ?>pages/petani/setor_panen.php">
                                <i class="bi bi-box-arrow-in-down"></i> Setor Panen
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= BASE_URL ?>pages/petani/status_panen.php">
                                <i class="bi bi-clipboard-data"></i> Status Panen
                            </a>
                        </li>
                    <?php endif; ?>

                    <!-- ---- ADMIN ---- -->
                    <?php if (currentRole() === 'admin'): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= BASE_URL ?>pages/admin/dashboard.php">
                                <i class="bi bi-house-door"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= BASE_URL ?>pages/admin/validasi_panen.php">
                                <i class="bi bi-check-circle"></i> Validasi Panen
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= BASE_URL ?>pages/admin/stok_gudang.php">
                                <i class="bi bi-archive"></i> Stok Gudang
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= BASE_URL ?>pages/admin/penjualan.php">
                                <i class="bi bi-receipt"></i> Penjualan
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= BASE_URL ?>pages/admin/laporan.php">
                                <i class="bi bi-bar-chart"></i> Laporan
                            </a>
                        </li>
                    <?php endif; ?>

                    <!-- ---- PEMBELI ---- -->
                    <?php if (currentRole() === 'pembeli'): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= BASE_URL ?>pages/pembeli/dashboard.php">
                                <i class="bi bi-house-door"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= BASE_URL ?>pages/pembeli/daftar_produk.php">
                                <i class="bi bi-grid"></i> Produk
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= BASE_URL ?>pages/pembeli/riwayat_pembelian.php">
                                <i class="bi bi-clock-history"></i> Riwayat
                            </a>
                        </li>
                    <?php endif; ?>

                    <!-- Separator + User Info + Logout -->
                    <li class="nav-item ms-3">
                        <span class="nav-link text-white-50 small">
                            <i class="bi bi-person-circle"></i>
                            <?= htmlspecialchars(currentUserName()) ?>
                            <span class="badge bg-warning text-dark ms-1"><?= currentRole() ?></span>
                        </span>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-sm btn-outline-light mt-1"
                           href="<?= BASE_URL ?>logout.php">
                            <i class="bi bi-box-arrow-right"></i> Logout
                        </a>
                    </li>

                <?php else: ?>
                    <!-- Belum login -->
                    <li class="nav-item">
                        <a class="nav-link" href="<?= BASE_URL ?>index.php">Login</a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<!-- ========== FLASH MESSAGE (dari session) ========== -->
<div class="container mt-3">
    <?php
    if (isset($_SESSION['flash_success'])):
        echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle"></i> ' . htmlspecialchars($_SESSION['flash_success']) . '
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
              </div>';
        unset($_SESSION['flash_success']);
    endif;
    if (isset($_SESSION['flash_error'])):
        echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle"></i> ' . htmlspecialchars($_SESSION['flash_error']) . '
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
              </div>';
        unset($_SESSION['flash_error']);
    endif;
    ?>
</div>

<!-- ========== KONTEN HALAMAN (dibuka di file masing-masing) ========== -->
<div class="container my-4">
?>
