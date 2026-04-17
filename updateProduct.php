<div class="container">
    <h2>Sửa Sản Phẩm</h2>
    <form method="POST" enctype="multipart/form-data">
        <label>Tên sản phẩm:</label><br>
        <input type="text" name="ten_san_pham" value="<?= htmlspecialchars($product['ten_san_pham']) ?>"><br>

        <label>Giá:</label><br>
        <input type="text" name="gia" value="<?= $product['gia'] ?>"><br>

        <label>Mô tả:</label><br>
        <textarea name="mo_ta"><?= htmlspecialchars($product['mo_ta']) ?></textarea><br>

        <label>Hình ảnh:</label><br>
        <input type="file" name="hinh_anh"><br>
        <img src="/FPL/DEV/public/Shop/img/<?= $product['hinh_anh'] ?>" width="100"><br>

        <input type="submit" value="updateProduct">
    </form>
</div>