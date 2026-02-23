<?php
$host = "localhost";
$user = "root"; 
$pass = "";
$dbname = "canteen_db";

// Connect to MySQL
$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
// Set timezone to Manila, Philippines
$conn->query("SET time_zone = '+08:00'");
?>
