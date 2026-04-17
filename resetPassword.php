<?php $csrf = htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES, 'UTF-8'); ?>
<div class="auth-reset-wrap">
    <style>
        .auth-reset-wrap {
            max-width: 760px;
            margin: 0 auto;
            padding: 40px 0 60px;
        }

        .auth-reset-card {
            border-radius: 30px;
            overflow: hidden;
            background: linear-gradient(180deg, #ffffff, #fcfaf7);
            border: 1px solid rgba(191, 167, 120, 0.2);
            box-shadow: 0 24px 48px rgba(15, 23, 42, 0.08);
            padding: 38px;
            display: grid;
            gap: 22px;
        }

        .auth-reset-card span {
            display: inline-flex;
            width: fit-content;
            padding: 8px 14px;
            border-radius: 999px;
            background: rgba(184, 150, 99, 0.12);
            color: #8a6a3b;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        .auth-reset-card h1 {
            margin: 0;
            font-size: clamp(30px, 4vw, 40px);
            color: #1f2937;
        }

        .auth-reset-card p {
            margin: 0;
            color: #4b5563;
            line-height: 1.8;
        }

        .reset-form {
            display: grid;
            gap: 18px;
        }

        .reset-field label {
            display: block;
            margin-bottom: 8px;
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #8a6a3b;
        }

        .reset-field input {
            width: 100%;
            padding: 14px 16px;
            border-radius: 16px;
            border: 1px solid #d8dee8;
            background: #fff;
            font: inherit;
            color: #1f2937;
        }

        .reset-field input:focus {
            outline: none;
            border-color: #b89663;
            box-shadow: 0 0 0 4px rgba(184, 150, 99, 0.14);
        }

        .reset-field input[disabled] {
            background: #f8fafc;
            color: #6b7280;
        }

        .message {
            padding: 14px 16px;
            border-radius: 16px;
            border: 1px solid transparent;
        }

        .message.error {
            background: rgba(220, 38, 38, 0.08);
            color: #b91c1c;
            border-color: rgba(220, 38, 38, 0.12);
        }

        .message.success {
            background: rgba(21, 128, 61, 0.08);
            color: #166534;
            border-color: rgba(21, 128, 61, 0.12);
        }

        .reset-actions {
            display: grid;
            gap: 12px;
        }

        .reset-btn,
        .reset-link-row a {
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

        .reset-btn {
            background: linear-gradient(135deg, #1f2937, #b89663);
            color: #fff;
            box-shadow: 0 18px 36px rgba(31, 41, 55, 0.16);
        }

        .reset-link-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        .reset-link-row a {
            background: #fff;
            color: #374151;
            border-color: #d8dee8;
        }

        @media (max-width: 640px) {
            .auth-reset-card {
                padding: 28px 22px;
            }

            .reset-link-row {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <section class="auth-reset-card">
        <span>Reset Password</span>
        <h1>Đặt lại mật khẩu</h1>
        <p>Nhập mã OTP đã được gửi về email của bạn và tạo mật khẩu mới để tiếp tục sử dụng tài khoản.</p>

        <?php if (isset($_SESSION['info'])): ?>
            <div class="message error"><?php echo $_SESSION['info']; unset($_SESSION['info']); ?></div>
        <?php endif; ?>

        <?php if (isset($_SESSION['success'])): ?>
            <div class="message success"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
        <?php endif; ?>

        <form action="?ctrl=user&act=submitResetPassword" method="POST" class="reset-form">
            <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
            <div class="reset-field">
                <label for="email_display">Email</label>
                <input type="email" id="email_display" name="email_display" value="<?= isset($_SESSION['reset_email']) ? htmlspecialchars($_SESSION['reset_email']) : '' ?>" disabled>
            </div>

            <div class="reset-field">
                <label for="otp">Mã OTP</label>
                <input type="text" id="otp" name="otp" placeholder="Nhập mã OTP" required>
            </div>

            <div class="reset-field">
                <label for="mat_khau">Mật khẩu mới</label>
                <input type="password" id="mat_khau" name="mat_khau" placeholder="Nhập mật khẩu mới" minlength="6" required>
            </div>

            <div class="reset-field">
                <label for="mat_khau_xac_nhan">Xác nhận mật khẩu</label>
                <input type="password" id="mat_khau_xac_nhan" name="mat_khau_xac_nhan" placeholder="Nhập lại mật khẩu mới" minlength="6" required>
            </div>

            <div class="reset-actions">
                <button class="reset-btn" type="submit">Đặt lại mật khẩu</button>
                <div class="reset-link-row">
                    <a href="?ctrl=user&act=forgotPassword">Gửi lại mã</a>
                    <a href="?ctrl=user&act=login">Đăng nhập</a>
                </div>
            </div>
        </form>
    </section>
</div>
