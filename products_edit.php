<style>
    .modal {
        background: white;
        border-radius: 16px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
        width: 100%;
        max-width: 900px;
        max-height: 90vh;
        overflow-y: auto;
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        z-index: 1000;
    }

    .modal::-webkit-scrollbar {
        width: 8px;
    }

    .modal::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 10px;
    }

    .modal::-webkit-scrollbar-thumb {
        background: #888;
        border-radius: 10px;
    }

    .modal::-webkit-scrollbar-thumb:hover {
        background: #555;
    }


    .modal-header {
        padding: 24px 30px;
        border-bottom: 1px solid #e5e7eb;
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }

    .modal-header h2 {
        font-size: 22px;
        font-weight: 700;
        color: white;
        margin: 0;
    }

    .close-btn {
        background: rgba(255, 255, 255, 0.2);
        border: none;
        font-size: 24px;
        color: white;
        cursor: pointer;
        padding: 0;
        width: 36px;
        height: 36px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        transition: all 0.2s;
    }

    .close-btn:hover {
        background-color: rgba(255, 255, 255, 0.3);
        transform: rotate(90deg);
    }

    .modal-body {
        padding: 30px;
        background: #fafbfc;
    }

    .form-group {
        margin-bottom: 24px;
    }

    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }

    label {
        display: block;
        margin-bottom: 10px;
        font-size: 14px;
        font-weight: 600;
        color: #374151;
        letter-spacing: 0.3px;
    }

    input[type="text"],
    input[type="number"],
    select,
    textarea {
        width: 100%;
        padding: 12px 16px;
        border: 2px solid #e5e7eb;
        border-radius: 10px;
        font-size: 14px;
        color: #1f2937;
        transition: all 0.3s;
        background-color: white;
        font-family: inherit;
    }

    textarea {
        min-height: 100px;
        resize: vertical;
    }

    input[type="text"]:focus,
    input[type="number"]:focus,
    select:focus,
    textarea:focus {
        outline: none;
        border-color: #667eea;
        box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
        transform: translateY(-1px);
    }

    input::placeholder {
        color: #9ca3af;
    }

    select {
        cursor: pointer;
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg width='12' height='8' viewBox='0 0 12 8' fill='none' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M1 1.5L6 6.5L11 1.5' stroke='%23666' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 12px center;
        padding-right: 36px;
    }

    .image-upload-group {
        position: relative;
    }

    .image-upload-group img {
        border-radius: 10px;
        border: 2px solid #e5e7eb;
        margin-bottom: 12px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }

    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 16px;
        padding-bottom: 12px;
        border-bottom: 2px solid #e5e7eb;
    }

    .section-header label {
        font-size: 16px;
        color: #1f2937;
    }

    input[type="file"] {
        padding: 10px;
        border: 2px dashed #d1d5db;
        border-radius: 10px;
        background: #f9fafb;
        cursor: pointer;
        transition: all 0.3s;
        font-size: 13px;
    }

    input[type="file"]:hover {
        border-color: #667eea;
        background: #f0f4ff;
    }

    input[type="file"]:focus {
        outline: none;
        border-color: #667eea;
        box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
    }

    .image-upload-wrapper {
        display: flex;
        gap: 8px;
    }

    .image-upload-wrapper input {
        flex: 1;
    }

    .upload-icon-btn {
        width: 44px;
        height: 44px;
        border: 1px solid #d1d5db;
        border-radius: 6px;
        background-color: #f9fafb;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s;
    }

    .upload-icon-btn:hover {
        background-color: #f3f4f6;
        border-color: #9ca3af;
    }

    .upload-icon-btn svg {
        width: 20px;
        height: 20px;
        color: #6b7280;
    }

    .modal-footer {
        padding: 20px 30px;
        border-top: 1px solid #e5e7eb;
        display: flex;
        justify-content: flex-end;
        gap: 12px;
        background: white;
        position: sticky;
        bottom: 0;
        box-shadow: 0 -2px 10px rgba(0, 0, 0, 0.05);
    }

    .btn {
        padding: 12px 24px;
        border: none;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        letter-spacing: 0.3px;
    }

    .btn-cancel {
        background-color: white;
        color: #6b7280;
        border: 2px solid #e5e7eb;
    }

    .btn-cancel:hover {
        background-color: #f9fafb;
        border-color: #d1d5db;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    .btn-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
    }

    .btn-primary svg {
        width: 18px;
        height: 18px;
    }


    .btn-add-item {
        padding: 8px 16px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border: none;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        box-shadow: 0 2px 8px rgba(102, 126, 234, 0.2);
    }

    .btn-add-item:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
    }

    .variant-row, .color-row {
        margin-bottom: 14px;
        padding: 16px;
        background: white;
        border-radius: 12px;
        border: 2px solid #e5e7eb;
        transition: all 0.3s;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
    }

    .variant-row:hover, .color-row:hover {
        border-color: #667eea;
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.1);
        transform: translateY(-2px);
    }

    .variant-inputs, .color-inputs {
        display: grid;
        grid-template-columns: 1fr 1fr 1fr 1fr auto;
        gap: 12px;
        align-items: center;
    }

    .color-inputs {
        grid-template-columns: 1.5fr 90px 1fr 1.5fr auto;
    }

    .variant-inputs input,
    .color-inputs input {
        margin: 0;
    }

    .btn-remove-item {
        width: 36px;
        height: 36px;
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        color: white;
        border: none;
        border-radius: 10px;
        cursor: pointer;
        font-size: 20px;
        font-weight: bold;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s;
        box-shadow: 0 2px 6px rgba(239, 68, 68, 0.3);
    }

    .btn-remove-item:hover {
        transform: scale(1.1) rotate(90deg);
        box-shadow: 0 4px 12px rgba(239, 68, 68, 0.4);
    }

    .current-image {
        font-size: 12px;
        color: #6b7280;
        padding: 8px 12px;
        background: #f3f4f6;
        border-radius: 8px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    input[type="color"] {
        width: 90px;
        height: 44px;
        padding: 3px;
        border: 2px solid #e5e7eb;
        border-radius: 10px;
        cursor: pointer;
        transition: all 0.3s;
    }

    input[type="color"]:hover {
        border-color: #667eea;
        transform: scale(1.05);
    }

    input[type="color"]::-webkit-color-swatch-wrapper {
        padding: 0;
    }

    input[type="color"]::-webkit-color-swatch {
        border: none;
        border-radius: 6px;
    }

    @media (max-width: 768px) {
        .modal {
            max-width: 95%;
            max-height: 95vh;
        }

        .variant-inputs, .color-inputs {
            grid-template-columns: 1fr;
            gap: 10px;
        }

        .color-inputs {
            grid-template-columns: 1fr;
        }

        .btn-remove-item {
            width: 100%;
            margin-top: 8px;
        }

        .form-row {
            grid-template-columns: 1fr;
        }
    }
</style>
<script>
    let variantIndex = <?= !empty($variants) ? count($variants) : 0 ?>;
    let colorIndex = <?= !empty($colors) ? count($colors) : 0 ?>;

    function addVariant() {
        const container = document.getElementById('variants-container');
        const variantHtml = `
            <div class="variant-row">
                <div class="variant-inputs">
                    <input type="hidden" name="variants[${variantIndex}][id]" value="">
                    <input type="text" name="variants[${variantIndex}][kich_co]" placeholder="Size (VD: S, M, L)" required>
                    <input type="number" name="variants[${variantIndex}][gia]" placeholder="Giá" min="0" required>
                    <input type="number" name="variants[${variantIndex}][gia_giam]" placeholder="Giá giảm (tùy chọn)" min="0">
                    <input type="number" name="variants[${variantIndex}][so_luong_ton]" placeholder="Số lượng tồn" min="0" value="0">
                    <button type="button" class="btn-remove-item" onclick="removeVariant(this)">×</button>
                </div>
            </div>
        `;
        container.insertAdjacentHTML('beforeend', variantHtml);
        variantIndex++;
    }

    function removeVariant(btn) {
        if(confirm('Bạn có chắc chắn muốn xóa biến thể này?')) {
            btn.closest('.variant-row').remove();
        }
    }

    function addColor() {
        const container = document.getElementById('colors-container');
        const colorHtml = `
            <div class="color-row">
                <div class="color-inputs">
                    <input type="hidden" name="colors[${colorIndex}][id]" value="">
                    <input type="text" name="colors[${colorIndex}][ten_mau]" placeholder="Tên màu" required>
                    <input type="color" name="colors[${colorIndex}][ma_mau]" value="#000000">
                    <input type="file" name="colors[${colorIndex}][hinh_anh_mau]" accept="image/*">
                    <span class="current-image"></span>
                    <button type="button" class="btn-remove-item" onclick="removeColor(this)">×</button>
                </div>
            </div>
        `;
        container.insertAdjacentHTML('beforeend', colorHtml);
        colorIndex++;
    }

    function removeColor(btn) {
        if(confirm('Bạn có chắc chắn muốn xóa màu này?')) {
            btn.closest('.color-row').remove();
        }
    }

    // Validate form trước khi submit
    document.getElementById('productForm').addEventListener('submit', function(e) {
        const variants = document.querySelectorAll('.variant-row');
        const colors = document.querySelectorAll('.color-row');
        
        // Kiểm tra ít nhất có 1 biến thể
        if(variants.length === 0) {
            e.preventDefault();
            alert('Vui lòng thêm ít nhất một biến thể (Size & Giá) cho sản phẩm!');
            return false;
        }
        
        // Kiểm tra dữ liệu biến thể hợp lệ
        let hasValidVariant = false;
        variants.forEach(function(variant) {
            const kich_co = variant.querySelector('input[name*="[kich_co]"]').value.trim();
            const gia = variant.querySelector('input[name*="[gia]"]').value;
            if(kich_co && gia && parseFloat(gia) > 0) {
                hasValidVariant = true;
            }
        });
        
        if(!hasValidVariant) {
            e.preventDefault();
            alert('Vui lòng nhập đầy đủ Size và Giá cho ít nhất một biến thể!');
            return false;
        }
    });
</script>
<div class="modal">
    <div class="modal-header">
        <h2><?= isset($product) ? 'Sửa sản phẩm' : 'Thêm sản phẩm mới' ?></h2>
        <button class="close-btn" onclick="closeModal()">×</button>
    </div>

    <div class="modal-body">
        <form action="?ctrl=admin&act=SubmitUpdateProduct" method="post" enctype="multipart/form-data" id="productForm">
            <input type="hidden" name="id" value="<?= isset($product) ? $product['id'] : '' ?>">
            <!-- Tên sản phẩm -->
            <div class="form-group">
                <label for="productName">Tên sản phẩm</label>
                <input type="text" id="productName" name="ten_san_pham"
                    value="<?= isset($product) ? $product['ten_san_pham'] : '' ?>" placeholder="Nhập tên sản phẩm"
                    required>
            </div>

            <!-- Danh mục & Trạng thái -->
            <div class="form-row">
                <div class="form-group">
                    <label for="category">Danh mục</label>
                    <select id="category" name="danh_muc_id" required>
                        <?php foreach ($categories as $c): ?>
                            <option value="<?= $c['id'] ?>"
                                <?= isset($product) && $product['danh_muc_id'] == $c['id'] ? 'selected' : '' ?>>
                                <?= $c['ten_danh_muc'] ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <!-- Giá & Tồn kho -->
            <div class="form-row">
                <div class="form-group">
                    <label for="trang_thai">Tình trạng</label>
                    <select id="trang_thai" name="trang_thai">
                        <option value="Còn hàng"
                            <?= (isset($product) && $product['trang_thai'] === 'Còn hàng') ? 'selected' : '' ?>>Còn hàng
                        </option>
                        <option value="Hết hàng"
                            <?= (isset($product) && $product['trang_thai'] === 'Hết hàng') ? 'selected' : '' ?>>Hết hàng
                        </option>
                    </select>
                </div>
            </div>

            <!-- Mô tả -->
            <div class="form-group">
                <label for="mo_ta">Mô tả</label>
                <textarea id="mo_ta" name="mo_ta"><?= isset($product) ? $product['mo_ta'] : '' ?></textarea>
            </div>

            <!-- Ảnh sản phẩm -->
            <div class="form-group image-upload-group">
                <label>Ảnh hiện tại</label>
                <?php if (isset($product) && $product['hinh_anh']): ?>
                    <img src="../../public/img/<?= $product['hinh_anh'] ?>" width="70">
                <?php endif; ?>
                <input type="file" name="hinh_anh">
            </div>

            <!-- Biến thể (Size) -->
            <div class="form-group">
                <div class="section-header">
                    <label style="margin: 0;">📦 Biến thể (Size & Giá)</label>
                    <button type="button" class="btn-add-item" onclick="addVariant()">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <line x1="12" y1="5" x2="12" y2="19"></line>
                            <line x1="5" y1="12" x2="19" y2="12"></line>
                        </svg>
                        Thêm biến thể
                    </button>
                </div>
                <div id="variants-container">
                    <?php if (!empty($variants) && is_array($variants)): ?>
                        <?php foreach ($variants as $index => $variant): ?>
                            <div class="variant-row" data-variant-id="<?= $variant['id'] ?>">
                                <div class="variant-inputs">
                                    <input type="hidden" name="variants[<?= $index ?>][id]" value="<?= $variant['id'] ?>">
                                    <input type="text" name="variants[<?= $index ?>][kich_co]" placeholder="Size (VD: S, M, L)" 
                                           value="<?= htmlspecialchars($variant['kich_co'] ?? '') ?>" required>
                                    <input type="number" name="variants[<?= $index ?>][gia]" placeholder="Giá" 
                                           value="<?= $variant['gia'] ?? 0 ?>" min="0" required>
                                    <input type="number" name="variants[<?= $index ?>][gia_giam]" placeholder="Giá giảm (tùy chọn)" 
                                           value="<?= $variant['gia_giam'] ?? '' ?>" min="0">
                                    <input type="number" name="variants[<?= $index ?>][so_luong_ton]" placeholder="Số lượng tồn" 
                                           value="<?= $variant['so_luong_ton'] ?? 0 ?>" min="0">
                                    <button type="button" class="btn-remove-item" onclick="removeVariant(this)">×</button>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Màu sắc -->
            <div class="form-group">
                <div class="section-header">
                    <label style="margin: 0;">🎨 Màu sắc</label>
                    <button type="button" class="btn-add-item" onclick="addColor()">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <line x1="12" y1="5" x2="12" y2="19"></line>
                            <line x1="5" y1="12" x2="19" y2="12"></line>
                        </svg>
                        Thêm màu
                    </button>
                </div>
                <div id="colors-container">
                    <?php if (!empty($colors) && is_array($colors)): ?>
                        <?php foreach ($colors as $index => $color): ?>
                            <div class="color-row" data-color-id="<?= $color['id'] ?>">
                                <div class="color-inputs">
                                    <input type="hidden" name="colors[<?= $index ?>][id]" value="<?= $color['id'] ?>">
                                    <input type="text" name="colors[<?= $index ?>][ten_mau]" placeholder="Tên màu" 
                                           value="<?= htmlspecialchars($color['ten_mau'] ?? '') ?>" required>
                                    <input type="color" name="colors[<?= $index ?>][ma_mau]" 
                                           value="<?= htmlspecialchars($color['ma_mau'] ?? '#000000') ?>">
                                    <input type="file" name="colors[<?= $index ?>][hinh_anh_mau]" accept="image/*">
                                    <?php if (!empty($color['hinh_anh_mau'])): ?>
                                        <span class="current-image">Ảnh hiện tại: <?= htmlspecialchars($color['hinh_anh_mau']) ?></span>
                                    <?php endif; ?>
                                    <button type="button" class="btn-remove-item" onclick="removeColor(this)">×</button>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-cancel" onclick="closeModal()">Hủy bỏ</button>
                <button type="submit" class="btn btn-primary">
                    Cập nhật
                </button>
            </div>
        </form>
    </div>
</div>