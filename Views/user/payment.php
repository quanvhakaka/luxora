<style>
    .checkout-wrap { display:grid; gap:28px; padding:36px 0 60px; }
    .checkout-head { text-align:center; }
    .checkout-head span { display:inline-flex; padding:8px 14px; border-radius:999px; background:rgba(184,150,99,.12); color:#8a6a3b; font-size:12px; font-weight:700; letter-spacing:.08em; text-transform:uppercase; margin-bottom:14px; }
    .checkout-head h1 { margin:0 0 10px; font-size:clamp(30px,4vw,44px); color:#1f2937; }
    .checkout-head p { margin:0; color:#6b7280; }
    .checkout-grid { display:grid; grid-template-columns:minmax(0,1fr) 360px; gap:24px; align-items:start; }
    .checkout-card, .summary-card { background:#fff; border:1px solid rgba(191,167,120,.2); border-radius:28px; box-shadow:0 24px 48px rgba(15,23,42,.08); }
    .checkout-card { padding:30px; display:grid; gap:22px; }
    .summary-card { padding:26px; display:grid; gap:18px; position:sticky; top:24px; }
    .product-mini { display:grid; grid-template-columns:96px minmax(0,1fr); gap:16px; align-items:center; padding:18px; border-radius:22px; background:#fcfaf7; border:1px solid #ebe4d8; }
    .product-mini img { width:96px; height:118px; object-fit:cover; border-radius:18px; }
    .product-mini strong { display:block; margin-bottom:8px; color:#1f2937; font-size:19px; }
    .product-mini span { display:block; color:#6b7280; font-size:14px; margin-bottom:4px; }
    .field-grid { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:18px; }
    .field.full { grid-column:1 / -1; }
    .field label { display:block; margin-bottom:8px; font-size:13px; font-weight:700; letter-spacing:.08em; text-transform:uppercase; color:#8a6a3b; }
    .field input, .field textarea, .field select { width:100%; padding:14px 16px; border-radius:16px; border:1px solid #d8dee8; background:#fff; font:inherit; color:#1f2937; }
    .field textarea { min-height:110px; resize:vertical; }
    .field input:focus, .field textarea:focus, .field select:focus { outline:none; border-color:#b89663; box-shadow:0 0 0 4px rgba(184,150,99,.14); }
    .coupon-box { padding:18px; border-radius:22px; background:#fcfaf7; border:1px solid #ebe4d8; display:grid; gap:12px; }
    .coupon-form { display:flex; gap:10px; }
    .coupon-form input { flex:1; min-width:0; padding:12px 14px; border-radius:14px; border:1px solid #d8dee8; }
    .coupon-form button, .pay-btn, .light-btn { display:inline-flex; align-items:center; justify-content:center; gap:8px; padding:12px 16px; border-radius:16px; font-weight:700; text-decoration:none; border:1px solid transparent; }
    .coupon-form button, .pay-btn { background:linear-gradient(135deg,#1f2937,#b89663); color:#fff; cursor:pointer; }
    .light-btn { background:#fff; color:#374151; border-color:#d8dee8; }
    .summary-row { display:flex; justify-content:space-between; gap:12px; color:#4b5563; }
    .summary-row.total { padding-top:16px; border-top:1px solid #ebe4d8; font-size:20px; font-weight:800; color:#1f2937; }
    .applied-box { padding:14px; border-radius:16px; background:rgba(21,128,61,.08); color:#166534; display:flex; justify-content:space-between; gap:12px; }
    .applied-box a { color:#dc2626; text-decoration:none; font-weight:700; }
    @media (max-width: 980px) { .checkout-grid, .field-grid { grid-template-columns:1fr; } }
</style>
<div class="checkout-wrap">
    <section class="checkout-head">
        <span>Checkout</span>
        <h1>Hoan tat don hang</h1>
        <p>Xac nhan thong tin giao hang va chon phuong thuc thanh toan phu hop cho san pham ban dang quan tam.</p>
    </section>
    <section class="checkout-grid">
        <form action="?ctrl=payment&act=submitPayment" method="POST" class="checkout-card">
            <div class="product-mini">
                <img src="public/img/<?= htmlspecialchars($color['hinh_anh_mau'] ?? $product['hinh_anh']) ?>" alt="<?= htmlspecialchars($product['ten_san_pham']) ?>">
                <div>
                    <strong><?= htmlspecialchars($product['ten_san_pham']) ?></strong>
                    <span>Mau: <?= htmlspecialchars($color['ten_mau'] ?? 'Dang cap nhat') ?></span>
                    <span>Size: <?= htmlspecialchars($variant['kich_co'] ?? 'Dang cap nhat') ?></span>
                    <span>So luong: <?= $quantity ?></span>
                </div>
            </div>
            <input type="hidden" name="product_id" value="<?= $product_id ?>">
            <input type="hidden" name="varian_id" value="<?= $varian_id ?>">
            <input type="hidden" name="mau_id" value="<?= $mau_id ?>">
            <input type="hidden" name="quantity" value="<?= $quantity ?>">
            <div class="field-grid">
                <div class="field"><label for="ho_ten">Ho ten</label><input type="text" id="ho_ten" name="ho_ten" value="<?= htmlspecialchars($_SESSION['user']['ho_ten'] ?? '') ?>" required></div>
                <div class="field"><label for="email">Email</label><input type="email" id="email" name="email" value="<?= htmlspecialchars($_SESSION['user']['email'] ?? '') ?>" required></div>
                <div class="field"><label for="so_dien_thoai">So dien thoai</label><input type="text" id="so_dien_thoai" name="so_dien_thoai" value="<?= htmlspecialchars($_SESSION['user']['so_dien_thoai'] ?? '') ?>" required></div>
                <div class="field"><label for="phuong_thuc_thanh_toan">Thanh toán</label><select id="phuong_thuc_thanh_toan" name="phuong_thuc_thanh_toan" required><option value="cod">Thanh toán khi nhận hàng (COD)</option><option value="qr">Quét mã QR chuyển khoản</option></select></div>
                <div class="field full"><label for="dia_chi">Dia chi nhan hang</label><textarea id="dia_chi" name="dia_chi" required placeholder="<?= htmlspecialchars($_SESSION['user']['dia_chi'] ?? '') ?>"><?= htmlspecialchars($_SESSION['user']['dia_chi'] ?? '') ?></textarea></div>
                <div class="field full"><label for="ghi_chu">Ghi chu</label><textarea id="ghi_chu" name="ghi_chu" placeholder="Ghi chu them cho cua hang neu can"></textarea></div>
            </div>
            <div style="display:flex;justify-content:flex-end;gap:12px;flex-wrap:wrap;">
                <a href="?ctrl=product&act=detail&id=<?= $product_id ?>" class="light-btn">Quay lai san pham</a>
                <button type="submit" class="pay-btn"><i class="fa-solid fa-bag-shopping"></i> Dat hang ngay</button>
            </div>
        </form>
        <aside class="summary-card">
            <h2 style="margin:0;color:#1f2937;">Tom tat don hang</h2>
            <div class="coupon-box">
                <strong>Ma giam gia</strong>
                <?php if (isset($_SESSION['applied_discount'])): ?>
                    <div class="applied-box"><div><strong><?= htmlspecialchars($_SESSION['applied_discount']['ma']) ?></strong><div>-<?= number_format($_SESSION['applied_discount']['discount_amount'], 0, ',', '.') ?> d</div></div><a href="?ctrl=payment&act=removeDiscount">Xoa</a></div>
                <?php else: ?>
                    <form action="?ctrl=payment&act=applyDiscount" method="POST" class="coupon-form">
                        <input type="hidden" name="product_id" value="<?= $product_id ?>">
                        <input type="hidden" name="varian_id" value="<?= $varian_id ?>">
                        <input type="hidden" name="mau_id" value="<?= $mau_id ?>">
                        <input type="hidden" name="quantity" value="<?= $quantity ?>">
                        <input type="text" name="ma_giam_gia" placeholder="Nhap ma uu dai">
                        <button type="submit">Ap dung</button>
                    </form>
                <?php endif; ?>
            </div>
            <div class="summary-row"><span>Gia san pham</span><strong><?= number_format($total_price, 0, ',', '.') ?> d</strong></div>
            <div class="summary-row"><span>Van chuyen</span><strong><?= number_format($shipping, 0, ',', '.') ?> d</strong></div>
            <div class="summary-row"><span>Giam gia</span><strong><?= number_format($discount, 0, ',', '.') ?> d</strong></div>
            <div class="summary-row total"><span>Tong cong</span><span><?= number_format($cart_total, 0, ',', '.') ?> d</span></div>
        </aside>
    </section>
</div>

<?php
// Get fresh user data from database to ensure we have the latest address
if (isset($_SESSION['user']['id'])) {
    include_once './Models/Users.php';
    $userModel = new Users();
    $freshUserData = $userModel->getUsersById($_SESSION['user']['id']);
    
    // Update session with fresh data
    if ($freshUserData) {
        $_SESSION['user'] = array_merge($_SESSION['user'], $freshUserData);
    }
}
?>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Auto-fill user information with fresh data from database
    const userFields = {
        ho_ten: '<?= addslashes($_SESSION['user']['ho_ten'] ?? '') ?>',
        email: '<?= addslashes($_SESSION['user']['email'] ?? '') ?>',
        so_dien_thoai: '<?= addslashes($_SESSION['user']['so_dien_thoai'] ?? '') ?>',
        dia_chi: '<?= addslashes($_SESSION['user']['dia_chi'] ?? '') ?>'
    };
    
    // Fill fields with user data
    Object.keys(userFields).forEach(fieldName => {
        const field = document.getElementById(fieldName);
        if (field && userFields[fieldName]) {
            field.value = userFields[fieldName];
            // Trigger change event for any listeners
            field.dispatchEvent(new Event('input', { bubbles: true }));
            field.dispatchEvent(new Event('change', { bubbles: true }));
        }
    });
    
    // If no address, show a friendly prompt
    const diaChiField = document.getElementById('dia_chi');
    if (diaChiField && !diaChiField.value.trim()) {
        diaChiField.placeholder = 'Vui lòng nhập địa chỉ nhận hàng của bạn...';
        diaChiField.focus();
    }
    
    // Debug: Log the user data
    console.log('User data for auto-fill:', userFields);
});
</script>
