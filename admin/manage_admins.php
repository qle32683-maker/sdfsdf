<?php 
require_once '../includes/config.php';
include 'includes/admin_header.php';

$msg = '';

$current_user = isset($_SESSION['admin_username']) ? $_SESSION['admin_username'] : 'phanthanhtrung';

if (isset($_GET['approve_id'])) {
    $app = intval($_GET['approve_id']);
    $conn->query("UPDATE admins SET status = 'approved' WHERE id = $app");
    echo "<script>window.location.href='manage_admins.php?msg=approved';</script>";
    exit;
}

if (isset($_GET['delete_id'])) {
    $del = intval($_GET['delete_id']);
    $conn->query("DELETE FROM admins WHERE id = $del");
    echo "<script>window.location.href='manage_admins.php?msg=deleted';</script>";
    exit;
}

if (isset($_GET['revoke_id'])) {
    $rev = intval($_GET['revoke_id']);
    $conn->query("UPDATE admins SET status = 'pending' WHERE id = $rev");
    echo "<script>window.location.href='manage_admins.php?msg=revoked';</script>";
    exit;
}

if (isset($_GET['msg'])) {
    if ($_GET['msg'] == 'approved') $msg = '✅ Đã duyệt tài khoản thành công! Người dùng này có thể đăng nhập vào quản trị ngay bây giờ.';
    if ($_GET['msg'] == 'deleted') $msg = '🗑️ Đã xóa tài khoản admin!';
    if ($_GET['msg'] == 'revoked') $msg = '⚠️ Đã thu hồi quyền quản trị viên! Người dùng này sẽ chuyển về trạng thái Chờ duyệt.';
}

$all_admins = $conn->query("SELECT * FROM admins ORDER BY id DESC");
?>

<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
    <div style="font-size:24px; font-weight:700; color:#111;">Quản lý Tài khoản Quản trị (Admins)</div>
</div>

<?php if ($msg): ?>
<div style="background:#d4edda; color:#155724; padding:13px 18px; border-radius:10px; margin-bottom:20px; font-weight:600; border:1px solid #c3e6cb;">
    <?= $msg ?>
</div>
<?php endif; ?>

<div class="form-box">
    <div style="font-size:16px; font-weight:700; margin-bottom:15px; color:#111; display:flex; justify-content:space-between; align-items:center;">
        <div><i class="fa-solid fa-user-shield" style="color:#ffd400;"></i> Danh sách Quản trị viên</div>
    </div>
    
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Tên đăng nhập</th>
                <th>Ngày tạo</th>
                <th>Trạng thái</th>
                <th style="text-align:right;">Hành động</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($all_admins && $all_admins->num_rows > 0): ?>
                <?php while ($row = $all_admins->fetch_assoc()): ?>
                <tr>
                    <td>#<?= $row['id'] ?></td>
                    <td>
                        <b style="font-size:15px; color:#333;"><?= htmlspecialchars($row['username']) ?></b>
                        <?php if ($row['username'] == 'phanthanhtrung'): ?>
                            <span style="background:#111; color:#ffd400; padding:2px 6px; border-radius:4px; font-size:10px; font-weight:bold; margin-left:5px;">ROOT</span>
                        <?php endif; ?>
                    </td>
                    <td><span style="color:#666; font-size:14px;"><?= date('d/m/Y H:i', strtotime($row['created_at'])) ?></span></td>
                    <td>
                        <?php if ($row['username'] == 'phanthanhtrung'): ?>
                            <span style="background:#111; color:#ffd400; padding:4px 10px; border-radius:20px; font-size:12px; font-weight:bold;">Chủ hệ thống</span>
                        <?php elseif ($row['status'] == 'approved'): ?>
                            <span style="background:#e8f8ec; color:#28a745; padding:4px 10px; border-radius:20px; font-size:12px; font-weight:bold;">Đã duyệt</span>
                        <?php else: ?>
                            <span style="background:#fff3cd; color:#856404; padding:4px 10px; border-radius:20px; font-size:12px; font-weight:bold;">Chờ duyệt</span>
                        <?php endif; ?>
                    </td>
                    <td style="text-align:right;">
                        <?php if ($row['username'] !== $current_user && $row['username'] !== 'phanthanhtrung'): ?>
                            <?php if ($row['status'] == 'pending'): ?>
                                <a href="manage_admins.php?approve_id=<?= $row['id'] ?>" style="color:#fff; background:#28a745; padding:6px 12px; border-radius:4px; text-decoration:none; font-size:13px; font-weight:bold; margin-right:5px; box-shadow:0 2px 4px rgba(40,167,69,0.2);"><i class="fa-solid fa-check"></i> Duyệt</a>
                            <?php else: ?>
                                <a href="manage_admins.php?revoke_id=<?= $row['id'] ?>" onclick="return confirm('Thu hồi quyền của quản trị viên này? Họ sẽ không thể đăng nhập tiếp.');" style="color:#fff; background:#fd7e14; padding:6px 12px; border-radius:4px; text-decoration:none; font-size:13px; font-weight:bold; margin-right:5px; box-shadow:0 2px 4px rgba(253,126,20,0.2);"><i class="fa-solid fa-ban"></i> Thu hồi</a>
                            <?php endif; ?>
                            <a href="manage_admins.php?delete_id=<?= $row['id'] ?>" onclick="return confirm('Xóa vĩnh viễn tài khoản admin này?');" style="color:#fff; background:#d70018; padding:6px 12px; border-radius:4px; text-decoration:none; font-size:13px; font-weight:bold; box-shadow:0 2px 4px rgba(215,0,24,0.2);"><i class="fa-solid fa-trash"></i> Xóa</a>
                        <?php else: ?>
                            <span style="color:#aaa; font-size:12px; font-style:italic;">Không thể tác động lên chính mình / ROOT</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="5" style="text-align:center; padding:30px; color:#888;">Chưa có tài khoản nào được tạo.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include 'includes/admin_footer.php'; ?>
