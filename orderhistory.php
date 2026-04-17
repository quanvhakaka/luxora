<?php
$groupedOrders = [];
if (!empty($orders)) {
    foreach ($orders as $row) {
        $id = $row['don_hang_id'];
        if (!isset($groupedOrders[$id])) {
            $groupedOrders[$id] = [
                'info' => $row,
                'items' => []
            ];
        }
        $groupedOrders[$id]['items'][] = $row;
    }
}
?>
<style>
    .orders-wrap { display:grid; gap:28px; padding:36px 0 60px; }
    .orders-head { display:flex; justify-content:space-between; gap:16px; align-items:end; flex-wrap:wrap; }
    .orders-head h1 { margin:0 0 8px; font-size:clamp(30px,4vw,44px); color:#1f2937; }
    .orders-head p { margin:0; color:#6b7280; }
    .orders-link { display:inline-flex; align-items:center; gap:10px; padding:12px 18px; border-radius:16px; text-decoration:none; font-weight:700; background:#fff; color:#374151; border:1px solid #d8dee8; }
    .order-card, .empty-order { background:#fff; border:1px solid rgba(191,167,120,.2); border-radius:28px; box-shadow:0 24px 48px rgba(15,23,42,.08); }
    .order-card { padding:26px; display:grid; gap:20px; }
    .order-top { display:flex; justify-content:space-between; gap:16px; flex-wrap:wrap; align-items:start; }
    .order-top h2 { margin:0 0 8px; font-size:24px; color:#1f2937; }
    .order-meta { display:flex; gap:12px; flex-wrap:wrap; color:#6b7280; font-size:14px; }
    .status-pill { display:inline-flex; padding:8px 14px; border-radius:999px; background:rgba(184,150,99,.12); color:#8a6a3b; font-weight:700; }
    .order-items { display:grid; gap:14px; }
    .order-item { display:grid; grid-template-columns:88px minmax(0,1fr) auto; gap:16px; align-items:center; padding:16px; border-radius:20px; background:#fcfaf7; border:1px solid #ebe4d8; }
    .order-item img { width:88px; height:104px; object-fit:cover; border-radius:16px; background:#f3f4f6; }
    .order-item strong { display:block; margin-bottom:8px; color:#1f2937; font-size:18px; }
    .order-item span { display:block; color:#6b7280; font-size:14px; margin-bottom:4px; }
    .order-price { text-align:right; font-weight:800; color:#b45309; }
    .order-actions { display:flex; gap:12px; flex-wrap:wrap; justify-content:flex-end; }
    .order-btn { display:inline-flex; align-items:center; justify-content:center; gap:8px; padding:12px 16px; border-radius:16px; text-decoration:none; font-weight:700; border:1px solid transparent; }
    .order-btn.primary { background:linear-gradient(135deg,#1f2937,#b89663); color:#fff; }
    .order-btn.secondary { background:#fff; color:#374151; border-color:#d8dee8; }
    .empty-order { padding:46px 30px; text-align:center; display:grid; gap:14px; }
    .empty-order strong { font-size:28px; color:#1f2937; }
    .empty-order p { margin:0; color:#6b7280; }
    @media (max-width: 760px) { .order-item { grid-template-columns:1fr; text-align:left; } .order-price { text-align:left; } }
</style>
<div class="orders-wrap">
    <section class="orders-head">
        <div>
            <h1>Lich su don hang</h1>
            <p>Theo doi tat ca don hang, phuong thuc thanh toan va tung san pham da dat tai LUXORA.</p>
        </div>
        <a href="?ctrl=page&act=home" class="orders-link"><i class="fa-solid fa-store"></i> Tiep tuc mua sam</a>
    </section>
    <?php if (!empty($groupedOrders)): ?>
        <?php foreach ($groupedOrders as $orderId => $order): ?>
            <?php $info = $order['info']; ?>
            <article class="order-card">
                <div class="order-top">
                    <div>
                        <h2>Don hang #<?= $orderId ?></h2>
                        <div class="order-meta">
                            <span><i class="fa-regular fa-calendar"></i> <?= htmlspecialchars($info['ngay_tao']) ?></span>
                            <span><i class="fa-solid fa-truck"></i> <?= htmlspecialchars($info['van_chuyen'] ?? 'Giao hang tieu chuan') ?></span>
                            <span><i class="fa-regular fa-credit-card"></i> <?= htmlspecialchars($info['thanh_toan'] ?? 'Dang cap nhat') ?></span>
                        </div>
                    </div>
                    <div style="text-align:right;display:grid;gap:10px;">
                        <span class="status-pill"><?= htmlspecialchars($info['trang_thai_thanh_toan'] ?? 'Dang xu ly') ?></span>
                        <strong style="font-size:24px;color:#1f2937;"><?= number_format($info['tong_tien'], 0, ',', '.') ?> d</strong>
                    </div>
                </div>
                <div class="order-items">
                    <?php foreach ($order['items'] as $item): ?>
                        <div class="order-item">
                            <img src="<?= htmlspecialchars($item['hinh_anh_mau'] ?? 'public/img/banner_dongho.png') ?>" alt="<?= htmlspecialchars($item['ten_san_pham'] ?? 'San pham') ?>">
                            <div>
                                <strong><?= htmlspecialchars($item['ten_san_pham'] ?? 'San pham') ?></strong>
                                <span>Mau: <?= htmlspecialchars($item['ten_mau'] ?? 'Dang cap nhat') ?></span>
                                <span>Size: <?= htmlspecialchars($item['size'] ?? 'Dang cap nhat') ?></span>
                                <span>So luong: <?= htmlspecialchars($item['so_luong'] ?? 1) ?></span>
                            </div>
                            <div class="order-price"><?= number_format(($item['gia'] ?? 0) * ($item['so_luong'] ?? 1), 0, ',', '.') ?> d</div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="order-actions">
                    <?php if (strtolower(trim($info['trang_thai_thanh_toan'] ?? '')) == 'chua thanh toan'): ?>
                        <a href="?ctrl=order&act=deleteorder&id=<?= $orderId ?>" class="order-btn secondary">Huy don</a>
                    <?php endif; ?>
                    <a href="?ctrl=page&act=home" class="order-btn primary">Mua lai</a>
                </div>
            </article>
        <?php endforeach; ?>
    <?php else: ?>
        <section class="empty-order">
            <strong>Ban chua co don hang nao</strong>
            <p>Hanh trinh mua sam cua ban se hien thi tai day ngay khi don dau tien duoc tao.</p>
            <div><a href="?ctrl=page&act=home" class="order-btn primary">Kham pha san pham</a></div>
        </section>
    <?php endif; ?>
</div>
