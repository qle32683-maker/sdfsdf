<?php 
require_once 'includes/config.php'; 
include 'includes/header.php'; 
?>

<style>
/* CSS cho trang Khuyến Mãi */
.km-top-bg { 
    background-color: #ffd400; 
    background-image: linear-gradient(180deg, #ffb800 0%, #0072bc 100%); 
    padding: 20px 0; 
    text-align: center; 
}
.km-top-bg img { 
    max-width: 100%; 
    border-radius: 8px; 
    margin-bottom: 20px; 
    display: block;
}
.km-container { 
    width: 1200px; 
    margin: 0 auto; 
    position: relative; 
}

/* Sticky Right Menu */
.km-sticky-menu { 
    position: fixed; 
    right: calc(50% - 730px); 
    top: 250px; 
    width: 110px; 
    z-index: 100; 
    display:flex; 
    flex-direction:column; 
    gap:0;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    border-radius: 8px;
    overflow: hidden;
}
.km-menu-item { 
    background: #fff; 
    padding: 12px 10px; 
    font-size: 13px; 
    text-align: center; 
    border-bottom: 1px solid #eee; 
    cursor: pointer; 
    color:#333; 
    transition: 0.2s;
    text-decoration: none;
    display: block;
}
.km-menu-item.active { background: #ffd400; color: #d70018; font-weight:bold; }
.km-menu-item:hover { background: #fffde7; }
.km-menu-item:first-child { background: #f36c21; color:#fff; font-weight:bold; border-bottom: none; }
.km-menu-item:last-child { border-bottom: none; }

/* Sections */
.km-section { 
    background: #e35a0c; 
    border-radius: 20px; 
    padding: 20px 20px 30px; 
    margin-bottom: 70px; 
    margin-top: 50px; 
    position:relative; 
}
.km-section.blue { background: #004d9c; }
.km-section.yellow { background: #ffd400; }

.km-section-header { 
    background: #004d9c; 
    color: #ffd400; 
    border-radius: 30px 30px 0 0; 
    padding: 15px 40px; 
    display: inline-flex; 
    align-items: center; 
    justify-content: center;
    position: absolute; 
    top: -55px; 
    left: 50%; 
    transform: translateX(-50%);
    font-size: 32px; 
    font-weight: 900; 
    white-space: nowrap; 
    border: 5px solid #fff;
    border-bottom: none;
    box-shadow: 0 -5px 15px rgba(0,0,0,0.1);
    width: max-content;
    max-width: 90%;
}
.km-section-header.blue { background: #0082c8; color: #ffd400; }

/* Trắng lót bên trong */
.km-section-inner { 
    background: #fff; 
    border-radius: 12px; 
    padding: 15px; 
    margin-top: 30px; 
}

/* Bộ lọc (Filters) */
.km-filters { 
    display: flex; 
    align-items: center; 
    gap: 10px; 
    padding: 0 10px; 
    margin-bottom: 25px; 
    margin-top: 25px;
}
.km-filters .pill { 
    background: #fff; 
    border: 1px solid #ccc; 
    padding: 5px 20px; 
    border-radius: 20px; 
    font-size: 13px; 
    font-weight: bold; 
    color: #333; 
    cursor: pointer; 
    box-shadow: 0 2px 4px rgba(0,0,0,0.05); 
}
.km-filters .pill.active { border-color: #d70018; color: #d70018; }
.km-filters .pill:hover { border-color: #d70018; color: #d70018; }

.km-sort-bar { 
    display: flex; 
    gap: 20px; 
    font-size: 14px; 
    margin-bottom: 20px; 
    padding: 0 10px; 
    border-bottom: 1px solid #eee;
    padding-bottom: 15px;
}
.km-sort-bar label { cursor: pointer; display:flex; align-items:center; gap:5px; }

/* Grid sản phẩm */
.km-grid { 
    display: grid; 
    grid-template-columns: repeat(5, 1fr); 
    gap: 10px; 
}

/* Thẻ card Hover */
.km-product-card:hover { box-shadow: 0 5px 15px rgba(0,0,0,0.1); transform: translateY(-3px); z-index:2; border-color:#d70018; }

/* Icons Phụ kiện */
.pk-icon-list { display:flex; justify-content:center; gap:25px; margin-top:40px; margin-bottom:15px; }
.pk-icon-item { text-align:center; color:#fff; font-size:13px; font-weight:bold; cursor:pointer; }
.pk-icon-item .circle { width:60px; height:60px; background:#fff; border-radius:50%; margin:0 auto 8px; display:flex; align-items:center; justify-content:center; color:#333; font-size:24px; box-shadow: 0 4px 8px rgba(0,0,0,0.2); }
</style>

<div style="background-color: #f1f1f1;">

    <!-- Banner Toàn Cảnh (Top) -->
    <div class="km-top-bg">
        <div class="km-container">
            <!-- Khu vực bạn gắn banner thật -->
            <img src="img/65.png" style="width: 100%; height: auto; background: rgba(255,255,255,0.2); border:2px dashed #fff; margin-bottom: 10px; min-height:150px; display:flex; align-items:center; justify-content:center;" alt="Placeholder: Có AI Thông minh hơn">
            
            <img src="img/66.png" style="width: 100%; max-width:800px; height: auto; background: rgba(255,255,255,0.2); border:2px dashed #fff; margin: 0 auto 10px; min-height:120px; display:flex; align-items:center; justify-content:center;" alt="Placeholder: Mã Giảm 1 Triệu">
            
            <img src="img/74.png" style="width: 100%; max-width:800px; height: auto; background: rgba(255,255,255,0.2); border:2px dashed #fff; margin: 0 auto; min-height:120px; display:flex; align-items:center; justify-content:center;" alt="Placeholder: Quay Trúng Quà">
        </div>
    </div>

    <div class="km-container" style="padding-bottom: 50px; padding-top: 20px;">
        
        <!-- Menu Cố Định Phải Tự Động -->
        <div class="km-sticky-menu">
            <a href="#sec-dienthoai" class="km-menu-item">Flash Sale</a>
            <a href="#sec-dienthoai" class="km-menu-item">Điện Thoại</a>
            <a href="#sec-apple" class="km-menu-item">Apple</a>
            <a href="#sec-laptop" class="km-menu-item">Laptop</a>
            <a href="#sec-tablet" class="km-menu-item">Máy Tính Bảng</a>
            <a href="#sec-phukien" class="km-menu-item">Phụ Kiện</a>
            <a href="#sec-dongho" class="km-menu-item">Đồng Hồ Thông Minh</a>
        </div>

        <?php
        $sections = [
            ['id'=>'sec-dienthoai', 'title'=>'Điện thoại sale cháy', 'cat'=>'Điện Thoại', 'header_class'=>'', 'bg_class'=>'', 'discount_text'=>'Giảm đến 30%'],
            ['id'=>'sec-apple', 'title'=>'Apple sale xịn', 'cat'=>'Apple', 'header_class'=>'blue', 'bg_class'=>'', 'discount_text'=>'Giảm đến 30%'],
            ['id'=>'sec-laptop', 'title'=>'Laptop sale hot', 'cat'=>'Laptop', 'header_class'=>'', 'bg_class'=>'', 'discount_text'=>'Giảm đến 30%'],
            ['id'=>'sec-tablet', 'title'=>'Máy Tính bảng giá hời', 'cat'=>'Tablet', 'header_class'=>'blue', 'bg_class'=>'', 'discount_text'=>'Giảm đến 30%'],
            ['id'=>'sec-phukien', 'title'=>'Phụ kiện sale hời', 'cat'=>'Phụ Kiện', 'header_class'=>'', 'bg_class'=>'', 'discount_text'=>'Giảm đến 50%'],
        ];

        foreach ($sections as $sec):
            $cat = $sec['cat'];
            // Lấy 10 sản phẩm
            $sql = "SELECT * FROM products WHERE category = '$cat' ORDER BY id DESC LIMIT 10";
            $res = $conn->query($sql);
        ?>
        <div class="km-section <?= $sec['bg_class'] ?>" id="<?= $sec['id'] ?>">
            
            <div class="km-section-header <?= $sec['header_class'] ?>">
                <?= $sec['title'] ?> 
                <span style="background:#fff; color:#004d9c; border-radius:30px; padding:2px 15px; margin-left:20px; font-size:26px;">
                    <?= $sec['discount_text'] ?>
                </span>
            </div>
            
            <?php if ($cat == 'Điện Thoại'): ?>
            <div class="km-filters">
                <div class="pill active" style="background:#ffd400; border-color:#ffd400;">%</div>
                <div class="pill" style="color:#004d9c;">SAMSUNG</div>
                <div class="pill" style="color:#02b159;">oppo</div>
                <div class="pill" style="color:#f36c21;">xiaomi</div>
                <div class="pill" style="color:#4285f4;">vivo</div>
                <div class="pill" style="color:#eab308;">realme</div>
                <div class="pill" style="color:#333;">motorola</div>
                <div class="pill">HONOR</div>
            </div>
            <?php endif; ?>

            <?php if ($cat == 'Phụ Kiện'): ?>
            <div class="pk-icon-list">
                <div class="pk-icon-item">
                    <div class="circle" style="background:#ffd400; color:#333;"><i class="fa-solid fa-star"></i></div>
                    Nổi bật
                </div>
                <div class="pk-icon-item">
                    <div class="circle"><i class="fa-solid fa-battery-full"></i></div>
                    Sạc Dự phòng
                </div>
                <div class="pk-icon-item">
                    <div class="circle"><i class="fa-solid fa-headphones-simple"></i></div>
                    Tai nghe
                </div>
                <div class="pk-icon-item">
                    <div class="circle"><i class="fa-brands fa-usb"></i></div>
                    Cáp Sạc
                </div>
                <div class="pk-icon-item">
                    <div class="circle"><i class="fa-solid fa-volume-high"></i></div>
                    Loa
                </div>
                <div class="pk-icon-item">
                    <div class="circle"><i class="fa-solid fa-video"></i></div>
                    Camera
                </div>
                <div class="pk-icon-item">
                    <div class="circle"><i class="fa-solid fa-ellipsis"></i></div>
                    Phụ kiện Khác
                </div>
            </div>
            <?php endif; ?>

            <div class="km-section-inner">
                <div class="km-sort-bar">
                    <label><input type="radio" name="sort_<?=$cat?>" checked> <b>Nổi bật</b></label>
                    <label><input type="radio" name="sort_<?=$cat?>"> % giảm nhiều</label>
                    <label><input type="radio" name="sort_<?=$cat?>"> Giá thấp đến cao</label>
                </div>

                <div class="km-grid">
                    <?php 
                    while ($p = $res->fetch_assoc()): 
                        $discount = $p['old_price'] > $p['price'] ? round((($p['old_price'] - $p['price'])/$p['old_price'])*100) : 0;
                    ?>
                    <a href="detail.php?id=<?= $p['id'] ?>" class="km-product-card" style="text-decoration:none; color:inherit; display:flex; flex-direction:column; padding:15px; position:relative; border:1px solid #eee; border-radius:8px; background:#fff; transition:0.2s;">
                        
                        <div style="font-size:11px; margin-bottom:10px; color:#666;">
                            <span style="background:#f1f1f1; padding:3px 6px; border-radius:4px;">Trả chậm 0%</span>
                        </div>
                        
                        <div class="prd-img" style="text-align:center; position:relative; margin-bottom:10px;">
                            <img src="<?= htmlspecialchars($p['image_url']) ?>" style="height:150px; width:auto; max-width:100%; object-fit:contain;" onerror="this.src='img/dt1.jpg'">
                            <?php if ($cat == 'Điện Thoại' || $cat == 'Apple'): ?>
                                <div style="position:absolute; right:0; top:40px; font-weight:bold; color:#f36c21; font-size:15px;">✨AI</div>
                            <?php endif; ?>
                        </div>

                        <div style="background: linear-gradient(90deg, #ff9c00, #ff0000); color:#fff; font-size:10px; padding:4px 8px; border-radius:10px; display:inline-flex; align-items:center; margin-bottom:8px; font-weight:bold; max-width:100%;">
                            <span style="background:#fff; color:#ff0000; border-radius:50%; width:14px; height:14px; display:flex; align-items:center; justify-content:center; margin-right:5px; font-size:8px;">🎁</span> THỨ 4 SALE SẬP SÀN
                        </div>
                        
                        <div style="font-size:14px; font-weight:normal; margin-bottom:5px; line-height:1.4; height:40px; overflow:hidden; color:#333;"><?= htmlspecialchars($p['name']) ?></div>
                        
                        <div style="display:flex; gap:5px; flex-wrap:wrap; margin-bottom:10px;">
                            <span style="background:#f4f6f8; font-size:11px; padding:2px 6px; border-radius:2px; color:#666;">Chính hãng</span>
                        </div>

                        <div style="font-size:11px; color:#d70018; margin-bottom:2px;">Online giá rẻ quá</div>
                        <div style="color:#d70018; font-weight:bold; font-size:16px; margin-bottom:5px;"><?= number_format($p['price'], 0, ',', '.') ?>đ</div>
                        
                        <?php if ($discount > 0): ?>
                        <div style="font-size:12px; color:#999; text-decoration:line-through;">
                            <?= number_format($p['old_price'], 0, ',', '.') ?>đ <span style="color:#d70018; font-weight:bold; margin-left:5px; text-decoration:none;">-<?= $discount ?>%</span>
                        </div>
                        <?php else: ?>
                        <div style="height:17px;"></div>
                        <?php endif; ?>

                        <div style="font-size:12px; color:#333; margin-top:5px; margin-bottom:10px;">Quà 100.000đ</div>

                        <div style="background:#fff3e0; border-radius:10px; display:inline-block; font-size:11px; font-weight:bold; color:#d70018; padding:2px 10px; margin-bottom:10px; border:1px solid #ffcc80;">
                            🔥 Còn <?= rand(5,20) ?>/30 suất
                        </div>

                        <div style="margin-top:auto; font-size:12px; color:#f5b50a;">
                            ⭐ 4.9 <span style="color:#ccc; margin:0 4px;">·</span> <span style="color:#666;">Đã bán 12k</span>
                        </div>
                    </a>
                    <?php endwhile; ?>
                    <?php if($res->num_rows == 0) echo "<p style='grid-column: span 5; text-align:center; padding: 20px;'>Không có sản phẩm nào.</p>"; ?>
                </div>

                <div style="text-align:center; padding: 20px 0 10px;">
                    <button style="background:#fff; border:1px solid #288ad6; color:#288ad6; padding:8px 30px; border-radius:20px; font-size:14px; cursor:pointer; font-weight:bold;">
                        Xem thêm <?= rand(10,30) ?> sản phẩm <i class="fa-solid fa-chevron-down"></i>
                    </button>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
        
    </div>
</div>

<?php 
// Active sticky menu based on scroll (optional script)
?>
<script>
window.addEventListener('scroll', function() {
    var sections = document.querySelectorAll('.km-section');
    var scrollPos = window.scrollY || document.documentElement.scrollTop;
    sections.forEach(function(sec) {
        if (scrollPos >= sec.offsetTop - 200 && scrollPos < sec.offsetTop + sec.offsetHeight) {
            var currentId = sec.getAttribute('id');
            document.querySelectorAll('.km-sticky-menu a').forEach(function(link) {
                link.classList.remove('active');
                if (link.getAttribute('href') === '#' + currentId) {
                    link.classList.add('active');
                }
            });
        }
    });
});
</script>

<?php include 'includes/footer.php'; ?>
