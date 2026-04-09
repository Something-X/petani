<?php
/**
 * Script untuk generate hash password dan update database
 * Jalankan sekali: http://localhost/sistem_tani_project/setup_password.php
 */

define('ROOT_PATH', dirname(__FILE__));
require_once ROOT_PATH . '/config/constants.php';
require_once ROOT_PATH . '/config/db.php';

try {
    $db = getDB();
    
    // Password yang akan di-hash
    $password = 'password123';
    $hash = password_hash($password, PASSWORD_BCRYPT);
    
    echo "<h2>Hash Password Generated</h2>";
    echo "<p><strong>Password:</strong> {$password}</p>";
    echo "<p><strong>Hash:</strong> {$hash}</p>";
    echo "<hr>";
    
    // Update semua user dengan password baru
    $stmt = $db->prepare("UPDATE users SET password = :hash");
    $stmt->execute([':hash' => $hash]);
    $affected = $stmt->rowCount();
    
    echo "<p style='color:green;'><strong>✓ Berhasil update {$affected} user dengan password hash baru!</strong></p>";
    echo "<p>Sekarang Anda bisa login dengan:</p>";
    echo "<ul>";
    echo "  <li><strong>Username:</strong> petani1 | <strong>Password:</strong> password123</li>";
    echo "  <li><strong>Username:</strong> petani2 | <strong>Password:</strong> password123</li>";
    echo "  <li><strong>Username:</strong> admin | <strong>Password:</strong> password123</li>";
    echo "  <li><strong>Username:</strong> pembeli1 | <strong>Password:</strong> password123</li>";
    echo "  <li><strong>Username:</strong> pembeli2 | <strong>Password:</strong> password123</li>";
    echo "</ul>";
    echo "<p><a href='" . BASE_URL . "index.php'>← Kembali ke Login</a></p>";

} catch (Exception $e) {
    echo "<p style='color:red;'><strong>❌ Error:</strong> " . $e->getMessage() . "</p>";
}
?>
