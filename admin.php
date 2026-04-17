<?php
session_start();

if (!isset($_SESSION['user']) || $_SESSION['user']['vai_tro'] != 'admin') {
    header('Location: index.php?ctrl=user&act=login');
    exit();
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Quản trị LUXORA</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
<style>
*{box-sizing:border-box}body{margin:0;font-family:Arial,sans-serif;background:#f5f1ea;color:#111}.admin-shell{display:flex;min-height:100vh}.sidebar{width:260px;background:#111;color:#fff;padding:24px 18px;position:fixed;inset:0 auto 0 0}.brand{display:flex;align-items:center;gap:12px;margin-bottom:28px}.brand-logo{width:42px;height:42px;border-radius:12px;overflow:hidden;border:1px solid rgba(255,255,255,.16);background:#fff}.brand-logo img{width:100%;height:100%;object-fit:cover;display:block}.brand-text strong{display:block;font-size:20px;letter-spacing:2px}.brand-text span{font-size:12px;color:#d8d8d8;letter-spacing:1px}.sidebar nav{display:flex;flex-direction:column;gap:8px}.nav-item a{display:flex;align-items:center;gap:12px;padding:12px 14px;border-radius:12px;text-decoration:none;color:#ececec;font-weight:600}.nav-item a:hover,.nav-item.active a{background:#1f1f1f;color:#d4af37}.logout-section{margin-top:24px;padding-top:18px;border-top:1px solid rgba(255,255,255,.12)}.main-content{margin-left:260px;flex:1;padding:24px 28px 40px}.notification{padding:14px 16px;border-radius:12px;margin-bottom:12px}.notification.success{background:#e7f6ec;color:#17663a}.notification.error{background:#fdeaea;color:#9e2626}@media (max-width:960px){.sidebar{position:static;width:100%}.admin-shell{display:block}.main-content{margin-left:0;padding:18px}}
</style>
</head>
<body>
<div class="admin-shell">
    <aside class="sidebar">
        <?php $currentAct = $_GET['act'] ?? 'dashboard'; ?>
        <div class="brand">
            <div class="brand-logo">
                <img src="./public/img/LogoL.jpg" alt="LUXORA">
            </div>
            <div class="brand-text">
                <strong>LUXORA</strong>
                <span>TRANG QUẢN TRỊ</span>
            </div>
        </div>

        <nav>
            <div class="nav-item <?= $currentAct === 'dashboard' ? 'active' : '' ?>"><a href="admin.php?ctrl=admin&act=dashboard"><i class="fa-solid fa-chart-line"></i> Tổng quan</a></div>
            <div class="nav-item <?= in_array($currentAct, ['products','addProduct','updateProduct','productDetail'], true) ? 'active' : '' ?>"><a href="admin.php?ctrl=admin&act=products"><i class="fa-solid fa-watch-smart"></i> Quản lý sản phẩm</a></div>
            <div class="nav-item <?= in_array($currentAct, ['categories','addCategory','updateCategory'], true) ? 'active' : '' ?>"><a href="admin.php?ctrl=admin&act=categories"><i class="fa-solid fa-layer-group"></i> Quản lý danh mục</a></div>
            <div class="nav-item <?= in_array($currentAct, ['brands','addBrand','updateBrand'], true) ? 'active' : '' ?>"><a href="admin.php?ctrl=admin&act=brands"><i class="fa-solid fa-certificate"></i> Quản lý thương hiệu</a></div>
            <div class="nav-item <?= in_array($currentAct, ['discounts','addDiscount','updateDiscount'], true) ? 'active' : '' ?>"><a href="admin.php?ctrl=admin&act=discounts"><i class="fa-solid fa-tags"></i> Quản lý mã giảm giá</a></div>
            <div class="nav-item <?= in_array($currentAct, ['gifts','addGift','updateGift'], true) ? 'active' : '' ?>"><a href="admin.php?ctrl=admin&act=gifts"><i class="fa-solid fa-gift"></i> Quản lý quà tặng</a></div>
            <div class="nav-item <?= in_array($currentAct, ['orders','order_list','orderDetail'], true) ? 'active' : '' ?>"><a href="admin.php?ctrl=admin&act=orders"><i class="fa-solid fa-bag-shopping"></i> Quản lý đơn hàng</a></div>
            <div class="nav-item <?= in_array($currentAct, ['users','addUser','updateUser'], true) ? 'active' : '' ?>"><a href="admin.php?ctrl=admin&act=users"><i class="fa-solid fa-users"></i> Quản lý người dùng</a></div>
            <div class="nav-item <?= in_array($currentAct, ['posts','addPost','updatePost','postDetail'], true) ? 'active' : '' ?>"><a href="admin.php?ctrl=admin&act=posts"><i class="fa-solid fa-newspaper"></i> Quản lý bài viết</a></div>
            <div class="nav-item <?= $currentAct === 'comments' ? 'active' : '' ?>"><a href="admin.php?ctrl=admin&act=comments"><i class="fa-solid fa-comments"></i> Bình luận</a></div>
        </nav>

        <div class="logout-section">
            <div class="nav-item"><a href="admin.php?ctrl=admin&act=logout"><i class="fa-solid fa-right-from-bracket"></i> Đăng xuất</a></div>
        </div>
    </aside>

    <main class="main-content">
        <div class="notifications">
            <?php if (isset($_SESSION['message'])): ?>
                <div class="notification success"><?= $_SESSION['message']; ?></div>
                <?php unset($_SESSION['message']); ?>
            <?php endif; ?>
            <?php if (isset($_SESSION['error'])): ?>
                <div class="notification error"><?= $_SESSION['error']; ?></div>
                <?php unset($_SESSION['error']); ?>
            <?php endif; ?>
        </div>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                document.querySelectorAll('.notification').forEach(function (item) {
                    setTimeout(function () {
                        item.remove();
                    }, 2500);
                });
            });
        </script>
        <?php
        if (isset($_GET['ctrl']) && isset($_GET['act'])) {
            $controllerName = ucwords($_GET['ctrl']) . 'Controller';
            if ($controllerName !== 'AdminController') {
                include_once './Controllers/AdminController.php';
                $ctrl = new AdminController();
                $ctrl->dashboard();
            } else {
                include_once './Controllers/' . $controllerName . '.php';
                $ctrl = new $controllerName();
                $act = $_GET['act'];
                $argc = array_slice($_GET, 2);
                $argc = array_values($argc);
                $ctrl->$act(...$argc);
            }
        } else {
            include_once './Controllers/AdminController.php';
            $ctrl = new AdminController();
            $ctrl->dashboard();
        }
        ?>
    </main>
</div>
</body>
</html>
