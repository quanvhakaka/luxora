<style>
.catalog-page{width:min(1280px,calc(100% - 40px));margin:28px auto 0;padding:28px;background:rgba(255,255,255,.55);border:1px solid #eadfce;border-radius:28px;box-shadow:0 16px 36px rgba(24,20,14,.05)}.catalog-head{display:flex;justify-content:space-between;gap:16px;align-items:end;flex-wrap:wrap;margin-bottom:24px}.catalog-head h1{margin:0;font-size:34px;letter-spacing:.5px}.catalog-head p{margin:6px 0 0;color:#666}.catalog-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:22px}.catalog-card{background:#fff;border:1px solid #ece1d1;border-radius:22px;overflow:hidden;box-shadow:0 16px 36px rgba(24,20,14,.06)}.catalog-card img{width:100%;height:280px;object-fit:cover;display:block}.catalog-card .info{padding:18px}.catalog-card h3{margin:0 0 8px;font-size:20px;min-height:52px}.catalog-card p{margin:0;color:#655d50;line-height:1.65}.catalog-price{margin-top:14px;font-size:22px;font-weight:800;color:#b13f25}.catalog-actions{margin-top:14px;display:flex;gap:10px;flex-wrap:wrap}.catalog-actions a,.catalog-head .secondary{display:inline-flex;align-items:center;justify-content:center;padding:11px 14px;border-radius:999px;text-decoration:none;font-weight:700}.catalog-actions .primary{background:#111;color:#fff}.catalog-actions .secondary,.catalog-head .secondary{border:1px solid #d8c8ac;color:#111;background:#fff}.pagination{display:flex;gap:10px;justify-content:center;align-items:center;margin-top:28px;flex-wrap:wrap}.pagination a,.pagination span{padding:10px 14px;border-radius:999px;background:#fff;color:#111;text-decoration:none;box-shadow:0 6px 16px rgba(0,0,0,.06)}.pagination .active{background:#111;color:#fff}.empty-state{padding:28px;background:#fff;border-radius:18px;text-align:center;color:#6d6456}@media (max-width:1000px){.catalog-grid{grid-template-columns:repeat(2,1fr)}}@media (max-width:700px){.catalog-page{width:min(1280px,calc(100% - 24px));padding:20px}.catalog-grid{grid-template-columns:1fr}}
</style>

<section class="catalog-page">
    <div class="catalog-head">
        <div>
            <h1>Phụ kiện</h1>
            <p><?= (int)($pagination['totalItems'] ?? 0) ?> sản phẩm trong bộ sưu tập phụ kiện.</p>
        </div>
        <a href="?ctrl=product&act=list&type=watch" class="secondary">Khám phá đồng hồ</a>
    </div>

    <?php if (!empty($accessoryList)): ?>
        <div class="catalog-grid">
            <?php foreach ($accessoryList as $sp): ?>
                <div class="catalog-card">
                    <img src="public/img/<?= htmlspecialchars($sp['hinh_anh']) ?>" alt="<?= htmlspecialchars($sp['ten_san_pham']) ?>">
                    <div class="info">
                        <h3><?= htmlspecialchars($sp['ten_san_pham']) ?></h3>
                        <p><?= htmlspecialchars($sp['trang_thai'] ?? 'Phụ kiện LUXORA') ?></p>
                        <div class="catalog-price"><?= number_format($sp['gia'] ?? 0, 0, ',', '.') ?> đ</div>
                        <div class="catalog-actions">
                            <a class="primary" href="?ctrl=product&act=detail&id=<?= $sp['san_pham_id'] ?>">Xem chi tiết</a>
                            <a class="secondary" href="?ctrl=favorite&act=showfavorite">Yêu thích</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="empty-state">
            <h3>Chưa có sản phẩm phụ kiện</h3>
            <p>Hệ thống đang cập nhật các sản phẩm phụ kiện (dây da, hộp sáp, móc khóa...). Bạn vui lòng quay lại sau nhé.</p>
        </div>
    <?php endif; ?>

    <?php if (($pagination['totalPages'] ?? 0) > 1): ?>
        <div class="pagination">
            <?php for ($i = 1; $i <= $pagination['totalPages']; $i++): ?>
                <?php if ($i == $pagination['currentPage']): ?>
                    <span class="active"><?= $i ?></span>
                <?php else: ?>
                    <a href="?ctrl=product&act=list&type=accessory&page=<?= $i ?>"><?= $i ?></a>
                <?php endif; ?>
            <?php endfor; ?>
        </div>
    <?php endif; ?>
</section>
