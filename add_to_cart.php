<?php
session_start();
include("config/database.php");

$id      = (int)$_GET['id'];
$qty     = isset($_GET['qty']) ? max(1,(int)$_GET['qty']) : 1;
$vid     = isset($_GET['variant_id']) ? (int)$_GET['variant_id'] : 0;
$color   = isset($_GET['color'])   ? trim($_GET['color'])   : '';
$storage = isset($_GET['storage']) ? trim($_GET['storage']) : '';
$redirect= isset($_GET['redirect']) ? $_GET['redirect'] : 'back';

if(!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

// Lấy giá từ variant nếu có, không thì lấy từ sản phẩm
$unit_price = 0;
if($vid > 0) {
    $vrow = mysqli_fetch_assoc(mysqli_query($conn, "SELECT price FROM product_variants WHERE id=$vid AND product_id=$id LIMIT 1"));
    if($vrow && $vrow['price'] > 0) {
        $unit_price = (float)$vrow['price'];
    }
}
if($unit_price == 0) {
    $prow = mysqli_fetch_assoc(mysqli_query($conn, "SELECT price, sale_price FROM products WHERE id=$id LIMIT 1"));
    if($prow) {
        $unit_price = (!empty($prow['sale_price']) && $prow['sale_price'] > 0)
            ? (float)$prow['sale_price']
            : (float)$prow['price'];
    }
}

$cart_key = $vid > 0 ? "{$id}_{$vid}" : (string)$id;

if(isset($_SESSION['cart'][$cart_key])) {
    $_SESSION['cart'][$cart_key]['qty'] += $qty;
} else {
    $_SESSION['cart'][$cart_key] = [
        'product_id' => $id,
        'variant_id' => $vid,
        'color'      => $color,
        'storage'    => $storage,
        'qty'        => $qty,
        'unit_price' => $unit_price,
    ];
}

if($redirect === 'checkout')     header("Location: checkout.php");
elseif($redirect === 'cart')     header("Location: cart.php");
else { $ref = $_SERVER['HTTP_REFERER'] ?? 'index.php'; header("Location: $ref"); }
exit;
?>