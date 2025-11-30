<?php
require_once '../02_config/database.php';

header('Content-Type: application/json');

try {
    // Get statistics
    $sql = "SELECT COUNT(*) as total FROM households";
    $total_households = $conn->query($sql)->fetch(PDO::FETCH_ASSOC)['total'];
    
    $sql = "SELECT COUNT(*) as total FROM gift_rounds";
    $total_gift_rounds = $conn->query($sql)->fetch(PDO::FETCH_ASSOC)['total'];
    
    $sql = "SELECT SUM(thanh_tien) as total FROM gift_items";
    $total_support_value = $conn->query($sql)->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;
    
    // Household types for current year
    $current_year = date('Y');
    $sql = "SELECT 
                ha.loai_ho,
                COUNT(*) as count
            FROM household_assessments ha
            JOIN years y ON ha.year_id = y.id
            WHERE y.nam = ?
            GROUP BY ha.loai_ho";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$current_year]);
    $household_types_data = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $household_types = [
        'labels' => [],
        'data' => []
    ];
    
    foreach ($household_types_data as $type) {
        $household_types['labels'][] = $type['loai_ho'] == 'ho_ngheo' ? 'Hộ nghèo' : 
                                      ($type['loai_ho'] == 'ho_can_ngheo' ? 'Hộ cận nghèo' : 'Hộ khó khăn');
        $household_types['data'][] = $type['count'];
    }
    
    // Support status
    $support_status = [
        'labels' => ['Đã nhận hỗ trợ', 'Được phân phối', 'Chưa được hỗ trợ'],
        'data' => [20, 8, 5] // Sample data
    ];
    
    // Recent gift rounds for chart
    $sql = "SELECT ten_dot, COUNT(*) as households 
            FROM gift_rounds gr
            JOIN gift_distributions gd ON gr.id = gd.gift_round_id
            GROUP BY gr.id
            ORDER BY gr.created_at DESC
            LIMIT 5";
    $gift_rounds_data = $conn->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    
    $gift_rounds = [
        'labels' => [],
        'data' => []
    ];
    
    foreach ($gift_rounds_data as $round) {
        $gift_rounds['labels'][] = $round['ten_dot'];
        $gift_rounds['data'][] = $round['households'];
    }
    
    // Households list
    $sql = "SELECT 
                h.*,
                ha.loai_ho,
                y.nam
            FROM households h
            LEFT JOIN household_assessments ha ON h.id = ha.household_id
            LEFT JOIN years y ON ha.year_id = y.id AND y.nam = ?
            ORDER BY h.created_at DESC
            LIMIT 50";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$current_year]);
    $households = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode([
        'status' => 'success',
        'statistics' => [
            'total_households' => (int)$total_households,
            'total_gift_rounds' => (int)$total_gift_rounds,
            'total_support_value' => (float)$total_support_value
        ],
        'charts' => [
            'household_types' => $household_types,
            'support_status' => $support_status,
            'gift_rounds' => $gift_rounds
        ],
        'households' => $households
    ]);
    
} catch (PDOException $e) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Lỗi database: ' . $e->getMessage()
    ]);
}
?>