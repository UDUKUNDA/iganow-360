<?php
require_once '../config/database.php';

session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Validate inputs
$session_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$status = isset($_GET['status']) ? trim($_GET['status']) : '';

$validStatuses = ['pending', 'confirmed', 'completed', 'cancelled'];

if ($session_id <= 0 || !in_array(strtolower($status), $validStatuses)) {
    $_SESSION['error'] = "Invalid session ID or status.";
    header("Location: my-sessions.php");
    exit;
}

try {
    $database = new Database();
    $conn = $database->getConnection();

    // Check if the session belongs to this tutor
    $stmt = $conn->prepare("SELECT id FROM sessions WHERE id = ? AND tutor_id = ?");
    $stmt->execute([$session_id, $user_id]);
    $session = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$session) {
        $_SESSION['error'] = "Session not found or access denied.";
        header("Location: my-sessions.php");
        exit;
    }

    // Update the session status
    $updateStmt = $conn->prepare("UPDATE sessions SET status = ? WHERE id = ?");
    $updateStmt->execute([strtolower($status), $session_id]);

    $_SESSION['success'] = "Session status updated successfully.";
    header("Location: my-sessions.php");
    exit;

} catch (PDOException $e) {
    $_SESSION['error'] = "Database error: " . $e->getMessage();
    header("Location: my-sessions.php");
    exit;
}
