<?php
// ============================================
// logout.php  —  Logout & Hapus Session
// ============================================
define('ROOT_PATH', dirname(__FILE__));
require_once ROOT_PATH . '/config/constants.php';
require_once ROOT_PATH . '/config/auth.php';

$_SESSION['flash_success'] = 'Anda telah berhasil logout.';
logoutUser();   // destroy session + redirect ke index.php
?>
