-- Bảng năm đánh giá
CREATE TABLE years (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nam INT UNIQUE NOT NULL,
    trang_thai ENUM('dang_danh_gia', 'hoan_tat') DEFAULT 'dang_danh_gia',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Bảng hộ yếu thế (thông tin cố định)
CREATE TABLE households (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ma_ho VARCHAR(20) UNIQUE NOT NULL,
    ho_ten_chu_ho NVARCHAR(100) NOT NULL,
    so_thanh_vien INT DEFAULT 1,
    dia_chi NVARCHAR(200),
    ap NVARCHAR(50),
    dien_thoai VARCHAR(15),
    dan_toc NVARCHAR(30),
    ton_giao NVARCHAR(30),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Bảng đánh giá hàng năm
CREATE TABLE household_assessments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    household_id INT,
    year_id INT,
    loai_ho ENUM('ho_ngheo', 'ho_can_ngheo', 'ho_kho_khan') NOT NULL,
    hoan_canh_dac_biet TEXT,
    nhu_cau_ho_tro TEXT,
    ghi_chu TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (household_id) REFERENCES households(id),
    FOREIGN KEY (year_id) REFERENCES years(id),
    UNIQUE KEY unique_household_year (household_id, year_id)
);

-- Bảng hình ảnh hoàn cảnh
CREATE TABLE household_images (
    id INT AUTO_INCREMENT PRIMARY KEY,
    household_id INT,
    image_path VARCHAR(255) NOT NULL,
    mo_ta TEXT,
    is_primary BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (household_id) REFERENCES households(id)
);

-- Bảng nhà tài trợ
CREATE TABLE sponsors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ten_nha_tai_tro NVARCHAR(200) NOT NULL,
    loai_hinh NVARCHAR(100),
    dia_chi TEXT,
    dien_thoai VARCHAR(15),
    email VARCHAR(100),
    ghi_chu TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Bảng đợt tặng quà
CREATE TABLE gift_rounds (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ma_dot VARCHAR(50) UNIQUE NOT NULL,
    ten_dot NVARCHAR(200) NOT NULL,
    sponsor_id INT,
    ngay_bat_dau DATE,
    ngay_ket_thuc DATE,
    dia_diem_tang NVARCHAR(200),
    tong_kinh_phi DECIMAL(15,2),
    mo_ta TEXT,
    trang_thai ENUM('dang_plan', 'dang_dien_ra', 'hoan_tat') DEFAULT 'dang_plan',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (sponsor_id) REFERENCES sponsors(id)
);

-- Bảng chi tiết quà tặng
CREATE TABLE gift_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    gift_round_id INT,
    ten_qua NVARCHAR(200) NOT NULL,
    don_vi_tinh NVARCHAR(50),
    so_luong INT,
    gia_tri_don_vi DECIMAL(12,2),
    thanh_tien DECIMAL(15,2),
    FOREIGN KEY (gift_round_id) REFERENCES gift_rounds(id)
);

-- Bảng phân phối quà
CREATE TABLE gift_distributions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    gift_round_id INT,
    household_id INT,
    ngay_nhan DATE,
    da_nhan BOOLEAN DEFAULT FALSE,
    hinh_anh_xac_nhan VARCHAR(255),
    ghi_chu TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (gift_round_id) REFERENCES gift_rounds(id),
    FOREIGN KEY (household_id) REFERENCES households(id),
    UNIQUE KEY unique_distribution (gift_round_id, household_id)
);

-- Bảng SMS logs
CREATE TABLE sms_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    phone_number VARCHAR(15) NOT NULL,
    message TEXT NOT NULL,
    template_type ENUM('gift_notification', 'support_announcement', 'reminder'),
    status ENUM('pending', 'sent', 'failed'),
    response_data TEXT,
    sent_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Bảng QR codes
CREATE TABLE qr_codes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    household_id INT,
    qr_code VARCHAR(100) UNIQUE NOT NULL,
    qr_image_path VARCHAR(255),
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (household_id) REFERENCES households(id)
);

-- Bảng hình ảnh minh chứng
CREATE TABLE evidence_images (
    id INT AUTO_INCREMENT PRIMARY KEY,
    gift_distribution_id INT,
    image_path VARCHAR(255) NOT NULL,
    image_type ENUM('before', 'during', 'after', 'confirmation'),
    description TEXT,
    taken_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (gift_distribution_id) REFERENCES gift_distributions(id)
);

-- Bảng báo cáo thông minh
CREATE TABLE smart_reports (
    id INT AUTO_INCREMENT PRIMARY KEY,
    report_type ENUM('yearly_comparison', 'support_trend', 'area_analysis', 'sponsor_impact'),
    report_data JSON,
    generated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    year INT
);

-- Bảng admin
CREATE TABLE admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    full_name NVARCHAR(100),
    last_login TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Bảng cài đặt hệ thống
CREATE TABLE system_settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) UNIQUE NOT NULL,
    setting_value TEXT,
    description TEXT,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- INSERT DỮ LIỆU MẪU
INSERT INTO years (nam, trang_thai) VALUES (2024, 'hoan_tat'), (2023, 'hoan_tat');

-- Insert admin user (password: admin123)
INSERT INTO admins (username, password_hash, full_name) 
VALUES ('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Quản trị viên');

-- Insert default settings
INSERT INTO system_settings (setting_key, setting_value, description) VALUES
('current_year', '2024', 'Năm đánh giá hiện tại'),
('sms_enabled', 'true', 'Kích hoạt gửi SMS'),
('qr_code_enabled', 'true', 'Kích hoạt QR Code'),
('auto_generate_reports', 'true', 'Tự động tạo báo cáo');

-- Dữ liệu mẫu households
INSERT INTO households (ma_ho, ho_ten_chu_ho, dia_chi, ap, dien_thoai, so_thanh_vien) VALUES
('HH001', 'Nguyễn Văn A', 'Ấp 1, Xã Vĩnh Hòa', 'Ấp 1', '0912345678', 4),
('HH002', 'Trần Thị B', 'Ấp 2, Xã Vĩnh Hòa', 'Ấp 2', '0912345679', 3),
('HH003', 'Lê Văn C', 'Ấp 1, Xã Vĩnh Hòa', 'Ấp 1', '0912345680', 5);

INSERT INTO household_assessments (household_id, year_id, loai_ho, hoan_canh_dac_biet, nhu_cau_ho_tro) 
SELECT h.id, y.id, 'ho_ngheo', 'Hoàn cảnh khó khăn, không có việc làm ổn định', 'Hỗ trợ lương thực, việc làm' 
FROM households h, years y WHERE y.nam = 2024 AND h.ma_ho = 'HH001';

INSERT INTO household_assessments (household_id, year_id, loai_ho, hoan_canh_dac_biet, nhu_cau_ho_tro) 
SELECT h.id, y.id, 'ho_can_ngheo', 'Con nhỏ, thu nhập thấp', 'Hỗ trợ học bổng, đồ dùng học tập' 
FROM households h, years y WHERE y.nam = 2024 AND h.ma_ho = 'HH002';