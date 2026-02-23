<?php
// staff_serve_order.php: API endpoint for serving an order (AJAX)
header('Content-Type: application/json');
include "db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST" || !isset($_POST['id'])) {
    echo json_encode(['status'=>'ERROR','message'=>'Invalid request']);
    exit;
}
$id = intval($_POST['id']);

// Check if items_json column exists (assume schema is correct, skip check for performance)
$colRes = $conn->query("SELECT COUNT(*) AS cnt FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='orders' AND COLUMN_NAME='items_json'");
$hasItemsJson = false;
if($colRes){ $c = $colRes->fetch_assoc(); $hasItemsJson = intval($c['cnt'])>0; }

$conn->begin_transaction();
try {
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
            $insufficient = [];
            if(!empty($row['items_json'])){
                $decoded = json_decode($row['items_json'], true);
                if(is_array($decoded) && count($decoded)>0){
                    $ids = [];
                    $qtys = [];
                    foreach($decoded as $it){
                        $fid = intval($it['id']); $qty = intval($it['quantity']);
                        if($fid>0 && $qty>0){
                            $ids[] = $fid;
                            $qtys[$fid] = $qty;
                        }
                    }
                    if(count($ids)>0){
                        // Check for insufficient stock in one query
                        $in = implode(',', array_fill(0, count($ids), '?'));
                        $types = str_repeat('i', count($ids));
                        $stmt = $conn->prepare("SELECT id, stock FROM food_menu WHERE id IN ($in)");
                        $stmt->bind_param($types, ...$ids);
                        $stmt->execute();
                        $result = $stmt->get_result();
                        $insufficient = [];
                        while($r = $result->fetch_assoc()){
                            $fid = $r['id'];
                            if($r['stock'] < $qtys[$fid]) $insufficient[] = $fid;
                        }
                        $stmt->close();
                        if(count($insufficient) > 0){
                            $conn->rollback();
                            echo json_encode(['status'=>'INSUFFICIENT_STOCK','id'=>implode(',', $insufficient)]);
                            exit;
                        }
                        // Batch update stock using CASE/WHEN
                        $case = '';
                        foreach($ids as $fid){
                            $case .= "WHEN id=$fid THEN GREATEST(stock-{$qtys[$fid]},0) ";
                        }
                        $idList = implode(',', $ids);
                        $sql = "UPDATE food_menu SET stock = CASE $case ELSE stock END WHERE id IN ($idList)";
                        $conn->query($sql);
                    }
                }
            }
            $u = $conn->prepare("UPDATE orders SET status='served' WHERE id=?");
            $u->bind_param("i", $id); $u->execute();
            $conn->commit();
            echo json_encode(['status'=>'OK']);
            exit;
        } else {
            echo json_encode(['status'=>'ALREADY_SERVED']);
            exit;
        }
    } else {
        echo json_encode(['status'=>'NOT_FOUND']);
        exit;
    }
} catch(Exception $e) {
    $conn->rollback();
    echo json_encode(['status'=>'ERROR','message'=>$e->getMessage()]);
    exit;
}
