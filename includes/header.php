<?php
// Khởi tạo session + auth_check (đọc cookie tự động)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/auth_check.php';
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thế Giới Di Động</title>
    
    <!-- Base tag cho URL Friendly -->
    <base href="/moi/">

    <link rel="stylesheet" href="style.css?v=<?= time() ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body>
    <div class="top-red-banner" style="background-color: #d70018;">
        <img src="img/1.png" style="width: 1200px; height: 44px; display: block; margin: 0 auto; object-fit: cover;"
            onerror="this.style.display='none'">
    </div>
    <header class="header">
        <div class="container">
            <div class="header-top">
                <a href="/moi/" class="logo">
                    <img src="img/76.jpg" alt="Logo">
                </a>
                <div class="search-box">
                    <i class="fa-solid fa-magnifying-glass search-ic"></i>
                    <input type="text" placeholder="MacBook Neo">
                </div>

                <?php if (is_logged_in()): ?>
                <!-- Đã đăng nhập -->
                <div class="header-btn" style="position:relative;" id="user-menu-btn">
                    <a href="#" style="color: inherit; text-decoration: none;" onclick="document.getElementById('user-dropdown').classList.toggle('show'); return false;">
                        <i class="fa-solid fa-user-check" style="color:#4caf50;"></i>
                        <?= htmlspecialchars($_SESSION['user_name'] ?: $_SESSION['user_email']) ?>
                        <i class="fa-solid fa-chevron-down" style="font-size:10px; margin-left:3px;"></i>
                    </a>
                    <div id="user-dropdown" style="display:none; position:absolute; top:100%; right:0; background:#fff; border:1px solid #eee; border-radius:8px; min-width:180px; box-shadow:0 8px 20px rgba(0,0,0,0.1); z-index:999; margin-top:8px; overflow:hidden;">
                        <div style="padding:12px 15px; border-bottom:1px solid #f0f0f0; font-size:13px; color:#888;">
                            <i class="fa-solid fa-envelope" style="margin-right:5px;"></i><?= htmlspecialchars($_SESSION['user_email']) ?>
                        </div>
                        <a href="my_orders.php" style="display:block; padding:12px 15px; border-bottom:1px solid #f0f0f0; color:#333; text-decoration:none; font-size:14px;">
                            <i class="fa-solid fa-clipboard-list" style="margin-right:5px; color:#288ad6;"></i> Lịch sử đơn hàng
                        </a>
                        <a href="logout.php" style="display:block; padding:12px 15px; color:#d70018; text-decoration:none; font-size:14px; font-weight:bold;">
                            <i class="fa-solid fa-right-from-bracket" style="margin-right:5px;"></i> Đăng xuất
                        </a>
                    </div>
                </div>
                <style>
                    #user-dropdown.show { display:block !important; }
                </style>
                <script>
                    document.addEventListener('click', function(e) {
                        var btn = document.getElementById('user-menu-btn');
                        var dd = document.getElementById('user-dropdown');
                        if (btn && dd && !btn.contains(e.target)) { dd.classList.remove('show'); }
                    });
                </script>
                <?php else: ?>
                <!-- Chưa đăng nhập -->
                <div class="header-btn">
                    <a href="login.php" style="color: inherit; text-decoration: none;">
                        <i class="fa-regular fa-user"></i> Đăng nhập
                    </a>
                </div>
                <?php endif; ?>

                <div class="header-btn" style="background:rgba(255,255,255,0.15); border-radius:4px; padding:6px 12px; margin-right:10px;">
                    <a href="my_orders.php" style="color: inherit; text-decoration: none; display:flex; align-items:center; gap:5px;">
                        <span style="font-size:12px; line-height:1.2; text-align:right;">Lịch sử<br><b>Đơn hàng</b></span>
                    </a>
                </div>
                <div class="header-btn">
                    <a href="gio-hang" style="color: inherit; text-decoration: none;">
                        <i class="fa-solid fa-cart-shopping"></i> Giỏ hàng
                    </a>
                </div>
                <div class="header-btn location-btn">
                    <i class="fa-solid fa-location-dot"></i> <span style="margin: 0 4px;">Hồ Chí Minh</span> <i
                        class="fa-solid fa-chevron-right small-chev" style="margin-left: 0;"></i>
                </div>
            </div>
            <div class="header-bottom">
                <a href="dien-thoai"><i class="fa-solid fa-mobile-screen"></i> Điện thoại</a>
                <a href="laptop"><i class="fa-solid fa-laptop"></i> Laptop</a>
                <a href="apple"><i class="fa-brands fa-apple"></i> Apple</a>
                <a href="phu-kien"><i class="fa-solid fa-headphones"></i> Phụ kiện <i class="fa-solid fa-chevron-down small"></i></a>
                <a href="dong-ho"><i class="fa-regular fa-clock"></i> Smartwatch</a>
                <a href="dong-ho"><i class="fa-solid fa-clock"></i> Đồng hồ</a>
                <a href="tablet"><i class="fa-solid fa-tablet-screen-button"></i> Tablet</a>
                <a href="may-cu"><i class="fa-solid fa-retweet"></i> Máy cũ, Thu cũ <i class="fa-solid fa-chevron-down small"></i></a>
                <a href="pc-may-in"><i class="fa-solid fa-desktop"></i> Màn hình, Máy in <i class="fa-solid fa-chevron-down small"></i></a>
                <a href="sim"><i class="fa-solid fa-sim-card"></i> Sim, Thẻ cào <i class="fa-solid fa-chevron-down small"></i></a>
                <a href="/moi/"><i class="fa-solid fa-bolt"></i> Dịch vụ tiện ích <i class="fa-solid fa-chevron-down small"></i></a>
            </div>
        </div>
    </header>

    <?php if (basename($_SERVER['SCRIPT_NAME']) === 'index.php'): ?>
    <a href="khuyen-mai.php" class="sticky-banner left-banner" style="display:block;">
        <img src="img/3.png" alt="Có AI">
    </a>
    <a href="khuyen-mai.php" class="sticky-banner right-banner" style="display:block;">
        <img src="img/3.png" alt="Có AI">
    </a>
    <?php endif; ?>

    <script>
        // Khi kéo cuộn qua top banner (44px), hiển thị mỗi header-top bám theo
        window.addEventListener('scroll', function() {
            const header = document.querySelector('.header');
            if (window.scrollY > 44) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }
        });
    </script>
