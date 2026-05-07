<?php include "db.php"; ?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý người dùng - CRUD</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Danh sách người dùng</h2>
        <a href="add.php" class="btn">+ Thêm người dùng</a>

        <table>
            <tr>
                <th>ID</th>
                <th>Tên</th>
                <th>Email</th>
                <th>Hành động</th>
            </tr>
            <?php
            $result = $conn->query("SELECT * FROM users ORDER BY id DESC");
            if ($result && $result->num_rows > 0):
                while($row = $result->fetch_assoc()):
            ?>
            <tr>
                <td><?= $row["id"] ?></td>
                <td><?= htmlspecialchars($row["name"]) ?></td>
                <td><?= htmlspecialchars($row["email"]) ?></td>
                <td class="actions">
                    <a href="edit.php?id=<?= $row["id"] ?>" class="edit">Sửa</a>
                    <a href="delete.php?id=<?= $row["id"] ?>" class="delete" onclick="return confirm('Bạn có chắc chắn muốn xoá người dùng này không?')">Xoá</a>
                </td>
            </tr>
            <?php 
                endwhile; 
            else:
            ?>
            <tr>
                <td colspan="4" style="text-align: center; padding: 20px; color: #6b7280;">Chưa có dữ liệu. Hãy thêm người dùng mới.</td>
            </tr>
            <?php endif; ?>
        </table>
    </div>
</body>
</html>
