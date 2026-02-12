<?php


require 'vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;


require_once 'config/config.php';
require_once 'config/database.php';
$database = new Database();
$db = $database->getConnection();
$error = '';
$success = '';
$upload_dir = 'uploads/';
if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0755, true);
}
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $first_name = trim(htmlspecialchars($_POST['first_name'] ?? ''));
    $last_name = trim(htmlspecialchars($_POST['last_name'] ?? ''));
    $email = trim(htmlspecialchars($_POST['email'] ?? ''));
    $phone = trim(htmlspecialchars($_POST['phone'] ?? ''));
    $national_id = trim(htmlspecialchars($_POST['national_id'] ?? ''));
    $password = $_POST['password'] ?? '';
   $bio = trim($_POST['bio'] ?? '');
    $bio = htmlspecialchars($bio, ENT_NOQUOTES, 'UTF-8'); // keeps ' and "




    


    $hourly_rate = $_POST['hourly_rate'] ?? null;
    $month_rate = $_POST['month_rate'] ?? null;
    $experience_years = $_POST['experience_years'] ?? null;
    $education_level = $_POST['education_level'] ?? '';
    $university = trim(htmlspecialchars($_POST['university'] ?? ''));
    $degree = trim(htmlspecialchars($_POST['degree'] ?? ''));
    $location = $_POST['location'] ?? '';
    $sector = $_POST['sector'] ?? '';
    $subjects = $_POST['subjects'] ?? [];
    $other_subject = trim(htmlspecialchars($_POST['other_subject'] ?? ''));
    $profile_image_name = '';
    $certifications_name = '';

    // Validate if billing type is set, then check corresponding rate
    $billing_type = $_POST['billing_type'] ?? '';
    if ($billing_type === 'per_hour' && empty($hourly_rate)) {
        $error = 'Please provide an hourly rate.';
    } elseif ($billing_type === 'per_month' && empty($month_rate)) {
        $error = 'Please provide a monthly rate.';
    }

    if (
        empty($first_name) || empty($last_name) || empty($email) || empty($phone) ||
        empty($password) || empty($bio) || empty($subjects) || empty($national_id)
    ) {
        $error = 'Please fill in all required fields (marked with *)';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters long';
    } else {
        if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] === UPLOAD_ERR_OK) {
            $profile_tmp = $_FILES['profile_image']['tmp_name'];
            $profile_image_name = uniqid('profile_') . '_' . basename($_FILES['profile_image']['name']);
            if (!move_uploaded_file($profile_tmp, $upload_dir . $profile_image_name)) {
                $error = 'Failed to upload profile image.';
            }
        }
        if (empty($error) && isset($_FILES['certifications']) && $_FILES['certifications']['error'] === UPLOAD_ERR_OK) {
            $cert_tmp = $_FILES['certifications']['tmp_name'];
            $certifications_name = uniqid('cv_') . '_' . basename($_FILES['certifications']['name']);
            if (!move_uploaded_file($cert_tmp, $upload_dir . $certifications_name)) {
                $error = 'Failed to upload  (CV).';
            }
        } elseif (empty($error) && (!isset($_FILES['certifications']) || $_FILES['certifications']['error'] === UPLOAD_ERR_NO_FILE)) {
            $error = 'Please upload your  (CV).';
        }
        if (empty($error)) {
            $check_query = "SELECT id FROM users WHERE email = ? OR phone = ?";
            $check_stmt = $db->prepare($check_query);
            $check_stmt->execute([$email, $phone]);
            if ($check_stmt->fetch()) {
                $error = 'Email or phone number already registered.';
            } else {
                try {
                    $db->beginTransaction();
                    $password_hash = password_hash($password, PASSWORD_DEFAULT);
                    $user_query = "INSERT INTO users (user_type, first_name, last_name, email, phone, national_id, password_hash, profile_image) 
                                     VALUES ('tutor', ?, ?, ?, ?, ?, ?, ?)";
                    $user_stmt = $db->prepare($user_query);
                    $user_stmt->execute([
                        $first_name,
                        $last_name,
                        $email,
                        $phone,
                        $national_id,
                        $password_hash,
                        $profile_image_name
                    ]);
                    $user_id = $db->lastInsertId();
                    $tutor_query = "INSERT INTO tutor_profiles (user_id, bio, hourly_rate, month_rate, experience_years, 
                                     education_level, university, degree, certifications, location, sector, other_subject) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
                    $tutor_stmt = $db->prepare($tutor_query);
                    $tutor_stmt->execute([
                        $user_id,
                        $bio,
                        $hourly_rate,
                        $month_rate,
                        $experience_years,
                        $education_level,
                        $university,
                        $degree,
                        $certifications_name,
                        $location,
                        $sector,
                        $other_subject
                    ]);
                    $tutor_profile_id = $db->lastInsertId();
                    $subject_query = "INSERT INTO tutor_subjects (tutor_id, subject_id) VALUES (?, ?)";
                    $subject_stmt = $db->prepare($subject_query);
                    foreach ($subjects as $subject_id) {
                        $subject_stmt->execute([$tutor_profile_id, $subject_id]);
                    }
                    $db->commit();
                    $success = 'Application submitted successfully! Please check your email for verification instructions.';
                    $_POST = [];
                    
                    
                    
                    
                    
                    
                               
      
            $mail = new PHPMailer(true);

            try {
               
                // Server settings
                $mail->isSMTP();
                $mail->Host       = 'iganow.tech';
                $mail->SMTPAuth   = true;
                $mail->Username   = 'support@iganow.tech';
                $mail->Password   = 'Iganow@2025';
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS; // SSL/TLS
                $mail->Port       = 465;

                // Recipients
                $mail->setFrom('support@iganow.tech', 'IgaNow');
                $mail->addAddress($email);

                // Content
                $mail->isHTML(true);
                $mail->Subject = 'Thank you for applying to become a tutor on IgaNow';
                $mail->Body = "



                <!DOCTYPE html>
<html lang='en'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Application Received Confirmation</title>
    <style>
        body, html {
            margin: 0;
            padding: 0;
            font-family: 'Arial', sans-serif;
            line-height: 1.6;
            color: #333333;
        }
        .email-container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
        }
        .email-header {
             background:linear-gradient(rgba(255, 255, 255, 0.8), rgba(255, 255, 255, 0.8)), 
                        url('https://iganow.tech/img/iganowb.jpeg') no-repeat center center;
            background-size: cover;
            padding: 40px 20px;
            text-align: center;
        }
        .logo {
            max-width: 180px;
            height: auto;
        }
        .email-content {
            padding: 30px;
        }
        h2 {
            color: #2a3f54;
            margin-top: 0;
            font-size: 24px;
        }
        p {
            margin-bottom: 15px;
            font-size: 16px;
        }
        a {
            color: #2a8bf2;
            text-decoration: none;
        }
        .email-footer {
            padding: 20px;
            text-align: center;
            background-color: #f8f9fa;
            font-size: 12px;
            color: #777777;
        }
        .footer-links {
            margin: 10px 0;
        }
        .footer-links a {
            color: #2a3f54;
            margin: 0 10px;
        }
        .action-button {
            display: inline-block;
            padding: 12px 25px;
            background-color: #2a8bf2;
            color: #ffffff !important;
            text-decoration: none;
            border-radius: 4px;
            font-weight: bold;
            margin: 20px 0;
        }
    </style>
</head>
<body>
    <div class='email-container'>
        <div class='email-header'>
            <img src='https://iganow.tech/img/gblogo.png' alt='Company Logo' class='logo'>
        </div>
        
        <div class='email-content'>
            <h2>Your Application Has Been Received!</h2>
            
            <p>Dear ,  $first_name  $last_name </p>
            
            <p>We're pleased to confirm that we've successfully received your application. Our team is currently reviewing your submission,</p>
            <p>The review Process will take 6 hours.</p>
            
            <p>Here's what you can expect next:</p>
            
            <ul>
                <li>Initial review of your application</li>
                <li>Possible follow-up for additional information</li>
                <li>Final decision notification</li>
            </ul>
            
            <p>If you have any questions or need to submit additional documents, please don't hesitate to contact us.</p>
            
            <center>
                <a href='mailto:support@iganow.tech' class='action-button'>Contact Our Team</a>
            </center>
            
            <p>Thank you for choosing IgaNow. We appreciate the opportunity to work with you.</p>
            
            <p>Best regards,</p>
            <p><strong>The IgaNow Team</strong></p>
        </div>
        
        <div class='email-footer'>
            <div class='footer-links'>
                <a href='https://iganow.tech'>Website</a>
                <a href='#'>Privacy Policy</a>
                <a href='#'>Terms of Service</a>
                <a href='#'>Contact Us</a>
            </div>
            <p>ï¿½ 2025 iganow.tech . All rights reserved.</p>
            <p>Kigali Rwanda</p>
        </div>
    </div>
</body>
</html>

                ";

                 $mail->send();
                 $success = 'Application submitted successfully! Please check your email for verification instructions.';
            } catch (Exception $e) {
                $error = "Something Went Wrong: {$mail->ErrorInfo}";
            }
            
            
            
            
            
                } catch (Exception $e) {
                    $db->rollBack();
                    $error = 'Registration failed. Please try again. Error: ' . $e->getMessage(); // For debugging, remove in production
                }
            }
        }
    }
}

// Fetch all subjects with their category IDs
$subjects_query = "SELECT id, name, category_id FROM subjects ORDER BY category_id, name";
$subjects_stmt = $db->prepare($subjects_query);
$subjects_stmt->execute();
$all_subjects = $subjects_stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch subject categories to map category_id to category name
$categories_query = "SELECT id, name FROM subject_categories";
$categories_stmt = $db->prepare($categories_query);
$categories_stmt->execute();
$subject_categories = $categories_stmt->fetchAll(PDO::FETCH_ASSOC);

$category_map = [];
foreach ($subject_categories as $category) {
    $category_map[$category['id']] = $category['name'];
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>IgaNow - Become a Tutor in Rwanda</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="Become a tutor on IgaNow, share your knowledge and earn money in Rwanda." name="description">
    <meta content="tutor, become tutor, online tutor, in-person tutor, Rwanda, Kigali, teaching, earn money"
        name="keywords">
    <link href="img/iconiganow.png" rel="icon">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;600&family=Nunito:wght@600;700;800&display=swap"
        rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="lib/animate/animate.min.css" rel="stylesheet">
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body {
            font-family: 'Heebo', sans-serif;
            background-color: #f0f2f5;
            /* Lighter background for the page */
        }

        .navbar {
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            /* Subtle shadow for navbar */
        }

        .registration-form-card {
            background-color: #ffffff;
            border-radius: 15px;
            /* More rounded corners */
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            /* Stronger shadow */
            padding: 40px;
            /* Increased padding */
            margin-top: 30px;
            /* Space from navbar */
            margin-bottom: 50px;
            /* Space before footer */
        }

        .registration-form-card .form-control,
        .registration-form-card .form-select {
            border-radius: 0.5rem;
            /* Slightly rounded inputs */
            border: 1px solid #ced4da;
            padding: 0.75rem 1rem;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
        }

        .registration-form-card .form-control:focus,
        .registration-form-card .form-select:focus {
            border-color: #80bdff;
            box-shadow: 0 0 0 0.25rem rgba(0, 123, 255, 0.25);
            outline: 0;
        }

        .registration-form-card .form-label {
            font-weight: 600;
            color: #343a40;
            margin-bottom: 0.5rem;
        }

        .registration-form-card h2 {
            font-family: 'Nunito', sans-serif;
            font-size: 2.5rem;
            font-weight: 700;
            color: #007bff;
            margin-bottom: 10px;
        }

        .registration-form-card p.text-muted {
            font-size: 1.1rem;
            margin-bottom: 30px;
        }

        .registration-form-card h5 {
            font-family: 'Nunito', sans-serif;
            font-size: 1.6rem;
            font-weight: 700;
            color: #343a40;
            margin-top: 30px;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #e9ecef;
        }

        .registration-form-card h5:first-of-type {
            margin-top: 0;
            /* No top margin for the very first heading */
        }

        .registration-form-card .btn-primary {
            background-color: #007bff;
            border-color: #007bff;
            font-weight: 600;
            padding: 0.8rem 1.5rem;
            border-radius: 0.5rem;
            /* Match input border-radius */
            transition: background-color 0.3s ease, transform 0.3s ease, box-shadow 0.3s ease;
        }

        .registration-form-card .btn-primary:hover {
            background-color: #0056b3;
            border-color: #0056b3;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 123, 255, 0.4);
        }

        .alert {
            border-radius: 0.5rem;
            font-size: 1rem;
            padding: 1rem 1.5rem;
            margin-bottom: 1.5rem;
        }

        .form-check-label a {
            color: #007bff;
            text-decoration: none;
        }

        .form-check-label a:hover {
            text-decoration: underline;
        }

        .subject-category-group {
            margin-bottom: 1.5rem;
            padding: 1rem;
            border: 1px solid #e9ecef;
            border-radius: 0.5rem;
            background-color: #fdfdfd;
        }

        .subject-category-group h6 {
            font-family: 'Nunito', sans-serif;
            font-weight: 700;
            font-size: 1.2rem;
            margin-bottom: 1rem;
            color: #007bff;
        }

        .subject-category-group .form-check {
            margin-bottom: 0.5rem;
        }

        .subject-category-group .form-check-input {
            margin-top: 0.3em;
        }

        .form-text {
            font-size: 0.875em;
            color: #6c757d;
        }

        @media (max-width: 767.98px) {
            .registration-form-card {
                padding: 25px;
            }

            .registration-form-card h2 {
                font-size: 2rem;
            }

            .registration-form-card h5 {
                font-size: 1.4rem;
            }

            .registration-form-card .btn-primary {
                width: 100%;
            }
        }
    </style>
</head>

<body>
    <div id="spinner"
        class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
        <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
            <span class="sr-only"> IgaNow </span>
        </div>
    </div>
    <nav class="navbar navbar-expand-lg bg-white navbar-light shadow sticky-top p-0">
        <a href="index.php" class="navbar-brand d-flex align-items-center px-4 px-lg-5">
            <img src="img/gblogo.png" style="width: 10rem;" alt="">
        </a>
        <button type="button" class="navbar-toggler me-4" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarCollapse">
            <div class="navbar-nav ms-auto p-4 p-lg-0">
                  <a href="index.php" class="nav-item nav-link ">Home</a>
                <a href="find-tutors.php" class="nav-item nav-link ">Find Tutors</a>
                <a href="become-tutor.php" class="nav-item nav-link">Become a tutor</a>
                <a href="how-it-works.php" class="nav-item nav-link active">How it works</a>
                <a href="about-us.php" class="nav-item nav-link">About Us</a>
                <a href="scholarship.php" class="nav-item nav-link">Scholarships</a>
            </div>
            <ul class="navbar-nav d-flex align-items-center ms-lg-3">
                <li class="nav-item">
                    <a class="nav-link" href="login.php"><button class="btn btn-outline-primary rounded-3">Sign
                            In</button></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="register.php"><button class="btn btn-outline-primary rounded-3"> Sign
                            Up</button></a>
                </li>
            </ul>
        </div>
    </nav>
<div id="whatsapp-float" title="Chat with us on WhatsApp 📱">
  <a href="https://wa.me/250792880567" target="_blank">
    <img src="https://img.icons8.com/color/24/000000/whatsapp--v1.png" alt="WhatsApp">
    <span class="wa-text">Text Us</span>
  </a>
</div>


    <style>
        #whatsapp-float {
            position: fixed;
            top: 80px;
            right: 0px;
            /* Flush to the right side */
            z-index: 1000;
            background-color: #25D366;
            color: white;
            border-radius: 20px 0 0 20px;
            /* Rounded only on the left side */
            padding: 6px 10px;
            box-shadow: -2px 2px 8px rgba(0, 0, 0, 0.15);
            font-size: 14px;
            font-weight: 500;
            transition: transform 0.3s ease;
        }

        #whatsapp-float:hover {
            transform: scale(1.05);
            cursor: pointer;
        }

        #whatsapp-float img {
            vertical-align: middle;
            margin-right: 6px;
        }

        #whatsapp-float a {
            color: white;
            text-decoration: none;
            display: flex;
            align-items: center;
        }

        .wa-text {
            display: inline-block;
        }
    </style>

    <script>
        const waBtn = document.getElementById('whatsapp-float');
        const tooltip = document.getElementById('wa-tooltip');

        waBtn.addEventListener('mouseenter', () => {
            tooltip.style.display = 'block';
        });

        waBtn.addEventListener('mouseleave', () => {
            tooltip.style.display = 'none';
        });
    </script>

    <section class="py-5 bg-light">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="registration-form-card animate__animated animate__fadeInUp">
                        <div class="text-center mb-4">
                            <h2 class="fw-bold">Apply to Become a Tutor</h2>
                            <p class="text-muted">Fill out the form below to start your tutoring journey</p>
                        </div>
                        
                        <?php if ($success): ?>
                            <div class="alert alert-success" role="alert">
                                <i class="fas fa-check-circle me-2"></i><?php echo $success; ?>
                            </div>
                        <?php endif; ?>
                        <form method="POST" enctype="multipart/form-data">
                            <h5 class="fw-bold mb-3">Personal Information</h5>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="first_name" class="form-label">First Name *</label>
                                    <input type="text" class="form-control" id="first_name" name="first_name"
                                        value="<?php echo htmlspecialchars($_POST['first_name'] ?? ''); ?>" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="last_name" class="form-label">Last Name *</label>
                                    <input type="text" class="form-control" id="last_name" name="last_name"
                                        value="<?php echo htmlspecialchars($_POST['last_name'] ?? ''); ?>" required>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="email" class="form-label">Email Address *</label>
                                    <input type="email" class="form-control" id="email" name="email"
                                        value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="phone" class="form-label">Phone Number *</label>
                                    <input type="tel" class="form-control" id="phone" name="phone"
                                        placeholder="+2507XXXXXXXX"
                                        value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>" required>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="national_id" class="form-label">National ID *</label>
                                    <input type="text" class="form-control" id="national_id" name="national_id"
                                        value="<?php echo htmlspecialchars($_POST['national_id'] ?? ''); ?>" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="location" class="form-label">Location</label>
                                    <select class="form-select" name="location">
                                        <option value="">Select Location</option>
                                        <?php
                                        $rwanda_districts = [
                                            "Bugesera",
                                            "Burera",
                                            "Gakenke",
                                            "Gasabo",
                                            "Gatsibo",
                                            "Gicumbi",
                                            "Gisagara",
                                            "Huye",
                                            "Kamonyi",
                                            "Karongi",
                                            "Kayonza",
                                            "Kicukiro",
                                            "Kirehe",
                                            "Muhanga",
                                            "Musanze",
                                            "Ngoma",
                                            "Ngororero",
                                            "Nyabihu",
                                            "Nyagatare",
                                            "Nyamagabe",
                                            "Nyamasheke",
                                            "Nyanza",
                                            "Nyarugenge",
                                            "Nyaruguru",
                                            "Rubavu",
                                            "Ruhango",
                                            "Rulindo",
                                            "Rusizi",
                                            "Rutsiro",
                                            "Rwamagana"
                                        ];
                                        foreach ($rwanda_districts as $district) {
                                            $selected = (($_POST['location'] ?? '') == $district) ? 'selected' : '';
                                            echo "<option value=\"{$district}\" {$selected}>{$district}</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="sector" class="form-label">Sector *</label>
                                    <input type="sector" class="form-control" id="sector" name="sector" required>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="password" class="form-label">Password *</label>
                                    <input type="password" class="form-control" id="password" name="password" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="profile_image" class="form-label">Profile Image</label>
                                    <input type="file" class="form-control" id="profile_image" name="profile_image"
                                        accept="image/*">
                                    <div class="form-text">Upload your professional profile picture.</div>
                                </div>
                            </div>
                            <h5 class="fw-bold mb-3 mt-4">Professional Information</h5>
                            <div class="mb-3">
                                <label for="bio" class="form-label">Bio *</label>
                                <textarea class="form-control" id="bio" name="bio" rows="4"
                                    placeholder="Tell students about yourself, your teaching style, experience, and what makes you a great tutor."
                                    required><?php echo htmlspecialchars($_POST['bio'] ?? ''); ?></textarea>
                                <div class="form-text">Minimum 50 characters.</div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="billing_type" class="form-label">Billing Type *</label>
                                    <select class="form-select" id="billing_type" name="billing_type" required
                                        onchange="toggleRateFields()">
                                        <option value="per_hour" <?= (($_POST['billing_type'] ?? '') == 'per_hour') ? 'selected' : '' ?>>Per Hour</option>
                                        <option value="per_month" <?= (($_POST['billing_type'] ?? '') == 'per_month') ? 'selected' : '' ?>>Per Month</option>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3" id="hourly_rate_field">
                                    <label for="hourly_rate" class="form-label">Hourly Rate (RWF) *</label>
                                    <input type="number" class="form-control" id="hourly_rate" name="hourly_rate"
                                        min="100" value="<?= htmlspecialchars($_POST['hourly_rate'] ?? '') ?>">
                                    <div class="form-text">Your price per hour (e.g., 2000 RWF).</div>
                                </div>
                                <div class="col-md-6 mb-3 d-none" id="month_rate_field">
                                    <label for="month_rate" class="form-label">Monthly Rate (RWF) *</label>
                                    <input type="number" class="form-control" id="month_rate" name="month_rate"
                                        min="1000" value="<?= htmlspecialchars($_POST['month_rate'] ?? '') ?>">
                                    <div class="form-text">Your price per month (e.g., 50000 RWF).</div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="experience_years" class="form-label">Years of Experience</label>
                                    <select class="form-select" name="experience_years">
                                        <option value="0" <?= (($_POST['experience_years'] ?? '') == '0') ? 'selected' : '' ?>>Less than 1 year</option>
                                        <option value="1" <?= (($_POST['experience_years'] ?? '') == '1') ? 'selected' : '' ?>>1-2 years</option>
                                        <option value="3" <?= (($_POST['experience_years'] ?? '') == '3') ? 'selected' : '' ?>>3-5 years</option>
                                        <option value="6" <?= (($_POST['experience_years'] ?? '') == '6') ? 'selected' : '' ?>>6-10 years</option>
                                        <option value="11" <?= (($_POST['experience_years'] ?? '') == '11') ? 'selected' : '' ?>>10+ years</option>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="certifications" class="form-label">CV *</label>
                                    <input type="file" class="form-control" id="certifications" name="certifications"
                                        accept=".pdf,.doc,.docx,.jpeg,.jpg,.png" required>
                                    <div class="form-text">Upload your CV (PDF, Word, Image).</div>
                                </div>
                            </div>
                            <h5 class="fw-bold mb-3 mt-4">Education</h5>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="education_level" class="form-label">Education Level</label>
                                    <select class="form-select" name="education_level">
                                        <option value="" <?= (($_POST['education_level'] ?? '') == '') ? 'selected' : '' ?>>Select Level</option>
                                        <option value="High School" <?= (($_POST['education_level'] ?? '') == 'High School') ? 'selected' : '' ?>>High School</option>
                                        <option value="Diploma" <?= (($_POST['education_level'] ?? '') == 'Diploma') ? 'selected' : '' ?>>Diploma</option>
                                        <option value="Bachelor's" <?= (($_POST['education_level'] ?? '') == "Bachelor's") ? 'selected' : '' ?>>Bachelor's Degree</option>
                                        <option value="Master's" <?= (($_POST['education_level'] ?? '') == "Master's") ? 'selected' : '' ?>>Master's Degree</option>
                                        <option value="PhD" <?= (($_POST['education_level'] ?? '') == 'PhD') ? 'selected' : '' ?>>PhD</option>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="university" class="form-label">University/Institution</label>
                                    <input type="text" class="form-control" id="university" name="university"
                                        value="<?php echo htmlspecialchars($_POST['university'] ?? ''); ?>">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="degree" class="form-label">Degree/Field of Study</label>
                                <input type="text" class="form-control" id="degree" name="degree"
                                    value="<?php echo htmlspecialchars($_POST['degree'] ?? ''); ?>">
                            </div>
                            <h5 class="fw-bold mb-3 mt-4">Subjects You Can Teach *</h5>
                            <div class="row">
                                <?php
                                $current_category = '';
                                foreach ($all_subjects as $subject):
                                    if ($current_category != $subject['category_id']):
                                        if ($current_category != '') {
                                            echo '</div></div>';
                                        }
                                        $current_category = $subject['category_id'];
                                        $category_display_name = $category_map[$current_category] ?? 'Uncategorized'; // Get name from map
                                        echo '<div class="col-md-6 mb-3"><div class="subject-category-group">';
                                        echo '<h6 class="fw-bold text-primary">' . htmlspecialchars($category_display_name) . '</h6>'; // Display mapped name
                                    endif; ?>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="subjects[]"
                                            value="<?php echo $subject['id']; ?>" id="subject_<?php echo $subject['id']; ?>"
                                            <?php echo (in_array($subject['id'], $_POST['subjects'] ?? [])) ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="subject_<?php echo $subject['id']; ?>">
                                            <?php echo htmlspecialchars($subject['name']); ?>
                                        </label>
                                    </div>
                                <?php endforeach; ?>
                                <?php if ($current_category != '')
                                    echo '</div></div>'; // Close the last category group ?>
                            </div>
                            <div class="mb-3 mt-4">
                                <label for="other_subject" class="form-label">Other Subject (describe any other subjects
                                    you can teach)</label>
                                <input type="text" class="form-control" id="other_subject" name="other_subject"
                                    value="<?php echo htmlspecialchars($_POST['other_subject'] ?? ''); ?>"
                                    placeholder="e.g., Chess, Web Development Basics">
                                <div class="form-text">List subjects not found above, separated by commas.</div>
                            </div>

                            <div class="mb-4 form-check">
                                <input type="checkbox" class="form-check-input" id="terms" name="terms_agreed" required
                                    <?php echo (isset($_POST['terms_agreed'])) ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="terms">I agree to the <a href="terms.php"
                                        target="_blank">Terms of Service</a> and <a href="terms.php"
                                        target="_blank">Privacy Policy</a>. I understand that IgaNow takes a 15%
                                    commission
                                    from each session.</label>
                            </div>
                            <button type="submit" class="btn btn-primary w-100 py-3">
                                <i class="fas fa-paper-plane me-2"></i>Submit Application
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <script>
        function toggleRateFields() {
            const type = document.getElementById('billing_type').value;
            const hourly = document.getElementById('hourly_rate_field');
            const monthly = document.getElementById('month_rate_field');
            const hourlyInput = document.getElementById('hourly_rate');
            const monthlyInput = document.getElementById('month_rate');
            if (type === 'per_hour') {
                hourly.classList.remove('d-none');
                monthly.classList.add('d-none');
                hourlyInput.setAttribute('required', 'required');
                monthlyInput.removeAttribute('required');
            } else {
                hourly.classList.add('d-none');
                monthly.classList.remove('d-none');
                hourlyInput.removeAttribute('required');
                monthlyInput.setAttribute('required', 'required');
            }
        }
        document.addEventListener('DOMContentLoaded', toggleRateFields);
    </script>
    <?php
    require_once 'web-footer.php';
    ?>
</body>

</html>