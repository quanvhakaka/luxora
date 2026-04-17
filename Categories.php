<?php
include_once "./Models/Database.php";

class Categories
{
    private $db;

    function __construct()
    {
        $this->db = new Database();
    }

    // Lấy sản phẩm theo danh mục (Đồng hồ / Trang sức)
    function getByCategory($category_id, $filter = '')
    {
        $sql = "SELECT sp.*, 
                       MIN(CASE 
                            WHEN bt.gia_giam > 0 THEN bt.gia_giam 
                            ELSE bt.gia 
                       END) AS gia_re_nhat
                FROM san_pham sp
                LEFT JOIN bien_the_san_pham bt 
                ON bt.san_pham_id = sp.id
                WHERE sp.danh_muc_id = ?
                GROUP BY sp.id";

        switch ($filter) {
            case 'price_asc':
                $sql .= " ORDER BY gia_re_nhat ASC";
                break;
            case 'price_desc':
                $sql .= " ORDER BY gia_re_nhat DESC";
                break;
            case 'newest':
                $sql .= " ORDER BY sp.id DESC";
                break;
            default:
                $sql .= " ORDER BY sp.id DESC";
                break;
        }

        return $this->db->query($sql, $category_id);
    }

    // Đồng hồ mới nhất
    function getNewWatches()
    {
        $sql = "SELECT * FROM san_pham 
                WHERE danh_muc_id = 1 
                ORDER BY id DESC 
                LIMIT 6";
        return $this->db->query($sql);
    }

    // Trang sức mới nhất
    function getNewJewelry()
    {
        $sql = "SELECT * FROM san_pham 
                WHERE danh_muc_id = 2 
                ORDER BY id DESC 
                LIMIT 6";
        return $this->db->query($sql);
    }

    // Sản phẩm giá thấp nhất (home page)
    function getCheapProducts()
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

    // CRUD danh mục
    function getAll()
    {
        return $this->db->query("SELECT * FROM danh_muc ORDER BY id DESC");
    }

    function getById($id)
    {
        return $this->db->queryOne("SELECT * FROM danh_muc WHERE id=?", $id);
    }

    function add($ten, $hinh, $mo_ta)
    {
        return $this->db->insert(
            "INSERT INTO danh_muc (ten_danh_muc, hinh_anh, mo_ta) VALUES (?, ?, ?)",
            $ten,
            $hinh,
            $mo_ta
        );
    }

    function update($id, $ten, $hinh, $mo_ta)
    {
        return $this->db->update(
            "UPDATE danh_muc SET ten_danh_muc=?, hinh_anh=?, mo_ta=? WHERE id=?",
            $ten,
            $hinh,
            $mo_ta,
            $id
        );
    }

    function delete($id)
    {
        return $this->db->delete("DELETE FROM danh_muc WHERE id=?", $id);
    }
}

class Category extends Categories
{
}
