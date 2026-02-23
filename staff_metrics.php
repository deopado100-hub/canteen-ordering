<?php
// staff_metrics.php
// Returns only dashboard metrics (cached)
session_start();
if (!isset($_SESSION['staff_logged_in']) || $_SESSION['staff_logged_in'] !== true) {
    http_response_code(403);
    echo json_encode(['error' => 'Not authenticated']);
    exit;
}
header('Content-Type: application/json');

if (isset($_SESSION['dashboard_metrics'])) {
    echo json_encode($_SESSION['dashboard_metrics']);
} else {
    // fallback: return zeros if not yet computed
    echo json_encode([
        'totalOrdersToday' => 0,
        'totalSalesToday' => 0,
        'pendingOrders' => 0,
        'itemsSoldToday' => 0
    ]);
}
