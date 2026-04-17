<div class="luxora-cart">
    <style>
        .luxora-cart {
            padding: 36px 0 60px;
            display: grid;
            gap: 28px;
        }

        .cart-head {
            text-align: center;
        }

        .cart-head span {
            display: inline-flex;
            padding: 8px 14px;
            border-radius: 999px;
            background: rgba(184, 150, 99, 0.12);
            color: #8a6a3b;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            margin-bottom: 14px;
        }

        .cart-head h1 {
            margin: 0 0 10px;
            font-size: clamp(30px, 4vw, 44px);
            color: #1f2937;
        }

        .cart-head p {
            margin: 0;
            color: #6b7280;
        }

        .cart-grid {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 360px;
            gap: 24px;
            align-items: start;
        }

        .cart-flash {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 16px 18px;
            border-radius: 20px;
            border: 1px solid rgba(184, 150, 99, 0.25);
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.98), rgba(252, 248, 241, 0.98));
            color: #7c5c31;
            box-shadow: 0 18px 36px rgba(15, 23, 42, 0.06);
        }

        .cart-flash i {
            color: #b89663;
            font-size: 18px;
            margin-top: 2px;
        }

        .cart-card,
        .summary-card,
        .empty-card {
            background: #fff;
            border-radius: 28px;
            border: 1px solid rgba(191, 167, 120, 0.2);
            box-shadow: 0 24px 48px rgba(15, 23, 42, 0.08);
        }

        .cart-card {
            padding: 10px 28px 28px;
        }

        .cart-row {
            display: grid;
            grid-template-columns: minmax(0, 1.6fr) 0.8fr 0.8fr 0.8fr auto;
            gap: 18px;
            align-items: center;
            padding: 22px 0;
            border-bottom: 1px solid #ebe4d8;
        }

        .cart-row.header {
            padding-top: 18px;
            font-size: 12px;
            font-weight: 700;
            color: #8a6a3b;
            text-transform: uppercase;
            letter-spacing: 0.08em;
        }

        .cart-product {
            display: flex;
            gap: 16px;
            align-items: center;
        }

        .cart-product img {
            width: 96px;
            height: 118px;
            object-fit: cover;
            border-radius: 20px;
            background: #f3f4f6;
            flex: 0 0 auto;
        }

        .cart-product h3 {
            margin: 0 0 8px;
            font-size: 18px;
            color: #1f2937;
        }

        .cart-meta {
            display: grid;
            gap: 6px;
            color: #6b7280;
            font-size: 13px;
        }

        .stock-note.low { color: #dc2626; font-weight: 600; }
        .stock-note.mid { color: #d97706; font-weight: 600; }
        .stock-note.ok { color: #15803d; font-weight: 600; }

        .price-box {
            display: grid;
            gap: 4px;
            font-weight: 700;
            color: #1f2937;
        }

        .price-box .old {
            color: #9ca3af;
            font-size: 13px;
            text-decoration: line-through;
            font-weight: 500;
        }

        .price-box .sale,
        .cart-total {
            color: #b45309;
        }

        .qty-box {
            display: inline-flex;
            align-items: center;
            border: 1px solid #d8dee8;
            border-radius: 16px;
            overflow: hidden;
            background: #fff;
        }

        .qty-box button {
            width: 40px;
            height: 40px;
            border: none;
            background: #f8fafc;
            cursor: pointer;
            font-size: 18px;
            color: #374151;
        }

        .qty-box input {
            width: 52px;
            border: none;
            text-align: center;
            font-weight: 700;
            color: #1f2937;
        }

        .remove-btn {
            width: 40px;
            height: 40px;
            border: none;
            border-radius: 14px;
            background: rgba(220, 38, 38, 0.08);
            color: #dc2626;
            cursor: pointer;
            font-size: 22px;
        }

        .cart-actions {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
            padding-top: 24px;
        }

        .text-btn,
        .action-btn,
        .checkout-btn {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
            border-radius: 16px;
            padding: 14px 18px;
            text-decoration: none;
            font-weight: 700;
            cursor: pointer;
            border: 1px solid transparent;
            font-size: 14px;
        }

        .text-btn {
            background: #fff;
            color: #374151;
            border-color: #d8dee8;
        }

        .action-btn,
        .checkout-btn {
            background: linear-gradient(135deg, #1f2937, #b89663);
            color: #fff;
            box-shadow: 0 18px 36px rgba(31, 41, 55, 0.16);
        }

        .summary-card {
            padding: 28px;
            position: sticky;
            top: 24px;
            display: grid;
            gap: 20px;
        }

        .summary-card h2 {
            margin: 0;
            font-size: 24px;
            color: #1f2937;
        }

        .summary-line {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            color: #4b5563;
        }

        .summary-line.total {
            padding-top: 16px;
            border-top: 1px solid #ebe4d8;
            font-size: 20px;
            font-weight: 800;
            color: #1f2937;
        }

        .summary-note {
            margin: -4px 0 2px;
            font-size: 13px;
            line-height: 1.6;
            color: #6b7280;
        }

        .coupon-box {
            padding: 18px;
            border-radius: 22px;
            background: #fcfaf7;
            border: 1px solid #ebe4d8;
            display: grid;
            gap: 12px;
        }

        .coupon-box form {
            display: flex;
            gap: 10px;
        }

        .coupon-box input {
            flex: 1;
            min-width: 0;
            padding: 12px 14px;
            border-radius: 14px;
            border: 1px solid #d8dee8;
            font: inherit;
        }

        .coupon-box button {
            padding: 12px 16px;
            border: none;
            border-radius: 14px;
            background: #1f2937;
            color: #fff;
            font-weight: 700;
            cursor: pointer;
        }

        .applied-coupon {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            padding: 14px;
            border-radius: 16px;
            background: rgba(21, 128, 61, 0.08);
            color: #166534;
        }

        .applied-coupon a {
            color: #dc2626;
            text-decoration: none;
            font-weight: 700;
        }

        .empty-card {
            padding: 48px 32px;
            text-align: center;
            display: grid;
            gap: 14px;
        }

        .empty-card strong {
            font-size: 28px;
            color: #1f2937;
        }

        .empty-card p {
            margin: 0;
            color: #6b7280;
        }

        @media (max-width: 1100px) {
            .cart-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 860px) {
            .cart-card {
                padding: 20px;
            }

            .cart-row,
            .cart-row.header {
                grid-template-columns: 1fr;
                gap: 14px;
            }

            .cart-row.header {
                display: none;
            }
        }
    </style>

    <section class="cart-head">
        <span>Shopping Bag</span>
        <h1>Gio hang cua ban</h1>
        <p>Kiem tra lai san pham, so luong va uu dai truoc khi hoan tat don hang.</p>
    </section>

    <?php if (!empty($_SESSION['message'])): ?>
        <div class="cart-flash">
            <i class="fa-solid fa-circle-info"></i>
            <div><?= htmlspecialchars($_SESSION['message']) ?></div>
        </div>
        <?php unset($_SESSION['message']); ?>
    <?php endif; ?>

    <?php if (empty($cartData)): ?>
        <section class="empty-card">
            <strong>Gio hang dang trong</strong>
            <p>Ban chua co san pham nao trong gio hang. Kham pha bo suu tap moi cua LUXORA nhe.</p>
            <div>
                <a href="?ctrl=page&act=home" class="checkout-btn">Tiep tuc mua sam</a>
            </div>
        </section>
    <?php else: ?>
        <section class="cart-grid">
            <div class="cart-card">
                <div class="cart-row header">
                    <div>San pham</div>
                    <div>Don gia</div>
                    <div>So luong</div>
                    <div>Tong</div>
                    <div></div>
                </div>

                <?php foreach ($cartData as $item): ?>
                    <?php
                    $variant = $item['variant'];
                    $item_price = (isset($variant['gia_giam']) && $variant['gia_giam'] > 0) ? $variant['gia_giam'] : $variant['gia'];
                    $item_original_price = $variant['gia'];
                    $stock_class = 'ok';
                    if (isset($item['available_stock'])) {
                        if ($item['available_stock'] <= 5) {
                            $stock_class = 'low';
                        } elseif ($item['available_stock'] <= 10) {
                            $stock_class = 'mid';
                        }
                    }
                    ?>
                    <div class="cart-row">
                        <div class="cart-product">
                            <img src="<?= htmlspecialchars($item['color']['hinh_anh_mau']) ?>" alt="<?= htmlspecialchars($item['product']['ten_san_pham']) ?>">
                            <div>
                                <h3><?= htmlspecialchars($item['product']['ten_san_pham']) ?></h3>
                                <div class="cart-meta">
                                    <span>Mau: <?= htmlspecialchars($item['color']['ten_mau']) ?></span>
                                    <span>Size: <?= htmlspecialchars($item['variant']['kich_co']) ?></span>
                                    <?php if (isset($item['available_stock'])): ?>
                                        <span class="stock-note <?= $stock_class ?>">Ton kho: <?= $item['available_stock'] ?> san pham</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <div class="price-box">
                            <?php if (isset($variant['gia_giam']) && $variant['gia_giam'] > 0): ?>
                                <span class="old"><?= number_format($item_original_price, 0, ',', '.') ?> d</span>
                                <span class="sale"><?= number_format($item_price, 0, ',', '.') ?> d</span>
                            <?php else: ?>
                                <span><?= number_format($item_price, 0, ',', '.') ?> d</span>
                            <?php endif; ?>
                        </div>

                        <div>
                            <div class="qty-box">
                                <button type="button" onclick="window.location.href='?ctrl=cart&act=descrease&id=<?= htmlspecialchars($item['cart_key']) ?>'">-</button>
                                <input type="number" value="<?= htmlspecialchars($item['quantity']) ?>" min="1" readonly>
                                <button type="button"
                                    <?php if (isset($item['available_stock']) && $item['quantity'] >= $item['available_stock']): ?>
                                        disabled style="opacity:0.5;cursor:not-allowed;"
                                    <?php else: ?>
                                        onclick="window.location.href='?ctrl=cart&act=increase&id=<?= htmlspecialchars($item['cart_key']) ?>'"
                                    <?php endif; ?>>+</button>
                            </div>
                        </div>

                        <div class="cart-total"><?= number_format($item_price * $item['quantity'], 0, ',', '.') ?> d</div>
                        <button class="remove-btn" type="button" onclick="window.location.href='?ctrl=cart&act=removecart&cart_key=<?= htmlspecialchars($item['cart_key']) ?>'">&times;</button>
                    </div>
                <?php endforeach; ?>

                <div class="cart-actions">
                    <button class="text-btn" type="button" onclick="return confirm('Ban co chac muon xoa toan bo gio hang khong?') ? window.location.href='?ctrl=cart&act=clearCart' : false;">Xoa gio hang</button>
                    <button class="action-btn" type="button" onclick="window.location.href='?ctrl=cart&act=viewCart'">Kiem tra lai gio hang</button>
                </div>
            </div>

            <aside class="summary-card">
                <h2>Tong don hang</h2>

                <div class="summary-line">
                    <span>Tam tinh</span>
                    <strong><?= number_format($subtotal, 0, ',', '.') ?> d</strong>
                </div>

                <div class="summary-line">
                    <span>Phi van chuyen</span>
                    <strong><?= number_format($shipping, 0, ',', '.') ?> d</strong>
                </div>

                <div class="coupon-box">
                    <strong>Ma giam gia</strong>
                    <?php if (isset($_SESSION['applied_discount'])): ?>
                        <div class="applied-coupon">
                            <div>
                                <strong><?= htmlspecialchars($_SESSION['applied_discount']['ma']) ?></strong>
                                <div>-<?= number_format($_SESSION['applied_discount']['discount_amount'], 0, ',', '.') ?> d</div>
                            </div>
                            <a href="?ctrl=cart&act=removeDiscount">Xoa</a>
                        </div>
                    <?php else: ?>
                        <form action="?ctrl=cart&act=discount" method="POST">
                            <input type="text" name="discount" placeholder="Nhap ma giam gia" required>
                            <button type="submit">Ap dung</button>
                        </form>
                    <?php endif; ?>
                </div>

                <div class="summary-line">
                    <span>Giam gia</span>
                    <strong><?= number_format($discount, 0, ',', '.') ?> d</strong>
                </div>

                <div class="summary-line total">
                    <span>Tong cong</span>
                    <span><?= number_format($cart_total, 0, ',', '.') ?> d</span>
                </div>

                <p class="summary-note">Buoc tiep theo ban se dien thong tin nhan hang va chon phuong thuc thanh toan cho toan bo san pham trong gio.</p>

                <form action="?ctrl=cart&act=submitCartPayment" method="POST">
                    <input type="hidden" name="shipping" value="<?= $shipping ?>">
                    <button type="submit" class="checkout-btn" style="width:100%;"><i class="fa-solid fa-lock"></i> Tiep tuc thanh toan</button>
                </form>

                <button class="text-btn" type="button" onclick="window.location.href='?ctrl=page&act=home'">Tiep tuc mua hang</button>
            </aside>
        </section>
    <?php endif; ?>
</div>
