<?php
include("config/database.php");

$id      = (int)$_GET['id'];
$sql     = "SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE p.id = $id";
$result  = mysqli_query($conn, $sql);
$product = mysqli_fetch_assoc($result);
if(!$product) { header("Location: index.php"); exit; }

$variants = [];
$res_var  = mysqli_query($conn, "SELECT * FROM product_variants WHERE product_id=$id ORDER BY id ASC");
if($res_var) while($v=mysqli_fetch_assoc($res_var)) $variants[]=$v;

$colors=[]; $storages=[];
foreach($variants as $v){
    if(!empty($v['color'])&&!in_array($v['color'],array_column($colors,'color'))) $colors[]=['color'=>$v['color']];
    if(!empty($v['storage'])&&!in_array($v['storage'],$storages)) $storages[]=$v['storage'];
}

$cat_id=(int)$product['category_id'];
$is_iphone=($cat_id===4);
$has_variants=count($variants)>0;

$color_hex=[
    'Đen'=>'#1a1a1a','Trắng'=>'#f0f0f0','Xanh'=>'#3b82f6','Xanh lá'=>'#22c55e',
    'Xanh dương'=>'#2563eb','Xanh nhạt'=>'#7dd3fc','Xanh navy'=>'#1e3a5f',
    'Đỏ'=>'#ef4444','Hồng'=>'#ec4899','Tím'=>'#a855f7','Vàng'=>'#eab308',
    'Cam'=>'#f97316','Xám'=>'#9ca3af','Bạc'=>'#d1d5db','Vàng hồng'=>'#f9a8d4',
    'Natural'=>'#e5d5c0','Titanium'=>'#8b9194','Desert'=>'#c9a96e',
    'Starlight'=>'#f5f0e8','Midnight'=>'#1c2027','Purple'=>'#9b59b6',
    'Blue'=>'#3498db','Pink'=>'#ff6b9d','Green'=>'#27ae60','Yellow'=>'#f1c40f',
    'Red'=>'#e74c3c','White'=>'#f8f8f8','Black'=>'#1a1a1a','Gold'=>'#ffd700',
    'Silver'=>'#c0c0c0','Coral'=>'#ff6b6b','Lavender'=>'#b57bee',
    'Sky Blue'=>'#87ceeb','Cosmic Orange'=>'#ff6a28',
];

$extra_imgs=[];
$res_imgs=mysqli_query($conn,"SELECT image_url FROM product_images WHERE product_id=$id ORDER BY id ASC");
if($res_imgs) while($img=mysqli_fetch_assoc($res_imgs)) $extra_imgs[]=$img['image_url'];

$all_images=[];
if(!empty($product['image'])) $all_images[]=$product['image'];
foreach($extra_imgs as $img) if(!in_array($img,$all_images)) $all_images[]=$img;
$img_count=count($all_images);

// Parse dữ liệu
$spec_lines   = !empty($product['description']) ? array_values(array_filter(array_map('trim', explode("\n", $product['description'])))) : [];
$hl_lines     = !empty($product['highlights'])  ? array_values(array_filter(array_map('trim', explode("\n", $product['highlights'])))) : [];
$inbox_lines  = !empty($product['in_box'])      ? array_values(array_filter(array_map('trim', explode("\n", $product['in_box'])))) : [];

// Xác định tab nào có nội dung
$has_spec   = count($spec_lines) >= 2;
$has_hl     = count($hl_lines) > 0;
$has_inbox  = count($inbox_lines) > 0;

// Tab mặc định
$default_tab = $has_spec ? 'spec' : ($has_hl ? 'highlight' : ($has_inbox ? 'inbox' : ''));

$res_related=mysqli_query($conn,"SELECT * FROM products WHERE category_id={$product['category_id']} AND id!=$id LIMIT 5");
?>
<?php include 'header.php'; ?>
<style>
/* SLIDER */
.pd-wrap{display:grid;grid-template-columns:1fr 1fr;gap:40px;align-items:start}
@media(max-width:768px){.pd-wrap{grid-template-columns:1fr;gap:24px}}
.pd-gallery{display:flex;gap:12px}
.pd-thumbs-col{display:flex;flex-direction:column;gap:8px;width:80px;flex-shrink:0;max-height:480px;overflow-y:auto;scrollbar-width:thin;scrollbar-color:#ddd #f5f5f5}
.pd-thumbs-col::-webkit-scrollbar{width:4px}
.pd-thumbs-col::-webkit-scrollbar-track{background:#f5f5f5}
.pd-thumbs-col::-webkit-scrollbar-thumb{background:#ddd;border-radius:4px}
.pd-thumb{width:76px;height:76px;flex-shrink:0;border:2px solid #e8e8e8;border-radius:8px;overflow:hidden;cursor:pointer;background:#f8f8f8;transition:all .2s}
.pd-thumb img{width:100%;height:100%;object-fit:contain;padding:4px;display:block}
.pd-thumb.active{border-color:var(--red,#e8192c);box-shadow:0 0 0 2px rgba(232,25,44,.2)}
.pd-thumb:hover{border-color:var(--red,#e8192c)}
.pd-main-img-wrap{position:relative;flex:1;background:#f8f8f8;border-radius:16px;overflow:hidden;aspect-ratio:1/1}
.pd-main-track{display:flex;height:100%;transition:transform .38s cubic-bezier(.4,0,.2,1);will-change:transform}
.pd-main-slide{min-width:100%;height:100%;flex-shrink:0;display:flex;align-items:center;justify-content:center}
.pd-main-slide img{width:100%;height:100%;object-fit:contain;padding:24px;pointer-events:none;transition:transform .3s}
.pd-main-img-wrap:hover .pd-main-slide img{transform:scale(1.04)}
.pd-no-img{font-size:5rem;color:#ccc}
.pd-sale-badge{position:absolute;top:14px;left:14px;z-index:5;background:var(--red,#e8192c);color:white;font-size:.78rem;font-weight:800;padding:5px 10px;border-radius:50px}
.pd-nav{position:absolute;top:50%;transform:translateY(-50%);width:38px;height:38px;border-radius:50%;border:none;background:white;font-size:1.3rem;font-weight:800;cursor:pointer;z-index:10;box-shadow:0 2px 12px rgba(0,0,0,.15);display:flex;align-items:center;justify-content:center;color:#444;transition:all .2s;line-height:1}
.pd-nav:hover{background:var(--red,#e8192c);color:white}
.pd-nav.pd-prev{left:10px}.pd-nav.pd-next{right:10px}.pd-nav.hidden{display:none!important}
.pd-dots{display:flex;justify-content:center;gap:5px;margin-top:10px}
.pd-dot{width:7px;height:7px;border-radius:50%;background:#ddd;border:none;cursor:pointer;padding:0;transition:all .2s}
.pd-dot.active{background:var(--red,#e8192c);width:18px;border-radius:4px}
.pd-thumbs-col.single{display:none}

/* GIÁ */
.price-sale{font-size:2.2rem;font-weight:900;color:var(--red,#e8192c);line-height:1}
.price-original{font-size:1rem;color:#aaa;text-decoration:line-through;margin-top:4px}
.price-save{font-size:.82rem;color:#16a34a;font-weight:600;margin-top:4px}

/* VARIANTS */
.variant-section{margin-top:20px}
.variant-label{font-size:.82rem;font-weight:700;color:#666;text-transform:uppercase;letter-spacing:.05em;margin-bottom:10px;display:flex;align-items:center;gap:6px}
.variant-label .sel-val{font-weight:600;color:var(--dark,#111);text-transform:none;letter-spacing:0}
.color-options{display:flex;gap:10px;flex-wrap:wrap;margin-bottom:16px}
.color-btn{width:38px;height:38px;border-radius:50%;border:3px solid transparent;cursor:pointer;transition:all .2s;box-shadow:0 2px 8px rgba(0,0,0,.15);outline:none}
.color-btn:hover{transform:scale(1.12)}
.color-btn.active{border-color:var(--red,#e8192c)!important;box-shadow:0 0 0 3px rgba(232,25,44,.25),0 2px 8px rgba(0,0,0,.15);transform:scale(1.1)}
.storage-options{display:flex;gap:8px;flex-wrap:wrap;margin-bottom:16px}
.storage-btn{padding:8px 18px;border-radius:8px;border:2px solid #e0e0e0;background:white;cursor:pointer;font-size:.88rem;font-weight:700;color:#555;transition:all .2s;font-family:inherit}
.storage-btn:hover{border-color:var(--red,#e8192c);color:var(--red,#e8192c)}
.storage-btn.active{border-color:var(--red,#e8192c);background:var(--red,#e8192c);color:white;box-shadow:0 4px 12px rgba(232,25,44,.3)}
.storage-btn.out-stock{opacity:.4;cursor:not-allowed;text-decoration:line-through}

/* SỐ LƯỢNG */
.qty-section{margin-bottom:20px}
.qty-wrap{display:flex;align-items:center;border:2px solid #e0e0e0;border-radius:10px;width:fit-content;overflow:hidden}
.qty-btn{width:40px;height:40px;border:none;background:#f5f5f5;font-size:1.2rem;cursor:pointer;display:flex;align-items:center;justify-content:center;color:#444;font-weight:700;font-family:inherit;transition:all .15s}
.qty-btn:hover{background:var(--red,#e8192c);color:white}
.qty-input{width:52px;height:40px;border:none;border-left:2px solid #e0e0e0;border-right:2px solid #e0e0e0;text-align:center;font-size:1rem;font-weight:700;color:var(--dark,#111);font-family:inherit;outline:none;background:white}
.qty-input::-webkit-inner-spin-button,.qty-input::-webkit-outer-spin-button{-webkit-appearance:none}
.qty-stock-note{font-size:.75rem;color:#aaa;margin-top:6px}
.variant-price-note{font-size:.78rem;color:#2563eb;font-weight:600;margin-top:6px;display:none}

/* ===== TAB THÔNG TIN ===== */
.pd-tabs-section{margin-top:40px;background:white;border-radius:16px;border:1.5px solid #f0f0f0;overflow:hidden}
.pd-tab-header{display:flex;border-bottom:2px solid #f0f0f0;overflow-x:auto;scrollbar-width:none}
.pd-tab-header::-webkit-scrollbar{display:none}
.pd-tab-btn{flex-shrink:0;padding:14px 24px;font-size:.88rem;font-weight:700;color:#888;border:none;background:none;cursor:pointer;font-family:inherit;border-bottom:3px solid transparent;margin-bottom:-2px;transition:all .2s;white-space:nowrap}
.pd-tab-btn:hover{color:var(--dark,#111)}
.pd-tab-btn.active{color:var(--red,#e8192c);border-bottom-color:var(--red,#e8192c)}
.pd-tab-content{display:none;padding:24px}
.pd-tab-content.active{display:block}

/* Bảng thông số */
.spec-table{width:100%;border-collapse:collapse;font-size:.88rem}
.spec-table tr{border-bottom:1px solid #f5f5f5}
.spec-table tr:last-child{border-bottom:none}
.spec-table tr:nth-child(even){background:#fafafa}
.spec-key{padding:11px 14px;color:#666;font-weight:600;width:40%;vertical-align:top}
.spec-val{padding:11px 14px;color:var(--dark,#111);font-weight:500}

/* Tính năng nổi bật */
.hl-list{list-style:none;padding:0;margin:0}
.hl-list li{display:flex;align-items:flex-start;gap:10px;padding:9px 0;border-bottom:1px solid #f8f8f8;font-size:.92rem;color:#444;line-height:1.6}
.hl-list li:last-child{border-bottom:none}
.hl-list li::before{content:'✓';color:var(--red,#e8192c);font-weight:800;flex-shrink:0;margin-top:1px}

/* Trong hộp có gì */
.inbox-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(140px,1fr));gap:12px}
.inbox-item{display:flex;align-items:center;gap:10px;background:#f9f9f9;border-radius:10px;padding:12px 14px;font-size:.86rem;color:#444;font-weight:500;border:1.5px solid #f0f0f0}
.inbox-item::before{content:'📦';font-size:1.1rem;flex-shrink:0}

.related-section{margin-top:48px;padding-bottom:60px}
.related-section h3{font-size:1.2rem;font-weight:800;color:var(--dark,#111);margin-bottom:20px;padding-bottom:14px;border-bottom:2px solid #f0f0f0}
</style>

<div class="container">
<div class="detail-wrap">

  <div class="breadcrumb">
    <a href="index.php">Trang chủ</a><span>›</span>
    <span><?php echo $product['category_name']??'Sản phẩm'; ?></span><span>›</span>
    <span><?php echo htmlspecialchars($product['name']); ?></span>
  </div>

  <div class="pd-wrap">

    <!-- SLIDER -->
    <div>
      <div class="pd-gallery">
        <div class="pd-thumbs-col <?php echo $img_count<=1?'single':''; ?>" id="pdThumbsCol">
          <?php foreach($all_images as $i=>$img): ?>
          <div class="pd-thumb <?php echo $i===0?'active':''; ?>" onclick="pdGo(<?php echo $i; ?>)" id="pdth<?php echo $i; ?>">
            <img src="images/<?php echo htmlspecialchars($img); ?>" alt="ảnh <?php echo $i+1; ?>">
          </div>
          <?php endforeach; ?>
        </div>

        <div class="pd-main-img-wrap" id="pdMainWrap">
          <?php if(!empty($product['sale_price'])): $pct=round((1-$product['sale_price']/$product['price'])*100); ?>
          <div class="pd-sale-badge">-<?php echo $pct; ?>%</div>
          <?php endif; ?>
          <button class="pd-nav pd-prev <?php echo $img_count<=1?'hidden':''; ?>" onclick="pdNav(-1)">&#8249;</button>
          <button class="pd-nav pd-next <?php echo $img_count<=1?'hidden':''; ?>" onclick="pdNav(1)">&#8250;</button>
          <div class="pd-main-track" id="pdTrack">
            <?php if($img_count>0): foreach($all_images as $img): ?>
            <div class="pd-main-slide">
              <img src="images/<?php echo htmlspecialchars($img); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
            </div>
            <?php endforeach; else: ?>
            <div class="pd-main-slide"><div class="pd-no-img">📷</div></div>
            <?php endif; ?>
          </div>
        </div>
      </div>

      <?php if($img_count>1): ?>
      <div class="pd-dots" id="pdDots">
        <?php for($i=0;$i<$img_count;$i++): ?>
        <button class="pd-dot <?php echo $i===0?'active':''; ?>" onclick="pdGo(<?php echo $i; ?>)"></button>
        <?php endfor; ?>
      </div>
      <?php endif; ?>
    </div>

    <!-- THÔNG TIN -->
    <div class="detail-info">
      <?php if($product['category_name']): ?>
      <span class="detail-category"><?php echo $product['category_name']; ?></span>
      <?php endif; ?>

      <h1 class="detail-name"><?php echo htmlspecialchars($product['name']); ?></h1>

      <?php if(!empty($product['sale_price'])&&$product['sale_price']>0): ?>
      <div class="price-sale" id="displayPrice"><?php echo number_format($product['sale_price']); ?>đ</div>
      <div class="price-original"><?php echo number_format($product['price']); ?>đ</div>
      <div class="price-save">💰 Tiết kiệm <?php echo number_format($product['price']-$product['sale_price']); ?>đ (<?php echo $pct??round((1-$product['sale_price']/$product['price'])*100); ?>%)</div>
      <?php else: ?>
      <div class="detail-price" id="displayPrice"><?php echo number_format($product['price']); ?><span>đ</span></div>
      <?php endif; ?>
      <div class="variant-price-note" id="variantPriceNote"></div>

      <div class="detail-stock <?php echo $product['stock']>0?'in-stock':'out-stock'; ?>" style="margin-top:14px" id="stockStatus">
        <?php echo $product['stock']>0?'✓ Còn hàng ('.$product['stock'].' sản phẩm)':'✗ Hết hàng'; ?>
      </div>

      <?php if($has_variants): ?>
      <div class="variant-section">
        <?php if(!empty($colors)): ?>
        <div class="variant-label">Màu sắc: <span class="sel-val" id="selColorLabel">— Chọn màu</span></div>
        <div class="color-options">
          <?php foreach($colors as $c): $cname=$c['color']; $hex=$color_hex[$cname]??'#cccccc'; ?>
          <button class="color-btn" data-color="<?php echo htmlspecialchars($cname); ?>"
            style="background-color:<?php echo $hex; ?>;" title="<?php echo htmlspecialchars($cname); ?>"
            onclick="selectColor(this,'<?php echo htmlspecialchars($cname,ENT_QUOTES); ?>')"></button>
          <?php endforeach; ?>
        </div>
        <?php endif; ?>
        <?php if($is_iphone&&!empty($storages)): ?>
        <div class="variant-label">Phiên bản: <span class="sel-val" id="selStorageLabel">— Chọn dung lượng</span></div>
        <div class="storage-options">
          <?php foreach($storages as $s): ?>
          <button class="storage-btn" data-storage="<?php echo htmlspecialchars($s); ?>"
            onclick="selectStorage(this,'<?php echo htmlspecialchars($s,ENT_QUOTES); ?>')"><?php echo htmlspecialchars($s); ?></button>
          <?php endforeach; ?>
        </div>
        <?php endif; ?>
      </div>
      <?php endif; ?>

      <div class="qty-section">
        <div class="variant-label">Số lượng:</div>
        <div class="qty-wrap">
          <button class="qty-btn" onclick="changeQty(-1)">−</button>
          <input type="number" class="qty-input" id="qtyInput" value="1" min="1" max="99" readonly>
          <button class="qty-btn" onclick="changeQty(1)">+</button>
        </div>
        <div class="qty-stock-note" id="qtyStockNote"></div>
      </div>

      <div class="detail-actions">
        <?php if($product['stock']>0): ?>
        <a href="#" class="btn-buy" onclick="addToCart();return false;">🛒 Thêm vào giỏ hàng</a>
        <a href="#" class="btn-buy" style="background:#16a34a;box-shadow:0 8px 20px rgba(22,163,74,0.3)" onclick="buyNow();return false;">⚡ Mua ngay</a>
        <?php else: ?>
        <button class="btn-buy" disabled style="opacity:.5;cursor:not-allowed">Hết hàng</button>
        <?php endif; ?>
        <a href="javascript:history.back()" class="btn-back">← Quay lại</a>
      </div>

      <div class="detail-meta">
        <span>🏷 Mã SP: #<?php echo str_pad($product['id'],4,'0',STR_PAD_LEFT); ?></span>
        <?php if(isset($_SESSION['user_role'])&&$_SESSION['user_role']==='admin'): ?>
        <a href="admin/edit_product.php?id=<?php echo $product['id']; ?>" class="btn-del" style="color:#2563eb;">✏️ Sửa</a>
        <a href="delete_product.php?id=<?php echo $product['id']; ?>" class="btn-del" onclick="return confirm('Xóa sản phẩm này?')">🗑 Xóa</a>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <!-- ===== TAB THÔNG TIN ===== -->
  <?php if($has_spec || $has_hl || $has_inbox): ?>
  <div class="pd-tabs-section">
    <div class="pd-tab-header">
      <?php if($has_spec): ?>
      <button class="pd-tab-btn <?php echo $default_tab==='spec'?'active':''; ?>" onclick="switchTab('spec',this)">📋 Thông số kỹ thuật</button>
      <?php endif; ?>
      <?php if($has_hl): ?>
      <button class="pd-tab-btn <?php echo $default_tab==='highlight'?'active':''; ?>" onclick="switchTab('highlight',this)">⭐ Tính năng nổi bật</button>
      <?php endif; ?>
      <?php if($has_inbox): ?>
      <button class="pd-tab-btn <?php echo $default_tab==='inbox'?'active':''; ?>" onclick="switchTab('inbox',this)">📦 Trong hộp có gì</button>
      <?php endif; ?>
    </div>

    <!-- Tab thông số kỹ thuật -->
    <?php if($has_spec): ?>
    <div class="pd-tab-content <?php echo $default_tab==='spec'?'active':''; ?>" id="tab-spec">
      <table class="spec-table">
        <?php for($i=0;$i<count($spec_lines);$i+=2): ?>
        <?php if(isset($spec_lines[$i+1])): ?>
        <tr>
          <td class="spec-key"><?php echo htmlspecialchars($spec_lines[$i]); ?></td>
          <td class="spec-val"><?php echo htmlspecialchars($spec_lines[$i+1]); ?></td>
        </tr>
        <?php else: ?>
        <tr><td colspan="2" class="spec-key" style="font-weight:800;color:#333;padding-top:16px"><?php echo htmlspecialchars($spec_lines[$i]); ?></td></tr>
        <?php endif; ?>
        <?php endfor; ?>
      </table>
    </div>
    <?php endif; ?>

    <!-- Tab tính năng nổi bật -->
    <?php if($has_hl): ?>
    <div class="pd-tab-content <?php echo $default_tab==='highlight'?'active':''; ?>" id="tab-highlight">
      <ul class="hl-list">
        <?php foreach($hl_lines as $line): ?>
        <li><?php echo htmlspecialchars($line); ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
    <?php endif; ?>

    <!-- Tab trong hộp có gì -->
    <?php if($has_inbox): ?>
    <div class="pd-tab-content <?php echo $default_tab==='inbox'?'active':''; ?>" id="tab-inbox">
      <div class="inbox-grid">
        <?php foreach($inbox_lines as $item): ?>
        <div class="inbox-item"><?php echo htmlspecialchars($item); ?></div>
        <?php endforeach; ?>
      </div>
    </div>
    <?php endif; ?>
  </div>
  <?php endif; ?>

  <!-- Sản phẩm liên quan -->
  <?php if(mysqli_num_rows($res_related)>0): ?>
  <div class="related-section">
    <h3>Sản phẩm liên quan</h3>
    <div class="product-grid">
      <?php while($rel=mysqli_fetch_assoc($res_related)): ?>
      <div class="product-card">
        <a href="product_detail.php?id=<?php echo $rel['id']; ?>">
          <div class="product-img-wrap">
            <?php if(!empty($rel['image'])): ?>
            <img src="images/<?php echo $rel['image']; ?>" alt="<?php echo $rel['name']; ?>">
            <?php else: ?><div class="no-image">📷</div><?php endif; ?>
          </div>
          <div class="product-info">
            <h3 class="product-name"><?php echo $rel['name']; ?></h3>
            <?php if(!empty($rel['sale_price'])): ?>
            <p class="product-price"><?php echo number_format($rel['sale_price']); ?>đ</p>
            <p style="font-size:.75rem;color:#aaa;text-decoration:line-through"><?php echo number_format($rel['price']); ?>đ</p>
            <?php else: ?>
            <p class="product-price"><?php echo number_format($rel['price']); ?>đ</p>
            <?php endif; ?>
          </div>
        </a>
        <div class="product-actions"><span></span>
          <a href="add_to_cart.php?id=<?php echo $rel['id']; ?>" class="btn-cart">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
          </a>
        </div>
      </div>
      <?php endwhile; ?>
    </div>
  </div>
  <?php endif; ?>

</div>
</div>

<script>
function switchTab(id, btn) {
    document.querySelectorAll('.pd-tab-content').forEach(t => t.classList.remove('active'));
    document.querySelectorAll('.pd-tab-btn').forEach(b => b.classList.remove('active'));
    document.getElementById('tab-' + id).classList.add('active');
    btn.classList.add('active');
}

const PRODUCT_ID=<?php echo $id;?>,IS_IPHONE=<?php echo $is_iphone?'true':'false';?>,HAS_VARIANTS=<?php echo $has_variants?'true':'false';?>;
const VARIANTS=<?php echo json_encode($variants);?>,BASE_STOCK=<?php echo (int)$product['stock'];?>,IMG_COUNT=<?php echo $img_count;?>;
let selectedColor=null,selectedStorage=null,currentVariant=null,currentQty=1,currentStock=BASE_STOCK;

let pdCur=0;
const pdTrack=document.getElementById('pdTrack');
const pdDots=document.querySelectorAll('.pd-dot');
function pdGo(n){
    if(!IMG_COUNT)return;
    pdCur=((n%IMG_COUNT)+IMG_COUNT)%IMG_COUNT;
    pdTrack.style.transform=`translateX(-${pdCur*100}%)`;
    document.querySelectorAll('.pd-thumb').forEach((t,i)=>t.classList.toggle('active',i===pdCur));
    pdDots.forEach((d,i)=>d.classList.toggle('active',i===pdCur));
    const th=document.getElementById('pdth'+pdCur);
    if(th)th.scrollIntoView({block:'nearest',behavior:'smooth'});
}
function pdNav(d){pdGo(pdCur+d);}
const mw=document.getElementById('pdMainWrap');
if(mw){let tx=0;mw.addEventListener('touchstart',e=>{tx=e.touches[0].clientX;},{passive:true});mw.addEventListener('touchend',e=>{const d=tx-e.changedTouches[0].clientX;if(Math.abs(d)>40)pdNav(d>0?1:-1);});}

function findVariant(c,s){return VARIANTS.find(v=>(!c||v.color===c)&&(!s||v.storage===s))||null;}
function updateStorageAvailability(){if(!IS_IPHONE)return;document.querySelectorAll('.storage-btn').forEach(btn=>{const v=findVariant(selectedColor,btn.dataset.storage);btn.classList.toggle('out-stock',selectedColor&&(!v||parseInt(v.stock)===0));});}
function updateVariantInfo(){
    const v=IS_IPHONE?findVariant(selectedColor,selectedStorage):findVariant(selectedColor,null);
    currentVariant=v;
    const note=document.getElementById('variantPriceNote'),stockEl=document.getElementById('stockStatus');
    if(v){
        if(v.price&&parseInt(v.price)>0){const pe=document.getElementById('displayPrice');if(pe)pe.innerHTML=parseInt(v.price).toLocaleString('vi-VN')+'đ';if(note){note.style.display='block';note.textContent='✓ Giá theo phiên bản đã chọn';}}else{if(note)note.style.display='none';}
        currentStock=parseInt(v.stock)||BASE_STOCK;
        if(stockEl){if(currentStock>0){stockEl.className='detail-stock in-stock';stockEl.textContent='✓ Còn hàng ('+currentStock+' sản phẩm)';}else{stockEl.className='detail-stock out-stock';stockEl.textContent='✗ Hết hàng phiên bản này';}}
        const qn=document.getElementById('qtyStockNote');if(qn)qn.textContent=currentStock>0?'Tối đa '+currentStock+' sản phẩm':'';
        if(currentQty>currentStock){currentQty=Math.max(1,currentStock);document.getElementById('qtyInput').value=currentQty;}
    }else{if(note)note.style.display='none';currentStock=BASE_STOCK;}
}
function selectColor(btn,color){document.querySelectorAll('.color-btn').forEach(b=>b.classList.remove('active'));btn.classList.add('active');selectedColor=color;const l=document.getElementById('selColorLabel');if(l)l.textContent=color;updateStorageAvailability();updateVariantInfo();}
function selectStorage(btn,storage){if(btn.classList.contains('out-stock'))return;document.querySelectorAll('.storage-btn').forEach(b=>b.classList.remove('active'));btn.classList.add('active');selectedStorage=storage;const l=document.getElementById('selStorageLabel');if(l)l.textContent=storage;updateVariantInfo();}
function changeQty(d){const inp=document.getElementById('qtyInput');let v=parseInt(inp.value)+d;v=Math.max(1,v);if(currentStock>0)v=Math.min(v,currentStock);currentQty=v;inp.value=v;}
function buildUrl(redirect){
    const qty=document.getElementById('qtyInput').value,vid=currentVariant?currentVariant.id:'',color=selectedColor?encodeURIComponent(selectedColor):'',storage=selectedStorage?encodeURIComponent(selectedStorage):'';
    const hasColors=document.querySelectorAll('.color-btn').length>0,hasStorages=document.querySelectorAll('.storage-btn').length>0;
    if(HAS_VARIANTS&&hasColors&&!selectedColor){alert('Vui lòng chọn màu sắc!');return null;}
    if(IS_IPHONE&&hasStorages&&!selectedStorage){alert('Vui lòng chọn phiên bản!');return null;}
    return `add_to_cart.php?id=${PRODUCT_ID}&qty=${qty}&variant_id=${vid}&color=${color}&storage=${storage}&redirect=${redirect}`;
}
function addToCart(){const u=buildUrl('back');if(u)window.location.href=u;}
function buyNow(){const u=buildUrl('checkout');if(u)window.location.href=u;}
</script>

<?php include 'footer.php'; ?>
</body>
</html>