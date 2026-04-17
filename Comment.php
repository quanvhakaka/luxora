<?php
include_once "./Models/Database.php";
class Comment
{
  private $db;
  function __construct()
  {
    $this->db = new Database();
  } 
  function getbyidproduct($id)
  {
    $sql = "SELECT bl.id, bl.noi_dung, bl.ngay_tao, nd.ho_ten, nd.hinh_anh FROM binh_luan bl LEFT JOIN nguoi_dung nd ON bl.nguoi_dung_id = nd.id WHERE bl.san_pham_id = $id ORDER BY bl.ngay_tao DESC;";
    return $this->db->query($sql);
  }
  function addcomment($noi_dung, $san_pham_id, $nguoi_dung_id, $ngay_tao)
  {
    $sql = "INSERT INTO binh_luan (noi_dung, san_pham_id, nguoi_dung_id, ngay_tao) VALUES ('$noi_dung', '$san_pham_id', '$nguoi_dung_id', '$ngay_tao')";
    // update vào database
    // $this->db->update($sql);
    $this->db->insert($sql);
  }
  public function getAll() {
    $sql = "SELECT bl.id, bl.san_pham_id, bl.ngay_tao, bl.noi_dung, bl.nguoi_dung_id,
                   sp.ten_san_pham AS ten_san_pham, nd.ho_ten AS ten_nguoi_dung
            FROM binh_luan bl
            LEFT JOIN san_pham sp ON bl.san_pham_id = sp.id
            LEFT JOIN nguoi_dung nd ON bl.nguoi_dung_id = nd.id
            ORDER BY bl.ngay_tao DESC";

   return $this->db->query($sql);
}

// Xóa bình luận theo id
public function delete($id) {
    $sql = "DELETE FROM binh_luan WHERE id = ?";
    return $this->db->delete($sql, $id);
}
}