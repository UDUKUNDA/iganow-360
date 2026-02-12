<?php
require '../config/database.php';

$db = (new Database())->getConnection();

$id = $_POST['id'];
$value = $_POST['setting_value'];
$description = $_POST['description'];
$isPublic = isset($_POST['is_public']) ? 1 : 0;

$stmt = $db->prepare("UPDATE platform_settings 
                      SET setting_value = :value, description = :description, is_public = :is_public 
                      WHERE id = :id");
$stmt->execute([
    ':value' => $value,
    ':description' => $description,
    ':is_public' => $isPublic,
    ':id' => $id
]);

header("Location: platform-settings.php");
exit;
