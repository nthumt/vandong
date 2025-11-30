<?php
header('Content-Type: application/json; charset=utf-8');
require_once '../02_config/database.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Thiếu ID hộ gia đình']);
    exit;
}

$household_id = (int)$_GET['id'];

try {
    // Get basic household info
    $sql = "SELECT 
                h.*,
                ha.loai_ho,
                ha.hoan_canh_dac_biet,
                ha.nhu_cau_ho_tro,
                ha.ghi_chu,
                y.nam
            FROM households h
            LEFT JOIN household_assessments ha ON h.id = ha.household_id
            LEFT JOIN years y ON ha.year_id = y.id
            WHERE h.id = ?
            ORDER BY y.nam DESC
            LIMIT 1";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$household_id]);
    $household = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$household) {
        http_response_code(404);
        echo json_encode(['status' => 'error', 'message' => 'Không tìm thấy hộ gia đình']);
        exit;
    }
    
    // Get support history
    $sql = "SELECT 
                gr.ten_dot,
                gd.ngay_nhan,
                gi.ten_qua,
                gi.thanh_tien as gia_tri
            FROM gift_distributions gd
            JOIN gift_rounds gr ON gd.gift_round_id = gr.id
            JOIN gift_items gi ON gr.id = gi.gift_round_id
            WHERE gd.household_id = ? AND gd.da_nhan = TRUE
            ORDER BY gd.ngay_nhan DESC";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$household_id]);
    $support_history = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Get household images
    $sql = "SELECT image_path, mo_ta FROM household_images WHERE household_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$household_id]);
    $images = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode([
        'status' => 'success',
        'household' => array_merge($household, [
            'lich_su_ho_tro' => $support_history,
            'hinh_anh' => $images
        ])
    ], JSON_UNESCAPED_UNICODE);
    
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'message' => 'Lỗi database: ' . $e->getMessage()
    ]);
}
?>