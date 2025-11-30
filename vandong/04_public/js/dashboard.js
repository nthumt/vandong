// Global data store
let householdsData = [];
let currentYear = new Date().getFullYear();

// Load dashboard data
async function loadDashboardData() {
    try {
        showLoading();
        const response = await fetch('../06_api/get_dashboard_data.php');
        const data = await response.json();
        
        if (data.status === 'success') {
            updateStatistics(data.statistics);
            renderCharts(data.charts);
            loadHouseholdsTable(data.households);
            householdsData = data.households;
        } else {
            showError('Lỗi tải dữ liệu: ' + data.message);
        }
    } catch (error) {
        console.error('Lỗi tải dữ liệu:', error);
        showError('Không thể kết nối đến server');
    } finally {
        hideLoading();
    }
}

function updateStatistics(stats) {
    document.getElementById('totalHouseholds').textContent = stats.total_households.toLocaleString();
    document.getElementById('totalGiftRounds').textContent = stats.total_gift_rounds.toLocaleString();
    document.getElementById('totalSupportValue').textContent = (stats.total_support_value / 1000000).toFixed(1);
    document.getElementById('currentYear').textContent = currentYear;
}

function renderCharts(charts) {
    // Household Type Chart
    if (charts.household_types && charts.household_types.data.length > 0) {
        new Chart(document.getElementById('householdTypeChart'), {
            type: 'doughnut',
            data: {
                labels: charts.household_types.labels,
                datasets: [{
                    data: charts.household_types.data,
                    backgroundColor: ['#dc3545', '#fd7e14', '#ffc107', '#20c997']
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { position: 'bottom' }
                }
            }
        });
    }

    // Support Status Chart
    if (charts.support_status && charts.support_status.data.length > 0) {
        new Chart(document.getElementById('supportStatusChart'), {
            type: 'pie',
            data: {
                labels: charts.support_status.labels,
                datasets: [{
                    data: charts.support_status.data,
                    backgroundColor: ['#4caf50', '#ff9800', '#f44336']
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { position: 'bottom' }
                }
            }
        });
    }

    // Gift Rounds Chart
    if (charts.gift_rounds && charts.gift_rounds.data.length > 0) {
        new Chart(document.getElementById('giftRoundsChart'), {
            type: 'bar',
            data: {
                labels: charts.gift_rounds.labels,
                datasets: [{
                    label: 'Số hộ được nhận',
                    data: charts.gift_rounds.data,
                    backgroundColor: '#2196f3'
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
}

function loadHouseholdsTable(households) {
    const table = $('#householdsTable').DataTable({
        data: households,
        columns: [
            { 
                data: 'ma_ho',
                render: function(data) {
                    return `<span class="fw-bold text-primary">${data}</span>`;
                }
            },
            { data: 'ho_ten_chu_ho' },
            { data: 'dia_chi' },
            { 
                data: 'loai_ho',
                render: function(data) {
                    const badgeClass = {
                        'ho_ngheo': 'badge-ho-ngheo',
                        'ho_can_ngheo': 'badge-ho-can-ngheo',
                        'ho_kho_khan': 'badge-ho-kho-khan'
                    }[data] || 'bg-secondary';
                    
                    const label = {
                        'ho_ngheo': 'Hộ nghèo',
                        'ho_can_ngheo': 'Hộ cận nghèo',
                        'ho_kho_khan': 'Hộ khó khăn'
                    }[data] || data;
                    
                    return `<span class="badge ${badgeClass}">${label}</span>`;
                }
            },
            { 
                data: 'so_thanh_vien',
                className: 'text-center'
            },
            { data: 'dien_thoai' },
            {
                data: null,
                render: function(data, type, row) {
                    return `
                        <div class="btn-group btn-group-sm">
                            <button class="btn btn-outline-primary" onclick="showHouseholdDetail(${row.id})">
                                <i class="bi bi-eye"></i>
                            </button>
                            <button class="btn btn-outline-info" onclick="generateQRCode(${row.id})">
                                <i class="bi bi-qr-code"></i>
                            </button>
                        </div>
                    `;
                }
            }
        ],
        language: {
            url: '//cdn.datatables.net/plug-ins/1.13.4/i18n/vi.json'
        },
        responsive: true,
        order: [[1, 'asc']],
        pageLength: 10
    });

    // Filter functionality
    $('.filter-buttons button').on('click', function() {
        const filter = $(this).data('filter');
        $('.filter-buttons button').removeClass('active');
        $(this).addClass('active');
        
        if (filter === 'all') {
            table.search('').draw();
        } else {
            table.column(3).search(filter).draw();
        }
    });
}

async function searchByQRCode() {
    const qrCode = document.getElementById('manualQRInput').value.trim();
    if (!qrCode) {
        alert('Vui lòng nhập mã QR code');
        return;
    }

    try {
        showLoading();
        const response = await fetch(`../06_api/qr_scan.php?code=${qrCode}`);
        const data = await response.json();
        
        if (data.status === 'success') {
            displayQRResult(data);
        } else {
            document.getElementById('qrResult').innerHTML = `
                <div class="alert alert-danger">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    ${data.message}
                </div>
            `;
        }
    } catch (error) {
        console.error('Lỗi tra cứu QR:', error);
        document.getElementById('qrResult').innerHTML = `
            <div class="alert alert-danger">
                <i class="bi bi-exclamation-triangle me-2"></i>
                Lỗi kết nối server
            </div>
        `;
    } finally {
        hideLoading();
    }
}

function displayQRResult(data) {
    const household = data.household;
    const assessment = data.assessment;
    
    let supportHistoryHTML = '';
    if (data.support_history && data.support_history.length > 0) {
        supportHistoryHTML = data.support_history.map(item => `
            <div class="border-start border-3 border-success ps-2 mb-2">
                <strong>${item.ten_dot}</strong><br>
                <small>${item.ngay_nhan} - ${Number(item.thanh_tien).toLocaleString()} VNĐ</small>
            </div>
        `).join('');
    } else {
        supportHistoryHTML = '<p class="text-muted">Chưa nhận hỗ trợ nào</p>';
    }

    document.getElementById('qrResult').innerHTML = `
        <div class="card">
            <div class="card-header bg-success text-white">
                <h6 class="mb-0"><i class="bi bi-house me-2"></i>${household.ma_ho}</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Hộ trưởng:</strong> ${household.ho_ten_chu_ho}</p>
                        <p><strong>Địa chỉ:</strong> ${household.dia_chi}</p>
                        <p><strong>Điện thoại:</strong> ${household.dien_thoai || 'Chưa có'}</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Loại hộ:</strong> 
                            <span class="badge ${getBadgeClass(assessment.loai_ho)}">
                                ${getHouseholdTypeLabel(assessment.loai_ho)}
                            </span>
                        </p>
                        <p><strong>Số thành viên:</strong> ${household.so_thanh_vien}</p>
                        <p><strong>Năm đánh giá:</strong> ${assessment.nam}</p>
                    </div>
                </div>
                <div class="mt-3">
                    <h6>Lịch sử nhận hỗ trợ:</h6>
                    ${supportHistoryHTML}
                </div>
            </div>
        </div>
    `;
}

async function showHouseholdDetail(householdId) {
    try {
        const response = await fetch(`../06_api/get_household_detail.php?id=${householdId}`);
        const data = await response.json();
        
        if (data.status === 'success') {
            const household = data.household;
            const modalContent = document.getElementById('householdDetailContent');
            
            modalContent.innerHTML = `
                <div class="row">
                    <div class="col-md-4">
                        <h6>Thông tin cơ bản</h6>
                        <p><strong>Mã hộ:</strong> ${household.ma_ho}</p>
                        <p><strong>Hộ trưởng:</strong> ${household.ho_ten_chu_ho}</p>
                        <p><strong>Số thành viên:</strong> ${household.so_thanh_vien}</p>
                        <p><strong>Điện thoại:</strong> ${household.dien_thoai || 'Chưa có'}</p>
                        <p><strong>Dân tộc:</strong> ${household.dan_toc || 'Kinh'}</p>
                    </div>
                    <div class="col-md-8">
                        <h6>Địa chỉ</h6>
                        <p>${household.dia_chi}</p>
                        
                        <h6 class="mt-3">Hoàn cảnh đặc biệt</h6>
                        <p>${household.hoan_canh_dac_biet || 'Không có thông tin'}</p>
                        
                        <h6 class="mt-3">Nhu cầu hỗ trợ</h6>
                        <p>${household.nhu_cau_ho_tro || 'Không có nhu cầu'}</p>
                        
                        <h6 class="mt-3">Lịch sử nhận hỗ trợ</h6>
                        <div class="small">
                            ${household.lich_su_ho_tro && household.lich_su_ho_tro.length > 0 ? 
                                household.lich_su_ho_tro.map(item => `
                                    <div class="border-start border-3 border-success ps-2 mb-2">
                                        <strong>${item.ten_dot}</strong><br>
                                        <small>${item.ngay_nhan} - ${Number(item.gia_tri).toLocaleString()} VNĐ</small>
                                    </div>
                                `).join('') : 
                                '<p class="text-muted">Chưa nhận hỗ trợ nào</p>'
                            }
                        </div>
                    </div>
                </div>
            `;
            
            const modal = new bootstrap.Modal(document.getElementById('householdDetailModal'));
            modal.show();
        }
    } catch (error) {
        console.error('Lỗi tải chi tiết hộ:', error);
        alert('Lỗi tải thông tin chi tiết');
    }
}

async function generateQRCode(householdId) {
    try {
        const response = await fetch(`../06_api/generate_qrcode.php?household_id=${householdId}`);
        const data = await response.json();
        
        if (data.status === 'success') {
            // Hiển thị QR code trong modal
            const modalContent = document.getElementById('householdDetailContent');
            modalContent.innerHTML = `
                <div class="text-center">
                    <h6>QR Code cho hộ gia đình</h6>
                    <img src="${data.qr_image_url}" alt="QR Code" class="img-fluid mb-3" style="max-width: 300px;">
                    <p class="text-muted">Mã QR: ${data.qr_code}</p>
                    <p class="small">Quét mã QR để xem thông tin hộ gia đình</p>
                    <a href="${data.qr_image_url}" download="${data.qr_code}.png" class="btn btn-success btn-sm">
                        <i class="bi bi-download me-1"></i>Tải xuống
                    </a>
                </div>
            `;
            
            const modal = new bootstrap.Modal(document.getElementById('householdDetailModal'));
            modal.show();
        }
    } catch (error) {
        console.error('Lỗi tạo QR code:', error);
        alert('Lỗi tạo QR code');
    }
}

function getBadgeClass(loaiHo) {
    const classes = {
        'ho_ngheo': 'badge-ho-ngheo',
        'ho_can_ngheo': 'badge-ho-can-ngheo',
        'ho_kho_khan': 'badge-ho-kho-khan'
    };
    return classes[loaiHo] || 'bg-secondary';
}

function getHouseholdTypeLabel(loaiHo) {
    const labels = {
        'ho_ngheo': 'Hộ nghèo',
        'ho_can_ngheo': 'Hộ cận nghèo',
        'ho_kho_khan': 'Hộ khó khăn'
    };
    return labels[loaiHo] || loaiHo;
}

function showLoading() {
    // Hiển thị loading indicator
    const loadingDiv = document.createElement('div');
    loadingDiv.id = 'loadingIndicator';
    loadingDiv.className = 'text-center py-4';
    loadingDiv.innerHTML = `
        <div class="spinner-border text-success" role="status">
            <span class="visually-hidden">Loading...</span>
        </div>
        <p class="mt-2 text-muted">Đang tải dữ liệu...</p>
    `;
    document.querySelector('main').prepend(loadingDiv);
}

function hideLoading() {
    const loadingDiv = document.getElementById('loadingIndicator');
    if (loadingDiv) {
        loadingDiv.remove();
    }
}

function showError(message) {
    const errorDiv = document.createElement('div');
    errorDiv.className = 'alert alert-danger alert-dismissible fade show';
    errorDiv.innerHTML = `
        <i class="bi bi-exclamation-triangle me-2"></i>
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    document.querySelector('main').prepend(errorDiv);
}

// Initialize dashboard when page loads
document.addEventListener('DOMContentLoaded', function() {
    loadDashboardData();
    
    // Enter key for QR search
    document.getElementById('manualQRInput').addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            searchByQRCode();
        }
    });
});