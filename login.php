<?php
include("config/database.php");
if(session_status() === PHP_SESSION_NONE) session_start();

if(isset($_SESSION['user_id'])) {
    // Redirect theo role
    if($_SESSION['user_role'] === 'admin') {
        header("Location: admin/index.php");
    } else {
        header("Location: index.php");
    }
    exit;
}

$error = "";

// Thông báo nếu bị chặn từ trang admin
if(isset($_GET['msg']) && $_GET['msg'] === 'admin') {
    $error = "Bạn không có quyền truy cập trang admin!";
}

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $result = mysqli_query($conn, "SELECT * FROM users WHERE email = '$email' LIMIT 1");
    $user   = mysqli_fetch_assoc($result);

    if($user && $password == $user['password']) {
        $_SESSION['user_id']    = $user['id'];
        $_SESSION['user_name']  = $user['name'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_role']  = $user['role']; // ← LƯU ROLE

        // Redirect theo role
        if($user['role'] === 'admin') {
            header("Location: admin/index.php");
        } else {
            header("Location: index.php");
        }
        exit;
    } else {
        $error = "Email hoặc mật khẩu không đúng!";
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập - PDTSHOP</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php include 'header.php'; ?>

<div class="container">
    <div class="breadcrumb">
        <a href="index.php">Trang chủ</a>
        <span>›</span><span>Tài khoản</span>
        <span>›</span><span>Đăng nhập</span>
    </div>

    <div class="auth-page-wrap">
        <h1 class="auth-page-title">ĐĂNG NHẬP TÀI KHOẢN</h1>
        <p class="auth-page-sub">Bạn chưa có tài khoản? <a href="register.php">Đăng ký tại đây</a></p>

        <?php if($error): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>

        <form action="" method="POST" class="auth-page-form">
            <div class="auth-field">
                <label>Email <span class="required">*</span></label>
                <input type="email" name="email" placeholder="Email" required
                       value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
            </div>

            <div class="auth-field">
                <label>Mật khẩu <span class="required">*</span></label>
                <div class="pw-wrap">
                    <input type="password" name="password" id="passwordInput" placeholder="Mật khẩu" required>
                    <button type="button" class="toggle-pw-btn" onclick="togglePassword()">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                    </button>
                </div>
                <p class="forgot-text">Quên mật khẩu? Nhấn vào <a href="#">đây</a></p>
            </div>

            <button type="submit" class="btn-auth-page">Đăng nhập</button>
        </form>

        <div class="auth-social-divider"><span>Hoặc đăng nhập bằng</span></div>
        <div class="auth-social-btns">
            <a href="https://www.google.com" target="_blank" class="btn-google">
                <svg width="18" height="18" viewBox="0 0 24 24"><path fill="#fff" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/><path fill="#fff" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/><path fill="#fff" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/><path fill="#fff" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/></svg>
                Đăng nhập Google
            </a>
           <a href="https://www.facebook.com" target="_blank" class="btn-facebook">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="white"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                Đăng nhập Facebook
            </a>
        </div>
    </div>
</div>

<script>
function togglePassword() {
    const input = document.getElementById('passwordInput');
    input.type = input.type === 'password' ? 'text' : 'password';
}
</script>
<?php include 'footer.php'; ?>
</body>
</html>