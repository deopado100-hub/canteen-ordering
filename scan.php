<?php
session_start();
// ✅ Staff authentication check
if (!isset($_SESSION['staff_logged_in']) || $_SESSION['staff_logged_in'] !== true) {
  header("Location: staff_login.php");
  exit;
}
include "db.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>QR Code Scanner</title>
  <script src="https://unpkg.com/html5-qrcode"></script>
  <style>
    body { font-family: Arial, sans-serif; background:#f5f5f5; margin:0; padding:0; }
    .container { max-width: 600px; margin: auto; padding: 20px; }
    h2 { text-align:center; margin-bottom:20px; }
    #reader { width:100%; margin:auto; }
    a { display:block; margin-top:20px; text-align:center; }

    /* Modal */
    .modal {
      display: none;
      position: fixed;
      top: 0; left: 0; right: 0; bottom: 0;
      background: rgba(0,0,0,0.6);
      justify-content: center;
      align-items: center;
      z-index: 1000;
    }
    .modal-content {
      background: #fff;
      padding: 20px;
      border-radius: 10px;
      width: 90%;
      max-width: 400px;
      text-align: left;
    }
    .modal h3 { margin-top: 0; }
    button {
      padding: 10px 15px;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      margin-top: 10px;
    }
    .btn-confirm { background: #28a745; color: white; width: 100%; }
    .btn-close { background: #dc3545; color: white; float: right; }
  </style>
</head>
<body>

<div class="container">
  <h2>📷 Scan Student QR Code</h2>
  <label for="cameraSelect" style="display:block;margin-bottom:10px;font-weight:600;">Camera:</label>
  <select id="cameraSelect" style="width:100%;margin-bottom:18px;padding:8px 6px;border-radius:6px;"></select>
  <div id="reader"></div>
  <a href="staff.php">⬅ Back to Dashboard</a>
</div>

<!-- Modal -->
<div id="orderModal" class="modal">
  <div class="modal-content">
    <button class="btn-close" onclick="closeModal()">X</button>
    <h3>Student Order</h3>
    <div id="orderDetails">Loading...</div>
    <button class="btn-confirm" onclick="confirmServed()">✅ Confirm Served</button>
  </div>
</div>

<script>
let html5QrCode;
let currentOrderId = null;
let currentCameraId = null;

// Handle scan success
function onScanSuccess(decodedText, result) {
  console.log("Scanned:", decodedText);
  stopScanner();
  // Call backend with scanned text
  fetch("scan_process.php?code=" + encodeURIComponent(decodedText))
    .then(res => {
      if (!res.ok) {
        throw new Error("HTTP error " + res.status);
      }
      return res.json();
    })
    .then(data => {
      if (data.success) {
        currentOrderId = data.order.id;
        let details = `
          <p><b>Name:</b> ${data.order.student_name}</p>
          <p><b>Section:</b> ${data.order.section}</p>
          <p><b>Items:</b> ${data.order.items}</p>
          <p><b>Total:</b> ₱${data.order.total}</p>
          <p><b>Status:</b> ${data.order.status}</p>
        `;
        document.getElementById("orderDetails").innerHTML = details;
        document.getElementById("orderModal").style.display = "flex";
      } else {
        alert("❌ Order not found or invalid QR code!");
        restartScanner();
      }
    })
    .catch(err => {
      console.error("Fetch error:", err);
      alert("⚠ Error fetching order. Check console.");
      restartScanner();
    });
}

// Handle scan failure (no code detected in frame)
// No longer needed: onScanFailure

function confirmServed() {
  if (!currentOrderId) return;
  fetch("scan_confirm_order.php", {
    method: "POST",
    headers: {"Content-Type": "application/x-www-form-urlencoded"},
    body: "id=" + currentOrderId
  })
  .then(res => res.text())
  .then(msg => {
    alert(msg);
    closeModal();
  });
}

function closeModal() {
  document.getElementById("orderModal").style.display = "none";
  restartScanner();
}


function restartScanner() {
  if (!html5QrCode) {
    html5QrCode = new Html5Qrcode("reader");
  }
  // Clear the reader div (removes old video/canvas)
  document.getElementById("reader").innerHTML = "";
  let cameraId = currentCameraId;
  let config = { fps: 10, qrbox: 250 };
  let startArg = cameraId ? cameraId : { facingMode: "environment" };
  html5QrCode.start(
    startArg,
    config,
    onScanSuccess
  ).catch(err => {
    // If already running, stop and restart
    if (html5QrCode.getState && html5QrCode.getState() !== 0) {
      html5QrCode.stop().then(() => restartScanner());
    } else {
      console.error('Failed to start scanner', err);
    }
  });
}

// Camera selection logic
function initCameraOptions() {
  const select = document.getElementById('cameraSelect');
  select.innerHTML = '<option>Loading cameras...</option>';
  Html5Qrcode.getCameras().then(devices => {
    select.innerHTML = '';
    if (devices && devices.length) {
      devices.forEach((dev, idx) => {
        let opt = document.createElement('option');
        opt.value = dev.id;
        opt.text = dev.label || `Camera ${idx+1}`;
        select.appendChild(opt);
      });
      // Set default camera
      currentCameraId = devices[0].id;
      select.value = currentCameraId;
    } else {
      let opt = document.createElement('option');
      opt.text = 'No camera found';
      select.appendChild(opt);
    }
    restartScanner();
  }).catch(err => {
    select.innerHTML = '<option>Error loading cameras</option>';
    console.error('Camera error:', err);
  });
  select.onchange = function() {
    currentCameraId = this.value;
    restartScanner();
  };
}

function stopScanner() {
  if (html5QrCode && html5QrCode.getState && html5QrCode.getState() !== 0) {
    return html5QrCode.stop().catch(e => console.warn('Stop scanner error', e));
  }
  return Promise.resolve();
}

// Start scanner and camera options on load
initCameraOptions();
</script>

</body>
</html>
