<?php
include_once __DIR__ . '/functions.php';
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>نصر ستور | تسوق موثوق وجودة مضمونة</title>
    <meta name="description" content="تشكيلة واسعة من المنتجات عالية الجودة بأفضل الأسعار وخدمة عملاء استثنائية من نصر ستور." />

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="assets/css/style.css?v=2.1" />
    <link rel="stylesheet" href="assets/css/toast.css" />
    <style>
        .text-logo {
            font-size: 1.8rem;
            font-weight: 800;
            color: var(--medical-green);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .text-logo span:first-child {
            color: #032363f5; /* لون أزرق */
        }
        .text-logo span:last-child {
            color: #3d1414; /* لون أحمر */
        }
        .logo-icon {
            background: #0d1b3e; /* كحلي داكن */
            color: white;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            margin-left: 8px;
            box-shadow: 0 4px 12px rgba(13, 27, 62, 0.3);
            border: 2px solid rgba(255, 255, 255, 0.1);
            transition: all 0.3s ease;
        }
        
        .logo-icon:hover {
            background: #152a5c; /* لون أفتح قليلاً عند التمرير */
            transform: scale(1.05);
            box-shadow: 0 6px 16px rgba(13, 27, 62, 0.4);
        }
    </style>
</head>

<body>
    <!-- Header -->
    <header id="main-header">
        <div class="container header-content">
            <a href="index.php" class="text-logo">
                <div class="logo-icon">N/S</div>
                <div>
                    <span>نصر</span>
                    <span>ستور</span>
                </div>
            </a>

            <nav class="desktop-nav">
                <ul>
                    <li><a href="index.php#home">الرئيسية</a></li>
                    <li><a href="index.php#products">المنتجات</a></li>
                    <li><a href="about.php">من نحن</a></li>
                    <li><a href="index.php#info-section">المساعدة</a></li>
                    <li><a href="index.php#contact-section">تواصل معنا</a></li>
                </ul>
            </nav>

            <div class="header-actions">
                <a href="cart.php" class="cart-icon" style="position: relative; margin-left: 15px; font-size: 1.5rem; text-decoration: none;">
                    🛒
                    <?php 
                    $cartCount = getCartCount(); 
                    if ($cartCount > 0): 
                    ?>
                        <span class="cart-badge" style="position: absolute; top: -8px; right: -8px; background: red; color: white; font-size: 0.7rem; padding: 2px 6px; border-radius: 50%; font-weight: bold;"><?php echo $cartCount; ?></span>
                    <?php endif; ?>
                </a>
                <?php if (isLoggedIn()): ?>
                    <a href="profile.php" class="user-welcome" style="margin-left: 15px; font-weight: 500; color: var(--medical-green); text-decoration: none;">
                        مرحباً، <?php echo htmlspecialchars($_SESSION['user']['username']); ?> 👤
                    </a>
                    <?php if (isAdmin()): ?>
                        <a href="admin.php" class="btn btn-sm btn-outline" style="margin-left: 10px;">لوحة التحكم</a>
                    <?php endif; ?>
                    <a href="logout.php" class="btn btn-sm btn-login">خروج</a>
                <?php else: ?>
                    <a href="login.php" class="btn btn-sm btn-login">تسجيل دخول</a>
                    <a href="admin.php" class="secondary-btn" style="margin-right: 10px; padding: 8px 16px; font-size: 0.9rem;">تجربة لوحة التحكم</a>
                <?php endif; ?>

                <button class="mobile-menu-btn" aria-label="Toggle Menu" style="margin-right: 10px;">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <line x1="3" y1="12" x2="21" y2="12"></line>
                        <line x1="3" y1="6" x2="21" y2="6"></line>
                        <line x1="3" y1="18" x2="21" y2="18"></line>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile Nav Overlay -->
        <div class="mobile-nav">
            <ul>
                <li><a href="index.php#home">الرئيسية</a></li>
                <li><a href="index.php#products">المنتجات</a></li>
                <li><a href="about.php">من نحن</a></li>
                <li><a href="index.php#info-section">المساعدة</a></li>
                <li><a href="index.php#contact-section">تواصل معنا</a></li>
                <?php if (!isLoggedIn()): ?>
                    <li><a href="login.php" class="btn btn-primary">تسجيل دخول</a></li>
                    <li><a href="signup.php" class="btn btn-outline" style="margin-top: 10px;">إنشاء حساب</a></li>
                <?php else: ?>
                    <li><a href="logout.php" class="btn btn-primary">خروج</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </header>
    <script src="assets/js/toast.js"></script>