<?php
require '../config/Database.php'; // adjust path if needed

$database = new Database();
$pdo = $database->getConnection();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_category'])) {
    $name = $_POST['name'];
    $description = $_POST['description'] ?? null;
    $icon = $_POST['icon'] ?? null;
    $sort_order = $_POST['sort_order'] ?? 1;
    $status = $_POST['status'] ?? 1;
    $created_at = date('Y-m-d H:i:s');

    try {
        $stmt = $pdo->prepare("INSERT INTO subject_categories 
            (name, description, icon, sort_order, status, created_at, updated_at) 
            VALUES (:name, :description, :icon, :sort_order, :status, :created_at, :updated_at)");

        $stmt->execute([
            ':name' => $name,
            ':description' => $description,
            ':icon' => $icon,
            ':sort_order' => $sort_order,
            ':status' => $status,
            ':created_at' => $created_at,
            ':updated_at' => $created_at
        ]);

        // Redirect or show success alert
        header("Location: manage-subjects.php?success=1");
        exit;

    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage(); // Or log the error and show a friendly alert
    }
}
