<?php
include_once './Models/Order.php';
$orderModel = new Order();
$userOrders = $orderModel->getOrderById($user['id']);
$orderCount = !empty($userOrders) ? count(array_unique(array_column($userOrders, 'don_hang_id'))) : 0;
$memberName = $user['ho_ten'] ?? 'Thanh vien LUXORA';
$memberInitial = strtoupper(substr($memberName ?: ($user['email'] ?? 'L'), 0, 1));
?>
<style>
    .account-shell {
        display: grid;
        gap: 28px;
        padding: 36px 0 60px;
    }
    .account-hero {
        display: grid;
        grid-template-columns: 320px minmax(0, 1fr);
        gap: 24px;
        align-items: stretch;
    }
    .profile-panel,
    .detail-panel,
    .action-card {
        background: #fff;
        border: 1px solid rgba(191, 167, 120, 0.2);
        border-radius: 28px;
        box-shadow: 0 24px 48px rgba(15, 23, 42, 0.08);
    }
    .profile-panel {
        padding: 28px;
        background: linear-gradient(180deg, #ffffff, #fcfaf7);
        display: grid;
        gap: 18px;
        align-content: start;
    }
    .avatar {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        overflow: hidden;
        display: grid;
        place-items: center;
        background: linear-gradient(135deg, #1f2937, #b89663);
        color: #fff;
        font-size: 42px;
        font-weight: 800;
        box-shadow: 0 18px 36px rgba(31, 41, 55, 0.18);
    }
    .avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .profile-panel h1 {
        margin: 0;
        font-size: 30px;
        color: #1f2937;
    }
    .profile-panel p {
        margin: 0;
        color: #6b7280;
        line-height: 1.7;
    }
    .stat-box {
        padding: 18px;
        border-radius: 22px;
        background: rgba(184, 150, 99, 0.1);
        color: #1f2937;
        display: grid;
        gap: 6px;
    }
    .stat-box span {
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        color: #8a6a3b;
        font-weight: 700;
    }
    .stat-box strong {
        font-size: 32px;
    }
    .detail-panel {
        padding: 30px;
        display: grid;
        gap: 24px;
    }
    .detail-head {
        display: flex;
        justify-content: space-between;
        gap: 16px;
        align-items: center;
        flex-wrap: wrap;
    }
    .detail-head h2 {
        margin: 0 0 8px;
        font-size: 28px;
        color: #1f2937;
    }
    .detail-head p {
        margin: 0;
        color: #6b7280;
    }
    .primary-link {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 12px 18px;
        border-radius: 16px;
        text-decoration: none;
        font-weight: 700;
        background: linear-gradient(135deg, #1f2937, #b89663);
        color: #fff;
        box-shadow: 0 18px 36px rgba(31, 41, 55, 0.16);
    }
    .info-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px;
    }
    .info-item {
        padding: 18px;
        border-radius: 22px;
        background: #fcfaf7;
        border: 1px solid #ebe4d8;
        display: grid;
        gap: 8px;
    }
    .info-item span {
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        color: #8a6a3b;
        font-weight: 700;
    }
    .info-item strong {
        font-size: 17px;
        color: #1f2937;
        word-break: break-word;
    }
    .action-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 18px;
    }
    .action-card {
        padding: 24px;
        text-decoration: none;
        color: inherit;
        display: grid;
        gap: 12px;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .action-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 28px 56px rgba(15, 23, 42, 0.12);
    }
    .action-card i {
        width: 48px;
        height: 48px;
        border-radius: 16px;
        display: grid;
        place-items: center;
        background: rgba(184, 150, 99, 0.14);
        color: #8a6a3b;
        font-size: 18px;
    }
    .action-card strong {
        font-size: 18px;
        color: #1f2937;
    }
    .action-card p {
        margin: 0;
        color: #6b7280;
        line-height: 1.7;
    }
    @media (max-width: 980px) {
        .account-hero,
        .action-grid,
        .info-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
<div class="account-shell">
    <section class="account-hero">
        <aside class="profile-panel">
            <div class="avatar">
                <?php if (!empty($user['hinh_anh'])): ?>
                    <img src="<?= htmlspecialchars($user['hinh_anh']) ?>" alt="<?= htmlspecialchars($memberName) ?>">
                <?php else: ?>
                    <?= $memberInitial ?>
                <?php endif; ?>
            </div>
            <div>
                <h1><?= htmlspecialchars($memberName) ?></h1>
                <p><?= htmlspecialchars($user['email'] ?? '') ?></p>
            </div>
            <div class="stat-box">
                <span>Don hang da tao</span>
                <strong><?= $orderCount ?></strong>
            </div>
            <p>Theo doi thong tin tai khoan, cap nhat dia chi giao hang va quan ly cac giao dich cua ban tai LUXORA.</p>
        </aside>
        <section class="detail-panel">
            <div class="detail-head">
                <div>
                    <h2>Thong tin ca nhan</h2>
                    <p>Thong tin nay duoc dung cho viec giao hang, xac nhan don va ho tro sau mua.</p>
                </div>
                <div style="display: flex; gap: 10px;">
                    <a href="?ctrl=user&act=editProfile" class="primary-link"><i class="fa-solid fa-pen"></i> Chinh sua</a>
                    <button onclick="detectCurrentLocation()" style="padding: 12px 18px; border-radius: 16px; background: linear-gradient(135deg, #1f2937, #b89663); color: white; border: none; cursor: pointer; font-weight: 700;">
                        <i class="fa-solid fa-location-dot"></i> Lấy địa chỉ tự động
                    </button>
                </div>
            </div>
            <div class="info-grid">
                <div class="info-item"><span>Ho ten</span><strong><?= htmlspecialchars($user['ho_ten'] ?? 'Chua cap nhat') ?></strong></div>
                <div class="info-item"><span>Email</span><strong><?= htmlspecialchars($user['email'] ?? 'Chua cap nhat') ?></strong></div>
                <div class="info-item"><span>So dien thoai</span><strong><?= htmlspecialchars($user['so_dien_thoai'] ?? 'Chua cap nhat') ?></strong></div>
                <div class="info-item"><span>Dia chi</span><strong><?= htmlspecialchars($user['dia_chi'] ?? 'Chua cap nhat') ?></strong></div>
            </div>
        </section>
    </section>
    <section class="action-grid">
        <a href="?ctrl=user&act=editProfile" class="action-card"><i class="fa-solid fa-user-pen"></i><strong>Cap nhat ho so</strong><p>Dieu chinh ten, email, so dien thoai va anh dai dien.</p></a>
        <a href="?ctrl=user&act=changePassword" class="action-card"><i class="fa-solid fa-shield-halved"></i><strong>Doi mat khau</strong><p>Tang cuong bao mat voi mat khau moi an toan hon.</p></a>
        <a href="?ctrl=order&act=orderhistory" class="action-card"><i class="fa-solid fa-box-open"></i><strong>Lich su don hang</strong><p>Xem lai cac don da dat, trang thai va tong gia tri mua sam.</p></a>
    </section>
</div>

<script>
// Auto detect current location when user visits profile
function detectCurrentLocation() {
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(
            function(position) {
                const lat = position.coords.latitude;
                const lng = position.coords.longitude;
                
                // Use reverse geocoding to get address
                fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}&accept-language=vi`)
                    .then(response => response.json())
                    .then(data => {
                        if (data && data.display_name) {
                            // Store address in session via AJAX
                            const formData = new FormData();
                            formData.append('dia_chi', data.display_name);
                            formData.append('update_location', '1');
                            
                            console.log('Sending address update request...');
                            fetch('index.php?ctrl=user&act=updateLocation', {
                                method: 'POST',
                                body: formData
                            })
                            .then(response => {
                                console.log('Response status:', response.status);
                                return response.json();
                            })
                            .then(result => {
                                console.log('Server response:', result);
                                if (result.success) {
                                    console.log('Address updated successfully:', data.display_name);
                                    // Update address display on page
                                    const addressElement = document.querySelector('.info-item strong:last-child');
                                    if (addressElement) {
                                        addressElement.textContent = data.display_name;
                                    }
                                    // Show success message
                                    showLocationMessage('Thông báo', 'Dia chi da duoc cap nhat tu dong: ' + data.display_name);
                                } else {
                                    console.error('Server returned error:', result.message);
                                    showLocationMessage('Lỗi', result.message);
                                }
                            })
                            .catch(error => {
                                console.error('Error updating address:', error);
                                showLocationMessage('Lỗi', 'Không thể kết nối đến server');
                            });
                        }
                    })
                    .catch(error => console.error('Error getting address:', error));
            },
            function(error) {
                console.error('Error getting location:', error);
                // Fallback: try IP-based location
                detectLocationByIP();
            }
        );
    } else {
        // Fallback: try IP-based location
        detectLocationByIP();
    }
}

// Fallback: Get location by IP
function detectLocationByIP() {
    // Try multiple IP APIs in case one fails
    const apis = [
        'https://ipinfo.io/json',
        'https://api.ipify.org?format=json',
        'https://jsonip.com/'
    ];
    
    function tryAPI(apiUrl, apiName) {
        console.log(`Trying ${apiName} API...`);
        return fetch(apiUrl)
            .then(response => response.json())
            .then(data => {
                console.log(`${apiName} response:`, data);
                
                let address = '';
                if (apiName === 'ipinfo.io' && data.city && data.country) {
                    address = `${data.city}, ${data.region}, ${data.country}`;
                } else if (apiName === 'ipify' && data.ip) {
                    address = `IP: ${data.ip} (Vui lòng cập nhật thủ công)`;
                } else if (apiName === 'jsonip' && data.ip) {
                    address = `IP: ${data.ip} (Vui lòng cập nhật thủ công)`;
                }
                
                if (address) {
                    const formData = new FormData();
                    formData.append('dia_chi', address);
                    formData.append('update_location', '1');
                    
                    fetch('index.php?ctrl=user&act=updateLocation', {
                        method: 'POST',
                        body: formData
                    })
                    .then(response => response.json())
                    .then(result => {
                        if (result.success) {
                            console.log('IP-based address updated:', address);
                            const addressElement = document.querySelector('.info-item strong:last-child');
                            if (addressElement) {
                                addressElement.textContent = address;
                            }
                            showLocationMessage('Thông báo', 'Địa chỉ đã được cập nhật: ' + address);
                        }
                    });
                    return true;
                }
                return false;
            })
            .catch(error => {
                console.error(`${apiName} API failed:`, error);
                return false;
            });
    }
    
    // Try APIs sequentially
    tryAPI(apis[0], 'ipinfo.io')
        .then(success => {
            if (!success) return tryAPI(apis[1], 'ipify');
        })
        .then(success => {
            if (!success) return tryAPI(apis[2], 'jsonip');
        })
        .then(success => {
            if (!success) {
                showLocationMessage('Lỗi', 'Không thể lấy vị trí tự động. Vui lòng cập nhật địa chỉ thủ công.');
            }
        });
}

// Show location update message
function showLocationMessage(title, message) {
    // Create a temporary notification
    const notification = document.createElement('div');
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        background: linear-gradient(135deg, #1f2937, #b89663);
        color: white;
        padding: 15px 20px;
        border-radius: 10px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        z-index: 1000;
        max-width: 300px;
        font-size: 14px;
        line-height: 1.4;
    `;
    notification.innerHTML = `<strong>${title}</strong><br>${message}`;
    document.body.appendChild(notification);
    
    // Remove after 5 seconds
    setTimeout(() => {
        if (notification.parentNode) {
            notification.parentNode.removeChild(notification);
        }
    }, 5000);
}

// Auto detect location on page load
document.addEventListener('DOMContentLoaded', function() {
    console.log('Profile page loaded, checking address...');
    const addressElement = document.querySelector('.info-item strong:last-child');
    console.log('Current address:', addressElement ? addressElement.textContent : 'Element not found');
    
    // Check if address needs updating
    if (addressElement && (addressElement.textContent.includes('Chua cap nhat') || addressElement.textContent.includes('Chưa cập nhật'))) {
        // Show permission guide
        showLocationMessage('Cấp quyền vị trí', 
            'Vui lòng cho phép truy cập vị trí để tự động cập nhật địa chỉ. ' +
            'Nếu đã từ chối, vui lòng vào cài đặt trình duyệt để cấp lại quyền.'
        );
        
        // Always try to detect location
        console.log('Starting location detection...');
        detectCurrentLocation();
    }
});
</script>
