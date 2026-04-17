<?php
class PaymentController
{
    private function resolvePaymentMethod($methodKey, $payments)
    {
        $methodKey = strtolower(trim((string) $methodKey));
        $methodId = null;
        $methodLabel = 'Thanh toán khi nhận hàng (COD)';

        foreach ($payments as $payment) {
            $name = strtolower(trim((string) ($payment['ten_phuong_thuc'] ?? '')));
            if ($methodKey === 'qr' && (strpos($name, 'chuyen khoan') !== false || strpos($name, 'qr') !== false)) {
                $methodId = (int) $payment['id'];
                $methodLabel = 'Thanh toán QR chuyển khoản';
                break;
            }
            if ($methodKey === 'cod' && strpos($name, 'cod') !== false) {
                $methodId = (int) $payment['id'];
                $methodLabel = 'Thanh toán khi nhận hàng (COD)';
                break;
            }
        }

        return [
            'id' => $methodId,
            'label' => $methodLabel,
            'key' => ($methodKey === 'qr') ? 'qr' : 'cod'
        ];
    }

    private function buildBankQrUrl($amount, $orderId)
    {
        $accountNo = preg_replace('/\D+/', '', '0369453583');
        $bankCode = '970428';
        $amount = max(0, (int) $amount);

        // Noi dung chuyen khoan nen la ma don de de doi soat.
        $memo = 'LUXORA DH' . str_pad((string) $orderId, 6, '0', STR_PAD_LEFT);
        $accountName = 'VU HOANG ANH QUAN';

        return "https://img.vietqr.io/image/{$bankCode}-{$accountNo}-compact2.png?amount={$amount}&addInfo="
            . urlencode($memo)
            . "&accountName="
            . urlencode($accountName);
    }

    // Xóa mã giảm giá
    function removeDiscount()
    {
        unset($_SESSION['applied_discount']);
        $_SESSION['message'] = 'Đã xóa mã giảm giá';

        // Redirect về trang trước đó
        if (isset($_SERVER['HTTP_REFERER'])) {
            header("Location: " . $_SERVER['HTTP_REFERER']);
        } else {
            header("Location: ?ctrl=page&act=home");
        }
        exit;
    }

    // Áp dụng mã giảm giá
    function applyDiscount()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: ?ctrl=page&act=home");
            exit;
        }

        $ma_giam_gia = trim($_POST['ma_giam_gia'] ?? '');
        $product_id = $_POST['product_id'] ?? null;
        $varian_id = $_POST['varian_id'] ?? null;
        $mau_id = $_POST['mau_id'] ?? null;
        $quantity = max(1, intval($_POST['quantity'] ?? 1));

        if (!$product_id || !$varian_id || !$mau_id) {
            $_SESSION['message'] = 'Thiếu thông tin sản phẩm';
            header("Location: ?ctrl=page&act=home");
            exit;
        }

        // Tính tổng tiền tạm tính để validate
        include_once("./Models/Product.php");
        $productModel = new Product();
        $variant = $productModel->getVariantById($varian_id);

        if (!$variant) {
            $_SESSION['message'] = 'Không tìm thấy thông tin sản phẩm';
            header("Location: ?ctrl=page&act=home");
            exit;
        }

        $price = (isset($variant['gia_giam']) && $variant['gia_giam'] > 0) ? $variant['gia_giam'] : $variant['gia'];
        $total_price = $quantity * $price;

        // Validate mã giảm giá
        include_once("./Models/Discount.php");
        $discountModel = new Discount();
        $validation = $discountModel->validateDiscount($ma_giam_gia, $total_price);

        if ($validation['valid']) {
            $discount = $validation['discount'];
            $discount_amount = $discountModel->calculateDiscount($discount, $total_price);

            // Lưu mã giảm giá vào session
            $_SESSION['applied_discount'] = [
                'ma' => $ma_giam_gia,
                'id' => $discount['id'],
                'phan_tram_giam' => $discount['phan_tram_giam'],
                'discount_amount' => $discount_amount
            ];

            $_SESSION['message'] = 'Áp dụng mã giảm giá thành công!';
        } else {
            unset($_SESSION['applied_discount']);
            $_SESSION['message'] = $validation['message'];
        }

        // Lưu thông tin sản phẩm vào session để có thể quay lại payment
        $_SESSION['payment_product'] = [
            'product_id' => $product_id,
            'varian_id' => $varian_id,
            'mau_id' => $mau_id,
            'quantity' => $quantity
        ];

        // Redirect về lại trang payment bằng cách tự động submit form với POST data
        echo "<!DOCTYPE html>
    <html>
    <head>
        <title>Đang chuyển hướng...</title>
    </head>
    <body>
        <form id='redirectForm' method='POST' action='?ctrl=payment&act=payment'>
            <input type='hidden' name='product_id' value='$product_id'>
            <input type='hidden' name='varian_id' value='$varian_id'>
            <input type='hidden' name='mau_id' value='$mau_id'>
            <input type='hidden' name='quantity' value='$quantity'>
        </form>
        <script>
            document.getElementById('redirectForm').submit();
        </script>
    </body>
    </html>";
        exit;
    }

    function payment()
    {

        include_once("./Models/Payment.php");
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            // echo "<script>window.location.href='?ctrl=page&act=home';</script>";
            exit;
        }
        $product_id = $_POST['product_id'] ?? null;
        $varian_id = $_POST['varian_id'] ?? null;
        $mau_id = $_POST['mau_id'] ?? null;
        $quantity = max(1, intval($_POST['quantity'] ?? 1));

        if (!isset($_SESSION['user'])) {
            $_SESSION['message'] = 'Vui lòng đăng nhập để thanh toán';
            echo "<script>window.location.href='?ctrl=product&act=detail&id=" . $product_id . "';</script>";
            exit;
        }
        if (!$product_id || !$varian_id || !$mau_id) {
            $_SESSION['message'] = 'Thiếu thông tin sản phẩm';
            header("Location: ?ctrl=page&act=home");
            exit;
        }

        include_once("./Models/Product.php");
        $productModel = new Product();

        // Dùng biến đúng
        $product = $productModel->getById($product_id);
        $variant = $productModel->getVariantById($varian_id);
        $color = $productModel->getMauById($mau_id);
        // Tính giá - ưu tiên giá giảm nếu có
        $price = (isset($variant['gia_giam']) && $variant['gia_giam'] > 0) ? $variant['gia_giam'] : $variant['gia'];
        $total_price = $quantity * $price;
        $shipping = 30000;

        // Tính discount từ session nếu có
        $discount = 0;
        if (isset($_SESSION['applied_discount'])) {
            include_once("./Models/Discount.php");
            $discountModel = new Discount();
            $validation = $discountModel->validateDiscount($_SESSION['applied_discount']['ma'], $total_price);

            if ($validation['valid']) {
                $discount = $discountModel->calculateDiscount($validation['discount'], $total_price);
            } else {
                unset($_SESSION['applied_discount']);
            }
        }

        $cart_total = $total_price + $shipping - $discount;
        include_once("./Models/Payment.php");
        $paymentModel = new Payment();
        $payments = $paymentModel->getAllPayment();
        include_once("./Views/user/payment.php");
    }
    function submitPayment()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            // header("Location: ?ctrl=page&act=home");
            exit;
        }
        $nguoi_dung_id = $_SESSION['user']['id'];
        $product_id = $_POST['product_id'] ?? null;
        $varian_id = $_POST['varian_id'] ?? null;
        $mau_id = $_POST['mau_id'] ?? null;
        $quantity = max(1, intval($_POST['quantity'] ?? 1));
        $phuong_thuc_thanh_toan_key = $_POST['phuong_thuc_thanh_toan'] ?? null;
        $ho_ten = $_POST['ho_ten'] ?? null;
        $email = $_POST['email'] ?? null;
        $so_dien_thoai = $_POST['so_dien_thoai'] ?? null;
        $dia_chi = $_POST['dia_chi'] ?? null;
        $ghi_chu = $_POST['ghi_chu'] ?? null;
        if (!isset($_SESSION['user'])) {
            $_SESSION['message'] = 'Vui lòng đăng nhập để thanh toán';
            // echo "<script>window.location.href='?ctrl=product&act=detail&id=" . $product_id . "';</script>";
            exit;
        }
        // Validate dữ liệu đầu vào
        if (!$nguoi_dung_id || !$product_id || !$varian_id || !$mau_id || !$phuong_thuc_thanh_toan_key) {
            $_SESSION['message'] = 'Thiếu thông tin sản phẩm hoặc phương thức thanh toán.';
            echo "<script>window.location.href='?ctrl=payment&act=payment';</script>";
            exit;
        }

        // Validate thông tin giao hàng (cho phép ghi_chu để trống)
        if (!$ho_ten || !$email || !$so_dien_thoai || !$dia_chi) {
            $_SESSION['message'] = 'Vui lòng điền đầy đủ thông tin giao hàng (Họ tên, Email, Số điện thoại, Địa chỉ).';
            echo "<script>window.location.href='?ctrl=payment&act=payment';</script>";
            exit;
        }

        // Gán giá trị mặc định cho ghi_chu nếu trống
        if (empty($ghi_chu)) {
            $ghi_chu = '';
        }

        // Lấy ID phương thức thanh toán từ tên
        include_once("./Models/Payment.php");
        $paymentModel = new Payment();
        $payments = $paymentModel->getAllPayment();
        $paymentMeta = $this->resolvePaymentMethod($phuong_thuc_thanh_toan_key, $payments);
        $phuong_thuc_thanh_toan_id = $paymentMeta['id'];

        // Lấy thông tin sản phẩm để tính tổng tiền
        include_once("./Models/Product.php");
        $productModel = new Product();
        $variant = $productModel->getVariantById($varian_id);

        // Kiểm tra xem variant có tồn tại không
        if (!$variant || !isset($variant['gia'])) {
            $_SESSION['message'] = 'Không tìm thấy thông tin sản phẩm. Vui lòng thử lại.';
            echo "<script>window.location.href='?ctrl=payment&act=payment';</script>";
            exit;
        }

        // Kiểm tra số lượng tồn kho
        if (!$productModel->checkStockAvailable($varian_id, $quantity)) {
            $available_stock = $productModel->getVariantStock($varian_id);
            $_SESSION['message'] = 'Số lượng sản phẩm không đủ. Số lượng tồn kho còn lại: ' . $available_stock;
            echo "<script>window.location.href='?ctrl=product&act=detail&id=" . $product_id . "';</script>";
            exit;
        }

        // Tính giá - ưu tiên giá giảm nếu có
        $price = (isset($variant['gia_giam']) && $variant['gia_giam'] > 0) ? $variant['gia_giam'] : $variant['gia'];

        $shipping = 30000;

        // Tính discount từ session nếu có
        $discount = 0;
        $ma_giam_gia_id = null;
        if (isset($_SESSION['applied_discount'])) {
            include_once("./Models/Discount.php");
            $discountModel = new Discount();
            $validation = $discountModel->validateDiscount($_SESSION['applied_discount']['ma'], $quantity * $price);

            if ($validation['valid']) {
                $discount = $discountModel->calculateDiscount($validation['discount'], $quantity * $price);
                $ma_giam_gia_id = $validation['discount']['id'];
            } else {
                unset($_SESSION['applied_discount']);
            }
        }

        $total_price = ($quantity * $price) + $shipping - $discount;

        // Thanh toán QR chuyển khoản: tạo đơn và chuyển sang trang QR.
        if ($paymentMeta['key'] === 'qr') {
            include_once("./Models/Order.php");
            $orderModel = new Order();
            $ngay_tao = date('Y-m-d H:i:s');
            $trang_thai_thanh_toan = 'Chờ thanh toán QR';
            $phuong_thuc_van_chuyen_id = 1;
            $order_id = $orderModel->addOrder($total_price, $ngay_tao, $trang_thai_thanh_toan, $nguoi_dung_id, $phuong_thuc_van_chuyen_id, $phuong_thuc_thanh_toan_id, $ma_giam_gia_id, $ghi_chu, $ho_ten, $email, $so_dien_thoai, $dia_chi);

            if (!$order_id || $order_id === false) {
                $_SESSION['message'] = 'Lỗi khi tạo đơn hàng. Vui lòng thử lại.';
                echo "<script>window.location.href='?ctrl=payment&act=payment';</script>";
                exit;
            }

            $detailResult = $orderModel->addOderDetail($order_id, $product_id, $varian_id, $mau_id, $quantity, $price);
            if (!$detailResult || $detailResult === false) {
                $_SESSION['message'] = 'Lỗi khi lưu chi tiết đơn hàng. Vui lòng thử lại.';
                echo "<script>window.location.href='?ctrl=payment&act=payment';</script>";
                exit;
            }

            $productModel->decreaseStock($varian_id, $quantity);

            if ($ma_giam_gia_id) {
                $discountModel->decreaseQuantity($ma_giam_gia_id);
            }

            if (isset($_SESSION['applied_discount'])) {
                unset($_SESSION['applied_discount']);
            }

            $_SESSION['qr_payment_info'] = [
                'order_id' => $order_id,
                'amount' => $total_price,
                'qr_url' => $this->buildBankQrUrl($total_price, $order_id)
            ];

            echo "<script>window.location.href='?ctrl=payment&act=qrPayment';</script>";
            exit;
        }

        // Giữ hỗ trợ VNPay cũ nếu form cũ vẫn gửi giá trị cũ.
        if (strtolower((string) $phuong_thuc_thanh_toan_key) == 'vnpay' || strpos(strtolower((string) $phuong_thuc_thanh_toan_key), 'vnpay') !== false) {
            // Lưu thông tin đơn hàng tạm thời vào database (trạng thái chưa thanh toán)
            include_once("./Models/Order.php");
            $orderModel = new Order();
            $ngay_tao = date('Y-m-d H:i:s');
            $trang_thai_thanh_toan = 'Chưa thanh toán';
            $phuong_thuc_van_chuyen_id = 1;
            // Lưu đơn hàng với đúng tham số, bao gồm thông tin giao hàng
            $order_id = $orderModel->addOrder($total_price, $ngay_tao, $trang_thai_thanh_toan, $nguoi_dung_id, $phuong_thuc_van_chuyen_id, $phuong_thuc_thanh_toan_id, $ma_giam_gia_id, $ghi_chu, $ho_ten, $email, $so_dien_thoai, $dia_chi);

            // Kiểm tra xem đơn hàng có được lưu thành công không
            if (!$order_id || $order_id === false) {
                $_SESSION['message'] = 'Lỗi khi tạo đơn hàng. Vui lòng thử lại.';
                echo "<script>window.location.href='?ctrl=payment&act=payment';</script>";
                exit;
            }

            // Lưu chi tiết đơn hàng - sử dụng giá đã tính (ưu tiên gia_giam nếu có)
            $detailResult = $orderModel->addOderDetail($order_id, $product_id, $varian_id, $mau_id, $quantity, $price);

            // Kiểm tra xem chi tiết đơn hàng có được lưu thành công không
            if (!$detailResult || $detailResult === false) {
                $_SESSION['message'] = 'Lỗi khi lưu chi tiết đơn hàng. Vui lòng thử lại.';
                echo "<script>window.location.href='?ctrl=payment&act=payment';</script>";
                exit;
            }

            // Trừ số lượng tồn kho
            $productModel->decreaseStock($varian_id, $quantity);

            // Trừ số lượng mã giảm giá nếu có
            if ($ma_giam_gia_id) {
                $discountModel->decreaseQuantity($ma_giam_gia_id);
            }

            // Lưu thông tin đơn hàng vào session để sử dụng sau khi VNPay callback
            $_SESSION['pending_order'] = [
                'order_id' => $order_id,
                'product_id' => $product_id,
                'varian_id' => $varian_id,
                'mau_id' => $mau_id,
                'quantity' => $quantity,
                'ho_ten' => $ho_ten,
                'email' => $email,
                'so_dien_thoai' => $so_dien_thoai,
                'dia_chi' => $dia_chi,
                'ghi_chu' => $ghi_chu,
                'tong_tien' => $total_price,
                'ma_giam_gia_id' => $ma_giam_gia_id
            ];

            // Tạo URL thanh toán VNPay
            include_once("./Models/VNPay.php");
            $vnpay = new VNPay();

            $orderDescription = "Thanh toan don hang #" . str_pad($order_id, 8, '0', STR_PAD_LEFT);
            $paymentUrl = $vnpay->createPaymentUrl(
                $order_id,
                $total_price,
                $orderDescription
            );

            // Redirect đến VNPay
            header("Location: " . $paymentUrl);
            exit;
        }

        // Xử lý thanh toán thường (COD hoặc các phương thức khác)
        // Lưu thông tin đơn hàng vào database
        include_once("./Models/Order.php");
        $orderModel = new Order();
        $ngay_tao = date('Y-m-d H:i:s');
        $trang_thai_thanh_toan = 'Chưa thanh toán';
        $phuong_thuc_van_chuyen_id = 1;
        // Lưu đơn hàng với thông tin giao hàng
        $order_id = $orderModel->addOrder($total_price, $ngay_tao, $trang_thai_thanh_toan, $nguoi_dung_id, $phuong_thuc_van_chuyen_id, $phuong_thuc_thanh_toan_id, $ma_giam_gia_id, $ghi_chu, $ho_ten, $email, $so_dien_thoai, $dia_chi);

        // Kiểm tra xem đơn hàng có được lưu thành công không
        if (!$order_id || $order_id === false) {
            $_SESSION['message'] = 'Lỗi khi tạo đơn hàng. Vui lòng thử lại.';
            echo "<script>window.location.href='?ctrl=payment&act=payment';</script>";
            exit;
        }

        // Lưu chi tiết đơn hàng - sử dụng giá đã tính (ưu tiên gia_giam nếu có)
        $detailResult = $orderModel->addOderDetail($order_id, $product_id, $varian_id, $mau_id, $quantity, $price);

        // Kiểm tra xem chi tiết đơn hàng có được lưu thành công không
        if (!$detailResult || $detailResult === false) {
            $_SESSION['message'] = 'Lỗi khi lưu chi tiết đơn hàng. Vui lòng thử lại.';
            echo "<script>window.location.href='?ctrl=payment&act=payment';</script>";
            exit;
        }

        // Trừ số lượng tồn kho
        $productModel->decreaseStock($varian_id, $quantity);

        // Trừ số lượng mã giảm giá nếu có
        if ($ma_giam_gia_id) {
            include_once("./Models/Discount.php");
            $discountModel = new Discount();
            $discountModel->decreaseQuantity($ma_giam_gia_id);
        }

        // Xóa mã giảm giá sau khi đặt hàng thành công
        if (isset($_SESSION['applied_discount'])) {
            unset($_SESSION['applied_discount']);
        }

        // Lưu thông tin đơn hàng vào session để hiển thị trên trang thành công
        $_SESSION['order_info'] = [
            'ma_don_hang' => $order_id,
            'ho_ten' => $ho_ten,
            'email' => $email,
            'so_dien_thoai' => $so_dien_thoai,
            'dia_chi' => $dia_chi,
            'phuong_thuc_thanh_toan' => $paymentMeta['label'],
            'tong_tien' => $total_price
        ];

        $_SESSION['message'] = 'Đặt hàng thành công';
        echo "<script>window.location.href='?ctrl=payment&act=paymentSuccess';</script>";
        exit;
    }

    /**
     * Xử lý thanh toán từ giỏ hàng (nhiều sản phẩm)
     */
    function submitPaymentCart()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            exit;
        }

        if (!isset($_SESSION['user'])) {
            $_SESSION['message'] = 'Vui lòng đăng nhập để thanh toán';
            echo "<script>window.location.href='?ctrl=cart&act=viewCart';</script>";
            exit;
        }

        $nguoi_dung_id = $_SESSION['user']['id'];
        $phuong_thuc_thanh_toan_key = $_POST['phuong_thuc_thanh_toan'] ?? null;
        $ho_ten = $_POST['ho_ten'] ?? null;
        $email = $_POST['email'] ?? null;
        $so_dien_thoai = $_POST['so_dien_thoai'] ?? null;
        $dia_chi = $_POST['dia_chi'] ?? null;
        $ghi_chu = $_POST['ghi_chu'] ?? '';

        // Validate thông tin giao hàng
        if (!$ho_ten || !$email || !$so_dien_thoai || !$dia_chi) {
            $_SESSION['message'] = 'Vui lòng điền đầy đủ thông tin giao hàng (Họ tên, Email, Số điện thoại, Địa chỉ).';
            echo "<script>window.location.href='?ctrl=cart&act=viewCart';</script>";
            exit;
        }

        if (!$phuong_thuc_thanh_toan_key) {
            $_SESSION['message'] = 'Vui lòng chọn phương thức thanh toán.';
            echo "<script>window.location.href='?ctrl=cart&act=viewCart';</script>";
            exit;
        }

        // Lấy danh sách sản phẩm từ form
        $cartItems = [];
        if (isset($_POST['product_id']) && is_array($_POST['product_id'])) {
            // Nhiều sản phẩm
            $product_ids = $_POST['product_id'];
            $varian_ids = $_POST['varian_id'] ?? [];
            $mau_ids = $_POST['mau_id'] ?? [];
            $quantities = $_POST['quantity'] ?? [];

            for ($i = 0; $i < count($product_ids); $i++) {
                if (isset($product_ids[$i]) && isset($varian_ids[$i]) && isset($mau_ids[$i]) && isset($quantities[$i])) {
                    $cartItems[] = [
                        'product_id' => $product_ids[$i],
                        'varian_id' => $varian_ids[$i],
                        'mau_id' => $mau_ids[$i],
                        'quantity' => max(1, intval($quantities[$i]))
                    ];
                }
            }
        } else {
            // Một sản phẩm
            $product_id = $_POST['product_id'] ?? null;
            $varian_id = $_POST['varian_id'] ?? null;
            $mau_id = $_POST['mau_id'] ?? null;
            $quantity = max(1, intval($_POST['quantity'] ?? 1));

            if ($product_id && $varian_id && $mau_id) {
                $cartItems[] = [
                    'product_id' => $product_id,
                    'varian_id' => $varian_id,
                    'mau_id' => $mau_id,
                    'quantity' => $quantity
                ];
            }
        }

        if (empty($cartItems)) {
            $_SESSION['message'] = 'Giỏ hàng trống. Vui lòng thêm sản phẩm vào giỏ hàng.';
            echo "<script>window.location.href='?ctrl=cart&act=viewCart';</script>";
            exit;
        }

        // Lấy ID phương thức thanh toán
        include_once("./Models/Payment.php");
        $paymentModel = new Payment();
        $payments = $paymentModel->getAllPayment();
        $paymentMeta = $this->resolvePaymentMethod($phuong_thuc_thanh_toan_key, $payments);
        $phuong_thuc_thanh_toan_id = $paymentMeta['id'];

        // Tính tổng tiền từ các sản phẩm
        include_once("./Models/Product.php");
        $productModel = new Product();
        $subtotal = 0;
        $validItems = [];

        foreach ($cartItems as $item) {
            $variant = $productModel->getVariantById($item['varian_id']);
            if ($variant && isset($variant['gia'])) {
                // Kiểm tra số lượng tồn kho
                if (!$productModel->checkStockAvailable($item['varian_id'], $item['quantity'])) {
                    $available_stock = $productModel->getVariantStock($item['varian_id']);
                    $_SESSION['message'] = 'Sản phẩm không đủ số lượng. Số lượng tồn kho còn lại: ' . $available_stock;
                    echo "<script>window.location.href='?ctrl=cart&act=viewCart';</script>";
                    exit;
                }

                // Tính giá - ưu tiên giá giảm nếu có
                $item_price = (isset($variant['gia_giam']) && $variant['gia_giam'] > 0) ? $variant['gia_giam'] : $variant['gia'];
                $item_total = $item['quantity'] * $item_price;
                $subtotal += $item_total;
                $validItems[] = [
                    'product_id' => $item['product_id'],
                    'varian_id' => $item['varian_id'],
                    'mau_id' => $item['mau_id'],
                    'quantity' => $item['quantity'],
                    'gia' => $item_price
                ];
            }
        }

        if (empty($validItems)) {
            $_SESSION['message'] = 'Không tìm thấy thông tin sản phẩm. Vui lòng thử lại.';
            echo "<script>window.location.href='?ctrl=cart&act=viewCart';</script>";
            exit;
        }

        $shipping = 30000;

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
                unset($_SESSION['applied_discount']);
            }
        }

        $total_price = $subtotal + $shipping - $discount;

        // Thanh toán QR chuyển khoản cho đơn từ giỏ hàng.
        if ($paymentMeta['key'] === 'qr') {
            include_once("./Models/Order.php");
            $orderModel = new Order();
            $ngay_tao = date('Y-m-d H:i:s');
            $trang_thai_thanh_toan = 'Chờ thanh toán QR';
            $phuong_thuc_van_chuyen_id = 1;

            $order_id = $orderModel->addOrder($total_price, $ngay_tao, $trang_thai_thanh_toan, $nguoi_dung_id, $phuong_thuc_van_chuyen_id, $phuong_thuc_thanh_toan_id, $ma_giam_gia_id, $ghi_chu, $ho_ten, $email, $so_dien_thoai, $dia_chi);

            if (!$order_id || $order_id === false) {
                $_SESSION['message'] = 'Lỗi khi tạo đơn hàng. Vui lòng thử lại.';
                echo "<script>window.location.href='?ctrl=cart&act=viewCart';</script>";
                exit;
            }

            foreach ($validItems as $item) {
                $detailResult = $orderModel->addOderDetail($order_id, $item['product_id'], $item['varian_id'], $item['mau_id'], $item['quantity'], $item['gia']);
                if (!$detailResult || $detailResult === false) {
                    $_SESSION['message'] = 'Lỗi khi lưu chi tiết đơn hàng. Vui lòng thử lại.';
                    echo "<script>window.location.href='?ctrl=cart&act=viewCart';</script>";
                    exit;
                }
                $productModel->decreaseStock($item['varian_id'], $item['quantity']);
            }

            if ($ma_giam_gia_id) {
                include_once("./Models/Discount.php");
                $discountModel = new Discount();
                $discountModel->decreaseQuantity($ma_giam_gia_id);
            }

            if (isset($_SESSION['applied_discount'])) {
                unset($_SESSION['applied_discount']);
            }

            $_SESSION['qr_payment_info'] = [
                'order_id' => $order_id,
                'amount' => $total_price,
                'qr_url' => $this->buildBankQrUrl($total_price, $order_id)
            ];

            echo "<script>window.location.href='?ctrl=payment&act=qrPayment';</script>";
            exit;
        }

        // Giữ hỗ trợ VNPay cũ nếu form cũ vẫn gửi giá trị cũ.
        if (strtolower((string) $phuong_thuc_thanh_toan_key) == 'vnpay' || strpos(strtolower((string) $phuong_thuc_thanh_toan_key), 'vnpay') !== false) {
            // Lưu thông tin đơn hàng vào database
            include_once("./Models/Order.php");
            $orderModel = new Order();
            $ngay_tao = date('Y-m-d H:i:s');
            $trang_thai_thanh_toan = 'Chưa thanh toán';
            $phuong_thuc_van_chuyen_id = 1;

            $order_id = $orderModel->addOrder($total_price, $ngay_tao, $trang_thai_thanh_toan, $nguoi_dung_id, $phuong_thuc_van_chuyen_id, $phuong_thuc_thanh_toan_id, $ma_giam_gia_id, $ghi_chu, $ho_ten, $email, $so_dien_thoai, $dia_chi);

            if (!$order_id || $order_id === false) {
                $_SESSION['message'] = 'Lỗi khi tạo đơn hàng. Vui lòng thử lại.';
                echo "<script>window.location.href='?ctrl=cart&act=viewCart';</script>";
                exit;
            }

            // Lưu chi tiết đơn hàng cho từng sản phẩm
            foreach ($validItems as $item) {
                $detailResult = $orderModel->addOderDetail($order_id, $item['product_id'], $item['varian_id'], $item['mau_id'], $item['quantity'], $item['gia']);
                if (!$detailResult || $detailResult === false) {
                    $_SESSION['message'] = 'Lỗi khi lưu chi tiết đơn hàng. Vui lòng thử lại.';
                    echo "<script>window.location.href='?ctrl=cart&act=viewCart';</script>";
                    exit;
                }
                // Trừ số lượng tồn kho
                $productModel->decreaseStock($item['varian_id'], $item['quantity']);
            }

            // Trừ số lượng mã giảm giá nếu có
            if ($ma_giam_gia_id) {
                include_once("./Models/Discount.php");
                $discountModel = new Discount();
                $discountModel->decreaseQuantity($ma_giam_gia_id);
            }

            // Lưu thông tin đơn hàng vào session để sử dụng sau khi VNPay callback
            $_SESSION['pending_order'] = [
                'order_id' => $order_id,
                'cart_items' => $validItems,
                'ho_ten' => $ho_ten,
                'email' => $email,
                'so_dien_thoai' => $so_dien_thoai,
                'dia_chi' => $dia_chi,
                'ghi_chu' => $ghi_chu,
                'tong_tien' => $total_price,
                'is_cart' => true,
                'ma_giam_gia_id' => $ma_giam_gia_id
            ];

            // Tạo URL thanh toán VNPay
            include_once("./Models/VNPay.php");
            $vnpay = new VNPay();

            $orderDescription = "Thanh toan don hang #" . str_pad($order_id, 8, '0', STR_PAD_LEFT);
            $paymentUrl = $vnpay->createPaymentUrl(
                $order_id,
                $total_price,
                $orderDescription
            );

            // Redirect đến VNPay
            header("Location: " . $paymentUrl);
            exit;
        }

        // Xử lý thanh toán thường (COD hoặc các phương thức khác)
        include_once("./Models/Order.php");
        $orderModel = new Order();
        $ngay_tao = date('Y-m-d H:i:s');
        $trang_thai_thanh_toan = 'Chưa thanh toán';
        $phuong_thuc_van_chuyen_id = 1;

        $order_id = $orderModel->addOrder($total_price, $ngay_tao, $trang_thai_thanh_toan, $nguoi_dung_id, $phuong_thuc_van_chuyen_id, $phuong_thuc_thanh_toan_id, $ma_giam_gia_id, $ghi_chu, $ho_ten, $email, $so_dien_thoai, $dia_chi);

        if (!$order_id || $order_id === false) {
            $_SESSION['message'] = 'Lỗi khi tạo đơn hàng. Vui lòng thử lại.';
            echo "<script>window.location.href='?ctrl=cart&act=viewCart';</script>";
            exit;
        }

        // Lưu chi tiết đơn hàng cho từng sản phẩm và trừ số lượng tồn kho
        foreach ($validItems as $item) {
            $detailResult = $orderModel->addOderDetail($order_id, $item['product_id'], $item['varian_id'], $item['mau_id'], $item['quantity'], $item['gia']);
            if (!$detailResult || $detailResult === false) {
                $_SESSION['message'] = 'Lỗi khi lưu chi tiết đơn hàng. Vui lòng thử lại.';
                echo "<script>window.location.href='?ctrl=cart&act=viewCart';</script>";
                exit;
            }
            // Trừ số lượng tồn kho
            $productModel->decreaseStock($item['varian_id'], $item['quantity']);
        }

        // Trừ số lượng mã giảm giá nếu có
        if ($ma_giam_gia_id) {
            include_once("./Models/Discount.php");
            $discountModel = new Discount();
            $discountModel->decreaseQuantity($ma_giam_gia_id);
        }

        // Xóa mã giảm giá sau khi đặt hàng thành công
        if (isset($_SESSION['applied_discount'])) {
            unset($_SESSION['applied_discount']);
        }

        // Xóa giỏ hàng sau khi đặt hàng thành công
        if (isset($_SESSION['cart'])) {
            unset($_SESSION['cart']);
        }

        // Lưu thông tin đơn hàng vào session để hiển thị trên trang thành công
        $_SESSION['order_info'] = [
            'ma_don_hang' => $order_id,
            'ho_ten' => $ho_ten,
            'email' => $email,
            'so_dien_thoai' => $so_dien_thoai,
            'dia_chi' => $dia_chi,
            'phuong_thuc_thanh_toan' => $paymentMeta['label'],
            'tong_tien' => $total_price
        ];

        $_SESSION['message'] = 'Đặt hàng thành công';
        echo "<script>window.location.href='?ctrl=payment&act=paymentSuccess';</script>";
        exit;
    }

    function paymentSuccess()
    {
        include_once("./Views/user/payment_successful.php");
    }

    function qrPayment()
    {
        if (empty($_SESSION['qr_payment_info'])) {
            $_SESSION['message'] = 'Không tìm thấy thông tin thanh toán QR.';
            echo "<script>window.location.href='?ctrl=cart&act=viewCart';</script>";
            exit;
        }

        include_once("./Views/user/payment_qr.php");
    }

    function checkQrPaymentStatus()
    {
        header('Content-Type: application/json; charset=utf-8');

        if (empty($_SESSION['qr_payment_info']) || empty($_SESSION['user']['id'])) {
            echo json_encode(['paid' => false, 'error' => 'missing_qr_session'], JSON_UNESCAPED_UNICODE);
            exit;
        }

        $qrInfo = $_SESSION['qr_payment_info'];
        $orderId = (int) ($qrInfo['order_id'] ?? 0);
        $userId = (int) ($_SESSION['user']['id'] ?? 0);

        if ($orderId <= 0 || $userId <= 0) {
            echo json_encode(['paid' => false, 'error' => 'invalid_order'], JSON_UNESCAPED_UNICODE);
            exit;
        }

        include_once("./Models/Order.php");
        $orderModel = new Order();
        $order = $orderModel->getOrderByIdAndUser($orderId, $userId);

        if (!$order) {
            echo json_encode(['paid' => false, 'error' => 'order_not_found'], JSON_UNESCAPED_UNICODE);
            exit;
        }

        $status = trim((string) ($order['trang_thai_thanh_toan'] ?? ''));
        $isPaid = in_array(mb_strtolower($status), ['đã thanh toán', 'da thanh toan', 'hoàn thành', 'hoan thanh'], true);

        if ($isPaid) {
            $_SESSION['order_info'] = [
                'ma_don_hang' => $orderId,
                'ho_ten' => $order['ho_ten'] ?? ($_SESSION['user']['ho_ten'] ?? ''),
                'email' => $order['email'] ?? ($_SESSION['user']['email'] ?? ''),
                'so_dien_thoai' => $order['so_dien_thoai'] ?? ($_SESSION['user']['so_dien_thoai'] ?? ''),
                'dia_chi' => $order['dia_chi'] ?? ($_SESSION['user']['dia_chi'] ?? ''),
                'phuong_thuc_thanh_toan' => 'Thanh toán QR chuyển khoản',
                'tong_tien' => (int) ($order['tong_tien'] ?? ($qrInfo['amount'] ?? 0)),
            ];

            unset($_SESSION['qr_payment_info']);
            if (isset($_SESSION['cart'])) {
                unset($_SESSION['cart']);
            }

            echo json_encode([
                'paid' => true,
                'status' => $status,
                'redirect_url' => '?ctrl=payment&act=paymentSuccess'
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }

        echo json_encode([
            'paid' => false,
            'status' => $status !== '' ? $status : 'Chờ thanh toán QR'
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    function confirmQrPayment()
    {
        if (empty($_SESSION['qr_payment_info'])) {
            $_SESSION['message'] = 'Không tìm thấy thông tin thanh toán QR.';
            echo "<script>window.location.href='?ctrl=cart&act=viewCart';</script>";
            exit;
        }

        $qrInfo = $_SESSION['qr_payment_info'];
        include_once("./Models/Order.php");
        $orderModel = new Order();
        $orderModel->updatePaymentStatus($qrInfo['order_id'], 'Đã thanh toán');

        $_SESSION['order_info'] = [
            'ma_don_hang' => $qrInfo['order_id'],
            'tong_tien' => $qrInfo['amount'],
            'phuong_thuc_thanh_toan' => 'Thanh toán QR chuyển khoản'
        ];

        unset($_SESSION['qr_payment_info']);
        if (isset($_SESSION['cart'])) {
            unset($_SESSION['cart']);
        }

        $_SESSION['message'] = 'Đã ghi nhận thanh toán QR thành công.';
        echo "<script>window.location.href='?ctrl=payment&act=paymentSuccess';</script>";
        exit;
    }

    /**
     * Xử lý callback từ VNPay sau khi thanh toán
     */
    function vnpayReturn()
    {
        include_once("./Models/VNPay.php");
        $vnpay = new VNPay();

        // Lấy dữ liệu từ VNPay
        $vnp_Data = $_GET;

        // Log dữ liệu nhận được từ VNPay (để debug)
        error_log("VNPay Return Data: " . json_encode($vnp_Data));

        // Kiểm tra xem có dữ liệu từ VNPay không
        if (empty($vnp_Data) || !isset($vnp_Data['vnp_ResponseCode'])) {
            $_SESSION['message'] = 'Không nhận được dữ liệu từ VNPay. Vui lòng thử lại.';
            echo "<script>window.location.href='?ctrl=page&act=home';</script>";
            exit;
        }

        // Xác thực chữ ký
        if (!$vnpay->verifyPayment($vnp_Data)) {
            $_SESSION['message'] = 'Xác thực thanh toán thất bại. Vui lòng liên hệ hỗ trợ.';
            error_log("VNPay verification failed. Data: " . json_encode($vnp_Data));
            echo "<script>window.location.href='?ctrl=page&act=home';</script>";
            exit;
        }

        // Lấy kết quả thanh toán
        $result = $vnpay->getPaymentResult($vnp_Data);

        // Kiểm tra nếu có đơn hàng đang chờ trong session
        if (!isset($_SESSION['pending_order'])) {
            $_SESSION['message'] = 'Không tìm thấy thông tin đơn hàng.';
            echo "<script>window.location.href='?ctrl=page&act=home';</script>";
            exit;
        }

        $pendingOrder = $_SESSION['pending_order'];

        if ($result['status'] == 'success') {
            // Thanh toán thành công
            // Cập nhật trạng thái đơn hàng trong database
            include_once("./Models/Order.php");
            $orderModel = new Order();
            $orderModel->updatePaymentStatus($pendingOrder['order_id'], 'Đã thanh toán');

            // Lưu ý: Số lượng tồn kho đã được trừ khi tạo đơn hàng, không cần trừ lại ở đây

            // Lưu thông tin giao hàng vào database (nếu chưa có)
            $orderModel->updateShippingInfo(
                $pendingOrder['order_id'],
                $pendingOrder['ho_ten'],
                $pendingOrder['email'],
                $pendingOrder['so_dien_thoai'],
                $pendingOrder['dia_chi']
            );

            // Xóa giỏ hàng nếu là thanh toán từ giỏ hàng
            if (isset($pendingOrder['is_cart']) && $pendingOrder['is_cart'] === true) {
                if (isset($_SESSION['cart'])) {
                    unset($_SESSION['cart']);
                }
            }

            // Lưu thông tin đơn hàng vào session để hiển thị trên trang thành công
            $_SESSION['order_info'] = [
                'ma_don_hang' => str_pad($pendingOrder['order_id'], 8, '0', STR_PAD_LEFT),
                'ho_ten' => $pendingOrder['ho_ten'],
                'email' => $pendingOrder['email'],
                'so_dien_thoai' => $pendingOrder['so_dien_thoai'],
                'dia_chi' => $pendingOrder['dia_chi'],
                'phuong_thuc_thanh_toan' => 'VNPay',
                'tong_tien' => $pendingOrder['tong_tien'],
                'transaction_id' => $result['transaction_id'],
                'bank_code' => $result['bank_code']
            ];

            // Xóa đơn hàng đang chờ
            unset($_SESSION['pending_order']);

            $_SESSION['message'] = 'Thanh toán thành công!';
            echo "<script>window.location.href='?ctrl=payment&act=paymentSuccess';</script>";
            exit;
        } else {
            // Thanh toán thất bại
            // Cập nhật trạng thái đơn hàng thành thất bại
            include_once("./Models/Order.php");
            include_once("./Models/Product.php");
            $orderModel = new Order();
            $productModel = new Product();
            $orderModel->updatePaymentStatus($pendingOrder['order_id'], 'Thanh toán thất bại');

            // Cộng lại số lượng tồn kho vì thanh toán thất bại
            if (isset($pendingOrder['is_cart']) && $pendingOrder['is_cart'] === true) {
                // Đơn hàng từ giỏ hàng
                if (isset($pendingOrder['cart_items']) && is_array($pendingOrder['cart_items'])) {
                    foreach ($pendingOrder['cart_items'] as $item) {
                        $productModel->increaseStock($item['varian_id'], $item['quantity']);
                    }
                }
            } else {
                // Đơn hàng đơn lẻ
                if (isset($pendingOrder['varian_id']) && isset($pendingOrder['quantity'])) {
                    $productModel->increaseStock($pendingOrder['varian_id'], $pendingOrder['quantity']);
                }
            }

            // Cộng lại số lượng mã giảm giá vì thanh toán thất bại
            if (isset($pendingOrder['ma_giam_gia_id']) && $pendingOrder['ma_giam_gia_id']) {
                include_once("./Models/Discount.php");
                $discountModel = new Discount();
                $discountModel->increaseQuantity($pendingOrder['ma_giam_gia_id']);
            }

            // Xác định URL redirect dựa trên loại đơn hàng
            $redirectUrl = isset($pendingOrder['is_cart']) && $pendingOrder['is_cart'] === true
                ? '?ctrl=cart&act=viewCart'
                : '?ctrl=payment&act=payment';

            $_SESSION['message'] = 'Thanh toán thất bại: ' . $result['message'];
            echo "<script>window.location.href='$redirectUrl';</script>";
            exit;
        }
    }
}
