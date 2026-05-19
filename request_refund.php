<?php
session_start();
include("config/database.php");

if(!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }

if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $uid      = (int)$_SESSION['user_id'];
    $order_id = (int)$_POST['order_id'];
    $reason   = mysqli_real_escape_string($conn, $_POST['reason']);

    // Kiểm tra đơn hàng thuộc về user và đã hoàn thành
    $check = mysqli_fetch_assoc(mysqli_query($conn,
        "SELECT id FROM orders WHERE id=$order_id AND user_id=$uid AND status='completed' LIMIT 1"));

    if($check) {
        // Cập nhật trạng thái sang "refunding"
        mysqli_query($conn, "UPDATE orders SET status='refunding', note=CONCAT(IFNULL(note,''), '\n[HOÀN HÀNG] $reason') WHERE id=$order_id");
        header("Location: my_orders.php?refund=success");
    } else {
        header("Location: my_orders.php?refund=error");
    }
} else {
    header("Location: my_orders.php");
}
exit;
?>