<?php
require 'vendor/autoload.php';
require '../config/database.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if (!isset($_GET['email']) || empty($_GET['email'])) {
    header("Location: manage-users.php?error=Email is required");
    exit;
}

$email = trim($_GET['email']);

try {
    $db = (new Database())->getConnection();

    // Fetch user first for name details
    $stmt = $db->prepare("SELECT first_name, last_name, is_verified FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        header("Location: manage-users.php?error=Email not found");
        exit;
    }

    if ($user['is_verified'] == 1) {
        header("Location: manage-users.php?error=Already verified");
        exit;
    }

    // Update verification status
    $update = $db->prepare("UPDATE users SET is_verified = 1, email_verified_at = NOW() WHERE email = ?");
    $update->execute([$email]);

    // Send email notification
    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host = 'iganow.tech';
        $mail->SMTPAuth = true;
        $mail->Username = 'support@iganow.tech';
        $mail->Password = 'Iganow@2025';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;
        $mail->CharSet = 'UTF-8';
        $mail->Encoding = 'base64';

        $mail->setFrom('support@iganow.tech', 'IgaNow');
        $mail->addAddress($email);

        $first_name = $user['first_name'];
        $last_name = $user['last_name'];

        $mail->isHTML(true);
        $mail->Subject = "You're In! Welcome to IgaNow as a Verified Tutor ✅";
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
                            <h2>🎉 Congratulations — You’re Now a Verified Tutor on IgaNow!</h2>
                            
                            <p>Dear ,  {$first_name} {$last_name}, </p>
                            <p>Your tutor profile has been approved, and you can now start receiving student requests and begin teaching.</p>
                            
                            <p> Please make sure your availability, subjects, and profile details are always up to date this helps parents trust and choose you faster.</p>
                            <p>Already Working with a Parent? Here’s a Special Offer:</p>
                            <p>If you’re currently working with a parent or student offline (outside IgaNow), you can bring that client to the platform and enjoy 3 months of free service — no commission, no platform fees.</p>
                             <p>After those 3 months, you will begin paying the standard commission rate.  we grow together — and you enjoy all the platform’s tools and protections from day one. </p>
                              <br>
                              
                              <p>Join Our Tutors’ WhatsApp Community</p>
                               <p>Get important updates, tutor tips, and support from fellow IgaNow educators.</p>
                            
                          
                            
                            
                            <p><a href='https://wa.me/250738697377' target='_blank' style='background-color:#25D366; color:white; padding:10px 15px; border-radius:5px; text-decoration:none;'>
                                💬 Chat on WhatsApp
                            </a></p>
                            <p>Have questions? We’re here for you.</p>
                            <br><br>
                            <p>📞 Call us: +250 787314904 </p>
                            <p> 💬 WhatsApp us anytime: 0738697377</p>
                            <p>📧 Email: support@iganow.tech </p>

                            <br>
                            <p>Let’s transform learning in Rwanda — one student at a time. </p>
                         

                            
                             
                            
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
                            <p>� 2025 iganow.tech . All rights reserved.</p>
                            <p>Kigali Rwanda</p>
                        </div>
                    </div>
                </body>
                </html>

                ";

        $mail->send();

    } catch (Exception $e) {
        // Continue even if email fails, but log error
        error_log("Email error: " . $mail->ErrorInfo);
    }

    header("Location: manage-users.php?msg=Email verified successfully.");
    exit;

} catch (PDOException $e) {
    header("Location: manage-users.php?error=Database error");
    exit;
}
