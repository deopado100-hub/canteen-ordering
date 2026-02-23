<?php
include "db.php";
header("Content-Type: application/json");

if (!isset($_GET['code'])) {
    echo json_encode(["success"=>false,"message"=>"No QR code received"]);
    exit;
}

$code = $_GET['code'];

// Robust extraction of order ID from QR content:
// 1) If the scanned string contains an `id=` query param, use it.
// 2) Otherwise collect numeric sequences and check the DB for a matching order id.
$orderId = 0;

// Attempt to parse URL and its query string
if (stripos($code, 'id=') !== false) {
    $parts = parse_url($code);
    if (isset($parts['query'])) {
        parse_str($parts['query'], $qs);
        if (isset($qs['id']) && is_numeric($qs['id'])) {
            $orderId = intval($qs['id']);
        }
    } else {
        // fallback to regex search for id= in raw string
        if (preg_match('/[?&]id=(\d+)/', $code, $m)) {
            $orderId = intval($m[1]);
        }
    }
}

// If still not found, extract all numbers and check which one exists in the orders table
if ($orderId === 0) {
    if (preg_match_all('/\d+/', $code, $matches)) {
        foreach ($matches[0] as $num) {
            $candidate = intval($num);
            if ($candidate <= 0) continue;
            $checkSql = "SELECT id FROM orders WHERE id = $candidate LIMIT 1";
            $check = $conn->query($checkSql);
            if ($check && $check->num_rows > 0) {
                $orderId = $candidate;
                break;
            }
        }
    }
}

if ($orderId === 0) {
    echo json_encode(["success"=>false,"message"=>"Invalid QR code"]);
    exit;
}

// Fetch order
$sql = "SELECT id, student_name, section, items, total, status, created_at 
        FROM orders 
        WHERE id = $orderId 
        LIMIT 1";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    $order = $result->fetch_assoc();
    // Only return order details, do NOT mark as served
    echo json_encode([
        "success"=>true,
        "order"=>[
            "id"=>$order['id'],
            "student_name"=>$order['student_name'],
            "section"=>$order['section'],
            "items"=>$order['items'],
            "total"=>$order['total'],
            "status"=>$order['status'],
            "created_at"=>$order['created_at']
        ]
    ]);
} else {
    echo json_encode(["success"=>false,"message"=>"Order not found"]);
}
?>
