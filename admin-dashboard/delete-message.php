<?php
require_once '../config/Database.php';
session_start();

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$message_id = $data['message_id'] ?? 0;
$user_id = $_SESSION['user_id'];

if (!$message_id) {
    echo json_encode(['success' => false, 'message' => 'Invalid message ID']);
    exit;
}

$database = new Database();
$conn = $database->getConnection();

// Check if message belongs to user (sender)
$stmt = $conn->prepare("SELECT sender_id FROM messages WHERE id = ?");
$stmt->execute([$message_id]);
$msg = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$msg) {
    echo json_encode(['success' => false, 'message' => 'Message not found']);
    exit;
}

if ($msg['sender_id'] != $user_id) {
    echo json_encode(['success' => false, 'message' => 'You can only delete your own messages']);
    exit;
}

// Mark message as deleted (set flag and clear message content)
$update = $conn->prepare("UPDATE messages SET is_deleted = 1, message = '' WHERE id = ?");
$success = $update->execute([$message_id]);

echo json_encode(['success' => $success]);
