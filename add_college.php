<?php
// تحديد وضع التعديل إذا وُجد ID في رابط الصفحة
$id = $_GET['id'] ?? null;
$page_title = $id ? 'تعديل بيانات كلية' : 'إضافة كلية جديدة';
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
  <input id="name" placeholder="اسم الكلية" value="">
  <button onclick="save()">حفظ التغييرات</button>
  <a href="view_data.php" class="back-link">العودة لقائمة البيانات</a>
</div>

<script>
// *** تحديد اسم الخدمة: college ***
const SERVICE_NAME = "college";
const GATEWAY_URL = `../client/index.php?service=${SERVICE_NAME}`;

const entityId = document.getElementById("entity_id").value;
const nameInput = document.getElementById("name");

function loadDataForEdit(id) {
    if (!id) return; 
    document.querySelector('button').textContent = 'تعديل البيانات';
    // fetch API code here...
}

function save(){
  const name = nameInput.value;
  let data = { name: name };
  
  let method = "POST"; 
  
  if (entityId) {
      method = "PUT"; 
      data.id = entityId; 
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
  .catch((err) => {
    console.log(err); // سيطبع نوع الخطأ بالتفصيل في الـ Console
    alert("خطأ في الاتصال: " + err.message);
});

}
</script>
</body>
</html>

