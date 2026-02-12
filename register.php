<?php
require 'vendor/autoload.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once 'config/config.php';
require_once 'config/database.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_type = $_POST['user_type'];
    $first_name = trim($_POST['first_name']);
    $last_name = trim($_POST['last_name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $recaptcha_response = $_POST['g-recaptcha-response'];

    // Validate reCAPTCHA first
    if (empty($recaptcha_response)) {
        $error = 'Please complete the reCAPTCHA verification';
    } else {
        $secretKey = "6LeCoLErAAAAAPyzW6PTje3JE0k29AluuVwEclGH"; 
        $userIP = $_SERVER['REMOTE_ADDR'];
    
        $url = "https://www.google.com/recaptcha/api/siteverify?secret=$secretKey&response=$recaptcha_response&remoteip=$userIP";
    
        $response = file_get_contents($url);
        $response = json_decode($response);
        
        if (!$response->success) {
            $error = 'Robot Verification Failed. Please try again.';
        } 
    }

    // If reCAPTCHA passed, continue with other validations
    if (empty($error)) {
        if (empty($user_type) || empty($first_name) || empty($last_name) || empty($email) || empty($phone) || empty($password)) {
            $error = 'Please fill in all fields';
        } elseif ($password !== $confirm_password) {
            $error = 'Passwords do not match';
        } elseif (strlen($password) < 6) {
            $error = 'Password must be at least 6 characters long';
        } else {
            $database = new Database();
            $db = $database->getConnection();

            // Check if email or phone already exists
            $check_query = "SELECT id FROM users WHERE email = ? OR phone = ?";
            $check_stmt = $db->prepare($check_query);
            $check_stmt->execute([$email, $phone]);

            if ($check_stmt->fetch()) {
                $error = 'Email or phone number already registered';
            } else {
                // Insert new user
                $password_hash = password_hash($password, PASSWORD_DEFAULT);

                $insert_query = "INSERT INTO users (user_type, first_name, last_name, email, phone, password_hash, is_verified) 
                                VALUES (?, ?, ?, ?, ?, ?, 1)";
                $insert_stmt = $db->prepare($insert_query);

                if ($insert_stmt->execute([$user_type, $first_name, $last_name, $email, $phone, $password_hash])) {
                    $user_id = $db->lastInsertId();

                    // Create profile based on user type
                    if ($user_type == 'tutor') {
                        $profile_query = "INSERT INTO tutor_profiles (user_id, hourly_rate) VALUES (?, 0)";
                        $profile_stmt = $db->prepare($profile_query);
                        $profile_stmt->execute([$user_id]);
                    } elseif ($user_type == 'student' || $user_type == 'parent') {
                        $profile_table = $user_type . '_profiles';
                        $profile_query = "INSERT INTO $profile_table (user_id) VALUES (?)";
                        $profile_stmt = $db->prepare($profile_query);
                        $profile_stmt->execute([$user_id]);
                    }

                    // Send email based on user type
                    $mail = new PHPMailer(true);
                    
                    try {
                        // Server settings
                        $mail->isSMTP();
                        $mail->Host = 'iganow.tech';
                        $mail->SMTPAuth = true;
                        $mail->Username = 'support@iganow.tech';
                        $mail->Password = 'Iganow@2025';
                        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                        $mail->Port = 587;
                        $mail->CharSet = 'UTF-8';
                        $mail->Encoding = 'base64';

                        // Recipients
                        $mail->setFrom('support@iganow.tech', 'IgaNow');
                        $mail->addAddress($email);

                        // Content
                        $mail->isHTML(true);
                        
                        if ($user_type == 'parent') {
                            $mail->Subject = 'Welcome to IgaNow â€“ Let\'s Support Your Child\'s Learning Together';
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
                                        background: linear-gradient(rgba(255, 255, 255, 0.8), rgba(255, 255, 255, 0.8)), 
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
                                        <h2>Welcome to IgaNow  Family!</h2>
                                        
                                        <p>Dear $first_name $last_name</p>
                                        <p>Thank you for registering with IgaNow, Rwanda's trusted tutoring platform. </p>
                                        
                                        <p>You now have access to qualified local tutors who can support your child across all academic levels, from primary to advanced, in both formal education (school subjects) and informal learning (languages, digital skills, life skills, and more).</p>
                                        <p>Whether you already have a tutor in mind or need our help choosing one, we're here to support you every step of the way.</p>
                                        
                                        <p>Join Our Parents' WhatsApp Group</p>
                                        <p>Stay connected, receive tips, updates, and share experiences with other IgaNow parents. </p>
                                         
                                        <p><a href='https://wa.me/‪250792880567‬' target='_blank' style='background-color:#25D366; color:white; padding:10px 15px; border-radius:5px; text-decoration:none;'>
                                            ðŸ’¬ Chat on WhatsApp
                                        </a></p>
                                        <br><br>
                                        <p>ðŸ“ž Call us: +250 787314904 </p>
                                        <p> ðŸ’¬ WhatsApp us anytime: 0738697377</p>
                                        <p>ðŸ“§ Email: support@iganow.tech </p>

                                        <br>
                                        <p>We look forward to helping your child learn, grow, and succeed together. </p>
                                     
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
                                        <p>2025 iganow.tech . All rights reserved.</p>
                                        <p>Kigali Rwanda</p>
                                    </div>
                                </div>
                            </body>
                            </html>
                            ";
                        } elseif ($user_type == 'student') {
                            $mail->Subject = 'Welcome to IgaNow â€“ Your Learning Journey Starts Here!';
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
                                        background: linear-gradient(rgba(255, 255, 255, 0.8), rgba(255, 255, 255, 0.8)), 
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
                                        <h2>ðŸŽ‰ Welcome to IgaNow!!</h2>
                                        
                                        <p>Dear $first_name $last_name</p>
                                        
                                        <p>Thank you for joining Rwanda's most trusted tutoring platform.</p>
                                        <p>You now have access to a wide variety of qualified and verified tutors who teach across all levels, from primary to advanced, and in both formal education (school subjects) and informal education (languages, digital skills, life skills, Interviews and Test Preps.).</p>
                                        
                                        <p> Feel free to explore and choose the right tutor for your goals, or if you would like help, we are happy to guide you.</p>
                                        
                                        <br><br>
                                        <p>ðŸ“ž Call us: +250 787314904 </p>
                                        <p> ðŸ’¬ WhatsApp us anytime: 0738697377</p>
                                        <p>ðŸ“§ Email: support@iganow.tech </p>

                                        <br>
                                        <p>We look forward to helping your child learn, grow, and succeed together. </p>
                                        
                                        <p>We are excited to support you every step of the way.</p>
                                        <p>Let's make your learning journey easier, smarter, and more personal together. </p>
                                        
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
                                        <p> 2025 iganow.tech . All rights reserved.</p>
                                        <p>Kigali Rwanda</p>
                                    </div>
                                </div>
                            </body>
                            </html>
                            ";
                        } elseif ($user_type == 'tutor') {
                            $mail->Subject = 'Welcome to IgaNow â€“ Join Our Tutoring Community!';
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
                                        background: linear-gradient(rgba(255, 255, 255, 0.8), rgba(255, 255, 255, 0.8)), 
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
                                        <h2>Welcome to IgaNow, $first_name!</h2>
                                        
                                        <p>Dear $first_name $last_name</p>
                                        <p>Thank you for joining IgaNow as a tutor. We're excited to have you as part of our community of educators.</p>
                                        
                                        <p>As a tutor on our platform, you'll have the opportunity to connect with students across Rwanda, share your knowledge, and make a meaningful impact on their learning journey.</p>
                                        
                                        <p>Next steps:</p>
                                        <ol>
                                            <li>Complete your tutor profile with your qualifications and experience</li>
                                            <li>Set your availability schedule</li>
                                            <li>Define your areas of expertise and subjects you can teach</li>
                                        </ol>
                                        
                                        <br><br>
                                        <p>ðŸ“ž Call us: +250 787314904 </p>
                                        <p> ðŸ’¬ WhatsApp us anytime: 0738697377</p>
                                        <p>ðŸ“§ Email: support@iganow.tech </p>

                                        <br>
                                        <p>We're here to support you in building your tutoring practice.</p>
                                        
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
                                        <p>2025 iganow.tech . All rights reserved.</p>
                                        <p>Kigali Rwanda</p>
                                    </div>
                                </div>
                            </body>
                            </html>
                            ";
                        }
                        
                        $mail->send();
                        $success = 'Account created successfully! A welcome email has been sent.';
                    } catch (Exception $e) {
                        // Still mark as success but note email issue
                        $success = 'Account created successfully! However, the welcome email could not be sent: ' . $mail->ErrorInfo;
                    }
                } else {
                    $error = 'Registration failed. Please try again.';
                }
            }
        }
    }
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>IgaNow - Find Your Perfect Tutor in Rwanda</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">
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
                    <a class="nav-link active" href="login.php"><button class="btn btn-outline-primary rounded-3">Sign
                            In</button></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="register.php"><button class="btn btn-outline-primary rounded-3"> Sign
                            Up</button></a>
                </li>
            </ul>
        </div>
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
        right: 0px; /* Flush to the right side */
        z-index: 1000;
        background-color: #25D366;
        color: white;
        border-radius: 20px 0 0 20px; /* Rounded only on the left side */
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

    </nav>
    <div class="container">
        <div class="row justify-content-center align-items-center min-vh-100 py-5">
            <div class="col-md-8 col-lg-6">
                <div class="card shadow-lg border-0">
                    <div class="card-body p-5">
                        <div class="text-center mb-4">
                            <h2 class="fw-bold text-primary">
                                <img src="img/gblogo.png" style="width: 10rem;" alt="">
                            </h2>
                            <p class="text-muted">Create your account and start learning!</p>
                        </div>

                        <?php if ($error): ?>
                            <div class="alert alert-danger" role="alert">
                                <i class="fas fa-exclamation-triangle me-2"></i><?php echo $error; ?>
                            </div>
                        <?php endif; ?>

                        <?php if ($success): ?>
                            <div class="alert alert-success" role="alert">
                                <i class="fas fa-check-circle me-2"></i><?php echo $success; ?>
                                <a href="login.php" class="alert-link">Sign In now</a>
                            </div>
                        <?php endif; ?>

                        <form method="POST">
                            <div class="mb-3">
                                <label for="user_type" class="form-label">I am a:</label>
                                <select class="form-select" id="user_type" name="user_type" required>
                                    <option value="">Select your role</option>
                                    <option value="student" <?php echo ($_POST['user_type'] ?? '') == 'student' ? 'selected' : ''; ?>>Student</option>
                                    <option value="parent" <?php echo ($_POST['user_type'] ?? '') == 'parent' ? 'selected' : ''; ?>>Parent</option>
                                    <!-- <option value="tutor" <?php echo ($_POST['user_type'] ?? '') == 'tutor' ? 'selected' : ''; ?>>Tutor</option> -->
                                </select>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="first_name" class="form-label">First Name</label>
                                    <input type="text" class="form-control" id="first_name" name="first_name"
                                        value="<?php echo htmlspecialchars($_POST['first_name'] ?? ''); ?>" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="last_name" class="form-label">Last Name</label>
                                    <input type="text" class="form-control" id="last_name" name="last_name"
                                        value="<?php echo htmlspecialchars($_POST['last_name'] ?? ''); ?>" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label">Email Address</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                    <input type="email" class="form-control" id="email" name="email"
                                        value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="phone" class="form-label">Phone Number</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-phone"></i></span>
                                    <input type="number" class="form-control" id="phone" name="phone"
                                        placeholder="+250788000000"
                                        value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>" required>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="password" class="form-label">Password</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                        <input type="password" class="form-control" id="password" name="password"
                                            required>
                                        <button class="btn btn-outline-secondary" type="button"
                                            onclick="togglePassword()">
                                            <i class="fas fa-eye" id="toggleIcon"></i>
                                        </button>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="confirm_password" class="form-label">Confirm Password</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                        <input type="password" class="form-control" id="confirm_password"
                                            name="confirm_password" required>
                                    </div>
                                </div>
                            </div>
                            
                             <!-- Google reCAPTCHA -->
                            <div class="g-recaptcha col-12" data-sitekey="6LeCoLErAAAAACDqhmfd87361B6Fu7NRgunq-Egt"></div>

                            <div class="mb-3 form-check">
                                <input type="checkbox" class="form-check-input" id="terms" required>
                                <label class="form-check-label" for="terms">
                                    I agree to the <a href="terms.php" target="_blank">Terms of Service</a> and
                                    <a href="terms.php" target="_blank">Privacy Policy</a>
                                </label>
                            </div>

                            <button type="submit" class="btn btn-primary w-100 mb-3">
                                <i class="fas fa-user-plus me-2"></i>Create Account
                            </button>
                        </form>

                        <hr class="my-4">

                        <div class="text-center">
                            <p class="mb-0">Already have an account?
                                <a href="login.php" class="text-primary text-decoration-none fw-bold">Sign in here</a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const toggleIcon = document.getElementById('toggleIcon');

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.classList.remove('fa-eye');
                toggleIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                toggleIcon.classList.remove('fa-eye-slash');
                toggleIcon.classList.add('fa-eye');
            }
        }
    </script>



<!-- Load reCAPTCHA API -->
<script src="https://www.google.com/recaptcha/api.js" async defer></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <?php
    require_once 'web-footer.php';
    ?>