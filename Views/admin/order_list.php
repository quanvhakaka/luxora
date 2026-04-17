<style>
.order-page{display:grid;gap:20px}.order-head{display:flex;justify-content:space-between;gap:16px;align-items:end;flex-wrap:wrap}.order-head h1{margin:0;font-size:30px}.order-head p{margin:8px 0 0;color:#666}.filter-card,.order-table-wrap{background:#fff;border-radius:20px;padding:22px;box-shadow:0 14px 28px rgba(0,0,0,.06)}.filter-form{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:16px;align-items:end}.filter-form label{display:block;margin-bottom:8px;font-weight:700}.filter-form select{width:100%;padding:12px 14px;border:1px solid #ddd;border-radius:12px}.filter-actions{display:flex;gap:10px;flex-wrap:wrap}.btn{padding:12px 16px;border:none;border-radius:12px;text-decoration:none;font-weight:700;cursor:pointer}.btn-primary{background:#111;color:#fff}.btn-light{background:#f3eee7;color:#111}.order-table{width:100%;border-collapse:collapse}.order-table th,.order-table td{padding:14px 12px;border-bottom:1px solid #eee;text-align:left}.order-table th{font-size:13px;text-transform:uppercase;color:#666}.status{display:inline-block;padding:8px 12px;border-radius:999px;font-size:13px;font-weight:700}.status.pending{background:#fff1cc;color:#946200}.status.shipping{background:#dff0ff;color:#0a5ea8}.status.done{background:#e2f7e8;color:#187043}.status.cancel{background:#fde5e5;color:#a12c2c}.empty{padding:24px;text-align:center;color:#666}.price{font-weight:700}.mono{font-family:Consolas,monospace}.row-actions{color:#888;font-size:14px}
</style>

<?php
$sort = $_GET['sort'] ?? 'newest';
$status = $_GET['status'] ?? '';
?>

<div class="order-page">
    <div class="order-head">
        <div>
            <h1>Don hang LUXORA</h1>
            <p>Theo doi danh sach don hang, tong tien va trang thai thanh toan.</p>
        </div>
    </div>

    <div class="filter-card">
        <form method="get" class="filter-form">
            <input type="hidden" name="ctrl" value="admin">
            <input type="hidden" name="act" value="orders">
            <div>
                <label>Sap xep</label>
                <select name="sort">
                    <option value="newest" <?= $sort === 'newest' ? 'selected' : '' ?>>Moi nhat truoc</option>
                    <option value="oldest" <?= $sort === 'oldest' ? 'selected' : '' ?>>Cu nhat truoc</option>
                </select>
            </div>
            <div>
                <label>Trang thai</label>
                <select name="status">
                    <option value="" <?= $status === '' ? 'selected' : '' ?>>Tat ca</option>
                    <option value="Chờ xử lý" <?= $status === 'Chờ xử lý' ? 'selected' : '' ?>>Cho xu ly</option>
                    <option value="Đang giao" <?= $status === 'Đang giao' ? 'selected' : '' ?>>Dang giao</option>
                    <option value="Hoàn thành" <?= $status === 'Hoàn thành' ? 'selected' : '' ?>>Hoan thanh</option>
                    <option value="Đã hủy" <?= $status === 'Đã hủy' ? 'selected' : '' ?>>Da huy</option>
                </select>
            </div>
            <div class="filter-actions">
                <button type="submit" class="btn btn-primary">Loc don hang</button>
                <a href="admin.php?ctrl=admin&act=orders" class="btn btn-light">Dat lai</a>
            </div>
        </form>
    </div>

    <div class="order-table-wrap">
        <table class="order-table">
            <thead>
                <tr>
                    <th>Ma don</th>
                    <th>Ngay tao</th>
                    <th>Tong tien</th>
                    <th>Trang thai</th>
                    <th>Ghi chu</th>
                    <th>Hanh dong</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($orders)): ?>
                    <tr><td colspan="5" class="empty">Chua co don hang nao.</td></tr>
                <?php else: ?>
                    <?php foreach ($orders as $order): ?>
                        <?php
                        $statusValue = $order['trang_thai_thanh_toan'] ?? '';
                        $statusClass = 'pending';
                        if ($statusValue === 'Đang giao') $statusClass = 'shipping';
                        if ($statusValue === 'Hoàn thành') $statusClass = 'done';
                        if ($statusValue === 'Đã hủy') $statusClass = 'cancel';
                        ?>
                        <tr>
                            <td class="mono">#<?= (int)($order['id'] ?? $order['don_hang_id'] ?? 0) ?></td>
                            <td><?= !empty($order['ngay_tao']) ? date('d/m/Y H:i', strtotime($order['ngay_tao'])) : '' ?></td>
                            <td class="price"><?= number_format((float)($order['tong_tien'] ?? 0), 0, ',', '.') ?> đ</td>
                            <td><span class="status <?= $statusClass ?>"><?= htmlspecialchars($statusValue) ?></span></td>
                            <td class="row-actions">Don hang duoc dong bo trong he thong LUXORA</td>
                            <td>
                                <?php if ($statusValue !== 'Hoàn thành' && $statusValue !== 'Đã hủy'): ?>
                                    <form action="admin.php?ctrl=admin&act=update" method="POST" style="display:inline;">
                                        <input type="hidden" name="id" value="<?= $order['id'] ?? $order['don_hang_id'] ?>">
                                        <input type="hidden" name="trang_thai_thanh_toan" value="Hoàn thành">
                                        <button type="submit" class="btn btn-primary" style="padding:6px 10px; font-size:12px;">Hoan thanh</button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
