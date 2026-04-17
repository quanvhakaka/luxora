<style>
.form-page{max-width:980px}.form-head{display:flex;justify-content:space-between;align-items:flex-end;gap:16px;flex-wrap:wrap;margin-bottom:16px}.form-head h1{margin:0;font-size:30px}.card{background:#fff;border:1px solid #eadfce;border-radius:22px;padding:22px;box-shadow:0 16px 36px rgba(24,20,14,.06)}.grid{display:grid;grid-template-columns:1fr 1fr;gap:16px}.field.full{grid-column:1/-1}.field label{display:block;font-weight:800;margin-bottom:8px}.field input,.field select,.field textarea{width:100%;padding:12px 14px;border:1px solid #ddd;border-radius:14px}.field textarea{min-height:110px;resize:vertical}.actions{display:flex;gap:10px;flex-wrap:wrap;margin-top:16px}.btn{padding:12px 16px;border-radius:14px;border:none;text-decoration:none;font-weight:800;cursor:pointer}.btn-primary{background:#111;color:#fff}.btn-light{background:#f3eee7;color:#111}.thumb{display:flex;gap:12px;align-items:center;margin-top:8px;color:#6b7280;font-size:13px}.thumb img{width:56px;height:56px;border-radius:14px;object-fit:cover;border:1px solid #eadfce;background:#f7f1e7}
</style>

<?php
$img = trim((string)($gift['hinh_anh'] ?? ''));
?>

<div class="form-page">
  <div class="form-head">
    <div>
      <h1>Sua qua tang</h1>
      <div style="color:#6b7280;font-size:13px;">ID: <?= (int)($gift['id'] ?? 0) ?></div>
    </div>
    <a class="btn btn-light" href="?ctrl=admin&act=gifts">Quay lai</a>
  </div>

  <form class="card" method="post" enctype="multipart/form-data" action="?ctrl=admin&act=SubmitUpdateGift">
    <input type="hidden" name="id" value="<?= (int)($gift['id'] ?? 0) ?>">
    <div class="grid">
      <div class="field full">
        <label>Ten qua tang</label>
        <input name="ten_qua_tang" required value="<?= htmlspecialchars($gift['ten_qua_tang'] ?? '') ?>">
      </div>
      <div class="field">
        <label>Gia tri (VND)</label>
        <input name="gia_tri" type="number" step="1" min="0" value="<?= (float)($gift['gia_tri'] ?? 0) ?>">
      </div>
      <div class="field">
        <label>So luong</label>
        <input name="so_luong" type="number" step="1" min="0" value="<?= (int)($gift['so_luong'] ?? 0) ?>">
      </div>
      <div class="field">
        <label>Trang thai</label>
        <?php $st = (string)($gift['trang_thai'] ?? 'dang_ap_dung'); ?>
        <select name="trang_thai">
          <option value="dang_ap_dung" <?= $st === 'dang_ap_dung' ? 'selected' : '' ?>>Dang ap dung</option>
          <option value="tam_dung" <?= $st === 'tam_dung' ? 'selected' : '' ?>>Tam dung</option>
        </select>
      </div>
      <div class="field">
        <label>Hinh anh</label>
        <input type="file" name="hinh_anh" accept="image/*">
        <div class="thumb">
          <img src="<?= $img !== '' ? ('public/img/' . htmlspecialchars($img)) : 'public/img/noimage.svg' ?>" alt="">
          <span><?= $img !== '' ? htmlspecialchars($img) : 'Chua co anh' ?></span>
        </div>
      </div>
      <div class="field full">
        <label>Mo ta</label>
        <textarea name="mo_ta"><?= htmlspecialchars($gift['mo_ta'] ?? '') ?></textarea>
      </div>
    </div>
    <div class="actions">
      <button class="btn btn-primary" type="submit">Cap nhat</button>
      <a class="btn btn-light" href="?ctrl=admin&act=gifts">Huy</a>
    </div>
  </form>
</div>

