<style>
.form-page{max-width:980px}.form-head{display:flex;justify-content:space-between;align-items:flex-end;gap:16px;flex-wrap:wrap;margin-bottom:16px}.form-head h1{margin:0;font-size:30px}.card{background:#fff;border:1px solid #eadfce;border-radius:22px;padding:22px;box-shadow:0 16px 36px rgba(24,20,14,.06)}.grid{display:grid;grid-template-columns:1fr 1fr;gap:16px}.field label{display:block;font-weight:800;margin-bottom:8px}.field input,.field select{width:100%;padding:12px 14px;border:1px solid #ddd;border-radius:14px}.actions{display:flex;gap:10px;flex-wrap:wrap;margin-top:16px}.btn{padding:12px 16px;border-radius:14px;border:none;text-decoration:none;font-weight:800;cursor:pointer}.btn-primary{background:#111;color:#fff}.btn-light{background:#f3eee7;color:#111}.hint{color:#6b7280;font-size:13px;line-height:1.7;margin-top:8px}
</style>

<div class="form-page">
  <div class="form-head">
    <div>
      <h1>Sua thuong hieu</h1>
      <div class="hint">ID: <?= (int)($brand['id'] ?? 0) ?></div>
    </div>
    <a class="btn btn-light" href="?ctrl=admin&act=brands">Quay lai</a>
  </div>

  <form class="card" method="post" action="?ctrl=admin&act=SubmitUpdateBrand">
    <input type="hidden" name="id" value="<?= (int)($brand['id'] ?? 0) ?>">
    <div class="grid">
      <div class="field">
        <label>Ten</label>
        <input name="ten" required value="<?= htmlspecialchars($brand['ten'] ?? '') ?>">
      </div>
      <div class="field">
        <label>Slug</label>
        <input name="slug" value="<?= htmlspecialchars($brand['slug'] ?? '') ?>">
      </div>
      <div class="field">
        <label>Phan loai</label>
        <?php $t = $brand['phan_loai'] ?? 'all'; ?>
        <select name="phan_loai">
          <option value="all" <?= $t === 'all' ? 'selected' : '' ?>>All</option>
          <option value="watch" <?= $t === 'watch' ? 'selected' : '' ?>>Watch</option>
          <option value="jewelry" <?= $t === 'jewelry' ? 'selected' : '' ?>>Jewelry</option>
          <option value="accessory" <?= $t === 'accessory' ? 'selected' : '' ?>>Accessory</option>
        </select>
      </div>
      <div class="field">
        <label>Quoc gia</label>
        <input name="quoc_gia" value="<?= htmlspecialchars($brand['quoc_gia'] ?? '') ?>">
      </div>
      <div class="field">
        <label>Trang thai</label>
        <?php $on = (int)($brand['is_active'] ?? 1); ?>
        <select name="is_active">
          <option value="1" <?= $on === 1 ? 'selected' : '' ?>>Active</option>
          <option value="0" <?= $on === 0 ? 'selected' : '' ?>>Off</option>
        </select>
      </div>
    </div>
    <div class="actions">
      <button class="btn btn-primary" type="submit">Cap nhat</button>
      <a class="btn btn-light" href="?ctrl=admin&act=brands">Huy</a>
    </div>
  </form>
</div>

