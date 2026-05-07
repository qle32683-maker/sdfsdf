<?php 
require_once 'includes/config.php'; 

$slug = isset($_GET['slug']) ? $conn->real_escape_string($_GET['slug']) : '';
$in_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if (!empty($slug)) {
    $query = $conn->query("SELECT * FROM products WHERE slug = '$slug'");
} else {
    $query = $conn->query("SELECT * FROM products WHERE id = $in_id");
}

if ($query->num_rows == 0) {
    die("<div style='text-align:center; padding: 50px; font-size: 20px; font-family:sans-serif;'>Không tìm thấy sản phẩm! <a href='index.php'>Quay lại trang chủ</a></div>");
}
$p = $query->fetch_assoc();
$discount = $p['old_price'] > $p['price'] ? round((($p['old_price'] - $p['price'])/$p['old_price'])*100) : 0;

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['recently_viewed'])) {
    $_SESSION['recently_viewed'] = [];
}
if (isset($_SESSION['recently_viewed'][$p['id']])) {
    unset($_SESSION['recently_viewed'][$p['id']]);
}
$_SESSION['recently_viewed'][$p['id']] = [
    'id' => $p['id'],
    'slug' => $p['slug'],
    'category' => $p['category'],
    'name' => $p['name'],
    'image_url' => $p['image_url'],
    'price' => $p['price']
];
// Giữ tối đa 15 sản phẩm
if (count($_SESSION['recently_viewed']) > 15) {
    array_shift($_SESSION['recently_viewed']);
}

include 'includes/header.php'; 
?>
<link rel="stylesheet" href="css/detail.css">

<div class="main-body container detail-body">
    <div class="breadcrumb" style="padding-top: 20px;">
        Điện thoại <span><i class="fa-solid fa-chevron-right" style="font-size:10px;"></i></span> Điện thoại hãng
    </div>

    <div class="dt-title-box">
        <h1 class="dt-title">Điện thoại <?= htmlspecialchars($p['name']) ?></h1>
        <div class="dt-rating">
            <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star-half-stroke"></i>
            <span style="color:#f59e0b; margin-left:5px;">4.9</span> <span>· Đã bán 64.1k · Đánh giá sản phẩm</span>
        </div>
    </div>

    <div class="dt-grid">
        <!-- CỘT TRÁI: HÌNH ẢNH & CHÍNH SÁCH -->
        <div class="dt-left">
            <div class="dt-gallery">
                <div class="gal-arrows">
                    <i class="fa-solid fa-angle-left"></i>
                    <i class="fa-solid fa-angle-right"></i>
                </div>
                <img src="<?= htmlspecialchars($p['image_url']) ?>" alt="<?= htmlspecialchars($p['name']) ?>" class="dt-main-img" onerror="this.src='img/dt1.jpg'">
            </div>

            <div class="dt-policy">
                <div class="dt-policy-title">Thế Giới Di Động cam kết</div>
                <div class="dt-policy-list">
                    <div class="dt-policy-item">
                        <i class="fa-solid fa-shield-halved"></i>
                        <div>Hư gì đổi nấy 12 tháng tại 2948 siêu thị toàn quốc (Miễn phí tháng đầu). <a href="#" style="color:#288ad6;">Xem chi tiết</a></div>
                    </div>
                    <div class="dt-policy-item">
                        <i class="fa-solid fa-box-open"></i>
                        <div>Bộ sản phẩm gồm: Cáp Type C, Cây lấy sim, Hộp, Sách hướng dẫn.</div>
                    </div>
                    <div class="dt-policy-item">
                        <i class="fa-solid fa-medal"></i>
                        <div>Bảo hành chính hãng điện thoại 1 năm tại các trung tâm bảo hành hãng. <a href="#" style="color:#288ad6;">Xem địa chỉ bảo hành</a></div>
                    </div>
                </div>
            </div>
            
            <div style="border-radius: 8px; border: 1px solid #f0f0f0; padding:15px; background:#f8f9fa;">
                <div style="font-weight:bold; margin-bottom:10px;">Cấu hình & Bộ nhớ (Minh họa)</div>
                <div style="display:flex; justify-content:space-between; border-bottom:1px solid #ddd; padding:8px 0; font-size:14px;"><span style="color:#666;">Hệ điều hành:</span> <span>Android 15</span></div>
                <div style="display:flex; justify-content:space-between; border-bottom:1px solid #ddd; padding:8px 0; font-size:14px;"><span style="color:#666;">Chip xử lý (CPU):</span> <span>Snapdragon 6 Gen 3 8 nhân</span></div>
                <div style="display:flex; justify-content:space-between; padding:8px 0; font-size:14px;"><span style="color:#666;">RAM:</span> <span>8 GB</span></div>
            </div>
        </div>

        <!-- CỘT PHẢI: GIÁ, KHUYẾN MÃI, ĐẶT MUA -->
        <div class="dt-right">
            <form action="gio-hang" method="POST" id="product-form">
                <input type="hidden" name="id" value="<?= $p['id'] ?>">
                <input type="hidden" name="action" value="add">
                
                <div class="dt-options" id="memory-options">
                    <label class="opt-box active"><input type="radio" name="memory" value="12GB - 256GB" checked style="display:none;">12GB - 256GB</label>
                    <label class="opt-box"><input type="radio" name="memory" value="8GB - 256GB" style="display:none;">8GB - 256GB</label>
                </div>
                <div class="dt-options" id="color-options" style="margin-bottom: 10px;">
                    <label class="opt-box opt-color active"><input type="radio" name="color" value="Đen" checked style="display:none;"><span style="background: #333;"></span> Đen</label>
                    <label class="opt-box opt-color"><input type="radio" name="color" value="Tím" style="display:none;"><span style="background: #8e44ad;"></span> Tím</label>
                    <label class="opt-box opt-color"><input type="radio" name="color" value="Xanh lá" style="display:none;"><span style="background: #27ae60;"></span> Xanh lá</label>
                </div>

                <!-- Flash Sale Box -->
                <div class="fs-detail-box">
                    <div class="fs-d-header">
                        <span>⚡ Online Giá Rẻ Quá</span>
                        <div class="cd-timer-mini" style="font-size:13px; color:#555;">
                            Kết thúc sau: <span>05</span> : <span>15</span> : <span>47</span>
                        </div>
                    </div>
                    <div class="fs-d-price-body">
                        <p class="fs-d-price"><?= number_format($p['price'], 0, ',', '.') ?>đ</p>
                        <?php if($discount > 0): ?>
                        <p class="fs-d-old"><?= number_format($p['old_price'], 0, ',', '.') ?>đ (-<?= $discount ?>%)</p>
                        <?php endif; ?>
                        <div class="fs-d-progress">
                            <div class="fs-d-fill"></div>
                            <div class="fs-d-ptext">Còn 13/20 suất</div>
                        </div>
                    </div>
                </div>

                <div class="promo-box">
                    <div class="promo-title">Khuyến mãi</div>
                    <p style="font-size:12px; color:#888; margin-top:-10px; margin-bottom:15px; font-style:italic;">Giá và khuyến mãi dự kiến kết thúc sớm hơn thời hạn cập nhật.</p>
                    <div style="font-weight:bold; font-size:14px; margin-bottom:10px;"><i class="fa-solid fa-circle-info" style="color:#288ad6;"></i> Chọn 1 trong các khuyến mãi:</div>
                    <ul class="promo-list">
                        <li>
                            <i class="fa-solid fa-check-circle"></i>
                            <div>Giảm giá trực tiếp thẳng 500,000đ (đã trừ vào giá SP).</div>
                        </li>
                        <li>
                            <i class="fa-regular fa-circle" style="color:#ccc;"></i>
                            <div>Phiếu mua hàng mua máy lạnh, đồ gia dụng (sản phẩm trên 10Tr) trị giá 500.000đ.</div>
                        </li>
                    </ul>
                    <hr style="border:0; border-top:1px dashed #eee; margin:15px 0;">
                    <ul class="promo-list">
                        <li>
                            <i class="fa-solid fa-star" style="color:#f59e0b;"></i>
                            <div>Thu cũ đổi mới: Trợ giá 50% - Tối đa 2.000.000đ (Không áp dụng kèm các ưu đãi thu cũ khác).</div>
                        </li>
                        <li>
                            <i class="fa-solid fa-star" style="color:#f59e0b;"></i>
                            <div>Nhập mã VNPAY giảm ngay đến 800.000đ khi thanh toán thẻ qua VNPAY-QR (Có điều kiện).</div>
                        </li>
                    </ul>
                </div>

                <div style="display:flex; flex-direction:column; gap:10px;">
                    <div style="display:flex; gap:10px;">
                        <button type="submit" name="buy_type" value="cart" style="flex:1; border:1px solid #288ad6; background:#fff; color:#288ad6; border-radius:8px; font-weight:bold; cursor:pointer; display:flex; flex-direction:column; align-items:center; justify-content:center; padding: 10px; transition:0.2s;">
                            <i class="fa-solid fa-cart-plus" style="font-size:24px; margin-bottom:5px;"></i>
                            <span style="font-size:13px; text-transform:uppercase;">Thêm vào giỏ</span>
                        </button>
                        <button type="submit" name="buy_type" value="buynow" class="btn-buy" style="flex:2; border:none; margin:0;">
                            MUA NGAY
                            <span>Giao hàng tận nơi miễn phí - Nhận tại cửa hàng</span>
                        </button>
                    </div>
                    <button type="button" class="btn-tragop" style="width: 100%; border-radius:8px; padding:12px; cursor:pointer;" onclick="alert('Tính năng xét duyệt hồ sơ đang cập nhật!')">
                        <div style="font-size:16px; font-weight:bold;">MUA TRẢ CHẬM 0%</div>
                        <div style="font-size:12px; font-weight:normal; text-transform:none; margin-top:3px;">Qua thẻ tín dụng, nhà tài chính, mua trước trả sau</div>
                    </button>
                    <p style="text-align:center; font-size:14px; margin-top:5px; color:#555;">Gọi đặt mua <a href="#" style="color:#288ad6; font-weight:bold; text-decoration:none;">1900 232 460</a> (8:00 - 21:30)</p>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Logic đổi class active cho các tuỳ chọn phiên bản và màu sắc
document.querySelectorAll('#memory-options .opt-box').forEach(box => {
    box.addEventListener('click', function() {
        document.querySelectorAll('#memory-options .opt-box').forEach(b => b.classList.remove('active'));
        this.classList.add('active');
        // Check cái radio bên trong
        this.querySelector('input[type="radio"]').checked = true;
    });
});

document.querySelectorAll('#color-options .opt-box').forEach(box => {
    box.addEventListener('click', function() {
        document.querySelectorAll('#color-options .opt-box').forEach(b => b.classList.remove('active'));
        this.classList.add('active');
        // Check cái radio bên trong
        this.querySelector('input[type="radio"]').checked = true;
    });
});
</script>

<?php include 'includes/footer.php'; ?>
