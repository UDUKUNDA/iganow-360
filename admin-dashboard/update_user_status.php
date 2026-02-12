<?php
require '../config/database.php';

header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['user_id'], $data['status'])) {
    echo json_encode(['success' => false, 'message' => 'User ID and status are required.']);
    exit;
}

$user_id = (int)$data['user_id'];
$status = $data['status'];

$valid_statuses = ['active', 'inactive', 'suspended', 'pending'];

if (!in_array($status, $valid_statuses)) {
    echo json_encode(['success' => false, 'message' => 'Invalid status.']);
    exit;
}

try {
    $db = (new Database())->getConnection();
    $stmt = $db->prepare("UPDATE users SET status = ? WHERE id = ?");
    $stmt->execute([$status, $user_id]);

    if ($stmt->rowCount() > 0) {
        echo json_encode(['success' => true, 'message' => 'User status updated successfully.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'No changes made or user not found.']);
    }
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
