<?php
$keyword = $_GET['keyword'] ?? '';
$productList = $productList ?? [];
$searchMeta = $searchMeta ?? [
    'min_price' => 0,
    'max_price' => 50000000,
    'categories' => [],
    'status_counts' => ['in_stock_count' => 0, 'out_of_stock_count' => 0]
];

// Current filter values from URL
$curr_min = $_GET['min_price'] ?? $searchMeta['min_price'];
$curr_max = $_GET['max_price'] ?? $searchMeta['max_price'];
$curr_cat = $_GET['category_id'] ?? '';
$curr_status = $_GET['status'] ?? '';
$curr_brand = $_GET['brand'] ?? '';
?>
<style>
.search-container {
    width: min(1320px, calc(100% - 40px));
    margin: 32px auto;
    display: flex;
    gap: 32px;
}

/* Sidebar Styling */
.search-sidebar {
    width: 280px;
    flex-shrink: 0;
}
.filter-box {
    background: #fff;
    border: 1px solid #eadfce;
    border-radius: 20px;
    padding: 24px;
    margin-bottom: 24px;
    box-shadow: 0 8px 24px rgba(24,20,14,.04);
}
.filter-title {
    font-size: 18px;
    font-weight: 700;
    margin-bottom: 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.filter-group {
    margin-bottom: 28px;
}
.filter-group:last-child { margin-bottom: 0; }
.filter-group-label {
    font-size: 14px;
    font-weight: 600;
    color: #8e8477;
    margin-bottom: 16px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

/* Price Slider */
.price-slider-container {
    position: relative;
    height: 40px;
    margin-top: 10px;
}
.slider-track {
    position: absolute;
    width: 100%;
    height: 4px;
    background: #e5e7eb;
    border-radius: 2px;
    top: 50%;
    transform: translateY(-50%);
}
.slider-range {
    position: absolute;
    height: 4px;
    background: #b13f25;
    border-radius: 2px;
    top: 50%;
    transform: translateY(-50%);
}
.slider-input {
    position: absolute;
    width: 100%;
    background: none;
    pointer-events: none;
    -webkit-appearance: none;
    top: 50%;
    transform: translateY(-50%);
    margin: 0;
}
.slider-input::-webkit-slider-thumb {
    height: 18px;
    width: 18px;
    border-radius: 50%;
    background: #fff;
    border: 2px solid #b13f25;
    pointer-events: auto;
    -webkit-appearance: none;
    cursor: pointer;
    box-shadow: 0 2px 6px rgba(0,0,0,0.1);
}
.price-inputs {
    display: flex;
    gap: 8px;
    align-items: center;
    margin-top: 16px;
}
.price-inputs input {
    width: 100%;
    padding: 8px;
    border: 1px solid #decfb6;
    border-radius: 8px;
    font-size: 13px;
    text-align: center;
}
.apply-btn {
    width: 100%;
    margin-top: 16px;
    padding: 10px;
    background: #111;
    color: #fff;
    border: none;
    border-radius: 12px;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.2s;
}
.apply-btn:hover { background: #333; }

/* Filter Lists */
.filter-list { list-style: none; padding: 0; margin: 0; }
.filter-item {
    margin-bottom: 12px;
}
.filter-link {
    display: flex;
    justify-content: space-between;
    align-items: center;
    text-decoration: none;
    color: #444;
    font-size: 15px;
    transition: color 0.2s;
}
.filter-link:hover, .filter-link.active { color: #b13f25; font-weight: 600; }
.count-badge {
    font-size: 12px;
    background: #f3f4f6;
    padding: 2px 8px;
    border-radius: 99px;
    color: #6d6456;
}

/* Main Content Styling */
.search-content {
    flex: 1;
}
.search-hero {
    background: linear-gradient(135deg, #fffefc, #efe3d1);
    border: 1px solid #ebdfcf;
    border-radius: 28px;
    padding: 32px;
    margin-bottom: 32px;
    box-shadow: 0 12px 32px rgba(24,20,14,.05);
}
.search-title { font-size: 32px; margin-bottom: 8px; }
.search-sub { color: #6d6456; }

.products-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 24px;
}
.products-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 24px;
}

/* Product Card Enhancements */
.product-card {
    background: #fff;
    border: 1px solid #ece1d1;
    border-radius: 22px;
    overflow: hidden;
    text-decoration: none;
    color: inherit;
    transition: all .3s ease;
    display: flex;
    flex-direction: column;
}
.product-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 20px 40px rgba(24,20,14,.08);
}
.product-image {
    height: 280px;
    background: #f8f5f0;
    position: relative;
    overflow: hidden;
}
.product-image img { width: 100%; height: 100%; object-fit: cover; }
.stock-status {
    position: absolute;
    bottom: 12px;
    left: 12px;
    padding: 4px 10px;
    background: rgba(255,255,255,0.9);
    backdrop-filter: blur(4px);
    border-radius: 8px;
    font-size: 11px;
    font-weight: 600;
}
.stock-in { color: #15803d; }
.stock-out { color: #b91c1c; }

.product-info { padding: 20px; flex: 1; display: flex; flex-direction: column; }
.product-brand { font-size: 12px; color: #b13f25; font-weight: 700; text-transform: uppercase; margin-bottom: 4px; }
.product-name { font-size: 17px; font-weight: 700; line-height: 1.4; margin-bottom: 12px; }
.product-meta { display: flex; gap: 12px; font-size: 13px; color: #8e8477; margin-bottom: 16px; }
.product-price { font-size: 20px; font-weight: 800; color: #111; margin-top: auto; }

.empty-state {
    text-align: center;
    padding: 80px 40px;
    background: #fff;
    border-radius: 28px;
    border: 1px dashed #decfb6;
}

@media (max-width: 1024px) {
    .search-container { flex-direction: column; }
    .search-sidebar { width: 100%; display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
    .products-grid { grid-template-columns: repeat(2, 1fr); }
}
@media (max-width: 640px) {
    .search-sidebar { grid-template-columns: 1fr; }
    .products-grid { grid-template-columns: 1fr; }
}
</style>

<section class="search-container">
    <!-- Sidebar -->
    <aside class="search-sidebar">
        <form action="" method="get" id="filterForm">
            <input type="hidden" name="ctrl" value="product">
            <input type="hidden" name="act" value="search">
            <input type="hidden" name="keyword" value="<?= htmlspecialchars($keyword) ?>">
            
            <div class="filter-box">
                <div class="filter-title">Bộ lọc giá <i class="fa-solid fa-sliders"></i></div>
                
                <div class="filter-group">
                    <div class="filter-group-label">Khoảng giá (đ)</div>
                    <div class="price-slider-container">
                        <div class="slider-track"></div>
                        <div class="slider-range" id="priceRange"></div>
                        <input type="range" class="slider-input" id="minInput" 
                               min="<?= $searchMeta['min_price'] ?>" max="<?= $searchMeta['max_price'] ?>" 
                               value="<?= $curr_min ?>" step="100000">
                        <input type="range" class="slider-input" id="maxInput" 
                               min="<?= $searchMeta['min_price'] ?>" max="<?= $searchMeta['max_price'] ?>" 
                               value="<?= $curr_max ?>" step="100000">
                    </div>
                    <div class="price-inputs">
                        <input type="number" name="min_price" id="minText" value="<?= $curr_min ?>" placeholder="Từ">
                        <span>-</span>
                        <input type="number" name="max_price" id="maxText" value="<?= $curr_max ?>" placeholder="Đến">
                    </div>
                    <button type="submit" class="apply-btn">Áp dụng giá</button>
                </div>
            </div>

            <div class="filter-box">
                <div class="filter-group">
                    <div class="filter-group-label">Thương hiệu</div>
                    <ul class="filter-list">
                        <li class="filter-item">
                            <a href="?ctrl=product&act=search<?= !empty($curr_cat) ? '&category_id=' . $curr_cat : '' ?>" class="filter-link <?= $curr_brand === '' ? 'active' : '' ?>">
                                <span>Tât cả thương hiệu</span>
                            </a>
                        </li>
                        <?php 
                        // Simple test: Get brands directly from database
                        include_once "./Models/Database.php";
                        $db = new Database();
                        $brands = $db->query("SELECT MaTH, TenTH FROM thuong_hieu ORDER BY TenTH");
                        
                        if ($brands):
                            foreach ($brands as $brand):
                                $count = $db->queryOne("SELECT COUNT(*) as count FROM san_pham WHERE MaTH = ?", $brand['MaTH']);
                        ?>
                            <li class="filter-item">
                                <a href="?ctrl=product&act=search&brand=<?= htmlspecialchars($brand['TenTH']) ?><?= !empty($curr_cat) ? '&category_id=' . $curr_cat : '' ?>" class="filter-link <?= $curr_brand == $brand['TenTH'] ? 'active' : '' ?>">
                                    <span><?= htmlspecialchars($brand['TenTH']) ?></span>
                                    <span class="count-badge"><?= $count['count'] ?></span>
                                </a>
                            </li>
                        <?php 
                            endforeach;
                        else:
                        ?>
                            <li class="filter-item">
                                <p>Không có thương hiệu nào</p>
                            </li>
                        <?php endif; ?>
                    </ul>
                </div>

                <div class="filter-group">
                    <div class="filter-group-label">Danh mục</div>
                    <ul class="filter-list">
                        <li class="filter-item">
                            <a href="?ctrl=product&act=search&keyword=" class="filter-link <?= $curr_cat === '' ? 'active' : '' ?>">
                                <span>Tất cả danh mục</span>
                            </a>
                        </li>
                        <?php 
                        // Get categories directly from database
                        $categories = $db->query("SELECT id, ten_danh_muc FROM danh_muc ORDER BY ten_danh_muc");
                        
                        if ($categories):
                            foreach ($categories as $cat):
                                $count = $db->queryOne("SELECT COUNT(*) as count FROM san_pham WHERE danh_muc_id = ?", $cat['id']);
                        ?>
                            <li class="filter-item">
                                <a href="?ctrl=product&act=search&category_id=<?= $cat['id'] ?>" class="filter-link <?= $curr_cat == $cat['id'] ? 'active' : '' ?>">
                                    <span><?= $cat['ten_danh_muc'] ?></span>
                                    <span class="count-badge"><?= $count['count'] ?></span>
                                </a>
                            </li>
                        <?php 
                            endforeach;
                        else:
                        ?>
                            <li class="filter-item">
                                <p>Không có danh mục nào</p>
                            </li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
        </form>
    </aside>

    <!-- Main Content -->
    <main class="search-content">
        
                                                        
        <div class="search-hero">
            <?php
            $brand = $_GET['brand'] ?? null;
            $brandName = '';
            if (!empty($brand) && empty($keyword)) {
                // Lấy tên thương hiệu từ database
                include_once "./Models/Database.php";
                $db = new Database();
                $brandInfo = $db->queryOne("SELECT TenTH FROM thuong_hieu WHERE MaTH = ?", $brand);
                $brandName = $brandInfo['TenTH'] ?? '';
            }
            ?>
            
            <?php if (!empty($keyword)): ?>
                <h1 class="search-title">Kết quả tìm kiếm</h1>
                <p class="search-sub">Tìm thấy <strong><?= count($productList) ?></strong> sản phẩm phù hợp với "<?= htmlspecialchars($keyword) ?>"</p>
            <?php elseif (!empty($brandName)): ?>
                <h1 class="search-title"><?= htmlspecialchars($brandName) ?></h1>
                <p class="search-sub">Tìm thấy <strong><?= count($productList) ?></strong> sản phẩm thuộc thương hiệu <?= htmlspecialchars($brandName) ?></p>
            <?php else: ?>
                <h1 class="search-title">Kết quả tìm kiếm</h1>
                <p class="search-sub">Tìm thấy <strong><?= count($productList) ?></strong> sản phẩm phù hợp</p>
            <?php endif; ?>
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
                                <i class="<?= $isFav ? 'fa-solid' : 'fa-regular' ?> fa-heart"></i>
                            </div>
                            <img src="public/img/<?= htmlspecialchars($product['hinh_anh'] ?? 'placeholder.jpg') ?>" alt="<?= htmlspecialchars($product['ten_san_pham']) ?>">
                            <div class="stock-status <?= $ton > 0 ? 'stock-in' : 'stock-out' ?>">
                                <i class="fa-solid <?= $ton > 0 ? 'fa-check' : 'fa-xmark' ?>"></i>
                                <?= $ton > 0 ? "Còn $ton sp" : 'Hết hàng' ?>
                            </div>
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
    const minInput = document.getElementById('minInput');
    const maxInput = document.getElementById('maxInput');
    const minText = document.getElementById('minText');
    const maxText = document.getElementById('maxText');
    const range = document.getElementById('priceRange');

    function updateRange() {
        let minVal = parseInt(minInput.value);
        let maxVal = parseInt(maxInput.value);

        if (minVal > maxVal) {
            let temp = minVal;
            minVal = maxVal;
            maxVal = temp;
        }

        minText.value = minVal;
        maxText.value = maxVal;

        const minPercent = ((minVal - minInput.min) / (minInput.max - minInput.min)) * 100;
        const maxPercent = ((maxVal - minInput.min) / (minInput.max - minInput.min)) * 100;

        range.style.left = minPercent + '%';
        range.style.width = (maxPercent - minPercent) + '%';
    }

    minInput.addEventListener('input', updateRange);
    maxInput.addEventListener('input', updateRange);
    
    // Sync text to range
    minText.addEventListener('change', () => { minInput.value = minText.value; updateRange(); });
    maxText.addEventListener('change', () => { maxInput.value = maxText.value; updateRange(); });

    updateRange();

    const brandInputs = document.querySelectorAll('#filterForm input[name="brand"]');
    const keywordHidden = document.querySelector('#filterForm input[name="keyword"]');
    const filterForm = document.getElementById('filterForm');
    if (brandInputs.length > 0 && keywordHidden && filterForm) {
        brandInputs.forEach(function(input) {
            input.addEventListener('change', function () {
                keywordHidden.value = '';
                filterForm.submit();
            });
        });
    }

    // Sort basic logic
    const sortFilter = document.getElementById('sortFilter');
    if (sortFilter) {
        sortFilter.addEventListener('change', function () {
            const grid = document.querySelector('.products-grid');
            if (!grid) return;
            const cards = Array.from(grid.querySelectorAll('.product-card'));
            
            cards.sort((a, b) => {
                const pA = parseFloat(a.dataset.price);
                const pB = parseFloat(b.dataset.price);
                if (this.value === 'price_asc') return pA - pB;
                if (this.value === 'price_desc') return pB - pA;
                return 0; // Default or newest logic could be more complex
            });
            
            cards.forEach(c => grid.appendChild(c));
        });
    }
});
</script>
