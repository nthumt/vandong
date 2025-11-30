<?php
// File debug API - Upload trong thư mục public
header('Content-Type: text/plain; charset=utf-8');

echo "=== DEBUG DASHBOARD API ===\n\n";

// Test database connection
$host = 'localhost';
$dbname = 'tuyengia_vandong';
$username = 'tuyengia';
$password = 'PU@113ngia%p'; // THAY BẰNG MẬT KHẨU THẬT

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    echo "✓ Database: Kết nối thành công\n\n";
    
    // Test households count
    $sql = "SELECT COUNT(*) as total FROM households";
    $stmt = $conn->query($sql);
    $households_count = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "✓ Tổng số hộ: " . $households_count['total'] . "\n";
    
    // Test gift rounds count
    $sql = "SELECT COUNT(*) as total FROM gift_rounds";
    $stmt = $conn->query($sql);
    $rounds_count = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "✓ Tổng đợt quà: " . $rounds_count['total'] . "\n";
    
    // Test household assessments
    $sql = "SELECT COUNT(*) as total FROM household_assessments";
    $stmt = $conn->query($sql);
    $assessments_count = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "✓ Tổng đánh giá: " . $assessments_count['total'] . "\n\n";
    
    // Test API endpoint directly
    echo "=== TEST API ENDPOINT ===\n";
    $api_url = '../06_api/get_dashboard_data.php';
    
    if (file_exists($api_url)) {
        echo "✓ API file tồn tại: " . $api_url . "\n";
        
        // Include and test API
        require_once '../02_config/database.php';
        require_once $api_url;
        
    } else {
        echo "✗ API file không tồn tại: " . $api_url . "\n";
    }
    
} catch(PDOException $e) {
    echo "✗ Database Error: " . $e->getMessage() . "\n";
}
?>