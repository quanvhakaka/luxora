<?php
include_once "./Models/Database.php";
class Rating
{
    private $db;
    function __construct()
    {
        $this->db = new Database();
    } 
    
    function getByProductId($id)
    {
        $sql = "SELECT dg.id, dg.diem_danh_gia, dg.noi_dung_danh_gia, dg.ngay_tao, nd.ho_ten, nd.hinh_anh 
                FROM danh_gia dg 
                LEFT JOIN nguoi_dung nd ON dg.nguoi_dung_id = nd.id 
                WHERE dg.san_pham_id = ? 
                ORDER BY dg.ngay_tao DESC";
        return $this->db->query($sql, $id);
    }
    
    function addRating($san_pham_id, $nguoi_dung_id, $diem_danh_gia, $noi_dung_danh_gia)
    {
        $sql = "INSERT INTO danh_gia (san_pham_id, nguoi_dung_id, diem_danh_gia, noi_dung_danh_gia) 
                VALUES (?, ?, ?, ?)";
        return $this->db->insert($sql, $san_pham_id, $nguoi_dung_id, $diem_danh_gia, $noi_dung_danh_gia);
    }
    
    public function getAll() {
        $sql = "SELECT dg.id, dg.san_pham_id, dg.ngay_tao, dg.diem_danh_gia, dg.noi_dung_danh_gia, dg.nguoi_dung_id,
                       sp.ten_san_pham AS ten_san_pham, sp.hinh_anh AS hinh_anh_san_pham, 
                       nd.ho_ten AS ten_nguoi_dung, nd.hinh_anh AS hinh_anh_user
                FROM danh_gia dg
                LEFT JOIN san_pham sp ON dg.san_pham_id = sp.id
                LEFT JOIN nguoi_dung nd ON dg.nguoi_dung_id = nd.id
                ORDER BY dg.ngay_tao DESC";

        return $this->db->query($sql);
    }
    
    public function getById($id) {
        $sql = "SELECT dg.*, sp.ten_san_pham, nd.ho_ten 
                FROM danh_gia dg
                LEFT JOIN san_pham sp ON dg.san_pham_id = sp.id
                LEFT JOIN nguoi_dung nd ON dg.nguoi_dung_id = nd.id
                WHERE dg.id = ?";
        return $this->db->queryOne($sql, $id);
    }
    
    public function delete($id) {
        $sql = "DELETE FROM danh_gia WHERE id = ?";
        return $this->db->delete($sql, $id);
    }
    
    // Lâý trung bình công sao cho san pham
    public function getAverageRating($san_pham_id) {
        $sql = "SELECT AVG(diem_danh_gia) as trung_binh, COUNT(*) as so_luong 
                FROM danh_gia 
                WHERE san_pham_id = ?";
        return $this->db->queryOne($sql, $san_pham_id);
    }
    
    // Kiêm tra user da danh gia san pham chua
    public function hasUserRated($san_pham_id, $nguoi_dung_id) {
        $sql = "SELECT id FROM danh_gia WHERE san_pham_id = ? AND nguoi_dung_id = ?";
        return $this->db->queryOne($sql, $san_pham_id, $nguoi_dung_id);
    }
}
