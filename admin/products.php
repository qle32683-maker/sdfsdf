<?php 
require_once '../includes/config.php';
include 'includes/admin_header.php';

$msg = '';

// ===== XÓA =====
if (isset($_GET['delete_id'])) {
    $del = intval($_GET['delete_id']);
    $conn->query("DELETE FROM products WHERE id = $del");
    echo "<script>window.location.href='products.php?msg=deleted';</script>";
    exit;
}

// ===== THÔNG BÁO =====
if (isset($_GET['msg'])) {
    $msgs = ['added'=>'✅ Thêm sản phẩm thành công!','updated'=>'✅ Cập nhật sản phẩm thành công!','deleted'=>'🗑️ Đã xóa sản phẩm!'];
    $msg = $msgs[$_GET['msg']] ?? '';
}

$filter_cat = isset($_GET['filter_cat']) ? $_GET['filter_cat'] : '';
$filter_brand = isset($_GET['filter_brand']) ? $_GET['filter_brand'] : '';
$search_text = isset($_GET['search_text']) ? trim($_GET['search_text']) : '';

$where = [];
if ($filter_cat !== '') {
    $where[] = "category = '" . $conn->real_escape_string($filter_cat) . "'";
}
if ($filter_brand !== '') {
    $where[] = "brand = '" . $conn->real_escape_string($filter_brand) . "'";
}
if ($search_text !== '') {
    $safe_text = $conn->real_escape_string($search_text);
    $where[] = "(name LIKE '%$safe_text%' OR id = '$safe_text')";
}
$whereSql = count($where) > 0 ? "WHERE " . implode(' AND ', $where) : "";
$products = $conn->query("SELECT * FROM products $whereSql ORDER BY id DESC");

// Danh sách categories và brands có sẵn để làm filter
$all_brands = [
    'Điện Thoại' => ['Samsung','iPhone/Apple','Xiaomi','OPPO','vivo','realme','HONOR','Motorola','Nokia','TECNO'],
    'Apple'      => ['Apple'],
    'Laptop'     => ['Dell','HP','Asus','Lenovo','Acer','Apple','MSI','LG','Samsung'],
    'Phụ Kiện'  => ['Apple','Samsung','Xiaomi','Anker','JBL','Sony','Baseus'],
    'Đồng Hồ'   => ['Apple','Samsung','Garmin','Casio','Citizen','Fossil'],
    'PC, Máy in' => ['Dell','HP','Asus','Lenovo','Canon','Epson','Brother'],
    'Tablet'     => ['Apple','Samsung','Lenovo','Xiaomi','Huawei'],
    'Máy cũ'    => ['Samsung','iPhone','Xiaomi','OPPO','Laptop cũ'],
    'Sim'        => ['Viettel','Mobifone','Vietnamobile','Gmobile'],
];
?>

<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
    <div style="font-size:24px; font-weight:700; color:#111;">Quản lý Sản phẩm</div>
    <a href="add_product.php" class="btn-primary" style="text-decoration:none; display:inline-flex; align-items:center; gap:8px;">
        <i class="fa-solid fa-plus-circle"></i> Thêm sản phẩm mới
    </a>
</div>

<?php if ($msg): ?>
<div style="background:#d4edda; color:#155724; padding:13px 18px; border-radius:10px; margin-bottom:20px; font-weight:600; border:1px solid #c3e6cb;">
    <?= $msg ?>
</div>
<?php endif; ?>

<style>
/* Bảng */
table { width:100%; border-collapse:collapse; background:#fff; border-radius:12px; overflow:hidden; box-shadow:0 1px 4px rgba(0,0,0,0.07); }
thead tr { background:#111; color:#ffd400; }
th { padding:14px 16px; text-align:left; font-size:13px; font-weight:700; letter-spacing:0.3px; }
td { padding:13px 16px; border-bottom:1px solid #f0f0f0; font-size:14px; vertical-align:middle; }
tr:hover td { background:#fffde7; }
tr:last-child td { border-bottom:none; }
.btn-edit { color:#288ad6; text-decoration:none; padding:7px 14px; border:1px solid #288ad6; border-radius:8px; font-size:13px; font-weight:600; transition:all 0.2s; background:rgba(40,138,214,0.05); display:inline-flex; align-items:center; gap:5px; }
.btn-edit:hover { background:#288ad6; color:#fff; }
.btn-del { color:#d70018; text-decoration:none; padding:7px 14px; border:1px solid rgba(215,0,24,0.4); border-radius:8px; font-size:13px; font-weight:600; transition:all 0.2s; background:rgba(215,0,24,0.04); display:inline-flex; align-items:center; gap:5px; }
.btn-del:hover { background:#d70018; color:#fff; }
.badge-fs { background:rgba(215,0,24,0.1); color:#d70018; padding:4px 10px; border-radius:20px; font-size:11px; font-weight:700; }
.badge-reg { background:#f0f2f5; color:#666; padding:4px 10px; border-radius:20px; font-size:11px; font-weight:500; }
.badge-cat { background:#e8f4fd; color:#288ad6; padding:3px 9px; border-radius:20px; font-size:11px; font-weight:600; }
</style>

<!-- ===== BỘ LỌC TÌM KIẾM ===== -->
<div style="background:#fff; padding:15px 20px; border-radius:12px; margin-bottom:25px; box-shadow:0 1px 4px rgba(0,0,0,0.07); display:flex; gap:15px; align-items:center; flex-wrap:wrap;">
    <strong style="font-size:14px; color:#333;"><i class="fa-solid fa-filter"></i> Lọc theo:</strong>
    <form action="" method="GET" style="display:flex; gap:10px; align-items:center; margin:0; flex-wrap:wrap;" id="filterForm">
        
        <input type="text" name="search_text" class="custom-input" style="padding:8px 12px; width:220px; font-size:13px;" placeholder="Tìm tên sản phẩm hoặc ID..." value="<?= htmlspecialchars($search_text) ?>">

        <select name="filter_cat" id="filterCat" class="custom-input" style="padding:8px 12px; width:160px; font-size:13px;" onchange="updateFilterBrands()">
            <option value="">Tất cả danh mục</option>
            <?php foreach ($all_brands as $cat => $brands): ?>
                <option value="<?= $cat ?>" <?= $filter_cat == $cat ? 'selected' : '' ?>><?= $cat ?></option>
            <?php endforeach; ?>
        </select>
        
        <select name="filter_brand" id="filterBrand" class="custom-input" style="padding:8px 12px; width:180px; font-size:13px;">
            <option value="">Tất cả hãng</option>
            <?php 
            if ($filter_cat !== '' && isset($all_brands[$filter_cat])) {
                foreach ($all_brands[$filter_cat] as $b): 
            ?>
                <option value="<?= $b ?>" <?= $filter_brand == $b ? 'selected' : '' ?>><?= $b ?></option>
            <?php 
                endforeach; 
            }
            ?>
        </select>
        
        <button type="submit" class="btn-primary" style="padding:8px 15px; border-radius:6px; font-size:13px; border:none; cursor:pointer;">Tìm kiếm</button>
        <?php if($filter_cat !== '' || $filter_brand !== '' || $search_text !== ''): ?>
            <a href="products.php" style="color:#d70018; text-decoration:none; font-size:13px; font-weight:600;">Xóa lọc</a>
        <?php endif; ?>
    </form>
</div>

<script>
const filterAllBrands = <?= json_encode($all_brands) ?>;
const filterCat = document.getElementById('filterCat');
const filterBrand = document.getElementById('filterBrand');

function updateFilterBrands() {
    const selectedCat = filterCat.value;
    const brands = selectedCat ? (filterAllBrands[selectedCat] || []) : [];
    
    filterBrand.innerHTML = '<option value="">Tất cả hãng</option>';
    brands.forEach(b => {
        const option = document.createElement('option');
        option.value = b;
        option.textContent = b;
        filterBrand.appendChild(option);
    });
}
</script>

<!-- ===== BẢNG SẢN PHẨM ===== -->
<div style="font-size:16px; font-weight:700; margin:28px 0 14px; color:#111; display:flex; align-items:center; gap:10px;">
    <i class="fa-solid fa-list" style="color:#ffd400;"></i> Danh sách sản phẩm
    <span style="background:#111; color:#ffd400; font-size:12px; padding:3px 10px; border-radius:20px; margin-left:4px;"><?= $products->num_rows ?> sản phẩm</span>
</div>

<table>
    <thead>
        <tr>
            <th style="width:50px; text-align:center;">ID</th>
            <th style="width:75px; text-align:center;">Ảnh</th>
            <th>Tên sản phẩm</th>
            <th style="width:100px;">Danh mục</th>
            <th style="width:90px;">Hãng</th>
            <th>Giá bán / Gốc</th>
            <th style="text-align:center; width:120px;">Khu vực</th>
            <th style="text-align:center; width:160px;">Hành động</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($row = $products->fetch_assoc()): ?>
        <tr>
            <td style="text-align:center; color:#aaa; font-weight:700; font-size:13px;">#<?= $row['id'] ?></td>
            <td style="text-align:center;">
                <img src="../<?= htmlspecialchars($row['image_url']) ?>" 
                     style="height:55px; border-radius:8px; object-fit:contain; background:#f5f5f5; padding:4px; border:1px solid #eee;"
                     onerror="this.src='<?= htmlspecialchars($row['image_url']) ?>'">
            </td>
            <td>
                <div style="font-weight:600; font-size:14px; color:#111;"><?= htmlspecialchars($row['name']) ?></div>
            </td>
            <td>
                <span class="badge-cat"><?= htmlspecialchars($row['category'] ?? 'N/A') ?></span>
            </td>
            <td>
                <?php if(!empty($row['brand'])): ?>
                <span style="background:#f0f0f0; color:#444; padding:3px 9px; border-radius:20px; font-size:11px; font-weight:600;"><?= htmlspecialchars($row['brand']) ?></span>
                <?php else: ?>
                <span style="color:#ccc; font-size:12px;">—</span>
                <?php endif; ?>
            </td>
            <td>
                <b style="color:#d70018; font-size:15px;"><?= number_format($row['price'],0,',','.') ?>đ</b><br>
                <small style="text-decoration:line-through; color:#bbb; font-size:12px;"><?= number_format($row['old_price'],0,',','.') ?>đ</small>
            </td>
            <td style="text-align:center;">
                <?php if ($row['is_flash_sale']): ?>
                <span class="badge-fs">🔥 Flash Sale</span>
                <?php else: ?>
                <span class="badge-reg">Thường</span>
                <?php endif; ?>
            </td>
            <td style="text-align:center;">
                <div style="display:flex; gap:8px; justify-content:center;">
                    <a href="add_product.php?edit_id=<?= $row['id'] ?>" class="btn-edit">
                        <i class="fa-solid fa-pen"></i> Sửa
                    </a>
                    <a href="products.php?delete_id=<?= $row['id'] ?>" 
                       onclick="return confirm('Xóa sản phẩm: <?= addslashes(htmlspecialchars($row['name'])) ?>?')" class="btn-del">
                        <i class="fa-solid fa-trash"></i> Xóa
                    </a>
                </div>
            </td>
        </tr>
        <?php endwhile; ?>
        <?php if ($products->num_rows == 0): ?>
        <tr><td colspan="8" style="text-align:center; padding:50px; color:#aaa;">
            <i class="fa-solid fa-box-open" style="font-size:36px; margin-bottom:15px; display:block;"></i>
            Chưa có sản phẩm nào. Hãy thêm từ biểu mẫu phía trên!
        </td></tr>
        <?php endif; ?>
    </tbody>
</table>

<?php include 'includes/admin_footer.php'; ?>
