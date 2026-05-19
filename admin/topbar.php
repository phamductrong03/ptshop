<div class="admin-topbar">
    <div class="topbar-left">
        <span>Xin chào, <strong><?php echo htmlspecialchars($_SESSION['user_name']); ?></strong> 👋</span>
    </div>
    <div class="topbar-right">
        <span class="admin-badge">ADMIN</span>
        <a href="../logout.php" class="topbar-logout">Đăng xuất</a>
    </div>
</div>