<?php
session_start();

// ✅ Staff authentication check
if (!isset($_SESSION['staff_logged_in']) || $_SESSION['staff_logged_in'] !== true) {
    header("Location: staff_login.php");
    exit;
}

include "db.php";

// ✅ Get food item details
if (!isset($_GET['id'])) {
    die("Invalid request.");
}
$id = intval($_GET['id']);
$result = $conn->query("SELECT * FROM food_menu WHERE id = $id");
if ($result->num_rows == 0) {
    die("Food item not found.");
}
$food = $result->fetch_assoc();

// ✅ Handle update form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $conn->real_escape_string($_POST['name']);
    $price = intval($_POST['price']);
    $status = $conn->real_escape_string($_POST['status']);
    $category = $conn->real_escape_string($_POST['category']);
    if (strtolower($category) === 'desserts') $category = 'Biscuit';
    $stock = isset($_POST['stock']) ? intval($_POST['stock']) : 0;

    $imageName = $food['image']; // keep old image if not changed

    // ✅ If a new image is uploaded
    if (!empty($_FILES["image"]["name"])) {
        $targetDir = "uploads/";
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }

        $newImageName = time() . "_" . basename($_FILES["image"]["name"]);
        $targetFilePath = $targetDir . $newImageName;

        $allowedTypes = ["jpg", "jpeg", "png", "gif"];
        $fileType = strtolower(pathinfo($targetFilePath, PATHINFO_EXTENSION));

        if (in_array($fileType, $allowedTypes)) {
            if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFilePath)) {
                // ✅ Delete old image if exists
                if (!empty($food['image']) && file_exists("uploads/" . $food['image'])) {
                    unlink("uploads/" . $food['image']);
                }
                $imageName = $newImageName;
            } else {
                echo "Error uploading new image.";
                exit();
            }
        } else {
            echo "Only JPG, JPEG, PNG, GIF files are allowed.";
            exit();
        }
    }



    // ✅ Update database (including stock)
    $sql = "UPDATE food_menu 
        SET name='$name', price='$price', status='$status', category='$category', image='$imageName', stock=$stock
        WHERE id=$id";

    if ($conn->query($sql) === TRUE) {
        unset($_SESSION['food_menu_cache']);
        header("Location: staff.php");
        exit();
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Food</title>
  <style>
    body { font-family: Arial, sans-serif; background:#f5f5f5; margin:0; padding:20px; }
    .form-box { max-width:500px; margin:auto; background:#fff; padding:20px; border-radius:10px; box-shadow:0 2px 6px rgba(0,0,0,0.1); }
    h2 { text-align:center; }
    input, select { width:100%; padding:10px; margin:8px 0; border-radius:6px; border:1px solid #ccc; }
    button { padding:10px; background:#007bff; color:white; border:none; border-radius:6px; cursor:pointer; width:100%; font-size:1rem; }
    button:hover { background:#0056b3; }
    img { max-width:150px; margin-top:10px; border-radius:8px; }
    a { display:block; text-align:center; margin-top:15px; text-decoration:none; color:#007bff; }
  </style>
</head>
<body>
  <div class="form-box">
    <h2>✏️ Edit Food</h2>
    <form method="POST" enctype="multipart/form-data">
      <label>Name:</label>
      <input type="text" name="name" value="<?php echo htmlspecialchars($food['name']); ?>" required>

      <label>Price:</label>
      <input type="number" name="price" value="<?php echo $food['price']; ?>" required>

      <label>Status:</label>
      <select name="status">
        <option value="available" <?php if ($food['status']=="available") echo "selected"; ?>>Available</option>
        <option value="sold out" <?php if ($food['status']=="sold out") echo "selected"; ?>>Sold Out</option>
      </select>

      <label>Category:</label>
      <select name="category" required>
        <option value="Snacks" <?php if ($food['category']=="Snacks") echo "selected"; ?>>Snacks</option>
        <option value="Drinks" <?php if ($food['category']=="Drinks") echo "selected"; ?>>Drinks</option>
        <option value="Meals" <?php if ($food['category']=="Meals") echo "selected"; ?>>Meals</option>
        <option value="Biscuit" <?php if ($food['category']=="Desserts" || $food['category']=="Biscuit") echo "selected"; ?>>Biscuit</option>
      </select>

      <label>Stock:</label>
      <input type="number" name="stock" value="<?php echo isset($food['stock']) ? intval($food['stock']) : 0; ?>" required>

      <label>Image:</label>
      <input type="file" name="image" accept="image/*">
      <?php if (!empty($food['image'])): ?>
        <p>Current Image:</p>
        <img src="uploads/<?php echo htmlspecialchars($food['image']); ?>" alt="Food Image">
      <?php endif; ?>

      <button type="submit">Update Food</button>
    </form>
    <a href="staff.php">⬅ Back to Dashboard</a>
  </div>
</body>
</html>
