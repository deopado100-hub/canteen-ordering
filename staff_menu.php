<?php
// Menu management logic split from staff.php
session_start();
if (!isset($_SESSION['staff_logged_in']) || $_SESSION['staff_logged_in'] !== true) {
    header("Location: staff_login.php");
    exit;
}
require_once "db.php";
function escape($s){ return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }

$result = $conn->query("SELECT * FROM food_menu ORDER BY id ASC");
$foods = [];
while($row = $result->fetch_assoc()) {
    $row['id'] = escape($row['id']);
    $row['name'] = escape($row['name']);
    $row['price'] = escape($row['price']);
    $row['stock'] = escape(isset($row['stock']) ? intval($row['stock']) : 0);
    $row['status'] = escape($row['status']);
    $cat = ($row['category'] === 'Desserts') ? 'Biscuit' : $row['category'];
    $row['category'] = escape($cat);
    $foods[] = $row;
}
// Output as PHP array for include or as JSON if requested
if(isset($_GET['json'])){
    header('Content-Type: application/json');
    echo json_encode($foods);
    exit;
}
// Otherwise, just include this file to get $foods
