<?php
// File tạo admin user mới
session_start();

$host = 'localhost';
$dbname = 'tuyengia_vandong';
$username = 'tuyengia';
$password = 'PU@113ngia%p'; // THAY BẰNG MẬT KHẨU THẬT

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    
    // Tạo admin user mới với password: admin123
    $password_hash = password_hash('admin123', PASSWORD_DEFAULT);
    
    $sql = "INSERT INTO admins (username, password_hash, full_name) 
            VALUES ('admin', ?, 'Quản trị viên')
            ON DUPLICATE KEY UPDATE password_hash = VALUES(password_hash)";
    
    $stmt = $conn->prepare($sql);
    $stmt->execute([$password_hash]);
    
    echo "<h3 style='color: green'>✓ ĐÃ TẠO ADMIN USER THÀNH CÔNG!</h3>";
    echo "<p>Username: <strong>admin</strong></p>";
    echo "<p>Password: <strong>admin123</strong></p>";
    echo "<p><a href='login.php'>Đến trang đăng nhập</a></p>";
    
} catch(PDOException $e) {
    echo "<h3 style='color: red'>✗ LỖI: " . $e->getMessage() . "</h3>";
}
?>