<?php
include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $conn->real_escape_string($_POST['name']);
    $price = intval($_POST['price']);
    $status = $conn->real_escape_string($_POST['status']);
    $category = $conn->real_escape_string($_POST['category']);
    if (strtolower($category) === 'desserts') $category = 'Biscuit';
    $stock = isset($_POST['stock']) ? intval($_POST['stock']) : 0;
        session_start();
        unset($_SESSION['food_menu_cache']);

    // ✅ Handle image upload
    $imageName = "";
    if (!empty($_FILES["image"]["name"])) {
        $targetDir = "uploads/";
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true); // create folder if not exists
        }

        $imageName = time() . "_" . basename($_FILES["image"]["name"]);
        $targetFilePath = $targetDir . $imageName;

        // Allow only image types
        $allowedTypes = ["jpg", "jpeg", "png", "gif"];
        $fileType = strtolower(pathinfo($targetFilePath, PATHINFO_EXTENSION));

        if (in_array($fileType, $allowedTypes)) {
            if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFilePath)) {
                // File uploaded successfully
            } else {
                echo "Error uploading image.";
                exit();
            }
        } else {
            echo "Only JPG, JPEG, PNG, GIF files are allowed.";
            exit();
        }
    }

    // Ensure `stock` column exists to avoid SQL errors
    $colCheck = $conn->query("SHOW COLUMNS FROM food_menu LIKE 'stock'");
    if ($colCheck && $colCheck->num_rows == 0) {
        $conn->query("ALTER TABLE food_menu ADD COLUMN stock INT DEFAULT 0");
    }

    // ✅ Insert with image
    $sql = "INSERT INTO food_menu (name, price, status, category, image, stock) 
            VALUES ('$name', '$price', '$status', '$category', '$imageName', $stock)";
    
    if ($conn->query($sql) === TRUE) {
        header("Location: staff.php");
        exit();
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
