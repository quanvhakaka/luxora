<?php
require_once __DIR__ . '/Database.php';

class BrandHub
{
  private $db;

  public function __construct()
  {
    $this->db = new Database();
  }

  public function getActiveItemsBySection($sectionKey)
  {
    $sectionKey = trim((string)$sectionKey);
    if ($sectionKey === '') {
      return [];
    }

    try {
      return $this->db->query(
        "SELECT * FROM thuong_hieu_hub_item
         WHERE is_active = 1 AND section_key = ?
         ORDER BY sort_order ASC, id ASC",
        $sectionKey
      );
    } catch (Throwable $e) {
      return [];
    }
  }

  public function getActiveSections(array $sectionKeys)
  {
    $out = [];
    foreach ($sectionKeys as $key) {
      $key = trim((string)$key);
      if ($key === '') {
        continue;
      }
      $out[$key] = $this->getActiveItemsBySection($key);
    }
    return $out;
  }
}
