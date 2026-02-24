<?php
include 'includes/functions.php';

$errors = [];
$successMessage = '';
$productToEdit = null;

// Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $name = trim($_POST['name'] ?? '');
    $category = $_POST['category'] ?? '';
    $price = $_POST['price'] ?? 0;
    $color = $_POST['color'] ?? '';
    $id = $_POST['product_id'] ?? null;

    // Validation
    if (empty($name)) {
        $errors[] = 'الرجاء إدخال اسم المنتج.';
    } elseif (mb_strlen($name) < 3) {
        $errors[] = 'اسم المنتج يجب أن يكون 3 أحرف على الأقل.';
    }

    if (!is_numeric($price) || $price <= 0) {
        $errors[] = 'الرجاء إدخال سعر صحيح أكبر من صفر.';
    }

    if (empty($errors)) {
        $image = $_POST['image'] ?? '';
        if ($_POST['action'] === 'add') {
            addProduct($name, $category, $price, $color, $image);
            $successMessage = 'تمت إضافة المنتج بنجاح!';
        } elseif ($_POST['action'] === 'update' && $id) {
            updateProduct($id, $name, $category, $price, $color, $image);
            $successMessage = 'تم تعديل المنتج بنجاح!';
        }
    }
}

// Handle Delete
if (isset($_GET['delete'])) {
    deleteProduct($_GET['delete']);
    header('Location: admin.php');
    exit;
}

// Handle Edit Mode (Get Data)
if (isset($_GET['edit'])) {
    $productToEdit = getProductById($_GET['edit']);
}

$products = getProducts();
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>النصر ستور | لوحة التحكم</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Tajawal:wght@400;500;700;800;900&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        /* تصميم عصري للنصر ستور */
        :root {
            --admin-bg: #0F172A;
            --sidebar-bg: #1E293B;
            --card-bg: #1E293B;
            --primary-color: #D4AF37;
            --primary-dark: #B08D28;
            --text-primary: #F1F5F9;
            --text-secondary: #94A3B8;
            --border-color: rgba(255, 255, 255, 0.1);
            --success-color: #10B981;
            --danger-color: #EF4444;
            --warning-color: #F59E0B;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', 'Tajawal', sans-serif;
            background: var(--admin-bg);
            color: var(--text-primary);
            direction: rtl;
            min-height: 100vh;
        }
        
        .admin-layout {
            display: flex;
            min-height: 100vh;
        }
        
        /* الشريط الجانبي العصري */
        .sidebar {
            width: 280px;
            background: var(--sidebar-bg);
            border-left: 1px solid var(--border-color);
            padding: 0;
            position: fixed;
            height: 100vh;
            right: 0;
            top: 0;
            z-index: 1000;
        }
        
        .sidebar-header {
            padding: 30px 25px;
            border-bottom: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .store-brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .store-logo {
            width: 45px;
            height: 45px;
            background: linear-gradient(135deg, var(--primary-color), #FFD700);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 900;
            font-size: 1.5rem;
            color: #0F172A;
        }
        
        .store-name {
            font-size: 1.4rem;
            font-weight: 800;
            background: linear-gradient(135deg, var(--primary-color), #FFD700);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .admin-badge {
            background: rgba(212, 175, 55, 0.15);
            color: var(--primary-color);
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 700;
            border: 1px solid rgba(212, 175, 55, 0.3);
            margin-top: 5px;
        }
        
        .sidebar-nav {
            padding: 20px 15px;
        }
        
        .sidebar-nav ul {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }
        
        .nav-link-admin {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 20px;
            color: var(--text-secondary);
            border-radius: 10px;
            text-decoration: none;
            transition: all 0.3s ease;
            font-weight: 600;
        }
        
        .nav-link-admin:hover,
        .nav-link-admin.active {
            background: rgba(212, 175, 55, 0.1);
            color: var(--primary-color);
        }
        
        .nav-link-admin.active {
            background: linear-gradient(90deg, rgba(212, 175, 55, 0.15), transparent);
            border-right: 3px solid var(--primary-color);
        }
        
        .nav-icon {
            font-size: 1.2rem;
            width: 24px;
            text-align: center;
        }
        
        /* المحتوى الرئيسي */
        .main-content {
            flex: 1;
            margin-right: 280px;
            padding: 30px;
        }
        
        .top-bar {
            background: var(--card-bg);
            padding: 20px 25px;
            border-radius: 16px;
            margin-bottom: 30px;
            border: 1px solid var(--border-color);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .top-bar h1 {
            font-size: 1.8rem;
            font-weight: 800;
            background: linear-gradient(135deg, var(--primary-color), #FFD700);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .user-profile {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 8px 16px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 10px;
            font-weight: 600;
        }
        
        .user-avatar {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, var(--primary-color), #FFD700);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #0F172A;
            font-weight: 700;
        }
        
        /* الكروت */
        .card {
            background: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 16px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.2);
        }
        
        .card h2 {
            font-size: 1.5rem;
            margin-bottom: 25px;
            color: var(--text-primary);
            font-weight: 700;
            border-bottom: 2px solid var(--border-color);
            padding-bottom: 15px;
        }
        
        /* النماذج */
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
            margin-bottom: 25px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: var(--text-secondary);
            font-weight: 600;
            font-size: 0.95rem;
        }
        
        .form-group input,
        .form-group select {
            width: 100%;
            padding: 14px 16px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid var(--border-color);
            border-radius: 10px;
            color: var(--text-primary);
            font-family: 'Inter', sans-serif;
            font-size: 1rem;
            transition: all 0.3s ease;
        }
        
        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(212, 175, 55, 0.1);
        }
        
        /* الأزرار */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 14px 28px;
            border-radius: 10px;
            font-family: 'Inter', sans-serif;
            font-weight: 700;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            border: none;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
            color: #0F172A;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(212, 175, 55, 0.3);
        }
        
        .btn-outline {
            background: transparent;
            color: var(--primary-color);
            border: 2px solid var(--primary-color);
        }
        
        .btn-outline:hover {
            background: rgba(212, 175, 55, 0.1);
        }
        
        .form-actions {
            display: flex;
            gap: 15px;
            margin-top: 30px;
            padding-top: 25px;
            border-top: 1px solid var(--border-color);
        }
        
        /* الجداول */
        .table-responsive {
            overflow-x: auto;
            border-radius: 12px;
            border: 1px solid var(--border-color);
        }
        
        .data-table {
            width: 100%;
            border-collapse: collapse;
            background: rgba(255, 255, 255, 0.02);
        }
        
        .data-table th {
            background: rgba(255, 255, 255, 0.05);
            padding: 18px 20px;
            text-align: right;
            font-weight: 700;
            color: var(--text-secondary);
            border-bottom: 2px solid var(--border-color);
            font-size: 0.95rem;
            white-space: nowrap;
        }
        
        .data-table td {
            padding: 16px 20px;
            border-bottom: 1px solid var(--border-color);
            color: var(--text-primary);
            vertical-align: middle;
        }
        
        .data-table tbody tr {
            transition: background 0.2s ease;
        }
        
        .data-table tbody tr:hover {
            background: rgba(255, 255, 255, 0.03);
        }
        
        /* أزرار الإجراءات */
        .btn-edit,
        .btn-delete {
            display: inline-block;
            padding: 8px 16px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 600;
            transition: all 0.2s ease;
        }
        
        .btn-edit {
            background: rgba(245, 158, 11, 0.1);
            color: var(--warning-color);
            margin-left: 10px;
        }
        
        .btn-edit:hover {
            background: rgba(245, 158, 11, 0.2);
        }
        
        .btn-delete {
            background: rgba(239, 68, 68, 0.1);
            color: var(--danger-color);
        }
        
        .btn-delete:hover {
            background: rgba(239, 68, 68, 0.2);
        }
        
        /* الرسائل */
        .alert {
            padding: 16px 20px;
            border-radius: 12px;
            margin-bottom: 25px;
            font-weight: 600;
        }
        
        .alert-error {
            background: rgba(239, 68, 68, 0.1);
            color: var(--danger-color);
            border: 1px solid rgba(239, 68, 68, 0.2);
        }
        
        .alert-success {
            background: rgba(16, 185, 129, 0.1);
            color: var(--success-color);
            border: 1px solid rgba(16, 185, 129, 0.2);
        }
        
        /* التجاوب */
        @media (max-width: 1200px) {
            .sidebar {
                width: 240px;
            }
            .main-content {
                margin-right: 240px;
            }
        }
        
        @media (max-width: 992px) {
            .sidebar {
                transform: translateX(100%);
                transition: transform 0.3s ease;
            }
            
            .sidebar.active {
                transform: translateX(0);
            }
            
            .main-content {
                margin-right: 0;
                padding: 20px;
            }
            
            .mobile-menu-toggle {
                display: block;
                position: fixed;
                top: 20px;
                right: 20px;
                z-index: 1001;
                background: var(--primary-color);
                color: #0F172A;
                width: 50px;
                height: 50px;
                border-radius: 50%;
                border: none;
                font-size: 1.5rem;
                display: flex;
                align-items: center;
                justify-content: center;
            }
        }
        
        @media (max-width: 768px) {
            .form-row {
                grid-template-columns: 1fr;
                gap: 0;
            }
            
            .form-actions {
                flex-direction: column;
            }
            
            .top-bar {
                flex-direction: column;
                gap: 20px;
                text-align: center;
            }
        }
    </style>
</head>

<body class="admin-panel">
    <div class="admin-layout">
        <!-- الشريط الجانبي العصري -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <div class="store-brand">
                    <div class="store-logo">ن</div>
                    <div>
                        <div class="store-name">النصر ستور</div>
                        <div class="admin-badge">لوحة التحكم</div>
                    </div>
                </div>
            </div>
            
            <nav class="sidebar-nav">
                <ul>
                    <li>
                        <a href="admin.php" class="nav-link-admin <?php echo basename($_SERVER['PHP_SELF']) == 'admin.php' ? 'active' : ''; ?>">
                            <span class="nav-icon">📦</span>
                            <span>إدارة المنتجات</span>
                        </a>
                    </li>
                    <li>
                        <a href="orders.php" class="nav-link-admin">
                            <span class="nav-icon">📋</span>
                            <span>الطلبات</span>
                        </a>
                    </li>
                    <li>
                        <a href="customers.php" class="nav-link-admin">
                            <span class="nav-icon">👥</span>
                            <span>العملاء</span>
                        </a>
                    </li>
                    <li>
                        <a href="index.php" class="nav-link-admin">
                            <span class="nav-icon">🏠</span>
                            <span>عرض الموقع</span>
                        </a>
                    </li>
                    <li>
                        <a href="logout.php" class="nav-link-admin" style="color: #EF4444;">
                            <span class="nav-icon">🚪</span>
                            <span>تسجيل الخروج</span>
                        </a>
                    </li>
                </ul>
            </nav>
        </aside>

        <!-- زر القائمة المتنقلة -->
        <button class="mobile-menu-toggle" id="mobileMenuToggle" style="display: none;">
            <i class="fas fa-bars"></i>
        </button>

        <!-- المحتوى الرئيسي -->
        <main class="main-content">
            <header class="top-bar">
                <h1>إدارة المنتجات</h1>
                <div class="user-profile">
                    <div class="user-avatar">
                        <i class="fas fa-user-shield"></i>
                    </div>
                    <div>
                        <div>مدير النظام</div>
                        <small style="color: var(--text-secondary);">النصر ستور</small>
                    </div>
                </div>
            </header>

            <div class="content-wrapper">
                <!-- نموذج إضافة/تعديل المنتج -->
                <div class="card">
                    <h2><?php echo $productToEdit ? '✏️ تعديل المنتج' : '➕ إضافة منتج جديد'; ?></h2>
                    
                    <?php if (!empty($errors)): ?>
                        <div class="alert alert-error">
                            <?php foreach ($errors as $e) echo "<div><i class='fas fa-exclamation-circle'></i> " . htmlspecialchars($e) . "</div>"; ?>
                        </div>
                    <?php endif; ?>
                    
                    <?php if (!empty($successMessage)): ?>
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($successMessage); ?>
                        </div>
                    <?php endif; ?>
                    
                    <form action="admin.php" method="POST">
                        <input type="hidden" name="action" value="<?php echo $productToEdit ? 'update' : 'add'; ?>">
                        <?php if ($productToEdit): ?>
                            <input type="hidden" name="product_id" value="<?php echo $productToEdit['id']; ?>">
                        <?php endif; ?>

                        <div class="form-row">
                            <div class="form-group">
                                <label><i class="fas fa-tag"></i> اسم المنتج</label>
                                <input type="text" name="name" 
                                       value="<?php echo $productToEdit ? htmlspecialchars($productToEdit['name']) : ''; ?>"
                                       placeholder="أدخل اسم المنتج">
                            </div>
                            <div class="form-group">
                                <label><i class="fas fa-folder"></i> القسم</label>
                                <select name="category">
                                    <?php 
                                    $categories = [
                                        'electronics' => 'إلكترونيات',
                                        'fashion' => 'أزياء',
                                        'home' => 'منزلية',
                                        'sports' => 'رياضية',
                                        'books' => 'كتب'
                                    ];
                                    foreach ($categories as $key => $label): 
                                        $selected = ($productToEdit && $productToEdit['category'] === $key) ? 'selected' : '';
                                    ?>
                                    <option value="<?php echo $key; ?>" <?php echo $selected; ?>>
                                        <?php echo $label; ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label><i class="fas fa-dollar-sign"></i> السعر ($)</label>
                                <input type="number" name="price" step="0.01" 
                                       value="<?php echo $productToEdit ? htmlspecialchars($productToEdit['price']) : ''; ?>"
                                       placeholder="0.00">
                            </div>
                            <div class="form-group">
                                <label><i class="fas fa-palette"></i> لون المنتج</label>
                                <select name="color">
                                    <?php 
                                    $colors = [
                                        'blue' => 'أزرق',
                                        'green' => 'أخضر',
                                        'red' => 'أحمر',
                                        'black' => 'أسود',
                                        'white' => 'أبيض',
                                        'gold' => 'ذهبي'
                                    ];
                                    foreach ($colors as $key => $label): 
                                        $selected = ($productToEdit && $productToEdit['color'] === $key) ? 'selected' : '';
                                    ?>
                                    <option value="<?php echo $key; ?>" <?php echo $selected; ?>>
                                        <span style="color: <?php echo $key; ?>">●</span> <?php echo $label; ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label><i class="fas fa-image"></i> صورة المنتج</label>
                                <select name="image">
                                    <option value="">بدون صورة</option>
                                    <?php 
                                    $imageFiles = glob("assets/images/products/*.{jpg,jpeg,png,gif,webp}", GLOB_BRACE);
                                    foreach ($imageFiles as $imgFile): 
                                        $imgName = basename($imgFile);
                                        $selected = ($productToEdit && ($productToEdit['image'] ?? '') === $imgFile) ? 'selected' : '';
                                    ?>
                                    <option value="<?php echo $imgFile; ?>" <?php echo $selected; ?>>
                                        📷 <?php echo $imgName; ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        
                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i>
                                <?php echo $productToEdit ? 'تحديث المنتج' : 'حفظ المنتج'; ?>
                            </button>
                            <?php if ($productToEdit): ?>
                                <a href="admin.php" class="btn btn-outline">
                                    <i class="fas fa-times"></i> إلغاء
                                </a>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>

                <!-- جدول المنتجات -->
                <div class="card">
                    <h2>📦 المنتجات الحالية</h2>
                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>الاسم</th>
                                    <th>القسم</th>
                                    <th>السعر</th>
                                    <th>إجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($products)): ?>
                                    <tr>
                                        <td colspan="4" style="text-align: center; padding: 40px;">
                                            <i class="fas fa-box-open" style="font-size: 3rem; color: var(--text-secondary); margin-bottom: 15px; display: block;"></i>
                                            لا توجد منتجات حالياً
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($products as $product): ?>
                                    <tr>
                                        <td>
                                            <div style="display: flex; align-items: center; gap: 12px;">
                                                <?php if (!empty($product['image'])): ?>
                                                    <img src="<?php echo $product['image']; ?>" 
                                                         alt="<?php echo htmlspecialchars($product['name']); ?>" 
                                                         style="width: 40px; height: 40px; border-radius: 8px; object-fit: cover;">
                                                <?php else: ?>
                                                    <div style="width: 40px; height: 40px; background: rgba(212, 175, 55, 0.1); border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                                                        <i class="fas fa-box" style="color: var(--primary-color);"></i>
                                                    </div>
                                                <?php endif; ?>
                                                <div>
                                                    <div style="font-weight: 600;"><?php echo htmlspecialchars($product['name']); ?></div>
                                                    <small style="color: var(--text-secondary);">ID: <?php echo $product['id']; ?></small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span style="background: rgba(59, 130, 246, 0.1); color: #3B82F6; padding: 5px 12px; border-radius: 20px; font-size: 0.85rem; font-weight: 600;">
                                                <?php 
                                                    $cats = [
                                                        'electronics' => 'إلكترونيات',
                                                        'fashion' => 'أزياء',
                                                        'home' => 'منزلية',
                                                        'sports' => 'رياضية',
                                                        'books' => 'كتب'
                                                    ];
                                                    echo isset($cats[$product['category']]) ? $cats[$product['category']] : $product['category']; 
                                                ?>
                                            </span>
                                        </td>
                                        <td>
                                            <span style="font-weight: 700; color: var(--primary-color);">
                                                <?php echo htmlspecialchars($product['price']); ?>$
                                            </span>
                                        </td>
                                        <td>
                                            <div style="display: flex; gap: 8px;">
                                                <a href="admin.php?edit=<?php echo $product['id']; ?>" 
                                                   class="btn-edit">
                                                    <i class="fas fa-edit"></i> تعديل
                                                </a>
                                                <a href="admin.php?delete=<?php echo $product['id']; ?>" 
                                                   class="btn-delete" 
                                                   onclick="return confirm('هل أنت متأكد من حذف هذا المنتج؟')">
                                                    <i class="fas fa-trash"></i> حذف
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
        // القائمة المتنقلة
        document.addEventListener('DOMContentLoaded', function() {
            const mobileMenuToggle = document.getElementById('mobileMenuToggle');
            const sidebar = document.querySelector('.sidebar');
            
            if (window.innerWidth <= 992) {
                mobileMenuToggle.style.display = 'flex';
                sidebar.style.display = 'none';
                
                mobileMenuToggle.addEventListener('click', function() {
                    if (sidebar.style.display === 'none' || sidebar.style.display === '') {
                        sidebar.style.display = 'block';
                        setTimeout(() => sidebar.classList.add('active'), 10);
                    } else {
                        sidebar.classList.remove('active');
                        setTimeout(() => sidebar.style.display = 'none', 300);
                    }
                });
                
                // إغلاق القائمة عند النقر خارجها
                document.addEventListener('click', function(event) {
                    if (!sidebar.contains(event.target) && !mobileMenuToggle.contains(event.target)) {
                        sidebar.classList.remove('active');
                        setTimeout(() => sidebar.style.display = 'none', 300);
                    }
                });
            }
            
            // إغلاق القائمة عند تغيير حجم النافذة
            window.addEventListener('resize', function() {
                if (window.innerWidth > 992) {
                    sidebar.style.display = 'block';
                    sidebar.classList.remove('active');
                    mobileMenuToggle.style.display = 'none';
                } else {
                    mobileMenuToggle.style.display = 'flex';
                    sidebar.style.display = 'none';
                    sidebar.classList.remove('active');
                }
            });
            
            // إضافة تأثير للكروت
            const cards = document.querySelectorAll('.card');
            cards.forEach(card => {
                card.addEventListener('mouseenter', () => {
                    card.style.transform = 'translateY(-5px)';
                });
                card.addEventListener('mouseleave', () => {
                    card.style.transform = 'translateY(0)';
                });
            });
        });
    </script>
</body>
</html>