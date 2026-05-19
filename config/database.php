<?php
$servername = "127.0.0.1:3307";
$username = "root";
$password = "";
$database = "pdtshop";

$conn = mysqli_connect($servername, $username, $password, $database);

if (!$conn) {
    die("Kết nối thất bại: " . mysqli_connect_error());
}
?>