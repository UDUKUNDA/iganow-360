<?php
require 'header.php';
require_once '../config/database.php';
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
$database = new Database();
$pdo = $database->getConnection();
$user_id = $_SESSION['user_id'];
echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>"; // Load once at the top
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['make_payment'])) {
    $session_id = $_POST['session_id'];
    $external_transaction_id = trim($_POST['external_transaction_id']);
    // $paid_at = date('Y-m-d H:i:s');
    $checkPaymentStmt = $pdo->prepare("SELECT COUNT(*) FROM payments WHERE external_transaction_id = :tx_id");
    $checkPaymentStmt->execute([':tx_id' => $external_transaction_id]);
    if ($checkPaymentStmt->fetchColumn() > 0) {
        echo "<script>
            Swal.fire({
                icon: 'error',
                title: 'Duplicate Transaction ID',
                text: 'This transaction ID has already been used.',
            });
        </script>";
    } else {
        $checkTxnStmt = $pdo->prepare("SELECT * FROM transactions WHERE transacion = :tx_id");
        $checkTxnStmt->execute([':tx_id' => $external_transaction_id]);
        $transaction = $checkTxnStmt->fetch(PDO::FETCH_ASSOC);

        if ($transaction) {
            $updateTxnStmt = $pdo->prepare("
                UPDATE transactions 
                SET user_id = :user_id, status = 'confirmed' 
                WHERE transacion = :tx_id
            ");
            $updateTxnStmt->execute([
                ':user_id' => $user_id,
                ':tx_id' => $external_transaction_id,
            ]);

            echo "<script>
                Swal.fire({
                    icon: 'success',
                    title: 'Transaction confirmed successfully!',
                    timer: 2000,
                    showConfirmButton: false
                }).then(() => {
                    window.location.href = window.location.href;
                });
            </script>";
        } else {
            $stmt = $pdo->prepare("SELECT * FROM sessions WHERE id = :id AND student_id = :user_id");
            $stmt->execute([':id' => $session_id, ':user_id' => $user_id]);
            $session = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($session) {
                $sql = "INSERT INTO payments (
                session_id, payer_id, amount, currency, payment_method,
                payment_reference, external_transaction_id, status
            ) VALUES (
                :session_id, :payer_id, :amount, 'RWF', 'momo',
                '', :external_transaction_id, 'completed',
                NULL, NULL, NOW(), NOW()
            )";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    ':session_id' => $session_id,
                    ':payer_id' => $user_id,
                    ':amount' => $session['total_amount'],
                    ':external_transaction_id' => $external_transaction_id,
                    // ':paid_at' => $paid_at,
                ]);
                echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
                echo "<script>
                Swal.fire({
                    icon: 'success',
                    title: 'Payment recorded successfully!',
                    timer: 2000,
                    showConfirmButton: false
                }).then(() => {
                    window.location.href = window.location.href;
                });
            </script>";
            } else {
                echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
                echo "<script>
                Swal.fire({
                    icon: 'error',
                    title: 'Invalid session selected!',
                });
            </script>";
            }
        }
    }
}
$sql = "
    SELECT 
        s.*, 
        t.first_name AS tutor_first, 
        t.last_name AS tutor_last, 
        sub.name AS subject_name,
        p.id AS payment_id,
        p.status AS payment_status,
        p.paid_at,
        s.meeting_link
    FROM sessions s
    JOIN users t ON s.tutor_id = t.id
    JOIN subjects sub ON s.subject_id = sub.id
    LEFT JOIN payments p ON s.id = p.session_id AND p.payer_id = :user_id
    WHERE s.student_id = :user_id
    ORDER BY s.session_date DESC
";
$stmt = $pdo->prepare($sql);
$stmt->execute([':user_id' => $user_id]);
$sessions = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_feedback'])) {
    // require_once 'config/database.php';
    $db = (new Database())->getConnection();
    $session_id = $_POST['session_id'];
    $student_feedback = trim($_POST['student_feedback']);
    $rating = (int) $_POST['rating'];
    try {
        $stmt = $db->prepare("UPDATE sessions SET student_feedback = ?, ratting = ? WHERE id = ?");
        $stmt->execute([$student_feedback, $rating, $session_id]);
        echo "<script>
                alert('Feedback submitted successfully!');
                window.location.href = 'attend-sessions.php';
              </script>";
        exit;
    } catch (PDOException $e) {
        echo "<script>
                alert('Error submitting feedback. Please try again.');
              </script>";
    }
}
?>
<style>
    .nav-link.active_attend {
        background-color: rgb(124, 67, 3);
        color: #fff !important;
        font-weight: bold;
        border-radius: 0.375rem;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.15);
        transition: background-color 0.3s ease;
    }

    .nav-link.active_attend i {
        color: #fff !important;
    }
</style>
<div class="dashboard-wrapper">
    <div class="container-fluid dashboard-content py-4">

        <h2 class="mb-4">My Sessions</h2>

        <?php if (count($sessions) > 0): ?>
            <table class="table table-bordered">
                <thead class="table-secondary">
                    <tr>
                        <th>Subject</th>
                        <th>Tutor</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Location</th>
                        <th>Amount</th>
                        <th>Payment</th>
                        <th>Action / Meeting Link</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($sessions as $s): ?>
                        <tr>
                            <td><?= htmlspecialchars($s['subject_name']) ?></td>
                            <td><?= htmlspecialchars($s['tutor_first'] . ' ' . $s['tutor_last']) ?></td>
                            <td><?= date('M d, Y', strtotime($s['session_date'])) ?></td>
                            <td><?= htmlspecialchars($s['start_time']) ?> - <?= htmlspecialchars($s['end_time']) ?></td>
                            <td><?= htmlspecialchars($s['location']) ?></td>
                            <td>RWF <?= number_format($s['total_amount'], 0) ?></td>
                            <td>
                                <?php if ($s['payment_id']): ?>
                                    <span class="badge bg-<?= $s['payment_status'] === 'completed' ? 'success' : 'secondary' ?>">
                                        <?= ucfirst($s['payment_status']) ?>
                                    </span><br>
                                    <?php if ($s['paid_at']): ?>
                                        <small><?= date('M d, Y H:i', strtotime($s['paid_at'])) ?></small>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <span class="badge bg-warning">Unpaid</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($s['payment_status'] === 'completed'): ?>
                                    <?php if (!empty($s['meeting_link'])): ?>
                                        <a href="<?= htmlspecialchars($s['meeting_link']) ?>" target="_blank"
                                            class="btn btn-success btn-sm">
                                            <i class="fas fa-video"></i> Join Meeting
                                        </a>

                                        <?php if ($s['status'] === 'completed'): ?>
                                            <!-- Show feedback button only if session is completed -->
                                            <button class="btn btn-warning btn-sm mt-2" data-bs-toggle="modal"
                                                data-bs-target="#feedbackModal<?= $s['id'] ?>">
                                                <i class="fas fa-comment-dots"></i> Leave Feedback
                                            </button>
                                        <?php endif; ?>

                                    <?php else: ?>
                                        <span class="text-muted"><i class="far fa-times-circle"></i> No meeting link</span>
                                    <?php endif; ?>
                                <?php elseif ($s['status'] === 'pending'): ?>
                                    <span class="text-muted">Waiting for Payment</span>
                                <?php else: ?>
                                    <em>No meeting link</em>
                                <?php endif; ?>
                            </td>

                            <div class="modal fade" id="feedbackModal<?= $s['id'] ?>" tabindex="-1"
                                aria-labelledby="feedbackModalLabel<?= $s['id'] ?>" aria-hidden="true">
                                <div class="modal-dialog">
                                    <form action="" method="post"> <!-- Form submits to the same page -->
                                        <input type="hidden" name="session_id" value="<?= $s['id'] ?>">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="feedbackModalLabel<?= $s['id'] ?>">Submit Feedback
                                                </h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                    aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <label for="feedback" class="form-label">Your Feedback</label>
                                                    <textarea name="student_feedback" class="form-control" rows="4"
                                                        required></textarea>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="rating" class="form-label">Rating</label>
                                                    <select name="rating" class="form-select" required>
                                                        <option value="">Choose rating</option>
                                                        <option value="5">⭐⭐⭐⭐⭐ - Excellent</option>
                                                        <option value="4">⭐⭐⭐⭐ - Very Good</option>
                                                        <option value="3">⭐⭐⭐ - Good</option>
                                                        <option value="2">⭐⭐ - Fair</option>
                                                        <option value="1">⭐ - Poor</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="submit" name="submit_feedback"
                                                    class="btn btn-primary">Submit</button>
                                                <button type="button" class="btn btn-secondary"
                                                    data-bs-dismiss="modal">Cancel</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="alert alert-info">You have no sessions.</div>
        <?php endif; ?>
        <div class="modal fade" id="paymentModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <form method="POST" class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Confirm Payment</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="session_id" id="modal_session_id">
                        <p><strong>Subject:</strong> <span id="modal_subject"></span></p>
                        <p><strong>Tutor:</strong> <span id="modal_tutor"></span></p>
                        <p><strong>Date:</strong> <span id="modal_date"></span></p>
                        <p><strong>Time:</strong> <span id="modal_time"></span></p>
                        <p><strong>Location:</strong> <span id="modal_location"></span></p>
                        <p><strong>Amount:</strong> <span id="modal_amount"></span></p>
                        <div class="mb-3">
                            <label for="external_transaction_id" class="form-label">Transaction ID (MoMo)</label>
                            <input type="text" name="external_transaction_id" id="modal_transaction_id"
                                class="form-control" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" name="make_payment" class="btn btn-primary">Confirm & Pay</button>
                    </div>
                </form>
            </div>
        </div>
        <script>
            document.querySelectorAll('.pay-btn').forEach(button => {
                button.addEventListener('click', function () {
                    const session = JSON.parse(this.dataset.session);
                    document.getElementById('modal_session_id').value = session.id;
                    document.getElementById('modal_subject').textContent = session.subject_name;
                    document.getElementById('modal_tutor').textContent = session.tutor_first + ' ' + session.tutor_last;

                    // Format date to more readable form
                    const dateObj = new Date(session.session_date);
                    const options = { year: 'numeric', month: 'short', day: 'numeric' };
                    document.getElementById('modal_date').textContent = dateObj.toLocaleDateString(undefined, options);

                    document.getElementById('modal_time').textContent = session.start_time + ' - ' + session.end_time;
                    document.getElementById('modal_location').textContent = session.location;
                    document.getElementById('modal_amount').textContent = 'RWF ' + parseInt(session.total_amount).toLocaleString();
                });
            });
        </script>
        <?php require 'footer.php'; ?>