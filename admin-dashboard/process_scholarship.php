<?php
session_start();
require '../config/database.php';

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_scholarship'])) {
    $db = (new Database())->getConnection();
    
    // Get all form data
    $school_id = (int)($_POST['school_id'] ?? 0);
    $title = trim($_POST['title'] ?? '');
    $short_description = trim($_POST['short_description'] ?? '');
    $full_description = trim($_POST['full_description'] ?? '');
    $eligibility_criteria = trim($_POST['eligibility_criteria'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $application_deadline = $_POST['application_deadline'] ?? '';
    $scholarship_amount = trim($_POST['scholarship_amount'] ?? '');
    $application_method = $_POST['application_method'] ?? 'external_link';
    $application_url = ($application_method === 'external_link') ? trim($_POST['application_url'] ?? '') : '';
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    
    // Validate required fields
    $errors = [];
    
    if (empty($title)) $errors[] = "Scholarship title is required";
    if (empty($short_description)) $errors[] = "Short description is required";
    if (empty($full_description)) $errors[] = "Full description is required";
    if (empty($eligibility_criteria)) $errors[] = "Eligibility criteria is required";
    if (empty($application_deadline)) $errors[] = "Application deadline is required";
    if ($school_id <= 0) $errors[] = "Please select a valid school";
    
    if ($application_method === 'external_link' && empty($application_url)) {
        $errors[] = "Application URL is required for external link method";
    }
    
    if (!empty($errors)) {
        $_SESSION['message'] = implode('<br>', $errors);
        $_SESSION['message_type'] = "error";
        header("Location: admin_scholarships.php");
        exit;
    }
    
    // Validate date
    if (!strtotime($application_deadline)) {
        $_SESSION['message'] = "Invalid deadline date format!";
        $_SESSION['message_type'] = "error";
        header("Location: admin_scholarships.php");
        exit;
    }
    
    // Check if school exists
    $checkSchool = $db->prepare("SELECT id FROM schools WHERE id = ?");
    $checkSchool->execute([$school_id]);
    if (!$checkSchool->fetch()) {
        $_SESSION['message'] = "Selected school does not exist!";
        $_SESSION['message_type'] = "error";
        header("Location: admin_scholarships.php");
        exit;
    }
    
    // Insert into database
    try {
        $sql = "INSERT INTO scholarships 
                (school_id, title, short_description, full_description, eligibility_criteria, 
                 location, application_deadline, scholarship_amount, application_method, 
                 application_url, is_active, created_at) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())";
        
        $stmt = $db->prepare($sql);
        
        $params = [
            $school_id,
            $title,
            $short_description,
            $full_description,
            $eligibility_criteria,
            $location,
            $application_deadline,
            $scholarship_amount,
            $application_method,
            $application_url,
            $is_active
        ];
        
        if ($stmt->execute($params)) {
            $_SESSION['message'] = "Scholarship added successfully!";
            $_SESSION['message_type'] = "success";
        } else {
            $_SESSION['message'] = "Failed to add scholarship to database";
            $_SESSION['message_type'] = "error";
        }
        
    } catch (Exception $e) {
        $_SESSION['message'] = "Database Error: " . $e->getMessage();
        $_SESSION['message_type'] = "error";
    }
    
    header("Location: admin_scholarships.php");
    exit;
} else {
    // If not POST request, redirect
    header("Location: admin_scholarships.php");
    exit;
}
?>