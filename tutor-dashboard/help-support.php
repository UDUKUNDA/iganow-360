<?php
require 'header.php';
require_once '../config/database.php';

if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$database = new Database();
$conn = $database->getConnection();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['subject'], $_POST['message'])) {
    $subject = trim($_POST['subject']);
    $message = trim($_POST['message']);

    if (strlen($subject) < 3 || strlen($message) < 10) {
        echo "<script>
            Swal.fire('Error', 'Subject must be at least 3 characters and message at least 10 characters.', 'error');
        </script>";
    } else {
        $stmt = $conn->prepare("INSERT INTO support_tickets (user_id, subject, message, status) VALUES (?, ?, ?, 'open')");
        if ($stmt->execute([$user_id, $subject, $message])) {
            echo "<script>
                Swal.fire('Success!', 'Your support request has been submitted.', 'success')
                    .then(() => window.location.href = 'help-support.php');
            </script>";
            exit;
        } else {
            echo "<script>
                Swal.fire('Error', 'Failed to submit your request. Please try again.', 'error');
            </script>";
        }
    }
}

// Fetch user's support tickets
$tickets_stmt = $conn->prepare("SELECT * FROM support_tickets WHERE user_id = ? ORDER BY created_at DESC");
$tickets_stmt->execute([$user_id]);
$tickets = $tickets_stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<style>
    .nav-link.active_help {
        background-color:rgb(3, 124, 40);
        /* Bootstrap primary color */
        color: #fff !important;
        font-weight: bold;
        border-radius: 0.375rem;
        /* rounded corners */
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.15);
        transition: background-color 0.3s ease;
    }

    .nav-link.active_help i {
        color: #fff !important;
    }
</style>
<div class="dashboard-wrapper">
    <div class="container-fluid dashboard-content py-4">
    <h3 class="mb-4 text-primary">🆘 Help & Support</h3>

    <div class="card mb-4">
        <div class="card-body">
            <h5>Submit a Support Request</h5>
            <form method="POST" class="mt-3">
                <div class="mb-3">
                    <label for="subject" class="form-label">Subject</label>
                    <input type="text" id="subject" name="subject" class="form-control" required minlength="3" placeholder="Brief summary">
                </div>
                <div class="mb-3">
                    <label for="message" class="form-label">Message / Details</label>
                    <textarea id="message" name="message" rows="5" class="form-control" required minlength="10" placeholder="Explain your issue or question"></textarea>
                </div>
                <div class="text-end">
                    <button type="submit" class="btn btn-primary">Submit Request</button>
                </div>
            </form>
        </div>
    </div>

    <h5>Your Support Tickets</h5>
    <div class="table-responsive">
        <table class="table table-bordered align-middle">
            <thead class="table-light">
                <tr>
                    <th>Date</th>
                    <th>Subject</th>
                    <th>Message</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($tickets) === 0): ?>
                    <tr><td colspan="4" class="text-center text-muted">No support tickets submitted yet.</td></tr>
                <?php else: ?>
                    <?php foreach ($tickets as $ticket): ?>
                        <tr>
                            <td><?= date('M d, Y h:i A', strtotime($ticket['created_at'])) ?></td>
                            <td><?= htmlspecialchars($ticket['subject']) ?></td>
                            <td><?= nl2br(htmlspecialchars($ticket['message'])) ?></td>
                            <td>
                                <?php
                                    $status = $ticket['status'];
                                    $badge = 'secondary';
                                    if ($status === 'open') $badge = 'warning';
                                    elseif ($status === 'pending') $badge = 'info';
                                    elseif ($status === 'closed') $badge = 'success';
                                ?>
                                <span class="badge bg-<?= $badge ?>"><?= ucfirst($status) ?></span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require 'footer.php'; ?>
