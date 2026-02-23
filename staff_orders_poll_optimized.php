<?php
// staff_orders_poll_light.php
session_start();
header('Content-Type: application/json');
include 'db.php';

// --- Get last known max ID from client, or 0 ---
$lastMaxId = isset($_GET['lastMaxId']) ? (int)$_GET['lastMaxId'] : 0;

// --- Pending Orders (new only) ---
$pending = [];
$res = $conn->query("SELECT id, student_name, section, items, total, status, created_at 
                     FROM orders 
                     WHERE status IN ('pending','ready') AND id > $lastMaxId
                     ORDER BY created_at ASC
                     LIMIT 50"); // limit to 50 new orders
if ($res) {
    while ($row = $res->fetch_assoc()) {
        $row['status'] = ucfirst(strtolower($row['status']));
        $pending[] = $row;
    }
}

// --- Completed Orders (served, last 30) - only fetch every 60s? ---
// Optionally, you can skip fetching completed every poll to save queries
$completed = [];
if (!isset($_SESSION['completed_orders_cache_time']) || time() - $_SESSION['completed_orders_cache_time'] > 60) {
    $res = $conn->query("SELECT id, student_name, section, items, total, status, created_at 
                         FROM orders 
                         WHERE status='served' 
                         ORDER BY created_at DESC 
                         LIMIT 30");
    if ($res) {
        while ($row = $res->fetch_assoc()) {
            $row['status'] = ucfirst(strtolower($row['status']));
            $completed[] = $row;
        }
    }
    $_SESSION['completed_orders'] = $completed;
    $_SESSION['completed_orders_cache_time'] = time();
} else {
    $completed = $_SESSION['completed_orders'];
}

// --- Metrics (cached 60s) ---
if (!isset($_SESSION['metrics_cache_time']) || time() - $_SESSION['metrics_cache_time'] > 60) {
    $res = $conn->query("
        SELECT 
            COUNT(*) AS totalOrdersToday,
            IFNULL(SUM(total),0) AS totalSalesToday,
            SUM(status='pending') AS pendingOrders
        FROM orders
        WHERE DATE(created_at)=CURDATE()
    ");
    $metrics = ['totalOrdersToday'=>0,'totalSalesToday'=>0,'pendingOrders'=>0];
    if ($res) $metrics = $res->fetch_assoc();
    $_SESSION['metrics'] = $metrics;
    $_SESSION['metrics_cache_time'] = time();
} else {
    $metrics = $_SESSION['metrics'];
}

// --- Get new max ID from pending orders, or fallback to lastMaxId ---
$maxid = $lastMaxId;
if (!empty($pending)) {
    // Get the highest id from the new pending orders
    $ids = array_column($pending, 'id');
    $maxid = max($ids);
}

// --- Output ---
echo json_encode([
    'maxid' => $maxid,
    'pending' => $pending,
    'completed' => $completed,
    'metrics' => $metrics
]);