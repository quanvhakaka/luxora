<style>
.form-page{max-width:980px}.form-head{display:flex;justify-content:space-between;align-items:flex-end;gap:16px;flex-wrap:wrap;margin-bottom:16px}.form-head h1{margin:0;font-size:30px}.card{background:#fff;border:1px solid #eadfce;border-radius:22px;padding:22px;box-shadow:0 16px 36px rgba(24,20,14,.06)}.grid{display:grid;grid-template-columns:1fr 1fr;gap:16px}.field.full{grid-column:1/-1}.field label{display:block;font-weight:800;margin-bottom:8px}.field input,.field select,.field textarea{width:100%;padding:12px 14px;border:1px solid #ddd;border-radius:14px}.field textarea{min-height:110px;resize:vertical}.actions{display:flex;gap:10px;flex-wrap:wrap;margin-top:16px}.btn{padding:12px 16px;border-radius:14px;border:none;text-decoration:none;font-weight:800;cursor:pointer}.btn-primary{background:#111;color:#fff}.btn-light{background:#f3eee7;color:#111}.hint{color:#6b7280;font-size:13px;line-height:1.7;margin-top:8px}
</style>

<div class="form-page">
  <div class="form-head">
    <div>
      <h1>Them qua tang</h1>
      <div class="hint">Dung cho cac chuong trinh tang kem hoac qua khuyen mai.</div>
    </div>
    <a class="btn btn-light" href="?ctrl=admin&act=gifts">Quay lai</a>
  </div>

  <form class="card" method="post" enctype="multipart/form-data" action="?ctrl=admin&act=SubmitAddGift">
    <div class="grid">
      <div class="field full">
        <label>Ten qua tang</label>
        <input name="ten_qua_tang" required>
      </div>
      <div class="field">
        <label>Gia tri (VND)</label>
        <input name="gia_tri" type="number" step="1" min="0" value="0">
      </div>
      <div class="field">
        <label>So luong</label>
        <input name="so_luong" type="number" step="1" min="0" value="0">
      </div>
      <div class="field">
        <label>Trang thai</label>
        <select name="trang_thai">
          <option value="dang_ap_dung">Dang ap dung</option>
          <option value="tam_dung">Tam dung</option>
        </select>
      </div>
      <div class="field">
        <label>Hinh anh</label>
        <input type="file" name="hinh_anh" accept="image/*">
      </div>
      <div class="field full">
        <label>Mo ta</label>
        <textarea name="mo_ta" placeholder="Mo ta ngan ve qua tang..."></textarea>
      </div>
    </div>
    <div class="actions">
      <button class="btn btn-primary" type="submit">Luu</button>
      <a class="btn btn-light" href="?ctrl=admin&act=gifts">Huy</a>
    </div>
  </form>
</div>

