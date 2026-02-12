<?php
require '../config/database.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) $_POST['id'];
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $category_id = (int) $_POST['category_id'];

    if ($id && $name && $category_id) {
        try {
            $db = (new Database())->getConnection();
            $stmt = $db->prepare("UPDATE subjects SET name = ?, description = ?, category_id = ? WHERE id = ?");
            $stmt->execute([$name, $description, $category_id, $id]);

            echo json_encode(['success' => true, 'message' => 'Subject updated successfully.']);
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'All fields are required.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request.']);
}
