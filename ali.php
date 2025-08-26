<?php
// بيانات الاتصال بقاعدة البيانات
$servername = "localhost";   // إذا تشتغل محلي خليه localhost
$username   = "root";        // الافتراضي root
$password   = "";            // كلمة المرور (فارغة بالافتراضي)
$dbname     = "persion";     // اسم قاعدة البيانات

// إنشاء الاتصال
$conn = new mysqli($servername, $username, $password, $dbname);

// فحص الاتصال
if ($conn->connect_error) {
    die("فشل الاتصال بقاعدة البيانات: " . $conn->connect_error);
}

// التحقق من إرسال النموذج
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name  = $_POST['user_name'];
    $email = $_POST['user_email'];
    $help  = $_POST['user_help'];

    // كود الإدخال
    $sql = "INSERT INTO user (user_name, user_email, user_help) 
            VALUES ('$name', '$email', '$help')";

    if ($conn->query($sql) === TRUE) {
        echo "✅ User Has been Added Successfully!";
    } else {
        echo "❌ Error: " . $conn->error;
    }
}

// إغلاق الاتصال
$conn->close();
?>