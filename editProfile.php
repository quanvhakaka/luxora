<style>
    .account-form-wrap {
        max-width: 920px;
        margin: 0 auto;
        padding: 36px 0 60px;
        display: grid;
        gap: 24px;
    }
    .account-form-card {
        background: linear-gradient(180deg, #ffffff, #fcfaf7);
        border: 1px solid rgba(191, 167, 120, 0.2);
        border-radius: 30px;
        box-shadow: 0 24px 48px rgba(15, 23, 42, 0.08);
        padding: 32px;
        display: grid;
        gap: 24px;
    }
    .form-head {
        display: flex;
        justify-content: space-between;
        gap: 16px;
        align-items: center;
        flex-wrap: wrap;
    }
    .form-head h1 {
        margin: 0 0 8px;
        font-size: 32px;
        color: #1f2937;
    }
    .form-head p {
        margin: 0;
        color: #6b7280;
    }
    .ghost-link,
    .form-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        border-radius: 16px;
        padding: 12px 18px;
        text-decoration: none;
        font-weight: 700;
        border: 1px solid transparent;
        cursor: pointer;
    }
    .ghost-link { background: #fff; color: #374151; border-color: #d8dee8; }
    .form-btn.primary { background: linear-gradient(135deg, #1f2937, #b89663); color: #fff; box-shadow: 0 18px 36px rgba(31, 41, 55, 0.16); }
    .form-btn.secondary { background: #fff; color: #374151; border-color: #d8dee8; }
    .notice { padding: 14px 16px; border-radius: 18px; }
    .notice.error { background: rgba(220,38,38,.08); color: #b91c1c; border: 1px solid rgba(220,38,38,.12); }
    .notice.success { background: rgba(21,128,61,.08); color: #166534; border: 1px solid rgba(21,128,61,.12); }
    .avatar-block {
        display: grid;
        justify-items: center;
        gap: 14px;
        padding: 28px;
        border-radius: 24px;
        background: #fff;
        border: 1px dashed #d6c2a0;
    }
    .avatar-preview {
        width: 140px;
        height: 140px;
        border-radius: 50%;
        overflow: hidden;
        display: grid;
        place-items: center;
        background: linear-gradient(135deg, #1f2937, #b89663);
        color: #fff;
        font-size: 46px;
        font-weight: 800;
    }
    .avatar-preview img { width: 100%; height: 100%; object-fit: cover; }
    .avatar-actions { display: flex; gap: 12px; flex-wrap: wrap; justify-content: center; }
    .form-grid { display: grid; grid-template-columns: repeat(2, minmax(0,1fr)); gap: 18px; }
    .field.full { grid-column: 1 / -1; }
    .field label { display: block; margin-bottom: 8px; font-size: 13px; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; color: #8a6a3b; }
    .field input, .field textarea { width: 100%; padding: 14px 16px; border-radius: 16px; border: 1px solid #d8dee8; background: #fff; font: inherit; color: #1f2937; }
    .field textarea { min-height: 110px; resize: vertical; }
    .field input:focus, .field textarea:focus { outline: none; border-color: #b89663; box-shadow: 0 0 0 4px rgba(184,150,99,.14); }
    .form-actions { display: flex; justify-content: flex-end; gap: 12px; flex-wrap: wrap; }
    @media (max-width: 760px) { .form-grid { grid-template-columns: 1fr; } }
</style>
<?php $initial = strtoupper(substr($user['ho_ten'] ?? ($user['email'] ?? 'L'), 0, 1)); ?>
<div class="account-form-wrap">
    <div class="account-form-card">
        <div class="form-head">
            <div>
                <h1>Chinh sua ho so</h1>
                <p>Cap nhat thong tin lien he va hinh anh dai dien de tai khoan trong bo hon.</p>
            </div>
            <a href="?ctrl=user&act=profile" class="ghost-link"><i class="fa-solid fa-arrow-left"></i> Quay lai</a>
        </div>
        <?php if (isset($_SESSION['error'])): ?><div class="notice error"><?= htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?></div><?php endif; ?>
        <?php if (isset($_SESSION['success'])): ?><div class="notice success"><?= htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?></div><?php endif; ?>
        <form action="?ctrl=user&act=updateProfile" method="POST" enctype="multipart/form-data">
            <div class="avatar-block">
                <div class="avatar-preview">
                    <?php if (!empty($user['hinh_anh'])): ?>
                        <img src="<?= htmlspecialchars($user['hinh_anh']) ?>" alt="Avatar">
                    <?php else: ?>
                        <?= $initial ?>
                    <?php endif; ?>
                </div>
                <div class="avatar-actions">
                    <label class="ghost-link" for="hinh_anh"><i class="fa-solid fa-image"></i> Chon anh</label>
                    <input type="file" id="hinh_anh" name="hinh_anh" accept="image/*" hidden>
                    <label class="ghost-link"><input type="checkbox" name="remove_avatar" value="1"> Xoa anh hien tai</label>
                </div>
            </div>
            <div class="form-grid">
                <div class="field full"><label for="ten">Ho ten</label><input type="text" id="ten" name="ten" value="<?= htmlspecialchars($user['ho_ten'] ?? '') ?>" required></div>
                <div class="field"><label for="email">Email</label><input type="email" id="email" name="email" value="<?= htmlspecialchars($user['email'] ?? '') ?>" required></div>
                <div class="field"><label for="so_dien_thoai">So dien thoai</label><input type="text" id="so_dien_thoai" name="so_dien_thoai" value="<?= htmlspecialchars($user['so_dien_thoai'] ?? '') ?>"></div>
                <div class="field full"><label for="dia_chi">Dia chi</label><textarea id="dia_chi" name="dia_chi"><?= htmlspecialchars($user['dia_chi'] ?? '') ?></textarea></div>
            </div>
            <div class="form-actions">
                <a href="?ctrl=user&act=profile" class="form-btn secondary">Huy</a>
                <button type="submit" class="form-btn primary"><i class="fa-solid fa-floppy-disk"></i> Luu thay doi</button>
            </div>
        </form>
    </div>
</div>
