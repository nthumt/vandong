<?php
// Sidebar navigation for admin panel
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!-- Sidebar -->
<div class="col-md-3 col-lg-2 sidebar p-0">
    <div class="p-3">
        <div class="text-center mb-4">
            <div class="bg-white rounded-circle p-3 d-inline-block mb-2">
                <i class="bi bi-heart-fill text-primary fs-2"></i>
            </div>
            <h5 class="text-white mb-1">QUẢN TRỊ</h5>
            <small class="text-white-50">MTTQ Vĩnh Hòa</small>
        </div>
        <nav class="nav flex-column">
            <a class="nav-link <?= $current_page == 'dashboard.php' ? 'active' : '' ?>" href="dashboard.php">
                <i class="bi bi-speedometer2 me-2"></i>Dashboard
            </a>
            <a class="nav-link <?= $current_page == 'households.php' ? 'active' : '' ?>" href="households.php">
                <i class="bi bi-house me-2"></i>Quản lý hộ
            </a>
            <a class="nav-link <?= $current_page == 'gift_rounds.php' ? 'active' : '' ?>" href="gift_rounds.php">
                <i class="bi bi-gift me-2"></i>Đợt trao quà
            </a>
            <a class="nav-link <?= $current_page == 'sponsors.php' ? 'active' : '' ?>" href="sponsors.php">
                <i class="bi bi-building me-2"></i>Nhà tài trợ
            </a>
            <a class="nav-link <?= $current_page == 'reports.php' ? 'active' : '' ?>" href="reports.php">
                <i class="bi bi-graph-up me-2"></i>Báo cáo
            </a>
            <a class="nav-link <?= $current_page == 'import.php' ? 'active' : '' ?>" href="import.php">
                <i class="bi bi-upload me-2"></i>Import dữ liệu
            </a>
            <a class="nav-link <?= $current_page == 'settings.php' ? 'active' : '' ?>" href="settings.php">
                <i class="bi bi-gear me-2"></i>Cài đặt
            </a>
            <hr class="my-3 border-white">
            <a class="nav-link" href="../04_public/index.php" target="_blank">
                <i class="bi bi-eye me-2"></i>Xem website
            </a>
            <a class="nav-link text-danger" href="logout.php">
                <i class="bi bi-box-arrow-right me-2"></i>Đăng xuất
            </a>
        </nav>
    </div>
</div>