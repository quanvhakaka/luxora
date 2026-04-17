<style>
.form-page{max-width:1100px}.form-head{display:flex;justify-content:space-between;align-items:flex-end;gap:16px;flex-wrap:wrap;margin-bottom:16px}.form-head h1{margin:0;font-size:30px}.card{background:#fff;border:1px solid #eadfce;border-radius:22px;padding:22px;box-shadow:0 16px 36px rgba(24,20,14,.06)}.grid{display:grid;grid-template-columns:1fr 1fr;gap:16px}.field.full{grid-column:1/-1}.field label{display:block;font-weight:800;margin-bottom:8px}.field input,.field select,.field textarea{width:100%;padding:12px 14px;border:1px solid #ddd;border-radius:14px}.field textarea{min-height:160px;resize:vertical}.actions{display:flex;gap:10px;flex-wrap:wrap;margin-top:16px}.btn{padding:12px 16px;border-radius:14px;border:none;text-decoration:none;font-weight:800;cursor:pointer}.btn-primary{background:#111;color:#fff}.btn-light{background:#f3eee7;color:#111}.hint{color:#6b7280;font-size:13px;line-height:1.7;margin-top:8px}
</style>

<div class="form-page">
  <div class="form-head">
    <div>
      <h1>Them bai viet</h1>
      <div class="hint">Neu bo trong slug, he thong tu tao theo tieu de.</div>
    </div>
    <a class="btn btn-light" href="?ctrl=admin&act=posts">Quay lai</a>
  </div>

  <form class="card" method="post" enctype="multipart/form-data" action="?ctrl=admin&act=SubmitAddPost">
    <div class="grid">
      <div class="field full">
        <label>Tieu de</label>
        <input name="tieu_de" required>
      </div>
      <div class="field">
        <label>Slug</label>
        <input name="slug" placeholder="VD: top-thuong-hieu-swiss-made">
      </div>
      <div class="field">
        <label>Trang thai</label>
        <select name="trang_thai">
          <option value="draft">Draft</option>
          <option value="published">Published</option>
        </select>
      </div>
      <div class="field full">
        <label>Tom tat</label>
        <textarea name="tom_tat" placeholder="Tom tat ngan..."></textarea>
      </div>
      <div class="field full">
        <label>Noi dung</label>
        <textarea name="noi_dung" placeholder="Noi dung bai viet..."></textarea>
      </div>
      <div class="field full">
        <label>Anh dai dien</label>
        <input type="file" name="anh_dai_dien" accept="image/*">
      </div>
    </div>
    <div class="actions">
      <button class="btn btn-primary" type="submit">Luu</button>
      <a class="btn btn-light" href="?ctrl=admin&act=posts">Huy</a>
    </div>
  </form>
</div>

