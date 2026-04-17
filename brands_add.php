<style>
.form-page{max-width:980px}.form-head{display:flex;justify-content:space-between;align-items:flex-end;gap:16px;flex-wrap:wrap;margin-bottom:16px}.form-head h1{margin:0;font-size:30px}.card{background:#fff;border:1px solid #eadfce;border-radius:22px;padding:22px;box-shadow:0 16px 36px rgba(24,20,14,.06)}.grid{display:grid;grid-template-columns:1fr 1fr;gap:16px}.field label{display:block;font-weight:800;margin-bottom:8px}.field input,.field select{width:100%;padding:12px 14px;border:1px solid #ddd;border-radius:14px}.actions{display:flex;gap:10px;flex-wrap:wrap;margin-top:16px}.btn{padding:12px 16px;border-radius:14px;border:none;text-decoration:none;font-weight:800;cursor:pointer}.btn-primary{background:#111;color:#fff}.btn-light{background:#f3eee7;color:#111}.hint{color:#6b7280;font-size:13px;line-height:1.7;margin-top:8px}
</style>

<div class="form-page">
  <div class="form-head">
    <div>
      <h1>Them thuong hieu</h1>
      <div class="hint">Neu bo trong slug, he thong se tu tao theo ten.</div>
    </div>
    <a class="btn btn-light" href="?ctrl=admin&act=brands">Quay lai</a>
  </div>

  <form class="card" method="post" action="?ctrl=admin&act=SubmitAddBrand">
    <div class="grid">
      <div class="field">
        <label>Ten</label>
        <input name="ten" required placeholder="VD: Casio">
      </div>
      <div class="field">
        <label>Slug</label>
        <input name="slug" placeholder="VD: casio">
      </div>
      <div class="field">
        <label>Phan loai</label>
        <select name="phan_loai">
          <option value="all">All</option>
          <option value="watch">Watch</option>
          <option value="jewelry">Jewelry</option>
          <option value="accessory">Accessory</option>
        </select>
      </div>
      <div class="field">
        <label>Quoc gia</label>
        <input name="quoc_gia" placeholder="VD: Nhat Ban">
      </div>
      <div class="field">
        <label>Trang thai</label>
        <select name="is_active">
          <option value="1">Active</option>
          <option value="0">Off</option>
        </select>
      </div>
    </div>
    <div class="actions">
      <button class="btn btn-primary" type="submit">Luu</button>
      <a class="btn btn-light" href="?ctrl=admin&act=brands">Huy</a>
    </div>
  </form>
</div>

