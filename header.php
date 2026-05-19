<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PDTSHOP - Niềm Tin Công Nghệ</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* Dropdown tài khoản */
        .account-wrap { position: relative; }
        .account-dropdown {
            display: none;
            position: absolute;
            top: calc(100% + 8px);
            right: 0;
            background: white;
            border: 1px solid #efefef;
            border-radius: 12px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.12);
            min-width: 200px;
            z-index: 200;
            overflow: hidden;
        }
        .account-wrap:hover .account-dropdown { display: block; }
        .account-dropdown a {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 18px;
            font-size: 0.85rem;
            font-weight: 600;
            color: #444;
            text-decoration: none;
            transition: background 0.15s;
            border-bottom: 1px solid #f5f5f5;
        }
        .account-dropdown a:last-child { border: none; }
        .account-dropdown a:hover { background: #f9f9f9; color: #e8192c; }
        .account-dropdown .dd-header {
            padding: 14px 18px 10px;
            border-bottom: 1px solid #f0f0f0;
            background: #fafafa;
        }
        .account-dropdown .dd-header p { font-size: 0.72rem; color: #888; margin-bottom: 2px; }
        .account-dropdown .dd-header strong { font-size: 0.88rem; color: #111; }
        .account-dropdown .dd-logout { color: #e8192c !important; }
        .account-dropdown .dd-logout:hover { background: #fff5f5 !important; }
    </style>
</head>
<body>

<?php
if(session_status() === PHP_SESSION_NONE) session_start();
$cart_count = 0;
if(!empty($_SESSION['cart'])) {
    foreach($_SESSION['cart'] as $ci) {
        $cart_count += is_array($ci) ? (int)($ci['qty'] ?? 1) : (int)$ci;
    }
}
?>

<header class="top-header">
    <div class="header-inner">

        <a href="index.php" class="logo">
            <span class="logo-main">PDTSHOP</span>
            <span class="logo-sub">NIỀM TIN CỦA MỌI NHÀ</span>
        </a>

        <div class="search-box">
            <form action="search.php" method="GET">
                <input type="text" name="keyword" placeholder="Tìm sản phẩm..."
                       value="<?php echo isset($_GET['keyword']) ? htmlspecialchars($_GET['keyword']) : ''; ?>">
                <button type="submit">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
                </button>
            </form>
        </div>

        <div class="header-right">
            <a href="tel:0384721981" class="header-btn">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 13a19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 3.6 2.18h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                <span>0384721981</span>
            </a>

            <a href="cua-hang.php" class="header-btn">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
                <span>Cửa hàng</span>
            </a>

            <?php if(isset($_SESSION['user_name'])): ?>
            <!-- Dropdown khi đã đăng nhập -->
            <div class="account-wrap">
                <a href="#" class="header-btn" onclick="return false">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                    <span><?php echo htmlspecialchars($_SESSION['user_name']); ?> ▾</span>
                </a>
                <div class="account-dropdown">
                    <div class="dd-header">
                        <p>Xin chào!</p>
                        <strong><?php echo htmlspecialchars($_SESSION['user_name']); ?></strong>
                    </div>
                    <a href="my_orders.php">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2"/><rect x="9" y="3" width="6" height="4" rx="1"/></svg>
                        Đơn hàng của tôi
                    </a>
                    <?php if(isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin'): ?>
                    <a href="admin/index.php">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
                        Quản trị Admin
                    </a>
                    <?php endif; ?>
                    <a href="logout.php" class="dd-logout">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                        Đăng xuất
                    </a>
                </div>
            </div>
            <?php else: ?>
            <a href="login.php" class="header-btn">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                <span>Tài khoản</span>
            </a>
            <?php endif; ?>

            <a href="cart.php" class="header-cart">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
                <span>Giỏ hàng</span>
                <span class="cart-count"><?php echo $cart_count; ?></span>
            </a>
        </div>

    </div>
</header>

<nav class="main-menu">
    <div class="menu-inner">
        <ul>
            <li><a href="product/iphone.php">iPhone</a></li>
            <li><a href="product/dji.php">DJI</a></li>
            <li><a href="product/oppo.php">OPPO</a></li>
            <li><a href="product/roborock.php">Roborock</a></li>
            <li><a href="product/innoyo.php"> APPLE </a></li>
            <li><a href="product/shokz.php">SHOKZ</a></li>
            <?php if(isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin'): ?>
                <li><a href="add_product.php" class="menu-add">+ Thêm SP</a></li>
            <?php endif; ?>
        </ul>
    </div>
</nav>