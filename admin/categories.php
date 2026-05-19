<?php
require_once("auth.php");
require_once("../config/database.php");

$cats = mysqli_query($conn, "SELECT c.*, COUNT(p.id) as product_count FROM categories c LEFT JOIN products p ON c.id = p.category_id GROUP BY c.id ORDER BY c.name");
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Danh mục - Admin</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body>

<?php include 'sidebar.php'; ?>

<div class="admin-main">
    <?php include 'topbar.php'; ?>
    <div class="admin-content">
        <div class="page-header">
            <h1 class="admin-page-title">Quản lý danh mục</h1>
        </div>

        <div class="admin-card">
        
            <table class="admin-table">
                <thead>
                    <tr><th>#</th><th>Tên danh mục</th><th>Số sản phẩm</th></tr>
                </thead>
                <tbody>
                    <?php while($c = mysqli_fetch_assoc($cats)): ?>
                    <tr>
                        <td>#<?php echo $c['id']; ?></td>
                        <td><strong><?php echo htmlspecialchars($c['name']); ?></strong></td>
                        <td><span class="count-badge"><?php echo $c['product_count']; ?></span></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>