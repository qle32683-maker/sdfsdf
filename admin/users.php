<?php 
require_once '../includes/config.php';
include 'includes/admin_header.php';

$msg = '';

if (isset($_GET['delete_id'])) {
    $del = intval($_GET['delete_id']);
    $conn->query("DELETE FROM users WHERE id = $del");
    echo "<script>window.location.href='users.php?msg=deleted';</script>";
    exit;
}

if (isset($_GET['msg'])) {
    if ($_GET['msg'] == 'deleted') $msg = '🗑️ Đã xóa người dùng!';
}

$users = $conn->query("SELECT * FROM users ORDER BY id DESC");
?>

<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
    <div style="font-size:24px; font-weight:700; color:#111;">Quản lý Tài khoản</div>
</div>

<?php if ($msg): ?>
<div style="background:#d4edda; color:#155724; padding:13px 18px; border-radius:10px; margin-bottom:20px; font-weight:600; border:1px solid #c3e6cb;">
    <?= $msg ?>
</div>
<?php endif; ?>

<div style="font-size:16px; font-weight:700; margin:10px 0 14px; color:#111; display:flex; align-items:center; gap:10px;">
    <i class="fa-solid fa-users" style="color:#ffd400;"></i> Danh sách Tài khoản
    <span style="background:#111; color:#ffd400; font-size:12px; padding:3px 10px; border-radius:20px; margin-left:4px;"><?= $users ? $users->num_rows : 0 ?> người dùng</span>
</div>

<table style="width:100%; border-collapse:collapse; background:#fff; border-radius:12px; overflow:hidden; box-shadow:0 1px 4px rgba(0,0,0,0.07);">
    <thead>
        <tr style="background:#111; color:#ffd400;">
            <th style="padding:14px; text-align:center;">ID</th>
            <th style="padding:14px; text-align:left;">Họ và Tên</th>
            <th style="padding:14px; text-align:left;">Email</th>
            <th style="padding:14px; text-align:center;">Ngày đăng ký</th>
            <th style="padding:14px; text-align:center;">Hành động</th>
        </tr>
    </thead>
    <tbody>
        <?php if ($users && $users->num_rows > 0): ?>
            <?php while ($row = $users->fetch_assoc()): ?>
            <tr style="border-bottom:1px solid #eee;">
                <td style="padding:14px; text-align:center; color:#888; font-weight:700;">#<?= $row['id'] ?></td>
                <td style="padding:14px; font-weight:600; color:#333;">
                    <?= htmlspecialchars($row['full_name'] ?? $row['name'] ?? 'Chưa cập nhật') ?>
                </td>
                <td style="padding:14px; color:#288ad6;">
                    <?= htmlspecialchars($row['email']) ?>
                </td>
                <td style="padding:14px; text-align:center; font-size:13px; color:#666;">
                    <?= date('d/m/Y', strtotime($row['created_at'])) ?>
                </td>
                <td style="padding:14px; text-align:center;">
                    <a href="users.php?delete_id=<?= $row['id'] ?>" 
                       onclick="return confirm('Xóa người dùng này vĩnh viễn?')" 
                       style="color:#d70018; text-decoration:none; padding:6px 12px; border:1px solid rgba(215,0,24,0.4); border-radius:6px; font-size:12px; font-weight:600; background:rgba(215,0,24,0.04); display:inline-block;">
                        <i class="fa-solid fa-trash"></i> Xóa
                    </a>
                </td>
            </tr>
            <?php endwhile; ?>
        <?php else: ?>
        <tr><td colspan="5" style="text-align:center; padding:50px; color:#aaa;">
            <i class="fa-solid fa-user-xmark" style="font-size:36px; margin-bottom:15px; display:block;"></i>
            Chưa có người dùng nào.
        </td></tr>
        <?php endif; ?>
    </tbody>
</table>

<?php include 'includes/admin_footer.php'; ?>
