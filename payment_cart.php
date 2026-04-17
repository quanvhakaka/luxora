<style>
    .checkout-wrap { display:grid; gap:28px; padding:36px 0 60px; }
    .checkout-head { text-align:center; }
    .checkout-head span { display:inline-flex; padding:8px 14px; border-radius:999px; background:rgba(184,150,99,.12); color:#8a6a3b; font-size:12px; font-weight:700; letter-spacing:.08em; text-transform:uppercase; margin-bottom:14px; }
    .checkout-head h1 { margin:0 0 10px; font-size:clamp(30px,4vw,44px); color:#1f2937; }
    .checkout-head p { margin:0; color:#6b7280; }
    .checkout-flash { display:flex; align-items:flex-start; gap:12px; padding:16px 18px; border-radius:22px; border:1px solid rgba(184,150,99,.24); background:linear-gradient(135deg,rgba(255,255,255,.98),rgba(252,248,241,.98)); color:#7c5c31; box-shadow:0 18px 36px rgba(15,23,42,.06); }
    .checkout-flash i { color:#b89663; font-size:18px; margin-top:2px; }
    .checkout-steps { display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:14px; }
    .checkout-step { padding:16px 18px; border-radius:22px; background:#fff; border:1px solid rgba(191,167,120,.2); box-shadow:0 18px 36px rgba(15,23,42,.05); }
    .checkout-step strong { display:block; margin-bottom:6px; font-size:14px; color:#1f2937; text-transform:uppercase; letter-spacing:.06em; }
    .checkout-step span { color:#6b7280; font-size:14px; line-height:1.6; }
    .checkout-step.active { border-color:rgba(184,150,99,.45); background:linear-gradient(135deg,#fff,#fcfaf7); }
    .checkout-grid { display:grid; grid-template-columns:minmax(0,1fr) 360px; gap:24px; align-items:start; }
    .checkout-card, .summary-card { background:#fff; border:1px solid rgba(191,167,120,.2); border-radius:28px; box-shadow:0 24px 48px rgba(15,23,42,.08); }
    .checkout-card { padding:30px; display:grid; gap:22px; }
    .summary-card { padding:26px; display:grid; gap:18px; position:sticky; top:24px; }
    .section-title { margin:0; font-size:22px; color:#1f2937; }
    .section-note { margin:-10px 0 0; color:#6b7280; line-height:1.7; }
    .item-list { display:grid; gap:14px; }
    .item-card { display:grid; grid-template-columns:88px minmax(0,1fr) auto; gap:14px; align-items:center; padding:16px; border-radius:20px; background:#fcfaf7; border:1px solid #ebe4d8; }
    .item-card img { width:88px; height:104px; object-fit:cover; border-radius:16px; }
    .item-card strong { display:block; margin-bottom:8px; color:#1f2937; font-size:18px; }
    .item-card span { display:block; color:#6b7280; font-size:14px; margin-bottom:4px; }
    .item-price { font-weight:800; color:#b45309; }
    .field-grid { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:18px; }
    .field.full { grid-column:1 / -1; }
    .field label { display:block; margin-bottom:8px; font-size:13px; font-weight:700; letter-spacing:.08em; text-transform:uppercase; color:#8a6a3b; }
    .field input, .field textarea, .field select { width:100%; padding:14px 16px; border-radius:16px; border:1px solid #d8dee8; background:#fff; font:inherit; color:#1f2937; }
    .field textarea { min-height:110px; resize:vertical; }
    .field input:focus, .field textarea:focus, .field select:focus { outline:none; border-color:#b89663; box-shadow:0 0 0 4px rgba(184,150,99,.14); }
    .summary-row { display:flex; justify-content:space-between; gap:12px; color:#4b5563; }
    .summary-row.total { padding-top:16px; border-top:1px solid #ebe4d8; font-size:20px; font-weight:800; color:#1f2937; }
    .summary-chip { display:inline-flex; width:max-content; padding:7px 12px; border-radius:999px; background:rgba(184,150,99,.12); color:#8a6a3b; font-size:12px; font-weight:700; letter-spacing:.08em; text-transform:uppercase; }
    .summary-help { margin:0; color:#6b7280; line-height:1.7; font-size:14px; }
    .pay-btn, .light-btn { display:inline-flex; align-items:center; justify-content:center; gap:8px; padding:12px 16px; border-radius:16px; font-weight:700; text-decoration:none; border:1px solid transparent; }
    .pay-btn { background:linear-gradient(135deg,#1f2937,#b89663); color:#fff; cursor:pointer; }
    .light-btn { background:#fff; color:#374151; border-color:#d8dee8; }
    @media (max-width: 980px) { .checkout-grid, .field-grid, .checkout-steps { grid-template-columns:1fr; } .item-card { grid-template-columns:1fr; } }
</style>
<div class="checkout-wrap">
    <section class="checkout-head">
        <span>Cart Checkout</span>
        <h1>Hoan tat gio hang</h1>
        <p>Day la buoc cuoi de bien nhung san pham da chon thanh mot don hang hoan chinh.</p>
    </section>
    <?php if (!empty($_SESSION['message'])): ?>
        <div class="checkout-flash">
            <i class="fa-solid fa-circle-info"></i>
            <div><?= htmlspecialchars($_SESSION['message']) ?></div>
        </div>
        <?php unset($_SESSION['message']); ?>
    <?php endif; ?>
    <section class="checkout-steps">
        <article class="checkout-step">
            <strong>01. Gio hang</strong>
            <span>Ban da chon xong mau sac, bien the va so luong can mua.</span>
        </article>
        <article class="checkout-step active">
            <strong>02. Thanh toan</strong>
            <span>Dien thong tin giao hang, chon hinh thuc thanh toan va xac nhan don.</span>
        </article>
        <article class="checkout-step">
            <strong>03. Hoan tat</strong>
            <span>Don hang duoc tao thanh cong va chuyen sang trang thong bao.</span>
        </article>
    </section>
    <section class="checkout-grid">
        <form action="?ctrl=payment&act=submitPaymentCart" method="POST" class="checkout-card">
            <h2 class="section-title">San pham trong don hang</h2>
            <p class="section-note">Thong tin duoi day se duoc gui cung don hang. Ban co the quay lai gio hang neu muon doi so luong hoac ma giam gia.</p>
            <div class="item-list">
                <?php foreach ($cartData as $item): ?>
                    <?php $linePrice = ((isset($item['variant']['gia_giam']) && $item['variant']['gia_giam'] > 0) ? $item['variant']['gia_giam'] : $item['variant']['gia']) * $item['quantity']; ?>
                    <input type="hidden" name="product_id[]" value="<?= (int)($item['product']['id'] ?? 0) ?>">
                    <input type="hidden" name="varian_id[]" value="<?= (int)($item['variant']['id'] ?? 0) ?>">
                    <input type="hidden" name="mau_id[]" value="<?= (int)($item['color']['id'] ?? 0) ?>">
                    <input type="hidden" name="quantity[]" value="<?= (int)$item['quantity'] ?>">
                    <div class="item-card">
                        <img src="<?= htmlspecialchars($item['color']['hinh_anh_mau']) ?>" alt="<?= htmlspecialchars($item['product']['ten_san_pham']) ?>">
                        <div>
                            <strong><?= htmlspecialchars($item['product']['ten_san_pham']) ?></strong>
                            <span>Mau: <?= htmlspecialchars($item['color']['ten_mau']) ?></span>
                            <span>Size: <?= htmlspecialchars($item['variant']['kich_co']) ?></span>
                            <span>So luong: <?= $item['quantity'] ?></span>
                        </div>
                        <div class="item-price"><?= number_format($linePrice, 0, ',', '.') ?> d</div>
                    </div>
                <?php endforeach; ?>
            </div>
            <h2 class="section-title">Thong tin giao hang</h2>
            <div class="field-grid">
                <div class="field"><label for="ho_ten">Ho ten</label><input type="text" id="ho_ten" name="ho_ten" value="<?= htmlspecialchars($_SESSION['user']['ho_ten'] ?? '') ?>" required></div>
                <div class="field"><label for="email">Email</label><input type="email" id="email" name="email" value="<?= htmlspecialchars($_SESSION['user']['email'] ?? '') ?>" required></div>
                <div class="field"><label for="so_dien_thoai">So dien thoai</label><input type="text" id="so_dien_thoai" name="so_dien_thoai" value="<?= htmlspecialchars($_SESSION['user']['so_dien_thoai'] ?? '') ?>" required></div>
                <div class="field"><label for="phuong_thuc_thanh_toan">Thanh toan</label><select id="phuong_thuc_thanh_toan" name="phuong_thuc_thanh_toan" required><?php foreach ($payments as $payment): ?><option value="<?= htmlspecialchars($payment['ten_phuong_thuc']) ?>"><?= htmlspecialchars($payment['ten_phuong_thuc']) ?></option><?php endforeach; ?></select></div>
                <div class="field full"><label for="dia_chi">Dia chi nhan hang</label><textarea id="dia_chi" name="dia_chi" required><?= htmlspecialchars($_SESSION['user']['dia_chi'] ?? '') ?></textarea></div>
                <div class="field full"><label for="ghi_chu">Ghi chu</label><textarea id="ghi_chu" name="ghi_chu" placeholder="Them ghi chu cho don hang neu can"></textarea></div>
            </div>
            <div style="display:flex;justify-content:flex-end;gap:12px;flex-wrap:wrap;">
                <a href="?ctrl=cart&act=viewCart" class="light-btn">Quay lai gio hang</a>
                <button type="submit" class="pay-btn"><i class="fa-solid fa-credit-card"></i> Xac nhan dat hang</button>
            </div>
        </form>
        <aside class="summary-card">
            <span class="summary-chip">Don hang cua ban</span>
            <h2 style="margin:0;color:#1f2937;">Tong ket thanh toan</h2>
            <div class="summary-row"><span>Tam tinh</span><strong><?= number_format($subtotal, 0, ',', '.') ?> d</strong></div>
            <div class="summary-row"><span>Van chuyen</span><strong><?= number_format($shipping, 0, ',', '.') ?> d</strong></div>
            <div class="summary-row"><span>Giam gia</span><strong><?= number_format($discount, 0, ',', '.') ?> d</strong></div>
            <div class="summary-row total"><span>Tong cong</span><span><?= number_format($cart_total, 0, ',', '.') ?> d</span></div>
            <p class="summary-help">Sau khi xac nhan, he thong se tao don hang cho tat ca san pham trong gio va cap nhat ton kho ngay lap tuc.</p>
        </aside>
    </section>
</div>
