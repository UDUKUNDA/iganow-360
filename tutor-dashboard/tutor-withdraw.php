<?php
require 'header.php';
require_once '../config/database.php';

if (session_status() === PHP_SESSION_NONE) session_start();
if (!isset($_SESSION['user_id'])) {
    echo "<script>
        Swal.fire('Session Expired', 'Please login to continue.', 'warning').then(() => {
            window.location.href = '../login.php';
        });
    </script>";
    exit;
}

$user_id = $_SESSION['user_id'];
$database = new Database();
$conn = $database->getConnection();

// Get total earned from completed sessions
$earn_stmt = $conn->prepare("SELECT SUM(tutor_amount) FROM sessions WHERE tutor_id = ?");
$earn_stmt->execute([$user_id]);
$total_earned = $earn_stmt->fetchColumn() ?: 0.00;

// Get total withdrawn (excluding rejected)
$withdrew_stmt = $conn->prepare("SELECT SUM(amount) FROM withdrawals WHERE user_id = ? AND status != 'rejected'");
$withdrew_stmt->execute([$user_id]);
$total_withdrawn = $withdrew_stmt->fetchColumn() ?: 0.00;

// Available balance
$balance = $total_earned - $total_withdrawn;

// Handle form submission
$successMessage = null;
$errorMessage = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['amount'], $_POST['method'])) {
    $amount = floatval($_POST['amount']);
    $method = $_POST['method'];
    $details = trim($_POST['details']);

    if ($amount > 0 && $amount <= $balance) {
        $stmt = $conn->prepare("INSERT INTO withdrawals (user_id, amount, method, details, status, created_at) VALUES (?, ?, ?, ?, 'pending', NOW())");
        $stmt->execute([$user_id, $amount, $method, $details]);

        $successMessage = "Your withdrawal request has been submitted.";
    } else {
        $errorMessage = "Invalid withdrawal amount.";
    }
}

// Withdrawal history
$history_stmt = $conn->prepare("SELECT * FROM withdrawals WHERE user_id = ? ORDER BY created_at DESC");
$history_stmt->execute([$user_id]);
$withdrawals = $history_stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<style>
.nav-link.active_withdraw {
    background-color: rgb(3, 124, 40);
    color: #fff !important;
    font-weight: bold;
    border-radius: 0.375rem;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.15);
}
.nav-link.active_withdraw i {
    color: #fff !important;
}
</style>

<div class="dashboard-wrapper">
    <div class="container-fluid dashboard-content py-4">
        <h3 class="mb-4 text-primary">💸 Tutor Withdraw</h3>

        <?php if ($successMessage): ?>
            <script>
                Swal.fire({
                    icon: 'success',
                    title: 'Success!',
                    text: '<?= $successMessage ?>',
                }).then(() => {
                    window.location.href = 'tutor-withdraw.php';
                });
            </script>
        <?php elseif ($errorMessage): ?>
            <script>
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: '<?= $errorMessage ?>',
                });
            </script>
        <?php endif; ?>

        <div class="card mb-4">
            <div class="card-body">
                <h5>Available Balance: <span class="text-success"><?= number_format($balance, 2) ?> RWF</span></h5>
                <form method="POST" id="withdrawForm" class="row g-3 mt-3">
                    <div class="col-md-4">
                        <label class="form-label">Amount to Withdraw (RWF)</label>
                        <input type="number" step="0.01" name="amount" class="form-control" required max="<?= $balance ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Withdrawal Method</label>
                        <select name="method" class="form-select" required>
                            <option value="">Choose...</option>
                            <option value="MTN MoMo">MTN MoMo</option>
                            <option value="Airtel Money">Airtel Money</option>
                            <option value="Bank Transfer">Bank Transfer</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Account Details</label>
                        <input type="text" name="details" class="form-control" placeholder="Phone or Bank Account" required>
                    </div>
                    <div class="col-12 text-end">
                        <button type="submit" class="btn btn-success">Submit Withdraw Request</button>
                    </div>
                </form>
            </div>
        </div>

        <h5>🧾 Withdrawal History</h5>
        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Date</th>
                        <th>Amount (RWF)</th>
                        <th>Method</th>
                        <th>Details</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($withdrawals) === 0): ?>
                        <tr>
                            <td colspan="5" class="text-muted text-center">No withdrawal history yet.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($withdrawals as $wd): ?>
                            <tr>
                                <td><?= date('M d, Y h:i A', strtotime($wd['created_at'])) ?></td>
                                <td><?= number_format($wd['amount'], 2) ?></td>
                                <td><?= htmlspecialchars($wd['method']) ?></td>
                                <td><?= htmlspecialchars($wd['details']) ?></td>
                                <td>
                                    <?php
                                    $status = $wd['status'];
                                    $badge = 'secondary';
                                    if ($status === 'pending') $badge = 'warning';
                                    elseif ($status === 'approved') $badge = 'success';
                                    elseif ($status === 'rejected') $badge = 'danger';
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
<!-- </div> -->

<script>
document.getElementById('withdrawForm').addEventListener('submit', function (e) {
    e.preventDefault();
    const amount = parseFloat(document.querySelector('[name="amount"]').value);
    const method = document.querySelector('[name="method"]').value;
    const details = document.querySelector('[name="details"]').value;

    if (!amount || amount <= 0) {
        Swal.fire('Invalid amount', 'Please enter a valid withdrawal amount.', 'warning');
        return;
    }

    if (!method || !details) {
        Swal.fire('Incomplete form', 'Please fill all required fields.', 'warning');
        return;
    }

    Swal.fire({
        title: 'Confirm Withdrawal',
        html: `<b>Amount:</b> ${amount} RWF<br><b>Method:</b> ${method}<br><b>Details:</b> ${details}`,
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Confirm',
        cancelButtonText: 'Cancel',
    }).then((result) => {
        if (result.isConfirmed) {
            this.submit();
        }
    });
});
</script>

<?php require 'footer.php'; ?>
