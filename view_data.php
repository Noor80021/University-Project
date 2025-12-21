<?php
// استدعاء ملفات الاتصال المنفصلة
require_once 'db_university.php';  // قاعدة university
require_once 'db_college.php';  // قاعدة college
require_once 'db_major.php';  // قاعدة major

// جلب البيانات من الجداول
$univ_res  = mysqli_query($conn_university, "SELECT * FROM univ_table");
$coll_res  = mysqli_query($conn_college, "SELECT * FROM coll_table");
$major_res = mysqli_query($conn_major, "SELECT * FROM major_table");
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>عرض جميع البيانات</title>
    <style>
        body { font-family: Arial; text-align: center; background-color: #f9f9f9; }
        .container { width: 80%; margin: auto; background: white; padding: 20px; }
        .navigation { background: #eee; padding: 15px; margin-bottom: 20px; }
        .navigation a { margin: 0 10px; text-decoration: none; font-weight: bold; color: #007bff; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        th, td { border: 1px solid #ddd; padding: 8px; }
        th { background: #007bff; color: white; }
    </style>
</head>
<body>

<div class="container">
    <div class="navigation">
        <a href="index.php?service=university">إضافة جامعة</a> 
        <a href="index.php?service=college">إضافة كلية</a> 
        <a href="index.php?service=major">إضافة تخصص</a> 
    </div>

    <h3>قائمة الجامعات المسجلة</h3>
    <table>
        <tr><th>الاسم</th><th>العمليات</th></tr>
        <?php while($row = mysqli_fetch_assoc($univ_res)) { ?>
        <tr>
            <td><?php echo $row['name']; ?></td>
            <td><a href="index.php?service=university&action=delete&id=<?php echo $row['id']; ?>" style="color:red;">حذف</a></td>
        </tr>
        <?php } ?>
    </table>

    <h3>قائمة الكليات المسجلة</h3>
    <table>
        <tr><th>الاسم</th><th>العمليات</th></tr>
        <?php while($row = mysqli_fetch_assoc($coll_res)) { ?>
        <tr>
            <td><?php echo $row['name']; ?></td>
            <td><a href="index.php?service=college&action=delete&id=<?php echo $row['id']; ?>" style="color:red;">حذف</a></td>
        </tr>
        <?php } ?>
    </table>

    <h3>قائمة التخصصات المسجلة (الجديد)</h3>
    <table>
        <tr><th>اسم التخصص</th><th>العمليات</th></tr>
        <?php while($row = mysqli_fetch_assoc($major_res)) { ?>
        <tr>
            <td><?php echo $row['name']; ?></td>
            <td><a href="index.php?service=major&action=delete&id=<?php echo $row['id']; ?>" style="color:red;">حذف</a></td>
        </tr>
        <?php } ?>
    </table>
</div>
</body>
</html>

