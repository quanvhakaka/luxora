<?php
    $type = 'jewelry';
    $filterState = $filterState ?? [];
    $activePrice = $filterState['price'] ?? ($_GET['price'] ?? 'all');
    $activeSort = $filterState['sort'] ?? ($_GET['sort'] ?? 'newest');
    $activeBrand = $filterState['brand'] ?? ($_GET['brand'] ?? 'all');
    $activeKeyword = trim((string)($filterState['keyword'] ?? ($_GET['keyword'] ?? '')));

    $catalogBaseUrl = $catalogBaseUrl ?? '?ctrl=product&act=list&type=jewelry';
    $paginationBaseUrl = $paginationBaseUrl ?? $catalogBaseUrl;

    $bannerImage = 'public/img/banner_jewelry.png';
    $brandList = ['Saga', 'Sokolov', 'Daniel Wellington', 'PNJ', 'DOJI'];
    try {
        require_once __DIR__ . '/../../Models/Brand.php';
        $brandModel = new Brand();
        $dbBrands = $brandModel->getActiveBrandNames('jewelry');
        if (!empty($dbBrands)) {
            $brandList = $dbBrands;
        }
    } catch (Throwable $e) {
        // keep fallback
    }
    $categoryTags = [
        'Nhan' => 'Nhẫn',
        'Day chuyen' => 'Dây chuyền',
        'Vong tay' => 'Vòng tay - Lắc tay',
        'Hoa tai' => 'Hoa tai',
        'Mat day chuyen' => 'Mặt dây chuyền',
        'Bac' => 'Trang sức bạc',
    ];

    function luxora_page_link_showcase($baseUrl, $page)
    {
        $baseUrl = (string)$baseUrl;
        $separator = (strpos($baseUrl, '?') !== false) ? '&' : '?';
        return $baseUrl . $separator . 'page=' . (int)$page;
    }

    function luxora_render_pagination_showcase($baseUrl, $currentPage, $totalPages)
    {
        $currentPage = (int)$currentPage;
        $totalPages = (int)$totalPages;
        if ($totalPages <= 1) return '';

        $items = [];
        $items[] = 1;
        if ($totalPages >= 2) $items[] = 2;
        $start = max(3, $currentPage - 1);
        $end = min($totalPages - 2, $currentPage + 1);
        for ($i = $start; $i <= $end; $i++) $items[] = $i;
        if ($totalPages - 1 > 2) $items[] = $totalPages - 1;
        $items[] = $totalPages;
        $items = array_values(array_unique(array_filter($items, fn($v)=>$v>=1 && $v<=$totalPages)));
        sort($items);

        ob_start();
?>
        <nav class="showcase-pagination" aria-label="Phân trang">
            <?php if ($currentPage > 1): ?>
                <a class="nav" href="<?= htmlspecialchars(luxora_page_link_showcase($baseUrl, $currentPage - 1)) ?>" aria-label="Trang trước"><i class="fa-solid fa-chevron-left"></i></a>
            <?php else: ?>
                <span class="nav is-disabled" aria-hidden="true"><i class="fa-solid fa-chevron-left"></i></span>
            <?php endif; ?>

            <?php $prev = 0; foreach ($items as $p): ?>
                <?php if ($prev && $p - $prev > 1): ?><span class="dots" aria-hidden="true">…</span><?php endif; ?>
                <?php if ($p === $currentPage): ?>
                    <span class="page is-active"><?= (int)$p ?></span>
                <?php else: ?>
                    <a class="page" href="<?= htmlspecialchars(luxora_page_link_showcase($baseUrl, $p)) ?>"><?= (int)$p ?></a>
                <?php endif; ?>
            <?php $prev = $p; endforeach; ?>

            <?php if ($currentPage < $totalPages): ?>
                <a class="nav" href="<?= htmlspecialchars(luxora_page_link_showcase($baseUrl, $currentPage + 1)) ?>" aria-label="Trang sau"><i class="fa-solid fa-chevron-right"></i></a>
            <?php else: ?>
                <span class="nav is-disabled" aria-hidden="true"><i class="fa-solid fa-chevron-right"></i></span>
            <?php endif; ?>
        </nav>
<?php
        return ob_get_clean();
    }
?>

<style>
    .showcase-wrap{width:min(1280px,calc(100% - 40px));margin:18px auto 0;display:grid;gap:16px}
    .showcase-breadcrumb{display:flex;flex-wrap:wrap;gap:8px;font-size:13px;color:#7a705f}
    .showcase-breadcrumb a{color:inherit;text-decoration:none}
    .showcase-breadcrumb a:hover{text-decoration:underline}
    .showcase-title{margin:0;text-align:center;font-size:18px;font-weight:900;color:#2b2116}
    .showcase-banner{border-radius:22px;overflow:hidden;border:1px solid #ece1d1;background:#fff;box-shadow:0 18px 44px rgba(24,20,14,.07)}
    .showcase-banner img{width:100%;height:300px;object-fit:cover;display:block}
    .showcase-desc{margin:0;text-align:center;font-size:13px;line-height:1.8;color:#6e6658;padding:0 10px 4px}
    .showcase-tags{display:flex;flex-wrap:wrap;gap:10px;justify-content:center}
    .showcase-tags a{display:inline-flex;align-items:center;padding:8px 10px;border:1px dashed #d8cbb6;border-radius:10px;text-decoration:none;color:#574b3d;font-size:12px;background:#fff}
    .showcase-filter{display:flex;flex-wrap:wrap;gap:10px;align-items:center;padding:10px 0 0}
    .filter-pill{display:inline-flex;align-items:center;gap:10px;padding:10px 12px;border:1px solid #ddd2c3;border-radius:12px;background:#fff;color:#574b3d;font-weight:800;font-size:12px}
    .filter-pill i{color:#8a6b2e}
    .filter-pill select,.filter-pill input{border:none;background:transparent;font:inherit;outline:none;color:#2b2116;min-width:160px}
    .filter-actions{display:flex;gap:10px;align-items:center;flex-wrap:wrap}
    .filter-btn{display:inline-flex;align-items:center;justify-content:center;padding:10px 14px;border-radius:12px;text-decoration:none;font-weight:900;font-size:12px;cursor:pointer;border:1px solid transparent}
    .filter-apply{background:#151515;color:#fff}
    .filter-reset{background:#f6f1e8;color:#574b3d;border-color:#eadfce}
    .filter-note{margin:6px 0 0;font-size:13px;color:#776a59;text-align:center}

    .showcase-grid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:18px;padding-top:10px}
    .showcase-card{background:#fff;border:1px solid #ece1d1;border-radius:18px;overflow:hidden;box-shadow:0 12px 30px rgba(24,20,14,.06);transition:transform .2s ease, box-shadow .2s ease;display:flex;flex-direction:column;min-height:330px}
    .showcase-card:hover{transform:translateY(-3px);box-shadow:0 18px 42px rgba(24,20,14,.09)}
    .showcase-media{background:#fff;padding:18px 18px 10px;display:flex;align-items:center;justify-content:center;aspect-ratio:1/1}
    .showcase-media img{width:100%;height:100%;object-fit:contain;display:block}
    .showcase-body{padding:10px 16px 14px;display:grid;gap:8px;flex:1;text-align:center}
    .showcase-name{margin:0;font-size:13px;line-height:1.45;color:#2b2116;display:-webkit-box;-webkit-line-clamp:3;-webkit-box-orient:vertical;overflow:hidden;min-height:56px}
    .showcase-price{font-weight:900;font-size:16px;color:#2b2116}
    .showcase-old{font-size:12px;color:#8a8376;text-decoration:line-through;margin-right:8px;font-weight:700}
    .showcase-badge{display:inline-flex;align-items:center;justify-content:center;gap:8px;padding:7px 10px;border-radius:999px;background:#fff7ea;border:1px solid #f0dec2;color:#8a6b2e;font-weight:900;font-size:11px;width:max-content;margin:0 auto}

    .showcase-pagination{display:flex;justify-content:center;align-items:center;gap:10px;flex-wrap:wrap;margin-top:10px}
    .showcase-pagination .page,.showcase-pagination .nav,.showcase-pagination .dots{min-width:36px;height:36px;padding:0 12px;border-radius:8px;display:inline-flex;align-items:center;justify-content:center;text-decoration:none;font-weight:900;font-size:12px;border:1px solid #ece1d1;background:#fff;color:#2b2116}
    .showcase-pagination .page.is-active{background:#8b1e1e;border-color:#8b1e1e;color:#fff}
    .showcase-pagination .nav.is-disabled{opacity:.45;cursor:not-allowed}

    .empty{background:#fff;border:1px solid #ece1d1;border-radius:18px;padding:34px 18px;text-align:center;color:#6e6658;box-shadow:0 12px 30px rgba(24,20,14,.06)}
    @media (max-width:1100px){.showcase-grid{grid-template-columns:repeat(2,minmax(0,1fr))}.showcase-banner img{height:240px}}
    @media (max-width:700px){.showcase-wrap{width:min(1280px,calc(100% - 24px))}.showcase-banner img{height:200px}.filter-actions{width:100%}.filter-btn{flex:1}.showcase-grid{grid-template-columns:1fr}}
</style>

<section class="showcase-wrap">
    <nav class="showcase-breadcrumb" aria-label="Breadcrumb">
        <a href="?ctrl=page&act=home">Trang chủ</a><span>/</span>
        <span>Trang sức</span>
    </nav>

    <h1 class="showcase-title">Trang sức & quà tặng tinh tế</h1>
    <div class="showcase-banner"><img src="<?= htmlspecialchars($bannerImage) ?>" alt="Trang sức"></div>
    <p class="showcase-desc">Chọn nhẫn, dây chuyền, hoa tai, vòng tay theo phong cách dễ phối cùng đồng hồ. Có thể lọc theo thương hiệu, giá và từ khóa.</p>

    <div class="showcase-tags" aria-label="Gợi ý nhanh">
        <?php foreach ($categoryTags as $k => $label): ?>
            <a href="?ctrl=product&act=list&type=jewelry&keyword=<?= urlencode($k) ?>"><?= htmlspecialchars($label) ?></a>
        <?php endforeach; ?>
        <a href="?ctrl=product&act=list&type=accessory">Phụ kiện da</a>
    </div>

    <form class="showcase-filter" method="get" action="">
        <input type="hidden" name="ctrl" value="product">
        <input type="hidden" name="act" value="list">
        <input type="hidden" name="type" value="jewelry">

        <span class="filter-pill"><i class="fa-solid fa-sliders"></i> Bộ lọc</span>

        <label class="filter-pill" title="Thương hiệu">
            <span>Thương hiệu</span>
            <select name="brand">
                <option value="all" <?= $activeBrand === 'all' ? 'selected' : '' ?>>Tất cả</option>
                <?php foreach ($brandList as $b): ?>
                    <option value="<?= htmlspecialchars($b) ?>" <?= $activeBrand === $b ? 'selected' : '' ?>><?= htmlspecialchars($b) ?></option>
                <?php endforeach; ?>
            </select>
        </label>

        <label class="filter-pill" title="Từ khóa">
            <span>Từ khóa</span>
            <input name="keyword" value="<?= htmlspecialchars($activeKeyword) ?>" placeholder="VD: Nhẫn, bạc...">
        </label>

        <label class="filter-pill" title="Lọc theo giá">
            <span>Giá</span>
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
            <?php if (($activeSort !== 'newest') || ($activePrice !== 'all') || ($activeBrand !== 'all') || ($activeKeyword !== '')): ?>
                <a class="filter-btn filter-reset" href="<?= htmlspecialchars($catalogBaseUrl) ?>">Xóa lọc</a>
            <?php endif; ?>
        </div>
    </form>

    <div class="filter-note">Bộ lọc sẽ được giữ lại khi bạn chuyển trang.</div>

    <?php if (!empty($jewelryList)): ?>
        <section class="showcase-grid" aria-label="Danh sách trang sức">
            <?php foreach ($jewelryList as $sp): ?>
                <?php
                    $name = (string)($sp['ten_san_pham'] ?? '');
                    $price = (float)($sp['gia'] ?? 0);
                    $priceOld = (float)($sp['gia_goc'] ?? 0);
                ?>
                <article class="showcase-card">
                    <a class="showcase-media" href="?ctrl=product&act=detail&id=<?= htmlspecialchars((string)($sp['san_pham_id'] ?? '')) ?>">
                        <img src="public/img/<?= htmlspecialchars($sp['hinh_anh'] ?? '') ?>" alt="<?= htmlspecialchars($name) ?>" onerror="this.onerror=null;this.src='public/img/noimage.svg';">
                    </a>
                    <div class="showcase-body">
                        <h3 class="showcase-name"><?= htmlspecialchars($name) ?></h3>
                        <div class="showcase-price">
                            <?php if ($priceOld > 0 && $priceOld > $price): ?><span class="showcase-old"><?= number_format($priceOld, 0, ',', '.') ?> đ</span><?php endif; ?>
                            <?= number_format($price, 0, ',', '.') ?> đ
                        </div>
                        <div class="showcase-badge"><i class="fa-solid fa-gift"></i> Gói quà theo yêu cầu</div>
                    </div>
                </article>
            <?php endforeach; ?>
        </section>
    <?php else: ?>
        <div class="empty">
            <h3 style="margin:0 0 8px;color:#2b2116;">Chưa có sản phẩm phù hợp</h3>
            <div>Bạn thử đổi bộ lọc hoặc từ khóa để xem thêm sản phẩm nhé.</div>
        </div>
    <?php endif; ?>

    <?= luxora_render_pagination_showcase($paginationBaseUrl, (int)($pagination['currentPage'] ?? 1), (int)($pagination['totalPages'] ?? 1)) ?>
</section>
