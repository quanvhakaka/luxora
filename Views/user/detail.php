<style>
/* ── Layout Chung ── */
.product-page {
    width: min(1280px, calc(100% - 40px));
    margin: 28px auto 0;
}

.breadcrumb {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    color: #7a705f;
    margin-bottom: 20px;
    font-size: 14px;
}

.product-showcase {
    display: grid;
    grid-template-columns: 0.95fr 1.05fr;
    gap: 32px;
    margin-bottom: 40px;
}

.gallery-panel,
.info-panel,
.related-panel {
    background: #fff;
    border: 1px solid #ece1d1;
    border-radius: 28px;
    box-shadow: 0 18px 40px rgba(24,20,14,.07);
}

/* ── Gallery Panel ── */
.gallery-panel {
    padding: 24px;
}

.gallery-panel img {
    width: 100%;
    border-radius: 22px;
    object-fit: cover;
    min-height: 560px;
    background: #f7f3ed;
}

/* ── Info Panel ── */
.info-panel {
    padding: 34px;
}

.product-title {
    font-size: 38px;
    line-height: 1.15;
    margin-bottom: 14px;
}

.product-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    margin-bottom: 18px;
}

.product-meta span {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 9px 14px;
    border-radius: 999px;
    background: #faf6ef;
    color: #695f50;
    font-size: 14px;
}

.price {
    margin: 18px 0;
    padding: 20px 22px;
    border-radius: 22px;
    background: linear-gradient(135deg, #fff7ea, #fff);
    border: 1px solid #f0dec2;
}

.price .old {
    text-decoration: line-through;
    color: #8a8376;
    margin-right: 12px;
    font-size: 18px;
}

.price .new {
    color: #b13f25;
    font-size: 34px;
    font-weight: 800;
}

.desc {
    line-height: 1.85;
    color: #625a4e;
    margin-bottom: 22px;
}

/* ── Variant & Actions ── */
.variant h4 {
    margin-bottom: 12px;
    font-size: 18px;
}

.variant-list {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
}

.variant-item {
    padding: 11px 16px;
    border: 1px solid #decfb6;
    cursor: pointer;
    border-radius: 999px;
    background: #fff;
    transition: .2s ease;
}

.variant-item:hover,
.variant-item.active {
    background: #151515;
    color: #fff;
    border-color: #151515;
}

.actions {
    margin-top: 28px;
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
}

.actions form { margin: 0; }

.btn-buy,
.btn-cart {
    border: none;
    border-radius: 999px;
    padding: 14px 20px;
    font-weight: 800;
    cursor: pointer;
}

.btn-buy {
    background: #151515;
    color: #fff;
}

.btn-cart {
    background: #e7d6a4;
    color: #151515;
}

/* ── SẢN PHẨM LIÊN QUAN (GIỐNG 100% TRANG CHỦ) ── */
.related-panel {
    padding: 40px 30px;
}

.related-panel h2 {
    margin-bottom: 40px;
    font-size: 24px;
    font-weight: 700;
    text-align: center;
    text-transform: uppercase;
    letter-spacing: 1.5px;
    color: #333;
}

.related-slider-wrap {
    position: relative;
}

.related-slider {
    display: flex;
    gap: 30px;
    overflow-x: auto;
    scroll-behavior: smooth;
    scrollbar-width: none;
    -ms-overflow-style: none;
    padding: 10px 0;
}

.related-slider::-webkit-scrollbar { display: none; }

/* Thẻ sản phẩm item - Phẳng, không viền */
.item {
    background: transparent !important;
    border: none !important;
    box-shadow: none !important;
    flex: 0 0 260px;
    min-width: 0;
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
    transition: transform 0.3s ease;
    padding: 0 !important;
}

.item:hover {
    transform: translateY(-8px);
}

/* 1. Hình ảnh sản phẩm */
.item img {
    width: 100%;
    height: 260px;
    object-fit: contain;
    display: block;
    margin-bottom: 18px;
    background: transparent;
}

/* 2. Tên sản phẩm */
.item h4 {
    font-size: 15px;
    font-weight: 500;
    color: #777;
    margin: 5px 0 8px 0 !important;
    line-height: 1.4;
    height: auto;
}

/* 3. Mô tả sản phẩm (Màu xám nhạt, chữ nhỏ) */
.item .short-desc {
    font-size: 13px;
    color: #999;
    line-height: 1.6;
    margin-bottom: 12px;
    padding: 0 10px;
    display: -webkit-box;
    -webkit-line-clamp: 2; /* Giới hạn 2 dòng mô tả */
    -webkit-box-orient: vertical;
    overflow: hidden;
    height: 42px; /* Đảm bảo các hàng giá luôn thẳng hàng */
}

/* 4. Giá sản phẩm */
.item p {
    color: #333;
    font-weight: 700;
    font-size: 17px;
    margin: 0 !important;
}

/* Ẩn hoàn toàn nút cũ */
.item .view-btn, 
.item .favorite-toggle {
    display: none !important;
}

/* Slider Navigation */
.slider-arrow {
    position: absolute;
    top: 40%;
    transform: translateY(-50%);
    z-index: 10;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: rgba(0,0,0,0.05);
    color: #333;
    border: none;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s;
}

.slider-arrow:hover { 
    background: #151515; 
    color: #fff; 
}

.slider-arrow.prev { left: -15px; }
.slider-arrow.next { right: -15px; }

/* ── Responsive ── */
@media (max-width: 980px) {
    .item { flex: 0 0 210px; }
    .item img { height: 210px; }
}
</style>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>

<div class="product-page">
    <div class="breadcrumb">
        <i class="fa-solid fa-house"></i>
        <span>Trang chu</span>
        <span>/</span>
        <span><?= htmlspecialchars($productDetail['ten_san_pham']) ?></span>
    </div>

    <div class="product-showcase">
        <div class="gallery-panel">
            <img id="mainImage" src="public/img/<?= $productDetail['hinh_anh'] ?>" alt="<?= htmlspecialchars($productDetail['ten_san_pham']) ?>">
        </div>

        <div class="info-panel">
            <h1 class="product-title"><?= htmlspecialchars($productDetail['ten_san_pham']) ?></h1>

            <?php
                $firstVariant = $productVarian[0] ?? null;
                $initialPrice = $firstVariant['gia'] ?? 0;
                $initialSale = $firstVariant['gia_giam'] ?? 0;
                $initialStock = $firstVariant['so_luong_ton'] ?? 0;
                $initialVariantId = $firstVariant['id'] ?? '';
            ?>
            <div class="product-meta">
                <span><i class="fa-solid fa-barcode"></i> Ma: <?= $productDetail['id'] ?></span>
                <span id="stock"><i class="fa-solid fa-box"></i> Ton: <?= $initialStock ?></span>
            </div>

            <div class="price" id="priceBox">
                <?php if ($initialSale > 0) { ?>
                    <span class="old"><?= number_format($initialPrice) ?>đ</span>
                    <span class="new"><?= number_format($initialSale) ?>đ</span>
                <?php } else { ?>
                    <span class="new"><?= number_format($initialPrice) ?>đ</span>
                <?php } ?>
            </div>

            <div class="desc"><?= htmlspecialchars($productDetail['mo_ta']) ?></div>

            <div class="variant">
                <h4><i class="fa-solid fa-gears"></i> Tuy chon</h4>
                <div class="variant-list">
                    <?php if (!empty($productVarian)): ?>
                        <?php foreach($productVarian as $v){ ?>
                            <div class="variant-item" onclick="selectVariant(<?= $v['id'] ?>, <?= $v['gia'] ?>, <?= $v['gia_giam'] ?>, <?= $v['so_luong_ton'] ?>, event)">
                                <?= htmlspecialchars($v['kich_co'] ?? 'Mac dinh') ?>
                            </div>
                        <?php } ?>
                    <?php else: ?>
                        <div class="variant-item active">Không có tùy chọn</div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="actions">
                <form action="?ctrl=payment&act=payment" method="post">
                    <input type="hidden" name="product_id" value="<?= $productDetail['id'] ?>">
                    <input type="hidden" name="mau_id" value="<?= $productMau[0]['id'] ?? '' ?>">
                    <input type="hidden" id="variantBuy" name="varian_id" value="<?= $initialVariantId ?>">
                    <button class="btn-buy"><i class="fa-solid fa-bolt"></i> Mua ngay</button>
                </form>

                <form action="?ctrl=cart&act=addtocart" method="post">
                    <input type="hidden" name="product_id" value="<?= $productDetail['id'] ?>">
                    <input type="hidden" name="mau_id" value="<?= $productMau[0]['id'] ?? '' ?>">
                    <input type="hidden" id="variantCart" name="varian_id" value="<?= $initialVariantId ?>">
                    <button class="btn-cart"><i class="fa-solid fa-cart-plus"></i> Them gio</button>
                </form>

                <?php 
                $isFavDetail = in_array($productDetail['id'], $userFavoriteIds); 
                ?>
                <a href="?ctrl=favorite&act=addfavorite&product_id=<?= $productDetail['id'] ?>" 
                   class="btn-favorite-detail <?= $isFavDetail ? 'is-favorited' : '' ?>" title="<?= $isFavDetail ? 'Bỏ yêu thích' : 'Thêm vào yêu thích' ?>">
                    <i class="<?= $isFavDetail ? 'fa-solid' : 'fa-regular' ?> fa-heart"></i>
                    <span><?= $isFavDetail ? 'Đã yêu thích' : 'Yêu thích' ?></span>
                </a>
            </div>
        </div>
    </div>

    <div class="related-panel">
        <h2><i class="fa-solid fa-fire"></i> Sản phẩm cùng thương hiệu</h2>
        <?php if (!empty($productRelated)): ?>
        <div class="related-slider-wrap">
            <button class="slider-arrow prev" id="sliderPrev" onclick="slideRelated(-1)" disabled>
                <i class="fa-solid fa-chevron-left"></i>
            </button>
            <div class="related-slider" id="relatedSlider">
                <?php foreach($productRelated as $p): ?>
                    <?php 
                    $relId = $p['san_pham_id'] ?? $p['id'];
                    $isFavRel = in_array($relId, $userFavoriteIds);
                    ?>
                    <div class="item" style="position: relative;">
                        <div onclick="event.stopPropagation(); window.location.href='?ctrl=favorite&act=addfavorite&product_id=<?= $relId ?>'" 
                             class="favorite-toggle <?= $isFavRel ? 'is-favorited' : '' ?>" 
                             style="top: 10px; right: 10px;">
                            <i class="<?= $isFavRel ? 'fa-solid' : 'fa-regular' ?> fa-heart"></i>
                        </div>
                        <img src="public/img/<?= $p['hinh_anh'] ?>" alt="<?= htmlspecialchars($p['ten_san_pham']) ?>">
                        <h4><?= htmlspecialchars($p['ten_san_pham']) ?></h4>
                        <p><?= number_format($p['gia'] ?? 0) ?>đ</p>
                        <a href="?ctrl=product&act=detail&id=<?= $relId ?>" class="view-btn">Xem chi tiết</a>
                    </div>
                <?php endforeach; ?>
            </div>
            <button class="slider-arrow next" id="sliderNext" onclick="slideRelated(1)">
                <i class="fa-solid fa-chevron-right"></i>
            </button>
        </div>
        <?php else: ?>
            <p style="color:#8a8376;">Không có sản phẩm cùng thương hiệu.</p>
        <?php endif; ?>
    </div>
</div>

<script>
function selectVariant(id, price, sale, stock, ev) {
    const priceBox = document.getElementById('priceBox');
    const stockBox = document.getElementById('stock');

    priceBox.innerHTML = sale > 0
        ? `<span class="old">${price.toLocaleString()}đ</span><span class="new">${sale.toLocaleString()}đ</span>`
        : `<span class="new">${price.toLocaleString()}đ</span>`;

    stockBox.innerHTML = `<i class="fa-solid fa-box"></i> Ton: ${stock}`;
    document.getElementById('variantBuy').value = id;
    document.getElementById('variantCart').value = id;

    document.querySelectorAll('.variant-item').forEach(el => el.classList.remove('active'));
    if (ev && ev.currentTarget) {
        ev.currentTarget.classList.add('active');
    }
}
</script>
