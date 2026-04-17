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

  function search($keyword)
  {
    $sql = "SELECT 
    sp.*, 
    MIN(bt.gia) AS gia_re_nhat, 
    MAX(bt.gia_giam) AS gia_giam_ne
FROM san_pham AS sp
LEFT JOIN bien_the_san_pham AS bt 
    ON sp.id = bt.san_pham_id
WHERE sp.ten_san_pham LIKE '%$keyword%'
GROUP BY sp.id;
";
    return $this->db->query($sql);
  }
  function getRelatedProducts($limit = 4)
  {
    $sql = "SELECT 
    sp.id AS san_pham_id,
    sp.ten_san_pham,
    sp.mo_ta,
    sp.hinh_anh,

    -- Lấy 1 biến thể (giá)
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
    ) AS gia_giam,
    -- Lấy 1 màu (kèm hình ảnh)
    (
        SELECT ms.ten_mau
        FROM mau_sac_san_pham ms
        WHERE ms.san_pham_id = sp.id
        ORDER BY ms.id ASC
        LIMIT 1
    ) AS mau,

    (
        SELECT ms.hinh_anh_mau
        FROM mau_sac_san_pham ms
        WHERE ms.san_pham_id = sp.id
        ORDER BY ms.id ASC
        LIMIT 1
    ) AS hinh_anh

FROM san_pham sp
ORDER BY sp.id DESC
LIMIT " . (int)$limit . ";
";
    return $this->db->query($sql);
  }
  // Lấy 4 sản phẩm Áo bán chạy nhất (category_id = 1)
  public function getBestsellerShirts($limit = 4)
  {
    $sql = "SELECT sp.id AS san_pham_id, sp.ten_san_pham, sp.hinh_anh, 
    SUM(ct.so_luong) AS tong_so_luong_ban, 
    MIN(bt.gia) AS gia_re_nhat, MAX(bt.gia_giam) AS gia_giam_ne
     FROM chi_tiet_don_hang ct JOIN bien_the_san_pham bt
      ON ct.bien_the_id = bt.id JOIN san_pham sp 
      ON bt.san_pham_id = sp.id
      GROUP BY sp.id, sp.ten_san_pham, sp.hinh_anh
      ORDER BY tong_so_luong_ban DESC LIMIT $limit";
    return $this->db->query($sql);
  }
  // lấy 4 sản phẩm quần mới nhất
  public function getNewPants($limit = 4)
  {
    $sql = "SELECT sp.id AS san_pham_id, sp.ten_san_pham, sp.hinh_anh, 
    MIN(bt.gia) AS gia_re_nhat, MAX(bt.gia_giam) AS gia_giam_ne
    FROM san_pham sp 
    JOIN bien_the_san_pham bt
    ON bt.san_pham_id = sp.id 
    WHERE sp.danh_muc_id = 2
    GROUP BY sp.id, sp.ten_san_pham, sp.hinh_anh
    ORDER BY sp.id DESC LIMIT $limit";
    return $this->db->query($sql);
  }
  // lấy 4 sản phẩm áo mới nhất
  public function getNewShirts($limit = 4)
  {
    $sql = "SELECT sp.id AS san_pham_id, sp.ten_san_pham, sp.hinh_anh, 
    MIN(bt.gia) AS gia_re_nhat, MAX(bt.gia_giam) AS gia_giam_ne
     FROM san_pham sp 
     JOIN bien_the_san_pham bt
      ON bt.san_pham_id = sp.id 
      WHERE sp.danh_muc_id = 1
       GROUP BY sp.id, sp.ten_san_pham, sp.hinh_anh
        ORDER BY sp.id DESC LIMIT $limit";
    return $this->db->query($sql);
  }

  private function getCategoryCondition($type)
  {
    switch ($type) {
      case 'couple':
      case 'watch_couple':
        return "(sp.danh_muc_id = 4 OR (dm.ten_danh_muc IS NOT NULL AND (LOWER(dm.ten_danh_muc) LIKE '%doi%' OR LOWER(dm.ten_danh_muc) LIKE '%couple%')))";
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

  public function seedCoupleProductsIfNeeded()
  {
    try {
      $category = $this->db->queryOne("SELECT id FROM danh_muc WHERE id = 4 LIMIT 1");
      if (!$category) {
        $this->db->insert(
          "INSERT INTO danh_muc (id, ten_danh_muc, hinh_anh, mo_ta) VALUES (4, ?, ?, ?)",
          "Đồng hồ đôi",
          "bannercapdoi.jpg",
          "Bộ sưu tập đồng hồ đôi dành cho cặp đôi: quà tặng kỷ niệm, thiết kế đồng điệu, hỗ trợ trả góp."
        );
      }

      $existing = $this->db->queryOne("SELECT COUNT(*) AS total FROM san_pham WHERE danh_muc_id = 4");
      if (((int)($existing['total'] ?? 0)) > 0) {
        return true;
      }

      $products = [
        [
          'name' => 'Casio Cặp Đôi Classic Steel',
          'image' => 'casiodoi(1).jpg',
          'desc' => 'Đồng hồ đôi Casio thiết kế tối giản, dễ phối đồ. Dây kim loại, máy Quartz (pin), kính Mineral, chống nước 5ATM. Hỗ trợ trả góp 0% qua thẻ tín dụng.',
          'price' => 5890000,
          'stock' => 12,
          'colors' => [
            ['Nam', '#111111', 'casiodoinam(1).jpg'],
            ['Nữ', '#E5E7EB', 'casiodoinu(1).jpg'],
          ],
        ],
        [
          'name' => 'Casio Cặp Đôi Retro Square',
          'image' => 'casiodoi(2).jpg',
          'desc' => 'Đồng hồ đôi Casio phong cách retro mặt vuông. Dây kim loại, Quartz, kính Mineral, chống nước 5ATM. Phù hợp làm quà tặng kỷ niệm.',
          'price' => 6290000,
          'stock' => 10,
          'colors' => [
            ['Nam', '#111111', 'casiodoinam(2).jpg'],
            ['Nữ', '#E5E7EB', 'casiodoinu(2).jpg'],
          ],
        ],
        [
          'name' => 'Casio Cặp Đôi Elegant Two Tone',
          'image' => 'casiodoi(3).jpg',
          'desc' => 'Đồng hồ đôi Casio phối màu 2 tone. Dây kim loại, Quartz, kính Mineral, chống nước 5ATM. Tặng kèm hộp quà theo chương trình.',
          'price' => 6990000,
          'stock' => 9,
          'colors' => [
            ['Nam', '#111111', 'casiodoinam(3).jpg'],
            ['Nữ', '#E5E7EB', 'casiodoinu(3).jpg'],
          ],
        ],
        [
          'name' => 'Casio Cặp Đôi Minimal Dial',
          'image' => 'casiodoi(4).jpg',
          'desc' => 'Đồng hồ đôi Casio mặt số tối giản, hợp đi làm và đi chơi. Dây kim loại, Quartz, kính Mineral, chống nước 5ATM.',
          'price' => 5490000,
          'stock' => 14,
          'colors' => [
            ['Nam', '#111111', 'casiodoinam(4).jpg'],
            ['Nữ', '#E5E7EB', 'casiodoinu(4).jpg'],
          ],
        ],
        [
          'name' => 'Casio Cặp Đôi Classic Leather',
          'image' => 'casiodoi(5).jpg',
          'desc' => 'Đồng hồ đôi Casio dây da thanh lịch. Máy Quartz, kính Mineral, chống nước 3ATM. Phù hợp quà tặng đôi.',
          'price' => 4890000,
          'stock' => 16,
          'colors' => [
            ['Nam', '#111111', 'casiodoinam(5).jpg'],
            ['Nữ', '#E5E7EB', 'casiodoinu(5).jpg'],
          ],
        ],
        [
          'name' => 'KOI Cặp Đôi Noble Pearl',
          'image' => 'KOIdoi(1).jpg',
          'desc' => 'Đồng hồ đôi KOI phong cách sang nhẹ. Dây kim loại, Quartz, kính Sapphire, chống nước 5ATM. Hỗ trợ trả góp qua thẻ.',
          'price' => 8990000,
          'stock' => 8,
          'colors' => [
            ['Nam', '#111111', 'KOIdoinam(1).jpg'],
            ['Nữ', '#E5E7EB', 'KOIdoinu(1).jpg'],
          ],
        ],
        [
          'name' => 'KOI Cặp Đôi Moonphase Edition',
          'image' => 'KOIdoi(2).jpg',
          'desc' => 'Đồng hồ đôi KOI phiên bản moonphase. Dây kim loại, Quartz, kính Sapphire, chống nước 5ATM. Thiết kế đồng điệu cho cặp đôi.',
          'price' => 9690000,
          'stock' => 7,
          'colors' => [
            ['Nam', '#111111', 'KOIdoinam(2).jpg'],
            ['Nữ', '#E5E7EB', 'KOIdoinu(2).jpg'],
          ],
        ],
        [
          'name' => 'KOI Cặp Đôi Two Tone Gold',
          'image' => 'KOIdoi(3).jpg',
          'desc' => 'Đồng hồ đôi KOI phối vàng sang trọng. Dây kim loại, Quartz, kính Sapphire, chống nước 5ATM.',
          'price' => 10390000,
          'stock' => 6,
          'colors' => [
            ['Nam', '#111111', 'KOIdoinam(3).jpg'],
            ['Nữ', '#E5E7EB', 'KOIdoinu(3).jpg'],
          ],
        ],
        [
          'name' => 'KOI Cặp Đôi Classic Silver',
          'image' => 'KOIdoi(4).jpg',
          'desc' => 'Đồng hồ đôi KOI tone bạc thanh lịch. Dây kim loại, Quartz, kính Sapphire, chống nước 5ATM. Phù hợp quà tặng dịp kỷ niệm.',
          'price' => 8290000,
          'stock' => 10,
          'colors' => [
            ['Nam', '#111111', 'KOIdoinam(4).jpg'],
            ['Nữ', '#E5E7EB', 'KOIdoinu(4).jpg'],
          ],
        ],
        [
          'name' => 'KOI Cặp Đôi Rose Gold',
          'image' => 'KOIdoi(5).jpg',
          'desc' => 'Đồng hồ đôi KOI tone vàng hồng sang nhẹ. Dây kim loại, Quartz, kính Sapphire, chống nước 5ATM. Hỗ trợ trả góp 0%.',
          'price' => 10990000,
          'stock' => 5,
          'colors' => [
            ['Nam', '#111111', 'KOIdoinam(5).jpg'],
            ['Nữ', '#E5E7EB', 'KOIdoinu(5).jpg'],
          ],
        ],
        [
          'name' => 'Titoni Cặp Đôi Airmaster Silver',
          'image' => 'titonidoi(1).jpg',
          'desc' => 'Đồng hồ đôi Titoni cao cấp. Máy Automatic (tự động), kính Sapphire, chống nước 5ATM. Thiết kế Thụy Sỹ sang trọng cho cặp đôi.',
          'price' => 73900000,
          'stock' => 3,
          'colors' => [
            ['Nam', '#111111', 'titonidoinam(1).jpg'],
            ['Nữ', '#E5E7EB', 'titonidoinu(1).jpg'],
          ],
        ],
        [
          'name' => 'Titoni Cặp Đôi Heritage Gold',
          'image' => 'titonidoi(2).jpg',
          'desc' => 'Đồng hồ đôi Titoni phối vàng sang trọng. Automatic, kính Sapphire, chống nước 5ATM. Hỗ trợ trả góp qua thẻ tín dụng.',
          'price' => 88900000,
          'stock' => 2,
          'colors' => [
            ['Nam', '#111111', 'titonidoinam(2).jpg'],
            ['Nữ', '#E5E7EB', 'titonidoinu(2).jpg'],
          ],
        ],
        [
          'name' => 'Titoni Cặp Đôi Airmaster Blue',
          'image' => 'titonidoi(3).jpg',
          'desc' => 'Đồng hồ đôi Titoni mặt xanh. Automatic, kính Sapphire, chống nước 5ATM. Phù hợp quà tặng cưới và kỷ niệm.',
          'price' => 79900000,
          'stock' => 2,
          'colors' => [
            ['Nam', '#111111', 'titonidoinam(3).jpg'],
            ['Nữ', '#E5E7EB', 'titonidoinu(3).jpg'],
          ],
        ],
        [
          'name' => 'Titoni Cặp Đôi Classic Black',
          'image' => 'titonidoi(4).jpg',
          'desc' => 'Đồng hồ đôi Titoni mặt đen sang trọng. Automatic, kính Sapphire, chống nước 5ATM. Bảo hành theo tiêu chuẩn hãng.',
          'price' => 85900000,
          'stock' => 2,
          'colors' => [
            ['Nam', '#111111', 'titonidoinam(4).jpg'],
            ['Nữ', '#E5E7EB', 'titonidoinu(4).jpg'],
          ],
        ],
      ];

      foreach ($products as $p) {
        $productId = $this->db->insert(
          "INSERT INTO san_pham (ten_san_pham, danh_muc_id, hinh_anh, mo_ta, trang_thai) VALUES (?, 4, ?, ?, 'Con hang')",
          $p['name'],
          $p['image'],
          $p['desc']
        );

        if (!$productId) {
          continue;
        }

        $this->db->insert(
          "INSERT INTO bien_the_san_pham (san_pham_id, kich_co, gia, gia_giam, so_luong_ton) VALUES (?, 'Cặp đôi', ?, 0, ?)",
          (int)$productId,
          (float)$p['price'],
          (int)$p['stock']
        );

        foreach (($p['colors'] ?? []) as $color) {
          $this->db->insert(
            "INSERT INTO mau_sac_san_pham (san_pham_id, ten_mau, ma_mau, hinh_anh_mau) VALUES (?, ?, ?, ?)",
            (int)$productId,
            (string)($color[0] ?? 'Màu'),
            (string)($color[1] ?? null),
            (string)($color[2] ?? null)
          );
        }
      }

      return true;
    } catch (Throwable $e) {
      return false;
    }
  }

  public function seedImageCatalogIfNeeded($maxSeed = 600)
  {
    try {
      $countRow = $this->db->queryOne("SELECT COUNT(*) AS total FROM san_pham");
      $totalProducts = (int)($countRow['total'] ?? 0);

      if ($totalProducts >= 250) {
        return true;
      }

      $imgDir = realpath(__DIR__ . '/../public/img');
      if (!$imgDir || !is_dir($imgDir)) {
        return false;
      }

      $existing = [];
      foreach ($this->db->query("SELECT hinh_anh FROM san_pham") as $row) {
        $img = strtolower((string)($row['hinh_anh'] ?? ''));
        if ($img !== '') {
          $existing[$img] = true;
        }
      }
      foreach ($this->db->query("SELECT hinh_anh_mau FROM mau_sac_san_pham") as $row) {
        $img = strtolower((string)($row['hinh_anh_mau'] ?? ''));
        if ($img !== '') {
          $existing[$img] = true;
        }
      }

      // Ensure couple category exists (id=4)
      $category = $this->db->queryOne("SELECT id FROM danh_muc WHERE id = 4 LIMIT 1");
      if (!$category) {
        $this->db->insert(
          "INSERT INTO danh_muc (id, ten_danh_muc, hinh_anh, mo_ta) VALUES (4, ?, ?, ?)",
          "Dong ho doi",
          "bannercapdoi.jpg",
          "Bo suu tap dong ho doi danh cho cap doi, qua tang ky niem va thoi trang dong dieu."
        );
      }

      $files = array_values(array_filter(scandir($imgDir), function ($name) {
        return is_string($name) && $name !== '.' && $name !== '..';
      }));

      $ignoreExact = [
        'facebook.png',
        'momo.png',
        'zalopay.png',
        'ig.jpg',
        'tiktok.jpg',
        'zalo.jpg',
        'ytb.jpg',
        'shopee.jpg',
        'lazada.jpg',
        'techcom.jpg',
        'chinhsachdoitra.png',
        'dichvu1.png',
        'dichvu2.png',
        'dichvu3.png',
      ];

      $ignorePrefix = [
        'banner',
        'bst',
        'logo_',
        'newbst',
      ];

      $seeded = 0;

      // Seed couple products first (use doinam/doinu as colors when available)
      foreach ($files as $file) {
        if ($seeded >= (int)$maxSeed) {
          break;
        }

        if (!preg_match('/^(casio|koi|titoni)doi\\((\\d+)\\)\\.jpg$/i', $file, $m)) {
          continue;
        }

        $lower = strtolower($file);
        if (isset($existing[$lower])) {
          continue;
        }

        $brand = strtoupper($m[1]);
        $index = (int)$m[2];

        $price = $this->buildSeedPrice($file, 5000000, 14000000);
        $stock = $this->buildSeedStock($file, 6, 20);

        $productId = $this->db->insert(
          "INSERT INTO san_pham (ten_san_pham, danh_muc_id, hinh_anh, mo_ta, trang_thai) VALUES (?, 4, ?, ?, 'Con hang')",
          "{$brand} Cap doi {$index}",
          $file,
          "San pham cap doi seed tu anh {$file}."
        );

        if (!$productId) {
          continue;
        }

        $this->db->insert(
          "INSERT INTO bien_the_san_pham (san_pham_id, kich_co, gia, gia_giam, so_luong_ton) VALUES (?, 'Cap doi', ?, 0, ?)",
          (int)$productId,
          (float)$price,
          (int)$stock
        );

        $male = "{$m[1]}doinam({$index}).jpg";
        $female = "{$m[1]}doinu({$index}).jpg";
        $maleExists = in_array($male, $files, true);
        $femaleExists = in_array($female, $files, true);

        if ($maleExists) {
          $this->db->insert(
            "INSERT INTO mau_sac_san_pham (san_pham_id, ten_mau, ma_mau, hinh_anh_mau) VALUES (?, ?, ?, ?)",
            (int)$productId,
            "Nam",
            "#111111",
            $male
          );
          $existing[strtolower($male)] = true;
        }

        if ($femaleExists) {
          $this->db->insert(
            "INSERT INTO mau_sac_san_pham (san_pham_id, ten_mau, ma_mau, hinh_anh_mau) VALUES (?, ?, ?, ?)",
            (int)$productId,
            "Nu",
            "#E5E7EB",
            $female
          );
          $existing[strtolower($female)] = true;
        }

        if (!$maleExists && !$femaleExists) {
          $this->db->insert(
            "INSERT INTO mau_sac_san_pham (san_pham_id, ten_mau, ma_mau, hinh_anh_mau) VALUES (?, ?, ?, ?)",
            (int)$productId,
            "Mac dinh",
            null,
            $file
          );
        }

        $existing[$lower] = true;
        $seeded++;
      }

      foreach ($files as $file) {
        if ($seeded >= (int)$maxSeed) {
          break;
        }

        $lower = strtolower($file);

        if (isset($existing[$lower])) {
          continue;
        }

        if (in_array($lower, $ignoreExact, true)) {
          continue;
        }

        if (!preg_match('/\\.(jpg|png)$/i', $file)) {
          continue;
        }

        $skip = false;
        foreach ($ignorePrefix as $prefix) {
          if (str_starts_with($lower, $prefix)) {
            $skip = true;
            break;
          }
        }
        if ($skip) {
          continue;
        }

        // doinam/doinu are colors for couple products, not standalone products
        if (preg_match('/^(casio|koi|titoni)doin(am|u)\\(\\d+\\)\\.jpg$/i', $file)) {
          continue;
        }

        // Only seed known catalog-like assets (avoid policy/utility images)
        if (!preg_match('/^(casio|citizen|seiko|orient|longines|doxa|fossil|g-shock|koi|titoni|certina|dw|mathey|saga|pnj|doji|sjc|hirsch|masamu|soko)/i', $file)) {
          continue;
        }

        $categoryId = $this->guessSeedCategoryId($file);
        $productName = $this->buildSeedProductName($file, $categoryId);
        $desc = $this->buildSeedProductDescription($file, $categoryId, $productName);

        [$priceMin, $priceMax] = $this->guessSeedPriceRange($file, $categoryId, $productName);
        $price = $this->buildSeedPrice($file, $priceMin, $priceMax);
        $stock = $this->buildSeedStock($file, 6, 30);
        $size = $this->guessSeedVariantSize($categoryId, $productName);

        $productId = $this->db->insert(
          "INSERT INTO san_pham (ten_san_pham, danh_muc_id, hinh_anh, mo_ta, trang_thai) VALUES (?, ?, ?, ?, 'Con hang')",
          $productName,
          (int)$categoryId,
          $file,
          $desc
        );

        if (!$productId) {
          continue;
        }

        $this->db->insert(
          "INSERT INTO bien_the_san_pham (san_pham_id, kich_co, gia, gia_giam, so_luong_ton) VALUES (?, ?, ?, 0, ?)",
          (int)$productId,
          $size,
          (float)$price,
          (int)$stock
        );

        $this->db->insert(
          "INSERT INTO mau_sac_san_pham (san_pham_id, ten_mau, ma_mau, hinh_anh_mau) VALUES (?, ?, ?, ?)",
          (int)$productId,
          "Mac dinh",
          null,
          $file
        );

        $existing[$lower] = true;
        $seeded++;
      }

      return true;
    } catch (Throwable $e) {
      return false;
    }
  }

  private function guessSeedCategoryId($file)
  {
    $lower = strtolower($file);

    if (preg_match('/^(casio|koi|titoni)doi\\(\\d+\\)\\.jpg$/i', $file)) {
      return 4;
    }

    if (preg_match('/^(casionu|citizennu|doxanu|fossilnu|koinu|longinesnu|seikonu|dwno?u|titoninu|saganu)\\(\\d+\\)\\.jpg$/i', $file)) {
      return 2;
    }

    if (preg_match('/^(dwday|dwnhan|dwvong|dwbongtai|dwmatday|doji|sjc|pnj|saga(day|nhan|bongtai)?|soko|hirsch|masamu)/i', $lower)) {
      return 3;
    }

    return 1;
  }

  private function buildSeedProductName($file, $categoryId)
  {
    $lower = strtolower($file);
    $base = preg_replace('/\\.(jpg|png)$/i', '', $file);

    $index = null;
    if (preg_match('/\\((\\d+)\\)$/', $base, $m)) {
      $index = (int)$m[1];
    }

    if ($categoryId === 3) {
      if (str_starts_with($lower, 'hirsch')) {
        return 'Hirsch Day da ' . ($index ?? 1);
      }
      if (str_starts_with($lower, 'masamuvi')) {
        return 'Masamu Vi da ' . ($index ?? 1);
      }
      if (str_starts_with($lower, 'masamu')) {
        return 'Masamu Day da ' . ($index ?? 1);
      }
    }

    $human = str_replace(['_', '-', '(', ')'], [' ', ' ', ' ', ''], $base);
    $human = preg_replace('/\\s+/', ' ', trim($human));

    if ($categoryId === 2) {
      return $human . ' (Nu)';
    }

    if ($categoryId === 4) {
      return $human . ' (Cap doi)';
    }

    return $human;
  }

  private function buildSeedProductDescription($file, $categoryId, $productName)
  {
    $lower = strtolower($productName);

    if ($categoryId === 3) {
      if (str_contains($lower, 'vi da')) {
        return "Vi da / phu kien da seed tu anh {$file}.";
      }
      if (str_contains($lower, 'day da')) {
        return "Day da / phu kien da seed tu anh {$file}.";
      }
      if (str_contains($lower, 'hirsch') || str_contains($lower, 'masamu')) {
        return "Day da / phu kien da seed tu anh {$file}.";
      }
      return "Trang suc seed tu anh {$file}.";
    }

    if ($categoryId === 4) {
      return "Dong ho cap doi seed tu anh {$file}.";
    }

    if ($categoryId === 2) {
      return "Dong ho nu seed tu anh {$file}.";
    }

    return "Dong ho nam seed tu anh {$file}.";
  }

  private function guessSeedPriceRange($file, $categoryId, $productName)
  {
    $lowerFile = strtolower($file);
    $lowerName = strtolower($productName);

    if ($categoryId === 4) {
      return [5000000, 14000000];
    }

    if ($categoryId === 3) {
      if (str_contains($lowerName, 'vi da') || str_contains($lowerName, 'day da') || str_contains($lowerName, 'hirsch') || str_contains($lowerName, 'masamu')) {
        return [300000, 2500000];
      }
      return [1200000, 25000000];
    }

    if (str_starts_with($lowerFile, 'casio') || str_starts_with($lowerFile, 'g-shock')) {
      return [1500000, 6500000];
    }

    if (str_starts_with($lowerFile, 'titoni') || str_starts_with($lowerFile, 'longines')) {
      return [9000000, 65000000];
    }

    if (str_starts_with($lowerFile, 'citizen') || str_starts_with($lowerFile, 'seiko') || str_starts_with($lowerFile, 'orient') || str_starts_with($lowerFile, 'doxa') || str_starts_with($lowerFile, 'certina') || str_starts_with($lowerFile, 'fossil')) {
      return [3500000, 18000000];
    }

    if (str_starts_with($lowerFile, 'koi') || str_starts_with($lowerFile, 'mathey') || str_starts_with($lowerFile, 'saga') || str_starts_with($lowerFile, 'dw')) {
      return [3000000, 17000000];
    }

    return [3000000, 15000000];
  }

  private function guessSeedVariantSize($categoryId, $productName)
  {
    $lower = strtolower($productName);

    if ($categoryId === 3) {
      return 'Free size';
    }

    if ($categoryId === 4) {
      return 'Cap doi';
    }

    if (str_contains($lower, '(nu)')) {
      return '30mm';
    }

    return '40mm';
  }

  private function buildSeedPrice($seed, $min, $max)
  {
    $min = max(0, (int)$min);
    $max = max($min, (int)$max);
    $range = max(1, $max - $min);
    $hash = (int)sprintf('%u', crc32(strtolower((string)$seed)));
    $step = 10000;
    $value = $min + (($hash % (int)max(1, intdiv($range, $step))) * $step);
    return min($max, max($min, $value));
  }

  private function buildSeedStock($seed, $min, $max)
  {
    $min = max(0, (int)$min);
    $max = max($min, (int)$max);
    $range = max(1, $max - $min + 1);
    $hash = (int)sprintf('%u', crc32('stock:' . strtolower((string)$seed)));
    return $min + ($hash % $range);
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
                   MIN(CASE WHEN bt.gia_giam > 0 THEN bt.gia_giam ELSE bt.gia END) AS gia,
                   MAX(bt.gia) AS gia_goc,
                   SUM(COALESCE(bt.so_luong_ton, 0)) AS tong_ton
            FROM san_pham sp
            LEFT JOIN bien_the_san_pham bt ON bt.san_pham_id = sp.id
            LEFT JOIN danh_muc dm ON dm.id = sp.danh_muc_id
            WHERE $condition
            GROUP BY sp.id, sp.ten_san_pham, sp.mo_ta, sp.hinh_anh, sp.trang_thai, sp.created_at";
  }

  public function getFeaturedProducts($limit = 4)
  {
    $sql = "SELECT sp.id AS san_pham_id,
                   sp.ten_san_pham,
                   sp.hinh_anh,
                   MIN(CASE WHEN bt.gia_giam > 0 THEN bt.gia_giam ELSE bt.gia END) AS gia
            FROM san_pham sp
            LEFT JOIN bien_the_san_pham bt ON bt.san_pham_id = sp.id
            GROUP BY sp.id, sp.ten_san_pham, sp.hinh_anh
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
    $sql = "SELECT sp.*, dm.ten_danh_muc, MIN(b.gia) AS gia_min,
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
    $sql = "INSERT INTO san_pham (ten_san_pham, danh_muc_id, hinh_anh, mo_ta, trang_thai)
        VALUES (?, ?, ?, ?, ?)
    ";
    return $this->db->insert($sql, $data['ten_san_pham'], $data['danh_muc_id'], $data['hinh_anh'], $data['mo_ta'], $data['trang_thai']);
  }

  public function updateProduct($id, $ten_san_pham, $danh_muc_id, $hinh_anh, $mo_ta, $trang_thai)
  {
    $sql = "UPDATE san_pham SET 
            ten_san_pham=?,
            danh_muc_id=?,
            hinh_anh=?,
            mo_ta=?,
            trang_thai=?
        WHERE id=?
    ";
    return $this->db->update($sql, $ten_san_pham, $danh_muc_id, $hinh_anh, $mo_ta, $trang_thai, $id);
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
