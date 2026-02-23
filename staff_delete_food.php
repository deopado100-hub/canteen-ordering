<?php
include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = intval($_POST['id']);
    $sql = "DELETE FROM food_menu WHERE id=$id";
    if ($conn->query($sql) === TRUE) {
        session_start();
        unset($_SESSION['food_menu_cache']);
        header("Location: staff.php");
        exit();
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
