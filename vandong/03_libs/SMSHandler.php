<?php
class SMSHandler {
    private $conn;
    
    public function __construct($database_conn) {
        $this->conn = $database_conn;
    }
    
    public function sendGiftNotification($household_id, $gift_round_id) {
        try {
            $sql = "SELECT h.dien_thoai, h.ho_ten_chu_ho, g.ten_dot, g.ngay_bat_dau, g.dia_diem_tang 
                    FROM households h 
                    JOIN gift_distributions gd ON h.id = gd.household_id 
                    JOIN gift_rounds g ON gd.gift_round_id = g.id 
                    WHERE h.id = ? AND g.id = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([$household_id, $gift_round_id]);
            $data = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($data && $data['dien_thoai']) {
                $message = "Kinh gui ong/ba {$data['ho_ten_chu_ho']}. MTTQ xa Vinh Hoa thong bao dot tang qua '{$data['ten_dot']}' se duoc to chuc vao {$data['ngay_bat_dau']} tai {$data['dia_diem_tang']}. Xin cam on!";
                
                return $this->sendSMS($data['dien_thoai'], $message, 'gift_notification');
            }
            
            return false;
        } catch (PDOException $e) {
            error_log("SMS Error: " . $e->getMessage());
            return false;
        }
    }
    
    private function sendSMS($phone, $message, $template_type) {
        // TẠM THỜI: Ghi log thay vì gửi SMS thật
        // Khi có tài khoản SMS, tích hợp API thật tại đây
        
        $this->logSMS($phone, $message, $template_type, 'pending', 'SMS service not configured');
        return true;
        
        /*
        // CODE GỬI SMS THẬT (sẽ thêm sau khi có tài khoản)
        $api_url = "http://api.viettel.com/sms/send";
        $data = [
            'phone' => $phone,
            'message' => $message,
            'brandname' => SMS_BRANDNAME,
            'api_key' => SMS_API_KEY
        ];
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $api_url);
        // ... rest of CURL code
        */
    }
    
    private function logSMS($phone, $message, $template_type, $status, $response) {
        $sql = "INSERT INTO sms_logs (phone_number, message, template_type, status, response_data) 
                VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$phone, $message, $template_type, $status, $response]);
    }
}
?>