<?php
require_once __DIR__ . '/Database.php';

class Gift
{
  private $db;

  public function __construct()
  {
    $this->db = new Database();
  }

  public function getAll()
  {
    try {
      return $this->db->query("SELECT * FROM qua_tang ORDER BY id DESC");
    } catch (Throwable $e) {
      return [];
    }
  }

  public function getById($id)
  {
    try {
      return $this->db->queryOne("SELECT * FROM qua_tang WHERE id = ?", (int)$id);
    } catch (Throwable $e) {
      return null;
    }
  }

  public function create($ten, $moTa, $hinhAnh, $giaTri, $soLuong, $trangThai)
  {
    try {
      return $this->db->insert(
        "INSERT INTO qua_tang (ten_qua_tang, mo_ta, hinh_anh, gia_tri, so_luong, trang_thai) VALUES (?,?,?,?,?,?)",
        (string)$ten,
        (string)$moTa,
        $hinhAnh !== '' ? (string)$hinhAnh : null,
        (float)$giaTri,
        (int)$soLuong,
        (string)$trangThai
      );
    } catch (Throwable $e) {
      return false;
    }
  }

  public function update($id, $ten, $moTa, $hinhAnh, $giaTri, $soLuong, $trangThai)
  {
    try {
      return $this->db->update(
        "UPDATE qua_tang SET ten_qua_tang = ?, mo_ta = ?, hinh_anh = ?, gia_tri = ?, so_luong = ?, trang_thai = ? WHERE id = ?",
        (string)$ten,
        (string)$moTa,
        $hinhAnh !== '' ? (string)$hinhAnh : null,
        (float)$giaTri,
        (int)$soLuong,
        (string)$trangThai,
        (int)$id
      );
    } catch (Throwable $e) {
      return false;
    }
  }

  public function delete($id)
  {
    try {
      return $this->db->delete("DELETE FROM qua_tang WHERE id = ?", (int)$id);
    } catch (Throwable $e) {
      return false;
    }
  }
}
