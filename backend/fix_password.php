<?php
require_once 'config.php';
require_once 'database.php';

$db = Database::getInstance()->getConnection();

// Generate correct bcrypt hash for "admin123"
$password = 'admin123';
$hash = password_hash($password, PASSWORD_BCRYPT);

echo "Password: admin123\n";
echo "Generated Hash: $hash\n";
echo "Verification Test: " . (password_verify('admin123', $hash) ? 'SUCCESS' : 'FAILED') . "\n\n";

// Update admin password in database
$stmt = $db->prepare("UPDATE users SET password = ? WHERE username = 'admin'");
$result = $stmt->execute([$hash]);

if ($result) {
    echo "✓ Password admin berhasil diupdate di database!\n";
    echo "Username: admin\n";
    echo "Password: admin123\n\n";
    
    // Verify the update
    $stmt = $db->prepare("SELECT password FROM users WHERE username = 'admin'");
    $stmt->execute();
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($user) {
        echo "Database hash: " . $user['password'] . "\n";
        echo "Verification: " . (password_verify('admin123', $user['password']) ? 'SUCCESS' : 'FAILED') . "\n";
    }
} else {
    echo "✗ Gagal update password!\n";
}
