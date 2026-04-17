<?php
include_once "./Models/Database.php";
class Discount
{
  private $db;
  function __construct()
  {
    $this->db = new Database();
  }
  function getBygiamgia(){
    $sql = "SELECT * FROM ma_giam_gia WHERE phan_tram_giam > 0 AND ngay_ket_thuc > NOW() AND ngay_bat_dau < NOW()";
    return $this->db->query($sql);
  }
  public function getAll() {
    $sql = "SELECT * FROM ma_giam_gia ORDER BY ngay_bat_dau DESC";
    return $this->db->query($sql);
}

// Lấy 1 mã giảm giá
public function checkDiscount($ma_giam_gia) {
    $sql = "SELECT * FROM ma_giam_gia WHERE ma = ?";
    return $this->db->queryOne($sql, $ma_giam_gia);
}

// Kiểm tra và validate mã giảm giá
public function validateDiscount($ma_giam_gia, $tong_tien = 0) {
    if (empty($ma_giam_gia)) {
        return [
            'valid' => false,
            'message' => 'Vui lòng nhập mã giảm giá'
        ];
    }
    
    $discount = $this->checkDiscount($ma_giam_gia);
    
    if (!$discount) {
        return [
            'valid' => false,
            'message' => 'Mã giảm giá không tồn tại'
        ];
    }
    
    // Kiểm tra trạng thái
    if (isset($discount['trang_thai']) && strtolower(trim($discount['trang_thai'])) == 'ngung_hoat_dong') {
        return [
            'valid' => false,
            'message' => 'Mã giảm giá đã bị vô hiệu hóa'
        ];
    }
    
    // Kiểm tra ngày hiệu lực
    $now = date('Y-m-d H:i:s');
    if (isset($discount['ngay_bat_dau']) && $discount['ngay_bat_dau'] > $now) {
        return [
            'valid' => false,
            'message' => 'Mã giảm giá chưa có hiệu lực'
        ];
    }
    
    if (isset($discount['ngay_ket_thuc']) && $discount['ngay_ket_thuc'] < $now) {
        return [
            'valid' => false,
            'message' => 'Mã giảm giá đã hết hạn'
        ];
    }
    
    // Kiểm tra số lượng còn lại
    if (isset($discount['so_luong'])) {
        $so_luong = intval($discount['so_luong']);
        if ($so_luong <= 0) {
            return [
                'valid' => false,
                'message' => 'Mã giảm giá đã hết lượt sử dụng'
            ];
        }
    }
    
    return [
        'valid' => true,
        'discount' => $discount,
        'message' => 'Mã giảm giá hợp lệ'
    ];
}

// Tính số tiền giảm giá
public function calculateDiscount($discount, $tong_tien) {
    if (!$discount || !isset($discount['phan_tram_giam'])) {
        return 0;
    }
    
    $phan_tram = floatval($discount['phan_tram_giam']);
    
    // Nếu phan_tram > 1 (ví dụ: 10.00), chia cho 100 để ra %
    // Nếu phan_tram <= 1 (ví dụ: 0.1), dùng trực tiếp
    if ($phan_tram > 1) {
        $phan_tram = $phan_tram / 100;
    }
    
    $discount_amount = ($tong_tien * $phan_tram);
    
    return round($discount_amount);
}


// Thêm mới
public function create($ma, $phan_tram_giam, $ngay_bat_dau, $ngay_ket_thuc, $trang_thai, $so_luong) {
    $sql = "INSERT INTO ma_giam_gia 
            (ma, ngay_bat_dau, ngay_ket_thuc, phan_tram_giam, trang_thai, so_luong)
            VALUES (?, ?, ?, ?, ?, ?)";
    return $this->db->insert($sql, $ma, $ngay_bat_dau, $ngay_ket_thuc, $phan_tram_giam, $trang_thai, $so_luong);
}

// Cập nhật
public function updatediscpunt($id, $ma, $phan_tram_giam, $ngay_bat_dau, $ngay_ket_thuc, $trang_thai, $so_luong) {
    $sql = "UPDATE ma_giam_gia SET 
            ma = ?,
            ngay_bat_dau = ?,
            ngay_ket_thuc = ?,
            phan_tram_giam = ?,
            trang_thai = ?,
            so_luong = ?
            WHERE id = ?";
    return $this->db->update($sql, $ma, $ngay_bat_dau, $ngay_ket_thuc, $phan_tram_giam, $trang_thai, $so_luong, $id);
}

// Xóa
public function delete($id) {
    $sql = "DELETE FROM ma_giam_gia WHERE id = ?";
    return $this->db->delete($sql, $id);
}

// Trừ số lượng khi mã được sử dụng
public function decreaseQuantity($id) {
    $sql = "UPDATE ma_giam_gia SET so_luong = GREATEST(0, so_luong - 1) WHERE id = ?";
    return $this->db->update($sql, $id);
}

// Cộng lại số lượng (khi thanh toán thất bại)
public function increaseQuantity($id) {
    $sql = "UPDATE ma_giam_gia SET so_luong = so_luong + 1 WHERE id = ?";
    return $this->db->update($sql, $id);
}

// Lấy số lượng còn lại
public function getRemainingQuantity($id) {
    $sql = "SELECT so_luong FROM ma_giam_gia WHERE id = ?";
    $result = $this->db->queryOne($sql, $id);
    return $result ? intval($result['so_luong'] ?? 0) : 0;
}
function getById($id){
    $sql = "SELECT * FROM ma_giam_gia WHERE id = ?";
    return $this->db->queryOne($sql, $id);
}
}