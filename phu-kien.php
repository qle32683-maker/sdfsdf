<?php require_once 'includes/config.php'; ?>
<?php
// Lấy sản phẩm Flash Sale phụ kiện
$fs   = $conn->query("SELECT * FROM products WHERE category='Phụ Kiện' AND is_flash_sale=1 ORDER BY id DESC LIMIT 8");
// Lấy tất cả phụ kiện
$all  = $conn->query("SELECT * FROM products WHERE category='Phụ Kiện' ORDER BY id DESC LIMIT 20");
?>
<?php include 'includes/header.php'; ?>
<style>
/* ========== TỔNG QUAN ========== */
.pk2 { background:#f3f3f3; padding-bottom:40px; }
.pk2-wrap { max-width:1200px; margin:0 auto; padding:0 12px; }

/* Breadcrumb */
.pk2-bc { padding:10px 0; font-size:13px; color:#288ad6; display:flex; gap:5px; align-items:center; }
.pk2-bc a { color:#288ad6; text-decoration:none; }
.pk2-bc a:hover { text-decoration:underline; }
.pk2-bc .s { color:#bbb; }

/* ========== SLIDER BANNER ========== */
.pk2-slide { position:relative; border-radius:10px; overflow:hidden; margin-bottom:12px; }
.pk2-slide-track { display:flex; transition:transform .5s ease; }
.pk2-slide-item { min-width:100%; }
.pk2-slide-item img { width:100%; height:220px; object-fit:cover; display:block; }
.pk2-slide-btn { position:absolute; top:50%; transform:translateY(-50%); background:rgba(0,0,0,.35); color:#fff; border:none; width:36px; height:60px; border-radius:4px; font-size:18px; cursor:pointer; z-index:5; }
.pk2-slide-btn.l { left:8px; }
.pk2-slide-btn.r { right:8px; }
.pk2-dots { position:absolute; bottom:10px; left:50%; transform:translateX(-50%); display:flex; gap:5px; }
.pk2-dots span { width:8px; height:8px; border-radius:50%; background:rgba(255,255,255,.5); cursor:pointer; }
.pk2-dots span.on { background:#fff; }

/* ========== QUICK CATEGORY ROW (Đỏ) ========== */
.qcat-row { display:grid; grid-template-columns:repeat(5,1fr); gap:10px; margin-bottom:12px; }
.qcat-card { 
    background:#fff; border-radius:10px; text-decoration:none; color:#333; 
    display:flex; align-items:center; padding:10px; gap:10px; border:1px solid #eee;
    transition:all .2s;
}
.qcat-card:hover { box-shadow:0 4px 12px rgba(0,0,0,.08); transform:translateY(-2px); }
.qcat-ico-box { 
    width:50px; height:50px; background:#d70018; border-radius:8px; 
    display:flex; align-items:center; justify-content:center; flex-shrink:0;
}
.qcat-ico-box img { width:80%; height:80%; object-fit:contain; }
.qcat-info { display:flex; flex-direction:column; gap:2px; }
.qcat-name { font-size:13px; font-weight:700; color:#111; }
.qcat-price { font-size:12px; color:#555; }

/* ========== SUB-CATEGORY BOXES (Hàng 2) ========== */
.subcat-grid { display:grid; grid-template-columns:repeat(5,1fr); gap:10px; margin-bottom:12px; }
.subcat-box { 
    background:#fff; border-radius:10px; text-decoration:none; color:#333; 
    display:flex; align-items:center; padding:12px; gap:10px; border:1px solid #eee;
    transition:all .2s; position:relative;
}
.subcat-box:hover { box-shadow:0 4px 12px rgba(0,0,0,.08); }
.subcat-img { width:60px; height:60px; object-fit:contain; flex-shrink:0; }
.subcat-txt { font-size:13px; font-weight:600; line-height:1.3; flex:1; }
.subcat-box i.fa-chevron-down { font-size:10px; color:#999; margin-left:5px; }

/* ========== VOUCHER SECTION ========== */
.voucher-row { display:grid; grid-template-columns:1fr 1fr; gap:12px; margin-top:10px; }
.v-card { display:flex; border-radius:10px; overflow:hidden; border:1px solid #eee; background:#fff; height:110px; }
.v-left { 
    width:65px; background:#ffca00; display:flex; align-items:center; justify-content:center; 
    position:relative;
}
.v-left i { font-size:24px; color:#111; }
/* Răng cưa voucher */
.v-left::after {
    content:''; position:absolute; right:-5px; top:0; bottom:0; width:10px;
    background-image: radial-gradient(circle at 10px 10px, transparent 10px, #ffca00 11px);
    background-size: 20px 20px; background-position: right top;
}
.v-right { flex:1; padding:12px 15px; display:flex; flex-direction:column; justify-content:space-between; position:relative; }
.v-title { font-size:14px; font-weight:700; color:#111; text-transform:uppercase; }
.v-sub { font-size:12px; color:#888; margin-top:4px; line-height:1.4; }
.v-btn { 
    align-self: flex-end; background:#288ad6; color:#fff; border:none; 
    padding:5px 25px; border-radius:5px; font-size:13px; font-weight:600; cursor:pointer; 
}

/* ========== PHỤ KIỆN NỔI BẬT (Tròn) ========== */
.feat-grid { display:flex; justify-content:space-between; gap:10px; padding:10px 0; }
.feat-item { 
    display:flex; flex-direction:column; align-items:center; gap:8px; 
    text-decoration:none; color:#333; width:90px;
}
.feat-cir { 
    width:70px; height:70px; border-radius:50%; border:1px solid #e0e0e0; 
    display:flex; align-items:center; justify-content:center; background:#fff;
    transition:all .2s;
}
.feat-item:hover .feat-cir { border-color:#d70018; box-shadow:0 4px 12px rgba(215,0,24,0.15); }
.feat-cir img { width:70%; height:70%; object-fit:contain; }
.feat-name { font-size:12px; font-weight:500; text-align:center; line-height:1.3; }

/* ========== SECTION TIÊU ĐỀ ========== */
.sec-wrap { background:#fff; border-radius:10px; padding:16px 18px; margin-bottom:12px; }
.sec-title { font-size:17px; font-weight:700; color:#111; margin-bottom:10px; }

/* Thương hiệu */
.brand-logos { display:flex; gap:10px; flex-wrap:wrap; align-items:center; margin-top:4px; }
.brand-logos a { padding:5px 14px; border:1px solid #ddd; border-radius:6px; font-size:13px; color:#333; text-decoration:none; font-weight:700; background:#fff; transition:all .18s; }
.brand-logos a:hover { border-color:#d70018; color:#d70018; }
.brand-see-all { color:#288ad6; font-size:13px; text-decoration:none; margin-left:auto; white-space:nowrap; }
.brand-see-all:hover { text-decoration:underline; }

/* ========== FLASH SALE BLOCK (Refined) ========== */
/* ========== FLASH SALE BLOCK (Refined) ========== */
.fs-block { 
    background: #ff6600; 
    background: linear-gradient(180deg, #ff8a00 0%, #ff6600 100%);
    border-radius: 12px; 
    margin: 50px 0 25px 0; 
    padding: 0; 
    position: relative;
    box-shadow: 0 10px 30px rgba(255,107,0,0.3);
}
.fs-block-head { 
    margin-top: -48px; /* Kéo banner lên cao để khớp ledge */
    text-align: center;
    position: relative;
    z-index: 10;
}
.fs-block-head img { 
    width: 100%; 
    max-width: 1210px; /* Hơi rộng hơn container một chút để bao phủ viền */
    display: block; 
    margin: 0 auto; 
}

.fs-grid-outer { 
    padding: 0 12px 20px 12px; 
    position: relative; 
    margin-top: -15px; /* Giảm tối đa khoảng cách với ledge banner */
}
.fs-prd-grid { 
    display: grid; 
    grid-template-columns: repeat(10, 220px); 
    gap: 12px; 
    overflow-x: auto; 
    scroll-behavior: smooth;
    scrollbar-width: none;
    padding: 10px 0 15px 0;
}
.fs-prd-grid::-webkit-scrollbar { display: none; }

/* Nút cuộn trắng tròn */
.fs-nav-btn {
    position: absolute;
    top: 55%;
    transform: translateY(-50%);
    width: 45px;
    height: 45px;
    background: #fff;
    border: none;
    border-radius: 50%;
    box-shadow: 0 4px 15px rgba(0,0,0,0.15);
    color: #333;
    font-size: 20px;
    cursor: pointer;
    z-index: 20;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all .2s;
}
.fs-nav-btn:hover { background: #f5f5f5; color: #d70018; transform: translateY(-50%) scale(1.1); }
.fs-nav-btn.l { left: -10px; }
.fs-nav-btn.r { right: -10px; }

.fs-prd-card { 
    background: #fff; 
    border-radius: 12px; 
    overflow: hidden; 
    text-decoration: none; 
    color: #333; 
    display: flex; 
    flex-direction: column; 
    transition: all .25s;
    padding-bottom: 8px;
    border: 1px solid transparent;
}
.fs-prd-card:hover { transform: translateY(-8px); box-shadow: 0 8px 25px rgba(0,0,0,0.2); border-color: #ffd400; }

.fs-prd-img { 
    aspect-ratio: 1/1; 
    display: flex; 
    align-items: center; 
    justify-content: center; 
    padding: 20px; 
    position: relative;
}
.fs-prd-img img { max-width: 100%; max-height: 130px; object-fit: contain; }

.fs-prd-body { padding: 5px 15px 10px; flex: 1; display: flex; flex-direction: column; }
.fs-tag-day { 
    background: #d70018; color: #fff; font-size: 11px; font-weight: 700; 
    padding: 4px 8px; border-radius: 5px; margin-bottom: 8px; width: fit-content;
}

.fs-prd-name { font-size: 14px; font-weight: 500; color: #111; line-height: 1.4; height: 38px; overflow: hidden; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; margin-bottom: 5px; }
.fs-prd-label { color: #d70018; font-size: 13px; font-weight: 600; margin-bottom: 5px; }
.fs-prd-price { color: #d70018; font-size: 18px; font-weight: 800; }
.fs-prd-old-wrap { display: flex; align-items: center; gap: 8px; margin-top: 3px; }
.fs-prd-old   { color: #999; font-size: 13px; text-decoration: line-through; }
.fs-prd-disc  { color: #d70018; font-size: 12px; font-weight: 700; }

.fs-rating { font-size: 12px; color: #666; margin-top: 8px; }
.fs-rating i { color: #fbbf24; font-size: 11px; }

/* Progress bar Fire Left */
.fs-status-container {
    margin-top: 15px;
    display: flex;
    align-items: center;
    gap: 8px;
}
.fs-fire-icon { font-size: 22px; filter: drop-shadow(0 2px 4px rgba(255,107,0,0.3)); flex-shrink: 0; }
.fs-status-bar { 
    background: #eee; 
    height: 16px; 
    border-radius: 10px; 
    flex: 1;
    position: relative; 
    overflow: hidden; 
    display: flex; 
    align-items: center;
    justify-content: center;
}
.fs-status-fill { 
    position: absolute; left: 0; top: 0; bottom: 0; 
    background: #ffd400; 
    background: linear-gradient(90deg, #ffd400, #ff8a00);
    border-radius: 10px; 
}
.fs-status-text { 
    position: relative; z-index: 2; font-size: 11px; color: #333; font-weight: 700; 
}

/* ========== BLOCK DANH MỤC (đỏ trái + sản phẩm phải) ========== */
.cat-block { display:grid; grid-template-columns:240px 1fr; gap:0; background:#fff; border-radius:10px; overflow:hidden; margin-bottom:12px; }
@media(max-width:768px){ .cat-block{grid-template-columns:1fr;} .cat-block-left{min-height:120px;} }
/* Bên trái đỏ */
.cat-block-left {
    background:linear-gradient(160deg,#9e0000,#d70018);
    color:#fff; padding:18px; display:flex; flex-direction:column; position:relative; overflow:hidden; min-height:280px;
}
.cat-block-left::after { content:''; position:absolute; bottom:-30px; right:-30px; width:140px; height:140px; background:rgba(255,255,255,.07); border-radius:50%; }
.cbl-logo { font-size:10px; background:rgba(255,255,255,.15); display:inline-block; padding:3px 8px; border-radius:4px; margin-bottom:8px; font-weight:700; letter-spacing:1px; }
.cbl-tag  { font-size:11px; color:rgba(255,255,255,.8); margin-bottom:6px; }
.cbl-title { font-size:18px; font-weight:900; line-height:1.2; margin-bottom:10px; }
.cbl-img  { width:100%; border-radius:8px; object-fit:contain; max-height:110px; margin:auto 0; flex:1; }
.cbl-price { margin-top:10px; }
.cbl-price-old { font-size:12px; text-decoration:line-through; color:rgba(255,255,255,.6); }
.cbl-price-main { font-size:22px; font-weight:900; color:#ffd400; }
/* Bên phải */
.cat-block-right { padding:14px; display:flex; flex-direction:column; }
.cbr-tabs { display:flex; gap:6px; flex-wrap:wrap; margin-bottom:12px; }
.cbr-tab { padding:5px 13px; border:1px solid #ddd; border-radius:20px; font-size:12.5px; color:#444; cursor:pointer; background:#fafafa; transition:all .15s; text-decoration:none; }
.cbr-tab:hover, .cbr-tab.on { background:#111; color:#fff; border-color:#111; font-weight:600; }
.cbr-see-all { margin-left:auto; color:#288ad6; font-size:12px; text-decoration:none; white-space:nowrap; display:flex; align-items:center; gap:3px; }
.cbr-see-all:hover { text-decoration:underline; }
.cbr-grid { display:grid; grid-template-columns:repeat(4,1fr); gap:8px; flex:1; }
@media(max-width:600px){ .cbr-grid{grid-template-columns:repeat(2,1fr);} }
.cbr-prd { background:#f9f9f9; border-radius:8px; overflow:hidden; text-decoration:none; color:#333; display:flex; flex-direction:column; transition:all .18s; border:1px solid #eee; }
.cbr-prd:hover { box-shadow:0 4px 14px rgba(0,0,0,.1); transform:translateY(-2px); }
.cbr-prd-badge { background:#d70018; color:#fff; font-size:10px; text-align:center; padding:4px; font-weight:700; }
.cbr-prd-img { aspect-ratio:1/1; display:flex; align-items:center; justify-content:center; padding:12px; background:#fff; }
.cbr-prd-img img { max-width:100%; max-height:90px; object-fit:contain; }
.cbr-prd-body { padding:7px 9px 10px; flex:1; }
.cbr-prd-name { font-size:12px; font-weight:500; color:#222; line-height:1.4; }
.cbr-prd-price { color:#d70018; font-size:14px; font-weight:700; margin-top:5px; }
.cbr-prd-old   { color:#aaa; font-size:11px; text-decoration:line-through; }
.cbr-prd-disc  { background:rgba(215,0,24,.1); color:#d70018; font-size:10px; font-weight:700; padding:1px 5px; border-radius:5px; margin-left:3px; }
.cbr-prd-rating { font-size:11px; color:#999; margin-top:4px; }
.cbr-empty { grid-column:span 4; text-align:center; padding:30px; color:#aaa; font-size:13px; }
.cbr-empty a { color:#288ad6; }
</style>

<div class="pk2">
<div class="pk2-wrap">

    <!-- Breadcrumb -->
    <nav class="pk2-bc">
        <a href="index.php">Trang chủ</a>
        <span class="s">›</span>
        <b style="color:#333;">Phụ kiện</b>
    </nav>

    <!-- ===== SLIDER BANNER ===== -->
    <div class="pk2-slide" id="pkSlide">
        <div class="pk2-slide-track" id="pkTrack">
            <!-- Slide 1: có thể thay img/pk-banner1.jpg bằng ảnh của bạn -->
            <div class="pk2-slide-item">
                <img src="img/8.png" alt="Banner Phụ Kiện 1" onerror="this.src='https://via.placeholder.com/1200x220/d70018/fff?text=Banner+Phụ+Kiện+1'">
            </div>
            <!-- Slide 2 -->
            <div class="pk2-slide-item">
                <img src="img/9.png" alt="Banner Phụ Kiện 2" onerror="this.src='https://via.placeholder.com/1200x220/ff6b00/fff?text=Banner+Phụ+Kiện+2'">
            </div>
            <!-- Slide 3 -->
            <div class="pk2-slide-item">
                <img src="img/22.png" alt="Banner Phụ Kiện 3" onerror="this.src='https://via.placeholder.com/1200x220/111/ffd400?text=FLASH+SALE+PHỤ+KIỆN'">
            </div>
        </div>
        <button class="pk2-slide-btn l" onclick="pkSlideGo(-1)">&#8249;</button>
        <button class="pk2-slide-btn r" onclick="pkSlideGo(1)">&#8250;</button>
        <div class="pk2-dots" id="pkDots">
            <span class="on" onclick="pkSlideTo(0)"></span>
            <span onclick="pkSlideTo(1)"></span>
            <span onclick="pkSlideTo(2)"></span>
        </div>
    </div>

    <!-- ===== QUICK CATEGORY ROW (Hàng 1: Đỏ) ===== -->
    <div class="qcat-row">
        <?php
        $qcats = [
            ['Quạt mini',       'img/27.png', 'từ 70.000đ'],
            ['Camera giám sát', 'img/28.png', 'Chỉ từ 450.000đ'],
            ['Chuột Silent',    'img/29.png', 'Chỉ từ 90.000đ'],
            ['SDP AVA+',        'img/30.png', 'chỉ từ 160.000đ'],
            ['Loa tai nghe',    'img/31.png', 'chỉ từ 90.000đ'],
        ];
        foreach ($qcats as [$qn, $qi, $qp]): ?>
        <a href="phu-kien.php?sub=<?= urlencode($qn) ?>" class="qcat-card">
            <div class="qcat-ico-box">
                <img src="<?= $qi ?>" alt="<?= $qn ?>" onerror="this.src='img/dt1.jpg'">
            </div>
            <div class="qcat-info">
                <div class="qcat-name"><?= $qn ?></div>
                <div class="qcat-price"><?= $qp ?></div>
            </div>
        </a>
        <?php endforeach; ?>
    </div>

    <!-- ===== SUB-CATEGORY BOXES (Hàng 2: Trắng) ===== -->
    <div class="subcat-grid">
        <?php
        $scats = [
            ['Phụ kiện điện thoại, tablet', 'img/32.png'],
            ['Phụ kiện Laptop, PC',        'img/33.png'],
            ['Camera / Thiết bị livestream', 'img/34.png'],
            ['Loa - Tai nghe',             'img/35.png'],
            ['Phụ kiện đã sử dụng giá rẻ', 'img/36.png'],
        ];
        foreach ($scats as [$sn, $si]): ?>
        <a href="phu-kien.php?sub=<?= urlencode($sn) ?>" class="subcat-box">
            <img src="<?= $si ?>" class="subcat-img" alt="<?= $sn ?>" onerror="this.src='img/dt1.jpg'">
            <div class="subcat-txt"><?= $sn ?></div>
            <i class="fa-solid fa-chevron-down"></i>
        </a>
        <?php endforeach; ?>
    </div>

    <!-- ===== MÃ TẶNG BẠN (Voucher) ===== -->
    <div class="sec-wrap">
        <div class="sec-title">Mã tặng bạn</div>
        <div class="voucher-row">
            <div class="v-card">
                <div class="v-left"><i class="fa-solid fa-ticket"></i></div>
                <div class="v-right">
                    <div>
                        <div class="v-title">NHẬN MÃ ĐẾN 1.2 TRIỆU</div>
                        <div class="v-sub">Ngày hội Voucher</div>
                    </div>
                    <button class="v-btn">Lưu</button>
                </div>
            </div>
            <div class="v-card">
                <div class="v-left"><i class="fa-solid fa-ticket"></i></div>
                <div class="v-right">
                    <div>
                        <div class="v-title">GIẢM 10% TỐI ĐA 500K</div>
                        <div class="v-sub">Áp dụng sản phẩm trạng thái Mới (trừ sim số, thẻ cào,...) tại website TGDĐ/ĐMX</div>
                    </div>
                    <button class="v-btn">Lưu</button>
                </div>
            </div>
        </div>
    </div>

    <!-- ===== PHỤ KIỆN NỔI BẬT (Tròn) ===== -->
    <div class="sec-wrap">
        <div class="sec-title">Phụ kiện nổi bật</div>
        <div class="feat-grid">
            <?php
            $feats = [
                ['Sạc dự phòng',     'img/37.png'],
                ['Sạc, cáp',         'img/38.png'],
                ['Tai nghe',         'img/39.png'],
                ['Loa',              'img/40.png'],
                ['Camera',           'img/41.jpg'],
                ['Phụ kiện công nghệ','img/42.jpg'],
                ['Thiết bị mạng',    'img/43.png'],
                ['Phụ kiện gaming',  'img/44.png'],
                ['Ốp lưng, miếng dán','img/45.png'],
                ['Chuột, Bàn phím',  'img/46.png'],
            ];
            foreach ($feats as [$fn, $fi]): ?>
            <a href="phu-kien.php?sub=<?= urlencode($fn) ?>" class="feat-item">
                <div class="feat-cir">
                    <img src="<?= $fi ?>" alt="<?= $fn ?>" onerror="this.src='img/dt1.jpg'">
                </div>
                <div class="feat-name"><?= $fn ?></div>
            </a>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- ===== THƯƠNG HIỆU ===== -->
    <div class="sec-wrap">
        <div style="display:flex; align-items:center;">
            <div class="sec-title" style="margin-bottom:0;">Thương hiệu phụ kiện</div>
            <a href="phu-kien.php" class="brand-see-all">Xem tất cả ›</a>
        </div>
        <div class="brand-logos" style="margin-top:14px;">
            <?php foreach (['Apple','Samsung','Xiaomi','Baseus','Ugreen','JBL','Marshall','Logitech','Anker','Imou','SanDisk','HAVIT','RAPOO'] as $b): ?>
            <a href="phu-kien.php?brand=<?= urlencode($b) ?>"><?= $b ?></a>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- ===== FLASH SALE (Mới: Nhô cao + Carousel) ===== -->
    <div class="fs-block">
        <div class="fs-block-head">
            <img src="img/47.png" alt="Flash Sale Banner" onerror="this.src='https://via.placeholder.com/1000x120/ff6b00/fff?text=FLASH+SALE'">
        </div>
        
        <div class="fs-grid-outer">
            <!-- Arrows -->
            <button class="fs-nav-btn l" onclick="fsScroll(-1)">&#8249;</button>
            <button class="fs-nav-btn r" onclick="fsScroll(1)">&#8250;</button>

            <div class="fs-prd-grid" id="fsGrid">
                <?php 
                // Lấy 10 sản phẩm để carousel
                $fs2 = $conn->query("SELECT * FROM products WHERE category='Phụ Kiện' AND is_flash_sale=1 ORDER BY id DESC LIMIT 10");
                if ($fs2 && $fs2->num_rows > 0):
                    while ($p = $fs2->fetch_assoc()):
                        $disc = $p['old_price'] > $p['price'] ? round((($p['old_price']-$p['price'])/$p['old_price'])*100) : 0;
                        $sold = rand(20, 90);
                        $total = 100;
                        $percent = ($sold / $total) * 100;
                ?>
                <a href="detail.php?id=<?= $p['id'] ?>" class="fs-prd-card">
                    <div class="fs-prd-img">
                        <img src="<?= htmlspecialchars($p['image_url']) ?>" alt="<?= htmlspecialchars($p['name']) ?>" onerror="this.src='img/dt1.jpg'">
                    </div>
                    <div class="fs-prd-body">
                        <div class="fs-tag-day">⚡ THỨ 4 SALE SẬP SÀN</div>
                        <div class="fs-prd-name"><?= htmlspecialchars($p['name']) ?></div>
                        <div class="fs-prd-label">Online giá rẻ quá</div>
                        <div class="fs-prd-price"><?= number_format($p['price'],0,',','.') ?>đ</div>
                        
                        <div class="fs-prd-old-wrap">
                            <span class="fs-prd-old"><?= number_format($p['old_price'],0,',','.') ?>đ</span>
                            <span class="fs-prd-disc">-<?= $disc ?>%</span>
                        </div>

                        <div class="fs-rating">
                            <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
                            <span>4.9 · Đã bán <?= rand(10, 50) ?>k</span>
                        </div>

                        <!-- Status bar kiểu mới: Lửa bên trái -->
                        <div class="fs-status-container">
                            <span class="fs-fire-icon">🔥</span>
                            <div class="fs-status-bar">
                                <div class="fs-status-fill" style="width:<?= $percent ?>%;"></div>
                                <div class="fs-status-text">
                                    Còn <?= $total - $sold ?>/<?= $total ?> suất
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
                <?php endwhile;
                else: ?>
                <div class="fs-empty-msg" style="grid-column:span 5;">Chưa có sản phẩm Flash Sale. <a href="admin/products.php" style="color:#ffd400;">Thêm tại Admin</a></div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- ===== BLOCK: TAI NGHE ===== -->
    <div class="cat-block">
        <div class="cat-block-left">
            <div class="cbl-logo">thegioididong</div>
            <div class="cbl-tag">PHỤ KIỆN BÁO LA - BÁO RẺ</div>
            <div class="cbl-title">PHỤ KIỆN ÂM THANH</div>
            <!-- ĐẶT ẢNH TAI NGHE VÀO ĐÂY: img/pk-tai-nghe.png -->
            <img src="img/anh5.png" class="cbl-img" alt="Tai nghe" onerror="this.src='img/dt1.jpg'">
            <div class="cbl-price">
                <div class="cbl-price-old">Giảm đến 50%</div>
                <div class="cbl-price-main">Mua ngay</div>
            </div>
        </div>
        <div class="cat-block-right">
            <div style="display:flex; align-items:center; gap:6px; flex-wrap:wrap; margin-bottom:12px;">
                <div class="cbr-tabs" style="margin-bottom:0;">
                    <a href="phu-kien.php?sub=" class="cbr-tab on">Nổi bật</a>
                    <a href="phu-kien.php?sub=Tai+nghe+Bluetooth" class="cbr-tab">Bluetooth</a>
                    <a href="phu-kien.php?sub=Tai+nghe+dây" class="cbr-tab">Có dây</a>
                    <a href="phu-kien.php?sub=Tai+nghe+chụp+tai" class="cbr-tab">Chụp tai</a>
                    <a href="phu-kien.php?sub=Tai+nghe+gaming" class="cbr-tab">Gaming</a>
                </div>
                <a href="phu-kien.php?sub=Tai+nghe+Bluetooth" class="cbr-see-all">Xem tất cả ›</a>
            </div>
            <?php
            $q1 = $conn->query("SELECT * FROM products WHERE category='Phụ Kiện' ORDER BY id DESC LIMIT 4");
            ?>
            <div class="cbr-grid">
                <?php if($q1 && $q1->num_rows > 0):
                    while($p=$q1->fetch_assoc()):
                    $disc=($p['old_price']>$p['price'])?round((($p['old_price']-$p['price'])/$p['old_price'])*100):0;
                ?>
                <a href="detail.php?id=<?= $p['id'] ?>" class="cbr-prd">
                    <div class="cbr-prd-badge">⚡ THỨ 4 SALE SẬP SÀN</div>
                    <div class="cbr-prd-img"><img src="<?= htmlspecialchars($p['image_url']) ?>" alt="<?= htmlspecialchars($p['name']) ?>" onerror="this.src='img/dt1.jpg'"></div>
                    <div class="cbr-prd-body">
                        <div class="cbr-prd-name"><?= htmlspecialchars($p['name']) ?></div>
                        <div><span class="cbr-prd-price"><?= number_format($p['price'],0,',','.') ?>đ</span><?php if($disc>0):?><span class="cbr-prd-disc">-<?= $disc ?>%</span><?php endif;?></div>
                        <?php if($p['old_price']>$p['price']):?><div class="cbr-prd-old"><?= number_format($p['old_price'],0,',','.') ?>đ</div><?php endif;?>
                        <div class="cbr-prd-rating">⭐ 4.9 · Đã bán 1.2k</div>
                    </div>
                </a>
                <?php endwhile; else: ?>
                <div class="cbr-empty">Chưa có sản phẩm. <a href="admin/products.php">Thêm tại Admin</a></div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- ===== BLOCK: SẠC DỰ PHÒNG ===== -->
    <div class="cat-block">
        <div class="cat-block-left" style="background:linear-gradient(160deg,#7b0000,#c0392b);">
            <div class="cbl-logo">thegioididong</div>
            <div class="cbl-tag">PHỤ KIỆN BÁO LA - BÁO RẺ</div>
            <div class="cbl-title">SẠC DỰ PHÒNG CHUẨN CCC BAY ĐẦU CÙNG AN TÂM</div>
            <!-- ĐẶT ẢNH SẠC DỰ PHÒNG VÀO ĐÂY: img/pk-sac.png -->
            <img src="img/anh4.png" class="cbl-img" alt="Sạc dự phòng" onerror="this.src='img/dt1.jpg'">
            <div class="cbl-price">
                <div class="cbl-price-old">Giá chỉ từ</div>
                <div class="cbl-price-main">650.000đ</div>
            </div>
        </div>
        <div class="cat-block-right">
            <div style="display:flex; align-items:center; gap:6px; flex-wrap:wrap; margin-bottom:12px;">
                <div class="cbr-tabs" style="margin-bottom:0;">
                    <a href="phu-kien.php?sub=Sạc+dự+phòng" class="cbr-tab on">Nổi bật</a>
                    <a href="phu-kien.php?sub=Sạc+dự+phòng" class="cbr-tab">10000mAh</a>
                    <a href="phu-kien.php?sub=Sạc+dự+phòng" class="cbr-tab">20000mAh</a>
                    <a href="phu-kien.php?sub=Sạc+dự+phòng" class="cbr-tab">Dưới 300đ</a>
                </div>
                <a href="phu-kien.php?sub=Sạc+dự+phòng" class="cbr-see-all">Xem tất cả ›</a>
            </div>
            <?php
            $q2 = $conn->query("SELECT * FROM products WHERE category='Phụ Kiện' ORDER BY price ASC LIMIT 4");
            ?>
            <div class="cbr-grid">
                <?php if($q2 && $q2->num_rows > 0):
                    while($p=$q2->fetch_assoc()):
                    $disc=($p['old_price']>$p['price'])?round((($p['old_price']-$p['price'])/$p['old_price'])*100):0;
                ?>
                <a href="detail.php?id=<?= $p['id'] ?>" class="cbr-prd">
                    <div class="cbr-prd-badge">⚡ THỨ 4 SALE SẬP SÀN</div>
                    <div class="cbr-prd-img"><img src="<?= htmlspecialchars($p['image_url']) ?>" alt="<?= htmlspecialchars($p['name']) ?>" onerror="this.src='img/dt1.jpg'"></div>
                    <div class="cbr-prd-body">
                        <div class="cbr-prd-name"><?= htmlspecialchars($p['name']) ?></div>
                        <div><span class="cbr-prd-price"><?= number_format($p['price'],0,',','.') ?>đ</span><?php if($disc>0):?><span class="cbr-prd-disc">-<?= $disc ?>%</span><?php endif;?></div>
                        <?php if($p['old_price']>$p['price']):?><div class="cbr-prd-old"><?= number_format($p['old_price'],0,',','.') ?>đ</div><?php endif;?>
                        <div class="cbr-prd-rating">⭐ 4.8 · Đã bán 820</div>
                    </div>
                </a>
                <?php endwhile; else: ?>
                <div class="cbr-empty">Chưa có sản phẩm. <a href="admin/products.php">Thêm tại Admin</a></div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- ===== BLOCK: PHỤ KIỆN GAMING ===== -->
    <div class="cat-block">
        <div class="cat-block-left" style="background:linear-gradient(160deg,#0d3b6e,#1a6bb5);">
            <div class="cbl-logo">thegioididong</div>
            <div class="cbl-tag">THẾ GIỚI PHỤ KIỆN GAMING</div>
            <div class="cbl-title">GAMING ĐỈNH CAO - GIÁ HỢP LÝ</div>
            <!-- ĐẶT ẢNH GAMING VÀO ĐÂY: img/pk-gaming.png -->
            <img src="img/anh3.png" class="cbl-img" alt="Gaming" onerror="this.src='img/dt1.jpg'">
            <div class="cbl-price">
                <div class="cbl-price-old">Giảm đến</div>
                <div class="cbl-price-main">50%</div>
            </div>
        </div>
        <div class="cat-block-right">
            <div style="display:flex; align-items:center; gap:6px; flex-wrap:wrap; margin-bottom:12px;">
                <div class="cbr-tabs" style="margin-bottom:0;">
                    <a href="phu-kien.php?sub=Chuột+gaming" class="cbr-tab on">Nổi bật</a>
                    <a href="phu-kien.php?sub=Chuột+gaming" class="cbr-tab">Chuột</a>
                    <a href="phu-kien.php?sub=Bàn+phím+gaming" class="cbr-tab">Bàn phím</a>
                    <a href="phu-kien.php?sub=Tai+nghe+gaming" class="cbr-tab">Tai nghe</a>
                    <a href="phu-kien.php?sub=Tay+cầm" class="cbr-tab">Tay cầm</a>
                </div>
                <a href="phu-kien.php?sub=Chuột+gaming" class="cbr-see-all">Xem tất cả ›</a>
            </div>
            <?php
            $q3 = $conn->query("SELECT * FROM products WHERE category='Phụ Kiện' ORDER BY RAND() LIMIT 4");
            ?>
            <div class="cbr-grid">
                <?php if($q3 && $q3->num_rows > 0):
                    while($p=$q3->fetch_assoc()):
                    $disc=($p['old_price']>$p['price'])?round((($p['old_price']-$p['price'])/$p['old_price'])*100):0;
                ?>
                <a href="detail.php?id=<?= $p['id'] ?>" class="cbr-prd">
                    <div class="cbr-prd-badge" style="background:#1a6bb5;">🎮 PHỤ KIỆN GAMING</div>
                    <div class="cbr-prd-img"><img src="<?= htmlspecialchars($p['image_url']) ?>" alt="<?= htmlspecialchars($p['name']) ?>" onerror="this.src='img/dt1.jpg'"></div>
                    <div class="cbr-prd-body">
                        <div class="cbr-prd-name"><?= htmlspecialchars($p['name']) ?></div>
                        <div><span class="cbr-prd-price"><?= number_format($p['price'],0,',','.') ?>đ</span><?php if($disc>0):?><span class="cbr-prd-disc">-<?= $disc ?>%</span><?php endif;?></div>
                        <?php if($p['old_price']>$p['price']):?><div class="cbr-prd-old"><?= number_format($p['old_price'],0,',','.') ?>đ</div><?php endif;?>
                        <div class="cbr-prd-rating">⭐ 4.9 · Đã bán 3.2k</div>
                    </div>
                </a>
                <?php endwhile; else: ?>
                <div class="cbr-empty">Chưa có sản phẩm. <a href="admin/products.php">Thêm tại Admin</a></div>
                <?php endif; ?>
            </div>
        </div>
    </div>

</div><!-- pk2-wrap -->
</div><!-- pk2 -->

<script>
// ===== Slider =====
let pkIdx = 0, pkTotal = 3;
function pkSlideTo(i){ pkIdx=i; document.getElementById('pkTrack').style.transform=`translateX(-${i*100}%)`; document.querySelectorAll('#pkDots span').forEach((d,j)=>d.className=j===i?'on':''); }
function pkSlideGo(d){ pkSlideTo((pkIdx+d+pkTotal)%pkTotal); }
setInterval(()=>pkSlideGo(1), 5000);

// ===== Flash Sale Countdown =====
(function(){
    let secs = 5*3600+15*60;
    setInterval(()=>{
        secs = (secs<=0)?5*3600+15*60:secs-1;
        const h=String(Math.floor(secs/3600)).padStart(2,'0');
        const m=String(Math.floor((secs%3600)/60)).padStart(2,'0');
        const s=String(secs%60).padStart(2,'0');
        document.getElementById('fs-h').textContent=h;
        document.getElementById('fs-m').textContent=m;
        document.getElementById('fs-s').textContent=s;
    },1000);
})();

// ===== Flash Sale Scroll =====
function fsScroll(dir) {
    const grid = document.getElementById('fsGrid');
    const scrollAmount = 600; // Mỗi lần bấm cuộn khoảng 3 sản phẩm
    grid.scrollBy({ left: dir * scrollAmount, behavior: 'smooth' });
}
</script>

<?php include 'includes/footer.php'; ?>
