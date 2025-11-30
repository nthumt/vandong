<?php
header('Content-Type: application/json; charset=utf-8');
require_once '../02_config/database.php';
require_once '../03_libs/QRCodeGenerator.php';

if (!isset($_GET['household_id']) || !is_numeric($_GET['household_id'])) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Thiếu household_id']);
    exit;
}

$household_id = (int)$_GET['household_id'];

try {
    // Verify household exists
    $sql = "SELECT id, ma_ho FROM households WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$household_id]);
    $household = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$household) {
        http_response_code(404);
        echo json_encode(['status' => 'error', 'message' => 'Không tìm thấy hộ gia đình']);
        exit;
    }
    
    $qrGenerator = new QRCodeGenerator($conn);
    $qr_image_path = $qrGenerator->generateHouseholdQRCode($household_id);
    
    if ($qr_image_path) {
        // Get QR code data for response
        $sql = "SELECT qr_code, qr_image_path FROM qr_codes WHERE household_id = ? AND is_active = TRUE";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$household_id]);
        $qr_data = $stmt->fetch(PDO::FETCH_ASSOC);
        
        echo json_encode([
            'status' => 'success',
            'message' => 'QR code đã được tạo thành công',
            'qr_code' => $qr_data['qr_code'],
            'qr_image_url' => '../uploads/qrcodes/' . basename($qr_data['qr_image_path']),
            'household' => [
                'id' => $household['id'],
                'ma_ho' => $household['ma_ho']
            ]
        ], JSON_UNESCAPED_UNICODE);
    } else {
        throw new Exception('Không thể tạo QR code');
    }
    
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'message' => 'Lỗi database: ' . $e->getMessage()
    ]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'message' => $e->getMessage()
    ]);
}
?>