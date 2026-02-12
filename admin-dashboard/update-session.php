<?php
require '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sessionId = $_POST['session_id'] ?? null;
    $status = $_POST['status'] ?? null;
    $meetingLink = $_POST['meeting_link'] ?? '';
    $notes = $_POST['notes'] ?? '';

    if ($sessionId && $status) {
        try {
            $db = (new Database())->getConnection();

            $stmt = $db->prepare("UPDATE sessions 
                                  SET status = :status, 
                                      meeting_link = :meeting_link, 
                                      notes = :notes, 
                                      updated_at = NOW()
                                  WHERE id = :id");

            $stmt->execute([
                ':status' => $status,
                ':meeting_link' => $meetingLink,
                ':notes' => $notes,
                ':id' => $sessionId
            ]);

            // Redirect back with success message (optional)
            header("Location: manage-sessions.php?success=1");
            exit;
        } catch (PDOException $e) {
            // Log error and redirect with failure
            error_log("Update failed: " . $e->getMessage());
            header("Location: manage-sessions.php?error=1");
            exit;
        }
    } else {
        // Invalid request
        header("Location: manage-sessions.php?error=invalid");
        exit;
    }
} else {
    // Direct access not allowed
    header("Location: manage-sessions.php");
    exit;
}
