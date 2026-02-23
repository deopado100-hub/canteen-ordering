<?php
session_start();
if (!isset($_SESSION['staff_logged_in']) || $_SESSION['staff_logged_in'] !== true) {
    header("Location: staff_login.php");
    exit;
}
?>

<a href="staff_logout.php" style="float:right; margin:10px; color:red; font-weight:bold;">Logout</a>
