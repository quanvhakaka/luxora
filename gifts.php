<style>
.admin-page{display:grid;gap:20px}.page-header{display:flex;justify-content:space-between;align-items:flex-start;gap:16px;flex-wrap:wrap}.page-title h1{font-size:32px;margin:0 0 8px}.page-title p{margin:0;color:#6c675c}.add-btn{display:inline-flex;align-items:center;gap:8px;padding:12px 18px;border-radius:999px;background:#141414;color:#fff;text-decoration:none;font-weight:700}.data-card{background:#fff;border:1px solid #eadfce;border-radius:22px;overflow:hidden;box-shadow:0 16px 36px rgba(24,20,14,.06)}.data-table{width:100%;border-collapse:collapse}.data-table th,.data-table td{padding:16px 18px;text-align:left;border-bottom:1px solid #f0e8db;vertical-align:middle}.data-table th{font-size:12px;text-transform:uppercase;letter-spacing:1px;color:#776f62;background:#faf7f2}.gift-cell{display:flex;align-items:center;gap:14px}.gift-image{width:58px;height:58px;border-radius:14px;object-fit:cover;background:#f3efe8;border:1px solid #e7ddcf}.badge{display:inline-flex;padding:7px 12px;border-radius:999px;font-size:12px;font-weight:800}.badge.on{background:#e8f4ea;color:#1f7a3e}.badge.off{background:#fdeceb;color:#b33d2e}.actions{display:flex;gap:8px}.action-btn{width:36px;height:36px;border-radius:50%;display:inline-flex;align-items:center;justify-content:center;text-decoration:none;background:#f7f1e7;color:#141414}.action-btn:hover{background:#eadcbd}.empty-row{text-align:center;color:#7a7367;padding:28px}
</style>

<div class="admin-page">
  <div class="page-header">
    <div class="page-title">
      <h1>Qua tang</h1>
      <p>Quan ly qua tang/chuong trinh tang kem cho don hang.</p>
    </div>
    <a href="?ctrl=admin&act=addGift" class="add-btn">+ Them qua tang</a>
  </div>

  <div class="data-card">
    <table class="data-table">
      <thead>
        <tr>
          <th>Qua tang</th>
          <th>Gia tri</th>
          <th>So luong</th>
          <th>Trang thai</th>
          <th>Ngay tao</th>
          <th>Thao tac</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($gifts)): ?>
          <tr><td colspan="6" class="empty-row">Chua co qua tang nao.</td></tr>
        <?php else: ?>
          <?php foreach ($gifts as $g): ?>
            <?php $img = trim((string)($g['hinh_anh'] ?? '')); ?>
            <tr>
              <td>
                <div class="gift-cell">
                  <img class="gift-image" src="<?= $img !== '' ? ('public/img/' . htmlspecialchars($img)) : 'public/img/noimage.svg' ?>" alt="">
                  <div>
                    <strong><?= htmlspecialchars($g['ten_qua_tang'] ?? '') ?></strong>
                    <div style="color:#857d71;font-size:12px;">ID: <?= (int)($g['id'] ?? 0) ?></div>
                  </div>
                </div>
              </td>
              <td><strong><?= number_format((float)($g['gia_tri'] ?? 0), 0, ',', '.') ?> đ</strong></td>
              <td><?= (int)($g['so_luong'] ?? 0) ?></td>
              <td>
                <?php $on = ($g['trang_thai'] ?? 'dang_ap_dung') === 'dang_ap_dung'; ?>
                <span class="badge <?= $on ? 'on' : 'off' ?>"><?= $on ? 'Dang ap dung' : 'Tam dung' ?></span>
              </td>
              <td><?= !empty($g['created_at']) ? date('d/m/Y', strtotime($g['created_at'])) : '' ?></td>
              <td>
                <div class="actions">
                  <a href="?ctrl=admin&act=updateGift&id=<?= (int)($g['id'] ?? 0) ?>" class="action-btn" title="Sua"><i class="fa-solid fa-pen"></i></a>
                  <a href="?ctrl=admin&act=deleteGift&id=<?= (int)($g['id'] ?? 0) ?>" class="action-btn" title="Xoa" onclick="return confirm('Ban co chac chan muon xoa qua tang nay?')"><i class="fa-solid fa-trash"></i></a>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

