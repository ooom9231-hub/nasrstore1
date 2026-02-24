<?php
include 'includes/functions.php';

$errors = [];
$successMessage = '';
$targetDir = "includes/images/";

// Create directory if not exists
if (!file_exists($targetDir)) {
    mkdir($targetDir, 0777, true);
}

// Handle Delete All Images
if (isset($_POST['delete_all'])) {
    $images = glob($targetDir . "*.{jpg,jpeg,png,gif,webp}", GLOB_BRACE);
    $deletedCount = 0;
    
    foreach ($images as $image) {
        if (unlink($image)) {
            $deletedCount++;
        }
    }
    
    if ($deletedCount > 0) {
        $successMessage = "تم حذف جميع الصور ($deletedCount صورة) بنجاح";
    } else {
        $successMessage = "لا توجد صور للحذف";
    }
}

// Handle Image Upload
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['image'])) {
    $file = $_FILES['image'];
    $fileName = basename($file['name']);
    $targetFilePath = $targetDir . $fileName;
    $fileType = pathinfo($targetFilePath, PATHINFO_EXTENSION);

    // Allow certain file formats
    $allowTypes = array('jpg', 'png', 'jpeg', 'gif', 'webp');
    if (in_array(strtolower($fileType), $allowTypes)) {
        // Upload file to server
        if (move_uploaded_file($file['tmp_name'], $targetFilePath)) {
            $successMessage = "تم رفع الصورة بنجاح: " . $fileName;
        } else {
            $errors[] = "عذراً، حدث خطأ أثناء رفع الملف.";
        }
    } else {
        $errors[] = "عذراً، فقط ملفات JPG, JPEG, PNG, GIF, & WEBP مسموح بها.";
    }
}

// Handle Image Delete
if (isset($_GET['delete'])) {
    $fileToDelete = $_GET['delete'];
    $filePath = $targetDir . basename($fileToDelete);
    if (file_exists($filePath)) {
        unlink($filePath);
        $successMessage = "تم حذف الصورة بنجاح.";
    } else {
        $errors[] = "الصورة غير موجودة.";
    }
}

// Handle Bulk Upload from Sample Images
if (isset($_POST['add_sample_images'])) {
    $sampleImages = [
        'keyboard.jpg' => 'كيبورد ألعاب',
        'mouse.jpg' => 'ماوس ألعاب',
        'headset.jpg' => 'سماعات ألعاب',
        'monitor.jpg' => 'شاشة ألعاب',
        'console.jpg' => 'جهاز ألعاب',
        'laptop.jpg' => 'لابتوب ألعاب',
        'phone.jpg' => 'هاتف ذكي',
        'tablet.jpg' => 'تابلت',
        'smartwatch.jpg' => 'ساعة ذكية',
        'camera.jpg' => 'كاميرا رقمية'
    ];
    
    $addedCount = 0;
    
    // يمكنك هنا رفع صور حقيقية من جهازك
    // أو عرض رسالة للمستخدم برفع الصور يدوياً
    $successMessage = "قم برفع الصور يدوياً باستخدام زر 'رفع صورة جديدة'";
}

// Get all images
$images = glob($targetDir . "*.{jpg,jpeg,png,gif,webp}", GLOB_BRACE);
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>النصر ستور | معرض الصور</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="admin.css">
    <style>
        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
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
        }
        .image-card img {
            width: 100%;
            height: 150px;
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
            max-width: 120px;
        }
        .btn-delete-img {
            color: #ef4444;
            background: #fef2f2;
            border: none;
            padding: 5px 10px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 0.8rem;
            text-decoration: none;
        }
        .upload-area {
            border: 2px dashed var(--border-color);
            padding: 40px;
            text-align: center;
            border-radius: 12px;
            background: #f8fafc;
            cursor: pointer;
            transition: border-color 0.2s;
        }
        .upload-area:hover {
            border-color: var(--medical-green);
        }
        .upload-area input {
            display: none;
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
        }
        .btn-danger:hover {
            background: #dc2626;
        }
        .sample-images {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
            gap: 15px;
            margin: 20px 0;
        }
        .sample-image-item {
            text-align: center;
            background: white;
            padding: 10px;
            border-radius: 8px;
            border: 1px solid #e5e7eb;
        }
        .sample-image-icon {
            font-size: 2rem;
            margin-bottom: 8px;
        }
        .btn-primary {
            background: var(--medical-green);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
        }
        .btn-primary:hover {
            background: #0d9488;
        }
        .alert {
            padding: 12px 20px;
            border-radius: 8px;
            margin: 15px 0;
        }
        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fca5a5;
        }
        .alert-success {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #86efac;
        }
        .alert-warning {
            background: #fef3c7;
            color: #92400e;
            border: 1px solid #fcd34d;
        }
    </style>
</head>

<body>
    <div class="shape-blob shape-1" style="top: -150px; left: -150px;"></div>
    <div class="shape-blob shape-2" style="bottom: -150px; right: auto; left: 50px;"></div>

    <div class="admin-layout">
        <aside class="sidebar">
            <div class="sidebar-header">
                <a href="index.php" class="logo">
                    <span class="logo-text" style="font-size: 1.5rem;">النصر ستور</span>
                </a>
                <span class="badge">مشرف</span>
            </div>
            <nav class="sidebar-nav">
                <ul>
                    <li><a href="admin.php">المنتجات</a></li>
                    <li><a href="gallery.php" class="active">معرض الصور</a></li>
                    <li><a href="index.php">عرض الموقع</a></li>
                </ul>
            </nav>
        </aside>

        <main class="main-content">
            <header class="top-bar">
                <h1>معرض الصور - النصر ستور</h1>
            </header>

            <div class="content-wrapper">
                <!-- إحصائيات الصور -->
                <div class="card">
                    <h2>📊 إحصائيات الصور</h2>
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 20px; margin: 20px 0;">
                        <div style="text-align: center; padding: 20px; background: #f0f9ff; border-radius: 12px;">
                            <div style="font-size: 2.5rem; color: var(--medical-green); margin-bottom: 10px;">📸</div>
                            <div style="font-size: 2rem; font-weight: bold;"><?php echo count($images); ?></div>
                            <div>عدد الصور</div>
                        </div>
                        <div style="text-align: center; padding: 20px; background: #f0f9ff; border-radius: 12px;">
                            <div style="font-size: 2.5rem; color: var(--medical-green); margin-bottom: 10px;">💾</div>
                            <div style="font-size: 2rem; font-weight: bold;">
                                <?php 
                                $totalSize = 0;
                                foreach ($images as $image) {
                                    $totalSize += filesize($image);
                                }
                                echo round($totalSize / (1024 * 1024), 2);
                                ?>
                            </div>
                            <div>ميجابايت</div>
                        </div>
                    </div>
                </div>

                <!-- منطقة الخطر - حذف جميع الصور -->
                <?php if (count($images) > 0): ?>
                <div class="danger-zone">
                    <h3 style="color: #dc2626; margin-bottom: 15px;">⚠️ منطقة الخطر</h3>
                    <p style="margin-bottom: 15px; color: #6b7280;">
                        يمكنك حذف <strong>جميع الصور</strong> مرة واحدة. هذا الإجراء لا يمكن التراجع عنه.
                    </p>
                    <form method="POST" onsubmit="return confirm('⚠️ تحذير! سيتم حذف جميع الصور. هل أنت متأكد؟');">
                        <button type="submit" name="delete_all" class="btn-danger">
                            🗑️ حذف جميع الصور
                        </button>
                    </form>
                </div>
                <?php endif; ?>

                <!-- رفع الصور -->
                <div class="card">
                    <h2>📤 رفع صورة جديدة</h2>
                    
                    <?php if (!empty($errors)): ?>
                        <div class="alert alert-error">
                            <?php foreach ($errors as $e) echo "<div>• " . htmlspecialchars($e) . "</div>"; ?>
                        </div>
                    <?php endif; ?>
                    
                    <?php if (!empty($successMessage)): ?>
                        <div class="alert alert-success">
                            <?php echo htmlspecialchars($successMessage); ?>
                        </div>
                    <?php endif; ?>
                    
                    <form action="gallery.php" method="POST" enctype="multipart/form-data">
                        <label class="upload-area" for="image-upload">
                            <div style="font-size: 3rem; color: var(--medical-green); margin-bottom: 10px;">📤</div>
                            <div style="font-weight: 600; font-size: 1.1rem;">انقر هنا لاختيار صورة</div>
                            <div style="font-size: 0.9rem; color: var(--text-gray); margin-top: 5px;">
                                JPG, PNG, WEBP (بحد أقصى 5 ميجابايت)
                            </div>
                            <input type="file" name="image" id="image-upload" onchange="this.form.submit()" required>
                        </label>
                    </form>
                </div>

                <!-- صور مقترحة لمتجر النصر ستور -->
                <div class="card">
                    <h2>🛍️ صور مقترحة للنصر ستور</h2>
                    <div class="alert alert-warning">
                        <strong>💡 نصيحة:</strong> يفضل رفع صور للمنتجات التالية لمتجر النصر ستور
                    </div>
                    
                    <div class="sample-images">
                        <div class="sample-image-item">
                            <div class="sample-image-icon">⌨️</div>
                            <div>كيبوردات</div>
                        </div>
                        <div class="sample-image-item">
                            <div class="sample-image-icon">🖱️</div>
                            <div>ماوسات</div>
                        </div>
                        <div class="sample-image-item">
                            <div class="sample-image-icon">🎧</div>
                            <div>سماعات</div>
                        </div>
                        <div class="sample-image-item">
                            <div class="sample-image-icon">🖥️</div>
                            <div>شاشات</div>
                        </div>
                        <div class="sample-image-item">
                            <div class="sample-image-icon">🎮</div>
                            <div>أجهزة ألعاب</div>
                        </div>
                        <div class="sample-image-item">
                            <div class="sample-image-icon">💻</div>
                            <div>لابتوبات</div>
                        </div>
                        <div class="sample-image-item">
                            <div class="sample-image-icon">📱</div>
                            <div>هواتف</div>
                        </div>
                        <div class="sample-image-item">
                            <div class="sample-image-icon">⌚</div>
                            <div>ساعات ذكية</div>
                        </div>
                    </div>
                    
                    <div style="margin-top: 20px;">
                        <h4>نصائح لرفع الصور:</h4>
                        <ul style="color: #6b7280;">
                            <li>استخدم صور واضحة وذات جودة عالية</li>
                            <li>يفضل صور بخلفية بيضاء</li>
                            <li>حجم الصورة لا يتجاوز 5 ميجابايت</li>
                            <li>استخدم أسماء واضحة للصور</li>
                        </ul>
                    </div>
                </div>

                <!-- عرض الصور المرفوعة -->
                <div class="card">
                    <h2>📷 الصور المرفوعة</h2>
                    <?php if (empty($images)): ?>
                        <div style="text-align: center; padding: 40px;">
                            <div style="font-size: 3rem; color: #d1d5db; margin-bottom: 20px;">📸</div>
                            <p style="color: var(--text-gray);">لا توجد صور حالياً.</p>
                            <p style="color: #9ca3af;">ابدأ برفع صور لمتجر النصر ستور باستخدام الزر أعلاه</p>
                        </div>
                    <?php else: ?>
                        <div class="gallery-grid">
                            <?php foreach ($images as $img): ?>
                                <?php 
                                $name = basename($img);
                                $size = round(filesize($img) / 1024, 2);
                                $date = date("Y-m-d", filemtime($img));
                                ?>
                                <div class="image-card">
                                    <img src="<?php echo $img; ?>" alt="<?php echo $name; ?>">
                                    <div class="image-info">
                                        <div>
                                            <span title="<?php echo $name; ?>"><?php echo $name; ?></span>
                                            <div style="font-size: 0.7rem; color: #9ca3af;">
                                                <?php echo $size; ?> كيلوبايت
                                            </div>
                                        </div>
                                        <a href="gallery.php?delete=<?php echo $name; ?>" class="btn-delete-img" onclick="return confirm('هل أنت متأكد من حذف هذه الصورة؟')">حذف</a>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>
    
    <script>
    // عرض اسم الملف عند اختياره
    document.getElementById('image-upload').addEventListener('change', function(e) {
        const fileName = e.target.files[0]?.name;
        if (fileName) {
            const uploadText = document.querySelector('.upload-area div:nth-child(2)');
            if (uploadText) {
                uploadText.textContent = 'تم اختيار: ' + fileName;
                uploadText.style.color = 'var(--medical-green)';
            }
        }
    });
    </script>
</body>
</html>