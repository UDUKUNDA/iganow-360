<?php
require_once '../config/database.php';
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$sender_id = $_SESSION['user_id'];
$receiver_id = isset($_POST['receiver_id']) ? (int) $_POST['receiver_id'] : 0;
$message = isset($_POST['message']) ? trim($_POST['message']) : '';

if ($receiver_id <= 0 || empty($message)) {
    echo json_encode(['success' => false, 'message' => 'Invalid input']);
    exit;
}

$database = new Database();
$conn = $database->getConnection();

$attachment_url = null;

// Handle file upload if exists
if (isset($_FILES['attachment']) && $_FILES['attachment']['error'] !== UPLOAD_ERR_NO_FILE) {
    $file = $_FILES['attachment'];

    // Check for upload errors
    if ($file['error'] !== UPLOAD_ERR_OK) {
        echo json_encode(['success' => false, 'message' => 'File upload error']);
        exit;
    }

    // Validate file size (max 15MB)
    if ($file['size'] > 15 * 1024 * 1024) {
        echo json_encode(['success' => false, 'message' => 'File too large (max 15MB)']);
        exit;
    }


    // Validate allowed file types (images, pdf, docx, txt)
    $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'text/plain'];
    if (!in_array($file['type'], $allowed_types)) {
        echo json_encode(['success' => false, 'message' => 'Unsupported file type']);
        exit;
    }

    // Create uploads directory if not exists
    $upload_dir = '../uploads/messages/';
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0755, true);
    }

    // Generate unique file name
    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = uniqid('msg_', true) . '.' . $ext;
    $destination = $upload_dir . $filename;

    if (!move_uploaded_file($file['tmp_name'], $destination)) {
        echo json_encode(['success' => false, 'message' => 'Failed to save uploaded file']);
        exit;
    }

    // Store relative path to file
    $attachment_url = '../uploads/messages/' . $filename;
}

// Insert message to DB
try {
    $insert = $conn->prepare("INSERT INTO messages (sender_id, receiver_id, message, is_read, message_type, attachment_url, created_at, updated_at) VALUES (:sender_id, :receiver_id, :message, 0, 'text', :attachment_url, NOW(), NOW())");
    $insert->bindValue(':sender_id', $sender_id, PDO::PARAM_INT);
    $insert->bindValue(':receiver_id', $receiver_id, PDO::PARAM_INT);
    $insert->bindValue(':message', $message, PDO::PARAM_STR);
    $insert->bindValue(':attachment_url', $attachment_url, PDO::PARAM_STR);
    $insert->execute();

    echo json_encode(['success' => true]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
