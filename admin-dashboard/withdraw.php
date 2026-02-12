<link href="../img/iconiganow.png" rel="icon">
<?php
session_start();  // Start session at the very top, before output

require_once '../config/database.php';

// Handle POST actions BEFORE including any output or header.php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'], $_POST['withdraw_id'])) {
    $database = new Database();
    $conn = $database->getConnection();

    $withdrawId = (int) $_POST['withdraw_id'];
    $action = $_POST['action'];
    $validActions = ['approve', 'reject', 'delete'];

    if (!in_array($action, $validActions)) {
        $_SESSION['error'] = "Invalid action.";
        header("Location: withdraw.php");
        exit;
    }

    try {
        if ($action === 'delete') {
            $stmt = $conn->prepare("DELETE FROM withdrawals WHERE id = ?");
            $stmt->execute([$withdrawId]);
            $_SESSION['success'] = "Withdrawal request deleted successfully.";
        } else {
            $newStatus = $action === 'approve' ? 'approved' : 'rejected';
            $stmt = $conn->prepare("UPDATE withdrawals SET status = ? WHERE id = ?");
            $stmt->execute([$newStatus, $withdrawId]);
            $_SESSION['success'] = "Withdrawal request $newStatus successfully.";
        }
    } catch (PDOException $e) {
        $_SESSION['error'] = "Database error: " . $e->getMessage();
    }
    header("Location: withdraw.php");
    exit;
}

// Now include header after POST handling (no output sent yet)
require 'header.php';

// Create DB connection for fetching withdrawals
$database = new Database();
$conn = $database->getConnection();

// Fetch withdrawal data
$query = "
    SELECT w.id, w.amount, w.method, w.details, w.status, w.created_at,
           u.first_name, u.last_name, u.email
    FROM withdrawals w
    JOIN users u ON w.user_id = u.id
    ORDER BY w.created_at DESC
";
$stmt = $conn->prepare($query);
$stmt->execute();
$withdrawals = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
<style>
    .nav-link.active_withdraw {
        background-color: #0d6efd;
        color: #fff !important;
        font-weight: bold;
        border-radius: 0.375rem;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.15);
        transition: background-color 0.3s ease;
    }

    .nav-link.active_withdraw i {
        color: #fff !important;
    }
</style>
<div class="dashboard-wrapper">
    <div class="container-fluid dashboard-content py-4">
        <h2 class="mb-4 text-primary">💸 Withdrawals Management (Admin)</h2>

        <?php if (!empty($_SESSION['success'])): ?>
            <script>
                Swal.fire({
                    icon: 'success',
                    title: 'Success',
                    text: <?= json_encode($_SESSION['success']) ?>,
                    timer: 3000,
                    showConfirmButton: false
                });
            </script>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>

        <?php if (!empty($_SESSION['error'])): ?>
            <script>
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: <?= json_encode($_SESSION['error']) ?>,
                });
            </script>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>

        <?php if (count($withdrawals) === 0): ?>
            <p class="text-muted">No withdrawal requests found.</p>
        <?php else: ?>
            <table class="table table-bordered table-striped align-middle">
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Email</th>
                        <th>Amount (RWF)</th>
                        <th>Method</th>
                        <th>Details</th>
                        <th>Status</th>
                        <th>Requested At</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($withdrawals as $w): ?>
                        <tr>
                            <td><?= htmlspecialchars($w['first_name'] . ' ' . $w['last_name']) ?></td>
                            <td><?= htmlspecialchars($w['email']) ?></td>
                            <td><?= number_format($w['amount'], 0) ?></td>
                            <td><?= htmlspecialchars($w['method']) ?></td>
                            <td><?= nl2br(htmlspecialchars($w['details'])) ?></td>
                            <td>
                                <span class="badge 
                                    <?php
                                    switch (strtolower($w['status'])) {
                                        case 'approved':
                                            echo 'bg-success';
                                            break;
                                        case 'rejected':
                                            echo 'bg-danger';
                                            break;
                                        case 'pending':
                                            echo 'bg-warning text-dark';
                                            break;
                                        default:
                                            echo 'bg-secondary';
                                    }
                                    ?>">
                                    <?= ucfirst($w['status']) ?>
                                </span>
                            </td>
                            <td><?= date('M j, Y H:i', strtotime($w['created_at'])) ?></td>
                            <td class="text-center">
                                <?php if (strtolower($w['status']) === 'pending'): ?>
                                    <button class="btn btn-success btn-sm me-1" onclick="confirmAction(<?= $w['id'] ?>, 'approve')">
                                        <i class="fas fa-check"></i> Approve
                                    </button>
                                    <button class="btn btn-danger btn-sm me-1" onclick="confirmAction(<?= $w['id'] ?>, 'reject')">
                                        <i class="fas fa-times"></i> Reject
                                    </button>
                                <?php endif; ?>
                                <button class="btn btn-outline-danger btn-sm"
                                    onclick="confirmAction(<?= $w['id'] ?>, 'delete')">
                                    <i class="fas fa-trash"></i> Delete
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>


<script>
    function confirmAction(withdrawId, action) {
        let actionText = action.charAt(0).toUpperCase() + action.slice(1);

        Swal.fire({
            title: `Are you sure?`,
            text: `You are about to ${actionText} this withdrawal request.`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: action === 'delete' ? '#d33' : '#3085d6',
            cancelButtonColor: '#6c757d',
            confirmButtonText: `Yes, ${actionText} it!`,
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                let form = document.createElement('form');
                form.method = 'POST';
                form.action = 'withdraw.php';

                let inputId = document.createElement('input');
                inputId.type = 'hidden';
                inputId.name = 'withdraw_id';
                inputId.value = withdrawId;
                form.appendChild(inputId);

                let inputAction = document.createElement('input');
                inputAction.type = 'hidden';
                inputAction.name = 'action';
                inputAction.value = action;
                form.appendChild(inputAction);

                document.body.appendChild(form);
                form.submit();
            }
        });
    }
</script>

<!-- FontAwesome for icons -->
<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>

<?php require 'footer.php'; ?>