<?php
require_once("auth.php");
require_once("../config/database.php");

$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
$where  = $search ? "AND (name LIKE '%$search%' OR email LIKE '%$search%')" : '';
$users  = mysqli_query($conn, "SELECT * FROM users WHERE role != 'admin' $where ORDER BY created_at DESC");
$total  = mysqli_num_rows($users);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Khách hàng - Admin</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body>

<?php include 'sidebar.php'; ?>

<div class="admin-main">
    <?php include 'topbar.php'; ?>
    <div class="admin-content">
        <div class="page-header">
            <h1 class="admin-page-title">Khách hàng <span class="count-badge"><?php echo $total; ?></span></h1>
        </div>

        <form method="GET" class="search-bar">
            <input type="text" name="search" placeholder="Tìm theo tên hoặc email..." value="<?php echo htmlspecialchars($search); ?>">
            <button type="submit">🔍 Tìm</button>
            <?php if($search): ?><a href="users.php" class="btn-clear-search">✕ Xóa</a><?php endif; ?>
        </form>

        <div class="admin-card">
            <table class="admin-table">
                <thead>
                    <tr><th>#</th><th>Họ tên</th><th>Email</th><th>Ngày đăng ký</th><th>Trạng thái</th></tr>
                </thead>
                <tbody>
                    <?php while($u = mysqli_fetch_assoc($users)): ?>
                    <tr>
                        <td>#<?php echo $u['id']; ?></td>
                        <td>
                            <div class="user-avatar"><?php echo mb_substr($u['name'], 0, 1); ?></div>
                            <?php echo htmlspecialchars($u['name']); ?>
                        </td>
                        <td><?php echo htmlspecialchars($u['email']); ?></td>
                        <td><?php echo date('d/m/Y H:i', strtotime($u['created_at'])); ?></td>
                        <td><span class="status-badge active">Hoạt động</span></td>
                    </tr>
                    <?php endwhile; ?>
                    <?php if($total == 0): ?>
                    <tr><td colspan="5" style="text-align:center; padding:40px; color:#888">Không có khách hàng nào</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>