<?php
require_once("auth.php");
require_once("../config/database.php");
$id = (int)$_GET['id'];
$post = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM posts WHERE id=$id"));
if(!$post) { header("Location: posts.php"); exit; }
$message = "";
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title    = mysqli_real_escape_string($conn, $_POST['title']);
    $summary  = mysqli_real_escape_string($conn, $_POST['summary']);
    $content  = mysqli_real_escape_string($conn, $_POST['content']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $thumbnail = $post['thumbnail'];
    if(!empty($_FILES['thumbnail']['name'])) {
        $fn = time()."_".basename($_FILES['thumbnail']['name']);
        $ext = strtolower(pathinfo($fn, PATHINFO_EXTENSION));
        if(in_array($ext,['jpg','jpeg','png','webp'])) {
            move_uploaded_file($_FILES['thumbnail']['tmp_name'], "../images/".$fn);
            $thumbnail = "images/".$fn;
        }
    }
    $sql = "UPDATE posts SET title='$title',summary='$summary',content='$content',category='$category',thumbnail='$thumbnail' WHERE id=$id";
    if(mysqli_query($conn,$sql)) { $message="success|Cập nhật thành công!"; $post=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM posts WHERE id=$id")); }
    else $message="error|Lỗi: ".mysqli_error($conn);
}
$cats=['Tin tức, thị trường','Thông tin công nghệ','Đánh giá, so sánh','Mẹo công nghệ','Sự kiện'];
?>
<!DOCTYPE html><html lang="vi"><head><meta charset="UTF-8"><title>Sửa bài viết</title><link rel="stylesheet" href="admin.css">
<style>.form-group textarea{width:100%;padding:12px;border:1.5px solid #e8e8e8;border-radius:10px;font-family:inherit;font-size:.92rem;resize:vertical;outline:none}.form-group textarea:focus{border-color:#e8192c}</style>
</head><body>
<?php include 'sidebar.php'; ?>
<div class="admin-main">
<?php include 'topbar.php'; ?>
<div class="admin-content">
<div class="page-header">
    <h1 class="admin-page-title">✏️ Sửa bài viết</h1>
    <a href="posts.php" class="btn-admin-sm">← Quay lại</a>
</div>
<?php if(!empty($message)): [$t,$m]=explode("|",$message,2); ?>
<div class="alert alert-<?php echo $t;?>"><?php echo $m;?></div>
<?php endif; ?>
<div class="admin-card">
<form method="POST" enctype="multipart/form-data" class="admin-form">
    <div class="form-row">
        <div class="form-group">
            <label>Tiêu đề *</label>
            <input type="text" name="title" required value="<?php echo htmlspecialchars($post['title']); ?>">
        </div>
        <div class="form-group">
            <label>Danh mục</label>
            <select name="category">
                <?php foreach($cats as $c): ?>
                <option <?php echo $c==$post['category']?'selected':''; ?>><?php echo $c; ?></option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>
    <div class="form-group">
        <label>Tóm tắt</label>
        <textarea name="summary" rows="2"><?php echo htmlspecialchars($post['summary']); ?></textarea>
    </div>
    <div class="form-group">
        <label>Nội dung *</label>
        <textarea name="content" rows="15"><?php echo htmlspecialchars($post['content']); ?></textarea>
    </div>
    <div class="form-group">
        <label>Ảnh thumbnail</label>
        <?php if(!empty($post['thumbnail'])): ?>
        <div style="margin-bottom:10px"><img src="../<?php echo $post['thumbnail']; ?>" style="height:120px;border-radius:8px;object-fit:cover"><p style="font-size:.8rem;color:#888;margin-top:6px">Ảnh hiện tại</p></div>
        <?php endif; ?>
        <div class="upload-area" onclick="document.getElementById('thumbInput').click()" style="max-width:400px">
            <input type="file" id="thumbInput" name="thumbnail" accept="image/*" style="display:none">
            <div id="thumbPH"><p>📷 Click để thay ảnh mới</p><small>JPG, PNG, WEBP</small></div>
            <img id="thumbPrev" style="display:none;max-height:150px;border-radius:8px">
        </div>
    </div>
    <div class="form-actions">
        <button type="submit" class="btn-admin-primary">💾 Lưu thay đổi</button>
        <a href="posts.php" class="btn-admin-cancel">Hủy</a>
    </div>
</form>
</div>
</div>
</div>
<script>
document.getElementById('thumbInput').addEventListener('change',function(e){
    const f=e.target.files[0];if(f){const r=new FileReader();r.onload=ev=>{document.getElementById('thumbPrev').src=ev.target.result;document.getElementById('thumbPrev').style.display='block';document.getElementById('thumbPH').style.display='none';};r.readAsDataURL(f);}
});
</script>
</body></html>