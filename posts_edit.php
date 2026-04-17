<style>
.form-page{max-width:1100px}.form-head{display:flex;justify-content:space-between;align-items:flex-end;gap:16px;flex-wrap:wrap;margin-bottom:16px}.form-head h1{margin:0;font-size:30px}.card{background:#fff;border:1px solid #eadfce;border-radius:22px;padding:22px;box-shadow:0 16px 36px rgba(24,20,14,.06)}.grid{display:grid;grid-template-columns:1fr 1fr;gap:16px}.field.full{grid-column:1/-1}.field label{display:block;font-weight:800;margin-bottom:8px}.field input,.field select,.field textarea{width:100%;padding:12px 14px;border:1px solid #ddd;border-radius:14px}.field textarea{min-height:160px;resize:vertical}.actions{display:flex;gap:10px;flex-wrap:wrap;margin-top:16px}.btn{padding:12px 16px;border-radius:14px;border:none;text-decoration:none;font-weight:800;cursor:pointer}.btn-primary{background:#111;color:#fff}.btn-light{background:#f3eee7;color:#111}.thumb{display:flex;gap:12px;align-items:center;margin-top:8px;color:#6b7280;font-size:13px}.thumb img{width:72px;height:52px;border-radius:14px;object-fit:cover;border:1px solid #eadfce;background:#f7f1e7}
</style>

<?php
$img = trim((string)($post['anh_dai_dien'] ?? ''));
?>

<div class="form-page">
  <div class="form-head">
    <div>
      <h1>Sua bai viet</h1>
      <div style="color:#6b7280;font-size:13px;">ID: <?= (int)($post['id'] ?? 0) ?></div>
    </div>
    <a class="btn btn-light" href="?ctrl=admin&act=posts">Quay lai</a>
  </div>

  <form class="card" method="post" enctype="multipart/form-data" action="?ctrl=admin&act=SubmitUpdatePost">
    <input type="hidden" name="id" value="<?= (int)($post['id'] ?? 0) ?>">
    <div class="grid">
      <div class="field full">
        <label>Tieu de</label>
        <input name="tieu_de" required value="<?= htmlspecialchars($post['tieu_de'] ?? '') ?>">
      </div>
      <div class="field">
        <label>Slug</label>
        <input name="slug" value="<?= htmlspecialchars($post['slug'] ?? '') ?>">
      </div>
      <div class="field">
        <label>Trang thai</label>
        <?php $st = (string)($post['trang_thai'] ?? 'draft'); ?>
        <select name="trang_thai">
          <option value="draft" <?= $st === 'draft' ? 'selected' : '' ?>>Draft</option>
          <option value="published" <?= $st === 'published' ? 'selected' : '' ?>>Published</option>
        </select>
      </div>
      <div class="field full">
        <label>Tom tat</label>
        <textarea name="tom_tat"><?= htmlspecialchars($post['tom_tat'] ?? '') ?></textarea>
      </div>
      <div class="field full">
        <label>Noi dung</label>
        <textarea name="noi_dung"><?= htmlspecialchars($post['noi_dung'] ?? '') ?></textarea>
      </div>
      <div class="field full">
        <label>Anh dai dien</label>
        <input type="file" name="anh_dai_dien" accept="image/*">
        <div class="thumb">
          <img src="<?= $img !== '' ? ('public/img/' . htmlspecialchars($img)) : 'public/img/noimage.svg' ?>" alt="">
          <span><?= $img !== '' ? htmlspecialchars($img) : 'Chua co anh' ?></span>
        </div>
      </div>
    </div>
    <div class="actions">
      <button class="btn btn-primary" type="submit">Cap nhat</button>
      <a class="btn btn-light" href="?ctrl=admin&act=posts">Huy</a>
    </div>
  </form>
</div>

