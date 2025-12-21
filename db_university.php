<?php
$conn_university = mysqli_connect("localhost", "root", "", "university_db");
if (!$conn_university) { die("خطأ في الاتصال بالجامعة: " . mysqli_connect_error()); }
?>


