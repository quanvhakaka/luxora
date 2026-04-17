<?php
// Variables expected from AdminController::dashboard():
// $products, $orders, $categories, $users, $comments, $discounts
// $totalRevenue, $monthlyRevenue, $paidOrders, $pendingOrders
// $inventoryUnits, $lowStockProducts, $recentOrders, $monthlyRevenueChart

$maxRevenue = 0;
foreach (($monthlyRevenueChart ?? []) as $point) {
    $value = (float)($point['value'] ?? 0);
    if ($value > $maxRevenue) {
        $maxRevenue = $value;
    }
}
?>

<style>
    .admin-dashboard{display:grid;gap:24px}
    .admin-topbar{display:flex;justify-content:space-between;align-items:flex-start;gap:16px;flex-wrap:wrap}
    .admin-topbar h1{margin:0;font-size:30px;letter-spacing:.6px}
    .admin-topbar p{margin:8px 0 0;color:#666;max-width:780px;line-height:1.7}
    .time-chip{background:#fff;padding:12px 16px;border-radius:999px;box-shadow:0 8px 18px rgba(0,0,0,.06);font-weight:800}

    .stats-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(210px,1fr));gap:18px}
    .stat-card{background:#fff;border-radius:20px;padding:22px;box-shadow:0 14px 28px rgba(0,0,0,.06);display:flex;justify-content:space-between;align-items:center;gap:14px}
    .stat-card h3{margin:0 0 10px;font-size:14px;color:#555;text-transform:uppercase;letter-spacing:.08em}
    .stat-value{font-size:28px;font-weight:900}
    .stat-text{color:#777;font-size:13px;line-height:1.5}
    .stat-icon{width:54px;height:54px;border-radius:16px;display:flex;align-items:center;justify-content:center;font-size:22px;color:#111;flex:0 0 auto}
    .icon-gold{background:#f3d98b}
    .icon-blue{background:#cfe5ff}
    .icon-green{background:#d9f3dd}
    .icon-coral{background:#ffd9d1}
    .icon-sand{background:#efe1cf}
    .icon-violet{background:#e7dbff}

    .admin-split{display:grid;grid-template-columns:1fr 1fr;gap:20px}
    .admin-panels{display:grid;grid-template-columns:1.35fr 1fr;gap:20px}
    .panel{background:#fff;border-radius:22px;padding:24px;box-shadow:0 14px 28px rgba(0,0,0,.06)}
    .panel h2{margin:0 0 16px;font-size:20px}

    .mini-table{width:100%;border-collapse:collapse}
    .mini-table th,.mini-table td{padding:12px 0;border-bottom:1px solid #eee;text-align:left;vertical-align:top}
    .mini-table th{color:#666;font-size:12px;text-transform:uppercase;letter-spacing:.8px}
    .mini-table tr:last-child td{border-bottom:none}

    .quick-links{display:grid;gap:12px}
    .quick-links a{display:flex;justify-content:space-between;align-items:center;padding:14px 16px;border-radius:16px;text-decoration:none;background:#f7f3ed;color:#111;font-weight:900}
    .quick-links a:hover{background:#efe4d1}
    .admin-note{color:#666;line-height:1.7}

    .status-pill{display:inline-flex;padding:7px 10px;border-radius:999px;background:#f7f3ed;color:#6a583a;font-weight:800;font-size:12px}
    .money-strong{color:#8a6b2e;font-weight:900}
    .stock-alert{color:#b45309;font-weight:900}

    .chart-card{display:grid;gap:18px}
    .revenue-chart{display:grid;grid-template-columns:repeat(6,minmax(0,1fr));gap:14px;align-items:end;min-height:220px}
    .chart-col{display:grid;gap:10px;justify-items:center}
    .chart-bar-wrap{width:100%;height:170px;display:flex;align-items:flex-end}
    .chart-bar{width:100%;border-radius:16px 16px 8px 8px;background:linear-gradient(180deg,#d4b06a,#8a6b2e);box-shadow:inset 0 1px 0 rgba(255,255,255,.38)}
    .chart-label{font-size:12px;color:#6d6356;font-weight:800}
    .chart-value{font-size:12px;color:#8a6b2e;font-weight:800;text-align:center}
    .empty-chart{padding:18px;border-radius:18px;background:#faf6ef;color:#6d6356}
    .contact-chip{display:inline-flex;padding:7px 10px;border-radius:999px;background:#efe4d1;color:#6a583a;font-weight:800;font-size:12px}

    @media (max-width: 980px){
        .admin-panels,.admin-split,.revenue-chart{grid-template-columns:1fr}
    }
</style>

<div class="admin-dashboard">
    <div class="admin-topbar">
        <div>
            <h1>Bảng điều khiển LUXORA</h1>
            <p>Tổng quan sản phẩm, đơn hàng, doanh thu và tồn kho. Số liệu được tổng hợp trực tiếp từ database để bạn theo dõi nhanh tình hình vận hành.</p>
        </div>
        <div class="time-chip">Cập nhật: <?= date('d/m/Y H:i') ?></div>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <div>
                <h3>Sản phẩm</h3>
                <div class="stat-value"><?= count($products) ?></div>
                <div class="stat-text">Tổng sản phẩm đang quản lý</div>
            </div>
            <div class="stat-icon icon-gold"><i class="fa-solid fa-box"></i></div>
        </div>
        <div class="stat-card">
            <div>
                <h3>Đơn hàng</h3>
                <div class="stat-value"><?= count($orders) ?></div>
                <div class="stat-text">Tổng đơn hàng đã ghi nhận</div>
            </div>
            <div class="stat-icon icon-blue"><i class="fa-solid fa-bag-shopping"></i></div>
        </div>
        <div class="stat-card">
            <div>
                <h3>Doanh thu</h3>
                <div class="stat-value"><?= number_format((float)$totalRevenue, 0, ',', '.') ?> đ</div>
                <div class="stat-text">Tổng doanh thu đơn hàng</div>
            </div>
            <div class="stat-icon icon-green"><i class="fa-solid fa-sack-dollar"></i></div>
        </div>
        <div class="stat-card">
            <div>
                <h3>Chờ xử lý</h3>
                <div class="stat-value"><?= (int)$pendingOrders ?></div>
                <div class="stat-text">Đơn cần kiểm tra/xác nhận</div>
            </div>
            <div class="stat-icon icon-coral"><i class="fa-solid fa-hourglass-half"></i></div>
        </div>
        <div class="stat-card">
            <div>
                <h3>Đã thanh toán</h3>
                <div class="stat-value"><?= (int)$paidOrders ?></div>
                <div class="stat-text">Đơn đã hoàn tất thanh toán</div>
            </div>
            <div class="stat-icon icon-sand"><i class="fa-solid fa-circle-check"></i></div>
        </div>
        <div class="stat-card">
            <div>
                <h3>Tồn kho thấp</h3>
                <div class="stat-value"><?= (int)$lowStockProducts ?></div>
                <div class="stat-text">Sản phẩm tồn từ 1 đến 5</div>
            </div>
            <div class="stat-icon icon-violet"><i class="fa-solid fa-triangle-exclamation"></i></div>
        </div>
    </div>

    <div class="admin-split">
        <section class="panel">
            <h2>Chỉ số nhanh</h2>
            <table class="mini-table">
                <tbody>
                    <tr><td>Doanh thu tháng này</td><td class="money-strong"><?= number_format((float)$monthlyRevenue, 0, ',', '.') ?> đ</td></tr>
                    <tr><td>Tổng đơn vị tồn kho</td><td><?= number_format((int)$inventoryUnits) ?></td></tr>
                    <tr><td>Danh mục</td><td><?= count($categories) ?></td></tr>
                    <tr><td>Khách hàng</td><td><?= count($users) ?></td></tr>
                    <tr><td>Bình luận</td><td><?= count($comments) ?></td></tr>
                    <tr><td>Khuyến mãi</td><td><?= count($discounts) ?></td></tr>
                </tbody>
            </table>
        </section>
        <aside class="panel">
            <h2>Truy cập nhanh</h2>
            <div class="quick-links">
                <a href="admin.php?ctrl=admin&act=products">Quản lý sản phẩm <i class="fa-solid fa-arrow-right"></i></a>
                <a href="admin.php?ctrl=admin&act=addProduct">Thêm sản phẩm mới <i class="fa-solid fa-arrow-right"></i></a>
                <a href="admin.php?ctrl=admin&act=orders">Xem đơn hàng <i class="fa-solid fa-arrow-right"></i></a>
                <a href="admin.php?ctrl=admin&act=users">Quản lý khách hàng <i class="fa-solid fa-arrow-right"></i></a>
            </div>
            <p class="admin-note">Dashboard hiển thị số liệu tổng hợp và danh sách đơn hàng gần đây để bạn thao tác nhanh.</p>
        </aside>
    </div>

    <div class="admin-panels">
        <section class="panel chart-card">
            <h2>Doanh thu 6 tháng gần đây</h2>
            <?php if (!empty($monthlyRevenueChart)): ?>
                <div class="revenue-chart">
                    <?php foreach ($monthlyRevenueChart as $point): ?>
                        <?php
                            $value = (float)($point['value'] ?? 0);
                            $height = $maxRevenue > 0 ? max(16, (int)round(($value / $maxRevenue) * 100)) : 16;
                        ?>
                        <div class="chart-col">
                            <div class="chart-bar-wrap">
                                <div class="chart-bar" style="height: <?= $height ?>%"></div>
                            </div>
                            <div class="chart-value"><?= number_format($value, 0, ',', '.') ?> đ</div>
                            <div class="chart-label"><?= htmlspecialchars($point['label'] ?? '') ?></div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="empty-chart">Chưa có dữ liệu doanh thu để hiển thị biểu đồ.</div>
            <?php endif; ?>
        </section>
        <aside class="panel">
            <h2>Tồn kho cần theo dõi</h2>
            <table class="mini-table">
                <thead>
                    <tr>
                        <th>Sản phẩm</th>
                        <th>Tồn</th>
                        <th>Trạng thái</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        $lowStockList = array_values(array_filter($products ?? [], function ($product) {
                            return (int)($product['tong_ton'] ?? 0) <= 5;
                        }));
                        $lowStockList = array_slice($lowStockList, 0, 5);
                    ?>
                    <?php foreach ($lowStockList as $product): ?>
                        <tr>
                            <td><?= htmlspecialchars($product['ten_san_pham'] ?? '') ?></td>
                            <td><?= (int)($product['tong_ton'] ?? 0) ?></td>
                            <td><span class="stock-alert">Cần bổ sung</span></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </aside>
    </div>

    <div class="admin-panels">
        <section class="panel">
            <h2>Đơn hàng gần đây</h2>
            <table class="mini-table">
                <thead>
                    <tr>
                        <th>Mã đơn</th>
                        <th>Ngày tạo</th>
                        <th>Trạng thái</th>
                        <th>Tổng tiền</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach (($recentOrders ?? []) as $order): ?>
                        <tr>
                            <td>#<?= htmlspecialchars((string)($order['id'] ?? '')) ?></td>
                            <td><?= htmlspecialchars((string)($order['ngay_tao'] ?? '')) ?></td>
                            <td><span class="status-pill"><?= htmlspecialchars((string)($order['trang_thai_thanh_toan'] ?? 'Đang cập nhật')) ?></span></td>
                            <td class="money-strong"><?= number_format((float)($order['tong_tien'] ?? 0), 0, ',', '.') ?> đ</td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </section>
        <aside class="panel">
            <h2>Kênh vận hành</h2>
            <table class="mini-table">
                <tbody>
                    <tr><td>Form liên hệ</td><td><span class="contact-chip">Lưu vào database</span></td></tr>
                    <tr><td>Thông báo email</td><td>Gửi qua <code>mail()</code> nếu server sẵn sàng</td></tr>
                    <tr><td>Trang dịch vụ</td><td>Bảo hành/sửa chữa, thay pin, lau dầu, thay kính</td></tr>
                </tbody>
            </table>
        </aside>
    </div>
</div>

