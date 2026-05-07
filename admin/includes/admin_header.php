<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản trị - Thế Giới Di Động</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap');
        body { font-family: 'Roboto', sans-serif; margin: 0; background: #f0f2f5; color: #333; }
        
        /* Cấu trúc Sidebar Đen - Vàng chuẩn TGDĐ */
        .sidebar { 
            width: 260px; 
            background: #111; /* Đen tuyền hiện đại */
            color: #fff; 
            position: fixed; 
            height: 100%; 
            top: 0; 
            left: 0; 
            padding-top: 30px; 
            box-shadow: 4px 0 15px rgba(0,0,0,0.1);
        }
        .sidebar h3 { 
            text-align: center; 
            margin-bottom: 30px; 
            background: #ffd400; /* Vàng TGDĐ */
            color: #000;
            display: inline-block;
            margin-left: 25px;
            padding: 10px 20px;
            border-radius: 30px;
            font-size: 18px;
        }
        .sidebar a { 
            display: block; 
            color: #a0a5aa; 
            padding: 16px 25px; 
            text-decoration: none; 
            font-size: 15px;
            font-weight: 500;
            transition: all 0.3s;
            border-left: 4px solid transparent;
        }
        .sidebar a:hover, .sidebar a.active { 
            background: rgba(255, 212, 0, 0.1); 
            color: #ffd400; 
            border-left: 4px solid #ffd400;
        }
        .sidebar a i {
            width: 25px;
            font-size: 18px;
            text-align: center;
            margin-right: 10px;
        }

        /* Vùng nội dung chính */
        .content { 
            margin-left: 260px; 
            padding: 30px; 
            min-height: 100vh; 
        }
        .header-adm { 
            background: white; 
            padding: 20px 30px; 
            box-shadow: 0 4px 20px rgba(0,0,0,0.05); 
            margin-bottom: 30px; 
            border-radius: 12px; 
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .header-adm-title {
            font-size: 20px;
            font-weight: 700;
            color: #111;
        }
        .header-adm-user {
            background: #f8f9fa;
            padding: 8px 15px;
            border-radius: 30px;
            font-weight: 500;
            font-size: 14px;
        }
        .header-adm-user i { color: #ffd400; margin-right: 5px; font-size: 16px;}

        /* Bảng hiển thị sang trọng */
        table { 
            width: 100%; 
            border-collapse: separate; 
            border-spacing: 0;
            margin-top: 10px; 
            background: white; 
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.03);
        }
        th, td { 
            padding: 16px 20px; 
            border-bottom: 1px solid #f0f0f0; 
            text-align: left; 
        }
        th { 
            background: #fafafa; 
            font-weight: 700;
            color: #444;
            text-transform: uppercase;
            font-size: 13px;
            letter-spacing: 0.5px;
        }
        tr:last-child td { border-bottom: none; }
        
        .form-box {
            background: #fff; 
            padding: 30px; 
            border-radius: 12px; 
            margin-bottom: 30px; 
            box-shadow: 0 4px 15px rgba(0,0,0,0.03);
            border-top: 4px solid #ffd400;
        }
        .btn-primary {
            padding: 12px 24px; 
            background: #ffd400; 
            color: #111; 
            font-weight: 700; 
            border: none; 
            border-radius: 8px; 
            cursor: pointer;
            transition: all 0.3s;
        }
        .btn-primary:hover {
            box-shadow: 0 4px 12px rgba(255, 212, 0, 0.4);
            transform: translateY(-2px);
        }
        
        /* Dropdown Menu Styles */
        .submenu {
            display: none;
            background: #0a0a0a;
        }
        .submenu a {
            padding-left: 55px;
            font-size: 14px;
        }
        .submenu a i {
            font-size: 14px;
        }
        .has-submenu.open .submenu {
            display: block;
        }
        .has-submenu.open > a .fa-chevron-down {
            transform: rotate(180deg);
        }
        .sidebar .fa-chevron-down {
            transition: transform 0.3s;
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <h3>TGDĐ ADMIN</h3>
        <a href="index.php"><i class="fa-solid fa-chart-pie"></i> Bảng điều khiển</a>
        
        <div class="has-submenu">
            <a href="#" onclick="toggleSubmenu(event, this)"><i class="fa-solid fa-box"></i> Quản lý Hàng hóa <i class="fa-solid fa-chevron-down" style="float:right; margin-top:3px; font-size:12px;"></i></a>
            <div class="submenu">
                <a href="products.php"><i class="fa-solid fa-list"></i> Danh sách Sản phẩm</a>
                <a href="add_product.php"><i class="fa-solid fa-plus-circle"></i> Thêm Sản Phẩm</a>
            </div>
        </div>

        <a href="orders.php"><i class="fa-solid fa-cart-shopping"></i> Quản lý Đơn hàng</a>
        <a href="users.php"><i class="fa-solid fa-users"></i> Quản lý Tài khoản</a>
        <a href="manage_admins.php"><i class="fa-solid fa-user-shield"></i> Tài khoản Admin</a>
        <a href="../index.php" target="_blank"><i class="fa-solid fa-arrow-up-right-from-square"></i> Xem Website</a>
        <a href="login.php?logout=1" style="margin-top: 50px; color: #ff6b6b;"><i class="fa-solid fa-right-from-bracket"></i> Đăng xuất hệ thống</a>
    </div>

    <script>
    function toggleSubmenu(e, el) {
        e.preventDefault();
        let parent = el.parentElement;
        parent.classList.toggle('open');
    }
    </script>
    <div class="content">
        <div class="header-adm">
            <div class="header-adm-title">
                HỆ THỐNG QUẢN TRỊ NỘI BỘ
            </div>
            <div class="header-adm-user">
                <i class="fa-solid fa-circle-user"></i> Xin chào, Quản trị viên
            </div>
        </div>
