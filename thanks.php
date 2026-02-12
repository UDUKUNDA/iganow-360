<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Thank You - IgaNow</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Google Fonts - Inter for a modern look -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" xintegrity="sha512-Fo3rlrZj/k7ujTnHg4CGR2D7kSs0V4LLanw2qksYuRlEzO+tcaEPQogQ0KaoGN26/zrn20ImR1DfuLWnOo7aBA==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <style>
        :root {
            --primary-color: #0d6efd; /* Bootstrap primary blue */
            --success-color: #198754; /* Bootstrap success green */
            --light-bg: #f8f9fa; /* Light background */
            --dark-text: #212529; /* Dark text */
            --muted-text: #6c757d; /* Muted text */
        }

        body {
            background-color: var(--light-bg);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            text-align: center;
            font-family: 'Inter', sans-serif;
            color: var(--dark-text);
            margin: 0; /* Remove default body margin */
        }

        .thank-you-container {
            background: linear-gradient(145deg, #ffffff, #f0f0f0);
            padding: 3.5rem 2.5rem;
            border-radius: 20px;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
            max-width: 550px;
            width: 90%; /* Responsive width */
            animation: fadeIn 0.8s ease-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .icon-wrapper {
            font-size: 4rem;
            color: var(--success-color);
            margin-bottom: 1.5rem;
            animation: bounceIn 1s ease-out;
            display: inline-block; /* For animation */
        }

        @keyframes bounceIn {
            0%, 20%, 40%, 60%, 80%, 100% {
                transition-timing-function: cubic-bezier(0.215, 0.61, 0.355, 1);
            }
            0% {
                opacity: 0;
                transform: scale3d(0.3, 0.3, 0.3);
            }
            20% {
                transform: scale3d(1.1, 1.1, 1.1);
            }
            40% {
                transform: scale3d(0.9, 0.9, 0.9);
            }
            60% {
                opacity: 1;
                transform: scale3d(1.03, 1.03, 1.03);
            }
            80% {
                transform: scale3d(0.97, 0.97, 0.97);
            }
            100% {
                opacity: 1;
                transform: scale3d(1, 1, 1);
            }
        }

        h1 {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--dark-text);
            margin-bottom: 1rem;
        }

        p {
            font-size: 1.1rem;
            line-height: 1.6;
            color: var(--muted-text);
            margin-bottom: 1.5rem;
        }

        .countdown-text {
            font-size: 0.95rem;
            color: var(--muted-text);
            margin-top: 1.5rem;
        }

        .btn-go-home {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            color: white;
            padding: 0.8rem 2rem;
            border-radius: 50px; /* Pill shape */
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .btn-go-home:hover {
            background-color: #0a58ca; /* Darker primary on hover */
            border-color: #0a58ca;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        /* Emojis styling */
        .emoji {
            font-size: 1.5em; /* Make emojis slightly larger */
            vertical-align: middle;
            margin: 0 5px;
        }

        /* Responsive adjustments */
        @media (max-width: 576px) {
            .thank-you-container {
                padding: 2.5rem 1.5rem;
            }
            h1 {
                font-size: 2rem;
            }
            p {
                font-size: 1rem;
            }
            .icon-wrapper {
                font-size: 3rem;
            }
        }
    </style>
</head>
<body>

    <div class="thank-you-container">
        <div class="icon-wrapper">
            <i class="fas fa-check-circle"></i>
        </div>
        <h1>Thank You! <span class="emoji">🎉</span></h1>
        <p>
            Your message has been successfully sent. <span class="emoji">✉️</span><br>
            We appreciate you reaching out and will get back to you shortly. <span class="emoji">🤝</span>
        </p>
        <p class="countdown-text">
            You will be redirected to the homepage in <span id="countdown">5</span> seconds...
            <span class="emoji">⏳</span>
        </p>
        <a href="index.php" class="btn btn-go-home mt-4">
            <i class="fas fa-home me-2"></i> Go to Homepage Now
        </a>
    </div>

    <script>
        let countdownElement = document.getElementById('countdown');
        let seconds = 5;
        const redirectUrl = 'index.php'; // The URL to redirect to

        function updateCountdown() {
            countdownElement.textContent = seconds;
            if (seconds === 0) {
                window.location.href = redirectUrl;
            } else {
                seconds--;
                setTimeout(updateCountdown, 1000);
            }
        }

        // Start the countdown when the page loads
        window.onload = updateCountdown;
    </script>

    <!-- Bootstrap JS Bundle (Popper included) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
