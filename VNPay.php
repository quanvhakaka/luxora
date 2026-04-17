<?php
class VNPay
{
    private $vnp_TmnCode = "1ANFD2P1"; 
    private $vnp_HashSecret = "YWR036D1EQAL0VBXKHHE4OZ7E5GB4UEP"; 
    private $vnp_Url = "https://sandbox.vnpayment.vn/paymentv2/vpcpay.html"; 
    private $vnp_ReturnUrl = ""; 

    function __construct()
    {
        // URL return - tự động lấy từ domain hiện tại
        $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http";
        $host = $_SERVER['HTTP_HOST'];
        $path = dirname($_SERVER['SCRIPT_NAME']);
        // Loại bỏ các ký tự không cần thiết trong path
        $path = rtrim($path, '/');
        if (empty($path) || $path === '/') {
            $path = '/quan_ao';
        }
        $this->vnp_ReturnUrl = $protocol . "://" . $host . $path . "/?ctrl=payment&act=vnpayReturn";
    }

    function createPaymentUrl($orderId, $amount, $orderDescription, $orderType = "other")
    {
        $vnp_TxnRef = $orderId; // Mã đơn hàng
        $vnp_Amount = $amount * 100; // Số tiền (VNPay yêu cầu nhân 100)
        $vnp_OrderInfo = $orderDescription; // Mô tả đơn hàng
        $vnp_OrderType = $orderType; // Loại đơn hàng
        $vnp_Locale = "vn"; // Ngôn ngữ
        $vnp_IpAddr = $_SERVER['REMOTE_ADDR']; // IP khách hàng

        $inputData = array(
            "vnp_Version" => "2.1.0",
            "vnp_TmnCode" => $this->vnp_TmnCode,
            "vnp_Amount" => $vnp_Amount,
            "vnp_Command" => "pay",
            "vnp_CreateDate" => date('YmdHis'),
            "vnp_CurrCode" => "VND",
            "vnp_IpAddr" => $vnp_IpAddr,
            "vnp_Locale" => $vnp_Locale,
            "vnp_OrderInfo" => $vnp_OrderInfo,
            "vnp_OrderType" => $vnp_OrderType,
            "vnp_ReturnUrl" => $this->vnp_ReturnUrl,
            "vnp_TxnRef" => $vnp_TxnRef,
        );

        // Sắp xếp lại các tham số theo thứ tự alphabet
        ksort($inputData);
        $query = "";
        $i = 0;
        $hashdata = "";
        foreach ($inputData as $key => $value) {
            if ($i == 1) {
                $hashdata .= '&' . urlencode($key) . "=" . urlencode($value);
            } else {
                $hashdata .= urlencode($key) . "=" . urlencode($value);
                $i = 1;
            }
            $query .= urlencode($key) . "=" . urlencode($value) . '&';
        }

        $vnp_Url = $this->vnp_Url . "?" . rtrim($query, '&');
        if (isset($this->vnp_HashSecret)) {
            $vnpSecureHash = hash_hmac('sha512', $hashdata, $this->vnp_HashSecret);
            $vnp_Url .= '&vnp_SecureHash=' . $vnpSecureHash;
        }
        return $vnp_Url;
    }

    function verifyPayment($inputData)
    {
        // Kiểm tra xem có SecureHash không
        if (!isset($inputData['vnp_SecureHash']) || empty($inputData['vnp_SecureHash'])) {
            error_log("VNPay verifyPayment: Missing vnp_SecureHash. Input data: " . json_encode($inputData));
            return false;
        }
        
        // Kiểm tra TMN Code
        if (!isset($inputData['vnp_TmnCode']) || $inputData['vnp_TmnCode'] !== $this->vnp_TmnCode) {
            error_log("VNPay verifyPayment: TMN Code mismatch. Expected: {$this->vnp_TmnCode}, Received: " . ($inputData['vnp_TmnCode'] ?? 'null'));
            return false;
        }
        
        $vnp_SecureHash = $inputData['vnp_SecureHash'];
        
        // Lọc chỉ lấy các tham số bắt đầu bằng "vnp_" và loại bỏ vnp_SecureHash
        $dataForHash = [];
        foreach ($inputData as $key => $value) {
            if (strpos($key, 'vnp_') === 0 && $key !== 'vnp_SecureHash') {
                $dataForHash[$key] = $value;
            }
        }
        
        // Sắp xếp theo alphabet
        ksort($dataForHash);
        
        // Tạo chuỗi hash
        $i = 0;
        $hashData = "";
        foreach ($dataForHash as $key => $value) {
            if ($i == 1) {
                $hashData = $hashData . '&' . urlencode($key) . "=" . urlencode($value);
            } else {
                $hashData = $hashData . urlencode($key) . "=" . urlencode($value);
                $i = 1;
            }
        }

        $secureHash = hash_hmac('sha512', $hashData, $this->vnp_HashSecret);
        
        // So sánh hash (dùng uppercase để so sánh)
        if (strtoupper($secureHash) === strtoupper($vnp_SecureHash)) {
            return true;
        }
        
        error_log("VNPay verifyPayment: Hash mismatch. Expected: " . strtoupper($secureHash) . ", Received: " . strtoupper($vnp_SecureHash) . ". HashData: $hashData");
        return false;
    }

    /**
     * Lấy thông tin kết quả thanh toán
     */
    function getPaymentResult($inputData)
    {
        $result = [
            'order_id' => $inputData['vnp_TxnRef'] ?? '',
            'transaction_id' => $inputData['vnp_TransactionNo'] ?? '',
            'amount' => ($inputData['vnp_Amount'] ?? 0) / 100, // Chia 100 để lấy số tiền thực
            'response_code' => $inputData['vnp_ResponseCode'] ?? '',
            'transaction_status' => $inputData['vnp_TransactionStatus'] ?? '',
            'order_info' => $inputData['vnp_OrderInfo'] ?? '',
            'bank_code' => $inputData['vnp_BankCode'] ?? '',
            'pay_date' => $inputData['vnp_PayDate'] ?? '',
        ];

        // Kiểm tra trạng thái thanh toán
        if ($result['response_code'] == '00' && $result['transaction_status'] == '00') {
            $result['status'] = 'success';
            $result['message'] = 'Thanh toán thành công';
        } else {
            $result['status'] = 'failed';
            $result['message'] = $this->getResponseMessage($result['response_code']);
        }

        return $result;
    }

    /**
     * Lấy thông báo lỗi từ mã response
     */
    private function getResponseMessage($responseCode)
    {
        $messages = [
            '00' => 'Giao dịch thành công',
            '07' => 'Trừ tiền thành công. Giao dịch bị nghi ngờ (liên quan tới lừa đảo, giao dịch bất thường).',
            '09' => 'Thẻ/Tài khoản chưa đăng ký dịch vụ InternetBanking',
            '10' => 'Xác thực thông tin thẻ/tài khoản không đúng. Quá số lần cho phép.',
            '11' => 'Đã hết hạn chờ thanh toán. Xin vui lòng thực hiện lại giao dịch.',
            '12' => 'Thẻ/Tài khoản bị khóa.',
            '13' => 'Nhập sai mật khẩu xác thực giao dịch (OTP). Quá số lần cho phép.',
            '51' => 'Tài khoản không đủ số dư để thực hiện giao dịch.',
            '65' => 'Tài khoản đã vượt quá hạn mức giao dịch trong ngày.',
            '75' => 'Ngân hàng thanh toán đang bảo trì.',
            '79' => 'Nhập sai mật khẩu đăng nhập Internet Banking. Quá số lần cho phép.',
            '99' => 'Lỗi không xác định',
        ];

        return $messages[$responseCode] ?? 'Lỗi không xác định';
    }

    /**
     * Setter cho TMN Code
     */
    function setTmnCode($tmnCode)
    {
        $this->vnp_TmnCode = $tmnCode;
    }

    /**
     * Setter cho Hash Secret
     */
    function setHashSecret($hashSecret)
    {
        $this->vnp_HashSecret = $hashSecret;
    }

    /**
     * Setter cho Return URL
     */
    function setReturnUrl($returnUrl)
    {
        $this->vnp_ReturnUrl = $returnUrl;
    }

    /**
     * Setter cho URL thanh toán (sandbox hoặc production)
     */
    function setPaymentUrl($url)
    {
        $this->vnp_Url = $url;
    }
}

