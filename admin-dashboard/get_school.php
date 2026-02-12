<?php
session_start();
require '../config/database.php';

if (!isset($_GET['id'])) {
    echo json_encode(['success' => false, 'message' => 'No ID provided']);
    exit;
}

$id = (int)$_GET['id'];
$db = (new Database())->getConnection();

$stmt = $db->prepare("SELECT * FROM schools WHERE id = ?");
$stmt->execute([$id]);
$school = $stmt->fetch(PDO::FETCH_ASSOC);

if ($school) {
    echo json_encode(['success' => true, 'school' => $school]);
} else {
    echo json_encode(['success' => false, 'message' => 'School not found']);
}
?>