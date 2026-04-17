<style>
    .product-form-page { display:grid; gap:24px; max-width:1100px; }
    .page-head { display:flex; justify-content:space-between; gap:16px; align-items:end; flex-wrap:wrap; }
    .page-head h1 { margin:0 0 8px; font-size:32px; color:#1f2937; }
    .page-head p { margin:0; color:#6b7280; }
    .page-link, .submit-btn, .add-inline, .remove-inline { display:inline-flex; align-items:center; justify-content:center; gap:8px; border-radius:16px; font-weight:700; text-decoration:none; border:1px solid transparent; }
    .page-link { background:#fff; color:#374151; border-color:#d8dee8; padding:12px 18px; }
    .submit-btn { background:linear-gradient(135deg,#1f2937,#b89663); color:#fff; padding:12px 18px; cursor:pointer; box-shadow:0 18px 36px rgba(31,41,55,.16); }
    .add-inline { background:#1f2937; color:#fff; padding:10px 14px; cursor:pointer; }
    .remove-inline { background:rgba(220,38,38,.08); color:#dc2626; width:42px; height:42px; cursor:pointer; }
    .form-card { background:linear-gradient(180deg,#ffffff,#fcfaf7); border:1px solid rgba(191,167,120,.2); border-radius:30px; box-shadow:0 24px 48px rgba(15,23,42,.08); padding:30px; display:grid; gap:24px; }
    .field-grid { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:18px; }
    .field.full { grid-column:1 / -1; }
    .field label { display:block; margin-bottom:8px; font-size:13px; font-weight:700; letter-spacing:.08em; text-transform:uppercase; color:#8a6a3b; }
    .field input, .field textarea, .field select { width:100%; padding:14px 16px; border-radius:16px; border:1px solid #d8dee8; background:#fff; font:inherit; color:#1f2937; }
    .field textarea { min-height:120px; resize:vertical; }
    .field input:focus, .field textarea:focus, .field select:focus { outline:none; border-color:#b89663; box-shadow:0 0 0 4px rgba(184,150,99,.14); }
    .section { display:grid; gap:16px; }
    .section-head { display:flex; justify-content:space-between; gap:16px; align-items:center; flex-wrap:wrap; }
    .section-head h2 { margin:0; font-size:22px; color:#1f2937; }
    .section-head p { margin:0; color:#6b7280; }
    .stack { display:grid; gap:14px; }
    .row-card { display:grid; grid-template-columns:repeat(4,minmax(0,1fr)) auto; gap:12px; padding:16px; border-radius:22px; background:#fff; border:1px solid #ebe4d8; }
    .color-row { grid-template-columns:1.2fr 120px 1fr auto; }
    .actions { display:flex; justify-content:flex-end; gap:12px; flex-wrap:wrap; }
    @media (max-width: 900px) { .field-grid, .row-card, .color-row { grid-template-columns:1fr; } }
</style>
<script>
    let variantIndex = 1;
    let colorIndex = 1;
    function addVariantRow() {
        const container = document.getElementById('variants-container');
        const html = `
            <div class="row-card">
                <input type="text" name="variants[${variantIndex}][kich_co]" placeholder="Size / phien ban" required>
                <input type="number" name="variants[${variantIndex}][gia]" placeholder="Gia" min="0" required>
                <input type="number" name="variants[${variantIndex}][gia_giam]" placeholder="Gia giam" min="0">
                <input type="number" name="variants[${variantIndex}][so_luong_ton]" placeholder="Ton kho" min="0" value="0">
                <button type="button" class="remove-inline" onclick="this.parentElement.remove()">&times;</button>
            </div>`;
        container.insertAdjacentHTML('beforeend', html);
        variantIndex++;
    }
    function addColorRow() {
        const container = document.getElementById('colors-container');
        const html = `
            <div class="row-card color-row">
                <input type="text" name="colors[${colorIndex}][ten_mau]" placeholder="Ten mau" required>
                <input type="color" name="colors[${colorIndex}][ma_mau]" value="#000000">
                <input type="file" name="colors[${colorIndex}][hinh_anh_mau]" accept="image/*">
                <button type="button" class="remove-inline" onclick="this.parentElement.remove()">&times;</button>
            </div>`;
        container.insertAdjacentHTML('beforeend', html);
        colorIndex++;
    }
</script>
<div class="product-form-page">
    <div class="page-head">
        <div>
            <h1>Them san pham moi</h1>
            <p>Tao nhanh san pham moi cho bo suu tap dong ho va trang suc LUXORA.</p>
        </div>
        <a href="?ctrl=admin&act=products" class="page-link"><i class="fa-solid fa-arrow-left"></i> Quay lai danh sach</a>
    </div>
    <form action="?ctrl=admin&act=SubmitAddProduct" method="post" enctype="multipart/form-data" class="form-card">
        <div class="field-grid">
            <div class="field full"><label for="ten_san_pham">Ten san pham</label><input type="text" id="ten_san_pham" name="ten_san_pham" placeholder="Vi du: Seiko Presage Classic" required></div>
            <div class="field"><label for="danh_muc_id">Danh muc</label><select id="danh_muc_id" name="danh_muc_id" required><?php foreach ($categories as $c): ?><option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['ten_danh_muc']) ?></option><?php endforeach; ?></select></div>
            <div class="field"><label for="trang_thai">Trang thai</label><select id="trang_thai" name="trang_thai"><option value="Con hang">Con hang</option><option value="Het hang">Het hang</option></select></div>
            <div class="field full"><label for="mo_ta">Mo ta</label><textarea id="mo_ta" name="mo_ta" placeholder="Mo ta chat lieu, phong cach va diem noi bat cua san pham"></textarea></div>
            <div class="field full"><label for="hinh_anh">Anh dai dien</label><input type="file" id="hinh_anh" name="hinh_anh" accept="image/*"></div>
        </div>
        <section class="section">
            <div class="section-head">
                <div><h2>Bien the</h2><p>Moi bien the co size, gia, gia giam va ton kho rieng.</p></div>
                <button type="button" class="add-inline" onclick="addVariantRow()"><i class="fa-solid fa-plus"></i> Them bien the</button>
            </div>
            <div id="variants-container" class="stack">
                <div class="row-card">
                    <input type="text" name="variants[0][kich_co]" placeholder="Size / phien ban" required>
                    <input type="number" name="variants[0][gia]" placeholder="Gia" min="0" required>
                    <input type="number" name="variants[0][gia_giam]" placeholder="Gia giam" min="0">
                    <input type="number" name="variants[0][so_luong_ton]" placeholder="Ton kho" min="0" value="0">
                    <button type="button" class="remove-inline" onclick="this.parentElement.remove()">&times;</button>
                </div>
            </div>
        </section>
        <section class="section">
            <div class="section-head">
                <div><h2>Mau sac</h2><p>Them cac lua chon mau va anh minh hoa cho tung mau.</p></div>
                <button type="button" class="add-inline" onclick="addColorRow()"><i class="fa-solid fa-plus"></i> Them mau</button>
            </div>
            <div id="colors-container" class="stack">
                <div class="row-card color-row">
                    <input type="text" name="colors[0][ten_mau]" placeholder="Ten mau" required>
                    <input type="color" name="colors[0][ma_mau]" value="#000000">
                    <input type="file" name="colors[0][hinh_anh_mau]" accept="image/*">
                    <button type="button" class="remove-inline" onclick="this.parentElement.remove()">&times;</button>
                </div>
            </div>
        </section>
        <div class="actions">
            <a href="?ctrl=admin&act=products" class="page-link">Huy</a>
            <button type="submit" class="submit-btn"><i class="fa-solid fa-floppy-disk"></i> Luu san pham</button>
        </div>
    </form>
</div>
