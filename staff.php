<?php
session_start();

// ✅ Staff authentication check
if (!isset($_SESSION['staff_logged_in']) || $_SESSION['staff_logged_in'] !== true) {
    header("Location: staff_login.php");
    exit;
}

include "db.php";
if (!isset($_SESSION['food_menu_cache']) || !is_array($_SESSION['food_menu_cache'])) {
  $result = $conn->query("SELECT * FROM food_menu ORDER BY id ASC");
  $_SESSION['food_menu_cache'] = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
}

// small helper to escape output and prevent XSS
function escape($s){
  return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}

// Serve order logic moved to staff_serve_order.php (API endpoint)
?>
<?php
// --- Dashboard metrics ---

// --- Dashboard metrics caching (2 min) ---
$totalOrdersToday = 0;
$totalSalesToday = 0.0;
$pendingOrders = 0;
$itemsSoldToday = 0;
$now = time();
if (!isset($_SESSION['dashboard_metrics']) || !isset($_SESSION['dashboard_metrics_time']) || $now - $_SESSION['dashboard_metrics_time'] > 120) {
    // Recompute metrics
    // Only count non-pending orders for today's summary
    $res = $conn->query("SELECT COUNT(*) AS cnt FROM orders WHERE DATE(created_at)=CURDATE() AND status!='pending'");
    if($res){ $r = $res->fetch_assoc(); $totalOrdersToday = intval($r['cnt']); }
    $res = $conn->query("SELECT IFNULL(SUM(total),0) AS sumtotal FROM orders WHERE DATE(created_at)=CURDATE() AND status!='pending'");
    if($res){ $r = $res->fetch_assoc(); $totalSalesToday = floatval($r['sumtotal']); }
    $res = $conn->query("SELECT COUNT(*) AS cnt FROM orders WHERE status='pending'");
    if($res){ $r = $res->fetch_assoc(); $pendingOrders = intval($r['cnt']); }
    $res = $conn->query("SELECT items FROM orders WHERE status='served' AND DATE(created_at)=CURDATE()");
    $itemsSoldToday = 0;
    if($res){
      while($r = $res->fetch_assoc()){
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



// --- All-time stats caching (20 min) ---
$totalOrdersAll = 0;
$totalSalesAll = 0.0;
$itemsSoldAll = 0;
$popularItems = array();
// --- Schema check: only once per session ---
if (!isset($_SESSION['schema_checked'])) {
  // Check for items_json column
  try {
    $stmt = $conn->prepare("SELECT COUNT(*) AS cnt FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='orders' AND COLUMN_NAME='items_json'");
    $stmt->execute();
    $colRes = $stmt->get_result();
    $_SESSION['has_items_json'] = false;
    if($colRes){ $c = $colRes->fetch_assoc(); $_SESSION['has_items_json'] = intval($c['cnt'])>0; }
    $stmt->close();
  } catch (Exception $e) {
    error_log('DB error: '. $e->getMessage(), 3, __DIR__.'/error.log');
  }
  // Check for order_items table
  try {
    $stmt = $conn->prepare("SELECT COUNT(*) AS cnt FROM INFORMATION_SCHEMA.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='order_items'");
    $stmt->execute();
    $res = $stmt->get_result();
    $_SESSION['has_order_items'] = false;
    if($res){ $r = $res->fetch_assoc(); $_SESSION['has_order_items'] = intval($r['cnt'])>0; }
    $stmt->close();
  } catch (Exception $e) { error_log('DB error: '. $e->getMessage(), 3, __DIR__.'/error.log'); }
  $_SESSION['schema_checked'] = true;
}
$now = time();
if (!isset($_SESSION['alltime_stats']) || !isset($_SESSION['alltime_stats_time']) || $now - $_SESSION['alltime_stats_time'] > 1200) {
    // Compute all-time stats
    $totalOrdersAll = 0;
    $totalSalesAll = 0.0;
    $itemsSoldAll = 0;
    $popularItems = array();
    // Get all orders and sales
    try {
      $stmt = $conn->prepare("SELECT COUNT(*) AS cnt, IFNULL(SUM(total),0) AS sumtotal FROM orders");
      $stmt->execute();
      $res = $stmt->get_result();
      if($res){ $r = $res->fetch_assoc(); $totalOrdersAll = intval($r['cnt']); $totalSalesAll = floatval($r['sumtotal']); }
      $stmt->close();
    } catch (Exception $e) {
      error_log('DB error: '. $e->getMessage(), 3, __DIR__.'/error.log');
    }
    $hasItemsJson = $_SESSION['has_items_json'];
    $hasOrderItems = $_SESSION['has_order_items'];
    $countsById = array();
    $countsByName = array();
    if($hasOrderItems) {
      // Use SQL aggregation for popular items
      try {
        $stmt = $conn->prepare("SELECT item_id, SUM(quantity) AS total_sold FROM order_items GROUP BY item_id ORDER BY total_sold DESC LIMIT 3");
        $stmt->execute();
        $res = $stmt->get_result();
        $topIds = [];
        $countsById = [];
        while($row = $res->fetch_assoc()) {
          $topIds[] = $row['item_id'];
          $countsById[$row['item_id']] = $row['total_sold'];
          $itemsSoldAll += $row['total_sold'];
        }
        $stmt->close();
        if (!empty($topIds)) {
          $placeholders = implode(',', array_fill(0, count($topIds), '?'));
          $stmt = $conn->prepare("SELECT id, name FROM food_menu WHERE id IN ($placeholders)");
          $types = str_repeat('i', count($topIds));
          $stmt->bind_param($types, ...$topIds);
          $stmt->execute();
          $result = $stmt->get_result();
          $namesMap = array();
          while($rr = $result->fetch_assoc()) $namesMap[intval($rr['id'])] = $rr['name'];
          $stmt->close();
          foreach($topIds as $tid){
            $popularItems[] = array('name' => escape($namesMap[$tid] ?? ('#'.$tid)), 'qty' => $countsById[$tid]);
          }
        }
      } catch (Exception $e) { error_log('DB error: '. $e->getMessage(), 3, __DIR__.'/error.log'); }
    } else if($hasItemsJson){
      // ...existing code for items_json...
      try {
        $stmt = $conn->prepare("SELECT items_json FROM orders WHERE status='served'");
        $stmt->execute();
        $res = $stmt->get_result();
        if($res){
          while($r = $res->fetch_assoc()){
            $decoded = json_decode($r['items_json'], true);
            if(is_array($decoded)){
              foreach($decoded as $it){
                $fid = intval($it['id'] ?? 0);
                $qty = intval($it['quantity'] ?? 0);
                if($qty>0) $itemsSoldAll += $qty;
                if($fid>0 && $qty>0) $countsById[$fid] = ($countsById[$fid] ?? 0) + $qty;
              }
            }
          }
        }
        $stmt->close();
      } catch (Exception $e) {
        error_log('DB error: '. $e->getMessage(), 3, __DIR__.'/error.log');
      }
      if(!empty($countsById)){
        arsort($countsById);
        $topIds = array_slice(array_keys($countsById), 0, 3);
        if (!empty($topIds)) {
          try {
            $placeholders = implode(',', array_fill(0, count($topIds), '?'));
            $stmt = $conn->prepare("SELECT id, name FROM food_menu WHERE id IN ($placeholders)");
            $types = str_repeat('i', count($topIds));
            $stmt->bind_param($types, ...$topIds);
            $stmt->execute();
            $result = $stmt->get_result();
            $namesMap = array();
            while($rr = $result->fetch_assoc()) $namesMap[intval($rr['id'])] = $rr['name'];
            $stmt->close();
            foreach($topIds as $tid){
              $popularItems[] = array('name' => escape($namesMap[$tid] ?? ('#'.$tid)), 'qty' => $countsById[$tid]);
            }
          } catch (Exception $e) {
            error_log('DB error: '. $e->getMessage(), 3, __DIR__.'/error.log');
          }
        }
      }
    } else {
      try {
        $stmt = $conn->prepare("SELECT items FROM orders WHERE status='served'");
        $stmt->execute();
        $res = $stmt->get_result();
        if($res){
          while($r = $res->fetch_assoc()){
            $itemsStr = $r['items'];
            if(preg_match_all('/([^,x]+)x\s*(\d+)/i', $itemsStr, $m, PREG_SET_ORDER)){
              foreach($m as $mrow){
                $nm = trim($mrow[1]); $qty = intval($mrow[2]);
                if($qty>0){ $itemsSoldAll += $qty; $countsByName[$nm] = ($countsByName[$nm] ?? 0) + $qty; }
              }
            } else {
              $parts = array_filter(array_map('trim', explode(',', $itemsStr)));
              foreach($parts as $p){ $itemsSoldAll += 1; $countsByName[$p] = ($countsByName[$p] ?? 0) + 1; }
            }
          }
        }
        $stmt->close();
      } catch (Exception $e) {
        error_log('DB error: '. $e->getMessage(), 3, __DIR__.'/error.log');
      }
      if(!empty($countsByName)){
        arsort($countsByName);
        $top = array_slice($countsByName, 0, 3, true);
        foreach($top as $nm => $qnty) $popularItems[] = array('name' => escape($nm), 'qty' => $qnty);
      }
    }
    $_SESSION['alltime_stats'] = [
        'totalOrdersAll' => $totalOrdersAll,
        'totalSalesAll' => $totalSalesAll,
        'itemsSoldAll' => $itemsSoldAll,
        'popularItems' => $popularItems
    ];
    $_SESSION['alltime_stats_time'] = $now;
} else {
    $ats = $_SESSION['alltime_stats'];
    $totalOrdersAll = $ats['totalOrdersAll'];
    $totalSalesAll = $ats['totalSalesAll'];
    $itemsSoldAll = $ats['itemsSoldAll'];
    $popularItems = $ats['popularItems'];
}

// determine if orders store structured items (items_json)
// ...removed duplicate all-time stats and INFORMATION_SCHEMA queries...
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Staff Dashboard</title>
 <style>
:root {
  --bg: #ffffff;
  --sidebar: #f7f7f7ff;
  --panel: #ffffffff;
  --muted: #000000;
  --accent: #000000;
  --card: #ffffff;
  --glass: rgba(0,0,0,0.04);
}

/* Reset / base */
html, body {
  height: 100%;
  margin: 0;
  font-family: Arial, Helvetica, sans-serif;
  background: var(--bg);
  color: #111827;
}

/* App layout */
.app-layout {
  display: flex;
  min-height: 100vh;
  position: relative;
  z-index: 1;
}

/* Centered watermark logo (subtle) */
.app-layout::before {
  content: '';
  position: fixed;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
  width: 200px;
  height: 200px;
  background-image: url('images/smhs.png');
  background-size: contain;
  background-repeat: no-repeat;
  background-position: center;
  opacity: 0.48; /* more visible watermark */
  pointer-events: none;
  z-index: 0;
}

/* Sidebar */
.sidebar {
  width: 220px;
  background: var(--sidebar);
  padding: 20px 12px;
  border-right: 1px solid #eef2f7;
  position: relative;
  z-index: 2;
}
.brand {
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 8px 12px;
  margin-bottom: 18px;
}
.brand img.logo {
  width: 36px;
  height: 36px;
  border-radius: 8px;
  object-fit: cover;
}
.brand h1 {
  font-size: 16px;
  margin: 0;
  color: #111827;
}
.nav {
  margin-top: 8px;
}
.nav a {
  display: flex;
  align-items: center;
  gap: 12px;
  padding: 10px 12px;
  margin: 6px 0;
  border-radius: 8px;
  color: var(--muted);
  text-decoration: none;
}
.nav a:hover {
  background: #f8fafc;
  color: #111827;
}
.nav a.active {
  background: #f1f5f9;
  color: #111827;
  font-weight: 600;
}
.nav .icon {
  width: 18px;
  text-align: center;
  opacity: 0.9;
}

/* Main area */
.main {
  flex: 1;
  display: flex;
  flex-direction: column;
  position: relative;
  z-index: 2;
}
.topbar {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 18px 24px;
  background: transparent;
}
.topbar .title {
  font-size: 18px;
  font-weight: 600;
  color: #111827;
}
.topbar .actions {
  display: flex;
  gap: 12px;
  align-items: center;
}
.btn {
  background: #111827;
  color: #ffffff;
  padding: 8px 12px;
  border-radius: 8px;
  border: 2px solid transparent;
  cursor: pointer;
}
.avatar {
  width: 36px;
  height: 36px;
  border-radius: 50%;
  background: #f3f4f6;
  display: inline-block;
}

.container {
  max-width: 1100px;
  margin: 18px auto;
  padding: 0 20px 40px;
}


 .glass-card {
  background: rgba(255,255,255,0.12); /* transparent for logo visibility */
  border-radius: 12px;
  padding: 12px;
  border: 2px solid #111827; /* solid black border */
  position: relative;
  z-index: 1; /* above watermark */
  box-shadow: 0 2px 12px rgba(0,0,0,0.06);
}

/* Table */
.table-container {
  background: rgba(255,255,255,0.18);
  border: 1px solid #111827;
  max-height: none;
  overflow-y: auto;
  border-radius: 12px;
}

table {
  width: 100%;
  border-collapse: collapse;
  color: #111827;
}
th, td {
  border-bottom: 1px solid #eaf5ff;
  padding: 10px 8px;
  text-align: left;
}
th {
  color: var(--muted);
  font-size: 13px;
}
button {
  padding: 6px 10px;
  border: none;
  border-radius: 6px;
  cursor: pointer;
}
.btn-complete {
  background: #111827;
  color: white;
}
.btn-soldout {
  background: #ef4444;
  color: white;
}
.btn-available {
  background: #10b981;
  color: white;
}
.btn-logout {
  background: transparent;
  color: #111827;
  padding: 8px 12px;
  border-radius: 8px;
  text-decoration: none;
  border: 1px solid #eef2f6;
}

/* Status labels */
.status-pending {
  color: #b91c1c;
  background: transparent;
  border: 1px solid #fdecea;
  padding: 6px 10px;
  border-radius: 8px;
  font-weight: 600;
}
.status-ready {
  color: #b45309;
  background: transparent;
  border: 1px solid #fff4e6;
  padding: 6px 10px;
  border-radius: 8px;
  font-weight: 600;
}
.status-served {
  color: #065f46;
  background: transparent;
  border: 1px solid #e6f6ef;
  padding: 6px 10px;
  border-radius: 8px;
  font-weight: 600;
}

@media (max-width: 900px) {
  .sidebar { display: none; }
  .container { padding: 12px; }
}


#menuSection > .section {
  padding: 0;
  margin: 0;
  border: none;
}



</style>

</head>
<body>

<div class="app-layout">
  <aside class="sidebar">
    <div class="brand"><img src="images/smhs.png" alt="SMHS" class="logo"><h1>Canteen HQ</h1></div>
    <nav class="nav">
      <a href="#" class="active" data-target="dashboard"><span class="icon">📊</span>Reports</a>
      <a href="#" data-target="orders"><span class="icon">📋</span>Orders</a>
      <a href="#" data-target="history"><span class="icon">🕘</span>Order History</a>
      <a href="#" data-target="menu"><span class="icon">🍔</span>Food Management</a>
      <a href="#" data-target="scanner"><span class="icon">📷</span>Scanner</a>
      <a href="staff_logout.php" class="btn-logout" style="display:inline-flex;align-items:center;gap:8px;margin-top:18px;">Logout</a>
    </nav>
  </aside>
  <main class="main">
    <div class="topbar">
      <div class="title">Staff Dashboard</div>
      <div class="actions">
        <button class="btn" onclick="location.href='scan.php'">Open Scanner</button>
        <div class="avatar"></div>
      </div>
    </div>


  <div class="container">
  <h2 id="pageTitle">Reports</h2>

<!-- DASHBOARD SECTION -->
<div id="dashboardSection" class="section">
  <h3>📊 Today's Summary</h3>
  <div style="display:flex;gap:12px;flex-wrap:wrap;margin-top:12px;">
    <div class="glass-card" style="flex:1;min-width:160px;padding:12px;">
      <div style="color:#111827;font-weight:600">🧾 Total Orders Today</div>
      <div id="metric-total-orders" style="font-size:20px;font-weight:800;margin-top:6px">
        <?php echo escape($totalOrdersToday); ?>
      </div>
    </div>


    <div class="glass-card" style="flex:1;min-width:160px;padding:12px;">
      <div style="color:#111827;font-weight:600">💰 Total Sales Today</div>
      <div id="metric-total-sales" style="font-size:20px;font-weight:800;margin-top:6px">
        ₱<?php echo escape(number_format($totalSalesToday,0)); ?>
      </div>
    </div>

    <div class="glass-card" style="flex:1;min-width:160px;padding:12px;">
      <div style="color:#111827;font-weight:600">⏳ Pending Orders</div>
      <div id="metric-pending-orders" style="font-size:20px;font-weight:800;margin-top:6px">
        <?php echo escape($pendingOrders); ?>
      </div>
    </div>
  </div>

  <!-- TOTAL SUMMARY & POPULAR ITEMS (inside dashboard) -->
  <h3 style="margin-top:18px">📚 Total Summary (All-time)</h3>
  <div style="display:flex;gap:12px;flex-wrap:wrap;margin-top:12px;">
    <div class="glass-card" style="flex:1;min-width:200px;padding:12px;">
      <div style="color:#111827;font-weight:600">🧾 Total Orders</div>
      <div style="font-size:20px;font-weight:800;margin-top:6px"><?php echo escape($totalOrdersAll); ?></div>
    </div>
    <div class="glass-card" style="flex:1;min-width:200px;padding:12px;">
      <div style="color:#111827;font-weight:600">🍔 Total Items Sold</div>
      <div style="font-size:20px;font-weight:800;margin-top:6px"><?php echo escape($itemsSoldAll); ?></div>
    </div>
    <div class="glass-card" style="flex:1;min-width:200px;padding:12px;">
      <div style="color:#111827;font-weight:600">💰 Total Sales</div>
      <div style="font-size:20px;font-weight:800;margin-top:6px">₱<?php echo escape(number_format($totalSalesAll,0)); ?></div>
    </div>
  </div>

  <h3 style="margin-top:18px">🏆 Popular Items (Top 3)</h3>
  <div style="margin-top:8px;">
    <?php if(empty($popularItems)){ echo "<div class='glass-card'>No data yet</div>"; } else { ?>
      <div class="glass-card">
        <ol style="margin:0 0 0 18px;padding:8px 0;">
          <?php foreach($popularItems as $it){ ?>
            <li style="margin:6px 0;"><strong><?php echo escape($it['name']); ?></strong> — <?php echo escape(intval($it['qty'])); ?> sold</li>
          <?php } ?>
        </ol>
      </div>
    <?php } ?>
  </div>
</div>


  <!-- ORDERS SECTION -->
  <div id="ordersSection" class="section" style="display:none;">
    <h3>📋 Pending Orders</h3>

    <div class="table-container" style="max-height:400px;overflow:auto;">
      <div id="pendingOrders">Loading pending orders...</div>
    </div>

    <h3>✅ Completed Orders</h3>

    <div class="table-container" style="max-height:400px;overflow:auto;">
      <div id="completedOrders">Loading completed orders...</div>
    </div>
  </div>

  <!-- ORDER HISTORY SECTION -->
  <div id="historySection" class="section" style="display:none;">
    <h3>🗂️ Order History</h3>
    <div style="display:flex;gap:8px;flex-wrap:wrap;align-items:center;margin-bottom:12px;">
      <label style="font-weight:600;">From: <input id="history-from" type="date" style="margin-left:6px;padding:6px;border-radius:6px;border:1px solid #ccc;"></label>
      <label style="font-weight:600;">To: <input id="history-to" type="date" style="margin-left:6px;padding:6px;border-radius:6px;border:1px solid #ccc;"></label>
      <input id="history-search" type="search" placeholder="Search Order ID, student name, section" style="flex:1;min-width:220px;padding:8px;border-radius:6px;border:1px solid #ccc;">
      <button id="history-apply" class="btn" style="background:#111827;color:#fff;">Filter</button>
      <button id="history-clear" class="btn" style="background:#6b7280;color:#fff;">Clear</button>
    </div>


    <div class="table-container" style="max-height:400px;overflow:auto;">
      <div id="orderHistoryResults">Loading order history...</div>
    </div>
  </div>

  <!-- MENU SECTION -->
  <div id="menuSection" class="section" style="display:none;">
    <div class="section" id="menu">
      <h3>🍔 Food List</h3>
      <div class="table-container" style="max-height:400px;overflow:auto;">
        <table>
          <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Price</th>
            <th>Stock</th>
            <th>Status</th>
            <th>Category</th>
            <th>Action</th>
          </tr>
          <?php
          // Always fetch fresh menu data for Food List to ensure status is up to date
          $menuRows = [];
          $result = $conn->query("SELECT * FROM food_menu ORDER BY id ASC");
          if ($result) {
            $menuRows = $result->fetch_all(MYSQLI_ASSOC);
          }
          foreach ($menuRows as $row) {
            $toggleBtn = ($row['status'] == 'available') 
              ? "<form method='POST' action='staff_toggle_menu.php' style='display:inline;'>
                   <input type='hidden' name='id' value='{$row['id']}'>
                   <button class='btn-soldout'>Mark Sold Out</button>
                 </form>"
              : "<form method='POST' action='staff_toggle_menu.php' style='display:inline;'>
                   <input type='hidden' name='id' value='{$row['id']}'>
                   <button class='btn-available'>Mark Available</button>
                 </form>";

            $stockVal = isset($row['stock']) ? intval($row['stock']) : 0;
            $displayStatus = ($stockVal <= 0) ? 'sold out' : $row['status'];

            echo "
            <tr>
              <td>" . escape($row['id']) . "</td>
              <td>" . escape($row['name']) . "</td>
              <td>₱" . escape($row['price']) . "</td>
              <td>" . escape($stockVal) . "</td>
              <td>" . escape($displayStatus) . "</td>
              <td>" . escape($row['category'] === 'Desserts' ? 'Biscuit' : $row['category']) . "</td>
              <td>
                $toggleBtn
                <form method='GET' action='staff_edit_food.php' style='display:inline;'>
                  <input type='hidden' name='id' value='" . escape($row['id']) . "'/>
                  <button style='background:#007bff; color:white; border:none; border-radius:6px; padding:5px 10px;'>Edit</button>
                </form>
                <form method='POST' action='staff_delete_food.php' style='display:inline;' onsubmit='return confirm(\"Delete this food?\");'>
                  <input type='hidden' name='id' value='" . escape($row['id']) . "'/>
                  <button style='background:#dc3545; color:white; border:none; border-radius:6px; padding:5px 10px;'>Delete</button>
                </form>
              </td>
            </tr>";
          }
          ?>
        </table>
      </div>
    </div>

    <!-- ADD FOOD -->
    <div class="section" id="addFood">
      <h3>➕ Add New Food</h3>
      <form method="POST" action="staff_add_food.php" enctype="multipart/form-data">
        <input type="text" name="name" placeholder="Food Name" required 
               style="padding:8px; margin:5px; border-radius:6px; border:1px solid #ccc;">
        <input type="number" name="price" placeholder="Price" required 
               style="padding:8px; margin:5px; border-radius:6px; border:1px solid #ccc;">
        <select name="status" style="padding:8px; margin:5px; border-radius:6px; border:1px solid #ccc;">
          <option value="available">Available</option>
          <option value="sold out">Sold Out</option>
        </select>
        <select name="category" required 
                style="padding:8px; margin:5px; border-radius:6px; border:1px solid #ccc;">
          <option value="Snacks">Snacks</option>
          <option value="Drinks">Drinks</option>
          <option value="Meals">Meals</option>
          <option value="Biscuit">Biscuit</option>
        </select>
        <input type="file" name="image" accept="image/*" required>
        <input type="number" name="stock" placeholder="Stock (e.g. 10)" value="0" required 
               style="padding:8px; margin:5px; border-radius:6px; border:1px solid #ccc;">
        <button type="submit" style="padding:10px 15px; border:none; border-radius:8px; background:#28a745; color:white; font-weight:bold; cursor:pointer;">
          Add Food
        </button>
      </form>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', ()=> {
  // Section navigation and polling logic
  // --- Polling logic and helpers in global scope ---
  let ordersPoller = null;
  function showSection(name) {
    const sections = {
      dashboard: document.getElementById('dashboardSection'),
      orders: document.getElementById('ordersSection'),
      menu: document.getElementById('menuSection'),
      history: document.getElementById('historySection')
    };
    // Hide all
    Object.values(sections).forEach(s => { if(s) s.style.display = 'none'; });
    // Show selected
    if(sections[name]) sections[name].style.display = '';
    // Polling for orders
    if(name === 'orders') startOrderPolling();
    else stopOrderPolling();
    // Update nav active
    document.querySelectorAll('.nav a[data-target]').forEach(a => {
      if(a.dataset.target === name) a.classList.add('active');
      else a.classList.remove('active');
    });
    // Update page title
    const titleEl = document.getElementById('pageTitle');
    if(titleEl){
      if(name === 'dashboard') titleEl.textContent = 'Reports';
      else if(name === 'orders') titleEl.textContent = 'Orders';
      else if(name === 'history') titleEl.textContent = 'Order History';
      else titleEl.textContent = 'Food Management';
    }
    // Load history if needed
    if(name === 'history' && typeof loadOrderHistory === 'function') loadOrderHistory();
  }

  // Wire up nav
  document.querySelectorAll('.nav a[data-target]').forEach(a => {
    a.addEventListener('click', (e)=>{
      e.preventDefault();
      const target = a.getAttribute('data-target');
      if(target === 'scanner'){ openScannerModal(); return; }
      showSection(target);
    });
  });
  // Show dashboard by default
  showSection('dashboard');
  const links = document.querySelectorAll('.nav a[data-target]');
  const sections = {
    dashboard: document.getElementById('dashboardSection'),
    orders: document.getElementById('ordersSection'),
    menu: document.getElementById('menuSection'),
    history: document.getElementById('historySection')
  };





  
  // Serve Order (AJAX)
  function serveOrder(orderId, btnElem) {
    const btn = btnElem || document.querySelector('[data-id="'+orderId+'"].btn-complete');
    if(btn){ btn.disabled = true; btn.textContent = 'Serving...'; }
    fetch('staff_serve_order.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      body: 'id=' + encodeURIComponent(orderId)
    })
    .then(res => res.text())
    .then(txt => {
      if(typeof txt === 'string' && txt.indexOf('OK') !== -1){
        // No manual reload; UI will update via polling
      } else {
        alert('Failed to serve order: ' + txt);
        if(btn){ btn.disabled = false; btn.textContent = 'Serve'; }
      }
    })
    .catch(err => {
      console.error('Error serving order:', err);
      if(btn){ btn.disabled = false; btn.textContent = 'Serve'; }
    });
  }
  async function loadOrders(){
    try {
      const res = await fetch("staff_orders_poll_optimized.php");
      if (!res.ok) {
        console.error('Polling error: HTTP', res.status);
        return;
      }
      let data;
      try {
        data = await res.json();
      } catch (jsonErr) {
        console.error('Polling error: Invalid JSON', jsonErr);
        return;
      }
      // Update pending orders
      if (data.pending) {
        let pendingHTML = "<table><tr><th>ID</th><th>Student</th><th>Section</th><th>Items</th><th>Total</th><th>Status</th><th>Action</th></tr>";
        data.pending.forEach(row => {
          let statusHTML = "";
          if (row.status === "Pending") statusHTML = `<span class='status-pending'>Pending</span>`;
          else if (row.status === "Ready") statusHTML = `<span class='status-ready'>Ready</span>`;
          else if (row.status === "Served") statusHTML = `<span class='status-served'>Served</span>`;
          pendingHTML += `
            <tr>
              <td>${row.id}</td>
              <td>${row.student_name}</td>
              <td>${row.section}</td>
              <td>${row.items}</td>
              <td>₱${row.total}</td>
              <td>${statusHTML}</td>
              <td>
                  <button class="btn-complete" data-id="${row.id}">Serve</button>
                  <button class="btn-delete" data-id="${row.id}" style="background:#dc3545;color:#fff;border:none;border-radius:6px;padding:6px 10px;margin-left:6px;">Delete (Absent)</button>
              </td>
            </tr>`;
        });
        pendingHTML += "</table>";
        const el = document.getElementById('pendingOrders');
        if (el) el.innerHTML = pendingHTML;
      }
      // Update metrics
      if (data.metrics) {
        document.getElementById('metric-total-orders').textContent = data.metrics.totalOrdersToday || 0;
        document.getElementById('metric-total-sales').textContent = '₱' + (data.metrics.totalSalesToday ? Number(data.metrics.totalSalesToday).toFixed(0) : '0');
        document.getElementById('metric-pending-orders').textContent = data.metrics.pendingOrders || 0;
      }
      // Update completed orders
      if (data.completed) {
        let completedHTML = "<table><tr><th>ID</th><th>Student</th><th>Section</th><th>Items</th><th>Total</th><th>Status</th><th>Completed At</th></tr>";
        data.completed.forEach(row => {
          let statusHTML = "";
          if (row.status === "Pending") statusHTML = `<span class='status-pending'>Pending</span>`;
          else if (row.status === "Ready") statusHTML = `<span class='status-ready'>Ready</span>`;
          else if (row.status === "Served") statusHTML = `<span class='status-served'>Served</span>`;
          completedHTML += `
            <tr>
              <td>${row.id}</td>
              <td>${row.student_name}</td>
              <td>${row.section}</td>
              <td>${row.items}</td>
              <td>₱${row.total}</td>
              <td>${statusHTML}</td>
              <td>${row.created_at}</td>
            </tr>`;
        });
        completedHTML += "</table>";
        const el = document.getElementById('completedOrders');
        if (el) el.innerHTML = completedHTML;
      }
    } catch (err) {
      console.error('Polling error:', err);
    }
  }


function startOrderPolling(){
  if(ordersPoller) return;
  loadOrders();
  ordersPoller = setInterval(loadOrders, 45000);
}

function stopOrderPolling(){
  if(ordersPoller){
    clearInterval(ordersPoller);
    ordersPoller = null;
  }
}

  // Event delegation for Serve and Delete buttons (handles dynamic content)
  document.addEventListener('click', function(ev){
    let btn = null;
    let isDelete = false;
    try {
      if (ev.target && typeof ev.target.closest === 'function') {
        btn = ev.target.closest('.btn-complete, .btn-delete');
        if(btn && btn.classList.contains('btn-delete')) isDelete = true;
      }
    } catch(e){ btn = null; }
    if(!btn){
      // fallback: if clicking inside the button child
      let p = ev.target;
      while(p && p !== document.body){ if(p.classList && (p.classList.contains('btn-complete') || p.classList.contains('btn-delete'))){ isDelete = p.classList.contains('btn-delete'); btn = p; break; } p = p.parentElement; }
    }
    if(!btn) return;
    const id = btn.getAttribute('data-id') || btn.dataset.id;
    if(!id) return;
    if(isDelete){
      if(!confirm('Delete this pending order? This cannot be undone.')) return;
      deleteOrder(id, btn);
      // No page reload, UI will update via polling
      return;
    }
    console.log('Serve button clicked, id=', id, 'button=', btn);
    if(id) serveOrder(id, btn);
  });
});



// Delete Order (Absent) without leaving page
function deleteOrder(orderId, btnElem){
  const btn = btnElem || document.querySelector('[data-id="'+orderId+'"]');
  if(btn){ btn.disabled = true; btn.textContent = 'Deleting...'; }

  fetch('staff_delete_order.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
    body: 'id=' + encodeURIComponent(orderId)
  })
  .then(res => res.text())
  .then(txt => {
    if(typeof txt === 'string' && txt.indexOf('OK') !== -1){
      // No manual reload; UI will update via polling
    } else {
      alert('Failed to delete order: ' + txt);
      if(btn){ btn.disabled = false; btn.textContent = 'Delete (Absent)'; }
    }
  })
  .catch(err => {
    console.error('Error deleting order:', err);
    if(btn){ btn.disabled = false; btn.textContent = 'Delete (Absent)'; }
  });
}



// Load Order History (fetch completed/served orders and apply filters/search)
function loadOrderHistory(){
  const out = document.getElementById('orderHistoryResults');
  if(!out) return;
  out.innerHTML = 'Loading...';
  fetch('staff_orders_completed.php')
    .then(res => res.json())
    .then(data => {
      let rows = data.completed || [];
      const from = document.getElementById('history-from').value;
      const to = document.getElementById('history-to').value;
      const q = (document.getElementById('history-search').value || '').trim().toLowerCase();

      const filtered = rows.filter(row => {
        try{
          const created = new Date(row.created_at);
          if(from){
            const f = new Date(from + 'T00:00:00');
            if(created < f) return false;
          }
          if(to){
            const t = new Date(to + 'T23:59:59.999');
            if(created > t) return false;
          }
          if(q){
            if(row.id && row.id.toString().toLowerCase().indexOf(q)!==-1) return true;
            if(row.student_name && row.student_name.toLowerCase().indexOf(q)!==-1) return true;
            if(row.section && row.section.toLowerCase().indexOf(q)!==-1) return true;
            return false;
          }
          return true;
        }catch(e){ return false; }
      });

      if(filtered.length === 0){
        out.innerHTML = "<div class='glass-card'>No orders found for the selected criteria.</div>";
        return;
      }

      let html = '<table><tr><th>ID</th><th>Student</th><th>Section</th><th>Items</th><th>Total</th><th>Status</th><th>Created At</th></tr>';
      filtered.forEach(row => {
        let statusHTML = '';
        if(row.status === 'Pending') statusHTML = `<span class='status-pending'>Pending</span>`;
        else if(row.status === 'Ready') statusHTML = `<span class='status-ready'>Ready</span>`;
        else if(row.status === 'Served') statusHTML = `<span class='status-served'>Served</span>`;
        html += `\
          <tr>\
            <td>${row.id}</td>\
            <td>${row.student_name}</td>\
            <td>${row.section}</td>\
            <td>${row.items}</td>\
            <td>₱${row.total}</td>\
            <td>${statusHTML}</td>\
            <td>${row.created_at}</td>\
          </tr>`;
      });
      html += '</table>';
      out.innerHTML = html;
    })
    .catch(err => { console.error('Error loading history', err); out.innerHTML = "<div class='glass-card'>Failed to load order history.</div>"; });
}

// Wire up history filter controls
document.addEventListener('DOMContentLoaded', ()=>{
  const applyBtn = document.getElementById('history-apply');
  const clearBtn = document.getElementById('history-clear');
  const searchInput = document.getElementById('history-search');
  if(applyBtn) applyBtn.addEventListener('click', loadOrderHistory);
  if(clearBtn) clearBtn.addEventListener('click', ()=>{
    const f = document.getElementById('history-from'); if(f) f.value = '';
    const t = document.getElementById('history-to'); if(t) t.value = '';
    const s = document.getElementById('history-search'); if(s) s.value = '';
    loadOrderHistory();
  });
  if(searchInput) searchInput.addEventListener('keypress', function(e){ if(e.key === 'Enter'){ e.preventDefault(); loadOrderHistory(); } });

  // Only refresh dashboard metrics when dashboard is shown
  const dashboardLink = document.querySelector('.nav a[data-target="dashboard"]');
  if(dashboardLink){
    dashboardLink.addEventListener('click', function(){
      // Clear metrics cache to force refresh
      fetch(window.location.pathname + '?clear_metrics=1').then(()=>{
       // Metrics will update automatically via polling when orders tab is active

      });
    });
  }
});
// Clear dashboard metrics cache if requested (PHP only)
<?php
if (isset($_GET['clear_metrics']) && $_GET['clear_metrics']) {
  unset($_SESSION['dashboard_metrics']);
  unset($_SESSION['dashboard_metrics_time']);
  header('Location: staff.php');
  exit;
}


?>
</script>

    </div>
  </main>
</div>

<!-- Scanner modal (iframe) -->
<div id="scannerModal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.5);align-items:center;justify-content:center;z-index:9999;">
  <div style="width:900px;max-width:95%;height:80%;background:#fff;border-radius:10px;overflow:hidden;box-shadow:0 10px 30px rgba(0,0,0,0.4);">
    <div style="display:flex;justify-content:space-between;align-items:center;padding:10px 12px;border-bottom:1px solid #eee;background:#fafafa;">
      <strong style="color:#111">Scanner</strong>
      <button onclick="closeScannerModal()" style="background:#111;color:#fff;border:none;padding:6px 10px;border-radius:6px;cursor:pointer">Close</button>
    </div>
    <iframe src="" style="width:100%;height:calc(100% - 48px);border:0;"></iframe>
  </div>
</div>

</body>
</html>
