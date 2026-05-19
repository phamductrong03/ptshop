<?php
require_once("auth.php");
require_once("../config/database.php");

$id      = (int)$_GET['id'];
$product = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM products WHERE id = $id"));
if(!$product) { header("Location: products.php"); exit; }

$message = "";
$uploaded_count = 0;

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name        = mysqli_real_escape_string($conn, $_POST['name']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $highlights  = mysqli_real_escape_string($conn, $_POST['highlights'] ?? '');
    $in_box      = mysqli_real_escape_string($conn, $_POST['in_box'] ?? '');
    $price       = (float)$_POST['price'];
    $sale_price  = !empty($_POST['sale_price']) ? (float)$_POST['sale_price'] : null;
    $stock       = (int)$_POST['stock'];
    $category_id = (int)$_POST['category_id'];
    $subcategory = mysqli_real_escape_string($conn, $_POST['subcategory'] ?? '');
    $image       = $product['image'];
    $set_main    = !empty($_POST['set_main']);

    if($sale_price !== null && $sale_price >= $price) {
        $message = "error|Giá khuyến mãi phải nhỏ hơn giá gốc!";
    }

    // Xóa ảnh phụ được chọn xóa
    if(!empty($_POST['delete_imgs'])) {
        foreach($_POST['delete_imgs'] as $del_id) {
            $del_id = (int)$del_id;
            $row = mysqli_fetch_assoc(mysqli_query($conn,
                "SELECT image_url FROM product_images WHERE id=$del_id AND product_id=$id"));
            if($row) {
                @unlink("../images/" . $row['image_url']);
                mysqli_query($conn, "DELETE FROM product_images WHERE id=$del_id");
            }
        }
    }

    // Upload ảnh mới — đọc thẳng từ $_FILES, không reset
    if(empty($message) && !empty($_FILES['new_images']['name'][0])) {
        $total = count($_FILES['new_images']['name']);
        for($i = 0; $i < $total; $i++) {
            if(empty($_FILES['new_images']['name'][$i])) continue;
            if($_FILES['new_images']['error'][$i] !== UPLOAD_ERR_OK) continue;
            $fn  = time() . rand(100,999) . "_" . preg_replace('/[^a-zA-Z0-9._-]/','_', basename($_FILES['new_images']['name'][$i]));
            $ext = strtolower(pathinfo($fn, PATHINFO_EXTENSION));
            if(!in_array($ext, ['jpg','jpeg','png','webp','gif'])) continue;
            if(!move_uploaded_file($_FILES['new_images']['tmp_name'][$i], "../images/" . $fn)) continue;
            $fn_esc = mysqli_real_escape_string($conn, $fn);
            if($i === 0 && (empty($product['image']) || $set_main)) {
                $image = $fn;
            } else {
                mysqli_query($conn, "INSERT INTO product_images (product_id, image_url) VALUES ($id, '$fn_esc')");
            }
            $uploaded_count++;
        }
    }

    if(empty($message)) {
        $sale_sql = $sale_price !== null ? $sale_price : 'NULL';
        $img_esc  = mysqli_real_escape_string($conn, $image);
        $sql = "UPDATE products SET name='$name', description='$description', highlights='$highlights', in_box='$in_box',
                price=$price, sale_price=$sale_sql, stock=$stock, category_id=$category_id,
                subcategory='$subcategory', image='$img_esc' WHERE id=$id";
        if(mysqli_query($conn, $sql)) {
            $note = $uploaded_count > 0 ? " Đã thêm $uploaded_count ảnh." : "";
            $message = "success|Cập nhật thành công!$note";
            $product = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM products WHERE id=$id"));
        } else {
            $message = "error|Lỗi DB: " . mysqli_error($conn);
        }
    }
}

$extra_imgs = [];
$res = mysqli_query($conn, "SELECT id, image_url FROM product_images WHERE product_id=$id ORDER BY id ASC");
while($r = mysqli_fetch_assoc($res)) $extra_imgs[] = $r;

$all_images = [];
if(!empty($product['image'])) $all_images[] = ['type'=>'main','url'=>$product['image'],'db_id'=>0];
foreach($extra_imgs as $r) $all_images[] = ['type'=>'extra','url'=>$r['image_url'],'db_id'=>$r['id']];
$img_count = count($all_images);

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
<title>Sửa sản phẩm #<?php echo $id; ?> - Admin</title>
<link rel="stylesheet" href="admin.css">
<style>
.img-manager{border:2px solid #e8e8e8;border-radius:14px;padding:20px;background:#fafafa}
.img-slider-main{position:relative;background:#f0f0f0;border-radius:12px;overflow:hidden;aspect-ratio:1/1;max-width:300px;margin:0 auto 14px}
.img-track{display:flex;height:100%;transition:transform .35s cubic-bezier(.4,0,.2,1)}
.img-slide{min-width:100%;height:100%;display:flex;align-items:center;justify-content:center;flex-shrink:0}
.img-slide img{width:100%;height:100%;object-fit:contain;padding:16px;pointer-events:none}
.img-slide .no-img{font-size:4rem;color:#ccc}
.sl-btn{position:absolute;top:50%;transform:translateY(-50%);width:36px;height:36px;border-radius:50%;border:none;background:white;font-size:1.2rem;font-weight:900;cursor:pointer;box-shadow:0 2px 10px rgba(0,0,0,0.15);z-index:5;display:flex;align-items:center;justify-content:center;color:#333;transition:all .2s}
.sl-btn:hover{background:#e8192c;color:white}
.sl-btn.sl-prev{left:8px}.sl-btn.sl-next{right:8px}.sl-btn.hide{display:none!important}
.sl-counter{position:absolute;bottom:8px;right:10px;background:rgba(0,0,0,.5);color:white;font-size:.68rem;font-weight:700;padding:2px 8px;border-radius:12px}
.img-thumbs{display:flex;gap:8px;flex-wrap:wrap;margin-bottom:16px}
.img-th{position:relative;width:66px;height:66px;border-radius:8px;overflow:hidden;border:2.5px solid #ddd;cursor:pointer;transition:border-color .2s;flex-shrink:0;background:#f0f0f0}
.img-th img{width:100%;height:100%;object-fit:cover;display:block}
.img-th.active{border-color:#e8192c;box-shadow:0 0 0 2px rgba(232,25,44,.2)}
.img-th:hover{border-color:#e8192c}
.img-th .th-lbl{position:absolute;bottom:0;left:0;right:0;background:rgba(0,0,0,.55);color:white;font-size:.55rem;font-weight:700;text-align:center;padding:2px}
.img-th .th-x{position:absolute;top:2px;right:2px;width:18px;height:18px;background:#e8192c;color:white;border:none;border-radius:50%;font-size:.6rem;cursor:pointer;display:flex;align-items:center;justify-content:center;opacity:0;transition:opacity .2s}
.img-th:hover .th-x{opacity:1}
.img-th.will-delete{opacity:.4;border-color:#e8192c}
.img-th.is-new{border-color:#16a34a}
.img-th.is-new .th-lbl{background:rgba(22,163,74,.7)}
.btn-add-img{display:inline-flex;align-items:center;gap:8px;padding:10px 18px;border:2px dashed #bbb;border-radius:10px;background:white;cursor:pointer;color:#666;font-size:.88rem;font-weight:600;font-family:inherit;transition:all .2s;margin-top:4px}
.btn-add-img:hover{border-color:#e8192c;color:#e8192c;background:#fff5f5}
.img-note{font-size:.74rem;color:#aaa;margin-top:6px}
.set-main-wrap{display:flex;align-items:center;gap:8px;margin-bottom:12px;font-size:.84rem;color:#555}
.set-main-wrap input{accent-color:#e8192c;width:16px;height:16px;cursor:pointer}
.hl-note{font-size:.76rem;color:#888;margin-top:4px}
</style>
</head>
<body>
<?php include 'sidebar.php'; ?>
<div class="admin-main">
<?php include 'topbar.php'; ?>
<div class="admin-content">
<div class="page-header">
    <h1 class="admin-page-title">Sửa sản phẩm #<?php echo $id; ?></h1>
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
            <input type="text" name="name" required value="<?php echo htmlspecialchars($product['name']); ?>">
        </div>
        <div class="form-group">
            <label>Danh mục</label>
            <select name="category_id" id="catSel" onchange="showSub(this.value)">
                <option value="">-- Chọn danh mục --</option>
                <?php foreach($cats_arr as $c): ?>
                <option value="<?php echo $c['id']; ?>" <?php echo $c['id']==$product['category_id']?'selected':''; ?>>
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
        <label>Thông số kỹ thuật <span style="color:#888;font-weight:400;font-size:.78rem">— dòng lẻ: tên | dòng chẵn: giá trị</span></label>
        <textarea name="description" rows="6"><?php echo htmlspecialchars($product['description']); ?></textarea>
    </div>

    <div class="form-group">
        <label>✨ Tính năng nổi bật <span style="color:#888;font-weight:400;font-size:.78rem">— mỗi dòng là 1 tính năng</span></label>
        <textarea name="highlights" rows="5" placeholder="Thiết kế siêu mỏng chỉ 8mm&#10;Camera AI nâng cao&#10;Pin khủng 7000mAh"><?php echo htmlspecialchars($product['highlights'] ?? ''); ?></textarea>
        <p class="hl-note">💡 Hiển thị dưới ảnh sản phẩm dạng danh sách có dấu ✓</p>
    </div>

    <div class="form-group">
        <label>📦 Trong hộp có gì <span style="color:#888;font-weight:400;font-size:.78rem">— mỗi dòng là 1 phụ kiện</span></label>
        <textarea name="in_box" rows="4" placeholder="1 x Điện thoại&#10;1 x Cáp sạc Type-C&#10;1 x Củ sạc 67W"><?php echo htmlspecialchars($product['in_box'] ?? ''); ?></textarea>
        <p class="hl-note">💡 Hiển thị dạng ô vuông trong tab "Trong hộp có gì"</p>
    </div>

    <div class="form-row">
        <div class="form-group">
            <label>Giá gốc (VNĐ) *</label>
            <input type="number" name="price" required value="<?php echo $product['price']; ?>">
        </div>
        <div class="form-group">
            <label>Giá khuyến mãi (VNĐ) <span style="color:#888;font-weight:400;font-size:.78rem">— để trống = bỏ KM</span></label>
            <input type="number" name="sale_price" min="0"
                   value="<?php echo !empty($product['sale_price']) ? $product['sale_price'] : ''; ?>">
        </div>
    </div>

    <div class="form-row">
        <div class="form-group">
            <label>Tồn kho</label>
            <input type="number" name="stock" min="0" value="<?php echo $product['stock']; ?>">
        </div>
        <div class="form-group">
            <label>% Giảm giá</label>
            <div id="salePrev" style="padding:11px 14px;background:#fff0f0;border-radius:8px;font-weight:700;color:#e8192c;border:1.5px solid #fecdd3">
                <?php if(!empty($product['sale_price'])&&$product['sale_price']>0):
                    $p=round((1-$product['sale_price']/$product['price'])*100);
                    echo "Giảm {$p}% (tiết kiệm ".number_format($product['price']-$product['sale_price'])."đ)";
                else: echo "Chưa có khuyến mãi"; endif; ?>
            </div>
        </div>
    </div>

    <!-- ẢNH -->
    <div class="form-group">
        <label>Ảnh sản phẩm <span style="color:#888;font-weight:400;font-size:.78rem">— ảnh đầu tiên là ảnh chính</span></label>
        <div class="img-manager">
            <div class="img-slider-main" id="sliderBox">
                <div class="img-track" id="imgTrack">
                    <?php if($img_count>0): foreach($all_images as $im): ?>
                    <div class="img-slide"><img src="../images/<?php echo htmlspecialchars($im['url']); ?>" alt=""></div>
                    <?php endforeach; else: ?>
                    <div class="img-slide"><div class="no-img">📷</div></div>
                    <?php endif; ?>
                </div>
                <button type="button" class="sl-btn sl-prev <?php echo $img_count<=1?'hide':''; ?>" onclick="slNav(-1)">&#8249;</button>
                <button type="button" class="sl-btn sl-next <?php echo $img_count<=1?'hide':''; ?>" onclick="slNav(1)">&#8250;</button>
                <div class="sl-counter" id="slCounter"><?php echo $img_count>0?"1/$img_count":""; ?></div>
            </div>

            <div class="img-thumbs" id="imgThumbs">
                <?php foreach($all_images as $i=>$im): ?>
                <div class="img-th <?php echo $i===0?'active':''; ?>" onclick="slGo(<?php echo $i; ?>)">
                    <img src="../images/<?php echo htmlspecialchars($im['url']); ?>" alt="">
                    <div class="th-lbl"><?php echo $i===0?'Chính':'Phụ '.($i); ?></div>
                    <?php if($im['type']==='extra'): ?>
                    <button type="button" class="th-x" onclick="markDel(event,<?php echo $im['db_id']; ?>,this)">✕</button>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>

            <div id="delInputs"></div>

            <div class="set-main-wrap">
                <input type="checkbox" name="set_main" id="setMain" value="1">
                <label for="setMain">Đặt ảnh mới đầu tiên làm ảnh chính</label>
            </div>

            <input type="file" id="fileReal" name="new_images[]"
                   accept="image/jpeg,image/png,image/webp,image/gif" multiple style="display:none">

            <button type="button" class="btn-add-img" onclick="document.getElementById('fileReal').click()">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                Thêm ảnh mới
            </button>
            <p class="img-note">Chọn nhiều ảnh cùng lúc được. Hover thumbnail → click ✕ để xóa ảnh phụ.</p>
        </div>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn-admin-primary">💾 Lưu thay đổi</button>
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
    if(cfg){lbl.textContent=cfg.label;sel.innerHTML='<option value="">-- Chọn --</option>';cfg.opts.forEach(o=>{const el=document.createElement('option');el.value=o.v;el.textContent=o.l;sel.appendChild(el);});sel.value='<?php echo addslashes($product['subcategory']??'');?>';wrap.style.display='block';}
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
showSub(document.getElementById('catSel').value);

let cur=0;
const track=document.getElementById('imgTrack');
const thumbs=document.getElementById('imgThumbs');
const counter=document.getElementById('slCounter');
const btnPrev=document.querySelector('.sl-btn.sl-prev');
const btnNext=document.querySelector('.sl-btn.sl-next');
function totalSlides(){return track.querySelectorAll('.img-slide').length;}
function slGo(n){
    const t=totalSlides();if(!t)return;
    cur=((n%t)+t)%t;
    track.style.transform=`translateX(-${cur*100}%)`;
    counter.textContent=`${cur+1}/${t}`;
    document.querySelectorAll('.img-th').forEach((th,i)=>th.classList.toggle('active',i===cur));
    if(btnPrev)btnPrev.classList.toggle('hide',t<=1);
    if(btnNext)btnNext.classList.toggle('hide',t<=1);
}
function slNav(d){slGo(cur+d);}
function markDel(e,dbId,btn){
    e.stopPropagation();
    const th=btn.closest('.img-th');
    if(th.classList.contains('will-delete')){th.classList.remove('will-delete');const inp=document.getElementById('del_'+dbId);if(inp)inp.remove();}
    else{th.classList.add('will-delete');const inp=document.createElement('input');inp.type='hidden';inp.name='delete_imgs[]';inp.value=dbId;inp.id='del_'+dbId;document.getElementById('delInputs').appendChild(inp);}
}

// Upload ảnh — dùng DataTransfer tích lũy, KHÔNG reset
const fileInput=document.getElementById('fileReal');
let allNewFiles=[];
fileInput.addEventListener('change',function(){
    const newFiles=Array.from(this.files);
    if(!newFiles.length)return;
    newFiles.forEach(f=>{
        allNewFiles.push(f);
        const url=URL.createObjectURL(f);
        const slide=document.createElement('div');slide.className='img-slide';
        const img=document.createElement('img');img.src=url;slide.appendChild(img);track.appendChild(slide);
        const th=document.createElement('div');
        const idx=totalSlides()-1;th.className='img-th is-new';th.onclick=()=>slGo(idx);
        const timg=document.createElement('img');timg.src=url;
        const lbl=document.createElement('div');lbl.className='th-lbl';lbl.textContent='Mới';
        th.appendChild(timg);th.appendChild(lbl);thumbs.appendChild(th);
    });
    const dt=new DataTransfer();
    allNewFiles.forEach(f=>dt.items.add(f));
    fileInput.files=dt.files;
    slGo(totalSlides()-1);
});
slGo(0);
</script>
</body>
</html>