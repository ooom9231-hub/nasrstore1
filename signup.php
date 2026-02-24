<?php
include 'includes/header.php';

if (isLoggedIn()) {
    header('Location: index.php');
    exit;
}

$errors = [];
$name = $email = $password = $id_number = $gender = $belt_size = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $id_number = trim($_POST['id_number'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $gender = $_POST['gender'] ?? 'male';

    if (empty($name)) {
        $errors['name'] = "يرجى إدخال اسمك";
    } elseif (!preg_match("/^[\p{L}\p{M}\s]+$/u", $name)) {
        $errors['name'] = "يجب أن يحتوي الاسم على حروف فقط";
    }

    if (empty($id_number)) {
        $errors['id_number'] = "رقم الهوية أو الجوال مطلوب";
    } elseif (!preg_match("/^[0-9]{9,}$/", $id_number)) {
        $errors['id_number'] = "يجب أن يكون 9 أرقام على الأقل";
    }

    if (empty($email)) {
        $errors['email'] = "البريد الإلكتروني مطلوب";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "صيغة البريد الإلكتروني غير صحيحة";
    }

    if (empty($password)) {
        $errors['password'] = "كلمة المرور مطلوبة";
    } elseif (!preg_match("/^[0-9]+$/", $password)) {
        $errors['password'] = "يجب أن تكون كلمة المرور أرقاماً فقط";
    } elseif ($password !== $confirm_password) {
        $errors['password'] = "كلمة المرور وتأكيدها غير متطابقين";
    }

    if (empty($errors)) {
        $result = registerUser($name, $id_number, $email, $password, $gender);
        
        if ($result === true) {
            echo "<script>alert('تم إنشاء الحساب بنجاح!'); window.location.href='login.php';</script>";
            exit;
        } else {
            $errors['general'] = $result;
        }
    }
}
?>

<main class="auth-page">
    <div class="shape-blob shape-1"></div>
    <div class="shape-blob shape-2"></div>
    
    <div class="container">
        <div class="auth-card-standalone">
            <div class="auth-header">
                <h2>إنشاء حساب جديد</h2>
                <p>انضم إلى عائلة شفائي للحصول على أفضل رعاية</p>
            </div>
            
            <?php if (isset($errors['general'])): ?>
                <div class="alert alert-danger" style="color: red; background: #ffe6e6; padding: 10px; border-radius: 8px; margin-bottom: 20px; text-align: center;">
                    <?php echo $errors['general']; ?>
                </div>
            <?php endif; ?>

            <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" class="auth-form-standalone">
                <div class="form-group">
                    <label>الاسم الكامل :</label>
                    <input type="text" name="name" placeholder="أدخل اسمك" value="<?php echo htmlspecialchars($name); ?>">
                    <span class="error-msg" style="color:red; font-size: 0.8rem;">
                        <?php echo $errors['name'] ?? ''; ?>
                    </span>
                </div>

                <div class="form-group">
                    <label>رقم الهوية أو الجوال :</label>
                    <input type="text" name="id_number" placeholder="أدخل 9 أرقام" value="<?php echo htmlspecialchars($id_number); ?>">
                    <span class="error-msg" style="color:red; font-size: 0.8rem;">
                        <?php echo $errors['id_number'] ?? ''; ?>
                    </span>
                </div>

                <div class="form-group">
                    <label>البريد الإلكتروني :</label>
                    <input type="email" name="email" placeholder="example@mail.com" value="<?php echo htmlspecialchars($email); ?>">
                    <span class="error-msg" style="color:red; font-size: 0.8rem;">
                        <?php echo $errors['email'] ?? ''; ?>
                    </span>
                </div>

                <div class="form-group">
                    <label>كلمة المرور (أرقام فقط) :</label>
                    <div style="position: relative;">
                        <input type="password" name="password" id="password" placeholder="أدخل أرقاماً فقط">
                        <span class="toggle-password" onclick="togglePassword('password', this)" style="position: absolute; left: 15px; top: 50%; transform: translateY(-50%); cursor: pointer;">👁️</span>
                    </div>
                    <span class="error-msg" style="color:red; font-size: 0.85rem;">
                        <?php echo $errors['password'] ?? ''; ?>
                    </span>
                </div>

                <div class="form-group">
                    <label>تأكيد كلمة المرور :</label>
                    <div style="position: relative;">
                        <input type="password" name="confirm_password" id="confirm_password" placeholder="أعد إدخال كلمة المرور">
                        <span class="toggle-password" onclick="togglePassword('confirm_password', this)" style="position: absolute; left: 15px; top: 50%; transform: translateY(-50%); cursor: pointer;">👁️</span>
                    </div>
                </div>

                <div class="form-group">
                    <label>الجنس :</label>
                    <select name="gender" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 12px;">
                        <option value="male" <?php echo ($gender === 'male') ? 'selected' : ''; ?>>ذكر</option>
                        <option value="female" <?php echo ($gender === 'female') ? 'selected' : ''; ?>>أنثى</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary btn-block">إنشاء الحساب</button>
                
                <p class="auth-footer-text">
                    لديك حساب بالفعل؟ <a href="login.php">تسجيل الدخول</a>
                </p>
            </form>
        </div>
    </div>
</main>

<style>
.auth-page {
    padding: 100px 0;
    min-height: 90vh;
    display: flex;
    align-items: center;
    position: relative;
    overflow: hidden;
    background: var(--light-blue, #f0f7f7);
}
.auth-card-standalone {
    background: white;
    max-width: 500px;
    margin: 0 auto;
    padding: 40px;
    border-radius: 24px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    position: relative;
    z-index: 1;
}
.auth-header {
    text-align: center;
    margin-bottom: 30px;
}
.auth-header h2 {
    font-size: 2rem;
    color: var(--text-dark, #333);
    margin-bottom: 10px;
}
.auth-form-standalone .form-group {
    margin-bottom: 20px;
}
.auth-form-standalone label {
    display: block;
    margin-bottom: 8px;
    font-weight: 600;
}
.auth-form-standalone input {
    width: 100%;
    padding: 12px 16px;
    border: 1px solid #ddd;
    border-radius: 12px;
    font-family: inherit;
    transition: 0.3s;
}
.auth-form-standalone input:focus {
    border-color: var(--medical-green, #27ae60);
    outline: none;
    box-shadow: 0 0 0 3px rgba(39, 174, 96, 0.1);
}
.btn-primary {
    background: var(--medical-green, #27ae60);
    color: white;
    border: none;
    padding: 12px;
    border-radius: 12px;
    font-weight: 700;
    cursor: pointer;
    transition: 0.3s;
}
.btn-primary:hover {
    background: #219150;
    transform: translateY(-2px);
}
.btn-block {
    width: 100%;
    margin-top: 10px;
}
.auth-footer-text {
    text-align: center;
    margin-top: 20px;
    color: #777;
}
.auth-footer-text a {
    color: var(--medical-green, #27ae60);
    font-weight: 700;
    text-decoration: none;
}
/* Shape decorations */
.shape-blob {
    position: absolute;
    border-radius: 50%;
    filter: blur(80px);
    z-index: 0;
}
.shape-1 {
    width: 300px;
    height: 300px;
    background: rgba(39, 174, 96, 0.1);
    top: -100px;
    right: -100px;
}
.shape-2 {
    width: 400px;
    height: 400px;
    background: rgba(52, 152, 219, 0.1);
    bottom: -150px;
    left: -150px;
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
<script>
function togglePassword(fieldId, icon) {
    const pwd = document.getElementById(fieldId || 'password');
    // If called without specific ID (legacy support)
    const target = fieldId ? pwd : document.getElementById('password');
    const toggleIcon = icon || document.querySelector('.toggle-password');
    
    if (target.type === 'password') {
        target.type = 'text';
        toggleIcon.innerText = '🔒';
    } else {
        target.type = 'password';
        toggleIcon.innerText = '👁️';
    }
}
</script>

<?php include 'includes/footer.php'; ?>
