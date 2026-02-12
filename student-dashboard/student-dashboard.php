<?php
require 'header.php';
require_once '../config/database.php';
$db = new Database();
$conn = $db->getConnection();

$studentId = $_SESSION['user_id'] ?? 0;
$profileImage = $_SESSION['profile_image'] ?? 'default.png';
$firstName = $_SESSION['first_name'] ?? 'Student';
$lastName = $_SESSION['last_name'] ?? '';
$email = $_SESSION['email'] ?? '';

$completedSessions = 0;
$pendingSessions = 0;
$upcomingSessions = 0;
$totalSpent = 0.00;
$recentSessions = [];
$upcomingSessionList = [];
$recentPayments = [];

try {
    // Completed Sessions
    $stmt = $conn->prepare("SELECT COUNT(*) FROM sessions WHERE student_id = ? AND status = 'completed'");
    $stmt->execute([$studentId]);
    $completedSessions = $stmt->fetchColumn();

    // Pending Sessions
    $stmt = $conn->prepare("SELECT COUNT(*) FROM sessions WHERE student_id = ? AND status = 'pending'");
    $stmt->execute([$studentId]);
    $pendingSessions = $stmt->fetchColumn();

    // Upcoming Sessions Count
    $stmt = $conn->prepare("SELECT COUNT(*) FROM sessions WHERE student_id = ? AND status = 'scheduled' AND session_date >= NOW()");
    $stmt->execute([$studentId]);
    $upcomingSessions = $stmt->fetchColumn();

    // Total Spent
    $stmt = $conn->prepare("SELECT IFNULL(SUM(amount), 0) FROM payments WHERE payer_id = ? AND status = 'completed'");
    $stmt->execute([$studentId]);
    $totalSpent = $stmt->fetchColumn();

    // Recent Sessions (latest 5)
    $stmt = $conn->prepare("SELECT s.session_date, s.status, CONCAT(t.first_name, ' ', t.last_name) AS tutor_name 
                            FROM sessions s
                            JOIN users t ON s.tutor_id = t.id
                            WHERE s.student_id = ?
                            ORDER BY s.session_date DESC
                            LIMIT 5");
    $stmt->execute([$studentId]);
    $recentSessions = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Upcoming Booked Sessions List (next 3)
    $stmt = $conn->prepare("SELECT s.session_date, s.start_time, s.end_time, CONCAT(t.first_name, ' ', t.last_name) AS tutor_name 
                            FROM sessions s
                            JOIN users t ON s.tutor_id = t.id
                            WHERE s.student_id = ? AND s.status = 'Confirmed' AND s.session_date >= CURDATE()
                            ORDER BY s.session_date ASC
                            LIMIT 5");
    $stmt->execute([$studentId]);
    $upcomingSessionList = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Recent Payments (latest 5)
    $stmt = $conn->prepare("SELECT amount, paid_at, payment_method FROM payments 
                            WHERE payer_id = ? AND status = 'completed'
                            -- ORDER BY payment_date DESC
                            LIMIT 5");
    $stmt->execute([$studentId]);
    $recentPayments = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (Exception $e) {
    // Handle error silently
}
?>

<style>
    .nav-link.active_dashb {
        background-color: rgb(124, 67, 3);
        color: #fff !important;
        font-weight: bold;
        border-radius: 0.375rem;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.15);
        transition: background-color 0.3s ease;
    }

    .nav-link.active_dash i {
        color: #fff !important;
    }
</style>

<div class="dashboard-wrapper">
    <div class="container-fluid dashboard-content py-4">
        <div class="row mb-4">
            <div class="col-md-12 d-flex align-items-center">
                <!-- <img src="../uploads/<?php echo htmlspecialchars($profileImage); ?>" alt="Profile Picture"
                    class="rounded-circle mr-3" width="80" height="80"> -->
                <div>
                    <h3>Welcome, <?php echo htmlspecialchars("$firstName $lastName"); ?>!</h3>
                    <p class="text-muted"><?php echo htmlspecialchars($email); ?></p>
                </div>
            </div>
        </div>

        <!-- Dashboard Stats -->
        <div class="row">
            <div class="col-lg-3 col-md-4 mb-4">
                <div class="card text-white bg-success">
                    <div class="card-body">
                        <h5><i class="fas fa-check-circle"></i> Completed Sessions</h5>
                        <p class="card-text"><?php echo $completedSessions; ?></p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-4 mb-4">
                <div class="card text-white bg-warning">
                    <div class="card-body">
                        <h5><i class="fas fa-hourglass-half"></i> Pending Sessions</h5>
                        <p class="card-text"><?php echo $pendingSessions; ?></p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-4 mb-4">
                <div class="card text-white bg-primary">
                    <div class="card-body">
                        <h5><i class="fas fa-calendar-alt"></i> Upcoming Sessions</h5>
                        <p class="card-text"><?php echo $upcomingSessions; ?></p>
                    </div>
                </div>
            </div>
            <!-- <div class="col-lg-3 col-md-6 mb-4">
                <div class="card text-white bg-info">
                    <div class="card-body">
                        <h5><i class="fas fa-dollar-sign"></i> Total Spent</h5>
                        <p class="card-text"><?php echo number_format($totalSpent, 2); ?> RWF</p>
                    </div>
                </div>
            </div> -->
        </div>

        <!-- Quick Actions -->
        <div class="row mb-4">
            <div class="col-md-12">
                <h4>Quick Actions</h4>
                <div class="btn-group" role="group">
                    <a href="find-tutors.php" class="btn btn-primary"><i class="fas fa-search"></i> Search Tutors</a>
                    <a href="find-tutors.php" class="btn btn-success"><i class="fas fa-calendar-plus"></i> Book
                        Session</a>
                    <a href="attend-sessions.php" class="btn btn-warning"><i class="fas fa-book"></i> Attend Session</a>
                    <a href="payment-history.php" class="btn btn-info"><i class="fas fa-credit-card"></i> Make
                        Payments</a>
                </div>
            </div>
        </div>

        <!-- Recent Sessions -->
        <div class="row">
            <div class="col-md-6 mb-4">
                <h4>Recent Sessions</h4>
                <div class="row">
                    <?php if ($recentSessions): ?>
                        <?php foreach ($recentSessions as $s): ?>
                            <div class="col-md-4 mb-3">
                                <div class="card h-100 border-<?= match ($s['status']) {
                                    'completed' => 'success',
                                    'pending' => 'warning',
                                    'scheduled' => 'primary',
                                    default => 'secondary'
                                } ?>">
                                    <div class="card-body">
                                        <h5 class="card-title">
                                            <?= htmlspecialchars($s['tutor_name']) ?>
                                        </h5>
                                        <p class="card-text mb-1">
                                            <i class="fas fa-calendar-alt"></i>
                                            <?= date('Y-m-d H:i', strtotime($s['session_date'])) ?>
                                        </p>
                                        <span class="badge bg-<?= match ($s['status']) {
                                            'completed' => 'success',
                                            'pending' => 'warning',
                                            'scheduled' => 'primary',
                                            default => 'secondary'
                                        } ?>">
                                            <?= ucfirst($s['status']) ?>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="col-md-12">
                            <p>No recent sessions found.</p>
                        </div>
                    <?php endif; ?>
                </div>

            </div>

            <!-- Upcoming Booked Sessions -->
            <div class="col-md-6 mb-4">
                <h4>Upcoming Booked Sessions</h4>
                <?php if ($upcomingSessionList): ?>
                    <ul class="list-group">
                        <?php foreach ($upcomingSessionList as $u): ?>
                            <li class="list-group-item">
                                <strong><?= htmlspecialchars($u['tutor_name']) ?></strong> on
                                <?= date('D, M d', strtotime($u['session_date'])) ?> <br>
                                <small><?= date('H:i', strtotime($u['start_time'])) ?> -
                                    <?= date('H:i', strtotime($u['end_time'])) ?></small>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <p>No upcoming sessions.</p><?php endif; ?>
            </div>
        </div>

        <!-- Recent Payments -->
        <div class="row">
            <div class="col-md-12">
                <h4>Recent Payments</h4>
                <div class="row">
                    <?php if ($recentPayments): ?>
                        <?php foreach ($recentPayments as $p): ?>
                            <div class="col-md-4 mb-3">
                                <div class="card border-info h-100">
                                    <div class="card-body">
                                        <h5 class="card-title text-info">
                                            <?= number_format($p['amount'], 2) ?> RWF
                                        </h5>
                                        <p class="card-text mb-1">
                                            <i class="fas fa-calendar-alt"></i>
                                            <?= date('Y-m-d', strtotime($p['paid_at'])) ?>
                                        </p>
                                        <p class="card-text">
                                            <i class="fas fa-credit-card"></i>
                                            <?= ucfirst($p['payment_method']) ?>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p>No recent payments made.</p>
                    <?php endif; ?>
                </div>

            </div>
        </div>


        <?php require 'footer.php'; ?>