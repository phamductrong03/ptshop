<?php
require_once("auth.php");
require_once("../config/database.php");

$message = "";

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name        = mysqli_real_escape_string($conn, $_POST['name']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $highlights  = mysqli_real_escape_string($conn, $_POST['highlights'] ?? '');
    $in_box      = mysqli_real_escape_string($conn, $_POST['in_box'] ?? '');
    $price       = (float)$_POST['price'];
    $sale_price  = !empty($_POST['sale_price']) ? (float)$_POST['sale_price'] : 'NULL';
    $stock       = (int)$_POST['stock'];
    $category_id = (int)$_POST['category_id'];
    $subcategory = mysqli_real_escape_string($conn, $_POST['subcategory'] ?? '');
    $main_image  = "";

    if($sale_price !== 'NULL' && $sale_price >= $price) {
        $message = "error|Giá khuyến mãi phải nhỏ hơn giá gốc!";
    }

    // Upload ảnh — KHÔNG dùng DataTransfer reset, dùng trực tiếp $_FILES
    if(empty($message) && !empty($_FILES['images']['name'][0])) {
        $total = count($_FILES['images']['name']);
        $uploaded_extra = [];
        for($i = 0; $i < $total; $i++) {
            if(empty($_FILES['images']['name'][$i])) continue;
            if($_FILES['images']['error'][$i] !== UPLOAD_ERR_OK) continue;
            $fn  = time() . rand(100,999) . "_" . preg_replace('/[^a-zA-Z0-9._-]/','_', basename($_FILES['images']['name'][$i]));
            $ext = strtolower(pathinfo($fn, PATHINFO_EXTENSION));
            if(!in_array($ext, ['jpg','jpeg','png','webp','gif'])) continue;
            if(move_uploaded_file($_FILES['images']['tmp_name'][$i], "../images/" . $fn)) {
                if(empty($main_image)) $main_image = $fn;
                else $uploaded_extra[] = $fn;
            }
        }
    }

    if(empty($message)) {
        $sale_val = $sale_price === 'NULL' ? 'NULL' : $sale_price;
        $img_esc  = mysqli_real_escape_string($conn, $main_image);
        $sql = "INSERT INTO products (name, description, highlights, in_box, price, sale_price, stock, category_id, subcategory, image)
                VALUES ('$name','$description','$highlights','$in_box',$price,$sale_val,$stock,$category_id,'$subcategory','$img_esc')";
        if(mysqli_query($conn, $sql)) {
            $product_id = mysqli_insert_id($conn);
            foreach($uploaded_extra as $fn) {
                $fn_esc = mysqli_real_escape_string($conn, $fn);
                mysqli_query($conn, "INSERT INTO product_images (product_id, image_url) VALUES ($product_id, '$fn_esc')");
            }
            $message = "success|Thêm thành công! ID: #$product_id — " . (count($uploaded_extra)+(!empty($main_image)?1:0)) . " ảnh đã upload.";
        } else {
            $message = "error|Lỗi DB: " . mysqli_error($conn);
        }
    }
}

$cats = mysqli_query($conn, "SELECT * FROM categories ORDER BY name");
$cats_arr = [];
while($c = mysqli_fetch_assoc($cats)) $cats_arr[] = $c;
$cat_map = [];
foreach($cats_arr as $c) $cat_map[$c['id']] = strtolower($c['name']);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Thêm sản phẩm - Admin</title>
<link rel="stylesheet" href="admin.css">
<style>
.img-upload-wrap{border:2px dashed #e0e0e0;border-radius:12px;padding:20px;background:#fafafa;transition:all .2s}
.img-upload-wrap:hover{border-color:#e8192c;background:#fff5f5}
.img-preview-box{position:relative;background:#f0f0f0;border-radius:10px;overflow:hidden;aspect-ratio:1/1;max-width:280px;margin:0 auto 12px;display:none}
.img-preview-box.show{display:block}
.preview-track{display:flex;height:100%;transition:transform .3s ease}
.preview-slide{min-width:100%;height:100%;display:flex;align-items:center;justify-content:center;flex-shrink:0}
.preview-slide img{width:100%;height:100%;object-fit:contain;padding:12px}
.sl-btn{position:absolute;top:50%;transform:translateY(-50%);background:white;border:none;width:34px;height:34px;border-radius:50%;cursor:pointer;font-size:1.1rem;font-weight:800;box-shadow:0 2px 8px rgba(0,0,0,0.15);z-index:5;display:flex;align-items:center;justify-content:center;color:#444;transition:all .2s}
.sl-btn:hover{background:#e8192c;color:white}
.sl-btn.prev{left:8px}.sl-btn.next{right:8px}
.sl-counter{position:absolute;bottom:8px;right:10px;background:rgba(0,0,0,.5);color:white;font-size:.7rem;font-weight:700;padding:2px 8px;border-radius:12px}
.img-thumbs{display:flex;gap:8px;flex-wrap:wrap;margin-bottom:14px}
.img-th{position:relative;width:64px;height:64px;border-radius:8px;overflow:hidden;border:2px solid #e0e0e0;cursor:pointer;flex-shrink:0;background:#f5f5f5;transition:border-color .2s}
.img-th img{width:100%;height:100%;object-fit:cover}
.img-th.active{border-color:#e8192c;box-shadow:0 0 0 2px rgba(232,25,44,.2)}
.img-th .th-lbl{position:absolute;bottom:0;left:0;right:0;background:rgba(0,0,0,.55);color:white;font-size:.55rem;font-weight:700;text-align:center;padding:2px}
.img-th .th-del{position:absolute;top:2px;right:2px;background:#e8192c;color:white;border:none;border-radius:50%;width:18px;height:18px;font-size:.6rem;cursor:pointer;display:flex;align-items:center;justify-content:center;opacity:0;transition:opacity .2s}
.img-th:hover .th-del{opacity:1}
.btn-add-img{display:flex;align-items:center;gap:8px;padding:10px 18px;border:2px dashed #ccc;border-radius:8px;background:white;cursor:pointer;color:#666;font-size:.88rem;font-weight:600;font-family:inherit;transition:all .2s;margin-top:4px}
.btn-add-img:hover{border-color:#e8192c;color:#e8192c;background:#fff5f5}
.img-note{font-size:.75rem;color:#aaa;margin-top:6px}
.hl-note{font-size:.76rem;color:#888;margin-top:4px}
</style>
</head>
<body>
<?php include 'sidebar.php'; ?>
<div class="admin-main">
<?php include 'topbar.php'; ?>
<div class="admin-content">
<div class="page-header">
    <h1 class="admin-page-title">Thêm sản phẩm mới</h1>
    <a href="products.php" class="btn-admin-sm">← Quay lại</a>
</div>

<?php if(!empty($message)): [$type,$text]=explode("|",$message,2); ?>
<div class="alert alert-<?php echo $type; ?>"><?php echo htmlspecialchars($text); ?></div>
<?php endif; ?>

<div class="admin-card">
<form method="POST" enctype="multipart/form-data" class="admin-form">

    <div class="form-row">
        <div class="form-group">
            <label>Tên sản phẩm *</label>
            <input type="text" name="name" required placeholder="VD: iPhone 17 Pro Max"
                   value="<?php echo isset($_POST['name'])?htmlspecialchars($_POST['name']):''; ?>">
        </div>
        <div class="form-group">
            <label>Danh mục</label>
            <select name="category_id" id="catSel" onchange="showSub(this.value)">
                <option value="">-- Chọn danh mục --</option>
                <?php foreach($cats_arr as $c): ?>
                <option value="<?php echo $c['id']; ?>"
                    <?php echo (isset($_POST['category_id'])&&$_POST['category_id']==$c['id'])?'selected':''; ?>>
                    <?php echo $c['name']; ?>
                </option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>

    <div class="form-group" id="subWrap" style="display:none">
        <label id="subLabel">Phân loại</label>
        <select name="subcategory" id="subSel"><option value="">-- Chọn --</option></select>
    </div>

    <div class="form-group">
        <label>Thông số kỹ thuật <span style="color:#888;font-weight:400;font-size:.78rem">— dòng lẻ: tên thông số | dòng chẵn: giá trị</span></label>
        <textarea name="description" rows="6" placeholder="Màn hình&#10;Super Retina XDR&#10;Kích thước màn hình&#10;6.9 inch&#10;Chip&#10;A18 Pro"><?php echo isset($_POST['description'])?htmlspecialchars($_POST['description']):''; ?></textarea>
    </div>

    <div class="form-group">
        <label>✨ Tính năng nổi bật <span style="color:#888;font-weight:400;font-size:.78rem">— mỗi dòng là 1 tính năng</span></label>
        <textarea name="highlights" rows="5" placeholder="Thiết kế siêu mỏng chỉ 8mm&#10;Camera 200MP với AI nâng cao&#10;Pin 7000mAh sạc nhanh 100W&#10;Màn hình OLED 120Hz"><?php echo isset($_POST['highlights'])?htmlspecialchars($_POST['highlights']):''; ?></textarea>
        <p class="hl-note">💡 Hiển thị dưới ảnh sản phẩm dạng danh sách có dấu ✓</p>
    </div>

    <div class="form-group">
        <label>📦 Trong hộp có gì <span style="color:#888;font-weight:400;font-size:.78rem">— mỗi dòng là 1 phụ kiện</span></label>
        <textarea name="in_box" rows="4" placeholder="1 x Điện thoại&#10;1 x Cáp sạc Type-C&#10;1 x Củ sạc 67W&#10;1 x Hướng dẫn sử dụng"><?php echo isset($_POST['in_box'])?htmlspecialchars($_POST['in_box']):''; ?></textarea>
        <p class="hl-note">💡 Hiển thị dạng ô vuông trong tab "Trong hộp có gì"</p>
    </div>

    <div class="form-row">
        <div class="form-group">
            <label>Giá gốc (VNĐ) *</label>
            <input type="number" name="price" required min="0" placeholder="VD: 25000000"
                   value="<?php echo isset($_POST['price'])?$_POST['price']:''; ?>">
        </div>
        <div class="form-group">
            <label>Giá khuyến mãi (VNĐ) <span style="color:#888;font-weight:400;font-size:.78rem">— để trống = không KM</span></label>
            <input type="number" name="sale_price" min="0" placeholder="Để trống = không KM"
                   value="<?php echo isset($_POST['sale_price'])?$_POST['sale_price']:''; ?>">
        </div>
    </div>

    <div class="form-row">
        <div class="form-group">
            <label>Số lượng tồn kho</label>
            <input type="number" name="stock" min="0" value="<?php echo isset($_POST['stock'])?$_POST['stock']:'0'; ?>">
        </div>
        <div class="form-group">
            <label>% Giảm giá</label>
            <div id="salePrev" style="padding:11px 14px;background:#fff0f0;border-radius:8px;font-weight:700;color:#e8192c;border:1.5px solid #fecdd3">Chưa có khuyến mãi</div>
        </div>
    </div>

    <div class="form-group">
        <label>Ảnh sản phẩm <span style="color:#888;font-weight:400;font-size:.78rem">— ảnh đầu tiên là ảnh chính</span></label>
        <div class="img-upload-wrap">
            <div class="img-preview-box" id="previewBox">
                <div class="preview-track" id="previewTrack"></div>
                <button type="button" class="sl-btn prev" onclick="slNav(-1)">&#8249;</button>
                <button type="button" class="sl-btn next" onclick="slNav(1)">&#8250;</button>
                <div class="sl-counter" id="slCounter">1/1</div>
            </div>
            <div class="img-thumbs" id="imgThumbs"></div>
            <input type="file" id="fileInput" name="images[]" accept="image/jpeg,image/png,image/webp,image/gif" multiple style="display:none">
            <button type="button" class="btn-add-img" onclick="document.getElementById('fileInput').click()">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                Thêm ảnh sản phẩm
            </button>
            <p class="img-note">Ảnh đầu tiên là ảnh chính. Có thể chọn nhiều ảnh cùng lúc.</p>
        </div>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn-admin-primary">✅ Thêm sản phẩm</button>
        <a href="products.php" class="btn-admin-cancel">Hủy</a>
    </div>
</form>
</div>
</div>
</div>

<script>
const catMap=<?php echo json_encode($cat_map);?>;
const subConf={
    dji:{label:'Loại camera DJI',opts:[{v:'action',l:'📷 Action Camera'},{v:'security',l:'🔒 Camera an ninh'},{v:'drone',l:'🚁 Drones'}]},
    shokz:{label:'Thương hiệu',opts:[{v:'shokz',l:'🎧 SHOKZ'},{v:'oppo_ear',l:'🎧 OPPO'},{v:'inno_ear',l:'🎧 APPLE'},{v:'other',l:'🎧 Khác'}]}
};
function showSub(id){
    const name=catMap[id]||'',wrap=document.getElementById('subWrap'),sel=document.getElementById('subSel'),lbl=document.getElementById('subLabel');
    let cfg=null;for(const k in subConf){if(name===k||name.includes(k)){cfg=subConf[k];break;}}
    if(cfg){lbl.textContent=cfg.label;sel.innerHTML='<option value="">-- Chọn --</option>';cfg.opts.forEach(o=>{const el=document.createElement('option');el.value=o.v;el.textContent=o.l;sel.appendChild(el);});wrap.style.display='block';}
    else{wrap.style.display='none';}
}
function calcSale(){
    const p=parseFloat(document.querySelector('[name=price]').value)||0,s=parseFloat(document.querySelector('[name=sale_price]').value)||0,el=document.getElementById('salePrev');
    if(p>0&&s>0&&s<p){const pct=Math.round((1-s/p)*100);el.textContent=`Giảm ${pct}% (tiết kiệm ${(p-s).toLocaleString('vi')}đ)`;el.style.color='#e8192c';}
    else if(s>=p&&s>0){el.textContent='⚠ Giá KM phải nhỏ hơn giá gốc!';el.style.color='#d97706';}
    else{el.textContent='Chưa có khuyến mãi';el.style.color='#888';}
}
document.querySelector('[name=price]').addEventListener('input',calcSale);
document.querySelector('[name=sale_price]').addEventListener('input',calcSale);

const fileInput=document.getElementById('fileInput');
const previewBox=document.getElementById('previewBox');
const previewTrack=document.getElementById('previewTrack');
const imgThumbs=document.getElementById('imgThumbs');
const slCounter=document.getElementById('slCounter');
let allFiles=[],slIdx=0;

fileInput.addEventListener('change',function(){
    Array.from(this.files).forEach(f=>allFiles.push(f));
    const dt=new DataTransfer();
    allFiles.forEach(f=>dt.items.add(f));
    fileInput.files=dt.files;
    renderAll();
});

function renderAll(){
    if(!allFiles.length){previewBox.classList.remove('show');imgThumbs.innerHTML='';return;}
    previewBox.classList.add('show');
    previewTrack.innerHTML='';
    allFiles.forEach(f=>{
        const div=document.createElement('div');div.className='preview-slide';
        const img=document.createElement('img');img.src=URL.createObjectURL(f);
        div.appendChild(img);previewTrack.appendChild(div);
    });
    imgThumbs.innerHTML='';
    allFiles.forEach((f,i)=>{
        const th=document.createElement('div');
        th.className='img-th'+(i===slIdx?' active':'');th.onclick=()=>slGo(i);
        const img=document.createElement('img');img.src=URL.createObjectURL(f);
        const lbl=document.createElement('div');lbl.className='th-lbl';lbl.textContent=i===0?'Chính':'Phụ';
        const del=document.createElement('button');del.className='th-del';del.type='button';
        del.textContent='✕';del.onclick=e=>{e.stopPropagation();removeFile(i);};
        th.appendChild(img);th.appendChild(lbl);th.appendChild(del);imgThumbs.appendChild(th);
    });
    slGo(slIdx);
}
function slGo(n){
    if(!allFiles.length)return;
    slIdx=Math.max(0,Math.min(n,allFiles.length-1));
    previewTrack.style.transform=`translateX(-${slIdx*100}%)`;
    slCounter.textContent=`${slIdx+1}/${allFiles.length}`;
    document.querySelectorAll('.img-th').forEach((t,i)=>t.classList.toggle('active',i===slIdx));
}
function slNav(d){slGo(slIdx+d);}
function removeFile(idx){
    allFiles.splice(idx,1);
    if(slIdx>=allFiles.length)slIdx=Math.max(0,allFiles.length-1);
    const dt=new DataTransfer();allFiles.forEach(f=>dt.items.add(f));fileInput.files=dt.files;
    renderAll();
}
<?php if(isset($_POST['category_id'])&&$_POST['category_id']): ?>showSub('<?php echo (int)$_POST['category_id'];?>');<?php endif;?>
</script>
</body>
</html>