<?php
// includes/config.php
require_once __DIR__ . '/helpers.php';
$servername = "localhost";
$username = "root";
$password = ""; // Mặc định của XAMPP thường là rỗng
$dbname = "tgdd_clone";

// Tạo kết nối (chưa chọn DB vội để tránh lỗi nếu chưa có DB)
$conn = new mysqli($servername, $username, $password);

// Kiểm tra kết nối
if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}

// Tự động tạo Database nếu chưa tồn tại
$sql = "CREATE DATABASE IF NOT EXISTS $dbname DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
if ($conn->query($sql) === TRUE) {
    // Chọn Database
    $conn->select_db($dbname);
} else {
    die("Lỗi tạo cơ sở dữ liệu: " . $conn->error);
}

// Set charset để hiển thị tiếng Việt bị lỗi
$conn->set_charset("utf8mb4");

// Khởi tạo tự động bảng products (Nếu chưa có)
$table_sql = "CREATE TABLE IF NOT EXISTS products (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    price INT(11) NOT NULL,
    old_price INT(11) NOT NULL,
    image_url VARCHAR(500) NOT NULL,
    category VARCHAR(100) DEFAULT 'Điện Thoại',
    is_flash_sale TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
$conn->query($table_sql);

// Thêm cột category nếu chưa có (cho DB cũ đã tạo trước)
$check_col = $conn->query("SHOW COLUMNS FROM products LIKE 'category'");
if ($check_col->num_rows == 0) {
    $conn->query("ALTER TABLE products ADD COLUMN category VARCHAR(100) DEFAULT 'Điện Thoại' AFTER image_url");
}

// Khởi tạo bảng users (Đăng nhập / Đăng ký)
$users_sql = "CREATE TABLE IF NOT EXISTS users (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(255) DEFAULT '',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
$conn->query($users_sql);

// Khởi tạo bảng orders (Đơn hàng)
$orders_sql = "CREATE TABLE IF NOT EXISTS orders (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    account_id INT(11) DEFAULT NULL,
    product_id INT(11) NOT NULL,
    product_name VARCHAR(255) NOT NULL,
    quantity INT(11) NOT NULL,
    total_price INT(11) NOT NULL,
    customer_name VARCHAR(255) NOT NULL,
    customer_phone VARCHAR(50) NOT NULL,
    customer_address TEXT NOT NULL,
    status VARCHAR(50) DEFAULT 'Mới đặt',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
$conn->query($orders_sql);

// Bổ sung account_id nếu đã tạo bảng trước đó
$check_orders_col = $conn->query("SHOW COLUMNS FROM orders LIKE 'account_id'");
if ($check_orders_col && $check_orders_col->num_rows == 0) {
    $conn->query("ALTER TABLE orders ADD COLUMN account_id INT(11) DEFAULT NULL AFTER id");
}

// Bổ sung account_id nếu đã tạo bảng trước đó
$check_slug_col = $conn->query("SHOW COLUMNS FROM products LIKE 'slug'");
if ($check_slug_col && $check_slug_col->num_rows == 0) {
    // Add column
    $conn->query("ALTER TABLE products ADD COLUMN slug VARCHAR(255) DEFAULT '' AFTER name");
    
    // Automatically fill slug for existing products
    $all_prods = $conn->query("SELECT id, name FROM products");
    if ($all_prods) {
        while($prd = $all_prods->fetch_assoc()) {
            $base_slug = create_slug($prd['name']);
            if (empty($base_slug)) { $base_slug = 'san-pham'; }
            // Append -p{id} to guarantee uniqueness
            $slug = $base_slug . '-p' . $prd['id'];
            $conn->query("UPDATE products SET slug = '$slug' WHERE id = " . $prd['id']);
        }
        // Make it unique
        $conn->query("ALTER TABLE products ADD UNIQUE INDEX(slug)");
    }
}

// Khởi tạo bảng admins (Quản trị viên)
$admins_sql = "CREATE TABLE IF NOT EXISTS admins (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    status VARCHAR(50) DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
$conn->query($admins_sql);

// Khởi tạo tài khoản admin mặc định nếu chưa có
$adm_check = $conn->query("SELECT id FROM admins LIMIT 1");
if ($adm_check && $adm_check->num_rows == 0) {
    $default_pass = password_hash('07102009', PASSWORD_DEFAULT);
    $conn->query("INSERT INTO admins (username, password, status) VALUES ('phanthanhtrung', '$default_pass', 'approved')");
}
?>
