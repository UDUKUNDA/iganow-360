<?php
require 'header.php';
require_once '../config/database.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$database = new Database();
$conn = $database->getConnection();
$filter = $_GET['filter'] ?? 'all';
$validFilters = ['all', 'pending', 'confirmed', 'completed', 'cancelled'];
$filterQuery = '';
$params = [$user_id];

if (in_array($filter, $validFilters) && $filter !== 'all') {
    $filterQuery = " AND s.status = ?";
    $params[] = $filter;
}
$sql = "SELECT s.*, u.first_name, u.last_name, u.email, u.profile_image,
               sub.name AS subject_name, p.status AS payment_status
        FROM sessions s 
        JOIN users u ON s.student_id = u.id 
        JOIN subjects sub ON s.subject_id = sub.id
        LEFT JOIN payments p ON s.id = p.session_id
        WHERE s.tutor_id = ?" . $filterQuery . "
        ORDER BY s.id DESC, s.start_time DESC";

$stmt = $conn->prepare($sql);
$stmt->execute($params);
$sessions = $stmt->fetchAll(PDO::FETCH_ASSOC);
function getStatusColor($status)
{
    return match (strtolower($status)) {
        'completed' => 'success',
        'cancelled' => 'danger',
        'confirmed' => 'primary',
        default => 'secondary',
    };
}
?>
<style>
    .col-md-1.text-center {
        min-width: 80px;
    }

    /* Make the No Actions badge more visible */
    .badge.bg-secondary {
        font-size: 0.85rem;
        cursor: default;
    }

    .nav-link.active_bookings {
        background-color:rgb(3, 124, 40);
        /* Bootstrap primary color */
        color: #fff !important;
        font-weight: bold;
        border-radius: 0.375rem;
        /* rounded corners */
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.15);
        transition: background-color 0.3s ease;
    }

    .nav-link.active_bookings i {
        color: #fff !important;
    }
</style>

<div class="dashboard-wrapper">
    <div class="container-fluid dashboard-content py-4">
        <h3 class="mb-4 text-primary">📚 My Sessions</h3>

        <!-- Filter Buttons -->
        <div class="btn-group mb-4" role="group">
            <?php
            foreach ($validFilters as $f) {
                $label = ucfirst($f);
                $color = match ($f) {
                    'pending' => 'warning',
                    'confirmed' => 'success',
                    'completed' => 'info',
                    'cancelled' => 'danger',
                    default => 'primary',
                };
                $btnClass = $filter === $f ? "btn-$color" : "btn-outline-$color";
                echo "<a href='?filter=$f' class='btn btn-sm $btnClass'>$label</a>";
            }
            ?>
        </div>

        <?php if ($sessions): ?>
            <div class="row gy-4">
                <?php foreach ($sessions as $session):
                    $commission = round($session['tutor_amount'] * 0.15);
                    $earning = $session['tutor_amount'] - $commission;
                    ?>
                    <div class="col-md-12">
                        <div class="card shadow-sm">
                            <div class="card-body">
                                <div class="row gy-2">

                                    <!-- Student Info -->
                                    <div class="col-md-3">
                                        <strong>👨‍🎓 Student</strong><br>
                                        <?= htmlspecialchars("{$session['first_name']} {$session['last_name']}") ?><br>
                                        <small class="text-muted"><?= htmlspecialchars($session['email']) ?></small>
                                    </div>

                                    <!-- Subject -->
                                    <div class="col-md-2">
                                        <strong>📚 Subject</strong><br>
                                        <?= htmlspecialchars($session['subject_name']) ?>
                                    </div>

                                    <!-- Date & Time -->
                                    <div class="col-md-2">
                                        <strong>📅 Date & Time</strong><br>
                                        <?= date('M j, Y', strtotime($session['session_date'])) ?><br>
                                        <?= date('g:i A', strtotime($session['start_time'])) ?> -
                                        <?= date('g:i A', strtotime($session['end_time'])) ?>
                                    </div>

                                    <!-- Meeting Link -->
                                    <!-- <div class="col-md-2">
                                        <strong>🔗 Meeting Link</strong><br>
                                        <?php if (!empty($session['meeting_link'])): ?>
                                            <a href="<?= htmlspecialchars($session['meeting_link']) ?>" target="_blank"
                                                class="btn btn-sm btn-outline-primary mt-1" title="Click to join the meeting">
                                                <i class="fas fa-video"></i> Join Meeting
                                            </a>
                                        <?php else: ?>
                                            <span class="text-muted"><i class="far fa-times-circle"></i> No link provided</span>
                                        <?php endif; ?>
                                    </div> -->

                                    <!-- Amounts -->
                                    <div class="col-md-2">
                                        <strong>💰 Amount</strong><br>
                                        Total: RWF <?= number_format($session['tutor_amount']) ?><br>
                                        You earn: RWF <?= number_format($earning) ?><br>
                                        Commission: RWF <?= number_format($commission) ?>
                                    </div>

                                    <!-- Status & Payment -->
                                    <div class="col-md-1">
                                        <strong>📌 Status</strong><br>
                                        <span class="badge bg-<?= getStatusColor($session['status']) ?>">
                                            <?= ucfirst($session['status']) ?>
                                        </span><br>
                                        <span
                                            class="badge bg-<?= $session['payment_status'] === 'Paid' ? 'success' : 'secondary' ?>">
                                            <?= $session['payment_status'] ?? 'Not Paid' ?>
                                        </span>
                                    </div>

                                    <!-- Actions -->
                                    <div class="col-md-1 text-center d-flex flex-column justify-content-center">
                                        <button class="btn btn-sm btn-success mb-1" title="Confirm session"
                                            onclick="confirmAction(<?= $session['id'] ?>, 'confirmed')">
                                            <i class="fas fa-check"></i>
                                        </button>
                                        <button class="btn btn-sm btn-danger" title="Cancel session"
                                            onclick="confirmAction(<?= $session['id'] ?>, 'cancelled')">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </div>


                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p class="text-muted"><i class="far fa-smile"></i> No sessions found for this filter.</p>
        <?php endif; ?>


<!-- Confirmation Script -->
<script>
    function confirmAction(sessionId, status) {
        Swal.fire({
            title: `Are you sure?`,
            text: `You are about to mark this session as "${status}".`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, do it!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = `update-session-status.php?id=${sessionId}&status=${status}`;
            }
        });
    }
</script>

<?php require 'footer.php'; ?>