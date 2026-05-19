<?php
require_once("auth.php");
require_once("../config/database.php");

// Thống kê
$total_products = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM products"))['c'];
$total_users    = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM users WHERE role != 'admin'"))['c'];
$total_orders   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM orders"))['c'];
$total_cats     = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM categories"))['c'];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - PDTSHOP</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body>

<?php include 'sidebar.php'; ?>

<div class="admin-main">
    <?php include 'topbar.php'; ?>

    <div class="admin-content">
        <h1 class="admin-page-title">Dashboard</h1>

        <!-- Thống kê -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon" style="background:#fff0f0">📦</div>
                <div class="stat-info">
                    <p class="stat-num"><?php echo number_format($total_products); ?></p>
                    <p class="stat-label">Sản phẩm</p>
                </div>
                <a href="products.php" class="stat-link">Quản lý →</a>
            </div>
            <div class="stat-card">
                <div class="stat-icon" style="background:#f0f7ff">👤</div>
                <div class="stat-info">
                    <p class="stat-num"><?php echo number_format($total_users); ?></p>
                    <p class="stat-label">Khách hàng</p>
                </div>
                <a href="users.php" class="stat-link">Quản lý →</a>
            </div>
            <div class="stat-card">
                <div class="stat-icon" style="background:#f0fff4">🛒</div>
                <div class="stat-info">
                    <p class="stat-num"><?php echo number_format($total_orders); ?></p>
                    <p class="stat-label">Đơn hàng</p>
                </div>
                <a href="orders.php" class="stat-link">Quản lý →</a>
            </div>
            <div class="stat-card">
                <div class="stat-icon" style="background:#fffbf0">🏷</div>
                <div class="stat-info">
                    <p class="stat-num"><?php echo number_format($total_cats); ?></p>
                    <p class="stat-label">Danh mục</p>
                </div>
                <a href="categories.php" class="stat-link">Quản lý →</a>
            </div>
        </div>

        <!-- Sản phẩm mới nhất -->
        <div class="admin-card">
            <div class="admin-card-header">
                <h2>Sản phẩm mới nhất</h2>
                <a href="products.php" class="btn-admin-sm">Xem tất cả</a>
            </div>
            <table class="admin-table">
                <thead>
                    <tr><th>#</th><th>Ảnh</th><th>Tên sản phẩm</th><th>Giá</th><th>Tồn kho</th><th>Thao tác</th></tr>
                </thead>
                <tbody>
                    <?php
                    $recent = mysqli_query($conn, "SELECT * FROM products ORDER BY created_at DESC LIMIT 5");
                    while($p = mysqli_fetch_assoc($recent)):
                    ?>
                    <tr>
                        <td>#<?php echo $p['id']; ?></td>
                        <td>
                            <?php if(!empty($p['image'])): ?>
                                <img src="../images/<?php echo $p['image']; ?>" class="table-thumb">
                            <?php else: ?>
                                <div class="table-thumb-empty">📷</div>
                            <?php endif; ?>
                        </td>
                        <td><?php echo $p['name']; ?></td>
                        <td class="price-red"><?php echo number_format($p['price']); ?>đ</td>
                        <td><?php echo $p['stock']; ?></td>
                        <td>
                            <a href="edit_product.php?id=<?php echo $p['id']; ?>" class="btn-edit">Sửa</a>
                            <a href="delete_product.php?id=<?php echo $p['id']; ?>" class="btn-del" onclick="return confirm('Xóa sản phẩm này?')">Xóa</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <!-- Khách hàng mới nhất -->
        <div class="admin-card" style="margin-top:24px">
            <div class="admin-card-header">
                <h2>Khách hàng mới nhất</h2>
                <a href="users.php" class="btn-admin-sm">Xem tất cả</a>
            </div>
            <table class="admin-table">
                <thead>
                    <tr><th>#</th><th>Tên</th><th>Email</th><th>Ngày đăng ký</th></tr>
                </thead>
                <tbody>
                    <?php
                    $recent_users = mysqli_query($conn, "SELECT * FROM users WHERE role != 'admin' ORDER BY created_at DESC LIMIT 5");
                    while($u = mysqli_fetch_assoc($recent_users)):
                    ?>
                    <tr>
                        <td>#<?php echo $u['id']; ?></td>
                        <td><?php echo $u['name']; ?></td>
                        <td><?php echo $u['email']; ?></td>
                        <td><?php echo date('d/m/Y', strtotime($u['created_at'])); ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>