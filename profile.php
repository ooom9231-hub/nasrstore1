<?php
include 'includes/header.php';

if (!isLoggedIn()) {
    header('Location: login.php');
    exit;
}

$user = $_SESSION['user'];
$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $new_password = $_POST['new_password'];

    // Basic validation
    if (empty($name)) {
        $error = "الاسم لا يمكن أن يكون فارغاً";
    } else {
        // Update Query Logic
        $updateSql = "UPDATE users SET username=?";
        $types = "s";
        $params = [$name];

        if (!empty($new_password)) {
            if (!preg_match("/^[0-9]+$/", $new_password)) {
                 $error = "كلمة المرور يجب أن تكون أرقاماً فقط";
            } else {
                $updateSql .= ", password=?";
                $types .= "s";
                $params[] = password_hash($new_password, PASSWORD_DEFAULT);
            }
        }

        if (empty($error)) {
            $updateSql .= " WHERE id=?";
            $types .= "i";
            $params[] = $user['id'];

            $stmt = $conn->prepare($updateSql);
            $stmt->bind_param($types, ...$params);

            if ($stmt->execute()) {
                $success = "تم تحديث البيانات بنجاح!";
                // Update session
                $_SESSION['user']['username'] = $name;
                $user = $_SESSION['user']; // Refresh local var
            } else {
                $error = "حدث خطأ أثناء التحديث";
            }
        }
    }
}
?>

<main class="profile-page">
    <div class="container">
        <div class="profile-header">
            <div class="user-avatar">
                <div class="avatar-circle">
                    <?php echo strtoupper(substr($user['username'], 0, 1)); ?>
                </div>
                <h1>مرحباً، <?php echo htmlspecialchars($user['username']); ?></h1>
                <p class="user-email"><?php echo htmlspecialchars($user['email']); ?></p>
            </div>
        </div>

        <div class="profile-content">
            <?php if ($success): ?>
                <div class="alert alert-success">
                    <span>✅</span>
                    <p><?php echo $success; ?></p>
                </div>
            <?php endif; ?>
            
            <?php if ($error): ?>
                <div class="alert alert-error">
                    <span>❌</span>
                    <p><?php echo $error; ?></p>
                </div>
            <?php endif; ?>

            <div class="profile-card">
                <div class="card-header">
                    <h2><span>⚙️</span> تحديث بيانات الحساب</h2>
                    <p>يمكنك تحديث معلوماتك الشخصية هنا</p>
                </div>

                <form method="POST" class="profile-form">
                    <div class="form-group">
                        <label class="form-label">
                            <span>👤</span>
                            الاسم الكامل
                        </label>
                        <div class="input-with-icon">
                            <input type="text" name="name" value="<?php echo htmlspecialchars($user['username']); ?>" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            <span>📧</span>
                            البريد الإلكتروني
                        </label>
                        <div class="input-with-icon disabled">
                            <input type="text" value="<?php echo htmlspecialchars($user['email']); ?>" disabled>
                            <span class="lock-icon">🔒</span>
                        </div>
                        <small class="form-note">لا يمكن تغيير البريد الإلكتروني</small>
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            <span>🔐</span>
                            كلمة المرور الجديدة
                        </label>
                        <div class="input-with-icon">
                            <input type="password" name="new_password" placeholder="أدخل كلمة مرور جديدة (أرقام فقط)" id="passwordInput">
                            <button type="button" class="toggle-password" onclick="togglePassword()">👁️</button>
                        </div>
                        <small class="form-note">اتركها فارغة إذا لم ترد تغيير كلمة المرور</small>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn-save">
                            <span>💾</span>
                            حفظ التغييرات
                        </button>
                        <a href="index.php" class="btn-cancel">
                            <span>↩️</span>
                            العودة للرئيسية
                        </a>
                    </div>
                </form>
            </div>

            <div class="info-cards">
                <div class="info-card">
                    <div class="info-icon">📝</div>
                    <h3>معلومات الحساب</h3>
                    <p>تم انشاء حسابك بتاريخ: <?php echo date('Y-m-d'); ?></p>
                </div>
                <div class="info-card">
                    <div class="info-icon">🛡️</div>
                    <h3>أمان الحساب</h3>
                    <p>كلمة المرور الخاصة بك مشفرة وآمنة</p>
                </div>
            </div>
        </div>
    </div>
</main>

<style>
/* Variables */
:root {
    --primary: #2563eb;
    --primary-dark: #1d4ed8;
    --success: #10b981;
    --error: #ef4444;
    --light: #f8fafc;
    --dark: #1e293b;
    --gray: #64748b;
    --border: #e2e8f0;
    --shadow: 0 4px 20px rgba(0,0,0,0.08);
    --shadow-lg: 0 10px 40px rgba(0,0,0,0.12);
    --radius: 16px;
}

/* Profile Page */
.profile-page {
    padding: 40px 0 80px;
    background: linear-gradient(135deg, #f0f4f8 0%, #f8fafc 100%);
    min-height: calc(100vh - 80px);
}

.container {
    max-width: 1000px;
    margin: 0 auto;
    padding: 0 20px;
}

/* Profile Header */
.profile-header {
    text-align: center;
    margin-bottom: 50px;
}

.user-avatar {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 15px;
}

.avatar-circle {
    width: 100px;
    height: 100px;
    background: linear-gradient(135deg, var(--primary), var(--primary-dark));
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2.5rem;
    font-weight: bold;
    color: white;
    box-shadow: var(--shadow-lg);
    border: 4px solid white;
}

.profile-header h1 {
    font-size: 2.2rem;
    color: var(--dark);
    margin: 0;
}

.user-email {
    color: var(--gray);
    font-size: 1.1rem;
    margin: 0;
}

/* Alerts */
.alert {
    padding: 20px;
    border-radius: var(--radius);
    margin-bottom: 30px;
    display: flex;
    align-items: center;
    gap: 15px;
    animation: slideIn 0.3s ease;
}

.alert-success {
    background: rgba(16, 185, 129, 0.1);
    border: 1px solid rgba(16, 185, 129, 0.3);
    color: var(--success);
}

.alert-error {
    background: rgba(239, 68, 68, 0.1);
    border: 1px solid rgba(239, 68, 68, 0.3);
    color: var(--error);
}

.alert span {
    font-size: 1.5rem;
}

/* Profile Card */
.profile-card {
    background: white;
    border-radius: var(--radius);
    box-shadow: var(--shadow-lg);
    overflow: hidden;
    margin-bottom: 40px;
}

.card-header {
    padding: 30px 30px 20px;
    border-bottom: 1px solid var(--border);
    background: linear-gradient(90deg, #f8fafc, white);
}

.card-header h2 {
    font-size: 1.8rem;
    color: var(--dark);
    margin: 0 0 10px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.card-header p {
    color: var(--gray);
    margin: 0;
}

/* Profile Form */
.profile-form {
    padding: 30px;
}

.form-group {
    margin-bottom: 25px;
}

.form-label {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 10px;
    font-weight: 600;
    color: var(--dark);
    font-size: 1.1rem;
}

.form-label span {
    font-size: 1.2rem;
}

.input-with-icon {
    position: relative;
    display: flex;
    align-items: center;
}

.input-with-icon input {
    width: 100%;
    padding: 16px 20px;
    padding-right: 50px;
    border: 2px solid var(--border);
    border-radius: 12px;
    font-size: 1rem;
    transition: all 0.3s ease;
    background: white;
}

.input-with-icon input:focus {
    outline: none;
    border-color: var(--primary);
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
}

.input-with-icon.disabled {
    opacity: 0.7;
}

.input-with-icon.disabled input {
    background: #f8fafc;
    cursor: not-allowed;
}

.lock-icon {
    position: absolute;
    left: 20px;
    color: var(--gray);
    font-size: 1.2rem;
}

.toggle-password {
    position: absolute;
    left: 15px;
    background: none;
    border: none;
    color: var(--gray);
    cursor: pointer;
    font-size: 1.2rem;
    padding: 5px;
    transition: color 0.3s;
}

.toggle-password:hover {
    color: var(--primary);
}

.form-note {
    display: block;
    margin-top: 8px;
    color: var(--gray);
    font-size: 0.9rem;
}

/* Form Actions */
.form-actions {
    display: flex;
    gap: 15px;
    margin-top: 40px;
    flex-wrap: wrap;
}

.btn-save {
    flex: 1;
    min-width: 200px;
    background: linear-gradient(135deg, var(--primary), var(--primary-dark));
    color: white;
    border: none;
    padding: 18px;
    border-radius: 12px;
    font-size: 1.1rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
}

.btn-save:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(37, 99, 235, 0.3);
}

.btn-save:active {
    transform: scale(0.98);
}

.btn-cancel {
    flex: 1;
    min-width: 200px;
    background: white;
    color: var(--dark);
    border: 2px solid var(--border);
    padding: 18px;
    border-radius: 12px;
    font-size: 1.1rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    text-decoration: none;
    text-align: center;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
}

.btn-cancel:hover {
    border-color: var(--primary);
    color: var(--primary);
    transform: translateY(-2px);
}

/* Info Cards */
.info-cards {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 25px;
}

.info-card {
    background: white;
    padding: 30px;
    border-radius: var(--radius);
    box-shadow: var(--shadow);
    transition: transform 0.3s ease;
    border: 1px solid var(--border);
}

.info-card:hover {
    transform: translateY(-5px);
    box-shadow: var(--shadow-lg);
}

.info-icon {
    font-size: 2.5rem;
    margin-bottom: 20px;
    color: var(--primary);
}

.info-card h3 {
    font-size: 1.3rem;
    color: var(--dark);
    margin-bottom: 10px;
}

.info-card p {
    color: var(--gray);
    line-height: 1.6;
    margin: 0;
}

/* Animations */
@keyframes slideIn {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Responsive */
@media (max-width: 768px) {
    .profile-page {
        padding: 20px 0 60px;
    }
    
    .profile-header h1 {
        font-size: 1.8rem;
    }
    
    .avatar-circle {
        width: 80px;
        height: 80px;
        font-size: 2rem;
    }
    
    .profile-card {
        margin: 0 -15px;
        border-radius: 0;
    }
    
    .card-header,
    .profile-form {
        padding: 25px 20px;
    }
    
    .form-actions {
        flex-direction: column;
    }
    
    .btn-save,
    .btn-cancel {
        width: 100%;
        min-width: auto;
    }
    
    .info-cards {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 480px) {
    .container {
        padding: 0 15px;
    }
    
    .profile-header h1 {
        font-size: 1.6rem;
    }
    
    .card-header h2 {
        font-size: 1.5rem;
    }
    
    .form-label {
        font-size: 1rem;
    }
    
    .input-with-icon input {
        padding: 14px 16px;
        padding-right: 45px;
    }
}
</style>

<script>
function togglePassword() {
    const passwordInput = document.getElementById('passwordInput');
    const toggleBtn = document.querySelector('.toggle-password');
    
    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        toggleBtn.textContent = '🙈';
    } else {
        passwordInput.type = 'password';
        toggleBtn.textContent = '👁️';
    }
}

// Form validation
document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('.profile-form');
    const passwordInput = document.getElementById('passwordInput');
    
    form.addEventListener('submit', function(e) {
        const nameInput = this.querySelector('input[name="name"]');
        
        if (!nameInput.value.trim()) {
            e.preventDefault();
            showMessage('error', 'الرجاء إدخال الاسم الكامل');
            nameInput.focus();
            return;
        }
        
        if (passwordInput.value.trim()) {
            const passwordRegex = /^[0-9]+$/;
            if (!passwordRegex.test(passwordInput.value)) {
                e.preventDefault();
                showMessage('error', 'كلمة المرور يجب أن تكون أرقاماً فقط');
                passwordInput.focus();
                return;
            }
            
            if (passwordInput.value.length < 6) {
                e.preventDefault();
                showMessage('error', 'كلمة المرور يجب أن تكون 6 أرقام على الأقل');
                passwordInput.focus();
                return;
            }
        }
    });
    
    // Add ripple effect to buttons
    const buttons = document.querySelectorAll('button, .btn-cancel');
    buttons.forEach(button => {
        button.addEventListener('click', function(e) {
            const ripple = document.createElement('span');
            const rect = this.getBoundingClientRect();
            const size = Math.max(rect.width, rect.height);
            const x = e.clientX - rect.left - size / 2;
            const y = e.clientY - rect.top - size / 2;
            
            ripple.style.cssText = `
                position: absolute;
                border-radius: 50%;
                background: rgba(255, 255, 255, 0.7);
                transform: scale(0);
                animation: ripple 0.6s linear;
                width: ${size}px;
                height: ${size}px;
                top: ${y}px;
                left: ${x}px;
            `;
            
            this.style.position = 'relative';
            this.style.overflow = 'hidden';
            this.appendChild(ripple);
            
            setTimeout(() => ripple.remove(), 600);
        });
    });
});

function showMessage(type, message) {
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type}`;
    alertDiv.innerHTML = `
        <span>${type === 'error' ? '❌' : '✅'}</span>
        <p>${message}</p>
    `;
    
    const container = document.querySelector('.profile-content');
    container.insertBefore(alertDiv, container.firstChild);
    
    setTimeout(() => {
        alertDiv.style.opacity = '0';
        alertDiv.style.transform = 'translateY(-10px)';
        setTimeout(() => alertDiv.remove(), 300);
    }, 3000);
}
</script>

<style>
@keyframes ripple {
    to {
        transform: scale(4);
        opacity: 0;
    }
}
</style>

<?php include 'includes/footer.php'; ?>