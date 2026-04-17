<?php
class CartController
{
    public function __construct()
    {
        // Khởi động session nếu chưa start
        if(session_status() == PHP_SESSION_NONE){
            session_start();
        }
    }

    // Thêm sản phẩm vào giỏ hàng
    public function addtocart()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: ?ctrl=page&act=home");
            exit;
        }

        $product_id = $_POST['product_id'] ?? null;
        $varian_id = $_POST['varian_id'] ?? null;
        $mau_id = $_POST['mau_id'] ?? null;
        $quantity = max(1, intval($_POST['quantity'] ?? 1)); // số lượng >=1

        if (!$product_id || !$varian_id || !$mau_id) {
            $_SESSION['message'] = 'Thiếu thông tin sản phẩm';
            header("Location: ?ctrl=page&act=home");
            exit;
        }

        // Kiểm tra số lượng tồn kho
        include_once("./Models/Product.php");
        $productModel = new Product();
        
        // Key duy nhất
        $cart_key = $product_id . '_' . $varian_id . '_' . $mau_id;
        
        // Tính tổng số lượng sẽ có trong giỏ hàng
        $current_quantity = 0;
        if (isset($_SESSION['cart'][$cart_key])) {
            $current_quantity = $_SESSION['cart'][$cart_key]['quantity'];
        }
        $total_quantity = $current_quantity + $quantity;
        
        // Kiểm tra số lượng tồn kho
        $available_stock = $productModel->getVariantStock($varian_id);
        if ($total_quantity > $available_stock) {
            $_SESSION['message'] = 'Số lượng sản phẩm không đủ. Số lượng tồn kho còn lại: ' . $available_stock;
            echo "<script>window.location.href='?ctrl=product&act=detail&id=" . $product_id . "';</script>";
            exit;
        }

        // Khởi tạo giỏ hàng nếu chưa có
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }

        if (isset($_SESSION['cart'][$cart_key])) {
            $_SESSION['cart'][$cart_key]['quantity'] += $quantity;
        } else {
            $_SESSION['cart'][$cart_key] = [
                'product_id' => intval($product_id),
                'varian_id' => intval($varian_id),
                'mau_id' => intval($mau_id),
                'quantity' => $quantity
            ];
        }

        try {
            include_once("./Models/MailNotifier.php");
            $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
            $time = date('d/m/Y H:i:s');
            $userEmail = $_SESSION['user']['email'] ?? 'guest';
            $userName = $_SESSION['user']['ho_ten'] ?? 'Khách';
            $product = $productModel->getById((int)$product_id);
            $productName = $product['ten_san_pham'] ?? ('ID ' . (int)$product_id);

            $throttleKey = 'cart_notify_' . $cart_key;
            $last = (int)($_SESSION[$throttleKey] ?? 0);
            if (time() - $last > 20) {
                $_SESSION[$throttleKey] = time();
                $subject = '[LUXORA] Có sản phẩm được thêm vào giỏ hàng';
                $message = "Có người vừa thêm sản phẩm vào giỏ hàng.\n\n"
                    . "Khách: {$userName}\n"
                    . "Email: {$userEmail}\n"
                    . "Sản phẩm: {$productName}\n"
                    . "Số lượng thêm: {$quantity}\n"
                    . "Thời gian: {$time}\n"
                    . "IP: {$ip}\n";
                MailNotifier::notifyAdmin($subject, $message);
            }
        } catch (Throwable $e) {
            // ignore mail errors
        }

        $_SESSION['message'] = 'Thêm vào giỏ hàng thành công';
        echo "<script>window.location.href='?ctrl=product&act=detail&id=" . $product_id . "';</script>";
        // header("Location: ?ctrl=product&act=detail&id=" . $product_id);
        exit;
    }

    // Xem giỏ hàng
    public function viewCart()
    {
        $cartItems = [];

        if (!empty($_SESSION['cart']) && is_array($_SESSION['cart'])) {
            include_once("./Models/Product.php");
            $productModel = new Product();

            foreach ($_SESSION['cart'] as $key => $item) {
                if (!isset($item['product_id'], $item['varian_id'], $item['mau_id'], $item['quantity'])) {
                    unset($_SESSION['cart'][$key]);
                    continue;
                }

                $product = $productModel->getById($item['product_id']);
                $variant = $productModel->getVariantById($item['varian_id']);
                $color = $productModel->getMauById($item['mau_id']);
                
                // Kiểm tra số lượng tồn kho
                $available_stock = $productModel->getVariantStock($item['varian_id']);
                
                if($_SESSION['cart'][$key]['quantity'] == 0) {
                    unset($_SESSION['cart'][$key]);
                    $_SESSION['message'] = 'Sản phẩm tối thiểu có số lượng là 1';
                    echo "<script>window.location.href='?ctrl=cart&act=viewCart';</script>";
                    exit;
                }
                // Nếu số lượng trong giỏ hàng vượt quá tồn kho, điều chỉnh lại
                elseif ($_SESSION['cart'][$key]['quantity'] > $available_stock) {
                    $_SESSION['cart'][$key]['quantity'] = $available_stock;
                    $_SESSION['message'] = 'Số lượng sản phẩm đã được điều chỉnh theo tồn kho hiện có';
                }
                
                $cartItems[] = [
                    'product' => $product,
                    'variant' => $variant,
                    'color' => $color,
                    'quantity' => $_SESSION['cart'][$key]['quantity'],
                    'available_stock' => $available_stock,
                    'cart_key' => $key
                ];
            }
        }

        // Tính tổng tiền - ưu tiên giá giảm nếu có
        $subtotal = 0;
        foreach ($cartItems as $item) {
            $variant = $item['variant'];
            // Nếu có gia_giam > 0 thì dùng gia_giam, ngược lại dùng gia
            $price = (isset($variant['gia_giam']) && $variant['gia_giam'] > 0) ? $variant['gia_giam'] : ($variant['gia'] ?? 0);
            $subtotal += $price * $item['quantity'];
        }

        $shipping = 30000;
        
        // Tính discount từ session nếu có
        $discount = 0;
        if (isset($_SESSION['applied_discount'])) {
            include_once("./Models/Discount.php");
            $discountModel = new Discount();
            $validation = $discountModel->validateDiscount($_SESSION['applied_discount']['ma'], $subtotal);
            
            if ($validation['valid']) {
                $discount = $discountModel->calculateDiscount($validation['discount'], $subtotal);
            } else {
                // Nếu mã không còn hợp lệ, xóa khỏi session
                unset($_SESSION['applied_discount']);
            }
        }
        
        $cart_total = $subtotal + $shipping - $discount;

        // Truyền dữ liệu vào view
        $cartData = $cartItems;
        include_once("./Views/user/cart.php");
    }

    // Xóa 1 sản phẩm khỏi giỏ
    public function removecart($cart_key)
    {
        if (isset($_SESSION['cart'][$cart_key])) {
            unset($_SESSION['cart'][$cart_key]);
        }
        $_SESSION['message'] = 'Xóa sản phẩm khỏi giỏ hàng thành công';
        echo "<script>window.location.href='?ctrl=cart&act=viewCart';</script>";
        exit;
    }

    // Xóa toàn bộ giỏ hàng
    public function clearCart()
    {
        $_SESSION['cart'] = [];
        $_SESSION['message'] = 'Xóa toàn bộ giỏ hàng thành công';
        echo "<script>window.location.href='?ctrl=cart&act=viewCart';</script>";
        exit;
    }

    // Tăng số lượng sản phẩm
    public function increase($cart_key)
    {
        if (isset($_SESSION['cart'][$cart_key])) {
            include_once("./Models/Product.php");
            $productModel = new Product();
            
            $varian_id = $_SESSION['cart'][$cart_key]['varian_id'];
            $available_stock = $productModel->getVariantStock($varian_id);
            $current_quantity = $_SESSION['cart'][$cart_key]['quantity'];
            
            // Kiểm tra số lượng tồn kho trước khi tăng
            if ($current_quantity < $available_stock) {
                $_SESSION['cart'][$cart_key]['quantity']++;
            } else {
                $_SESSION['message'] = 'Đã đạt số lượng tối đa. Số lượng tồn kho còn lại: ' . $available_stock;
            }
        }
        echo "<script>window.location.href='?ctrl=cart&act=viewCart';</script>";
        exit;
    }

    // Giảm số lượng sản phẩm
    public function descrease($cart_key)
    {
        if (isset($_SESSION['cart'][$cart_key])) {
            if ($_SESSION['cart'][$cart_key]['quantity'] > 1) {
                $_SESSION['cart'][$cart_key]['quantity']--;
            } else {
                $_SESSION['message'] = 'Số lượng tối thiểu là 1';
            }
        }
        echo "<script>window.location.href='?ctrl=cart&act=viewCart';</script>";
        exit;
    }

    // Cập nhật số lượng sản phẩm
    public function updateQuantity($cart_key, $quantity)
    {
        if (isset($_SESSION['cart'][$cart_key])) {
            include_once("./Models/Product.php");
            $productModel = new Product();
            
            $varian_id = $_SESSION['cart'][$cart_key]['varian_id'];
            $available_stock = $productModel->getVariantStock($varian_id);
            
            $quantity = max(1, intval($quantity));
            
            // Kiểm tra số lượng tồn kho
            if ($quantity <= $available_stock) {
                $_SESSION['cart'][$cart_key]['quantity'] = $quantity;
            } else {
                $_SESSION['cart'][$cart_key]['quantity'] = $available_stock;
                $_SESSION['message'] = 'Số lượng đã được điều chỉnh theo tồn kho. Số lượng tồn kho còn lại: ' . $available_stock;
            }
        }
    }
    // Xóa mã giảm giá
    public function removeDiscount()
    {
        unset($_SESSION['applied_discount']);
        $_SESSION['message'] = 'Đã xóa mã giảm giá';
        echo "<script>window.location.href='?ctrl=cart&act=viewCart';</script>";
        exit;
    }

    // Xử lý áp dụng mã giảm giá
    public function discount()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo "<script>window.location.href='?ctrl=cart&act=viewCart';</script>";
            exit;
        }

        $ma_giam_gia = trim($_POST['discount'] ?? '');
        
        // Tính tổng tiền tạm tính để validate
        $cartItems = [];
        if (!empty($_SESSION['cart']) && is_array($_SESSION['cart'])) {
            include_once("./Models/Product.php");
            $productModel = new Product();

            foreach ($_SESSION['cart'] as $key => $item) {
                if (!isset($item['product_id'], $item['varian_id'], $item['mau_id'], $item['quantity'])) {
                    continue;
                }

                $product = $productModel->getById($item['product_id']);
                $variant = $productModel->getVariantById($item['varian_id']);
                
                if ($product && $variant) {
                    $price = (isset($variant['gia_giam']) && $variant['gia_giam'] > 0) ? $variant['gia_giam'] : ($variant['gia'] ?? 0);
                    $cartItems[] = [
                        'price' => $price,
                        'quantity' => $item['quantity']
                    ];
                }
            }
        }

        $subtotal = 0;
        foreach ($cartItems as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }

        // Validate mã giảm giá
        include_once("./Models/Discount.php");
        $discountModel = new Discount();
        $validation = $discountModel->validateDiscount($ma_giam_gia, $subtotal);

        if ($validation['valid']) {
            $discount = $validation['discount'];
            $discount_amount = $discountModel->calculateDiscount($discount, $subtotal);
            
            // Lưu mã giảm giá vào session
            $_SESSION['applied_discount'] = [
                'ma' => $ma_giam_gia,
                'id' => $discount['id'],
                'phan_tram_giam' => $discount['phan_tram_giam'],
                'discount_amount' => $discount_amount
            ];
            
            $_SESSION['message'] = 'Áp dụng mã giảm giá thành công!';
        } else {
            // Xóa mã giảm giá nếu không hợp lệ
            unset($_SESSION['applied_discount']);
            $_SESSION['message'] = $validation['message'];
        }

        echo "<script>window.location.href='?ctrl=cart&act=viewCart';</script>";
        exit;
    }

    function submitCartPayment() {
        if (!isset($_SESSION['user'])) {
            $_SESSION['message'] = 'Vui lòng đăng nhập để thanh toán';
            echo "<script>window.location.href='?ctrl=cart&act=viewCart';</script>";
            exit;
        }

        // Lấy dữ liệu từ session cart và build lại cartData giống như viewCart()
        $cartItems = [];
        if (!empty($_SESSION['cart']) && is_array($_SESSION['cart'])) {
            include_once("./Models/Product.php");
            $productModel = new Product();

            foreach ($_SESSION['cart'] as $key => $item) {
                if (!isset($item['product_id'], $item['varian_id'], $item['mau_id'], $item['quantity'])) {
                    unset($_SESSION['cart'][$key]);
                    continue;
                }

                $product = $productModel->getById($item['product_id']);
                $variant = $productModel->getVariantById($item['varian_id']);
                $color = $productModel->getMauById($item['mau_id']);
                
                // Kiểm tra số lượng tồn kho
                $available_stock = $productModel->getVariantStock($item['varian_id']);
                
                if($_SESSION['cart'][$key]['quantity'] == 0) {
                    unset($_SESSION['cart'][$key]);
                    $_SESSION['message'] = 'Sản phẩm tối thiểu có số lượng là 1';
                    echo "<script>window.location.href='?ctrl=cart&act=viewCart';</script>";
                    exit;
                } 
                // Kiểm tra số lượng tồn kho trước khi thanh toán
                elseif ($_SESSION['cart'][$key]['quantity'] > $available_stock) {
                    $_SESSION['message'] = 'Sản phẩm "' . ($product['ten_san_pham'] ?? '') . '" không đủ số lượng. Số lượng tồn kho còn lại: ' . $available_stock;
                    echo "<script>window.location.href='?ctrl=cart&act=viewCart';</script>";
                    exit;
                } else {
                    $cartItems[] = [
                        'product' => $product,
                        'variant' => $variant,
                        'color' => $color,
                        'quantity' => $item['quantity'],
                        'available_stock' => $available_stock,
                        'cart_key' => $key
                    ];
                }
            }
        }

        // Tính tổng tiền - ưu tiên giá giảm nếu có
        $subtotal = 0;
        foreach ($cartItems as $item) {
            $variant = $item['variant'];
            // Nếu có gia_giam > 0 thì dùng gia_giam, ngược lại dùng gia
            $price = (isset($variant['gia_giam']) && $variant['gia_giam'] > 0) ? $variant['gia_giam'] : ($variant['gia'] ?? 0);
            $subtotal += $price * $item['quantity'];
        }

        $shipping = $_POST['shipping'] ?? 30000;
        
        // Tính discount từ session nếu có
        $discount = 0;
        $ma_giam_gia_id = null;
        if (isset($_SESSION['applied_discount'])) {
            include_once("./Models/Discount.php");
            $discountModel = new Discount();
            $validation = $discountModel->validateDiscount($_SESSION['applied_discount']['ma'], $subtotal);
            
            if ($validation['valid']) {
                $discount = $discountModel->calculateDiscount($validation['discount'], $subtotal);
                $ma_giam_gia_id = $validation['discount']['id'];
            } else {
                // Nếu mã không còn hợp lệ, xóa khỏi session
                unset($_SESSION['applied_discount']);
            }
        }
        
        $cart_total = $subtotal + $shipping - $discount;

        // Gán cartData để truyền vào view
        $cartData = $cartItems;
        $user_id = $_SESSION['user']['id'] ?? null;
        
        include_once("./Models/Payment.php");
        $paymentModel = new Payment();
        $payments = $paymentModel->getAllPayment();
        // Xử lý chuyển sang trang checkout
        include_once "./Views/user/payment_cart.php";
    }

}
