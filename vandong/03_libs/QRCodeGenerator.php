<?php
class QRCodeGenerator {
    private $conn;
    private $qrCodePath = '/home/tuyengia/mttq/vandong/uploads/qrcodes/';
    
    public function __construct($database_conn) {
        $this->conn = $database_conn;
    }
    
    public function generateHouseholdQRCode($household_id) {
        try {
            $sql = "SELECT * FROM qr_codes WHERE household_id = ? AND is_active = TRUE";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([$household_id]);
            $existing = $stmt->fetch();
            
            if ($existing) {
                return $existing['qr_image_path'];
            }
            
            $qr_code = uniqid('HH');
            $qr_url = QR_CODE_URL . $qr_code;
            $filename = $this->qrCodePath . $qr_code . '.png';
            
            // Tạo thư mục nếu chưa tồn tại
            if (!is_dir($this->qrCodePath)) {
                mkdir($this->qrCodePath, 0755, true);
            }
            
            // Sử dụng Google Charts API để tạo QR code
            $qr_image_url = "https://chart.googleapis.com/chart?chs=200x200&cht=qr&chl=" . urlencode($qr_url);
            $image_data = file_get_contents($qr_image_url);
            file_put_contents($filename, $image_data);
            
            $sql = "INSERT INTO qr_codes (household_id, qr_code, qr_image_path) VALUES (?, ?, ?)";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([$household_id, $qr_code, $filename]);
            
            return $filename;
        } catch (PDOException $e) {
            error_log("QR Code Error: " . $e->getMessage());
            return false;
        }
    }
    
    public function getHouseholdByQRCode($qr_code) {
        $sql = "SELECT h.*, q.qr_code 
                FROM households h 
                JOIN qr_codes q ON h.id = q.household_id 
                WHERE q.qr_code = ? AND q.is_active = TRUE";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$qr_code]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>