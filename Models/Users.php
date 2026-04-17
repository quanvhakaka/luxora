<?php
include_once "./Models/Database.php";
class Users {
  private $db;
  function __construct()
  {
    $this->db = new Database();
  }
  function getUsersById($id)
  {
    $sql = "SELECT * FROM nguoi_dung WHERE id = ?";
    return $this->db->queryOne($sql, $id);
  }
  function getUsersByEmail($email)
  {
    $sql = "SELECT * FROM nguoi_dung WHERE email = ?";
    return $this->db->queryOne($sql, $email);
  }
  function checkPassword($email, $mat_khau)
  {
    $sql = "SELECT * FROM nguoi_dung WHERE email = ?";
    $user = $this->db->queryOne($sql, $email);
    if (!$user) {
      return null;
    }

    // Ho tro ca mat khau da hash va du lieu cu dang plain text.
    $storedPassword = (string) ($user['mat_khau'] ?? '');
    $isHashed = password_get_info($storedPassword)['algo'] !== null;
    $isValid = $isHashed ? password_verify($mat_khau, $storedPassword) : hash_equals($storedPassword, $mat_khau);

    if ($isValid) {
      // Tu dong nang cap mat khau plain text sang password_hash.
      if (!$isHashed) {
        $newHash = password_hash($mat_khau, PASSWORD_DEFAULT);
        $this->db->update("UPDATE nguoi_dung SET mat_khau = ? WHERE id = ?", $newHash, $user['id']);
        $user['mat_khau'] = $newHash;
      }
      return $user;
    }
    return null;
  }
  function createUser($email, $mat_khau, $so_dien_thoai, $ho_ten, $dia_chi = '')
  {
    $hashed_password = password_hash($mat_khau, PASSWORD_DEFAULT);
    $sql = "INSERT INTO nguoi_dung (email, mat_khau, so_dien_thoai, ho_ten, dia_chi, vai_tro) VALUES (?, ?, ?, ?, ?, 'khach_hang')";
    return $this->db->insert($sql, $email, $hashed_password, $so_dien_thoai, $ho_ten, $dia_chi);
  }
  function updateUser($id, $email, $mat_khau)
  {
    $sql = "UPDATE nguoi_dung SET email = ?, mat_khau = ? WHERE id = ?";
    return $this->db->update($sql, $email, $mat_khau, $id);
  }
  function deleteUser($id)
  {
    $sql = "DELETE FROM nguoi_dung WHERE id = ?";
    return $this->db->delete($sql, $id);
  }
  function getAllUsers()
  {
    $sql = "SELECT * FROM nguoi_dung";
    return $this->db->query($sql);
  }
  function removeAvatar($id)
  {
    $sql = "DELETE FROM hinh_anh WHERE id = $id";
    
    $this->db->delete($sql);
  }

  /**
   * Tạo hoặc lưu mã OTP cho email (bảng password_resets sẽ được tạo nếu chưa có)
   */
  function createPasswordReset($email, $otp, $expires_at)
  {
    // Tạo bảng nếu chưa tồn tại
    $sqlCreate = "CREATE TABLE IF NOT EXISTS password_resets (
      id INT AUTO_INCREMENT PRIMARY KEY,
      email VARCHAR(255) NOT NULL,
      otp VARCHAR(20) NOT NULL,
      expires_at DATETIME NOT NULL,
      used TINYINT(1) DEFAULT 0,
      created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8";
    $this->db->query($sqlCreate);

    $sql = "INSERT INTO password_resets (email, otp, expires_at) VALUES (?, ?, ?)";
    return $this->db->insert($sql, $email, $otp, $expires_at);
  }

  function getValidPasswordReset($email, $otp)
  {
    $now = date('Y-m-d H:i:s');
    $sql = "SELECT * FROM password_resets WHERE email = ? AND otp = ? AND used = 0 AND expires_at >= ? ORDER BY id DESC LIMIT 1";
    return $this->db->queryOne($sql, $email, $otp, $now);
  }

  function markPasswordResetUsed($id)
  {
    $sql = "UPDATE password_resets SET used = 1 WHERE id = ?";
    return $this->db->update($sql, $id);
  }

  function updatePasswordByEmail($email, $newPassword)
  {
    $hashed_password = password_hash($newPassword, PASSWORD_DEFAULT);
    $sql = "UPDATE nguoi_dung SET mat_khau = ? WHERE email = ?";
    return $this->db->update($sql, $hashed_password, $email);
  }
  function findByToken($token)
  {
    $sql = "SELECT * FROM nguoi_dung WHERE token = ?";
    return $this->db->queryOne($sql, $token);
  }
    function updatePassword($id, $newPassword)
  {
    $hashed_password = password_hash($newPassword, PASSWORD_DEFAULT);
    $sql = "UPDATE nguoi_dung SET mat_khau = ? WHERE id = ?";
    return $this->db->update($sql, $hashed_password, $id);
  }
  function clearToken($id)
  {
    $sql = "UPDATE nguoi_dung SET token = NULL WHERE id = ?";
    return $this->db->update($sql, $id);
  }
  public function findByEmail($email)
  {
      $sql = "SELECT * FROM nguoi_dung WHERE email = ?";
      return $this->db->queryOne($sql, $email);
  }
  function updateToken($user_id, $token)
  {
    $sql = "UPDATE nguoi_dung SET token = ? WHERE id = ?";
    return $this->db->update($sql, $token, $user_id);
  }
  public function getAll(){
    $sql = "SELECT * FROM nguoi_dung ORDER BY id DESC";
    return $this->db->query($sql);
}

public function getById($id){
    $sql = "SELECT * FROM nguoi_dung WHERE id = ? LIMIT 1";
    return $this->db->queryOne($sql, $id);
}

public function add($ho_ten, $email, $mat_khau, $dia_chi, $so_dien_thoai, $vai_tro){
    $hashed_password = password_hash($mat_khau, PASSWORD_DEFAULT);
    $sql = "INSERT INTO nguoi_dung
            (ho_ten,email,mat_khau,dia_chi,so_dien_thoai,vai_tro)
            VALUES
            (?,?,?,?,?,?)";

    return $this->db->insert($sql, $ho_ten, $email, $hashed_password, $dia_chi, $so_dien_thoai, $vai_tro);
}

public function update($id,$ho_ten, $email, $dia_chi, $so_dien_thoai, $vai_tro){
    $sql = "UPDATE nguoi_dung
            SET ho_ten=?,
                email=?,
                dia_chi=?,
                so_dien_thoai=?,
                vai_tro=?
            WHERE id=?";

    return $this->db->update($sql, $ho_ten, $email, $dia_chi, $so_dien_thoai, $vai_tro, $id);
}

public function delete($id){
    $sql = "DELETE FROM nguoi_dung WHERE id = ?";
    return $this->db->delete($sql, $id);
}
}
