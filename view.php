| **`update.php`** | **تعديل (PUT)** | ```php
<?php
$conn = new mysqli("localhost","root","","education");
$data = json_decode(file_get_contents("php://input"),true);
$id = $data['id'] ?? null;
$name = $data['name'] ?? null;

if (!$id || !$name) { echo json_encode(["error"=>"ID and Name required."]); exit; }

$stmt = $conn->prepare("UPDATE universities SET name = ? WHERE id = ?");
$stmt->bind_param("si", $name, $id);

if ($stmt->execute()) { echo json_encode(["message"=>"University updated successfully!"]); } 
else { echo json_encode(["error"=>"Update failed."]); }
$stmt->close();
$conn->close();
?>

``` |
| **`view.php`** | **عرض (GET)** | ```php
<?php
$conn = new mysqli("localhost","root","","education");
$result = $conn->query("SELECT id, name FROM universities");
$universities = [];

while($row = $result->fetch_assoc()) {
    $universities[] = $row;
}
echo json_encode($universities);
$conn->close();
?>
