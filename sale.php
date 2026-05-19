<?php
include("config/database.php");

$sort = isset($_GET['sort']) ? $_GET['sort'] : 'newest';
$sort_sql = match($sort) {
    'price_asc'  => 'ORDER BY sale_price ASC',
    'price_desc' => 'ORDER BY sale_price DESC',
    'discount'   => 'ORDER BY (1 - sale_price/price) DESC',
    default      => 'ORDER BY created_at DESC',
};

$products = mysqli_query($conn, "SELECT * FROM products WHERE sale_price IS NOT NULL AND sale_price > 0 $sort_sql");
$total    = mysqli_num_rows($products);
?>
<?php include 'header.php'; ?>

<div class="container">

    <div class="breadcrumb">
        <a href="index.php">Trang chủ</a>
        <span>›</span>
        <span>Ưu đãi mỗi ngày</span>
    </div>

    <!-- Header -->
    <div class="cat-page-header">
        <div class="cat-page-info">
            <h1 class="cat-page-title">🏷 ƯU ĐÃI MỖI NGÀY</h1>
            <p class="cat-page-count"><?php echo $total; ?> sản phẩm đang giảm giá</p>
        </div>
        <div class="cat-sort">
            <label>Sắp xếp:</label>
            <select onchange="window.location='?sort='+this.value">
                <option value="newest"     <?php echo $sort=='newest'    ?'selected':''; ?>>Mới nhất</option>
                <option value="discount"   <?php echo $sort=='discount'  ?'selected':''; ?>>Giảm nhiều nhất</option>
                <option value="price_asc"  <?php echo $sort=='price_asc' ?'selected':''; ?>>Giá thấp → cao</option>
                <option value="price_desc" <?php echo $sort=='price_desc'?'selected':''; ?>>Giá cao → thấp</option>
            </select>
        </div>
    </div>

    <?php if($total > 0): ?>
    <div class="product-grid">
        <?php while($row = mysqli_fetch_assoc($products)):
            $pct = round((1 - $row['sale_price'] / $row['price']) * 100);
        ?>
        <div class="product-card">
            <a href="product_detail.php?id=<?php echo $row['id']; ?>">
                <div style="position:relative">
                    <div class="product-img-wrap">
                        <?php if(!empty($row['image'])): ?>
                            <img src="images/<?php echo $row['image']; ?>" alt="<?php echo $row['name']; ?>">
                        <?php else: ?>
                            <div class="no-image">📷</div>
                        <?php endif; ?>
                    </div>
                    <span style="position:absolute; top:8px; left:8px; background:var(--red); color:white; font-size:0.7rem; font-weight:800; padding:3px 8px; border-radius:50px;">-<?php echo $pct; ?>%</span>
                </div>
                <div class="product-info">
                    <h3 class="product-name"><?php echo $row['name']; ?></h3>
                    <p class="product-price"><?php echo number_format($row['sale_price']); ?>đ</p>
                    <p style="font-size:0.78rem; color:#aaa; text-decoration:line-through; margin-top:2px;"><?php echo number_format($row['price']); ?>đ</p>
                </div>
            </a>
            <div class="product-actions">
                <?php if(isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin'): ?>
                    <a href="delete_product.php?id=<?php echo $row['id']; ?>" class="btn-delete" onclick="return confirm('Xóa sản phẩm này?')">🗑</a>
                <?php else: ?>
                    <span></span>
                <?php endif; ?>
                <a href="add_to_cart.php?id=<?php echo $row['id']; ?>" class="btn-cart">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
                </a>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
    <?php else: ?>
    <div style="text-align:center; padding:80px 20px; background:white; border-radius:20px; border:1px solid #efefef; margin-bottom:40px;">
        <p style="font-size:4rem; margin-bottom:16px">🏷</p>
        <h3 style="font-size:1.4rem; font-weight:800; margin-bottom:10px;">Chưa có ưu đãi nào</h3>
        <p style="color:#888; margin-bottom:24px;">Quay lại sau để xem các chương trình giảm giá!</p>
        <a href="index.php" class="btn-shop-now">← Về trang chủ</a>
    </div>
    <?php endif; ?>

</div>
<?php include 'footer.php'; ?>
</body>
</html>