<?php
// logout.php - Đăng xuất: Xoá session + Cookie
session_start();

// Xoá toàn bộ session
$_SESSION = [];
session_destroy();

// Xoá cookie remember_user
setcookie('remember_user', '', time() - 3600, '/');

// Quay về trang chủ
header("Location: index.php");
exit;
?>
