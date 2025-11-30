<?php
// Sửa đường dẫn database
require_once __DIR__ . '/../02_config/database.php';

// Thêm header cho API
header('Content-Type: application/json; charset=utf-8');

function importHouseholds($householdsData) {
    global $pdo;
    
    try {
        // Kiểm tra kết nối database
        if (!$pdo) {
            return [
                'status' => 'error',
                'message' => 'Không thể kết nối database',
                'data' => [
                    'total' => 0,
                    'success' => 0,
                    'imported' => 0,
                    'updated' => 0,
                    'errors' => ['Lỗi kết nối database']
                ]
            ];
        }
        
        $pdo->beginTransaction();
        
        $imported = 0;
        $updated = 0;
        $errors = [];
        
        foreach ($householdsData as $index => $household) {
            // Validate dữ liệu cơ bản
            if (empty($household['ma_ho'])) {
                $errors[] = "Dòng " . ($index + 1) . ": Thiếu mã hộ";
                continue;
            }
            
            if (empty($household['ho_ten_chu_ho'])) {
                $errors[] = "Dòng " . ($index + 1) . ": Thiếu họ tên chủ hộ";
                continue;
            }
            
            // Chuẩn hóa loại hộ
            $loai_ho = 'ho_ngheo'; // Mặc định là hộ nghèo
            if (isset($household['loai_ho'])) {
                $loai_ho_input = strtolower(trim($household['loai_ho']));
                
                if (strpos($loai_ho_input, 'nghèo') !== false) {
                    $loai_ho = 'ho_ngheo';
                } elseif (strpos($loai_ho_input, 'cận') !== false) {
                    $loai_ho = 'ho_can_ngheo';
                } elseif (strpos($loai_ho_input, 'khó') !== false) {
                    $loai_ho = 'ho_kho_khan';
                }
            }
            
            // Chuẩn hóa dữ liệu
            $ma_ho = trim($household['ma_ho']);
            $ho_ten_chu_ho = trim($household['ho_ten_chu_ho']);
            $dia_chi = isset($household['dia_chi']) ? trim($household['dia_chi']) : '';
            $ap = isset($household['ap']) ? trim($household['ap']) : '';
            $so_thanh_vien = isset($household['so_thanh_vien']) ? intval($household['so_thanh_vien']) : 1;
            $dien_thoai = isset($household['dien_thoai']) ? trim($household['dien_thoai']) : '';
            $dan_toc = isset($household['dan_toc']) ? trim($household['dan_toc']) : 'Kinh';
            $ghi_chu = isset($household['ghi_chu']) ? trim($household['ghi_chu']) : '';
            
            // Kiểm tra mã hộ đã tồn tại chưa
            $stmt = $pdo->prepare("SELECT id FROM households WHERE ma_ho = ?");
            $stmt->execute([$ma_ho]);
            $existing = $stmt->fetch();
            
            if ($existing) {
                // Update hộ đã tồn tại
                $stmt = $pdo->prepare("
                    UPDATE households SET 
                    ho_ten_chu_ho = ?, dia_chi = ?, ap = ?, so_thanh_vien = ?, 
                    dien_thoai = ?, dan_toc = ?, loai_ho = ?, ghi_chu = ?, updated_at = CURRENT_TIMESTAMP
                    WHERE ma_ho = ?
                ");
                
                $result = $stmt->execute([
                    $ho_ten_chu_ho,
                    $dia_chi,
                    $ap,
                    $so_thanh_vien,
                    $dien_thoai,
                    $dan_toc,
                    $loai_ho,
                    $ghi_chu,
                    $ma_ho
                ]);
                
                if ($result) {
                    $updated++;
                } else {
                    $errorInfo = $stmt->errorInfo();
                    $errors[] = "Dòng " . ($index + 1) . ": Lỗi khi cập nhật hộ '{$ma_ho}' - " . $errorInfo[2];
                }
            } else {
                // Insert hộ mới
                $stmt = $pdo->prepare("
                    INSERT INTO households 
                    (ma_ho, ho_ten_chu_ho, dia_chi, ap, so_thanh_vien, dien_thoai, dan_toc, loai_ho, ghi_chu, trang_thai)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 1)
                ");
                
                $result = $stmt->execute([
                    $ma_ho,
                    $ho_ten_chu_ho,
                    $dia_chi,
                    $ap,
                    $so_thanh_vien,
                    $dien_thoai,
                    $dan_toc,
                    $loai_ho,
                    $ghi_chu
                ]);
                
                if ($result) {
                    $imported++;
                } else {
                    $errorInfo = $stmt->errorInfo();
                    $errors[] = "Dòng " . ($index + 1) . ": Lỗi khi thêm hộ '{$ma_ho}' - " . $errorInfo[2];
                }
            }
        }
        
        $pdo->commit();
        
        return [
            'status' => 'success',
            'data' => [
                'total' => count($householdsData),
                'success' => $imported + $updated,
                'imported' => $imported,
                'updated' => $updated,
                'errors' => $errors
            ],
            'message' => 'Import hoàn tất'
        ];
        
    } catch (Exception $e) {
        if ($pdo) {
            $pdo->rollBack();
        }
        return [
            'status' => 'error',
            'message' => 'Lỗi database: ' . $e->getMessage(),
            'data' => [
                'total' => 0,
                'success' => 0,
                'imported' => 0,
                'updated' => 0,
                'errors' => ['Lỗi hệ thống: ' . $e->getMessage()]
            ]
        ];
    }
}

function processCSVFile($filepath) {
    $households = [];
    
    if (($handle = fopen($filepath, "r")) !== FALSE) {
        // Đọc dòng tiêu đề với delimiter là dấu chấm phẩy
        $headers = fgetcsv($handle, 0, ';'); // THÊM ';' Ở ĐÂY
        if ($headers === FALSE) {
            return $households;
        }
        
        // Chuẩn hóa tiêu đề
        $normalizedHeaders = [];
        foreach ($headers as $header) {
            // Remove BOM và khoảng trắng
            $header = preg_replace('/^\xEF\xBB\xBF/', '', $header);
            $normalizedHeader = strtolower(trim($header));
            $normalizedHeader = preg_replace('/\s+/', '_', $normalizedHeader);
            $normalizedHeaders[] = $normalizedHeader;
        }
        
        // Debug headers
        error_log("Normalized Headers: " . print_r($normalizedHeaders, true));
        
        $lineNumber = 1;
        while (($row = fgetcsv($handle, 0, ';')) !== FALSE) { // THÊM ';' Ở ĐÂY
            $lineNumber++;
            
            if (count($row) < 2) {
                continue; // Bỏ qua dòng trống
            }
            
            $household = [];
            foreach ($normalizedHeaders as $index => $header) {
                if (isset($row[$index])) {
                    $household[$header] = trim($row[$index]);
                }
            }
            
            // Debug first few rows
            if ($lineNumber <= 3) {
                error_log("Row $lineNumber: " . print_r($household, true));
            }
            
            // Map các tên cột khác nhau về tên chuẩn
            $standardHousehold = [];
            $columnMapping = [
                'ma_ho' => ['ma_ho', 'mã_hộ', 'mahh'],
                'ho_ten_chu_ho' => ['ho_ten_chu_ho', 'họ_tên_chủ_hộ', 'chu_ho'],
                'dia_chi' => ['dia_chi', 'địa_chỉ', 'address'],
                'ap' => ['ap', 'ấp', 'apnum'],
                'so_thanh_vien' => ['so_thanh_vien', 'số_thành_viên', 'thanh_vien'],
                'dien_thoai' => ['dien_thoai', 'điện_thoại', 'phone'],
                'dan_toc' => ['dan_toc', 'dân_tộc', 'dantoc'],
                'loai_ho' => ['loai_ho', 'loại_hộ', 'type'],
                'ghi_chu' => ['ghi_chu', 'ghi_chú', 'note']
            ];
            
            foreach ($columnMapping as $standardKey => $possibleKeys) {
                foreach ($possibleKeys as $key) {
                    if (isset($household[$key]) && !empty($household[$key])) {
                        $standardHousehold[$standardKey] = $household[$key];
                        break;
                    }
                }
            }
            
            if (!empty($standardHousehold)) {
                $households[] = $standardHousehold;
            }
        }
        fclose($handle);
        
        error_log("Total households processed: " . count($households));
    }
    
    return $households;
}
// Xử lý request API (nếu gọi trực tiếp)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['file'])) {
    $householdsData = processCSVFile($_FILES['file']['tmp_name']);
    $result = importHouseholds($householdsData);
    echo json_encode($result, JSON_UNESCAPED_UNICODE);
    exit;
}
?>