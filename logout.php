<?php
session_start();
session_destroy();

// **التعديل هنا:** توجيه لصفحة تسجيل الدخول بعد تسجيل الخروج
header("Location: login.php"); 
exit;
?>

