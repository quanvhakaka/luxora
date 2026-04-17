<?php
class ProductController
{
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

        global $userFavoriteIds;
        include_once("./Views/user/watchList.php");
    }

    function jewelry()
    {
        include_once("./Models/Product.php");
        $productModel = new Product();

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

        global $userFavoriteIds;
        include_once("./Views/user/jewelryList.php");
    }

    function accessory()
    {
        include_once("./Models/Product.php");
        $productModel = new Product();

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

        global $userFavoriteIds;
        include_once("./Views/user/accessoryList.php");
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

        // Related — cùng thương hiệu, loại trừ sản phẩm hiện tại
        $maTH = $productDetail['MaTH'] ?? null;
        $productRelated = $productModel->getRelatedProducts($maTH, $id);

        global $userFavoriteIds;
        include_once("./Views/user/detail.php");
    }

    function search()
    {
        // Debug: Log all GET parameters
        error_log("ProductController::search - GET parameters: " . print_r($_GET, true));
        
        $keyword = $_GET['keyword'] ?? '';
        $brand = $_GET['brand'] ?? null;
        $filters = [
            'min_price' => $_GET['min_price'] ?? null,
            'max_price' => $_GET['max_price'] ?? null,
            'category_id' => $_GET['category_id'] ?? null,
            'status' => $_GET['status'] ?? null,
            'brand' => $brand
        ];

        // Debug: Log parsed parameters
        error_log("ProductController::search - Keyword: '$keyword'");
        error_log("ProductController::search - Brand: '$brand'");
        error_log("ProductController::search - Filters: " . print_r($filters, true));

        include_once("./Models/Product.php");
        $productModel = new Product();

        // Debug: Check what filters are being applied
    error_log("ProductController search - Brand: " . ($filters['brand'] ?? 'NOT SET'));
    error_log("ProductController search - Category: " . ($filters['category_id'] ?? 'NOT SET'));
    error_log("ProductController search - Filters array: " . print_r($filters, true));
    
    // For brand+category filtering, use simple direct query
    if (!empty($filters['brand']) && !empty($filters['category_id'])) {
        $brand = $filters['brand'];
        $categoryId = $filters['category_id'];
        
        error_log("Using direct query for brand: $brand, category: $categoryId");
        
        $simpleQuery = "SELECT sp.*, th.TenTH AS thuong_hieu 
                       FROM san_pham sp 
                       LEFT JOIN thuong_hieu th ON sp.MaTH = th.MaTH 
                       WHERE sp.MaTH = '$brand' AND sp.danh_muc_id = $categoryId";
        
        error_log("SQL Query: $simpleQuery");
        
        include_once("./Models/Database.php");
        $db = new Database();
        
        // Test with simple string query with all required fields
        $productList = $db->query("
            SELECT sp.*, th.TenTH AS thuong_hieu, 
                   COALESCE(bt.gia, 0) as gia_re_nhat, 
                   COALESCE(bt.gia_giam, 0) as gia_giam_ne, 
                   COALESCE(bt.so_luong_ton, 0) as tong_ton
            FROM san_pham sp 
            LEFT JOIN thuong_hieu th ON sp.MaTH = th.MaTH 
            LEFT JOIN (
                SELECT san_pham_id, MIN(gia) as gia, MAX(gia_giam) as gia_giam, SUM(so_luong_ton) as so_luong_ton
                FROM bien_the_san_pham 
                GROUP BY san_pham_id
            ) bt ON sp.id = bt.san_pham_id
            WHERE th.TenTH LIKE ? AND sp.danh_muc_id = ?
            ORDER BY sp.id DESC
        ", "%$brand%", $categoryId);
        
        error_log("Direct query found " . count($productList) . " products for brand: $brand, category: $categoryId");
    } else {
        $productList = $productModel->search($keyword, $filters);
    }
        
        // Nếu chỉ có brand filter, lấy metadata cho brand đó
        if (empty($keyword) && !empty($brand)) {
            $searchMeta = $productModel->getSearchMetadataByBrand($brand);
        } else {
            $searchMeta = $productModel->getSearchMetadata($keyword);
        }

        global $userFavoriteIds;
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
}
