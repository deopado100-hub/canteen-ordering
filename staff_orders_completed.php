<?php
// staff_orders_completed.php
// Returns only completed (served) orders for staff dashboard/history
session_start();
if (!isset($_SESSION['staff_logged_in']) || $_SESSION['staff_logged_in'] !== true) {
    http_response_code(403);
    echo json_encode(['error' => 'Not authenticated']);
    exit;
}
include 'db.php';
header('Content-Type: application/json');


$completed = [];
$res = $conn->query("SELECT * FROM orders WHERE status='served' ORDER BY created_at DESC");
if ($res === false) {
    http_response_code(500);
    echo json_encode(['error' => 'Database query failed', 'details' => $conn->error]);
    exit;
}
while($row = $res->fetch_assoc()) {
    $completed[] = [
        'id' => $row['id'],
        'student_name' => $row['student_name'],
        'section' => $row['section'],
        'items' => $row['items'],
        'total' => $row['total'],
        'status' => $row['status'],
        'created_at' => $row['created_at']
    ];
}
echo json_encode(['completed' => $completed]);
