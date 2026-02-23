<?php
// staff_orders_pending.php
// Returns only pending orders for staff dashboard
session_start();
if (!isset($_SESSION['staff_logged_in']) || $_SESSION['staff_logged_in'] !== true) {
    http_response_code(403);
    echo json_encode(['error' => 'Not authenticated']);
    exit;
}
include 'db.php';
header('Content-Type: application/json');

$pending = [];
$res = $conn->query("SELECT * FROM orders WHERE status='pending' ORDER BY created_at ASC");
while($row = $res && $row->fetch_assoc()) {
    $pending[] = [
        'id' => $row['id'],
        'student_name' => $row['student_name'],
        'section' => $row['section'],
        'items' => $row['items'],
        'total' => $row['total'],
        'status' => $row['status'],
        'created_at' => $row['created_at']
    ];
}
echo json_encode(['pending' => $pending]);
