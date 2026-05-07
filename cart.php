<?php
session_start();
require_once 'includes/config.php';
require_once 'includes/auth_check.php';
require_login(); // Bắt buộc phải đăng nhập mới được dùng giỏ hàng

// Xử lý Thêm vào giỏ hàng
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add') {
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
    $memory = isset($_POST['memory']) ? $_POST['memory'] : 'Mặc định';
    $color = isset($_POST['color']) ? $_POST['color'] : 'Ngẫu nhiên';
    $buy_type = isset($_POST['buy_type']) ? $_POST['buy_type'] : 'cart';
    
    if ($id > 0) {
        $q = $conn->query("SELECT * FROM products WHERE id = $id");
        if ($q->num_rows > 0) {
            $p = $q->fetch_assoc();
            if (!isset($_SESSION['cart'])) {
                $_SESSION['cart'] = [];
            }
            $cart_key = $id . '_' . md5($memory . $color);
            if (isset($_SESSION['cart'][$cart_key])) {
                $_SESSION['cart'][$cart_key]['qty']++;
            } else {
                $_SESSION['cart'][$cart_key] = [
                    'id' => $id,
                    'name' => $p['name'],
                    'price' => $p['price'],
                    'old_price' => $p['old_price'],
                    'image_url' => $p['image_url'],
                    'memory' => $memory,
                    'color' => $color,
                    'qty' => 1
                ];
            }
        }
    }
    
    // Redirect to cart regardless of buy_type to skip the checkout page
    header("Location: gio-hang");
    exit;
}

// Xoá sản phẩm
if (isset($_GET['remove'])) {
    $key = $_GET['remove'];
    if (isset($_SESSION['cart'][$key])) {
        unset($_SESSION['cart'][$key]);
    }
    header("Location: gio-hang");
    exit;
}

// Cập nhật số lượng
if (isset($_GET['update_qty']) && isset($_GET['key'])) {
    $key = $_GET['key'];
    $action = $_GET['update_qty'];
    if (isset($_SESSION['cart'][$key])) {
        if ($action === 'plus') {
            $_SESSION['cart'][$key]['qty']++;
        } elseif ($action === 'minus' && $_SESSION['cart'][$key]['qty'] > 1) {
            $_SESSION['cart'][$key]['qty']--;
        }
    }
    header("Location: gio-hang");
    exit;
}

// Xử lý đặt hàng
$order_success = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'place_order') {
    $fullname = trim($_POST['fullname'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $c_acc_id = isset($_SESSION['user_id']) ? intval($_SESSION['user_id']) : 'NULL';
    
    if (!empty($fullname) && !empty($phone) && !empty($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $key => $item) {
            $pid = intval($item['id']);
            $pname = $conn->real_escape_string($item['name']);
            $qty = intval($item['qty']);
            $total = $item['price'] * $qty;
            
            $c_name = $conn->real_escape_string($fullname);
            $c_phone = $conn->real_escape_string($phone);
            $c_addr = $conn->real_escape_string($address);
            
            $sql = "INSERT INTO orders (account_id, product_id, product_name, quantity, total_price, customer_name, customer_phone, customer_address) 
                    VALUES ($c_acc_id, $pid, '$pname', $qty, $total, '$c_name', '$c_phone', '$c_addr')";
            $conn->query($sql);
        }
        
        // Xoá giỏ hàng sau khi đặt hàng
        $_SESSION['cart'] = [];
        $order_success = true;
    }
}

include 'includes/header.php';
?>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<style>
/* ===== CSS TRANG GIỎ HÀNG ===== */
.cart-page { background: #f0f2f5; padding: 20px 0 50px; min-height: 70vh; font-family: 'Inter', sans-serif; }
.cart-container { width: 700px; max-width: 95%; margin: 0 auto; }

/* Tab giao hàng */
.ship-tabs { display:flex; margin-bottom: 0; background:#fff; border-radius:12px 12px 0 0; overflow:hidden; box-shadow: 0 2px 4px rgba(0,0,0,0.02); border-bottom: 1px solid #f0f0f0; }
.ship-tab { flex:1; text-align:center; padding:16px; font-size:15px; font-weight:600; cursor:pointer; color:#666; background:#fff; border:none; display:flex; align-items:center; justify-content:center; gap:8px; transition:0.2s; position: relative; }
.ship-tab.active { color:#288ad6; }
.ship-tab.active::after { content: ''; position: absolute; bottom: 0; left: 0; width: 100%; height: 3px; background: #288ad6; }
.ship-tab i { font-size:16px; }

/* Địa chỉ */
.ship-address { background:#fff; padding:15px 20px; border-bottom:1px solid #eee; display:flex; align-items:center; justify-content:space-between; box-shadow: 0 4px 6px -4px rgba(0,0,0,0.05); }
.ship-address .addr-text { font-size:15px; font-weight: 500; color:#333; }
.ship-address .addr-text i { color:#d70018; margin-right:5px; }
.ship-address .addr-note { font-size:13px; color:#f5a623; margin-top: 4px; }

/* Sản phẩm trong giỏ */
.cart-product-box { background:#fff; padding: 20px; border-radius: 0 0 12px 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.03); margin-bottom: 12px; }
.cart-product { display:flex; gap:15px; padding: 15px 0; border-bottom:1px solid #f5f5f5; }
.cart-product:last-child { border-bottom:none; padding-bottom: 0; }
.cart-prd-img { width:80px; height:80px; object-fit:contain; flex-shrink:0; border: 1px solid #eee; border-radius: 8px; padding: 5px; }
.cart-prd-info { flex:1; }
.cart-prd-name { font-size:15px; font-weight:600; color:#222; margin-bottom:6px; line-height:1.4; }
.cart-prd-variant { font-size:13px; color:#888; margin-bottom:6px; display: flex; gap: 6px; }
.cart-prd-variant span { background:#f5f5f5; padding:3px 8px; border-radius:4px; border: 1px solid #e0e0e0; }
.cart-prd-promo { font-size:12px; color:#288ad6; cursor:pointer; margin-bottom:8px; display: flex; align-items: center; gap: 4px; }
.cart-prd-prices { display:flex; align-items:center; gap:10px; }
.cart-prd-price { color:#d70018; font-weight:bold; font-size:17px; }
.cart-prd-old { color:#999; text-decoration:line-through; font-size:14px; }

/* Điều khiển số lượng */
.qty-controls { display:flex; align-items:center; gap:0; margin-top:10px; border: 1px solid #dfdfdf; border-radius: 6px; overflow: hidden; width: fit-content; }
.qty-controls a, .qty-controls span { display:flex; align-items:center; justify-content:center; width:32px; height:32px; font-size:15px; text-decoration:none; color:#555; background:#fff; }
.qty-controls a:hover { background:#f9f9f9; color: #111; }
.qty-controls span { border-left:1px solid #dfdfdf; border-right:1px solid #dfdfdf; font-weight:600; color: #333; }
.cart-prd-remove { font-size:13px; color:#888; text-decoration:none; cursor:pointer; display: flex; align-items: center; gap: 4px; transition: 0.2s; }
.cart-prd-remove:hover { color:#d70018; }

/* Custom Radio & Checkbox */
.custom-control { display: flex; align-items: flex-start; gap: 10px; font-size: 14px; padding: 8px 0; cursor: pointer; color: #444; position: relative; }
.custom-control input { position: absolute; opacity: 0; cursor: pointer; }
.checkmark, .radio-mark { position: relative; top: 2px; width: 18px; height: 18px; background-color: #fff; border: 1px solid #c2c2c2; flex-shrink: 0; display: flex; align-items: center; justify-content: center; transition: 0.2s; }
.radio-mark { border-radius: 50%; }
.checkmark { border-radius: 4px; }
.custom-control:hover input ~ .checkmark, .custom-control:hover input ~ .radio-mark { border-color: #288ad6; }
.custom-control input:checked ~ .radio-mark { border-color: #288ad6; border-width: 5px; }
.custom-control input:checked ~ .checkmark { background-color: #288ad6; border-color: #288ad6; }
.checkmark::after { content: ""; display: none; width: 4px; height: 8px; border: solid white; border-width: 0 2px 2px 0; transform: rotate(45deg); margin-top: -2px; }
.custom-control input:checked ~ .checkmark::after { display: block; }

/* Khuyến mãi */
.cart-promo-section { background:#fff; margin-bottom: 12px; padding:20px; border-radius:12px; box-shadow: 0 4px 12px rgba(0,0,0,0.03); }
.promo-title { font-size:15px; font-weight:bold; margin-bottom:12px; color: #222; }

/* Yêu cầu đặc biệt */
.special-req { background:#fff; margin-bottom: 12px; padding:20px; border-radius:12px; box-shadow: 0 4px 12px rgba(0,0,0,0.03); }
.special-req h4 { font-size:15px; font-weight:bold; margin-bottom:12px; color: #222; }

/* Tổng tiền */
.cart-summary { background:#fff; margin-bottom: 15px; padding:20px; border-radius:12px; box-shadow: 0 4px 12px rgba(0,0,0,0.03); }
.summary-row { display:flex; justify-content:space-between; padding:8px 0; font-size:15px; color: #555; }
.summary-total { display:flex; justify-content:space-between; padding:15px 0 5px; font-size:16px; font-weight:600; border-top:1px dashed #e0e0e0; margin-top:10px; align-items: center; }
.summary-total .price { color:#d70018; font-size: 20px; font-weight: bold; }

/* Nút đặt hàng */
.btn-order { display:block; width:100%; padding:16px; background: linear-gradient(135deg, #f59e0b, #e65100); color:#fff; font-weight:bold; font-size:16px; border:none; border-radius:8px; cursor:pointer; text-transform:uppercase; margin-top:10px; box-shadow: 0 4px 15px rgba(230, 81, 0, 0.3); transition:0.3s; }
.btn-order:hover { background: linear-gradient(135deg, #e65100, #c84100); transform:translateY(-2px); box-shadow: 0 6px 20px rgba(230, 81, 0, 0.4); }

/* ===== MODAL THÔNG TIN GIAO HÀNG ===== */
.modal-overlay { display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index:9999; justify-content:center; align-items:center; }
.modal-overlay.show { display:flex; }
.modal-box { background:#fff; width:520px; max-width:95%; border-radius:12px; max-height:90vh; overflow-y:auto; box-shadow: 0 20px 60px rgba(0,0,0,0.3); animation: modalSlideIn 0.3s ease; }
@keyframes modalSlideIn { from { transform:translateY(-30px); opacity:0; } to { transform:translateY(0); opacity:1; } }
.modal-header { display:flex; justify-content:space-between; align-items:center; padding:18px 24px; border-bottom:1px solid #eee; }
.modal-header h3 { margin:0; font-size:18px; }
.modal-close { width:30px; height:30px; border:none; background:none; font-size:20px; cursor:pointer; color:#999; border-radius:50%; display:flex; align-items:center; justify-content:center; }
.modal-close:hover { background:#f0f0f0; color:#333; }
.modal-body { padding:24px; }
.modal-body .form-section { margin-bottom:20px; }
.modal-body .form-section h4 { font-size:14px; font-weight:bold; margin-bottom:12px; color:#333; }
.modal-body .form-row { margin-bottom:12px; }
.modal-body input[type="text"], .modal-body input[type="tel"], .modal-body textarea { width:100%; padding:12px 15px; border:1px solid #ddd; border-radius:8px; font-size:14px; box-sizing:border-box; outline:none; transition:0.2s; }
.modal-body input:focus, .modal-body textarea:focus { border-color:#288ad6; box-shadow:0 0 0 3px rgba(40,138,214,0.1); }
.modal-body .gender-radios { display:flex; gap:20px; margin-bottom:12px; }
.modal-body .gender-radios label { display:flex; align-items:center; gap:6px; font-size:14px; cursor:pointer; }
.ship-method-tabs { display:flex; gap:10px; margin-bottom:12px; }
.ship-method-tab { flex:1; padding:12px; border:1px solid #ddd; border-radius:8px; text-align:center; font-size:13px; font-weight:bold; cursor:pointer; display:flex; align-items:center; justify-content:center; gap:8px; transition:0.2s; background:#fff; color:#555; }
.ship-method-tab.active { border-color:#288ad6; color:#288ad6; background:#f0f7ff; }
.ship-method-tab i { font-size:16px; }
.modal-body .info-blue { background:#e8f4fd; border:1px solid #b3ddf7; border-radius:8px; padding:12px 15px; font-size:13px; color:#0b6bab; display:flex; align-items:center; gap:10px; margin-bottom:12px; }
.modal-body .link-edit { color:#288ad6; font-size:13px; cursor:pointer; display:flex; align-items:center; gap:5px; padding:8px 0; }
.modal-footer { padding:0 24px 24px; }
.btn-confirm { width:100%; padding:15px; background:#288ad6; color:#fff; font-size:16px; font-weight:bold; border:none; border-radius:8px; cursor:pointer; transition:0.2s; }
.btn-confirm:hover { background:#1a6fb5; }

/* Thông báo thành công */
.order-success { text-align:center; padding:60px 20px; }
.order-success i { font-size:70px; color:#28a745; margin-bottom:20px; }
.order-success h2 { color:#28a745; margin-bottom:10px; }
.order-success p { color:#666; font-size:15px; margin-bottom:25px; }
</style>

<div class="cart-page">
    <div class="cart-container">
        
        <?php if ($order_success): ?>
        <!-- ĐẶT HÀNG THÀNH CÔNG -->
        <div style="background:#fff; border-radius:12px; box-shadow: 0 4px 15px rgba(0,0,0,0.08);">
            <div class="order-success">
                <i class="fa-solid fa-circle-check"></i>
                <h2>Đặt hàng thành công!</h2>
                <p>Cảm ơn bạn đã mua hàng. Đơn hàng của bạn đang được xử lý.<br>Chúng tôi sẽ liên hệ sớm để xác nhận giao hàng.</p>
                <a href="index.php" style="display:inline-block; padding:12px 30px; background:linear-gradient(180deg,#f59e0b,#fd6e1d); color:#fff; text-decoration:none; font-weight:bold; border-radius:8px; font-size:15px;">
                    <i class="fa-solid fa-house" style="margin-right:5px;"></i> Tiếp tục mua sắm
                </a>
            </div>
        </div>
        
        <?php elseif (empty($_SESSION['cart'])): ?>
        <!-- GIỎ HÀNG TRỐNG -->
        <div style="background:#fff; border-radius:12px; padding:20px; box-shadow: 0 4px 15px rgba(0,0,0,0.08);">
            <div style="text-align:center; padding: 50px 0;">
                <i class="fa-solid fa-cart-shopping" style="font-size:60px; color:#eee; margin-bottom:15px; display:block;"></i>
                <div style="font-size:16px; color:#666;">Giỏ hàng của bạn đang trống!</div>
                <a href="index.php" style="display:inline-block; margin-top:20px; padding:10px 25px; background:linear-gradient(180deg,#f59e0b,#fd6e1d); border-radius:8px; color:#fff; text-decoration:none; font-weight:bold;">Quay lại trang chủ</a>
            </div>
        </div>
        
        <?php else: ?>
        <!-- CÓ SẢN PHẨM TRONG GIỎ -->
        
        <!-- Tab Giao hàng -->
        <div class="ship-tabs">
            <div class="ship-tab active"><i class="fa-solid fa-truck"></i> Giao tận nơi</div>
            <div class="ship-tab"><i class="fa-solid fa-store"></i> Nhận tại siêu thị</div>
        </div>
        
        <!-- Địa chỉ giao hàng -->
        <div class="ship-address">
            <div>
                <div class="addr-text"><i class="fa-solid fa-location-dot"></i> Thành phố Hồ Chí Minh</div>
                <div class="addr-note">Vui lòng cung cấp thông tin nhận hàng</div>
            </div>
            <i class="fa-solid fa-chevron-right" style="color:#ccc;"></i>
        </div>
        
        <!-- Danh sách sản phẩm -->
        <div class="cart-product-box">
            <?php 
            $total = 0;
            $item_count = 0;
            foreach ($_SESSION['cart'] as $key => $item): 
                $subtotal = $item['price'] * $item['qty'];
                $total += $subtotal;
                $item_count += $item['qty'];
                $old_price = isset($item['old_price']) ? $item['old_price'] : 0;
                $discount = ($old_price > $item['price']) ? round((($old_price - $item['price'])/$old_price)*100) : 0;
            ?>
            <div class="cart-product">
                <img src="<?= htmlspecialchars($item['image_url']) ?>" class="cart-prd-img" onerror="this.src='img/dt1.jpg'">
                <div class="cart-prd-info">
                    <div class="cart-prd-name"><?= htmlspecialchars($item['name']) ?></div>
                    <div class="cart-prd-variant">
                        <span><?= htmlspecialchars($item['color']) ?></span>
                        <span><?= htmlspecialchars($item['memory']) ?></span>
                    </div>
                    <div class="cart-prd-promo"><i class="fa-solid fa-tag"></i> Online giá rẻ quá</div>
                    <div class="cart-prd-prices">
                        <span class="cart-prd-price"><?= number_format($item['price'], 0, ',', '.') ?>đ</span>
                        <?php if ($discount > 0): ?>
                        <span class="cart-prd-old"><?= number_format($old_price, 0, ',', '.') ?>đ</span>
                        <span style="color:#d70018; font-size:12px; font-weight:bold;">-<?= $discount ?>%</span>
                        <?php endif; ?>
                    </div>
                    
                    <div style="display:flex; align-items:center; justify-content:space-between; margin-top:10px;">
                        <div class="qty-controls">
                            <a href="gio-hang?update_qty=minus&key=<?= $key ?>">−</a>
                            <span><?= $item['qty'] ?></span>
                            <a href="gio-hang?update_qty=plus&key=<?= $key ?>">+</a>
                        </div>
                        <a href="gio-hang?remove=<?= $key ?>" class="cart-prd-remove">Xóa</a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        
        <!-- Khuyến mãi -->
        <div class="cart-promo-section">
            <h4 class="promo-title">Chọn 1 trong 2 khuyến mãi</h4>
            <label class="custom-control" for="promo1">
                <input type="radio" name="promo" checked id="promo1">
                <span class="radio-mark"></span>
                Giảm 400.000đ (đã giảm vào giá sản phẩm)
            </label>
            <label class="custom-control" for="promo2">
                <input type="radio" name="promo" id="promo2">
                <span class="radio-mark"></span>
                Tặng phiếu mua hàng Phụ Kiện, Smartwatch, đồng hồ thời trang trị giá 500.000đ
            </label>
            <div style="font-size:13px; color:#288ad6; cursor:pointer; padding:5px 0; margin-top: 5px;"><i class="fa-solid fa-chevron-down" style="font-size:10px;"></i> 6 Khuyến mãi</div>
        </div>
        
        <!-- Yêu cầu đặc biệt -->
        <div class="special-req">
            <h4>Yêu cầu đặc biệt</h4>
            <label class="custom-control"><input type="checkbox"><span class="checkmark"></span> Chuyển danh bạ, dữ liệu qua máy mới</label>
            <label class="custom-control"><input type="checkbox"><span class="checkmark"></span> Xuất hóa đơn công ty</label>
            <label class="custom-control"><input type="checkbox"><span class="checkmark"></span> Yêu cầu khác</label>
        </div>
        
        <!-- Mã giảm giá + Tổng tiền -->
        <div class="cart-summary">
            <div style="display:flex; align-items:center; gap:10px; padding:12px 0; border-bottom:1px solid #eee; cursor:pointer;">
                <i class="fa-solid fa-ticket" style="color:#288ad6;"></i>
                <span style="font-size:14px; flex:1;">Chọn hoặc nhập mã giảm</span>
                <i class="fa-solid fa-chevron-right" style="color:#ccc; font-size:12px;"></i>
            </div>
            <div class="summary-row" style="margin-top:10px;">
                <span>Tạm tính (<?= $item_count ?> sản phẩm):</span>
                <span><?= number_format($total, 0, ',', '.') ?>đ</span>
            </div>
            <div class="summary-total">
                <span>Tổng tiền</span>
                <span class="price"><?= number_format($total, 0, ',', '.') ?>đ</span>
            </div>
        </div>
        
        <button class="btn-order" onclick="document.getElementById('shipping-modal').classList.add('show')">
            Tiến hành đặt hàng
        </button>
        <?php endif; ?>
    </div>
</div>

<!-- ===== MODAL THÔNG TIN GIAO HÀNG ===== -->
<div class="modal-overlay" id="shipping-modal">
    <div class="modal-box">
        <div class="modal-header">
            <h3>Thông tin giao hàng</h3>
            <button class="modal-close" onclick="document.getElementById('shipping-modal').classList.remove('show')">&times;</button>
        </div>
        <form action="gio-hang" method="POST">
            <input type="hidden" name="action" value="place_order">
            <div class="modal-body">
                <div style="background:#fff3e0; border:1px solid #ffe0a1; border-radius:8px; padding:10px 15px; font-size:13px; color:#e65100; margin-bottom:20px;">
                    <i class="fa-solid fa-circle-exclamation" style="margin-right:5px;"></i> Vui lòng nhập đầy đủ thông tin để tiếp tục bước tiếp theo
                </div>
                
                <div class="form-section">
                    <h4>Thông tin người đặt</h4>
                    <div class="gender-radios">
                        <label><input type="radio" name="gender" value="Anh" checked> Anh</label>
                        <label><input type="radio" name="gender" value="Chị"> Chị</label>
                    </div>
                    <div class="form-row">
                        <input type="text" name="fullname" placeholder="Họ và Tên" required>
                    </div>
                    <div class="form-row">
                        <input type="tel" name="phone" placeholder="Số điện thoại" required>
                    </div>
                </div>
                
                <div class="info-blue">
                    <i class="fa-solid fa-circle-info"></i>
                    <span>Đăng nhập để tự động điền thông tin giao hàng trong 10s</span>
                </div>
                
                <div class="form-section">
                    <h4>Chọn hình thức giao hàng</h4>
                    <div class="ship-method-tabs">
                        <div class="ship-method-tab active" onclick="selectShipMethod(this)">
                            <i class="fa-solid fa-truck"></i> Giao tận nơi
                        </div>
                        <div class="ship-method-tab" onclick="selectShipMethod(this)">
                            <i class="fa-solid fa-store"></i> Nhận tại siêu thị
                        </div>
                    </div>
                    <input type="hidden" name="shipping" value="delivery">
                    
                    <div style="margin-top:20px; font-weight:bold; font-size:14px; margin-bottom:12px; color:#333;">Chọn địa chỉ giao hàng</div>
                    
                    <div class="form-row" style="position:relative;">
                        <input type="text" name="address" placeholder="Nhập địa chỉ (Tòa nhà, Số nhà, Tên đường, Tỉnh/TP...)" required style="padding-left: 36px; padding-right: 40px; box-shadow: 0 1px 4px rgba(0,0,0,0.05); border: 1px solid #ddd;">
                        <i class="fa-solid fa-location-dot" style="position:absolute; top:13px; left:14px; color:#d70018; font-size:14px;"></i>
                        <a href="#" onclick="openMapModal(event)" style="position:absolute; top:12px; right:12px; color:#288ad6; font-size:16px; transition:0.2s;" title="Chọn trên bản đồ" onmouseover="this.style.transform='scale(1.1)'" onmouseout="this.style.transform='scale(1)'">
                            <i class="fa-solid fa-map-location-dot"></i>
                        </a>
                    </div>
                    
                    <div style="display:flex; align-items:center; margin:15px 0;">
                        <div style="flex:1; height:1px; background:#eee;"></div>
                        <div style="padding:0 15px; color:#999; font-size:13px;">Hoặc</div>
                        <div style="flex:1; height:1px; background:#eee;"></div>
                    </div>
                    
                    <a href="#" onclick="openMapModal(event)" style="display:flex; justify-content:space-between; align-items:center; cursor:pointer; padding: 10px 0; text-decoration: none;">
                        <div style="color:#288ad6; font-size:14px;"><i class="fa-solid fa-map" style="margin-right:5px;"></i> Chọn trực tiếp trên bản đồ tương tác</div>
                        <i class="fa-solid fa-chevron-right" style="color:#288ad6; font-size:12px;"></i>
                    </a>
                    
                    <label style="display:flex; align-items:center; gap:8px; font-size:13px; color:#555; padding:8px 0; cursor:pointer;">
                        <input type="checkbox" onchange="document.getElementById('other-receiver').style.display=this.checked?'block':'none'"> Người khác nhận hàng
                    </label>
                    <div id="other-receiver" style="display:none; margin-top:8px;">
                        <div class="form-row">
                            <input type="text" name="other_name" placeholder="Tên người nhận">
                        </div>
                        <div class="form-row">
                            <input type="tel" name="other_phone" placeholder="Số điện thoại người nhận">
                        </div>
                    </div>
                </div>
                
                <div class="form-section">
                    <h4>Ghi chú</h4>
                    <textarea name="note" rows="3" placeholder="Ghi chú cho đơn hàng (không bắt buộc)" style="resize:vertical;"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn-confirm">Xác Nhận</button>
            </div>
        </form>
    </div>
</div>

<!-- ===== MAP MODAL ===== -->
<div class="modal-overlay" id="map-modal" style="z-index:10000; backdrop-filter: blur(4px);">
    <div class="modal-box" style="width: 750px; padding: 0; border: none; overflow: hidden; box-shadow: 0 10px 40px rgba(0,0,0,0.2);">
        <div class="modal-header" style="background:#fff; border-bottom: 1px solid #f0f0f0; padding: 15px 20px;">
            <h3 style="font-size: 18px; color: #333; display:flex; align-items:center; gap:8px; margin: 0;">
                <i class="fa-solid fa-map-location-dot" style="color:#288ad6;"></i> Chọn vị trí giao hàng
            </h3>
            <button type="button" class="modal-close" onclick="closeMapModal(event)">&times;</button>
        </div>

        <div style="padding: 15px 20px; background: #fff; border-bottom: 1px solid #f0f0f0;">
            <div style="position: relative; display: flex; align-items: center; background: #f5f5f5; border-radius: 8px; border: 1px solid #e0e0e0; transition: 0.3s;" id="map-search-container">
                <i class="fa-solid fa-magnifying-glass" style="position: absolute; left: 15px; color: #888; font-size: 15px;"></i>
                <input type="text" id="map-address-preview" onchange="if(typeof searchMapAddress === 'function') searchMapAddress(this.value)" onfocus="document.getElementById('map-search-container').style.borderColor='#288ad6'; document.getElementById('map-search-container').style.background='#fff'" onblur="document.getElementById('map-search-container').style.borderColor='#e0e0e0'; document.getElementById('map-search-container').style.background='#f5f5f5'" style="flex:1; padding: 14px 15px 14px 45px; border: none; background: transparent; font-size: 14px; outline: none; width: 100%; color: #333;" placeholder="Nhập địa chỉ của bạn (VD: 123 Lê Lợi, Quận 1)..." autocomplete="off">
                <div style="position: absolute; right: 10px; font-size: 11px; color: #aaa; background: #eaeaea; padding: 3px 6px; border-radius: 4px; pointer-events: none;">Enter để tìm</div>
            </div>
            <div style="font-size: 13px; color: #666; margin-top: 10px; display:flex; align-items:center; gap:6px;">
                <i class="fa-solid fa-circle-info" style="color:#f59e0b;"></i> Hoặc bạn có thể kéo thả ghim trên bản đồ để chọn vị trí chính xác.
            </div>
        </div>

        <div style="position: relative;">
            <div class="map-loading" id="map-loading" style="padding:80px; text-align:center; color:#888; background:#f9f9f9;">
                <i class="fa-solid fa-circle-notch fa-spin" style="font-size:36px; margin-bottom:15px; color:#288ad6;"></i><br>
                <div style="font-size: 14px;">Đang tải bản đồ...</div>
            </div>
            <div id="leaflet-map" style="width: 100%; height: 420px; display:none; z-index:1;"></div>
        </div>

        <div style="padding: 15px 20px; background: #fff; display:flex; justify-content: flex-end; border-top: 1px solid #f0f0f0;">
            <button type="button" onclick="closeMapModal(event)" style="background:#fff; color:#555; padding:12px 25px; border:1px solid #ddd; border-radius:6px; cursor:pointer; font-weight:600; font-size:14px; margin-right: 10px; transition: 0.2s;" onmouseover="this.style.background='#f5f5f5'" onmouseout="this.style.background='#fff'">Hủy</button>
            <button type="button" onclick="confirmMapAddress()" style="background:#d70018; color:#fff; padding:12px 30px; border:none; border-radius:6px; cursor:pointer; font-weight:bold; font-size:14px; box-shadow: 0 4px 10px rgba(215,0,24,0.2); transition: 0.2s;" onmouseover="this.style.transform='translateY(-1px)'; this.style.boxShadow='0 6px 15px rgba(215,0,24,0.3)'" onmouseout="this.style.transform='none'; this.style.boxShadow='0 4px 10px rgba(215,0,24,0.2)'">XÁC NHẬN VỊ TRÍ NÀY</button>
        </div>
    </div>
</div>

<script>
// Leaflet Map Logic
let map, marker;
function openMapModal(e) {
    if(e) e.preventDefault();
    document.getElementById('map-modal').classList.add('show');
    
    if(!map) {
        setTimeout(() => {
            document.getElementById('leaflet-map').style.display = 'block';
            document.getElementById('map-loading').style.display = 'none';
            map = L.map('leaflet-map').setView([10.762622, 106.660172], 15);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '© OpenStreetMap'
            }).addTo(map);
            
            marker = L.marker([10.762622, 106.660172], {draggable: true}).addTo(map);
            
            marker.on('dragend', function(){
                const pos = marker.getLatLng();
                reverseGeocode(pos.lat, pos.lng);
            });
            
            map.on('click', function(e) {
                marker.setLatLng(e.latlng);
                reverseGeocode(e.latlng.lat, e.latlng.lng);
            });
            
            // Lấy vị trí của user (nếu được cho phép)
            if(navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(pos => {
                    const lat = pos.coords.latitude;
                    const lng = pos.coords.longitude;
                    map.setView([lat, lng], 15);
                    marker.setLatLng([lat, lng]);
                    reverseGeocode(lat, lng);
                });
            }
        }, 300); 
    }
}

function closeMapModal(e) {
    if(e) e.preventDefault();
    document.getElementById('map-modal').classList.remove('show');
}

function reverseGeocode(lat, lng) {
    const preview = document.getElementById('map-address-preview');
    preview.value = "Đang quét địa chỉ...";
    fetch(`https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=${lat}&lon=${lng}`)
    .then(r => r.json())
    .then(data => {
        if(data && data.display_name) {
            preview.value = data.display_name;
        } else {
            preview.value = "Không tìm thấy địa chỉ tại vị trí này";
        }
    })
    .catch(() => {
        preview.value = "Lỗi kết nối máy chủ bản đồ";
    });
}

function searchMapAddress(query) {
    if(!query || query === 'Đang quét địa chỉ...' || query.startsWith('Không tìm thấy')) return;
    const preview = document.getElementById('map-address-preview');
    const originalValue = query;
    preview.value = "Đang tìm kiếm trên bản đồ...";
    
    fetch(`https://nominatim.openstreetmap.org/search?format=jsonv2&q=${encodeURIComponent(query)}&countrycodes=vn`)
    .then(r => r.json())
    .then(data => {
        if(data && data.length > 0) {
            const lat = data[0].lat;
            const lon = data[0].lon;
            map.setView([lat, lon], 16);
            marker.setLatLng([lat, lon]);
            preview.value = data[0].display_name;
        } else {
            preview.value = originalValue;
        }
    })
    .catch(() => {
        preview.value = originalValue;
    });
}

function confirmMapAddress() {
    const addr = document.getElementById('map-address-preview').value;
    if(addr && addr !== "Đang quét địa chỉ..." && addr !== "Đang tìm kiếm trên bản đồ...") {
        document.querySelector('input[name="address"]').value = addr;
        closeMapModal();
    }
}

// Chọn phương thức giao hàng
function selectShipMethod(el) {
    document.querySelectorAll('.ship-method-tab').forEach(t => t.classList.remove('active'));
    el.classList.add('active');
}

// Đóng modal khi click bên ngoài
document.getElementById('shipping-modal')?.addEventListener('click', function(e) {
    if (e.target === this) this.classList.remove('show');
});
document.getElementById('map-modal')?.addEventListener('click', function(e) {
    if (e.target === this) this.classList.remove('show');
});

// Tab giao hàng trên trang chính
document.querySelectorAll('.ship-tab').forEach(tab => {
    tab.addEventListener('click', function() {
        document.querySelectorAll('.ship-tab').forEach(t => t.classList.remove('active'));
        this.classList.add('active');
    });
});
</script>

<?php include 'includes/footer.php'; ?>
