<?php
session_start();
require_once '../02_config/database.php';

// Check authentication
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

// Get statistics for dashboard
try {
    // Total households
    $sql = "SELECT COUNT(*) as total FROM households";
    $total_households = $conn->query($sql)->fetch(PDO::FETCH_ASSOC)['total'];
    
    // Total gift rounds
    $sql = "SELECT COUNT(*) as total FROM gift_rounds";
    $total_rounds = $conn->query($sql)->fetch(PDO::FETCH_ASSOC)['total'];
    
    // Total support value
    $sql = "SELECT SUM(thanh_tien) as total FROM gift_items";
    $total_value = $conn->query($sql)->fetch(PDO::FETCH_ASSOC)['total'];
    
    // Households by type for current year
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
    $household_types = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Recent gift rounds
    $sql = "SELECT gr.*, s.ten_nha_tai_tro 
            FROM gift_rounds gr 
            LEFT JOIN sponsors s ON gr.sponsor_id = s.id 
            ORDER BY gr.created_at DESC 
            LIMIT 5";
    $recent_rounds = $conn->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    
    // Recent households
    $sql = "SELECT * FROM households ORDER BY created_at DESC LIMIT 5";
    $recent_households = $conn->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    
} catch (PDOException $e) {
    $error = "Lỗi tải dữ liệu: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - MTTQ Vĩnh Hòa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        .sidebar {
            background: linear-gradient(180deg, #2c3e50 0%, #3498db 100%);
            color: white;
            min-height: 100vh;
        }
        .sidebar .nav-link {
            color: white;
            padding: 12px 20px;
            border-radius: 5px;
            margin: 2px 0;
            transition: all 0.3s ease;
        }
        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            background: rgba(255,255,255,0.1);
            transform: translateX(5px);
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
            color: #2e7d32;
            margin-bottom: 0;
        }
        .badge-ho-ngheo { background: #dc3545; }
        .badge-ho-can-ngheo { background: #fd7e14; }
        .badge-ho-kho-khan { background: #ffc107; color: #000; }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <?php include 'sidebar.php'; ?>

            <!-- Main content -->
            <div class="col-md-9 col-lg-10 ms-sm-auto px-4 py-4">
                <!-- Header -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h4 class="mb-1 fw-bold text-primary">
                            <i class="bi bi-speedometer2 me-2"></i>
                            Dashboard Quản trị
                        </h4>
                        <p class="text-muted mb-0">Tổng quan hệ thống MTTQ Vĩnh Hòa</p>
                    </div>
                    <div class="d-flex align-items-center">
                        <span class="me-3">Xin chào, <?= htmlspecialchars($_SESSION['admin_name']) ?></span>
                        <a href="../04_public/index.php" class="btn btn-outline-success btn-sm" target="_blank">
                            <i class="bi bi-eye me-1"></i>Xem website
                        </a>
                    </div>
                </div>

                <?php if (isset($error)): ?>
                    <div class="alert alert-danger">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        <?= $error ?>
                    </div>
                <?php endif; ?>

                <!-- Statistics -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="stat-card text-center">
                            <i class="bi bi-house display-6 text-success mb-3"></i>
                            <div class="stat-number"><?= number_format($total_households) ?></div>
                            <p class="text-muted mb-0">Tổng số hộ</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card text-center">
                            <i class="bi bi-gift display-6 text-primary mb-3"></i>
                            <div class="stat-number"><?= number_format($total_rounds) ?></div>
                            <p class="text-muted mb-0">Đợt trao quà</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card text-center">
                            <i class="bi bi-currency-exchange display-6 text-warning mb-3"></i>
                            <div class="stat-number"><?= number_format($total_value / 1000000, 1) ?></div>
                            <p class="text-muted mb-0">Tổng giá trị (triệu)</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card text-center">
                            <i class="bi bi-calendar display-6 text-info mb-3"></i>
                            <div class="stat-number"><?= date('Y') ?></div>
                            <p class="text-muted mb-0">Năm hiện tại</p>
                        </div>
                    </div>
                </div>

                <!-- Household Types -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <div class="stat-card">
                            <h5 class="mb-4">
                                <i class="bi bi-pie-chart me-2"></i>
                                Phân loại hộ năm <?= $current_year ?>
                            </h5>
                            <?php if ($household_types): ?>
                                <div class="table-responsive">
                                    <table class="table table-sm">
                                        <thead>
                                            <tr>
                                                <th>Loại hộ</th>
                                                <th>Số lượng</th>
                                                <th>Tỷ lệ</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($household_types as $type): ?>
                                                <tr>
                                                    <td>
                                                        <span class="badge <?= 
                                                            $type['loai_ho'] == 'ho_ngheo' ? 'badge-ho-ngheo' : 
                                                            ($type['loai_ho'] == 'ho_can_ngheo' ? 'badge-ho-can-ngheo' : 'badge-ho-kho-khan')
                                                        ?>">
                                                            <?= $type['loai_ho'] == 'ho_ngheo' ? 'Hộ nghèo' : 
                                                               ($type['loai_ho'] == 'ho_can_ngheo' ? 'Hộ cận nghèo' : 'Hộ khó khăn') ?>
                                                        </span>
                                                    </td>
                                                    <td><strong><?= $type['count'] ?></strong></td>
                                                    <td><?= round(($type['count'] / $total_households) * 100, 1) ?>%</td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php else: ?>
                                <p class="text-muted text-center">Chưa có dữ liệu phân loại hộ</p>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <!-- Quick Actions -->
                    <div class="col-md-6">
                        <div class="stat-card">
                            <h5 class="mb-4">
                                <i class="bi bi-lightning me-2"></i>
                                Thao tác nhanh
                            </h5>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <a href="households.php?action=add" class="btn btn-success w-100 h-100 py-3">
                                        <i class="bi bi-plus-circle display-6 mb-2 d-block"></i>
                                        Thêm hộ mới
                                    </a>
                                </div>
                                <div class="col-md-6">
                                    <a href="gift_rounds.php?action=add" class="btn btn-primary w-100 h-100 py-3">
                                        <i class="bi bi-gift display-6 mb-2 d-block"></i>
                                        Tạo đợt quà
                                    </a>
                                </div>
                                <div class="col-md-6">
                                    <a href="import.php" class="btn btn-info w-100 h-100 py-3">
                                        <i class="bi bi-upload display-6 mb-2 d-block"></i>
                                        Import dữ liệu
                                    </a>
                                </div>
                                <div class="col-md-6">
                                    <a href="reports.php" class="btn btn-warning w-100 h-100 py-3">
                                        <i class="bi bi-printer display-6 mb-2 d-block"></i>
                                        In báo cáo
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Data -->
                <div class="row">
                    <!-- Recent Gift Rounds -->
                    <div class="col-md-6">
                        <div class="stat-card">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5 class="mb-0">
                                    <i class="bi bi-gift me-2"></i>
                                    Đợt trao quà gần đây
                                </h5>
                                <a href="gift_rounds.php" class="btn btn-sm btn-outline-primary">Xem tất cả</a>
                            </div>
                            <?php if ($recent_rounds): ?>
                                <div class="table-responsive">
                                    <table class="table table-sm table-striped">
                                        <thead>
                                            <tr>
                                                <th>Tên đợt</th>
                                                <th>Nhà tài trợ</th>
                                                <th>Trạng thái</th>
                                                <th>Thao tác</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($recent_rounds as $round): ?>
                                                <tr>
                                                    <td><?= htmlspecialchars($round['ten_dot']) ?></td>
                                                    <td><?= htmlspecialchars($round['ten_nha_tai_tro'] ?? 'Không có') ?></td>
                                                    <td>
                                                        <span class="badge bg-<?= 
                                                            $round['trang_thai'] == 'hoan_tat' ? 'success' : 
                                                            ($round['trang_thai'] == 'dang_dien_ra' ? 'warning' : 'secondary')
                                                        ?>">
                                                            <?= $round['trang_thai'] == 'hoan_tat' ? 'Hoàn tất' : 
                                                               ($round['trang_thai'] == 'dang_dien_ra' ? 'Đang diễn ra' : 'Chuẩn bị') ?>
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <a href="gift_rounds.php?action=view&id=<?= $round['id'] ?>" class="btn btn-sm btn-outline-primary">
                                                            <i class="bi bi-eye"></i>
                                                        </a>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php else: ?>
                                <p class="text-muted text-center">Chưa có đợt trao quà nào</p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Recent Households -->
                    <div class="col-md-6">
                        <div class="stat-card">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5 class="mb-0">
                                    <i class="bi bi-house me-2"></i>
                                    Hộ gia đình mới
                                </h5>
                                <a href="households.php" class="btn btn-sm btn-outline-primary">Xem tất cả</a>
                            </div>
                            <?php if ($recent_households): ?>
                                <div class="table-responsive">
                                    <table class="table table-sm table-striped">
                                        <thead>
                                            <tr>
                                                <th>Mã hộ</th>
                                                <th>Chủ hộ</th>
                                                <th>Ấp</th>
                                                <th>Thao tác</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($recent_households as $household): ?>
                                                <tr>
                                                    <td><strong><?= htmlspecialchars($household['ma_ho']) ?></strong></td>
                                                    <td><?= htmlspecialchars($household['ho_ten_chu_ho']) ?></td>
                                                    <td><?= htmlspecialchars($household['ap']) ?></td>
                                                    <td>
                                                        <a href="households.php?action=edit&id=<?= $household['id'] ?>" class="btn btn-sm btn-outline-primary">
                                                            <i class="bi bi-pencil"></i>
                                                        </a>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php else: ?>
                                <p class="text-muted text-center">Chưa có hộ gia đình nào</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>