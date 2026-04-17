<style>
.admin-page{display:grid;gap:20px}.page-header{display:flex;justify-content:space-between;align-items:flex-start;gap:16px;flex-wrap:wrap}.page-title h1{font-size:32px;margin:0 0 8px}.page-title p{margin:0;color:#6c675c}.add-btn{display:inline-flex;align-items:center;gap:8px;padding:12px 18px;border-radius:999px;background:#141414;color:#fff;text-decoration:none;font-weight:700}.data-card{background:#fff;border:1px solid #eadfce;border-radius:22px;overflow:hidden;box-shadow:0 16px 36px rgba(24,20,14,.06)}.data-table{width:100%;border-collapse:collapse}.data-table th,.data-table td{padding:16px 18px;text-align:left;border-bottom:1px solid #f0e8db;vertical-align:middle}.data-table th{font-size:12px;text-transform:uppercase;letter-spacing:1px;color:#776f62;background:#faf7f2}.post-cell{display:flex;align-items:center;gap:14px}.post-image{width:64px;height:48px;border-radius:14px;object-fit:cover;background:#f3efe8;border:1px solid #e7ddcf}.badge{display:inline-flex;padding:7px 12px;border-radius:999px;font-size:12px;font-weight:800}.badge.pub{background:#e8f4ea;color:#1f7a3e}.badge.draft{background:#fff1cc;color:#946200}.actions{display:flex;gap:8px}.action-btn{width:36px;height:36px;border-radius:50%;display:inline-flex;align-items:center;justify-content:center;text-decoration:none;background:#f7f1e7;color:#141414}.action-btn:hover{background:#eadcbd}.empty-row{text-align:center;color:#7a7367;padding:28px}.mono{font-family:Consolas,monospace;font-size:12px;color:#6b7280}
</style>

<div class="admin-page">
  <div class="page-header">
    <div class="page-title">
      <h1>Bai viet</h1>
      <p>Quan ly bai viet/tin tuc (them, sua, xem chi tiet).</p>
    </div>
    <a href="?ctrl=admin&act=addPost" class="add-btn">+ Them bai viet</a>
  </div>

  <div class="data-card">
    <table class="data-table">
      <thead>
        <tr>
          <th>Bai viet</th>
          <th>Slug</th>
          <th>Trang thai</th>
          <th>Ngay tao</th>
          <th>Thao tac</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($posts)): ?>
          <tr><td colspan="5" class="empty-row">Chua co bai viet nao.</td></tr>
        <?php else: ?>
          <?php foreach ($posts as $p): ?>
            <?php
              $img = trim((string)($p['anh_dai_dien'] ?? ''));
              $st = (string)($p['trang_thai'] ?? 'draft');
            ?>
            <tr>
              <td>
                <div class="post-cell">
                  <img class="post-image" src="<?= $img !== '' ? ('public/img/' . htmlspecialchars($img)) : 'public/img/noimage.svg' ?>" alt="">
                  <div>
                    <strong><?= htmlspecialchars($p['tieu_de'] ?? '') ?></strong>
                    <div class="mono">ID: <?= (int)($p['id'] ?? 0) ?></div>
                  </div>
                </div>
              </td>
              <td class="mono"><?= htmlspecialchars($p['slug'] ?? '') ?></td>
              <td><span class="badge <?= $st === 'published' ? 'pub' : 'draft' ?>"><?= $st === 'published' ? 'Published' : 'Draft' ?></span></td>
              <td><?= !empty($p['created_at']) ? date('d/m/Y', strtotime($p['created_at'])) : '' ?></td>
              <td>
                <div class="actions">
                  <a href="?ctrl=admin&act=postDetail&id=<?= (int)($p['id'] ?? 0) ?>" class="action-btn" title="Chi tiet"><i class="fa-solid fa-eye"></i></a>
                  <a href="?ctrl=admin&act=updatePost&id=<?= (int)($p['id'] ?? 0) ?>" class="action-btn" title="Sua"><i class="fa-solid fa-pen"></i></a>
                  <a href="?ctrl=admin&act=deletePost&id=<?= (int)($p['id'] ?? 0) ?>" class="action-btn" title="Xoa" onclick="return confirm('Ban co chac chan muon xoa bai viet nay?')"><i class="fa-solid fa-trash"></i></a>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

