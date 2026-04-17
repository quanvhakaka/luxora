<?php
    $type = $type ?? ($_GET['type'] ?? 'watch');
    $filterState = $filterState ?? [];

    $activePrice = $filterState['price'] ?? ($_GET['price'] ?? 'all');
    $activeSort = $filterState['sort'] ?? ($_GET['sort'] ?? 'newest');
    $activeBrand = $filterState['brand'] ?? ($_GET['brand'] ?? 'all');
    $activeStrap = $filterState['strap'] ?? ($_GET['strap'] ?? 'all');
    $activeGlass = $filterState['glass'] ?? ($_GET['glass'] ?? 'all');
    $activeMovement = $filterState['movement'] ?? ($_GET['movement'] ?? 'all');
    $activeKeyword = trim((string)($filterState['keyword'] ?? ($_GET['keyword'] ?? '')));

    $isCouplePage = in_array($type, ['couple', 'watch_couple'], true);
    $isMenPage = in_array($type, ['men', 'watch_men'], true);
    $isWomenPage = in_array($type, ['women', 'watch_women'], true);

    $categoryLabel = $isCouplePage ? 'Đồng hồ đôi' : ($isMenPage ? 'Đồng hồ nam' : ($isWomenPage ? 'Đồng hồ nữ' : 'Đồng hồ'));
    $heroTitle = $isCouplePage
        ? 'Đồng hồ đôi chính hãng, quà tặng kỷ niệm, trả góp'
        : ($isMenPage
            ? 'Đồng hồ nam đẹp chính hãng, cao cấp, mẫu mới 2026, trả góp'
            : ($isWomenPage
                ? 'Đồng hồ nữ đẹp chính hãng, sang trọng, mẫu mới 2026, trả góp'
                : 'Đồng hồ chính hãng, cao cấp, nhiều thương hiệu, trả góp'));

    $heroDesc = $isCouplePage
        ? 'Bộ sưu tập đồng hồ đôi dành cho cặp đôi: thiết kế đồng điệu, phù hợp làm quà tặng cưới/kỷ niệm. Hỗ trợ trả góp 0% qua thẻ tín dụng.'
        : ($isMenPage
            ? 'Gợi ý các mẫu đồng hồ nam bán chạy, dễ phối đồ, có đủ lựa chọn từ quartz đến automatic. Hỗ trợ trả góp 0% qua thẻ tín dụng.'
            : ($isWomenPage
                ? 'Bộ sưu tập đồng hồ nữ tinh tế, thanh lịch, phù hợp đi làm và đi tiệc. Hỗ trợ trả góp 0% qua thẻ tín dụng.'
                : 'Tổng hợp đồng hồ chính hãng cho nam và nữ: đa dạng kiểu dáng, mức giá và thương hiệu. Có hỗ trợ trả góp 0% qua thẻ tín dụng.'));

    $bannerImage = $isCouplePage
        ? 'public/img/bannercapdoi.jpg'
        : ($isMenPage
            ? 'public/img/bannernam.jpg'
            : ($isWomenPage ? 'public/img/bannernu.jpg' : 'public/img/banner_dongho.png'));

    $paginationBaseUrl = $paginationBaseUrl ?? ($catalogBaseUrl ?? ('?ctrl=product&act=list&type=' . urlencode($type)));

    $brandPopular = [
        'KOI', 'Casio', 'Orient', 'Citizen', 'Seiko', 'G-Shock', 'Saga', 'Daniel Wellington', 'Fossil', 'SR Watch'
    ];
    $brandSwiss = [
        'Titoni', 'Doxa', 'Mathey-Tissot', 'Longines', 'Frederique Constant', 'Rado', 'Mido', 'Certina'
    ];

    try {
        require_once __DIR__ . '/../../Models/BrandHub.php';
        $hub = new BrandHub();
        $popularItems = $hub->getActiveItemsBySection('best_seller');
        $swissItems = $hub->getActiveItemsBySection('swiss_made');

        $popularFromDb = array_values(array_filter(array_map(function ($item) {
            return trim((string)($item['label'] ?? ''));
        }, $popularItems), function ($v) {
            return $v !== '';
        }));

        $swissFromDb = array_values(array_filter(array_map(function ($item) {
            return trim((string)($item['label'] ?? ''));
        }, $swissItems), function ($v) {
            return $v !== '';
        }));

        if (!empty($popularFromDb)) {
            $brandPopular = $popularFromDb;
        }
        if (!empty($swissFromDb)) {
            $brandSwiss = $swissFromDb;
        }
    } catch (Throwable $e) {
        // keep fallback
    }

    function luxora_img_src($filename)
    {
        $filename = trim((string)$filename);
        if ($filename === '') {
            return 'public/img/noimage.svg';
        }

        $fullPath = __DIR__ . '/../../public/img/' . $filename;
        if (!is_file($fullPath)) {
            return 'public/img/noimage.svg';
        }

        return 'public/img/' . rawurlencode($filename);
    }

    function luxora_page_link($baseUrl, $page)
    {
        $baseUrl = (string)$baseUrl;
        $separator = (strpos($baseUrl, '?') !== false && strpos($baseUrl, '=') !== false) ? '&' : '?';
        $separator = (strpos($baseUrl, '?') !== false) ? '&' : $separator;
        return $baseUrl . $separator . 'page=' . (int)$page;
    }

    function luxora_render_pagination($baseUrl, $currentPage, $totalPages)
    {
        $currentPage = (int)$currentPage;
        $totalPages = (int)$totalPages;

        if ($totalPages <= 1) {
            return '';
        }

        $items = [];
        $items[] = 1;
        if ($totalPages >= 2) {
            $items[] = 2;
        }

        $start = max(3, $currentPage - 1);
        $end = min($totalPages - 2, $currentPage + 1);
        for ($i = $start; $i <= $end; $i++) {
            $items[] = $i;
        }

        if ($totalPages - 1 > 2) {
            $items[] = $totalPages - 1;
        }
        if ($totalPages > 1) {
            $items[] = $totalPages;
        }

        $items = array_values(array_unique(array_filter($items, function ($v) use ($totalPages) {
            return $v >= 1 && $v <= $totalPages;
        })));
        sort($items);

        ob_start();
?>
        <nav class="watch-pagination" aria-label="Phân trang">
            <?php if ($currentPage > 1): ?>
                <a class="nav" href="<?= htmlspecialchars(luxora_page_link($baseUrl, $currentPage - 1)) ?>" aria-label="Trang trước">
                    <i class="fa-solid fa-chevron-left"></i>
                </a>
            <?php else: ?>
                <span class="nav is-disabled" aria-hidden="true"><i class="fa-solid fa-chevron-left"></i></span>
            <?php endif; ?>

            <?php
                $prev = 0;
                foreach ($items as $page) {
                    if ($prev > 0 && $page - $prev > 1) {
                        echo '<span class="dots" aria-hidden="true">…</span>';
                    }

                    if ($page === $currentPage) {
                        echo '<span class="page is-active">' . (int)$page . '</span>';
                    } else {
                        echo '<a class="page" href="' . htmlspecialchars(luxora_page_link($baseUrl, $page)) . '">' . (int)$page . '</a>';
                    }

                    $prev = $page;
                }
            ?>

            <?php if ($currentPage < $totalPages): ?>
                <a class="nav" href="<?= htmlspecialchars(luxora_page_link($baseUrl, $currentPage + 1)) ?>" aria-label="Trang sau">
                    <i class="fa-solid fa-chevron-right"></i>
                </a>
            <?php else: ?>
                <span class="nav is-disabled" aria-hidden="true"><i class="fa-solid fa-chevron-right"></i></span>
            <?php endif; ?>
        </nav>
<?php
        return ob_get_clean();
    }
?>

<style>
    .watch-wrap{
        width:min(1280px, calc(100% - 40px));
        margin: 18px auto 0;
        display: grid;
        gap: 18px;
    }
    .watch-breadcrumb{
        display:flex;
        flex-wrap:wrap;
        gap:8px;
        font-size: 13px;
        color:#7a705f;
    }
    .watch-breadcrumb a{color:inherit;text-decoration:none}
    .watch-breadcrumb a:hover{text-decoration:underline}
    .watch-heading{
        margin: 2px 0 0;
        text-align:center;
        font-size: 18px;
        font-weight: 900;
        color:#2b2116;
    }
    .watch-banner{
        border-radius: 22px;
        overflow:hidden;
        border:1px solid #ece1d1;
        background:#fff;
        box-shadow: 0 18px 44px rgba(24,20,14,.07);
    }
    .watch-banner img{
        width:100%;
        height: 320px;
        object-fit: cover;
        display:block;
    }
    .watch-desc{
        margin: 0;
        text-align:center;
        font-size: 13px;
        line-height: 1.8;
        color:#6e6658;
        padding: 0 10px 4px;
    }

    .watch-brands{
        display:grid;
        gap: 12px;
        padding: 6px 0 10px;
    }
    .watch-brands h3{
        margin:0 0 8px;
        font-size: 14px;
        color:#2b2116;
    }
    .watch-brand-tags{
        display:flex;
        flex-wrap:wrap;
        gap: 10px;
    }
    .watch-brand-tags a{
        display:inline-flex;
        align-items:center;
        padding: 8px 10px;
        border: 1px dashed #d8cbb6;
        border-radius: 10px;
        text-decoration:none;
        color:#574b3d;
        font-size: 12px;
        background:#fff;
    }
    .watch-divider{
        height:1px;
        background: #ece1d1;
        border:0;
        margin: 6px 0 0;
    }

    .watch-filter{
        display:flex;
        flex-wrap:wrap;
        gap: 10px;
        align-items:center;
        padding: 12px 0 2px;
    }
    .filter-pill{
        display:inline-flex;
        align-items:center;
        gap: 10px;
        padding: 10px 12px;
        border: 1px solid #ddd2c3;
        border-radius: 12px;
        background: #fff;
        color:#574b3d;
        font-weight: 800;
        font-size: 12px;
    }
    .filter-pill i{color:#8a6b2e}
    .filter-pill select{
        border:none;
        background:transparent;
        font: inherit;
        color: #2b2116;
        outline:none;
        padding-right: 4px;
    }
    .filter-actions{
        display:flex;
        gap: 10px;
        align-items:center;
        flex-wrap:wrap;
    }
    .filter-btn{
        display:inline-flex;
        align-items:center;
        justify-content:center;
        padding: 10px 14px;
        border-radius: 12px;
        text-decoration:none;
        font-weight: 900;
        font-size: 12px;
        cursor:pointer;
        border:1px solid transparent;
    }
    .filter-apply{background:#151515;color:#fff}
    .filter-reset{background:#f6f1e8;color:#574b3d;border-color:#eadfce}
    .filter-note{
        margin: 6px 0 0;
        font-size: 13px;
        color:#776a59;
    }

    .watch-grid{
        display:grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 18px;
        padding-top: 10px;
    }
    .watch-card{
        background:#fff;
        border: 1px solid #ece1d1;
        border-radius: 18px;
        overflow:hidden;
        box-shadow: 0 12px 30px rgba(24,20,14,.06);
        transition: transform .2s ease, box-shadow .2s ease;
        display:flex;
        flex-direction:column;
        min-height: 330px;
    }
    .watch-card:hover{
        transform: translateY(-3px);
        box-shadow: 0 18px 42px rgba(24,20,14,.09);
    }
    .watch-media{
        background: #fff;
        padding: 18px 18px 10px;
        display:flex;
        align-items:center;
        justify-content:center;
        aspect-ratio: 1 / 1;
    }
    .watch-media img{
        width:100%;
        height:100%;
        object-fit: contain;
        display:block;
    }
    .watch-body{
        padding: 10px 16px 14px;
        display:grid;
        gap: 8px;
        flex: 1;
        text-align:center;
    }
    .watch-name{
        margin:0;
        font-size: 13px;
        line-height: 1.45;
        color:#2b2116;
        display:-webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow:hidden;
        min-height: 56px;
    }
    .watch-meta{
        display:flex;
        justify-content:center;
        gap: 10px;
        flex-wrap:wrap;
        font-size: 12px;
        color:#7a705f;
    }
    .watch-price{
        font-weight: 900;
        font-size: 16px;
        color:#2b2116;
    }
    .watch-old{
        font-size: 12px;
        color:#8a8376;
        text-decoration: line-through;
        margin-right: 8px;
        font-weight: 700;
    }
    .watch-badge{
        display:inline-flex;
        align-items:center;
        justify-content:center;
        gap:8px;
        padding: 7px 10px;
        border-radius: 999px;
        background: #fff7ea;
        border: 1px solid #f0dec2;
        color:#8a6b2e;
        font-weight: 900;
        font-size: 11px;
        width: max-content;
        margin: 0 auto;
    }

    .watch-pagination{
        display:flex;
        justify-content:center;
        align-items:center;
        gap: 10px;
        flex-wrap:wrap;
        margin-top: 10px;
    }
    .watch-pagination .page,
    .watch-pagination .nav,
    .watch-pagination .dots{
        min-width: 36px;
        height: 36px;
        padding: 0 12px;
        border-radius: 8px;
        display:inline-flex;
        align-items:center;
        justify-content:center;
        text-decoration:none;
        font-weight: 900;
        font-size: 12px;
        border: 1px solid #ece1d1;
        background:#fff;
        color:#2b2116;
    }
    .watch-pagination .page.is-active{
        background:#8b1e1e;
        border-color:#8b1e1e;
        color:#fff;
    }
    .watch-pagination .nav.is-disabled{
        opacity: .45;
        cursor:not-allowed;
    }
    .watch-quote{
        margin: 10px 0 0;
        text-align:center;
        color:#6e6658;
        font-size: 13px;
        line-height: 1.8;
    }
    .watch-quote em{font-style: italic;}

    .watch-empty{
        background:#fff;
        border: 1px solid #ece1d1;
        border-radius: 18px;
        padding: 34px 18px;
        text-align:center;
        color:#6e6658;
        box-shadow: 0 12px 30px rgba(24,20,14,.06);
    }
    .watch-empty a{
        display:inline-flex;
        margin-top: 12px;
        padding: 10px 14px;
        border-radius: 12px;
        background:#151515;
        color:#fff;
        text-decoration:none;
        font-weight: 900;
    }

    @media (max-width: 1100px){
        .watch-grid{grid-template-columns: repeat(2, minmax(0, 1fr));}
        .watch-banner img{height: 260px;}
    }
    @media (max-width: 700px){
        .watch-wrap{width:min(1280px, calc(100% - 24px));}
        .watch-banner img{height: 210px;}
        .filter-actions{width:100%}
        .filter-btn{flex: 1}
    }
</style>

<section class="watch-wrap">
    <nav class="watch-breadcrumb" aria-label="Breadcrumb">
        <a href="?ctrl=page&act=home">Trang chủ</a>
        <span>/</span>
        <a href="?ctrl=product&act=list&type=watch">Đồng hồ</a>
        <span>/</span>
        <span><?= htmlspecialchars($categoryLabel) ?></span>
    </nav>

    <h1 class="watch-heading"><?= htmlspecialchars($heroTitle) ?></h1>

    <div class="watch-banner">
        <img src="<?= htmlspecialchars($bannerImage) ?>" alt="<?= htmlspecialchars($categoryLabel) ?>">
    </div>

    <p class="watch-desc"><?= htmlspecialchars($heroDesc) ?></p>

    <section class="watch-brands" aria-label="Thương hiệu">
        <div>
            <h3>Các hãng đồng hồ <?= $isCouplePage ? 'đôi' : ($isMenPage ? 'nam' : ($isWomenPage ? 'nữ' : '')) ?> danh tiếng:</h3>
            <div class="watch-brand-tags">
                <?php foreach ($brandPopular as $brand): ?>
                    <a href="?ctrl=product&act=list&type=<?= urlencode($type) ?>&brand=<?= urlencode($brand) ?>"><?= htmlspecialchars($brand) ?></a>
                <?php endforeach; ?>
            </div>
        </div>

        <div>
            <h3>Các hãng đồng hồ <?= $isCouplePage ? 'đôi' : ($isMenPage ? 'nam' : ($isWomenPage ? 'nữ' : '')) ?> Thụy Sỹ:</h3>
            <div class="watch-brand-tags">
                <?php foreach ($brandSwiss as $brand): ?>
                    <a href="?ctrl=product&act=list&type=<?= urlencode($type) ?>&brand=<?= urlencode($brand) ?>"><?= htmlspecialchars($brand) ?></a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <hr class="watch-divider">

    <form class="watch-filter" method="get" action="">
        <input type="hidden" name="ctrl" value="product">
        <input type="hidden" name="act" value="list">

        <span class="filter-pill"><i class="fa-solid fa-sliders"></i> Bộ lọc</span>

        <label class="filter-pill" title="Thương hiệu">
            <span>Thương hiệu</span>
            <select name="brand">
                <option value="all" <?= $activeBrand === 'all' ? 'selected' : '' ?>>Tất cả</option>
                <?php foreach (array_merge($brandPopular, $brandSwiss) as $brand): ?>
                    <option value="<?= htmlspecialchars($brand) ?>" <?= $activeBrand === $brand ? 'selected' : '' ?>><?= htmlspecialchars($brand) ?></option>
                <?php endforeach; ?>
            </select>
        </label>

        <label class="filter-pill" title="Từ khóa">
            <span>Từ khóa</span>
            <input name="keyword" value="<?= htmlspecialchars($activeKeyword) ?>" placeholder="VD: Limited, Presage..." style="border:none;background:transparent;font:inherit;outline:none;color:#2b2116;min-width:160px;">
        </label>

        <label class="filter-pill" title="Lọc theo giá">
            <span>Lọc theo giá</span>
            <select name="price">
                <option value="all" <?= $activePrice === 'all' ? 'selected' : '' ?>>Tất cả</option>
                <option value="under_2000000" <?= $activePrice === 'under_2000000' ? 'selected' : '' ?>>Dưới 2 triệu</option>
                <option value="2000000_3000000" <?= $activePrice === '2000000_3000000' ? 'selected' : '' ?>>2 - 3 triệu</option>
                <option value="3000000_4000000" <?= $activePrice === '3000000_4000000' ? 'selected' : '' ?>>3 - 4 triệu</option>
                <option value="4000000_5000000" <?= $activePrice === '4000000_5000000' ? 'selected' : '' ?>>4 - 5 triệu</option>
                <option value="over_5000000" <?= $activePrice === 'over_5000000' ? 'selected' : '' ?>>Trên 5 triệu</option>
                <option value="5000000_10000000" <?= $activePrice === '5000000_10000000' ? 'selected' : '' ?>>5 - 10 triệu</option>
                <option value="over_10000000" <?= $activePrice === 'over_10000000' ? 'selected' : '' ?>>Trên 10 triệu</option>
            </select>
        </label>

        <label class="filter-pill" title="Giới tính">
            <span>Giới tính</span>
            <select name="type" onchange="this.form.submit()">
                <option value="watch" <?= $type === 'watch' ? 'selected' : '' ?>>Tất cả</option>
                <option value="men" <?= $type === 'men' ? 'selected' : '' ?>>Nam</option>
                <option value="women" <?= $type === 'women' ? 'selected' : '' ?>>Nữ</option>
                <option value="couple" <?= $type === 'couple' ? 'selected' : '' ?>>Cặp đôi</option>
            </select>
        </label>

        <label class="filter-pill" title="Chất liệu dây">
            <span>Chất liệu dây</span>
            <select name="strap">
                <option value="all" <?= $activeStrap === 'all' ? 'selected' : '' ?>>Tất cả</option>
                <option value="kim_loai" <?= $activeStrap === 'kim_loai' ? 'selected' : '' ?>>Kim loại</option>
                <option value="day_da" <?= $activeStrap === 'day_da' ? 'selected' : '' ?>>Dây da</option>
                <option value="cao_su" <?= $activeStrap === 'cao_su' ? 'selected' : '' ?>>Cao su</option>
                <option value="vai" <?= $activeStrap === 'vai' ? 'selected' : '' ?>>Vải / NATO</option>
                <option value="titanium" <?= $activeStrap === 'titanium' ? 'selected' : '' ?>>Titanium</option>
                <option value="do_mi" <?= $activeStrap === 'do_mi' ? 'selected' : '' ?>>Đô mi (Two-tone)</option>
                <option value="luoi" <?= $activeStrap === 'luoi' ? 'selected' : '' ?>>Dây lưới</option>
                <option value="lac_tay" <?= $activeStrap === 'lac_tay' ? 'selected' : '' ?>>Dây lắc tay</option>
            </select>
        </label>

        <label class="filter-pill" title="Chất liệu mặt kính">
            <span>Chất liệu mặt kính</span>
            <select name="glass">
                <option value="all" <?= $activeGlass === 'all' ? 'selected' : '' ?>>Tất cả</option>
                <option value="sapphire" <?= $activeGlass === 'sapphire' ? 'selected' : '' ?>>Sapphire</option>
                <option value="mineral" <?= $activeGlass === 'mineral' ? 'selected' : '' ?>>Mineral / Kính cứng</option>
                <option value="hardlex" <?= $activeGlass === 'hardlex' ? 'selected' : '' ?>>Hardlex</option>
            </select>
        </label>

        <label class="filter-pill" title="Bộ máy & năng lượng">
            <span>Bộ máy</span>
            <select name="movement">
                <option value="all" <?= $activeMovement === 'all' ? 'selected' : '' ?>>Tất cả</option>
                <option value="automatic" <?= $activeMovement === 'automatic' ? 'selected' : '' ?>>Automatic</option>
                <option value="quartz" <?= $activeMovement === 'quartz' ? 'selected' : '' ?>>Quartz (pin)</option>
                <option value="solar" <?= $activeMovement === 'solar' ? 'selected' : '' ?>>Solar</option>
                <option value="eco-drive" <?= $activeMovement === 'eco-drive' ? 'selected' : '' ?>>Eco-Drive</option>
            </select>
        </label>

        <label class="filter-pill" title="Sắp xếp">
            <span>Sắp xếp</span>
            <select name="sort">
                <option value="newest" <?= $activeSort === 'newest' ? 'selected' : '' ?>>Mới nhất</option>
                <option value="price_asc" <?= $activeSort === 'price_asc' ? 'selected' : '' ?>>Giá tăng dần</option>
                <option value="price_desc" <?= $activeSort === 'price_desc' ? 'selected' : '' ?>>Giá giảm dần</option>
                <option value="stock_desc" <?= $activeSort === 'stock_desc' ? 'selected' : '' ?>>Tồn kho nhiều</option>
                <option value="name_asc" <?= $activeSort === 'name_asc' ? 'selected' : '' ?>>Tên A - Z</option>
            </select>
        </label>

        <div class="filter-actions">
            <button class="filter-btn filter-apply" type="submit">Áp dụng</button>
            <?php if (($activeSort !== 'newest') || ($activePrice !== 'all') || ($activeBrand !== 'all') || ($activeStrap !== 'all') || ($activeGlass !== 'all') || ($activeMovement !== 'all') || ($activeKeyword !== '')): ?>
                <a class="filter-btn filter-reset" href="<?= htmlspecialchars($catalogBaseUrl ?? ('?ctrl=product&act=list&type=' . urlencode($type))) ?>">Xóa lọc</a>
            <?php endif; ?>
        </div>
    </form>

    <div class="filter-note">Bộ lọc sẽ được giữ lại khi bạn chuyển trang.</div>

    <?php if (!empty($watchList)): ?>
        <section class="watch-grid" aria-label="Danh sách sản phẩm">
            <?php foreach ($watchList as $sp): ?>
                <?php
                    $name = (string)($sp['ten_san_pham'] ?? '');
                    $price = (float)($sp['gia'] ?? 0);
                    $priceOld = (float)($sp['gia_goc'] ?? 0);
                    $stock = max(0, (int)($sp['tong_ton'] ?? 0));
                    $brand = trim(strtok($name, ' '));
                ?>
                <article class="watch-card">
                    <a class="watch-media" href="?ctrl=product&act=detail&id=<?= htmlspecialchars((string)($sp['san_pham_id'] ?? '')) ?>">
                        <img src="<?= htmlspecialchars(luxora_img_src($sp['hinh_anh'] ?? '')) ?>" alt="<?= htmlspecialchars($name) ?>" onerror="this.onerror=null;this.src='public/img/noimage.svg';">
                    </a>
                    <div class="watch-body">
                        <h3 class="watch-name"><?= htmlspecialchars($name) ?></h3>
                        <div class="watch-meta">
                            <span><?= htmlspecialchars($brand !== '' ? $brand : 'Chính hãng') ?></span>
                            <span>·</span>
                            <span><?= $stock > 0 ? 'Còn hàng' : 'Hết hàng' ?></span>
                        </div>
                        <div class="watch-price">
                            <?php if ($priceOld > 0 && $priceOld > $price): ?>
                                <span class="watch-old"><?= number_format($priceOld, 0, ',', '.') ?> đ</span>
                            <?php endif; ?>
                            <?= number_format($price, 0, ',', '.') ?> đ
                        </div>
                        <div class="watch-badge"><i class="fa-solid fa-credit-card"></i> Trả góp 0%</div>
                    </div>
                </article>
            <?php endforeach; ?>
        </section>
    <?php else: ?>
        <div class="watch-empty">
            <h3 style="margin:0 0 8px;color:#2b2116;">Chưa có sản phẩm phù hợp</h3>
            <div>Bạn thử đổi bộ lọc hoặc quay về trang danh mục để xem thêm sản phẩm nhé.</div>
            <a href="?ctrl=product&act=list&type=<?= urlencode($type) ?>">Xem lại danh mục</a>
        </div>
    <?php endif; ?>

    <?= luxora_render_pagination($paginationBaseUrl, (int)($pagination['currentPage'] ?? 1), (int)($pagination['totalPages'] ?? 1)) ?>

    <div class="watch-quote">
        <em>“Thành công là khi bạn tự tin với chính mình, dù không ai nhìn thấy.”</em> — Henry Ford
    </div>
</section>
