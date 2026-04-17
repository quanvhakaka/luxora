<?php
include_once "./Models/Database.php";
class Favorite
{
  private $db;
  function __construct()
  {
    $this->db = new Database();
  } 
  function addfavorite($san_pham_id, $nguoi_dung_id, $ngay_tao)
  {
    $sql = "INSERT INTO san_pham_yeu_thich (san_pham_id, nguoi_dung_id, ngay_tao) VALUES ($san_pham_id, $nguoi_dung_id, '$ngay_tao' )";
    return $this->db->insert($sql);
  }

  function getfavorite($nguoi_dung_id)
  {
    $sql = "SELECT 
      sp.id,
      sp.ten_san_pham,
      sp.mo_ta,
      sp.hinh_anh,
      spt.id AS favorite_id,
      MIN(bt.gia) AS gia_re_nhat,
      MAX(bt.gia_giam) AS gia_giam_ne
    FROM san_pham_yeu_thich spt
    INNER JOIN san_pham sp ON spt.san_pham_id = sp.id
    LEFT JOIN bien_the_san_pham bt ON bt.san_pham_id = sp.id
    WHERE spt.nguoi_dung_id = $nguoi_dung_id
    GROUP BY sp.id, spt.id
    ORDER BY spt.id DESC";
    return $this->db->query($sql);
  }

  function removefavorite($favorite_id, $nguoi_dung_id)
  {
    $sql = "DELETE FROM san_pham_yeu_thich WHERE id = $favorite_id AND nguoi_dung_id = $nguoi_dung_id";
    return $this->db->delete($sql);
  }
  function checkFavorite($san_pham_id, $nguoi_dung_id)
  {
    $sql = "SELECT * FROM san_pham_yeu_thich WHERE san_pham_id = $san_pham_id AND nguoi_dung_id = $nguoi_dung_id";
    return $this->db->queryOne($sql);
  }
}