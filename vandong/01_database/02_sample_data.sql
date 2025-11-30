-- Thêm nhà tài trợ mẫu
INSERT INTO sponsors (ten_nha_tai_tro, loai_hinh, dien_thoai) VALUES
('Công ty ABC', 'Doanh nghiệp tư nhân', '02838456789'),
('Quỹ từ thiện XYZ', 'Tổ chức phi lợi nhuận', '02838456790'),
('Hội phụ huynh', 'Cộng đồng', '0912345690');

-- Thêm đợt tặng quà mẫu
INSERT INTO gift_rounds (ma_dot, ten_dot, sponsor_id, ngay_bat_dau, ngay_ket_thuc, tong_kinh_phi) VALUES
('TET2024', 'Trao quà Tết Giáp Thìn 2024', 1, '2024-01-20', '2024-01-25', 50000000),
('TRUNGTHU2024', 'Trung thu cho em 2024', 2, '2024-09-15', '2024-09-20', 30000000);

-- Thêm quà tặng mẫu
INSERT INTO gift_items (gift_round_id, ten_qua, don_vi_tinh, so_luong, gia_tri_don_vi, thanh_tien) VALUES
(1, 'Gạo', 'kg', 500, 20000, 10000000),
(1, 'Dầu ăn', 'chai', 200, 35000, 7000000),
(1, 'Mì gói', 'thùng', 100, 80000, 8000000),
(2, 'Bánh trung thu', 'hộp', 300, 80000, 24000000),
(2, 'Lồng đèn', 'cái', 300, 15000, 4500000);

-- Thêm phân phối quà mẫu
INSERT INTO gift_distributions (gift_round_id, household_id, ngay_nhan, da_nhan) VALUES
(1, 1, '2024-01-21', TRUE),
(1, 2, '2024-01-22', TRUE),
(2, 1, '2024-09-16', TRUE),
(2, 3, NULL, FALSE);