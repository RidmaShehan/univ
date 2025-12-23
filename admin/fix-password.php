<?php
/**
 * Fix Password Script
 * 
 * Run this to update the admin password in the database
 * Usage: php fix-password.php
 */

require_once __DIR__ . '/app/config/config.php';
require_once __DIR__ . '/app/services/Database.php';

use App\Services\Database;
use App\Services\Security;

$db = Database::getInstance()->getConnection();

// New password hash for "admin123"
$newPasswordHash = '$2y$12$h.Xom3cXmrI8ar3FbaZGLebroqaUpyyx601E68xKBIWgFKvVjtvCK';

try {
    $stmt = $db->prepare("UPDATE users SET password = ? WHERE email = 'admin@mentor.com'");
    $result = $stmt->execute([$newPasswordHash]);
    
    if ($result) {
        echo "✅ Password updated successfully!\n";
        echo "Login with: admin@mentor.com / admin123\n";
    } else {
        echo "❌ Failed to update password\n";
    }
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}
