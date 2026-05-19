<?php
session_start();
include("config/database.php");

if(!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }

$uid    = (int)$_SESSION['user_id'];
$orders = mysqli_query($conn, "SELECT * FROM orders WHERE user_id=$uid ORDER BY created_at DESC");
$total  = mysqli_num_rows($orders);

$orders_data = [];
while($o = mysqli_fetch_assoc($orders)) {
    $oid = $o['id'];
    $items = mysqli_query($conn, "SELECT oi.*, p.image FROM order_items oi LEFT JOIN products p ON oi.product_id=p.id WHERE oi.order_id=$oid");
    $o['items'] = [];
    while($it = mysqli_fetch_assoc($items)) $o['items'][] = $it;
    $orders_data[] = $o;
}

$status_label = ['pending'=>'⏳ Chờ xử lý','processing'=>'🔄 Đang xử lý','completed'=>'✅ Hoàn thành','cancelled'=>'❌ Đã hủy','refunding'=>'🔄 Đang hoàn hàng','refunded'=>'✅ Đã hoàn hàng'];
$status_color = ['pending'=>'#d97706','processing'=>'#2563eb','completed'=>'#16a34a','cancelled'=>'#e8192c','refunding'=>'#7c3aed','refunded'=>'#0891b2'];
$status_bg    = ['pending'=>'#fffbf0','processing'=>'#f0f7ff','completed'=>'#f0fdf4','cancelled'=>'#fff1f2','refunding'=>'#f5f3ff','refunded'=>'#ecfeff'];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Đơn hàng của tôi - PDTSHOP</title>
<link rel="stylesheet" href="style.css">
<style>
.my-orders-wrap{max-width:900px;margin:32px auto;padding-bottom:60px}
.order-card{background:white;border-radius:16px;border:1px solid #efefef;margin-bottom:20px;overflow:hidden;transition:box-shadow .2s}
.order-card:hover{box-shadow:0 6px 24px rgba(0,0,0,.08)}
.order-card-header{display:flex;align-items:center;justify-content:space-between;padding:16px 24px;border-bottom:1px solid #f5f5f5;flex-wrap:wrap;gap:10px}
.order-id{font-size:.88rem;font-weight:800;color:var(--dark)}
.order-date{font-size:.78rem;color:var(--gray-3)}
.order-status{font-size:.78rem;font-weight:700;padding:5px 12px;border-radius:50px}
.order-items-list{padding:0 24px}
.order-item-row{display:flex;align-items:center;gap:14px;padding:14px 0;border-bottom:1px solid #f9f9f9}
.order-item-row:last-child{border:none}
.order-item-img{width:60px;height:60px;object-fit:cover;border-radius:8px;background:#f5f5f5;flex-shrink:0}
.order-item-info{flex:1}
.order-item-info h4{font-size:.88rem;font-weight:600;color:var(--dark);margin-bottom:3px}
.order-item-info p{font-size:.78rem;color:var(--gray-3)}
.order-item-subtotal{font-size:.9rem;font-weight:700;color:var(--red);white-space:nowrap}
.order-card-footer{display:flex;align-items:center;justify-content:space-between;padding:14px 24px;background:#fafafa;flex-wrap:wrap;gap:10px}
.order-total{font-size:.88rem;color:var(--gray-2)}
.order-total strong{color:var(--red);font-size:1rem}
.order-pay{font-size:.78rem;color:var(--gray-3)}
.btn-reorder{background:var(--red);color:white;border:none;padding:9px 20px;border-radius:50px;font-size:.82rem;font-weight:700;cursor:pointer;text-decoration:none;transition:all .2s}
.btn-reorder:hover{background:var(--red-dark);transform:translateY(-1px)}
.empty-orders{text-align:center;padding:80px 20px;background:white;border-radius:20px;border:1px solid #efefef}

/* Nút hoàn hàng */
.btn-refund{display:inline-flex;align-items:center;gap:6px;background:white;color:#7c3aed;border:1.5px solid #7c3aed;padding:8px 18px;border-radius:50px;font-size:.82rem;font-weight:700;cursor:pointer;text-decoration:none;transition:all .2s}
.btn-refund:hover{background:#7c3aed;color:white}

/* Modal hoàn hàng */
.modal-overlay{display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:9999;align-items:center;justify-content:center}
.modal-overlay.show{display:flex}
.modal-box{background:white;border-radius:16px;padding:32px;max-width:500px;width:90%;box-shadow:0 20px 60px rgba(0,0,0,.2)}
.modal-title{font-size:1.1rem;font-weight:800;color:#111;margin-bottom:6px}
.modal-sub{font-size:.85rem;color:#888;margin-bottom:24px}
.modal-box label{display:block;font-size:.85rem;font-weight:700;color:#444;margin-bottom:8px}
.modal-box textarea{width:100%;padding:12px;border:1.5px solid #e8e8e8;border-radius:10px;font-family:inherit;font-size:.9rem;resize:vertical;outline:none;transition:border-color .2s;box-sizing:border-box}
.modal-box textarea:focus{border-color:#7c3aed}
.modal-actions{display:flex;gap:10px;margin-top:20px}
.btn-submit-refund{flex:1;background:#7c3aed;color:white;border:none;padding:12px;border-radius:50px;font-size:.9rem;font-weight:700;cursor:pointer;font-family:inherit;transition:all .2s}
.btn-submit-refund:hover{background:#6d28d9}
.btn-cancel-modal{flex:1;background:#f5f5f5;color:#666;border:none;padding:12px;border-radius:50px;font-size:.9rem;font-weight:700;cursor:pointer;font-family:inherit;transition:all .2s}
.btn-cancel-modal:hover{background:#e8e8e8}
.refund-steps{background:#f5f3ff;border-radius:10px;padding:14px 16px;margin-bottom:20px}
.refund-steps p{font-size:.82rem;color:#7c3aed;font-weight:600;margin-bottom:6px}
.refund-steps ul{list-style:none;padding:0;margin:0}
.refund-steps li{font-size:.8rem;color:#6d28d9;padding:3px 0;display:flex;align-items:center;gap:6px}
.refund-steps li::before{content:'→';font-weight:800}
</style>
</head>
<body>
<?php include 'header.php'; ?>

<!-- Modal yêu cầu hoàn hàng -->
<div class="modal-overlay" id="refundModal">
  <div class="modal-box">
    <div class="modal-title">🔄 Yêu cầu hoàn hàng</div>
    <div class="modal-sub">Đơn hàng #<span id="refundOrderId"></span></div>

    <div class="refund-steps">
      <p>📋 Quy trình hoàn hàng:</p>
      <ul>
        <li>Gửi yêu cầu → Shop xác nhận trong 24h</li>
        <li>Gửi hàng về địa chỉ shop</li>
        <li>Shop kiểm tra → hoàn tiền trong 3-5 ngày</li>
      </ul>
    </div>

    <form method="POST" action="request_refund.php">
      <input type="hidden" name="order_id" id="refundOrderIdInput">
      <label>Lý do hoàn hàng *</label>
      <textarea name="reason" rows="4" placeholder="Mô tả lý do bạn muốn hoàn hàng..." required></textarea>
      <div class="modal-actions">
        <button type="button" class="btn-cancel-modal" onclick="closeRefund()">Hủy</button>
        <button type="submit" class="btn-submit-refund">📤 Gửi yêu cầu</button>
      </div>
    </form>
  </div>
</div>

<div class="my-orders-wrap">
  <div class="breadcrumb">
    <a href="index.php">Trang chủ</a><span>›</span>
    <span>Đơn hàng của tôi</span>
  </div>

  <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;flex-wrap:wrap;gap:12px">
    <h1 style="font-size:1.5rem;font-weight:800;color:var(--dark)">📋 Đơn hàng của tôi</h1>
    <span style="font-size:.85rem;color:var(--gray-3)"><?php echo $total; ?> đơn hàng</span>
  </div>

  <?php if($total > 0): ?>
  <?php foreach($orders_data as $o): ?>
  <div class="order-card">
    <div class="order-card-header">
      <div>
        <div class="order-id">Đơn hàng #<?php echo $o['id']; ?></div>
        <div class="order-date">📅 <?php echo date('d/m/Y H:i', strtotime($o['created_at'])); ?></div>
      </div>
      <div style="display:flex;align-items:center;gap:12px;flex-wrap:wrap">
        <?php if(($o['payment_method']??'')==='bank'): ?>
        <span style="font-size:.75rem;color:#d97706;font-weight:600">🏦 Chuyển khoản</span>
        <?php else: ?>
        <span style="font-size:.75rem;color:#16a34a;font-weight:600">💵 COD</span>
        <?php endif; ?>
        <span class="order-status" style="color:<?php echo $status_color[$o['status']]??'#888'; ?>;background:<?php echo $status_bg[$o['status']]??'#f5f5f5'; ?>">
          <?php echo $status_label[$o['status']]??$o['status']; ?>
        </span>
      </div>
    </div>

    <div class="order-items-list">
      <?php if(!empty($o['items'])): ?>
      <?php foreach($o['items'] as $it): ?>
      <div class="order-item-row">
        <?php if(!empty($it['image'])): ?>
        <img src="images/<?php echo $it['image']; ?>" class="order-item-img" alt="">
        <?php else: ?>
        <div class="order-item-img" style="display:flex;align-items:center;justify-content:center;font-size:1.5rem">📷</div>
        <?php endif; ?>
        <div class="order-item-info">
          <h4><?php echo htmlspecialchars($it['product_name']); ?></h4>
          <p>Số lượng: <?php echo $it['quantity']; ?> × <?php echo number_format($it['price']); ?>đ</p>
        </div>
        <div class="order-item-subtotal"><?php echo number_format($it['price']*$it['quantity']); ?>đ</div>
      </div>
      <?php endforeach; ?>
      <?php else: ?>
      <div style="padding:20px 0;color:#888;font-size:.85rem;text-align:center">Không có thông tin sản phẩm</div>
      <?php endif; ?>
    </div>

    <div class="order-card-footer">
      <div>
        <div class="order-total">Tổng cộng: <strong><?php echo number_format($o['total_amount']); ?>đ</strong></div>
        <?php if(!empty($o['address'])): ?>
        <div class="order-pay" style="margin-top:4px">📍 <?php echo htmlspecialchars($o['address']); ?></div>
        <?php endif; ?>
        <?php if(!empty($o['note'])): ?>
        <div class="order-pay" style="margin-top:2px">📝 <?php echo htmlspecialchars($o['note']); ?></div>
        <?php endif; ?>
      </div>
      <div style="display:flex;gap:10px;align-items:center;flex-wrap:wrap">
        <?php if($o['status'] === 'completed'): ?>
        <a href="#" class="btn-refund" onclick="openRefund(<?php echo $o['id']; ?>);return false">
          🔄 Hoàn hàng
        </a>
        <?php endif; ?>
        <a href="index.php" class="btn-reorder">🛍 Mua thêm</a>
      </div>
    </div>
  </div>
  <?php endforeach; ?>

  <?php else: ?>
  <div class="empty-orders">
    <p style="font-size:4rem;margin-bottom:16px">📦</p>
    <h3 style="font-size:1.3rem;font-weight:800;margin-bottom:10px">Chưa có đơn hàng nào</h3>
    <p style="color:var(--gray-3);margin-bottom:24px">Hãy khám phá các sản phẩm và đặt hàng ngay!</p>
    <a href="index.php" class="btn-shop-now">Mua sắm ngay →</a>
  </div>
  <?php endif; ?>
</div>

<script>
function openRefund(orderId) {
    document.getElementById('refundOrderId').textContent = orderId;
    document.getElementById('refundOrderIdInput').value = orderId;
    document.getElementById('refundModal').classList.add('show');
    document.body.style.overflow = 'hidden';
}
function closeRefund() {
    document.getElementById('refundModal').classList.remove('show');
    document.body.style.overflow = '';
}
// Click ngoài modal để đóng
document.getElementById('refundModal').addEventListener('click', function(e) {
    if(e.target === this) closeRefund();
});
</script>

<?php include 'footer.php'; ?>
</body>
</html>