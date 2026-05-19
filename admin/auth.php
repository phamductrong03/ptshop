<?php
// =============================================
// admin/auth.php - Bảo vệ tất cả trang admin
// Include file này ở đầu mọi trang admin
// =============================================
if(session_status() === PHP_SESSION_NONE) session_start();

if(!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: ../login.php?msg=admin");
    exit;
}