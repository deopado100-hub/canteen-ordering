<?php
include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = intval($_POST['id']);
    // fetch order (items_json may not exist on older DBs)
    $colRes = $conn->query("SELECT COUNT(*) AS cnt FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='orders' AND COLUMN_NAME='items_json'");
    $hasItemsJson = false;
    if($colRes){ $c = $colRes->fetch_assoc(); $hasItemsJson = intval($c['cnt'])>0; }
    if($hasItemsJson){
        $res = $conn->query("SELECT status, items_json FROM orders WHERE id={$id}");
    } else {
        $res = $conn->query("SELECT status, NULL AS items_json FROM orders WHERE id={$id}");
    }
    if($res && $row = $res->fetch_assoc()){
        if(strtolower($row['status']) !== 'served'){
            if(!empty($row['items_json'])){
                $decoded = json_decode($row['items_json'], true);
                if(is_array($decoded) && count($decoded)>0){
                    $updateStmt = $conn->prepare("UPDATE food_menu SET stock = GREATEST(stock - ?, 0) WHERE id = ?");
                    foreach($decoded as $it){
                        $fid = intval($it['id']); $qty = intval($it['quantity']);
                        if($fid>0 && $qty>0){ $updateStmt->bind_param("ii", $qty, $fid); $updateStmt->execute(); }
                    }
                    if($updateStmt) $updateStmt->close();
                }
            }
            $sql = "UPDATE orders SET status='served' WHERE id={$id}";
            if ($conn->query($sql) === TRUE) {
                echo "<p style='color:green;'>✅ Order marked as served</p>";
            } else {
                echo "Error: " . $conn->error;
            }
        } else {
            echo "<p style='color:green;'>✅ Order already served</p>";
        }
    } else {
        echo "<p style='color:red;'>Order not found</p>";
    }
}
?>
