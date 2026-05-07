<?php
// includes/auth_check.php
// Hệ thống quản lý phiên đăng nhập bằng Cookie 24h

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Nếu chưa có Session nhưng có Cookie "remember_user" → tự động đăng nhập lại
if (!isset($_SESSION['user_id']) && isset($_COOKIE['remember_user'])) {
    require_once __DIR__ . '/config.php';
    $token = $_COOKIE['remember_user'];
    // Token = base64(user_id:email)
    $decoded = base64_decode($token);
    $parts = explode(':', $decoded, 2);
    if (count($parts) === 2) {
        $uid = intval($parts[0]);
        $email = $parts[1];
        $stmt = $conn->prepare("SELECT id, email, full_name FROM users WHERE id = ? AND email = ?");
        $stmt->bind_param("is", $uid, $email);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_name'] = $user['full_name'];
        }
        $stmt->close();
    }
}

/**
 * Kiểm tra đã đăng nhập chưa
 * @return bool
 */
function is_logged_in() {
    return isset($_SESSION['user_id']) && $_SESSION['user_id'] > 0;
}

/**
 * Bắt buộc đăng nhập - nếu chưa đăng nhập sẽ chuyển hướng sang login.php
 */
function require_login() {
    if (!is_logged_in()) {
        // Lưu trang hiện tại để sau khi đăng nhập quay lại
        $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
        header("Location: login.php?msg=require");
        exit;
    }
}
?>
