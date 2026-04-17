<?php
session_start();

ob_start();

header('Content-Type: text/html; charset=UTF-8');

$currentCtrl = $_GET['ctrl'] ?? 'page';
$currentAct = $_GET['act'] ?? 'home';
$isHomePage = $currentCtrl === 'page' && $currentAct === 'home';
?>
<link rel="stylesheet" href="./public/css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<header class="luxora-header">
    <div class="luxora-topbar">
        <div class="luxora-topbar-inner luxora-topbar-rotator" data-topbar-rotator>
            <div class="topbar-rotator-item is-active">
                <i class="fa-solid fa-shield-heart"></i>
                <span>Bảo hành 5 năm chính hãng tại LUXORA</span>
            </div>
            <div class="topbar-rotator-item">
                <i class="fa-solid fa-truck-fast"></i>
                <span>Giao nhanh toàn quốc, đóng gói chỉn chu và an toàn</span>
            </div>
            <div class="topbar-rotator-item">
                <i class="fa-solid fa-tag"></i>
                <span>Ưu đãi mới mỗi tuần cho đồng hồ và trang sức nổi bật</span>
            </div>
            <div class="topbar-rotator-item">
                <i class="fa-solid fa-gift"></i>
                <span>Quà tặng chọn lọc cho những đơn hàng đủ điều kiện</span>
            </div>
        </div>
    </div>

    <div class="luxora-mainbar">
        <div class="luxora-mainbar-inner">
            <button class="menu-toggle" type="button" aria-label="Mở menu">
                <i class="fa-solid fa-bars"></i>
            </button>

            <a href="?ctrl=page&act=home" class="luxora-logo" aria-label="LUXORA">
                <img class="luxora-logo-image" src="./public/img/LogoL.jpg" alt="LUXORA logo">
            </a>

            <div class="luxora-actions">
                <div class="luxora-search">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <form action="?ctrl=product&act=search" method="get">
                        <input type="hidden" name="ctrl" value="product">
                        <input type="hidden" name="act" value="search">
                        <input type="text" name="keyword" placeholder="Tìm đồng hồ, trang sức...">
                    </form>
                </div>

                <button class="luxora-icon-btn" onclick="window.location.href='?ctrl=favorite&act=showfavorite'">
                    <i class="fa-regular fa-heart"></i>
                </button>

                <div class="user-menu-wrapper">
                    <button class="luxora-icon-btn" type="button">
                        <i class="fa-regular fa-user user-icon"></i>
                    </button>

                    <?php if (isset($_SESSION['user'])): ?>
                        <div class="user-dropdown">
                            <div class="user-info">
                                <strong><?= $_SESSION['user']['ho_ten'] ?? 'Người dùng' ?></strong>
                                <p><?= $_SESSION['user']['email'] ?? '' ?></p>
                            </div>
                            <a href="?ctrl=user&act=profile">Hồ sơ</a>
                            <a href="?ctrl=order&act=orderHistory">Đơn hàng</a>
                            <a href="?ctrl=user&act=logout" class="logout">Đăng xuất</a>
                        </div>
                    <?php else: ?>
                        <div class="user-dropdown">
                            <a href="?ctrl=user&act=login">Đăng nhập</a>
                            <a href="?ctrl=user&act=register">Đăng ký</a>
                        </div>
                    <?php endif; ?>
                </div>

                <button onclick="window.location.href='?ctrl=cart&act=viewCart'" class="luxora-icon-btn cart-icon">
                    <i class="fa-solid fa-cart-shopping"></i>
                    <span class="cart-badge">
                        <?= isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0 ?>
                    </span>
                </button>
            </div>
        </div>
    </div>

    <nav class="luxora-nav">
        <div class="luxora-nav-inner luxora-nav-hover">
            <div class="nav-has-panel">
                <a href="?ctrl=product&act=list&type=watch">Thương hiệu</a>
                <?php include_once("./Views/user/partials/brandMegaPanel.php"); ?>
            </div>

            <div class="nav-has-panel">
                <a href="?ctrl=product&act=list&type=men">Nam</a>
                <div class="nav-panel">
                    <div class="nav-panel-grid nav-panel-grid-5">
                        <div class="nav-panel-col">
                            <h4>Khoảng giá</h4>
                            <a href="?ctrl=product&act=list&type=men&price=under_2000000">Dưới 2tr</a>
                            <a href="?ctrl=product&act=list&type=men&price=2000000_3000000">2tr - 3tr</a>
                            <a href="?ctrl=product&act=list&type=men&price=3000000_4000000">3tr - 4tr</a>
                            <a href="?ctrl=product&act=list&type=men&price=4000000_5000000">4tr - 5tr</a>
                            <a href="?ctrl=product&act=list&type=men&price=over_5000000">Trên 5tr</a>
                        </div>
                        <div class="nav-panel-col">
                            <h4>Chất liệu dây</h4>
                            <a href="?ctrl=product&act=list&type=men&strap=kim_loai">Dây kim loại nam</a>
                            <a href="?ctrl=product&act=list&type=men&strap=day_da">Dây da nam</a>
                            <a href="?ctrl=product&act=list&type=men&strap=cao_su">Dây cao su nam</a>
                            <a href="?ctrl=product&act=list&type=men&strap=titanium">Dây Titanium nam</a>
                            <a href="?ctrl=product&act=list&type=men&strap=vai">Dây vải nam</a>
                        </div>
                        <div class="nav-panel-col">
                            <h4>Thương hiệu</h4>
                            <a href="?ctrl=product&act=list&type=men&brand=KOI">KOI nam</a>
                            <a href="?ctrl=product&act=list&type=men&brand=Casio">Casio nam</a>
                            <a href="?ctrl=product&act=list&type=men&brand=Seiko">Seiko nam</a>
                            <a href="?ctrl=product&act=list&type=men&brand=Citizen">Citizen nam</a>
                            <a href="?ctrl=product&act=list&type=men&brand=Orient">Orient nam</a>
                        </div>
                        <div class="nav-panel-col">
                            <h4>Swiss Made (Thụy Sỹ)</h4>
                            <a href="?ctrl=product&act=list&type=men&brand=Longines">Longines nam</a>
                            <a href="?ctrl=product&act=list&type=men&brand=Titoni">Titoni nam</a>
                            <a href="?ctrl=product&act=list&type=men&brand=Doxa">Doxa nam</a>
                            <a href="?ctrl=product&act=list&type=men&brand=Mathey-Tissot">Mathey-Tissot nam</a>
                            <a href="?ctrl=product&act=list&type=men&brand=Certina">Certina nam</a>
                        </div>
                        <div class="nav-panel-col">
                            <h4>Các dòng đặc biệt</h4>
                            <a href="?ctrl=product&act=list&type=men&keyword=Nhat%20Ban">Đồng hồ Nhật Bản nam</a>
                            <a href="?ctrl=product&act=list&type=men&keyword=sieu%20mong">Đồng hồ siêu mỏng nam</a>
                            <a href="?ctrl=product&act=list&type=men&keyword=kim%20cuong">Đồng hồ kim cương nam</a>
                            <a href="?ctrl=product&act=list&type=men&keyword=co">Đồng hồ cơ nam</a>
                            <a href="?ctrl=product&act=list&type=men&keyword=vang%2018k">Đồng hồ vàng 18K nam</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="nav-has-panel">
                <a href="?ctrl=product&act=list&type=women">Nữ</a>
                <div class="nav-panel">
                    <div class="nav-panel-grid nav-panel-grid-5">
                        <div class="nav-panel-col">
                            <h4>Khoảng giá</h4>
                            <a href="?ctrl=product&act=list&type=women&price=under_2000000">Dưới 2tr</a>
                            <a href="?ctrl=product&act=list&type=women&price=2000000_3000000">2tr - 3tr</a>
                            <a href="?ctrl=product&act=list&type=women&price=3000000_4000000">3tr - 4tr</a>
                            <a href="?ctrl=product&act=list&type=women&price=4000000_5000000">4tr - 5tr</a>
                            <a href="?ctrl=product&act=list&type=women&price=over_5000000">Trên 5tr</a>
                        </div>
                        <div class="nav-panel-col">
                            <h4>Chất liệu dây</h4>
                            <a href="?ctrl=product&act=list&type=women&strap=kim_loai">Dây kim loại nữ</a>
                            <a href="?ctrl=product&act=list&type=women&strap=day_da">Dây da nữ</a>
                            <a href="?ctrl=product&act=list&type=women&strap=luoi">Dây lưới nữ</a>
                            <a href="?ctrl=product&act=list&type=women&strap=lac_tay">Dây dạng lắc tay nữ</a>
                            <a href="?ctrl=product&act=list&type=women&strap=vai">Dây vải nữ</a>
                        </div>
                        <div class="nav-panel-col">
                            <h4>Thương hiệu</h4>
                            <a href="?ctrl=product&act=list&type=women&brand=Saga">Saga nữ</a>
                            <a href="?ctrl=product&act=list&type=women&brand=KOI">KOI nữ</a>
                            <a href="?ctrl=product&act=list&type=women&brand=Casio">Casio nữ</a>
                            <a href="?ctrl=product&act=list&type=women&brand=Citizen">Citizen nữ</a>
                            <a href="?ctrl=product&act=list&type=women&brand=Daniel%20Wellington">Daniel Wellington nữ</a>
                        </div>
                        <div class="nav-panel-col">
                            <h4>Swiss Made (Thụy Sỹ)</h4>
                            <a href="?ctrl=product&act=list&type=women&brand=Longines">Longines nữ</a>
                            <a href="?ctrl=product&act=list&type=women&brand=Titoni">Titoni nữ</a>
                            <a href="?ctrl=product&act=list&type=women&brand=Doxa">Doxa nữ</a>
                            <a href="?ctrl=product&act=list&type=women&brand=Mathey-Tissot">Mathey-Tissot nữ</a>
                            <a href="?ctrl=product&act=list&type=women&brand=Certina">Certina nữ</a>
                        </div>
                        <div class="nav-panel-col">
                            <h4>Các dòng đặc biệt</h4>
                            <a href="?ctrl=product&act=list&type=women&keyword=Nhat%20Ban">Đồng hồ Nhật Bản nữ</a>
                            <a href="?ctrl=product&act=list&type=women&keyword=kim%20cuong">Đồng hồ kim cương nữ</a>
                            <a href="?ctrl=product&act=list&type=women&keyword=co">Đồng hồ cơ nữ</a>
                            <a href="?ctrl=product&act=list&type=women&keyword=dinh%20da">Đồng hồ đính đá nữ</a>
                            <a href="?ctrl=product&act=list&type=women&keyword=sieu%20mong">Đồng hồ siêu mỏng nữ</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="nav-has-panel">
                <a href="?ctrl=product&act=list&type=couple">Cặp đôi</a>
                <div class="nav-panel">
                    <div class="nav-panel-grid nav-panel-grid-4">
                        <div class="nav-panel-col">
                            <h4>Khoảng giá</h4>
                            <a href="?ctrl=product&act=list&type=couple&price=under_2000000">Dưới 2tr</a>
                            <a href="?ctrl=product&act=list&type=couple&price=2000000_3000000">2tr - 3tr</a>
                            <a href="?ctrl=product&act=list&type=couple&price=3000000_4000000">3tr - 4tr</a>
                            <a href="?ctrl=product&act=list&type=couple&price=4000000_5000000">4tr - 5tr</a>
                            <a href="?ctrl=product&act=list&type=couple&price=over_5000000">Trên 5tr</a>
                        </div>
                        <div class="nav-panel-col">
                            <h4>Chất liệu dây</h4>
                            <a href="?ctrl=product&act=list&type=couple&strap=kim_loai">Dây kim loại đôi</a>
                            <a href="?ctrl=product&act=list&type=couple&strap=day_da">Dây da đôi</a>
                            <a href="?ctrl=product&act=list&type=couple&strap=do_mi">Dây đô mi đôi</a>
                        </div>
                        <div class="nav-panel-col">
                            <h4>Thương hiệu</h4>
                            <a href="?ctrl=product&act=list&type=couple&brand=KOI">KOI đôi</a>
                            <a href="?ctrl=product&act=list&type=couple&brand=Titoni">Titoni đôi</a>
                            <a href="?ctrl=product&act=list&type=couple&brand=Doxa">Doxa đôi</a>
                            <a href="?ctrl=product&act=list&type=couple&brand=Casio">Casio đôi</a>
                            <a href="?ctrl=product&act=list&type=couple&brand=Citizen">Citizen đôi</a>
                        </div>
                        <div class="nav-panel-col">
                            <h4>Các dòng đặc biệt</h4>
                            <a href="?ctrl=product&act=list&type=couple&keyword=Thuy%20Sy">Đồng hồ Thụy Sỹ đôi</a>
                            <a href="?ctrl=product&act=list&type=couple&keyword=Nhat%20Ban">Đồng hồ Nhật Bản đôi</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="nav-has-panel">
                <a href="?ctrl=product&act=list&type=jewelry">Trang sức</a>
                <div class="nav-panel">
                    <div class="nav-panel-grid nav-panel-grid-4">
                        <div class="nav-panel-col">
                            <h4>Trang sức</h4>
                            <a href="?ctrl=product&act=list&type=jewelry&keyword=Nhan">Nhẫn</a>
                            <a href="?ctrl=product&act=list&type=jewelry&keyword=Day%20chuyen">Dây chuyền</a>
                            <a href="?ctrl=product&act=list&type=jewelry&keyword=Vong%20tay">Vòng tay - Lắc tay</a>
                            <a href="?ctrl=product&act=list&type=jewelry&keyword=Hoa%20tai">Hoa tai</a>
                            <a href="?ctrl=product&act=list&type=jewelry&keyword=Mat%20day%20chuyen">Mặt dây chuyền</a>
                        </div>
                        <div class="nav-panel-col">
                            <h4>Trang sức bạc</h4>
                            <a href="?ctrl=product&act=list&type=jewelry&keyword=Nhan%20bac">Nhẫn bạc</a>
                            <a href="?ctrl=product&act=list&type=jewelry&keyword=Day%20chuyen%20bac">Dây chuyền bạc</a>
                            <a href="?ctrl=product&act=list&type=jewelry&keyword=Vong%20tay%20bac">Vòng tay - Lắc tay bạc</a>
                            <a href="?ctrl=product&act=list&type=jewelry&keyword=Hoa%20tai%20bac">Hoa tai bạc</a>
                        </div>
                        <div class="nav-panel-col">
                            <h4>Thương hiệu</h4>
                            <a href="?ctrl=product&act=list&type=jewelry&brand=Saga">Saga</a>
                            <a href="?ctrl=product&act=list&type=jewelry&brand=Sokolov">Sokolov</a>
                            <a href="?ctrl=product&act=list&type=jewelry&brand=Daniel%20Wellington">Daniel Wellington</a>
                            <a href="?ctrl=product&act=list&type=jewelry&brand=PNJ">PNJ</a>
                            <a href="?ctrl=product&act=list&type=jewelry&brand=DOJI">DOJI</a>
                        </div>
                        <div class="nav-panel-col nav-panel-feature">
                            <span class="nav-panel-kicker">Bộ sưu tập nổi bật</span>
                            <h4>Trang sức thanh lịch cho quà tặng và dịp đặc biệt</h4>
                            <p>Khám phá các mẫu nhẫn, dây chuyền và lắc tay có thiết kế sáng, sang và dễ phối cùng đồng hồ.</p>
                            <a href="?ctrl=product&act=list&type=jewelry" class="nav-panel-btn">Xem trang sức</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="nav-has-panel">
                <a href="?ctrl=product&act=list&type=accessory">Phụ kiện</a>
                <div class="nav-panel">
                    <div class="nav-panel-grid nav-panel-grid-4">
                        <div class="nav-panel-col">
                            <h4>Phụ kiện đồng hồ</h4>
                            <a href="?ctrl=product&act=list&type=accessory&keyword=Hop%20dong%20ho">Hộp đồng hồ</a>
                            <a href="?ctrl=product&act=list&type=accessory&keyword=Day%20dong%20ho">Dây đồng hồ</a>
                            <a href="?ctrl=product&act=list&type=accessory&keyword=Hop%20xoay">Hộp xoay đồng hồ</a>
                            <a href="?ctrl=product&act=list&type=accessory&keyword=Khoa%20day">Khóa dây thay thế</a>
                            <a href="?ctrl=product&act=list&type=accessory&keyword=Kinh%20cuong%20luc">Kính cường lực đồng hồ</a>
                        </div>
                        <div class="nav-panel-col">
                            <h4>Thương hiệu</h4>
                            <a href="?ctrl=product&act=list&type=accessory&brand=Hirsch">Hirsch</a>
                            <a href="?ctrl=product&act=list&type=accessory&brand=Masamu">Masamu</a>
                            <a href="?ctrl=product&act=list&type=accessory&brand=Daniel%20Wellington">Daniel Wellington</a>
                            <a href="?ctrl=product&act=list&type=accessory&keyword=Luxora">Phụ kiện LUXORA</a>
                        </div>
                        <div class="nav-panel-col">
                            <h4>Dịch vụ</h4>
                            <a href="?ctrl=page&act=serviceRepair">Bảo hành sửa chữa</a>
                            <a href="?ctrl=page&act=serviceBattery#battery">Thay pin</a>
                            <a href="?ctrl=page&act=serviceRepair#polish">Đánh bóng</a>
                            <a href="?ctrl=page&act=serviceBattery#glass">Thay mặt kính</a>
                            <a href="?ctrl=page&act=serviceBattery#oil">Lau dầu và bảo dưỡng</a>
                        </div>
                        <div class="nav-panel-col nav-panel-feature">
                            <span class="nav-panel-kicker">Dịch vụ tại cửa hàng</span>
                            <h4>Phụ kiện và chăm sóc đồng hồ trọn gói</h4>
                            <p>Từ dây da, hộp đựng đến thay pin và đánh bóng, mọi nhu cầu đều được hỗ trợ tại LUXORA.</p>
                            <a href="?ctrl=page&act=serviceRepair" class="nav-panel-btn">Xem bảng giá</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="nav-has-panel">
                <a href="?ctrl=page&act=contact">Liên hệ</a>
                <div class="nav-panel">
                    <div class="nav-panel-grid nav-panel-grid-4">
                        <div class="nav-panel-col">
                            <h4>Kết nối nhanh</h4>
                            <a href="?ctrl=page&act=contact">Giới thiệu LUXORA</a>
                            <a href="?ctrl=page&act=contact">Thông tin liên hệ</a>
                            <a href="?ctrl=page&act=contact">Hướng dẫn đến showroom</a>
                        </div>
                        <div class="nav-panel-col">
                            <h4>Showroom</h4>
                            <a href="?ctrl=page&act=contact">Tố Hữu, Nam Từ Liêm, Hà Nội</a>
                            <a href="?ctrl=page&act=contact">Nam Kỳ Khởi Nghĩa, Quận 1, TP.HCM</a>
                            <a href="?ctrl=page&act=contact">Mở cửa 8:00 - 21:30 mỗi ngày</a>
                        </div>
                        <div class="nav-panel-col">
                            <h4>Hỗ trợ khách hàng</h4>
                            <a href="?ctrl=user&act=profile">Tài khoản</a>
                            <a href="?ctrl=order&act=orderHistory">Theo dõi đơn hàng</a>
                            <a href="?ctrl=page&act=blog">Câu hỏi thường gặp</a>
                            <a href="?ctrl=page&act=contact">Hotline 1900 1080</a>
                        </div>
                        <div class="nav-panel-col nav-panel-feature">
                            <span class="nav-panel-kicker">Liên hệ cùng LUXORA</span>
                            <h4>Tư vấn mua hàng, bảo hành và hỗ trợ sau bán</h4>
                            <p>Đội ngũ của LUXORA luôn sẵn sàng hỗ trợ bạn chọn đồng hồ, trang sức và xử lý các nhu cầu bảo dưỡng.</p>
                            <a href="?ctrl=page&act=contact" class="nav-panel-btn">Xem thông tin liên hệ</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="nav-has-panel">
                <a href="?ctrl=page&act=blog">Tin tức</a>
                <div class="nav-panel">
                    <div class="nav-panel-grid nav-panel-grid-4">
                        <div class="nav-panel-col">
                            <h4>Tin tức nổi bật</h4>
                            <a href="?ctrl=page&act=blog">Thuật ngữ đồng hồ</a>
                            <a href="?ctrl=page&act=blog">Từ điển đồng hồ</a>
                            <a href="?ctrl=page&act=blog">Kiến thức trang sức</a>
                        </div>
                        <div class="nav-panel-col">
                            <h4>Thư viện thương hiệu</h4>
                            <a href="?ctrl=page&act=blog">Thư viện Seiko</a>
                            <a href="?ctrl=page&act=blog">Thư viện Orient</a>
                            <a href="?ctrl=page&act=blog">Thư viện Casio</a>
                            <a href="?ctrl=page&act=blog">Thư viện Titoni</a>
                        </div>
                        <div class="nav-panel-col">
                            <h4>Cẩm nang mua sắm</h4>
                            <a href="?ctrl=page&act=blog">Chọn quà tặng phù hợp</a>
                            <a href="?ctrl=page&act=blog">Bảo quản đồng hồ đúng cách</a>
                            <a href="?ctrl=page&act=blog">So sánh các dòng máy</a>
                            <a href="?ctrl=page&act=blog">Tin khuyến mãi</a>
                        </div>
                        <div class="nav-panel-col nav-panel-feature">
                            <span class="nav-panel-kicker">Khám phá nội dung</span>
                            <h4>Tin tức, kiến thức và cảm hứng về đồng hồ, trang sức</h4>
                            <p>Theo dõi các bài viết mới nhất về xu hướng, thương hiệu nổi bật và kinh nghiệm mua sắm thực tế.</p>
                            <a href="?ctrl=page&act=blog" class="nav-panel-btn">Đọc tin tức</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </nav>
</header>

<?php if ($isHomePage): ?>
<?php endif; ?>

<?php
if (isset($_GET['ctrl']) && isset($_GET['act'])) {
    include_once "./Controllers/" . ucfirst($_GET['ctrl']) . "Controller.php";
    $ctrl = new (ucfirst($_GET['ctrl']) . 'Controller')();
    $act = $_GET['act'];

    $args = [];
    foreach ($_GET as $key => $value) {
        if ($key !== 'ctrl' && $key !== 'act') {
            $args[] = $value;
        }
    }

    if (count($args) > 0) {
        $ctrl->$act(...$args);
    } else {
        $ctrl->$act();
    }
} else {
    include_once "./Controllers/PageController.php";
    $ctrl = new PageController();
    $ctrl->home();
}
?>

<footer class="footer" id="footer-contact">
    <div class="footer-container">
        <div class="footer-column footer-support">
            <h4>Tổng đài hỗ trợ miễn phí</h4>
            <p>Mua hàng - bảo hành <strong>1800.2097</strong> (7h30 - 22h00)</p>
            <p>Khiếu nại <strong>1800.2063</strong> (8h00 - 21h30)</p>

            <h4 class="footer-subtitle">Đăng ký nhận tin khuyến mãi</h4>
            <div class="footer-news-card">
                <strong>Nhận ngay voucher 10%</strong>
                <p>Voucher sẽ được gửi sau 24h, chỉ áp dụng cho khách hàng mới.</p>
            </div>
            <form class="footer-subscribe-form">
                <label for="footer-email">Email</label>
                <input id="footer-email" type="email" placeholder="Nhập email của bạn">
                <label for="footer-phone">Số điện thoại</label>
                <input id="footer-phone" type="text" placeholder="Nhập số điện thoại của bạn">
                <label class="footer-checkbox">
                    <input type="checkbox" checked>
                    <span>Tôi đồng ý với điều khoản của LUXORA</span>
                </label>
                <button type="submit">Đăng ký ngay</button>
            </form>
        </div>

        <div class="footer-column">
            <h4>Thông tin về chính sách</h4>
            <ul>
                <li><a href="?ctrl=page&act=home">Mua hàng và thanh toán online</a></li>
                <li><a href="?ctrl=page&act=home">Mua hàng trả góp online</a></li>
                <li><a href="?ctrl=page&act=home">Mua hàng trả góp bằng thẻ tín dụng</a></li>
                <li><a href="?ctrl=page&act=home">Chính sách giao hàng</a></li>
                <li><a href="?ctrl=page&act=home">Chính sách đổi trả</a></li>
                <li><a href="?ctrl=page&act=home">Tra cứu bảo hành</a></li>
                <li><a href="?ctrl=page&act=home">Thông tin hóa đơn mua hàng</a></li>
                <li><a href="?ctrl=page&act=home">Trung tâm bảo hành chính hãng</a></li>
            </ul>
        </div>

        <div class="footer-column">
            <h4>Dịch vụ và thông tin khác</h4>
            <ul>
                <li><a href="?ctrl=page&act=home">Khách hàng doanh nghiệp (B2B)</a></li>
                <li><a href="?ctrl=page&act=home">Ưu đãi thanh toán</a></li>
                <li><a href="?ctrl=page&act=home">Quy chế hoạt động</a></li>
                <li><a href="?ctrl=page&act=home">Chính sách bảo mật thông tin cá nhân</a></li>
                <li><a href="?ctrl=page&act=home">Chính sách bảo hành</a></li>
                <li><a href="?ctrl=page&act=home">Liên hệ hợp tác kinh doanh</a></li>
                <li><a href="?ctrl=page&act=home">Tuyển dụng</a></li>
                <li><a href="?ctrl=page&act=home">Dịch vụ bảo hành mở rộng</a></li>
            </ul>
        </div>

        <div class="footer-column footer-connect">
            <h4>Kết nối với LUXORA</h4>
            <div class="footer-social-grid">
                <a class="footer-social" href="https://youtube.com" target="_blank" rel="noopener noreferrer"><img src="public/img/ytb.jpg" alt="YouTube"><span>YouTube</span></a>
                <a class="footer-social" href="https://facebook.com" target="_blank" rel="noopener noreferrer"><img src="public/img/facebook.png" alt="Facebook"><span>Facebook</span></a>
                <a class="footer-social" href="https://instagram.com" target="_blank" rel="noopener noreferrer"><img src="public/img/ig.jpg" alt="Instagram"><span>Instagram</span></a>
                <a class="footer-social" href="https://tiktok.com" target="_blank" rel="noopener noreferrer"><img src="public/img/tiktok.jpg" alt="TikTok"><span>TikTok</span></a>
                <a class="footer-social" href="https://zalo.me" target="_blank" rel="noopener noreferrer"><img src="public/img/zalo.jpg" alt="Zalo"><span>Zalo</span></a>
            </div>

            <h4 class="footer-subtitle">Phương thức thanh toán</h4>
            <div class="footer-payment-grid">
                <a class="footer-badge" href="#" title="Techcombank">
                    <img src="public/img/techcom.jpg" alt="Techcombank">
                </a>
                <a class="footer-badge" href="#" title="ZaloPay">
                    <img src="public/img/zalopay.png" alt="ZaloPay">
                </a>
                <a class="footer-badge" href="#" title="MoMo">
                    <img src="public/img/momo.png" alt="MoMo">
                </a>
                <div class="footer-badge footer-badge-text" title="Thanh toán khi nhận hàng">
                    <span>COD</span>
                </div>
            </div>
        </div>
    </div>
</footer>

<?php
ob_end_flush();
?>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const rotator = document.querySelector('[data-topbar-rotator]');
    if (!rotator) return;

    const items = Array.from(rotator.querySelectorAll('.topbar-rotator-item'));
    let activeIndex = 0;

    if (items.length <= 1) return;

    setInterval(function () {
        items[activeIndex].classList.remove('is-active');
        activeIndex = (activeIndex + 1) % items.length;
        items[activeIndex].classList.add('is-active');
    }, 3200);
});
</script>
