<?php
require_once("auth.php");
require_once("../config/database.php");

// Đổi trạng thái
if(isset($_GET['status']) && isset($_GET['id'])) {
    $oid     = (int)$_GET['id'];
    $status  = mysqli_real_escape_string($conn, $_GET['status']);
    $allowed = ['pending','processing','completed','cancelled','refunding','refunded'];
    if(in_array($status, $allowed)) {
        mysqli_query($conn, "UPDATE orders SET status='$status' WHERE id=$oid");
    }
    header("Location: orders.php?filter=" . ($_GET['filter'] ?? 'all'));
    exit;
}

$filter = isset($_GET['filter']) ? $_GET['filter'] : 'all';
$where  = $filter !== 'all' ? "WHERE o.status = '$filter'" : '';

$orders = mysqli_query($conn, "SELECT o.*, u.name as user_name, u.email FROM orders o LEFT JOIN users u ON o.user_id = u.id $where ORDER BY o.created_at DESC");
$total  = mysqli_num_rows($orders);

$cnt = [];
foreach(['pending','processing','completed','cancelled','refunding','refunded'] as $s) {
    $r = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM orders WHERE status='$s'"));
    $cnt[$s] = $r['c'];
}
$cnt['all'] = array_sum($cnt);

$all_orders = mysqli_query($conn, "SELECT o.*, u.name as user_name, u.email FROM orders o LEFT JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC");
$orders_map = [];
while($o = mysqli_fetch_assoc($all_orders)) {
    $oid   = $o['id'];
    $itres = mysqli_query($conn, "SELECT * FROM order_items WHERE order_id=$oid");
    $o['items'] = [];
    while($it = mysqli_fetch_assoc($itres)) {
        $prod = mysqli_fetch_assoc(mysqli_query($conn, "SELECT image FROM products WHERE id={$it['product_id']} LIMIT 1"));
        $it['image'] = $prod['image'] ?? '';
        $o['items'][] = $it;
    }
    $orders_map[$oid] = $o;
}

$status_label = ['pending'=>'⏳ Chờ xử lý','processing'=>'🔄 Đang xử lý','completed'=>'✅ Hoàn thành','cancelled'=>'❌ Đã hủy','refunding'=>'↩️ Đang hoàn hàng','refunded'=>'✅ Đã hoàn hàng'];
$status_color = ['pending'=>'#d97706','processing'=>'#2563eb','completed'=>'#16a34a','cancelled'=>'#e8192c','refunding'=>'#7c3aed','refunded'=>'#0891b2'];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>Đơn hàng - Admin PDTSHOP</title>
<link rel="stylesheet" href="admin.css">
<style>
.filter-tabs{display:flex;gap:8px;margin-bottom:20px;flex-wrap:wrap}
.filter-tab{padding:8px 18px;border-radius:50px;font-size:.82rem;font-weight:700;text-decoration:none;border:1.5px solid #e0e0e0;color:#888;transition:all .2s}
.filter-tab.active,.filter-tab:hover{background:var(--red);color:white;border-color:var(--red)}
.filter-tab .badge{background:rgba(255,255,255,.3);border-radius:50px;padding:1px 7px;font-size:.72rem;margin-left:4px}
.filter-tab:not(.active) .badge{background:#f0f0f0;color:#888}
/* Màu riêng cho tab hoàn hàng */
.filter-tab.refund-tab.active,.filter-tab.refund-tab:hover{background:#7c3aed;border-color:#7c3aed}
.modal-overlay{display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:999;align-items:center;justify-content:center;padding:20px}
.modal-overlay.show{display:flex}
.modal-box{background:white;border-radius:20px;padding:32px;max-width:680px;width:100%;max-height:88vh;overflow-y:auto;position:relative}
.modal-close{position:absolute;top:16px;right:16px;background:none;border:none;font-size:1.4rem;cursor:pointer;color:#888}
.modal-box h3{font-size:1.1rem;font-weight:800;margin-bottom:20px;padding-bottom:14px;border-bottom:2px solid #f0f0f0}
.info-grid{display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:20px}
.info-item label{font-size:.72rem;font-weight:700;color:#888;letter-spacing:.5px;text-transform:uppercase;display:block;margin-bottom:4px}
.info-item p{font-size:.9rem;font-weight:600;color:#111}
.status-select{padding:6px 12px;border:1.5px solid #e0e0e0;border-radius:6px;font-size:.82rem;font-weight:600;cursor:pointer;outline:none}
.modal-products{margin:16px 0 20px}
.modal-products h4{font-size:.82rem;font-weight:700;color:#888;text-transform:uppercase;letter-spacing:.5px;margin-bottom:12px}
.modal-product-item{display:flex;align-items:center;gap:12px;padding:10px 0;border-bottom:1px solid #f5f5f5}
.modal-product-item:last-child{border:none}
.modal-product-img{width:52px;height:52px;object-fit:cover;border-radius:8px;background:#f5f5f5;flex-shrink:0}
.modal-product-name{flex:1;font-size:.88rem;font-weight:600;color:#111}
.modal-product-qty{font-size:.78rem;color:#888;margin-top:2px}
.modal-product-price{font-size:.9rem;font-weight:700;color:#e8192c;white-space:nowrap}
/* Badge hoàn hàng nổi bật */
.refund-badge{background:#f5f3ff;color:#7c3aed;border:1.5px solid #ddd6fe;padding:8px 14px;border-radius:10px;font-size:.82rem;font-weight:600;margin-bottom:16px;display:flex;align-items:center;gap:8px}
</style>
</head>
<body>
<?php include 'sidebar.php'; ?>
<div class="admin-main">
<?php include 'topbar.php'; ?>
<div class="admin-content">

<div class="page-header">
    <h1 class="admin-page-title">Đơn hàng <span class="count-badge"><?php echo $total; ?></span></h1>
</div>

<div class="filter-tabs">
    <?php
    $labels = ['all'=>'Tất cả','pending'=>'Chờ xử lý','processing'=>'Đang xử lý','completed'=>'Hoàn thành','cancelled'=>'Đã hủy','refunding'=>'↩️ Hoàn hàng','refunded'=>'✅ Đã hoàn'];
    foreach($labels as $key=>$label):
        $isRefund = in_array($key,['refunding','refunded']);
    ?>
    <a href="orders.php?filter=<?php echo $key; ?>" class="filter-tab <?php echo $filter==$key?'active':''; ?> <?php echo $isRefund?'refund-tab':''; ?>">
        <?php echo $label; ?> <span class="badge"><?php echo $cnt[$key]??0; ?></span>
    </a>
    <?php endforeach; ?>
</div>

<div class="admin-card">
<table class="admin-table">
    <thead>
        <tr>
            <th>#</th><th>Khách hàng</th><th>SĐT</th><th>Địa chỉ</th>
            <th>Thanh toán</th><th>Tổng tiền</th><th>Trạng thái</th>
            <th>Ngày đặt</th><th>Chi tiết</th>
        </tr>
    </thead>
    <tbody>
    <?php if($total > 0): ?>
    <?php while($o = mysqli_fetch_assoc($orders)): ?>
    <tr <?php echo in_array($o['status'],['refunding','refunded'])?'style="background:#faf5ff"':''; ?>>
        <td><strong>#<?php echo $o['id']; ?></strong></td>
        <td>
            <div style="font-weight:600"><?php echo htmlspecialchars($o['fullname']??$o['user_name']??'Khách'); ?></div>
            <div style="font-size:.75rem;color:#888"><?php echo htmlspecialchars($o['email']??''); ?></div>
        </td>
        <td><?php echo htmlspecialchars($o['phone']??'-'); ?></td>
        <td style="max-width:180px;font-size:.82rem;color:#444;line-height:1.4"><?php echo htmlspecialchars($o['address']??'-'); ?></td>
        <td>
            <?php if(($o['payment_method']??'')==='bank'): ?>
            <span style="background:#fff0e0;color:#d97706;padding:3px 8px;border-radius:50px;font-size:.72rem;font-weight:700">🏦 Chuyển khoản</span>
            <?php else: ?>
            <span style="background:#f0fdf4;color:#16a34a;padding:3px 8px;border-radius:50px;font-size:.72rem;font-weight:700">💵 COD</span>
            <?php endif; ?>
        </td>
        <td class="price-red"><strong><?php echo number_format($o['total_amount']); ?>đ</strong></td>
        <td>
            <select class="status-select" onchange="changeStatus(<?php echo $o['id']; ?>,this.value)"
                style="color:<?php echo $status_color[$o['status']]??'#888'; ?>">
                <option value="pending"    <?php echo $o['status']==='pending'   ?'selected':''; ?>>⏳ Chờ xử lý</option>
                <option value="processing" <?php echo $o['status']==='processing'?'selected':''; ?>>🔄 Đang xử lý</option>
                <option value="completed"  <?php echo $o['status']==='completed' ?'selected':''; ?>>✅ Hoàn thành</option>
                <option value="cancelled"  <?php echo $o['status']==='cancelled' ?'selected':''; ?>>❌ Đã hủy</option>
                <option value="refunding"  <?php echo $o['status']==='refunding' ?'selected':''; ?>>↩️ Đang hoàn hàng</option>
                <option value="refunded"   <?php echo $o['status']==='refunded'  ?'selected':''; ?>>✅ Đã hoàn hàng</option>
            </select>
        </td>
        <td style="font-size:.82rem;white-space:nowrap"><?php echo date('d/m/Y H:i',strtotime($o['created_at'])); ?></td>
        <td><button onclick="showDetail(<?php echo $o['id']; ?>)" class="btn-edit" style="white-space:nowrap">👁 Xem</button></td>
    </tr>
    <?php endwhile; ?>
    <?php else: ?>
    <tr><td colspan="9" style="text-align:center;padding:60px;color:#888"><p style="font-size:3rem;margin-bottom:12px">🛒</p><p>Chưa có đơn hàng nào</p></td></tr>
    <?php endif; ?>
    </tbody>
</table>
</div>
</div>
</div>

<!-- Modal chi tiết -->
<div class="modal-overlay" id="modalOverlay" onclick="closeModal(event)">
<div class="modal-box" id="modalBox">
    <button class="modal-close" onclick="document.getElementById('modalOverlay').classList.remove('show')">✕</button>
    <div id="modalContent">Đang tải...</div>
</div>
</div>

<script>
const ordersData = <?php echo json_encode($orders_map, JSON_UNESCAPED_UNICODE); ?>;

function showDetail(id) {
    const o = ordersData[id];
    if(!o) return;

    const statusLabels = {pending:'⏳ Chờ xử lý',processing:'🔄 Đang xử lý',completed:'✅ Hoàn thành',cancelled:'❌ Đã hủy',refunding:'↩️ Đang hoàn hàng',refunded:'✅ Đã hoàn hàng'};
    const statusColors = {pending:'#d97706',processing:'#2563eb',completed:'#16a34a',cancelled:'#e8192c',refunding:'#7c3aed',refunded:'#0891b2'};
    const payLabel = o.payment_method=='bank' ? '🏦 Chuyển khoản ngân hàng' : '💵 Thanh toán khi nhận (COD)';

    let itemsHtml = '';
    if(o.items && o.items.length > 0) {
        o.items.forEach(item => {
            const imgSrc = item.image ? `../images/${item.image}` : '';
            const imgTag = imgSrc
                ? `<img src="${imgSrc}" class="modal-product-img" onerror="this.style.display='none'">`
                : `<div class="modal-product-img" style="display:flex;align-items:center;justify-content:center;font-size:1.2rem">📷</div>`;
            const subtotal = parseInt(item.price)*parseInt(item.quantity);
            itemsHtml += `<div class="modal-product-item">${imgTag}<div class="modal-product-name">${item.product_name}<div class="modal-product-qty">x${item.quantity} × ${parseInt(item.price).toLocaleString('vi')}đ</div></div><div class="modal-product-price">${subtotal.toLocaleString('vi')}đ</div></div>`;
        });
    } else {
        itemsHtml = '<p style="color:#888;font-size:.85rem;text-align:center;padding:12px 0">Không có thông tin sản phẩm</p>';
    }

    // Hiển thị lý do hoàn hàng nếu có
    let refundHtml = '';
    if(o.status==='refunding'||o.status==='refunded') {
        const noteLines = (o.note||'').split('\n');
        const refundNote = noteLines.find(l=>l.includes('[HOÀN HÀNG]'));
        if(refundNote) {
            refundHtml = `<div class="refund-badge">↩️ Lý do hoàn hàng: ${refundNote.replace('[HOÀN HÀNG]','').trim()}</div>`;
        }
    }

    // Nút hành động theo trạng thái
    let actionHtml = '';
    if(o.status==='refunding') {
        actionHtml = `
            <a href="orders.php?id=${o.id}&status=refunded&filter=<?php echo $filter; ?>" class="btn-edit" style="text-decoration:none;background:#0891b2;color:white">✅ Xác nhận đã hoàn hàng</a>
            <a href="orders.php?id=${o.id}&status=completed&filter=<?php echo $filter; ?>" class="btn-edit" style="text-decoration:none" onclick="return confirm('Từ chối yêu cầu hoàn hàng?')">❌ Từ chối hoàn hàng</a>`;
    } else {
        actionHtml = `
            <a href="orders.php?id=${o.id}&status=processing&filter=<?php echo $filter; ?>" class="btn-edit" style="text-decoration:none">🔄 Đang xử lý</a>
            <a href="orders.php?id=${o.id}&status=completed&filter=<?php echo $filter; ?>" class="btn-edit" style="text-decoration:none;background:#16a34a;color:white">✅ Hoàn thành</a>
            <a href="orders.php?id=${o.id}&status=cancelled&filter=<?php echo $filter; ?>" class="btn-del" style="text-decoration:none" onclick="return confirm('Hủy đơn hàng này?')">❌ Hủy đơn</a>`;
    }

    document.getElementById('modalContent').innerHTML = `
        <h3>📋 Chi tiết đơn hàng #${o.id}</h3>
        ${refundHtml}
        <div class="info-grid">
            <div class="info-item"><label>👤 Khách hàng</label><p>${o.fullname||o.user_name||'Khách'}</p></div>
            <div class="info-item"><label>📧 Email</label><p>${o.email||'-'}</p></div>
            <div class="info-item"><label>📞 Số điện thoại</label><p>${o.phone||'-'}</p></div>
            <div class="info-item"><label>💳 Thanh toán</label><p>${payLabel}</p></div>
            <div class="info-item" style="grid-column:1/-1"><label>📍 Địa chỉ giao hàng</label><p>${o.address||'-'}</p></div>
            ${o.note?`<div class="info-item" style="grid-column:1/-1"><label>📝 Ghi chú</label><p>${o.note}</p></div>`:''}
        </div>
        <div class="modal-products"><h4>🛒 Sản phẩm đã đặt</h4>${itemsHtml}</div>
        <div style="display:flex;justify-content:space-between;align-items:center;padding:14px 0;border-top:2px solid #f0f0f0;margin-top:4px">
            <strong>Tổng cộng</strong>
            <strong style="color:#e8192c;font-size:1.2rem">${parseInt(o.total_amount).toLocaleString('vi')}đ</strong>
        </div>
        <div style="display:flex;justify-content:space-between;align-items:center;padding-top:12px;border-top:1px solid #f0f0f0;margin-top:4px">
            <div><label style="font-size:.72rem;font-weight:700;color:#888;text-transform:uppercase;display:block;margin-bottom:4px">Trạng thái</label>
            <p style="color:${statusColors[o.status]};font-weight:700">${statusLabels[o.status]}</p></div>
            <div style="font-size:.82rem;color:#888">🕐 ${new Date(o.created_at).toLocaleString('vi-VN')}</div>
        </div>
        <div style="display:flex;gap:8px;margin-top:20px;flex-wrap:wrap">${actionHtml}</div>`;

    document.getElementById('modalOverlay').classList.add('show');
}

function closeModal(e) {
    if(e.target===document.getElementById('modalOverlay'))
        document.getElementById('modalOverlay').classList.remove('show');
}

function changeStatus(id,status) {
    if(confirm('Đổi trạng thái đơn hàng #'+id+'?'))
        window.location=`orders.php?id=${id}&status=${status}&filter=<?php echo $filter; ?>`;
}
</script>
</body>
</html>