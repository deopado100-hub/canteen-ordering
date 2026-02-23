<?php
session_start();
include "db.php";

// Cache menu for 60 seconds in session
$now = time();
if (!isset($_SESSION['menu_cache']) || !isset($_SESSION['menu_cache_time']) || $now - $_SESSION['menu_cache_time'] > 60) {
    $result = $conn->query("SELECT * FROM food_menu ORDER BY id ASC");
    $menu = [];
    while($row = $result->fetch_assoc()) {
        $menu[] = $row;
    }
    $_SESSION['menu_cache'] = $menu;
    $_SESSION['menu_cache_time'] = $now;
} else {
    $menu = $_SESSION['menu_cache'];
}

header("Content-Type: application/json");
echo json_encode($menu);
?>
