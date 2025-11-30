<?php
header('Content-Type: application/json; charset=utf-8');
require_once '../02_config/database.php';
require_once '../03_libs/QRCodeGenerator.php';

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $qr_code = $_GET['code'] ?? '';
    
    if (empty($qr_code)) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'Thiếu mã QR code']);
        exit;
    }
    
    try {
        $qrGenerator = new QRCodeGenerator($conn);
        $household = $qrGenerator->getHouseholdByQRCode($qr_code);
        
        if ($household) {
            // Get current year assessment
            $current_year = date('Y');
            $sql = "SELECT 
                        ha.*, 
                        y.nam 
                    FROM household_assessments ha
                    JOIN years y ON ha.year_id = y.id
                    WHERE ha.household_id = ? AND y.nam = ?
                    ORDER BY y.nam DESC 
                    LIMIT 1";
            $stmt = $conn->prepare($sql);
            $stmt->execute([$household['id'], $current_year]);
            $assessment = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if (!$assessment) {
                // Fallback to latest assessment
                $sql = "SELECT 
                            ha.*, 
                            y.nam 
                        FROM household_assessments ha
                        JOIN years y ON ha.year_id = y.id
                        WHERE ha.household_id = ?
                        ORDER BY y.nam DESC 
                        LIMIT 1";
                $stmt = $conn->prepare($sql);
                $stmt->execute([$household['id']]);
                $assessment = $stmt->fetch(PDO::FETCH_ASSOC);
            }
            
            // Get support history
            $sql = "SELECT 
                        gr.ten_dot,
                        gd.ngay_nhan,
                        gi.ten_qua,
                        gi.thanh_tien
                    FROM gift_distributions gd
                    JOIN gift_rounds gr ON gd.gift_round_id = gr.id
                    JOIN gift_items gi ON gr.id = gi.gift_round_id
                    WHERE gd.household_id = ? AND gd.da_nhan = TRUE
                    ORDER BY gd.ngay_nhan DESC
                    LIMIT 10";
            $stmt = $conn->prepare($sql);
            $stmt->execute([$household['id']]);
            $support_history = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            echo json_encode([
                'status' => 'success',
                'household' => $household,
                'assessment' => $assessment ?: ['loai_ho' => 'unknown', 'nam' => $current_year],
                'support_history' => $support_history
            ], JSON_UNESCAPED_UNICODE);
        } else {
            http_response_code(404);
            echo json_encode(['status' => 'error', 'message' => 'QR code không hợp lệ hoặc đã hết hạn']);
        }
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode([
            'status' => 'error', 
            'message' => 'Lỗi hệ thống: ' . $e->getMessage()
        ]);
    }
} else {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'Method không được hỗ trợ']);
}
?>