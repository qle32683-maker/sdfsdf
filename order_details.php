<?php
session_start();
require_once 'includes/config.php';
require_once 'includes/auth_check.php';
require_login();

$order_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$account_id = intval($_SESSION['user_id']);

// Lấy thông tin đơn hàng (Join với products để lấy ảnh)
$sql = "SELECT o.*, p.image_url, p.price as unit_price 
        FROM orders o 
        LEFT JOIN products p ON o.product_id = p.id 
        WHERE o.id = $order_id AND o.account_id = $account_id";
$result = $conn->query($sql);

if (!$result || $result->num_rows == 0) {
    die("<div style='text-align:center; padding:50px; font-family:sans-serif;'>Không tìm thấy đơn hàng hoặc bạn không có quyền xem!<br><a href='my_orders.php'>Quay lại</a></div>");
}

$order = $result->fetch_assoc();
$is_delivering = ($order['status'] == 'Đang giao' || $order['status'] == 'dang giao');

include 'includes/header.php';
?>
<style>
body { background: #f5f5f5; }
.od-wrapper { max-width: 800px; margin: 30px auto 60px; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }

/* Status Header */
.od-top { display: flex; justify-content: space-between; align-items: center; background: #fff; padding: 15px 20px; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.05); margin-bottom: 12px; }
.od-back { color: #555; text-decoration: none; font-size: 14px; font-weight: 500; display: flex; align-items: center; gap: 8px; }
.od-back:hover { color: #ee4d2d; }
.od-status-text { text-transform: uppercase; color: #ee4d2d; font-weight: 600; font-size: 14px; display: flex; align-items: center; gap: 6px; }

/* Workflow / Timeline */
.od-timeline-box { background: #fff; padding: 30px 20px; border-radius: 8px; margin-bottom: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.05); }
.od-timeline { display: flex; justify-content: space-between; position: relative; max-width: 600px; margin: 0 auto; }
.od-timeline::before { content:''; position:absolute; top:20px; left:10%; right:10%; height:4px; background:#e0e0e0; z-index:1; }
.od-step { position: relative; z-index: 2; text-align: center; width: 33.33%; }
.od-icon { width: 44px; height: 44px; background: #e0e0e0; color: #fff; border-radius: 50%; display: flex; justify-content: center; align-items: center; margin: 0 auto 10px; font-size: 20px; outline: 4px solid #fff; transition: 0.3s; }
.od-step.active .od-icon { background: #28a745; }
.od-step.active-orange .od-icon { background: #28a745; /* Shopee uses green/orange, we will use green for success */ }
.od-step-label { font-size: 13px; color: #888; font-weight: 500; }
.od-step.active .od-step-label { color: #333; }
.od-timeline-bar-fill { position:absolute; top:20px; left:16%; height:4px; background:#28a745; z-index:1; transition:0.5s; width: <?php echo $is_delivering ? '68%' : '0%'; ?>; }

/* Address Box */
.od-address-box { background: #fff; padding: 20px; border-radius: 8px; margin-bottom: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.05); position: relative; }
.od-address-box::before { content: ''; position: absolute; top: 0; left: 0; right: 0; height: 3px; background-image: repeating-linear-gradient(45deg, #6fa6d6, #6fa6d6 33px, transparent 0, transparent 41px, #f18d9b 0, #f18d9b 74px, transparent 0, transparent 82px); }
.od-section-title { font-size: 16px; font-weight: 600; color: #111; margin-bottom: 15px; }
.od-addr-content { display: flex; gap: 15px; }
.od-addr-icon { font-size: 20px; color: #ee4d2d; margin-top: 2px; }
.od-addr-details { font-size: 14px; color: #333; line-height: 1.6; }
.od-addr-name { font-size: 15px; font-weight: 600; display:flex; align-items:center; gap:10px; }
.od-addr-phone { color: #888; font-weight: 400; font-size: 13px; }

/* Product Box */
.od-product-box { background: #fff; padding: 20px; border-radius: 8px; margin-bottom: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.05); }
.od-seller { display: flex; align-items: center; gap: 10px; font-size: 14px; font-weight: 600; border-bottom: 1px solid #f0f0f0; padding-bottom: 12px; margin-bottom: 15px; }
.od-product { display: flex; gap: 15px; }
.od-product img { width: 80px; height: 80px; object-fit: contain; border: 1px solid #eee; padding: 5px; border-radius: 4px; }
.od-product-info { flex: 1; display: flex; flex-direction: column; justify-content: center; }
.od-prd-name { font-size: 15px; font-weight: 500; color: #333; line-height: 1.4; margin-bottom: 5px; }
.od-prd-qty { font-size: 13px; color: #888; margin-bottom: 5px; }
.od-prd-price { font-size: 15px; color: #ee4d2d; text-align: right; font-weight: 500; display:flex; align-items:center; height:100%; }

/* Payment Details */
.od-payment-box { background: #fff; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.05); overflow: hidden; }
.od-bill-row { display: flex; justify-content: flex-end; padding: 12px 20px; border-bottom: 1px dashed #f0f0f0; font-size: 13px; color: #555; }
.od-bill-label { margin-right: 20px; width: 150px; text-align: right; }
.od-bill-val { width: 120px; text-align: right; color: #333; }
.od-bill-total { padding: 18px 20px; display: flex; justify-content: flex-end; align-items: center; background: #fafafa; }
.od-bill-total .od-bill-label { font-size: 14px; font-weight: 600; color: #333; }
.od-bill-total .od-bill-val { font-size: 22px; font-weight: bold; color: #ee4d2d; }
</style>

<div class="od-wrapper">
    <!-- Nút trở về & Trạng thái -->
    <div class="od-top">
        <a href="my_orders.php" class="od-back"><i class="fa-solid fa-chevron-left"></i> TRỞ LẠI</a>
        <div class="od-status-text">
            <?php if ($order['status'] == 'Đã hủy' || $order['status'] == 'da huy'): ?>
                <i class="fa-solid fa-ban"></i> ĐƠN HÀNG ĐÃ HỦY
            <?php elseif ($is_delivering): ?>
                <i class="fa-solid fa-truck-fast"></i> ĐƠN HÀNG ĐANG GIAO
            <?php else: ?>
                <i class="fa-solid fa-box"></i> ĐƠN HÀNG ĐANG CHỜ DUYỆT
            <?php endif; ?>
        </div>
    </div>

    <!-- Timeline Shopee Style -->
    <?php if ($order['status'] == 'Đã hủy' || $order['status'] == 'da huy'): ?>
    <div class="od-timeline-box">
        <div class="od-timeline">
            <div class="od-step active" style="width:100%;">
                <div class="od-icon" style="background:#d70018;"><i class="fa-solid fa-ban"></i></div>
                <div class="od-step-label" style="color:#d70018; font-weight:bold;">Đơn Hàng Đã Hủy</div>
            </div>
        </div>
    </div>
    <?php else: ?>
    <div class="od-timeline-box">
        <div class="od-timeline">
            <div class="od-timeline-bar-fill"></div>
            
            <div class="od-step active">
                <div class="od-icon"><i class="fa-solid fa-file-invoice"></i></div>
                <div class="od-step-label">Đơn Hàng Đã Đặt<br><span style="font-size:11px;color:#aaa;"><?= date('H:i d-m-Y', strtotime($order['created_at'])) ?></span></div>
            </div>
            
            <div class="od-step <?= $is_delivering ? 'active' : '' ?>">
                <div class="od-icon"><i class="fa-solid fa-truck-fast"></i></div>
                <div class="od-step-label">Đang Giao Cho ĐVVC</div>
            </div>
            
            <div class="od-step">
                <div class="od-icon"><i class="fa-solid fa-box-open"></i></div>
                <div class="od-step-label">Đã Giao Thành Công</div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Địa chỉ nhận hàng -->
    <div class="od-address-box">
        <div class="od-section-title">Địa Chỉ Nhận Hàng</div>
        <div class="od-addr-content">
            <div class="od-addr-icon"><i class="fa-solid fa-location-dot"></i></div>
            <div class="od-addr-details">
                <div class="od-addr-name">
                    <?= htmlspecialchars($order['customer_name']) ?>
                    <span class="od-addr-phone"><?= htmlspecialchars($order['customer_phone']) ?></span>
                </div>
                <div style="margin-top:5px; color:#555;">
                    <?= htmlspecialchars($order['customer_address']) ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Chi tiết sản phẩm -->
    <div class="od-product-box">
        <div class="od-seller">
            <i class="fa-solid fa-shop" style="color:#888;"></i> Thegioididong Mall <span style="background:#ee4d2d; color:#fff; font-size:10px; padding:2px 5px; border-radius:3px;">Mall</span>
        </div>
        <div class="od-product">
            <img src="<?= htmlspecialchars($order['image_url'] ?: 'img/dt1.jpg') ?>" alt="Product">
            <div class="od-product-info">
                <div class="od-prd-name"><?= htmlspecialchars($order['product_name']) ?></div>
                <div class="od-prd-qty">x<?= $order['quantity'] ?></div>
                <div style="color:#28a745; font-size:12px; border:1px solid #28a745; display:inline-block; padding:2px 6px; border-radius:3px; max-width:max-content; margin-top:2px;">Trả hàng miễn phí 15 ngày</div>
            </div>
            <div class="od-prd-price">
                <?= number_format($order['total_price'], 0, ',', '.') ?>đ
            </div>
        </div>
    </div>

    <!-- Tóm tắt thanh toán -->
    <div class="od-payment-box">
        <div class="od-bill-row">
            <div class="od-bill-label">Tổng tiền hàng</div>
            <div class="od-bill-val"><?= number_format($order['total_price'], 0, ',', '.') ?>đ</div>
        </div>
        <div class="od-bill-row">
            <div class="od-bill-label">Phí vận chuyển</div>
            <div class="od-bill-val" style="color:#888; text-decoration:line-through;">30.000đ</div>
            <div class="od-bill-val" style="color:#28a745; width:auto; text-decoration:none; margin-left:10px;">0đ</div>
        </div>
        <div class="od-bill-row">
            <div class="od-bill-label">Giảm giá phí vận chuyển</div>
            <div class="od-bill-val" style="color:#ee4d2d;">-30.000đ</div>
        </div>
        <div class="od-bill-total">
            <div class="od-bill-label">Thành tiền</div>
            <div class="od-bill-val"><?= number_format($order['total_price'], 0, ',', '.') ?>đ</div>
        </div>
        <div class="od-bill-row" style="background:#fffaf8; border-top:1px solid #f9eee8;">
            <div class="od-bill-label" style="width:200px; display:flex; align-items:center; justify-content:flex-end; gap:8px;">
                <i class="fa-solid fa-money-bill-wave" style="color:#ee4d2d; font-size:16px;"></i> Phương thức thanh toán
            </div>
            <div class="od-bill-val" style="width: auto; font-weight:500;">
                Thanh toán khi nhận hàng (COD)
            </div>
        </div>
    </div>
    </div>

    <!-- Nút Hủy Đơn Hàng -->
    <?php if ($order['status'] != 'Đang giao' && $order['status'] != 'dang giao' && $order['status'] != 'Đã hủy' && $order['status'] != 'da huy'): ?>
    <div style="margin-top:20px; text-align:right;">
        <a href="my_orders.php?cancel_id=<?= $order_id ?>" onclick="return confirm('Bạn có chắc chắn muốn hủy đơn hàng này?');" style="display:inline-block; padding:12px 25px; background:#fff; border:1px solid #ee4d2d; color:#ee4d2d; font-weight:600; text-decoration:none; border-radius:4px; font-size:14px; transition:0.2s; box-shadow:0 1px 3px rgba(0,0,0,0.05);" onmouseover="this.style.background='#ee4d2d'; this.style.color='#fff';" onmouseout="this.style.background='#fff'; this.style.color='#ee4d2d';">HỦY ĐƠN HÀNG</a>
    </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
