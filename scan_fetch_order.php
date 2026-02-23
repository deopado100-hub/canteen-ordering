<?php
include "db.php";

$id = isset($_GET['id']) ? $_GET['id'] : '';

$response = ["success" => false];

if ($id != '') {
    $stmt = $conn->prepare("SELECT * FROM orders WHERE qr_code = ?");
    $stmt->bind_param("s", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $order = $result->fetch_assoc();
        $response["success"] = true;
        $response["order"] = [
            "id" => $order["id"],
            "student_name" => $order["student_name"],
            "items" => $order["items"],
            "total" => $order["total"],
            "status" => $order["status"]
        ];
    }
}

header('Content-Type: application/json');
echo json_encode($response);
