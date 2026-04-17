<style>
.detail{display:grid;gap:18px;max-width:1100px}.head{display:flex;justify-content:space-between;align-items:flex-end;gap:12px;flex-wrap:wrap}.head h1{margin:0;font-size:30px}.meta{color:#6b7280;font-size:13px}.card{background:#fff;border:1px solid #eadfce;border-radius:22px;padding:22px;box-shadow:0 16px 36px rgba(24,20,14,.06)}.cover{width:100%;max-height:360px;object-fit:cover;border-radius:18px;border:1px solid #efe6d9;background:#f7f1e7}.row{display:flex;gap:10px;flex-wrap:wrap;align-items:center;margin-top:12px}.pill{display:inline-flex;padding:8px 12px;border-radius:999px;background:#f7f1e7;color:#6a583a;font-weight:800;font-size:12px}.btns{display:flex;gap:10px;flex-wrap:wrap}.btn{padding:12px 16px;border-radius:14px;border:none;text-decoration:none;font-weight:800;cursor:pointer}.btn-primary{background:#111;color:#fff}.btn-light{background:#f3eee7;color:#111}.content{white-space:pre-wrap;line-height:1.85;color:#1f2937}
</style>

<?php
$img = trim((string)($post['anh_dai_dien'] ?? ''));
$st = (string)($post['trang_thai'] ?? 'draft');
?>

<div class="detail">
  <div class="head">
    <div>
      <h1><?= htmlspecialchars($post['tieu_de'] ?? '') ?></h1>
      <div class="meta">Slug: <?= htmlspecialchars($post['slug'] ?? '') ?> · ID: <?= (int)($post['id'] ?? 0) ?></div>
    </div>
    <div class="btns">
      <a class="btn btn-light" href="?ctrl=admin&act=posts">Quay lai</a>
      <a class="btn btn-primary" href="?ctrl=admin&act=updatePost&id=<?= (int)($post['id'] ?? 0) ?>">Sua bai viet</a>
    </div>
  </div>

  <div class="card">
    <img class="cover" src="<?= $img !== '' ? ('public/img/' . htmlspecialchars($img)) : 'public/img/noimage.svg' ?>" alt="">
    <div class="row">
      <span class="pill"><?= $st === 'published' ? 'Published' : 'Draft' ?></span>
      <span class="pill">Tao: <?= !empty($post['created_at']) ? date('d/m/Y H:i', strtotime($post['created_at'])) : '' ?></span>
      <span class="pill">Cap nhat: <?= !empty($post['updated_at']) ? date('d/m/Y H:i', strtotime($post['updated_at'])) : 'Chua co' ?></span>
    </div>
  </div>

  <div class="card">
    <h2 style="margin:0 0 10px;">Tom tat</h2>
    <div class="content"><?= htmlspecialchars($post['tom_tat'] ?? '') ?></div>
  </div>

  <div class="card">
    <h2 style="margin:0 0 10px;">Noi dung</h2>
    <div class="content"><?= htmlspecialchars($post['noi_dung'] ?? '') ?></div>
  </div>
</div>

