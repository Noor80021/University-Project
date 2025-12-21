<?php
// تحديد وضع التعديل إذا وُجد ID في رابط الصفحة
$id = $_GET['id'] ?? null;
$page_title = $id ? 'تعديل بيانات جامعة' : 'إضافة جامعة جديدة';
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title><?php echo $page_title; ?></title>
<link rel="stylesheet" href="style.css">
</head>
<body onload="loadDataForEdit(<?php echo json_encode($id); ?>)">
<div class="card">
  <h3><?php echo $page_title; ?></h3>
  
  <input type="hidden" id="entity_id" value="<?php echo htmlspecialchars($id); ?>">
  <input id="name" placeholder="اسم الجامعة" value="">
  <button onclick="save()">حفظ التغييرات</button>
  <a href="view_data.php" class="back-link">العودة لقائمة البيانات</a>
</div>

<script>
// *** تحديد اسم الخدمة: university ***
const SERVICE_NAME = "university";
const GATEWAY_URL = '/../../index.php?service=${SERVICE_NAME}';

const entityId = document.getElementById("entity_id").value;
const nameInput = document.getElementById("name");

// دالة جلب البيانات للتعديل (GET)
function loadDataForEdit(id) {
    if (!id) return; 
    document.querySelector('button').textContent = 'تعديل البيانات';
    
    // **ملاحظة:** هنا يجب أن يتم استدعاء GET API لجلب اسم الجامعة بواسطة ID.
    // fetch(`${GATEWAY_URL}&id=${id}`) ...
}

// دالة الحفظ (تستخدم POST للإضافة و PUT للتعديل)
function save(){
  const name = nameInput.value;
  const data = { name: name };
  
  let method = "POST"; // افتراضياً، العملية هي إضافة (POST)
  
  if (entityId) {
      method = "PUT"; // إذا وُجد ID، العملية هي تعديل (PUT)
      data.id = entityId; // إضافة الـ ID لجسم طلب التعديل
  }
  
  fetch(GATEWAY_URL, {
    method: method, 
    headers:{"Content-Type":"application/json"},
    body: JSON.stringify(data)
  })
  .then(r => r.json())
  .then(d => {
    alert(d.message);
    if (method === "POST") {
        nameInput.value = '';
    } else {
        window.location.href = 'view_data.php'; 
    }
  })
  .catch(() => alert("خطأ في الاتصال بالخدمة."));
}
</script>
</body>
</html>

