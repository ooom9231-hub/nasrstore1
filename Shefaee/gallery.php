<?php
include 'includes/header.php';

$errors = [];
$successMessage = '';
$targetDir = "assets/images/";

// Create directory if not exists
if (!file_exists($targetDir)) {
    mkdir($targetDir, 0777, true);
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

    <link rel="stylesheet" href="assets/css/style.css?v=2.1">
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
    </style>
</head>

<body>
    <div class="shape-blob shape-1" style="top: -150px; left: -150px;"></div>
    <div class="shape-blob shape-2" style="bottom: -150px; right: auto; left: 50px;"></div>

    <div class="admin-layout">
        <aside class="sidebar">
            <div class="sidebar-header">
                <a href="index.php" class="logo">
                     <img src="assets/images/40362.png" alt="النصر ستور" class="logo-main-icon" style="height: 40px;">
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
                <h1>معرض الصور</h1>
            </header>

            <div class="content-wrapper">
                <div class="card">
                    <h2>رفع صورة جديدة</h2>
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
                            <div class="upload-icon-box">📤</div>
                            <div class="upload-text">انقر هنا لاختيار صورة</div>
                            <div class="upload-hint">JPG, PNG, WEBP (بحد أقصى 5 ميجا)</div>
                            <input type="file" name="image" id="image-upload" onchange="this.form.submit()">
                        </label>
                    </form>
                </div>

                <div class="card">
                    <h2>الصور المرفوعة</h2>
                    <?php if (empty($images)): ?>
                        <p style="text-align: center; color: var(--text-gray); padding: 40px;">لا توجد صور حالياً. ابدأ برفع بعض الصور!</p>
                    <?php else: ?>
                        <div class="gallery-grid">
                            <?php foreach ($images as $img): ?>
                                <?php $name = basename($img); ?>
                                <div class="image-card">
                                    <img src="<?php echo $img; ?>" alt="<?php echo $name; ?>">
                                    <div class="image-info">
                                        <span title="<?php echo $name; ?>"><?php echo $name; ?></span>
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
</body>
</html>