<?php
session_start();
include "db.php";
header('Content-Type: application/json');

try {
    $now = time();
    if (!isset($_SESSION['dashboard_metrics']) || !isset($_SESSION['dashboard_metrics_time']) || $now - $_SESSION['dashboard_metrics_time'] > 120) {
        $totalOrdersToday = 0;
        $totalSalesToday = 0.0;
        $pendingOrders = 0;
        $itemsSoldToday = 0;
        $res = $conn->prepare("SELECT COUNT(*) AS cnt FROM orders WHERE DATE(created_at)=CURDATE()");
        $res->execute();
        $result = $res->get_result();
        if($result){ $r = $result->fetch_assoc(); $totalOrdersToday = intval($r['cnt']); }
        $res = $conn->prepare("SELECT IFNULL(SUM(total),0) AS sumtotal FROM orders WHERE DATE(created_at)=CURDATE()");
        $res->execute();
        $result = $res->get_result();
        if($result){ $r = $result->fetch_assoc(); $totalSalesToday = floatval($r['sumtotal']); }
        $res = $conn->prepare("SELECT COUNT(*) AS cnt FROM orders WHERE status='pending'");
        $res->execute();
        $result = $res->get_result();
        if($result){ $r = $result->fetch_assoc(); $pendingOrders = intval($r['cnt']); }
        $res = $conn->prepare("SELECT items FROM orders WHERE status='served' AND DATE(created_at)=CURDATE()");
        $res->execute();
        $result = $res->get_result();
        if($result){
            while($r = $result->fetch_assoc()){
                $itemsStr = $r['items'];
                if(preg_match_all('/x\s*(\d+)/i', $itemsStr, $m)){
                    foreach($m[1] as $num) $itemsSoldToday += intval($num);
                } else {
                    $parts = array_filter(array_map('trim', explode(',', $itemsStr)));
                    $itemsSoldToday += count($parts);
                }
            }
        }
        $_SESSION['dashboard_metrics'] = [
            'totalOrdersToday' => $totalOrdersToday,
            'totalSalesToday' => $totalSalesToday,
            'pendingOrders' => $pendingOrders,
            'itemsSoldToday' => $itemsSoldToday
        ];
        $_SESSION['dashboard_metrics_time'] = $now;
    } else {
        $m = $_SESSION['dashboard_metrics'];
        $totalOrdersToday = $m['totalOrdersToday'];
        $totalSalesToday = $m['totalSalesToday'];
        $pendingOrders = $m['pendingOrders'];
        $itemsSoldToday = $m['itemsSoldToday'];
    }
    echo json_encode([
        'totalOrdersToday' => $totalOrdersToday,
        'totalSalesToday' => $totalSalesToday,
        'pendingOrders' => $pendingOrders,
        'itemsSoldToday' => $itemsSoldToday
    ]);
} catch (Exception $e) {
    error_log('API error: '. $e->getMessage(), 3, __DIR__.'/error.log');
    echo json_encode(['error' => 'Internal server error']);
}
