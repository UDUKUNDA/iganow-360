<?php
require 'header.php';
require_once '../config/config.php';
require_once '../config/database.php';

// if (!isLoggedIn() || $_SESSION['user_type'] !== 'student') {
//     header("Location: login.php");
//     exit();
// }

$db = new Database();
$conn = $db->getConnection();

$tutor_id = isset($_GET['tutor_id']) ? intval($_GET['tutor_id']) : 0;
$tutor_stmt = $conn->prepare("SELECT u.id, u.first_name, u.last_name, tp.hourly_rate, tp.month_rate
    FROM users u JOIN tutor_profiles tp ON u.id = tp.user_id 
    WHERE u.id = ? AND u.user_type = 'tutor'");
$tutor_stmt->execute([$tutor_id]);
$tutor = $tutor_stmt->fetch(PDO::FETCH_ASSOC);

if (!$tutor) {
    die("Tutor not found.");
}

$subjects_stmt = $conn->prepare("SELECT s.id, s.name 
    FROM tutor_subjects ts 
    JOIN subjects s ON ts.subject_id = s.id 
    JOIN tutor_profiles tp ON ts.tutor_id = tp.id 
    WHERE tp.user_id = ?");
$subjects_stmt->execute([$tutor_id]);
$subjects = $subjects_stmt->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id = $_SESSION['user_id'];
    $subject_id = $_POST['subject_id'];
    $date = $_POST['session_date'];
    $start_time = $_POST['start_time'];
    $end_time = $_POST['end_time'];
    $session_type = $_POST['session_type'];
    $location = $_POST['location'] ?? null;
    $billing_type = $_POST['billing_type'];

    if ($billing_type === 'per_hour') {
        $hourly_rate = floatval($tutor['hourly_rate']);
        $month_rate = 0;
        $duration = (strtotime($end_time) - strtotime($start_time)) / 60;
        $total = $hourly_rate * ($duration / 60);
    } else {
        $hourly_rate = 0;
        $month_rate = floatval($tutor['month_rate']);
        $duration = 0; // Duration is not applicable for monthly
        $total = $month_rate;
    }

    $commission_rate = 15;
    $commission = $total * ($commission_rate / 100);
    $tutor_amount = $total - $commission;

    // Start a transaction for atomicity
    $conn->beginTransaction();

    try {
        $stmt = $conn->prepare("INSERT INTO sessions (
            student_id, tutor_id, subject_id, session_date, start_time, end_time, duration_minutes,
            session_type, location, meeting_link, status, hourly_rate, month_rate, total_amount,
            commission_rate, commission_amount, tutor_amount
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, '', 'pending', ?, ?, ?, ?, ?, ?)");

        $stmt->execute([
            $student_id,
            $tutor_id,
            $subject_id,
            $date,
            $start_time,
            $end_time,
            $duration,
            $session_type,
            $location,
            $hourly_rate,
            $month_rate,
            $total,
            $commission_rate,
            $commission,
            $tutor_amount
        ]);

        // Update the tutor_profiles availability_status to 'unavailable'
        $update_tutor_profile_stmt = $conn->prepare("UPDATE tutor_profiles SET availability_status = 'unavailable' WHERE user_id = ?");
        $update_tutor_profile_stmt->execute([$tutor_id]);

        $conn->commit(); // Commit the transaction if both operations succeed

        echo '<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>';
        echo '<script>
            Swal.fire({
                title: "Session Booked!",
                text: "Your session has been successfully booked. To confirm your booking, please proceed with the payment.",
                icon: "success",
                confirmButtonText: "OK"
            }).then(() => {
                window.location.href = "payment-history.php?booked=success";
            });
        </script>';
        exit();
    } catch (PDOException $e) {
        $conn->rollBack(); // Rollback on error
        error_log("Booking error: " . $e->getMessage()); // Log the error for debugging
        echo '<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>';
        echo '<script>
            Swal.fire({
                title: "Booking Error!",
                text: "There was an error booking your session. Please try again later.",
                icon: "error",
                confirmButtonText: "OK"
            }).then(() => {
                window.location.href = "book-tutor.php?tutor_id=' . $tutor_id . '"; // Redirect back to booking page
            });
        </script>';
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Book <?= htmlspecialchars($tutor['first_name']) ?> | IgaNow</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet"> 
    <style>
        .book-session-card {
            max-width: 600px;
            margin: 2rem auto;
            border-radius: 1rem;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }
        .form-control:focus, .form-select:focus {
            border-color: #007bff;
            box-shadow: 0 0 0 0.25rem rgba(0, 123, 255, 0.25);
        }
        .rate-display {
            background-color: #f8f9fa;
            border-radius: 0.5rem;
            padding: 1rem;
            margin-top: 1rem;
            border: 1px solid #e9ecef;
        }
        .rate-display h5 {
            color: #007bff;
        }
        .nav-link.active_find {
        background-color:rgb(124, 67, 3);
        /* Bootstrap primary color */
        color: #fff !important;
        font-weight: bold;
        border-radius: 0.375rem;
        /* rounded corners */
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.15);
        transition: background-color 0.3s ease;
    }

    .nav-link.active_find i {
        color: #fff !important;
    }
    </style>
        

</head>
<body class="bg-light">
    <div class="dashboard-wrapper py-5">
        <div class="container-fluid">
            <div class="book-session-card bg-white p-4">
                <h2 class="mb-4 text-center">Book a Session with <?= htmlspecialchars($tutor['first_name'] . ' ' . $tutor['last_name']) ?></h2>
                <form method="POST" id="booking_form">
                    <div class="mb-3">
                        <label for="subject_id" class="form-label">Subject</label>
                        <select name="subject_id" id="subject_id" class="form-select" required>
                            <?php foreach ($subjects as $subject): ?>
                                <option value="<?= $subject['id'] ?>"><?= htmlspecialchars($subject['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label for="session_date" class="form-label">Date</label>
                            <input type="hidden" name="session_date" id="session_date" class="form-control" min="<?= date('Y-m-d') ?>" >
                        </div>
                        <div class="col-md-4">
                            <label for="start_time" class="form-label">Start Time</label>
                            <input type="hidden" name="start_time" id="start_time" class="form-control" >
                        </div>
                        <div class="col-md-4">
                            <label for="end_time" class="form-label">End Time</label>
                            <input type="hidden" name="end_time" id="end_time" class="form-control" >
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="session_type" class="form-label">Session Type</label>
                        <select name="session_type" id="session_type" class="form-select">
                            <option value="online">Online</option>
                            <option value="in-person">In-Person</option>
                        </select>
                    </div>
                    
                    <div class="mb-3" id="location_bo">
                        <label for="location" class="form-label">Your Location</label>
                        <input type="text" name="location" id="location" class="form-control" placeholder="e.g., Kimironko, Kigali" required>
                    </div>

                    <div class="mb-3">
                        <!-- <input type="text" name="location" id="location" class="form-control" placeholder="e.g., Kimironko, Kigali" required>1 -->
                        <label for="billing_type" class="form-label">Billing Type</label>
                        <select class="form-select" name="billing_type" id="billing_type" onchange="toggleRateInput()" required>
                            <?php if ($tutor['hourly_rate'] > 0): ?>
                                <option value="per_hour">Per Hour</option>
                            <?php endif; ?>
                            <?php if ($tutor['month_rate'] > 0): ?>
                                <option value="per_month">Per Month</option>
                            <?php endif; ?>
                        </select>
                    </div>
                    
                    <?php if ($tutor['hourly_rate'] > 0.00): ?>
                        <div class="mb-3" id="hour_rate_field">
                            <input type="hidden" name="hourly_rate" value="<?= htmlspecialchars($tutor['hourly_rate']) ?>">
                            <div class="rate-display">
                                <h5 class="mb-0">Hourly Rate: <span class="text-success"><?= formatCurrency($tutor['hourly_rate']) ?></span></h5>
                                <p class="mb-0 text-muted small">The final price will be calculated based on the session duration.</p>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if ($tutor['month_rate'] > 0.00): ?>
                        <div class="mb-3" id="month_rate_field">
                             <input type="hidden" name="month_rate" value="<?= htmlspecialchars($tutor['month_rate']) ?>">
                            <div class="rate-display">
                                <h5 class="mb-0">Monthly Rate: <span class="text-success"><?= formatCurrency($tutor['month_rate']) ?></span></h5>
                                <p class="mb-0 text-muted small">This is a fixed monthly fee.</p>
                            </div>
                        </div>
                    <?php endif; ?>

                    <div class="rate-display" id="total_price_display" style="display:none;">
                        <h5>Estimated Total: <span id="total_price_amount" class="text-success"></span></h5>
                    </div>

                    <div class="d-grid mt-4">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="fas fa-calendar-plus me-2"></i> Book Session
                        </button>
                    </div>
                </form>
            </div>
        </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        // Function to toggle between per-hour and per-month rate display
        function toggleRateInput() {
            const billingType = document.getElementById('billing_type').value;
            const hourField = document.getElementById('hour_rate_field');
            const monthField = document.getElementById('month_rate_field');

            if (hourField) { // Check if element exists before accessing style
                hourField.style.display = (billingType === 'per_hour') ? 'block' : 'none';
            }
            if (monthField) { // Check if element exists before accessing style
                monthField.style.display = (billingType === 'per_month') ? 'block' : 'none';
            }
            updateTotalPrice();
        }

        // Function to toggle location field visibility
        function toggleLocationField() {
            const sessionType = document.getElementById('session_type').value;
            const locationBox = document.getElementById('location_box');
            const locationInput = document.getElementById('location');

            if (sessionType === 'in-person') {
                locationBox.style.display = 'block';
                locationInput.setAttribute('required', 'required');
            } else {
                locationBox.style.display = 'none';
                locationInput.removeAttribute('required');
            }
        }

        // Function to calculate and update the total price
        function updateTotalPrice() {
            const billingType = document.getElementById('billing_type').value;
            const totalPriceDisplay = document.getElementById('total_price_display');
            const totalPriceAmount = document.getElementById('total_price_amount');

            if (billingType === 'per_hour') {
                const startTime = document.getElementById('start_time').value;
                const endTime = document.getElementById('end_time').value;
                const hourlyRate = <?= json_encode($tutor['hourly_rate']) ?>;
                
                if (startTime && endTime && hourlyRate) {
                    const start = new Date(`2000/01/01 ${startTime}`);
                    const end = new Date(`2000/01/01 ${endTime}`);
                    let durationInMinutes = (end - start) / (1000 * 60);

                    if (durationInMinutes <= 0) {
                        totalPriceDisplay.style.display = 'none';
                        return;
                    }

                    let total = (durationInMinutes / 60) * hourlyRate;
                    totalPriceAmount.textContent = `RWF ${Math.round(total).toLocaleString()}`;
                    totalPriceDisplay.style.display = 'block';
                } else {
                    totalPriceDisplay.style.display = 'none';
                }

            } else if (billingType === 'per_month') {
                const monthlyRate = <?= json_encode($tutor['month_rate']) ?>;
                if (monthlyRate) {
                    totalPriceAmount.textContent = `RWF ${Math.round(monthlyRate).toLocaleString()}`;
                    totalPriceDisplay.style.display = 'block';
                }
            }
        }

        // Event listeners
        document.addEventListener('DOMContentLoaded', () => {
            toggleRateInput();
            toggleLocationField();

            const sessionTypeField = document.getElementById('session_type');
            sessionTypeField.addEventListener('change', toggleLocationField);

            const startTimeInput = document.getElementById('start_time');
            const endTimeInput = document.getElementById('end_time');
            const billingTypeInput = document.getElementById('billing_type');
            
            startTimeInput.addEventListener('change', updateTotalPrice);
            endTimeInput.addEventListener('change', updateTotalPrice);
            billingTypeInput.addEventListener('change', updateTotalPrice);
        });
    </script>
    
    <?php require 'footer.php'; ?>
</body>
</html>