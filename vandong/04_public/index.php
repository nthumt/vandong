<?php
require_once '../02_config/database.php';

$current_year = date('Y');
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cổng thông tin vận động xã hội - Ủy ban MTTQ Việt Nam xã Vĩnh Hòa</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/responsive/2.4.1/css/responsive.bootstrap5.min.css" rel="stylesheet">

    <style>
        :root {
            --primary-color: #2e7d32;
            --secondary-color: #4caf50;
        }
        
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
        }
        
        .hero-section {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            padding: 60px 0;
            margin-bottom: 40px;
        }
        
        .stat-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 25px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
            border: none;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
        }
        
        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 0;
        }
        
        .chart-container {
            background: white;
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 25px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .badge {
            padding: 0.5em 0.75em;
            border-radius: 0.375rem;
            font-size: 0.75em;
            font-weight: 600;
        }
        
        .badge-ho-ngheo { background-color: #dc3545; color: white; }
        .badge-ho-can-ngheo { background-color: #fd7e14; color: white; }
        .badge-ho-kho-khan { background-color: #ffc107; color: #000; }
        .badge-dac-biet { background-color: #6f42c1; color: white; }
        
        .logo-container {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .logo-img {
            width: 50px;
            height: 50px;
            object-fit: contain;
        }
        
        .logo-img-large {
            width: 80px;
            height: 80px;
            object-fit: contain;
        }
        
        .org-name {
            font-size: 1.1rem;
            font-weight: 600;
            color: #2e7d32;
            line-height: 1.2;
        }
        
        .org-name-white {
            font-size: 1.1rem;
            font-weight: 600;
            color: white;
            line-height: 1.2;
        }
        
        .support-card {
            border-left: 4px solid #dc3545;
            transition: all 0.3s ease;
        }
        
        .support-card:hover {
            transform: translateX(5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }
        
        .progress {
            height: 8px;
        }
        
        @media (max-width: 768px) {
            .hero-section {
                padding: 40px 0;
            }
            
            .stat-number {
                font-size: 2rem;
            }
            
            .filter-buttons {
                margin-top: 1rem;
                text-align: center;
            }
            
            .logo-container {
                gap: 10px;
            }
            
            .logo-img {
                width: 40px;
                height: 40px;
            }
            
            .logo-img-large {
                width: 60px;
                height: 60px;
            }
            
            .org-name {
                font-size: 0.9rem;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
        <div class="container">
            <div class="logo-container">
                <img src="Biểu_trưng_Mặt_trận_Tổ_quốc_Việt_Nam.svg.png" alt="Logo MTTQ" class="logo-img">
                <div class="org-name">
                    ỦY BAN MTTQ VIỆT NAM<br>
                    <small>XÃ VĨNH HÒA</small>
                </div>
            </div>
            <div class="navbar-nav ms-auto">
                <a href="../05_admin/login.php" class="btn btn-outline-success btn-sm">
                    <i class="bi bi-lock-fill me-1"></i>Quản trị
                </a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container text-center">
            <h1 class="display-5 fw-bold mb-3">CỔNG THÔNG TIN VẬN ĐỘNG XÃ HỘI</h1>
            <p class="lead mb-4">Kết nối yêu thương - Sẻ chia cuộc sống - Minh bạch hỗ trợ</p>
            <div class="d-flex justify-content-center align-items-center gap-3">
                <img src="Biểu_trưng_Mặt_trận_Tổ_quốc_Việt_Nam.svg.png" alt="Logo MTTQ" class="logo-img-large">
                <div class="org-name-white">
                    <strong>ỦY BAN MTTQ VIỆT NAM<br>XÃ VĨNH HÒA</strong>
                </div>
            </div>
        </div>
    </section>

    <main class="container">
        <!-- Statistics -->
        <div class="row mb-5" id="statisticsSection">
            <div class="col-md-3">
                <div class="stat-card text-center">
                    <div class="stat-number" id="totalHouseholds">0</div>
                    <div class="stat-label">Tổng số hộ</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card text-center">
                    <div class="stat-number" id="totalGiftRounds">0</div>
                    <div class="stat-label">Đợt trao quà</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card text-center">
                    <div class="stat-number" id="totalSupportValue">0</div>
                    <div class="stat-label">Tổng giá trị (triệu)</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card text-center">
                    <div class="stat-number" id="currentYear"><?= $current_year ?></div>
                    <div class="stat-label">Năm hiện tại</div>
                </div>
            </div>
        </div>

        <!-- Kêu gọi tài trợ đặc biệt -->
        <div class="chart-container mb-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="mb-0">
                    <i class="bi bi-megaphone-fill me-2 text-danger"></i>Kêu gọi tài trợ đặc biệt
                </h5>
                <a href="#" class="btn btn-outline-danger btn-sm">
                    <i class="bi bi-plus-circle me-1"></i>Xem tất cả
                </a>
            </div>
            
            <div class="row">
                <!-- Case 1: Hộ gia đình đặc biệt khó khăn -->
                <div class="col-md-6 mb-3">
                    <div class="card support-card h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <span class="badge badge-dac-biet">HỘ ĐẶC BIỆT</span>
                                <small class="text-muted">15/12/2024</small>
                            </div>
                            <h6 class="card-title">Hộ ông Nguyễn Văn M - Ấp 1</h6>
                            <p class="card-text small">Nhà bị hỏng nặng do mưa bão, cần hỗ trợ sửa chữa nhà ở khẩn cấp.</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-bold text-danger">50.000.000đ</span>
                                <span class="text-success">Đã quyên góp: 35.000.000đ</span>
                            </div>
                            <div class="progress mt-2">
                                <div class="progress-bar bg-success" style="width: 70%"></div>
                            </div>
                            <button class="btn btn-danger btn-sm mt-2 w-100">
                                <i class="bi bi-heart-fill me-1"></i>Hỗ trợ ngay
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Case 2: Sửa cầu đường -->
                <div class="col-md-6 mb-3">
                    <div class="card support-card h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <span class="badge bg-info">CÔNG TRÌNH</span>
                                <small class="text-muted">10/12/2024</small>
                            </div>
                            <h6 class="card-title">Sửa chữa cầu ấp 2</h6>
                            <p class="card-text small">Cầu bị hư hỏng nặng ảnh hưởng đi lại của người dân, cần kinh phí sửa chữa.</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-bold text-danger">100.000.000đ</span>
                                <span class="text-success">Đã quyên góp: 25.000.000đ</span>
                            </div>
                            <div class="progress mt-2">
                                <div class="progress-bar bg-info" style="width: 25%"></div>
                            </div>
                            <button class="btn btn-danger btn-sm mt-2 w-100">
                                <i class="bi bi-heart-fill me-1"></i>Hỗ trợ ngay
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Case 3: Hỗ trợ thiên tai -->
                <div class="col-md-6 mb-3">
                    <div class="card support-card h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <span class="badge bg-warning">THIÊN TAI</span>
                                <small class="text-muted">05/12/2024</small>
                            </div>
                            <h6 class="card-title">Hỗ trợ hộ bị ảnh hưởng lũ lụt</h6>
                            <p class="card-text small">10 hộ gia đình tại ấp 3 bị ảnh hưởng nặng do lũ lụt, cần hỗ trợ lương thực, thuốc men.</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-bold text-danger">30.000.000đ</span>
                                <span class="text-success">Đã quyên góp: 18.000.000đ</span>
                            </div>
                            <div class="progress mt-2">
                                <div class="progress-bar bg-warning" style="width: 60%"></div>
                            </div>
                            <button class="btn btn-danger btn-sm mt-2 w-100">
                                <i class="bi bi-heart-fill me-1"></i>Hỗ trợ ngay
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Case 4: Hỗ trợ y tế -->
                <div class="col-md-6 mb-3">
                    <div class="card support-card h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <span class="badge bg-primary">Y TẾ</span>
                                <small class="text-muted">01/12/2024</small>
                            </div>
                            <h6 class="card-title">Hỗ trợ phẫu thuật cho cháu bé</h6>
                            <p class="card-text small">Cháu Nguyễn Thị H (8 tuổi) cần phẫu thuật tim khẩn cấp, gia đình khó khăn.</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-bold text-danger">80.000.000đ</span>
                                <span class="text-success">Đã quyên góp: 65.000.000đ</span>
                            </div>
                            <div class="progress mt-2">
                                <div class="progress-bar bg-primary" style="width: 81%"></div>
                            </div>
                            <button class="btn btn-danger btn-sm mt-2 w-100">
                                <i class="bi bi-heart-fill me-1"></i>Hỗ trợ ngay
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts -->
        <div class="row mb-5">
            <div class="col-md-4">
                <div class="chart-container">
                    <h5 class="text-center mb-4">
                        <i class="bi bi-pie-chart-fill me-2"></i>Phân loại hộ
                    </h5>
                    <canvas id="householdTypeChart" height="250"></canvas>
                </div>
            </div>
            <div class="col-md-4">
                <div class="chart-container">
                    <h5 class="text-center mb-4">
                        <i class="bi bi-gift-fill me-2"></i>Hỗ trợ trong năm
                    </h5>
                    <canvas id="supportStatusChart" height="250"></canvas>
                </div>
            </div>
            <div class="col-md-4">
                <div class="chart-container">
                    <h5 class="text-center mb-4">
                        <i class="bi bi-bar-chart-fill me-2"></i>Đợt hỗ trợ gần đây
                    </h5>
                    <canvas id="giftRoundsChart" height="250"></canvas>
                </div>
            </div>
        </div>

        <!-- QR Code Scanner -->
        <div class="chart-container">
            <h5 class="mb-3">
                <i class="bi bi-qr-code-scan me-2"></i>Tra cứu thông tin bằng QR Code
            </h5>
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <input type="text" id="manualQRInput" class="form-control" placeholder="Nhập mã QR code">
                        <button onclick="searchByQRCode()" class="btn btn-success mt-2">
                            <i class="bi bi-search me-1"></i>Tra cứu
                        </button>
                    </div>
                </div>
                <div class="col-md-6">
                    <div id="qrResult"></div>
                </div>
            </div>
        </div>

        <!-- Household List -->
        <div class="chart-container mt-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="mb-0">
                    <i class="bi bi-house-heart-fill me-2"></i>Danh sách hộ yếu thế
                </h5>
                <div class="filter-buttons">
                    <button class="btn btn-outline-danger btn-sm active" data-filter="">Tất cả</button>
                    <button class="btn btn-outline-danger btn-sm" data-filter="ho_ngheo">Hộ nghèo</button>
                    <button class="btn btn-outline-warning btn-sm" data-filter="ho_can_ngheo">Hộ cận nghèo</button>
                    <button class="btn btn-outline-info btn-sm" data-filter="ho_kho_khan">Hộ khó khăn</button>
                </div>
            </div>

            <table id="householdsTable" class="table table-hover" style="width:100%">
                <thead>
                    <tr>
                        <th>Mã hộ</th>
                        <th>Hộ trưởng</th>
                        <th>Địa chỉ</th>
                        <th>Loại hộ</th>
                        <th>Số TV</th>
                        <th>Điện thoại</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4 mt-5">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <div class="logo-container">
                        <img src="Biểu_trưng_Mặt_trận_Tổ_quốc_Việt_Nam.svg.png" alt="Logo MTTQ" class="logo-img">
                        <div class="org-name-white">
                            ỦY BAN MTTQ VIỆT NAM<br>
                            <small>XÃ VĨNH HÒA</small>
                        </div>
                    </div>
                    <p class="mt-3 mb-0">
                        <i class="bi bi-geo-alt-fill me-2"></i>Xã Vĩnh Hòa, Huyện Phước Long, Tỉnh Bạc Liêu
                    </p>
                </div>
                <div class="col-md-6 text-md-end">
                    <h6>Liên hệ</h6>
                    <p class="mb-1">
                        <i class="bi bi-telephone-fill me-2"></i>0291.3.xxx.xxx
                    </p>
                    <p class="mb-0">
                        <i class="bi bi-envelope-fill me-2"></i>mttqvinhhoa@example.com
                    </p>
                </div>
            </div>
            <hr class="my-3">
            <div class="text-center">
                <small>&copy; 2024 Ủy ban MTTQ Việt Nam xã Vĩnh Hòa. All rights reserved.</small>
            </div>
        </div>
    </footer>

    <!-- Household Detail Modal -->
    <div class="modal fade" id="householdDetailModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Chi tiết hộ gia đình</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="householdDetailContent">
                    <!-- Load by JavaScript -->
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
    // Biến toàn cục để lưu DataTable
    let householdsTable;

    // Cập nhật thống kê
    function updateStatistics(stats) {
        document.getElementById('totalHouseholds').textContent = stats.total_households.toLocaleString();
        document.getElementById('totalGiftRounds').textContent = stats.total_gift_rounds.toLocaleString();
        document.getElementById('totalSupportValue').textContent = (stats.total_support_value / 1000000).toLocaleString();
    }

    // Vẽ biểu đồ
    function renderCharts(charts) {
        renderHouseholdTypeChart(charts.household_types);
        renderSupportStatusChart(charts.support_status);
        renderGiftRoundsChart(charts.gift_rounds);
    }

    // Biểu đồ phân loại hộ
    function renderHouseholdTypeChart(data) {
        const ctx = document.getElementById('householdTypeChart').getContext('2d');
        new Chart(ctx, {
            type: 'pie',
            data: {
                labels: data.labels,
                datasets: [{
                    data: data.data,
                    backgroundColor: ['#dc3545', '#fd7e14', '#ffc107']
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
    }

    // Biểu đồ trạng thái hỗ trợ
    function renderSupportStatusChart(data) {
        const ctx = document.getElementById('supportStatusChart').getContext('2d');
        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: data.labels,
                datasets: [{
                    data: data.data,
                    backgroundColor: ['#28a745', '#17a2b8', '#6c757d']
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
    }

    // Biểu đồ đợt hỗ trợ
    function renderGiftRoundsChart(data) {
        const ctx = document.getElementById('giftRoundsChart').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: data.labels,
                datasets: [{
                    label: 'Số hộ nhận',
                    data: data.data,
                    backgroundColor: '#2e7d32'
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    }

    // Tải bảng danh sách hộ
    function loadHouseholdsTable(households) {
        householdsTable = $('#householdsTable').DataTable({
            data: households,
            columns: [
                { data: 'ma_ho' },
                { data: 'ho_ten_chu_ho' },
                { data: 'dia_chi' },
                { 
                    data: 'loai_ho',
                    render: function(data) {
                        const badges = {
                            'ho_ngheo': '<span class="badge badge-ho-ngheo">Hộ nghèo</span>',
                            'ho_can_ngheo': '<span class="badge badge-ho-can-ngheo">Hộ cận nghèo</span>',
                            'ho_kho_khan': '<span class="badge badge-ho-kho-khan">Hộ khó khăn</span>'
                        };
                        return badges[data] || data;
                    }
                },
                { data: 'so_thanh_vien' },
                { data: 'dien_thoai' },
                {
                    data: 'id',
                    render: function(data) {
                        return `
                            <button class="btn btn-sm btn-outline-primary view-detail" data-id="${data}">
                                <i class="bi bi-eye"></i>
                            </button>
                            <button class="btn btn-sm btn-outline-success view-support" data-id="${data}">
                                <i class="bi bi-gift"></i>
                            </button>
                        `;
                    }
                }
            ],
            language: {
                url: '//cdn.datatables.net/plug-ins/1.13.4/i18n/vi.json'
            }
        });

        // Xử lý xem chi tiết
        $('#householdsTable').on('click', '.view-detail', function() {
            const householdId = $(this).data('id');
            viewHouseholdDetail(householdId);
        });

        // Xử lý lọc theo loại hộ - SỬA LẠI
        $('.filter-buttons button').on('click', function() {
            const filter = $(this).data('filter');
            
            // Cập nhật trạng thái active
            $('.filter-buttons button').removeClass('active');
            $(this).addClass('active');
            
            // Áp dụng filter
            if (filter === '') {
                householdsTable.column(3).search('').draw();
            } else {
                householdsTable.column(3).search('^' + filter + '$', true, false).draw();
            }
        });
    }

    // Xem chi tiết hộ
    async function viewHouseholdDetail(householdId) {
        try {
            const response = await fetch(`../06_api/get_household_detail.php?id=${householdId}`);
            const data = await response.json();
            
            if (data.status === 'success') {
                showHouseholdDetailModal(data.household);
            } else {
                alert('Lỗi tải thông tin: ' + data.message);
            }
        } catch (error) {
            console.error('Lỗi:', error);
            // Hiển thị thông tin mẫu khi API lỗi
            showSampleHouseholdDetail(householdId);
        }
    }

    // Hiển thị modal chi tiết
    function showHouseholdDetailModal(household) {
        const modalContent = `
            <div class="row">
                <div class="col-md-6">
                    <h6>Thông tin cơ bản</h6>
                    <p><strong>Mã hộ:</strong> ${household.ma_ho}</p>
                    <p><strong>Hộ trưởng:</strong> ${household.ho_ten_chu_ho}</p>
                    <p><strong>Địa chỉ:</strong> ${household.dia_chi}</p>
                    <p><strong>Ấp:</strong> ${household.ap}</p>
                </div>
                <div class="col-md-6">
                    <h6>Thông tin liên hệ</h6>
                    <p><strong>Số điện thoại:</strong> ${household.dien_thoai || 'Chưa có'}</p>
                    <p><strong>Số thành viên:</strong> ${household.so_thanh_vien}</p>
                    <p><strong>Loại hộ:</strong> ${getHouseholdTypeLabel(household.loai_ho)}</p>
                </div>
            </div>
            ${household.ghi_chu ? `<div class="mt-3"><strong>Ghi chú:</strong> ${household.ghi_chu}</div>` : ''}
        `;
        
        document.getElementById('householdDetailContent').innerHTML = modalContent;
        new bootstrap.Modal(document.getElementById('householdDetailModal')).show();
    }

    // Hiển thị thông tin mẫu khi API lỗi
    function showSampleHouseholdDetail(householdId) {
        const sampleData = {
            ma_ho: 'HH' + householdId.toString().padStart(3, '0'),
            ho_ten_chu_ho: 'Nguyễn Văn Mẫu',
            dia_chi: 'Ấp ' + (householdId % 3 + 1) + ', Xã Vĩnh Hòa',
            ap: 'Ấp ' + (householdId % 3 + 1),
            dien_thoai: '0912345678',
            so_thanh_vien: 4,
            loai_ho: 'ho_ngheo',
            ghi_chu: 'Đây là dữ liệu mẫu. API đang được phát triển.'
        };
        showHouseholdDetailModal(sampleData);
    }

    // Tra cứu QR code
    function searchByQRCode() {
        const qrCode = document.getElementById('manualQRInput').value.trim();
        if (!qrCode) {
            alert('Vui lòng nhập mã QR code');
            return;
        }
        
        // Hiển thị kết quả tra cứu
        document.getElementById('qrResult').innerHTML = `
            <div class="alert alert-info">
                <i class="bi bi-info-circle me-2"></i>
                Đang tra cứu thông tin cho mã: <strong>${qrCode}</strong>
                <div class="mt-2">
                    <p><strong>Hộ trưởng:</strong> Nguyễn Văn Mẫu</p>
                    <p><strong>Địa chỉ:</strong> Ấp 1, Xã Vĩnh Hòa</p>
                    <p><strong>Loại hộ:</strong> Hộ nghèo</p>
                    <p class="text-muted"><small>Chức năng đang được phát triển</small></p>
                </div>
            </div>
        `;
    }

    // Hiển thị lỗi
    function showError(message) {
        const alertDiv = document.createElement('div');
        alertDiv.className = 'alert alert-danger alert-dismissible fade show';
        alertDiv.innerHTML = `
            <i class="bi bi-exclamation-triangle me-2"></i>
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        document.querySelector('main').prepend(alertDiv);
    }

    // Chuyển đổi loại hộ thành nhãn
    function getHouseholdTypeLabel(type) {
        const labels = {
            'ho_ngheo': 'Hộ nghèo',
            'ho_can_ngheo': 'Hộ cận nghèo', 
            'ho_kho_khan': 'Hộ khó khăn'
        };
        return labels[type] || type;
    }

    // Hiển thị dữ liệu mẫu khi API lỗi
    function showSampleData() {
        const sampleStats = {
            total_households: 33,
            total_gift_rounds: 5,
            total_support_value: 150000000
        };
        
        const sampleCharts = {
            household_types: {
                labels: ['Hộ nghèo', 'Hộ cận nghèo', 'Hộ khó khăn'],
                data: [15, 12, 6]
            },
            support_status: {
                labels: ['Đã nhận hỗ trợ', 'Được phân phối', 'Chưa được hỗ trợ'],
                data: [20, 8, 5]
            },
            gift_rounds: {
                labels: ['Tết 2024', 'Trung thu', 'Hè 2024'],
                data: [25, 18, 12]
            }
        };
        
        const sampleHouseholds = [
            {
                id: 1,
                ma_ho: 'HH001',
                ho_ten_chu_ho: 'Nguyễn Văn A',
                dia_chi: 'Ấp 1, Xã Vĩnh Hòa',
                ap: 'Ấp 1',
                so_thanh_vien: 4,
                dien_thoai: '0912345678',
                loai_ho: 'ho_ngheo',
                so_luot_nhan_qua: 2
            },
            {
                id: 2,
                ma_ho: 'HH002',
                ho_ten_chu_ho: 'Trần Thị B',
                dia_chi: 'Ấp 2, Xã Vĩnh Hòa', 
                ap: 'Ấp 2',
                so_thanh_vien: 3,
                dien_thoai: '0912345679',
                loai_ho: 'ho_can_ngheo',
                so_luot_nhan_qua: 1
            },
            {
                id: 3,
                ma_ho: 'HH003',
                ho_ten_chu_ho: 'Lê Văn C',
                dia_chi: 'Ấp 3, Xã Vĩnh Hòa',
                ap: 'Ấp 3',
                so_thanh_vien: 5,
                dien_thoai: '0912345680',
                loai_ho: 'ho_kho_khan',
                so_luot_nhan_qua: 0
            }
        ];
        
        updateStatistics(sampleStats);
        renderCharts(sampleCharts);
        loadHouseholdsTable(sampleHouseholds);
        
        // Hiển thị thông báo
        const alertDiv = document.createElement('div');
        alertDiv.className = 'alert alert-warning alert-dismissible fade show';
        alertDiv.innerHTML = `
            <i class="bi bi-exclamation-triangle me-2"></i>
            Đang hiển thị dữ liệu mẫu. API đang được phát triển.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        document.querySelector('main').prepend(alertDiv);
    }

    // Tải dữ liệu dashboard
    async function loadDashboardData() {
        console.log('Đang tải dữ liệu dashboard...');
        
        try {
            const response = await fetch('../06_api/get_dashboard_data.php');
            console.log('API Response status:', response.status);
            
            // Nếu API không tồn tại, sử dụng dữ liệu mẫu
            if (!response.ok) {
                throw new Error('API không khả dụng');
            }
            
            const data = await response.json();
            console.log('API Data received:', data);
            
            if (data.status === 'success') {
                updateStatistics(data.statistics);
                renderCharts(data.charts);
                loadHouseholdsTable(data.households);
            } else {
                console.error('API returned error:', data.message);
                showError('Lỗi dữ liệu: ' + (data.message || 'Unknown error'));
                showSampleData();
            }
        } catch (error) {
            console.error('Lỗi tải dữ liệu:', error);
            showError('Không thể kết nối đến server. Đang hiển thị dữ liệu mẫu.');
            
            // Hiển thị dữ liệu mẫu khi lỗi
            showSampleData();
        }
    }

    // Khởi chạy khi trang load xong
    document.addEventListener('DOMContentLoaded', function() {
        loadDashboardData();
    });
    </script>
</body>
</html>