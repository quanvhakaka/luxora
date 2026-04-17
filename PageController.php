<?php
// Dùng để quản lý các trang không liên quan
// Vd: Trang chủ, trang liên hệ, trang giới thiệu
class PageController
{
  function home()
  {
    include_once("./Models/Product.php");
    $productModel = new Product();
    try {
      $productModel->seedImageCatalogIfNeeded();
    } catch (Throwable $e) {
      // ignore seeding errors on homepage
    }
    $newArrivals = $productModel->getLatestCatalogProducts('watch', 4);
    $bestSeller = $productModel->getLatestCatalogProducts('men', 8);
    $watchCollections = $productModel->getLatestCatalogProducts('women', 8);
    $jewelryCollections = $productModel->getJewelryOnlyProducts(8);
    $luxoraSelections = $productModel->getLeatherAccessoryProducts(8);
    include_once("./Views/user/home.php");
  }
  function blog()
  {
    $showcasePage = 'blog';
    include_once("./Views/user/showcase.php");
  }

  function contact()
  {
    include_once("./Views/user/contact.php");
  }

  function shippingPolicy()
  {
    $showcasePage = 'policy_shipping';
    include_once("./Views/user/showcase.php");
  }

  function warrantyPolicy()
  {
    $showcasePage = 'policy_warranty';
    include_once("./Views/user/showcase.php");
  }

  function serviceRepair()
  {
    include_once("./Views/user/service_repair.php");
  }

  function serviceBattery()
  {
    include_once("./Views/user/service_battery.php");
  }

  function submitContact()
  {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
      echo "<script>window.location.href='?ctrl=page&act=contact';</script>";
      exit;
    }

    $hoTen = trim($_POST['ho_ten'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $soDienThoai = trim($_POST['so_dien_thoai'] ?? '');
    $chuDe = trim($_POST['chu_de'] ?? 'Tư vấn');
    $noiDung = trim($_POST['noi_dung'] ?? '');

    if ($hoTen === '' || $email === '' || $soDienThoai === '' || $noiDung === '') {
      $_SESSION['message'] = 'Vui lòng điền đầy đủ thông tin liên hệ.';
      echo "<script>window.location.href='?ctrl=page&act=contact';</script>";
      exit;
    }

    $contactId = false;
    try {
      include_once("./Models/Contact.php");
      $contactModel = new Contact();
      $contactId = $contactModel->create([
        'ho_ten' => $hoTen,
        'email' => $email,
        'so_dien_thoai' => $soDienThoai,
        'chu_de' => $chuDe,
        'noi_dung' => $noiDung,
        'trang_thai' => 'Mới'
      ]);
    } catch (Throwable $e) {
      $contactId = false;
    }

    $mailSent = false;
    if ($contactId) {
      $to = 'support@luxora.vn';
      $subject = 'LUXORA - Yêu cầu liên hệ mới';
      $message = "Họ tên: {$hoTen}\nEmail: {$email}\nSố điện thoại: {$soDienThoai}\nChủ đề: {$chuDe}\n\nNội dung:\n{$noiDung}";
      $headers = "From: noreply@luxora.vn\r\nReply-To: {$email}\r\nContent-Type: text/plain; charset=UTF-8";
      if (function_exists('mail')) {
        $mailSent = @mail($to, $subject, $message, $headers);
      }
    }

    $_SESSION['message'] = $contactId
      ? ($mailSent ? 'LUXORA đã nhận yêu cầu và gửi email thông báo thành công.' : 'LUXORA đã nhận yêu cầu của bạn. Email thông báo sẽ gửi khi server mail sẵn sàng.')
      : 'Không thể gửi yêu cầu lúc này. Hãy kiểm tra bảng lien_he_khach_hang trong database trước.';

    echo "<script>window.location.href='?ctrl=page&act=contact';</script>";
    exit;
  }
}
