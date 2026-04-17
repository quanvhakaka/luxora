<?php
class OrderController
{
    // 📦 Lịch sử đơn hàng
    function orderhistory()
    {
        if (!isset($_SESSION['user'])) {
            $_SESSION['error'] = 'Vui lòng đăng nhập để xem đơn hàng';
            echo "<script>window.location.href='?ctrl=user&act=login';</script>";
            exit;
        }

        include_once("./Models/Order.php");
        $orderModel = new Order();
        include_once("./Models/Review.php");
        $reviewModel = new Review();

        $user_id = $_SESSION['user']['id'];
        $orders = $orderModel->getOrderById($user_id);

        if (!empty($orders)) {
            foreach ($orders as &$item) {
                $item['is_rated'] = $reviewModel->checkUserRated($user_id, $item['san_pham_id']);
            }
        }

        include_once("./Views/user/orderhistory.php");
    }

    // ⭐ Đánh giá sản phẩm (đồng hồ / trang sức)
    function addreview()
    {
        if (!isset($_SESSION['user'])) {
            $_SESSION['error'] = 'Vui lòng đăng nhập để đánh giá';
            echo "<script>window.location.href='?ctrl=user&act=login';</script>";
            exit;
        }

        $san_pham_id = $_POST['san_pham_id'] ?? 0;
        $nguoi_dung_id = $_SESSION['user']['id'];
        $diem_danh_gia = $_POST['diem_danh_gia'] ?? 5;
        $noi_dung_danh_gia = trim($_POST['noi_dung_danh_gia'] ?? '');
        $ngay_tao = date('Y-m-d H:i:s');

        if ($san_pham_id <= 0 || empty($noi_dung_danh_gia)) {
            $_SESSION['error'] = 'Thiếu thông tin đánh giá';
            echo "<script>window.location.href='?ctrl=order&act=orderhistory';</script>";
            exit;
        }

        include_once("./Models/Review.php");
        $reviewModel = new Review();

        $reviewModel->addreview(
            $san_pham_id,
            $nguoi_dung_id,
            $diem_danh_gia,
            $noi_dung_danh_gia,
            $ngay_tao
        );

        $_SESSION['message'] = 'Đánh giá đồng hồ / trang sức thành công';
        echo "<script>window.location.href='?ctrl=order&act=orderhistory';</script>";
        exit;
    }

    function deleteorder()
    {
        if (!isset($_SESSION['user'])) {
            $_SESSION['error'] = 'Vui lòng đăng nhập';
            echo "<script>window.location.href='?ctrl=user&act=login';</script>";
            exit;
        }

        $order_id = $_GET['id'] ?? 0;
        $user_id = $_SESSION['user']['id'];

        if ($order_id <= 0) {
            $_SESSION['error'] = 'Không tìm thấy đơn hàng';
            echo "<script>window.location.href='?ctrl=order&act=orderhistory';</script>";
            exit;
        }

        include_once("./Models/Order.php");
        $orderModel = new Order();

        $result = $orderModel->deleteorder($order_id, $user_id);

        if ($result) {
            $_SESSION['message'] = 'Hủy đơn hàng thành công';
        } else {
            $_SESSION['error'] = 'Không thể hủy (đã thanh toán hoặc không phải của bạn)';
        }

        echo "<script>window.location.href='?ctrl=order&act=orderhistory';</script>";
        exit;
    }
}