<?php
// إعدادات الاتصال بقاعدة البيانات
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "suhaib_store";

// إنشاء الاتصال باستخدام MySQLi (Object Oriented)
$conn = new mysqli($host, $user, $pass, $dbname);

// التحقق من الاتصال بمزيد من التفصيل
if ($conn->connect_error) {
    if ($conn->connect_errno == 1049) {
        die("<div style='direction:rtl; font-family:tahoma; color:red; padding:20px; border:1px solid red;'>
            <h3>⚠️ خطأ في الاتصال:</h3>
            <p>قاعدة البيانات <b>(suhaib_store)</b> غير موجودة.</p>
            <p>من فضلك اذهب إلى phpMyAdmin وأنشئ قاعدة بيانات جديدة بهذا الاسم.</p>
            </div>");
    }
    die("فشل الاتصال بقاعدة البيانات: " . $conn->connect_error);
}

// ضبط الترميز لدعم اللغة العربية
$conn->set_charset("utf8mb4");

// تفعيل تقارير الأخطاء للمساعدة في حل مشاكل SQL
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
?>
