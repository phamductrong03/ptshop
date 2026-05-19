<div class="admin-sidebar">
    <div class="sidebar-logo">
        <span>PDT<em>SHOP</em></span>
        <small>ADMIN</small>
    </div>
    <nav class="sidebar-nav">
        <a href="index.php" class="<?php echo basename($_SERVER['PHP_SELF'])=='index.php'?'active':''; ?>">
            📊 Dashboard
        </a>
        <a href="products.php" class="<?php echo basename($_SERVER['PHP_SELF'])=='products.php'?'active':''; ?>">
            📦 Sản phẩm
        </a>
        <a href="add_product.php" class="<?php echo basename($_SERVER['PHP_SELF'])=='add_product.php'?'active':''; ?>">
            ➕ Thêm sản phẩm
        </a>
        <a href="categories.php" class="<?php echo basename($_SERVER['PHP_SELF'])=='categories.php'?'active':''; ?>">
            🏷 Danh mục
        </a>
        <a href="users.php" class="<?php echo basename($_SERVER['PHP_SELF'])=='users.php'?'active':''; ?>">
            👤 Khách hàng
        </a>
        <a href="orders.php" class="<?php echo basename($_SERVER['PHP_SELF'])=='orders.php'?'active':''; ?>">
            🛒 Đơn hàng
        </a>
        <a href="posts.php" class="<?php echo in_array(basename($_SERVER['PHP_SELF']),['posts.php','add_post.php','edit_post.php'])?'active':''; ?>">
            📰 Bài viết
        </a>
        <a href="add_post.php" class="<?php echo basename($_SERVER['PHP_SELF'])=='add_post.php'?'active':''; ?>" style="padding-left:32px;font-size:.85rem">
            ✍️ Thêm bài viết
        </a>
        <div class="sidebar-divider"></div>
        <a href="../index.php" target="_blank">🌐 Xem website</a>
        <a href="../logout.php" class="logout-link">🚪 Đăng xuất</a>
    </nav>
</div>