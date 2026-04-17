<?php
session_start();

ob_start();

$currentCtrl = $_GET['ctrl'] ?? 'page';
$currentAct = $_GET['act'] ?? 'home';
$isHomePage = $currentCtrl === 'page' && $currentAct === 'home';
$isAuthPage = $currentCtrl === 'user' && in_array($currentAct, ['login', 'register'], true);

// Lấy danh sách ID sản phẩm yêu thích nếu đã đăng nhập
$userFavoriteIds = [];
if (isset($_SESSION['user'])) {
    include_once "./Models/Favorite.php";
    $favModel = new Favorite();
    $favs = $favModel->getfavorite($_SESSION['user']['id']);
    if ($favs) {
        foreach ($favs as $f) {
            $userFavoriteIds[] = $f['id'];
        }
    }
}
?>
<link rel="stylesheet" href="./public/css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<?php if (!$isAuthPage): ?>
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

                <button class="luxora-icon-btn" onclick="window.location.href='?ctrl=favorite&act=showfavorite'" title="Sản phẩm yêu thích">
                    <i class="<?= !empty($userFavoriteIds) ? 'fa-solid' : 'fa-regular' ?> fa-heart" style="<?= !empty($userFavoriteIds) ? 'color: #b13f25;' : '' ?>"></i>
                    <?php if (count($userFavoriteIds) > 0): ?>
                        <span class="cart-badge" style="background: #b13f25; right: -5px;"><?= count($userFavoriteIds) ?></span>
                    <?php endif; ?>
                </button>

                <?php if (isset($_SESSION['user'])): ?>
                    <div style="display:flex; align-items:center; gap:8px;">
                        <button class="luxora-icon-btn" type="button" onclick="window.location.href='?ctrl=user&act=profile'" style="width:auto; padding:10px 14px; gap:8px;">
                            <i class="fa-regular fa-user user-icon"></i>
                            <span style="font-size:13px; font-weight:600; color:#8a6a3b; white-space:nowrap;">
                                Xin chào, <?= htmlspecialchars($_SESSION['user']['ho_ten'] ?? 'Bạn', ENT_QUOTES, 'UTF-8') ?>
                            </span>
                        </button>
                        <button class="luxora-icon-btn" type="button" onclick="window.location.href='?ctrl=user&act=logout'" title="Đăng xuất" style="background:#fef2f2; border-color:#fee2e2;">
                            <i class="fa-solid fa-right-from-bracket" style="color:#ef4444;"></i>
                        </button>
                    </div>
                <?php else: ?>
                    <button class="luxora-icon-btn" type="button" onclick="window.location.href='?ctrl=user&act=login'">
                        <i class="fa-regular fa-user user-icon"></i>
                    </button>
                <?php endif; ?>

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
                <div class="nav-panel">
                    <div class="nav-panel-grid nav-panel-grid-5">
                        <div class="nav-panel-col">
                            <h4>Các hãng bán chạy</h4>
                            <a href="?ctrl=product&act=search&keyword=KOI">KOI</a>
                            <a href="?ctrl=product&act=search&keyword=Saga">Saga</a>
                            <a href="?ctrl=product&act=search&keyword=Seiko">Seiko</a>
                            <a href="?ctrl=product&act=search&keyword=Citizen">Citizen</a>
                            <a href="?ctrl=product&act=search&keyword=Orient">Orient</a>
                        </div>
                        <div class="nav-panel-col">
                            <h4>Các hãng bán chạy</h4>
                            <a href="?ctrl=product&act=search&keyword=Casio">Casio</a>
                            <a href="?ctrl=product&act=search&keyword=Daniel Wellington">Daniel Wellington</a>
                            <a href="?ctrl=product&act=search&keyword=G-Shock">G-Shock</a>
                            <a href="?ctrl=product&act=search&keyword=Fossil">Fossil</a>
                            <a href="?ctrl=product&act=search&keyword=SR">SR Watch</a>
                        </div>
                        <div class="nav-panel-col">
                            <h4>Các dòng đặc biệt</h4>
                            <a href="?ctrl=product&act=search&keyword=Limited">Phiên bản giới hạn</a>
                            <a href="?ctrl=product&act=search&keyword=quan doi">Đồng hồ quân đội</a>
                            <a href="?ctrl=product&act=search&keyword=dien tu">Đồng hồ điện tử</a>
                            <a href="?ctrl=product&act=search&keyword=kim cuong">Đồng hồ đính kim cương</a>
                            <a href="?ctrl=product&act=search&keyword=Nhat Ban">Đồng hồ Nhật Bản</a>
                        </div>
                        <div class="nav-panel-col">
                            <h4>Swiss Made (Thụy Sỹ)</h4>
                            <a href="?ctrl=product&act=search&keyword=Longines">Longines</a>
                            <a href="?ctrl=product&act=search&keyword=Titoni">Titoni</a>
                            <a href="?ctrl=product&act=search&keyword=Doxa">Doxa</a>
                            <a href="?ctrl=product&act=search&keyword=Mathey-Tissot">Mathey-Tissot</a>
                            <a href="?ctrl=product&act=search&keyword=Frederique Constant">Frederique Constant</a>
                        </div>
                        <div class="nav-panel-col">
                            <h4>Bộ sưu tập nổi tiếng</h4>
                            <a href="?ctrl=product&act=search&keyword=Airmaster">Titoni Airmaster</a>
                            <a href="?ctrl=product&act=search&keyword=Moonphase">KOI Moonphase</a>
                            <a href="?ctrl=product&act=search&keyword=Seiko 5">Seiko 5</a>
                            <a href="?ctrl=product&act=search&keyword=Presage">Seiko Presage</a>
                            <a href="?ctrl=product&act=search&keyword=Orient Star">Orient Star</a>
                        </div>
                        <a class="nav-panel-banner nav-panel-span-2" href="?ctrl=product&act=list&type=watch">
                            <img src="public/img/banner_dongho.png" alt="Bộ sưu tập đồng hồ nổi bật">
                            <div class="nav-panel-banner-overlay">
                                <span class="nav-panel-kicker">Bộ sưu tập nổi bật</span>
                                <h4>Đồng hồ chính hãng cho phong cách sang trọng hiện đại</h4>
                                <p>Khám phá các mẫu đồng hồ mới với hình ảnh nổi bật và bố cục như một banner cao cấp.</p>
                                <span class="nav-panel-btn">Xem bộ sưu tập</span>
                            </div>
                        </a>
                    </div>
                </div>
            </div>

            <div class="nav-has-panel">
                <a href="?ctrl=product&act=list&type=men">Nam</a>
                <div class="nav-panel">
                    <div class="nav-panel-grid nav-panel-grid-5">
                        <div class="nav-panel-col">
                            <h4>Khoảng giá</h4>
                            <a href="?ctrl=product&act=search&keyword=duoi-2tr">Dưới 2tr</a>
                            <a href="?ctrl=product&act=search&keyword=2tr-3tr">2tr - 3tr</a>
                            <a href="?ctrl=product&act=search&keyword=3tr-4tr">3tr - 4tr</a>
                            <a href="?ctrl=product&act=search&keyword=4tr-5tr">4tr - 5tr</a>
                            <a href="?ctrl=product&act=search&keyword=tren-5tr">Trên 5tr</a>
                        </div>
                        <div class="nav-panel-col">
                            <h4>Chất liệu dây</h4>
                            <a href="?ctrl=product&act=search&keyword=day kim loai nam">Dây kim loại nam</a>
                            <a href="?ctrl=product&act=search&keyword=day da nam">Dây da nam</a>
                            <a href="?ctrl=product&act=search&keyword=day cao su nam">Dây cao su nam</a>
                            <a href="?ctrl=product&act=search&keyword=day titanium nam">Dây Titanium nam</a>
                            <a href="?ctrl=product&act=search&keyword=day vai nam">Dây vải nam</a>
                        </div>
                        <div class="nav-panel-col">
                            <h4>Thương hiệu</h4>
                            <a href="?ctrl=product&act=search&brand=KOI&category_id=1">KOI nam</a>
                            <a href="?ctrl=product&act=search&brand=Casio&category_id=1">Casio nam</a>
                            <a href="?ctrl=product&act=search&brand=Seiko&category_id=1">Seiko nam</a>
                            <a href="?ctrl=product&act=search&brand=Citizen&category_id=1">Citizen nam</a>
                            <a href="?ctrl=product&act=search&brand=Orient&category_id=1">Orient nam</a>
                        </div>
                        <div class="nav-panel-col">
                            <h4>Swiss Made (Thụy Sỹ)</h4>
                            <a href="?ctrl=product&act=search&brand=Longines&category_id=1">Longines nam</a>
                            <a href="?ctrl=product&act=search&brand=Titoni&category_id=1">Titoni nam</a>
                            <a href="?ctrl=product&act=search&brand=Doxa&category_id=1">Doxa nam</a>
                            <a href="?ctrl=product&act=search&brand=Mathey-Tissot&category_id=1">Mathey-Tissot nam</a>
                            <a href="?ctrl=product&act=search&brand=Certina&category_id=1">Certina nam</a>
                        </div>
                        <div class="nav-panel-col">
                            <h4>Các dòng đặc biệt</h4>
                            <a href="?ctrl=product&act=search&keyword=Nhat Ban nam">Đồng hồ Nhật Bản nam</a>
                            <a href="?ctrl=product&act=search&keyword=sieu mong nam">Đồng hồ siêu mỏng nam</a>
                            <a href="?ctrl=product&act=search&keyword=kim cuong nam">Đồng hồ kim cương nam</a>
                            <a href="?ctrl=product&act=search&keyword=co nam">Đồng hồ cơ nam</a>
                            <a href="?ctrl=product&act=search&keyword=vang 18k nam">Đồng hồ vàng 18K nam</a>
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
                            <a href="?ctrl=product&act=search&keyword=duoi-2tr nu">Dưới 2tr</a>
                            <a href="?ctrl=product&act=search&keyword=2tr-3tr nu">2tr - 3tr</a>
                            <a href="?ctrl=product&act=search&keyword=3tr-4tr nu">3tr - 4tr</a>
                            <a href="?ctrl=product&act=search&keyword=4tr-5tr nu">4tr - 5tr</a>
                            <a href="?ctrl=product&act=search&keyword=tren-5tr nu">Trên 5tr</a>
                        </div>
                        <div class="nav-panel-col">
                            <h4>Chất liệu dây</h4>
                            <a href="?ctrl=product&act=search&keyword=day kim loai nu">Dây kim loại nữ</a>
                            <a href="?ctrl=product&act=search&keyword=day da nu">Dây da nữ</a>
                            <a href="?ctrl=product&act=search&keyword=day luoi nu">Dây lưới nữ</a>
                            <a href="?ctrl=product&act=search&keyword=day lac tay nu">Dây dạng lắc tay nữ</a>
                            <a href="?ctrl=product&act=search&keyword=day vai nu">Dây vải nữ</a>
                        </div>
                        <div class="nav-panel-col">
                            <h4>Thương hiệu</h4>
                            <a href="?ctrl=product&act=search&brand=Saga&category_id=2">Saga nữ</a>
                            <a href="?ctrl=product&act=search&brand=KOI&category_id=2">KOI nữ</a>
                            <a href="?ctrl=product&act=search&brand=Casio&category_id=2">Casio nữ</a>
                            <a href="?ctrl=product&act=search&brand=Citizen&category_id=2">Citizen nữ</a>
                            <a href="?ctrl=product&act=search&brand=Daniel Wellington&category_id=2">Daniel Wellington nữ</a>
                        </div>
                        <div class="nav-panel-col">
                            <h4>Swiss Made (Thụy Sỹ)</h4>
                            <a href="?ctrl=product&act=search&brand=Longines&category_id=2">Longines nữ</a>
                            <a href="?ctrl=product&act=search&brand=Titoni&category_id=2">Titoni nữ</a>
                            <a href="?ctrl=product&act=search&brand=Doxa&category_id=2">Doxa nữ</a>
                            <a href="?ctrl=product&act=search&brand=Mathey-Tissot&category_id=2">Mathey-Tissot nữ</a>
                            <a href="?ctrl=product&act=search&brand=Certina&category_id=2">Certina nữ</a>
                        </div>
                        <div class="nav-panel-col">
                            <h4>Các dòng đặc biệt</h4>
                            <a href="?ctrl=product&act=search&keyword=Nhat Ban nu">Đồng hồ Nhật Bản nữ</a>
                            <a href="?ctrl=product&act=search&keyword=kim cuong nu">Đồng hồ kim cương nữ</a>
                            <a href="?ctrl=product&act=search&keyword=co nu">Đồng hồ cơ nữ</a>
                            <a href="?ctrl=product&act=search&keyword=dinh da nu">Đồng hồ đính đá nữ</a>
                            <a href="?ctrl=product&act=search&keyword=sieu mong nu">Đồng hồ siêu mỏng nữ</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="nav-has-panel">
                <a href="?ctrl=product&act=search&keyword=cap%20doi">Cặp đôi</a>
                <div class="nav-panel">
                    <div class="nav-panel-grid nav-panel-grid-4">
                        <div class="nav-panel-col">
                            <h4>Khoảng giá</h4>
                            <a href="?ctrl=product&act=search&keyword=doi duoi 2tr">Dưới 2tr</a>
                            <a href="?ctrl=product&act=search&keyword=doi 2tr-3tr">2tr - 3tr</a>
                            <a href="?ctrl=product&act=search&keyword=doi 3tr-4tr">3tr - 4tr</a>
                            <a href="?ctrl=product&act=search&keyword=doi 4tr-5tr">4tr - 5tr</a>
                            <a href="?ctrl=product&act=search&keyword=doi tren 5tr">Trên 5tr</a>
                        </div>
                        <div class="nav-panel-col">
                            <h4>Chất liệu dây</h4>
                            <a href="?ctrl=product&act=search&keyword=day kim loai doi">Dây kim loại đôi</a>
                            <a href="?ctrl=product&act=search&keyword=day da doi">Dây da đôi</a>
                            <a href="?ctrl=product&act=search&keyword=day do mi doi">Dây đô mi đôi</a>
                        </div>
                        <div class="nav-panel-col">
                            <h4>Thương hiệu</h4>
                            <a href="?ctrl=product&act=search&brand=KOI&category_id=5">KOI đôi</a>
                            <a href="?ctrl=product&act=search&brand=Titoni&category_id=5">Titoni đôi</a>
                            <a href="?ctrl=product&act=search&brand=Doxa&category_id=5">Doxa đôi</a>
                            <a href="?ctrl=product&act=search&brand=Casio&category_id=5">Casio đôi</a>
                            <a href="?ctrl=product&act=search&brand=Citizen&category_id=5">Citizen đôi</a>
                        </div>
                        <div class="nav-panel-col">
                            <h4>Các dòng đặc biệt</h4>
                            <a href="?ctrl=product&act=search&keyword=Thuy Sy doi">Đồng hồ Thụy Sỹ đôi</a>
                            <a href="?ctrl=product&act=search&keyword=Nhat Ban doi">Đồng hồ Nhật Bản đôi</a>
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
                            <a href="?ctrl=product&act=search&keyword=Nhan">Nhẫn</a>
                            <a href="?ctrl=product&act=search&keyword=Day chuyen">Dây chuyền</a>
                            <a href="?ctrl=product&act=search&keyword=Vong tay">Vòng tay - Lắc tay</a>
                            <a href="?ctrl=product&act=search&keyword=Hoa tai">Hoa tai</a>
                            <a href="?ctrl=product&act=search&keyword=Mat day chuyen">Mặt dây chuyền</a>
                        </div>
                        <div class="nav-panel-col">
                            <h4>Trang sức bạc</h4>
                            <a href="?ctrl=product&act=search&keyword=Nhan bac">Nhẫn bạc</a>
                            <a href="?ctrl=product&act=search&keyword=Day chuyen bac">Dây chuyền bạc</a>
                            <a href="?ctrl=product&act=search&keyword=Vong tay bac">Vòng tay - Lắc tay bạc</a>
                            <a href="?ctrl=product&act=search&keyword=Hoa tai bac">Hoa tai bạc</a>
                        </div>
                        <div class="nav-panel-col">
                            <h4>Thương hiệu</h4>
                            <a href="?ctrl=product&act=search&keyword=Saga">Saga</a>
                            <a href="?ctrl=product&act=search&keyword=Sokolov">Sokolov</a>
                            <a href="?ctrl=product&act=search&keyword=Daniel Wellington">Daniel Wellington</a>
                            <a href="?ctrl=product&act=search&keyword=PNJ">PNJ</a>
                            <a href="?ctrl=product&act=search&keyword=DOJI">DOJI</a>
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
                            <a href="?ctrl=product&act=search&keyword=Hop dong ho">Hộp đồng hồ</a>
                            <a href="?ctrl=product&act=search&keyword=Day dong ho">Dây đồng hồ</a>
                            <a href="?ctrl=product&act=search&keyword=Hop xoay">Hộp xoay đồng hồ</a>
                            <a href="?ctrl=product&act=search&keyword=Khoa day">Khóa dây thay thế</a>
                            <a href="?ctrl=product&act=search&keyword=Kinh cuong luc">Kính cường lực đồng hồ</a>
                        </div>
                        <div class="nav-panel-col">
                            <h4>Thương hiệu</h4>
                            <a href="?ctrl=product&act=search&keyword=Hirsch">Hirsch</a>
                            <a href="?ctrl=product&act=search&keyword=Masamu">Masamu</a>
                            <a href="?ctrl=product&act=search&keyword=Daniel Wellington">Daniel Wellington</a>
                            <a href="?ctrl=product&act=search&keyword=Logo Luxora">Phụ kiện Logo Luxora</a>
                        </div>
                        <div class="nav-panel-col">
                            <h4>Dịch vụ</h4>
                            <a href="?ctrl=page&act=guarantee">Bảo hành sửa chữa</a>
                            <a href="?ctrl=page&act=replacethebattery">Thay pin</a>
                            <a href="?ctrl=page&act=polish">Đánh bóng</a>
                            <a href="?ctrl=page&act=replaceglasses">Thay mặt kính</a>
                            <a href="?ctrl=page&act=maintenance">Lau dầu và bảo dưỡng</a>
                        </div>
                        <div class="nav-panel-col nav-panel-feature">
                            <span class="nav-panel-kicker">Dịch vụ tại cửa hàng</span>
                            <h4>Phụ kiện và chăm sóc đồng hồ trọn gói</h4>
                            <p>Từ dây da, hộp đựng đến thay pin và đánh bóng, mọi nhu cầu đều được hỗ trợ tại LUXORA.</p>
                            <a href="?ctrl=page&act=contact" class="nav-panel-btn">Liên hệ tư vấn</a>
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
<?php endif; ?>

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

<?php if (!$isAuthPage): ?>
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
            <div class="footer-app-card">
                <h4>Mua sắm dễ dàng - Ưu đãi ngập tràn cùng app LUXORA</h4>
                <div class="footer-app-box">
                    <div class="footer-qr">QR</div>
                    <div class="footer-app-links">
                        <a href="#" class="footer-app-btn"><i class="fa-brands fa-google-play"></i><span>Google Play</span></a>
                        <a href="#" class="footer-app-btn"><i class="fa-brands fa-apple"></i><span>App Store</span></a>
                    </div>
                </div>
            </div>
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
<?php endif; ?>

<?php
ob_end_flush();
?>

<?php if (!$isAuthPage): ?>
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
<?php endif; ?>
