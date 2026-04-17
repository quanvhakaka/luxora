<?php
$keyword = $_GET['keyword'] ?? '';
$productList = $productList ?? [];
?>
<style>
.search-shell {
    width: min(1280px, calc(100% - 40px));
    margin: 28px auto 0;
}
.search-hero {
    background: linear-gradient(135deg, #fffefc, #efe3d1);
    border: 1px solid #ebdfcf;
    border-radius: 28px;
    padding: 30px 32px;
    margin-bottom: 24px;
    box-shadow: 0 18px 40px rgba(24,20,14,.06);
}
.search-title {
    font-size: 34px;
    margin-bottom: 8px;
}
.search-sub {
    color: #6d6456;
    line-height: 1.7;
}
.search-sub strong { color: #141414; }
.products-controls {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
    gap: 12px;
    flex-wrap: wrap;
}
.results-info {
    color: #6d6456;
}
.filter-select {
    padding: 12px 14px;
    border: 1px solid #decfb6;
    border-radius: 999px;
    background: #fff;
}
.products-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 22px;
}
.product-card {
    background: rgba(255,255,255,.95);
    border: 1px solid #ece1d1;
    border-radius: 22px;
    overflow: hidden;
    text-decoration: none;
    color: inherit;
    box-shadow: 0 16px 36px rgba(24,20,14,.06);
    transition: transform .25s ease, box-shadow .25s ease;
}
.product-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 22px 44px rgba(24,20,14,.1);
}
.product-image {
    position: relative;
    height: 300px;
    overflow: hidden;
    background: #f7f3ed;
}
.product-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform .35s ease;
}
.product-card:hover .product-image img { transform: scale(1.04); }
.product-badge {
    position: absolute;
    top: 14px;
    left: 14px;
    background: #151515;
    color: #fff;
    padding: 8px 10px;
    font-size: 12px;
    border-radius: 999px;
}
.product-info { padding: 16px 18px 20px; }
.product-name {
    font-size: 17px;
    font-weight: 700;
    line-height: 1.5;
    margin-bottom: 10px;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
.product-price {
    font-size: 22px;
    font-weight: 800;
    color: #b13f25;
}
.product-price-old {
    font-size: 14px;
    color: #8e8477;
    text-decoration: line-through;
    margin-left: 8px;
}
.empty-state {
    text-align: center;
    padding: 60px 20px;
    background: rgba(255,255,255,.95);
    border: 1px solid #ece1d1;
    border-radius: 24px;
}
.empty-state h3 { margin-bottom: 10px; }
.empty-state p { color: #6d6456; line-height: 1.7; }
@media (max-width: 1100px) { .products-grid { grid-template-columns: repeat(2, 1fr); } }
@media (max-width: 700px) { .products-grid { grid-template-columns: 1fr; } .search-shell { width: min(1280px, calc(100% - 24px)); } }
</style>

<div class="search-shell">
    <div class="search-hero">
        <h1 class="search-title">Tim kiem san pham</h1>
        <p class="search-sub">Ket qua cho tu khoa <strong><?= htmlspecialchars($keyword) ?></strong> trong bo suu tap LUXORA.</p>
    </div>

    <?php if (empty($productList)): ?>
        <div class="empty-state">
            <h3>Khong tim thay san pham</h3>
            <p>Hay thu tu khoa khac hoac quay lai cac bo suu tap chinh de xem them lua chon.</p>
        </div>
    <?php else: ?>
        <div class="products-controls">
            <div class="results-info">Hien thi <?= count($productList); ?> san pham</div>
            <select class="filter-select" id="sortFilter">
                <option value="default">Sap xep mac dinh</option>
                <option value="price_asc">Gia tang dan</option>
                <option value="price_desc">Gia giam dan</option>
                <option value="newest">Moi nhat</option>
                <option value="best_seller">Ban chay</option>
            </select>
        </div>

        <div class="products-grid">
            <?php foreach ($productList as $product): ?>
                <?php
                $gia_cu = $product['gia_re_nhat'] ?? 0;
                $gia_moi = $product['gia_giam_ne'] ?? 0;
                $phantram = 0;
                if (!empty($gia_moi) && $gia_moi > $gia_cu && $gia_moi > 0) {
                    $phantram = round((($gia_moi - $gia_cu) / $gia_moi) * 100);
                }
                ?>
                <a href="?ctrl=product&act=detail&id=<?php echo htmlspecialchars($product['id']); ?>"
                   class="product-card"
                   data-price="<?php echo isset($product['gia_re_nhat']) ? (float)$product['gia_re_nhat'] : 0; ?>"
                   data-created="<?php echo isset($product['created_at']) ? htmlspecialchars($product['created_at']) : ''; ?>"
                   data-sold="<?php echo isset($product['sold']) ? (int)$product['sold'] : 0; ?>"
                   data-id="<?php echo isset($product['id']) ? (int)$product['id'] : 0; ?>">
                    <div class="product-image">
                        <?php if ($phantram > 0): ?>
                            <div class="product-badge">-<?php echo $phantram; ?>%</div>
                        <?php endif; ?>
                        <img src="public/img/<?php echo htmlspecialchars($product['hinh_anh'] ?? ''); ?>" alt="<?php echo htmlspecialchars($product['ten_san_pham']); ?>">
                    </div>
                    <div class="product-info">
                        <div class="product-name"><?php echo htmlspecialchars($product['ten_san_pham']); ?></div>
                        <div class="product-price">
                            <?php echo number_format($product['gia_re_nhat'] ?? 0, 0, ',', '.'); ?> đ
                            <?php if (!empty($product['gia_giam_ne']) && $product['gia_giam_ne'] > 0 && $product['gia_giam_ne'] < $product['gia_re_nhat']): ?>
                                <span class="product-price-old"><?php echo number_format($product['gia_giam_ne'], 0, ',', '.'); ?> đ</span>
                            <?php endif; ?>
                        </div>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const sortFilter = document.getElementById('sortFilter');
    if (!sortFilter) return;

    sortFilter.addEventListener('change', function () {
        try {
            const productsGrid = document.querySelector('.products-grid');
            if (!productsGrid) return;
            const productCards = Array.from(productsGrid.querySelectorAll('.product-card'));

            productCards.sort((a, b) => {
                switch (this.value) {
                    case 'price_asc':
                        return parseFloat(a.dataset.price || 0) - parseFloat(b.dataset.price || 0);
                    case 'price_desc':
                        return parseFloat(b.dataset.price || 0) - parseFloat(a.dataset.price || 0);
                    case 'newest':
                        return new Date(b.dataset.created || 0) - new Date(a.dataset.created || 0);
                    case 'best_seller':
                        return parseInt(b.dataset.sold || 0, 10) - parseInt(a.dataset.sold || 0, 10);
                    default:
                        return parseInt(a.dataset.id || 0, 10) - parseInt(b.dataset.id || 0, 10);
                }
            });

            productCards.forEach(card => card.remove());
            productCards.forEach(card => productsGrid.appendChild(card));
        } catch (error) {
            console.error('Loi khi sap xep san pham:', error);
        }
    });
});
</script>
