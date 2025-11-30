<?php
session_start();
require_once __DIR__ . '/../02_config/database.php';

if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

$message = '';

// Lấy danh sách hộ để hiển thị
$households = [];
try {
    $stmt = $pdo->query("
        SELECT ma_ho, ho_ten_chu_ho, dia_chi, ap, so_thanh_vien, dien_thoai, dan_toc, loai_ho 
        FROM households 
        ORDER BY created_at DESC 
        LIMIT 50
    ");
    $households = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    // Bỏ qua lỗi nếu bảng chưa có dữ liệu
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['csv_file'])) {
    if ($_FILES['csv_file']['error'] === UPLOAD_ERR_OK) {
        $tmp_name = $_FILES['csv_file']['tmp_name'];
        
        // Gọi trực tiếp function mà không dùng CURL
        require_once __DIR__ . '/../06_api/import_households.php';
        
        // Process CSV file
        $householdsData = processCSVFile($tmp_name);
        
        if (empty($householdsData)) {
            $message = '<div class="alert alert-danger">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                Không đọc được dữ liệu từ file CSV. Kiểm tra định dạng file.
            </div>';
        } else {
            // Import data
            $result = importHouseholds($householdsData);
            
            if ($result['status'] === 'success') {
                $data = $result['data'];
                $message = '<div class="alert alert-success">';
                $message .= '<div class="d-flex align-items-center">';
                $message .= '<i class="bi bi-check-circle-fill me-2 fs-4"></i>';
                $message .= '<div>';
                $message .= '<h6 class="mb-1">✅ Import thành công!</h6>';
                $message .= '<div class="row small mt-2">';
                $message .= '<div class="col-md-3"><strong>Tổng số dòng:</strong> ' . $data['total'] . '</div>';
                $message .= '<div class="col-md-3"><strong>Thành công:</strong> ' . $data['success'] . '</div>';
                $message .= '<div class="col-md-3"><strong>Import mới:</strong> ' . $data['imported'] . '</div>';
                $message .= '<div class="col-md-3"><strong>Cập nhật:</strong> ' . $data['updated'] . '</div>';
                $message .= '</div>';
                $message .= '</div>';
                $message .= '</div>';
                $message .= '</div>';
                
                // Reload danh sách hộ sau khi import thành công
                $stmt = $pdo->query("
                    SELECT ma_ho, ho_ten_chu_ho, dia_chi, ap, so_thanh_vien, dien_thoai, dan_toc, loai_ho 
                    FROM households 
                    ORDER BY created_at DESC 
                    LIMIT 50
                ");
                $households = $stmt->fetchAll(PDO::FETCH_ASSOC);
                
            } else {
                $message = '<div class="alert alert-danger">
                    <i class="bi bi-x-circle-fill me-2"></i>
                    Lỗi: ' . $result['message'] . '
                </div>';
            }
        }
    } else {
        $message = '<div class="alert alert-danger">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            Lỗi upload file: ' . $_FILES['csv_file']['error'] . '
        </div>';
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Import Dữ liệu - MTTQ Vĩnh Hòa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        .card {
            border: none;
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
            margin-bottom: 1.5rem;
        }
        .card-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-bottom: none;
            padding: 1rem 1.25rem;
        }
        .sidebar {
            background: linear-gradient(180deg, #2c3e50 0%, #3498db 100%);
        }
        .stats-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 10px;
            padding: 1.5rem;
            margin-bottom: 1rem;
        }
        .upload-area {
            border: 2px dashed #dee2e6;
            border-radius: 10px;
            padding: 2rem;
            text-align: center;
            transition: all 0.3s ease;
            background: #f8f9fa;
        }
        .upload-area:hover {
            border-color: #667eea;
            background: #f0f4ff;
        }
        .upload-area.dragover {
            border-color: #667eea;
            background: #e3f2fd;
        }
        .table-hover tbody tr:hover {
            background-color: rgba(102, 126, 234, 0.1);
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
                            <i class="bi bi-cloud-upload me-2"></i>
                            Import Dữ liệu Hộ gia đình
                        </h4>
                        <p class="text-muted mb-0">Quản lý và import dữ liệu hộ nghèo</p>
                    </div>
                    <a href="households.php" class="btn btn-outline-primary">
                        <i class="bi bi-arrow-left me-1"></i>Quay lại
                    </a>
                </div>

                <?php echo $message; ?>

                <div class="row">
                    <!-- Upload Section -->
                    <div class="col-lg-8">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0">
                                    <i class="bi bi-file-earmark-spreadsheet me-2"></i>
                                    Upload File CSV
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="upload-area" id="uploadArea">
                                    <i class="bi bi-cloud-upload display-4 text-muted mb-3"></i>
                                    <h5>Kéo thả file CSV vào đây</h5>
                                    <p class="text-muted mb-3">hoặc</p>
                                    
                                    <form method="post" enctype="multipart/form-data" id="uploadForm">
                                        <div class="mb-3">
                                            <input type="file" class="form-control" id="csv_file" name="csv_file" accept=".csv" required 
                                                   onchange="document.getElementById('uploadForm').submit()">
                                        </div>
                                        <button type="submit" class="btn btn-primary btn-lg">
                                            <i class="bi bi-upload me-2"></i>Import Dữ liệu
                                        </button>
                                    </form>
                                    
                                    <div class="mt-3 small text-muted">
                                        <i class="bi bi-info-circle me-1"></i>
                                        Hỗ trợ file CSV với encoding UTF-8
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Statistics -->
                        <div class="row">
                            <div class="col-md-4">
                                <div class="stats-card text-center">
                                    <i class="bi bi-house-door display-6 mb-2"></i>
                                    <h4><?php echo count($households); ?></h4>
                                    <p class="mb-0">Tổng số hộ</p>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="stats-card text-center" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                                    <i class="bi bi-people display-6 mb-2"></i>
                                    <h4><?php echo array_sum(array_column($households, 'so_thanh_vien')); ?></h4>
                                    <p class="mb-0">Tổng thành viên</p>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="stats-card text-center" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                                    <i class="bi bi-download display-6 mb-2"></i>
                                    <h4>308</h4>
                                    <p class="mb-0">Đã import</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Instructions -->
                    <div class="col-lg-4">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0">
                                    <i class="bi bi-info-circle me-2"></i>
                                    Hướng dẫn Import
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <h6 class="text-primary">
                                        <i class="bi bi-filetype-csv me-2"></i>
                                        Định dạng file CSV
                                    </h6>
                                    <div class="table-responsive">
                                        <table class="table table-sm table-borderless">
                                            <tr>
                                                <td><code>ma_ho</code></td>
                                                <td><span class="text-danger">* Bắt buộc</span></td>
                                            </tr>
                                            <tr>
                                                <td><code>ho_ten_chu_ho</code></td>
                                                <td><span class="text-danger">* Bắt buộc</span></td>
                                            </tr>
                                            <tr>
                                                <td><code>dia_chi</code></td>
                                                <td>Địa chỉ</td>
                                            </tr>
                                            <tr>
                                                <td><code>ap</code></td>
                                                <td>Ấp</td>
                                            </tr>
                                            <tr>
                                                <td><code>dien_thoai</code></td>
                                                <td>Điện thoại</td>
                                            </tr>
                                            <tr>
                                                <td><code>so_thanh_vien</code></td>
                                                <td>Số thành viên</td>
                                            </tr>
                                            <tr>
                                                <td><code>dan_toc</code></td>
                                                <td>Dân tộc</td>
                                            </tr>
                                            <tr>
                                                <td><code>loai_ho</code></td>
                                                <td>Loại hộ</td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <h6 class="text-primary">
                                        <i class="bi bi-lightbulb me-2"></i>
                                        Lưu ý quan trọng
                                    </h6>
                                    <ul class="small text-muted">
                                        <li>File CSV phải dùng dấu chấm phẩy (;)</li>
                                        <li>Dòng đầu tiên là tiêu đề cột</li>
                                        <li>Mã hộ phải là duy nhất</li>
                                        <li>Hệ thống tự động cập nhật nếu mã hộ đã tồn tại</li>
                                    </ul>
                                </div>

                                <div class="text-center">
                                    <a href="../templates/households_template.csv" class="btn btn-outline-primary btn-sm">
                                        <i class="bi bi-download me-1"></i>Download Template
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Households Table -->
                <div class="card mt-4">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="bi bi-table me-2"></i>
                            Danh sách Hộ gia đình (Mới nhất)
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover table-striped">
                                <thead class="table-primary">
                                    <tr>
                                        <th>Mã hộ</th>
                                        <th>Chủ hộ</th>
                                        <th>Địa chỉ</th>
                                        <th>Ấp</th>
                                        <th>Thành viên</th>
                                        <th>Điện thoại</th>
                                        <th>Loại hộ</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($households)): ?>
                                        <tr>
                                            <td colspan="7" class="text-center text-muted py-4">
                                                <i class="bi bi-inbox display-4 d-block mb-2"></i>
                                                Chưa có dữ liệu hộ gia đình
                                            </td>
                                        </tr>
                                    <?php else: ?>
                                        <?php foreach ($households as $household): ?>
                                            <tr>
                                                <td>
                                                    <span class="fw-bold text-primary"><?php echo htmlspecialchars($household['ma_ho']); ?></span>
                                                </td>
                                                <td><?php echo htmlspecialchars($household['ho_ten_chu_ho']); ?></td>
                                                <td><?php echo htmlspecialchars($household['dia_chi']); ?></td>
                                                <td>
                                                    <span class="badge bg-secondary"><?php echo htmlspecialchars($household['ap']); ?></span>
                                                </td>
                                                <td>
                                                    <span class="badge bg-info"><?php echo $household['so_thanh_vien']; ?> người</span>
                                                </td>
                                                <td><?php echo htmlspecialchars($household['dien_thoai']); ?></td>
                                                <td>
                                                    <?php 
                                                    $loai_ho = $household['loai_ho'] ?? 'Hộ nghèo';
                                                    $badge_class = 'badge-ho-ngheo';
                                                    if (strpos($loai_ho, 'cận') !== false) $badge_class = 'badge-ho-can-ngheo';
                                                    if (strpos($loai_ho, 'khó') !== false) $badge_class = 'badge-ho-kho-khan';
                                                    ?>
                                                    <span class="badge <?php echo $badge_class; ?>">
                                                        <?php echo htmlspecialchars($loai_ho); ?>
                                                    </span>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                        
                        <?php if (!empty($households)): ?>
                            <div class="d-flex justify-content-between align-items-center mt-3">
                                <div class="text-muted small">
                                    Hiển thị <?php echo count($households); ?> hộ mới nhất
                                </div>
                                <a href="households.php" class="btn btn-outline-primary btn-sm">
                                    <i class="bi bi-eye me-1"></i>Xem tất cả
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Drag and drop functionality
        const uploadArea = document.getElementById('uploadArea');
        const fileInput = document.getElementById('csv_file');

        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            uploadArea.addEventListener(eventName, preventDefaults, false);
        });

        function preventDefaults(e) {
            e.preventDefault();
            e.stopPropagation();
        }

        ['dragenter', 'dragover'].forEach(eventName => {
            uploadArea.addEventListener(eventName, highlight, false);
        });

        ['dragleave', 'drop'].forEach(eventName => {
            uploadArea.addEventListener(eventName, unhighlight, false);
        });

        function highlight() {
            uploadArea.classList.add('dragover');
        }

        function unhighlight() {
            uploadArea.classList.remove('dragover');
        }

        uploadArea.addEventListener('drop', handleDrop, false);

        function handleDrop(e) {
            const dt = e.dataTransfer;
            const files = dt.files;
            fileInput.files = files;
            document.getElementById('uploadForm').submit();
        }
    </script>
</body>
</html>