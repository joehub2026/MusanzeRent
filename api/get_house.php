<?php
// Return single house details JSON
require_once __DIR__ . '/../config.php';
header('Content-Type: application/json');

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$id) {
    echo json_encode(['success'=>false,'error'=>'Missing id']);
    exit;
}
$stmt = $conn->prepare("SELECT * FROM houses WHERE id = ?");
$stmt->bind_param('i',$id);
$stmt->execute();
$result = $stmt->get_result();
house = $result->fetch_assoc();

if (!$house) {
    echo json_encode(['success'=>false,'error'=>'House not found']);
    exit;
}

echo json_encode(['success'=>true,'data'=>$house]);
