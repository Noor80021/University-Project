<?php
require_once '../../db_university.php'; 

// 1. إذا ضغط المستخدم على "حفظ التعديلات" (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['id']);
    $name = $_POST['univ_name'];
    
    $sql = "UPDATE univ_table SET name='$name' WHERE id=$id";
    if (mysqli_query($conn_univ, $sql)) {
        echo "<script>alert('تم التحديث بنجاح'); window.location='index.php';</script>";
    }
} 
// 2. إذا كان المستخدم يريد فقط رؤية النموذج مع البيانات القديمة (GET)
else {
    $id = intval($_GET['id']);
    $result = mysqli_query($conn_univ, "SELECT * FROM univ_table WHERE id=$id");
    $row = mysqli_fetch_assoc($result);
?>
<form method="POST" action="index.php?service=university&action=update">
    <h3>تعديل بيانات الجامعة</h3>
    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
    <input type="text" name="univ_name" value="<?php echo $row['name']; ?>" required>
    <button type="submit">حفظ التغييرات</button>
    <a href="index.php">إلغاء</a>
</form>
<?php } ?>

