<?php 
include_once "./Models/Database.php";
class Review
{
  private $db;
  function __construct()
  {
    $this->db = new Database();
  }
  function getbyidreview($id)
  {
    $sql = "SELECT dg.*, nd.ho_ten, nd.hinh_anh FROM danh_gia dg 
    -- lấy tên và ảnh người dùng 
    left join nguoi_dung nd on dg.nguoi_dung_id = nd.id 
    left join nguoi_dung ha on nd.hinh_anh = ha.id
     where dg.san_pham_id = $id
    ";
    return $this->db->query($sql);
  }
  function addreview($san_pham_id, $nguoi_dung_id, $diem_danh_gia, $noi_dung_danh_gia, $ngay_tao)
  { 
    
    $sql = "INSERT INTO danh_gia (san_pham_id, nguoi_dung_id, diem_danh_gia, noi_dung_danh_gia, ngay_tao) VALUES ($san_pham_id, $nguoi_dung_id, $diem_danh_gia, '$noi_dung_danh_gia', '$ngay_tao')";
    return $this->db->insert($sql);
  }
}