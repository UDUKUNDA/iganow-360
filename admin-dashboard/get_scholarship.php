<?php
session_start();
require '../config/database.php';

if (!isset($_GET['id'])) {
    echo json_encode(['success' => false, 'message' => 'No ID provided']);
    exit;
}

$id = (int)$_GET['id'];
$db = (new Database())->getConnection();

$stmt = $db->prepare("SELECT * FROM scholarships WHERE id = ?");
$stmt->execute([$id]);
$scholarship = $stmt->fetch(PDO::FETCH_ASSOC);

if ($scholarship) {
    echo json_encode(['success' => true, 'scholarship' => $scholarship]);
} else {
    echo json_encode(['success' => false, 'message' => 'Scholarship not found']);
}
?>