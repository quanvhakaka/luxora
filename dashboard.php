<style>
.admin-dashboard{display:grid;gap:24px}.admin-topbar{display:flex;justify-content:space-between;align-items:flex-start;gap:16px;flex-wrap:wrap}.admin-topbar h1{margin:0;font-size:32px;letter-spacing:1px}.admin-topbar p{margin:8px 0 0;color:#666}.time-chip{background:#fff;padding:12px 16px;border-radius:999px;box-shadow:0 8px 18px rgba(0,0,0,.06);font-weight:700}.stats-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:18px}.stat-card{background:#fff;border-radius:20px;padding:22px;box-shadow:0 14px 28px rgba(0,0,0,.06);display:flex;justify-content:space-between;align-items:center}.stat-card h3{margin:0 0 10px;font-size:16px;color:#555}.stat-value{font-size:32px;font-weight:800}.stat-text{color:#777;font-size:14px}.stat-icon{width:54px;height:54px;border-radius:16px;display:flex;align-items:center;justify-content:center;font-size:22px;color:#111}.icon-gold{background:#f3d98b}.icon-blue{background:#cfe5ff}.icon-green{background:#d9f3dd}.icon-coral{background:#ffd9d1}.icon-sand{background:#efe1cf}.admin-panels{display:grid;grid-template-columns:1.6fr 1fr;gap:20px}.panel{background:#fff;border-radius:22px;padding:24px;box-shadow:0 14px 28px rgba(0,0,0,.06)}.panel h2{margin:0 0 16px;font-size:22px}.mini-table{width:100%;border-collapse:collapse}.mini-table th,.mini-table td{padding:12px 0;border-bottom:1px solid #eee;text-align:left}.mini-table th{color:#666;font-size:13px;text-transform:uppercase;letter-spacing:.8px}.mini-table tr:last-child td{border-bottom:none}.quick-links{display:grid;gap:12px}.quick-links a{display:flex;justify-content:space-between;align-items:center;padding:14px 16px;border-radius:16px;text-decoration:none;background:#f7f3ed;color:#111;font-weight:700}.quick-links a:hover{background:#efe4d1}.admin-note{color:#666;line-height:1.6}@media (max-width: 980px){.admin-panels{grid-template-columns:1fr}}
</style>

<div class="admin-dashboard">
    <div class="admin-topbar">
        <div>
            <h1>LUXORA Dashboard</h1>
            <p>Quan ly cua hang dong ho va trang suc, theo doi san pham, khach hang va hieu suat van hanh.</p>
        </div>
        <div class="time-chip">Cap nhat: <?= date('d/m/Y H:i') ?></div>
    </div>

    <div class="stats-grid">
        <div class="stat-card"><div><h3>San pham</h3><div class="stat-value"><?= count($products) ?></div><div class="stat-text">Tong san pham trong kho</div></div><div class="stat-icon icon-gold"><i class="fa-solid fa-box"></i></div></div>
        <div class="stat-card"><div><h3>Danh muc</h3><div class="stat-value"><?= count($categories) ?></div><div class="stat-text">Nhom dong ho va trang suc</div></div><div class="stat-icon icon-blue"><i class="fa-solid fa-layer-group"></i></div></div>
        <div class="stat-card"><div><h3>Khach hang</h3><div class="stat-value"><?= count($users) ?></div><div class="stat-text">Tai khoan dang hoat dong</div></div><div class="stat-icon icon-green"><i class="fa-solid fa-users"></i></div></div>
        <div class="stat-card"><div><h3>Binh luan</h3><div class="stat-value"><?= count($comments) ?></div><div class="stat-text">Danh gia va trao doi</div></div><div class="stat-icon icon-coral"><i class="fa-solid fa-comments"></i></div></div>
        <div class="stat-card"><div><h3>Khuyen mai</h3><div class="stat-value"><?= count($discounts) ?></div><div class="stat-text">Ma giam gia dang luu</div></div><div class="stat-icon icon-sand"><i class="fa-solid fa-tags"></i></div></div>
    </div>

    <div class="admin-panels">
        <section class="panel">
            <h2>San pham moi nhat</h2>
            <table class="mini-table">
                <thead>
                    <tr>
                        <th>Ten san pham</th>
                        <th>Danh muc</th>
                        <th>Trang thai</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach (array_slice($products, 0, 5) as $product): ?>
                        <tr>
                            <td><?= htmlspecialchars($product['ten_san_pham'] ?? '') ?></td>
                            <td><?= htmlspecialchars($product['ten_danh_muc'] ?? '') ?></td>
                            <td><?= htmlspecialchars($product['trang_thai'] ?? '') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </section>

        <aside class="panel">
            <h2>Truy cap nhanh</h2>
            <div class="quick-links">
                <a href="admin.php?ctrl=admin&act=products">Quan ly san pham <i class="fa-solid fa-arrow-right"></i></a>
                <a href="admin.php?ctrl=admin&act=addProduct">Them san pham moi <i class="fa-solid fa-arrow-right"></i></a>
                <a href="admin.php?ctrl=admin&act=orders">Xem don hang <i class="fa-solid fa-arrow-right"></i></a>
                <a href="admin.php?ctrl=admin&act=users">Quan ly khach hang <i class="fa-solid fa-arrow-right"></i></a>
            </div>
            <p class="admin-note">Khu quan tri nay da duoc doi sang branding LUXORA de dong bo voi storefront. Neu ban muon, minh co the lam tiep giao dien cho tung trang con nhu san pham, danh muc, users theo cung visual nay.</p>
        </aside>
    </div>
</div>
