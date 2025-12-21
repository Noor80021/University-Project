<?php
require_once 'db_university.php'; // استدعاء قاعدة الجامعة

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['univ_name'];
    $sql = "INSERT INTO univ_table (name) VALUES ('$name')";
    if (mysqli_query($conn_university, $sql)) {
        echo "<script>alert('تمت إضافة الجامعة'); window.location='index.php';</script>";
    }
} else {
?>
<form method="POST" action="index.php?service=university">
    <h3>إضافة جامعة جديدة</h3>
    <input type="text" name="univ_name" placeholder="اسم الجامعة" required>
    <button type="submit">حفظ</button>
    <a href="index.php">رجوع</a>
</form>
<?php } ?>










