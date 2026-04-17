<?php
class AdminController
{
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

        foreach ($orders as $order) {
            $orderTotal = (float)($order['tong_tien'] ?? 0);
            $totalRevenue += $orderTotal;

            $orderDate = $order['ngay_tao'] ?? '';
            if ($orderDate && strpos($orderDate, $currentMonth) === 0) {
                $monthlyRevenue += $orderTotal;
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

        include_once("./Views/admin/dashboardStats.php");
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
        
    function ratings(){
        include_once("./Models/Rating.php");
        $ratingModel = new Rating();
        $ratings = $ratingModel->getAll();
        include_once("./Views/admin/rating.php");
    }
    
    function deleteProduct()
    {
        $id = $_GET['id'] ?? null;
        
        if (!$id) {
            $_SESSION['error'] = 'ID không xác';
            header('Location: ?ctrl=admin&act=products');
            exit;
        }
        
        include_once("./Models/Product.php");
        $productModel = new Product();
        
        // Xóa các liên quan: màu, biên the, sau dó xóa san pham
        include_once("./Models/Database.php");
        $db = new Database();
        
        // Xóa màu sac
        $db->update("DELETE FROM mau_sac_san_pham WHERE san_pham_id = ?", $id);
        
        // Xóa biên the
        $db->update("DELETE FROM bien_the_san_pham WHERE san_pham_id = ?", $id);
        
        // Xóa san pham
        $result = $productModel->deleteProduct($id);
        
        if ($result) {
            $_SESSION['success'] = 'Xóa san pham thành công';
        } else {
            $_SESSION['error'] = 'Xóa san pham thát bai';
        }
        
        header('Location: ?ctrl=admin&act=products');
        exit;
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
    function editCategory(){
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
    function deleteDiscount(){
        include_once("./Models/Discount.php");
        $discountModel = new Discount();
        $discountModel->delete($_GET['id']);
        $_SESSION['message'] = 'Xóa khuyến mãi thành công';
        echo "<script>window.location.href='?ctrl=admin&act=discounts';</script>";
        exit;
    }
    function deleteRating(){
        include_once("./Models/Rating.php");
        $ratingModel = new Rating();
        $ratingModel->delete($_GET['id']);
        $_SESSION['message'] = 'Xóa đánh giá thành công';
        echo "<script>window.location.href='?ctrl=admin&act=ratings';</script>";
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
    function SubmitAddUser(){
        $ho_ten = $_POST['ho_ten'] ?? '';
        $email = $_POST['email'] ?? '';
        $dia_chi = $_POST['dia_chi'] ?? '';
        $so_dien_thoai = $_POST['so_dien_thoai'] ?? '';
        $mat_khau = $_POST['mat_khau'] ?? '';
        $vai_tro = $_POST['vai_tro'] ?? '';
        $mat_khau = password_hash($mat_khau, PASSWORD_DEFAULT);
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
