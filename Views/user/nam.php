<section class="search-section">
    <aside class="search-sidebar">
        <!-- Brand Filter -->
        <div class="filter-section">
            <h3 class="filter-title">Thương hiệu</h3>
            <div class="filter-content">
                <ul class="filter-list">
                    <li class="filter-item">
                        <a href="?ctrl=product&act=search&category_id=1" class="filter-link <?= $selectedBrand ? '' : 'active' ?>">
                            <span>Tất cả thương hiệu</span>
                            <span class="count-badge"><?= array_sum(array_column($brands, 'product_count')) ?></span>
                        </a>
                    </li>
                    <?php foreach ($brands as $brand): ?>
                        <li class="filter-item">
                            <a href="?ctrl=product&act=search&brand=<?= urlencode($brand['MaTH']) ?>&category_id=1" class="filter-link <?= $selectedBrand === $brand['MaTH'] ? 'active' : '' ?>">
                                <span><?= htmlspecialchars($brand['TenTH']) ?></span>
                                <span class="count-badge"><?= $brand['product_count'] ?></span>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="search-content">
        <div class="search-hero">
            <h1 class="search-title"><?= htmlspecialchars($pageTitle) ?></h1>
            <p class="search-sub">Tìm thấy <strong><?= count($productList) ?></strong> sản phẩm</p>
        </div>

        <?php if (empty($productList)): ?>
            <div class="empty-state">
                <h3>Không có sản phẩm nào phù hợp</h3>
                <p>Mời bạn thử điều chỉnh lại bộ lọc hoặc thay đổi từ khóa tìm kiếm.</p>
                <a href="?ctrl=product&act=list" class="apply-btn" style="display:inline-block; width:auto; padding: 12px 24px; margin-top: 24px;">Xem tất cả sản phẩm</a>
            </div>
        <?php else: ?>
            <div class="products-header">
                <div class="results-info">Sắp xếp theo:</div>
                <select class="filter-select" id="sortFilter" style="border: 1px solid #decfb6; padding: 8px 16px; border-radius: 12px;">
                    <option value="default">Mặc định</option>
                    <option value="price_asc">Giá tăng dần</option>
                    <option value="price_desc">Giá giảm dần</option>
                    <option value="newest">Mới nhất</option>
                </select>
            </div>

            <div class="products-grid">
                <?php foreach ($productList as $product): ?>
                    <?php
                    $gia_chuan = $product['gia_re_nhat'] ?? 0;
                    $ton = (int)($product['tong_ton'] ?? 0);
                    ?>
                    <a href="?ctrl=product&act=detail&id=<?= $product['id'] ?>" class="product-card" data-price="<?= $gia_chuan ?>">
                        <div class="product-image">
                            <?php $isFav = in_array($product['id'], $userFavoriteIds); ?>
                            <div onclick="event.preventDefault(); window.location.href='?ctrl=favorite&act=addfavorite&product_id=<?= $product['id'] ?>'" 
                                 class="favorite-toggle <?= $isFav ? 'is-favorited' : '' ?>" 
                                 title="<?= $isFav ? 'Xóa khỏi yêu thích' : 'Thêm vào yêu thích' ?>"
                                 style="top: 10px; right: 10px;">
                                <i class="fa-regular fa-heart"></i>
                            </div>
                            <img src="assets/img/products/<?= htmlspecialchars($product['hinh_anh']) ?>" alt="<?= htmlspecialchars($product['ten_san_pham']) ?>">
                        </div>
                        <div class="product-info">
                            <?php if (!empty($product['thuong_hieu'])): ?>
                                <div class="product-brand"><?= htmlspecialchars($product['thuong_hieu']) ?></div>
                            <?php endif; ?>
                            <div class="product-name"><?= htmlspecialchars($product['ten_san_pham']) ?></div>
                            
                            <div class="product-meta">
                                <?php if (!empty($product['mat_so'])): ?>
                                    <span><i class="fa-solid fa-clock"></i> <?= htmlspecialchars($product['mat_so']) ?></span>
                                <?php endif; ?>
                                <?php if (!empty($product['kieu_dang'])): ?>
                                    <span><i class="fa-solid fa-wand-magic-sparkles"></i> <?= htmlspecialchars($product['kieu_dang']) ?></span>
                                <?php endif; ?>
                            </div>

                            <div class="product-price"><?= number_format($gia_chuan, 0, ',', '.') ?> đ</div>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </main>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const sortFilter = document.getElementById('sortFilter');
    if (sortFilter) {
        sortFilter.addEventListener('change', function () {
            const currentUrl = new URL(window.location.href);
            currentUrl.searchParams.set('sort', this.value);
            window.location.href = currentUrl.toString();
        });
    }
});
</script>
