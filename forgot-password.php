<?php
require_once 'config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['user_email'])) {
    $email = trim($_POST['user_email']);

    // Initialize DB connection
    $database = new Database();
    $conn = $database->getConnection();

    // Check if email exists
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);

    if ($stmt->rowCount() > 0) {
        // Generate new plain password
        $newPlainPassword = substr(str_shuffle("ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnopqrstuvwxyz23456789"), 0, 8);
        $hashedPassword = password_hash($newPlainPassword, PASSWORD_DEFAULT);

        // Update hashed password in the database
        $update = $conn->prepare("UPDATE users SET password_hash = ? WHERE email = ?");
        if ($update->execute([$hashedPassword, $email])) {
            echo "<script>
                document.addEventListener('DOMContentLoaded', function() {
                    sendResetEmail('$email', '$newPlainPassword');
                });
            </script>";
        } else {
            echo "<script>alert('Failed to update password.');</script>";
        }
    } else {
        echo "<script>alert('Email not found.');</script>";
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>IgaNow | Forgot Password</title>
    <link href="img/iconiganow.png" rel="icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #01bdbdff;
            --primary-hover-color: #0056b3;
            --background-color: #f0f2f5;
            --card-background: #ffffff;
            --text-color: #333;
            --border-color: #e0e0e0;
            --shadow-light: rgba(0, 0, 0, 0.08);
        }

        body {
            font-family: 'Roboto', sans-serif;
            background-color: var(--background-color);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            padding: 20px;
            box-sizing: border-box;
        }

        .container {
            max-width: 450px;
            width: 100%;
            background: var(--card-background);
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 20px var(--shadow-light);
            text-align: center;
        }

        h2 {
            font-size: 28px;
            color: var(--text-color);
            margin-bottom: 25px;
            font-weight: 700;
        }

        p.description {
            color: #666;
            margin-bottom: 30px;
            line-height: 1.6;
            font-size: 15px;
        }

        .form-group {
            margin-bottom: 20px;
            text-align: left;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: var(--text-color);
            font-weight: 500;
            font-size: 14px;
        }

        input[type="email"] {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            font-size: 16px;
            box-sizing: border-box;
            /* Include padding in width */
            transition: border-color 0.3s ease;
        }

        input[type="email"]:focus {
            border-color: var(--primary-color);
            outline: none;
            box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.25);
        }

        .btn {
            background-color: var(--primary-color);
            color: white;
            border: none;
            padding: 12px 25px;
            width: 100%;
            border-radius: 8px;
            font-size: 17px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.3s ease, transform 0.2s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-bottom: 20px;
            /* Add margin below button for the link */
        }

        .btn:hover {
            background-color: var(--primary-hover-color);
            transform: translateY(-2px);
        }

        .btn:active {
            transform: translateY(0);
        }

        .fa-envelope {
            margin-right: 5px;
            /* Adjust spacing between icon and text */
        }

        .back-to-login {
            margin-top: 20px;
            /* Space above the link */
            font-size: 15px;
        }

        .back-to-login a {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s ease;
        }

        .back-to-login a:hover {
            color: var(--primary-hover-color);
            text-decoration: underline;
        }
    </style>
</head>
<div id="whatsapp-float" title="Chat with us on WhatsApp 📱">
    <a href="https://wa.me/250738697377" target="_blank">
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

<body>
    <div class="container">
        <h2 class="fw-bold text-primary">
                                <img src="img/gblogo.png" style="width: 10rem;" alt="">
                            </h2>
        <h2>Forgot Your Password?</h2>
        <p class="description">
            Enter your email address below and we'll send you a new password.
            Please check your inbox (and spam folder) after submitting.
        </p>
        <form method="POST" action="">
            <div class="form-group">
                <label for="user_email_input">Email Address</label>
                <input type="email" name="user_email" id="user_email_input" placeholder="e.g., yourname@example.com"
                    required>
            </div>
            <button type="submit" class="btn">
                <i class="fas fa-envelope"></i> Send Reset Link
            </button>
        </form>
        <div class="back-to-login">
            Remembered your password? <a href="login.php">Back to Login</a>
        </div>
    </div>

    <form id="formsubmit" action="" method="POST" style="display: none;">
        <input type="email" name="email" id="realEmail">
        <input type="text" name="_subject" value="IgaNow Password Reset">
        <textarea name="message" id="messageContent"></textarea>
        <input type="hidden" name="_captcha" value="false">
        <input type="hidden" name="_template" value="box">
        <input type="hidden" name="_next" value="https://iganow.tech/thanks-email.php">
    </form>

    <script>
        function sendResetEmail(toEmail, newPassword) {
            const form = document.getElementById('formsubmit');
            const emailInput = document.getElementById('realEmail');
            const msg = document.getElementById('messageContent');

            form.action = "https://formsubmit.co/" + encodeURIComponent(toEmail);
            emailInput.value = toEmail;
            msg.value = `Hello,

Your new password for IgaNow is: ${newPassword}

Please log in and change your password after login.

Thank you,
IgaNow Team`;

            form.submit();
        }
    </script>
</body>

</html>