<?php 
require_once '../includes/config.php';
include 'includes/admin_header.php'; 
?>

<div style="font-size: 24px; font-weight:700; margin-bottom: 10px; color:#111;">Bảng điều khiển tổng quan</div>
<p style="color:#666; margin-bottom:30px; font-size:15px;">Theo dõi tình trạng hoạt động của toàn bộ hệ thống siêu thị Điện Máy, Thế Giới Di Động.</p>

<div style="display:grid; grid-template-columns: repeat(3, 1fr); gap: 25px; margin-top:20px;">
    <div style="background: linear-gradient(135deg, #111 0%, #333 100%); color:white; padding: 30px; border-radius:16px; box-shadow:0 10px 25px rgba(0,0,0,0.15); position: relative; overflow:hidden;">
        <i class="fa-solid fa-mobile-screen" style="position:absolute; right:-20px; bottom:-20px; font-size:120px; opacity:0.1;"></i>
        <h3 style="margin:0 0 15px 0; font-size:14px; text-transform:uppercase; letter-spacing:1px; color:#ffd400;"><i class="fa-solid fa-box-open" style="margin-right:8px;"></i> Tổng sản phẩm</h3>
        <p style="font-size:42px; font-weight:700; margin:0; line-height:1;">120</p>
    </div>
    <div style="background: linear-gradient(135deg, #ffd400 0%, #f39c12 100%); color:#111; padding: 30px; border-radius:16px; box-shadow:0 10px 25px rgba(255,212,0,0.3);position: relative; overflow:hidden;">
        <i class="fa-solid fa-image" style="position:absolute; right:-20px; bottom:-20px; font-size:120px; opacity:0.15;"></i>
        <h3 style="margin:0 0 15px 0; font-size:14px; text-transform:uppercase; letter-spacing:1px;"><i class="fa-solid fa-images" style="margin-right:8px;"></i> Banner quảng cáo</h3>
        <p style="font-size:42px; font-weight:700; margin:0; line-height:1;">15</p>
    </div>
    <div style="background: #fff; color:#111; padding: 30px; border-radius:16px; box-shadow:0 4px 15px rgba(0,0,0,0.05); position: relative; overflow:hidden;">
        <i class="fa-solid fa-users" style="position:absolute; right:-20px; bottom:-20px; font-size:120px; opacity:0.03;"></i>
        <h3 style="margin:0 0 15px 0; font-size:14px; text-transform:uppercase; letter-spacing:1px; color:#666;"><i class="fa-solid fa-chart-line" style="margin-right:8px;"></i> Lượng truy cập</h3>
        <p style="font-size:42px; font-weight:700; margin:0; line-height:1; color:#005be4">1.2<span style="font-size:24px">Tr</span></p>
    </div>
</div>

<?php include 'includes/admin_footer.php'; ?>
