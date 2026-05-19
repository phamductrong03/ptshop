<?php
// =============================================
// includes/category_page.php
// File này để trong thư mục: ptshop/includes/
// =============================================
include("../config/database.php");

$cat_result = mysqli_query($conn, "SELECT * FROM categories WHERE id = $cat_id LIMIT 1");
$category   = mysqli_fetch_assoc($cat_result);

if(!$category) {
    header("Location: ../index.php");
    exit;
}

$sort     = isset($_GET['sort']) ? $_GET['sort'] : 'newest';
$sort_sql = match($sort) {
    'price_asc'  => 'ORDER BY price ASC',
    'price_desc' => 'ORDER BY price DESC',
    'name'       => 'ORDER BY name ASC',
    default      => 'ORDER BY created_at DESC',
};

$products = mysqli_query($conn, "SELECT * FROM products WHERE category_id = $cat_id $sort_sql");
$total    = mysqli_num_rows($products);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $category['name']; ?> - PDTSHOP</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<?php
if(session_status() === PHP_SESSION_NONE) session_start();
$cart_count = isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0;
?>

<header class="top-header">
    <div class="header-inner">
        <a href="../index.php" class="logo">
            <span class="logo-main">PDTSHOP</span>
            <span class="logo-sub">NIỀM TIN CỦA MỌI NHÀ</span>
        </a>
        <div class="search-box">
            <form action="../search.php" method="GET">
                <input type="text" name="keyword" placeholder="Tìm sản phẩm...">
                <button type="submit">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
                </button>
            </form>
        </div>
        <div class="header-right">
            <a href="tel:0384721981" class="header-btn">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 13a19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 3.6 2.18h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                <span>0384721981</span>
            </a>
            <a href="#" class="header-btn">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
                <span>Cửa hàng</span>
            </a>
            <?php if(isset($_SESSION['user_name'])): ?>
                <a href="../logout.php" class="header-btn">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                    <span><?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
                </a>
            <?php else: ?>
                <a href="../login.php" class="header-btn">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                    <span>Tài khoản</span>
                </a>
            <?php endif; ?>
            <a href="../cart.php" class="header-cart">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
                <span>Giỏ hàng</span>
                <span class="cart-count"><?php echo $cart_count; ?></span>
            </a>
        </div>
    </div>
</header>

<nav class="main-menu">
    <div class="menu-inner">
        <ul>
            <li><a href="iphone.php"   <?php echo $cat_id==4?'style="color:var(--red)"':'';?>>iPhone</a></li>
            <li><a href="dji.php"      <?php echo $cat_id==5?'style="color:var(--red)"':'';?>>DJI</a></li>
            <li><a href="oppo.php"     <?php echo $cat_id==6?'style="color:var(--red)"':'';?>>OPPO</a></li>
            <li><a href="roborock.php" <?php echo $cat_id==7?'style="color:var(--red)"':'';?>>Roborock</a></li>
            <li><a href="innoyo.php"   <?php echo $cat_id==8?'style="color:var(--red)"':'';?>>INNOYO</a></li>
            <li><a href="shokz.php"    <?php echo $cat_id==9?'style="color:var(--red)"':'';?>>SHOKZ</a></li>
           <?php if(isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin'): ?>
            <li><a href="add_product.php" class="menu-add">+ Thêm SP</a></li>
        <?php endif; ?>
        </ul>
    </div>
</nav>

<div class="container">

    <div class="breadcrumb">
        <a href="../index.php">Trang chủ</a>
        <span>›</span>
        <span><?php echo $category['name']; ?></span>
    </div>

    <div class="cat-page-header">
        <div class="cat-page-info">
            <h1 class="cat-page-title"><?php echo strtoupper($category['name']); ?></h1>
            <p class="cat-page-count"><?php echo $total; ?> sản phẩm</p>
        </div>
        <div class="cat-sort">
            <label>Sắp xếp:</label>
            <select onchange="window.location='?sort='+this.value">
                <option value="newest"     <?php echo $sort=='newest'    ?'selected':'';?>>Mới nhất</option>
                <option value="price_asc"  <?php echo $sort=='price_asc' ?'selected':'';?>>Giá thấp → cao</option>
                <option value="price_desc" <?php echo $sort=='price_desc'?'selected':'';?>>Giá cao → thấp</option>
                <option value="name"       <?php echo $sort=='name'      ?'selected':'';?>>Tên A → Z</option>
            </select>
        </div>
    </div>

    <?php if($total > 0): ?>
        <div class="product-grid">
            <?php while($row = mysqli_fetch_assoc($products)): ?>
                <div class="product-card">
                    <a href="../product_detail.php?id=<?php echo $row['id']; ?>">
                        <div class="product-img-wrap">
                            <?php if(!empty($row['image'])): ?>
                                <img src="../images/<?php echo $row['image']; ?>" alt="<?php echo $row['name']; ?>">
                            <?php else: ?>
                                <div class="no-image">📷</div>
                            <?php endif; ?>
                        </div>
                        <div class="product-info">
                            <h3 class="product-name"><?php echo $row['name']; ?></h3>
                            <p class="product-price"><?php echo number_format($row['price']); ?>đ</p>
                        </div>
                    </a>
                    <div class="product-actions">
                        <a href="../delete_product.php?id=<?php echo $row['id']; ?>" class="btn-delete" onclick="return confirm('Xóa sản phẩm này?')">🗑</a>
                        <a href="../add_to_cart.php?id=<?php echo $row['id']; ?>" class="btn-cart">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
                        </a>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <div class="search-empty">
            <div class="search-empty-icon">📦</div>
            <h3>Chưa có sản phẩm</h3>
            <p>Danh mục này chưa có sản phẩm nào.</p>
            <a href="../add_product.php" class="btn-shop-now">+ Thêm sản phẩm</a>
        </div>
    <?php endif; ?>

</div>

</body>
</html>