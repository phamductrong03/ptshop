<?php
include("config/database.php");

$message = "";

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name        = mysqli_real_escape_string($conn, $_POST['name']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $price       = $_POST['price'];
    $stock       = $_POST['stock'];
    $category_id = $_POST['category_id'];
    $image       = "";

    // Xử lý upload ảnh
    if(!empty($_FILES['image']['name'])) {
        $upload_dir = "images/";
        $file_name  = time() . "_" . basename($_FILES['image']['name']);
        $file_path  = $upload_dir . $file_name;
        $file_type  = strtolower(pathinfo($file_path, PATHINFO_EXTENSION));
        $allowed    = ['jpg', 'jpeg', 'png', 'webp'];

        if(in_array($file_type, $allowed)) {
            if(move_uploaded_file($_FILES['image']['tmp_name'], $file_path)) {
                $image = $file_name;
            } else {
                $message = "error|Lỗi upload ảnh, kiểm tra quyền thư mục images/";
            }
        } else {
            $message = "error|Chỉ chấp nhận file JPG, PNG, WEBP!";
        }
    }

    if(empty($message)) {
        $sql = "INSERT INTO products (name, description, price, stock, category_id, image)
                VALUES ('$name', '$description', '$price', '$stock', '$category_id', '$image')";
        if(mysqli_query($conn, $sql)) {
            $message = "success|Thêm sản phẩm thành công!";
        } else {
            $message = "error|Lỗi: " . mysqli_error($conn);
        }
    }
}

$cats = mysqli_query($conn, "SELECT * FROM categories");
?>

<?php include 'header.php'; ?>

<div class="container">
    <div class="add-product-wrap">
        <h2 class="add-title">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><path d="M12 8v8M8 12h8"/></svg>
            Thêm Sản Phẩm Mới
        </h2>

        <?php if(!empty($message)):
            [$type, $text] = explode("|", $message, 2); ?>
            <div class="alert alert-<?php echo $type; ?>"><?php echo $text; ?></div>
        <?php endif; ?>

        <form action="" method="POST" enctype="multipart/form-data" class="add-form">

            <div class="form-group">
                <label>Tên sản phẩm *</label>
                <input type="text" name="name" placeholder="VD: iPhone 16 Pro Max 256GB" required>
            </div>

            <div class="form-group">
                <label>Mô tả sản phẩm</label>
                <textarea name="description" rows="3" placeholder="Nhập mô tả ngắn về sản phẩm..."></textarea>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Giá bán (VNĐ) *</label>
                    <input type="number" name="price" placeholder="VD: 25000000" required>
                </div>
                <div class="form-group">
                    <label>Số lượng tồn kho</label>
                    <input type="number" name="stock" value="0" min="0">
                </div>
            </div>

            <div class="form-group">
                <label>Danh mục</label>
                <select name="category_id">
                    <option value="">-- Chọn danh mục --</option>
                    <?php while($cat = mysqli_fetch_assoc($cats)): ?>
                        <option value="<?php echo $cat['id']; ?>"><?php echo $cat['name']; ?></option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Ảnh sản phẩm</label>
                <div class="upload-area" id="uploadArea">
                    <input type="file" name="image" id="imageInput" accept="image/*">
                    <div class="upload-placeholder" id="uploadPlaceholder">
                        <span class="upload-icon">📷</span>
                        <p>Click để chọn ảnh hoặc kéo thả vào đây</p>
                        <small>JPG, PNG, WEBP • Tối đa 5MB</small>
                    </div>
                    <img src="" id="imagePreview" class="image-preview" style="display:none;">
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-submit">✅ Thêm Sản Phẩm</button>
                <a href="index.php" class="btn-cancel">← Quay lại</a>
            </div>

        </form>
    </div>
</div>

</body>
</html>

<script>
document.getElementById('imageInput').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if(file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('imagePreview').src = e.target.result;
            document.getElementById('imagePreview').style.display = 'block';
            document.getElementById('uploadPlaceholder').style.display = 'none';
        }
        reader.readAsDataURL(file);
    }
});
</script>