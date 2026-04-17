<?php
include_once "./Models/Database.php";
class Payment
{
  private $db;
  function __construct()
  {
    $this->db = new Database();
  }
  function getPaymentById($id)
  {
    $sql = "SELECT * FROM phuong_thuc_thanh_toan WHERE id = $id";
    return $this->db->queryOne($sql);
  }
  function getAllPayment()
  {
    $sql = "SELECT * FROM phuong_thuc_thanh_toan";
    return $this->db->query($sql);
  }
}