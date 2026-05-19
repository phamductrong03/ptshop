<?php
include("config/database.php");

$keyword = isset($_GET['keyword']) ? trim($_GET['keyword']) : '';
$results = [];
$total   = 0;

if(!empty($keyword)) {
    $kw  = mysqli_real_escape_string($conn, $keyword);
    $sql = "SELECT p.*, c.name as category_name 
            FROM products p 
            LEFT JOIN categories c ON p.category_id = c.id
            WHERE p.name LIKE '%$kw%' 
               OR p.description LIKE '%$kw%'
               OR c.name LIKE '%$kw%'
            ORDER BY p.name ASC";
    $result = mysqli_query($conn, $sql);
    $total  = mysqli_num_rows($result);
    while($row = mysqli_fetch_assoc($result)) {
        $results[] = $row;
    }
}
?>

<?php include 'header.php'; ?>

<div class="container">
    <div class="search-wrap">

        <!-- Thanh tìm kiếm lớn -->
        

        <?php if(!empty($keyword)): ?>

            <!-- Kết quả -->
            <div class="search-result-header">
                <?php if($total > 0): ?>
                    <p>Tìm thấy <strong><?php echo $total; ?></strong> sản phẩm cho từ khóa "<strong><?php echo htmlspecialchars($keyword); ?></strong>"</p>
                <?php else: ?>
                    <p>Không tìm thấy sản phẩm nào cho "<strong><?php echo htmlspecialchars($keyword); ?></strong>"</p>
                <?php endif; ?>
            </div>

            <?php if($total > 0): ?>
                <div class="product-grid">
                    <?php foreach($results as $row): ?>
                        <div class="product-card">
                            <a href="product_detail.php?id=<?php echo $row['id']; ?>">
                                <div class="product-img-wrap">
                                    <?php if(!empty($row['image'])): ?>
                                        <img src="images/<?php echo $row['image']; ?>" alt="<?php echo $row['name']; ?>">
                                    <?php else: ?>
                                        <div class="no-image">📷</div>
                                    <?php endif; ?>
                                </div>
                                <div class="product-info">
                                    <?php if($row['category_name']): ?>
                                        <span class="search-cat-tag"><?php echo $row['category_name']; ?></span>
                                    <?php endif; ?>
                                    <h3 class="product-name"><?php echo $row['name']; ?></h3>
                                    <p class="product-price"><?php echo number_format($row['price']); ?>đ</p>
                                </div>
                            </a>
                            <div class="product-actions">
                                <a href="delete_product.php?id=<?php echo $row['id']; ?>" class="btn-delete" onclick="return confirm('Xóa sản phẩm này?')">🗑</a>
                                <a href="add_to_cart.php?id=<?php echo $row['id']; ?>" class="btn-cart">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                        <circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/>
                                        <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
                                    </svg>
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

            <?php else: ?>
                <!-- Không có kết quả -->
                <div class="search-empty">
                    <div class="search-empty-icon">🔍</div>
                    <h3>Không tìm thấy sản phẩm</h3>
                    <p>Thử tìm với từ khóa khác hoặc xem tất cả sản phẩm bên dưới</p>
                    <a href="index.php" class="btn-shop-now">Xem tất cả sản phẩm →</a>
                </div>
            <?php endif; ?>

        <?php else: ?>
            <!-- Chưa nhập từ khóa -->
            <div class="search-empty">
                <div class="search-empty-icon">🔍</div>
                <h3>Nhập từ khóa để tìm kiếm</h3>
                <p>Tìm kiếm theo tên sản phẩm, danh mục...</p>
                <a href="index.php" class="btn-shop-now">Xem tất cả sản phẩm →</a>
            </div>
        <?php endif; ?>

    </div>
</div>
<?php include 'footer.php'; ?>
</body>
</html>