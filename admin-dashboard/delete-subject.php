<?php
require '../config/database.php';

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $idToDelete = (int) $_GET['id'];

    try {
        $db = (new Database())->getConnection();
        $stmt = $db->prepare("DELETE FROM subjects WHERE id = ?");
        $stmt->execute([$idToDelete]);

        // Redirect with success
        header("Location: manage-subjects.php?deleted=1");
        exit;
    } catch (PDOException $e) {
        // Redirect with error
        header("Location: manage-subjects.php?error=1");
        exit;
    }
} else {
    header("Location: manage-subjects.php?invalid=1");
    exit;
}
