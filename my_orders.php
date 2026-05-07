<?php
session_start();
require_once 'includes/config.php';
require_once 'includes/auth_check.php';
require_login(); // Yêu cầu đăng nhập

$account_id = intval($_SESSION['user_id']);

if (isset($_GET['cancel_id'])) {
    $cancel_id = intval($_GET['cancel_id']);
    // Kiểm tra đơn hàng thuộc user và chưa bị duyệt / hủy
    $check = $conn->query("SELECT status FROM orders WHERE id = $cancel_id AND account_id = $account_id");
    if ($check && $check->num_rows > 0) {
        $c_row = $check->fetch_assoc();
        if ($c_row['status'] != 'Đang giao' && $c_row['status'] != 'dang giao' && $c_row['status'] != 'Đã hủy') {
            $conn->query("DELETE FROM orders WHERE id = $cancel_id");
            echo "<script>alert('Đã hủy đơn hàng thành công!'); window.location.href='my_orders.php';</script>";
            exit;
        } else {
            echo "<script>alert('Đơn hàng này đã duyệt hoặc đã hủy, không thể hủy!'); window.location.href='my_orders.php';</script>";
            exit;
        }
    }
}

// Lấy các đơn hàng của user này
$orders = $conn->query("SELECT * FROM orders WHERE account_id = $account_id ORDER BY id DESC");
include 'includes/header.php';
?>
<style>
.my-orders-page { background: #f1f1f1; padding: 30px 0 60px; min-height: 70vh; }
.orders-container { width: 800px; max-width: 95%; margin: 0 auto; background: #fff; padding: 25px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
.orders-title { font-size: 22px; font-weight: bold; margin-bottom: 20px; color: #333; display: flex; align-items: center; gap: 10px; }
.order-card { border: 1px solid #eee; border-radius: 8px; padding: 15px; margin-bottom: 15px; transition: 0.2s; }
.order-card:hover { border-color: #288ad6; box-shadow: 0 2px 10px rgba(40,138,214,0.1); }
.order-header { display: flex; justify-content: space-between; border-bottom: 1px dashed #ddd; padding-bottom: 10px; margin-bottom: 10px; font-size: 14px; }
.order-body { display: flex; justify-content: space-between; align-items: center; }
</style>

<div class="my-orders-page">
    <div class="orders-container">
        <h2 class="orders-title"><i class="fa-solid fa-clipboard-list" style="color:#288ad6;"></i> Lịch sử đơn hàng của bạn</h2>
        
        <?php if ($orders && $orders->num_rows > 0): ?>
            <?php while ($row = $orders->fetch_assoc()): ?>
                <div class="order-card">
                    <div onclick="window.location.href='order_details.php?id=<?= $row['id'] ?>'" style="cursor:pointer;">
                        <div class="order-header">
                            <div><b>Mã ĐH: #<?= $row['id'] ?></b> <span style="color:#888; margin-left:10px;"><i class="fa-regular fa-clock"></i> <?= date('d/m/Y H:i', strtotime($row['created_at'])) ?></span></div>
                            <?php 
                            if ($row['status'] == 'Đang giao' || $row['status'] == 'dang giao') {
                                echo '<div style="color:#28a745; font-weight:bold; background:#e8f8ec; padding:4px 10px; border-radius:20px; font-size:12px;"><i class="fa-solid fa-truck-fast"></i> ' . htmlspecialchars($row['status']) . '</div>';
                            } elseif ($row['status'] == 'Đã hủy' || $row['status'] == 'da huy') {
                                echo '<div style="color:#d70018; font-weight:bold; background:#fdeced; padding:4px 10px; border-radius:20px; font-size:12px;"><i class="fa-solid fa-ban"></i> Đã hủy</div>';
                            } else {
                                echo '<div style="color:#856404; font-weight:bold; background:#fff3cd; padding:4px 10px; border-radius:20px; font-size:12px;"><i class="fa-solid fa-hourglass-half"></i> ' . htmlspecialchars($row['status'] ?: 'Chờ duyệt') . '</div>';
                            }
                            ?>
                        </div>
                        <div class="order-body">
                            <div style="flex:1;">
                                <div style="font-weight:bold; font-size:16px; color:#111; margin-bottom:5px; line-height:1.4;"><?= htmlspecialchars($row['product_name']) ?></div>
                                <div style="font-size:13px; color:#555; margin-bottom:5px;">Số lượng: <b style="color:#d70018;"><?= $row['quantity'] ?></b></div>
                                <div style="font-size:13px; color:#666;"><i class="fa-solid fa-location-dot" style="color:#888;"></i> Giao đến: <?= htmlspecialchars($row['customer_address']) ?></div>
                            </div>
                            <div style="text-align:right; margin-left:20px;">
                                <div style="font-size:13px; color:#888; margin-bottom:2px;">Tổng thanh toán</div>
                                <div style="color:#d70018; font-weight:bold; font-size:20px;"><?= number_format($row['total_price'], 0, ',', '.') ?> <span style="font-size:14px; text-decoration:underline;">đ</span></div>
                            </div>
                        </div>
                    </div>
                    <div style="border-top:1px solid #f0f0f0; margin-top:15px; padding-top:10px; display:flex; justify-content:space-between; align-items:center;">
                        <div>
                        <?php if ($row['status'] != 'Đang giao' && $row['status'] != 'dang giao' && $row['status'] != 'Đã hủy' && $row['status'] != 'da huy'): ?>
                            <a href="my_orders.php?cancel_id=<?= $row['id'] ?>" onclick="return confirm('Bạn có chắc chắn muốn hủy đơn hàng này?');" style="color:#d70018; font-size:13px; font-weight:600; text-decoration:none; padding:6px 12px; border:1px solid #d70018; border-radius:5px; display:inline-block; transition:0.2s;" onmouseover="this.style.background='#d70018'; this.style.color='#fff';" onmouseout="this.style.background='transparent'; this.style.color='#d70018';">Hủy Đơn Hàng</a>
                        <?php endif; ?>
                        </div>
                        <a href="order_details.php?id=<?= $row['id'] ?>" style="color:#288ad6; font-size:14px; font-weight:600; text-decoration:none;">Xem chi tiết <i class="fa-solid fa-chevron-right" style="font-size:12px; margin-left:3px;"></i></a>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div style="text-align:center; padding: 60px 0; color:#888;">
                <i class="fa-solid fa-box-open" style="font-size:50px; margin-bottom:15px; color:#ddd;"></i>
                <div style="font-size:16px; margin-bottom:20px;">Bạn chưa có đơn hàng nào trong lịch sử mua sắm.</div>
                <a href="index.php" style="display:inline-block; background:linear-gradient(180deg,#f59e0b,#fd6e1d); color:#fff; padding:12px 25px; border-radius:8px; text-decoration:none; font-weight:bold; font-size:15px; transition:0.2s;">
                    <i class="fa-solid fa-bag-shopping" style="margin-right:5px;"></i> Bắt đầu mua sắm ngay
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
