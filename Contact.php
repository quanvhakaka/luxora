<?php
include_once "./Models/Database.php";

class Contact
{
    private $db;

    public function __construct()
    {
        $this->db = new Database();
    }

    public function create($data)
    {
        $sql = "INSERT INTO lien_he_khach_hang (ho_ten, email, so_dien_thoai, chu_de, noi_dung, trang_thai)
                VALUES (?, ?, ?, ?, ?, ?)";

        return $this->db->insert(
            $sql,
            $data['ho_ten'],
            $data['email'],
            $data['so_dien_thoai'],
            $data['chu_de'],
            $data['noi_dung'],
            $data['trang_thai']
        );
    }

    public function getAll()
    {
        return $this->db->query("SELECT * FROM lien_he_khach_hang ORDER BY id DESC");
    }
}
