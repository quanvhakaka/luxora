<style>
.admin-page{display:grid;gap:20px}.page-header{display:flex;justify-content:space-between;align-items:flex-start;gap:16px;flex-wrap:wrap}.page-title h1{font-size:32px;margin:0 0 8px}.page-title p{margin:0;color:#6c675c}.add-btn{display:inline-flex;align-items:center;gap:8px;padding:12px 18px;border-radius:999px;background:#141414;color:#fff;text-decoration:none;font-weight:700}.data-card{background:#fff;border:1px solid #eadfce;border-radius:22px;overflow:hidden;box-shadow:0 16px 36px rgba(24,20,14,.06)}.data-table{width:100%;border-collapse:collapse}.data-table th,.data-table td{padding:16px 18px;text-align:left;border-bottom:1px solid #f0e8db;vertical-align:middle}.data-table th{font-size:12px;text-transform:uppercase;letter-spacing:1px;color:#776f62;background:#faf7f2}.badge{display:inline-flex;padding:7px 12px;border-radius:999px;font-size:12px;font-weight:800}.badge.on{background:#e8f4ea;color:#1f7a3e}.badge.off{background:#fdeceb;color:#b33d2e}.actions{display:flex;gap:8px}.action-btn{width:36px;height:36px;border-radius:50%;display:inline-flex;align-items:center;justify-content:center;text-decoration:none;background:#f7f1e7;color:#141414}.action-btn:hover{background:#eadcbd}.empty-row{text-align:center;color:#7a7367;padding:28px}
</style>

<div class="admin-page">
  <div class="page-header">
    <div class="page-title">
      <h1>Thuong hieu</h1>
      <p>Quan ly danh sach thuong hieu (dung cho filter va menu thuong hieu).</p>
    </div>
    <a href="?ctrl=admin&act=addBrand" class="add-btn">+ Them thuong hieu</a>
  </div>

  <div class="data-card">
    <table class="data-table">
      <thead>
        <tr>
          <th>Ten</th>
          <th>Slug</th>
          <th>Phan loai</th>
          <th>Quoc gia</th>
          <th>Trang thai</th>
          <th>Thao tac</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($brands)): ?>
          <tr><td colspan="6" class="empty-row">Chua co thuong hieu nao.</td></tr>
        <?php else: ?>
          <?php foreach ($brands as $b): ?>
            <tr>
              <td><strong><?= htmlspecialchars($b['ten'] ?? '') ?></strong></td>
              <td><?= htmlspecialchars($b['slug'] ?? '') ?></td>
              <td><?= htmlspecialchars($b['phan_loai'] ?? 'all') ?></td>
              <td><?= htmlspecialchars($b['quoc_gia'] ?? '') ?></td>
              <td>
                <?php $on = (int)($b['is_active'] ?? 1) === 1; ?>
                <span class="badge <?= $on ? 'on' : 'off' ?>"><?= $on ? 'Active' : 'Off' ?></span>
              </td>
              <td>
                <div class="actions">
                  <a href="?ctrl=admin&act=updateBrand&id=<?= (int)($b['id'] ?? 0) ?>" class="action-btn" title="Sua"><i class="fa-solid fa-pen"></i></a>
                  <a href="?ctrl=admin&act=deleteBrand&id=<?= (int)($b['id'] ?? 0) ?>" class="action-btn" title="Xoa" onclick="return confirm('Ban co chac chan muon xoa thuong hieu nay?')"><i class="fa-solid fa-trash"></i></a>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

