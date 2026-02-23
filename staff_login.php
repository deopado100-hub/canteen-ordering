<?php
session_start();

// ✅ Set your shared password here
$staff_password = "12345"; // change this to whatever you want

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $password = $_POST['password'];
    if ($password === $staff_password) {
        $_SESSION['staff_logged_in'] = true;
        header("Location: staff.php");
        exit;
    } else {
        $error = "Incorrect password!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Staff Login</title>
  <style>
    body { font-family: Arial, sans-serif; background:#f5f5f5; display:flex; justify-content:center; align-items:center; height:100vh; margin:0; }
    .login-box { background:white; padding:30px; border-radius:10px; box-shadow:0 2px 8px rgba(0,0,0,0.1); text-align:center; }
    input[type=password] { padding:10px; border:1px solid #ccc; border-radius:6px; width:100%; margin-bottom:15px; }
    button { padding:10px 15px; border:none; border-radius:8px; background:#28a745; color:white; font-weight:bold; cursor:pointer; }
    button:hover { background:#218838; }
    .error { color:red; margin-bottom:10px; }
  </style>
</head>
<body>
  <div class="login-box">
    <h2>🔑 Staff Login</h2>
    <?php if (!empty($error)) echo "<p class='error'>$error</p>"; ?>
    <form method="POST">
      <input type="password" name="password" placeholder="Enter Password" required>
      <button type="submit">Login</button>
    </form>
  </div>
</body>
</html>
