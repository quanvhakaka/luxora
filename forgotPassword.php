<?php $csrf = htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES, 'UTF-8'); ?>
<div class="auth-shell auth-shell-single">
    <style>
        .auth-shell {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 520px;
            gap: 28px;
            align-items: stretch;
            padding: 40px 0 60px;
        }

        .auth-shell-single .auth-panel,
        .auth-shell-single .auth-visual {
            border-radius: 30px;
            overflow: hidden;
            background: #fff;
            border: 1px solid rgba(191, 167, 120, 0.2);
            box-shadow: 0 24px 48px rgba(15, 23, 42, 0.08);
        }

        .auth-shell-single .auth-panel {
            padding: 38px;
            background: linear-gradient(180deg, #ffffff, #fcfaf7);
        }

        .auth-shell-single .auth-kicker {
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

        .auth-shell-single .auth-panel h1 {
            margin: 0 0 10px;
            font-size: clamp(30px, 4vw, 42px);
            color: #1f2937;
        }

        .auth-shell-single .auth-panel p {
            margin: 0 0 28px;
            color: #4b5563;
            line-height: 1.8;
        }

        .auth-shell-single .auth-form {
            display: grid;
            gap: 18px;
        }

        .auth-shell-single .field label {
            display: block;
            margin-bottom: 8px;
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #8a6a3b;
        }

        .auth-shell-single .field input {
            width: 100%;
            padding: 14px 16px;
            border-radius: 16px;
            border: 1px solid #d8dee8;
            background: #fff;
            font: inherit;
            color: #1f2937;
        }

        .auth-shell-single .field input:focus {
            outline: none;
            border-color: #b89663;
            box-shadow: 0 0 0 4px rgba(184, 150, 99, 0.14);
        }

        .auth-shell-single .auth-actions {
            display: grid;
            gap: 12px;
            margin-top: 6px;
        }

        .auth-shell-single .auth-btn {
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

        .auth-shell-single .auth-btn.primary {
            background: linear-gradient(135deg, #1f2937, #b89663);
            color: #fff;
            box-shadow: 0 18px 36px rgba(31, 41, 55, 0.16);
        }

        .auth-shell-single .auth-btn.secondary {
            background: #fff;
            color: #374151;
            border-color: #d8dee8;
        }

        .auth-shell-single .auth-error,
        .auth-shell-single .auth-success {
            padding: 14px 16px;
            border-radius: 16px;
            border: 1px solid transparent;
        }

        .auth-shell-single .auth-error {
            background: rgba(220, 38, 38, 0.08);
            color: #b91c1c;
            border-color: rgba(220, 38, 38, 0.12);
        }

        .auth-shell-single .auth-success {
            background: rgba(21, 128, 61, 0.08);
            color: #166534;
            border-color: rgba(21, 128, 61, 0.12);
        }

        .auth-shell-single .auth-link {
            color: #8a6a3b;
            text-decoration: none;
            font-weight: 600;
        }

        .auth-shell-single .auth-visual {
            position: relative;
            min-height: 620px;
            background: linear-gradient(135deg, rgba(17, 24, 39, 0.68), rgba(184, 150, 99, 0.4)), url('public/img/bannerw.jpg') center/cover;
            color: #fff;
            display: flex;
            align-items: flex-end;
        }

        .auth-shell-single .auth-visual-copy {
            padding: 34px;
            max-width: 420px;
        }

        .auth-shell-single .auth-visual-copy h2 {
            margin: 0 0 12px;
            font-size: 34px;
            line-height: 1.2;
        }

        .auth-shell-single .auth-visual-copy p {
            margin: 0;
            color: rgba(255, 255, 255, 0.82);
            line-height: 1.7;
        }

        @media (max-width: 980px) {
            .auth-shell {
                grid-template-columns: 1fr;
            }

            .auth-shell-single .auth-visual {
                min-height: 360px;
            }
        }
    </style>

    <section class="auth-panel">
        <span class="auth-kicker">Khôi phục mật khẩu</span>
        <h1>Quên mật khẩu</h1>
        <p>Nhập email đã đăng ký. Hệ thống sẽ gửi mã xác nhận để bạn đặt lại mật khẩu an toàn.</p>

        <?php if (isset($_SESSION['info'])): ?>
            <div class="auth-error"><?= $_SESSION['info']; unset($_SESSION['info']); ?></div>
        <?php endif; ?>

        <?php if (isset($_SESSION['success'])): ?>
            <div class="auth-success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
        <?php endif; ?>

        <form action="?ctrl=user&act=PostForgotPassword" method="POST" class="auth-form">
            <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
            <div class="field">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" placeholder="Nhập email của bạn" required>
            </div>

            <a href="index.php?ctrl=user&act=login" class="auth-link">Quay lại đăng nhập</a>

            <div class="auth-actions">
                <button class="auth-btn primary" type="submit">Gửi yêu cầu</button>
                <a class="auth-btn secondary" href="index.php?ctrl=user&act=register">Đăng ký</a>
            </div>
        </form>
    </section>

    <aside class="auth-visual">
        <div class="auth-visual-copy">
            <h2>Khi can, viec khoi phuc tai khoan van phai nhe nhang.</h2>
            <p>Moi buoc trong luong tai khoan LUXORA duoc don gian hoa de ban quay lai mua sam nhanh hon.</p>
        </div>
    </aside>
</div>
