<?php
// Returns latest N houses as JSON
require_once __DIR__ . '/../config.php';
header('Content-Type: application/json');

$limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 6;
$stmt = $conn->prepare("SELECT id, title, price, sector, bedrooms, image1 FROM houses ORDER BY created_at DESC LIMIT ?");
$stmt->bind_param('i',$limit);
$stmt->execute();
$result = $stmt->get_result();
$houses = $result->fetch_all(MYSQLI_ASSOC);

echo json_encode(['success'=>true,'data'=>$houses]);
