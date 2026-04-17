<?php

class Usercontroller
{
    private function ensureCsrfToken()
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['csrf_token'];
    }

    private function verifyCsrfToken()
    {
        $token = $_POST['csrf_token'] ?? '';
        $sessionToken = $_SESSION['csrf_token'] ?? '';

        return $token !== '' && $sessionToken !== '' && hash_equals($sessionToken, $token);
    }

    private function jsRedirect($url)
    {
        $safeUrl = json_encode($url, JSON_UNESCAPED_SLASHES);
        echo "<script>window.location.href={$safeUrl};</script>";
        exit;
    }

    private function requireLogin()
    {
        if (!isset($_SESSION['user'])) {
            $this->jsRedirect('?ctrl=user&act=login');
        }
    }

    function login()
    {
        $this->ensureCsrfToken();
        include_once("./Views/user/login.php");
    }

    function submitLogin()
    {
        include_once("./Models/Users.php");
        $userModel = new Users();

        if (!$this->verifyCsrfToken()) {
            $_SESSION['info'] = 'Phiên làm việc đã hết hạn. Vui lòng thử lại.';
            $this->jsRedirect('index.php?ctrl=user&act=login');
        }

        $email = trim($_POST['email'] ?? '');
        $mat_khau = (string)($_POST['mat_khau'] ?? '');
        $_SESSION['old_login_email'] = $email;

        if ($email === '' || $mat_khau === '') {
            $_SESSION['info'] = 'Vui lòng nhập đầy đủ Email và Mật khẩu.';
            $this->jsRedirect('index.php?ctrl=user&act=login');
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['info'] = 'Email không hợp lệ. Vui lòng kiểm tra lại.';
            $this->jsRedirect('index.php?ctrl=user&act=login');
        }

        $user = $userModel->authenticate($email, $mat_khau);
        if (!$user) {
            $_SESSION['info'] = 'Email hoặc mật khẩu không chính xác.';
            $this->jsRedirect('index.php?ctrl=user&act=login');
        }

        session_regenerate_id(true);
        unset($user['mat_khau']);
        $_SESSION['user'] = $user;
        $_SESSION['message'] = 'Đăng nhập thành công.';

        if (($user['vai_tro'] ?? '') === 'admin') {
            $this->jsRedirect('admin.php');
        }

        $this->jsRedirect('index.php?ctrl=page&act=home');
    }

    function register()
    {
        $this->ensureCsrfToken();
        include_once("./Views/user/register.php");
    }

    function postRegister()
    {
        if (!$this->verifyCsrfToken()) {
            $_SESSION['info'] = 'Phiên làm việc đã hết hạn. Vui lòng thử lại.';
            $this->jsRedirect('?ctrl=user&act=register');
        }

        $email = trim($_POST['email'] ?? '');
        $mat_khau = (string)($_POST['mat_khau'] ?? '');
        $mat_khau_xac_nhan = (string)($_POST['mat_khau_xac_nhan'] ?? '');
        $so_dien_thoai_raw = trim($_POST['so_dien_thoai'] ?? '');
        $so_dien_thoai = preg_replace('/\D+/', '', $so_dien_thoai_raw);
        $ho_ten = trim($_POST['ho_ten'] ?? '');
        $agree_terms = isset($_POST['agree_terms']) && $_POST['agree_terms'] === '1';

        $_SESSION['old_register'] = [
            'email' => $email,
            'so_dien_thoai' => $so_dien_thoai_raw,
            'ho_ten' => $ho_ten,
        ];

        if ($ho_ten === '' || $email === '' || $so_dien_thoai === '' || $mat_khau === '' || $mat_khau_xac_nhan === '') {
            $_SESSION['info'] = 'Vui lòng điền đầy đủ thông tin đăng ký.';
            $this->jsRedirect('?ctrl=user&act=register');
        }
        if (!$agree_terms) {
            $_SESSION['info'] = 'Vui lòng đồng ý với điều khoản của LUXORA để tiếp tục.';
            $this->jsRedirect('?ctrl=user&act=register');
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['info'] = 'Email không hợp lệ. Vui lòng kiểm tra lại.';
            $this->jsRedirect('?ctrl=user&act=register');
        }
        if (strlen($so_dien_thoai) < 9 || strlen($so_dien_thoai) > 11) {
            $_SESSION['info'] = 'Số điện thoại không hợp lệ (vui lòng nhập 9–11 chữ số).';
            $this->jsRedirect('?ctrl=user&act=register');
        }
        if (strlen($mat_khau) < 6) {
            $_SESSION['info'] = 'Mật khẩu phải có ít nhất 6 ký tự.';
            $this->jsRedirect('?ctrl=user&act=register');
        }
        if ($mat_khau !== $mat_khau_xac_nhan) {
            $_SESSION['info'] = 'Mật khẩu và mật khẩu xác nhận không khớp.';
            $this->jsRedirect('?ctrl=user&act=register');
        }

        include_once("./Models/Users.php");
        $userModel = new Users();
        if ($userModel->getUsersByEmail($email)) {
            $_SESSION['info'] = 'Email đã tồn tại. Vui lòng dùng email khác.';
            $this->jsRedirect('?ctrl=user&act=register');
        }

        $createdId = $userModel->createUser($email, $mat_khau, $so_dien_thoai, $ho_ten);
        if (!$createdId) {
            $_SESSION['info'] = 'Không thể tạo tài khoản. Vui lòng thử lại.';
            $this->jsRedirect('?ctrl=user&act=register');
        }

        try {
            include_once("./Models/MailNotifier.php");
            $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
            $ua = $_SERVER['HTTP_USER_AGENT'] ?? 'unknown';
            $time = date('d/m/Y H:i:s');
            $subject = '[LUXORA] Có tài khoản mới đăng ký';
            $message = "Có người vừa đăng ký tài khoản.\n\n"
                . "Họ tên: {$ho_ten}\n"
                . "Email: {$email}\n"
                . "SĐT: {$so_dien_thoai}\n"
                . "Thời gian: {$time}\n"
                . "IP: {$ip}\n"
                . "User-Agent: {$ua}\n";
            MailNotifier::notifyAdmin($subject, $message);
        } catch (Throwable $e) {
            // ignore mail errors
        }

        unset($_SESSION['old_register']);
        $_SESSION['message'] = 'Đăng ký thành công. Vui lòng đăng nhập.';
        $this->jsRedirect('?ctrl=user&act=login');
    }

    function logout()
    {
        unset($_SESSION['user']);
        $_SESSION['message'] = 'Đăng xuất thành công.';
        $this->jsRedirect('?ctrl=page&act=home');
    }

    function profile()
    {
        $this->requireLogin();
        include_once("./Models/Users.php");
        $userModel = new Users();
        $user = $userModel->getUsersById($_SESSION['user']['id']);
        include_once("./Views/user/profile.php");
    }

    function editProfile()
    {
        $this->requireLogin();
        include_once("./Models/Users.php");
        $userModel = new Users();
        $user = $userModel->getUsersById($_SESSION['user']['id']);
        include_once("./Views/user/editProfile.php");
    }

    function updateProfile()
    {
        $this->requireLogin();
        include_once("./Models/Users.php");
        $userModel = new Users();

        $id = (int)$_SESSION['user']['id'];
        $ten = trim($_POST['ten'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $dia_chi = trim($_POST['dia_chi'] ?? '');
        $so_dien_thoai = trim($_POST['so_dien_thoai'] ?? '');

        $hinh_anh = '';
        $remove_avatar = isset($_POST['remove_avatar']) && $_POST['remove_avatar'] == '1';

        $currentUser = $userModel->getUsersById($id);
        $oldImage = $currentUser['hinh_anh'] ?? '';

        if ($remove_avatar) {
            $hinh_anh = '';
            if (!empty($oldImage) && file_exists($oldImage)) {
                @unlink($oldImage);
            }
        } elseif (isset($_FILES['hinh_anh']) && $_FILES['hinh_anh']['error'] == 0) {
            $file = $_FILES['hinh_anh'];
            $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
            $maxSize = 2 * 1024 * 1024;

            $fileType = mime_content_type($file['tmp_name']);
            if (!in_array($fileType, $allowedTypes)) {
                $_SESSION['message'] = 'Chỉ chấp nhận file ảnh (JPG, PNG, GIF, WEBP).';
                $this->jsRedirect('?ctrl=user&act=editProfile');
            }

            if ($file['size'] > $maxSize) {
                $_SESSION['message'] = 'Kích thước file không được vượt quá 2MB.';
                $this->jsRedirect('?ctrl=user&act=editProfile');
            }

            $uploadDir = './public/img/';
            if (!file_exists($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            $fileExtension = pathinfo($file['name'], PATHINFO_EXTENSION);
            $fileName = 'avatar_' . $id . '_' . time() . '.' . $fileExtension;
            $uploadPath = $uploadDir . $fileName;

            if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
                $hinh_anh = $uploadPath;

                if (!empty($oldImage) && file_exists($oldImage) && $oldImage != $hinh_anh) {
                    @unlink($oldImage);
                }
            } else {
                $_SESSION['message'] = 'Có lỗi xảy ra khi upload ảnh.';
                $this->jsRedirect('?ctrl=user&act=editProfile');
            }
        } else {
            $hinh_anh = $oldImage;
        }

        include_once("./Models/Database.php");
        $db = new Database();

        if ($hinh_anh !== '') {
            $sql = "UPDATE nguoi_dung SET ho_ten = ?, email = ?, dia_chi = ?, so_dien_thoai = ?, hinh_anh = ? WHERE id = ?";
            $db->update($sql, $ten, $email, $dia_chi, $so_dien_thoai, $hinh_anh, $id);
        } else {
            $sql = "UPDATE nguoi_dung SET ho_ten = ?, email = ?, dia_chi = ?, so_dien_thoai = ?, hinh_anh = NULL WHERE id = ?";
            $db->update($sql, $ten, $email, $dia_chi, $so_dien_thoai, $id);
        }

        $user = $userModel->getUsersById($id);
        unset($user['mat_khau']);
        $_SESSION['user'] = $user;

        $_SESSION['message'] = 'Cập nhật thông tin thành công.';
        $this->jsRedirect('?ctrl=user&act=profile');
    }

    function changePassword()
    {
        $this->requireLogin();
        $this->ensureCsrfToken();
        include_once("./Views/user/changePassword.php");
    }

    function updatePassword()
    {
        $this->requireLogin();
        include_once("./Models/Users.php");
        $userModel = new Users();

        if (!$this->verifyCsrfToken()) {
            $_SESSION['error'] = 'Phiên làm việc đã hết hạn. Vui lòng thử lại.';
            $this->jsRedirect('?ctrl=user&act=changePassword');
        }

        $id = (int)$_SESSION['user']['id'];
        $mat_khau_cu = (string)($_POST['mat_khau_cu'] ?? '');
        $mat_khau_moi = (string)($_POST['mat_khau_moi'] ?? '');
        $xac_nhan_mat_khau = (string)($_POST['xac_nhan_mat_khau'] ?? '');

        $user = $userModel->getUsersById($id);
        $stored = (string)($user['mat_khau'] ?? '');
        if (!$userModel->verifyPasswordValue($mat_khau_cu, $stored)) {
            $_SESSION['error'] = 'Mật khẩu cũ không chính xác.';
            $this->jsRedirect('?ctrl=user&act=changePassword');
        }

        if (strlen($mat_khau_moi) < 6) {
            $_SESSION['error'] = 'Mật khẩu mới phải có ít nhất 6 ký tự.';
            $this->jsRedirect('?ctrl=user&act=changePassword');
        }

        if ($mat_khau_moi !== $xac_nhan_mat_khau) {
            $_SESSION['error'] = 'Mật khẩu mới và xác nhận không khớp.';
            $this->jsRedirect('?ctrl=user&act=changePassword');
        }

        $userModel->updatePassword($id, $mat_khau_moi);
        $_SESSION['success'] = 'Đổi mật khẩu thành công.';
        $this->jsRedirect('?ctrl=user&act=changePassword');
    }

    function forgotPassword()
    {
        $this->ensureCsrfToken();
        include_once("./Views/user/forgotPassword.php");
    }

    function PostForgotPassword()
    {
        if (!$this->verifyCsrfToken()) {
            $_SESSION['info'] = 'Phiên làm việc đã hết hạn. Vui lòng thử lại.';
            $this->jsRedirect('?ctrl=user&act=forgotPassword');
        }

        $email = trim($_POST['email'] ?? '');
        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['info'] = 'Vui lòng nhập email hợp lệ.';
            $this->jsRedirect('?ctrl=user&act=forgotPassword');
        }

        include_once("./Models/Users.php");
        $userModel = new Users();
        $user = $userModel->getUsersByEmail($email);
        if (!$user) {
            $_SESSION['info'] = 'Email không tồn tại trong hệ thống.';
            $this->jsRedirect('?ctrl=user&act=forgotPassword');
        }

        $otp = random_int(100000, 999999);
        $expiresAt = date('Y-m-d H:i:s', time() + 15 * 60);
        $userModel->createPasswordReset($email, (string)$otp, $expiresAt);

        $subject = 'Mã OTP đặt lại mật khẩu';
        $message = "Mã OTP của bạn là: {$otp}\nMã có hiệu lực trong 15 phút.";
        $headers = 'From: no-reply@luxora.local' . "\r\n" . 'Reply-To: no-reply@luxora.local' . "\r\n" . 'X-Mailer: PHP/' . phpversion();

        $sent = @mail($email, $subject, $message, $headers);
        if (!$sent) {
            $_SESSION['info'] = 'Không gửi được email tự động. Vui lòng kiểm tra cấu hình SMTP. Mã OTP đã được tạo (bạn có thể kiểm tra trong DB nếu cần).';
        } else {
            $_SESSION['success'] = 'Mã OTP đã được gửi đến email của bạn.';
        }

        $_SESSION['reset_email'] = $email;
        $this->ensureCsrfToken();
        include_once("./Views/user/resetPassword.php");
    }

    function submitResetPassword()
    {
        if (!$this->verifyCsrfToken()) {
            $_SESSION['info'] = 'Phiên làm việc đã hết hạn. Vui lòng thử lại.';
            $this->jsRedirect('?ctrl=user&act=forgotPassword');
        }

        $email = $_SESSION['reset_email'] ?? '';
        $otp = trim($_POST['otp'] ?? '');
        $newPass = (string)($_POST['mat_khau'] ?? '');
        $confirm = (string)($_POST['mat_khau_xac_nhan'] ?? '');

        if ($email === '' || $otp === '' || $newPass === '' || $confirm === '') {
            $_SESSION['info'] = 'Vui lòng điền đầy đủ thông tin.';
            $this->jsRedirect('?ctrl=user&act=forgotPassword');
        }
        if (strlen($newPass) < 6) {
            $_SESSION['info'] = 'Mật khẩu mới phải có ít nhất 6 ký tự.';
            include_once("./Views/user/resetPassword.php");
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

        $userModel->updatePasswordByEmail($email, $newPass);
        $userModel->markPasswordResetUsed($row['id']);
        unset($_SESSION['reset_email']);

        $_SESSION['message'] = 'Đổi mật khẩu thành công. Vui lòng đăng nhập bằng mật khẩu mới.';
        $this->jsRedirect('?ctrl=user&act=login');
    }

    function forgot()
    {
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
            $_SESSION['info'] = "Không thể gửi mail: " . $mail->ErrorInfo;
            header("Location: index.php?ctrl=user&act=forgot");
            exit;
        }
    }

    function verify_token()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }

        $token = $_POST['token'] ?? '';
        $password = $_POST['password'] ?? '';
        $password_confirm = $_POST['password_confirm'] ?? '';

        if ($password !== $password_confirm) {
            $_SESSION['info'] = "Mật khẩu không khớp!";
            header("Location: index.php?ctrl=user&act=show_verify_token");
            exit;
        }

        include_once("./Models/Users.php");
        $userModel = new Users();
        $user = $userModel->findByToken($token);

        if (!$user) {
            $_SESSION['info'] = "Token không hợp lệ hoặc đã hết hạn!";
            header("Location: index.php?ctrl=user&act=show_verify_token");
            exit;
        }

        $userModel->updatePassword($user['id'], $password);
        $userModel->clearToken($user['id']);

        $_SESSION['info'] = "Đổi mật khẩu thành công!";
        header("Location: index.php?ctrl=user&act=login");
        exit;
    }
}
