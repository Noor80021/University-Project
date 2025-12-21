<?php
$conn_major = mysqli_connect("localhost", "root", "", "major_db");
if (!$conn_major) { die("خطأ في الاتصال بالتخصص: " . mysqli_connect_error()); }
?>
