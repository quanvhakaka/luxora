<style>
.home-shell {
    width: min(1280px, calc(100% - 40px));
    margin: 28px auto 0;
}
.home-quick-menu {
    display: grid;
    grid-template-columns: repeat(6, minmax(0, 1fr));
    gap: 14px;
    margin: 10px 0 24px;
}
.home-quick-item {
    background: #ffffff;
    border: 1px solid #ece1d1;
    border-radius: 16px;
    padding: 12px 10px;
    text-decoration: none;
    color: #6a5b43;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 8px;
    text-align: center;
    min-height: 92px;
    box-shadow: 0 10px 20px rgba(24,20,14,.05);
    transition: transform .2s ease, box-shadow .2s ease, color .2s ease;
}
.home-quick-item:hover {
    transform: translateY(-3px);
    box-shadow: 0 16px 30px rgba(24,20,14,.08);
    color: #2b2116;
}
.home-quick-icon {
    width: 40px;
    height: 40px;
    border-radius: 12px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(180deg, #f7f1e7, #ece2d2);
}
.home-quick-icon i { font-size: 18px; color: #b58d41; }
.home-showcase {
    display: block;
    margin-bottom: 34px;
}
.home-hero-banner {
    position: relative;
    display: block;
    min-height: 420px;
    margin-bottom: 24px;
    overflow: hidden;
    border-radius: 28px;
    background: #fff;
    border: 1px solid rgba(231,225,209,.9);
    box-shadow: 0 22px 48px rgba(24,20,14,.08);
    text-decoration: none;
}
.home-hero-banner img {
    width: 100%;
    height: 100%;
    min-height: 420px;
    object-fit: cover;
    object-position: center;
    display: block;
}
.home-hero-banner::after {
    content: "";
    position: absolute;
    inset: 0;
    background: linear-gradient(180deg, rgba(12,10,8,.04) 0%, rgba(12,10,8,.56) 100%);
}
.home-hero-overlay {
    position: absolute;
    left: 28px;
    right: 28px;
    bottom: 24px;
    z-index: 2;
    color: #fff;
    pointer-events: none;
}
.home-hero-overlay strong {
    display: block;
    margin-bottom: 8px;
    font-size: 42px;
    line-height: 1.08;
    letter-spacing: .4px;
    text-transform: uppercase;
}
.home-hero-overlay em {
    display: inline-flex;
    font-style: normal;
    font-size: 12px;
    letter-spacing: 1.2px;
    text-transform: uppercase;
}
.home-banner-grid {
    display: grid;
    gap: 18px;
}
.home-banner-featured {
    display: grid;
    grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
    gap: 18px;
    align-items: stretch;
}
.home-banner-main {
    min-height: 434px;
    aspect-ratio: 4 / 5;
}
.home-banner-main .showcase-media {
    background: linear-gradient(180deg, #22160f 0%, #120d09 100%);
    display: flex;
    align-items: center;
    justify-content: center;
}
.home-banner-main img {
    width: 100%;
    height: 100%;
    object-fit: contain;
    object-position: center center;
    transform: scale(1);
}
.home-banner-main::after {
    background:
        linear-gradient(180deg, rgba(9, 9, 9, 0.08) 18%, rgba(9, 9, 9, 0.68) 100%),
        linear-gradient(90deg, rgba(0, 0, 0, 0.14) 0%, rgba(0, 0, 0, 0) 36%);
}
.home-banner-main .showcase-overlay {
    left: 24px;
    right: 24px;
    top: auto;
    bottom: 18px;
    align-items: center;
    justify-content: flex-end;
    text-align: center;
    gap: 8px;
}
.home-banner-main .showcase-overlay strong {
    font-size: 24px;
    letter-spacing: .6px;
    text-align: center;
}
.home-banner-main .showcase-overlay em {
    margin-top: 0;
    align-self: center;
}
.home-banner-stack {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    grid-template-areas:
        "men women"
        "couple couple";
    gap: 18px;
}
.home-banner-mini-row {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 22px;
    align-items: start;
}
.showcase-card {
    position: relative;
    display: block;
    overflow: hidden;
    border-radius: 22px;
    background: #fff;
    border: 1px solid rgba(231,225,209,.9);
    box-shadow: 0 16px 34px rgba(24,20,14,.08);
    text-decoration: none;
    color: #fff;
    transition: transform .25s ease, box-shadow .25s ease;
}
.showcase-card img,
.home-hero-banner img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center;
    display: block;
}
.showcase-card:hover img,
.home-hero-banner:hover img {
    transform: scale(1.03);
}
.home-banner-main:hover img {
    transform: scale(1);
}
.showcase-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 22px 40px rgba(24,20,14,.1);
}
.showcase-card img,
.home-hero-banner img {
    transition: transform .35s ease;
}
.showcase-media {
    height: 100%;
    overflow: hidden;
    background: #f6f1e8;
}
.showcase-card::after {
    content: "";
    position: absolute;
    inset: 0;
    background: linear-gradient(180deg, rgba(9, 9, 9, 0.05) 20%, rgba(9, 9, 9, 0.62) 100%);
}
.showcase-overlay {
    position: absolute;
    left: 18px;
    right: 18px;
    bottom: 14px;
    z-index: 2;
    padding: 0;
    color: #fff;
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    justify-content: flex-end;
    pointer-events: none;
    text-align: left;
}
.showcase-overlay em {
    display: inline-block;
    margin-top: 6px;
    font-style: normal;
    font-size: 11px;
    letter-spacing: 1.2px;
    text-transform: uppercase;
    color: rgba(255,255,255,.82);
    transition: color .22s ease;
}
.showcase-overlay strong {
    display: block;
    font-size: 20px;
    line-height: 1.2;
    letter-spacing: .4px;
    text-transform: uppercase;
}
.showcase-card.is-mini {
    display: flex;
    flex-direction: column;
    color: #191919;
    background: transparent;
    border: none;
    box-shadow: none;
    border-radius: 0;
}
.showcase-card.is-mini::after {
    display: none;
}
.showcase-card.is-mini .showcase-media {
    width: 100%;
    height: 120px;
    border-radius: 18px;
    background: #f6f1e8;
}
.showcase-card.is-mini .showcase-overlay {
    position: static;
    min-height: 0;
    padding: 12px 8px 0;
    color: #191919;
    text-align: center;
    align-items: center;
}
.showcase-card.is-mini .showcase-overlay strong {
    width: 100%;
    min-height: 38px;
    font-size: 14px;
    line-height: 1.5;
    letter-spacing: .3px;
    text-align: center;
}
.showcase-card.is-mini .showcase-overlay em {
    display: none;
}
.showcase-card.is-mini:hover {
    transform: translateY(-2px);
    box-shadow: none;
}
.showcase-card:hover .showcase-overlay em {
    color: #d4a84f;
}
.home-banner-men { grid-area: men; min-height: 208px; }
.home-banner-women { grid-area: women; min-height: 208px; }
.home-banner-couple { grid-area: couple; min-height: 208px; }
.home-side-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 18px;
    align-content: start;
}
.home-policy {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 18px;
    margin-bottom: 34px;
}
.home-service-brand {
    margin-bottom: 34px;
    padding: 24px 22px 28px;
    background: linear-gradient(180deg, rgba(255,255,255,.92), rgba(251,247,240,.92));
    border: 1px solid #eadfce;
    border-radius: 28px;
    box-shadow: 0 18px 40px rgba(24,20,14,.05);
}
.service-brand-title {
    margin-bottom: 18px;
    text-align: center;
}
.service-brand-title h2 {
    margin: 0;
    font-size: 22px;
    letter-spacing: .8px;
    text-transform: uppercase;
    color: #5d6774;
}
.service-brand-title p {
    margin: 8px auto 0;
    max-width: 720px;
    color: #7a7062;
    line-height: 1.7;
}
.service-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 16px;
    margin-bottom: 26px;
}
.service-card {
    display: block;
    background: #fff;
    border: 1px solid #e8dac0;
    border-radius: 18px;
    padding: 14px 14px 16px;
    text-decoration: none;
    color: #2b2116;
    box-shadow: 0 10px 24px rgba(24,20,14,.05);
    transition: transform .2s ease, box-shadow .2s ease;
}
.service-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 16px 28px rgba(24,20,14,.08);
}
.service-card h3 {
    margin: 0 0 12px;
    text-align: center;
    font-size: 15px;
    line-height: 1.5;
    text-transform: uppercase;
    color: #6b5840;
}
.service-card img {
    width: 100%;
    height: 230px;
    object-fit: contain;
    display: block;
    margin: 0 auto 14px;
}
.service-card span {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 126px;
    padding: 10px 14px;
    border-radius: 999px;
    background: linear-gradient(135deg, #ad6f2f, #d49a3f);
    color: #fff;
    font-size: 13px;
    font-weight: 700;
}
.service-card-cta {
    text-align: center;
}
.brand-group {
    margin-top: 24px;
}
.brand-group h3 {
    margin: 0 0 14px;
    text-align: center;
    font-size: 15px;
    letter-spacing: .7px;
    text-transform: uppercase;
    color: #6b5840;
}
.brand-grid {
    display: grid;
    grid-template-columns: repeat(6, minmax(0, 1fr));
    gap: 10px;
    justify-items: stretch;
}
.brand-card {
    min-height: 72px;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 10px 14px;
    background: #fff;
    border: 1px solid #e6ddd1;
    border-radius: 12px;
    box-shadow: 0 8px 18px rgba(24,20,14,.04);
    transition: transform .2s ease, box-shadow .2s ease, border-color .2s ease;
}
.brand-card:hover {
    transform: translateY(-2px);
    border-color: #d9c8a8;
    box-shadow: 0 14px 24px rgba(24,20,14,.08);
}
.brand-card img {
    max-width: 100%;
    max-height: 36px;
    object-fit: contain;
    display: block;
    filter: grayscale(1);
    opacity: .92;
}
.brand-card:hover img {
    filter: grayscale(.15);
    opacity: 1;
}
.iconic-collections {
    margin-top: 30px;
    padding-top: 26px;
    border-top: 1px solid #eadfce;
}
.iconic-collections h3 {
    margin: 0 0 18px;
    text-align: center;
    font-size: 18px;
    letter-spacing: .8px;
    text-transform: uppercase;
    color: #5d6774;
}
.iconic-grid {
    display: grid;
    grid-template-columns: repeat(6, minmax(0, 1fr));
    gap: 14px;
}
.iconic-card {
    position: relative;
    display: block;
    min-height: 92px;
    overflow: hidden;
    border-radius: 16px;
    text-decoration: none;
    box-shadow: 0 12px 24px rgba(24,20,14,.08);
}
.iconic-card img {
    width: 100%;
    height: 100%;
    min-height: 92px;
    object-fit: cover;
    display: block;
    transition: transform .28s ease;
}
.iconic-card::after {
    content: "";
    position: absolute;
    inset: 0;
    background: linear-gradient(180deg, rgba(11,10,8,.12), rgba(11,10,8,.58));
}
.iconic-card span {
    position: absolute;
    left: 12px;
    right: 12px;
    bottom: 10px;
    z-index: 2;
    color: #fff;
    font-size: 13px;
    font-weight: 700;
    line-height: 1.35;
    text-transform: uppercase;
    letter-spacing: .5px;
}
.iconic-card:hover img {
    transform: scale(1.04);
}
.trending-searches {
    margin-top: 28px;
}
.trending-searches strong {
    display: block;
    margin-bottom: 14px;
    font-size: 16px;
    color: #5f5548;
}
.search-tag-grid {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
}
.search-tag {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 9px 12px;
    border: 1px dashed #bfb2a0;
    border-radius: 10px;
    background: rgba(255,255,255,.9);
    color: #6d6254;
    text-decoration: none;
    font-size: 13px;
    line-height: 1.3;
    transition: transform .18s ease, border-color .18s ease, color .18s ease, background .18s ease;
}
.search-tag:hover {
    transform: translateY(-1px);
    border-color: #9e8355;
    color: #3e3121;
    background: #fffaf1;
}
.policy-card {
    background: #fff;
    border: 1px solid #ece1d1;
    border-radius: 16px;
    padding: 18px 20px;
    display: flex;
    align-items: flex-start;
    gap: 14px;
    box-shadow: 0 12px 24px rgba(24,20,14,.05);
}
.policy-card i { font-size: 18px; color: #b7924a; margin-top: 4px; }
.policy-card strong { display: block; margin-bottom: 4px; }
.policy-card p { color: #6e6658; line-height: 1.6; font-size: 14px; }
.home-section { margin-bottom: 34px; }
.section-head {
    display: grid;
    grid-template-columns: 1fr;
    gap: 14px;
    margin-bottom: 22px;
    padding-top: 10px;
    text-align: center;
    position: relative;
}
.section-head::before {
    content: "";
    position: absolute;
    left: 0;
    right: 0;
    top: 0;
    height: 1px;
    background: linear-gradient(90deg, rgba(216, 204, 184, 0), rgba(216, 204, 184, 0.95) 12%, rgba(216, 204, 184, 0.95) 88%, rgba(216, 204, 184, 0));
}
.section-head h2 {
    font-size: 24px;
    letter-spacing: .8px;
    text-transform: uppercase;
    color: #5d6774;
}
.section-head p {
    color: #6e6658;
    max-width: 720px;
    margin: 0 auto;
    line-height: 1.7;
    display: none;
}
.home-grid,.home-categories {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 42px 28px;
}
.home-categories { margin-bottom: 34px; }
.category-card,.home-product-card {
    background: transparent;
    border: none;
    border-radius: 0;
    overflow: visible;
    text-decoration: none;
    color: #575757;
    box-shadow: none;
    transition: transform .25s ease;
}
.category-card:hover,.home-product-card:hover {
    transform: translateY(-4px);
}
.home-product-media {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
    min-height: 248px;
    padding: 14px 12px 8px;
    overflow: visible;
    background: transparent;
}
.home-product-content {
    padding: 0 10px 8px;
    background: transparent;
}
.category-card img,.home-product-card img {
    width: 100%;
    display: block;
    object-fit: contain;
    object-position: center center;
    position: relative;
    z-index: 1;
    filter: none;
}
.category-card img { height: 220px; }
.home-product-card img {
    height: 214px;
    margin: 0 auto;
}
.category-card-content,.home-product-content {
    text-align: center;
}
.category-card-content h3,.home-product-content h4 {
    margin-bottom: 10px;
    font-size: 12px;
    line-height: 1.5;
    font-weight: 500;
    color: #6a655d;
}
.home-product-content h4 {
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
    min-height: 56px;
}
.category-card-content p,.home-product-content p {
    color: #8b8479;
    line-height: 1.5;
    font-size: 12px;
}
.home-product-content p {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    min-height: 38px;
}
.home-price {
    margin-top: 10px;
    color: #5c574f;
    font-weight: 700;
    font-size: 16px;
    letter-spacing: .3px;
}
.home-newsletter {
    display: grid;
    grid-template-columns: 1fr auto;
    gap: 18px;
    align-items: center;
    background:
        radial-gradient(circle at top right, rgba(231,214,164,.22), transparent 24%),
        linear-gradient(135deg, #161616 0%, #261f17 55%, #372c20 100%);
    color: #fff;
    border-radius: 30px;
    padding: 32px;
    box-shadow: 0 24px 52px rgba(19,16,13,.16);
}
.home-newsletter h2 { margin-bottom: 8px; font-size: 30px; }
.home-newsletter p { color: rgba(255,255,255,.78); line-height: 1.8; }
.newsletter-form { display: flex; gap: 10px; flex-wrap: wrap; justify-content: flex-end; }
.newsletter-form input {
    min-width: 260px;
    padding: 14px 16px;
    border: none;
    border-radius: 999px;
    outline: none;
}
.newsletter-form button {
    padding: 14px 18px;
    border: none;
    border-radius: 999px;
    background: #e7d6a4;
    color: #141414;
    font-weight: 800;
    cursor: pointer;
}
@media (max-width: 1100px) {
    .home-newsletter { grid-template-columns: 1fr; }
    .home-quick-menu { grid-template-columns: repeat(4, minmax(0, 1fr)); }
    .home-banner-featured,
    .home-banner-mini-row { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    .service-grid { grid-template-columns: 1fr; }
    .brand-grid { grid-template-columns: repeat(4, minmax(0, 1fr)); }
    .iconic-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); }
    .home-banner-stack {
        grid-template-areas:
            "men women"
            "couple couple";
    }
    .home-grid,.home-categories,.home-policy { grid-template-columns: repeat(2, 1fr); }
}
@media (max-width: 760px) {
    .home-shell { width: min(1280px, calc(100% - 24px)); margin-top: 18px; }
    .home-banner-featured,
    .home-banner-mini-row,
    .home-banner-stack { grid-template-columns: 1fr; }
    .home-banner-stack {
        grid-template-areas:
            "men"
            "women"
            "couple";
    }
    .home-quick-menu { grid-template-columns: repeat(3, minmax(0, 1fr)); }
    .home-grid,.home-categories,.home-policy { grid-template-columns: 1fr; }
    .brand-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    .iconic-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    .home-hero-banner,
    .home-hero-banner img { min-height: 280px; }
    .home-banner-main,
    .home-banner-men,
    .home-banner-women,
    .home-banner-couple { min-height: 240px; }
    .home-banner-main { aspect-ratio: auto; }
    .showcase-card.is-mini .showcase-media { height: 132px; }
    .home-hero-overlay strong { font-size: 26px; }
    .showcase-overlay strong { font-size: 22px; }
    .section-head { text-align: center; }
    .home-newsletter { padding: 24px; }
    .home-service-brand { padding: 20px 16px 24px; }
    .service-card img { height: 200px; }
    .home-product-media { min-height: 226px; padding: 14px 10px 8px; }
    .newsletter-form { justify-content: stretch; }
    .newsletter-form input { min-width: 100%; }
    .home-product-card img { height: 188px; }
    .home-product-content h4,
    .home-product-content p { min-height: 0; }
}
</style>

<div class="home-shell">
    <section class="home-showcase">
        <a class="home-hero-banner" href="?ctrl=product&act=list&type=watch">
            <img src="public/img/banner_dongho.png" alt="Bộ sưu tập đồng hồ LUXORA">
            <div class="home-hero-overlay">
                <strong>Bộ sưu tập đồng hồ mới</strong>
                <em>Xem ngay</em>
            </div>
        </a>
    </section>

    <section class="home-quick-menu">
        <a class="home-quick-item" href="?ctrl=product&act=search&keyword=xa cu">
            <span class="home-quick-icon"><i class="fa-solid fa-certificate"></i></span>
            <span>Đồng hồ xà cừ</span>
        </a>
        <a class="home-quick-item" href="?ctrl=product&act=search&keyword=Limited">
            <span class="home-quick-icon"><i class="fa-solid fa-star"></i></span>
            <span>Phiên bản giới hạn</span>
        </a>
        <a class="home-quick-item" href="?ctrl=product&act=search&keyword=sieu mong">
            <span class="home-quick-icon"><i class="fa-solid fa-grip-lines"></i></span>
            <span>Đồng hồ siêu mỏng</span>
        </a>
        <a class="home-quick-item" href="?ctrl=product&act=search&keyword=Skeleton">
            <span class="home-quick-icon"><i class="fa-solid fa-gears"></i></span>
            <span>Đồng hồ Skeleton</span>
        </a>
        <a class="home-quick-item" href="?ctrl=product&act=search&keyword=vang 18k">
            <span class="home-quick-icon"><i class="fa-solid fa-medal"></i></span>
            <span>Đồng hồ vàng 18k</span>
        </a>
        <a class="home-quick-item" href="?ctrl=product&act=search&keyword=da quy">
            <span class="home-quick-icon"><i class="fa-solid fa-gem"></i></span>
            <span>Đá quý - Vật liệu hiếm</span>
        </a>
        <a class="home-quick-item" href="?ctrl=product&act=search&keyword=Hirsch">
            <span class="home-quick-icon"><i class="fa-solid fa-layer-group"></i></span>
            <span>Dây da Hirsch</span>
        </a>
        <a class="home-quick-item" href="?ctrl=product&act=search&keyword=kim cuong">
            <span class="home-quick-icon"><i class="fa-solid fa-crown"></i></span>
            <span>Đồng hồ kim cương</span>
        </a>
        <a class="home-quick-item" href="?ctrl=product&act=search&keyword=Vi da">
            <span class="home-quick-icon"><i class="fa-solid fa-wallet"></i></span>
            <span>Ví da thật</span>
        </a>
        <a class="home-quick-item" href="?ctrl=product&act=search&keyword=Day da">
            <span class="home-quick-icon"><i class="fa-solid fa-bandage"></i></span>
            <span>Dây da thật</span>
        </a>
        <a class="home-quick-item" href="?ctrl=product&act=list&type=jewelry">
            <span class="home-quick-icon"><i class="fa-solid fa-ring"></i></span>
            <span>Trang sức nổi bật</span>
        </a>
        <a class="home-quick-item" href="?ctrl=product&act=list&type=jewelry">
            <span class="home-quick-icon"><i class="fa-solid fa-briefcase"></i></span>
            <span>Phụ kiện cao cấp</span>
        </a>
    </section>

    <section class="home-showcase">
        <div class="home-banner-grid">
            <div class="home-banner-featured">
                <a class="showcase-card home-banner-main" href="?ctrl=product&act=list&type=watch">
                    <div class="showcase-media">
                        <img src="public/img/BSTnew.jpg" alt="Bộ sưu tập mới">
                    </div>
                    <div class="showcase-overlay">
                        <strong>Bộ sưu tập mới</strong>
                        <em>Xem ngay</em>
                    </div>
                </a>

                <div class="home-banner-stack">
                    <a class="showcase-card home-banner-men" href="?ctrl=product&act=list&type=men">
                        <div class="showcase-media">
                            <img src="public/img/bannernam.jpg" alt="Nam">
                        </div>
                        <div class="showcase-overlay">
                            <strong>Nam</strong>
                            <em>Xem ngay</em>
                        </div>
                    </a>
                    <a class="showcase-card home-banner-women" href="?ctrl=product&act=list&type=women">
                        <div class="showcase-media">
                            <img src="public/img/bannernu.jpg" alt="Nữ">
                        </div>
                        <div class="showcase-overlay">
                            <strong>Nữ</strong>
                            <em>Xem ngay</em>
                        </div>
                    </a>
                    <a class="showcase-card home-banner-couple" href="?ctrl=product&act=search&keyword=cap%20doi">
                        <div class="showcase-media">
                            <img src="public/img/bannercapdoi.jpg" alt="Đồng hồ đôi">
                        </div>
                        <div class="showcase-overlay">
                            <strong>Đồng hồ đôi</strong>
                            <em>Xem ngay</em>
                        </div>
                    </a>
                </div>
            </div>

            <div class="home-banner-mini-row">
                <a class="showcase-card is-mini" href="?ctrl=product&act=list&type=men">
                    <div class="showcase-media">
                        <img src="public/img/BSTnam.jpg" alt="BST đồng hồ nam hot">
                    </div>
                    <div class="showcase-overlay">
                        <strong>BST đồng hồ nam hot</strong>
                        <em>Xem ngay</em>
                    </div>
                </a>
                <a class="showcase-card is-mini" href="?ctrl=product&act=list&type=women">
                    <div class="showcase-media">
                        <img src="public/img/BSTnu.jpg" alt="BST đồng hồ nữ đẹp">
                    </div>
                    <div class="showcase-overlay">
                        <strong>BST đồng hồ nữ đẹp</strong>
                        <em>Xem ngay</em>
                    </div>
                </a>
                <a class="showcase-card is-mini" href="?ctrl=product&act=list&type=watch">
                    <div class="showcase-media">
                        <img src="public/img/BSTdeotay.jpg" alt="Đồng hồ đeo tay mới về">
                    </div>
                    <div class="showcase-overlay">
                        <strong>Đồng hồ đeo tay mới về</strong>
                        <em>Xem ngay</em>
                    </div>
                </a>
                <a class="showcase-card is-mini" href="?ctrl=product&act=list&type=jewelry">
                    <div class="showcase-media">
                        <img src="public/img/BSTtrangsuc.jpg" alt="Các mẫu trang sức mới về">
                    </div>
                    <div class="showcase-overlay">
                        <strong>Các mẫu trang sức mới về</strong>
                        <em>Xem ngay</em>
                    </div>
                </a>
            </div>
        </div>
    </section>

    <section class="home-policy">
        <div class="policy-card">
            <i class="fa-solid fa-certificate"></i>
            <div>
                <strong>Hàng chính hãng</strong>
                <p>Tuyển chọn đồng hồ và phụ kiện theo định hướng cao cấp, trình bày rõ ràng và dễ so sánh.</p>
            </div>
        </div>
        <div class="policy-card">
            <i class="fa-solid fa-truck-fast"></i>
            <div>
                <strong>Giao nhanh toàn quốc</strong>
                <p>Thông tin, hình ảnh và bố cục được sắp xếp theo phong cách của một website bán hàng chuyên nghiệp.</p>
            </div>
        </div>
        <div class="policy-card">
            <i class="fa-solid fa-shield-heart"></i>
            <div>
                <strong>Bảo hành tại cửa hàng</strong>
                <p>Tông màu sáng, thẻ nội dung sạch và kiểu chữ rõ ràng giúp tổng thể cao cấp hơn.</p>
            </div>
        </div>
    </section>

    <section class="home-section">
        <div class="section-head">
            <div><h2>Đồng Hồ Nam Bán Chạy</h2></div>
            <p>Những mẫu đồng hồ nam nổi bật được chọn lọc cho phong cách lịch lãm và hiện đại.</p>
        </div>
        <div class="home-grid">
            <?php foreach (($bestSeller ?? []) as $sp): ?>
                <a class="home-product-card" href="?ctrl=product&act=detail&id=<?= $sp['san_pham_id'] ?>">
                    <div class="home-product-media">
                        <img src="public/img/<?= htmlspecialchars($sp['hinh_anh']) ?>" alt="<?= htmlspecialchars($sp['ten_san_pham']) ?>">
                    </div>
                    <div class="home-product-content">
                        <h4><?= htmlspecialchars($sp['ten_san_pham']) ?></h4>
                        <p><?= htmlspecialchars(mb_strimwidth($sp['mo_ta'] ?? 'Dong ho nam cao cap tai LUXORA.', 0, 95, '...')) ?></p>
                        <div class="home-price"><?= number_format($sp['gia'] ?? 0, 0, ',', '.') ?> đ</div>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="home-section">
        <div class="section-head">
            <div><h2>Đồng Hồ Nữ Bán Chạy</h2></div>
            <p>Những thiết kế đồng hồ nữ tinh tế, thanh lịch và dễ phối trong nhiều hoàn cảnh sử dụng.</p>
        </div>
        <div class="home-grid">
            <?php foreach (($watchCollections ?? []) as $sp): ?>
                <a class="home-product-card" href="?ctrl=product&act=detail&id=<?= $sp['san_pham_id'] ?>">
                    <div class="home-product-media">
                        <img src="public/img/<?= htmlspecialchars($sp['hinh_anh']) ?>" alt="<?= htmlspecialchars($sp['ten_san_pham']) ?>">
                    </div>
                    <div class="home-product-content">
                        <h4><?= htmlspecialchars($sp['ten_san_pham']) ?></h4>
                        <p><?= htmlspecialchars(mb_strimwidth($sp['mo_ta'] ?? 'Dong ho nu thanh lich tai LUXORA.', 0, 95, '...')) ?></p>
                        <div class="home-price"><?= number_format($sp['gia'] ?? 0, 0, ',', '.') ?> đ</div>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="home-section">
        <div class="section-head">
            <div><h2>Trang Sức Thời Trang</h2></div>
            <p>Danh mục trang sức thời trang được trình bày theo cùng một nhịp hình ảnh sáng và gọn.</p>
        </div>
        <div class="home-grid">
            <?php foreach (($jewelryCollections ?? []) as $sp): ?>
                <a class="home-product-card" href="?ctrl=product&act=detail&id=<?= $sp['san_pham_id'] ?>">
                    <div class="home-product-media">
                        <img src="public/img/<?= htmlspecialchars($sp['hinh_anh']) ?>" alt="<?= htmlspecialchars($sp['ten_san_pham']) ?>">
                    </div>
                    <div class="home-product-content">
                        <h4><?= htmlspecialchars($sp['ten_san_pham']) ?></h4>
                        <p><?= htmlspecialchars(mb_strimwidth($sp['mo_ta'] ?? 'Trang suc duoc chon loc theo phong cach hien dai.', 0, 95, '...')) ?></p>
                        <div class="home-price"><?= number_format($sp['gia'] ?? 0, 0, ',', '.') ?> đ</div>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="home-section">
        <div class="section-head">
            <div><h2>Đồ Da Thật Cao Cấp</h2></div>
            <p>Nhóm lựa chọn cao cấp với mức giá dễ tiếp cận, phù hợp cho phong cách sang trọng thường ngày.</p>
        </div>
        <div class="home-grid">
            <?php foreach (($luxoraSelections ?? []) as $sp): ?>
                <a class="home-product-card" href="?ctrl=product&act=detail&id=<?= $sp['san_pham_id'] ?>">
                    <div class="home-product-media">
                        <img src="public/img/<?= htmlspecialchars($sp['hinh_anh']) ?>" alt="<?= htmlspecialchars($sp['ten_san_pham']) ?>">
                    </div>
                    <div class="home-product-content">
                        <h4><?= htmlspecialchars($sp['ten_san_pham']) ?></h4>
                        <p><?= htmlspecialchars(mb_strimwidth($sp['mo_ta'] ?? 'Lua chon cao cap danh cho phong cach hoan thien hon moi ngay.', 0, 95, '...')) ?></p>
                        <div class="home-price"><?= number_format($sp['gia'] ?? 0, 0, ',', '.') ?> đ</div>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="home-service-brand">
        <div class="service-brand-title">
            <h2>Dịch Vụ Và Thương Hiệu Nổi Bật</h2>
            <p>Khám phá các dịch vụ chuyên sâu cùng hệ thương hiệu đồng hồ, trang sức và phụ kiện đang có mặt tại LUXORA.</p>
        </div>

        <div class="service-grid">
            <a class="service-card" href="?ctrl=page&act=dichVuSuaChuaDongHo">
                <h3>Dịch vụ sửa chữa đồng hồ</h3>
                <img src="public/img/dichvu1.png" alt="Dịch vụ sửa chữa đồng hồ">
                <div class="service-card-cta"><span>Tìm hiểu ngay</span></div>
            </a>
            <a class="service-card" href="?ctrl=page&act=dichVuInLogoKhacLaser">
                <h3>Dịch vụ in logo khắc laser</h3>
                <img src="public/img/dichvu2.png" alt="Dịch vụ in logo khắc laser">
                <div class="service-card-cta"><span>Liên hệ ngay</span></div>
            </a>
            <a class="service-card" href="?ctrl=page&act=dichVuKhachHangDoanhNghiep">
                <h3>Dịch vụ khách hàng doanh nghiệp</h3>
                <img src="public/img/dichvu3.png" alt="Dịch vụ khách hàng doanh nghiệp">
                <div class="service-card-cta"><span>Liên hệ ngay</span></div>
            </a>
        </div>

        <?php
        // Lấy danh sách thương hiệu từ database
        include_once "./Models/Database.php";
        $db = new Database();
        $brandsData = $db->query("SELECT MaTH, TenTH FROM thuong_hieu ORDER BY TenTH ASC");
        
        // Map brand name to brand ID
        $brandMap = [];
        foreach ($brandsData as $brand) {
            $brandMap[strtolower($brand['TenTH'])] = $brand['MaTH'];
        }
        ?>

        <div class="brand-group">
            <h3>Thương Hiệu Đồng Hồ Nổi Tiếng</h3>
            <div class="brand-grid">
                <a class="brand-card" href="?ctrl=product&act=search&brand=<?= $brandMap['koi'] ?? '' ?>"><img src="public/img/LogoL.jpg" alt="LUXORA"></a>
                <a class="brand-card" href="?ctrl=product&act=search&brand=<?= $brandMap['casio'] ?? '' ?>"><img src="public/img/logo_casio.png" alt="Casio"></a>
                <a class="brand-card" href="?ctrl=product&act=search&brand=<?= $brandMap['orient'] ?? '' ?>"><img src="public/img/logo_orient.png" alt="Orient"></a>
                <a class="brand-card" href="?ctrl=product&act=search&brand=<?= $brandMap['citizen'] ?? '' ?>"><img src="public/img/logo_citizen.png" alt="Citizen"></a>
                <a class="brand-card" href="?ctrl=product&act=search&brand=<?= $brandMap['daniel wellington'] ?? '' ?>"><img src="public/img/logo_danielwellington.png" alt="Daniel Wellington"></a>
                <a class="brand-card" href="?ctrl=product&act=search&brand=<?= $brandMap['fossil'] ?? '' ?>"><img src="public/img/logo_fossil.png" alt="Fossil"></a>
                <a class="brand-card" href="?ctrl=product&act=search&brand=<?= $brandMap['seiko'] ?? '' ?>"><img src="public/img/logo_seiko.png" alt="Seiko"></a>
                <a class="brand-card" href="?ctrl=product&act=search&brand=<?= $brandMap['tissot'] ?? '' ?>"><img src="public/img/logo_tissot.png" alt="Tissot"></a>
                <a class="brand-card" href="?ctrl=product&act=search&brand=<?= $brandMap['omega'] ?? '' ?>"><img src="public/img/logo_omega.png" alt="Omega"></a>
                <a class="brand-card" href="?ctrl=product&act=search&brand=<?= $brandMap['rolex'] ?? '' ?>"><img src="public/img/logo_rolex.png" alt="Rolex"></a>
                <a class="brand-card" href="?ctrl=product&act=search&brand=<?= $brandMap['cartier'] ?? '' ?>"><img src="public/img/logo_Cartier.png" alt="Cartier"></a>
                <a class="brand-card" href="?ctrl=product&act=search&brand=<?= $brandMap['longines'] ?? '' ?>"><img src="public/img/logo_longines.png" alt="Longines"></a>
            </div>
        </div>

        <div class="brand-group">
            <h3>Thương Hiệu Đồng Hồ Cao Cấp Thụy Sỹ</h3>
            <div class="brand-grid">
                <a class="brand-card" href="?ctrl=product&act=search&brand=Titoni"><img src="public/img/logo_tissot.png" alt="Titoni"></a>
                <a class="brand-card" href="?ctrl=product&act=search&brand=Doxa"><img src="public/img/logo_longines.png" alt="Doxa"></a>
                <a class="brand-card" href="?ctrl=product&act=search&brand=Certina"><img src="public/img/logo_omega.png" alt="Certina"></a>
                <a class="brand-card" href="?ctrl=product&act=search&brand=Longines"><img src="public/img/logo_longines.png" alt="Longines"></a>
                <a class="brand-card" href="?ctrl=product&act=search&brand=<?= $brandMap['omega'] ?? '' ?>"><img src="public/img/logo_omega.png" alt="Omega"></a>
                <a class="brand-card" href="?ctrl=product&act=search&brand=<?= $brandMap['rolex'] ?? '' ?>"><img src="public/img/logo_rolex.png" alt="Rolex"></a>
            </div>
        </div>

        <div class="brand-group">
            <h3>Thương Hiệu Trang Sức Và Phụ Kiện</h3>
            <div class="brand-grid">
                <a class="brand-card" href="?ctrl=product&act=search&brand=<?= $brandMap['pnj'] ?? '' ?>"><img src="public/img/logo_pnj.png" alt="PNJ"></a>
                <a class="brand-card" href="?ctrl=product&act=search&brand=<?= $brandMap['doji'] ?? '' ?>"><img src="public/img/logo_doji.png" alt="DOJI"></a>
                <a class="brand-card" href="?ctrl=product&act=search&brand=<?= $brandMap['sjc'] ?? '' ?>"><img src="public/img/logo_sjc.png" alt="SJC"></a>
                <a class="brand-card" href="?ctrl=product&act=search&brand=<?= $brandMap['tiffany'] ?? '' ?>"><img src="public/img/logo_tiffany&co.png" alt="Tiffany & Co"></a>
                <a class="brand-card" href="?ctrl=product&act=search&brand=<?= $brandMap['daniel wellington'] ?? '' ?>"><img src="public/img/logo_danielwellington.png" alt="Daniel Wellington Jewelry"></a>
                <a class="brand-card" href="?ctrl=product&act=search&brand=<?= $brandMap['hirsch'] ?? '' ?>"><img src="public/img/LogoL.jpg" alt="Hirsch"></a>
            </div>
        </div>

        <div class="iconic-collections">
            <h3>Bộ Sưu Tập Mang Tính Biểu Tượng</h3>
            <div class="iconic-grid">
                <a class="iconic-card" href="?ctrl=product&act=search&keyword=Titoni Airmaster">
                    <img src="public/img/titoni(1).jpg" alt="Titoni Airmaster">
                    <span>Titoni Airmaster</span>
                </a>
                <a class="iconic-card" href="?ctrl=product&act=search&keyword=Titoni Space Star">
                    <img src="public/img/BSTStarti.jpg" alt="BST Titoni Starti">
                    <span>BST Titoni Starti</span>
                </a>
                <a class="iconic-card" href="?ctrl=product&act=search&keyword=KOI Tank">
                    <img src="public/img/KOI(1).jpg" alt="KOI Tank">
                    <span>KOI Tank</span>
                </a>
                <a class="iconic-card" href="?ctrl=product&act=search&keyword=KOI Noble">
                    <img src="public/img/KOI(2).jpg" alt="KOI Noble">
                    <span>KOI Noble</span>
                </a>
                <a class="iconic-card" href="?ctrl=product&act=search&keyword=Seiko Presage">
                    <img src="public/img/seiko(1).jpg" alt="Seiko Presage">
                    <span>Seiko Presage</span>
                </a>
                <a class="iconic-card" href="?ctrl=product&act=search&keyword=KOI Moon Phase">
                    <img src="public/img/KOI(3).jpg" alt="KOI Moon Phase">
                    <span>KOI Moon Phase</span>
                </a>
                <a class="iconic-card" href="?ctrl=product&act=search&keyword=Titoni Cosmo">
                    <img src="public/img/titoni(3).jpg" alt="Titoni Cosmo">
                    <span>Titoni Cosmo</span>
                </a>
                <a class="iconic-card" href="?ctrl=product&act=search&keyword=Citizen Tsuyosa">
                    <img src="public/img/citizen(1).jpg" alt="Citizen Tsuyosa">
                    <span>Citizen Tsuyosa</span>
                </a>
                <a class="iconic-card" href="?ctrl=product&act=search&keyword=Mathey-Tissot">
                    <img src="public/img/mathey(1).jpg" alt="Mathey-Tissot">
                    <span>Mathey-Tissot Classic</span>
                </a>
                <a class="iconic-card" href="?ctrl=product&act=search&keyword=Mathey-Tissot Heritage">
                    <img src="public/img/mathey(2).jpg" alt="Mathey-Tissot Heritage">
                    <span>Mathey-Tissot Heritage</span>
                </a>
                <a class="iconic-card" href="?ctrl=product&act=search&keyword=Chronograph">
                    <img src="public/img/nam(1).jpg" alt="Chronograph">
                    <span>Chronograph Black Steel</span>
                </a>
                <a class="iconic-card" href="?ctrl=product&act=search&keyword=Open Heart">
                    <img src="public/img/nam(4).jpg" alt="Open Heart">
                    <span>Open Heart Dark Dial</span>
                </a>
            </div>

            <div class="trending-searches">
                <strong>Tìm kiếm nhiều:</strong>
                <div class="search-tag-grid">
                    <a class="search-tag" href="?ctrl=product&act=search&keyword=Orient nu">Orient nữ</a>
                    <a class="search-tag" href="?ctrl=product&act=search&keyword=Orient nam">Orient nam</a>
                    <a class="search-tag" href="?ctrl=product&act=search&keyword=Orient Bambino">Orient Bambino</a>
                    <a class="search-tag" href="?ctrl=product&act=search&keyword=Orient SK">Orient SK</a>
                    <a class="search-tag" href="?ctrl=product&act=search&keyword=Orient Star">Orient Star</a>
                    <a class="search-tag" href="?ctrl=product&act=search&keyword=Seiko 5">Seiko 5</a>
                    <a class="search-tag" href="?ctrl=product&act=search&keyword=Seiko Presage">Seiko Presage</a>
                    <a class="search-tag" href="?ctrl=product&act=search&keyword=Seiko Prospex">Seiko Prospex</a>
                    <a class="search-tag" href="?ctrl=product&act=search&keyword=Seiko Automatic">Seiko Automatic</a>
                    <a class="search-tag" href="?ctrl=product&act=search&keyword=Seiko nam">Seiko nam</a>
                    <a class="search-tag" href="?ctrl=product&act=search&keyword=Nam automatic">Nam automatic</a>
                    <a class="search-tag" href="?ctrl=product&act=search&keyword=Nam day da">Nam dây da</a>
                    <a class="search-tag" href="?ctrl=product&act=search&keyword=Nam day kim loai">Nam dây kim loại</a>
                    <a class="search-tag" href="?ctrl=product&act=search&keyword=Nam mat vuong">Nam mặt vuông</a>
                    <a class="search-tag" href="?ctrl=product&act=search&keyword=Nam the thao">Nam thể thao</a>
                    <a class="search-tag" href="?ctrl=product&act=search&keyword=Quartz nu">Quartz nữ</a>
                    <a class="search-tag" href="?ctrl=product&act=search&keyword=Nu day da">Nữ dây da</a>
                    <a class="search-tag" href="?ctrl=product&act=search&keyword=Nu mat vuong">Nữ mặt vuông</a>
                    <a class="search-tag" href="?ctrl=product&act=search&keyword=Nu mat chu nhat">Nữ mặt chữ nhật</a>
                    <a class="search-tag" href="?ctrl=product&act=search&keyword=The thao nu">Thể thao nữ</a>
                    <a class="search-tag" href="?ctrl=product&act=search&keyword=Citizen nam">Citizen nam</a>
                    <a class="search-tag" href="?ctrl=product&act=search&keyword=Citizen nu">Citizen nữ</a>
                    <a class="search-tag" href="?ctrl=product&act=search&keyword=Citizen Eco-Drive">Citizen Eco-Drive</a>
                    <a class="search-tag" href="?ctrl=product&act=search&keyword=Citizen Automatic">Citizen Automatic</a>
            <button type="submit">Đăng ký</button>
        </form>
    </section>
</div>

<!-- Brand Products Display Section -->
<section id="brandProducts" style="display: none;">
    <div class="brand-products-container">
        <div class="brand-products-content">
            <div class="brand-products-header">
                <h2 id="brandTitle">S\u1ea3n ph\u1ea9m th\u01b0\u01a1ng hi\u1ec7u</h2>
                <button id="closeBrandProducts" class="close-btn">
                    <i class="fa-solid fa-times"></i>
                </button>
            </div>
            <div class="brand-products-content-inner">
                <div id="loadingSpinner" class="loading-spinner" style="display: none;">
                    <i class="fa-solid fa-spinner fa-spin"></i>
                    <span>\u0110ang t\u1ea3i s\u1ea3n ph\u1ea9m...</span>
                </div>
                <div id="brandProductsGrid" class="products-grid">
                    <!-- Products will be loaded here -->
                </div>
            </div>
        </div>
    </div>
</section>

<style>
.brand-products-container {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.8);
    z-index: 9999;
    display: flex;
    align-items: center;
    justify-content: center;
}

.brand-products-content {
    background: white;
    border-radius: 20px;
    padding: 40px;
    max-width: 1200px;
    width: 90%;
    max-height: 80vh;
    overflow-y: auto;
    position: relative;
}

.brand-products-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
    padding-bottom: 20px;
    border-bottom: 2px solid #f0f0f0;
}

.brand-products-header h2 {
    margin: 0;
    font-size: 28px;
    color: #1a1a1a;
}

.close-btn {
    background: #b13f25;
    color: white;
    border: none;
    border-radius: 50%;
    width: 40px;
    height: 40px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: background 0.3s ease;
}

.close-btn:hover {
    background: #8b2f1c;
}

.loading-spinner {
    text-align: center;
    padding: 40px;
    color: #666;
}

.loading-spinner i {
    font-size: 24px;
    margin-bottom: 10px;
    display: block;
}

.products-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 24px;
}

.product-card {
    background: white;
    border: 1px solid #e5e7eb;
    border-radius: 16px;
    overflow: hidden;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    text-decoration: none;
    color: inherit;
    display: block;
}

.product-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
}

.product-image {
    height: 200px;
    background: #f8f9fa;
    position: relative;
    overflow: hidden;
}

.product-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.product-info {
    padding: 20px;
}

.product-brand {
    font-size: 12px;
    color: #b13f25;
    font-weight: 700;
    text-transform: uppercase;
    margin-bottom: 8px;
}

.product-name {
    font-size: 16px;
    font-weight: 700;
    line-height: 1.4;
    margin-bottom: 12px;
    color: #1a1a1a;
}

.product-price {
    font-size: 18px;
    font-weight: 800;
    color: #1a1a1a;
}

@media (max-width: 768px) {
    .brand-products-content {
        width: 95%;
        padding: 20px;
    }
    
    .products-grid {
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        gap: 16px;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Add click event to all brand cards
    const brandCards = document.querySelectorAll('.brand-card');
    const brandProductsSection = document.getElementById('brandProducts');
    const brandTitle = document.getElementById('brandTitle');
    const brandProductsGrid = document.getElementById('brandProductsGrid');
    const loadingSpinner = document.getElementById('loadingSpinner');
    const closeBtn = document.getElementById('closeBrandProducts');
    
    brandCards.forEach(card => {
        card.addEventListener('click', function(e) {
            e.preventDefault();
            
            // Extract brand name from href or img alt
            const href = this.getAttribute('href');
            const brandMatch = href.match(/brand=([^&]+)/);
            let brandName = '';
            
            if (brandMatch) {
                brandName = decodeURIComponent(brandMatch[1]);
                // If it's a numeric ID, use the alt text instead
                if (/^\d+$/.test(brandName)) {
                    brandName = this.querySelector('img').alt;
                }
            } else {
                brandName = this.querySelector('img').alt;
            }
            
            if (brandName) {
                showBrandProducts(brandName);
            }
        });
    });
    
    // Close button functionality
    closeBtn.addEventListener('click', function() {
        hideBrandProducts();
    });
    
    // Close on background click
    brandProductsSection.addEventListener('click', function(e) {
        if (e.target === brandProductsSection) {
            hideBrandProducts();
        }
    });
    
    // Close on ESC key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            hideBrandProducts();
        }
    });
    
    function showBrandProducts(brandName) {
        // Update title
        brandTitle.textContent = `S\u1ea3n ph\u1ea9m ${brandName}`;
        
        // Show loading spinner
        brandProductsSection.style.display = 'flex';
        loadingSpinner.style.display = 'block';
        brandProductsGrid.style.display = 'none';
        
        // Fetch products via AJAX
        fetch(`?ctrl=product&act=search&brand=${encodeURIComponent(brandName)}`, {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.text())
        .then(html => {
            // Parse the HTML to extract products
            const parser = new DOMParser();
            const doc = parser.parseFromString(html, 'text/html');
            const products = doc.querySelectorAll('.products-grid .product-card');
            
            if (products.length > 0) {
                // Clear and populate products grid
                brandProductsGrid.innerHTML = '';
                products.forEach(product => {
                    brandProductsGrid.appendChild(product.cloneNode(true));
                });
                
                // Hide loading and show products
                loadingSpinner.style.display = 'none';
                brandProductsGrid.style.display = 'grid';
            } else {
                // No products found
                loadingSpinner.innerHTML = '<i class="fa-solid fa-exclamation-circle"></i><span>Kh\u00f4ng t\u00ecm th\u1ea5y s\u1ea3n ph\u1ea9m n\u00e0o cho th\u01b0\u01a1ng hi\u1ec7u n\u00e0y</span>';
            }
        })
        .catch(error => {
            console.error('Error fetching products:', error);
            loadingSpinner.innerHTML = '<i class="fa-solid fa-exclamation-triangle"></i><span>C\u00f3 l\u1ed7i x\u1ea3y ra, vui l\u00f2ng th\u1eed l\u1ea1i</span>';
        });
    }
    
    function hideBrandProducts() {
        brandProductsSection.style.display = 'none';
        loadingSpinner.style.display = 'none';
        brandProductsGrid.innerHTML = '';
    }
});
</script>
