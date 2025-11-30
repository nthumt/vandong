<?php
// Database Configuration
$host = 'localhost';
$dbname = 'tuyengiao_vandong';
$username = 'tuyengia';
$password = 'PU@113ngia%p'; // THAY ĐỔI MẬT KHẨU NÀY

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Lỗi kết nối database: " . $e->getMessage());
}

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    
} catch (PDOException $e) {
    // Ghi log lỗi
    error_log("Database connection error: " . $e->getMessage());
    
    // Không khởi tạo $pdo để tránh lỗi
    $pdo = null;
}
?>

// SMS Configuration (Cấu hình sau khi có tài khoản SMS)
define('SMS_API_KEY', 'your_sms_api_key_here');
define('SMS_SECRET', 'your_sms_secret_here');
define('SMS_BRANDNAME', 'MTTQVinhHoa');

// QR Code Configuration
define('QR_CODE_URL', 'https://mattranvinhhoa.org.vn/vandong/qr_scan.php?code=');
define('BASE_URL', 'https://mattranvinhhoa.org.vn/vandong/');

// File Upload Configuration
define('UPLOAD_PATH', '/home/tuyengia/mttq/vandong/uploads/');
define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5MB

// Create upload directories if not exists
$directories = ['households', 'evidence', 'qrcodes'];
foreach ($directories as $dir) {
    $path = UPLOAD_PATH . $dir;
    if (!is_dir($path)) {
        mkdir($path, 0755, true);
    }
}
?>