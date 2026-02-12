<?php
require '../config/database.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $current_password = $_POST['current_password'] ?? '';
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    // Validate new password length
    if (strlen($new_password) < 6) {
        $status = "error";
        $message = "New password must be at least 6 characters long!";
        header("Location: profile.php?status=$status&message=" . urlencode($message));
        exit;
    }

    if ($new_password !== $confirm_password) {
        $status = "error";
        $message = "New passwords do not match!";
        header("Location: profile.php?status=$status&message=" . urlencode($message));
        exit;
    }

    $db = (new Database())->getConnection();

    // Fetch current hashed password from 'password_hash' column
    $stmt = $db->prepare("SELECT password_hash FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $hashed_password = $stmt->fetchColumn();

    if (!$hashed_password || !password_verify($current_password, $hashed_password)) {
        $status = "error";
        $message = "Current password is incorrect!";
        header("Location: profile.php?status=$status&message=" . urlencode($message));
        exit;
    }

    // Hash new password and update
    $new_hashed = password_hash($new_password, PASSWORD_DEFAULT);
    $update = $db->prepare("UPDATE users SET password_hash = ? WHERE id = ?");
    $update->execute([$new_hashed, $_SESSION['user_id']]);

    $status = "success";
    $message = "Password updated successfully!";
    header("Location: profile.php?status=$status&message=" . urlencode($message));
    exit;
}
?>
