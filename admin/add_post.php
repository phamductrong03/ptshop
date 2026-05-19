<?php
require_once("auth.php");
require_once("../config/database.php");
$message = "";
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title    = mysqli_real_escape_string($conn, $_POST['title']);
    
    // Tạo slug từ tiêu đề - xử lý tiếng Việt
    $slug = $_POST['title'];
    $slug = preg_replace('/[àáạảãâầấậẩẫăằắặẳẵ]/u', 'a', $slug);
    $slug = preg_replace('/[èéẹẻẽêềếệểễ]/u', 'e', $slug);
    $slug = preg_replace('/[ìíịỉĩ]/u', 'i', $slug);
    $slug = preg_replace('/[òóọỏõôồốộổỗơờớợởỡ]/u', 'o', $slug);
    $slug = preg_replace('/[ùúụủũưừứựửữ]/u', 'u', $slug);
    $slug = preg_replace('/[ỳýỵỷỹ]/u', 'y', $slug);
    $slug = preg_replace('/[đ]/u', 'd', $slug);
    $slug = preg_replace('/[ÀÁẠẢÃÂẦẤẬẨẪĂẰẮẶẲẴ]/u', 'a', $slug);
    $slug = preg_replace('/[ÈÉẸẺẼÊỀẾỆỂỄ]/u', 'e', $slug);
    $slug = preg_replace('/[ÌÍỊỈĨ]/u', 'i', $slug);
    $slug = preg_replace('/[ÒÓỌỎÕÔỒỐỘỔỖƠỜỚỢỞỠ]/u', 'o', $slug);
    $slug = preg_replace('/[ÙÚỤỦŨƯỪỨỰỬỮ]/u', 'u', $slug);
    $slug = preg_replace('/[ỲÝỴỶỸ]/u', 'y', $slug);
    $slug = preg_replace('/[Đ]/u', 'd', $slug);
    $slug = strtolower($slug);
    $slug = preg_replace('/[^a-z0-9\s-]/', '', $slug);
    $slug = preg_replace('/[\s-]+/', '-', trim($slug));
    $slug = $slug . '-' . time();
    $slug = mysqli_real_escape_string($conn, $slug);

    $summary  = mysqli_real_escape_string($conn, $_POST['summary']);
    $content  = mysqli_real_escape_string($conn, $_POST['content']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $thumbnail = "";

    if(!empty($_FILES['thumbnail']['name'])) {
        $fn  = time() . "_" . basename($_FILES['thumbnail']['name']);
        $ext = strtolower(pathinfo($fn, PATHINFO_EXTENSION));
        if(in_array($ext, ['jpg','jpeg','png','webp'])) {
            move_uploaded_file($_FILES['thumbnail']['tmp_name'], "../images/" . $fn);
            $thumbnail = "images/" . $fn;
        }
    }

    $sql = "INSERT INTO posts (title,slug,thumbnail,summary,content,category) VALUES ('$title','$slug','$thumbnail','$summary','$content','$category')";
    if(mysqli_query($conn, $sql)) {
        $message = "success|Đăng bài thành công!";
    } else {
        $message = "error|Lỗi: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Thêm bài viết</title>
<link rel="stylesheet" href="admin.css">
<style>
.form-group textarea{width:100%;padding:12px;border:1.5px solid #e8e8e8;border-radius:10px;font-family:inherit;font-size:.92rem;resize:vertical;outline:none}
.form-group textarea:focus{border-color:#e8192c}
</style>
</head>
<body>
<?php include 'sidebar.php'; ?>
<div class="admin-main">
<?php include 'topbar.php'; ?>
<div class="admin-content">

<div class="page-header">
    <h1 class="admin-page-title">✍️ Thêm bài viết mới</h1>
    <a href="posts.php" class="btn-admin-sm">← Quay lại</a>
</div>

<?php if(!empty($message)):
    [$t,$m] = explode("|", $message, 2); ?>
<div class="alert alert-<?php echo $t; ?>"><?php echo $m; ?></div>
<?php endif; ?>

<div class="admin-card">
<form method="POST" enctype="multipart/form-data" class="admin-form">

    <div class="form-row">
        <div class="form-group">
            <label>Tiêu đề bài viết *</label>
            <input type="text" name="title" required placeholder="Tiêu đề bài viết...">
        </div>
        <div class="form-group">
            <label>Danh mục</label>
            <select name="category">
                <option>Tin tức, thị trường</option>
                <option>Thông tin công nghệ</option>
                <option>Đánh giá, so sánh</option>
                <option>Mẹo công nghệ</option>
                <option>Sự kiện</option>
            </select>
        </div>
    </div>

    <div class="form-group">
        <label>Tóm tắt</label>
        <textarea name="summary" rows="2" placeholder="Mô tả ngắn bài viết..."></textarea>
    </div>

    <div class="form-group">
        <label>Nội dung bài viết *</label>
        <textarea name="content" rows="15" placeholder="Nội dung bài viết..."></textarea>
    </div>

    <div class="form-group">
        <label>Ảnh thumbnail</label>
        <div class="upload-area" onclick="document.getElementById('thumbInput').click()" style="max-width:400px">
            <input type="file" id="thumbInput" name="thumbnail" accept="image/*" style="display:none">
            <div id="thumbPlaceholder"><p>📷 Click để chọn ảnh bìa</p><small>JPG, PNG, WEBP</small></div>
            <img id="thumbPreview" style="display:none;max-height:180px;border-radius:8px">
        </div>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn-admin-primary">📝 Đăng bài viết</button>
        <a href="posts.php" class="btn-admin-cancel">Hủy</a>
    </div>
</form>
</div>
</div>
</div>

<script>
document.getElementById('thumbInput').addEventListener('change', function(e) {
    const f = e.target.files[0];
    if(f) {
        const r = new FileReader();
        r.onload = ev => {
            document.getElementById('thumbPreview').src = ev.target.result;
            document.getElementById('thumbPreview').style.display = 'block';
            document.getElementById('thumbPlaceholder').style.display = 'none';
        };
        r.readAsDataURL(f);
    }
});
</script>
</body>
</html>