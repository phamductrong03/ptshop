<?php
session_start();
include("config/database.php");

if(!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }
if(empty($_SESSION['cart']))     { header("Location: cart.php");  exit; }

// Chuẩn hóa cart cũ sang format mới
if(!empty($_SESSION['cart'])) {
    foreach($_SESSION['cart'] as $key => $val) {
        if(!is_array($val)) {
            $_SESSION['cart'][$key] = ['product_id'=>(int)$key,'variant_id'=>0,'color'=>'','storage'=>'','qty'=>(int)$val];
        }
    }
}

$items = [];
$total = 0;
if(!empty($_SESSION['cart'])) {
    $pids = array_unique(array_column($_SESSION['cart'], 'product_id'));
    $ids_str = implode(',', $pids);
    $res = mysqli_query($conn, "SELECT * FROM products WHERE id IN ($ids_str)");
    $pmap = [];
    while($p = mysqli_fetch_assoc($res)) $pmap[$p['id']] = $p;
    foreach($_SESSION['cart'] as $ckey => $ci) {
        $pid = (int)$ci['product_id'];
        if(!isset($pmap[$pid])) continue;
        $p     = $pmap[$pid];
        // Ưu tiên giá variant đã lưu trong session
        if(!empty($ci['unit_price']) && $ci['unit_price'] > 0) {
            $price = (float)$ci['unit_price'];
        } else {
            $price = (!empty($p['sale_price']) && $p['sale_price'] > 0) ? $p['sale_price'] : $p['price'];
        }
        $qty   = (int)$ci['qty'];
        $items[] = ['product'=>$p,'qty'=>$qty,'price'=>$price,'subtotal'=>$price*$qty,'color'=>$ci['color']??'','storage'=>$ci['storage']??''];
        $total += $price * $qty;
    }
}

$error = "";

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $fullname = mysqli_real_escape_string($conn, trim($_POST['fullname']));
    $phone    = mysqli_real_escape_string($conn, trim($_POST['phone']));
    $province = mysqli_real_escape_string($conn, trim($_POST['province']));
    $district = mysqli_real_escape_string($conn, trim($_POST['district']));
    $ward     = mysqli_real_escape_string($conn, trim($_POST['ward'] ?? ''));
    $address  = mysqli_real_escape_string($conn, trim($_POST['address']));
    $note     = mysqli_real_escape_string($conn, trim($_POST['note'] ?? ''));
    $payment  = $_POST['payment'];

    if(empty($fullname) || empty($phone) || empty($address) || empty($province) || empty($district)) {
        $error = "Vui lòng điền đầy đủ thông tin giao hàng!";
    } else {
        $full_addr = mysqli_real_escape_string($conn, "$address, $ward, $district, $province");

        // ① Tạo đơn hàng
        $sql = "INSERT INTO orders (user_id, total_amount, status, fullname, phone, address, payment_method, note, created_at)
                VALUES ({$_SESSION['user_id']}, $total, 'pending', '$fullname', '$phone', '$full_addr', '$payment', '$note', NOW())";

        if(mysqli_query($conn, $sql)) {
            $order_id = mysqli_insert_id($conn);

            // ② Lưu từng sản phẩm vào order_items
            foreach($items as $item) {
                $pid   = (int)$item['product']['id'];
                $pname = mysqli_real_escape_string($conn, $item['product']['name']);
                $price = $item['price'];
                $qty   = $item['qty'];
                mysqli_query($conn, "INSERT INTO order_items (order_id, product_id, product_name, price, quantity)
                                     VALUES ($order_id, $pid, '$pname', $price, $qty)");
            }

            // ③ Xóa giỏ hàng
            unset($_SESSION['cart']);
            header("Location: checkout.php?success=$payment&order=$order_id&total=$total");
            exit;
        } else {
            $error = "Lỗi tạo đơn hàng: " . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thanh toán - PDTSHOP</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .checkout-wrap { max-width: 1100px; margin: 32px auto; padding-bottom: 60px; }
        .checkout-grid { display: grid; grid-template-columns: 1fr 380px; gap: 24px; align-items: start; }
        .checkout-card { background: white; border-radius: 16px; border: 1px solid #efefef; padding: 28px; margin-bottom: 20px; }
        .checkout-card h3 { font-size: 1rem; font-weight: 800; color: var(--dark); margin-bottom: 20px; padding-bottom: 14px; border-bottom: 2px solid #f0f0f0; display: flex; align-items: center; gap: 8px; }
        .co-field { margin-bottom: 16px; }
        .co-field label { display: block; font-size: 0.82rem; font-weight: 700; color: var(--gray-2); margin-bottom: 7px; }
        .co-field input, .co-field select, .co-field textarea { width: 100%; padding: 11px 14px; border: 1.5px solid #e8e8e8; border-radius: 8px; font-size: 0.92rem; font-family: var(--font-main); outline: none; transition: border-color 0.2s; background: #fafafa; color: var(--dark); box-sizing: border-box; }
        .co-field input:focus, .co-field select:focus, .co-field textarea:focus { border-color: var(--red); background: white; }
        .co-row { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
        .payment-opts { display: flex; flex-direction: column; gap: 12px; }
        .payment-opt input[type=radio] { display: none; }
        .payment-opt label { display: flex; align-items: center; gap: 14px; padding: 14px 18px; border: 2px solid #e8e8e8; border-radius: 10px; cursor: pointer; transition: all 0.2s; }
        .payment-opt input:checked + label { border-color: var(--red); background: #fff5f5; }
        .payment-opt label .pay-icon { font-size: 1.5rem; flex-shrink: 0; }
        .payment-opt label .pay-info strong { display: block; font-size: 0.9rem; font-weight: 700; color: var(--dark); }
        .payment-opt label .pay-info span { font-size: 0.78rem; color: var(--gray-3); }
        .qr-section { display: none; margin-top: 16px; padding: 20px; background: #f9f9f9; border-radius: 10px; border: 1.5px dashed #e0e0e0; text-align: center; }
        .qr-section.show { display: block; }
        .qr-section img { width: 200px; height: 200px; border-radius: 8px; object-fit: cover; margin: 0 auto 16px; display: block; border: 3px solid white; box-shadow: 0 4px 16px rgba(0,0,0,0.1); }
        .bank-info { font-size: 0.85rem; color: var(--gray-2); text-align: left; background: white; border-radius: 8px; padding: 14px 16px; margin-top: 12px; }
        .bank-info p { display: flex; justify-content: space-between; border-bottom: 1px solid #f5f5f5; padding: 6px 0; }
        .bank-info p:last-child { border: none; }
        .order-items { margin-bottom: 20px; }
        .order-item { display: flex; align-items: center; gap: 12px; padding: 10px 0; border-bottom: 1px solid #f5f5f5; }
        .order-item img { width: 56px; height: 56px; object-fit: cover; border-radius: 8px; flex-shrink: 0; }
        .order-item-name { flex: 1; font-size: 0.85rem; font-weight: 600; color: var(--dark); }
        .order-item-qty { font-size: 0.78rem; color: var(--gray-3); }
        .order-item-price { font-size: 0.9rem; font-weight: 700; color: var(--red); white-space: nowrap; }
        .sum-row { display: flex; justify-content: space-between; font-size: 0.88rem; color: var(--gray-2); margin-bottom: 10px; }
        .sum-total { display: flex; justify-content: space-between; font-size: 1.1rem; font-weight: 800; color: var(--dark); padding-top: 14px; border-top: 2px solid #f0f0f0; margin-top: 14px; }
        .sum-total .price { color: var(--red); font-size: 1.3rem; }
        .btn-order { width: 100%; background: var(--red); color: white; border: none; padding: 16px; border-radius: 50px; font-size: 1rem; font-weight: 700; font-family: var(--font-main); cursor: pointer; transition: all 0.25s; box-shadow: 0 8px 20px var(--red-glow); margin-top: 16px; }
        .btn-order:hover { background: var(--red-dark); transform: translateY(-2px); }
        .success-wrap { max-width: 620px; margin: 60px auto; text-align: center; padding: 0 20px 60px; }
        @media (max-width: 768px) { .checkout-grid { grid-template-columns: 1fr; } .co-row { grid-template-columns: 1fr; } }
    </style>
</head>
<body>

<?php include 'header.php'; ?>

<?php if(isset($_GET['success'])): ?>
<div class="success-wrap">
    <?php $order_id = (int)$_GET['order']; $order_total = (float)$_GET['total']; ?>

    <?php if($_GET['success'] == 'bank'): ?>
        <div style="font-size:5rem; margin-bottom:20px;">🏦</div>
        <h2 style="font-size:1.6rem; font-weight:800; margin-bottom:10px;">Đặt hàng thành công!</h2>
        <p style="color:var(--gray-3); margin-bottom:24px;">Vui lòng chuyển khoản để hoàn tất đơn hàng <strong style="color:var(--red)">#<?php echo $order_id; ?></strong></p>
        <div style="background:white; border-radius:20px; border:1px solid #efefef; padding:32px; text-align:center; box-shadow:0 4px 24px rgba(0,0,0,0.06);">
            <p style="font-weight:700; font-size:1rem; margin-bottom:20px; color:var(--dark);">📱 Quét mã QR để thanh toán</p>
            <img src="images/qrthanhtoan.jpg" alt="QR Techcombank" style="width:220px; height:220px; border-radius:12px; object-fit:cover; margin:0 auto 20px; display:block; border:4px solid white; box-shadow:0 8px 24px rgba(0,0,0,0.12);">
            <div style="background:#f9f9f9; border-radius:12px; padding:20px; text-align:left; font-size:0.88rem; line-height:2.2; margin-bottom:16px;">
                <div style="display:flex; justify-content:space-between; border-bottom:1px solid #f0f0f0; padding-bottom:6px;"><span style="color:#888;">🏦 Ngân hàng</span><strong>Techcombank</strong></div>
                <div style="display:flex; justify-content:space-between; border-bottom:1px solid #f0f0f0; padding-bottom:6px;"><span style="color:#888;">💳 Số tài khoản</span><strong style="color:var(--red)">7808241003</strong></div>
                <div style="display:flex; justify-content:space-between; border-bottom:1px solid #f0f0f0; padding-bottom:6px;"><span style="color:#888;">👤 Chủ tài khoản</span><strong>PHẠM ĐỨC TRỌNG</strong></div>
                <div style="display:flex; justify-content:space-between; border-bottom:1px solid #f0f0f0; padding-bottom:6px;"><span style="color:#888;">💰 Số tiền</span><strong style="color:var(--red);"><?php echo number_format($order_total); ?>đ</strong></div>
                <div style="display:flex; justify-content:space-between;"><span style="color:#888;">📝 Nội dung CK</span><strong style="color:var(--red)">PDTSHOP <?php echo $order_id; ?></strong></div>
            </div>
            <p style="font-size:0.78rem; color:#aaa;">⚠ Vui lòng ghi đúng nội dung chuyển khoản để đơn hàng được xác nhận nhanh!</p>
        </div>
    <?php else: ?>
        <div style="font-size:5rem; margin-bottom:20px;">✅</div>
        <h2 style="font-size:1.6rem; font-weight:800; margin-bottom:10px;">Đặt hàng thành công!</h2>
        <p style="color:var(--gray-3);">Đơn hàng <strong style="color:var(--red)">#<?php echo $order_id; ?></strong> đã được ghi nhận.</p>
        <p style="color:var(--gray-3); margin-bottom:24px;">Chúng tôi sẽ liên hệ xác nhận và giao hàng sớm nhất!</p>
        <div style="background:white; border-radius:16px; border:1px solid #efefef; padding:24px; text-align:left; font-size:0.88rem; line-height:2.2; margin-bottom:24px;">
            <p>📦 Đơn hàng đang được chuẩn bị</p>
            <p>📞 Chúng tôi sẽ gọi xác nhận trong 30 phút</p>
            <p>🚚 Giao hàng trong 1-3 ngày làm việc</p>
            <p>💵 Thanh toán khi nhận hàng: <strong style="color:var(--red)"><?php echo number_format($order_total); ?>đ</strong></p>
        </div>
    <?php endif; ?>

    <a href="index.php" style="background:var(--red); color:white; padding:13px 32px; border-radius:50px; font-weight:700; text-decoration:none; display:inline-block; margin-top:24px;">← Tiếp tục mua sắm</a>
</div>

<?php else: ?>
<div class="checkout-wrap">
    <div class="breadcrumb">
        <a href="index.php">Trang chủ</a><span>›</span>
        <a href="cart.php">Giỏ hàng</a><span>›</span>
        <span>Thanh toán</span>
    </div>
    <h1 style="font-size:1.5rem; font-weight:800; color:var(--dark); margin-bottom:24px;">💳 Thanh toán</h1>

    <?php if($error): ?>
        <div class="alert alert-error" style="margin-bottom:20px;"><?php echo $error; ?></div>
    <?php endif; ?>

    <form method="POST">
    <div class="checkout-grid">
        <div>
            <div class="checkout-card">
                <h3>📦 Thông tin giao hàng</h3>
                <div class="co-row">
                    <div class="co-field">
                        <label>Họ và tên *</label>
                        <input type="text" name="fullname" required placeholder="Nguyễn Văn A" value="<?php echo htmlspecialchars($_SESSION['user_name'] ?? ''); ?>">
                    </div>
                    <div class="co-field">
                        <label>Số điện thoại *</label>
                        <input type="tel" name="phone" required placeholder="0384721981">
                    </div>
                </div>
                <div class="co-row">
                    <div class="co-field">
                        <label>Tỉnh / Thành phố *</label>
                        <select name="province" required>
                            <option value="">-- Chọn tỉnh/thành --</option>
                            <?php
                            $provinces = ["Hà Nội","Hồ Chí Minh","Đà Nẵng","Hải Phòng","Cần Thơ","An Giang","Bà Rịa - Vũng Tàu","Bắc Giang","Bắc Kạn","Bạc Liêu","Bắc Ninh","Bến Tre","Bình Định","Bình Dương","Bình Phước","Bình Thuận","Cà Mau","Cao Bằng","Đắk Lắk","Đắk Nông","Điện Biên","Đồng Nai","Đồng Tháp","Gia Lai","Hà Giang","Hà Nam","Hà Tĩnh","Hải Dương","Hậu Giang","Hòa Bình","Hưng Yên","Khánh Hòa","Kiên Giang","Kon Tum","Lai Châu","Lâm Đồng","Lạng Sơn","Lào Cai","Long An","Nam Định","Nghệ An","Ninh Bình","Ninh Thuận","Phú Thọ","Phú Yên","Quảng Bình","Quảng Nam","Quảng Ngãi","Quảng Ninh","Quảng Trị","Sóc Trăng","Sơn La","Tây Ninh","Thái Bình","Thái Nguyên","Thanh Hóa","Thừa Thiên Huế","Tiền Giang","Trà Vinh","Tuyên Quang","Vĩnh Long","Vĩnh Phúc","Yên Bái"];
                            foreach($provinces as $p) echo "<option>$p</option>";
                            ?>
                        </select>
                    </div>
                    <div class="co-field">
                        <label>Quận / Huyện *</label>
                        <input type="text" name="district" required placeholder="Quận Hoàn Kiếm">
                    </div>
                </div>
                <div class="co-row">
                    <div class="co-field">
                        <label>Phường / Xã</label>
                        <input type="text" name="ward" placeholder="Phường Hàng Bài">
                    </div>
                    <div class="co-field">
                        <label>Số nhà, tên đường *</label>
                        <input type="text" name="address" required placeholder="123 Phố Huế">
                    </div>
                </div>
                <div class="co-field">
                    <label>Ghi chú đơn hàng</label>
                    <textarea name="note" rows="2" placeholder="VD: Giao giờ hành chính, gọi trước khi giao..."></textarea>
                </div>
            </div>

            <div class="checkout-card">
                <h3>💳 Phương thức thanh toán</h3>
                <div class="payment-opts">
                    <div class="payment-opt">
                        <input type="radio" name="payment" id="pay_bank" value="bank" checked onchange="togglePayment('bank')">
                        <label for="pay_bank">
                            <span class="pay-icon">🏦</span>
                            <div class="pay-info"><strong>Chuyển khoản ngân hàng</strong><span>Quét mã QR Techcombank</span></div>
                        </label>
                    </div>
                    <div class="qr-section show" id="qrSection">
                        <img src="images/qrthanhtoan.jpg" alt="QR Techcombank">
                        <div class="bank-info">
                            <p><span>🏦 Ngân hàng</span><strong>Techcombank</strong></p>
                            <p><span>💳 Số tài khoản</span><strong style="color:var(--red)">7808241003</strong></p>
                            <p><span>👤 Chủ tài khoản</span><strong>PHẠM ĐỨC TRỌNG</strong></p>
                            <p><span>📝 Nội dung CK</span><strong style="color:var(--red)">PDTSHOP [SĐT]</strong></p>
                        </div>
                    </div>
                    <div class="payment-opt">
                        <input type="radio" name="payment" id="pay_cod" value="cod" onchange="togglePayment('cod')">
                        <label for="pay_cod">
                            <span class="pay-icon">💵</span>
                            <div class="pay-info"><strong>Thanh toán khi nhận hàng (COD)</strong><span>Trả tiền mặt khi nhận hàng tại nhà</span></div>
                        </label>
                    </div>
                </div>
            </div>
        </div>

        <div>
            <div class="checkout-card" style="position:sticky; top:100px; margin-bottom:0;">
                <h3>🛒 Đơn hàng của bạn</h3>
                <div class="order-items">
                    <?php foreach($items as $item): ?>
                    <div class="order-item">
                        <?php if(!empty($item['product']['image'])): ?>
                            <img src="images/<?php echo $item['product']['image']; ?>" alt="<?php echo $item['product']['name']; ?>">
                        <?php else: ?>
                            <div style="width:56px;height:56px;background:#f5f5f5;border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">📷</div>
                        <?php endif; ?>
                        <div class="order-item-name">
                            <?php echo $item['product']['name']; ?>
                            <div class="order-item-qty">x<?php echo $item['qty']; ?></div>
                        </div>
                        <div class="order-item-price"><?php echo number_format($item['subtotal']); ?>đ</div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <div class="sum-row"><span>Tạm tính</span><span><?php echo number_format($total); ?>đ</span></div>
                <div class="sum-row"><span>Phí vận chuyển</span><span style="color:#16a34a;font-weight:700;">Miễn phí</span></div>
                <div class="sum-total"><span>Tổng cộng</span><span class="price"><?php echo number_format($total); ?>đ</span></div>
                <button type="submit" class="btn-order">🎉 Đặt hàng ngay →</button>
                <a href="cart.php" style="display:block;text-align:center;margin-top:12px;color:var(--gray-3);font-size:0.85rem;text-decoration:none;">← Quay lại giỏ hàng</a>
                <div style="margin-top:20px;padding-top:16px;border-top:1px solid #f0f0f0;">
                    <p style="font-size:0.75rem;color:#aaa;margin-bottom:4px;">🔒 Thanh toán an toàn & bảo mật</p>
                    <p style="font-size:0.75rem;color:#aaa;margin-bottom:4px;">🚚 Giao hàng toàn quốc</p>
                    <p style="font-size:0.75rem;color:#aaa;">↩ Đổi trả trong 30 ngày</p>
                </div>
            </div>
        </div>
    </div>
    </form>
</div>
<?php endif; ?>

<script>
function togglePayment(type) {
    document.getElementById('qrSection').classList.toggle('show', type === 'bank');
}
</script>

<?php include 'footer.php'; ?>
</body>
</html>