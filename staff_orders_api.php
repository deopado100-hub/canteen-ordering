<?php
include "db.php";

// Prepare data arrays
$data = ["pending" => [], "completed" => [], "metrics" => new stdClass()];

// --------------------
// Fetch Pending Orders
// --------------------
$pending_result = $conn->query("SELECT * FROM orders WHERE status='pending' ORDER BY created_at DESC");
while($row = $pending_result->fetch_assoc()) {
    $data["pending"][] = [
        'id' => $row['id'],
        'student_name' => $row['student_name'],
        'section' => $row['section'],
        'items' => $row['items'],
        'total' => $row['total'],
        'status' => $row['status'],
        'created_at' => $row['created_at']
    ];
}

// ----------------------
// Fetch Completed Orders
// ----------------------
// ✅ Removed LIMIT so all served orders show
$completed_result = $conn->query("SELECT * FROM orders WHERE status='served' ORDER BY created_at DESC");
while($row = $completed_result->fetch_assoc()) {
    $data["completed"][] = [
        'id' => $row['id'],
        'student_name' => $row['student_name'],
        'section' => $row['section'],
        'items' => $row['items'],
        'total' => $row['total'],
        'status' => $row['status'],
        'created_at' => $row['created_at']
    ];
}

// Return JSON
header("Content-Type: application/json");
// compute simple metrics for dashboard
$metrics = [
    'totalOrdersToday' => 0,
    'itemsSoldToday' => 0,
    'totalSalesToday' => 0.0,
    'pendingOrders' => 0
];

$res = $conn->query("SELECT COUNT(*) AS cnt FROM orders WHERE DATE(created_at)=CURDATE()");
if($res){ $r = $res->fetch_assoc(); $metrics['totalOrdersToday'] = intval($r['cnt']); }
$res = $conn->query("SELECT IFNULL(SUM(total),0) AS sumtotal FROM orders WHERE DATE(created_at)=CURDATE()");
if($res){ $r = $res->fetch_assoc(); $metrics['totalSalesToday'] = floatval($r['sumtotal']); }
$res = $conn->query("SELECT COUNT(*) AS cnt FROM orders WHERE status='pending'");
if($res){ $r = $res->fetch_assoc(); $metrics['pendingOrders'] = intval($r['cnt']); }

// items sold today: count quantities from served orders today
$itemsSold = 0;
$res = $conn->query("SELECT items FROM orders WHERE status='served' AND DATE(created_at)=CURDATE()");
if($res){
    while($r = $res->fetch_assoc()){
        $itemsStr = $r['items'];
        if(preg_match_all('/x\s*(\d+)/i', $itemsStr, $m)){
            foreach($m[1] as $num) $itemsSold += intval($num);
        } else {
            $parts = array_filter(array_map('trim', explode(',', $itemsStr)));
            $itemsSold += count($parts);
        }
    }
}
$metrics['itemsSoldToday'] = $itemsSold;

$data['metrics'] = $metrics;

echo json_encode($data);
?>
