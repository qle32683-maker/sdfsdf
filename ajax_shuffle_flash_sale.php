<?php
require_once 'includes/config.php';

// Fetch 12 random flash sale products
$query = "SELECT * FROM products WHERE is_flash_sale = 1 ORDER BY RAND() LIMIT 12";
$result = $conn->query($query);

$products = [];
if ($result && $result->num_rows > 0) {
    while ($p = $result->fetch_assoc()) {
        $p['discount'] = $p['old_price'] > $p['price'] ? round((($p['old_price'] - $p['price']) / $p['old_price']) * 100) : 0;
        $p['category_slug'] = create_slug($p['category'] ?? 'Điện Thoại');
        // Format price for display in case JS needs it, but we'll send raw data
        $products[] = $p;
    }
}

header('Content-Type: application/json');
echo json_encode(['success' => true, 'products' => $products]);
exit;
