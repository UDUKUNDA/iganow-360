<?php
require '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $category_id = (int) $_POST['category_id'];

    if ($name && $category_id) {
        try {
            $db = (new Database())->getConnection();
            $stmt = $db->prepare("INSERT INTO subjects (name, description, category_id) VALUES (?, ?, ?)");
            $stmt->execute([$name, $description, $category_id]);
            header('Location: manage-subjects.php?added=1');
            exit;
        } catch (PDOException $e) {
            die("Error: " . $e->getMessage());
        }
    } else {
        header('Location: manage-subjects.php?error=1');
        exit;
    }
}
