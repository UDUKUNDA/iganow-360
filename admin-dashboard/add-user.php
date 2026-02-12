<?php

require '../config/database.php';

//this is checkig


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $firstName = trim($_POST['first_name']);

    $lastName = trim($_POST['last_name']);

    $email = trim($_POST['email']);

    $phone = trim($_POST['phone']);

    $password_hash = password_hash($_POST['password_hash'], PASSWORD_BCRYPT);

    $userType = $_POST['user_type'];

    $status = $_POST['status'];



    $profileImage = null;

    if (!empty($_FILES['profile_image']['name'])) {

        $targetDir = '../uploads/';

        $filename = time() . '_' . basename($_FILES['profile_image']['name']);

        $targetFile = $targetDir . $filename;



        if (move_uploaded_file($_FILES['profile_image']['tmp_name'], $targetFile)) {

            $profileImage = $filename;

        }

    }



    try {

        $db = (new Database())->getConnection();

        $stmt = $db->prepare("INSERT INTO users 

            (first_name, last_name, email, phone, password_hash, user_type, status, profile_image) 

            VALUES (?, ?, ?, ?, ?, ?, ?, ?)");

        $stmt->execute([

            $firstName, $lastName, $email, $phone,

            $password_hash, $userType, $status, $profileImage

        ]);



        header('Location: manage-users.php?added=1');

        exit;

    } catch (PDOException $e) {

        die("Error: " . $e->getMessage());

    }

}

