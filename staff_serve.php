<?php
include "db.php";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['id'])) {
    $id = intval($_POST['id']);
        // fetch current status (items_json may not exist on older DBs)
        $colRes = $conn->query("SELECT COUNT(*) AS cnt FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='orders' AND COLUMN_NAME='items_json'");
        $hasItemsJson = false;
        if($colRes){ $c = $colRes->fetch_assoc(); $hasItemsJson = intval($c['cnt'])>0; }
        if($hasItemsJson){
            $q = $conn->prepare("SELECT status, items_json FROM orders WHERE id=?");
        } else {
            $q = $conn->prepare("SELECT status, NULL AS items_json FROM orders WHERE id=?");
        }
        $q->bind_param("i", $id);
        $q->execute();
        $res = $q->get_result();
        if($row = $res->fetch_assoc()){
            if(strtolower($row['status']) !== 'served'){
                // decrement stock based on items_json if present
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
                $u = $conn->prepare("UPDATE orders SET status='served' WHERE id=?");
                $u->bind_param("i", $id); $u->execute();
                echo "OK";
            } else {
                echo "ALREADY_SERVED";
            }
        } else {
            echo "NOT_FOUND";
        }
}
?>
