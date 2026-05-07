<?php 
require_once '../includes/config.php';
include 'includes/admin_header.php';

$msg = '';

if (isset($_GET['delete_id'])) {
    $del = intval($_GET['delete_id']);
    $conn->query("DELETE FROM orders WHERE id = $del");
    echo "<script>window.location.href='orders.php?msg=deleted';</script>";
    exit;
}

// Duyệt đơn hàng
if (isset($_GET['approve_id'])) {
    $app = intval($_GET['approve_id']);
    $conn->query("UPDATE orders SET status = 'Đang giao' WHERE id = $app");
    echo "<script>window.location.href='orders.php?msg=approved';</script>";
    exit;
}

if (isset($_GET['msg'])) {
    if ($_GET['msg'] == 'deleted') $msg = '🗑️ Đã xóa đơn hàng!';
    if ($_GET['msg'] == 'approved') $msg = '✅ Đã duyệt đơn và chuyển sang trạng thái Đang giao!';
}

$orders = $conn->query("
    SELECT o.*, u.email as account_email, u.full_name as account_name
    FROM orders o 
    LEFT JOIN users u ON o.account_id = u.id 
    ORDER BY o.id DESC
");
?>

<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
    <div style="font-size:24px; font-weight:700; color:#111;">Quản lý Đơn hàng</div>
</div>

<?php if ($msg): ?>
<div style="background:#d4edda; color:#155724; padding:13px 18px; border-radius:10px; margin-bottom:20px; font-weight:600; border:1px solid #c3e6cb;">
    <?= $msg ?>
</div>
<?php endif; ?>

<!-- ===== BẢNG ĐƠN HÀNG ===== -->
<div style="font-size:16px; font-weight:700; margin:10px 0 14px; color:#111; display:flex; align-items:center; gap:10px;">
    <i class="fa-solid fa-cart-shopping" style="color:#ffd400;"></i> Danh sách Đơn hàng
    <span style="background:#111; color:#ffd400; font-size:12px; padding:3px 10px; border-radius:20px; margin-left:4px;"><?= $orders ? $orders->num_rows : 0 ?> đơn hàng</span>
</div>

<table style="width:100%; border-collapse:collapse; background:#fff; border-radius:12px; overflow:hidden; box-shadow:0 1px 4px rgba(0,0,0,0.07);">
    <thead>
        <tr style="background:#111; color:#ffd400;">
            <th style="padding:14px; text-align:center;">ID</th>
            <th style="padding:14px; text-align:left;">Sản phẩm</th>
            <th style="padding:14px; text-align:center;">SL</th>
            <th style="padding:14px; text-align:left;">Tổng tiền</th>
            <th style="padding:14px; text-align:left;">Khách hàng</th>
            <th style="padding:14px; text-align:center;">Trạng thái</th>
            <th style="padding:14px; text-align:center;">Thời gian đặt</th>
            <th style="padding:14px; text-align:center;">Hành động</th>
        </tr>
    </thead>
    <tbody>
        <?php if ($orders && $orders->num_rows > 0): ?>
            <?php while ($row = $orders->fetch_assoc()): ?>
            <tr style="border-bottom:1px solid #eee;">
                <td style="padding:14px; text-align:center; color:#888; font-weight:700;">#<?= $row['id'] ?></td>
                <td style="padding:14px;">
                    <b style="color:#111; font-size:14px;"><?= htmlspecialchars($row['product_name']) ?></b><br>
                    <small style="color:#888;">ID SP: <?= $row['product_id'] ?></small>
                </td>
                <td style="padding:14px; text-align:center; font-weight:bold; color:#d70018;"><?= $row['quantity'] ?></td>
                <td style="padding:14px; font-weight:bold; color:#288ad6;">
                    <?= number_format($row['total_price'], 0, ',', '.') ?>đ
                </td>
                <td style="padding:14px; font-size:13px; line-height:1.5;">
                    <b><i class="fa-solid fa-user"></i> <?= htmlspecialchars($row['customer_name']) ?></b><br>
                    <i class="fa-solid fa-phone"></i> <?= htmlspecialchars($row['customer_phone']) ?><br>
                    <i class="fa-solid fa-location-dot" style="color:#d70018;"></i> <span style="color:#666;"><?= htmlspecialchars($row['customer_address']) ?></span><br>
                    <?php if(!empty($row['account_id'])): ?>
                    <div style="margin-top:6px; background:#e8f4fd; border:1px solid #b3ddf7; padding:4px 8px; border-radius:4px; color:#0b6bab; font-size:11px; display:inline-block;">
                        <i class="fa-solid fa-envelope"></i> <?= htmlspecialchars($row['account_email']) ?>
                    </div>
                    <?php else: ?>
                    <div style="margin-top:6px; background:#f5f5f5; border:1px solid #ddd; padding:4px 8px; border-radius:4px; color:#888; font-size:11px; display:inline-block;">
                        <i class="fa-solid fa-user-xmark"></i> Khách vãng lai
                    </div>
                    <?php endif; ?>
                </td>
                <td style="padding:14px; text-align:center; font-size:13px;">
                    <?php if ($row['status'] == 'Đang giao' || $row['status'] == 'dang giao'): ?>
                        <span style="background:#e8f8ec; color:#28a745; padding:4px 10px; border-radius:20px; font-weight:600;"><i class="fa-solid fa-truck-fast"></i> Đang giao</span>
                    <?php else: ?>
                        <span style="background:#fff3cd; color:#856404; padding:4px 10px; border-radius:20px; font-weight:600;"><i class="fa-solid fa-hourglass-half"></i> <?= htmlspecialchars($row['status'] ?: 'Mới đặt') ?></span>
                    <?php endif; ?>
                </td>
                <td style="padding:14px; text-align:center; font-size:13px; color:#555;">
                    <?= date('d/m/Y H:i', strtotime($row['created_at'])) ?>
                </td>
                <td style="padding:14px; text-align:center;">
                    <?php if ($row['status'] != 'Đang giao' && $row['status'] != 'dang giao'): ?>
                    <a href="orders.php?approve_id=<?= $row['id'] ?>" 
                       style="color:#fff; text-decoration:none; padding:6px 12px; border-radius:6px; font-size:12px; font-weight:600; background:#28a745; display:inline-block; margin-bottom:5px;">
                        <i class="fa-solid fa-check"></i> Duyệt
                    </a><br>
                    <?php endif; ?>
                    <a href="orders.php?delete_id=<?= $row['id'] ?>" 
                       onclick="return confirm('Xóa đơn hàng này?')" 
                       style="color:#d70018; text-decoration:none; padding:6px 12px; border:1px solid rgba(215,0,24,0.4); border-radius:6px; font-size:12px; font-weight:600; background:rgba(215,0,24,0.04); display:inline-block;">
                        <i class="fa-solid fa-trash"></i> Xóa
                    </a>
                </td>
            </tr>
            <?php endwhile; ?>
        <?php else: ?>
        <tr><td colspan="7" style="text-align:center; padding:50px; color:#aaa;">
            <i class="fa-solid fa-clipboard-list" style="font-size:36px; margin-bottom:15px; display:block;"></i>
            Chưa có đơn hàng nào.
        </td></tr>
        <?php endif; ?>
    </tbody>
</table>

<?php include 'includes/admin_footer.php'; ?>
