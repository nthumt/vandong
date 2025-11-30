<?php
// Kiểm tra admin user trong database
$host = 'localhost';
$dbname = 'tuyengiao_vandong';
$username = 'tuyengia';
$password = 'YourSecurePassword123!'; // THAY BẰNG MẬT KHẨU THẬT

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    
    echo "<h3>Kiểm tra Admin Users</h3>";
    
    // Kiểm tra bảng admins có tồn tại không
    $stmt = $conn->query("SHOW TABLES LIKE 'admins'");
    $table_exists = $stmt->fetch();
    
    if (!$table_exists) {
        echo "<p style='color: red'>✗ Bảng 'admins' không tồn tại!</p>";
        exit;
    }
    
    echo "<p style='color: green'>✓ Bảng 'admins' tồn tại</p>";
    
    // Lấy tất cả admin users
    $stmt = $conn->query("SELECT * FROM admins");
    $admins = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (count($admins) > 0) {
        echo "<p style='color: green'>✓ Tìm thấy " . count($admins) . " admin user(s)</p>";
        
        foreach ($admins as $admin) {
            echo "<div style='border: 1px solid #ccc; padding: 10px; margin: 10px 0;'>";
            echo "<strong>ID:</strong> " . $admin['id'] . "<br>";
            echo "<strong>Username:</strong> " . $admin['username'] . "<br>";
            echo "<strong>Full Name:</strong> " . $admin['full_name'] . "<br>";
            echo "<strong>Password Hash:</strong> " . substr($admin['password_hash'], 0, 50) . "...<br>";
            echo "<strong>Last Login:</strong> " . $admin['last_login'] . "<br>";
            
            // Test password
            if (password_verify('admin123', $admin['password_hash'])) {
                echo "<strong style='color: green'>✓ Password 'admin123' KHỚP</strong><br>";
            } else {
                echo "<strong style='color: red'>✗ Password 'admin123' KHÔNG khớp</strong><br>";
            }
            echo "</div>";
        }
    } else {
        echo "<p style='color: red'>✗ Không có admin user nào trong database!</p>";
    }
    
} catch(PDOException $e) {
    echo "<p style='color: red'>✗ Lỗi database: " . $e->getMessage() . "</p>";
}
?>