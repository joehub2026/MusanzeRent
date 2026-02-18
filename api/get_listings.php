<?php
// Returns all houses with optional filters, pagination and search
require_once __DIR__ . '/../config.php';
header('Content-Type: application/json');

$whereClauses = [];
$params = [];
$types = '';

if (!empty($_GET['priceMin'])) {
    $whereClauses[] = 'price >= ?';
    $params[] = (int)$_GET['priceMin'];
    $types .= 'i';
}
if (!empty($_GET['priceMax'])) {
    $whereClauses[] = 'price <= ?';
    $params[] = (int)$_GET['priceMax'];
    $types .= 'i';
}
if (!empty($_GET['bedrooms'])) {
    $whereClauses[] = 'bedrooms = ?';
    $params[] = (int)$_GET['bedrooms'];
    $types .= 'i';
}
if (!empty($_GET['sector'])) {
    $whereClauses[] = 'sector = ?';
    $params[] = $_GET['sector'];
    $types .= 's';
}
if (!empty($_GET['search'])) {
    $whereClauses[] = 'sector LIKE ?';
    $params[] = '%' . $conn->real_escape_string($_GET['search']) . '%';
    $types .= 's';
}

// pagination
$page = isset($_GET['page']) ? max(1,(int)$_GET['page']) : 1;
$perPage = isset($_GET['perPage']) ? (int)$_GET['perPage'] : 12;
$offset = ($page - 1) * $perPage;

$sql = 'SELECT SQL_CALC_FOUND_ROWS * FROM houses';
if ($whereClauses) {
    $sql .= ' WHERE ' . implode(' AND ', $whereClauses);
}
$sql .= ' ORDER BY created_at DESC';
$sql .= " LIMIT $perPage OFFSET $offset";

$stmt = $conn->prepare($sql);
if ($params) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();
houses = $result->fetch_all(MYSQLI_ASSOC);

$totalResult = $conn->query('SELECT FOUND_ROWS() as total');
$totalRow = $totalResult->fetch_assoc();

echo json_encode(['success'=>true,'data'=>$houses,'total'=>(int)$totalRow['total'],'page'=>$page,'pages'=>ceil($totalRow['total']/ $perPage)]);
