<?php
session_start();
require_once '../includes/config.php';

if (isset($_SESSION['admin_logged_in'])) {
    header("Location: index.php");
    exit();
}

$error = '';
$success = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user = $_POST['username'] ?? '';
    $pass = $_POST['password'] ?? '';
    $confirm = $_POST['password_confirm'] ?? '';
    
    if (empty($user) || empty($pass) || empty($confirm)) {
        $error = "Vui lòng nhập đầy đủ thông tin.";
    } elseif ($pass !== $confirm) {
        $error = "Mật khẩu xác nhận không khớp.";
    } else {
        $stmt = $conn->prepare("SELECT id FROM admins WHERE username = ?");
        $stmt->bind_param("s", $user);
        $stmt->execute();
        $res = $stmt->get_result();
        
        if ($res->num_rows > 0) {
            $error = "Tên đăng nhập đã tồn tại.";
        } else {
            $hashed = password_hash($pass, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO admins (username, password, status) VALUES (?, ?, 'pending')");
            $stmt->bind_param("ss", $user, $hashed);
            if ($stmt->execute()) {
                $success = "Đăng ký thành công! Vui lòng chờ quản trị viên phê duyệt để có thể đăng nhập.";
            } else {
                $error = "Lỗi hệ thống, không thể đăng ký.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng ký Quản trị - TGDĐ</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap');
        body { margin: 0; font-family: 'Roboto', sans-serif; background: linear-gradient(135deg, #fdfbfb 0%, #ebedee 100%); display: flex; justify-content: center; align-items: center; height: 100vh; }
        .login-wrapper { background: #fff; padding: 40px; border-radius: 16px; box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08); width: 380px; text-align: center; }
        .logo-tgdd { background: #ffd400; color: #000; display: inline-block; padding: 10px 20px; border-radius: 30px; font-weight: 700; font-size: 24px; margin-bottom: 30px; letter-spacing: -0.5px; }
        .logo-tgdd i { margin-right: 5px; }
        .input-group { position: relative; margin-bottom: 20px; }
        .input-group i { position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: #888; }
        .input-group input { width: 100%; padding: 14px 15px 14px 45px; border: 1px solid #e0e0e0; border-radius: 8px; box-sizing: border-box; font-size: 15px; outline: none; transition: all 0.3s; }
        .input-group input:focus { border-color: #ffd400; box-shadow: 0 0 0 3px rgba(255, 212, 0, 0.2); }
        .btn-login { background: #ffd400; color: #000; width: 100%; padding: 14px; border: none; border-radius: 8px; font-size: 16px; font-weight: 700; cursor: pointer; transition: all 0.3s; margin-bottom: 15px; }
        .btn-login:hover { background: #f3ca00; transform: translateY(-2px); box-shadow: 0 4px 10px rgba(255, 212, 0, 0.4); }
        .login-footer { margin-top: 15px; font-size: 14px; color: #555; }
        .login-footer a { color: #288ad6; text-decoration: none; font-weight: 500; }
        .login-footer a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="login-wrapper">
        <div class="logo-tgdd">
            <i class="fa-solid fa-user-plus"></i> Đăng Ký Admin
        </div>
        <form action="" method="POST">
            <?php if ($error): ?>
            <div style="background: rgba(215,0,24,0.1); color: #d70018; padding: 10px; border-radius: 8px; margin-bottom: 20px; font-size: 14px; font-weight: 500; text-align: left;">
                <i class="fa-solid fa-circle-exclamation" style="margin-right: 5px;"></i> <?= $error ?>
            </div>
            <?php endif; ?>
            <?php if ($success): ?>
            <div style="background: #e8f8ec; color: #28a745; padding: 10px; border-radius: 8px; margin-bottom: 20px; font-size: 14px; font-weight: 500; text-align: left;">
                <i class="fa-solid fa-circle-check" style="margin-right: 5px;"></i> <?= $success ?>
            </div>
            <?php endif; ?>
            <div class="input-group">
                <i class="fa-regular fa-user"></i>
                <input type="text" name="username" placeholder="Tên đăng nhập" required>
            </div>
            <div class="input-group">
                <i class="fa-solid fa-lock"></i>
                <input type="password" name="password" placeholder="Mật khẩu" required>
            </div>
            <div class="input-group">
                <i class="fa-solid fa-lock"></i>
                <input type="password" name="password_confirm" placeholder="Xác nhận mật khẩu" required>
            </div>
            <button type="submit" class="btn-login">ĐĂNG KÝ TÀI KHOẢN</button>
        </form>
        <div class="login-footer">
            Đã có tài khoản? <a href="login.php">Đăng nhập ngay</a>
        </div>
    </div>
</body>
</html>
