<?php
include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = intval($_POST['id']);
    $name = $conn->real_escape_string($_POST['name']);
    $price = intval($_POST['price']);
    $status = $conn->real_escape_string($_POST['status']);
    $stock = isset($_POST['stock']) ? intval($_POST['stock']) : 0;

    // Ensure `stock` column exists
    $colCheck = $conn->query("SHOW COLUMNS FROM food_menu LIKE 'stock'");
    if ($colCheck && $colCheck->num_rows == 0) {
        $conn->query("ALTER TABLE food_menu ADD COLUMN stock INT DEFAULT 0");
    }

    $sql = "UPDATE food_menu SET name='$name', price='$price', status='$status', stock=$stock WHERE id=$id";
    if ($conn->query($sql) === TRUE) {
        header("Location: staff.php");
        exit();
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
