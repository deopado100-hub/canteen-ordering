<?php
include "db.php";

if (!isset($_GET['id'])) {
    echo json_encode(["success"=>false]);
    exit;
}

$id = intval($_GET['id']);
$result = $conn->query("SELECT * FROM orders WHERE id=$id LIMIT 1");

if ($result->num_rows > 0) {
    $order = $result->fetch_assoc();
    echo json_encode(["success"=>true, "order"=>$order]);
} else {
    echo json_encode(["success"=>false]);
}
?>
