<?php 
require_once 'includes/config.php'; 

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (isset($_GET['remove_recent'])) {
    $r_id = intval($_GET['remove_recent']);
    if (isset($_SESSION['recently_viewed'][$r_id])) {
        unset($_SESSION['recently_viewed'][$r_id]);
    }
    header("Location: /moi/");
    exit;
}
if (isset($_GET['clear_recent'])) {
    unset($_SESSION['recently_viewed']);
    header("Location: /moi/");
    exit;
}

include 'includes/header.php'; 
?>
   
    <div class="body-home">
        <div class="container" style="position: relative;">
            <img src="img/label-left.png" class="label-left tottoplabel" alt="Left Label">
            <img src="img/label-right.png" class="label-right tottoplabel" alt="Right Label">
        </div>
        <div class="main-body container">
        <div class="top-banner">
            <img src="img/75.png" alt="Top Banner" style="width:100%; border-radius: 10px; display: block;">
        </div>

        <?php if (!empty($_SESSION['recently_viewed'])): ?>
        <div class="box-wrapper" style="margin-top: 15px; padding: 15px 20px; background: #fff; border-radius: 8px;">
            <div style="display: flex; justify-content: space-between; align-items: center; padding-bottom: 12px; margin-bottom: 12px;">
                <h2 style="margin: 0; font-size: 18px; color: #111;">Sản phẩm đã xem</h2>
                <a href="/moi/?clear_recent=1" style="color: #888; font-size: 13px; text-decoration: none;">Xóa lịch sử</a>
            </div>
            
            <div style="display: flex; gap: 15px; overflow-x: auto; padding-bottom: 5px; scrollbar-width: none;">
                <?php 
                $recents = array_reverse($_SESSION['recently_viewed']);
                foreach ($recents as $rv): 
                ?>
                <div style="position: relative; border: 1px solid #e0e0e0; border-radius: 8px; padding: 12px; display: flex; align-items: center; gap: 12px; min-width: 260px; max-width: 260px; background: #fff; overflow: hidden;">
                    <a href="/moi/?remove_recent=<?= $rv['id'] ?>" style="position: absolute; top: 8px; right: 8px; width: 16px; height: 16px; background: #b0b0b0; color: #fff; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 10px; text-decoration: none;" title="Xóa">
                        <i class="fa-solid fa-xmark"></i>
                    </a>
                    <a href="<?= create_slug($rv['category'] ?? 'dien-thoai') ?>/<?= htmlspecialchars($rv['slug'] ?? 'san-pham-p' . $rv['id']) ?>" style="display: flex; align-items: center; gap: 12px; text-decoration: none; color: inherit; width: 100%;">
                        <img src="<?= htmlspecialchars($rv['image_url']) ?>" alt="" style="width: 45px; height: 45px; object-fit: contain;">
                        <div style="flex: 1; padding-right: 15px;">
                            <div style="font-size: 13px; color: #333; line-height: 1.3; overflow: hidden; text-overflow: ellipsis; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical;"><?= htmlspecialchars($rv['name']) ?></div>
                            <div style="font-size: 13px; font-weight: bold; color: #d70018; margin-top: 4px;"><?= number_format($rv['price'], 0, ',', '.') ?>đ</div>
                        </div>
                    </a>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <style>
            /* Hide scrollbar for webkit */
            .box-wrapper > div::-webkit-scrollbar {
                display: none;
            }
        </style>
        <?php endif; ?>

        <h2 class="section-title">Khuyến mãi online</h2>

        <div class="box-wrapper flash-sale-box">
            <div class="fs-tabs">
                <!-- Tab Flash Sale + Giảm 50% -->
                <div class="fs-tab active" onclick="filterFsCat('')" title="Flash Sale">
                    <img src="img/4.png" alt="">
                </div>
                <div class="fs-tab green" onclick="filterFsCat('giam50')" title="Giảm 50%">
                    <img src="img/5.png" alt="">
                </div>
                <div class="fs-tab orange" title="Online Only">
                    <img src="img/6.png" alt="">
                </div>
                <div class="fs-cat active-cat" onclick="filterFsCat('')" data-cat="">Tất cả</div>
                <div class="fs-cat" onclick="filterFsCat('Điện Thoại')" data-cat="Điện Thoại">Điện Thoại</div>
                <div class="fs-cat" onclick="filterFsCat('Apple')" data-cat="Apple">Apple</div>
                <div class="fs-cat" onclick="filterFsCat('Laptop')" data-cat="Laptop">Laptop</div>
                <div class="fs-cat" onclick="filterFsCat('Phụ Kiện')" data-cat="Phụ Kiện">Phụ Kiện</div>
                <div class="fs-cat" onclick="filterFsCat('Đồng Hồ')" data-cat="Đồng Hồ">Đồng Hồ</div>
                <div class="fs-cat" onclick="filterFsCat('PC, Máy in')" data-cat="PC, Máy in">PC, Máy in</div>
            </div>

            <div class="fs-timeline-wrapper">
                <div class="fs-timeline-bg">
                    <div class="countdown-box">
                        <div class="cd-text">Chỉ còn:</div>
                        <div class="cd-timer">
                            <span class="cd-num">00</span> : <span class="cd-num">23</span> : <span
                                class="cd-num">28</span>
                        </div>
                    </div>
                    <div class="up-time">Sắp diễn ra<br><b>12:00</b></div>
                    <div class="up-time">Sắp diễn ra<br><b>15:00</b></div>
                    <div class="up-time">Sắp diễn ra<br><b>18:00</b></div>
                </div>
            </div>

            <div style="position: relative;">
                <div class="nav-arrow left-arrow"><i class="fa-solid fa-chevron-left"></i></div>
                <div class="nav-arrow right-arrow"><i class="fa-solid fa-chevron-right"></i></div>
                <div class="product-grid" id="fs-grid">
                    <?php
                    $fs_query = $conn->query("SELECT * FROM products WHERE is_flash_sale = 1 ORDER BY id DESC LIMIT 12");
                    while ($p = $fs_query->fetch_assoc()):
                        $discount = $p['old_price'] > $p['price'] ? round((($p['old_price'] - $p['price'])/$p['old_price'])*100) : 0;
                        $cat = htmlspecialchars($p['category'] ?? 'Điện Thoại');
                    ?>
                    <a href="<?= create_slug($cat) ?>/<?= htmlspecialchars($p['slug']) ?>" class="product-card fs-card" data-cat="<?= $cat ?>" data-discount="<?= $discount ?>" style="text-decoration:none; color:inherit;">
                        <div class="prd-img">
                            <img src="<?= htmlspecialchars($p['image_url']) ?>" alt="Product" onerror="this.src='img/dt1.jpg'">
                        </div>
                        <div class="prd-name"><?= htmlspecialchars($p['name']) ?></div>
                        <div class="prd-price-main"><?= number_format($p['price'], 0, ',', '.') ?>đ</div>
                        <?php if ($discount > 0): ?>
                        <div class="prd-price-old"><?= number_format($p['old_price'], 0, ',', '.') ?>đ <span class="discount">-<?= $discount ?>%</span></div>
                        <?php endif; ?>
                        
                        <div class="fs-progress-block">
                            <div class="fs-fire" style="font-size: 16px; top: 0px; text-shadow: 1px 1px 2px rgba(0,0,0,0.3);">🔥</div>
                            <div class="fs-progress-fill" style="width: 80%;"></div>
                            <span class="fs-progress-text">Còn 19/20 suất</span>
                        </div>
                        <button class="btn-buy-now">Mua ngay</button>
                    </a>
                    <?php endwhile; ?>
                    <?php if($fs_query->num_rows == 0) echo "<p style='grid-column: span 5; text-align:center; padding: 20px;' id='fs-empty'>Đang cập nhật Flash Sale...</p>"; ?>
                </div>
            </div>

            <div class="text-center" style="margin-top: 15px; display: flex; justify-content: center; gap: 15px;">
                <button class="btn-xemthem" onclick="shuffleFlashSale()" id="btn-shuffle-fs" style="padding: 10px 20px;"><i class="fa-solid fa-shuffle"></i> Làm mới</button>
                <button class="btn-xemthem" onclick="window.location.href='khuyen-mai.php'">Xem thêm sản phẩm <i class="fa-solid fa-chevron-right"></i></button>
            </div>
        </div>

        <div class="twin-banner-slider" id="twin-slider">
            <div class="twin-slider-track" id="twin-track">
                <div class="twin-slide-item"><img src="img/8.png" alt="Banner 1"></div>
                <div class="twin-slide-item"><img src="img/9.png" alt="Banner 2"></div>
                <div class="twin-slide-item"><img src="img/7.png" alt="Banner 3"></div>
                <div class="twin-slide-item"><img src="img/22.png" alt="Banner 4"></div>
                <div class="twin-slide-item"><img src="img/21.png" alt="Banner 5"></div>
            </div>
            <div class="nav-arrow left-arrow" id="twin-prev" onclick="twinSlide(-1)"><i
                    class="fa-solid fa-chevron-left"></i></div>
            <div class="nav-arrow right-arrow" id="twin-next" onclick="twinSlide(1)"><i
                    class="fa-solid fa-chevron-right"></i></div>
        </div>

        <h2 class="section-title">Mua Online - Hàng chuẩn, giá mê</h2>
        <div class="box-wrapper" style="position: relative;">
            <div class="nav-arrow left-arrow"><i class="fa-solid fa-chevron-left"></i></div>
            <div class="nav-arrow right-arrow"><i class="fa-solid fa-chevron-right"></i></div>
            <div class="online-cat-grid">
                <div class="ocat">
                    <div class="ocat-img">
                        <img src="img/anh1.gif" alt="">
                    </div>
                    <p>Thứ 4 sale sập sàn!</p>
                </div>
                <div class="ocat">
                    <div class="ocat-img"><img src="img/anh2.png" alt="I"></div>
                    <p>Phụ kiện chuẩn<br>Giảm tới 50%+</p>
                </div>
                <div class="ocat">
                    <div class="ocat-img"><img src="img/anh3.png" alt="I"></div>
                    <p>Chuẩn công nghệ<br>Giảm tới 50%+</p>
                </div>
                <div class="ocat">
                    <div class="ocat-img"><img src="img/anh4.png" alt="I"></div>
                    <p>Bắt nhạc cực đã<br>Ưu đãi 40%+</p>
                </div>
                <div class="ocat">
                    <div class="ocat-img"><img src="img/anh5.png" alt="I"></div>
                    <p>Chạm là khác<br>Khám phá Defey</p>
                </div>
                <div class="ocat">
                    <div class="ocat-img"><img src="img/anh6.png" alt="I"></div>
                    <p>Đủ Bộ Công Nghệ<br>Hàng Chính Hãng</p>
                </div>
                <div class="ocat">
                    <div class="ocat-img"><img src="img/anh7.png" alt="I"></div>
                    <p>Trạm Sắc Màu<br>Bảo Hành 2 Năm</p>
                </div>
                <div class="ocat">
                    <div class="ocat-img"><img src="img/anh8.png" alt="I"></div>
                    <p>Chiến Game Đỉnh<br>Săn Deal Hời</p>
                </div>
            </div>
        </div>

        <h2 class="section-title">Gợi ý cho bạn</h2>
        <div class="box-wrapper">
            <div class="product-grid" id="recommend-grid">
                <?php
                $re_query = $conn->query("SELECT * FROM products WHERE is_flash_sale = 0 ORDER BY id DESC LIMIT 12");
                while ($p = $re_query->fetch_assoc()):
                    $discount = $p['old_price'] > $p['price'] ? round((($p['old_price'] - $p['price'])/$p['old_price'])*100) : 0;
                ?>
                <a href="<?= create_slug($p['category'] ?? 'dien-thoai') ?>/<?= htmlspecialchars($p['slug']) ?>" class="product-card" style="text-decoration:none; color:inherit;">
                    <div class="tag-top">Trả chậm 0%</div>
                    <div class="prd-img">
                        <img src="<?= htmlspecialchars($p['image_url']) ?>" alt="Product" onerror="this.src='img/lt1.jpg'">
                        <div class="ai-logo">✨AI</div>
                    </div>
                    <div class="tag-voucher"><i class="fa-solid fa-gift"></i> NHẬP MÃ GIẢM 200K</div>
                    <div class="prd-name"><?= htmlspecialchars($p['name']) ?></div>
                    <div class="config-tags">
                        <span>RAM 16 GB</span>
                        <span>SSD 512 GB</span>
                    </div>
                    <div class="prd-price-main"><?= number_format($p['price'], 0, ',', '.') ?>đ</div>
                    <?php if ($discount > 0): ?>
                    <div class="prd-price-old"><?= number_format($p['old_price'], 0, ',', '.') ?>đ <span class="discount">-<?= $discount ?>%</span></div>
                    <?php endif; ?>
                    <div class="prd-gift">Quà 100.000đ</div>
                    <div class="prd-rating">⭐ 4.9 <span class="dot">·</span> Đã bán 12.5k</div>
                </a>
                <?php endwhile; ?>
                <?php if($re_query->num_rows == 0) echo "<p style='grid-column: span 5; text-align:center; padding: 20px;'>Đang cập nhật sản phẩm gợi ý...</p>"; ?>
            </div>

            <div class="text-center" style="margin-top: 20px;">
                <button class="btn-xemthem">Xem thêm 12 sản phẩm <i class="fa-solid fa-chevron-down"></i></button>
            </div>
        </div>

        <h2 class="section-title">Lễ Hội Trả Chậm</h2>
        <div class="box-wrapper p-0" style="background:#fff; border:1px solid #f1f1f1;">
            <div class="lehoi-banner" style="display:flex; gap:12px; padding:12px; align-items: stretch;">
                <div class="lehoi-bg" style="width: 33%; flex-shrink: 0; min-height: 100%;">
                    <img src="img/10.png" alt="Festival Banner" style="width:100%; height:100%; object-fit:cover; border-radius:8px;">
                </div>
                
                <div style="flex: 1; position: relative; overflow: hidden; display: flex;">
                    <div class="nav-arrow left-arrow" style="left: 5px; top: 50%; transform: translateY(-50%); position: absolute; z-index: 15; width:35px;height:35px; box-shadow: 0 1px 5px rgba(0,0,0,0.2);" onclick="slideLh(-1)"><i class="fa-solid fa-chevron-left"></i></div>
                    <div class="nav-arrow right-arrow" style="right: 5px; top: 50%; transform: translateY(-50%); position: absolute; z-index: 15; width:35px;height:35px; box-shadow: 0 1px 5px rgba(0,0,0,0.2);" onclick="slideLh(1)"><i class="fa-solid fa-chevron-right"></i></div>
                    
                    <div class="lh-slider-track" id="lh-track" style="display: flex; align-items: stretch; gap: 12px; transition: transform 0.4s ease; width: 100%;">
                        <?php
                        $sql = "SELECT * FROM products 
                                WHERE category = 'Điện Thoại' 
                                AND (old_price = 0 OR old_price <= price OR ((old_price - price) / old_price * 100) <= 30)
                                ORDER BY id DESC LIMIT 12";
                        $lh_query = $conn->query($sql);
                        while ($p = $lh_query->fetch_assoc()):
                            $discount = $p['old_price'] > $p['price'] ? round((($p['old_price'] - $p['price'])/$p['old_price'])*100) : 0;
                        ?>
                        <a href="<?= create_slug($p['category'] ?? 'dien-thoai') ?>/<?= htmlspecialchars($p['slug']) ?>" class="product-card" style="text-decoration:none; color:inherit; display:flex; flex-direction:column; flex: 0 0 calc(25% - 9px); margin:0; position:relative; overflow:hidden; height:auto;">
                            <div style="display:flex; flex-wrap:wrap; gap:5px; margin-bottom:10px; font-size:11px;">
                                <span style="color:#d70018; background:#fff2f2; padding:3px 6px; border-radius:4px; border:1px solid #ffdcdc;">Mẫu mới</span>
                                <span style="background:#f1f1f1; padding:3px 6px; border-radius:4px; color:#555;">Trả chậm 0% trả trước 0đ</span>
                            </div>
                            <div class="prd-img" style="margin-top:0;">
                                <img src="<?= htmlspecialchars($p['image_url']) ?>" alt="Product" onerror="this.src='img/dt2.jpg'">
                                <div class="ai-logo" style="position:absolute; right:-5px; top:10px; color:#f36c21; font-weight:bold; font-size:14px;">✨AI</div>
                            </div>
                            <div class="prd-name" style="margin-top:10px; font-size:14px; color:#333; height:40px; overflow:hidden;"><?= htmlspecialchars($p['name']) ?></div>
                            <div class="config-tags" style="margin-bottom:8px;">
                                <span style="background:#f4f6f8; color:#666; font-size:11px;">Quad HD+ (2K+)</span>
                                <span style="background:#f4f6f8; color:#666; font-size:11px;">6.9"</span>
                            </div>
                            <div class="prd-price-main" style="color:#d70018; font-size:16px; font-weight:bold; margin-bottom:4px;"><?= number_format($p['price'], 0, ',', '.') ?>đ</div>
                            <?php if ($discount > 0): ?>
                            <div class="prd-price-old" style="font-size:12px; color:#999; text-decoration:line-through; margin-bottom:8px;">
                                <?= number_format($p['old_price'], 0, ',', '.') ?>đ <span class="discount" style="color:#d70018; font-weight:bold; text-decoration:none; margin-left:4px;">-<?= $discount ?>%</span>
                            </div>
                            <?php else: ?>
                            <div style="height:20px; margin-bottom:8px;"></div>
                            <?php endif; ?>
                            <div class="prd-rating" style="font-size:12px; color:#f5b50a; margin-top:auto;">
                                ⭐ 5 <span class="dot" style="color:#ccc; margin:0 4px;">·</span> <span style="color:#666;">Đã bán 3,1k</span>
                            </div>
                        </a>
                        <?php endwhile; ?>
                    </div>
                </div>
            </div>
        </div>

        <h2 class="section-title">Tuần lễ Vivo</h2>
        <div class="box-wrapper p-0" style="background:#fff; margin-bottom: 25px;">
            <img src="img/12.jpg" alt="Tuần lễ Vivo" style="width: 100%; display: block;">
        </div>

        <h2 class="section-title">Gian Hàng Ưu Đãi</h2>
        <div class="gian-hang-grid">
            <img src="img/11.png" alt="Banner">
            <img src="img/13.jpg" alt="Banner">
            <img src="img/14.png" alt="Banner">
            <img src="img/15.png" alt="Banner">
        </div>

        <!-- Mạng xã hội -->
        <h2 class="section-title">Mạng xã hội thegioididong.com</h2>
        <div class="box-wrapper">
            <div class="social-news-grid">
                <a href="#" class="news-card">
                    <div class="n-img"><img src="img/16.jpg" onerror="this.src='img/dt1.jpg'" alt="News"></div>
                    <p>Hướng dẫn cách kiểm tra xem mình có nộp dư thuế - nợ thuế hay không siêu đơn giản mà rất cần
                        thiết</p>
                </a>
                <a href="#" class="news-card">
                    <div class="n-img"><img src="img/17.jpg" onerror="this.src='img/lt1.jpg'" alt="News"></div>
                    <p>So sánh MacBook Neo và iPad A16 (iPad 11): Nên mua mẫu nào phù hợp?</p>
                </a>
                <a href="#" class="news-card">
                    <div class="n-img"><img src="img/18.jpg" onerror="this.src='img/dt2.jpg'" alt="News"></div>
                    <p>Mua smartphone cao cấp và cận cao cấp tại TGDĐ, được tặng 2 Gói Bảo vệ điện thoại toàn diện</p>
                </a>
                <a href="#" class="news-card">
                    <div class="n-img"><img src="img/19.jpg" onerror="this.src='img/lt2.jpg'" alt="News"></div>
                    <p>So sánh MacBook Neo và iPad Pro M5: Đâu là quái vật AI thực thụ?</p>
                </a>
            </div>
            <div class="text-center" style="margin-top: 15px;">
                <a href="#" class="btn-xemthem-link">Xem thêm <i class="fa-solid fa-chevron-right"></i></a>
            </div>
        </div>

        <!-- Mọi người cũng tìm kiếm -->
        <h2 class="section-title">Mọi người cũng tìm kiếm</h2>
        <div class="box-wrapper">
            <div class="search-tags">
                <a href="#">laptop</a> <a href="#">tai nghe</a> <a href="#">đồng hồ</a> <a href="#">pc</a>
                <a href="#">macbook</a> <a href="#">dell</a> <a href="#">asus</a> <a href="#">điện thoại xiaomi</a>
                <a href="#">orient star</a> <a href="#">loa marshall</a> <a href="#">loa jbl</a> <a href="#">đồng hồ
                    movado</a>
                <a href="#">laptop gaming</a> <a href="#">chuột gaming</a> <a href="#">đồng hồ đôi</a> <a
                    href="#">laptop đồ họa</a>
                <a href="#">iphone 15</a> <a href="#">iphone 16</a> <a href="#">iphone 17</a> <a href="#">lenovo
                    legion</a>
                <a href="#">lenovo thinkpad</a> <a href="#">macbook pro m5</a> <a href="#">ipad pro m5</a> <a
                    href="#">asus tuf gaming</a>
                <a href="#">iphone 17 pro</a> <a href="#">iphone 17 256gb</a> <a href="#">iphone 17 pro max</a> <a
                    href="#">macbook neo</a>
                <a href="#">jbl charge 5</a> <a href="#">dell g15 5530</a> <a href="#">macbook air m5</a> <a
                    href="#">msi katana 15</a>
                <a href="#">garmin fenix 8</a> <a href="#">garmin forerunner 55</a> <a href="#">máy lọc nước</a> <a
                    href="#">iPhone 16 Plus</a>
                <a href="#">iPhone 16 Pro Max</a> <a href="#">iPhone 16e</a> <a href="#">tủ lạnh</a> <a href="#">samsung
                    galaxy s26</a>
                <a href="#">samsung galaxy s26 plus</a> <a href="#">samsung galaxy s26 ultra</a> <a href="#">iphone
                    17e</a>
                <a href="#">điện thoại tecno</a> <a href="#">honor magic v5</a> <a href="#">xiaomi poco f8 pro</a> <a
                    href="#">điện thoại gập</a>
                <a href="#">samsung s25</a>
            </div>
        </div>

        <div style="height: 50px;"></div>
    </div> <!-- end main-body -->
    </div> <!-- end body-home -->

    <?php include 'includes/footer.php'; ?>

    <script>

        // Twin Banner Slider Logic
        let twinSlideIndex = 0;
        const twinTrack = document.getElementById('twin-track');
        const twinSlidesCount = twinTrack.children.length;

        function twinSlide(direction) {
            twinSlideIndex += direction;
            // Limit index to ensure we don't slide past what's visible (showing 2 items at a time)
            if (twinSlideIndex < 0) {
                twinSlideIndex = twinSlidesCount - 2;
            } else if (twinSlideIndex > twinSlidesCount - 2) {
                twinSlideIndex = 0;
            }

            // Move item. Width of each item + gap is 50% - 7.5px + 15px = 50% + 7.5px
            twinTrack.style.transform = `translateX(calc(${twinSlideIndex} * (-50% - 7.5px)))`;
        }

        // Auto slide every 5 seconds
        setInterval(() => {
            twinSlide(1);
        }, 5000);

        // ===== Shuffle Flash Sale =====
        function shuffleFlashSale() {
            const btn = document.getElementById('btn-shuffle-fs');
            const grid = document.getElementById('fs-grid');
            if(!grid || !btn) return;
            const icon = btn.querySelector('i');
            
            icon.classList.add('fa-spin');
            grid.style.opacity = '0.5';
            grid.style.pointerEvents = 'none';

            fetch('ajax_shuffle_flash_sale.php')
                .then(res => res.json())
                .then(data => {
                    if(data.success && data.products) {
                        grid.innerHTML = '';
                        data.products.forEach(p => {
                            const priceFmt = new Intl.NumberFormat('vi-VN').format(p.price) + 'đ';
                            let oldPriceHtml = '';
                            if (p.discount > 0) {
                                const oldFmt = new Intl.NumberFormat('vi-VN').format(p.old_price) + 'đ';
                                oldPriceHtml = `<div class="prd-price-old">${oldFmt} <span class="discount">-${p.discount}%</span></div>`;
                            }
                            // random sold count logic for demo
                            const sold = Math.floor(Math.random() * 15) + 5;
                            const percent = (sold / 20) * 100;
                            
                            const ht = `
                            <a href="${p.category_slug}/${p.slug}" class="product-card fs-card" data-cat="${p.category || 'Điện Thoại'}" data-discount="${p.discount}" style="text-decoration:none; color:inherit;">
                                <div class="prd-img">
                                    <img src="${p.image_url}" alt="Product" onerror="this.src='img/dt1.jpg'">
                                </div>
                                <div class="prd-name">${p.name}</div>
                                <div class="prd-price-main">${priceFmt}</div>
                                ${oldPriceHtml}
                                
                                <div class="fs-progress-block">
                                    <div class="fs-fire" style="font-size: 16px; top: 0px; text-shadow: 1px 1px 2px rgba(0,0,0,0.3);">🔥</div>
                                    <div class="fs-progress-fill" style="width: ${percent}%;"></div>
                                    <span class="fs-progress-text">Còn ${20 - sold}/20 suất</span>
                                </div>
                                <button class="btn-buy-now">Mua ngay</button>
                            </a>
                            `;
                            grid.insertAdjacentHTML('beforeend', ht);
                        });
                        
                        // Resync with current category filter if needed
                        const activeCatTab = document.querySelector('.fs-cat.active-cat');
                        if (activeCatTab) {
                            const catFilter = activeCatTab.dataset.cat || '';
                            if(typeof filterFsCat === 'function') filterFsCat(catFilter);
                        }
                    }
                })
                .catch(err => console.error("Error shuffling:", err))
                .finally(() => {
                    icon.classList.remove('fa-spin');
                    grid.style.opacity = '1';
                    grid.style.pointerEvents = 'auto';
                });
        }
        
        // ===== LỌC SẢN PHẨM FLASH SALE THEO DANH MỤC =====
        function filterFsCat(cat) {
            const cards = document.querySelectorAll('.fs-card');
            const cats  = document.querySelectorAll('.fs-cat');
            let visible = 0;

            // Cập nhật active tab
            cats.forEach(el => {
                el.classList.remove('active-cat');
                if (el.dataset.cat === cat) el.classList.add('active-cat');
            });

            cards.forEach(card => {
                const cardCat = card.dataset.cat;
                const cardDiscount = parseInt(card.dataset.discount || 0);
                let show = false;

                if (cat === '') {
                    show = true;                          // Tất cả
                } else if (cat === 'giam50') {
                    show = cardDiscount >= 50;            // Giảm ≥ 50%
                } else {
                    show = cardCat === cat;               // Đúng danh mục
                }

                card.style.display = show ? 'block' : 'none';
                if (show) visible++;
            });

            // Thông báo trống
            const emptyEl = document.getElementById('fs-empty');
            if (emptyEl) emptyEl.style.display = visible === 0 ? 'block' : 'none';

            // Hiện chữ "Đang trống" nếu không có card nào
            const grid = document.getElementById('fs-grid');
            let noResult = document.getElementById('fs-no-result');
            if (visible === 0 && !noResult) {
                noResult = document.createElement('p');
                noResult.id = 'fs-no-result';
                noResult.style.cssText = 'grid-column:span 5; text-align:center; padding:20px; color:#999;';
                noResult.innerText = 'Không có sản phẩm nào trong danh mục này.';
                grid.appendChild(noResult);
            } else if (visible > 0 && noResult) {
                noResult.remove();
            }
        }

        // Le Hoi Slider Logic
        let lhSlideIndex = 0;
        function slideLh(direction) {
            const lhTrack = document.getElementById('lh-track');
            if (!lhTrack || lhTrack.children.length === 0) return;
            const items = lhTrack.children;
            const maxIndex = Math.max(0, items.length - 4);
            
            lhSlideIndex += direction;
            if (lhSlideIndex < 0) lhSlideIndex = 0;
            if (lhSlideIndex > maxIndex) lhSlideIndex = maxIndex;
            
            const move = lhSlideIndex * (items[0].offsetWidth + 12); 
            lhTrack.style.transform = `translateX(-${move}px)`;
        }
    </script>
</body>

</html>     const now = new Date();
            const midnight = new Date(now);
            midnight.setHours(24, 0, 0, 0);
            let diff = Math.floor((midnight - now) / 1000);

            const h = Math.floor(diff / 3600);
            diff %= 3600;
            const m = Math.floor(diff / 60);
            const s = diff % 60;

            const pad = n => String(n).padStart(2, '0');
            const elH = document.getElementById('cd-h');
            const elM = document.getElementById('cd-m');
            const elS = document.getElementById('cd-s');
            if (elH) elH.textContent = pad(h);
            if (elM) elM.textContent = pad(m);
            if (elS) elS.textContent = pad(s);
        }
        updateCountdown();
        setInterval(updateCountdown, 1000);

        // ===== RECENTLY VIEWED SLIDER =====
        let rvIndex = 0;
        const ITEMS_VISIBLE = 4; // số card hiển thị cùng lúc

        function rvSlide(dir) {
            const track = document.getElementById('rv-track');
            if (!track) return;
            const items = track.children;
            const total = items.length;
            const maxIndex = Math.max(0, total - ITEMS_VISIBLE);

            rvIndex += dir;
            if (rvIndex < 0) rvIndex = 0;
            if (rvIndex > maxIndex) rvIndex = maxIndex;

            const itemW = items[0] ? items[0].offsetWidth + 10 : 270; // 260 + 10 gap
            track.style.transform = `translateX(-${rvIndex * itemW}px)`;
        }
    </script>
</body>

</html>
</html>