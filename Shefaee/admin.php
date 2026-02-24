<?php
// إضافة ob_start() في البداية لمنع مشكلة headers
ob_start();

include_once 'includes/functions.php';

if (!isAdmin()) {
    ob_end_clean(); // تنظيف البفر قبل التوجيه
    header('Location: index.php');
    exit;
}

$tab = $_GET['tab'] ?? 'products';
$errors = [];
$successMessage = '';
$productToEdit = null;
$targetDir = "assets/images/";

// --- Image Handling Logic ---
if ($tab === 'gallery') {
    // إنشاء المجلد إذا لم يكن موجوداً
    if (!file_exists($targetDir)) {
        mkdir($targetDir, 0777, true);
    }

    // حذف جميع الصور
    if (isset($_POST['delete_all_images'])) {
        $images = glob($targetDir . "*.{jpg,jpeg,png,gif,webp}", GLOB_BRACE);
        $deletedCount = 0;
        
        foreach ($images as $image) {
            if (unlink($image)) {
                $deletedCount++;
            }
        }
        
        if ($deletedCount > 0) {
            $successMessage = "✅ تم حذف جميع الصور ($deletedCount صورة) بنجاح";
        } else {
            $successMessage = "لا توجد صور للحذف";
        }
    }

    // رفع صورة جديدة
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['image'])) {
        $file = $_FILES['image'];
        $fileName = basename($file['name']);
        $targetFilePath = $targetDir . $fileName;
        $fileType = pathinfo($targetFilePath, PATHINFO_EXTENSION);
        
        $allowTypes = array('jpg', 'png', 'jpeg', 'gif', 'webp');
        
        if (in_array(strtolower($fileType), $allowTypes)) {
            // التحقق من حجم الملف (5MB كحد أقصى)
            if ($file['size'] > 5 * 1024 * 1024) {
                $errors[] = "حجم الصورة كبير جداً. الحد الأقصى 5 ميجابايت";
            } else {
                if (move_uploaded_file($file['tmp_name'], $targetFilePath)) {
                    $successMessage = "✅ تم رفع الصورة بنجاح: " . $fileName;
                } else {
                    $errors[] = "عذراً، حدث خطأ أثناء رفع الملف.";
                }
            }
        } else {
            $errors[] = "عذراً، فقط ملفات JPG, JPEG, PNG, GIF, & WEBP مسموح بها.";
        }
    }

    // حذف صورة واحدة
    if (isset($_GET['delete_img'])) {
        $fileToDelete = $_GET['delete_img'];
        $filePath = $targetDir . basename($fileToDelete);
        
        if (file_exists($filePath)) {
            if (unlink($filePath)) {
                $successMessage = "✅ تم حذف الصورة بنجاح.";
            } else {
                $errors[] = "حدث خطأ أثناء حذف الصورة.";
            }
        } else {
            $errors[] = "الصورة غير موجودة.";
        }
    }

    // جلب جميع الصور
    $images = glob($targetDir . "*.{jpg,jpeg,png,gif,webp}", GLOB_BRACE);
    $totalImages = count($images);
    $totalSize = 0;
    
    foreach ($images as $image) {
        $totalSize += filesize($image);
    }
    $totalSizeMB = round($totalSize / (1024 * 1024), 2);
}

// --- Product Handling Logic ---
if ($tab === 'products') {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
        $name = trim($_POST['name'] ?? '');
        $category = $_POST['category'] ?? '';
        $price = $_POST['price'] ?? 0;
        $color = $_POST['color'] ?? '';
        $description = trim($_POST['description'] ?? '');
        $id = $_POST['product_id'] ?? null;

        if (empty($name)) {
            $errors[] = 'الرجاء إدخال اسم المنتج.';
        } elseif (mb_strlen($name) < 3) {
            $errors[] = 'اسم المنتج يجب أن يكون 3 أحرف على الأقل.';
        }
        
        if (!preg_match('/^[0-9]+(\.[0-9]{1,2})?$/', $price) || $price <= 0) {
            $errors[] = 'الرجاء إدخال سعر صحيح أكبر من صفر.';
        }

        if (empty($errors)) {
            $image = $_POST['image'] ?? '';
            if ($_POST['action'] === 'add') {
                addProduct($name, $category, $price, $color, $description, $image);
                $successMessage = '✅ تمت إضافة المنتج بنجاح!';
            } elseif ($_POST['action'] === 'update' && $id) {
                updateProduct($id, $name, $category, $price, $color, $description, $image);
                $successMessage = '✅ تم تعديل المنتج بنجاح!';
            }
        }
    }

    if (isset($_GET['delete'])) {
        deleteProduct($_GET['delete']);
        ob_end_clean();
        header('Location: admin.php?tab=products');
        exit;
    }

    if (isset($_GET['edit'])) {
        $productToEdit = getProductById($_GET['edit']);
    }
    
    $products = getProducts();
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>النصر ستور | لوحة التحكم</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css?v=2.1">
    <style>
        .gallery-grid { 
            display: grid; 
            grid-template-columns: repeat(auto-fill, minmax(180px, 1fr)); 
            gap: 20px; 
            margin-top: 20px; 
        }
        .image-card { 
            background: white; 
            border-radius: 12px; 
            overflow: hidden; 
            box-shadow: var(--shadow-sm); 
            border: 1px solid var(--border-color); 
            transition: transform 0.2s; 
            position: relative; 
        }
        .image-card:hover { 
            transform: translateY(-5px); 
            box-shadow: var(--shadow-md); 
        }
        .image-card img { 
            width: 100%; 
            height: 140px; 
            object-fit: cover; 
        }
        .image-info { 
            padding: 10px; 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
        }
        .image-info span { 
            font-size: 0.8rem; 
            color: var(--text-gray); 
            white-space: nowrap; 
            overflow: hidden; 
            text-overflow: ellipsis; 
            max-width: 100px; 
        }
        .btn-delete-img { 
            color: #ef4444; 
            background: #fef2f2; 
            border: none; 
            padding: 4px 8px; 
            border-radius: 6px; 
            cursor: pointer; 
            font-size: 0.75rem; 
            text-decoration: none; 
            transition: all 0.2s;
        }
        .btn-delete-img:hover { 
            background: #fee2e2; 
        }
        .upload-area { 
            border: 2px dashed var(--border-color); 
            padding: 30px; 
            text-align: center; 
            border-radius: 12px; 
            background: #f8fafc; 
            cursor: pointer; 
            transition: all 0.2s; 
            display: block; 
            margin-bottom: 20px; 
        }
        .upload-area:hover { 
            border-color: var(--medical-green); 
            background: #f0f9ff; 
        }
        .upload-icon-box { 
            font-size: 2rem; 
            margin-bottom: 10px; 
            color: var(--medical-green);
        }
        .danger-zone {
            background: #fef2f2;
            border: 2px solid #ef4444;
            border-radius: 12px;
            padding: 20px;
            margin: 20px 0;
        }
        .btn-danger {
            background: #ef4444;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            font-size: 1rem;
            transition: all 0.2s;
        }
        .btn-danger:hover {
            background: #dc2626;
            transform: scale(1.05);
        }
        .stats-box {
            background: white;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 15px;
            border: 1px solid var(--border-color);
            text-align: center;
        }
        .stats-number {
            font-size: 1.5rem;
            font-weight: bold;
            color: var(--medical-green);
            margin: 5px 0;
        }
        .stats-label {
            font-size: 0.9rem;
            color: var(--text-gray);
        }
        .alert {
            padding: 12px 20px;
            border-radius: 8px;
            margin: 15px 0;
            border: 1px solid;
        }
        .alert-success {
            background: #dcfce7;
            color: #166534;
            border-color: #86efac;
        }
        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            border-color: #fca5a5;
        }
        .alert-warning {
            background: #fef3c7;
            color: #92400e;
            border-color: #fcd34d;
        }
        .stats-grid {
            display: grid; 
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); 
            gap: 20px; 
            margin-bottom: 30px;
        }
        .stat-card {
            background: white; 
            padding: 20px; 
            border-radius: 12px; 
            box-shadow: var(--shadow-sm); 
            border-right: 4px solid var(--medical-green); 
            display: flex; 
            align-items: center; 
            justify-content: space-between;
        }
        .stat-card:nth-child(2) {
            border-right-color: #3498db;
        }
        .stat-card:nth-child(3) {
            border-right-color: #f1c40f;
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="admin-layout">
        <aside class="sidebar">
            <div class="sidebar-header">
                <a href="index.php" class="logo">
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <div style="background: var(--medical-green); color: white; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.2rem;">🛍️</div>
                        <span style="font-weight: 700; font-size: 1.3rem;">النصر ستور</span>
                    </div>
                </a>
                <span class="badge">مشرف</span>
            </div>
            <nav class="sidebar-nav">
                <ul>
                    <li><a href="admin.php?tab=products" class="<?php echo $tab === 'products' ? 'active' : ''; ?>">المنتجات</a></li>
                    <li><a href="admin.php?tab=gallery" class="<?php echo $tab === 'gallery' ? 'active' : ''; ?>">معرض الصور</a></li>
                    <li><a href="index.php">عرض الموقع</a></li>
                </ul>
            </nav>
        </aside>

        <main class="main-content">
            <header class="top-bar">
                <h1><?php echo $tab === 'gallery' ? 'معرض الصور' : 'إدارة المنتجات'; ?></h1>
            </header>

            <div class="content-wrapper">
                <?php 
                $stats = getCounts();
                ?>
                <!-- Stats Cards -->
                <div class="stats-grid">
                    <div class="stat-card">
                        <div>
                            <h3 style="margin: 0; font-size: 1rem; color: var(--text-gray);">المنتجات</h3>
                            <p style="margin: 5px 0 0; font-size: 1.8rem; font-weight: bold; color: var(--text-dark);"><?php echo $stats['products']; ?></p>
                        </div>
                        <div style="font-size: 2.5rem;">📦</div>
                    </div>
                    <div class="stat-card">
                        <div>
                            <h3 style="margin: 0; font-size: 1rem; color: var(--text-gray);">المستخدمين</h3>
                            <p style="margin: 5px 0 0; font-size: 1.8rem; font-weight: bold; color: var(--text-dark);"><?php echo $stats['users']; ?></p>
                        </div>
                        <div style="font-size: 2.5rem;">👥</div>
                    </div>
                    <div class="stat-card">
                        <div>
                            <h3 style="margin: 0; font-size: 1rem; color: var(--text-gray);">التقييمات</h3>
                            <p style="margin: 5px 0 0; font-size: 1.8rem; font-weight: bold; color: var(--text-dark);"><?php echo $stats['reviews']; ?></p>
                        </div>
                        <div style="font-size: 2.5rem;">⭐</div>
                    </div>
                </div>
 
                <?php if (!empty($errors)): ?>
                    <div class="alert alert-error">
                        <strong>❌ حدث خطأ:</strong>
                        <?php foreach ($errors as $e) echo "<div>• " . htmlspecialchars($e) . "</div>"; ?>
                    </div>
                <?php endif; ?>
                
                <?php if (!empty($successMessage)): ?>
                    <div class="alert alert-success">
                        <?php echo htmlspecialchars($successMessage); ?>
                    </div>
                <?php endif; ?>

                <?php if ($tab === 'products'): ?>
                    <!-- Product Form -->
                    <div class="card form-card">
                        <h2><?php echo $productToEdit ? 'تعديل المنتج' : 'إضافة منتج جديد'; ?></h2>
                        <form action="admin.php?tab=products" method="POST">
                            <input type="hidden" name="action" value="<?php echo $productToEdit ? 'update' : 'add'; ?>">
                            <?php if ($productToEdit): ?><input type="hidden" name="product_id" value="<?php echo $productToEdit['id']; ?>"><?php endif; ?>
                            <div class="form-row">
                                <div class="form-group">
                                    <label>اسم المنتج</label>
                                    <input type="text" name="name" value="<?php echo $productToEdit ? htmlspecialchars($productToEdit['name']) : ''; ?>" required>
                                </div>
                                <div class="form-group">
                                    <label>القسم</label>
                                    <select name="category" required>
                                        <?php $cats = ['electronics' => 'إلكترونيات', 'fashion' => 'أزياء', 'home' => 'أدوات منزلية', 'sports' => 'رياضة', 'beauty' => 'مستحضرات تجميل']; ?>
                                        <?php foreach ($cats as $k => $v): ?>
                                            <option value="<?php echo $k; ?>" <?php echo ($productToEdit && $productToEdit['category']===$k)?'selected':''; ?>><?php echo $v; ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group">
                                    <label>السعر (ريال)</label>
                                    <input type="number" name="price" step="0.01" min="0" value="<?php echo $productToEdit ? htmlspecialchars($productToEdit['price']) : ''; ?>" required>
                                </div>
                                <div class="form-group">
                                    <label>اللون</label>
                                    <select name="color" required>
                                        <?php $colors = ['blue' => 'أزرق', 'green' => 'أخضر', 'purple' => 'أرجواني', 'red' => 'أحمر', 'yellow' => 'أصفر']; ?>
                                        <?php foreach ($colors as $k => $v): ?>
                                            <option value="<?php echo $k; ?>" <?php echo ($productToEdit && $productToEdit['color']===$k)?'selected':''; ?>><?php echo $v; ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group">
                                <label>وصف المنتج</label>
                                <textarea name="description" rows="3"><?php echo $productToEdit ? htmlspecialchars($productToEdit['description']) : ''; ?></textarea>
                            </div>
                            <div class="form-group">
                                <label>الصورة</label>
                                <select name="image">
                                    <option value="">بدون صورة</option>
                                    <?php 
                                    $availableImages = glob("assets/images/*.{jpg,jpeg,png,gif,webp}", GLOB_BRACE);
                                    foreach ($availableImages as $img): ?>
                                        <option value="<?php echo $img; ?>" <?php echo ($productToEdit && $productToEdit['image']===$img)?'selected':''; ?>>
                                            <?php echo basename($img); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="form-actions">
                                <button type="submit" class="btn btn-primary"><?php echo $productToEdit ? 'تحديث' : 'حفظ'; ?></button>
                                <?php if ($productToEdit): ?>
                                    <a href="admin.php?tab=products" class="secondary-btn">إلغاء</a>
                                <?php endif; ?>
                            </div>
                        </form>
                    </div>

                    <!-- Products Table -->
                    <div class="card table-card">
                        <h2>المخزون (<?php echo count($products); ?> منتج)</h2>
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
                                    <?php 
                                    if (!empty($products)): 
                                        foreach ($products as $p): 
                                    ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($p['name']); ?></td>
                                        <td><?php echo $cats[$p['category']] ?? $p['category']; ?></td>
                                        <td><?php echo $p['price']; ?> ريال</td>
                                        <td>
                                            <a href="admin.php?tab=products&edit=<?php echo $p['id']; ?>" class="btn-edit">تعديل</a>
                                            <a href="admin.php?tab=products&delete=<?php echo $p['id']; ?>" class="btn-delete" onclick="return confirm('هل تريد حذف هذا المنتج؟')">حذف</a>
                                        </td>
                                    </tr>
                                    <?php 
                                        endforeach; 
                                    else: 
                                    ?>
                                    <tr>
                                        <td colspan="4" style="text-align: center; padding: 20px;">لا توجد منتجات حالياً</td>
                                    </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                <?php elseif ($tab === 'gallery'): ?>
                    <!-- Gallery View -->
                    
                    <!-- إحصائيات الصور -->
                    <div class="stats-box">
                        <div class="stats-number"><?php echo $totalImages ?? 0; ?></div>
                        <div class="stats-label">عدد الصور</div>
                        <div class="stats-number"><?php echo $totalSizeMB ?? 0; ?> MB</div>
                        <div class="stats-label">الحجم الإجمالي</div>
                    </div>

                    <!-- منطقة حذف جميع الصور -->
                    <?php if (isset($totalImages) && $totalImages > 0): ?>
                    <div class="danger-zone">
                        <h3 style="color: #dc2626; margin-bottom: 10px;">⚠️ حذف جميع الصور</h3>
                        <p style="margin-bottom: 15px; color: #6b7280;">
                            سيتم حذف <strong>جميع الصور الـ <?php echo $totalImages; ?></strong> الموجودة في المجلد. 
                            هذا الإجراء لا يمكن التراجع عنه!
                        </p>
                        <form method="POST" onsubmit="return confirm('⚠️ تحذير! سيتم حذف جميع الصور البالغ عددها <?php echo $totalImages; ?> صورة. هل أنت متأكد تماماً؟');">
                            <button type="submit" name="delete_all_images" class="btn-danger">
                                🗑️ حذف جميع الصور
                            </button>
                            <span style="margin-right: 15px; color: #9ca3af; font-size: 0.9rem;">
                                (لن تتمكن من استعادتها)
                            </span>
                        </form>
                    </div>
                    <?php endif; ?>

                    <!-- رفع صورة جديدة -->
                    <div class="card">
                        <h2>📤 رفع صورة جديدة</h2>
                        <form action="admin.php?tab=gallery" method="POST" enctype="multipart/form-data" id="uploadForm">
                            <label class="upload-area" for="image-upload">
                                <div class="upload-icon-box">📤</div>
                                <div class="upload-text" id="uploadText">انقر لاختيار صورة</div>
                                <div style="font-size: 0.8rem; color: var(--text-gray); margin-top: 5px;">
                                    JPG, PNG, WEBP (بحد أقصى 5 ميجابايت)
                                </div>
                                <input type="file" name="image" id="image-upload" accept=".jpg,.jpeg,.png,.gif,.webp">
                            </label>
                            <div style="text-align: center; margin-top: 10px;">
                                <button type="submit" class="btn btn-primary">رفع الصورة</button>
                            </div>
                        </form>
                    </div>

                    <!-- عرض الصور المرفوعة -->
                    <div class="card">
                        <h2>📷 الصور المرفوعة (<?php echo $totalImages ?? 0; ?>)</h2>
                        
                        <?php if (empty($images)): ?>
                            <div style="text-align: center; padding: 40px;">
                                <div style="font-size: 3rem; color: #d1d5db; margin-bottom: 20px;">📸</div>
                                <p style="color: var(--text-gray);">لا توجد صور حالياً.</p>
                            </div>
                        <?php else: ?>
                            <div class="gallery-grid">
                                <?php 
                                foreach ($images as $img): 
                                    $n = basename($img);
                                    $sizeKB = round(filesize($img) / 1024, 1);
                                ?>
                                    <div class="image-card">
                                        <img src="<?php echo $img; ?>" alt="<?php echo htmlspecialchars($n); ?>">
                                        <div class="image-info">
                                            <span title="<?php echo htmlspecialchars($n); ?>">
                                                <?php echo htmlspecialchars($n); ?>
                                            </span>
                                            <div>
                                                <div style="font-size: 0.7rem; color: #9ca3af; margin-bottom: 3px;">
                                                    <?php echo $sizeKB; ?> ك.ب
                                                </div>
                                                <a href="admin.php?tab=gallery&delete_img=<?php echo urlencode($n); ?>" 
                                                   class="btn-delete-img" 
                                                   onclick="return confirm('هل تريد حذف الصورة \'<?php echo addslashes($n); ?>\'؟')">
                                                    حذف
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        </main>
    </div>
    
    <script>
    // عرض اسم الملف المختار
    document.getElementById('image-upload')?.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const uploadText = document.getElementById('uploadText');
            const fileSizeMB = (file.size / (1024 * 1024)).toFixed(2);
            uploadText.innerHTML = `<strong>${file.name}</strong><br><small>${fileSizeMB} ميجابايت</small>`;
            uploadText.style.color = 'var(--medical-green)';
        }
    });
    
    // تأكيد قبل رفع الصورة
    document.getElementById('uploadForm')?.addEventListener('submit', function(e) {
        const fileInput = document.getElementById('image-upload');
        if (!fileInput.value) {
            e.preventDefault();
            alert('الرجاء اختيار صورة أولاً');
            return false;
        }
        
        const file = fileInput.files[0];
        if (file.size > 5 * 1024 * 1024) {
            e.preventDefault();
            alert('حجم الصورة كبير جداً. الحد الأقصى 5 ميجابايت');
            return false;
        }
        
        return true;
    });
    </script>
</body>
</html>