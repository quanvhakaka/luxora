<?php
class NamController
{
    function index()
    {
        include_once __DIR__ . "/../Models/Database.php";
        
        $db = new Database();
        
        // Get selected brand from URL
        $selectedBrand = $_GET['brand'] ?? null;
        
        // Get products based on selected brand
        if ($selectedBrand) {
            // Filter by specific brand
            $productList = $db->query("
                SELECT sp.*, th.TenTH AS thuong_hieu
                FROM san_pham sp
                LEFT JOIN thuong_hieu th ON sp.MaTH = th.MaTH
                WHERE sp.danh_muc_id = 1 AND sp.MaTH = '$selectedBrand'
                ORDER BY sp.id DESC
            ");
            
            // Get brand name
            $brandInfo = $db->queryOne("SELECT TenTH FROM thuong_hieu WHERE MaTH = '$selectedBrand'");
            $pageTitle = $brandInfo['TenTH'] ?? $selectedBrand;
        } else {
            // Show all products in category 1
            $productList = $db->query("
                SELECT sp.*, th.TenTH AS thuong_hieu
                FROM san_pham sp
                LEFT JOIN thuong_hieu th ON sp.MaTH = th.MaTH
                WHERE sp.danh_muc_id = 1
                ORDER BY sp.id DESC
            ");
            $pageTitle = "Đồng hồ nam";
        }
        
        // Get all brands for sidebar
        $brands = $db->query("
            SELECT DISTINCT sp.MaTH, th.TenTH, COUNT(*) as product_count
            FROM san_pham sp
            LEFT JOIN thuong_hieu th ON sp.MaTH = th.MaTH
            WHERE sp.danh_muc_id = 1
            GROUP BY sp.MaTH, th.TenTH
            ORDER BY th.TenTH
        ");
        
        global $userFavoriteIds;
        include_once __DIR__ . "/../Views/user/nam.php";
    }
}
