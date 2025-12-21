<?php
require_once 'db_university.php';
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    if (mysqli_query($conn_university, "DELETE FROM univ_table WHERE id=$id")) {
        header("Location: index.php");
    }
}
?>