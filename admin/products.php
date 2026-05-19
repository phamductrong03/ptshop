<?php
require_once("auth.php");
require_once("../config/database.php");

// Tìm kiếm
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
$where  = $search ? "WHERE p.name LIKE '%$search%'" : '';

$products = mysqli_query($conn, "SELECT p.*, c.name as cat_name FROM products p LEFT JOIN categories c ON p.category_id = c.id $where ORDER BY p.created_at DESC");
$total    = mysqli_num_rows($products);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý sản phẩm - Admin PDTSHOP</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body>

<?php include 'sidebar.php'; ?>

<div class="admin-main">
    <?php include 'topbar.php'; ?>

    <div class="admin-content">
        <div class="page-header">
            <h1 class="admin-page-title">Quản lý sản phẩm <span class="count-badge"><?php echo $total; ?></span></h1>
            <a href="add_product.php" class="btn-admin-primary">+ Thêm sản phẩm</a>
        </div>

        <!-- Tìm kiếm -->
        <form method="GET" class="search-bar">
            <input type="text" name="search" placeholder="Tìm sản phẩm..." value="<?php echo htmlspecialchars($search); ?>">
            <button type="submit">🔍 Tìm</button>
            <?php if($search): ?><a href="products.php" class="btn-clear-search">✕ Xóa</a><?php endif; ?>
        </form>

        <div class="admin-card">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Ảnh</th>
                        <th>Tên sản phẩm</th>
                        <th>Danh mục</th>
                        <th>Giá</th>
                        <th>Tồn kho</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($p = mysqli_fetch_assoc($products)): ?>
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
                        <td><span class="cat-badge"><?php echo $p['cat_name'] ?? '-'; ?></span></td>
                        <td class="price-red"><?php echo number_format($p['price']); ?>đ</td>
                        <td>
                            <span class="<?php echo $p['stock'] > 0 ? 'stock-in' : 'stock-out'; ?>">
                                <?php echo $p['stock'] > 0 ? $p['stock'] : 'Hết hàng'; ?>
                            </span>
                        </td>
                        <td>
                            <a href="edit_product.php?id=<?php echo $p['id']; ?>" class="btn-edit">✏️ Sửa</a>
                            <a href="delete_product.php?id=<?php echo $p['id']; ?>" class="btn-del" onclick="return confirm('Xóa sản phẩm \'<?php echo addslashes($p['name']); ?>\'?')">🗑 Xóa</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                    <?php if($total == 0): ?>
                    <tr><td colspan="7" style="text-align:center; padding:40px; color:#888">Không tìm thấy sản phẩm nào</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>