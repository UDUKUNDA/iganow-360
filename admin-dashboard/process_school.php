<?php
session_start();
require '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $db = (new Database())->getConnection();
    
    if (isset($_POST['add_school'])) {
        // Add new school
        $name = trim($_POST['name'] ?? '');
        $location = trim($_POST['location'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $contact_email = trim($_POST['contact_email'] ?? '');
        $contact_phone = trim($_POST['contact_phone'] ?? '');
        $website = trim($_POST['website'] ?? '');
        $is_active = isset($_POST['is_active']) ? 1 : 0;
        
        // Validate
        $errors = [];
        if (empty($name)) $errors[] = "School name is required";
        if (empty($location)) $errors[] = "Location is required";
        
        if (!empty($errors)) {
            $_SESSION['message'] = implode('<br>', $errors);
            $_SESSION['message_type'] = "error";
            header("Location: admin_schools.php");
            exit;
        }
        
        // Handle file upload
        $logo = null;
        if (isset($_FILES['logo']) && $_FILES['logo']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = '../uploads/schools/';
            
            // Create directory if doesn't exist
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            
            // Validate file
            $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
            $fileType = $_FILES['logo']['type'];
            $fileSize = $_FILES['logo']['size'];
            $maxSize = 2 * 1024 * 1024; // 2MB
            
            if (!in_array($fileType, $allowedTypes)) {
                $_SESSION['message'] = "Invalid file type. Only JPG, PNG, GIF, WebP are allowed.";
                $_SESSION['message_type'] = "error";
                header("Location: admin_schools.php");
                exit;
            }
            
            if ($fileSize > $maxSize) {
                $_SESSION['message'] = "File size too large. Maximum size is 2MB.";
                $_SESSION['message_type'] = "error";
                header("Location: admin_schools.php");
                exit;
            }
            
            $filename = 'school_' . time() . '_' . uniqid() . '.' . strtolower(pathinfo($_FILES['logo']['name'], PATHINFO_EXTENSION));
            $targetPath = $uploadDir . $filename;
            
            if (move_uploaded_file($_FILES['logo']['tmp_name'], $targetPath)) {
                $logo = $filename;
            } else {
                $_SESSION['message'] = "Failed to upload logo file.";
                $_SESSION['message_type'] = "error";
                header("Location: admin_schools.php");
                exit;
            }
        }
        
        // Insert into database
        try {
            $sql = "INSERT INTO schools (name, location, description, contact_email, contact_phone, website, logo, is_active, created_at) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())";
            
            $stmt = $db->prepare($sql);
            
            if ($stmt->execute([$name, $location, $description, $contact_email, $contact_phone, $website, $logo, $is_active])) {
                $_SESSION['message'] = "School '$name' added successfully!";
                $_SESSION['message_type'] = "success";
            } else {
                $_SESSION['message'] = "Failed to add school to database";
                $_SESSION['message_type'] = "error";
            }
            
        } catch (Exception $e) {
            $_SESSION['message'] = "Error: " . $e->getMessage();
            $_SESSION['message_type'] = "error";
        }
        
        header("Location: admin_schools.php");
        exit;
    }
} else {
    // If not POST request, redirect
    header("Location: admin_schools.php");
    exit;
}
?>