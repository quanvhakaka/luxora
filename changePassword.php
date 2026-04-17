<?php $csrf = htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES, 'UTF-8'); ?>
<style>
    .password-wrap { max-width: 760px; margin: 0 auto; padding: 36px 0 60px; }
    .password-card { background: linear-gradient(180deg, #ffffff, #fcfaf7); border: 1px solid rgba(191, 167, 120, 0.2); border-radius: 30px; box-shadow: 0 24px 48px rgba(15, 23, 42, 0.08); padding: 32px; display: grid; gap: 24px; }
    .head { display:flex; justify-content:space-between; gap:16px; align-items:center; flex-wrap:wrap; }
    .head h1 { margin:0 0 8px; font-size:32px; color:#1f2937; }
    .head p { margin:0; color:#6b7280; }
    .link-btn,.submit-btn { display:inline-flex; align-items:center; justify-content:center; gap:10px; padding:12px 18px; border-radius:16px; text-decoration:none; font-weight:700; border:1px solid transparent; }
    .link-btn { background:#fff; color:#374151; border-color:#d8dee8; }
    .submit-btn { background:linear-gradient(135deg,#1f2937,#b89663); color:#fff; box-shadow:0 18px 36px rgba(31,41,55,.16); cursor:pointer; }
    .notice { padding:14px 16px; border-radius:18px; }
    .notice.error { background:rgba(220,38,38,.08); color:#b91c1c; border:1px solid rgba(220,38,38,.12); }
    .notice.success { background:rgba(21,128,61,.08); color:#166534; border:1px solid rgba(21,128,61,.12); }
    .field { display:grid; gap:8px; }
    .field label { font-size:13px; font-weight:700; letter-spacing:.08em; text-transform:uppercase; color:#8a6a3b; }
    .field input { width:100%; padding:14px 16px; border-radius:16px; border:1px solid #d8dee8; background:#fff; font:inherit; color:#1f2937; }
    .field input:focus { outline:none; border-color:#b89663; box-shadow:0 0 0 4px rgba(184,150,99,.14); }
    .tips { padding:18px; border-radius:22px; background:rgba(184,150,99,.1); color:#4b5563; line-height:1.8; }
    .actions { display:flex; justify-content:flex-end; gap:12px; flex-wrap:wrap; }
</style>
<div class="password-wrap">
    <div class="password-card">
        <div class="head">
            <div><h1>Đổi mật khẩu</h1><p>Đặt mật khẩu mới để giữ tài khoản LUXORA an toàn hơn trong quá trình mua sắm.</p></div>
            <a href="?ctrl=user&act=profile" class="link-btn"><i class="fa-solid fa-arrow-left"></i> Quay lại</a>
        </div>
        <?php if (isset($_SESSION['error'])): ?><div class="notice error"><?= htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?></div><?php endif; ?>
        <?php if (isset($_SESSION['success'])): ?><div class="notice success"><?= htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?></div><?php endif; ?>
        <form action="?ctrl=user&act=updatePassword" method="POST" style="display:grid;gap:18px;">
            <input type="hidden" name="csrf_token" value="<?= $csrf ?>">
            <div class="field"><label for="mat_khau_cu">Mật khẩu hiện tại</label><input type="password" id="mat_khau_cu" name="mat_khau_cu" autocomplete="current-password" required></div>
            <div class="field"><label for="mat_khau_moi">Mật khẩu mới</label><input type="password" id="mat_khau_moi" name="mat_khau_moi" autocomplete="new-password" minlength="6" required></div>
            <div class="field"><label for="xac_nhan_mat_khau">Xác nhận mật khẩu mới</label><input type="password" id="xac_nhan_mat_khau" name="xac_nhan_mat_khau" autocomplete="new-password" minlength="6" required></div>
            <div class="tips">
                Nên dùng mật khẩu có ít nhất 8 ký tự, kết hợp chữ hoa, chữ thường và số. Không nên sử dụng lại mật khẩu cũ đã từng dùng.
            </div>
            <div class="actions">
                <a href="?ctrl=user&act=profile" class="link-btn">Hủy</a>
                <button type="submit" class="submit-btn"><i class="fa-solid fa-shield-halved"></i> Cập nhật mật khẩu</button>
            </div>
        </form>
    </div>
</div>
