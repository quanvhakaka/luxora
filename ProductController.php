<?php
class ProductController
{
    private function getCatalogFilterState()
    {
        $sort = $_GET['sort'] ?? 'newest';
        $price = $_GET['price'] ?? 'all';
        $brand = $_GET['brand'] ?? 'all';
        $strap = $_GET['strap'] ?? 'all';
        $glass = $_GET['glass'] ?? 'all';
        $movement = $_GET['movement'] ?? 'all';
        $keyword = trim((string)($_GET['keyword'] ?? ''));
        if (mb_strlen($keyword) > 60) {
            $keyword = mb_substr($keyword, 0, 60);
        }

        $allowedSorts = ['newest', 'price_asc', 'price_desc', 'stock_desc', 'name_asc'];
        $allowedPrices = [
            'all',
            'under_2000000',
            '2000000_3000000',
            '3000000_4000000',
            '4000000_5000000',
            '2000000_5000000',
            '5000000_10000000',
            'over_10000000',
            'over_5000000',
        ];
        $allowedBrands = [
            'all',
            'KOI',
            'Casio',
            'Orient',
            'Citizen',
            'Seiko',
            'G-Shock',
            'Saga',
            'Daniel Wellington',
            'Fossil',
            'SR Watch',
            'Titoni',
            'Doxa',
            'Mathey-Tissot',
            'Longines',
            'Frederique Constant',
            'Certina',
            'Mido',
            'Rado',
            'PNJ',
            'DOJI',
            'Sokolov',
        ];

        try {
            include_once("./Models/Brand.php");
            $brandModel = new Brand();
            $dbBrands = $brandModel->getActiveBrandNames('all');
            if (!empty($dbBrands)) {
                $allowedBrands = array_values(array_unique(array_merge(['all'], $dbBrands)));
            }
        } catch (Throwable $e) {
            // fallback to hard-coded list when DB chưa có bảng thuong_hieu
        }
        $allowedStraps = ['all', 'kim_loai', 'day_da', 'cao_su', 'vai', 'titanium', 'do_mi', 'luoi', 'lac_tay'];
        $allowedGlass = ['all', 'sapphire', 'mineral', 'hardlex'];
        $allowedMovements = ['all', 'automatic', 'quartz', 'solar', 'eco-drive'];

        if (!in_array($sort, $allowedSorts, true)) {
            $sort = 'newest';
        }

        if (!in_array($price, $allowedPrices, true)) {
            $price = 'all';
        }

        if (!in_array($brand, $allowedBrands, true)) {
            $brand = 'all';
        }

        if (!in_array($strap, $allowedStraps, true)) {
            $strap = 'all';
        }

        if (!in_array($glass, $allowedGlass, true)) {
            $glass = 'all';
        }

        if (!in_array($movement, $allowedMovements, true)) {
            $movement = 'all';
        }

        return [
            'sort' => $sort,
            'price' => $price,
            'brand' => $brand,
            'strap' => $strap,
            'glass' => $glass,
            'movement' => $movement,
            'keyword' => $keyword
        ];
    }

    private function getCatalogBaseUrl($type)
    {
        return '?ctrl=product&act=list&type=' . urlencode($type);
    }

    private function buildCatalogQueryParams($filterState)
    {
        $params = [
            'price' => $filterState['price'] ?? 'all',
            'sort' => $filterState['sort'] ?? 'newest',
            'brand' => $filterState['brand'] ?? 'all',
            'strap' => $filterState['strap'] ?? 'all',
            'glass' => $filterState['glass'] ?? 'all',
            'movement' => $filterState['movement'] ?? 'all',
            'keyword' => trim((string)($filterState['keyword'] ?? '')),
        ];

        return array_filter($params, function ($value, $key) {
            if ($value === '' || $value === null) {
                return false;
            }
            if ($key === 'sort') {
                return $value !== 'newest';
            }
            return $value !== 'all';
        }, ARRAY_FILTER_USE_BOTH);
    }

    private function matchesPriceFilter($priceValue, $priceFilter)
    {
        $priceValue = (int)$priceValue;

        switch ($priceFilter) {
            case 'under_2000000':
                return $priceValue < 2000000;
            case '2000000_3000000':
                return $priceValue >= 2000000 && $priceValue <= 3000000;
            case '3000000_4000000':
                return $priceValue > 3000000 && $priceValue <= 4000000;
            case '4000000_5000000':
                return $priceValue > 4000000 && $priceValue <= 5000000;
            case '2000000_5000000':
                return $priceValue >= 2000000 && $priceValue <= 5000000;
            case '5000000_10000000':
                return $priceValue > 5000000 && $priceValue <= 10000000;
            case 'over_10000000':
                return $priceValue > 10000000;
            case 'over_5000000':
                return $priceValue > 5000000;
            case 'all':
            default:
                return true;
        }
    }

    private function normalizeText($value)
    {
        return mb_strtolower(trim((string)$value));
    }

    private function productContainsAny($product, $needles)
    {
        $name = $this->normalizeText($product['ten_san_pham'] ?? '');
        $desc = $this->normalizeText($product['mo_ta'] ?? '');

        foreach ($needles as $needle) {
            $needle = $this->normalizeText($needle);
            if ($needle === '') {
                continue;
            }
            if (mb_strpos($name, $needle) !== false || mb_strpos($desc, $needle) !== false) {
                return true;
            }
        }

        return false;
    }

    private function matchesAttributeFilters($product, $filterState)
    {
        $keyword = trim((string)($filterState['keyword'] ?? ''));
        if ($keyword !== '' && !$this->productContainsAny($product, [$keyword])) {
            return false;
        }

        $brand = $filterState['brand'] ?? 'all';
        if ($brand !== 'all' && !$this->productContainsAny($product, [$brand])) {
            return false;
        }

        $strap = $filterState['strap'] ?? 'all';
        if ($strap !== 'all') {
            $strapKeywords = [
                'kim_loai' => ['kim loại', 'kim loai', 'inox', 'steel', 'thép'],
                'day_da' => ['dây da', 'day da', 'leather'],
                'cao_su' => ['cao su', 'rubber'],
                'vai' => ['dây vải', 'day vai', 'vải', 'nato'],
                'titanium' => ['titanium', 'ti tan', 'titan'],
                'do_mi' => ['đô mi', 'do mi', 'demi', 'two tone'],
                'luoi' => ['dây lưới', 'day luoi', 'mesh'],
                'lac_tay' => ['lắc tay', 'lac tay', 'bracelet'],
            ];
            $needles = $strapKeywords[$strap] ?? [];
            if (!empty($needles) && !$this->productContainsAny($product, $needles)) {
                return false;
            }
        }

        $glass = $filterState['glass'] ?? 'all';
        if ($glass !== 'all') {
            $glassKeywords = [
                'sapphire' => ['sapphire'],
                'mineral' => ['mineral', 'kính cứng', 'kinh cung'],
                'hardlex' => ['hardlex'],
            ];
            $needles = $glassKeywords[$glass] ?? [];
            if (!empty($needles) && !$this->productContainsAny($product, $needles)) {
                return false;
            }
        }

        $movement = $filterState['movement'] ?? 'all';
        if ($movement !== 'all') {
            $movementKeywords = [
                'automatic' => ['automatic', 'tự động', 'tu dong'],
                'quartz' => ['quartz', 'pin'],
                'solar' => ['solar', 'năng lượng ánh sáng', 'nang luong anh sang'],
                'eco-drive' => ['eco-drive', 'eco drive'],
            ];
            $needles = $movementKeywords[$movement] ?? [];
            if (!empty($needles) && !$this->productContainsAny($product, $needles)) {
                return false;
            }
        }

        return true;
    }

    private function filterAndSortProducts($products, $filterState)
    {
        $filtered = array_values(array_filter($products ?? [], function ($product) use ($filterState) {
            if (!$this->matchesPriceFilter((int)($product['gia'] ?? 0), $filterState['price'])) {
                return false;
            }

            return $this->matchesAttributeFilters($product, $filterState);
        }));

        usort($filtered, function ($left, $right) use ($filterState) {
            $leftPrice = (int)($left['gia'] ?? 0);
            $rightPrice = (int)($right['gia'] ?? 0);
            $leftStock = (int)($left['tong_ton'] ?? 0);
            $rightStock = (int)($right['tong_ton'] ?? 0);
            $leftId = (int)($left['san_pham_id'] ?? 0);
            $rightId = (int)($right['san_pham_id'] ?? 0);
            $leftName = mb_strtolower($left['ten_san_pham'] ?? '');
            $rightName = mb_strtolower($right['ten_san_pham'] ?? '');

            switch ($filterState['sort']) {
                case 'price_asc':
                    return $leftPrice <=> $rightPrice ?: ($rightId <=> $leftId);
                case 'price_desc':
                    return $rightPrice <=> $leftPrice ?: ($rightId <=> $leftId);
                case 'stock_desc':
                    return $rightStock <=> $leftStock ?: ($rightId <=> $leftId);
                case 'name_asc':
                    return $leftName <=> $rightName ?: ($rightId <=> $leftId);
                case 'newest':
                default:
                    return $rightId <=> $leftId;
            }
        });

        return $filtered;
    }

    private function buildPagination($allItems, $itemsPerPage, $currentPage)
    {
        $totalItems = count($allItems);
        $totalPages = max(1, (int)ceil($totalItems / $itemsPerPage));
        $currentPage = max(1, min($currentPage, $totalPages));
        $offset = ($currentPage - 1) * $itemsPerPage;

        return [
            'items' => array_slice($allItems, $offset, $itemsPerPage),
            'pagination' => [
                'currentPage' => $currentPage,
                'totalPages' => $totalPages,
                'totalItems' => $totalItems,
                'itemsPerPage' => $itemsPerPage
            ]
        ];
    }

    function list()
    {
        $type = $_GET['type'] ?? 'watch';

        if ($type === 'jewelry') {
            $this->jewelry();
            return;
        }

        if ($type === 'accessory') {
            $this->accessory();
            return;
        }

        $this->watches();
    }
    // ================== ĐỒNG HỒ ==================
    function watches()
    {
        include_once("./Models/Product.php");
        $productModel = new Product();
        $type = $_GET['type'] ?? 'watch';
        $itemsPerPage = 8;
        $currentPage = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $filterState = $this->getCatalogFilterState();

        if ($type === 'couple' || $type === 'watch_couple') {
            $productModel->seedCoupleProductsIfNeeded();
        }

        $allWatchList = $productModel->getWatches($type);
        $filteredWatchList = $this->filterAndSortProducts($allWatchList, $filterState);
        $paginationData = $this->buildPagination($filteredWatchList, $itemsPerPage, $currentPage);

        $watchList = $paginationData['items'];
        $pagination = $paginationData['pagination'];
        $watchNew = $productModel->getNewWatches($type);
        $watchCheap = $productModel->getCheapWatches($type);
        $catalogBaseUrl = $this->getCatalogBaseUrl($type);
        $filterParams = $this->buildCatalogQueryParams($filterState);
        $paginationBaseUrl = $catalogBaseUrl . (!empty($filterParams) ? '&' . http_build_query($filterParams) : '');
        $showcasePage = 'watch';
        include_once("./Views/user/showcase.php");
        return;

        $type = $_GET['type'] ?? 'watch';

        // Phân trang
        $itemsPerPage = 8;
        $currentPage = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        if ($currentPage < 1) $currentPage = 1;

        // Tổng sản phẩm
        $totalItems = $productModel->countWatches($type);
        $totalPages = ceil($totalItems / $itemsPerPage);

        if ($currentPage > $totalPages && $totalPages > 0) {
            $currentPage = $totalPages;
        }

        $offset = ($currentPage - 1) * $itemsPerPage;

        // Lấy sản phẩm
        $watchList = $productModel->getWatches($type, $itemsPerPage, $offset);

        // Sản phẩm mới
        $watchNew = $productModel->getNewWatches($type);

        // Giá thấp
        $watchCheap = $productModel->getCheapWatches($type);

        $pagination = [
            'currentPage' => $currentPage,
            'totalPages' => $totalPages,
            'totalItems' => $totalItems,
            'itemsPerPage' => $itemsPerPage
        ];

        return;
    }

    function jewelry()
    {
        include_once("./Models/Product.php");
        $productModel = new Product();
        $itemsPerPage = 8;
        $currentPage = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $filterState = $this->getCatalogFilterState();

        $allJewelry = $productModel->getJewelryOnlyCatalogProducts();
        $filteredJewelry = $this->filterAndSortProducts($allJewelry, $filterState);
        $paginationData = $this->buildPagination($filteredJewelry, $itemsPerPage, $currentPage);

        $jewelryList = $paginationData['items'];
        $pagination = $paginationData['pagination'];
        $jewelryNew = $productModel->getLatestJewelryOnlyProducts(4);
        $jewelryAffordable = $productModel->getAffordableJewelryOnlyProducts(4);
        $catalogBaseUrl = $this->getCatalogBaseUrl('jewelry');
        $filterParams = $this->buildCatalogQueryParams($filterState);
        $paginationBaseUrl = $catalogBaseUrl . (!empty($filterParams) ? '&' . http_build_query($filterParams) : '');
        $showcasePage = 'jewelry';
        include_once("./Views/user/showcase.php");
        return;

        // Phân trang
        $itemsPerPage = 8;
        $currentPage = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        if ($currentPage < 1) $currentPage = 1;

        $totalItems = $productModel->countJewelryOnlyProducts();
        $totalPages = ceil($totalItems / $itemsPerPage);

        if ($currentPage > $totalPages && $totalPages > 0) {
            $currentPage = $totalPages;
        }

        $offset = ($currentPage - 1) * $itemsPerPage;

        // Lấy dữ liệu
        $jewelryList = $productModel->getJewelryOnlyCatalogProducts($itemsPerPage, $offset);
        $jewelryNew = $productModel->getLatestJewelryOnlyProducts(4);
        $jewelryAffordable = $productModel->getAffordableJewelryOnlyProducts(4);

        $pagination = [
            'currentPage' => $currentPage,
            'totalPages' => $totalPages,
            'totalItems' => $totalItems,
            'itemsPerPage' => $itemsPerPage
        ];

        return;
    }

    function accessory()
    {
        include_once("./Models/Product.php");
        $productModel = new Product();
        $itemsPerPage = 8;
        $currentPage = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $filterState = $this->getCatalogFilterState();

        $allAccessories = $productModel->getLeatherAccessoryCatalogProducts();
        $filteredAccessories = $this->filterAndSortProducts($allAccessories, $filterState);
        $paginationData = $this->buildPagination($filteredAccessories, $itemsPerPage, $currentPage);

        $accessoryList = $paginationData['items'];
        $pagination = $paginationData['pagination'];
        $accessoryNew = $productModel->getLatestLeatherAccessoryProducts(4);
        $accessoryAffordable = $productModel->getAffordableLeatherAccessoryProducts(4);
        $catalogBaseUrl = $this->getCatalogBaseUrl('accessory');
        $filterParams = $this->buildCatalogQueryParams($filterState);
        $paginationBaseUrl = $catalogBaseUrl . (!empty($filterParams) ? '&' . http_build_query($filterParams) : '');
        include_once("./Views/user/accessoryCatalogFull.php");
        return;

        $itemsPerPage = 8;
        $currentPage = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        if ($currentPage < 1) $currentPage = 1;

        $totalItems = $productModel->countLeatherAccessoryProducts();
        $totalPages = ceil($totalItems / $itemsPerPage);

        if ($currentPage > $totalPages && $totalPages > 0) {
            $currentPage = $totalPages;
        }

        $offset = ($currentPage - 1) * $itemsPerPage;

        $accessoryList = $productModel->getLeatherAccessoryCatalogProducts($itemsPerPage, $offset);
        $accessoryNew = $productModel->getLatestLeatherAccessoryProducts(4);
        $accessoryAffordable = $productModel->getAffordableLeatherAccessoryProducts(4);

        $pagination = [
            'currentPage' => $currentPage,
            'totalPages' => $totalPages,
            'totalItems' => $totalItems,
            'itemsPerPage' => $itemsPerPage
        ];

        return;
    }

    function detail($id)
    {
        include_once("./Models/Product.php");
        $productModel = new Product();

        $productDetail = $productModel->getById($id);
        $productVarian = $productModel->getbyidvarian($id);
        $productMau = $productModel->getbyidmau($id);

        $selectedColor = $_GET['mau_id'] ?? ($productMau[0]['id'] ?? null);
        $selectedVarian = $_GET['varian_id'] ?? ($productVarian[0]['id'] ?? null);

        // Lấy giá
        $selectedPrice = 0;
        foreach ($productVarian as $varian) {
            if ($varian['id'] == $selectedVarian) {
                $selectedPrice = $varian['gia_giam'] > 0 
                    ? $varian['gia_giam'] 
                    : $varian['gia'];
                break;
            }
        }

        include_once("./Models/Comment.php");
        $commentModel = new Comment();
        $commentList = $commentModel->getbyidproduct($id);

        // Review
        include_once("./Models/Review.php");
        $reviewModel = new Review();
        $reviewList = $reviewModel->getbyidreview($id);

        // Related + more items for sliders
        $productRelated = array_values(array_filter($productModel->getRelatedProducts(12), function ($p) use ($id) {
            return (int)($p['san_pham_id'] ?? 0) !== (int)$id;
        }));

        $youMayLike = array_values(array_filter($productModel->getLatestCatalogProducts('watch', 12), function ($p) use ($id) {
            return (int)($p['san_pham_id'] ?? 0) !== (int)$id;
        }));

        include_once("./Views/user/detail.php");
    }

    function search()
    {
        $keyword = $_GET['keyword'] ?? '';

        include_once("./Models/Product.php");
        $productModel = new Product();

        $productList = $productModel->search($keyword);

        include_once("./Views/user/productSearch.php");
    }

    function addcomment()
    {
        $noi_dung = $_POST['noi_dung'] ?? '';
        $san_pham_id = $_POST['product_id'] ?? '';
        $ngay_tao = date('Y-m-d H:i:s');

        if (!isset($_SESSION['user'])) {
            $_SESSION['message'] = 'Vui lòng đăng nhập để bình luận';
            header("Location: ?ctrl=product&act=detail&id=$san_pham_id");
            exit;
        }

        $nguoi_dung_id = $_SESSION['user']['id'];

        include_once("./Models/Comment.php");
        $commentModel = new Comment();
        $commentModel->addcomment($noi_dung, $san_pham_id, $nguoi_dung_id, $ngay_tao);

        $_SESSION['message'] = 'Bình luận thành công';
        header("Location: ?ctrl=product&act=detail&id=$san_pham_id");
        exit;
    }

    function addreview()
    {
        if (!isset($_SESSION['user'])) {
            $_SESSION['message'] = 'Vui lòng đăng nhập để đánh giá sản phẩm';
            $id = isset($_POST['san_pham_id']) ? (int)$_POST['san_pham_id'] : 0;
            header('Location: ?ctrl=product&act=detail&id=' . $id);
            exit;
        }

        $san_pham_id = isset($_POST['san_pham_id']) ? (int)$_POST['san_pham_id'] : 0;
        $nguoi_dung_id = (int)($_SESSION['user']['id'] ?? 0);
        $diem_danh_gia = isset($_POST['diem_danh_gia']) ? (int)$_POST['diem_danh_gia'] : 5;
        $noi_dung_danh_gia = trim((string)($_POST['noi_dung_danh_gia'] ?? ''));
        $ngay_tao = date('Y-m-d H:i:s');

        if ($san_pham_id <= 0 || $nguoi_dung_id <= 0 || $noi_dung_danh_gia === '') {
            $_SESSION['message'] = 'Vui lòng nhập nội dung đánh giá';
            header('Location: ?ctrl=product&act=detail&id=' . $san_pham_id);
            exit;
        }

        if ($diem_danh_gia < 1) {
            $diem_danh_gia = 1;
        }
        if ($diem_danh_gia > 5) {
            $diem_danh_gia = 5;
        }

        include_once("./Models/Review.php");
        $reviewModel = new Review();
        $safeContent = addslashes($noi_dung_danh_gia);
        $reviewModel->addreview($san_pham_id, $nguoi_dung_id, $diem_danh_gia, $safeContent, $ngay_tao);

        $_SESSION['message'] = 'Đánh giá thành công';
        header('Location: ?ctrl=product&act=detail&id=' . $san_pham_id);
        exit;
    }
}
