<?php 
session_start();
require_once 'includes/config.php';
require_once 'includes/auth_check.php';

// Nếu đã đăng nhập rồi thì trả về trang chủ
if (is_logged_in()) {
    header("Location: index.php");
    exit;
}

$error = '';
$success = '';
$tab = isset($_GET['tab']) ? $_GET['tab'] : 'login';
$msg = isset($_GET['msg']) ? $_GET['msg'] : '';

// XỬ LÝ ĐĂNG KÝ
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['form_type']) && $_POST['form_type'] === 'register') {
    $email = trim($_POST['reg_email'] ?? '');
    $password = $_POST['reg_password'] ?? '';
    $confirm = $_POST['reg_confirm'] ?? '';
    $full_name = trim($_POST['reg_name'] ?? '');
    
    // Validation
    if (empty($email) || empty($password)) {
        $error = 'Vui lòng nhập đầy đủ Email và Mật khẩu.';
        $tab = 'register';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Địa chỉ Email không hợp lệ.';
        $tab = 'register';
    } elseif (strlen($password) < 6) {
        $error = 'Mật khẩu phải từ 6 ký tự trở lên.';
        $tab = 'register';
    } elseif ($password !== $confirm) {
        $error = 'Mật khẩu xác nhận không khớp.';
        $tab = 'register';
    } else {
        // Kiểm tra email đã tồn tại
        $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $check->bind_param("s", $email);
        $check->execute();
        if ($check->get_result()->num_rows > 0) {
            $error = 'Email này đã được đăng ký. Vui lòng đăng nhập.';
            $tab = 'register';
        } else {
            // Tạo tài khoản
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO users (email, password, full_name) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $email, $hashed, $full_name);
            if ($stmt->execute()) {
                $success = 'Đăng ký thành công! Bạn có thể đăng nhập ngay.';
                $tab = 'login';
            } else {
                $error = 'Lỗi hệ thống, vui lòng thử lại.';
                $tab = 'register';
            }
            $stmt->close();
        }
        $check->close();
    }
}

// XỬ LÝ ĐĂNG NHẬP
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['form_type']) && $_POST['form_type'] === 'login') {
    $email = trim($_POST['login_email'] ?? '');
    $password = $_POST['login_password'] ?? '';
    
    if (empty($email) || empty($password)) {
        $error = 'Vui lòng nhập Email và Mật khẩu.';
        $tab = 'login';
    } else {
        $stmt = $conn->prepare("SELECT id, email, password, full_name FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 0) {
            $error = 'Email chưa được đăng ký.';
            $tab = 'login';
        } else {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['password'])) {
                // Đăng nhập thành công
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['user_name'] = $user['full_name'];
                
                // Set Cookie 24 giờ
                $token = base64_encode($user['id'] . ':' . $user['email']);
                setcookie('remember_user', $token, time() + 86400, '/'); // 86400 = 24h
                
                // Chuyển hướng về trang trước đó (nếu có)
                $redirect = isset($_SESSION['redirect_after_login']) ? $_SESSION['redirect_after_login'] : 'index.php';
                unset($_SESSION['redirect_after_login']);
                header("Location: " . $redirect);
                exit;
            } else {
                $error = 'Mật khẩu không đúng.';
                $tab = 'login';
            }
        }
        $stmt->close();
    }
}

include 'includes/header.php'; 
?>
<style>
/* ===== LOGIN / REGISTER PAGE ===== */
.auth-body { background: #f1f1f1; min-height: 70vh; display:flex; align-items:center; justify-content:center; padding: 40px 20px; }
.auth-container { width: 450px; max-width: 100%; }
.auth-card { background: #fff; border-radius: 12px; padding: 35px 30px; box-shadow: 0 8px 30px rgba(0,0,0,0.08); }
.auth-logo { text-align:center; margin-bottom:25px; }
.auth-logo i { font-size: 40px; color: #f5a623; }
.auth-logo div { font-size: 13px; color:#888; margin-top:5px; }

/* Tabs */
.auth-tabs { display:flex; border-bottom: 2px solid #eee; margin-bottom: 25px; }
.auth-tab { flex:1; text-align:center; padding: 12px; font-size: 15px; font-weight:bold; cursor:pointer; color:#999; border-bottom: 3px solid transparent; transition:0.2s; margin-bottom: -2px; }
.auth-tab.active { color: #f5a623; border-bottom-color: #ffd400; }
.auth-tab:hover { color: #f5a623; }

/* Form */
.auth-form { display: none; }
.auth-form.active { display: block; }
.auth-input-group { margin-bottom: 16px; position:relative; }
.auth-input-group label { display:block; font-size:13px; color:#555; margin-bottom:6px; font-weight:bold; }
.auth-input-group input { width:100%; padding: 12px 15px; padding-left: 42px; border: 1px solid #ddd; border-radius: 8px; font-size: 14px; outline:none; box-sizing: border-box; transition: border-color 0.2s; }
.auth-input-group input:focus { border-color: #ffd400; box-shadow: 0 0 0 3px rgba(255,212,0,0.15); }
.auth-input-group .input-ic { position:absolute; left: 14px; bottom: 13px; color:#aaa; font-size:16px; }

.auth-msg { padding: 10px 15px; border-radius: 6px; margin-bottom: 15px; font-size: 13px; }
.auth-msg.error { background: #fff2f2; color: #d70018; border: 1px solid #ffdcdc; }
.auth-msg.success { background: #eafff3; color: #28a745; border: 1px solid #b8f0ce; }
.auth-msg.info { background: #fff8e1; color: #f5a623; border: 1px solid #ffe0a1; }

.auth-btn { width:100%; padding: 14px; border:none; border-radius: 8px; font-size: 16px; font-weight:bold; cursor:pointer; color:#333; background: linear-gradient(180deg, #ffd400, #f5a623); text-transform: uppercase; letter-spacing: 0.5px; transition:0.2s; box-shadow: 0 4px 12px rgba(245,166,35,0.3); }
.auth-btn:hover { background: linear-gradient(180deg, #f5a623, #e08f00); transform:translateY(-1px); box-shadow: 0 6px 16px rgba(245,166,35,0.4); }

.auth-divider { display:flex; align-items:center; margin: 20px 0; color:#ccc; font-size:13px; }
.auth-divider::before, .auth-divider::after { content:''; flex:1; height:1px; background:#eee; }
.auth-divider span { padding: 0 12px; }

.auth-footer { text-align:center; font-size:13px; color:#888; margin-top:20px; }
.auth-footer a { color: #f5a623; font-weight:bold; text-decoration:none; }
</style>

<div class="auth-body">
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-logo">
                <div style="display:inline-flex; align-items:center; gap:8px;">
                    <div style="background:#ffd400; border-radius:50%; width:50px; height:50px; display:flex; align-items:center; justify-content:center;"><i class="fa-solid fa-person-running" style="font-size:28px; color:#333;"></i></div>
                </div>
                <div style="margin-top:8px;"><b style="color:#333;">thegioididong</b><span style="color:#f5a623;">.com</span></div>
                <div>Đăng nhập hoặc Đăng ký tài khoản</div>
            </div>

            <!-- Tabs -->
            <div class="auth-tabs">
                <div class="auth-tab <?= $tab === 'login' ? 'active' : '' ?>" onclick="switchTab('login')">Đăng nhập</div>
                <div class="auth-tab <?= $tab === 'register' ? 'active' : '' ?>" onclick="switchTab('register')">Đăng ký</div>
            </div>
            
            <!-- Thông báo -->
            <?php if ($msg === 'require'): ?>
                <div class="auth-msg info">⚠️ Bạn cần đăng nhập để mua hàng hoặc thêm vào giỏ.</div>
            <?php endif; ?>
            <?php if ($error): ?>
                <div class="auth-msg error">❌ <?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            <?php if ($success): ?>
                <div class="auth-msg success">✅ <?= htmlspecialchars($success) ?></div>
            <?php endif; ?>

            <!-- FORM ĐĂNG NHẬP -->
            <form action="login.php" method="POST" class="auth-form <?= $tab === 'login' ? 'active' : '' ?>" id="form-login">
                <input type="hidden" name="form_type" value="login">
                <div class="auth-input-group">
                    <label>Email</label>
                    <i class="fa-solid fa-envelope input-ic"></i>
                    <input type="email" name="login_email" placeholder="Nhập email đã đăng ký" required>
                </div>
                <div class="auth-input-group">
                    <label>Mật khẩu</label>
                    <i class="fa-solid fa-lock input-ic"></i>
                    <input type="password" name="login_password" placeholder="Nhập mật khẩu" required>
                </div>
                <button type="submit" class="auth-btn">Đăng nhập</button>
                <div class="auth-footer">
                    Chưa có tài khoản? <a href="#" onclick="switchTab('register'); return false;">Đăng ký ngay</a>
                </div>
            </form>

            <!-- FORM ĐĂNG KÝ -->
            <form action="login.php?tab=register" method="POST" class="auth-form <?= $tab === 'register' ? 'active' : '' ?>" id="form-register">
                <input type="hidden" name="form_type" value="register">
                <div class="auth-input-group">
                    <label>Họ tên</label>
                    <i class="fa-solid fa-user input-ic"></i>
                    <input type="text" name="reg_name" placeholder="VD: Nguyễn Văn A">
                </div>
                <div class="auth-input-group">
                    <label>Email (Gmail)</label>
                    <i class="fa-solid fa-envelope input-ic"></i>
                    <input type="email" name="reg_email" placeholder="VD: ten_ban@gmail.com" required>
                </div>
                <div class="auth-input-group">
                    <label>Mật khẩu</label>
                    <i class="fa-solid fa-lock input-ic"></i>
                    <input type="password" name="reg_password" placeholder="Tối thiểu 6 ký tự" required minlength="6">
                </div>
                <div class="auth-input-group">
                    <label>Xác nhận mật khẩu</label>
                    <i class="fa-solid fa-shield-halved input-ic"></i>
                    <input type="password" name="reg_confirm" placeholder="Nhập lại mật khẩu" required>
                </div>
                <button type="submit" class="auth-btn" style="background: linear-gradient(180deg, #28a745, #1e7e34);">Tạo tài khoản</button>
                <div class="auth-footer">
                    Đã có tài khoản? <a href="#" onclick="switchTab('login'); return false;">Đăng nhập</a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function switchTab(tab) {
    document.querySelectorAll('.auth-tab').forEach(t => t.classList.remove('active'));
    document.querySelectorAll('.auth-form').forEach(f => f.classList.remove('active'));
    
    if (tab === 'login') {
        document.querySelectorAll('.auth-tab')[0].classList.add('active');
        document.getElementById('form-login').classList.add('active');
    } else {
        document.querySelectorAll('.auth-tab')[1].classList.add('active');
        document.getElementById('form-register').classList.add('active');
    }
}
</script>

<?php include 'includes/footer.php'; ?>