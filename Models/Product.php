<?php
include_once "./Models/Database.php";
class Product
{
  private $db;
  function __construct()
  {
    $this->db = new Database();
  }

  function getAllAo($filter = '', $limit = null, $offset = 0)
  {
    $sql = "SELECT sp.*, MIN(bt.gia) AS gia_re_nhat, MAX(bt.gia_giam) AS gia_giam_ne 
            FROM san_pham sp 
            LEFT JOIN bien_the_san_pham bt ON bt.san_pham_id = sp.id 
            WHERE sp.danh_muc_id = 2
            GROUP BY sp.id";

    switch ($filter) {
      case 'price_asc':
        $sql .= " ORDER BY gia_re_nhat ASC";
        break;
      case 'price_desc':
        $sql .= " ORDER BY gia_re_nhat DESC";
        break;
      case 'newest':
        $sql .= " ORDER BY sp.created_at DESC";
        break;
      case 'best_seller':
        $sql .= " ORDER BY sp.id DESC";
        break;
      default:
        // Nếu không có filter, mặc định sắp xếp theo id
        $sql .= " ORDER BY sp.id DESC";
        break;
    }

    if ($limit !== null) {
      $sql .= " LIMIT " . (int)$limit . " OFFSET " . (int)$offset;
    }

    return $this->db->query($sql);
  }

  function countAllAo($filter = '')
  {
    $sql = "SELECT COUNT(DISTINCT sp.id) AS total
            FROM san_pham sp 
            LEFT JOIN bien_the_san_pham bt ON bt.san_pham_id = sp.id 
            WHERE sp.danh_muc_id = 1";

    $result = $this->db->queryOne($sql);
    return $result ? (int)$result['total'] : 0;
  }

  function get6new()
  {
    $sql = "SELECT * FROM san_pham WHERE danh_muc_id =1 LIMIT 6";
    return $this->db->query($sql);
  }
  function giathap()
  {
    $sql = "SELECT sp.*, MIN(bt.gia) AS gia_thap_nhat
FROM san_pham sp
LEFT JOIN bien_the_san_pham bt
    ON bt.san_pham_id = sp.id
GROUP BY sp.id
ORDER BY gia_thap_nhat ASC
LIMIT 6";
    return $this->db->query($sql);
  }
  function getAllQuan($filter = '', $limit = null, $offset = 0)
  {
    $sql = "SELECT sp.*, MIN(bt.gia) AS gia_re_nhat, MAX(bt.gia_giam) AS gia_giam_ne 
            FROM san_pham sp 
            LEFT JOIN bien_the_san_pham bt ON bt.san_pham_id = sp.id 
            WHERE sp.danh_muc_id = 1
            GROUP BY sp.id";

    switch ($filter) {
      case 'price_asc':
        $sql .= " ORDER BY gia_re_nhat ASC";
        break;
      case 'price_desc':
        $sql .= " ORDER BY gia_re_nhat DESC";
        break;
      case 'newest':
        $sql .= " ORDER BY id";
        break;
      case 'best_seller':
        $sql .= " ORDER BY sp.id DESC";
        break;
      default:
        // Nếu không có filter, mặc định sắp xếp theo id
        $sql .= " ORDER BY sp.id DESC";
        break;
    }

    if ($limit !== null) {
      $sql .= " LIMIT " . (int)$limit . " OFFSET " . (int)$offset;
    }

    return $this->db->query($sql);
  }

  function countAllQuan($filter = '')
  {
    $sql = "SELECT COUNT(DISTINCT sp.id) AS total
            FROM san_pham sp 
            LEFT JOIN bien_the_san_pham bt ON bt.san_pham_id = sp.id 
            WHERE sp.danh_muc_id = 2";

    $result = $this->db->queryOne($sql);
    return $result ? (int)$result['total'] : 0;
  }
  function get6quannew()
  {
    $sql = "SELECT * FROM san_pham WHERE danh_muc_id =2 LIMIT 6";
    return $this->db->query($sql);
  }
  function getById($id)
  {
    $sql = "SELECT * FROM san_pham WHERE id= $id";
    return $this->db->queryOne($sql);
  }
  function getbyidvarian($id)
  {
    $sql = "SELECT bt.* FROM bien_the_san_pham bt LEFT JOIN san_pham sp ON bt.san_pham_id = sp.id WHERE sp.id= $id";
    return $this->db->query($sql);
  }
  function getbyidmau($id)
  {
    $sql = "SELECT ms.* FROM mau_sac_san_pham ms LEFT JOIN san_pham sp ON ms.san_pham_id = sp.id WHERE sp.id= $id";
    return $this->db->query($sql);
  }

  function getVariantById($varian_id)
  {
    $sql = "SELECT * FROM bien_the_san_pham WHERE id = $varian_id";
    return $this->db->queryOne($sql);
  }

  function getMauById($mau_id)
  {
    $sql = "SELECT * FROM mau_sac_san_pham WHERE id = $mau_id";
    return $this->db->queryOne($sql);
  }

  function search($keyword, $filters = [])
  {
    // Debug: Log input parameters
    error_log("Search method called - Keyword: '$keyword'");
    error_log("Search method called - Filters: " . print_r($filters, true));
    
    $sql = "SELECT 
    sp.*, 
    th.TenTH AS thuong_hieu,
    COALESCE(bt.gia, 0) AS gia_re_nhat, 
    COALESCE(bt.gia_giam, 0) AS gia_giam_ne,
    COALESCE(bt.so_luong_ton, 0) AS tong_ton
FROM san_pham AS sp
LEFT JOIN (
    SELECT san_pham_id, MIN(gia) as gia, MAX(gia_giam) as gia_giam, SUM(so_luong_ton) as so_luong_ton
    FROM bien_the_san_pham 
    GROUP BY san_pham_id
) bt ON sp.id = bt.san_pham_id
LEFT JOIN thuong_hieu AS th
    ON sp.MaTH = th.MaTH
LEFT JOIN danh_muc AS dm
    ON sp.danh_muc_id = dm.id
WHERE 1=1";

    $params = [];

    // Apply brand filter
    if (!empty($filters['brand'])) {
        $brandName = $filters['brand'];
        
        // Convert to string if needed and trim
        if (!is_string($brandName)) {
            $brandName = (string)$brandName;
        }
        $brandName = trim($brandName);
        
        // Add brand filter using brand name instead of ID
        $sql .= " AND th.TenTH LIKE ?";
        $params[] = "%$brandName%";
        
        // Debug: Show what we're filtering
        error_log("Brand filter applied: Name='$brandName', Type=" . gettype($brandName));
    }
    
    // Apply price filters
    if (!empty($filters['min_price'])) {
        $sql .= " AND (SELECT MIN(bt2.gia) FROM bien_the_san_pham bt2 WHERE bt2.san_pham_id = sp.id) >= ?";
        $params[] = $filters['min_price'];
    }
    if (!empty($filters['max_price'])) {
        $sql .= " AND (SELECT MIN(bt2.gia) FROM bien_the_san_pham bt2 WHERE bt2.san_pham_id = sp.id) <= ?";
        $params[] = $filters['max_price'];
    }
    
    // Apply category filter
    if (!empty($filters['category_id'])) {
        $categoryId = $filters['category_id'];
        
        // Convert to integer if it's a string
        if (is_string($categoryId)) {
            $categoryId = (int)$categoryId;
        }
        
        error_log("Applying category filter: " . $categoryId);
        $sql .= " AND sp.danh_muc_id = ?";
        $params[] = $categoryId;
        error_log("Category filter SQL: " . $sql);
        error_log("Category filter params: " . print_r($params, true));
    }
    
    // Apply status filter
    if (!empty($filters['status'])) {
        if ($filters['status'] === 'in_stock') {
            $sql .= " AND (SELECT SUM(bt3.so_luong_ton) FROM bien_the_san_pham bt3 WHERE bt3.san_pham_id = sp.id) > 0";
        } elseif ($filters['status'] === 'out_of_stock') {
            $sql .= " AND (SELECT SUM(bt3.so_luong_ton) FROM bien_the_san_pham bt3 WHERE bt3.san_pham_id = sp.id) <= 0";
        }
    }

    // Apply keyword search if exists
    if (!empty($keyword)) {
        $sql .= " AND (sp.ten_san_pham LIKE ? OR sp.mo_ta LIKE ? OR th.TenTH LIKE ?)";
        $params[] = "%$keyword%";
        $params[] = "%$keyword%";
        $params[] = "%$keyword%";
    }

    $sql .= " GROUP BY sp.id";
    $sql .= " ORDER BY sp.id DESC";

    // Debug: Log final SQL and parameters
    error_log("Final SQL: " . $sql);
    error_log("Final Parameters: " . print_r($params, true));
    
    $result = $this->db->query($sql, ...$params);
    error_log("Result count: " . count($result));
    
    return $result;
  }

  private function filterSearch($filters)
  {
    $sql = "SELECT 
    sp.*, 
    th.TenTH AS thuong_hieu,
    MIN(bt.gia) AS gia_re_nhat, 
    MAX(bt.gia_giam) AS gia_giam_ne,
    SUM(COALESCE(bt.so_luong_ton, 0)) AS tong_ton
FROM san_pham AS sp
LEFT JOIN bien_the_san_pham AS bt 
    ON sp.id = bt.san_pham_id
LEFT JOIN thuong_hieu AS th
    ON sp.MaTH = th.MaTH
LEFT JOIN danh_muc AS dm
    ON sp.danh_muc_id = dm.id
WHERE 1=1";

    $params = [];

    // Apply filters
    if (!empty($filters['brand'])) {
        $sql .= " AND sp.MaTH = ?";
        $params[] = $filters['brand'];
    }
    if (!empty($filters['min_price'])) {
        $sql .= " AND (SELECT MIN(bt2.gia) FROM bien_the_san_pham bt2 WHERE bt2.san_pham_id = sp.id) >= ?";
        $params[] = $filters['min_price'];
    }
    if (!empty($filters['max_price'])) {
        $sql .= " AND (SELECT MIN(bt2.gia) FROM bien_the_san_pham bt2 WHERE bt2.san_pham_id = sp.id) <= ?";
        $params[] = $filters['max_price'];
    }
    if (!empty($filters['category_id'])) {
        $sql .= " AND sp.danh_muc_id = ?";
        $params[] = $filters['category_id'];
    }
    if (!empty($filters['status'])) {
        if ($filters['status'] === 'in_stock') {
            $sql .= " AND (SELECT SUM(bt3.so_luong_ton) FROM bien_the_san_pham bt3 WHERE bt3.san_pham_id = sp.id) > 0";
        } elseif ($filters['status'] === 'out_of_stock') {
            $sql .= " AND (SELECT SUM(bt3.so_luong_ton) FROM bien_the_san_pham bt3 WHERE bt3.san_pham_id = sp.id) <= 0";
        }
    }

    $sql .= " GROUP BY sp.id";
    $sql .= " ORDER BY sp.id DESC";

    // Debug: Log the SQL query and parameters
    error_log("FilterSearch SQL: " . $sql);
    error_log("FilterSearch Params: " . print_r($params, true));

    return $this->db->query($sql, ...$params);
  }

  public function getSearchMetadata($keyword)
  {
      $sql = "SELECT 
                MIN(bt.gia) as min_overall_price,
                MAX(bt.gia) as max_overall_price,
                dm.id as category_id,
                dm.ten_danh_muc,
                COUNT(DISTINCT sp.id) as product_count
              FROM san_pham sp
              LEFT JOIN bien_the_san_pham bt ON sp.id = bt.san_pham_id
              LEFT JOIN danh_muc dm ON sp.danh_muc_id = dm.id
              LEFT JOIN thuong_hieu th ON sp.MaTH = th.MaTH
              WHERE (sp.ten_san_pham LIKE ? OR sp.mo_ta LIKE ? OR th.TenTH LIKE ?)
              GROUP BY dm.id";
      
      $results = $this->db->query($sql, "%$keyword%", "%$keyword%", "%$keyword%");
      
      $min = null;
      $max = null;
      $categories = [];
      
      foreach ($results as $row) {
          if ($min === null || $row['min_overall_price'] < $min) $min = $row['min_overall_price'];
          if ($max === null || $row['max_overall_price'] > $max) $max = $row['max_overall_price'];
          if ($row['category_id']) {
              $categories[] = [
                  'id' => $row['category_id'],
                  'name' => $row['ten_danh_muc'],
                  'count' => $row['product_count']
              ];
          }
      }
      
      $sqlStatus = "SELECT 
                        SUM(CASE WHEN (SELECT SUM(so_luong_ton) FROM bien_the_san_pham WHERE san_pham_id = sp.id) > 0 THEN 1 ELSE 0 END) as in_stock_count,
                        SUM(CASE WHEN (SELECT SUM(so_luong_ton) FROM bien_the_san_pham WHERE san_pham_id = sp.id) <= 0 THEN 1 ELSE 0 END) as out_of_stock_count
                    FROM san_pham sp
                    LEFT JOIN thuong_hieu th ON sp.MaTH = th.MaTH
                    WHERE (sp.ten_san_pham LIKE ? OR sp.mo_ta LIKE ? OR th.TenTH LIKE ?)";
      $statusCounts = $this->db->queryOne($sqlStatus, "%$keyword%", "%$keyword%", "%$keyword%");

      // Lấy danh sách TOÀN BỘ thương hiệu có trong hệ thống
      $sqlBrands = "SELECT 
                        th.MaTH AS brand_id,
                        th.TenTH AS thuong_hieu, 
                        COUNT(sp.id) as global_count 
                    FROM thuong_hieu th
                    LEFT JOIN san_pham sp ON sp.MaTH = th.MaTH
                    WHERE th.TenTH IS NOT NULL AND th.TenTH != ''
                    GROUP BY th.MaTH, th.TenTH
                    ORDER BY th.TenTH ASC";
      $brands = $this->db->query($sqlBrands);

      return [
          'min_price' => $min ?? 0,
          'max_price' => $max ?? 100000000,
          'categories' => $categories,
          'status_counts' => $statusCounts,
          'brands' => $brands
      ];
  }

  public function getSearchMetadataByBrand($brandId)
  {
      // Lấy metadata cho sản phẩm của brand cụ thể
      $sql = "SELECT 
                MIN(bt.gia) as min_overall_price,
                MAX(bt.gia) as max_overall_price,
                dm.id as category_id,
                dm.ten_danh_muc,
                COUNT(DISTINCT sp.id) as product_count
              FROM san_pham sp
              LEFT JOIN bien_the_san_pham bt ON sp.id = bt.san_pham_id
              LEFT JOIN danh_muc dm ON sp.danh_muc_id = dm.id
              WHERE sp.MaTH = ?
              GROUP BY dm.id";
      
      $results = $this->db->query($sql, $brandId);
      
      $min = null;
      $max = null;
      $categories = [];
      
      foreach ($results as $row) {
          if ($min === null || $row['min_overall_price'] < $min) $min = $row['min_overall_price'];
          if ($max === null || $row['max_overall_price'] > $max) $max = $row['max_overall_price'];
          if ($row['category_id']) {
              $categories[] = [
                  'id' => $row['category_id'],
                  'name' => $row['ten_danh_muc'],
                  'count' => $row['product_count']
              ];
          }
      }
      
      // Đếm số lượng tồn kho cho brand này
      $sqlStatus = "SELECT 
                        SUM(CASE WHEN (SELECT SUM(so_luong_ton) FROM bien_the_san_pham WHERE san_pham_id = sp.id) > 0 THEN 1 ELSE 0 END) as in_stock_count,
                        SUM(CASE WHEN (SELECT SUM(so_luong_ton) FROM bien_the_san_pham WHERE san_pham_id = sp.id) <= 0 THEN 1 ELSE 0 END) as out_of_stock_count
                    FROM san_pham sp
                    WHERE sp.MaTH = ?";
      $statusCounts = $this->db->queryOne($sqlStatus, $brandId);

      // Lấy danh sách TOÀN BỘ thương hiệu có trong hệ thống
      $sqlBrands = "SELECT 
                        th.MaTH AS brand_id,
                        th.TenTH AS thuong_hieu, 
                        COUNT(sp.id) as global_count 
                    FROM thuong_hieu th
                    LEFT JOIN san_pham sp ON sp.MaTH = th.MaTH
                    WHERE th.TenTH IS NOT NULL AND th.TenTH != ''
                    GROUP BY th.MaTH, th.TenTH
                    ORDER BY th.TenTH ASC";
      $brands = $this->db->query($sqlBrands);

      return [
          'min_price' => $min ?? 0,
          'max_price' => $max ?? 100000000,
          'categories' => $categories,
          'status_counts' => $statusCounts,
          'brands' => $brands
      ];
  }

  function getRelatedProducts($maTH = null, $excludeId = null)
  {
    $params = [];
    $whereClause = "WHERE 1=1";

    if (!empty($maTH)) {
        $whereClause .= " AND sp.MaTH = ?";
        $params[] = $maTH;
    }
    if (!empty($excludeId)) {
        $whereClause .= " AND sp.id != ?";
        $params[] = $excludeId;
    }

    $sql = "SELECT 
    sp.id AS san_pham_id,
    sp.ten_san_pham,
    sp.mo_ta,
    sp.hinh_anh,
    th.TenTH AS thuong_hieu,
    sp.mat_so,
    sp.kieu_dang,
    sp.phien_ban_dac_biet,
    (
        SELECT bt.gia
        FROM bien_the_san_pham bt
        WHERE bt.san_pham_id = sp.id
        ORDER BY bt.id ASC 
        LIMIT 1
    ) AS gia,
    (
        SELECT bt.gia_giam
        FROM bien_the_san_pham bt
        WHERE bt.san_pham_id = sp.id
        ORDER BY bt.id ASC 
        LIMIT 1
    ) AS gia_giam
FROM san_pham sp
LEFT JOIN thuong_hieu th ON sp.MaTH = th.MaTH
$whereClause
ORDER BY sp.id DESC
LIMIT 6";

    return $this->db->query($sql, ...$params);
  }
  // Lấy 4 sản phẩm Áo bán chạy nhất (category_id = 1)
  public function getBestsellerShirts($limit = 4)
  {
    $sql = "SELECT sp.id AS san_pham_id, sp.ten_san_pham, sp.hinh_anh, th.TenTH AS thuong_hieu,
    SUM(ct.so_luong) AS tong_so_luong_ban, 
    MIN(bt.gia) AS gia_re_nhat, MAX(bt.gia_giam) AS gia_giam_ne
     FROM chi_tiet_don_hang ct JOIN bien_the_san_pham bt
      ON ct.bien_the_id = bt.id JOIN san_pham sp 
      ON bt.san_pham_id = sp.id
      LEFT JOIN thuong_hieu th ON sp.MaTH = th.MaTH
      GROUP BY sp.id, sp.ten_san_pham, sp.hinh_anh, th.TenTH
      ORDER BY tong_so_luong_ban DESC LIMIT $limit";
    return $this->db->query($sql);
  }
  // lấy 4 sản phẩm quần mới nhất
  public function getNewPants($limit = 4)
  {
    $sql = "SELECT sp.id AS san_pham_id, sp.ten_san_pham, sp.hinh_anh, th.TenTH AS thuong_hieu,
    MIN(bt.gia) AS gia_re_nhat, MAX(bt.gia_giam) AS gia_giam_ne
    FROM san_pham sp 
    JOIN bien_the_san_pham bt
    ON bt.san_pham_id = sp.id 
    LEFT JOIN thuong_hieu th ON sp.MaTH = th.MaTH
    WHERE sp.danh_muc_id = 2
    GROUP BY sp.id, sp.ten_san_pham, sp.hinh_anh, th.TenTH
    ORDER BY sp.id DESC LIMIT $limit";
    return $this->db->query($sql);
  }
  // lấy 4 sản phẩm áo mới nhất
  public function getNewShirts($limit = 4)
  {
    $sql = "SELECT sp.id AS san_pham_id, sp.ten_san_pham, sp.hinh_anh, th.TenTH AS thuong_hieu,
    MIN(bt.gia) AS gia_re_nhat, MAX(bt.gia_giam) AS gia_giam_ne
     FROM san_pham sp 
     JOIN bien_the_san_pham bt
      ON bt.san_pham_id = sp.id 
     LEFT JOIN thuong_hieu th ON sp.MaTH = th.MaTH
     WHERE sp.danh_muc_id = 1
      GROUP BY sp.id, sp.ten_san_pham, sp.hinh_anh, th.TenTH
      ORDER BY sp.id DESC LIMIT $limit";
    return $this->db->query($sql);
  }

  private function getCategoryCondition($type)
  {
    switch ($type) {
      case 'men':
      case 'watch_men':
        return "(sp.danh_muc_id = 1 OR (dm.ten_danh_muc IS NOT NULL AND (LOWER(dm.ten_danh_muc) LIKE '%nam%' OR LOWER(dm.ten_danh_muc) LIKE '%men%')))";
      case 'women':
      case 'watch_women':
        return "(sp.danh_muc_id = 2 OR (dm.ten_danh_muc IS NOT NULL AND (LOWER(dm.ten_danh_muc) LIKE '%nu%' OR LOWER(dm.ten_danh_muc) LIKE '%women%')))";
      case 'jewelry':
        return "(sp.danh_muc_id = 3 OR (dm.ten_danh_muc IS NOT NULL AND (LOWER(dm.ten_danh_muc) LIKE '%jewelry%' OR LOWER(dm.ten_danh_muc) LIKE '%trang%')))";
      case 'watch':
      default:
        return "(sp.danh_muc_id IN (1, 2) OR (dm.ten_danh_muc IS NOT NULL AND (LOWER(dm.ten_danh_muc) LIKE '%watch%' OR LOWER(dm.ten_danh_muc) LIKE '%dong%')))";
    }
  }

  private function getCatalogQuery($type)
  {
    $condition = $this->getCategoryCondition($type);

    return "SELECT sp.id AS san_pham_id,
                   sp.ten_san_pham,
                   sp.mo_ta,
                   sp.hinh_anh,
                   sp.trang_thai,
                   sp.created_at,
                   th.TenTH AS thuong_hieu,
                   sp.mat_so,
                   sp.kieu_dang,
                   sp.phien_ban_dac_biet,
                   MIN(CASE WHEN bt.gia_giam > 0 THEN bt.gia_giam ELSE bt.gia END) AS gia,
                   MAX(bt.gia) AS gia_goc,
                   SUM(COALESCE(bt.so_luong_ton, 0)) AS tong_ton
            FROM san_pham sp
            LEFT JOIN bien_the_san_pham bt ON bt.san_pham_id = sp.id
            LEFT JOIN danh_muc dm ON dm.id = sp.danh_muc_id
            LEFT JOIN thuong_hieu th ON sp.MaTH = th.MaTH
            WHERE $condition
            GROUP BY sp.id, sp.ten_san_pham, sp.mo_ta, sp.hinh_anh, sp.trang_thai, sp.created_at, th.TenTH, sp.mat_so, sp.kieu_dang, sp.phien_ban_dac_biet";
  }

  public function getFeaturedProducts($limit = 4)
  {
    $sql = "SELECT sp.id AS san_pham_id,
                   sp.ten_san_pham,
                   sp.hinh_anh,
                   th.TenTH AS thuong_hieu,
                   MIN(CASE WHEN bt.gia_giam > 0 THEN bt.gia_giam ELSE bt.gia END) AS gia
            FROM san_pham sp
            LEFT JOIN bien_the_san_pham bt ON bt.san_pham_id = sp.id
            LEFT JOIN thuong_hieu th ON sp.MaTH = th.MaTH
            GROUP BY sp.id, sp.ten_san_pham, sp.hinh_anh, th.TenTH
            ORDER BY sp.id DESC
            LIMIT " . (int)$limit;
    return $this->db->query($sql);
  }

  public function getCatalogProducts($type = 'watch', $limit = null, $offset = 0)
  {
    $sql = $this->getCatalogQuery($type) . " ORDER BY sp.id DESC";

    if ($limit !== null) {
      $sql .= " LIMIT " . (int)$limit . " OFFSET " . (int)$offset;
    }

    return $this->db->query($sql);
  }

  public function countCatalogProducts($type = 'watch')
  {
    $sql = "SELECT COUNT(*) AS total FROM (" . $this->getCatalogQuery($type) . ") AS catalog_products";
    $result = $this->db->queryOne($sql);
    return (int)($result['total'] ?? 0);
  }

  public function getLatestCatalogProducts($type = 'watch', $limit = 4)
  {
    $sql = $this->getCatalogQuery($type) . " ORDER BY sp.id DESC LIMIT " . (int)$limit;
    return $this->db->query($sql);
  }

  public function getAffordableCatalogProducts($type = 'watch', $limit = 4)
  {
    $sql = $this->getCatalogQuery($type) . " ORDER BY gia ASC, sp.id DESC LIMIT " . (int)$limit;
    return $this->db->query($sql);
  }

  public function countWatches($type = 'watch')
  {
    return $this->countCatalogProducts($type);
  }

  public function getWatches($type = 'watch', $limit = null, $offset = 0)
  {
    return $this->getCatalogProducts($type, $limit, $offset);
  }

  public function getNewWatches($type = 'watch', $limit = 4)
  {
    return $this->getLatestCatalogProducts($type, $limit);
  }

  public function getCheapWatches($type = 'watch', $limit = 4)
  {
    return $this->getAffordableCatalogProducts($type, $limit);
  }

  public function countJewelry()
  {
    return $this->countCatalogProducts('jewelry');
  }

  public function getJewelry($limit = null, $offset = 0)
  {
    return $this->getCatalogProducts('jewelry', $limit, $offset);
  }

  public function getNewJewelry($limit = 4)
  {
    return $this->getLatestCatalogProducts('jewelry', $limit);
  }

  public function getJewelryOnlyProducts($limit = 8)
  {
    return $this->getJewelryOnlyCatalogProducts($limit, 0);
  }

  public function getLeatherAccessoryProducts($limit = 8)
  {
    return $this->getLeatherAccessoryCatalogProducts($limit, 0);
  }

  private function getJewelryOnlyFilter()
  {
    return "LOWER(ten_san_pham) NOT LIKE '%vi da%'
            AND LOWER(ten_san_pham) NOT LIKE '%day da%'
            AND LOWER(ten_san_pham) NOT LIKE '%hirsch%'
            AND LOWER(ten_san_pham) NOT LIKE '%masamu%'
            AND LOWER(mo_ta) NOT LIKE '%vi da%'
            AND LOWER(mo_ta) NOT LIKE '%day da%'";
  }

  private function getLeatherAccessoryFilter()
  {
    return "(LOWER(ten_san_pham) LIKE '%vi da%'
            OR LOWER(ten_san_pham) LIKE '%day da%'
            OR LOWER(ten_san_pham) LIKE '%hirsch%'
            OR LOWER(ten_san_pham) LIKE '%masamu%'
            OR LOWER(mo_ta) LIKE '%vi da%'
            OR LOWER(mo_ta) LIKE '%day da%')";
  }

  private function getFilteredJewelryCatalog($filter, $limit = null, $offset = 0, $orderBy = 'san_pham_id DESC')
  {
    $sql = "SELECT *
            FROM (" . $this->getCatalogQuery('jewelry') . ") AS catalog_products
            WHERE " . $filter . "
            ORDER BY " . $orderBy;

    if ($limit !== null) {
      $sql .= " LIMIT " . (int)$limit . " OFFSET " . (int)$offset;
    }

    return $sql;
  }

  public function countJewelryOnlyProducts()
  {
    $sql = "SELECT COUNT(*) AS total
            FROM (" . $this->getCatalogQuery('jewelry') . ") AS catalog_products
            WHERE " . $this->getJewelryOnlyFilter();
    $result = $this->db->queryOne($sql);
    return (int)($result['total'] ?? 0);
  }

  public function getJewelryOnlyCatalogProducts($limit = null, $offset = 0)
  {
    return $this->db->query($this->getFilteredJewelryCatalog($this->getJewelryOnlyFilter(), $limit, $offset));
  }

  public function getLatestJewelryOnlyProducts($limit = 4)
  {
    return $this->db->query($this->getFilteredJewelryCatalog($this->getJewelryOnlyFilter(), $limit, 0));
  }

  public function getAffordableJewelryOnlyProducts($limit = 4)
  {
    return $this->db->query($this->getFilteredJewelryCatalog($this->getJewelryOnlyFilter(), $limit, 0, 'gia ASC, san_pham_id DESC'));
  }

  public function countLeatherAccessoryProducts()
  {
    $sql = "SELECT COUNT(*) AS total
            FROM (" . $this->getCatalogQuery('jewelry') . ") AS catalog_products
            WHERE " . $this->getLeatherAccessoryFilter();
    $result = $this->db->queryOne($sql);
    return (int)($result['total'] ?? 0);
  }

  public function getLeatherAccessoryCatalogProducts($limit = null, $offset = 0)
  {
    return $this->db->query($this->getFilteredJewelryCatalog($this->getLeatherAccessoryFilter(), $limit, $offset));
  }

  public function getLatestLeatherAccessoryProducts($limit = 4)
  {
    return $this->db->query($this->getFilteredJewelryCatalog($this->getLeatherAccessoryFilter(), $limit, 0));
  }

  public function getAffordableLeatherAccessoryProducts($limit = 4)
  {
    return $this->db->query($this->getFilteredJewelryCatalog($this->getLeatherAccessoryFilter(), $limit, 0, 'gia ASC, san_pham_id DESC'));
  }

  public function getAllProducts()
  {
    $sql = "SELECT sp.*, dm.ten_danh_muc, sp.gia AS gia_chinh, MIN(b.gia) AS gia_min,
            COUNT(DISTINCT b.id) AS so_bien_the,
            COUNT(DISTINCT ms.id) AS so_mau_sac
    FROM san_pham sp
    LEFT JOIN danh_muc dm ON sp.danh_muc_id = dm.id
    LEFT JOIN bien_the_san_pham b ON b.san_pham_id = sp.id
    LEFT JOIN mau_sac_san_pham ms ON ms.san_pham_id = sp.id
    GROUP BY sp.id
    ORDER BY sp.id DESC";
    return $this->db->query($sql);
  }

  public function getProductById($id)
  {
    $sql = "SELECT * FROM san_pham WHERE id=?";
    return $this->db->queryOne($sql, $id);
  }

  public function getAllCategories()
  {
    $sql = "SELECT * FROM danh_muc ORDER BY id DESC";
    return $this->db->query($sql);
  }
  public function addProduct($data)
  {
    $sql = "INSERT INTO san_pham (ten_san_pham, danh_muc_id, hinh_anh, mo_ta, trang_thai, MaTH, mat_so, kieu_dang, phien_ban_dac_biet)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
    ";
    return $this->db->insert($sql, $data['ten_san_pham'], $data['danh_muc_id'], $data['hinh_anh'], $data['mo_ta'], $data['trang_thai'], $data['thuong_hieu'] ?? null, $data['mat_so'] ?? null, $data['kieu_dang'] ?? null, $data['phien_ban_dac_biet'] ?? null);
  }

  public function updateProduct($id, $ten_san_pham, $danh_muc_id, $hinh_anh, $mo_ta, $trang_thai, $thuong_hieu = null, $mat_so = null, $kieu_dang = null, $phien_ban_dac_biet = null)
  {
    $sql = "UPDATE san_pham SET 
            ten_san_pham=?,
            danh_muc_id=?,
            hinh_anh=?,
            mo_ta=?,
            trang_thai=?,
            MaTH=?,
            mat_so=?,
            kieu_dang=?,
            phien_ban_dac_biet=?
        WHERE id=?
    ";
    return $this->db->update($sql, $ten_san_pham, $danh_muc_id, $hinh_anh, $mo_ta, $trang_thai, $thuong_hieu, $mat_so, $kieu_dang, $phien_ban_dac_biet, $id);
  }
  public function deleteProduct($id)
  {
    $sql = "DELETE FROM san_pham WHERE id = ?";
    return $this->db->delete($sql, $id);
  }

  // Lấy số lượng tồn kho của biến thể
  public function getVariantStock($varian_id)
  {
    $sql = "SELECT so_luong_ton FROM bien_the_san_pham WHERE id = ?";
    $result = $this->db->queryOne($sql, $varian_id);
    return $result ? (int)($result['so_luong_ton'] ?? 0) : 0;
  }

  // Kiểm tra số lượng tồn kho có đủ không
  public function checkStockAvailable($varian_id, $quantity)
  {
    $stock = $this->getVariantStock($varian_id);
    return $stock >= $quantity;
  }

  // Trừ số lượng tồn kho khi đặt hàng
  public function decreaseStock($varian_id, $quantity)
  {
    $sql = "UPDATE bien_the_san_pham SET so_luong_ton = GREATEST(0, so_luong_ton - ?) WHERE id = ?";
    return $this->db->update($sql, $quantity, $varian_id);
  }

  // Cộng lại số lượng tồn kho (khi hủy đơn hàng)
  public function increaseStock($varian_id, $quantity)
  {
    $sql = "UPDATE bien_the_san_pham SET so_luong_ton = so_luong_ton + ? WHERE id = ?";
    return $this->db->update($sql, $quantity, $varian_id);
  }

  // ========== QUẢN LÝ BIẾN THỂ (VARIANT) ==========
  
  // Thêm biến thể mới
  public function addVariant($san_pham_id, $kich_co, $gia, $gia_giam = null, $so_luong_ton = 0)
  {
    $sql = "INSERT INTO bien_the_san_pham (san_pham_id, kich_co, gia, gia_giam, so_luong_ton) 
            VALUES (?, ?, ?, ?, ?)";
    return $this->db->insert($sql, $san_pham_id, $kich_co, $gia, $gia_giam, $so_luong_ton);
  }

  // Cập nhật biến thể
  public function updateVariant($id, $kich_co, $gia, $gia_giam = null, $so_luong_ton = 0)
  {
    $sql = "UPDATE bien_the_san_pham SET 
            kich_co = ?,
            gia = ?,
            gia_giam = ?,
            so_luong_ton = ?
            WHERE id = ?";
    return $this->db->update($sql, $kich_co, $gia, $gia_giam, $so_luong_ton, $id);
  }

  // Xóa biến thể
  public function deleteVariant($id)
  {
    $sql = "DELETE FROM bien_the_san_pham WHERE id = ?";
    return $this->db->delete($sql, $id);
  }

  // ========== QUẢN LÝ MÀU SẮC ==========
  
  // Thêm màu sắc mới
  public function addColor($san_pham_id, $ten_mau, $ma_mau = null, $hinh_anh_mau = null)
  {
    $sql = "INSERT INTO mau_sac_san_pham (san_pham_id, ten_mau, ma_mau, hinh_anh_mau) 
            VALUES (?, ?, ?, ?)";
    return $this->db->insert($sql, $san_pham_id, $ten_mau, $ma_mau, $hinh_anh_mau);
  }

  // Cập nhật màu sắc
  public function updateColor($id, $ten_mau, $ma_mau = null, $hinh_anh_mau = null)
  {
    $sql = "UPDATE mau_sac_san_pham SET 
            ten_mau = ?,
            ma_mau = ?,
            hinh_anh_mau = ?
            WHERE id = ?";
    return $this->db->update($sql, $ten_mau, $ma_mau, $hinh_anh_mau, $id);
  }

  // Xóa màu sắc
  public function deleteColor($id)
  {
    $sql = "DELETE FROM mau_sac_san_pham WHERE id = ?";
    return $this->db->delete($sql, $id);
  }
}
