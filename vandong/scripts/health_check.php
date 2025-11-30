<?php
// Health check for system
header('Content-Type: text/plain');

echo "=== SYSTEM HEALTH CHECK ===\n\n";

// Check PHP version
echo "PHP Version: " . PHP_VERSION . "\n";

// Check database connection
try {
    require_once '../02_config/database.php';
    echo "Database: ✓ Connected\n";
} catch (Exception $e) {
    echo "Database: ✗ " . $e->getMessage() . "\n";
}

// Check upload directory
$upload_dir = '../uploads/';
if (is_writable($upload_dir)) {
    echo "Upload Directory: ✓ Writable\n";
} else {
    echo "Upload Directory: ✗ Not Writable\n";
}

// Check required extensions
$extensions = ['pdo', 'pdo_mysql', 'gd', 'curl', 'json'];
foreach ($extensions as $ext) {
    if (extension_loaded($ext)) {
        echo "Extension {$ext}: ✓ Loaded\n";
    } else {
        echo "Extension {$ext}: ✗ Missing\n";
    }
}

echo "\n=== CHECK COMPLETED ===\n";
?>