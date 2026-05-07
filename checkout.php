<?php
require_once 'includes/config.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$query = $conn->query("SELECT * FROM products WHERE id = $id");
if ($query->num_rows == 0) {
    die("<div style='text-align:center; padding:50px; font-family:sans-serif;'>Không tìm thấy sản phẩm! <a href='/moi/'>Quay lại trang chủ</a></div>");
}
$p = $query->fetch_assoc();
$discount = $p['old_price'] > $p['price'] ? round((($p['old_price'] - $p['price'])/$p['old_price'])*100) : 0;

$success = false;
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $c_name = $conn->real_escape_string($_POST['customer_name'] ?? '');
    $c_phone = $conn->real_escape_string($_POST['customer_phone'] ?? '');
    $c_addr = $conn->real_escape_string($_POST['customer_address'] ?? '');
    $qty = intval($_POST['qty'] ?? 1);
    $total = $p['price'] * $qty;
    $c_acc_id = isset($_SESSION['user_id']) ? intval($_SESSION['user_id']) : 'NULL';

    if (!empty($c_name) && !empty($c_phone) && !empty($c_addr)) {
        $sql = "INSERT INTO orders (account_id, product_id, product_name, quantity, total_price, customer_name, customer_phone, customer_address) 
                VALUES ($c_acc_id, {$p['id']}, '{$conn->real_escape_string($p['name'])}', $qty, $total, '$c_name', '$c_phone', '$c_addr')";
        $conn->query($sql);
        $success = true;
    }
}

include 'includes/header.php';
?>
<style>
/* Reset & Body background */
body { background: #f3f4f6; font-family: 'Inter', 'Segoe UI', sans-serif; }

/* Wrapper Container */
.checkout-wrapper { max-width: 600px; margin: 30px auto 60px; }
.co-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px; }
.co-back { color: #288ad6; font-size: 14px; text-decoration: none; display: flex; align-items: center; gap: 5px; font-weight: 500; }
.co-back:hover { text-decoration: underline; color: #1a6fb5; }

/* Main Card */
.co-card { background: #fff; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.06); overflow: hidden; }

/* Product Summary Box */
.co-product-sec { padding: 20px; background: #fff; border-bottom: 1px solid #f0f0f0; }
.prd-row { display: flex; gap: 15px; }
.prd-img { width: 80px; height: 80px; border-radius: 8px; border: 1px solid #eee; padding: 5px; object-fit: contain; }
.prd-details { flex: 1; }
.prd-title { font-size: 15px; font-weight: 600; color: #111; line-height: 1.4; margin-bottom: 8px; }
.prd-prices { display: flex; align-items: center; gap: 10px; margin-bottom: 12px; }
.prd-price-now { color: #d70018; font-size: 16px; font-weight: bold; }
.prd-price-old { color: #999; text-decoration: line-through; font-size: 13px; }
.prd-discount { background: #fff0f0; color: #d70018; border-radius: 4px; padding: 2px 6px; font-size: 11px; font-weight: bold; }

/* Controls (Color / Qty) */
.prd-controls { display: flex; justify-content: space-between; align-items: center; }
.color-picker { display: flex; align-items: center; gap: 8px; font-size: 13px; color: #555; }
.color-picker select { border: 1px solid #ddd; border-radius: 6px; padding: 6px 12px; background: #fff; font-size: 13px; color: #333; cursor: pointer; outline: none; }
.color-picker select:focus { border-color: #288ad6; }
.qty-ctrl { display: flex; align-items: center; border: 1px solid #ddd; border-radius: 6px; overflow: hidden; background: #fff; }
.qty-ctrl button { width: 32px; height: 32px; border: none; background: #f9f9f9; font-size: 18px; cursor: pointer; color: #555; transition: 0.2s; }
.qty-ctrl button:hover { background: #eee; color: #111; }
.qty-ctrl input { width: 40px; height: 32px; text-align: center; border: none; font-weight: 600; font-size: 14px; border-left: 1px solid #ddd; border-right: 1px solid #ddd; outline: none; padding: 0; }

/* Delivery Tabs */
.co-delivery-tabs { display: flex; background: #f8f9fa; border-bottom: 1px solid #eee; }
.d-tab { flex: 1; text-align: center; padding: 15px; font-size: 14px; font-weight: 500; cursor: pointer; color: #666; transition: 0.3s; display: flex; align-items: center; justify-content: center; gap: 8px; border-bottom: 2px solid transparent; }
.d-tab.active { background: #fff; color: #288ad6; font-weight: 600; border-bottom: 2px solid #288ad6; }

/* Form Section */
.co-form-sec { padding: 20px; }
.sec-title { font-size: 15px; font-weight: 600; color: #111; margin-bottom: 15px; display: flex; align-items: center; gap: 8px; }
.sec-title i { color: #d70018; }
.form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 15px; }
.form-input { width: 100%; border: 1px solid #ddd; border-radius: 8px; padding: 14px 15px; font-size: 14px; box-sizing: border-box; outline: none; transition: 0.3s; background: #fafafa; }
.form-input:focus { background: #fff; border-color: #288ad6; box-shadow: 0 0 0 4px rgba(40,138,214,0.1); }
.full-width { grid-column: 1 / -1; }

.gender-box { display: flex; gap: 20px; margin-bottom: 15px; }
.gender-lbl { display: flex; align-items: center; gap: 6px; font-size: 14px; cursor: pointer; }
.gender-lbl input[type="radio"] { accent-color: #288ad6; width: 16px; height: 16px; margin: 0; }

/* Payment Options */
.payment-box { border: 1px solid #eee; border-radius: 8px; margin-bottom: 20px; overflow: hidden; }
.pay-opt { display: flex; align-items: center; gap: 12px; padding: 15px; border-bottom: 1px solid #eee; cursor: pointer; background: #fff; transition: 0.2s; }
.pay-opt:last-child { border-bottom: none; }
.pay-opt:hover { background: #fafafa; }
.pay-opt input[type="radio"] { width: 18px; height: 18px; accent-color: #288ad6; }
.pay-logo { background: #e8f4fd; padding: 4px 8px; border-radius: 4px; font-size: 12px; font-weight: 700; color: #288ad6; display: flex; align-items: center; gap: 4px; }
.pay-logo.cash { background: #fff3cd; color: #856404; }

/* Total Section */
.co-total-sec { padding: 20px; background: #fffcf8; border-top: 1px dashed #facd9f; }
.total-line { display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px; font-size: 14px; color: #555; }
.total-line.grand { font-size: 16px; font-weight: bold; color: #111; margin-top: 15px; border-top: 1px solid #eee; padding-top: 15px; }
.val-price { font-weight: 500; color: #333; }
.val-price.grand { color: #d70018; font-size: 22px; font-weight: bold; }

/* Buy Button */
.btn-submit-order { width: 100%; display: block; border: none; padding: 18px; border-radius: 8px; background: linear-gradient(to right, #f59e0b, #ee4d2d); color: #fff; font-size: 16px; font-weight: bold; text-transform: uppercase; cursor: pointer; transition: 0.3s; box-shadow: 0 4px 15px rgba(238,77,45,0.3); }
.btn-submit-order:hover { filter: brightness(1.1); transform: translateY(-2px); }

/* Success Box */
.success-msg { text-align: center; padding: 60px 30px; background: #fff; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.06); }
.success-icon { font-size: 70px; color: #28a745; margin-bottom: 20px; }
.success-msg h2 { font-size: 24px; color: #111; margin-bottom: 10px; }
.success-msg p { color: #666; font-size: 15px; line-height: 1.6; margin-bottom: 25px; }
.success-btn { display: inline-block; background: #f59e0b; color: #fff; padding: 14px 30px; border-radius: 8px; font-weight: bold; text-decoration: none; font-size: 15px; transition: 0.2s; }
.success-btn:hover { background: #ee4d2d; }
</style>

<div class="checkout-wrapper">
    <div class="co-header">
        <a href="/moi/" class="co-back"><i class="fa-solid fa-chevron-left"></i> Mua thêm sản phẩm khác</a>
    </div>

    <?php if ($success): ?>
        <div class="success-msg">
            <i class="fa-solid fa-circle-check success-icon"></i>
            <h2>Đặt Hàng Thành Công!</h2>
            <p>Cảm ơn bạn đã mua <b><?= htmlspecialchars($p['name']) ?></b>.<br>Đơn hàng sẽ được nhân viên xác nhận và giao trong thời gian sớm nhất.</p>
            <a href="/moi/" class="success-btn"><i class="fa-solid fa-house"></i> Về Trang Chủ</a>
        </div>
    <?php else: ?>
        <form method="POST" action="" id="checkoutForm">
            <div class="co-card">
                
                <!-- Product Summary -->
                <div class="co-product-sec">
                    <div class="prd-row">
                        <img src="<?= htmlspecialchars($p['image_url']) ?>" alt="Product" class="prd-img" onerror="this.src='/moi/img/dt1.jpg'">
                        <div class="prd-details">
                            <div class="prd-title"><?= htmlspecialchars($p['name']) ?></div>
                            <div class="prd-prices">
                                <span class="prd-price-now"><?= number_format($p['price'], 0, ',', '.') ?>đ</span>
                                <?php if ($discount > 0): ?>
                                    <span class="prd-price-old"><?= number_format($p['old_price'], 0, ',', '.') ?>đ</span>
                                    <span class="prd-discount">-<?= $discount ?>%</span>
                                <?php endif; ?>
                            </div>
                            <div class="prd-controls">
                                <div class="color-picker">
                                    Màu:
                                    <select name="color">
                                        <option>Đen</option>
                                        <option>Xanh lá</option>
                                        <option>Tím</option>
                                    </select>
                                </div>
                                <div class="qty-ctrl">
                                    <button type="button" onclick="changeQty(-1)">−</button>
                                    <input type="text" name="qty" id="qty-input" value="1" readonly>
                                    <button type="button" onclick="changeQty(1)">+</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Delivery Type Tabs -->
                <div class="co-delivery-tabs">
                    <div class="d-tab active"><i class="fa-solid fa-truck-fast"></i> Giao tận nơi</div>
                    <div class="d-tab"><i class="fa-solid fa-store"></i> Nhận tại cửa hàng</div>
                </div>

                <!-- Customer Details -->
                <div class="co-form-sec">
                    <div class="sec-title"><i class="fa-solid fa-user"></i> Thông tin khách hàng</div>
                    <div class="gender-box">
                        <label class="gender-lbl"><input type="radio" name="gender" value="Anh" checked> Anh</label>
                        <label class="gender-lbl"><input type="radio" name="gender" value="Chị"> Chị</label>
                    </div>
                    <div class="form-grid">
                        <input type="text" name="customer_name" class="form-input" placeholder="Họ và tên khách hàng (bắt buộc)" required>
                        <input type="tel" name="customer_phone" class="form-input" placeholder="Số điện thoại (bắt buộc)" required pattern="[0-9]{9,11}" title="Vui lòng nhập đúng số điện thoại">
                        <input type="text" name="customer_address" class="form-input full-width" placeholder="Địa chỉ nhận hàng (Số nhà, đường, phường/xã, quận/huyện)" required>
                    </div>
                    
                    <div style="background:#e8f4fd; border:1px solid #b3ddf7; border-radius:8px; padding:12px; margin-bottom:20px; font-size:13px; color:#0b6bab; display:flex; align-items:center; gap:8px;">
                        <i class="fa-solid fa-info-circle"></i> Đăng nhập hệ thống để quản lý lịch sử đơn hàng dễ dàng hơn.
                    </div>

                    <div class="sec-title"><i class="fa-solid fa-money-bill-wave"></i> Chọn hình thức thanh toán</div>
                    <div class="payment-box">
                        <label class="pay-opt">
                            <input type="radio" name="payment" value="cod" checked>
                            <div>
                                <span class="pay-logo cash"><i class="fa-solid fa-money-bill"></i> Tiền mặt</span>
                                <span style="font-size:14px; font-weight:500;">Thanh toán khi nhận hàng (COD)</span>
                            </div>
                        </label>
                        <label class="pay-opt">
                            <input type="radio" name="payment" value="bank">
                            <div>
                                <span class="pay-logo"><i class="fa-solid fa-building-columns"></i> Chuyển khoản</span>
                                <span style="font-size:14px; font-weight:500;">Qua thẻ ATM / Internet Banking</span>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- Total -->
                <div class="co-total-sec">
                    <div class="total-line">
                        <span>Tạm tính (<span id="total-qty">1</span> sản phẩm)</span>
                        <span class="val-price" id="tmp-price"><?= number_format($p['price'], 0, ',', '.') ?>đ</span>
                    </div>
                    <div class="total-line">
                        <span>Phí vận chuyển</span>
                        <span class="val-price" style="color:#28a745;">Miễn phí</span>
                    </div>
                    <div class="total-line grand">
                        <span>Tổng tiền</span>
                        <span class="val-price grand" id="grand-price"><?= number_format($p['price'], 0, ',', '.') ?>đ</span>
                    </div>
                    <button type="submit" class="btn-submit-order">ĐẶT HÀNG NGAY</button>
                    <div style="text-align:center; font-size:12px; color:#888; margin-top:12px;">Bạn có thể kiểm tra lại hàng trước khi thanh toán</div>
                </div>
            </div>
        </form>
    <?php endif; ?>
</div>

<script>
const unitPrice = <?= $p['price'] ?>;

function changeQty(delta) {
    const input = document.getElementById('qty-input');
    let qty = parseInt(input.value) + delta;
    if (qty < 1) qty = 1;
    if (qty > 10) qty = 10; // limit to 10
    
    input.value = qty;
    document.getElementById('total-qty').innerText = qty;
    
    const formattedPrice = new Intl.NumberFormat('vi-VN').format(unitPrice * qty) + 'đ';
    document.getElementById('tmp-price').innerText = formattedPrice;
    document.getElementById('grand-price').innerText = formattedPrice;
}
</script>

<?php include 'includes/footer.php'; ?>
