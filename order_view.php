<?php
include "db.php";

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id === 0) {
    echo "<p>Invalid order id.</p>";
    exit;
}

$stmt = $conn->prepare("SELECT id, student_name, section, items, total, status, created_at FROM orders WHERE id = ? LIMIT 1");
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();
if (!$res || $res->num_rows === 0) {
    echo "<p>Order not found.</p>";
    exit;
}
$order = $res->fetch_assoc();

// Simple view
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Order #<?php echo htmlspecialchars($order['id']); ?></title>
<style>
body{font-family:Arial, sans-serif;background:#f7f7fb;padding:20px}
.card{max-width:700px;margin:18px auto;background:#fff;padding:18px;border-radius:12px;box-shadow:0 10px 30px rgba(0,0,0,0.06)}
h2{margin-top:0;color:#111}
.small{color:#666;font-size:0.95rem}
.btn{display:inline-block;padding:10px 14px;border-radius:8px;color:#fff;text-decoration:none;font-weight:700}
.btn-print{background:#0ea5a4}
</style>
</head>
<body>
<div class="card">
  <h2>Order #<?php echo htmlspecialchars($order['id']); ?></h2>
  <p class="small"><strong>Placed:</strong> <?php echo htmlspecialchars($order['created_at']); ?></p>
  <p><strong>Student:</strong> <?php echo htmlspecialchars($order['student_name']) . ' (' . htmlspecialchars($order['section']) . ')'; ?></p>
  <p><strong>Items:</strong><br><?php echo nl2br(htmlspecialchars($order['items'])); ?></p>
  <p><strong>Total:</strong> ₱<?php echo htmlspecialchars(number_format($order['total'],2)); ?></p>
  <p><strong>Status:</strong> <?php echo htmlspecialchars($order['status']); ?></p>

  <div style="margin-top:12px;display:flex;gap:10px;align-items:center">
    <a class="btn btn-print" href="#" onclick="window.print();return false;">Print / Save as PDF</a>
    <a class="btn" style="background:#2563eb" href="index.php">Back to Menu</a>
  </div>
</div>
</body>
</html>
