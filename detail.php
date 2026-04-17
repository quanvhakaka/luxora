<style>
.product-page{
    width:min(1280px,calc(100% - 40px));
    margin:24px auto 0;
}
.breadcrumb{
    display:flex;
    flex-wrap:wrap;
    align-items:center;
    gap:10px;
    font-size:13px;
    color:#7a705f;
    margin-bottom:16px;
}
.breadcrumb a{color:inherit;text-decoration:none}
.breadcrumb a:hover{text-decoration:underline}
.product-hero{
    display:grid;
    grid-template-columns:minmax(0,1fr) minmax(0,1fr);
    gap:28px;
    align-items:start;
    margin-bottom:28px;
}
.panel{
    background:rgba(255,255,255,.92);
    border:1px solid #ece1d1;
    border-radius:28px;
    box-shadow:0 18px 44px rgba(24,20,14,.07);
}
.gallery{padding:22px}
.gallery-main{
    border-radius:22px;
    overflow:hidden;
    background:#f7f3ed;
    border:1px solid rgba(231,225,209,.9);
}
.gallery-main img{
    width:100%;
    height:560px;
    object-fit:contain;
    display:block;
    background:#fff;
}
.thumbs{
    display:flex;
    gap:10px;
    margin-top:14px;
    flex-wrap:wrap;
}
.thumb{
    width:70px;
    height:56px;
    border-radius:16px;
    overflow:hidden;
    border:1px solid #ece1d1;
    background:#fff;
    cursor:pointer;
    padding:0;
    display:inline-flex;
    align-items:center;
    justify-content:center;
    transition:transform .2s ease, box-shadow .2s ease, border-color .2s ease;
}
.thumb img{width:100%;height:100%;object-fit:cover;display:block}
.thumb:hover{transform:translateY(-2px);box-shadow:0 12px 26px rgba(24,20,14,.10)}
.thumb.is-active{border-color:#151515}
.thumb-video{
    font-weight:800;
    letter-spacing:.6px;
    font-size:12px;
    color:#151515;
    text-decoration:none;
    background:linear-gradient(135deg,#fff7ea,#fff);
}
.info{padding:28px}
.brand{
    font-weight:900;
    letter-spacing:2px;
    font-size:14px;
    color:#1f1a14;
    text-transform:uppercase;
}
.title{margin:10px 0 10px;font-size:28px;line-height:1.25;color:#151515}
.subtitle{color:#7a705f;line-height:1.7;font-size:13px;margin:0 0 12px}
.sku{display:flex;flex-wrap:wrap;gap:10px;margin:12px 0 14px}
.pill{
    display:inline-flex;
    align-items:center;
    gap:8px;
    padding:9px 12px;
    border-radius:999px;
    background:#faf6ef;
    border:1px solid #ece1d1;
    color:#695f50;
    font-size:13px;
}
.price-box{
    margin:14px 0 12px;
    padding:16px 18px;
    border-radius:22px;
    background:linear-gradient(135deg,#fff7ea,#fff);
    border:1px solid #f0dec2;
}
.price-old{text-decoration:line-through;color:#8a8376;margin-right:12px;font-size:16px}
.price-new{color:#b13f25;font-size:28px;font-weight:900}
.color-picker{margin-top:14px}
.color-picker h4{margin:0 0 10px;font-size:15px;color:#201a14;letter-spacing:.6px}
.color-list{display:flex;flex-wrap:wrap;gap:10px}
.color-btn{
    width:44px;
    height:44px;
    border-radius:14px;
    border:1px solid #decfb6;
    background:#fff;
    cursor:pointer;
    display:inline-flex;
    align-items:center;
    justify-content:center;
    transition:transform .18s ease, box-shadow .18s ease, border-color .18s ease;
    position:relative;
}
.color-btn::before{
    content:"";
    width:22px;
    height:22px;
    border-radius:999px;
    background: var(--swatch, #e5e7eb);
    border:1px solid rgba(0,0,0,.08);
    box-shadow: inset 0 0 0 2px rgba(255,255,255,.6);
}
.color-btn:hover{transform:translateY(-1px);box-shadow:0 12px 24px rgba(24,20,14,.08)}
.color-btn.is-active{border-color:#151515;box-shadow:0 12px 24px rgba(24,20,14,.10)}
.color-btn.is-active::after{
    content:"";
    position:absolute;
    right:10px;
    bottom:10px;
    width:10px;
    height:10px;
    border-radius:999px;
    background:#151515;
    box-shadow:0 0 0 2px #fff;
}
.variant{margin-top:16px}
.variant h4{margin:0 0 10px;font-size:15px;color:#201a14;letter-spacing:.6px}
.variant-list{display:flex;flex-wrap:wrap;gap:10px}
.variant-pill{
    padding:10px 14px;
    border:1px solid #decfb6;
    cursor:pointer;
    border-radius:999px;
    background:#fff;
    transition:.2s ease;
    font-weight:800;
    color:#3a332b;
}
.variant-pill:hover,.variant-pill.is-active{background:#151515;color:#fff;border-color:#151515}
.actions{margin-top:18px;display:grid;gap:10px}
.actions form{margin:0}
.btn{
    width:100%;
    border:none;
    border-radius:10px;
    padding:14px 16px;
    font-weight:900;
    cursor:pointer;
    text-transform:uppercase;
    letter-spacing:.4px;
    text-align:center;
    text-decoration:none;
    display:inline-flex;
    align-items:center;
    justify-content:center;
    gap:10px;
}
.btn-outline{background:#f4ede1;color:#151515;border:1px solid #eadfce}
.btn-primary{background:#9b2c2c;color:#fff}
.btn-dark{background:#151515;color:#fff}
.pay-note{font-size:12px;color:#7a705f;line-height:1.7}
.installment{
    margin: 12px 0 0;
    padding: 14px 14px 12px;
    border-radius: 18px;
    background: #ffffff;
    border: 1px solid #ece1d1;
}
.installment-head{
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap: 12px;
    flex-wrap:wrap;
    margin-bottom: 10px;
}
.installment-head strong{
    display:inline-flex;
    align-items:center;
    gap: 10px;
    color:#2c241c;
    font-size: 13px;
    letter-spacing: .4px;
    text-transform: uppercase;
}
.installment-head small{
    color:#7a705f;
    font-size: 12px;
    font-weight: 700;
}
.installment-options{
    display:grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 10px;
}
.installment-option{
    border: 1px solid #eadfce;
    background: #faf6ef;
    border-radius: 14px;
    padding: 10px 10px;
    cursor:pointer;
    text-align:left;
    transition: transform .18s ease, box-shadow .18s ease, background .18s ease;
}
.installment-option:hover{
    transform: translateY(-1px);
    box-shadow: 0 10px 20px rgba(24,20,14,.08);
}
.installment-option.is-active{
    background: #151515;
    border-color: #151515;
    color:#fff;
}
.installment-option span{
    display:block;
    margin-top: 4px;
    font-weight: 900;
    font-size: 13px;
}
.installment-option em{
    display:block;
    margin-top: 2px;
    font-style: normal;
    font-size: 11px;
    opacity: .85;
}
.installment-note{
    margin-top: 10px;
    color:#7a705f;
    font-size: 12px;
    line-height: 1.7;
}
.benefit-box{
    margin-top:14px;
    padding:14px;
    border-radius:16px;
    background:#faf6ef;
    border:1px solid #ece1d1;
}
.benefit-box strong{display:block;margin-bottom:8px;color:#201a14}
.benefit-list{margin:0;padding-left:18px;color:#665a4a;line-height:1.8;font-size:13px}

.details{
    display:grid;
    grid-template-columns:minmax(0,1fr) minmax(0,1fr);
    gap:18px;
    margin-bottom:24px;
}
.details .panel{padding:22px}
.details h2{margin:0 0 14px;font-size:16px;text-transform:uppercase;letter-spacing:1.2px;color:#1f1a14}
.specs{display:grid;gap:10px;margin:0}
.specs .row{display:grid;grid-template-columns:170px minmax(0,1fr);gap:12px;padding:10px 0;border-bottom:1px solid #f1e7d7}
.specs .row:last-child{border-bottom:none}
.specs dt{color:#7a705f;font-size:13px}
.specs dd{margin:0;color:#2c241c;font-weight:800;font-size:13px}
.accordion details{border-top:1px solid #f1e7d7;padding-top:10px;margin-top:10px}
.accordion summary{cursor:pointer;font-weight:900;color:#2c241c;list-style:none}
.accordion summary::-webkit-details-marker{display:none}
.accordion p{margin:10px 0 0;color:#665a4a;line-height:1.8;font-size:13px}
.story-media{position:relative;border-radius:18px;overflow:hidden;border:1px solid rgba(231,225,209,.9);background:#111;display:block;text-decoration:none}
.story-media img{width:100%;height:320px;object-fit:cover;display:block;opacity:.96}
.story-media::after{content:"";position:absolute;inset:0;background:linear-gradient(180deg,rgba(0,0,0,.06) 20%,rgba(0,0,0,.55) 100%)}
.story-media .play{position:absolute;left:16px;bottom:16px;z-index:2;display:inline-flex;align-items:center;gap:10px;padding:10px 12px;border-radius:999px;background:rgba(255,255,255,.92);color:#151515;font-weight:900;letter-spacing:.6px;text-transform:uppercase;font-size:12px}
.story-caption{margin:12px 0 0;color:#8b8479;font-style:italic;line-height:1.7;text-align:center;font-size:13px}

.discuss{margin:22px 0 26px}
.discuss h2{margin:0 0 14px;text-align:center;color:#9b2c2c;letter-spacing:1.2px}
.comment-form{background:#fff;border:1px solid #ece1d1;border-radius:16px;padding:12px;display:grid;gap:10px;box-shadow:0 14px 30px rgba(24,20,14,.06)}
.comment-form textarea{width:100%;min-height:46px;max-height:120px;resize:vertical;border:1px solid #ece1d1;border-radius:12px;padding:12px;outline:none}
.comment-form .btn{border-radius:12px}
.comment-list{margin-top:16px;display:grid;gap:14px}
.comment{display:grid;grid-template-columns:44px minmax(0,1fr);gap:12px;align-items:start}
.avatar{width:44px;height:44px;border-radius:999px;background:#f4ede1;border:1px solid #ece1d1;overflow:hidden;display:flex;align-items:center;justify-content:center;font-weight:900;color:#6a5b43}
.avatar img{width:100%;height:100%;object-fit:cover;display:block}
.comment-body{background:#fff;border:1px solid #ece1d1;border-radius:16px;padding:12px 14px}
.comment-body strong{display:block;color:#2c241c}
.comment-body small{display:block;margin-top:2px;color:#8b8479;font-size:12px}
.comment-body p{margin:8px 0 0;color:#4b5563;line-height:1.8}

.service-strip{
    display:grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 12px;
    margin: 0 0 18px;
}
.service-item{
    background:#fff;
    border:1px solid #ece1d1;
    border-radius:16px;
    padding: 12px 12px;
    display:flex;
    align-items:center;
    gap: 12px;
    box-shadow:0 14px 30px rgba(24,20,14,.05);
    color:#2c241c;
}
.service-item i{
    width:36px;height:36px;border-radius:12px;
    display:flex;align-items:center;justify-content:center;
    background:#faf6ef;border:1px solid #ece1d1;color:#9b2c2c;
}
.service-item strong{display:block;font-size:12px}
.service-item span{display:block;font-size:12px;color:#7a705f;line-height:1.35}

.pay-cta{
    display:grid;
    gap: 10px;
    margin-top: 2px;
}
.btn-installment{
    background:#2b6cb0;
    color:#fff;
}
.btn-installment-quick{
    background:#1d9bf0;
    color:#fff;
}
.btn-installment, .btn-installment-quick{
    width:100%;
    border:none;
    border-radius:10px;
    padding:12px 14px;
    font-weight:900;
    cursor:pointer;
    text-transform:uppercase;
    letter-spacing:.4px;
    text-align:center;
    text-decoration:none;
    display:inline-flex;
    align-items:center;
    justify-content:center;
    gap:10px;
}

.feedback{
    display:grid;
    grid-template-columns: minmax(0, 1.05fr) minmax(0, .95fr);
    gap: 18px;
    margin: 22px 0 26px;
}
.feedback .panel{padding: 22px}
.section-title{
    margin:0 0 14px;
    letter-spacing:1.2px;
    text-transform:uppercase;
    color:#1f1a14;
    font-size:16px;
    text-align:center;
}
.rating-summary{
    display:flex;
    align-items:flex-end;
    justify-content:space-between;
    gap: 14px;
    flex-wrap:wrap;
    margin-bottom: 14px;
}
.rating-score{
    display:flex;
    align-items:flex-end;
    gap: 12px;
}
.rating-score strong{
    font-size: 44px;
    line-height: 1;
    color:#151515;
}
.rating-stars{
    display:flex;
    gap: 6px;
    align-items:center;
    color:#f59e0b;
    font-size: 14px;
}
.rating-stars .muted{color:#eadfce}
.rating-meta{
    color:#7a705f;
    font-size: 12px;
    font-weight: 700;
}
.review-form{
    background:#fff;
    border:1px solid #ece1d1;
    border-radius:16px;
    padding:12px;
    display:grid;
    gap:10px;
    box-shadow:0 14px 30px rgba(24,20,14,.06);
    margin-bottom: 14px;
}
.review-form textarea{
    width:100%;
    min-height:70px;
    max-height:160px;
    resize:vertical;
    border:1px solid #ece1d1;
    border-radius:12px;
    padding:12px;
    outline:none;
}
.star-input{
    display:flex;
    flex-wrap:wrap;
    gap: 10px;
    align-items:center;
}
.star-input .stars{
    display:inline-flex;
    gap: 6px;
    align-items:center;
    direction: rtl;
}
.star-input input{display:none}
.star-input label{
    cursor:pointer;
    color:#eadfce;
    font-size: 18px;
    transition: color .15s ease;
}
.star-input input:checked ~ label,
.star-input label:hover,
.star-input label:hover ~ label{
    color:#f59e0b;
}
.review-list{display:grid;gap:12px}
.review-item{
    display:grid;
    grid-template-columns:44px minmax(0,1fr);
    gap:12px;
    align-items:start;
    background:#fff;
    border:1px solid #ece1d1;
    border-radius:16px;
    padding:12px;
    box-shadow:0 14px 30px rgba(24,20,14,.05);
}
.review-head{
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap: 10px;
    flex-wrap:wrap;
}
.review-head strong{color:#1f1a14}
.review-head small{color:#7a705f;font-size:12px}
.review-head .muted{color:#eadfce}
.review-text{margin:8px 0 0;color:#665a4a;line-height:1.75;font-size:13px}

.slider-shell{position:relative}
.slider-actions{position:absolute;inset:0;pointer-events:none}
.slider-btn{
    pointer-events:auto;
    position:absolute;
    top: 92px;
    width:40px;height:40px;
    border-radius:50%;
    border:1px solid #ece1d1;
    background: rgba(255,255,255,.96);
    box-shadow:0 14px 30px rgba(24,20,14,.10);
    cursor:pointer;
    display:flex;
    align-items:center;
    justify-content:center;
    color:#151515;
}
.slider-btn.prev{left:-8px}
.slider-btn.next{right:-8px}
.product-slider{
    display:flex;
    gap: 18px;
    overflow-x:auto;
    padding: 4px 2px 14px;
    scroll-snap-type: x mandatory;
    -webkit-overflow-scrolling: touch;
}
.product-slider::-webkit-scrollbar{height: 10px}
.product-slider::-webkit-scrollbar-thumb{background:#eadfce;border-radius:999px}
.product-slider .product-card{flex: 0 0 270px;scroll-snap-align: start}
.slider-note{text-align:center;color:#7a705f;font-size: 12px;margin-top: 6px}

.related{margin-bottom:22px}
.related h2{margin:0 0 14px;text-align:center;letter-spacing:1.2px;text-transform:uppercase;color:#1f1a14}
.related-grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:22px;align-items:start}
.product-card{text-decoration:none;color:inherit;text-align:center}
.product-card .media{border-radius:22px;border:1px solid #ece1d1;background:#fff;box-shadow:0 14px 32px rgba(24,20,14,.06);padding:18px 14px;transition:transform .2s ease, box-shadow .2s ease}
.product-card:hover .media{transform:translateY(-3px);box-shadow:0 20px 42px rgba(24,20,14,.10)}
.product-card img{width:100%;height:210px;object-fit:contain;display:block}
.product-card .name{margin:12px 0 6px;font-size:12px;line-height:1.45;color:#6a655d;display:-webkit-box;-webkit-line-clamp:3;-webkit-box-orient:vertical;overflow:hidden;min-height:54px}
.product-card .price{color:#5c574f;font-weight:900;font-size:14px}

@media (max-width: 1024px){
    .product-hero,.details{grid-template-columns:1fr}
    .gallery-main img{height:420px}
    .service-strip{grid-template-columns: repeat(2, minmax(0, 1fr));}
    .feedback{grid-template-columns: 1fr;}
    .slider-btn{display:none}
}
@media (max-width: 760px){
    .product-page{width:min(1280px,calc(100% - 24px))}
    .gallery-main img{height:340px}
    .specs .row{grid-template-columns:1fr}
    .service-strip{grid-template-columns: 1fr;}
    .product-slider .product-card{flex-basis: 240px;}
}
</style>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>

<?php
    $productName = $productDetail['ten_san_pham'] ?? 'Sản phẩm';
    $brand = trim(strtok((string)$productName, ' ')) ?: 'LUXORA';
    $categoryId = (int)($productDetail['danh_muc_id'] ?? 0);
    $genderLabel = $categoryId === 1 ? 'Nam' : ($categoryId === 2 ? 'Nữ' : 'Unisex');

    $combinedText = mb_strtolower(trim((string)$productName . ' ' . (string)($productDetail['mo_ta'] ?? '')));
    preg_match('/\\b([A-Z]{1,6}[0-9A-Z\\-]{4,})\\b/u', (string)$productName, $modelMatches);
    $modelCode = $modelMatches[1] ?? ('LUX' . (string)($productDetail['id'] ?? ''));

    preg_match('/\\b([0-9]{1,2})\\s*atm\\b/u', $combinedText, $atmMatches);
    $waterRes = !empty($atmMatches[1]) ? ($atmMatches[1] . 'ATM') : 'Đang cập nhật';

    preg_match('/\\b([0-9]{2})\\s*mm\\b/u', $combinedText, $mmMatches);
    $caseSize = !empty($mmMatches[1]) ? ($mmMatches[1] . 'mm') : 'Đang cập nhật';

    $glassLabel = (mb_strpos($combinedText, 'sapphire') !== false) ? 'Sapphire' : ((mb_strpos($combinedText, 'hardlex') !== false) ? 'Hardlex' : ((mb_strpos($combinedText, 'mineral') !== false || mb_strpos($combinedText, 'kính cứng') !== false || mb_strpos($combinedText, 'kinh cung') !== false) ? 'Mineral / Kính cứng' : 'Đang cập nhật'));
    $movementLabel = (mb_strpos($combinedText, 'eco-drive') !== false || mb_strpos($combinedText, 'eco drive') !== false) ? 'Eco-Drive' : ((mb_strpos($combinedText, 'solar') !== false) ? 'Solar' : ((mb_strpos($combinedText, 'automatic') !== false || mb_strpos($combinedText, 'tự động') !== false || mb_strpos($combinedText, 'tu dong') !== false) ? 'Automatic' : ((mb_strpos($combinedText, 'quartz') !== false || mb_strpos($combinedText, 'pin') !== false) ? 'Quartz (Pin)' : 'Đang cập nhật')));

    $originByBrand = [
        'Daniel' => 'Thụy Điển',
        'Daniel Wellington' => 'Thụy Điển',
        'Seiko' => 'Nhật Bản',
        'Citizen' => 'Nhật Bản',
        'Casio' => 'Nhật Bản',
        'Orient' => 'Nhật Bản',
        'KOI' => 'Nhật Bản',
        'G-Shock' => 'Nhật Bản',
        'Titoni' => 'Thụy Sỹ',
        'Doxa' => 'Thụy Sỹ',
        'Longines' => 'Thụy Sỹ',
        'Frederique' => 'Thụy Sỹ',
        'Frederique Constant' => 'Thụy Sỹ',
        'Certina' => 'Thụy Sỹ',
        'Mido' => 'Thụy Sỹ',
        'Rado' => 'Thụy Sỹ',
        'Fossil' => 'Mỹ',
    ];
    $originLabel = $originByBrand[$brand] ?? ($originByBrand[trim($brand)] ?? 'Đang cập nhật');

    $strapLabel = (mb_strpos($combinedText, 'dây da') !== false || mb_strpos($combinedText, 'day da') !== false || mb_strpos($combinedText, 'leather') !== false)
        ? 'Dây da'
        : ((mb_strpos($combinedText, 'cao su') !== false || mb_strpos($combinedText, 'rubber') !== false)
            ? 'Cao su'
            : ((mb_strpos($combinedText, 'dây vải') !== false || mb_strpos($combinedText, 'day vai') !== false || mb_strpos($combinedText, 'nato') !== false)
                ? 'Vải / NATO'
                : ((mb_strpos($combinedText, 'kim loại') !== false || mb_strpos($combinedText, 'kim loai') !== false || mb_strpos($combinedText, 'thép') !== false || mb_strpos($combinedText, 'steel') !== false || mb_strpos($combinedText, 'inox') !== false)
                    ? 'Thép không gỉ'
                    : 'Đang cập nhật')));

    $dialColors = [
        'xanh' => 'Xanh',
        'đen' => 'Đen',
        'trắng' => 'Trắng',
        'vàng' => 'Vàng',
        'hồng' => 'Hồng',
        'nâu' => 'Nâu',
        'bạc' => 'Bạc',
    ];
    $dialColorLabel = 'Đang cập nhật';
    foreach ($dialColors as $needle => $label) {
        if (mb_strpos($combinedText, $needle) !== false) {
            $dialColorLabel = $label;
            break;
        }
    }

    $functions = ['Giờ', 'Phút', 'Giây'];
    if (mb_strpos($combinedText, 'ngày') !== false || mb_strpos($combinedText, 'date') !== false) {
        $functions[] = 'Lịch ngày';
    }
    if (mb_strpos($combinedText, 'chronograph') !== false) {
        $functions[] = 'Chronograph';
    }
    $functionLabel = implode(' · ', array_unique($functions));

    $collectionLabel = 'Đang cập nhật';
    if (mb_strpos($combinedText, 'mop') !== false) {
        $collectionLabel = 'MOP (Special Edition)';
    } elseif (mb_strpos($combinedText, 'presage') !== false) {
        $collectionLabel = 'Presage';
    } elseif (mb_strpos($combinedText, 'airmaster') !== false) {
        $collectionLabel = 'Airmaster';
    } elseif (mb_strpos($combinedText, 'tsuyosa') !== false) {
        $collectionLabel = 'Tsuyosa';
    }

    $defaultColorId = $productMau[0]['id'] ?? '';
    $defaultVariant = $productVarian[0] ?? ['id' => '', 'gia' => 0, 'gia_giam' => 0, 'so_luong_ton' => 0];

    $reviewList = $reviewList ?? [];
    $reviewCount = count($reviewList);
    $reviewAvg = 0;
    if ($reviewCount > 0) {
        $sum = 0;
        foreach ($reviewList as $r) {
            $sum += (int)($r['diem_danh_gia'] ?? 0);
        }
        $reviewAvg = round($sum / max(1, $reviewCount), 1);
    }
?>

<div class="product-page">
    <nav class="breadcrumb">
        <a href="?ctrl=page&act=home"><i class="fa-solid fa-house"></i> Trang chủ</a>
        <span>/</span>
        <a href="?ctrl=product&act=list&type=watch">Đồng hồ</a>
        <span>/</span>
        <span><?= htmlspecialchars($brand) ?></span>
        <span>/</span>
        <span><?= htmlspecialchars($productName) ?></span>
    </nav>

    <section class="product-hero">
        <div class="panel gallery">
            <div class="gallery-main">
                <img id="mainImage" src="public/img/<?= htmlspecialchars($productDetail['hinh_anh'] ?? '') ?>" alt="<?= htmlspecialchars($productName) ?>" onerror="this.onerror=null;this.src='public/img/noimage.svg';">
            </div>

            <div class="thumbs" aria-label="Thư viện ảnh sản phẩm">
                <button type="button" class="thumb is-active" data-src="public/img/<?= htmlspecialchars($productDetail['hinh_anh'] ?? '') ?>">
                    <img src="public/img/<?= htmlspecialchars($productDetail['hinh_anh'] ?? '') ?>" alt="Ảnh chính" onerror="this.onerror=null;this.src='public/img/noimage.svg';">
                </button>
                <?php foreach (($productMau ?? []) as $mau): ?>
                    <?php if (!empty($mau['hinh_anh_mau'])): ?>
                        <button type="button" class="thumb" data-src="public/img/<?= htmlspecialchars($mau['hinh_anh_mau']) ?>" data-color-id="<?= htmlspecialchars($mau['id']) ?>">
                            <img src="public/img/<?= htmlspecialchars($mau['hinh_anh_mau']) ?>" alt="<?= htmlspecialchars($mau['ten_mau'] ?? 'Màu') ?>" onerror="this.onerror=null;this.src='public/img/noimage.svg';">
                        </button>
                    <?php endif; ?>
                <?php endforeach; ?>
                <a class="thumb thumb-video" href="#product-story">Video</a>
            </div>
        </div>

        <div class="panel info">
            <div class="brand"><?= htmlspecialchars($brand) ?></div>
            <h1 class="title"><?= htmlspecialchars($productName) ?></h1>
            <p class="subtitle"><?= htmlspecialchars(mb_strimwidth($productDetail['mo_ta'] ?? 'Thiết kế tinh gọn, phù hợp cho nhiều phong cách.', 0, 170, '...')) ?></p>

            <div class="sku">
                <span class="pill"><i class="fa-solid fa-barcode"></i> Mã số: <?= htmlspecialchars((string)$modelCode) ?></span>
                <span class="pill" id="stockPill"><i class="fa-solid fa-box"></i> Tồn: <?= htmlspecialchars((string)($defaultVariant['so_luong_ton'] ?? 0)) ?></span>
            </div>

            <div class="price-box" id="priceBox">
                <?php $price = (float)($defaultVariant['gia'] ?? 0); $sale = (float)($defaultVariant['gia_giam'] ?? 0); ?>
                <?php if ($sale > 0): ?>
                    <span class="price-old"><?= number_format($price, 0, ',', '.') ?> đ</span>
                    <span class="price-new"><?= number_format($sale, 0, ',', '.') ?> đ</span>
                <?php else: ?>
                    <span class="price-new"><?= number_format($price, 0, ',', '.') ?> đ</span>
                <?php endif; ?>
            </div>

            <?php if (!empty($productMau)): ?>
                <div class="color-picker" aria-label="Màu sắc">
                    <h4><i class="fa-solid fa-palette"></i> Màu sắc</h4>
                    <div class="color-list">
                        <?php foreach (($productMau ?? []) as $index => $mau): ?>
                            <?php
                                $hex = trim((string)($mau['ma_mau'] ?? ''));
                                if ($hex === '' || $hex[0] !== '#') {
                                    $hex = '#e5e7eb';
                                }
                                $colorImage = trim((string)($mau['hinh_anh_mau'] ?? ''));
                                $colorSrc = $colorImage !== '' ? ('public/img/' . $colorImage) : '';
                            ?>
                            <button
                                type="button"
                                class="color-btn <?= $index === 0 ? 'is-active' : '' ?>"
                                style="--swatch: <?= htmlspecialchars($hex) ?>;"
                                data-color-id="<?= htmlspecialchars((string)($mau['id'] ?? '')) ?>"
                                data-src="<?= htmlspecialchars($colorSrc) ?>"
                                aria-label="<?= htmlspecialchars((string)($mau['ten_mau'] ?? 'Màu')) ?>"
                                title="<?= htmlspecialchars((string)($mau['ten_mau'] ?? 'Màu')) ?>"
                            ></button>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <div class="installment" id="installmentBox" data-price="<?= htmlspecialchars((string)(($sale > 0) ? $sale : $price)) ?>">
                <div class="installment-head">
                    <strong><i class="fa-solid fa-credit-card"></i> Thanh toán trả góp</strong>
                    <small>0% (tạm tính)</small>
                </div>
                <div class="installment-options" role="tablist" aria-label="Kỳ hạn trả góp">
                    <button type="button" class="installment-option is-active" data-months="3">
                        3 tháng
                        <span class="installment-amt" data-amt="3">—</span>
                        <em>mỗi tháng</em>
                    </button>
                    <button type="button" class="installment-option" data-months="6">
                        6 tháng
                        <span class="installment-amt" data-amt="6">—</span>
                        <em>mỗi tháng</em>
                    </button>
                    <button type="button" class="installment-option" data-months="12">
                        12 tháng
                        <span class="installment-amt" data-amt="12">—</span>
                        <em>mỗi tháng</em>
                    </button>
                </div>
                <div class="installment-note">
                    Áp dụng khi mua Online (qua thẻ tín dụng). Số tiền mỗi tháng hiển thị là ước tính dựa trên giá hiện tại; phí/điều kiện có thể thay đổi theo ngân hàng.
                </div>
            </div>

            <div class="variant">
                <h4><i class="fa-solid fa-gears"></i> Tùy chọn</h4>
                <div class="variant-list">
                    <?php foreach (($productVarian ?? []) as $index => $v): ?>
                        <button type="button" class="variant-pill <?= $index === 0 ? 'is-active' : '' ?>" onclick="selectVariant(<?= (int)$v['id'] ?>, <?= (float)$v['gia'] ?>, <?= (float)$v['gia_giam'] ?>, <?= (int)$v['so_luong_ton'] ?>, this)">
                            <?= htmlspecialchars($v['kich_co'] ?? 'Mặc định') ?>
                        </button>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="actions">
                <a class="btn btn-outline" href="#product-info"><i class="fa-solid fa-location-dot"></i> Xem showroom còn hàng</a>

                <form action="?ctrl=cart&act=addtocart" method="post">
                    <input type="hidden" name="product_id" value="<?= htmlspecialchars((string)($productDetail['id'] ?? '')) ?>">
                    <input type="hidden" id="colorCart" name="mau_id" value="<?= htmlspecialchars((string)$defaultColorId) ?>">
                    <input type="hidden" id="variantCart" name="varian_id" value="<?= htmlspecialchars((string)($defaultVariant['id'] ?? '')) ?>">
                    <button class="btn btn-primary" type="submit"><i class="fa-solid fa-cart-plus"></i> Thêm vào giỏ hàng</button>
                </form>

                <div class="pay-cta">
                    <a class="btn-installment" href="#installmentBox"><i class="fa-solid fa-credit-card"></i> Trả góp qua thẻ (Visa, Master, JCB)</a>
                    <a class="btn-installment-quick" href="#installmentBox"><i class="fa-solid fa-clock"></i> Mua trả góp - duyệt trong 3 phút</a>
                </div>

                <div class="pay-note">Có thanh toán: Trả góp khi mua Online (qua thẻ tín dụng) · Gọi đặt mua: 1900-6777 (8:00–21:30)</div>

                <form action="?ctrl=payment&act=payment" method="post">
                    <input type="hidden" name="product_id" value="<?= htmlspecialchars((string)($productDetail['id'] ?? '')) ?>">
                    <input type="hidden" id="colorBuy" name="mau_id" value="<?= htmlspecialchars((string)$defaultColorId) ?>">
                    <input type="hidden" id="variantBuy" name="varian_id" value="<?= htmlspecialchars((string)($defaultVariant['id'] ?? '')) ?>">
                    <button class="btn btn-dark" type="submit"><i class="fa-solid fa-bolt"></i> Mua ngay</button>
                </form>
            </div>

            <div class="benefit-box">
                <strong>Ưu đãi thêm dự kiến áp dụng 2026</strong>
                <ul class="benefit-list">
                    <li>Gói dịch vụ bảo hành & hỗ trợ tại cửa hàng.</li>
                    <li>Ưu đãi theo hóa đơn, áp dụng tùy thời điểm chương trình.</li>
                </ul>
            </div>
        </div>
    </section>

    <section class="service-strip" aria-label="Dịch vụ">
        <div class="service-item"><i class="fa-solid fa-shield-heart"></i><div><strong>Bảo hành chính hãng</strong><span>Hỗ trợ tại cửa hàng · 5 năm</span></div></div>
        <div class="service-item"><i class="fa-solid fa-truck-fast"></i><div><strong>Giao nhanh toàn quốc</strong><span>Đóng gói chỉn chu · An toàn</span></div></div>
        <div class="service-item"><i class="fa-solid fa-rotate"></i><div><strong>Đổi trả linh hoạt</strong><span>Kiểm tra trước khi nhận</span></div></div>
        <div class="service-item"><i class="fa-solid fa-wrench"></i><div><strong>Hỗ trợ thay pin/dây</strong><span>Tư vấn và chăm sóc định kỳ</span></div></div>
    </section>

    <section class="details" id="product-info">
        <div class="panel">
            <h2>Thông tin sản phẩm</h2>
            <dl class="specs">
                <div class="row"><dt>Thương hiệu</dt><dd><?= htmlspecialchars($brand) ?></dd></div>
                <div class="row"><dt>Số hiệu sản phẩm</dt><dd><?= htmlspecialchars((string)$modelCode) ?></dd></div>
                <div class="row"><dt>Bộ sưu tập</dt><dd><?= htmlspecialchars($collectionLabel) ?></dd></div>
                <div class="row"><dt>Xuất xứ</dt><dd><?= htmlspecialchars($originLabel) ?></dd></div>
                <div class="row"><dt>Giới tính</dt><dd><?= htmlspecialchars($genderLabel) ?></dd></div>
                <div class="row"><dt>Kính</dt><dd><?= htmlspecialchars($glassLabel) ?></dd></div>
                <div class="row"><dt>Máy</dt><dd><?= htmlspecialchars($movementLabel) ?></dd></div>
                <div class="row"><dt>Chống nước</dt><dd><?= htmlspecialchars($waterRes) ?></dd></div>
                <div class="row"><dt>Đường kính mặt</dt><dd><?= htmlspecialchars($caseSize) ?></dd></div>
                <div class="row"><dt>Niềng</dt><dd><?= $strapLabel === 'Thép không gỉ' ? 'Thép không gỉ' : 'Đang cập nhật' ?></dd></div>
                <div class="row"><dt>Dây đeo</dt><dd><?= htmlspecialchars($strapLabel) ?></dd></div>
                <div class="row"><dt>Màu mặt số</dt><dd><?= htmlspecialchars($dialColorLabel) ?></dd></div>
                <div class="row"><dt>Chức năng</dt><dd><?= htmlspecialchars($functionLabel) ?></dd></div>
                <div class="row"><dt>Tình trạng</dt><dd><?= htmlspecialchars($productDetail['trang_thai'] ?? 'Còn hàng') ?></dd></div>
                <div class="row"><dt>Kho</dt><dd id="stockInfo"><?= htmlspecialchars((string)($defaultVariant['so_luong_ton'] ?? 0)) ?></dd></div>
                <div class="row"><dt>Bảo hành</dt><dd>05 năm tại LUXORA (tùy chương trình)</dd></div>
                <div class="row"><dt>Nơi sản xuất (tùy lô hàng)</dt><dd>Đang cập nhật</dd></div>
            </dl>

            <div class="accordion">
                <details>
                    <summary>Chính sách vận chuyển</summary>
                    <p>Giao nhanh nội thành, hỗ trợ COD và theo dõi đơn. Thời gian tùy khu vực và phương thức vận chuyển.</p>
                    <p><a href="?ctrl=page&act=shippingPolicy" style="font-weight:900;color:#9b2c2c;text-decoration:none;">Xem chi tiết chính sách vận chuyển →</a></p>
                </details>
                <details>
                    <summary>Chính sách bảo hành</summary>
                    <p>Bảo hành theo thông tin sản phẩm và điều kiện của hãng. Liên hệ LUXORA để được hỗ trợ nhanh.</p>
                    <p><a href="?ctrl=page&act=warrantyPolicy" style="font-weight:900;color:#9b2c2c;text-decoration:none;">Xem chi tiết chính sách bảo hành →</a></p>
                </details>
            </div>
        </div>

        <div class="panel" id="product-story">
            <h2>Chi tiết sản phẩm</h2>
            <a class="story-media" href="public/img/<?= htmlspecialchars($productDetail['hinh_anh'] ?? '') ?>">
                <img src="public/img/<?= htmlspecialchars($productDetail['hinh_anh'] ?? '') ?>" alt="<?= htmlspecialchars($productName) ?>" onerror="this.onerror=null;this.src='public/img/noimage.svg';">
                <span class="play"><i class="fa-solid fa-play"></i> Xem thêm</span>
            </a>
            <p class="story-caption">Trải nghiệm chi tiết mặt số, dây đeo và cảm giác đeo thực tế ngay trong showroom.</p>
            <p style="margin:12px 0 0;color:#4b5563;line-height:1.85;">
                <?= nl2br(htmlspecialchars(trim((string)($productDetail['mo_ta'] ?? 'Thiết kế tinh gọn, phù hợp cho nhiều phong cách.')))) ?>
            </p>
            <ul style="margin:12px 0 0;padding-left:18px;color:#4b5563;line-height:1.9;">
                <li>Hỗ trợ trả góp qua thẻ tín dụng, duyệt nhanh trong 3 phút (tùy điều kiện).</li>
                <li>Giao hàng toàn quốc, đóng gói cẩn thận, theo dõi đơn dễ dàng.</li>
                <li>Hỗ trợ tư vấn chọn size và phong cách theo nhu cầu.</li>
            </ul>
        </div>
    </section>

    <section class="feedback" id="feedback">
        <div class="panel">
            <h2 class="section-title">Đánh giá</h2>

            <div class="rating-summary">
                <div class="rating-score">
                    <strong><?= htmlspecialchars(number_format((float)$reviewAvg, 1, '.', '')) ?></strong>
                    <div>
                        <div class="rating-stars" aria-label="Đánh giá trung bình">
                            <?php
                                $rounded = (int)round((float)$reviewAvg);
                                for ($i = 1; $i <= 5; $i++) {
                                    $cls = $i <= $rounded ? '' : 'muted';
                                    echo '<i class="fa-solid fa-star ' . $cls . '"></i>';
                                }
                            ?>
                        </div>
                        <div class="rating-meta"><?= (int)$reviewCount ?> đánh giá</div>
                    </div>
                </div>
                <div class="rating-meta">Trả góp qua thẻ · Duyệt nhanh trong 3 phút</div>
            </div>

            <?php if (isset($_SESSION['user'])): ?>
                <form class="review-form" action="?ctrl=product&act=addreview" method="post">
                    <input type="hidden" name="san_pham_id" value="<?= htmlspecialchars((string)($productDetail['id'] ?? '')) ?>">
                    <div class="star-input">
                        <strong style="color:#1f1a14;font-size:12px;letter-spacing:1px;text-transform:uppercase;">Chọn số sao</strong>
                        <div class="stars" aria-label="Chọn số sao">
                            <input type="radio" id="star5" name="diem_danh_gia" value="5" checked><label for="star5"><i class="fa-solid fa-star"></i></label>
                            <input type="radio" id="star4" name="diem_danh_gia" value="4"><label for="star4"><i class="fa-solid fa-star"></i></label>
                            <input type="radio" id="star3" name="diem_danh_gia" value="3"><label for="star3"><i class="fa-solid fa-star"></i></label>
                            <input type="radio" id="star2" name="diem_danh_gia" value="2"><label for="star2"><i class="fa-solid fa-star"></i></label>
                            <input type="radio" id="star1" name="diem_danh_gia" value="1"><label for="star1"><i class="fa-solid fa-star"></i></label>
                        </div>
                    </div>
                    <textarea name="noi_dung_danh_gia" placeholder="Chia sẻ cảm nhận của bạn (chất lượng, trải nghiệm đeo, giao hàng...)" required></textarea>
                    <button class="btn btn-dark" type="submit">Gửi đánh giá</button>
                </form>
            <?php else: ?>
                <div class="pay-note">Bạn cần <a href="?ctrl=user&act=login">đăng nhập</a> để gửi đánh giá.</div>
            <?php endif; ?>

            <div class="review-list">
                <?php foreach (($reviewList ?? []) as $r): ?>
                    <?php
                        $fullName = trim((string)($r['ho_ten'] ?? ''));
                        $initial = $fullName !== '' ? mb_strtoupper(mb_substr($fullName, 0, 1)) : 'U';
                        $avatar = trim((string)($r['hinh_anh'] ?? ''));
                        $createdAt = !empty($r['ngay_tao']) ? date('d/m/Y', strtotime($r['ngay_tao'])) : '';
                        $score = (int)($r['diem_danh_gia'] ?? 5);
                    ?>
                    <div class="review-item">
                        <div class="avatar" aria-hidden="true">
                            <?php if ($avatar !== ''): ?>
                                <img src="public/img/<?= htmlspecialchars($avatar) ?>" alt="<?= htmlspecialchars($fullName) ?>">
                            <?php else: ?>
                                <?= htmlspecialchars($initial) ?>
                            <?php endif; ?>
                        </div>
                        <div>
                            <div class="review-head">
                                <strong><?= htmlspecialchars($fullName !== '' ? $fullName : 'Người dùng') ?></strong>
                                <small>
                                    <?php
                                        for ($i = 1; $i <= 5; $i++) {
                                            echo '<i class="fa-solid fa-star ' . ($i <= $score ? '' : 'muted') . '"></i>';
                                        }
                                    ?>
                                    <?php if ($createdAt !== ''): ?> · <?= htmlspecialchars($createdAt) ?><?php endif; ?>
                                </small>
                            </div>
                            <p class="review-text"><?= nl2br(htmlspecialchars((string)($r['noi_dung_danh_gia'] ?? ''))) ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
                <?php if (empty($reviewList)): ?>
                    <div class="pay-note">Chưa có đánh giá nào. Hãy là người đầu tiên chia sẻ cảm nhận nhé.</div>
                <?php endif; ?>
            </div>
        </div>

        <div class="panel">
            <h2 class="section-title">Bình luận</h2>
            <form class="comment-form" action="?ctrl=product&act=addcomment" method="post">
                <input type="hidden" name="product_id" value="<?= htmlspecialchars((string)($productDetail['id'] ?? '')) ?>">
                <textarea name="noi_dung" placeholder="Để lại câu hỏi / cảm nghĩ của bạn nhé!" required></textarea>
                <button class="btn btn-primary" type="submit">Gửi bình luận</button>
            </form>

            <div class="comment-list">
                <?php foreach (($commentList ?? []) as $c): ?>
                    <?php
                        $fullName = trim((string)($c['ho_ten'] ?? ''));
                        $initial = $fullName !== '' ? mb_strtoupper(mb_substr($fullName, 0, 1)) : 'U';
                        $avatar = trim((string)($c['hinh_anh'] ?? ''));
                        $createdAt = !empty($c['ngay_tao']) ? date('d/m/Y', strtotime($c['ngay_tao'])) : '';
                    ?>
                    <div class="comment">
                        <div class="avatar" aria-hidden="true">
                            <?php if ($avatar !== ''): ?>
                                <img src="public/img/<?= htmlspecialchars($avatar) ?>" alt="<?= htmlspecialchars($fullName) ?>">
                            <?php else: ?>
                                <?= htmlspecialchars($initial) ?>
                            <?php endif; ?>
                        </div>
                        <div class="comment-body">
                            <strong><?= htmlspecialchars($fullName !== '' ? $fullName : 'Người dùng') ?></strong>
                            <?php if ($createdAt !== ''): ?><small><?= htmlspecialchars($createdAt) ?></small><?php endif; ?>
                            <p><?= nl2br(htmlspecialchars((string)($c['noi_dung'] ?? ''))) ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
                <?php if (empty($commentList)): ?>
                    <div class="pay-note">Chưa có bình luận nào. Bạn hãy đặt câu hỏi để được tư vấn nhanh nhé.</div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <section class="related">
        <h2>Sản phẩm tương tự</h2>
        <div class="slider-shell">
            <div class="product-slider" data-slider="related">
                <?php foreach (($productRelated ?? []) as $p): ?>
                    <a class="product-card" href="?ctrl=product&act=detail&id=<?= htmlspecialchars((string)($p['san_pham_id'] ?? '')) ?>">
                        <div class="media">
                            <img src="public/img/<?= htmlspecialchars($p['hinh_anh'] ?? '') ?>" alt="<?= htmlspecialchars($p['ten_san_pham'] ?? '') ?>" onerror="this.onerror=null;this.src='public/img/noimage.svg';">
                        </div>
                        <div class="name"><?= htmlspecialchars($p['ten_san_pham'] ?? '') ?></div>
                        <div class="price"><?= number_format((float)(((float)($p['gia_giam'] ?? 0) > 0) ? $p['gia_giam'] : ($p['gia'] ?? 0)), 0, ',', '.') ?> đ</div>
                    </a>
                <?php endforeach; ?>
            </div>
            <div class="slider-actions" aria-hidden="true">
                <button type="button" class="slider-btn prev" data-slider-btn="related" data-dir="-1"><i class="fa-solid fa-chevron-left"></i></button>
                <button type="button" class="slider-btn next" data-slider-btn="related" data-dir="1"><i class="fa-solid fa-chevron-right"></i></button>
            </div>
        </div>
        <div class="slider-note">Bạn có thể kéo ngang để xem thêm sản phẩm.</div>
    </section>

    <section class="related">
        <h2>Có thể bạn sẽ thích</h2>
        <div class="slider-shell">
            <div class="product-slider" data-slider="like">
                <?php foreach (($youMayLike ?? []) as $sp): ?>
                    <a class="product-card" href="?ctrl=product&act=detail&id=<?= htmlspecialchars((string)($sp['san_pham_id'] ?? '')) ?>">
                        <div class="media">
                            <img src="public/img/<?= htmlspecialchars($sp['hinh_anh'] ?? '') ?>" alt="<?= htmlspecialchars($sp['ten_san_pham'] ?? '') ?>" onerror="this.onerror=null;this.src='public/img/noimage.svg';">
                        </div>
                        <div class="name"><?= htmlspecialchars($sp['ten_san_pham'] ?? '') ?></div>
                        <div class="price"><?= number_format((float)($sp['gia'] ?? 0), 0, ',', '.') ?> đ</div>
                    </a>
                <?php endforeach; ?>
            </div>
            <div class="slider-actions" aria-hidden="true">
                <button type="button" class="slider-btn prev" data-slider-btn="like" data-dir="-1"><i class="fa-solid fa-chevron-left"></i></button>
                <button type="button" class="slider-btn next" data-slider-btn="like" data-dir="1"><i class="fa-solid fa-chevron-right"></i></button>
            </div>
        </div>
        <div class="slider-note">Bạn có thể kéo ngang để xem thêm sản phẩm.</div>
    </section>
</div>

<script>
function selectVariant(id, price, sale, stock, el) {
    const priceBox = document.getElementById('priceBox');
    const stockPill = document.getElementById('stockPill');
    const stockInfo = document.getElementById('stockInfo');
    const installmentBox = document.getElementById('installmentBox');

    priceBox.innerHTML = (sale > 0)
        ? `<span class="price-old">${price.toLocaleString()} đ</span><span class="price-new">${sale.toLocaleString()} đ</span>`
        : `<span class="price-new">${price.toLocaleString()} đ</span>`;

    if (stockPill) stockPill.innerHTML = `<i class="fa-solid fa-box"></i> Tồn: ${stock}`;
    if (stockInfo) stockInfo.textContent = stock;

    if (installmentBox) {
        const total = (sale > 0) ? sale : price;
        installmentBox.setAttribute('data-price', String(total));
        updateInstallment(total);
    }

    const variantBuy = document.getElementById('variantBuy');
    const variantCart = document.getElementById('variantCart');
    if (variantBuy) variantBuy.value = id;
    if (variantCart) variantCart.value = id;

    document.querySelectorAll('.variant-pill').forEach(btn => btn.classList.remove('is-active'));
    if (el) el.classList.add('is-active');
}

(function initInstallment() {
    const installmentBox = document.getElementById('installmentBox');
    if (!installmentBox) return;

    const raw = installmentBox.getAttribute('data-price');
    const total = raw ? Number(raw) : 0;
    updateInstallment(total);

    installmentBox.querySelectorAll('.installment-option').forEach(btn => {
        btn.addEventListener('click', () => {
            installmentBox.querySelectorAll('.installment-option').forEach(b => b.classList.remove('is-active'));
            btn.classList.add('is-active');
        });
    });
})();

function updateInstallment(total) {
    total = Number(total || 0);
    const amounts = document.querySelectorAll('.installment-amt[data-amt]');
    amounts.forEach(el => {
        const months = Number(el.getAttribute('data-amt') || 0);
        const perMonth = months > 0 ? Math.round(total / months) : 0;
        el.textContent = perMonth > 0 ? `${perMonth.toLocaleString()} đ` : '—';
    });
}

(function initColors() {
    const mainImage = document.getElementById('mainImage');
    const colorBuy = document.getElementById('colorBuy');
    const colorCart = document.getElementById('colorCart');

    document.querySelectorAll('.color-btn[data-color-id]').forEach(btn => {
        btn.addEventListener('click', () => {
            const colorId = btn.getAttribute('data-color-id');
            const src = btn.getAttribute('data-src');

            document.querySelectorAll('.color-btn').forEach(b => b.classList.remove('is-active'));
            btn.classList.add('is-active');

            if (colorId) {
                if (colorBuy) colorBuy.value = colorId;
                if (colorCart) colorCart.value = colorId;
            }

            if (mainImage && src) {
                mainImage.src = src;
            }

            if (src) {
                document.querySelectorAll('.thumb[data-src]').forEach(t => {
                    if (t.getAttribute('data-src') === src) {
                        document.querySelectorAll('.thumb').forEach(x => x.classList.remove('is-active'));
                        t.classList.add('is-active');
                    }
                });
            }
        });
    });
})();

(function initSliders() {
    document.querySelectorAll('[data-slider-btn]').forEach(btn => {
        btn.addEventListener('click', () => {
            const key = btn.getAttribute('data-slider-btn');
            const dir = Number(btn.getAttribute('data-dir') || 1);
            const slider = document.querySelector(`[data-slider="${key}"]`);
            if (!slider) return;
            slider.scrollBy({ left: dir * 520, behavior: 'smooth' });
        });
    });
})();

(function initGallery() {
    const mainImage = document.getElementById('mainImage');
    const colorBuy = document.getElementById('colorBuy');
    const colorCart = document.getElementById('colorCart');

    document.querySelectorAll('.thumb[data-src]').forEach(btn => {
        btn.addEventListener('click', () => {
            const src = btn.getAttribute('data-src');
            const colorId = btn.getAttribute('data-color-id');
            if (mainImage && src) mainImage.src = src;

            document.querySelectorAll('.thumb').forEach(t => t.classList.remove('is-active'));
            btn.classList.add('is-active');

            if (colorId) {
                if (colorBuy) colorBuy.value = colorId;
                if (colorCart) colorCart.value = colorId;
            }

            if (colorId) {
                document.querySelectorAll('.color-btn').forEach(b => b.classList.remove('is-active'));
                const active = document.querySelector(`.color-btn[data-color-id="${colorId}"]`);
                if (active) active.classList.add('is-active');
            }
        });
    });
})();
</script>
