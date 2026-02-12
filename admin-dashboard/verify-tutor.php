<?php
header('Content-Type: application/json');

// Load config and database
require '../config/database.php';

$db = (new Database())->getConnection();

$data = json_decode(file_get_contents("php://input"), true);

if (!$data || !isset($data['tutor_id']) || !isset($data['status'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit;
}

$tutorId = $data['tutor_id'];
$status = $data['status'];

if (!in_array($status, ['approved', 'rejected'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid status']);
    exit;
}

// Update tutor_profiles
$stmt = $db->prepare("UPDATE tutor_profiles SET verification_status = ? WHERE user_id = ?");
if ($stmt->execute([$status, $tutorId])) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => 'Database update failed']);
}
?>
