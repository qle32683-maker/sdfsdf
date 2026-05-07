<?php 
require_once '../includes/config.php';
include 'includes/admin_header.php';

$msg = '';
$edit_product = null;

// ===== THÊM MỚI =====
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'add') {
    $name      = $conn->real_escape_string($_POST['name']);
    $price     = intval($_POST['price']);
    $old_price = intval($_POST['old_price']);
    if ($price == 0 && $old_price > 0) {
        $price = $old_price;
        $old_price = 0;
    }
    $category  = $conn->real_escape_string($_POST['category'] ?? 'Điện Thoại');
    $brand     = $conn->real_escape_string($_POST['brand'] ?? '');
    $is_flash_sale = isset($_POST['is_flash_sale']) ? 1 : 0;
    
    $image_url = '';
    if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] == 0) {
        $allowed  = ['jpg','jpeg','png','gif','webp'];
        $ext      = strtolower(pathinfo($_FILES['image_file']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, $allowed)) {
            $new_fn = time().'_'.rand(1000,9999).'.'.$ext;
            if (move_uploaded_file($_FILES['image_file']['tmp_name'], '../img/'.$new_fn)) {
                $image_url = 'img/'.$new_fn;
            }
        }
    }
    if (empty($image_url) && !empty($_POST['image_url_text'])) {
        $image_url = $conn->real_escape_string($_POST['image_url_text']);
    }

    $conn->query("INSERT INTO products (name,price,old_price,image_url,category,brand,is_flash_sale) VALUES ('$name',$price,$old_price,'$image_url','$category','$brand',$is_flash_sale)");
    $new_id = $conn->insert_id;
    $slug = create_slug($name);
    if (empty($slug)) { $slug = 'san-pham'; }
    $slug = $slug . '-p' . $new_id;
    $conn->query("UPDATE products SET slug = '$slug' WHERE id = $new_id");
    
    echo "<script>window.location.href='products.php?msg=added';</script>";
    exit;
}

// ===== CẬP NHẬT (EDIT SUBMIT) =====
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'edit') {
    $id        = intval($_POST['edit_id']);
    $name      = $conn->real_escape_string($_POST['name']);
    $price     = intval($_POST['price']);
    $old_price = intval($_POST['old_price']);
    if ($price == 0 && $old_price > 0) {
        $price = $old_price;
        $old_price = 0;
    }
    $category  = $conn->real_escape_string($_POST['category'] ?? 'Điện Thoại');
    $brand     = $conn->real_escape_string($_POST['brand'] ?? '');
    $is_flash_sale = isset($_POST['is_flash_sale']) ? 1 : 0;

    // Lấy image_url hiện tại
    $cur = $conn->query("SELECT image_url FROM products WHERE id=$id")->fetch_assoc();
    $image_url = $cur['image_url'];

    // Upload ảnh mới nếu có
    if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] == 0) {
        $allowed = ['jpg','jpeg','png','gif','webp'];
        $ext     = strtolower(pathinfo($_FILES['image_file']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, $allowed)) {
            $new_fn = time().'_'.rand(1000,9999).'.'.$ext;
            if (move_uploaded_file($_FILES['image_file']['tmp_name'], '../img/'.$new_fn)) {
                $image_url = 'img/'.$new_fn;
            }
        }
    }
    if (!empty($_POST['image_url_text'])) {
        $image_url = $conn->real_escape_string($_POST['image_url_text']);
    }

    $slug = create_slug($name);
    if (empty($slug)) { $slug = 'san-pham'; }
    $slug = $slug . '-p' . $id;

    $conn->query("UPDATE products SET name='$name',price=$price,old_price=$old_price,image_url='$image_url',category='$category',brand='$brand',is_flash_sale=$is_flash_sale, slug='$slug' WHERE id=$id");
    echo "<script>window.location.href='products.php?msg=updated';</script>";
    exit;
}

// ===== MỞ FORM EDIT =====
if (isset($_GET['edit_id'])) {
    $eid = intval($_GET['edit_id']);
    $edit_product = $conn->query("SELECT * FROM products WHERE id=$eid")->fetch_assoc();
}
?>

<div style="font-size:24px; font-weight:700; margin-bottom:20px; color:#111;">
    <?= $edit_product ? 'Chỉnh sửa Sản Phẩm' : 'Thêm Sản Phẩm Mới' ?>
</div>

<style>
.custom-input { width:100%; padding:13px 15px; border:1px solid #e0e0e0; border-radius:10px; box-sizing:border-box; font-size:14px; outline:none; transition:all 0.3s; background:#fafafa; }
.custom-input:focus { border-color:#ffd400; background:#fff; box-shadow:0 0 0 4px rgba(255,212,0,0.15); }
.custom-label { font-weight:600; font-size:13px; color:#333; margin-bottom:7px; display:block; }
.upload-box { border:2px dashed #ccc; border-radius:12px; padding:20px; text-align:center; background:#fafafa; cursor:pointer; transition:all 0.3s; position:relative; }
.upload-box:hover { border-color:#ffd400; background:#fff; }
.upload-box i { font-size:28px; color:#aaa; margin-bottom:10px; }
.upload-box input[type="file"] { position:absolute; top:0; left:0; width:100%; height:100%; opacity:0; cursor:pointer; }
.img-preview { height:90px; width:auto; max-width:100%; border-radius:8px; margin-top:12px; display:none; object-fit:contain; background:#fff; padding:5px; box-shadow:0 2px 8px rgba(0,0,0,0.1); }
.flash-sale-box { background:linear-gradient(135deg,rgba(215,0,24,0.05),rgba(215,0,24,0.01)); padding:14px 18px; border-radius:10px; border:1px solid rgba(215,0,24,0.2); display:flex; align-items:center; gap:12px; }
/* Tabs */
.form-tabs { display:flex; gap:0; margin-bottom:0; border-bottom:2px solid #eee; }
.form-tab { padding:12px 24px; cursor:pointer; font-weight:600; font-size:14px; color:#666; border-bottom:2px solid transparent; margin-bottom:-2px; transition:all 0.2s; }
.form-tab.active { color:#d70018; border-bottom-color:#d70018; }
/* Edit form highlight */
.edit-mode { border:2px solid #288ad6 !important; }
.edit-mode-banner { background:linear-gradient(90deg,#288ad6,#005be4); color:#fff; padding:12px 18px; border-radius:10px 10px 0 0; font-weight:700; font-size:15px; display:flex; align-items:center; gap:10px; }
@media(max-width:900px){ .f-layout{grid-template-columns:1fr !important;} .f-border{border-left:none !important; padding-left:0 !important; border-top:1px solid #eee; padding-top:20px;} }
</style>

<!-- ===== FORM THÊM / CHỈNH SỬA ===== -->
<div class="form-box <?= $edit_product ? 'edit-mode' : '' ?>" style="position:relative; overflow:hidden; padding-top:0; <?= $edit_product ? 'border-radius:12px;' : '' ?>">
    
    <?php if ($edit_product): ?>
    <!-- Banner Chỉnh sửa -->
    <div class="edit-mode-banner">
        <i class="fa-solid fa-pen-to-square"></i>
        Đang chỉnh sửa: <span style="font-weight:400;"><?= htmlspecialchars($edit_product['name']) ?></span>
        <a href="products.php" style="margin-left:auto; background:rgba(255,255,255,0.2); color:#fff; padding:5px 14px; border-radius:6px; text-decoration:none; font-size:13px;">
            <i class="fa-solid fa-xmark"></i> Hủy chỉnh sửa
        </a>
    </div>
    <?php else: ?>
    <div style="position:absolute; top:0; left:0; width:5px; height:100%; background:#ffd400;"></div>
    <?php endif; ?>

    <div style="padding:25px;">
        <?php if (!$edit_product): ?>
        <h3 style="margin-top:0; font-size:19px; color:#111; margin-bottom:22px;">
            <i class="fa-solid fa-plus-circle" style="color:#ffd400; margin-right:8px;"></i> Thêm Sản Phẩm Mới
        </h3>
        <?php endif; ?>

        <form action="" method="POST" enctype="multipart/form-data" class="f-layout" style="display:grid; grid-template-columns:2fr 1fr; gap:28px;">
            <input type="hidden" name="action" value="<?= $edit_product ? 'edit' : 'add' ?>">
            <?php if ($edit_product): ?>
            <input type="hidden" name="edit_id" value="<?= $edit_product['id'] ?>">
            <?php endif; ?>

            <!-- CỘT TRÁI: Thông tin -->
            <div style="display:flex; flex-direction:column; gap:18px;">
                <div>
                    <label class="custom-label">Tên Sản Phẩm:</label>
                    <input type="text" name="name" class="custom-input" required placeholder="Nhập tên điện thoại, laptop..."
                           value="<?= $edit_product ? htmlspecialchars($edit_product['name']) : '' ?>">
                </div>

                <div style="display:grid; grid-template-columns:1fr 1fr; gap:18px;">
                    <div>
                        <label class="custom-label">Danh Mục:</label>
                        <select name="category" class="custom-input" style="cursor:pointer;" id="catSelect" onchange="updateBrands()">
                            <?php
                            $cats = ['Điện Thoại'=>'📱','Apple'=>'🍎','Laptop'=>'💻','Phụ Kiện'=>'🎧','Đồng Hồ'=>'⏱️','PC, Máy in'=>'🖥️','Tablet'=>'📋','Máy cũ'=>'🔄','Sim'=>'📶'];
                            foreach ($cats as $cv => $ci):
                                $sel = ($edit_product && $edit_product['category'] === $cv) ? 'selected' : '';
                            ?>
                            <option value="<?= $cv ?>" <?= $sel ?>><?= $ci ?> <?= $cv ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label class="custom-label">Hãng sản xuất:</label>
                        <select name="brand" class="custom-input" style="cursor:pointer;" id="brandSelect">
                            <?php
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
                            $cur_cat = $edit_product ? $edit_product['category'] : 'Điện Thoại';
                            $cur_brand = $edit_product ? ($edit_product['brand'] ?? '') : '';
                            $brands_to_show = $all_brands[$cur_cat] ?? [];
                            foreach ($brands_to_show as $b):
                                $sel = ($cur_brand === $b) ? 'selected' : '';
                            ?>
                            <option value="<?= $b ?>" <?= $sel ?>><?= $b ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div style="display:grid; grid-template-columns:1fr 1fr; gap:18px;">
                    <div>
                        <label class="custom-label">Giá Khuyến Mãi (VNĐ) <span style="font-weight:normal; color:#888;">(Tùy chọn)</span>:</label>
                        <input type="number" name="price" class="custom-input" placeholder="Ví dụ: 29000000 (Bỏ trống nếu ko giảm)"
                               value="<?= ($edit_product && $edit_product['old_price'] > 0) ? $edit_product['price'] : '' ?>">
                    </div>
                    <div>
                        <label class="custom-label">Giá Gốc Niêm Yết (VNĐ):</label>
                        <input type="number" name="old_price" class="custom-input" required placeholder="Ví dụ: 33000000"
                               value="<?= $edit_product ? ($edit_product['old_price'] > 0 ? $edit_product['old_price'] : $edit_product['price']) : '' ?>">
                    </div>
                </div>

                <div class="flash-sale-box">
                    <input type="checkbox" name="is_flash_sale" id="fs_check" style="width:22px;height:22px;accent-color:#d70018;cursor:pointer;"
                           <?= ($edit_product && $edit_product['is_flash_sale']) ? 'checked' : '' ?>>
                    <label for="fs_check" style="cursor:pointer;font-weight:600;font-size:14px;color:#d70018;">
                        Đẩy lên khu vực 🔥 Flash Sale (Thanh cam giờ vàng)
                    </label>
                </div>
            </div>

            <!-- CỘT PHẢI: Ảnh -->
            <div class="f-border" style="display:flex;flex-direction:column;gap:18px;border-left:1px solid #eee;padding-left:28px;">
                <div>
                    <label class="custom-label">Hình ảnh sản phẩm:</label>
                    
                    <?php if ($edit_product && !empty($edit_product['image_url'])): ?>
                    <div style="margin-bottom:10px; padding:8px; background:#f8f8f8; border-radius:8px; text-align:center;">
                        <p style="font-size:12px; color:#888; margin:0 0 6px;">Ảnh hiện tại:</p>
                        <img src="../<?= htmlspecialchars($edit_product['image_url']) ?>" 
                             style="height:80px; max-width:100%; object-fit:contain; border-radius:6px;"
                             onerror="this.src='<?= htmlspecialchars($edit_product['image_url']) ?>'">
                    </div>
                    <?php endif; ?>

                    <div class="upload-box">
                        <i class="fa-solid fa-cloud-arrow-up"></i>
                        <div style="font-size:14px;font-weight:600;color:#444;"><?= $edit_product ? 'Tải ảnh mới (bỏ trống giữ ảnh cũ)' : 'Nhấp để tải file lên' ?></div>
                        <div style="font-size:12px;color:#888;margin-top:4px;">JPG, PNG, WEBP tối đa 5MB</div>
                        <input type="file" name="image_file" accept="image/*" id="imgInp">
                        <img id="imgPreview" class="img-preview" src="#" alt="Xem trước">
                    </div>
                </div>

                <div>
                    <label class="custom-label" style="color:#888;font-size:12px;">Hoặc dán đường dẫn URL:</label>
                    <input type="text" name="image_url_text" class="custom-input" style="padding:11px 14px;font-size:13px;"
                           placeholder="https://... hoặc img/ten-anh.jpg">
                </div>

                <div style="margin-top:auto;">
                    <button type="submit" class="btn-primary" style="width:100%;padding:15px;font-size:15px;border-radius:12px;display:flex;justify-content:center;align-items:center;gap:10px;box-shadow:0 4px 15px rgba(255,212,0,0.3);<?= $edit_product ? 'background:#288ad6;' : '' ?>">
                        <?php if ($edit_product): ?>
                        <i class="fa-solid fa-floppy-disk"></i> LƯU THAY ĐỔI
                        <?php else: ?>
                        <i class="fa-solid fa-paper-plane"></i> ĐĂNG BÁN SẢN PHẨM
                        <?php endif; ?>
                    </button>
                    <?php if ($edit_product): ?>
                    <a href="products.php" style="display:block;text-align:center;margin-top:10px;color:#888;font-size:13px;text-decoration:none;">
                        <i class="fa-solid fa-xmark"></i> Hủy & Quay lại
                    </a>
                    <?php endif; ?>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
// Preview ảnh upload
const imgInp = document.getElementById('imgInp');
const imgPreview = document.getElementById('imgPreview');
if (imgInp) {
    imgInp.onchange = evt => {
        const [file] = imgInp.files;
        if (file) {
            imgPreview.src = URL.createObjectURL(file);
            imgPreview.style.display = 'block';
        } else {
            imgPreview.style.display = 'none';
        }
    };
}
const allBrands = <?= json_encode($all_brands) ?>;
const catSelect = document.getElementById('catSelect');
const brandSelect = document.getElementById('brandSelect');

function updateBrands() {
    const selectedCat = catSelect.value;
    const brands = allBrands[selectedCat] || [];
    
    // Clear current options
    brandSelect.innerHTML = '';
    
    // Add new options
    brands.forEach(b => {
        const option = document.createElement('option');
        option.value = b;
        option.textContent = b;
        brandSelect.appendChild(option);
    });
}
</script>

<?php include 'includes/admin_footer.php'; ?>
