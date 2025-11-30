<?php
session_start();
require_once '../02_config/database.php';

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

$current_year = date('Y');
$action = $_GET['action'] ?? 'list';
$message = '';

try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if ($action === 'add' || $action === 'edit') {
            $ma_ho = $_POST['ma_ho'] ?? '';
            $ho_ten_chu_ho = $_POST['ho_ten_chu_ho'] ?? '';
            $dia_chi = $_POST['dia_chi'] ?? '';
            $ap = $_POST['ap'] ?? '';
            $dien_thoai = $_POST['dien_thoai'] ?? '';
            $so_thanh_vien = $_POST['so_thanh_vien'] ?? 1;
            $dan_toc = $_POST['dan_toc'] ?? 'Kinh';
            $loai_ho = $_POST['loai_ho'] ?? 'ho_kho_khan';
            
            if (empty($ma_ho) || empty($ho_ten_chu_ho)) {
                $message = '<div class="alert alert-danger">Vui lòng nhập mã hộ và họ tên chủ hộ</div>';
            } else {
                // Insert or update household
                if ($action === 'add') {
                    $sql = "INSERT INTO households (ma_ho, ho_ten_chu_ho, dia_chi, ap, dien_thoai, so_thanh_vien, dan_toc) 
                            VALUES (?, ?, ?, ?, ?, ?, ?)";
                    $stmt = $conn->prepare($sql);
                    $stmt->execute([$ma_ho, $ho_ten_chu_ho, $dia_chi, $ap, $dien_thoai, $so_thanh_vien, $dan_toc]);
                    $household_id = $conn->lastInsertId();
                    $message = '<div class="alert alert-success">Đã thêm hộ gia đình thành công</div>';
                } else {
                    $household_id = $_POST['id'];
                    $sql = "UPDATE households 
                            SET ma_ho = ?, ho_ten_chu_ho = ?, dia_chi = ?, ap = ?, dien_thoai = ?, so_thanh_vien = ?, dan_toc = ?
                            WHERE id = ?";
                    $stmt = $conn->prepare($sql);
                    $stmt->execute([$ma_ho, $ho_ten_chu_ho, $dia_chi, $ap, $dien_thoai, $so_thanh_vien, $dan_toc, $household_id]);
                    $message = '<div class="alert alert-success">Đã cập nhật hộ gia đình thành công</div>';
                }
                
                // Add/update assessment for current year
                $sql = "SELECT id FROM years WHERE nam = ?";
                $stmt = $conn->prepare($sql);
                $stmt->execute([$current_year]);
                $year = $stmt->fetch(PDO::FETCH_ASSOC);
                
                if ($year) {
                    $sql = "INSERT INTO household_assessments (household_id, year_id, loai_ho) 
                            VALUES (?, ?, ?)
                            ON DUPLICATE KEY UPDATE loai_ho = VALUES(loai_ho)";
                    $stmt = $conn->prepare($sql);
                    $stmt->execute([$household_id, $year['id'], $loai_ho]);
                }
                
                $action = 'list'; // Return to list after success
            }
        }
    }
    
    // Get households for list view
    if ($action === 'list') {
        $sql = "SELECT 
                    h.*,
                    ha.loai_ho,
                    y.nam
                FROM households h
                LEFT JOIN household_assessments ha ON h.id = ha.household_id
                LEFT JOIN years y ON ha.year_id = y.id AND y.nam = ?
                ORDER BY h.ap, h.ho_ten_chu_ho";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$current_year]);
        $households = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // Get household for edit view
    if ($action === 'edit' && isset($_GET['id'])) {
        $household_id = (int)$_GET['id'];
        $sql = "SELECT 
                    h.*,
                    ha.loai_ho
                FROM households h
                LEFT JOIN household_assessments ha ON h.id = ha.household_id
                LEFT JOIN years y ON ha.year_id = y.id AND y.nam = ?
                WHERE h.id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$current_year, $household_id]);
        $household = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$household) {
            $message = '<div class="alert alert-danger">Không tìm thấy hộ gia đình</div>';
            $action = 'list';
        }
    }
    
} catch (PDOException $e) {
    $message = '<div class="alert alert-danger">Lỗi database: ' . $e->getMessage() . '</div>';
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý Hộ gia đình - MTTQ Vĩnh Hòa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <?php include 'sidebar.php'; ?>
            
            <!-- Main content -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-1 fw-bold text-primary">
            <i class="bi bi-house me-2"></i>
            Quản lý Hộ gia đình
        </h4>
        <p class="text-muted mb-0">Quản lý thông tin hộ nghèo, hộ cận nghèo, hộ khó khăn</p>
    </div>
    <div>
        <a href="?action=add" class="btn btn-success">
            <i class="bi bi-plus-circle me-1"></i>Thêm hộ mới
        </a>
        <a href="import.php" class="btn btn-primary">
            <i class="bi bi-upload me-1"></i>Import CSV
        </a>
    </div>
</div>
                
                <?php echo $message; ?>
                
                <?php if ($action === 'list'): ?>
                    <!-- Households List -->
                    <div class="card">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table id="householdsTable" class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Mã hộ</th>
                                            <th>Hộ trưởng</th>
                                            <th>Địa chỉ</th>
                                            <th>Ấp</th>
                                            <th>Điện thoại</th>
                                            <th>Loại hộ</th>
                                            <th>Thao tác</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($households as $h): ?>
                                            <tr>
                                                <td><strong><?= htmlspecialchars($h['ma_ho']) ?></strong></td>
                                                <td><?= htmlspecialchars($h['ho_ten_chu_ho']) ?></td>
                                                <td><?= htmlspecialchars($h['dia_chi']) ?></td>
                                                <td><?= htmlspecialchars($h['ap']) ?></td>
                                                <td><?= htmlspecialchars($h['dien_thoai']) ?></td>
                                                <td>
                                                    <span class="badge bg-<?= 
                                                        $h['loai_ho'] == 'ho_ngheo' ? 'danger' : 
                                                        ($h['loai_ho'] == 'ho_can_ngheo' ? 'warning' : 'info')
                                                    ?>">
                                                        <?= $h['loai_ho'] == 'ho_ngheo' ? 'Hộ nghèo' : 
                                                           ($h['loai_ho'] == 'ho_can_ngheo' ? 'Hộ cận nghèo' : 'Hộ khó khăn') ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <div class="btn-group btn-group-sm">
                                                        <a href="?action=edit&id=<?= $h['id'] ?>" class="btn btn-outline-primary">
                                                            <i class="bi bi-pencil"></i>
                                                        </a>
                                                        <a href="../06_api/generate_qrcode.php?household_id=<?= $h['id'] ?>" 
                                                           target="_blank" class="btn btn-outline-info">
                                                            <i class="bi bi-qr-code"></i>
                                                        </a>
                                                        <a href="household_detail.php?id=<?= $h['id'] ?>" class="btn btn-outline-success">
                                                            <i class="bi bi-eye"></i>
                                                        </a>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    
                <?php elseif ($action === 'add' || $action === 'edit'): ?>
                    <!-- Add/Edit Form -->
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0"><?= $action === 'add' ? 'Thêm hộ gia đình mới' : 'Chỉnh sửa hộ gia đình' ?></h5>
                        </div>
                        <div class="card-body">
                            <form method="post">
                                <?php if ($action === 'edit'): ?>
                                    <input type="hidden" name="id" value="<?= $household['id'] ?>">
                                <?php endif; ?>
                                
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label">Mã hộ *</label>
                                        <input type="text" name="ma_ho" class="form-control" 
                                               value="<?= htmlspecialchars($household['ma_ho'] ?? '') ?>" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Họ tên chủ hộ *</label>
                                        <input type="text" name="ho_ten_chu_ho" class="form-control" 
                                               value="<?= htmlspecialchars($household['ho_ten_chu_ho'] ?? '') ?>" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Địa chỉ</label>
                                        <input type="text" name="dia_chi" class="form-control" 
                                               value="<?= htmlspecialchars($household['dia_chi'] ?? '') ?>">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Ấp</label>
                                        <input type="text" name="ap" class="form-control" 
                                               value="<?= htmlspecialchars($household['ap'] ?? '') ?>">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Điện thoại</label>
                                        <input type="tel" name="dien_thoai" class="form-control" 
                                               value="<?= htmlspecialchars($household['dien_thoai'] ?? '') ?>">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Số thành viên</label>
                                        <input type="number" name="so_thanh_vien" class="form-control" 
                                               value="<?= $household['so_thanh_vien'] ?? 1 ?>" min="1">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Dân tộc</label>
                                        <input type="text" name="dan_toc" class="form-control" 
                                               value="<?= htmlspecialchars($household['dan_toc'] ?? 'Kinh') ?>">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Loại hộ</label>
                                        <select name="loai_ho" class="form-select" required>
                                            <option value="ho_ngheo" <?= ($household['loai_ho'] ?? '') === 'ho_ngheo' ? 'selected' : '' ?>>Hộ nghèo</option>
                                            <option value="ho_can_ngheo" <?= ($household['loai_ho'] ?? '') === 'ho_can_ngheo' ? 'selected' : '' ?>>Hộ cận nghèo</option>
                                            <option value="ho_kho_khan" <?= ($household['loai_ho'] ?? '') === 'ho_kho_khan' ? 'selected' : '' ?>>Hộ khó khăn</option>
                                        </select>
                                    </div>
                                </div>
                                
                                <div class="mt-4">
                                    <button type="submit" class="btn btn-success">
                                        <i class="bi bi-check-circle me-1"></i>
                                        <?= $action === 'add' ? 'Thêm mới' : 'Cập nhật' ?>
                                    </button>
                                    <a href="households.php" class="btn btn-secondary">Hủy bỏ</a>
                                </div>
                            </form>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#householdsTable').DataTable({
                language: {
                    url: '//cdn.datatables.net/plug-ins/1.13.4/i18n/vi.json'
                }
            });
        });
    </script>
</body>
</html>