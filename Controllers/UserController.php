<?php
class Usercontroller
{
    function login()
    {
        include_once("./Models/Users.php");

        include_once("./Views/user/login.php");
    }
    function submitLogin()
    {
        include_once("./Models/Users.php");
        $userModel = new Users();
        $email = trim($_POST['email'] ?? '');
        $mat_khau = $_POST['mat_khau'] ?? '';

        if ($email === '' || $mat_khau === '') {
            $_SESSION['info'] = 'Vui lòng nhập email và mật khẩu';
            header('Location: index.php?ctrl=user&act=login');
            exit;
        }

        $user = $userModel->checkPassword($email, $mat_khau);

        if ($user && !empty($user)) {
            session_regenerate_id(true);
            $_SESSION['user'] = $user;

            if ($user['vai_tro'] == 'admin') {
                $_SESSION['message'] = 'Đăng nhập thành công';
                header('Location: admin.php');
                exit;
            } else if ($user['vai_tro'] == 'khach_hang') {
                $_SESSION['message'] = 'Đăng nhập thành công';
                header('Location: index.php?ctrl=page&act=home');
                exit;
            } else {
                $_SESSION['error'] = 'Tài khoản không hợp lệ';
                header('Location: index.php?ctrl=user&act=login');
                exit;
            }
        } else {
            $_SESSION['info'] = 'Email hoặc mật khẩu không chính xác';
            $_SESSION['error'] = 'Email hoặc mật khẩu không chính xác';
            header('Location: index.php?ctrl=user&act=login');
            exit;
        }
    }
    function register()
    {


        include_once("./Views/user/register.php");
    }
    function postRegister()
    {
        $email = trim($_POST['email'] ?? '');
        $mat_khau = $_POST['mat_khau'] ?? '';
        $mat_khau_xac_nhan = $_POST['mat_khau_xac_nhan'] ?? '';
        $so_dien_thoai = trim($_POST['so_dien_thoai'] ?? '');
        $ho_ten = trim($_POST['ho_ten'] ?? '');
        $dia_chi = trim($_POST['dia_chi'] ?? '');

        // Validation
        if (empty($ho_ten) || empty($email) || empty($mat_khau) || empty($so_dien_thoai) || empty($dia_chi)) {
            $_SESSION['info'] = 'Vui lòng điền đầy đủ thông tin';
            header('Location: index.php?ctrl=user&act=register');
            exit;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['info'] = 'Email không hợp lệ';
            header('Location: index.php?ctrl=user&act=register');
            exit;
        }

        if (strlen($mat_khau) < 6) {
            $_SESSION['info'] = 'Mật khẩu phải có ít nhất 6 ký tự';
            header('Location: index.php?ctrl=user&act=register');
            exit;
        }

        if ($mat_khau !== $mat_khau_xac_nhan) {
            $_SESSION['info'] = 'Mật khẩu và mật khẩu xác nhận không khớp';
            header('Location: index.php?ctrl=user&act=register');
            exit;
        }

        if (!preg_match('/^[0-9]{10,11}$/', $so_dien_thoai)) {
            $_SESSION['info'] = 'Số điện thoại không hợp lệ';
            header('Location: index.php?ctrl=user&act=register');
            exit;
        }

        // kiểm tra email đã tồn tại chưa
        include_once("./Models/Users.php");
        $userModel = new Users();
        $user = $userModel->getUsersByEmail($email);
        if ($user) {
            $_SESSION['info'] = 'Email đã tồn tại';
            header('Location: index.php?ctrl=user&act=register');
            exit;
        }

        $newUserId = $userModel->createUser($email, $mat_khau, $so_dien_thoai, $ho_ten, $dia_chi);
        if (!$newUserId) {
            $_SESSION['info'] = 'Đăng ký thất bại, vui lòng thử lại';
            header('Location: index.php?ctrl=user&act=register');
            exit;
        }

        $_SESSION['message'] = 'Đăng ký thành công';
        header('Location: index.php?ctrl=user&act=login');
        exit;
    }

    function logout()
    {
        unset($_SESSION['user']);
        $_SESSION['message'] = 'Đăng xuất thành công';
        echo "<script>window.location.href='?ctrl=page&act=home';</script>";
        exit;
    }

    function profile()
    {
        if (!isset($_SESSION['user'])) {
            echo "<script>window.location.href='?ctrl=user&act=login';</script>";
            exit;
        }
        include_once("./Models/Users.php");
        $userModel = new Users();
        $user = $userModel->getUsersById($_SESSION['user']['id']);
        include_once("./Views/user/profile.php");
    }

    function editProfile()
    {
        if (!isset($_SESSION['user'])) {
            echo "<script>window.location.href='?ctrl=user&act=login';</script>";
            exit;
        }
        include_once("./Models/Users.php");
        $userModel = new Users();
        $user = $userModel->getUsersById($_SESSION['user']['id']);
        include_once("./Views/user/editProfile.php");
    }

    function updateProfile()
    {
        if (!isset($_SESSION['user'])) {
            header('Location: ?ctrl=user&act=login');
            exit;
        }
        include_once("./Models/Users.php");
        $userModel = new Users();

        $id = $_SESSION['user']['id'];
        $ten = $_POST['ten'] ?? '';
        $email = $_POST['email'] ?? '';
        $dia_chi = $_POST['dia_chi'] ?? '';
        $so_dien_thoai = $_POST['so_dien_thoai'] ?? '';

        // Xử lý upload ảnh đại diện
        $hinh_anh = '';
        $remove_avatar = isset($_POST['remove_avatar']) && $_POST['remove_avatar'] == '1';

        // Lấy thông tin user hiện tại để xóa ảnh cũ nếu cần
        $currentUser = $userModel->getUsersById($id);
        $oldImage = $currentUser['hinh_anh'] ?? '';

        if ($remove_avatar) {
            // Xóa ảnh đại diện
            $hinh_anh = '';
            if (!empty($oldImage) && file_exists($oldImage)) {
                @unlink($oldImage);
            }
        } elseif (isset($_FILES['hinh_anh']) && $_FILES['hinh_anh']['error'] == 0) {
            // Kiểm tra file upload
            $file = $_FILES['hinh_anh'];
            $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
            $maxSize = 2 * 1024 * 1024; // 2MB

            // Kiểm tra loại file
            $fileType = mime_content_type($file['tmp_name']);
            if (!in_array($fileType, $allowedTypes)) {
                $_SESSION['message'] = 'Chỉ chấp nhận file ảnh (JPG, PNG, GIF)';
                echo "<script>window.location.href='?ctrl=user&act=editProfile';</script>";
                exit;
            }

            // Kiểm tra kích thước
            if ($file['size'] > $maxSize) {
                $_SESSION['message'] = 'Kích thước file không được vượt quá 2MB';
                echo "<script>window.location.href='?ctrl=user&act=editProfile';</script>";
                exit;
            }

            // Tạo thư mục upload nếu chưa có
            $uploadDir = './public/img/';
            if (!file_exists($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            // Tạo tên file unique
            $fileExtension = pathinfo($file['name'], PATHINFO_EXTENSION);
            $fileName = 'avatar_' . $id . '_' . time() . '.' . $fileExtension;
            $uploadPath = $uploadDir . $fileName;

            // Upload file
            if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
                $hinh_anh = $uploadPath;

                // Xóa ảnh cũ nếu có
                if (!empty($oldImage) && file_exists($oldImage) && $oldImage != $hinh_anh) {
                    @unlink($oldImage);
                }
            } else {
                $_SESSION['message'] = 'Có lỗi xảy ra khi upload ảnh';
                echo "<script>window.location.href='?ctrl=user&act=editProfile';</script>";
                exit;
            }
        } else {
            // Giữ nguyên ảnh cũ nếu không upload mới
            $hinh_anh = $oldImage;
        }

        // Xây dựng câu SQL với prepared statements
        include_once("./Models/Database.php");
        $db = new Database();

        if ($hinh_anh !== '') {
            $sql = "UPDATE nguoi_dung SET ho_ten = ?, email = ?, dia_chi = ?, so_dien_thoai = ?, hinh_anh = ? WHERE id = ?";
            $db->update($sql, $ten, $email, $dia_chi, $so_dien_thoai, $hinh_anh, $id);
        } else {
            $sql = "UPDATE nguoi_dung SET ho_ten = ?, email = ?, dia_chi = ?, so_dien_thoai = ?, hinh_anh = NULL WHERE id = ?";
            $db->update($sql, $ten, $email, $dia_chi, $so_dien_thoai, $id);
        }

        // Cập nhật session
        $user = $userModel->getUsersById($id);
        $_SESSION['user'] = $user;

        $_SESSION['message'] = 'Cập nhật thông tin thành công';
        echo "<script>window.location.href='?ctrl=user&act=profile';</script>";
        exit;
    }

    function changePassword()
    {
        if (!isset($_SESSION['user'])) {
            echo "<script>window.location.href='?ctrl=user&act=login';</script>";
            exit;
        }
        include_once("./Views/user/changePassword.php");
    }

    function updatePassword()
    {
        if (!isset($_SESSION['user'])) {
            header('Location: ?ctrl=user&act=login');
            exit;
        }
        include_once("./Models/Users.php");
        $userModel = new Users();

        $id = $_SESSION['user']['id'];
        $mat_khau_cu = $_POST['mat_khau_cu'] ?? '';
        $mat_khau_moi = $_POST['mat_khau_moi'] ?? '';
        $xac_nhan_mat_khau = $_POST['xac_nhan_mat_khau'] ?? '';

        // Kiểm tra mật khẩu cũ
        $user = $userModel->getUsersById($id);
        if ($user['mat_khau'] !== $mat_khau_cu) {
            $_SESSION['error'] = 'Mật khẩu cũ không chính xác';
            echo "<script>window.location.href='?ctrl=user&act=changePassword';</script>";
            exit;
        }

        // Kiểm tra mật khẩu mới và xác nhận
        if ($mat_khau_moi !== $xac_nhan_mat_khau) {
            $_SESSION['message'] = 'Mật khẩu mới và xác nhận không khớp';
            echo "<script>window.location.href='?ctrl=user&act=changePassword';</script>";
            exit;
        }

        // Cập nhật mật khẩu với prepared statements
        $sql = "UPDATE nguoi_dung SET mat_khau = ? WHERE id = ?";
        include_once("./Models/Database.php");
        $db = new Database();
        $db->update($sql, $mat_khau_moi, $id);

        $_SESSION['message'] = 'Đổi mật khẩu thành công';
        echo "<script>window.location.href='?ctrl=user&act=changePassword';</script>";
        exit;
    }
    function forgotPassword()
    {
        include_once("./Views/user/forgotPassword.php");
    }

    // Xử lý form gửi email yêu cầu OTP
    function PostForgotPassword()
    {
        $email = $_POST['email'] ?? '';
        if (empty($email)) {
            $_SESSION['message'] = 'Vui lòng nhập email.';
            echo "<script>window.location.href='?ctrl=user&act=forgotPassword';</script>";
            exit;
        }

        include_once("./Models/Users.php");
        $userModel = new Users();
        $user = $userModel->getUsersByEmail($email);
        if (!$user) {
            $_SESSION['message'] = 'Email không tồn tại trong hệ thống.';
            echo "<script>window.location.href='?ctrl=user&act=forgotPassword';</script>";
            exit;
        }

        // Sinh mã OTP 6 chữ số
        $otp = rand(100000, 999999);
        $expiresAt = date('Y-m-d H:i:s', time() + 15 * 60); // hợp lệ 15 phút

        // Lưu vào bảng password_resets
        $userModel->createPasswordReset($email, $otp, $expiresAt);

        // Gửi email (sử dụng mail() - cần cấu hình SMTP trên server hoặc thay bằng PHPMailer)
        $subject = 'Mã OTP đặt lại mật khẩu';
        $message = "Mã OTP của bạn là: " . $otp . "\nMã có hiệu lực trong 15 phút.";
        $headers = 'From: no-reply@yourdomain.com' . "\r\n" . 'Reply-To: no-reply@yourdomain.com' . "\r\n" . 'X-Mailer: PHP/' . phpversion();

        $sent = @mail($email, $subject, $message, $headers);

        if (!$sent) {
            // Nếu mail() không hoạt động, vẫn chuyển sang màn hình nhập OTP kèm thông báo
            $_SESSION['info'] = 'Không gửi được email tự động. Vui lòng kiểm tra cấu hình SMTP. Mã OTP đã được tạo (bạn có thể kiểm tra trong DB nếu cần).';
        } else {
            $_SESSION['success'] = 'Mã OTP đã được gửi đến email của bạn.';
        }

        // Lưu email tạm vào session để dùng cho bước xác thực
        $_SESSION['reset_email'] = $email;
        include_once("./Views/user/resetPassword.php");
    }

    // Xử lý xác thực OTP và cập nhật mật khẩu mới
    function submitResetPassword()
    {
        $email = $_SESSION['reset_email'] ?? '';
        $otp = $_POST['otp'] ?? '';
        $newPass = $_POST['mat_khau'] ?? '';
        $confirm = $_POST['mat_khau_xac_nhan'] ?? '';

        if (empty($email) || empty($otp) || empty($newPass)) {
            $_SESSION['info'] = 'Vui lòng điền đầy đủ thông tin.';
            echo "<script>window.location.href='?ctrl=user&act=forgotPassword';</script>";
            exit;
        }
        if ($newPass !== $confirm) {
            $_SESSION['info'] = 'Mật khẩu mới và xác nhận không khớp.';
            include_once("./Views/user/resetPassword.php");
            exit;
        }

        include_once("./Models/Users.php");
        $userModel = new Users();
        $row = $userModel->getValidPasswordReset($email, $otp);
        if (!$row) {
            $_SESSION['info'] = 'Mã OTP không hợp lệ hoặc đã hết hạn.';
            include_once("./Views/user/resetPassword.php");
            exit;
        }

        // Cập nhật mật khẩu
        $userModel->updatePasswordByEmail($email, $newPass);
        // Đánh dấu OTP đã dùng
        $userModel->markPasswordResetUsed($row['id']);

        // Xóa session tạm
        unset($_SESSION['reset_email']);

        $_SESSION['success'] = 'Đổi mật khẩu thành công. Vui lòng đăng nhập bằng mật khẩu mới.';
        echo "<script>window.location.href='?ctrl=user&act=login';</script>";
        exit;
    }
    function forgot(){
        $email = $_POST['email'] ?? '';
    
        if (empty($email)) {
            $_SESSION['info'] = "Vui lòng nhập email";
            header("Location: index.php?ctrl=user&act=forgot");
            exit;
        }
    
        include_once "./Models/Users.php";
        $userModel = new Users();
        $user = $userModel->findByEmail($email);
    
        if (!$user) {
            $_SESSION['info'] = "Email chưa đăng ký, vui lòng tạo tài khoản";
            header("Location: index.php?ctrl=user&act=forgot");        
            exit;
        }
    
         $token = bin2hex(random_bytes(16));
        $userModel->updateToken($user['id'], $token);
    
        require __DIR__ . '/../../PHPMailer-master/src/PHPMailer.php';
        require __DIR__ . '/../../PHPMailer-master/src/SMTP.php';
        require __DIR__ . '/../../PHPMailer-master/src/Exception.php';
    
        $mail = new PHPMailer\PHPMailer\PHPMailer(true);
    
        try {
            $mail->isSMTP();
            $mail->CharSet   = "utf-8";
            $mail->Host      = 'smtp.gmail.com';
            $mail->SMTPAuth  = true;
            $mail->Username  = 'nhhgias1@gmail.com';
            $mail->Password  = 'rnon wwxp ywds echy';
            $mail->SMTPSecure = 'ssl';
            $mail->Port      = 465;
    
            $mail->setFrom('nhhgias1@gmail.com', 'Admin');
            $mail->addAddress($user['email'], $user['ho_ten'] ?? 'Người dùng');
    
            $mail->isHTML(true);
            $mail->Subject = 'Khôi phục mật khẩu';
            $mail->Body = "
                Xin chào <b>{$user['ho_ten']}</b>,<br>
                Đây là mã token xác thực của bạn:<br><br>
                <b style='font-size:20px'>{$token}</b><br><br>
                Nhập mã token này tại trang đổi mật khẩu để đặt lại mật khẩu mới.
            ";
    
    
            $mail->send();
    
            $_SESSION['info'] = "Email khôi phục đã được gửi!";
            header("Location: index.php?ctrl=user&act=reset");
            exit;
    
        } catch (Exception $e) {
            $_SESSION['info'] = "Không thể gửi mail: ".$mail->ErrorInfo;
            header("Location: index.php?ctrl=user&act=forgot");
            exit;
        }}
    function updateLocation() {
        // Clear any previous output
        if (ob_get_level()) {
            ob_end_clean();
        }
        
        if (!isset($_SESSION['user'])) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'User not logged in']);
            exit;
        }

        if (!isset($_POST['update_location']) || !isset($_POST['dia_chi'])) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Invalid request']);
            exit;
        }

        include_once("./Models/Users.php");
        $userModel = new Users();
        
        $id = $_SESSION['user']['id'];
        $dia_chi = trim($_POST['dia_chi']);
        
        // Update user address in database
        include_once("./Models/Database.php");
        $db = new Database();
        $sql = "UPDATE nguoi_dung SET dia_chi = ? WHERE id = ?";
        $result = $db->update($sql, $dia_chi, $id);
        
        header('Content-Type: application/json');
        if ($result) {
            // Update session with new address
            $user = $userModel->getUsersById($id);
            $_SESSION['user'] = $user;
            
            echo json_encode(['success' => true, 'message' => 'Address updated successfully', 'address' => $dia_chi]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to update address']);
        }
        exit;
    }

    function verify_token() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            
            $token = $_POST['token'];
            $password = $_POST['password'];
            $password_confirm = $_POST['password_confirm'];
    
            if ($password !== $password_confirm) {
                $_SESSION['info'] = "Mâ?t khâ?u không khô?p!";
                header("Location: index.php?ctrl=user&act=show_verify_token");
                exit;
            }
    
            include_once("./Models/Users.php");
            $userModel = new Users();
            $user = $userModel->findByToken($token);
    
            if (!$user) {
                $_SESSION['info'] = "Token không hô?p lê? ho?âc â?â hê?n!";
                header("Location: index.php?ctrl=user&act=show_verify_token");
                exit;
            }
    
            $userModel->updatePassword($user['id'], md5($password));
    
            $userModel->clearToken($user['id']);
    
            $_SESSION['info'] = "Dô?i mâ?t khâ?u thành công!";
            header("Location: index.php?ctrl=home&act=login");
        }
    }
}
