<?php
require_once("auth.php");
require_once("../config/database.php");

$id = (int)$_GET['id'];
mysqli_query($conn, "DELETE FROM products WHERE id = $id");
header("Location: products.php");
exit;