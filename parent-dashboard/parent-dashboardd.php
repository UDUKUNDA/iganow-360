<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Oops! Something Went Wrong</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Favicon -->
    <link href="../img/logo.png" rel="icon">

    <!-- SweetAlert2 CDN -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Toastify CDN -->
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">

    <style>
        body {
            margin: 0;
            background: #f0f8ff;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #333;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            padding: 20px;
        }

        h1 {
            font-size: 3rem;
            color: #ff4d4f;
        }

        p {
            font-size: 1.2rem;
            max-width: 600px;
        }

        .emoji {
            font-size: 4rem;
            cursor: pointer;
            animation: shake 1.5s infinite;
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
        }

        .buttons {
            margin-top: 20px;
        }

        button {
            padding: 10px 20px;
            margin: 0 10px;
            font-size: 1rem;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            transition: 0.3s;
        }

        .retry-btn {
            background-color: #007bff;
            color: white;
        }

        .feedback-btn {
            background-color: #6c757d;
            color: white;
        }

        .countdown {
            font-weight: bold;
            margin-top: 15px;
            color: #555;
        }

        .tips {
            margin-top: 20px;
            font-style: italic;
            color: #666;
        }

        textarea {
            width: 100%;
            max-width: 400px;
            height: 80px;
            padding: 10px;
            border-radius: 6px;
            border: 1px solid #ccc;
            resize: vertical;
            margin-top: 10px;
        }

        iframe {
            margin-top: 30px;
            border: none;
            border-radius: 12px;
            max-width: 100%;
        }

        .scoreboard {
            margin-top: 10px;
            font-weight: bold;
            font-size: 1rem;
            color: #28a745;
        }

        audio {
            display: none;
        }
    </style>
</head>
<body>

    <!-- Music -->
    <audio id="bg-music" loop>
        <source src="https://www.soundhelix.com/examples/mp3/SoundHelix-Song-1.mp3" type="audio/mpeg">
        Your browser does not support the audio element.
    </audio>

    <!-- Title -->
    <div class="emoji" onclick="playGame()">🤖💥</div>
    <div class="scoreboard" id="score">Clicks: 0</div>
    <h1>Oops! Something Went Wrong</h1>
    <p>We're upgrading our systems to serve you better. Meanwhile, enjoy this moment of digital chaos. 🧯</p>

    <div class="buttons">
        <button class="retry-btn" onclick="retry()">🔁 Retry</button>
        <button class="feedback-btn" onclick="giveFeedback()">💬 Send Feedback</button>
    </div>

    <div class="countdown" id="countdown">Redirecting to homepage in <span id="timer">30</span> seconds...</div>

    <div class="tips" id="tipBox">💡 Tip: You can always try turning it off and on again 😉</div>

    <!-- Meme video -->
    <!-- <iframe width="360" height="215" src="https://www.youtube.com/embed/dQw4w9WgXcQ?autoplay=0" allowfullscreen></iframe> -->

    <script>
        // Countdown Redirect
        let timeLeft = 30;
        const timerElement = document.getElementById('timer');
        const countdownInterval = setInterval(() => {
            timeLeft--;
            timerElement.textContent = timeLeft;
            if (timeLeft <= 0) {
                clearInterval(countdownInterval);
                location.href = '../'; // Redirect
            }
        }, 1000);

        // Tips Rotation
        const tips = [
            "💡 Tip: Refresh after a minute, or go grab coffee ☕",
            "💡 Tip: Try clearing cache — works like magic 🪄",
            "💡 Tip: We’re just adding awesome features for you 🛠️",
            "💡 Tip: IgaNow for all users 🤖"
        ];
        let tipIndex = 0;
        setInterval(() => {
            tipIndex = (tipIndex + 1) % tips.length;
            document.getElementById("tipBox").textContent = tips[tipIndex];
        }, 6000);

        // Retry logic
        function retry() {
            document.getElementById('bg-music').play(); // Resume music
            Swal.fire({
                title: 'Trying to reconnect...',
                text: 'We’re poking the servers... 🤞',
                icon: 'info',
                timer: 5000,
                showConfirmButton: false
            }).then(() => {
                location.reload();
            });
        }

        // Feedback
        function giveFeedback() {
            Swal.fire({
                title: 'Send us your feedback 📝',
                html: `<textarea id="feedbackText" class="swal2-textarea" placeholder="Tell us what happened..."></textarea>`,
                showCancelButton: true,
                confirmButtonText: 'Send',
                cancelButtonText: 'Close',
                preConfirm: () => {
                    const feedback = Swal.getPopup().querySelector('#feedbackText').value.trim();
                    if (!feedback) {
                        Swal.showValidationMessage('Please enter something.');
                        return false;
                    }
                    Toastify({
                        text: "Thanks! Your feedback was sent 🎉",
                        duration: 3000,
                        gravity: "bottom",
                        position: "right",
                        backgroundColor: "#198754"
                    }).showToast();
                }
            });
        }

        // Simple Click Game
        let score = 0;
        function playGame() {
            score++;
            document.getElementById('score').textContent = `Clicks: ${score}`;
            // Start music on first click (user interaction needed to play audio)
            const music = document.getElementById('bg-music');
            if (music.paused) {
                music.play().catch(() => {
                    console.log("Auto-play blocked. Will play on interaction.");
                });
            }
        }
    </script>
</body>
</html>
