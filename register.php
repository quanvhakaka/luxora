<?php
$csrf = htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES, 'UTF-8');
$old = $_SESSION['old_register'] ?? [];
unset($_SESSION['old_register']);
?>

<link rel="stylesheet" href="./public/css/auth.css">

<div class="auth-shell">
    <section class="auth-panel">
        <span class="auth-kicker">Thành viên LUXORA</span>
        <h1>Đăng ký</h1>
        <p>Tạo tài khoản để lưu sản phẩm yêu thích, theo dõi lịch sử mua sắm và nhận ưu đãi riêng cho thành viên.</p>

        <?php if (!empty($_SESSION['info'])): ?>
            <div class="auth-flash error"><?= htmlspecialchars($_SESSION['info'], ENT_QUOTES, 'UTF-8'); unset($_SESSION['info']); ?></div>
        <?php endif; ?>

        <?php if (!empty($_SESSION['message'])): ?>
            <div class="auth-flash success"><?= htmlspecialchars($_SESSION['message'], ENT_QUOTES, 'UTF-8'); unset($_SESSION['message']); ?></div>
        <?php endif; ?>

        <form action="?ctrl=user&act=postRegister" method="POST" class="auth-form" autocomplete="on" novalidate>
            <input type="hidden" name="csrf_token" value="<?= $csrf ?>">

            <div class="field">
                <label for="ho_ten">Họ và tên</label>
                <input type="text" id="ho_ten" name="ho_ten" value="<?= htmlspecialchars($old['ho_ten'] ?? '', ENT_QUOTES, 'UTF-8') ?>" placeholder="Nhập họ và tên" autocomplete="name" required>
            </div>

            <div class="field">
                <label for="so_dien_thoai">Số điện thoại</label>
                <input type="tel" id="so_dien_thoai" name="so_dien_thoai" value="<?= htmlspecialchars($old['so_dien_thoai'] ?? '', ENT_QUOTES, 'UTF-8') ?>" placeholder="Nhập số điện thoại" autocomplete="tel" inputmode="numeric" required>
            </div>

            <div class="field">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="<?= htmlspecialchars($old['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>" placeholder="email@example.com" autocomplete="email" required>
            </div>

            <div class="field">
                <label for="mat_khau">Mật khẩu</label>
                <div class="password-wrap">
                    <input type="password" id="mat_khau" name="mat_khau" placeholder="Tối thiểu 6 ký tự" autocomplete="new-password" minlength="6" required>
                    <button class="toggle-password" type="button" data-toggle="#mat_khau" aria-label="Hiện/ẩn mật khẩu">Hiện</button>
                </div>
            </div>

            <div class="field">
                <label for="mat_khau_xac_nhan">Xác nhận mật khẩu</label>
                <div class="password-wrap">
                    <input type="password" id="mat_khau_xac_nhan" name="mat_khau_xac_nhan" placeholder="Nhập lại mật khẩu" autocomplete="new-password" minlength="6" required>
                    <button class="toggle-password" type="button" data-toggle="#mat_khau_xac_nhan" aria-label="Hiện/ẩn mật khẩu">Hiện</button>
                </div>
            </div>

            <label style="display:flex; gap:10px; align-items:flex-start; color:#4b5563; font-size:14px; line-height:1.6;">
                <input type="checkbox" name="agree_terms" value="1" required style="margin-top:4px;">
                <span>Tôi đồng ý với điều khoản và chính sách của LUXORA.</span>
            </label>

            <div class="auth-actions">
                <button type="submit" class="auth-btn primary">Tạo tài khoản</button>
                <a class="auth-btn secondary" href="?ctrl=user&act=login">Đã có tài khoản? Đăng nhập</a>
            </div>
        </form>
    </section>

    <aside class="auth-visual">
        <div class="auth-visual-copy">
            <h2>Bắt đầu hành trình mua sắm cùng LUXORA.</h2>
            <p>Từ những mẫu đồng hồ thanh lịch đến trang sức tinh xảo, mọi trải nghiệm đều được sắp xếp gọn gàng và cao cấp.</p>
        </div>
    </aside>
</div>

<script>
    (function () {
        function togglePassword(button) {
            const selector = button.getAttribute('data-toggle');
            const input = selector ? document.querySelector(selector) : null;
            if (!input) return;
            const isPassword = input.getAttribute('type') === 'password';
            input.setAttribute('type', isPassword ? 'text' : 'password');
            button.textContent = isPassword ? 'Ẩn' : 'Hiện';
        }

        document.querySelectorAll('.toggle-password').forEach((btn) => {
            btn.addEventListener('click', () => togglePassword(btn));
        });
    })();
</script>

