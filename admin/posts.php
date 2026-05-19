<?php
require_once("auth.php");
require_once("../config/database.php");

if(isset($_GET['delete'])) {
    $del = (int)$_GET['delete'];
    mysqli_query($conn, "DELETE FROM posts WHERE id=$del");
    header("Location: posts.php"); exit;
}

$posts = mysqli_query($conn, "SELECT * FROM posts ORDER BY created_at DESC");
?>
<!DOCTYPE html><html lang="vi"><head><meta charset="UTF-8"><title>Quản lý bài viết</title><link rel="stylesheet" href="admin.css"></head><body>
<?php include 'sidebar.php'; ?>
<div class="admin-main">
<?php include 'topbar.php'; ?>
<div class="admin-content">
<div class="page-header">
    <h1 class="admin-page-title">📰 Quản lý bài viết</h1>
    <a href="add_post.php" class="btn-admin-primary" style="text-decoration:none;padding:10px 20px;border-radius:8px">+ Thêm bài viết</a>
</div>
<div class="admin-card" style="padding:0;overflow:hidden">
<table style="width:100%;border-collapse:collapse;font-size:.88rem">
    <thead style="background:#f8f8f8">
        <tr>
            <th style="padding:14px 16px;text-align:left;font-weight:700;color:#555">Ảnh</th>
            <th style="padding:14px 16px;text-align:left;font-weight:700;color:#555">Tiêu đề</th>
            <th style="padding:14px 16px;text-align:left;font-weight:700;color:#555">Danh mục</th>
            <th style="padding:14px 16px;text-align:left;font-weight:700;color:#555">Ngày đăng</th>
            <th style="padding:14px 16px;text-align:center;font-weight:700;color:#555">Thao tác</th>
        </tr>
    </thead>
    <tbody>
    <?php if(mysqli_num_rows($posts) > 0): ?>
    <?php while($p = mysqli_fetch_assoc($posts)): ?>
    <tr style="border-bottom:1px solid #f5f5f5">
        <td style="padding:12px 16px">
            <?php if(!empty($p['thumbnail'])): ?>
            <img src="../<?php echo htmlspecialchars($p['thumbnail']); ?>" style="width:64px;height:48px;object-fit:cover;border-radius:6px">
            <?php else: ?>
            <div style="width:64px;height:48px;background:#f5f5f5;border-radius:6px;display:flex;align-items:center;justify-content:center;font-size:1.2rem">📰</div>
            <?php endif; ?>
        </td>
        <td style="padding:12px 16px;max-width:320px">
            <div style="font-weight:600;color:#111;margin-bottom:4px"><?php echo htmlspecialchars($p['title']); ?></div>
            <div style="font-size:.78rem;color:#aaa"><?php echo htmlspecialchars(substr($p['summary'],0,60)).(strlen($p['summary'])>60?'...':''); ?></div>
        </td>
        <td style="padding:12px 16px"><span style="background:#fff0f0;color:#e8192c;padding:3px 10px;border-radius:20px;font-size:.78rem;font-weight:600"><?php echo htmlspecialchars($p['category']); ?></span></td>
        <td style="padding:12px 16px;color:#888"><?php echo date('d/m/Y', strtotime($p['created_at'])); ?></td>
        <td style="padding:12px 16px;text-align:center">
            <a href="../tin-tuc-detail.php?slug=<?php echo urlencode($p['slug']); ?>" target="_blank" style="color:#2563eb;font-size:.82rem;font-weight:600;margin-right:12px">👁 Xem</a>
            <a href="edit_post.php?id=<?php echo $p['id']; ?>" style="color:#16a34a;font-size:.82rem;font-weight:600;margin-right:12px">✏️ Sửa</a>
            <a href="?delete=<?php echo $p['id']; ?>" onclick="return confirm('Xóa bài viết này?')" style="color:#e8192c;font-size:.82rem;font-weight:600">🗑 Xóa</a>
        </td>
    </tr>
    <?php endwhile; ?>
    <?php else: ?>
    <tr><td colspan="5" style="padding:60px;text-align:center;color:#888">Chưa có bài viết nào. <a href="add_post.php" style="color:#e8192c;font-weight:600">Thêm bài viết →</a></td></tr>
    <?php endif; ?>
    </tbody>
</table>
</div>
</div>
</div>
</body></html>