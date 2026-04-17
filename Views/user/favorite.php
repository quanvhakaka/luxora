<style>
    .favorite-wrap {
        width: min(1280px, calc(100% - 40px));
        margin: 40px auto 80px;
    }
    .favorite-head {
        text-align: center;
        margin-bottom: 50px;
        position: relative;
    }
    .favorite-head span {
        display: inline-block;
        margin-bottom: 12px;
        color: #b58d41;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 2px;
        text-transform: uppercase;
    }
    .favorite-head h1 {
        font-size: 32px;
        letter-spacing: 1px;
        text-transform: uppercase;
        color: #1f2937;
        margin: 0;
    }
    .favorite-head::after {
        content: "";
        display: block;
        width: 60px;
        height: 3px;
        background: #b58d41;
        margin: 20px auto 0;
        border-radius: 99px;
    }
    .favorite-empty {
        text-align: center;
        padding: 100px 20px;
        background: #fff;
        border-radius: 28px;
        border: 1px solid #eadfce;
        box-shadow: 0 15px 35px rgba(0,0,0,0.05);
    }
    .favorite-empty i {
        font-size: 64px;
        color: #eadfce;
        margin-bottom: 24px;
    }
    .favorite-empty h2 {
        font-size: 24px;
        color: #1f2937;
        margin-bottom: 15px;
    }
    .favorite-empty p {
        color: #6b7280;
        margin-bottom: 30px;
    }
    .btn-home {
        display: inline-flex;
        align-items: center;
        padding: 14px 32px;
        background: #111827;
        color: #fff;
        text-decoration: none;
        border-radius: 99px;
        font-weight: 700;
        transition: all 0.3s ease;
    }
    .btn-home:hover {
        background: #b58d41;
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(181, 141, 65, 0.2);
    }
</style>

<div class="favorite-wrap">
    <section class="favorite-head">
        <span>Danh mục yêu thích</span>
        <h1>Sản phẩm của bạn</h1>
    </section>

    <?php if (!empty($favoriteList)): ?>
        <div class="home-grid">
            <?php foreach ($favoriteList as $item): ?>
                <div class="home-product-card">
                    <div class="home-product-media">
                        <a href="?ctrl=product&act=detail&id=<?= $item['id'] ?>">
                            <img src="public/img/<?= htmlspecialchars($item['hinh_anh']) ?>" alt="<?= htmlspecialchars($item['ten_san_pham']) ?>">
                        </a>
                        <a href="?ctrl=favorite&act=removefavorite&id=<?= $item['favorite_id'] ?>" class="favorite-toggle is-favorited" title="Xóa khỏi yêu thích">
                            <i class="fa-solid fa-heart"></i>
                        </a>
                    </div>
                    <div class="home-product-content">
                        <a href="?ctrl=product&act=detail&id=<?= $item['id'] ?>" style="text-decoration: none;">
                            <h4><?= htmlspecialchars($item['ten_san_pham'] ?? '') ?></h4>
                        </a>
                        <p><?= htmlspecialchars($item['mo_ta'] ?? '') ?></p>
                        <div class="home-price">
                            <?= number_format(($item['gia_giam_ne'] && $item['gia_giam_ne'] > 0) ? $item['gia_giam_ne'] : $item['gia_re_nhat'], 0, ',', '.') ?>đ
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="favorite-empty">
            <i class="fa-regular fa-heart"></i>
            <h2>Danh sách yêu thích đang trống</h2>
            <p>Hãy khám phá những tuyệt tác mới nhất và lưu giữ phong cách của riêng bạn.</p>
            <a href="?ctrl=page&act=home" class="btn-home">Khám phá ngay</a>
        </div>
    <?php endif; ?>
</div>
