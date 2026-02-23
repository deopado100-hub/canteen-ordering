<?php
session_start();
if (!isset($_SESSION['staff_logged_in']) || $_SESSION['staff_logged_in'] !== true) {
    http_response_code(403);
    echo 'NOT_AUTHENTICATED';
    exit;
}

include "db.php";

if($_SERVER['REQUEST_METHOD'] !== 'POST'){
    echo 'INVALID_METHOD';
    exit;
}

$id = isset($_POST['id']) ? intval($_POST['id']) : 0;
if($id <= 0){
    echo 'INVALID_ID';
    exit;
}

// Only delete pending orders to be safe
$stmt = $conn->prepare("DELETE FROM orders WHERE id = ? AND status = 'pending'");
if(!$stmt){
    echo 'DB_ERROR';
    exit;
}
$stmt->bind_param('i', $id);
if($stmt->execute()){
    if($stmt->affected_rows > 0){
        echo 'OK';
    } else {
        echo 'NOT_FOUND_OR_NOT_PENDING';
    }
} else {
    echo 'DELETE_FAILED';
}
$stmt->close();
?>