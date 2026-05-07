<?php
require_once 'includes/config.php';

$cat_slug = isset($_GET['cat_slug']) ? trim($_GET['cat_slug']) : '';
$cat     = isset($_GET['cat'])  ? trim($_GET['cat'])  : 'Điện Thoại';

if (!empty($cat_slug)) {
    $cat_map = get_cat_map();
    if (isset($cat_map[$cat_slug])) {
        $cat = $cat_map[$cat_slug];
    }
} else {
    $cat_map = get_cat_map();
    $cat_slug = array_search($cat, $cat_map);
    if (!$cat_slug) $cat_slug = 'dien-thoai';
}

$brand   = isset($_GET['brand'])? trim($_GET['brand']): '';
$sort    = isset($_GET['sort']) ? trim($_GET['sort']) : 'hot';
$cat_label = htmlspecialchars($cat);

$where = "WHERE category = '" . $conn->real_escape_string($cat) . "'";
if (!empty($brand)) {
    $where .= " AND name LIKE '%" . $conn->real_escape_string($brand) . "%'";
}
$order_map = [
    'hot'        => 'id DESC',
    'new'        => 'created_at DESC',
    'price_asc'  => 'price ASC',
    'price_desc' => 'price DESC',
    'sale'       => '(old_price - price) DESC',
];
$order = $order_map[$sort] ?? 'id DESC';

$result = $conn->query("SELECT * FROM products $where ORDER BY $order");
$count  = $result ? $result->num_rows : 0;

$brand_map = [
    'Điện Thoại' => ['Samsung','iPhone','Xiaomi','OPPO','vivo','realme','HONOR','Motorola','Nokia','TECNO'],
    'Laptop'     => ['Dell','HP','Asus','Lenovo','Acer','Apple','MSI','LG'],
    'Apple'      => ['iPhone','iPad','MacBook','Watch','AirPods'],
    'Phụ Kiện'  => ['Tai nghe','Sạc dự phòng','Ốp lưng','Cáp sạc','Chuột'],
    'Đồng Hồ'   => ['Apple','Samsung','Garmin','Casio','Huawei'],
    'PC, Máy in' => ['Dell','HP','Asus','Lenovo','Canon','Epson'],
    'Tablet'     => ['Apple','Samsung','Lenovo','Xiaomi','Huawei'],
];
$brands = $brand_map[$cat] ?? ['Samsung','Apple','Xiaomi'];

// Map icon thương hiệu
$brand_icons = [
    'Samsung'  => 'img/27.png', 'iPhone' => 'img/28.png', 'Xiaomi'   => 'img/29.png',
    'OPPO'     => 'img/30.png', 'vivo'   => 'img/31.png', 'realme'   => 'img/32.png',
    'HONOR'    => 'img/33.png', 'Motorola' => 'img/34.png','Nokia'   => 'img/35.png',
    'TECNO'    => 'img/36.png',
];

include 'includes/header.php';
?>
<style>
@import url('https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700;900&display=swap');
*, *::before, *::after { box-sizing: border-box; }
.cat-page { background: #f0f0f0; min-height: 90vh; padding-bottom: 50px; font-family: 'Roboto', Arial, sans-serif; }
.cat-wrap { max-width: 1200px; margin: 0 auto; padding: 0 15px; }

/* White box chứa filter + sản phẩm */
.cat-main-box { background: #fff; border-radius: 12px; padding: 16px 16px 20px; margin-bottom: 20px; box-shadow: 0 1px 4px rgba(0,0,0,0.06); }

/* Breadcrumb */
.cat-bc { padding: 14px 0 10px; font-size: 13px; color: #888; display: flex; align-items: center; gap: 6px; }
.cat-bc a { color: #288ad6; text-decoration: none; }
.cat-bc a:hover { text-decoration: underline; }

/* Banner đôi */
.cat-banners { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 15px; }
.cat-banners img { width:100%; height:130px; object-fit:cover; border-radius:10px; display:block; }

/* Bộ lọc hãng */
.brand-bar { background:#fff; border-radius:10px; padding:12px 15px; margin-bottom:12px; display:flex; align-items:center; gap:8px; flex-wrap:wrap; }
.brand-bar-filter { display:flex; align-items:center; gap:5px; border:1px solid #288ad6; color:#288ad6; border-radius:20px; padding:6px 14px; font-size:13px; font-weight:600; cursor:pointer; white-space:nowrap; }
.brand-bar a { display:inline-flex; align-items:center; gap:5px; padding:5px 12px; border:1px solid #e0e0e0; border-radius:20px; font-size:13px; color:#333; text-decoration:none; background:#fff; transition:all .15s; white-space:nowrap; }
.brand-bar a img { height:16px; width:auto; object-fit:contain; }
.brand-bar a:hover { border-color:#d70018; color:#d70018; }
.brand-bar a.active { border-color:#ffd400; background:#fffbe6; color:#333; font-weight:600; }

/* Sắp xếp */
.sort-row { display:flex; align-items:center; gap:8px; margin-bottom:15px; flex-wrap:wrap; }
.sort-label { font-size:13px; color:#555; margin-right:4px; }
.sort-row a { font-size:13px; color:#555; padding:5px 12px; border-radius:20px; border:1px solid #ddd; text-decoration:none; background:#fff; transition:all .15s; }
.sort-row a:hover { border-color:#288ad6; color:#288ad6; }
.sort-row a.active { background:#d70018; color:#fff; border-color:#d70018; font-weight:600; }
.sort-count { margin-left:auto; font-size:13px; color:#888; }

/* Grid sản phẩm */
.prd-grid { display:grid; grid-template-columns:repeat(5,1fr); gap:12px; }
@media(max-width:1100px){ .prd-grid{ grid-template-columns:repeat(4,1fr); } }
@media(max-width:850px) { .prd-grid{ grid-template-columns:repeat(3,1fr); } }
@media(max-width:600px) { .prd-grid{ grid-template-columns:repeat(2,1fr); } .cat-banners{ grid-template-columns:1fr; } }

/* Card sản phẩm */
.prd-card { background:#fff; border-radius:10px; border:1px solid #eee; text-decoration:none; color:inherit; display:flex; flex-direction:column; transition:all .25s; position:relative; overflow:hidden; }
.prd-card:hover { box-shadow:0 6px 20px rgba(0,0,0,0.1); transform:translateY(-3px); border-color:#ddd; }
.prd-card:hover .prd-card-name { color:#288ad6; }

/* Labels dạng thanh trên đầu */
.prd-card-labels { display:flex; gap:0; font-size:10.5px; font-weight:600; min-height:20px; }
.label-maumoi { background:#e8f5e9; color:#2e7d32; padding:3px 8px; }
.label-tracham { background:#fff3e0; color:#e65100; padding:3px 8px; }
.label-tracham-free { background:#fff3e0; color:#e65100; padding:3px 8px; }

/* Ảnh sản phẩm */
.prd-card-img { position:relative; padding:12px 15px 5px; background:#fff; display:flex; align-items:center; justify-content:center; min-height:170px; }
.prd-card-img img.main-img { width:100%; max-width:160px; height:160px; object-fit:contain; display:block; margin:0 auto; transition:transform .3s; }
.prd-card:hover .prd-card-img img.main-img { transform:scale(1.05); }
.ai-tag { position:absolute; top:8px; right:8px; font-size:11px; font-weight:700; color:#f36c21; font-style:italic; display:flex; align-items:center; gap:2px; }
.ai-tag::before { content:'+'; font-size:10px; }

/* Badge HOTSALE */
.badge-hotsale { position:absolute; bottom:8px; left:8px; background:linear-gradient(90deg,#f36c21,#d70018); color:#fff; font-size:10px; font-weight:700; padding:3px 8px; border-radius:4px; text-transform:uppercase; display:flex; align-items:center; gap:4px; }
.badge-hotsale i { font-size:9px; }

/* Badge MỞ BÁN */
.badge-moban { position:absolute; bottom:8px; left:8px; background:linear-gradient(90deg,#288ad6,#0055b3); color:#fff; font-size:10px; font-weight:700; padding:3px 8px; border-radius:4px; text-transform:uppercase; }

/* Nội dung card */
.prd-card-body { padding:10px 12px 14px; flex:1; display:flex; flex-direction:column; gap:5px; }
.prd-card-name { font-size:13.5px; font-weight:500; color:#333; line-height:1.4; display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden; min-height:37px; transition:color .15s; }

/* Specs */
.prd-specs { display:flex; align-items:center; gap:5px; font-size:11.5px; color:#888; flex-wrap:wrap; }
.prd-specs .dot { color:#ccc; }

/* Chips RAM/ROM */
.prd-chips { display:flex; gap:5px; flex-wrap:wrap; margin-top:2px; }
.prd-chip { font-size:11px; border:1px solid #ddd; border-radius:4px; padding:2px 8px; color:#333; background:#fff; cursor:pointer; transition:.15s; }
.prd-chip.active { border-color:#288ad6; color:#288ad6; background:#f0f8ff; font-weight:600; }
.prd-chip-extra { font-size:11px; color:#555; padding:2px 0; }

/* Giá */
.prd-online-label { font-size:11px; color:#d70018; font-style:italic; margin-top:2px; }
.prd-price-main { color:#d70018; font-size:17px; font-weight:900; line-height:1.2; }
.prd-price-row { display:flex; align-items:center; gap:6px; margin-top:2px; }
.prd-price-old { font-size:12px; color:#999; text-decoration:line-through; }
.prd-price-disc { font-size:11px; color:#d70018; font-weight:700; }
.prd-gift { font-size:11.5px; color:#555; }
.prd-gift span { color:#d70018; font-weight:600; }

/* Rating + So sánh */
.prd-bottom { display:flex; align-items:center; justify-content:space-between; margin-top:auto; padding-top:8px; border-top:1px solid #f5f5f5; }
.prd-rating { font-size:11.5px; color:#888; display:flex; align-items:center; gap:3px; }
.prd-rating i { color:#f5a623; font-size:11px; }
.prd-compare { font-size:11.5px; color:#288ad6; display:flex; align-items:center; gap:3px; cursor:pointer; transition:.15s; }
.prd-compare:hover { color:#0055b3; }

/* Banner đôi slider */
.cat-slider-wrap { position:relative; margin-bottom:15px; border-radius:12px; overflow:hidden; }
.cat-slider-track { display:flex; transition:transform 0.5s ease-in-out; }
.cat-slide-pair { display:flex; gap:10px; flex:0 0 100%; padding:0; }
.cat-slide-pair img { flex:1; width:calc(50% - 5px); height:170px; object-fit:cover; border-radius:10px; display:block; }
.cat-slider-arrow { position:absolute; top:50%; transform:translateY(-50%); width:36px; height:36px; background:rgba(255,255,255,0.85); border:none; border-radius:50%; box-shadow:0 2px 8px rgba(0,0,0,0.15); cursor:pointer; display:flex; align-items:center; justify-content:center; color:#333; font-size:15px; z-index:5; transition:.2s; }
.cat-slider-arrow:hover { background:#fff; box-shadow:0 3px 12px rgba(0,0,0,0.2); }
.cat-slider-arrow.left { left:10px; }
.cat-slider-arrow.right { right:10px; }
.cat-slider-dots { text-align:center; padding:8px 0 0; }
.cat-slider-dots span { display:inline-block; width:7px; height:7px; background:#ccc; border-radius:50%; margin:0 3px; cursor:pointer; transition:.2s; }
.cat-slider-dots span.active { background:#d70018; width:18px; border-radius:4px; }

/* Empty */
.cat-empty { text-align:center; padding:60px 20px; color:#999; grid-column:span 5; }
.cat-empty i { font-size:48px; margin-bottom:15px; color:#ddd; display:block; }
</style>

<div class="cat-page">
    <div class="cat-wrap">

        <!-- Breadcrumb -->
        <div class="cat-bc">
            <a href="index.php">Trang chủ</a>
            <i class="fa-solid fa-chevron-right" style="font-size:9px;"></i>
            <span style="color:#333; font-weight:500;"><?= $count ?> <?= $cat_label ?></span>
        </div>

        <!-- Banner Slider 4 ảnh (hiển thị 2 ảnh một lúc) -->
        <div class="cat-slider-wrap" id="catSlider">
            <div class="cat-slider-track" id="catTrack">
                <!-- Slide 1: ảnh 1 + 2 -->
                <div class="cat-slide-pair">
                    <img src="img/8.png"  alt="banner 1" onerror="this.style.display='none'">
                    <img src="img/15.png" alt="banner 2" onerror="this.style.display='none'">
                </div>
                <!-- Slide 2: ảnh 3 + 4 -->
                <div class="cat-slide-pair">
                    <img src="img/9.png"  alt="banner 3" onerror="this.style.display='none'">
                    <img src="img/7.png" alt="banner 4" onerror="this.style.display='none'">
                </div>
            </div>
            <button class="cat-slider-arrow left" onclick="catSlide(-1)"><i class="fa-solid fa-chevron-left"></i></button>
            <button class="cat-slider-arrow right" onclick="catSlide(1)"><i class="fa-solid fa-chevron-right"></i></button>
        </div>
        <div class="cat-slider-dots" id="catDots">
            <span class="active" onclick="catGoTo(0)"></span>
            <span onclick="catGoTo(1)"></span>
        </div>
        <script>
        (function(){
            var cur = 0, total = 2, timer;
            var track = document.getElementById('catTrack');
            var dots  = document.querySelectorAll('#catDots span');
            function goTo(n) {
                cur = (n + total) % total;
                track.style.transform = 'translateX(-' + (cur * 100) + '%)';
                dots.forEach(function(d,i){ d.classList.toggle('active', i===cur); });
            }
            window.catSlide = function(dir){ goTo(cur + dir); resetTimer(); };
            window.catGoTo  = function(n)  { goTo(n); resetTimer(); };
            function resetTimer() { clearInterval(timer); timer = setInterval(function(){ goTo(cur+1); }, 5000); }
            resetTimer();
        })();
        </script>

        <!-- Bộ lọc hãng + grid trong white box -->
        <div class="cat-main-box">
        <!-- Bộ lọc hãng -->
        <div class="brand-bar">
            <div class="brand-bar-filter"><i class="fa-solid fa-filter"></i> Lọc</div>
            <a href="<?= htmlspecialchars($cat_slug) ?>?sort=<?= $sort ?>" class="<?= empty($brand)?'active':'' ?>">Tất cả</a>
            <?php foreach($brands as $b): ?>
            <a href="<?= htmlspecialchars($cat_slug) ?>?brand=<?= urlencode($b) ?>&sort=<?= $sort ?>" class="<?= ($brand===$b)?'active':'' ?>">
                <?= htmlspecialchars($b) ?>
            </a>
            <?php endforeach; ?>
        </div>

        <!-- Sắp xếp -->
        <div class="sort-row">
            <span class="sort-label">Sắp xếp theo:</span>
            <?php
            $sorts = ['hot'=>'Nổi bật','new'=>'Bán chạy','sale'=>'Giảm giá','price_asc'=>'Mới','price_desc'=>'Giá ↕'];
            foreach($sorts as $sk=>$sv):
                $a = ($sort===$sk)?'active':'';
            ?>
            <a href="<?= htmlspecialchars($cat_slug) ?>?brand=<?= urlencode($brand) ?>&sort=<?= $sk ?>" class="<?= $a ?>"><?= $sv ?></a>
            <?php endforeach; ?>
            <span class="sort-count"><b><?= $count ?></b> <?= $cat_label ?></span>
        </div>

        <!-- Grid sản phẩm -->
        <div class="prd-grid">
        <?php if ($count == 0): ?>
            <div class="cat-empty">
                <i class="fa-solid fa-box-open"></i>
                <p style="font-size:16px;">Chưa có sản phẩm nào trong danh mục <b><?= $cat_label ?></b></p>
                <p style="font-size:13px;">Thêm sản phẩm mới từ <a href="admin/products.php" style="color:#288ad6;">trang Admin</a>.</p>
            </div>
        <?php else: ?>
        <?php
        $row_i = 0;
        while ($p = $result->fetch_assoc()):
            $disc = ($p['old_price'] > $p['price']) ? round((($p['old_price']-$p['price'])/$p['old_price'])*100) : 0;
            $is_hot = $p['is_flash_sale'];
            $row_i++;
            // Giả lập sold count ngẫu nhiên nhưng ổn định theo id
            srand($p['id'] * 7);
            $sold = rand(93, 363000);
            $sold_fmt = $sold >= 1000 ? round($sold/1000,1).'k' : $sold;
        ?>
        <a href="<?= htmlspecialchars($cat_slug) ?>/<?= htmlspecialchars($p['slug']) ?>" class="prd-card">

            <!-- Labels -->
            <div class="prd-card-labels">
                <?php if($row_i % 3 != 0): ?>
                <span class="label-maumoi">Mẫu mới</span>
                <?php endif; ?>
                <span class="label-tracham">Trả chậm 0%</span>
                <?php if($row_i % 4 == 0): ?>
                <span class="label-tracham-free"> trả trước 0đ</span>
                <?php endif; ?>
            </div>

            <!-- Ảnh -->
            <div class="prd-card-img">
                <img class="main-img" src="<?= htmlspecialchars($p['image_url']) ?>" alt="<?= htmlspecialchars($p['name']) ?>" onerror="this.src='img/dt1.jpg'">
                <div class="ai-tag">AI</div>
                <?php if($is_hot): ?>
                <div class="badge-hotsale"><i class="fa-solid fa-fire"></i> HOTSALE ĐẾN 04/05</div>
                <?php elseif($row_i % 5 == 0): ?>
                <div class="badge-moban">MỞ BÁN ĐẾN 30/4</div>
                <?php endif; ?>
            </div>

            <!-- Nội dung -->
            <div class="prd-card-body">
                <div class="prd-card-name"><?= htmlspecialchars($p['name']) ?></div>

                <!-- Specs -->
                <div class="prd-specs">
                    <?php if($row_i % 2 == 0): ?>
                    <span>Quad HD+</span><span class="dot">•</span><span>6.9"</span>
                    <?php else: ?>
                    <span>Full HD+</span><span class="dot">•</span><span>6.7"</span>
                    <?php endif; ?>
                </div>

                <!-- Chips RAM/ROM -->
                <div class="prd-chips">
                    <span class="prd-chip active">8GB - 128GB</span>
                    <span class="prd-chip">12GB - 256GB</span>
                </div>
                <div class="prd-chip-extra" style="font-size:11px;color:#aaa;">8GB - 256GB</div>

                <!-- Giá -->
                <?php if($row_i % 4 == 0 || $disc > 10): ?>
                <div class="prd-online-label">Online giá rẻ quá</div>
                <?php endif; ?>
                <div class="prd-price-main"><?= number_format($p['price'],0,',','.') ?>đ</div>
                <?php if($disc > 0): ?>
                <div class="prd-price-row">
                    <span class="prd-price-old"><?= number_format($p['old_price'],0,',','.') ?>đ</span>
                    <span class="prd-price-disc">-<?= $disc ?>%</span>
                </div>
                <?php endif; ?>
                <div class="prd-gift">Quà <span>50.000đ</span></div>

                <!-- Rating + So sánh -->
                <div class="prd-bottom">
                    <div class="prd-rating">
                        <i class="fa-solid fa-star"></i> 5
                        <span style="margin:0 2px;">•</span>
                        Đã bán <?= $sold_fmt ?>
                    </div>
                    <div class="prd-compare">
                        <i class="fa-solid fa-plus" style="font-size:10px;"></i> So sánh
                    </div>
                </div>
            </div>
        </a>
        <?php endwhile; ?>
        <?php endif; ?>
        </div>

        <!-- Xem thêm -->
        <?php if($count > 10): ?>
        <div style="text-align:center; margin-top:30px;">
            <button style="background:#fff; border:1.5px solid #288ad6; color:#288ad6; padding:11px 40px; border-radius:25px; font-size:14px; font-weight:600; cursor:pointer; transition:.2s;" onmouseover="this.style.background='#f0f8ff'" onmouseout="this.style.background='#fff'">
                Xem thêm <?= $count - 10 ?> <?= $cat_label ?>
                <i class="fa-solid fa-chevron-down" style="font-size:12px; margin-left:5px;"></i>
            </button>
        </div>
        <?php endif; ?>

        </div><!-- /.cat-main-box -->
    </div><!-- /.cat-wrap -->
</div><!-- /.cat-page -->

<?php include 'includes/footer.php'; ?>
