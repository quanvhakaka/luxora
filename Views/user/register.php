<div class="auth-shell">
    <style>
        .auth-shell {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 520px;
            gap: 28px;
            align-items: stretch;
            padding: 40px 0 60px;
        }

        .auth-panel,
        .auth-visual {
            border-radius: 30px;
            overflow: hidden;
            background: #fff;
            border: 1px solid rgba(191, 167, 120, 0.2);
            box-shadow: 0 24px 48px rgba(15, 23, 42, 0.08);
        }

        .auth-panel {
            padding: 38px;
            background: linear-gradient(180deg, #ffffff, #fcfaf7);
        }

        .auth-kicker {
            display: inline-flex;
            padding: 8px 14px;
            border-radius: 999px;
            background: rgba(184, 150, 99, 0.12);
            color: #8a6a3b;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            margin-bottom: 18px;
        }

        .auth-panel h1 {
            margin: 0 0 10px;
            font-size: clamp(30px, 4vw, 42px);
            color: #1f2937;
        }

        .auth-panel p {
            margin: 0 0 28px;
            color: #4b5563;
            line-height: 1.8;
        }

        .auth-form {
            display: grid;
            gap: 18px;
        }

        .field label {
            display: block;
            margin-bottom: 8px;
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #8a6a3b;
        }

        .field input {
            width: 100%;
            padding: 14px 16px;
            border-radius: 16px;
            border: 1px solid #d8dee8;
            background: #fff;
            font: inherit;
            color: #1f2937;
        }

        .field input:focus {
            outline: none;
            border-color: #b89663;
            box-shadow: 0 0 0 4px rgba(184, 150, 99, 0.14);
        }

        .auth-actions {
            display: grid;
            gap: 12px;
            margin-top: 6px;
        }

        .auth-btn {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
            width: 100%;
            border: 1px solid transparent;
            border-radius: 16px;
            padding: 14px 18px;
            text-decoration: none;
            cursor: pointer;
            font-weight: 700;
            font-size: 14px;
        }

        .auth-btn.primary {
            background: linear-gradient(135deg, #1f2937, #b89663);
            color: #fff;
            box-shadow: 0 18px 36px rgba(31, 41, 55, 0.16);
        }

        .auth-btn.secondary {
            background: #fff;
            color: #374151;
            border-color: #d8dee8;
        }

        .auth-error {
            padding: 14px 16px;
            border-radius: 16px;
            background: rgba(220, 38, 38, 0.08);
            color: #b91c1c;
            border: 1px solid rgba(220, 38, 38, 0.12);
        }

        .auth-visual {
            position: relative;
            min-height: 620px;
            background: linear-gradient(135deg, rgba(17, 24, 39, 0.68), rgba(184, 150, 99, 0.4)), url('public/img/dangki.png') center/cover;
            color: #fff;
            display: flex;
            align-items: flex-end;
        }

        .auth-visual-copy {
            padding: 34px;
            max-width: 420px;
        }

        .auth-visual-copy h2 {
            margin: 0 0 12px;
            font-size: 34px;
            line-height: 1.2;
        }

        .auth-visual-copy p {
            margin: 0;
            color: rgba(255, 255, 255, 0.82);
            line-height: 1.7;
        }

        @media (max-width: 980px) {
            .auth-shell {
                grid-template-columns: 1fr;
            }

            .auth-visual {
                min-height: 360px;
            }
        }
    </style>

    <section class="auth-panel">
        <span class="auth-kicker">Join LUXORA</span>
        <h1>Tạo tài khoản</h1>
        <p>Đăng ký để lưu sản phẩm yêu thích, theo dõi lịch sử mua sắm và nhận ưu đãi riêng cho thành viên.</p>

        <?php if (isset($_SESSION['info'])): ?>
            <div class="auth-error"><?= $_SESSION['info']; unset($_SESSION['info']); ?></div>
        <?php endif; ?>

        <form action="?ctrl=user&act=postRegister" method="POST" class="auth-form">
            <div class="field">
                <label for="so_dien_thoai">Số điện thoại</label>
                <input type="text" id="so_dien_thoai" name="so_dien_thoai" placeholder="Nhập số điện thoại" required>
            </div>

            <div class="field">
                <label for="dia_chi">Địa chỉ</label>
                <input type="text" id="dia_chi" name="dia_chi" placeholder="Nhập địa chỉ" required>
            </div>

            <div class="field">
                <label for="ho_ten">Họ tên</label>
                <input type="text" id="ho_ten" name="ho_ten" placeholder="Nhập họ tên" required>
            </div>

            <div class="field">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" placeholder="email@example.com" required>
            </div>

            <div class="field">
                <label for="mat_khau">Mật khẩu</label>
                <input type="password" id="mat_khau" name="mat_khau" placeholder="Tạo mật khẩu" required>
            </div>

            <div class="field">
                <label for="mat_khau_xac_nhan">Nhập lại mật khẩu</label>
                <input type="password" id="mat_khau_xac_nhan" name="mat_khau_xac_nhan" placeholder="Nhập lại mật khẩu" required>
            </div>

            <div class="auth-actions">
                <button type="submit" class="auth-btn primary">Đăng ký</button>
            </div>

            <p style="margin:0; text-align:center; font-size:14px; color:#4b5563;">
                Đã có tài khoản? <a href="?ctrl=user&act=login" class="auth-link">Đăng nhập</a>
            </p>
        </form>
    </section>

    <aside class="auth-visual">
        <div class="auth-visual-copy">
            <h2>Bắt đầu hành trình mua sắm cùng LUXORA.</h2>
            <p>Từ những mẫu đồng hồ thanh lịch đến trang sức tinh xảo, mọi trải nghiệm đều được sắp xếp gọn gàng và cao cấp.</p>
        </div>
    </aside>
</div>
