<?php
session_start();
include("config/database.php");

// Chuẩn hóa cart cũ (số) sang format mới (array)
if(!empty($_SESSION['cart'])) {
    foreach($_SESSION['cart'] as $key => $val) {
        if(!is_array($val)) {
            $_SESSION['cart'][$key] = [
                'product_id' => (int)$key,
                'variant_id' => 0,
                'color'      => '',
                'storage'    => '',
                'qty'        => (int)$val,
            ];
        }
    }
}

// Xử lý cập nhật số lượng
if(isset($_POST['update'])) {
    foreach($_POST['qty'] as $key => $qty) {
        if((int)$qty <= 0) {
            unset($_SESSION['cart'][$key]);
        } else {
            if(isset($_SESSION['cart'][$key])) {
                $_SESSION['cart'][$key]['qty'] = (int)$qty;
            }
        }
    }
    header("Location: cart.php");
    exit;
}

// Xóa 1 sản phẩm
if(isset($_GET['remove'])) {
    unset($_SESSION['cart'][$_GET['remove']]);
    header("Location: cart.php");
    exit;
}

// Xóa toàn bộ
if(isset($_GET['clear'])) {
    unset($_SESSION['cart']);
    header("Location: cart.php");
    exit;
}

// Lấy danh sách sản phẩm trong giỏ
$cart_items = [];
$total      = 0;

if(!empty($_SESSION['cart'])) {
    // Lấy tất cả product_id
    $product_ids = [];
    foreach($_SESSION['cart'] as $item) {
        $product_ids[] = (int)$item['product_id'];
    }
    $ids_str = implode(',', array_unique($product_ids));
    $res     = mysqli_query($conn, "SELECT * FROM products WHERE id IN ($ids_str)");
    $products_map = [];
    while($p = mysqli_fetch_assoc($res)) {
        $products_map[$p['id']] = $p;
    }

    foreach($_SESSION['cart'] as $cart_key => $item) {
        $pid = (int)$item['product_id'];
        if(!isset($products_map[$pid])) continue;
        $p   = $products_map[$pid];

        // Giá: ưu tiên sale_price
        // Ưu tiên giá variant đã lưu trong session
        if(!empty($item['unit_price']) && $item['unit_price'] > 0) {
            $unit_price = (float)$item['unit_price'];
        } else {
            $unit_price = (!empty($p['sale_price']) && $p['sale_price'] > 0) ? $p['sale_price'] : $p['price'];
        }
        $qty        = (int)$item['qty'];
        $subtotal   = $unit_price * $qty;
        $total     += $subtotal;

        $cart_items[] = [
            'cart_key'   => $cart_key,
            'product_id' => $pid,
            'name'       => $p['name'],
            'image'      => $p['image'],
            'price'      => $unit_price,
            'qty'        => $qty,
            'subtotal'   => $subtotal,
            'color'      => $item['color'] ?? '',
            'storage'    => $item['storage'] ?? '',
        ];
    }
}
?>

<?php include 'header.php'; ?>

<div class="container">
    <div class="cart-wrap">

        <div class="cart-header">
            <h2>🛒 Giỏ hàng của bạn</h2>
            <?php if(!empty($cart_items)): ?>
                <a href="cart.php?clear=1" class="btn-clear" onclick="return confirm('Xóa toàn bộ giỏ hàng?')">🗑 Xóa tất cả</a>
            <?php endif; ?>
        </div>

        <?php if(empty($cart_items)): ?>
            <div class="cart-empty">
                <div class="empty-icon">🛒</div>
                <h3>Giỏ hàng trống!</h3>
                <p>Bạn chưa thêm sản phẩm nào vào giỏ hàng.</p>
                <a href="index.php" class="btn-shop-now">Mua sắm ngay →</a>
            </div>

        <?php else: ?>

            <form method="POST" action="cart.php">
                <div class="cart-grid">

                    <div class="cart-items">
                        <?php foreach($cart_items as $item): ?>
                        <div class="cart-item">
                            <a href="product_detail.php?id=<?php echo $item['product_id']; ?>" class="cart-item-img">
                                <?php if(!empty($item['image'])): ?>
                                    <img src="images/<?php echo $item['image']; ?>" alt="<?php echo $item['name']; ?>">
                                <?php else: ?>
                                    <div class="cart-no-img">📷</div>
                                <?php endif; ?>
                            </a>

                            <div class="cart-item-info">
                                <a href="product_detail.php?id=<?php echo $item['product_id']; ?>">
                                    <h3><?php echo $item['name']; ?></h3>
                                </a>
                                <!-- Hiện màu/storage nếu có -->
                                <?php if(!empty($item['color']) || !empty($item['storage'])): ?>
                                <p style="font-size:.8rem;color:#888;margin-top:3px">
                                    <?php if(!empty($item['color'])): ?>
                                    <span style="background:#f5f5f5;padding:2px 8px;border-radius:20px;margin-right:4px">🎨 <?php echo $item['color']; ?></span>
                                    <?php endif; ?>
                                    <?php if(!empty($item['storage'])): ?>
                                    <span style="background:#f5f5f5;padding:2px 8px;border-radius:20px">💾 <?php echo $item['storage']; ?></span>
                                    <?php endif; ?>
                                </p>
                                <?php endif; ?>
                                <p class="cart-item-price"><?php echo number_format($item['price']); ?>đ</p>
                            </div>

                            <div class="cart-item-qty">
                                <label>Số lượng</label>
                                <div class="qty-wrap">
                                    <button type="button" class="qty-btn" onclick="changeQty(this,-1)">−</button>
                                    <input type="number" name="qty[<?php echo $item['cart_key']; ?>]"
                                           value="<?php echo $item['qty']; ?>"
                                           min="0" max="99" class="qty-input">
                                    <button type="button" class="qty-btn" onclick="changeQty(this,1)">+</button>
                                </div>
                            </div>

                            <div class="cart-item-subtotal">
                                <label>Thành tiền</label>
                                <p><?php echo number_format($item['subtotal']); ?>đ</p>
                            </div>

                            <a href="cart.php?remove=<?php echo $item['cart_key']; ?>" class="cart-item-remove" title="Xóa">✕</a>
                        </div>
                        <?php endforeach; ?>

                        <div class="cart-update">
                            <button type="submit" name="update" class="btn-update">↻ Cập nhật giỏ hàng</button>
                        </div>
                    </div>

                    <div class="cart-summary">
                        <h3>Tóm tắt đơn hàng</h3>
                        <div class="summary-row">
                            <span>Tạm tính</span>
                            <span><?php echo number_format($total); ?>đ</span>
                        </div>
                        <div class="summary-row">
                            <span>Phí vận chuyển</span>
                            <span class="free-ship">Miễn phí</span>
                        </div>
                        <div class="summary-divider"></div>
                        <div class="summary-row total-row">
                            <span>Tổng cộng</span>
                            <span class="total-price"><?php echo number_format($total); ?>đ</span>
                        </div>
                        <a href="checkout.php" class="btn-checkout">Thanh toán ngay →</a>
                        <a href="index.php" class="btn-continue">← Tiếp tục mua sắm</a>
                        <div class="cart-note">
                            <p>🔒 Thanh toán an toàn & bảo mật</p>
                            <p>🚚 Giao hàng toàn quốc</p>
                            <p>↩ Đổi trả trong 30 ngày</p>
                        </div>
                    </div>

                </div>
            </form>

        <?php endif; ?>
    </div>
</div>

<script>
function changeQty(btn, delta) {
    const input = btn.parentElement.querySelector('.qty-input');
    const newVal = parseInt(input.value) + delta;
    if(newVal >= 0 && newVal <= 99) input.value = newVal;
}
</script>

<?php include 'footer.php'; ?>
</body>
</html>