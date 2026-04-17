<?php
$csrf = htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES, 'UTF-8');
$oldEmail = $_SESSION['old_login_email'] ?? '';
unset($_SESSION['old_login_email']);
?>

<link rel="stylesheet" href="./public/css/auth.css">

<div class="auth-shell">
    <section class="auth-panel">
        <span class="auth-kicker">Tài khoản LUXORA</span>
        <h1>Đăng nhập</h1>
        <p>Đăng nhập để theo dõi đơn hàng, quản lý sản phẩm yêu thích và nhận ưu đãi dành riêng cho thành viên.</p>

        <?php if (!empty($_SESSION['info'])): ?>
            <div class="auth-flash error"><?= htmlspecialchars($_SESSION['info'], ENT_QUOTES, 'UTF-8'); unset($_SESSION['info']); ?></div>
        <?php endif; ?>

        <?php if (!empty($_SESSION['message'])): ?>
            <div class="auth-flash success"><?= htmlspecialchars($_SESSION['message'], ENT_QUOTES, 'UTF-8'); unset($_SESSION['message']); ?></div>
        <?php endif; ?>

        <form action="?ctrl=user&act=submitLogin" method="POST" class="auth-form" autocomplete="on" novalidate>
            <input type="hidden" name="csrf_token" value="<?= $csrf ?>">

            <div class="field">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="<?= htmlspecialchars($oldEmail, ENT_QUOTES, 'UTF-8') ?>" placeholder="email@example.com" autocomplete="email" required>
            </div>

            <div class="field">
                <label for="mat_khau">Mật khẩu</label>
                <div class="password-wrap">
                    <input type="password" id="mat_khau" name="mat_khau" placeholder="Nhập mật khẩu" autocomplete="current-password" required>
                    <button class="toggle-password" type="button" data-toggle="#mat_khau" aria-label="Hiện/ẩn mật khẩu">Hiện</button>
                </div>
            </div>

            <a href="index.php?ctrl=user&act=forgotPassword" class="auth-link">Quên mật khẩu?</a>

            <div class="auth-actions">
                <button class="auth-btn primary" type="submit">Đăng nhập</button>
                <a class="auth-btn secondary" href="index.php?ctrl=user&act=register">Tạo tài khoản mới</a>
            </div>
        </form>
    </section>

    <aside class="auth-visual">
        <div class="auth-visual-copy">
            <h2>Phụ kiện tinh tế cho những khoảnh khắc quan trọng.</h2>
            <p>Khám phá đồng hồ và trang sức LUXORA với trưng bày sang trọng, dễ chọn và dễ tin dùng mỗi ngày.</p>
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

