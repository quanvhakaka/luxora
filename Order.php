<?php
include_once "./Models/Database.php";
class Order
{
    private $db;
    function __construct()
    {
        $this->db = new Database();
    }
    function getOrderById($id_user)
    {
        $sql = "SELECT 
    dh.id AS don_hang_id, 
    dh.tong_tien, 
    dh.ngay_tao, 
    dh.trang_thai_thanh_toan,
    sp.id AS san_pham_id,

    -- Phương thức vận chuyển 
    vc.ten_phuong_thuc AS van_chuyen, 

    -- Phương thức thanh toán 
    tt.ten_phuong_thuc AS thanh_toan, 

    -- Mã giảm giá 
    mg.ma AS ma_giam_gia,
    mg.phan_tram_giam,

    -- Sản phẩm 
    sp.ten_san_pham,

    -- Chi tiết 
    dhct.so_luong,
    bts.kich_co AS size,
    bts.gia,
    
    -- Màu
    ms.ten_mau,
    ms.hinh_anh_mau

    FROM don_hang dh 

    -- Chi tiết đơn hàng 
    LEFT JOIN chi_tiet_don_hang dhct ON dh.id = dhct.don_hang_id 
    -- lấy id của sản phẩm
    LEFT JOIN san_pham sp ON dhct.san_pham_id = sp.id 
    -- Biến thể sản phẩm (SIZE - GIÁ)
    LEFT JOIN bien_the_san_pham bts ON dhct.bien_the_id = bts.id 

    -- Màu sắc
    LEFT JOIN mau_sac_san_pham ms ON dhct.mau_sac_id = ms.id 

   -- Vận chuyển
    LEFT JOIN phuong_thuc_van_chuyen vc ON dh.phuong_thuc_van_chuyen_id = vc.id

   -- Thanh toán
    LEFT JOIN phuong_thuc_thanh_toan tt ON dh.phuong_thuc_thanh_toan_id = tt.id

   -- Mã giảm giá
    LEFT JOIN ma_giam_gia mg ON dh.ma_giam_gia_id = mg.id

    WHERE dh.nguoi_dung_id = $id_user

    ORDER BY dh.id DESC";
        return $this->db->query($sql);
    }
    function addOrder($tong_tien,$ngay_tao,$trang_thai_thanh_toan,$nguoi_dung_id,$phuong_thuc_van_chuyen_id,$phuong_thuc_thanh_toan_id,$ma_giam_gia_id,$ghi_chu,$ho_ten=null,$email=null,$so_dien_thoai=null,$dia_chi=null)
    {
        $sql = "INSERT INTO don_hang (tong_tien,ngay_tao,trang_thai_thanh_toan,nguoi_dung_id,phuong_thuc_van_chuyen_id,phuong_thuc_thanh_toan_id,ma_giam_gia_id,ghi_chu,ho_ten,email,so_dien_thoai,dia_chi) VALUES (?,?,?,?,?,?,?,?,?,?,?,?)";
        return $this->db->insert($sql, $tong_tien, $ngay_tao, $trang_thai_thanh_toan, $nguoi_dung_id, $phuong_thuc_van_chuyen_id, $phuong_thuc_thanh_toan_id, $ma_giam_gia_id, $ghi_chu, $ho_ten, $email, $so_dien_thoai, $dia_chi);
    }
    function addOderDetail($don_hang_id,$san_pham_id,$bien_the_id,$mau_sac_id,$so_luong,$gia)
    {
        // Validate dữ liệu đầu vào
        if (!$don_hang_id || !$san_pham_id || !$bien_the_id || !$mau_sac_id || !$so_luong || !$gia) {
            error_log("addOderDetail: Missing required parameters. don_hang_id: $don_hang_id, san_pham_id: $san_pham_id, bien_the_id: $bien_the_id, mau_sac_id: $mau_sac_id, so_luong: $so_luong, gia: $gia");
            return false;
        }
        
        $sql = "INSERT INTO chi_tiet_don_hang (don_hang_id,san_pham_id,bien_the_id,mau_sac_id,so_luong,gia) VALUES (?,?,?,?,?,?)";
        return $this->db->insert($sql, $don_hang_id, $san_pham_id, $bien_the_id, $mau_sac_id, $so_luong, $gia);
    }
    function updatePaymentStatus($order_id, $trang_thai_thanh_toan)
    {
        $sql = "UPDATE don_hang SET trang_thai_thanh_toan = ? WHERE id = ?";
        return $this->db->update($sql, $trang_thai_thanh_toan, $order_id);
    }
    
    function updateShippingInfo($order_id, $ho_ten, $email, $so_dien_thoai, $dia_chi)
    {
        $sql = "UPDATE don_hang SET ho_ten = ?, email = ?, so_dien_thoai = ?, dia_chi = ? WHERE id = ?";
        return $this->db->update($sql, $ho_ten, $email, $so_dien_thoai, $dia_chi, $order_id);
    }
    function getOrderByIdAndUser($order_id, $user_id)
    {
        $sql = "SELECT * FROM don_hang WHERE id = ? AND nguoi_dung_id = ?";
        return $this->db->queryOne($sql, $order_id, $user_id);
    }
    
    function deleteorder($id, $user_id)
    {
        // Kiểm tra đơn hàng có tồn tại và thuộc về user không
        $order = $this->getOrderByIdAndUser($id, $user_id);
        if (!$order) {
            return false;
        }
        
        // Kiểm tra trạng thái đơn hàng - chỉ cho phép hủy đơn hàng chưa thanh toán
        if (isset($order['trang_thai_thanh_toan']) && 
            strtolower(trim($order['trang_thai_thanh_toan'])) !== 'chưa thanh toán') {
            return false;
        }
        
        // Lấy chi tiết đơn hàng để cộng lại số lượng tồn kho
        $sql_get_details = "SELECT bien_the_id, so_luong FROM chi_tiet_don_hang WHERE don_hang_id = ?";
        $order_details = $this->db->query($sql_get_details, $id);
        
        // Cộng lại số lượng tồn kho cho từng sản phẩm
        if (!empty($order_details)) {
            include_once("./Models/Product.php");
            $productModel = new Product();
            foreach ($order_details as $detail) {
                $productModel->increaseStock($detail['bien_the_id'], $detail['so_luong']);
            }
        }
        
        // Cộng lại số lượng mã giảm giá nếu đơn hàng có sử dụng mã giảm giá
        if (isset($order['ma_giam_gia_id']) && $order['ma_giam_gia_id']) {
            include_once("./Models/Discount.php");
            $discountModel = new Discount();
            $discountModel->increaseQuantity($order['ma_giam_gia_id']);
        }
        
        // Xóa chi tiết đơn hàng trước
        $sql_detail = "DELETE FROM chi_tiet_don_hang WHERE don_hang_id = ?";
        $this->db->delete($sql_detail, $id);
        
        // Xóa đơn hàng
        $sql = "DELETE FROM don_hang WHERE id = ? AND nguoi_dung_id = ?";
        return $this->db->delete($sql, $id, $user_id);
    }
    function getAll($sort = 'newest', $status = null) {
        $sql = "SELECT * FROM don_hang";
        $where = [];
        $params = [];
        if ($status !== null && $status !== '' && $status !== false) {
            $where[] = "trang_thai_thanh_toan = ?";
            $params[] = $status;
        }
        if (!empty($where)) {
            $sql .= " WHERE " . implode(" AND ", $where);
        }
        if ($sort === 'oldest') {
            $sql .= " ORDER BY ngay_tao ASC";
        } else {
            $sql .= " ORDER BY ngay_tao DESC"; 
        }
        $stmt = $this->db->query($sql, ...$params);
        return $stmt;
        }
    
    public function getById($id) {
        $sql = "SELECT dh.id AS don_hang_id,dh.nguoi_dung_id,dh.phuong_thuc_van_chuyen_id,dh.phuong_thuc_thanh_toan_id,dh.ma_giam_gia_id,dh.trang_thai_thanh_toan,dh.tong_tien,dh.ngay_tao,
                    nd.id AS nguoi_dung_id,nd.ho_ten,nd.email,nd.so_dien_thoai,nd.dia_chi,ptvc.ten_phuong_thuc AS ten_van_chuyen,ptvc.phi_van_chuyen AS phi_van_chuyen,
                    pttt.ten_phuong_thuc AS ten_thanh_toan,
                    mg.ma AS ma_giam,
                    sp.ten_san_pham,
                    ctdh.so_luong, ctdh.gia
                FROM don_hang dh
                LEFT JOIN nguoi_dung nd ON dh.nguoi_dung_id = nd.id
                LEFT JOIN phuong_thuc_van_chuyen ptvc ON dh.phuong_thuc_van_chuyen_id = ptvc.id
                LEFT JOIN phuong_thuc_thanh_toan pttt ON dh.phuong_thuc_thanh_toan_id = pttt.id
                LEFT JOIN ma_giam_gia mg ON dh.ma_giam_gia_id = mg.id
                LEFT JOIN chi_tiet_don_hang ctdh ON dh.id = ctdh.don_hang_id
                LEFT JOIN san_pham sp ON ctdh.san_pham_id = sp.id
                WHERE dh.id = ?
                GROUP BY ctdh.id";  
    
        $stmt = $this->db->query($sql, $id);
        return $stmt;
    }
    public function getOrderItems($don_hang_id) {
        $sql = "SELECT 
                    ct.*,
                    sp.ten_san_pham,
                    sp.hinh_anh
                FROM chi_tiet_don_hang ct
                JOIN san_pham sp ON ct.san_pham_id = sp.id
                WHERE ct.don_hang_id = ?
                ORDER BY ct.id";    
        $stmt = $this->db->query($sql, $don_hang_id);
        return $stmt;
    }
        public function updateStatus($id, $trang_thai_thanh_toan) {
            $sql = "UPDATE don_hang 
                    SET trang_thai_thanh_toan = ? 
                    WHERE id = ?";
    
            return $this->db->update($sql, $trang_thai_thanh_toan, $id);
        }
    
        public function delete($id) {
            $sql = "DELETE FROM don_hang WHERE id = ?";
            return $this->db->delete($sql, $id);
        }
}
