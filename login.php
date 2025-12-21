<?php
session_start();

// 1. الجزء الخاص بالبرمجة (التحقق من البيانات)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user = $_POST['user'] ?? '';
    $pass = $_POST['pass'] ?? '';

    if ($user == "mlaz" && $pass == "1234") {
        $_SESSION['user'] = "admin";
        header("Location: view_data.php");
        exit();
    } else {
        echo "<script>alert('خطأ في البيانات.. تأكد من كتابة mlaz و 1234'); window.location='login.php';</script>";
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تسجيل الدخول</title>
    <style>
        body { font-family: Arial; text-align: center; padding-top: 50px; }
        form { display: inline-block; border: 1px solid #ccc; padding: 20px; border-radius: 10px; }
        input { display: block; margin: 10px auto; padding: 8px; }
    </style>
</head>
<body>
    <h2>تسجيل دخول النظام</h2>
    <form method="POST" action="login.php">
        <input type="text" name="user" placeholder="اسم المستخدم (mlaz)" required>
        <input type="password" name="pass" placeholder="كلمة المرور (1234)" required>
        <button type="submit">دخول</button>
    </form>
</body>
</html>

