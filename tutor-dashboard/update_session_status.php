<?php
require_once '../config/database.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sessionId = isset($_POST['session_id']) ? (int)$_POST['session_id'] : 0;
    $newStatus = isset($_POST['new_status']) ? strtolower(trim($_POST['new_status'])) : '';

    // Allowed statuses
    $allowedStatuses = ['pending', 'completed', 'cancelled'];

    if ($sessionId <= 0 || !in_array($newStatus, $allowedStatuses)) {
        $_SESSION['error'] = 'Invalid session ID or status.';
        header('Location: manage-sessions.php');
        exit();
    }

    try {
        $database = new Database();
        $pdo = $database->getConnection();

        // Verify session exists
        $stmt = $pdo->prepare("SELECT id FROM sessions WHERE id = ?");
        $stmt->execute([$sessionId]);

        if ($stmt->rowCount() === 0) {
            $_SESSION['error'] = 'Session not found.';
            header('Location: manage-sessions.php');
            exit();
        }

        // Perform update
        $updateStmt = $pdo->prepare("UPDATE sessions SET status = ?, updated_at = NOW() WHERE id = ?");
        $updateStmt->execute([$newStatus, $sessionId]);

        $_SESSION['success'] = "Session updated to <strong>" . htmlspecialchars($newStatus) . "</strong>.";
        header('Location: manage-sessions.php');
        exit();
    } catch (PDOException $e) {
        $_SESSION['error'] = 'Error: ' . $e->getMessage();
        header('Location: manage-sessions.php');
        exit();
    }
} else {
    header('Location: manage-sessions.php');
    exit();
}
