<?php
// Dùng để quản lý các trang không liên quan
// Vd: Trang chủ, trang liên hệ, trang giới thiệu
class PageController
{
  function home()
  {
    include_once("./Models/Product.php");
    $productModel = new Product();
    $bestSeller = $productModel->getLatestCatalogProducts('men', 8);
    $watchCollections = $productModel->getLatestCatalogProducts('women', 8);
    $jewelryCollections = $productModel->getJewelryOnlyProducts(8);
    $luxoraSelections = $productModel->getLeatherAccessoryProducts(8);
    include_once("./Views/user/home.php");
  }
  function blog()
  {
    include_once("./Views/user/blogMagazine.php");
  }

  function contact()
  {
    include_once("./Views/user/contact.php");
  }

  function replacethebattery()
  {
    include_once("./Views/user/replacethebattery.php");
  }

  function polish()
  {
    include_once("./Views/user/polish.php");
  }

  function replaceglasses()
  {
    include_once("./Views/user/replaceglasses.php");
  }

  function maintenance()
  {
    include_once("./Views/user/maintenance.php");
  }

  function guarantee()
  {
    include_once("./Views/user/guarantee.php");
  }

  function dichVuSuaChuaDongHo()
  {
    include_once("./Views/user/dichVuSuaChuaDongHo_new.php");
  }

  function dichVuInLogoKhacLaser()
  {
    include_once("./Views/user/dichVuInLogoKhacLaser_new.php");
  }

  function dichVuKhachHangDoanhNghiep()
  {
    include_once("./Views/user/dichVuKhachHangDoanhNghiep_new.php");
  }
}
