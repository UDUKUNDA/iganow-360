<?php
// session_start();
require 'header.php';

require_once '../config/database.php';
$db = new Database();
$conn = $db->getConnection();

if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
}

$user_id = $_SESSION['user_id'];

// Get total sessions
$totalSessionsQuery = $conn->prepare("SELECT COUNT(*) AS total FROM sessions WHERE tutor_id = ?");
$totalSessionsQuery->execute([$user_id]);
$totalSessions = $totalSessionsQuery->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;

// Get upcoming sessions
$upcomingSessionsQuery = $conn->prepare("SELECT COUNT(*) AS total FROM sessions WHERE tutor_id = ? AND session_date >= CURDATE()");
$upcomingSessionsQuery->execute([$user_id]);
$upcomingSessions = $upcomingSessionsQuery->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;

// Monthly earnings
$monthlyEarningsQuery = $conn->prepare("SELECT SUM(tutor_amount) AS total FROM sessions WHERE tutor_id = ? AND MONTH(session_date) = MONTH(CURDATE()) AND YEAR(session_date) = YEAR(CURDATE())");
$monthlyEarningsQuery->execute([$user_id]);
$monthlyEarnings = $monthlyEarningsQuery->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;
$averageRating = 4.5;
$stars = '';
for ($i = 1; $i <= 5; $i++) {
    if ($i <= floor($averageRating)) {
        $stars .= '<i class="fas fa-star text-dark"></i>';
    } elseif ($i - 0.5 == $averageRating) {
        $stars .= '<i class="fas fa-star-half-alt text-dark"></i>';
    } else {
        $stars .= '<i class="far fa-star text-dark"></i>';
    }
}

$current_date = date('Y-m-d');

// Today's Agenda
$agendaQuery = $conn->prepare("SELECT s.*, u.first_name, u.last_name, sub.name as subject_name, u.profile_image FROM sessions s JOIN users u ON s.student_id = u.id JOIN subjects sub ON s.subject_id = sub.id WHERE s.tutor_id = ? AND s.status = 'confirmed' AND session_date = ? ORDER BY s.session_date DESC, s.start_time DESC LIMIT 5");
$agendaQuery->execute([$user_id, $current_date]);
$todaysAgenda = $agendaQuery->fetchAll(PDO::FETCH_ASSOC);

// Recent Sessions
$recentSessionsQuery = $conn->prepare("SELECT s.*, u.first_name, u.last_name, sub.name as subject_name, u.profile_image FROM sessions s JOIN users u ON s.student_id = u.id JOIN subjects sub ON s.subject_id = sub.id WHERE s.tutor_id = ? AND s.status IN ('confirmed', 'pending') AND s.session_date >= CURDATE() ORDER BY s.session_date ASC, s.start_time ASC LIMIT 3");
$recentSessionsQuery->execute([$user_id]);
$recentSessions = $recentSessionsQuery->fetchAll(PDO::FETCH_ASSOC);
?>

<style>
    .nav-link.active_dash {
        background-color: rgb(3, 124, 40);
        color: #fff !important;
        font-weight: bold;
        border-radius: 0.375rem;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.15);
        transition: background-color 0.3s ease;
    }

    .dashboard-summary-card {
        border-radius: 1rem;
        padding: 1.5rem;
        text-align: center;
        color: #fff;
        font-weight: bold;
    }
</style>

<div class="dashboard-wrapper">
    <div class="container-fluid dashboard-content py-4">
        <h4 class="text-center mb-4 text-primary">Tutor Overview Dashboard</h4>

        <!-- Summary Cards -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="dashboard-summary-card bg-primary">
                    📚<br>Total Sessions
                    <h2><?= $totalSessions ?></h2>
                </div>
            </div>
            <div class="col-md-3">
                <div class="dashboard-summary-card bg-success">
                    🗓️<br>Upcoming Sessions
                    <h2><?= $upcomingSessions ?></h2>
                </div>
            </div>
            <div class="col-md-3">
                <div class="dashboard-summary-card bg-info">
                    💸<br>Earnings This Month
                    <h2><?= number_format($monthlyEarnings, 0) ?> RWF</h2>
                </div>
            </div>
            <div class="col-md-3">
                <div class="dashboard-summary-card bg-warning ">
                    ⭐<br>Avg. Rating
                    <h2 id="starDisplay" class="star">★</h2>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Today’s Agenda -->
            <div class="col-lg-4 mb-4">
                <div class="card h-100">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">📅 Today’s Agenda</h5>
                    </div>
                    <div class="card-body">
                        <?php if (count($todaysAgenda) > 0): ?>
                            <ul class="list-group list-group-flush">
                                <?php foreach ($todaysAgenda as $agenda): ?>
                                    <li class="list-group-item">
                                        <strong><?= htmlspecialchars($agenda['first_name'] . ' ' . $agenda['last_name']) ?></strong><br>
                                        <?= htmlspecialchars($agenda['subject_name']) ?><br>
                                        <small><i class="far fa-clock"></i> <?= $agenda['start_time'] ?> | <i
                                                class="fas fa-map-marker-alt"></i>
                                            <?= htmlspecialchars($agenda['location']) ?></small>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php else: ?>
                            <p class="text-muted text-center mb-0"><i class="far fa-smile-beam"></i> No sessions today.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Upcoming Sessions -->
            <div class="col-lg-8 mb-4">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">📆 Upcoming Sessions</h5>
                        <a href="my-sessions.php" class="btn btn-outline-primary btn-sm">View All</a>
                    </div>
                    <div class="card-body">
                        <?php if (count($recentSessions) > 0): ?>
                            <div class="table-responsive">
                                <table class="table table-bordered align-middle text-center">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Student</th>
                                            <th>Subject</th>
                                            <th>Date & Time</th>
                                            <th>Status</th>
                                            <th>Amount</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($recentSessions as $session): ?>
                                            <tr>
                                                <td><?= htmlspecialchars($session['first_name'] . ' ' . $session['last_name']) ?>
                                                </td>
                                                <td><?= htmlspecialchars($session['subject_name']) ?></td>
                                                <td>
                                                    <?= date('M j, Y', strtotime($session['session_date'])) ?><br>
                                                    <?= date('g:i A', strtotime($session['start_time'])) ?>
                                                </td>
                                                <td>
                                                    <span
                                                        class="badge bg-<?= $session['status'] === 'completed' ? 'success' : ($session['status'] === 'cancelled' ? 'danger' : 'secondary') ?>">
                                                        <?= ucfirst($session['status']) ?>
                                                    </span>
                                                </td>
                                                <td><?= number_format($session['tutor_amount'], 0) ?> RWF</td>
                                                <td>
                                                    <?php if ($session['status'] === 'pending'): ?>
                                                        <button class="btn btn-sm btn-success me-1" title="Confirm"
                                                            onclick="updateSessionStatus(<?= $session['id']; ?>, 'confirmed')">
                                                            <i class="fas fa-check"></i>
                                                        </button>
                                                        <button class="btn btn-sm btn-danger" title="Cancel"
                                                            onclick="updateSessionStatus(<?= $session['id']; ?>, 'cancelled')">
                                                            <i class="fas fa-times"></i>
                                                        </button>
                                                    <?php else: ?>
                                                        <span class="text-muted">No actions</span>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <p class="text-muted text-center"><i class="far fa-smile-wink"></i> No recent sessions.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        let count = 1;
        const starDisplay = document.getElementById("starDisplay");

        function updateStars() {
            let stars = "";
            for (let i = 0; i < count; i++) {
                stars += "★";
            }
            starDisplay.textContent = stars;

            count++;
            if (count > 5) count = 1;
        }

        setInterval(updateStars, 1000); // Change every second
    </script>
    <?php require 'footer.php'; ?>