<?php
require_once __DIR__ . '/Database.php';

class Brand
{
  private $db;

  public function __construct()
  {
    $this->db = new Database();
  }

  public function getActiveBrands($type = 'all')
  {
    $type = is_string($type) ? trim($type) : 'all';
    if ($type === '') {
      $type = 'all';
    }

    try {
      if ($type === 'all') {
        return $this->db->query("SELECT * FROM thuong_hieu WHERE is_active = 1 ORDER BY ten ASC");
      }

      return $this->db->query(
        "SELECT * FROM thuong_hieu WHERE is_active = 1 AND (phan_loai = ? OR phan_loai = 'all') ORDER BY ten ASC",
        $type
      );
    } catch (Throwable $e) {
      return [];
    }
  }

  public function getActiveBrandNames($type = 'all')
  {
    $rows = $this->getActiveBrands($type);
    $names = [];
    foreach ($rows as $row) {
      $name = trim((string)($row['ten'] ?? ''));
      if ($name !== '') {
        $names[] = $name;
      }
    }
    return $names;
  }

  public function getAll()
  {
    try {
      return $this->db->query("SELECT * FROM thuong_hieu ORDER BY ten ASC");
    } catch (Throwable $e) {
      return [];
    }
  }

  public function getById($id)
  {
    try {
      return $this->db->queryOne("SELECT * FROM thuong_hieu WHERE id = ?", (int)$id);
    } catch (Throwable $e) {
      return null;
    }
  }

  public function create($ten, $slug, $phanLoai, $quocGia, $isActive)
  {
    try {
      return $this->db->insert(
        "INSERT INTO thuong_hieu (ten, slug, phan_loai, quoc_gia, is_active) VALUES (?,?,?,?,?)",
        (string)$ten,
        (string)$slug,
        (string)$phanLoai,
        $quocGia !== '' ? (string)$quocGia : null,
        (int)$isActive
      );
    } catch (Throwable $e) {
      return false;
    }
  }

  public function update($id, $ten, $slug, $phanLoai, $quocGia, $isActive)
  {
    try {
      return $this->db->update(
        "UPDATE thuong_hieu SET ten = ?, slug = ?, phan_loai = ?, quoc_gia = ?, is_active = ? WHERE id = ?",
        (string)$ten,
        (string)$slug,
        (string)$phanLoai,
        $quocGia !== '' ? (string)$quocGia : null,
        (int)$isActive,
        (int)$id
      );
    } catch (Throwable $e) {
      return false;
    }
  }

  public function delete($id)
  {
    try {
      return $this->db->delete("DELETE FROM thuong_hieu WHERE id = ?", (int)$id);
    } catch (Throwable $e) {
      return false;
    }
  }
}
