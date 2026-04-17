<?php
class AdminController
{
    private function slugify($text)
    {
        $text = trim((string)$text);
        $text = mb_strtolower($text, 'UTF-8');
        $replacements = [
            'à' => 'a', 'á' => 'a', 'ạ' => 'a', 'ả' => 'a', 'ã' => 'a',
            'â' => 'a', 'ầ' => 'a', 'ấ' => 'a', 'ậ' => 'a', 'ẩ' => 'a', 'ẫ' => 'a',
            'ă' => 'a', 'ằ' => 'a', 'ắ' => 'a', 'ặ' => 'a', 'ẳ' => 'a', 'ẵ' => 'a',
            'è' => 'e', 'é' => 'e', 'ẹ' => 'e', 'ẻ' => 'e', 'ẽ' => 'e',
            'ê' => 'e', 'ề' => 'e', 'ế' => 'e', 'ệ' => 'e', 'ể' => 'e', 'ễ' => 'e',
            'ì' => 'i', 'í' => 'i', 'ị' => 'i', 'ỉ' => 'i', 'ĩ' => 'i',
            'ò' => 'o', 'ó' => 'o', 'ọ' => 'o', 'ỏ' => 'o', 'õ' => 'o',
            'ô' => 'o', 'ồ' => 'o', 'ố' => 'o', 'ộ' => 'o', 'ổ' => 'o', 'ỗ' => 'o',
            'ơ' => 'o', 'ờ' => 'o', 'ớ' => 'o', 'ợ' => 'o', 'ở' => 'o', 'ỡ' => 'o',
            'ù' => 'u', 'ú' => 'u', 'ụ' => 'u', 'ủ' => 'u', 'ũ' => 'u',
            'ư' => 'u', 'ừ' => 'u', 'ứ' => 'u', 'ự' => 'u', 'ử' => 'u', 'ữ' => 'u',
            'ỳ' => 'y', 'ý' => 'y', 'ỵ' => 'y', 'ỷ' => 'y', 'ỹ' => 'y',
            'đ' => 'd',
        ];
        $text = strtr($text, $replacements);
        $text = preg_replace('/[^a-z0-9]+/i', '-', $text);
        $text = trim((string)$text, '-');
        $text = preg_replace('/-+/', '-', $text);
        return $text !== '' ? $text : 'post';
    }

    private function tableExists($tableName)
    {
        $tableName = trim((string)$tableName);
        if ($tableName === '') {
            return false;
        }

        try {
            include_once("./Models/Database.php");
            $db = new Database();
            $row = $db->queryOne("SHOW TABLES LIKE ?", $tableName);
            return !empty($row);
        } catch (Throwable $e) {
            return false;
        }
    }

    function dashboard()
    {
        include_once("./Models/Product.php");
        $productModel = new Product();
        $products = $productModel->getAllProducts();
        include_once("./Models/Order.php");
        $orderModel = new Order();
        $orders = $orderModel->getAll('newest');
        include_once("./Models/Categories.php");
        $categoryModel = new Categories();
        $categories = $categoryModel->getAll();
        include_once("./Models/Users.php");
        $userModel = new Users();
        $users = $userModel->getAll();
        include_once("./Models/Comment.php");
        $commentModel = new Comment();
        $comments = $commentModel->getAll();
        include_once("./Models/Discount.php");
        $discountModel = new Discount();
        $discounts = $discountModel->getAll();

        $totalRevenue = 0;
        $monthlyRevenue = 0;
        $paidOrders = 0;
        $pendingOrders = 0;
        $currentMonth = date('Y-m');
        $monthlyChartMap = [];
        for ($i = 5; $i >= 0; $i--) {
            $monthKey = date('Y-m', strtotime("-{$i} months"));
            $monthlyChartMap[$monthKey] = 0;
        }

        foreach ($orders as $order) {
            $orderTotal = (float)($order['tong_tien'] ?? 0);
            $totalRevenue += $orderTotal;

            $orderDate = $order['ngay_tao'] ?? '';
            if ($orderDate && strpos($orderDate, $currentMonth) === 0) {
                $monthlyRevenue += $orderTotal;
            }
            $orderMonth = $orderDate ? substr($orderDate, 0, 7) : null;
            if ($orderMonth && array_key_exists($orderMonth, $monthlyChartMap)) {
                $monthlyChartMap[$orderMonth] += $orderTotal;
            }

            $paymentStatus = strtolower((string)($order['trang_thai_thanh_toan'] ?? ''));
            if (strpos($paymentStatus, 'chua') !== false) {
                $pendingOrders++;
            } elseif (strpos($paymentStatus, 'da') !== false || strpos($paymentStatus, 'hoan') !== false) {
                $paidOrders++;
            }
        }

        $inventoryUnits = 0;
        $lowStockProducts = 0;
        foreach ($products as &$product) {
            $variants = $productModel->getbyidvarian($product['id']);
            $stock = 0;
            foreach ($variants as $variant) {
                $stock += (int)($variant['so_luong_ton'] ?? 0);
            }
            $product['tong_ton'] = $stock;
            $inventoryUnits += $stock;
            if ($stock > 0 && $stock <= 5) {
                $lowStockProducts++;
            }
        }
        unset($product);

        $recentOrders = array_slice($orders, 0, 5);
        $monthlyRevenueChart = [];
        foreach ($monthlyChartMap as $month => $value) {
            $monthlyRevenueChart[] = [
                'label' => date('m/Y', strtotime($month . '-01')),
                'value' => $value
            ];
        }

        include_once("./Views/admin/dashboardPro.php");
    }
    function users()
    {
        include_once("./Models/Users.php");
        $userModel = new Users();
        $users = $userModel->getAll();
        include_once("./Views/admin/users.php");
    }
    function products()
    {
        include_once("./Models/Product.php");
        $productModel = new Product();
        $products = $productModel->getAllProducts();
        
        // Lấy thông tin màu sắc và biến thể cho mỗi sản phẩm
        foreach ($products as &$product) {
            $colors = $productModel->getbyidmau($product['id']);
            $product['mau_sac_list'] = $colors;
            
            $variants = $productModel->getbyidvarian($product['id']);
            $product['bien_the_list'] = $variants;
        }
        unset($product);
        
        include_once("./Models/Categories.php");
        $categoryModel = new Categories();
        $categories = $categoryModel->getAll();
        include_once("./Views/admin/products.php");
    }
    function orders()
    {
        include_once("./Models/Order.php");
        $orderModel = new Order();
        $sort = $_GET['sort'] ?? 'newest';
        $status = $_GET['status'] ?? null;
        $orders = $orderModel->getAll($sort, $status);
        include_once("./Views/admin/order_list.php");
    }

    function orderDetail()
    {
        $id = (int)($_GET['id'] ?? 0);
        if ($id <= 0) {
            $_SESSION['error'] = 'Khong tim thay don hang';
            echo "<script>window.location.href='?ctrl=admin&act=orders';</script>";
            exit;
        }

        include_once("./Models/Order.php");
        $orderModel = new Order();
        $orderRows = $orderModel->getById($id);
        $items = $orderModel->getOrderItems($id);

        if (empty($orderRows)) {
            $_SESSION['error'] = 'Khong tim thay don hang';
            echo "<script>window.location.href='?ctrl=admin&act=orders';</script>";
            exit;
        }

        $order = $orderRows[0];
        include_once("./Views/admin/order_detail.php");
    }

    function SubmitUpdateOrderStatus()
    {
        $id = (int)($_POST['id'] ?? 0);
        $status = trim((string)($_POST['trang_thai_thanh_toan'] ?? ''));
        $allowed = ['Chờ xử lý', 'Đang giao', 'Hoàn thành', 'Đã hủy', 'Chua thanh toan', 'Chưa thanh toán'];
        if ($id <= 0 || $status === '') {
            $_SESSION['error'] = 'Du lieu khong hop le';
            echo "<script>window.location.href='?ctrl=admin&act=orders';</script>";
            exit;
        }
        if (!in_array($status, $allowed, true)) {
            $_SESSION['error'] = 'Trang thai khong hop le';
            echo "<script>window.location.href='?ctrl=admin&act=orderDetail&id=" . $id . "';</script>";
            exit;
        }

        include_once("./Models/Order.php");
        $orderModel = new Order();
        $orderModel->updateStatus($id, $status);
        $_SESSION['message'] = 'Cap nhat trang thai don hang thanh cong';
        echo "<script>window.location.href='?ctrl=admin&act=orderDetail&id=" . $id . "';</script>";
        exit;
    }
    function categories()
    {
        include_once("./Models/Categories.php");
        $categoryModel = new Categories();
        $categories= $categoryModel->getAll();
        include_once("./Views/admin/category.php");
    }
    function discounts(){
        include_once("./Models/Discount.php");
        $discountModel = new Discount();
        $discounts = $discountModel->getAll();
        include_once("./Views/admin/discount.php");
    }
    function comments(){
        include_once("./Models/Comment.php");
        $commentModel = new Comment();
        $comments = $commentModel->getAll();
        include_once("./Views/admin/comment.php");
    }
    function addCategory(){

        include_once("./Views/admin/category_add.php");
    }
    function saveCategory(){
        // Lấy dữ liệu từ form
        $ten_danh_muc = $_POST['ten_danh_muc'] ?? '';
        $mo_ta = $_POST['mo_ta'] ?? '';
        
        // Validate tên danh mục
        if(empty(trim($ten_danh_muc))){
            $_SESSION['message'] = 'Vui lòng nhập tên danh mục';
            echo "<script>window.location.href='?ctrl=admin&act=addCategory';</script>";
            exit;
        }
        
        // Xử lý upload hình ảnh
        $hinh_anh_db = ''; // Tên file để lưu vào database (chỉ tên file, không có đường dẫn)
        if(isset($_FILES['hinh_anh']) && $_FILES['hinh_anh']['error'] === UPLOAD_ERR_OK){
            $target_dir = "public/img/";
            $file_name = basename($_FILES["hinh_anh"]["name"]);
            $target_file = $target_dir . $file_name; // Đường dẫn đầy đủ để upload
            $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
            $allowed_extensions = array("jpg", "jpeg", "png", "webp");
            
            if(!in_array($imageFileType, $allowed_extensions)){
                $_SESSION['message'] = 'Ảnh không hợp lệ. Chỉ chấp nhận file JPG, JPEG, PNG, WEBP';
                echo "<script>window.location.href='?ctrl=admin&act=addCategory';</script>";
                exit;
            }
            
            if(!move_uploaded_file($_FILES["hinh_anh"]["tmp_name"], $target_file)){
                $_SESSION['message'] = 'Lỗi khi upload hình ảnh';
                echo "<script>window.location.href='?ctrl=admin&act=addCategory';</script>";
                exit;
            }
            
            // Chỉ lưu tên file vào database, không lưu đường dẫn
            $hinh_anh_db = $file_name;
        }
        
        // Lưu vào database
        include_once("./Models/Categories.php");
        $categoryModel = new Categories();
        $result = $categoryModel->add($ten_danh_muc, $hinh_anh_db, $mo_ta);
        
        if($result){
            $_SESSION['message'] = 'Thêm danh mục thành công';
            echo "<script>window.location.href='?ctrl=admin&act=categories';</script>";
        } else {
            // Nếu lưu thất bại, xóa file đã upload (nếu có)
            if(!empty($hinh_anh_db)){
                $target_file = "public/img/" . $hinh_anh_db;
                if(file_exists($target_file)){
                    unlink($target_file);
                }
            }
            $_SESSION['message'] = 'Thêm danh mục thất bại';
            echo "<script>window.location.href='?ctrl=admin&act=addCategory';</script>";
        }
        exit;
    }
    function deleteCategory(){
        include_once("./Models/Categories.php");
        $categoryModel = new Categories();
        $categoryModel->delete($_GET['id']);
        $_SESSION['message'] = 'Xóa danh mục thành công';
        echo "<script>window.location.href='?ctrl=admin&act=categories';</script>";
        exit;
    }
    function updateCategory(){
        include_once("./Models/Categories.php");
        $categoryModel = new Categories();
        $category = $categoryModel->getById($_GET['id']);
        include_once("./Views/admin/category_edit.php");
    }
    function SubmitUpdateCategory(){
        // Lấy dữ liệu từ form
        $id = $_POST['id'] ?? '';
        $ten_danh_muc = $_POST['ten_danh_muc'] ?? '';
        $mo_ta = $_POST['mo_ta'] ?? '';
        
        // Validate tên danh mục
        if(empty(trim($ten_danh_muc))){
            $_SESSION['message'] = 'Vui lòng nhập tên danh mục';
            echo "<script>window.location.href='?ctrl=admin&act=updateCategory&id=" . $id . "';</script>";
            exit;
        }
        
        // Lấy thông tin category hiện tại để giữ ảnh cũ nếu không upload ảnh mới
        include_once("./Models/Categories.php");
        $categoryModel = new Categories();
        $currentCategory = $categoryModel->getById($id);
        $hinh_anh_db = $currentCategory['hinh_anh'] ?? ''; // Giữ ảnh cũ mặc định
        
        // Xử lý upload hình ảnh mới (nếu có)
        if(isset($_FILES['hinh_anh']) && $_FILES['hinh_anh']['error'] === UPLOAD_ERR_OK){
            $target_dir = "public/img/";
            $file_name = basename($_FILES["hinh_anh"]["name"]);
            $target_file = $target_dir . $file_name;
            $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
            $allowed_extensions = array("jpg", "jpeg", "png", "webp");
            
            if(!in_array($imageFileType, $allowed_extensions)){
                $_SESSION['message'] = 'Ảnh không hợp lệ. Chỉ chấp nhận file JPG, JPEG, PNG, WEBP';
                echo "<script>window.location.href='?ctrl=admin&act=updateCategory&id=" . $id . "';</script>";
                exit;
            }
            
            // Xóa ảnh cũ nếu có
            if(!empty($currentCategory['hinh_anh'])){
                $old_image_path = $target_dir . $currentCategory['hinh_anh'];
                if(file_exists($old_image_path)){
                    @unlink($old_image_path);
                }
            }
            
            if(move_uploaded_file($_FILES["hinh_anh"]["tmp_name"], $target_file)){
                $hinh_anh_db = $file_name; // Lưu tên file mới
            } else {
                $_SESSION['message'] = 'Lỗi khi upload hình ảnh';
                echo "<script>window.location.href='?ctrl=admin&act=updateCategory&id=" . $id . "';</script>";
                exit;
            }
        }
        
        // Cập nhật vào database
        $result = $categoryModel->update($id, $ten_danh_muc, $hinh_anh_db, $mo_ta);
        
        if($result){
            $_SESSION['message'] = 'Cập nhật danh mục thành công';
            echo "<script>window.location.href='?ctrl=admin&act=categories';</script>";
        } else {
            $_SESSION['message'] = 'Cập nhật danh mục thất bại';
            echo "<script>window.location.href='?ctrl=admin&act=updateCategory&id=" . $id . "';</script>";
        }
        exit;
    }
    function deletcomment(){
        include_once("./Models/Comment.php");
        $commentModel = new Comment();
        $commentModel->delete($_GET['id']);
        $_SESSION['message'] = 'Xóa bình luận thành công';
        echo "<script>window.location.href='?ctrl=admin&act=comments';</script>";
        exit;
    }
    function deleteDiscount(){
        include_once("./Models/Discount.php");
        $discountModel = new Discount();
        $discountModel->delete($_GET['id']);
        $_SESSION['message'] = 'Xóa khuyến mãi thành công';
        echo "<script>window.location.href='?ctrl=admin&act=discounts';</script>";
        exit;
    }
    function updateUser(){
        $id = $_GET['id'] ?? '';
        include_once("./Models/Users.php");
        $userModel = new Users();
        $user = $userModel->getById($id);
        include_once("./Views/admin/users_edit.php");
    }
    function SubmitUpdateUser(){
        $id = $_POST['id'] ?? '';
        $ho_ten = $_POST['ho_ten'] ?? '';
        $email = $_POST['email'] ?? '';
        $dia_chi = $_POST['dia_chi'] ?? '';
        $so_dien_thoai = $_POST['so_dien_thoai'] ?? '';
        $vai_tro = $_POST['vai_tro'] ?? '';
        include_once("./Models/Users.php");
        $userModel = new Users();
        $userModel->update($id, $ho_ten, $email, $dia_chi, $so_dien_thoai, $vai_tro);
        $_SESSION['message'] = 'Cập nhật người dùng thành công';
        echo "<script>window.location.href='?ctrl=admin&act=users';</script>";
        exit;
    }
    function deleteUser(){
        include_once("./Models/Users.php");
        $userModel = new Users();
        $userModel->delete($_GET['id']);
        $_SESSION['message'] = 'Xóa người dùng thành công';
        echo "<script>window.location.href='?ctrl=admin&act=users';</script>";
        exit;
    }
    function updateDiscount(){
        $id = $_GET['id'] ?? '';
        include_once("./Models/Discount.php");
        $discountModel = new Discount();
        $discount = $discountModel->getById($id);
        include_once("./Views/admin/discount_edit.php");
    }
    function SubmitUpdateDiscount(){
        $id = $_POST['id'] ?? '';
        $ma = $_POST['ma'] ?? '';
        $phan_tram_giam = $_POST['phan_tram_giam'] ?? '';
        $ngay_bat_dau = $_POST['ngay_bat_dau'] ?? '';
        $ngay_ket_thuc = $_POST['ngay_ket_thuc'] ?? '';
        $trang_thai_input = $_POST['trang_thai'] ?? '';
        $so_luong = $_POST['so_luong'] ?? '';
        
        // Map form values to database values
        // Database expects 'hoat_dong' for active and 'ngung_hoat_dong' for inactive
        if ($trang_thai_input === 'active') {
            $trang_thai = 'hoat_dong';
        } else {
            $trang_thai = 'ngung_hoat_dong';
        }
        
        include_once("./Models/Discount.php");
        $discountModel = new Discount();
        $result = $discountModel->updatediscpunt($id, $ma, $phan_tram_giam, $ngay_bat_dau, $ngay_ket_thuc, $trang_thai, $so_luong);        
        
        if($result){
            $_SESSION['message'] = 'Cập nhật mã giảm giá thành công';
            echo "<script>window.location.href='?ctrl=admin&act=discounts';</script>";
        } else {
            $_SESSION['message'] = 'Cập nhật mã giảm giá thất bại';
            echo "<script>window.location.href='?ctrl=admin&act=updateDiscount&id=" . $id . "';</script>";
        }
        exit;
    }
    function addDiscount(){
        include_once("./Views/admin/discount_add.php");
    }
    function SubmitAddDiscount(){
        $ma = $_POST['ma'] ?? '';
        $phan_tram_giam = $_POST['phan_tram_giam'] ?? '';
        $ngay_bat_dau = $_POST['ngay_bat_dau'] ?? '';
        $ngay_ket_thuc = $_POST['ngay_ket_thuc'] ?? '';
        $trang_thai_input = $_POST['trang_thai'] ?? '';
        $so_luong = $_POST['so_luong'] ?? '';
        // Map form values to database values
        // Database expects 'hoat_dong' for active and 'ngung_hoat_dong' for inactive
        if ($trang_thai_input === 'active') {
            $trang_thai = 'hoat_dong';
        } else {
            $trang_thai = 'ngung_hoat_dong';
        }
        include_once("./Models/Discount.php");
        $discountModel = new Discount();
        $discountModel->create($ma, $phan_tram_giam, $ngay_bat_dau, $ngay_ket_thuc, $trang_thai, $so_luong);
        $_SESSION['message'] = 'Thêm mã giảm giá thành công';
        echo "<script>window.location.href='?ctrl=admin&act=discounts';</script>";
        exit;
    }
    function deleteComment($id){
        include_once("./Models/Comment.php");
        $commentModel = new Comment();
        $commentModel->delete($_GET['id']);
        $_SESSION['message'] = 'Xóa bình luận thành công';
        echo "<script>window.location.href='?ctrl=admin&act=comments';</script>";
        exit;
    }
    function addUser(){
        include_once("./Views/admin/users_add.php");
    }

    // ===== Brands =====
    function brands()
    {
        if (!$this->tableExists('thuong_hieu')) {
            $_SESSION['error'] = 'Bang thuong_hieu chua co trong database. Hay import lai sql/luxora.sql.';
            $brands = [];
            include_once("./Views/admin/brands.php");
            return;
        }

        include_once("./Models/Brand.php");
        $brandModel = new Brand();
        $brands = $brandModel->getAll();
        include_once("./Views/admin/brands.php");
    }

    function addBrand()
    {
        include_once("./Views/admin/brands_add.php");
    }

    function SubmitAddBrand()
    {
        $ten = trim((string)($_POST['ten'] ?? ''));
        $slug = trim((string)($_POST['slug'] ?? ''));
        $phanLoai = trim((string)($_POST['phan_loai'] ?? 'all'));
        $quocGia = trim((string)($_POST['quoc_gia'] ?? ''));
        $isActive = (int)($_POST['is_active'] ?? 1) ? 1 : 0;

        if ($ten === '') {
            $_SESSION['error'] = 'Vui long nhap ten thuong hieu';
            echo "<script>window.location.href='?ctrl=admin&act=addBrand';</script>";
            exit;
        }

        if ($slug === '') {
            $slug = $this->slugify($ten);
        } else {
            $slug = $this->slugify($slug);
        }

        $allowedType = ['watch', 'jewelry', 'accessory', 'all'];
        if (!in_array($phanLoai, $allowedType, true)) {
            $phanLoai = 'all';
        }

        include_once("./Models/Brand.php");
        $brandModel = new Brand();
        try {
            $ok = $brandModel->create($ten, $slug, $phanLoai, $quocGia, $isActive);
            if (!$ok) {
                throw new RuntimeException('Create brand failed');
            }
            $_SESSION['message'] = 'Them thuong hieu thanh cong';
            echo "<script>window.location.href='?ctrl=admin&act=brands';</script>";
        } catch (Throwable $e) {
            $_SESSION['error'] = 'Khong the them thuong hieu (co the trung slug/ten hoac DB chua co bang).';
            echo "<script>window.location.href='?ctrl=admin&act=addBrand';</script>";
        }
        exit;
    }

    function updateBrand()
    {
        $id = (int)($_GET['id'] ?? 0);
        include_once("./Models/Brand.php");
        $brandModel = new Brand();
        $brand = $brandModel->getById($id);
        if (!$brand) {
            $_SESSION['error'] = 'Khong tim thay thuong hieu';
            echo "<script>window.location.href='?ctrl=admin&act=brands';</script>";
            exit;
        }
        include_once("./Views/admin/brands_edit.php");
    }

    function SubmitUpdateBrand()
    {
        $id = (int)($_POST['id'] ?? 0);
        $ten = trim((string)($_POST['ten'] ?? ''));
        $slug = trim((string)($_POST['slug'] ?? ''));
        $phanLoai = trim((string)($_POST['phan_loai'] ?? 'all'));
        $quocGia = trim((string)($_POST['quoc_gia'] ?? ''));
        $isActive = (int)($_POST['is_active'] ?? 1) ? 1 : 0;

        if ($id <= 0 || $ten === '') {
            $_SESSION['error'] = 'Du lieu khong hop le';
            echo "<script>window.location.href='?ctrl=admin&act=brands';</script>";
            exit;
        }

        if ($slug === '') {
            $slug = $this->slugify($ten);
        } else {
            $slug = $this->slugify($slug);
        }

        $allowedType = ['watch', 'jewelry', 'accessory', 'all'];
        if (!in_array($phanLoai, $allowedType, true)) {
            $phanLoai = 'all';
        }

        include_once("./Models/Brand.php");
        $brandModel = new Brand();
        try {
            $ok = $brandModel->update($id, $ten, $slug, $phanLoai, $quocGia, $isActive);
            if ($ok === false) {
                throw new RuntimeException('Update brand failed');
            }
            $_SESSION['message'] = 'Cap nhat thuong hieu thanh cong';
            echo "<script>window.location.href='?ctrl=admin&act=brands';</script>";
        } catch (Throwable $e) {
            $_SESSION['error'] = 'Khong the cap nhat thuong hieu (co the trung slug/ten hoac DB chua co bang).';
            echo "<script>window.location.href='?ctrl=admin&act=updateBrand&id=" . $id . "';</script>";
        }
        exit;
    }

    function deleteBrand()
    {
        $id = (int)($_GET['id'] ?? 0);
        include_once("./Models/Brand.php");
        $brandModel = new Brand();
        $brandModel->delete($id);
        $_SESSION['message'] = 'Xoa thuong hieu thanh cong';
        echo "<script>window.location.href='?ctrl=admin&act=brands';</script>";
        exit;
    }

    // ===== Gifts =====
    function gifts()
    {
        if (!$this->tableExists('qua_tang')) {
            $_SESSION['error'] = 'Bang qua_tang chua co trong database. Hay import lai sql/luxora.sql.';
            $gifts = [];
            include_once("./Views/admin/gifts.php");
            return;
        }

        include_once("./Models/Gift.php");
        $giftModel = new Gift();
        $gifts = $giftModel->getAll();
        include_once("./Views/admin/gifts.php");
    }

    function addGift()
    {
        include_once("./Views/admin/gifts_add.php");
    }

    function SubmitAddGift()
    {
        $ten = trim((string)($_POST['ten_qua_tang'] ?? ''));
        $moTa = (string)($_POST['mo_ta'] ?? '');
        $giaTri = (float)($_POST['gia_tri'] ?? 0);
        $soLuong = (int)($_POST['so_luong'] ?? 0);
        $trangThai = (string)($_POST['trang_thai'] ?? 'dang_ap_dung');

        if ($ten === '') {
            $_SESSION['error'] = 'Vui long nhap ten qua tang';
            echo "<script>window.location.href='?ctrl=admin&act=addGift';</script>";
            exit;
        }

        $hinhAnh = '';
        if (isset($_FILES['hinh_anh']) && $_FILES['hinh_anh']['error'] === UPLOAD_ERR_OK) {
            $target_dir = "public/img/";
            $file_name = basename($_FILES["hinh_anh"]["name"]);
            $target_file = $target_dir . $file_name;
            $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
            $allowed_extensions = array("jpg", "jpeg", "png", "webp");
            if (!in_array($imageFileType, $allowed_extensions, true)) {
                $_SESSION['error'] = 'Anh khong hop le. Chi chap nhan JPG, JPEG, PNG, WEBP';
                echo "<script>window.location.href='?ctrl=admin&act=addGift';</script>";
                exit;
            }
            if (!move_uploaded_file($_FILES["hinh_anh"]["tmp_name"], $target_file)) {
                $_SESSION['error'] = 'Loi khi upload hinh anh';
                echo "<script>window.location.href='?ctrl=admin&act=addGift';</script>";
                exit;
            }
            $hinhAnh = $file_name;
        }

        include_once("./Models/Gift.php");
        $giftModel = new Gift();
        $ok = $giftModel->create($ten, $moTa, $hinhAnh, $giaTri, $soLuong, $trangThai);
        if ($ok) {
            $_SESSION['message'] = 'Them qua tang thanh cong';
            echo "<script>window.location.href='?ctrl=admin&act=gifts';</script>";
        } else {
            $_SESSION['error'] = 'Khong the them qua tang (DB chua co bang qua_tang hoac loi du lieu).';
            echo "<script>window.location.href='?ctrl=admin&act=addGift';</script>";
        }
        exit;
    }

    function updateGift()
    {
        $id = (int)($_GET['id'] ?? 0);
        include_once("./Models/Gift.php");
        $giftModel = new Gift();
        $gift = $giftModel->getById($id);
        if (!$gift) {
            $_SESSION['error'] = 'Khong tim thay qua tang';
            echo "<script>window.location.href='?ctrl=admin&act=gifts';</script>";
            exit;
        }
        include_once("./Views/admin/gifts_edit.php");
    }

    function SubmitUpdateGift()
    {
        $id = (int)($_POST['id'] ?? 0);
        $ten = trim((string)($_POST['ten_qua_tang'] ?? ''));
        $moTa = (string)($_POST['mo_ta'] ?? '');
        $giaTri = (float)($_POST['gia_tri'] ?? 0);
        $soLuong = (int)($_POST['so_luong'] ?? 0);
        $trangThai = (string)($_POST['trang_thai'] ?? 'dang_ap_dung');

        include_once("./Models/Gift.php");
        $giftModel = new Gift();
        $current = $giftModel->getById($id);
        if (!$current) {
            $_SESSION['error'] = 'Khong tim thay qua tang';
            echo "<script>window.location.href='?ctrl=admin&act=gifts';</script>";
            exit;
        }

        $hinhAnh = (string)($current['hinh_anh'] ?? '');
        if (isset($_FILES['hinh_anh']) && $_FILES['hinh_anh']['error'] === UPLOAD_ERR_OK) {
            $target_dir = "public/img/";
            $file_name = basename($_FILES["hinh_anh"]["name"]);
            $target_file = $target_dir . $file_name;
            $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
            $allowed_extensions = array("jpg", "jpeg", "png", "webp");
            if (!in_array($imageFileType, $allowed_extensions, true)) {
                $_SESSION['error'] = 'Anh khong hop le. Chi chap nhan JPG, JPEG, PNG, WEBP';
                echo "<script>window.location.href='?ctrl=admin&act=updateGift&id=" . $id . "';</script>";
                exit;
            }
            if (move_uploaded_file($_FILES["hinh_anh"]["tmp_name"], $target_file)) {
                $hinhAnh = $file_name;
            }
        }

        if ($ten === '') {
            $_SESSION['error'] = 'Vui long nhap ten qua tang';
            echo "<script>window.location.href='?ctrl=admin&act=updateGift&id=" . $id . "';</script>";
            exit;
        }

        $ok = $giftModel->update($id, $ten, $moTa, $hinhAnh, $giaTri, $soLuong, $trangThai);
        if ($ok !== false) {
            $_SESSION['message'] = 'Cap nhat qua tang thanh cong';
            echo "<script>window.location.href='?ctrl=admin&act=gifts';</script>";
        } else {
            $_SESSION['error'] = 'Khong the cap nhat qua tang (DB chua co bang qua_tang hoac loi du lieu).';
            echo "<script>window.location.href='?ctrl=admin&act=updateGift&id=" . $id . "';</script>";
        }
        exit;
    }

    function deleteGift()
    {
        $id = (int)($_GET['id'] ?? 0);
        include_once("./Models/Gift.php");
        $giftModel = new Gift();
        $giftModel->delete($id);
        $_SESSION['message'] = 'Xoa qua tang thanh cong';
        echo "<script>window.location.href='?ctrl=admin&act=gifts';</script>";
        exit;
    }

    // ===== Posts =====
    function posts()
    {
        if (!$this->tableExists('bai_viet')) {
            $_SESSION['error'] = 'Bang bai_viet chua co trong database. Hay import lai sql/luxora.sql.';
            $posts = [];
            include_once("./Views/admin/posts.php");
            return;
        }

        include_once("./Models/Post.php");
        $postModel = new Post();
        $posts = $postModel->getAll();
        include_once("./Views/admin/posts.php");
    }

    function postDetail()
    {
        $id = (int)($_GET['id'] ?? 0);
        include_once("./Models/Post.php");
        $postModel = new Post();
        $post = $postModel->getById($id);
        if (!$post) {
            $_SESSION['error'] = 'Khong tim thay bai viet';
            echo "<script>window.location.href='?ctrl=admin&act=posts';</script>";
            exit;
        }
        include_once("./Views/admin/posts_detail.php");
    }

    function addPost()
    {
        include_once("./Views/admin/posts_add.php");
    }

    function SubmitAddPost()
    {
        $tieuDe = trim((string)($_POST['tieu_de'] ?? ''));
        $slug = trim((string)($_POST['slug'] ?? ''));
        $tomTat = (string)($_POST['tom_tat'] ?? '');
        $noiDung = (string)($_POST['noi_dung'] ?? '');
        $trangThai = (string)($_POST['trang_thai'] ?? 'draft');

        if ($tieuDe === '') {
            $_SESSION['error'] = 'Vui long nhap tieu de';
            echo "<script>window.location.href='?ctrl=admin&act=addPost';</script>";
            exit;
        }

        $slug = $slug === '' ? $this->slugify($tieuDe) : $this->slugify($slug);

        $anh = '';
        if (isset($_FILES['anh_dai_dien']) && $_FILES['anh_dai_dien']['error'] === UPLOAD_ERR_OK) {
            $target_dir = "public/img/";
            $file_name = basename($_FILES["anh_dai_dien"]["name"]);
            $target_file = $target_dir . $file_name;
            $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
            $allowed_extensions = array("jpg", "jpeg", "png", "webp");
            if (!in_array($imageFileType, $allowed_extensions, true)) {
                $_SESSION['error'] = 'Anh khong hop le. Chi chap nhan JPG, JPEG, PNG, WEBP';
                echo "<script>window.location.href='?ctrl=admin&act=addPost';</script>";
                exit;
            }
            if (!move_uploaded_file($_FILES["anh_dai_dien"]["tmp_name"], $target_file)) {
                $_SESSION['error'] = 'Loi khi upload anh';
                echo "<script>window.location.href='?ctrl=admin&act=addPost';</script>";
                exit;
            }
            $anh = $file_name;
        }

        include_once("./Models/Post.php");
        $postModel = new Post();
        try {
            $ok = $postModel->create($tieuDe, $slug, $tomTat, $noiDung, $anh, $trangThai);
            if (!$ok) {
                throw new RuntimeException('Create post failed');
            }
            $_SESSION['message'] = 'Them bai viet thanh cong';
            echo "<script>window.location.href='?ctrl=admin&act=posts';</script>";
        } catch (Throwable $e) {
            $_SESSION['error'] = 'Khong the them bai viet (co the trung slug hoac DB chua co bang).';
            echo "<script>window.location.href='?ctrl=admin&act=addPost';</script>";
        }
        exit;
    }

    function updatePost()
    {
        $id = (int)($_GET['id'] ?? 0);
        include_once("./Models/Post.php");
        $postModel = new Post();
        $post = $postModel->getById($id);
        if (!$post) {
            $_SESSION['error'] = 'Khong tim thay bai viet';
            echo "<script>window.location.href='?ctrl=admin&act=posts';</script>";
            exit;
        }
        include_once("./Views/admin/posts_edit.php");
    }

    function SubmitUpdatePost()
    {
        $id = (int)($_POST['id'] ?? 0);
        $tieuDe = trim((string)($_POST['tieu_de'] ?? ''));
        $slug = trim((string)($_POST['slug'] ?? ''));
        $tomTat = (string)($_POST['tom_tat'] ?? '');
        $noiDung = (string)($_POST['noi_dung'] ?? '');
        $trangThai = (string)($_POST['trang_thai'] ?? 'draft');

        include_once("./Models/Post.php");
        $postModel = new Post();
        $current = $postModel->getById($id);
        if (!$current) {
            $_SESSION['error'] = 'Khong tim thay bai viet';
            echo "<script>window.location.href='?ctrl=admin&act=posts';</script>";
            exit;
        }

        if ($tieuDe === '') {
            $_SESSION['error'] = 'Vui long nhap tieu de';
            echo "<script>window.location.href='?ctrl=admin&act=updatePost&id=" . $id . "';</script>";
            exit;
        }

        $slug = $slug === '' ? $this->slugify($tieuDe) : $this->slugify($slug);

        $anh = (string)($current['anh_dai_dien'] ?? '');
        if (isset($_FILES['anh_dai_dien']) && $_FILES['anh_dai_dien']['error'] === UPLOAD_ERR_OK) {
            $target_dir = "public/img/";
            $file_name = basename($_FILES["anh_dai_dien"]["name"]);
            $target_file = $target_dir . $file_name;
            $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
            $allowed_extensions = array("jpg", "jpeg", "png", "webp");
            if (!in_array($imageFileType, $allowed_extensions, true)) {
                $_SESSION['error'] = 'Anh khong hop le. Chi chap nhan JPG, JPEG, PNG, WEBP';
                echo "<script>window.location.href='?ctrl=admin&act=updatePost&id=" . $id . "';</script>";
                exit;
            }
            if (move_uploaded_file($_FILES["anh_dai_dien"]["tmp_name"], $target_file)) {
                $anh = $file_name;
            }
        }

        try {
            $ok = $postModel->update($id, $tieuDe, $slug, $tomTat, $noiDung, $anh, $trangThai);
            if ($ok === false) {
                throw new RuntimeException('Update post failed');
            }
            $_SESSION['message'] = 'Cap nhat bai viet thanh cong';
            echo "<script>window.location.href='?ctrl=admin&act=posts';</script>";
        } catch (Throwable $e) {
            $_SESSION['error'] = 'Khong the cap nhat bai viet (co the trung slug hoac DB chua co bang).';
            echo "<script>window.location.href='?ctrl=admin&act=updatePost&id=" . $id . "';</script>";
        }
        exit;
    }

    function deletePost()
    {
        $id = (int)($_GET['id'] ?? 0);
        include_once("./Models/Post.php");
        $postModel = new Post();
        $postModel->delete($id);
        $_SESSION['message'] = 'Xoa bai viet thanh cong';
        echo "<script>window.location.href='?ctrl=admin&act=posts';</script>";
        exit;
    }

    // ===== Product detail (admin) =====
    function productDetail()
    {
        $id = (int)($_GET['id'] ?? 0);
        include_once("./Models/Product.php");
        $productModel = new Product();
        $product = $productModel->getProductById($id);
        if (!$product) {
            $_SESSION['error'] = 'Khong tim thay san pham';
            echo "<script>window.location.href='?ctrl=admin&act=products';</script>";
            exit;
        }
        $variants = $productModel->getbyidvarian($id);
        $colors = $productModel->getbyidmau($id);
        include_once("./Views/admin/products_detail.php");
    }
    function SubmitAddUser(){
        $ho_ten = $_POST['ho_ten'] ?? '';
        $email = $_POST['email'] ?? '';
        $dia_chi = $_POST['dia_chi'] ?? '';
        $so_dien_thoai = $_POST['so_dien_thoai'] ?? '';
        $mat_khau = $_POST['mat_khau'] ?? '';
        $vai_tro = $_POST['vai_tro'] ?? '';
        include_once("./Models/Users.php");
        $userModel = new Users();
        $user=$userModel->getUsersByEmail($email);
        if($user){
            $_SESSION['message'] = 'Email đã tồn tại';
            echo "<script>window.location.href='?ctrl=admin&act=addUser';</script>";
            exit;
        }
        $userModel->add($ho_ten, $email, $mat_khau, $dia_chi, $so_dien_thoai, $vai_tro);
        $_SESSION['message'] = 'Thêm người dùng thành công';
        echo "<script>window.location.href='?ctrl=admin&act=users';</script>";
        exit;
    }
    public function list() {
        include_once("./Models/Order.php");
        $orderModel = new Order();
        $orders = $orderModel->getAll();
        include_once("./Views/admin/order_list.php");
    }

    public function detail($id){
        include_once("./Models/Order.php");
        $orderModel = new Order();
        $order = $orderModel->getById($id);
        if (!$order) {
            die('Đơn hàng không tồn tại');
        }
        $items = $orderModel->getOrderItems($id);
        include_once("./Views/admin/order_detail.php");
    }

    public function editForm($id){
        include_once("./Models/Order.php");
        $orderModel = new Order();
        $order = $orderModel->getById($id);
        if (!$order) {
            die('Đơn hàng không tồn tại');
        }
        require __DIR__ . '/../View/View_admin/header.php';
        include __DIR__.'/../View/View_admin/order_edit.php';
    }

    public function update(){
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'];
            $trang_thai = $_POST['trang_thai_thanh_toan'];
            include_once("./Models/Order.php");
            $orderModel = new Order();
            $orderModel->updateStatus($id, $trang_thai);
            header('Location: index_admin.php?page=order_list');
            exit;
        }
    }

    public function delete($id){
        include_once("./Models/Order.php");
        $orderModel = new Order();
        $orderModel->delete($id);
        header('Location: index_admin.php?page=order_list');
        exit;
    }

function order_list() 
{
    include_once("./Models/Order.php");
    $orderModel = new Order();
    $sort   = $_GET['sort'] ?? 'newest';
    $status = $_GET['status'] ?? null;
    
    $orders = $orderModel->getAll($sort, $status);
    include_once("./Views/admin/order_list.php");
}
       function logout()
    {
        unset($_SESSION['user']);
        $_SESSION['message'] = 'Đăng xuất thành công';
        echo "<script>window.location.href='index.php?ctrl=user&act=login';</script>";
        exit;
    }
    function updateProduct(){
        $id = $_GET['id'] ?? '';
        include_once("./Models/Product.php");
        $productModel = new Product();
        $product = $productModel->getProductById($id);
        $categories = $productModel->getAllCategories();
        
        // Lấy danh sách màu sắc và biến thể của sản phẩm
        $variants = $productModel->getbyidvarian($id);
        $colors = $productModel->getbyidmau($id);
        
        include_once("./Views/admin/products_edit.php");
    }
    function SubmitUpdateProduct(){
        // Lấy dữ liệu từ form
        $id = $_POST['id'] ?? '';
        $ten_san_pham = $_POST['ten_san_pham'] ?? '';
        $danh_muc_id = $_POST['danh_muc_id'] ?? '';
        $mo_ta = $_POST['mo_ta'] ?? '';
        $trang_thai = $_POST['trang_thai'] ?? '';
        
        // Validate dữ liệu
        if(empty(trim($ten_san_pham))){
            $_SESSION['message'] = 'Vui lòng nhập tên sản phẩm';
            echo "<script>window.location.href='?ctrl=admin&act=updateProduct&id=" . $id . "';</script>";
            exit;
        }
        
        if(empty($danh_muc_id)){
            $_SESSION['message'] = 'Vui lòng chọn danh mục';
            echo "<script>window.location.href='?ctrl=admin&act=updateProduct&id=" . $id . "';</script>";
            exit;
        }
        
        // Lấy thông tin sản phẩm hiện tại để giữ ảnh cũ nếu không upload ảnh mới
        include_once("./Models/Product.php");
        $productModel = new Product();
        $currentProduct = $productModel->getProductById($id);
        
        if(!$currentProduct){
            $_SESSION['message'] = 'Sản phẩm không tồn tại';
            echo "<script>window.location.href='?ctrl=admin&act=products';</script>";
            exit;
        }
        
        $hinh_anh_db = $currentProduct['hinh_anh'] ?? ''; // Giữ ảnh cũ mặc định
        
        // Xử lý upload hình ảnh mới (nếu có)
        if(isset($_FILES['hinh_anh']) && $_FILES['hinh_anh']['error'] === UPLOAD_ERR_OK){
            $target_dir = "public/img/";
            $file_name = basename($_FILES["hinh_anh"]["name"]);
            $target_file = $target_dir . $file_name;
            $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
            $allowed_extensions = array("jpg", "jpeg", "png", "webp");
            
            // Kiểm tra định dạng file
            if(!in_array($imageFileType, $allowed_extensions)){
                $_SESSION['message'] = 'Ảnh không hợp lệ. Chỉ chấp nhận file JPG, JPEG, PNG, WEBP';
                echo "<script>window.location.href='?ctrl=admin&act=updateProduct&id=" . $id . "';</script>";
                exit;
            }
            
            // Xóa ảnh cũ nếu có
            if(!empty($currentProduct['hinh_anh'])){
                $old_image_path = $target_dir . $currentProduct['hinh_anh'];
                if(file_exists($old_image_path)){
                    @unlink($old_image_path);
                }
            }
            
            // Upload ảnh mới
            if(move_uploaded_file($_FILES["hinh_anh"]["tmp_name"], $target_file)){
                $hinh_anh_db = $file_name; // Lưu tên file mới
            } else {
                $_SESSION['message'] = 'Lỗi khi upload hình ảnh';
                echo "<script>window.location.href='?ctrl=admin&act=updateProduct&id=" . $id . "';</script>";
                exit;
            }
        }
        
        // Cập nhật vào database
        $result = $productModel->updateProduct($id, $ten_san_pham, $danh_muc_id, $hinh_anh_db, $mo_ta, $trang_thai);
        
        if($result){
            // Xử lý biến thể (variants)
            // Lấy danh sách ID biến thể hiện tại
            $existingVariants = $productModel->getbyidvarian($id);
            $existingVariantIds = array_map('intval', array_column($existingVariants, 'id'));
            $submittedVariantIds = [];
            
            if(isset($_POST['variants']) && is_array($_POST['variants']) && !empty($_POST['variants'])){
                foreach($_POST['variants'] as $variant){
                    $variant_id = isset($variant['id']) && !empty($variant['id']) ? (int)$variant['id'] : 0;
                    $kich_co = trim($variant['kich_co'] ?? '');
                    $gia = isset($variant['gia']) ? (float)$variant['gia'] : 0;
                    $gia_giam = isset($variant['gia_giam']) && !empty($variant['gia_giam']) ? (float)$variant['gia_giam'] : null;
                    $so_luong_ton = isset($variant['so_luong_ton']) ? (int)$variant['so_luong_ton'] : 0;
                    
                    // Validate dữ liệu
                    if(empty($kich_co) || $gia <= 0){
                        continue; // Bỏ qua nếu dữ liệu không hợp lệ
                    }
                    
                    if($variant_id > 0 && in_array($variant_id, $existingVariantIds, true)){
                        // Cập nhật biến thể có sẵn
                        $productModel->updateVariant($variant_id, $kich_co, $gia, $gia_giam, $so_luong_ton);
                        $submittedVariantIds[] = $variant_id;
                    } else {
                        // Thêm biến thể mới
                        $productModel->addVariant($id, $kich_co, $gia, $gia_giam, $so_luong_ton);
                    }
                }
            }
            
            // Xóa các biến thể không còn trong form
            $variantsToDelete = array_diff($existingVariantIds, $submittedVariantIds);
            foreach($variantsToDelete as $variantId){
                $productModel->deleteVariant($variantId);
            }
            
            // Xử lý màu sắc (colors)
            if(isset($_POST['colors']) && is_array($_POST['colors'])){
                // Lấy danh sách ID màu hiện tại
                $existingColors = $productModel->getbyidmau($id);
                $existingColorIds = array_column($existingColors, 'id');
                $submittedColorIds = [];
                
                foreach($_POST['colors'] as $index => $color){
                    $color_id = $color['id'] ?? '';
                    $ten_mau = $color['ten_mau'] ?? '';
                    $ma_mau = $color['ma_mau'] ?? null;
                    
                    // Xử lý upload hình ảnh màu
                    $hinh_anh_mau = null;
                    if(isset($_FILES['colors']['name'][$index]['hinh_anh_mau']) && 
                       $_FILES['colors']['error'][$index]['hinh_anh_mau'] === UPLOAD_ERR_OK){
                        $target_dir = "public/img/";
                        $file_name = basename($_FILES["colors"]["name"][$index]["hinh_anh_mau"]);
                        $target_file = $target_dir . $file_name;
                        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
                        $allowed_extensions = array("jpg", "jpeg", "png", "webp");
                        
                        if(in_array($imageFileType, $allowed_extensions)){
                            if(move_uploaded_file($_FILES["colors"]["tmp_name"][$index]["hinh_anh_mau"], $target_file)){
                                $hinh_anh_mau = $file_name;
                            }
                        }
                    }
                    
                    if(!empty($color_id) && in_array($color_id, $existingColorIds)){
                        // Cập nhật màu có sẵn
                        if(empty($hinh_anh_mau)){
                            // Giữ ảnh cũ nếu không upload ảnh mới
                            $currentColor = array_filter($existingColors, function($c) use ($color_id){
                                return $c['id'] == $color_id;
                            });
                            if(!empty($currentColor)){
                                $hinh_anh_mau = reset($currentColor)['hinh_anh_mau'];
                            }
                        }
                        $productModel->updateColor($color_id, $ten_mau, $ma_mau, $hinh_anh_mau);
                        $submittedColorIds[] = $color_id;
                    } else if(!empty($ten_mau)){
                        // Thêm màu mới
                        $productModel->addColor($id, $ten_mau, $ma_mau, $hinh_anh_mau);
                    }
                }
                
                // Xóa các màu không còn trong form
                $colorsToDelete = array_diff($existingColorIds, $submittedColorIds);
                foreach($colorsToDelete as $colorId){
                    $productModel->deleteColor($colorId);
                }
            }
            
            $_SESSION['message'] = 'Cập nhật sản phẩm thành công';
            echo "<script>window.location.href='?ctrl=admin&act=products';</script>";
        } else {
            $_SESSION['message'] = 'Cập nhật sản phẩm thất bại';
            echo "<script>window.location.href='?ctrl=admin&act=updateProduct&id=" . $id . "';</script>";
        }
        exit;
    }
    function addProduct(){
        include_once("./Models/Product.php");
        $productModel = new Product();
        $categories = $productModel->getAllCategories();
        include_once("./Views/admin/products_add.php");
    }
    function SubmitAddProduct(){
        $ten_san_pham = trim($_POST['ten_san_pham'] ?? '');
        $danh_muc_id = $_POST['danh_muc_id'] ?? '';
        $mo_ta = $_POST['mo_ta'] ?? '';
        $trang_thai = $_POST['trang_thai'] ?? 'Con hang';

        if ($ten_san_pham === '') {
            $_SESSION['message'] = 'Vui long nhap ten san pham';
            echo "<script>window.location.href='?ctrl=admin&act=addProduct';</script>";
            exit;
        }

        if (empty($danh_muc_id)) {
            $_SESSION['message'] = 'Vui long chon danh muc';
            echo "<script>window.location.href='?ctrl=admin&act=addProduct';</script>";
            exit;
        }

        include_once("./Models/Product.php");
        $productModel = new Product();

        $hinh_anh_db = '';
        if (isset($_FILES['hinh_anh']) && $_FILES['hinh_anh']['error'] === UPLOAD_ERR_OK) {
            $target_dir = "public/img/";
            $file_name = basename($_FILES["hinh_anh"]["name"]);
            $target_file = $target_dir . $file_name;
            $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
            $allowed_extensions = array("jpg", "jpeg", "png", "webp");

            if (!in_array($imageFileType, $allowed_extensions, true)) {
                $_SESSION['message'] = 'Anh khong hop le. Chi chap nhan JPG, JPEG, PNG, WEBP';
                echo "<script>window.location.href='?ctrl=admin&act=addProduct';</script>";
                exit;
            }

            if (!move_uploaded_file($_FILES["hinh_anh"]["tmp_name"], $target_file)) {
                $_SESSION['message'] = 'Loi khi upload hinh anh';
                echo "<script>window.location.href='?ctrl=admin&act=addProduct';</script>";
                exit;
            }

            $hinh_anh_db = $file_name;
        }

        $productId = $productModel->addProduct([
            'ten_san_pham' => $ten_san_pham,
            'danh_muc_id' => $danh_muc_id,
            'hinh_anh' => $hinh_anh_db,
            'mo_ta' => $mo_ta,
            'trang_thai' => $trang_thai
        ]);

        if (!$productId) {
            $_SESSION['message'] = 'Them san pham that bai';
            echo "<script>window.location.href='?ctrl=admin&act=addProduct';</script>";
            exit;
        }

        if (isset($_POST['variants']) && is_array($_POST['variants'])) {
            foreach ($_POST['variants'] as $variant) {
                $kich_co = trim($variant['kich_co'] ?? '');
                $gia = isset($variant['gia']) ? (float)$variant['gia'] : 0;
                $gia_giam = isset($variant['gia_giam']) && $variant['gia_giam'] !== '' ? (float)$variant['gia_giam'] : null;
                $so_luong_ton = isset($variant['so_luong_ton']) ? (int)$variant['so_luong_ton'] : 0;

                if ($kich_co !== '' && $gia > 0) {
                    $productModel->addVariant($productId, $kich_co, $gia, $gia_giam, $so_luong_ton);
                }
            }
        }

        if (isset($_POST['colors']) && is_array($_POST['colors'])) {
            foreach ($_POST['colors'] as $index => $color) {
                $ten_mau = trim($color['ten_mau'] ?? '');
                $ma_mau = $color['ma_mau'] ?? null;
                $hinh_anh_mau = null;

                if (isset($_FILES['colors']['name'][$index]['hinh_anh_mau']) &&
                    $_FILES['colors']['error'][$index]['hinh_anh_mau'] === UPLOAD_ERR_OK) {
                    $target_dir = "public/img/";
                    $file_name = basename($_FILES["colors"]["name"][$index]["hinh_anh_mau"]);
                    $target_file = $target_dir . $file_name;
                    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
                    $allowed_extensions = array("jpg", "jpeg", "png", "webp");

                    if (in_array($imageFileType, $allowed_extensions, true) &&
                        move_uploaded_file($_FILES["colors"]["tmp_name"][$index]["hinh_anh_mau"], $target_file)) {
                        $hinh_anh_mau = $file_name;
                    }
                }

                if ($ten_mau !== '') {
                    $productModel->addColor($productId, $ten_mau, $ma_mau, $hinh_anh_mau);
                }
            }
        }

        $_SESSION['message'] = 'Them san pham thanh cong';
        echo "<script>window.location.href='?ctrl=admin&act=products';</script>";
        exit;
    }
}
