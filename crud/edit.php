<?php 
include "db.php"; 

if (!isset($_GET["id"]) || empty($_GET["id"])) {
    header("Location: index.php");
    exit;
}

$id = intval($_GET["id"]);
$result = $conn->query("SELECT * FROM users WHERE id = $id");

if (!$result || $result->num_rows === 0) {
    die("<div style='text-align:center; padding: 50px; font-family:sans-serif;'><h3>Không tìm thấy người dùng!</h3><a href='index.php'>Quay lại</a></div>");
}

$user = $result->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $email = $_POST["email"];
    
    $stmt = $conn->prepare("UPDATE users SET name=?, email=? WHERE id=?");
    if ($stmt) {
        $stmt->bind_param("ssi", $name, $email, $id);
        if ($stmt->execute()) {
            header("Location: index.php");
            exit;
        } else {
            $error = "Lỗi: " . $stmt->error;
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
    <title>Cập nhật thông tin - CRUD</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container" style="max-width: 500px;">
        <h2>Sửa thông tin người dùng</h2>
        
        <?php if(isset($error)) echo "<p style='color: var(--danger); font-weight: 500;'>$error</p>"; ?>

        <form method="POST">
            <div class="form-group">
                <label for="name">Tên</label>
                <input type="text" id="name" name="name" value="<?= htmlspecialchars($user['name']) ?>" required>
            </div>
            
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>
            </div>
            
            <button type="submit">Cập nhật</button>
        </form>
        
        <a href="index.php" class="back-link">&larr; Quay lại danh sách</a>
    </div>
</body>
</html>
