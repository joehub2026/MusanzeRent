<?php
require_once '../config.php';
require_once '../includes/auth.php';
requireAdmin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id) {
    $stmt = $conn->prepare("DELETE FROM houses WHERE id=?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
}
header('Location: dashboard.php');
exit;