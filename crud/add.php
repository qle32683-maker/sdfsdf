<?php 
include "db.php"; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $email = $_POST["email"];
    
    // Sử dụng Prepared Statement để bảo mật hơn (tránh SQL Injection)
    $stmt = $conn->prepare("INSERT INTO users (name, email) VALUES (?, ?)");
    if ($stmt) {
        $stmt->bind_param("ss", $name, $email);
        if ($stmt->execute()) {
            header("Location: index.php");
            exit;
        } else {
            $error = "Lỗi khi thêm dữ liệu: " . $stmt->error;
        }
        $stmt->close();
    } else {
        $error = "Lỗi prepare: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thêm người dùng - CRUD</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container" style="max-width: 500px;">
        <h2>Thêm người dùng mới</h2>
        
        <?php if(isset($error)) echo "<p style='color: var(--danger); font-weight: 500;'>$error</p>"; ?>

        <form method="POST">
            <div class="form-group">
                <label for="name">Tên</label>
                <input type="text" id="name" name="name" placeholder="Nhập tên người dùng" required>
            </div>
            
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" placeholder="Nhập địa chỉ email" required>
            </div>
            
            <button type="submit">Thêm</button>
        </form>
        
        <a href="index.php" class="back-link">&larr; Quay lại danh sách</a>
    </div>
</body>
</html>
