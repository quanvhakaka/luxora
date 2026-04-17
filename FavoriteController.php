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

        $san_pham_id = $_POST['product_id'] ?? 0;
        $nguoi_dung_id = $_SESSION['user']['id'];
        $ngay_tao = date('Y-m-d H:i:s');

        if ($san_pham_id <= 0) {
            $_SESSION['message'] = 'Sản phẩm không hợp lệ';
            header("Location: ?ctrl=page&act=home");
            exit;
        }

        include_once("./Models/Favorite.php");
        $favoriteModel = new Favorite();

        // kiểm tra đã tồn tại chưa
        if ($favoriteModel->checkFavorite($san_pham_id, $nguoi_dung_id)) {
            $_SESSION['message'] = 'Sản phẩm đã có trong yêu thích ❤️';
        } else {
            $favoriteModel->addfavorite($san_pham_id, $nguoi_dung_id, $ngay_tao);
            $_SESSION['message'] = 'Đã thêm vào yêu thích ❤️';
        }

        header("Location: ?ctrl=product&act=detail&id=" . $san_pham_id);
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

        header("Location: ?ctrl=favorite&act=showfavorite");
        exit;
    }
}