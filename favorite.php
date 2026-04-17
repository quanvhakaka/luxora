<style>
    .favorite-wrap { display:grid; gap:28px; padding:36px 0 60px; }
    .favorite-head { text-align:center; }
    .favorite-head span { display:inline-flex; padding:8px 14px; border-radius:999px; background:rgba(184,150,99,.12); color:#8a6a3b; font-size:12px; font-weight:700; letter-spacing:.08em; text-transform:uppercase; margin-bottom:14px; }
    .favorite-head h1 { margin:0 0 10px; font-size:clamp(30px,4vw,44px); color:#1f2937; }
    .favorite-head p { margin:0; color:#6b7280; }
    .favorite-grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(240px,1fr)); gap:22px; }
    .favorite-card, .empty-favorite { background:#fff; border:1px solid rgba(191,167,120,.2); border-radius:28px; box-shadow:0 24px 48px rgba(15,23,42,.08); overflow:hidden; }
    .favorite-card img { width:100%; height:260px; object-fit:cover; background:#f3f4f6; }
    .favorite-body { padding:22px; display:grid; gap:12px; }
    .favorite-body h3 { margin:0; font-size:20px; color:#1f2937; }
    .favorite-body p { margin:0; color:#6b7280; line-height:1.7; min-height:48px; }
    .favorite-price { font-size:20px; font-weight:800; color:#b45309; }
    .favorite-actions { display:flex; gap:10px; flex-wrap:wrap; }
    .fav-btn { display:inline-flex; justify-content:center; align-items:center; gap:8px; padding:12px 16px; border-radius:16px; text-decoration:none; font-weight:700; border:1px solid transparent; }
    .fav-btn.primary { background:linear-gradient(135deg,#1f2937,#b89663); color:#fff; }
    .fav-btn.secondary { background:#fff; color:#374151; border-color:#d8dee8; }
    .empty-favorite { padding:46px 30px; text-align:center; display:grid; gap:14px; }
    .empty-favorite strong { font-size:28px; color:#1f2937; }
    .empty-favorite p { margin:0; color:#6b7280; }
</style>
<div class="favorite-wrap">
    <section class="favorite-head">
        <span>Favorites</span>
        <h1>San pham yeu thich</h1>
        <p>Luu lai nhung mau dong ho va trang suc ban muon xem ky hon truoc khi mua.</p>
    </section>
    <?php if (!empty($favoriteList)): ?>
        <section class="favorite-grid">
            <?php foreach ($favoriteList as $item): ?>
                <article class="favorite-card">
                    <img src="<?= htmlspecialchars($item['hinh_anh']) ?>" alt="<?= htmlspecialchars($item['ten_san_pham']) ?>">
                    <div class="favorite-body">
                        <h3><?= htmlspecialchars($item['ten_san_pham']) ?></h3>
                        <p><?= htmlspecialchars(mb_strimwidth($item['mo_ta'] ?? 'San pham yeu thich cua ban tai LUXORA.', 0, 120, '...')) ?></p>
                        <div class="favorite-price"><?= number_format(($item['gia_giam_ne'] && $item['gia_giam_ne'] > 0) ? $item['gia_giam_ne'] : $item['gia_re_nhat'], 0, ',', '.') ?> d</div>
                        <div class="favorite-actions">
                            <a href="?ctrl=product&act=detail&id=<?= $item['id'] ?>" class="fav-btn primary">Xem chi tiet</a>
                            <a href="?ctrl=favorite&act=removefavorite&id=<?= $item['favorite_id'] ?>" class="fav-btn secondary">Xoa khoi yeu thich</a>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </section>
    <?php else: ?>
        <section class="empty-favorite">
            <strong>Danh sach yeu thich dang trong</strong>
            <p>Ban chua luu san pham nao. Hãy kham pha bo suu tap moi va danh dau nhung mau ban an tuong.</p>
            <div><a href="?ctrl=page&act=home" class="fav-btn primary">Kham pha ngay</a></div>
        </section>
    <?php endif; ?>
</div>
