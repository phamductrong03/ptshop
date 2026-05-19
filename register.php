<?php
include("config/database.php");
session_start();

if(isset($_SESSION['user_id'])) { header("Location: index.php"); exit; }

$error = ""; $success = "";

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $ho      = mysqli_real_escape_string($conn, trim($_POST['ho']));
    $ten     = mysqli_real_escape_string($conn, trim($_POST['ten']));
    $name    = $ho . ' ' . $ten;
    $phone   = mysqli_real_escape_string($conn, $_POST['phone']);
    $email   = mysqli_real_escape_string($conn, $_POST['email']);
    $password= $_POST['password'];
    $confirm = $_POST['confirm_password'];

    if(strlen($password) < 6) {
        $error = "Mật khẩu phải có ít nhất 6 ký tự!";
    } elseif($password !== $confirm) {
        $error = "Mật khẩu xác nhận không khớp!";
    } else {
        $check = mysqli_query($conn, "SELECT id FROM users WHERE email='$email'");
        if(mysqli_num_rows($check) > 0) {
            $error = "Email này đã được đăng ký!";
        } else {
            $sql = "INSERT INTO users (name, email, password, phone) VALUES ('$name','$email','$password','$phone')";
            if(mysqli_query($conn, $sql)) {
                $success = "Đăng ký thành công! Đang chuyển hướng...";
                header("refresh:2;url=login.php");
            } else {
                $error = "Lỗi: " . mysqli_error($conn);
            }
        }
    }
}
?>
<?php include 'header.php'; ?>

<style>
/* ===== TRANG ĐĂNG KÝ ===== */
.reg-page {
    min-height: 60vh;
    display: flex;
    align-items: flex-start;
    justify-content: center;
    padding: 40px 16px 80px;
    background: #f8f8f8;
}
.reg-box {
    width: 100%;
    max-width: 480px;
    background: white;
    border-radius: 16px;
    padding: 40px 40px 36px;
    box-shadow: 0 4px 24px rgba(0,0,0,0.07);
    border: 1px solid #efefef;
}
@media(max-width:540px){ .reg-box{padding:28px 20px;} }

.reg-title {
    font-size: 1.4rem;
    font-weight: 800;
    color: #111;
    text-align: center;
    margin-bottom: 6px;
    letter-spacing: .3px;
}
.reg-sub {
    text-align: center;
    font-size: .88rem;
    color: #888;
    margin-bottom: 28px;
}
.reg-sub a { color: var(--red,#e8192c); font-weight: 600; }

/* Fields */
.reg-field { margin-bottom: 16px; }
.reg-field label {
    display: block;
    font-size: .82rem;
    font-weight: 700;
    color: #444;
    margin-bottom: 6px;
}
.reg-field label span { color: var(--red,#e8192c); }
.reg-field input {
    width: 100%;
    padding: 11px 14px;
    border: 1.5px solid #e8e8e8;
    border-radius: 8px;
    font-size: .92rem;
    font-family: inherit;
    outline: none;
    transition: border-color .2s, box-shadow .2s;
    background: #fafafa;
    color: #111;
    box-sizing: border-box;
}
.reg-field input:focus {
    border-color: var(--red,#e8192c);
    box-shadow: 0 0 0 3px rgba(232,25,44,.08);
    background: white;
}
.reg-field-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
    margin-bottom: 16px;
}
/* Mật khẩu */
.pw-field { position: relative; }
.pw-field input { padding-right: 44px; }
.pw-eye {
    position: absolute; right: 12px; top: 50%; transform: translateY(-50%);
    background: none; border: none; cursor: pointer;
    color: #aaa; padding: 0; display: flex; align-items: center;
}
.pw-eye:hover { color: var(--red,#e8192c); }

/* Nút đăng ký */
.btn-register {
    width: 100%;
    background: var(--red,#e8192c);
    color: white;
    border: none;
    padding: 13px;
    border-radius: 8px;
    font-size: .95rem;
    font-weight: 700;
    font-family: inherit;
    cursor: pointer;
    transition: all .25s;
    margin-top: 8px;
    letter-spacing: .3px;
}
.btn-register:hover {
    background: #c0121f;
    transform: translateY(-1px);
    box-shadow: 0 6px 20px rgba(232,25,44,.35);
}

/* Divider */
.reg-divider {
    display: flex; align-items: center; gap: 10px;
    margin: 20px 0 16px;
    font-size: .8rem; color: #bbb;
}
.reg-divider::before,.reg-divider::after {
    content: ''; flex: 1; height: 1px; background: #efefef;
}

/* Social */
.btn-social {
    display: flex; align-items: center; justify-content: center;
    gap: 10px; padding: 11px; border-radius: 8px;
    font-size: .88rem; font-weight: 600; font-family: inherit;
    color: white; text-decoration: none; transition: all .2s;
    border: none; cursor: pointer; width: 100%; margin-bottom: 10px;
}
.btn-gg { background: #dd4b39; }
.btn-gg:hover { background: #c23321; transform: translateY(-1px); }
.btn-fb { background: #3b5998; }
.btn-fb:hover { background: #2d4373; transform: translateY(-1px); }

.reg-login {
    text-align: center;
    font-size: .86rem;
    color: #888;
    margin-top: 20px;
}
.reg-login a { color: var(--red,#e8192c); font-weight: 700; }

/* Alert */
.reg-alert {
    padding: 11px 16px;
    border-radius: 8px;
    font-size: .88rem;
    font-weight: 600;
    margin-bottom: 18px;
}
.reg-alert.err { background: #fff1f2; color: #e8192c; border: 1px solid #fecdd3; }
.reg-alert.ok  { background: #f0fdf4; color: #16a34a; border: 1px solid #bbf7d0; }
</style>

<div class="container">
  <div class="breadcrumb">
    <a href="index.php">Trang chủ</a><span>›</span>
    <span>Tài khoản</span><span>›</span>
    <span>Đăng ký</span>
  </div>
</div>

<div class="reg-page">
  <div class="reg-box">

    <h2 class="reg-title">ĐĂNG KÝ TÀI KHOẢN</h2>
    <p class="reg-sub">Bạn đã có tài khoản? <a href="login.php">Đăng nhập tại đây</a></p>

    <?php if($error): ?>
    <div class="reg-alert err"><?php echo $error; ?></div>
    <?php endif; ?>
    <?php if($success): ?>
    <div class="reg-alert ok"><?php echo $success; ?></div>
    <?php endif; ?>

    <form method="POST">

      <!-- Họ / Tên -->
      <div class="reg-field-row">
        <div class="reg-field" style="margin-bottom:0">
          <label>Họ <span>*</span></label>
          <input type="text" name="ho" placeholder="Họ" required
                 value="<?php echo isset($_POST['ho'])?htmlspecialchars($_POST['ho']):''; ?>">
        </div>
        <div class="reg-field" style="margin-bottom:0">
          <label>Tên <span>*</span></label>
          <input type="text" name="ten" placeholder="Tên" required
                 value="<?php echo isset($_POST['ten'])?htmlspecialchars($_POST['ten']):''; ?>">
        </div>
      </div>

      <!-- Số điện thoại -->
      <div class="reg-field">
        <label>Số điện thoại <span>*</span></label>
        <input type="tel" name="phone" placeholder="Số điện thoại" required
               value="<?php echo isset($_POST['phone'])?htmlspecialchars($_POST['phone']):''; ?>">
      </div>

      <!-- Email -->
      <div class="reg-field">
        <label>Email <span>*</span></label>
        <input type="email" name="email" placeholder="Email" required
               value="<?php echo isset($_POST['email'])?htmlspecialchars($_POST['email']):''; ?>">
      </div>

      <!-- Mật khẩu -->
      <div class="reg-field">
        <label>Mật khẩu <span>*</span></label>
        <div class="pw-field">
          <input type="password" name="password" id="pw1" placeholder="Mật khẩu" required>
          <button type="button" class="pw-eye" onclick="togglePw('pw1',this)">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
          </button>
        </div>
      </div>

      <!-- Xác nhận mật khẩu -->
      <div class="reg-field">
        <label>Xác nhận mật khẩu <span>*</span></label>
        <div class="pw-field">
          <input type="password" name="confirm_password" id="pw2" placeholder="Nhập lại mật khẩu" required>
          <button type="button" class="pw-eye" onclick="togglePw('pw2',this)">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
          </button>
        </div>
      </div>

      <button type="submit" class="btn-register">Đăng ký</button>
    </form>

    <div class="reg-divider">Hoặc đăng nhập bằng</div>

    <a href="https://www.google.com" target="_blank" class="btn-social btn-gg">
      <svg width="18" height="18" viewBox="0 0 24 24"><path fill="#fff" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/><path fill="#fff" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/><path fill="#fff" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/><path fill="#fff" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/></svg>
      Đăng nhập Google
    </a>
    <a href="https://www.facebook.com" target="_blank" class="btn-social btn-fb">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="white"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
      Đăng nhập Facebook
    </a>

    <p class="reg-login">Đã có tài khoản? <a href="login.php">Đăng nhập →</a></p>

  </div>
</div>

<script>
function togglePw(id, btn) {
    const inp = document.getElementById(id);
    inp.type = inp.type === 'password' ? 'text' : 'password';
}
</script>

<?php include 'footer.php'; ?>
</body>
</html>