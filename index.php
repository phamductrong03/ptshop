<?php
include("config/database.php");

$result = mysqli_query($conn, "SELECT * FROM products WHERE sale_price IS NOT NULL AND sale_price > 0 ORDER BY created_at DESC LIMIT 10");
$total_sale = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM products WHERE sale_price IS NOT NULL AND sale_price > 0"))['c'];

$res_iphone = mysqli_query($conn, "SELECT * FROM products WHERE category_id = 4 LIMIT 10");
$res_oppo = mysqli_query($conn, "SELECT * FROM products WHERE category_id = 6 LIMIT 10");
$res_innoyo = mysqli_query($conn, "SELECT * FROM products WHERE category_id = 8 LIMIT 10");
$res_roborock = mysqli_query($conn, "SELECT * FROM products WHERE category_id = 7 LIMIT 10");
$dji_action   = mysqli_query($conn, "SELECT * FROM products WHERE category_id = 5 AND subcategory = 'action' LIMIT 10");
$dji_security = mysqli_query($conn, "SELECT * FROM products WHERE category_id = 5 AND subcategory = 'security' LIMIT 10");
$dji_drone    = mysqli_query($conn, "SELECT * FROM products WHERE category_id = 5 AND subcategory = 'drone' LIMIT 10");
$shokz_shokz    = mysqli_query($conn, "SELECT * FROM products WHERE category_id = 9 AND subcategory = 'shokz' LIMIT 10");
$shokz_oppo_ear = mysqli_query($conn, "SELECT * FROM products WHERE category_id = 9 AND subcategory = 'oppo_ear' LIMIT 10");
$shokz_inno_ear = mysqli_query($conn, "SELECT * FROM products WHERE category_id = 9 AND subcategory = 'inno_ear' LIMIT 10");
$shokz_other    = mysqli_query($conn, "SELECT * FROM products WHERE category_id = 9 AND subcategory = 'other' LIMIT 10");

$first_dji = mysqli_fetch_assoc(mysqli_query($conn, "SELECT image FROM products WHERE category_id = 5 AND subcategory = 'action' LIMIT 1"));
if(!$first_dji) $first_dji = mysqli_fetch_assoc(mysqli_query($conn, "SELECT image FROM products WHERE category_id = 5 LIMIT 1"));
$dji_banner_img = !empty($first_dji['image']) ? 'images/' . $first_dji['image'] : 'images/oppo.png';

$first_shokz = mysqli_fetch_assoc(mysqli_query($conn, "SELECT image FROM products WHERE category_id = 9 AND subcategory = 'shokz' LIMIT 1"));
if(!$first_shokz) $first_shokz = mysqli_fetch_assoc(mysqli_query($conn, "SELECT image FROM products WHERE category_id = 9 LIMIT 1"));
$shokz_banner_img = !empty($first_shokz['image']) ? 'images/' . $first_shokz['image'] : 'images/oppo.png';

$first_robo = mysqli_fetch_assoc(mysqli_query($conn, "SELECT image FROM products WHERE category_id = 7 LIMIT 1"));
$robo_banner_img = !empty($first_robo['image']) ? 'images/' . $first_robo['image'] : 'images/oppo.png';
$res_roborock = mysqli_query($conn, "SELECT * FROM products WHERE category_id = 7 LIMIT 10");

// Tin tức
$latest_posts = mysqli_query($conn, "SELECT * FROM posts ORDER BY created_at DESC LIMIT 6");
?>

<?php include 'header.php'; ?>

<!-- BANNER SLIDER -->
<style>
.hero-slider{position:relative;width:100%;height:380px;overflow:hidden;background:#111}
@media(max-width:768px){.hero-slider{height:220px}}
.slider-track{display:flex;height:100%;transition:transform .7s cubic-bezier(.4,0,.2,1);will-change:transform}
.banner-slide{min-width:100%;height:100%;position:relative;flex-shrink:0;overflow:hidden}
.banner-slide img{width:100%;height:100%;object-fit:cover;transition:transform 8s ease;filter:brightness(.55)}
.banner-slide.active img{transform:scale(1.05)}
.banner-overlay{position:absolute;inset:0;display:flex;flex-direction:column;align-items:flex-start;justify-content:center;padding:0 80px;z-index:2}
@media(max-width:768px){.banner-overlay{padding:0 28px}}
.b-tag{font-size:.78rem;font-weight:700;color:rgba(255,255,255,.75);letter-spacing:2.5px;text-transform:uppercase;margin-bottom:12px;display:flex;align-items:center;gap:8px}
.b-tag::before{content:'';width:28px;height:2px;background:var(--red,#e8192c);display:block}
.b-title{font-size:2.6rem;font-weight:300;color:white;line-height:1.2;margin-bottom:8px;max-width:560px}
@media(max-width:768px){.b-title{font-size:1.5rem}}
.b-title strong{font-weight:900}
.b-sub{font-size:.92rem;color:rgba(255,255,255,.7);margin-bottom:28px}
@media(max-width:768px){.b-sub{display:none}}
.b-cta{display:inline-flex;align-items:center;gap:8px;background:var(--red,#e8192c);color:white;padding:13px 32px;border-radius:50px;font-size:.9rem;font-weight:700;transition:all .3s;box-shadow:0 8px 24px rgba(232,25,44,.4);text-decoration:none}
.b-cta:hover{transform:translateY(-3px);box-shadow:0 14px 32px rgba(232,25,44,.5)}
.hs-btn{position:absolute;top:50%;transform:translateY(-50%);width:46px;height:46px;border-radius:50%;border:none;background:rgba(255,255,255,.15);backdrop-filter:blur(8px);color:white;font-size:1.4rem;font-weight:700;cursor:pointer;z-index:10;display:flex;align-items:center;justify-content:center;transition:all .2s;line-height:1}
.hs-btn:hover{background:var(--red,#e8192c);transform:translateY(-50%) scale(1.1)}
.hs-prev{left:20px}.hs-next{right:20px}
@media(max-width:640px){.hs-btn{width:34px;height:34px;font-size:1rem}}
.hs-dots{position:absolute;bottom:18px;left:50%;transform:translateX(-50%);display:flex;gap:7px;z-index:10}
.hs-dot{width:8px;height:8px;border-radius:50%;background:rgba(255,255,255,.4);border:none;cursor:pointer;transition:all .3s;padding:0}
.hs-dot.active{background:white;width:24px;border-radius:4px}
.hs-progress{position:absolute;bottom:0;left:0;height:3px;background:var(--red,#e8192c);z-index:10;animation:progressAnim 5s linear infinite}
@keyframes progressAnim{from{width:0}to{width:100%}}
</style>

<div class="hero-slider" id="heroSlider">
    <div class="slider-track" id="hsTrack">
        <div class="banner-slide active">
            <img src="images/banner.jpg" alt="iPhone">
            <div class="banner-overlay">
                <p class="b-tag">✦ Mới nhất 2026</p>
                <h2 class="b-title">Trải nghiệm<br><strong>iPhone 17 Series</strong></h2>
                <p class="b-sub">Chip A19 Pro · Camera 48MP · Thiết kế titanium</p>
                <a href="product/iphone.php" class="b-cta">Khám phá ngay →</a>
            </div>
        </div>
        <div class="banner-slide">
            <img src="images/oppo.png" alt="OPPO" style="object-fit:contain;background:#1a1a1a">
            <div class="banner-overlay">
                <p class="b-tag">✦ Flagship 2026</p>
                <h2 class="b-title">Đỉnh cao<br><strong>OPPO Find Series</strong></h2>
                <p class="b-sub">Siêu mỏng · Sạc nhanh SUPERVOOC · AI Camera</p>
                <a href="product/oppo.php" class="b-cta">Xem ngay →</a>
            </div>
        </div>
        <div class="banner-slide">
            <img src="images/cammeracaocap.jpg" alt="DJI Camera">
            <div class="banner-overlay">
                <p class="b-tag">✦ Quay phim chuyên nghiệp</p>
                <h2 class="b-title">Camera &amp; Drone<br><strong>DJI Cao Cấp</strong></h2>
                <p class="b-sub">Action Camera · Gimbal · Drone chuyên nghiệp</p>
                <a href="product/dji.php" class="b-cta">Khám phá →</a>
            </div>
        </div>
        <div class="banner-slide">
            <img src="images/roborock.jpg" alt="Roborock">
            <div class="banner-overlay">
                <p class="b-tag">✦ Robot thông minh</p>
                <h2 class="b-title">Nhà sạch bóng<br><strong>Roborock</strong></h2>
                <p class="b-sub">AI Navigation · Tự giặt giẻ · Kết nối app</p>
                <a href="product/roborock.php" class="b-cta">Mua ngay →</a>
            </div>
        </div>
        <div class="banner-slide">
            <img src="images/tainghe.jpg" alt="Tai nghe">
            <div class="banner-overlay">
                <p class="b-tag">✦ Âm thanh đỉnh cao</p>
                <h2 class="b-title">Tai nghe<br><strong>SHOKZ &amp; Apple</strong></h2>
                <p class="b-sub">Chống ồn ANC · Kết nối đa điểm · Pin 36 giờ</p>
                <a href="product/shokz.php" class="b-cta">Xem bộ sưu tập →</a>
            </div>
        </div>
    </div>
    <button class="hs-btn hs-prev" onclick="hsNav(-1)">&#8249;</button>
    <button class="hs-btn hs-next" onclick="hsNav(1)">&#8250;</button>
    <div class="hs-dots" id="hsDots">
        <button class="hs-dot active" onclick="hsGo(0)"></button>
        <button class="hs-dot" onclick="hsGo(1)"></button>
        <button class="hs-dot" onclick="hsGo(2)"></button>
        <button class="hs-dot" onclick="hsGo(3)"></button>
        <button class="hs-dot" onclick="hsGo(4)"></button>
    </div>
    <div class="hs-progress" id="hsProgress"></div>
</div>
<script>
(function(){
    const track=document.getElementById('hsTrack'),dots=document.querySelectorAll('.hs-dot'),slides=document.querySelectorAll('.banner-slide'),prog=document.getElementById('hsProgress'),total=slides.length;
    let cur=0,timer=null;
    function hsGo(n){slides[cur].classList.remove('active');cur=((n%total)+total)%total;slides[cur].classList.add('active');track.style.transform=`translateX(-${cur*100}%)`;dots.forEach((d,i)=>d.classList.toggle('active',i===cur));prog.style.animation='none';prog.offsetHeight;prog.style.animation='progressAnim 5s linear infinite';resetTimer();}
    window.hsGo=hsGo;function hsNav(d){hsGo(cur+d);}window.hsNav=hsNav;
    function resetTimer(){clearInterval(timer);timer=setInterval(()=>hsGo(cur+1),5000);}
    const sl=document.getElementById('heroSlider');let tx=0;
    sl.addEventListener('touchstart',e=>{tx=e.touches[0].clientX;clearInterval(timer);},{passive:true});
    sl.addEventListener('touchend',e=>{const d=tx-e.changedTouches[0].clientX;if(Math.abs(d)>40)hsGo(cur+(d>0?1:-1));else resetTimer();});
    sl.addEventListener('mouseenter',()=>clearInterval(timer));sl.addEventListener('mouseleave',()=>resetTimer());
    resetTimer();
})();
</script>

<!-- ƯU ĐÃI MỖI NGÀY -->
<div class="container" id="products">
    <div class="section-header">
        <h2>ƯU ĐÃI MỖI NGÀY <span class="hot-badge">HOT!</span></h2>
        <div style="display:flex;align-items:center;gap:12px">
            <?php if(isset($_SESSION['user_role'])&&$_SESSION['user_role']==='admin'): ?>
            <a href="add_product.php" class="btn-add-new">+ Thêm sản phẩm</a>
            <?php endif; ?>
            <a href="sale.php" class="btn-add-new" style="background:var(--red);color:white;border-color:var(--red)">Xem tất cả ưu đãi →</a>
        </div>
    </div>
    <?php if(mysqli_num_rows($result)>0): ?>
    <div class="product-grid">
        <?php while($row=mysqli_fetch_assoc($result)): $pct=round((1-$row['sale_price']/$row['price'])*100); ?>
        <div class="product-card">
            <a href="product_detail.php?id=<?php echo $row['id']; ?>">
                <div style="position:relative">
                    <div class="product-img-wrap">
                        <?php if(!empty($row['image'])): ?><img src="images/<?php echo $row['image']; ?>" alt="<?php echo $row['name']; ?>"><?php else: ?><div class="no-image">📷</div><?php endif; ?>
                    </div>
                    <span style="position:absolute;top:8px;left:8px;background:var(--red);color:white;font-size:.7rem;font-weight:800;padding:3px 8px;border-radius:50px">-<?php echo $pct; ?>%</span>
                </div>
                <div class="product-info">
                    <h3 class="product-name"><?php echo $row['name']; ?></h3>
                    <p class="product-price"><?php echo number_format($row['sale_price']); ?>đ</p>
                    <p style="font-size:.78rem;color:#aaa;text-decoration:line-through;margin-top:2px"><?php echo number_format($row['price']); ?>đ</p>
                </div>
            </a>
            <div class="product-actions">
                <?php if(isset($_SESSION['user_role'])&&$_SESSION['user_role']==='admin'): ?>
                <a href="delete_product.php?id=<?php echo $row['id']; ?>" class="btn-delete" onclick="return confirm('Xóa?')">🗑</a>
                <?php endif; ?>
                <a href="add_to_cart.php?id=<?php echo $row['id']; ?>" class="btn-cart"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg></a>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
    <?php if($total_sale>10): ?><div style="text-align:center;margin-top:20px;padding-bottom:10px"><a href="sale.php" class="btn-add-new" style="display:inline-block;padding:12px 40px">Xem tất cả <?php echo $total_sale; ?> ưu đãi →</a></div><?php endif; ?>
    <?php else: ?>
    <div style="text-align:center;padding:60px 20px;color:#888;background:white;border-radius:16px;border:1px solid #efefef;margin-bottom:40px">
        <p style="font-size:3rem;margin-bottom:12px">🏷</p><p style="font-weight:600;margin-bottom:8px">Chưa có sản phẩm ưu đãi</p>
    </div>
    <?php endif; ?>
</div>

<!-- ĐIỆN THOẠI NỔI BẬT -->
<div class="container">
    <div class="featured-section">
        <div class="featured-header"><h2>ĐIỆN THOẠI NỔI BẬT</h2><div class="featured-tabs"><button class="f-tab active" onclick="filterFeatured('iphone',this)">APPLE</button><button class="f-tab" onclick="filterFeatured('oppo',this)">OPPO</button></div></div>
        <div class="featured-grid">
            <div class="featured-banner"><div class="featured-banner-bg"><img src="images/banneriphone.jpg" alt="Featured" id="featuredImg"><div class="featured-banner-text"><span>PDTSHOP</span><h3 id="featuredBrand">iPHONE</h3></div></div></div>
            <div class="featured-products">
                <?php while($fp=mysqli_fetch_assoc($res_iphone)): ?>
                <div class="featured-card" data-cat="iphone"><a href="product_detail.php?id=<?php echo $fp['id']; ?>"><div class="featured-card-img"><?php if(!empty($fp['image'])): ?><img src="images/<?php echo $fp['image']; ?>" alt=""><?php else: ?><div class="no-image">📷</div><?php endif; ?></div><p class="featured-name"><?php echo $fp['name']; ?></p><p class="featured-price"><?php echo number_format($fp['sale_price']??$fp['price']); ?>đ</p></a><a href="add_to_cart.php?id=<?php echo $fp['id']; ?>" class="featured-cart"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6"/></svg></a></div>
                <?php endwhile; ?>
                <?php while($fp2=mysqli_fetch_assoc($res_oppo)): ?>
                <div class="featured-card" data-cat="oppo" style="display:none"><a href="product_detail.php?id=<?php echo $fp2['id']; ?>"><div class="featured-card-img"><?php if(!empty($fp2['image'])): ?><img src="images/<?php echo $fp2['image']; ?>" alt=""><?php else: ?><div class="no-image">📷</div><?php endif; ?></div><p class="featured-name"><?php echo $fp2['name']; ?></p><p class="featured-price"><?php echo number_format($fp2['sale_price']??$fp2['price']); ?>đ</p></a><a href="add_to_cart.php?id=<?php echo $fp2['id']; ?>" class="featured-cart"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6"/></svg></a></div>
                <?php endwhile; ?>
            </div>
        </div>
    </div>
</div>

<!-- INNOYO -->
<div class="container"><div class="featured-section"><div class="featured-header"><h2>INNOYO</h2><a href="product/innoyo.php" class="f-tab active" style="text-decoration:none">INNOYO</a></div><div class="featured-grid"><div class="featured-banner"><div class="featured-banner-bg" style="background:#f0f0f0"><img src="images/innoyo.png" alt="INNOYO" style="object-fit:contain;padding:20px"><div class="featured-banner-text"><span>PDTSHOP</span><h3>INNOYO</h3></div></div></div><div class="featured-products"><?php if(mysqli_num_rows($res_innoyo)>0): ?><?php while($in=mysqli_fetch_assoc($res_innoyo)): ?><div class="featured-card"><a href="product_detail.php?id=<?php echo $in['id']; ?>"><div class="featured-card-img"><?php if(!empty($in['image'])): ?><img src="images/<?php echo $in['image']; ?>" alt=""><?php else: ?><div class="no-image">📷</div><?php endif; ?></div><p class="featured-name"><?php echo $in['name']; ?></p><p class="featured-price"><?php echo number_format($in['sale_price']??$in['price']); ?>đ</p></a><a href="add_to_cart.php?id=<?php echo $in['id']; ?>" class="featured-cart"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6"/></svg></a></div><?php endwhile; ?><?php else: ?><div style="grid-column:1/-1;padding:60px;text-align:center;color:#888"><p>Chưa có sản phẩm INNOYO</p></div><?php endif; ?></div></div><div style="text-align:center;margin-top:20px;padding-bottom:10px"><a href="product/innoyo.php" class="btn-add-new" style="display:inline-block;padding:12px 40px">Xem tất cả INNOYO →</a></div></div></div>

<!-- ROBOROCK -->
<div class="container"><div class="featured-section"><div class="featured-header"><h2>ROBOROCK</h2><a href="product/roborock.php" class="f-tab active" style="text-decoration:none">ROBOROCK</a></div><div class="featured-grid"><div class="featured-banner"><div class="featured-banner-bg" style="background:#1a1a1a"><img src="images/roborock.jpg" alt="Roborock" style="object-fit:contain;padding:20px;filter:brightness(.9)"><div class="featured-banner-text"><span style="color:rgba(255,255,255,.5)">PDTSHOP</span><h3 style="color:rgba(255,255,255,.15)">ROBOROCK</h3></div></div></div><div class="featured-products"><?php if(mysqli_num_rows($res_roborock)>0): ?><?php while($rb=mysqli_fetch_assoc($res_roborock)): ?><div class="featured-card"><a href="product_detail.php?id=<?php echo $rb['id']; ?>"><div class="featured-card-img"><?php if(!empty($rb['image'])): ?><img src="images/<?php echo $rb['image']; ?>" alt=""><?php else: ?><div class="no-image">📷</div><?php endif; ?></div><p class="featured-name"><?php echo $rb['name']; ?></p><p class="featured-price"><?php echo number_format($rb['sale_price']??$rb['price']); ?>đ</p></a><a href="add_to_cart.php?id=<?php echo $rb['id']; ?>" class="featured-cart"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6"/></svg></a></div><?php endwhile; ?><?php else: ?><div style="grid-column:1/-1;padding:60px;text-align:center;color:#888"><p>Chưa có sản phẩm Roborock</p></div><?php endif; ?></div></div><div style="text-align:center;margin-top:20px;padding-bottom:10px"><a href="product/roborock.php" class="btn-add-new" style="display:inline-block;padding:12px 40px">Xem tất cả Roborock →</a></div></div></div>

<!-- DJI -->
<div class="container"><div class="featured-section"><div class="featured-header"><h2>CAMERA CAO CẤP</h2><div class="featured-tabs"><button class="f-tab active" onclick="filterDji('action',this)">Action Camera & Gimbal</button><button class="f-tab" onclick="filterDji('security',this)">Camera an ninh</button><button class="f-tab" onclick="filterDji('drone',this)">Drones</button></div></div><div class="featured-grid"><div class="featured-banner"><div class="featured-banner-bg" style="background:#e8e8e8"><img src="images/cammeracaocap.jpg" alt="DJI" id="djiBannerImg" style="object-fit:contain;padding:20px"><div class="featured-banner-text"><span>PDTSHOP</span><h3 id="djiBannerBrand">DJI</h3></div></div></div><div class="featured-products"><?php while($d=mysqli_fetch_assoc($dji_action)): ?><div class="featured-card" data-dji="action"><a href="product_detail.php?id=<?php echo $d['id']; ?>"><div class="featured-card-img"><?php if(!empty($d['image'])): ?><img src="images/<?php echo $d['image']; ?>" alt=""><?php else: ?><div class="no-image">📷</div><?php endif; ?></div><p class="featured-name"><?php echo $d['name']; ?></p><p class="featured-price"><?php echo number_format($d['sale_price']??$d['price']); ?>đ</p></a><a href="add_to_cart.php?id=<?php echo $d['id']; ?>" class="featured-cart"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6"/></svg></a></div><?php endwhile; ?><?php while($d2=mysqli_fetch_assoc($dji_security)): ?><div class="featured-card" data-dji="security" style="display:none"><a href="product_detail.php?id=<?php echo $d2['id']; ?>"><div class="featured-card-img"><?php if(!empty($d2['image'])): ?><img src="images/<?php echo $d2['image']; ?>" alt=""><?php else: ?><div class="no-image">📷</div><?php endif; ?></div><p class="featured-name"><?php echo $d2['name']; ?></p><p class="featured-price"><?php echo number_format($d2['sale_price']??$d2['price']); ?>đ</p></a><a href="add_to_cart.php?id=<?php echo $d2['id']; ?>" class="featured-cart"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6"/></svg></a></div><?php endwhile; ?><?php while($d3=mysqli_fetch_assoc($dji_drone)): ?><div class="featured-card" data-dji="drone" style="display:none"><a href="product_detail.php?id=<?php echo $d3['id']; ?>"><div class="featured-card-img"><?php if(!empty($d3['image'])): ?><img src="images/<?php echo $d3['image']; ?>" alt=""><?php else: ?><div class="no-image">📷</div><?php endif; ?></div><p class="featured-name"><?php echo $d3['name']; ?></p><p class="featured-price"><?php echo number_format($d3['sale_price']??$d3['price']); ?>đ</p></a><a href="add_to_cart.php?id=<?php echo $d3['id']; ?>" class="featured-cart"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6"/></svg></a></div><?php endwhile; ?></div></div><div style="text-align:center;margin-top:20px;padding-bottom:10px"><a href="product/dji.php" class="btn-add-new" style="display:inline-block;padding:12px 40px">Xem tất cả →</a></div></div></div>

<!-- TAI NGHE -->
<div class="container"><div class="featured-section"><div class="featured-header"><h2>TAI NGHE BLUETOOTH</h2><div class="featured-tabs"><button class="f-tab active" onclick="filterShokz('shokz',this)">SHOKZ</button><button class="f-tab" onclick="filterShokz('oppo_ear',this)">OPPO</button><button class="f-tab" onclick="filterShokz('inno_ear',this)">APPLE</button><button class="f-tab" onclick="filterShokz('other',this)">Khác</button></div></div><div class="featured-grid"><div class="featured-banner"><div class="featured-banner-bg" style="background:#f5f5f5"><img src="images/tainghe.jpg" alt="SHOKZ" id="shokzBannerImg" style="object-fit:contain;padding:20px"><div class="featured-banner-text"><span>PDTSHOP</span><h3 id="shokzBannerBrand" style="color:rgba(0,0,0,.1)">SHOKZ</h3></div></div></div><div class="featured-products"><?php while($s=mysqli_fetch_assoc($shokz_shokz)): ?><div class="featured-card" data-shokz="shokz"><a href="product_detail.php?id=<?php echo $s['id']; ?>"><div class="featured-card-img"><?php if(!empty($s['image'])): ?><img src="images/<?php echo $s['image']; ?>" alt=""><?php else: ?><div class="no-image">📷</div><?php endif; ?></div><p class="featured-name"><?php echo $s['name']; ?></p><p class="featured-price"><?php echo number_format($s['sale_price']??$s['price']); ?>đ</p></a><a href="add_to_cart.php?id=<?php echo $s['id']; ?>" class="featured-cart"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6"/></svg></a></div><?php endwhile; ?><?php while($s2=mysqli_fetch_assoc($shokz_oppo_ear)): ?><div class="featured-card" data-shokz="oppo_ear" style="display:none"><a href="product_detail.php?id=<?php echo $s2['id']; ?>"><div class="featured-card-img"><?php if(!empty($s2['image'])): ?><img src="images/<?php echo $s2['image']; ?>" alt=""><?php else: ?><div class="no-image">📷</div><?php endif; ?></div><p class="featured-name"><?php echo $s2['name']; ?></p><p class="featured-price"><?php echo number_format($s2['sale_price']??$s2['price']); ?>đ</p></a><a href="add_to_cart.php?id=<?php echo $s2['id']; ?>" class="featured-cart"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6"/></svg></a></div><?php endwhile; ?><?php while($s3=mysqli_fetch_assoc($shokz_inno_ear)): ?><div class="featured-card" data-shokz="inno_ear" style="display:none"><a href="product_detail.php?id=<?php echo $s3['id']; ?>"><div class="featured-card-img"><?php if(!empty($s3['image'])): ?><img src="images/<?php echo $s3['image']; ?>" alt=""><?php else: ?><div class="no-image">📷</div><?php endif; ?></div><p class="featured-name"><?php echo $s3['name']; ?></p><p class="featured-price"><?php echo number_format($s3['sale_price']??$s3['price']); ?>đ</p></a><a href="add_to_cart.php?id=<?php echo $s3['id']; ?>" class="featured-cart"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6"/></svg></a></div><?php endwhile; ?><?php while($s4=mysqli_fetch_assoc($shokz_other)): ?><div class="featured-card" data-shokz="other" style="display:none"><a href="product_detail.php?id=<?php echo $s4['id']; ?>"><div class="featured-card-img"><?php if(!empty($s4['image'])): ?><img src="images/<?php echo $s4['image']; ?>" alt=""><?php else: ?><div class="no-image">📷</div><?php endif; ?></div><p class="featured-name"><?php echo $s4['name']; ?></p><p class="featured-price"><?php echo number_format($s4['sale_price']??$s4['price']); ?>đ</p></a><a href="add_to_cart.php?id=<?php echo $s4['id']; ?>" class="featured-cart"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6"/></svg></a></div><?php endwhile; ?></div></div><div style="text-align:center;margin-top:20px;padding-bottom:10px"><a href="product/shokz.php" class="btn-add-new" style="display:inline-block;padding:12px 40px">Xem tất cả tai nghe →</a></div></div></div>

<!-- ===== TIN TỨC CÔNG NGHỆ ===== -->
<?php if(mysqli_num_rows($latest_posts) > 0): ?>
<div class="container" style="margin-top:20px">
    <div class="section-header">
        <h2>📰 TIN TỨC CÔNG NGHỆ</h2>
        <a href="tin-tuc.php" class="btn-add-new">Xem tất cả →</a>
    </div>
    <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:20px;padding-bottom:60px">
        <?php while($np=mysqli_fetch_assoc($latest_posts)): ?>
        <a href="tin-tuc-detail.php?slug=<?php echo urlencode($np['slug']); ?>" style="background:white;border-radius:12px;overflow:hidden;border:1.5px solid #f0f0f0;text-decoration:none;display:block;transition:all .25s" onmouseover="this.style.transform='translateY(-4px)';this.style.boxShadow='0 8px 28px rgba(0,0,0,.1)';this.style.borderColor='#e8192c'" onmouseout="this.style.transform='';this.style.boxShadow='';this.style.borderColor='#f0f0f0'">
            <div style="width:100%;aspect-ratio:16/9;overflow:hidden;background:#f5f5f5">
                <?php if(!empty($np['thumbnail'])): ?>
                <img src="<?php echo htmlspecialchars($np['thumbnail']); ?>" alt="" style="width:100%;height:100%;object-fit:cover;transition:transform .35s" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform=''">
                <?php else: ?>
                <div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;font-size:2.5rem;color:#ccc">📰</div>
                <?php endif; ?>
            </div>
            <div style="padding:16px">
                <div style="font-size:.72rem;font-weight:700;color:#e8192c;text-transform:uppercase;letter-spacing:.5px;margin-bottom:8px"><?php echo htmlspecialchars($np['category']); ?></div>
                <div style="font-size:.92rem;font-weight:700;color:#111;line-height:1.5;margin-bottom:8px;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden"><?php echo htmlspecialchars($np['title']); ?></div>
                <div style="font-size:.78rem;color:#888;line-height:1.6;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden"><?php echo htmlspecialchars($np['summary']); ?></div>
                <div style="font-size:.75rem;color:#aaa;margin-top:10px"><?php echo date('d/m/Y',strtotime($np['created_at'])); ?></div>
            </div>
        </a>
        <?php endwhile; ?>
    </div>
</div>
<?php endif; ?>

<script>
function filterFeatured(cat,btn){btn.closest('.featured-tabs').querySelectorAll('.f-tab').forEach(t=>t.classList.remove('active'));btn.classList.add('active');document.querySelectorAll('[data-cat]').forEach(c=>{c.style.display=c.dataset.cat===cat?'':'none';});const imgs={iphone:'Iphone17promax.jpg',oppo:'oppo.png'};const brands={iphone:'iPHONE',oppo:'OPPO'};document.getElementById('featuredImg').src='images/'+imgs[cat];document.getElementById('featuredBrand').textContent=brands[cat];}
function filterDji(tab,btn){btn.closest('.featured-tabs').querySelectorAll('.f-tab').forEach(t=>t.classList.remove('active'));btn.classList.add('active');document.querySelectorAll('[data-dji]').forEach(c=>{c.style.display=c.dataset.dji===tab?'':'none';});const brands={action:'DJI CAM',security:'DJI SEC',drone:'DJI DRONE'};document.getElementById('djiBannerBrand').textContent=brands[tab];}
function filterShokz(tab,btn){btn.closest('.featured-tabs').querySelectorAll('.f-tab').forEach(t=>t.classList.remove('active'));btn.classList.add('active');document.querySelectorAll('[data-shokz]').forEach(c=>{c.style.display=c.dataset.shokz===tab?'':'none';});const brands={shokz:'SHOKZ',oppo_ear:'OPPO',inno_ear:'INNOYO',other:'TAI NGHE'};document.getElementById('shokzBannerBrand').textContent=brands[tab];}
</script>

<?php include 'footer.php'; ?>
</body>
</html>