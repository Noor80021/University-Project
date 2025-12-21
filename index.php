<?php
// إعدادات البيئة لضمان ظهور الأخطاء أثناء البرمجة
ini_set('display_errors', 1);
error_reporting(E_ALL);

$method = $_SERVER['REQUEST_METHOD'];
$service = $_GET['service'] ?? '';
$action = $_GET['action'] ?? ''; // لتحديد نوع العملية: حذف أو تحديث

switch($service) {
    case 'university':
        if ($method === 'POST') {
            require 'service/university/add.php'; // معالجة الإضافة
        } elseif ($action === 'delete') {
            require 'service/university/delete.php'; // حذف من قاعدة university
        } elseif ($action === 'update') {
            require 'service/university/update.php'; // تحديث في قاعدة university
        } else {
            require 'service/university/add.php'; // عرض نموذج الإضافة
        }
        break;

    case 'college':
        if ($method === 'POST') {
            require './service/college/add.php'; // معالجة إضافة كلية
        } elseif ($action === 'delete') {
            require 'service/college/delete.php'; // حذف من قاعدة college
        } else {
            require './service/college/add.php';
        }
        break;

    case 'major':
        if ($method === 'POST') {
            require './service/major/add.php'; // معالجة إضافة تخصص
        } elseif ($action === 'delete') {
            require 'service/major/delete.php'; // حذف من قاعدة major
        } else {
            require './service/major/add.php'; // عرض نموذج إضافة تخصص
        }
        break;

    default:
        // إذا لم يتم تحديد خدمة، يتم عرض الجدول الرئيسي
        require 'view_data.php'; 
        break;
}
?>

