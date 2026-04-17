<?php
require_once __DIR__ . '/Database.php';

class Post
{
  private $db;

  public function __construct()
  {
    $this->db = new Database();
  }

  public function getAll()
  {
    try {
      return $this->db->query("SELECT * FROM bai_viet ORDER BY id DESC");
    } catch (Throwable $e) {
      return [];
    }
  }

  public function getById($id)
  {
    try {
      return $this->db->queryOne("SELECT * FROM bai_viet WHERE id = ?", (int)$id);
    } catch (Throwable $e) {
      return null;
    }
  }

  public function create($tieuDe, $slug, $tomTat, $noiDung, $anhDaiDien, $trangThai)
  {
    try {
      return $this->db->insert(
        "INSERT INTO bai_viet (tieu_de, slug, tom_tat, noi_dung, anh_dai_dien, trang_thai, updated_at) VALUES (?,?,?,?,?,?, NOW())",
        (string)$tieuDe,
        (string)$slug,
        (string)$tomTat,
        (string)$noiDung,
        $anhDaiDien !== '' ? (string)$anhDaiDien : null,
        (string)$trangThai
      );
    } catch (Throwable $e) {
      return false;
    }
  }

  public function update($id, $tieuDe, $slug, $tomTat, $noiDung, $anhDaiDien, $trangThai)
  {
    try {
      return $this->db->update(
        "UPDATE bai_viet SET tieu_de = ?, slug = ?, tom_tat = ?, noi_dung = ?, anh_dai_dien = ?, trang_thai = ?, updated_at = NOW() WHERE id = ?",
        (string)$tieuDe,
        (string)$slug,
        (string)$tomTat,
        (string)$noiDung,
        $anhDaiDien !== '' ? (string)$anhDaiDien : null,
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
      return $this->db->delete("DELETE FROM bai_viet WHERE id = ?", (int)$id);
    } catch (Throwable $e) {
      return false;
    }
  }
}
