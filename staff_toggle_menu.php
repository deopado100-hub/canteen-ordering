<?php
include "db.php";

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $id = intval($_POST['id']);
    $result = $conn->query("SELECT status FROM food_menu WHERE id=$id");
    $row = $result ? $result->fetch_assoc() : null;
    if ($row) {
        // Toggle between 'available' and 'sold out'
        $new_status = ($row['status'] == 'available') ? 'sold out' : 'available';
        $conn->query("UPDATE food_menu SET status='$new_status' WHERE id=$id");
        // Clear menu cache if using session
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (session_status() === PHP_SESSION_NONE) session_start();
        unset($_SESSION['food_menu_cache']);
    }
}
header("Location: staff.php");
exit;
?>
