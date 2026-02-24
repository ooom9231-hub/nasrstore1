<?php
// إضافة ob_start() في البداية لمنع مشكلة headers
ob_start();

include 'includes/functions.php';

// Redirect if already logged in
if (isLoggedIn()) {
    ob_end_clean(); // تنظيف البفر قبل التوجيه
    if (isAdmin()) {
        header('Location: admin.php');
    } else {
        header('Location: index.php');
    }
    exit;
}

$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = "الرجاء إدخال البريد الإلكتروني وكلمة المرور";
    } else {
        if (loginUser($email, $password)) {
            ob_end_clean(); // تنظيف البفر قبل التوجيه
            if (isAdmin()) {
                header('Location: admin.php');
            } else {
                header('Location: index.php');
            }
            exit;
        } else {
            $error = "البريد الإلكتروني أو كلمة المرور غير صحيحة";
        }
    }
}

// الآن فقط نبدأ بإخراج HTML بعد التحقق من كل شيء
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>النصر ستور | تسجيل الدخول</title>
    <meta name="description" content="سجل دخولك إلى النصر ستور للوصول إلى حسابك وتجربة التسوق المميزة" />

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="assets/css/style.css?v=2.1" />
</head>

<body>
    <?php 
    // إضافة header هنا بعد بدء HTML
    include 'includes/header.php'; 
    ?>

<main class="auth-page">
    <div class="shape-blob shape-1"></div>
    <div class="shape-blob shape-2"></div>
    
    <div class="container">
        <div class="auth-card-standalone">
            <div class="auth-header">
                <h2>تسجيل الدخول</h2>
                <p>مرحباً بك مجدداً في النصر ستور</p>
            </div>
            
            <?php if ($error): ?>
                <div class="alert alert-danger" style="background-color: #f8d7da; color: #721c24; padding: 10px; border-radius: 8px; margin-bottom: 20px; text-align: center;">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <form action="login.php" method="POST" class="auth-form-standalone">
                <div class="form-group">
                    <label>البريد الإلكتروني</label>
                    <input type="email" name="email" placeholder="example@mail.com" value="<?php echo htmlspecialchars($email); ?>" required>
                </div>
                <div class="form-group">
                    <label>كلمة المرور</label>
                    <div style="position: relative;">
                        <input type="password" name="password" id="password" placeholder="••••••••" required>
                        <span class="toggle-password" onclick="togglePassword()" style="position: absolute; left: 15px; top: 50%; transform: translateY(-50%); cursor: pointer;">👁️</span>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary btn-block">دخول</button>
                
                <p class="auth-footer-text">
                    ليس لديك حساب؟ <a href="signup.php">إنشاء حساب جديد</a>
                </p>
            </form>
        </div>
    </div>
</main>

<style>
.auth-page {
    padding: 120px 0;
    min-height: 90vh;
    display: flex;
    align-items: center;
    position: relative;
    overflow: hidden;
    background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
}
.auth-card-standalone {
    background: white;
    max-width: 450px;
    margin: 0 auto;
    padding: 40px;
    border-radius: 24px;
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
    position: relative;
    z-index: 1;
    border: 1px solid rgba(13, 148, 136, 0.1);
}
.auth-header {
    text-align: center;
    margin-bottom: 30px;
}
.auth-header h2 {
    font-size: 2rem;
    color: var(--text-dark);
    margin-bottom: 10px;
}
.auth-header p {
    color: var(--text-gray);
    font-size: 1.1rem;
}
.auth-form-standalone .form-group {
    margin-bottom: 20px;
}
.auth-form-standalone label {
    display: block;
    margin-bottom: 8px;
    font-weight: 600;
    color: var(--text-dark);
}
.auth-form-standalone input {
    width: 100%;
    padding: 12px 16px;
    border: 1px solid var(--border-color);
    border-radius: 12px;
    font-family: inherit;
    font-size: 1rem;
    transition: all 0.3s;
}
.auth-form-standalone input:focus {
    outline: none;
    border-color: var(--medical-green);
    box-shadow: 0 0 0 3px rgba(13, 148, 136, 0.1);
}
.btn-block {
    width: 100%;
    margin-top: 20px;
    padding: 14px;
    font-size: 1.1rem;
    font-weight: 600;
}
.auth-footer-text {
    text-align: center;
    margin-top: 25px;
    color: var(--text-gray);
    font-size: 0.95rem;
}
.auth-footer-text a {
    color: var(--medical-green);
    font-weight: 700;
    text-decoration: none;
    transition: color 0.3s;
}
.auth-footer-text a:hover {
    color: #0d9488;
    text-decoration: underline;
}
</style>

<script>
function togglePassword() {
    const pwd = document.getElementById('password');
    const icon = document.querySelector('.toggle-password');
    if (pwd.type === 'password') {
        pwd.type = 'text';
        icon.innerText = '🔒';
    } else {
        pwd.type = 'password';
        icon.innerText = '👁️';
    }
}
</script>

<?php include 'includes/footer.php'; ?>
</body>
</html>