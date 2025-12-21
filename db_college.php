<?php
$conn_college = mysqli_connect("localhost", "root", "", "college_db");
if (!$conn_college) { die("خطأ في الاتصال بالكلية: " . mysqli_connect_error()); }
?>
