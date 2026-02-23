<?php
include "db.php";


session_start();
if (isset($_SESSION['last_page_load']) && time() - $_SESSION['last_page_load'] < 2) {
    usleep(200000); // slow down bots
}
$_SESSION['last_page_load'] = time();


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $section = $_POST['section'];
    $items = $_POST['items'];
    $total = $_POST['total'];
    $itemsJson = isset($_POST['items_json']) ? $_POST['items_json'] : '';

    $decoded = json_decode($itemsJson, true);
    if (!is_array($decoded) || count($decoded) == 0) {
        die("Invalid items.");
    }

    // Only validate items, do not deduct stock here
    // Insert order as pending
    $stmt = $conn->prepare("INSERT INTO orders (student_name, section, items, total, status, items_json) VALUES (?, ?, ?, ?, 'pending', ?)");
    $stmt->bind_param("sssds", $name, $section, $items, $total, $itemsJson);
    $stmt->execute();
    $order_id = $stmt->insert_id;
    $stmt->close();

    // Generate QR code (we encode a short URL to view the order)
    $baseUrl = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://" . $_SERVER['HTTP_HOST'] . dirname($_SERVER['REQUEST_URI']);
    $orderUrl = rtrim($baseUrl, '/') . "/order_view.php?id=" . $order_id;
    $qrData = urlencode($orderUrl);
    $qrUrl = "https://api.qrserver.com/v1/create-qr-code/?data={$qrData}&size=300x300";

    // Estimate pickup: 15 minutes from now
    $pickupTs = time() + (15 * 60);
    $pickupStr = date('Y-m-d H:i', $pickupTs);

    // Render a friendly receipt with QR and actions
    echo '<div style="font-family:Arial, sans-serif;max-width:420px;margin:18px auto;padding:16px;border-radius:12px;background:#fff;box-shadow:0 8px 24px rgba(0,0,0,0.08)">';
        // Render a styled receipt that matches the provided mockup
        echo '<style>
            .so-wrap{font-family:Inter, Poppins, Arial, sans-serif;max-width:420px;margin:14px auto}
            .so-toast{background:#fff;padding:12px 16px;border-radius:10px;box-shadow:0 8px 24px rgba(0,0,0,0.08);margin-bottom:12px;text-align:center}
            .so-toast .title{font-weight:700;color:#111}
            .so-qr-card{background:#fff;border-radius:12px;padding:18px;box-shadow:0 10px 30px rgba(2,6,23,0.08);text-align:center}
            .so-qr{width:220px;height:220px;border-radius:12px;border:8px solid #fafafa;display:inline-block;padding:8px;background:#fff}
            .so-details{background:#fff;margin-top:14px;border-radius:12px;padding:12px;box-shadow:0 6px 18px rgba(2,6,23,0.04)}
            .so-row{display:flex;justify-content:space-between;padding:8px 6px;border-bottom:1px solid #f1f1f1}
            .so-row:last-child{border-bottom:0}
            .so-label{color:#6b7280}
            .so-value{font-weight:700;color:#111}
            .so-actions{display:flex;gap:10px;margin-top:12px}
            .btn{flex:1;padding:10px;border-radius:10px;text-decoration:none;display:inline-block;text-align:center;font-weight:700}
            .btn-save{background:#fff;border:1px solid #e5e7eb;color:#111}
            .btn-share{background:#fff;border:1px solid #e5e7eb;color:#111}
            .btn-view{display:block;margin-top:12px;background:#dc2626;color:#fff;padding:12px;border-radius:12px;text-align:center;text-decoration:none;font-weight:800}
        </style>';

        echo '<div class="so-wrap">';
        echo '<div class="so-toast"><div class="title">Order placed successfully!</div><div style="color:#6b7280;font-size:13px;margin-top:6px">Your QR code is ready for pickup.</div></div>';

        echo '<div class="so-qr-card">';
        echo "<div class=\"so-qr\"><img src=\"{$qrUrl}\" alt=\"QR\" style=\"width:100%;height:100%;object-fit:cover;border-radius:6px\"></div>";
        echo '</div>';

        echo '<div class="so-details">';
        echo '<div style="font-weight:700;margin-bottom:8px">Order Details</div>';
        echo '<div class="so-row"><div class="so-label">Order ID:</div><div class="so-value">ORD-' . date('Y') . '-' . str_pad($order_id,3,'0',STR_PAD_LEFT) . '</div></div>';
        echo '<div class="so-row"><div class="so-label">Student:</div><div class="so-value">' . htmlspecialchars($name) . '</div></div>';
        echo '<div class="so-row"><div class="so-label">Total Amount:</div><div class="so-value">₱' . htmlspecialchars(number_format($total,0)) . '</div></div>';
        echo '<div class="so-row"><div class="so-label">Estimated Pickup:</div><div class="so-value">' . date('h:i A', $pickupTs) . '</div></div>';
        echo '</div>';

        // Actions: Save QR and Share
        echo '<div class="so-actions">';
        echo "<a class=\"btn btn-save\" href=\"{$qrUrl}\" download=\"order_{$order_id}_qr.png\">Save QR</a>";
        echo "<a class=\"btn btn-share\" href=\"#\" onclick=\"(function(){ if(navigator.share){ navigator.share({title:'Order #{$order_id}', text:'Order details', url:location.href}); } else { alert('Share not supported on this device'); } })();return false;\">Share</a>";
        echo '</div>';

        echo "<a class='btn-view' href='order_view.php?id={$order_id}'>View Full Order Details</a>";

        echo '</div>';
}
?>
