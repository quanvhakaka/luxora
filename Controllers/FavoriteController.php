<?php
class FavoriteController
{    function showfavorite()
    {
        if (!isset($_SESSION['user'])) {
            $_SESSION['message'] = 'Vui lòng đăng nhập để xem sản phẩm yêu thích';
            header("Location: ?ctrl=user&act=login");
            exit;
        }

        include_once("./Models/Favorite.php");
        $favoriteModel = new Favorite();

        $nguoi_dung_id = $_SESSION['user']['id'];
        $favoriteList = $favoriteModel->getfavorite($nguoi_dung_id);

        include_once("./Views/user/favorite.php");
    }

    function addfavorite()
    {
        if (!isset($_SESSION['user'])) {
            $_SESSION['message'] = 'Đăng nhập để thêm vào yêu thích';
            header("Location: ?ctrl=user&act=login");
            exit;
        }

        $san_pham_id = $_POST['product_id'] ?? $_GET['product_id'] ?? 0;
        $nguoi_dung_id = $_SESSION['user']['id'];
        $ngay_tao = date('Y-m-d H:i:s');

        if ($san_pham_id <= 0) {
            $_SESSION['message'] = 'Sản phẩm không hợp lệ';
            header("Location: ?ctrl=page&act=home");
            exit;
        }

        include_once("./Models/Favorite.php");
        $favoriteModel = new Favorite();

        $existing = $favoriteModel->checkFavorite($san_pham_id, $nguoi_dung_id);
        
        if ($existing) {
            // Nếu đã có thì xóa (Toggle off)
            $favoriteModel->removefavorite($existing['id'], $nguoi_dung_id);
            $_SESSION['message'] = 'Đã xóa khỏi yêu thích';
        } else {
            // Nếu chưa có thì thêm (Toggle on)
            $favoriteModel->addfavorite($san_pham_id, $nguoi_dung_id, $ngay_tao);
            $_SESSION['message'] = 'Đã thêm vào yêu thích ❤️';
        }

        $backUrl = $_SERVER['HTTP_REFERER'] ?? "?ctrl=product&act=detail&id=" . $san_pham_id;
        header("Location: " . $backUrl);
        exit;
    }

    function removefavorite()
    {
        if (!isset($_SESSION['user'])) {
            $_SESSION['message'] = 'Vui lòng đăng nhập';
            header("Location: ?ctrl=user&act=login");
            exit;
        }

        $favorite_id = $_GET['id'] ?? 0;
        $nguoi_dung_id = $_SESSION['user']['id'];

        if ($favorite_id > 0) {
            include_once("./Models/Favorite.php");
            $favoriteModel = new Favorite();
            $favoriteModel->removefavorite($favorite_id, $nguoi_dung_id);

            $_SESSION['message'] = 'Đã xóa khỏi yêu thích';
        }

        $backUrl = $_SERVER['HTTP_REFERER'] ?? "?ctrl=favorite&act=showfavorite";
        header("Location: " . $backUrl);
        exit;
    }
}