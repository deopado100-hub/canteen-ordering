<?php
include "db.php";

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $id = $_POST['id'];
    $conn->query("UPDATE orders SET status='completed' WHERE id=$id");
}
header("Location: staff.php");
exit;
?>
