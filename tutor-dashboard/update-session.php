<?php
require '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sessionId = $_POST['session_id'] ?? null;
    $status = $_POST['status'] ?? null;
    $meetingLink = $_POST['meeting_link'] ?? '';
    $notes = $_POST['notes'] ?? '';
    $session_date = $_POST['session_date'] ?? null;
    $start_time = $_POST['start_time'] ?? null;
    $end_time = $_POST['end_time'] ?? null;
    $session_type = $_POST['session_type'] ?? 'hourly';
    $hourly_rate = floatval($_POST['hourly_rate'] ?? 0);
    $month_rate = floatval($_POST['month_rate'] ?? 0);

    if ($sessionId && $status && $session_date && $session_type) {
        try {
            $db = (new Database())->getConnection();

            $duration = null;
            $total = 0;
            $commission_rate = 15.00;
            $commission = 0;
            $tutor_amount = 0;

            if ($session_type === 'hourly' && $start_time && $end_time && $hourly_rate > 0) {
                $duration = (strtotime($end_time) - strtotime($start_time)) / 60;
                $total = $hourly_rate * ($duration / 60);
            } elseif ($session_type === 'monthly' && $month_rate > 0) {
                $duration = null; // monthly doesn't need duration
                $total = $month_rate;
            }

            $commission = $total * ($commission_rate / 100);
            $tutor_amount = $total - $commission;

            $stmt = $db->prepare("UPDATE sessions 
                SET session_type = :session_type,
                    status = :status,
                    meeting_link = :meeting_link,
                    notes = :notes,
                    session_date = :session_date,
                    start_time = :start_time,
                    end_time = :end_time,
                    hourly_rate = :hourly_rate,
                    month_rate = :month_rate,
                    duration_minutes = :duration,
                    total_amount = :total_amount,
                    commission_rate = :commission_rate,
                    commission_amount = :commission_amount,
                    tutor_amount = :tutor_amount,
                    updated_at = NOW()
                WHERE id = :id");

            $stmt->execute([
                ':session_type' => $session_type,
                ':status' => $status,
                ':meeting_link' => $meetingLink,
                ':notes' => $notes,
                ':session_date' => $session_date,
                ':start_time' => $start_time,
                ':end_time' => $end_time,
                ':hourly_rate' => $hourly_rate,
                ':month_rate' => $month_rate,
                ':duration' => $duration,
                ':total_amount' => $total,
                ':commission_rate' => $commission_rate,
                ':commission_amount' => $commission,
                ':tutor_amount' => $tutor_amount,
                ':id' => $sessionId
            ]);

            header("Location: manage-sessions.php?success=1");
            exit;
        } catch (PDOException $e) {
            error_log("Session update failed: " . $e->getMessage());
            header("Location: manage-sessions.php?error=1");
            exit;
        }
    } else {
        header("Location: manage-sessions.php?error=invalid");
        exit;
    }
} else {
    header("Location: manage-sessions.php");
    exit;
}
