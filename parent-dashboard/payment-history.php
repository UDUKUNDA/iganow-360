<?php
require 'header.php';
require_once '../config/database.php';

$database = new Database();
$pdo = $database->getConnection();
$user_id = $_SESSION['user_id'];

$alert = ''; // To hold SweetAlert script

// Handle payment submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['make_payment'])) {
    $session_id = $_POST['session_id'];
    $external_transaction_id = trim($_POST['external_transaction_id']);
    $paid_at = date('Y-m-d H:i:s');

    // Check if transaction exists in the transactions table
    $txnCheck = $pdo->prepare("SELECT * FROM transactions WHERE transacion = :txn_id");
    $txnCheck->execute([
        ':txn_id' => $external_transaction_id
        // ':user_id' => $user_id
    ]);
    $transaction = $txnCheck->fetch(PDO::FETCH_ASSOC);

    if (!$transaction) {
        $alert = "<script>
            Swal.fire({
                icon: 'error',
                title: 'Invalid Transaction',
                text: 'This transaction ID does not exist or does not belong to you!',
                confirmButtonColor: '#d33'
            });
        </script>";
    } elseif ($transaction['status'] === 'confirmed') {
        $alert = "<script>
            Swal.fire({
                icon: 'error',
                title: 'Duplicate Transaction',
                text: 'This transaction ID has already been used!',
                confirmButtonColor: '#d33'
            });
        </script>";
    } else {
        // Check for duplicate in payments table
        $check = $pdo->prepare("SELECT COUNT(*) FROM payments WHERE external_transaction_id = :txn_id");
        $check->execute([':txn_id' => $external_transaction_id]);
        $exists = $check->fetchColumn();

        if ($exists > 0) {
            $alert = "<script>
                Swal.fire({
                    icon: 'error',
                    title: 'Duplicate Payment',
                    text: 'This transaction ID has already been recorded in a payment!',
                    confirmButtonColor: '#d33'
                });
            </script>";
        } else {
            // Fetch session details
            $stmt = $pdo->prepare("SELECT * FROM sessions WHERE id = :id AND student_id = :user_id");
            $stmt->execute([':id' => $session_id, ':user_id' => $user_id]);
            $session = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($session) {
                // Record payment
                $sql = "INSERT INTO payments (
                    session_id, payer_id, amount, currency, payment_method,
                    payment_reference, external_transaction_id, status, paid_at,
                    created_at, updated_at
                ) VALUES (
                    :session_id, :payer_id, :amount, 'RWF', 'momo',
                    '', :external_transaction_id, 'completed', :paid_at,
                    NOW(), NOW()
                )";

                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    ':session_id' => $session_id,
                    ':payer_id' => $user_id,
                    ':amount' => $session['total_amount'],
                    ':external_transaction_id' => $external_transaction_id,
                    ':paid_at' => $paid_at,
                ]);

                // Update transaction status to confirmed
                $updateTxn = $pdo->prepare("UPDATE transactions SET status = 'confirmed' WHERE transacion = :txn_id");
                $updateTxn->execute([
                    ':txn_id' => $external_transaction_id
                    // ':user_id' => $user_id
                ]);

                $alert = "<script>
                    Swal.fire({
                        icon: 'success',
                        title: 'Payment Recorded',
                        text: 'Your payment was recorded and transaction confirmed!',
                        confirmButtonColor: '#3085d6'
                    });
                </script>";
            } else {
                $alert = "<script>
                    Swal.fire({
                        icon: 'error',
                        title: 'Invalid Session',
                        text: 'The selected session is not valid!',
                        confirmButtonColor: '#d33'
                    });
                </script>";
            }
        }
    }
}

// Fetch unpaid sessions
$sql = "
    SELECT s.*, t.first_name AS tutor_first, t.last_name AS tutor_last, sub.name AS subject_name
    FROM sessions s
    JOIN users t ON s.tutor_id = t.id
    JOIN subjects sub ON s.subject_id = sub.id
    WHERE s.student_id = :user_id AND s.id NOT IN (SELECT session_id FROM payments)
    ORDER BY s.session_date DESC
";
$stmt = $pdo->prepare($sql);
$stmt->execute([':user_id' => $user_id]);
$unpaid_sessions = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch payment history
$sql = "
    SELECT 
        p.*, s.session_date, s.start_time AS session_time, s.location,
        t.first_name AS tutor_first, t.last_name AS tutor_last,
        sub.name AS subject_name
    FROM payments p
    JOIN sessions s ON p.session_id = s.id
    JOIN users t ON s.tutor_id = t.id
    JOIN subjects sub ON s.subject_id = sub.id
    WHERE p.payer_id = :user_id
    ORDER BY p.paid_at DESC
";
$stmt = $pdo->prepare($sql);
$stmt->execute([':user_id' => $user_id]);
$payments = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Handle update payment transaction ID
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_payment'])) {
    $payment_id = $_POST['update_payment_id'];
    $new_txn_id = trim($_POST['update_transaction_id']);

    // Check for duplicate transaction ID
    $check = $pdo->prepare("SELECT COUNT(*) FROM payments WHERE external_transaction_id = :txn_id AND id != :id");
    $check->execute([':txn_id' => $new_txn_id, ':id' => $payment_id]);
    $exists = $check->fetchColumn();

    if ($exists > 0) {
        $alert = "<script>
            Swal.fire({
                icon: 'error',
                title: 'Duplicate Transaction',
                text: 'This transaction ID is already used by another payment.',
                confirmButtonColor: '#d33'
            });
        </script>";
    } else {
        $update = $pdo->prepare("UPDATE payments SET external_transaction_id = :txn_id, updated_at = NOW() WHERE id = :id AND payer_id = :payer_id");
        $update->execute([
            ':txn_id' => $new_txn_id,
            ':id' => $payment_id,
            ':payer_id' => $user_id,
        ]);

        $alert = "<script>
            Swal.fire({
                icon: 'success',
                title: 'Transaction Updated',
                text: 'The transaction ID has been successfully updated.',
                confirmButtonColor: '#3085d6'
            });
        </script>";
    }
}

?>

<style>
    .nav-link.active_make {
        background-color: rgb(124, 67, 3);
        /* Bootstrap primary color */
        color: #fff !important;
        font-weight: bold;
        border-radius: 0.375rem;
        /* rounded corners */
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.15);
        transition: background-color 0.3s ease;
    }

    .nav-link.active_make i {
        color: #fff !important;
    }
</style>
<!-- Make sure SweetAlert2 script is included once -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="dashboard-wrapper">
    <div class="container-fluid dashboard-content py-4">

        <h2 class="mb-4">Unpaid Sessions</h2>
        <?php if (count($unpaid_sessions) > 0): ?>
            <table class="table table-bordered">
                <thead class="table-secondary">
                    <tr>
                        <th>Subject</th>
                        <th>Tutor</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Total</th>
                        <th>Location</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($unpaid_sessions as $s): ?>
                        <tr>
                            <td><?= htmlspecialchars($s['subject_name']) ?></td>
                            <td><?= htmlspecialchars($s['tutor_first'] . ' ' . $s['tutor_last']) ?></td>
                            <td><?= date('M d, Y', strtotime($s['session_date'])) ?></td>
                            <td><?= htmlspecialchars($s['start_time']) ?> - <?= htmlspecialchars($s['end_time']) ?></td>
                            <td>RWF <?= number_format($s['total_amount'], 0) ?></td>
                            <td><?= htmlspecialchars($s['location']) ?></td>
                            <td>
                                <button class="btn btn-primary btn-sm pay-btn" data-session='<?= json_encode($s) ?>'
                                    data-bs-toggle="modal" data-bs-target="#paymentModal">
                                    Pay
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="alert alert-info">You have no unpaid sessions.</div>
        <?php endif; ?>

        <h2 class="mt-5 mb-4">Payment History</h2>
        <?php if (count($payments) > 0): ?>
            <table class="table table-bordered">
                <thead class="table-secondary">
                    <tr>
                        <th>#</th>
                        <th>Subject</th>
                        <th>Tutor</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Location</th>
                        <th>Amount</th>
                        <th>Transaction</th>
                        <th>Status</th>
                        <th>Paid At</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($payments as $index => $p): ?>
                        <tr>
                            <td><?= $index + 1 ?></td>
                            <td><?= htmlspecialchars($p['subject_name']) ?></td>
                            <td><?= htmlspecialchars($p['tutor_first'] . ' ' . $p['tutor_last']) ?></td>
                            <td><?= date('M d, Y', strtotime($p['session_date'])) ?></td>
                            <td><?= $p['session_time'] ?></td>
                            <td><?= $p['location'] ?></td>
                            <td>RWF <?= number_format($p['amount'], 0) ?></td>
                            <td><?= $p['external_transaction_id'] ?></td>
                            <td>
                                <span class="badge bg-<?= $p['status'] === 'completed' ? 'success' : 'warning' ?>">
                                    <?= ucfirst($p['status']) ?>
                                </span>
                            </td>

                            <td><?= date('M d, Y H:i', strtotime($p['paid_at'])) ?></td>
                            <td>
                                <!-- <?php if ($p['status'] !== 'completed'): ?>
                                    <button class="btn btn-warning btn-sm update-btn" data-payment='<?= json_encode($p) ?>'
                                        data-bs-toggle="modal" data-bs-target="#updateModal">
                                        Update
                                    </button>
                                <?php else: ?>
                                    <span class="text-muted">😄 Wait to be Completed</span>
                                <?php endif; ?> -->
                                <span class="text-muted"><a href="attend-sessions.php">📘✨ You can start learning
                                        now!</a></span>
                            </td>

                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="alert alert-info">No payment history found.</div>
        <?php endif; ?>
    </div>


    <style>
        #showModalBtn {
            position: fixed;
            top: 100px;
            right: 200px;
            padding: 10px 15px;
            background-color: #007bff;
            color: white;
            border: none;
            cursor: pointer;
            z-index: 9999;
            border-radius: 10px;
        }

        #modalOverlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.6);
            display: none;
            justify-content: center;
            align-items: center;
            z-index: 9998;
        }

        #paymentModal {
            background-color: white;
            padding: 30px;
            border-radius: 10px;
            max-width: 400px;
            width: 90%;
            text-align: center;
            position: relative;
        }

        #closeModalBtn {
            position: absolute;
            top: 8px;
            right: 10px;
            font-size: 20px;
            background: none;
            border: none;
            cursor: pointer;
        }

        ul {
            list-style: none;
            padding: 0;
        }

        li {
            margin-bottom: 15px;
            font-size: 16px;
        }

        .icon {
            font-size: 20px;
            margin-right: 8px;
        }
    </style>
    <?php
    // require_once '../config/database.php';

    // Create DB connection
    $db = new Database();
    $conn = $db->getConnection();

    // Fetch payment settings (assuming only 1 row)
    $query = "SELECT payment_momo_number, payment_momo_name, payment_airtel_number, payment_airtel_name FROM platform_settings LIMIT 1";
    $stmt = $conn->prepare($query);
    $stmt->execute();
    $settings = $stmt->fetch(PDO::FETCH_ASSOC);
    ?>

    <!-- Modal Overlay + Modal Card -->
    <!-- Button to show modal -->
    <button id="showModalBtn">Payment <br> Way</button>

    <!-- Modal -->
    <div id="modalOverlay" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
        <div id="paymentModal">
            <button id="closeModalBtn" aria-label="Close modal">&times;</button>
            <h3 id="modalTitle">Payment Methods</h3>
            <ul>
                <li><span class="icon">📱</span>
                    MTN MoMo: <strong><?= htmlspecialchars($settings['payment_momo_name']) ?></strong> -
                    <?= htmlspecialchars($settings['payment_momo_number']) ?>
                </li>
                <li><span class="icon">📱</span>
                    Airtel Money: <strong><?= htmlspecialchars($settings['payment_airtel_name']) ?></strong> -
                    <?= htmlspecialchars($settings['payment_airtel_number']) ?>
                </li>
            </ul>
        </div>
    </div>

    <!-- JavaScript to control modal -->
    <script>
        const showModalBtn = document.getElementById('showModalBtn');
        const modalOverlay = document.getElementById('modalOverlay');
        const closeModalBtn = document.getElementById('closeModalBtn');

        // Show modal when page loads
        window.onload = () => {
            modalOverlay.style.display = 'flex';
        };

        // Show modal on button click
        showModalBtn.onclick = () => {
            modalOverlay.style.display = 'flex';
        };

        // Close modal
        closeModalBtn.onclick = () => {
            modalOverlay.style.display = 'none';
        };

        // Close when clicking outside modal
        modalOverlay.onclick = (e) => {
            if (e.target === modalOverlay) {
                modalOverlay.style.display = 'none';
            }
        };
    </script>

    <!-- Modal Form -->
    <div class="modal fade" id="paymentModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <form method="POST" class="modal-content" id="paymentForm">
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
                        <input type="text" name="external_transaction_id" id="modal_transaction_id" class="form-control"
                            required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" name="make_payment" class="btn btn-primary">Confirm & Pay</button>
                </div>
            </form>
        </div>

        <!-- Make sure you have SweetAlert2 loaded -->
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

        <script>
            document.getElementById('paymentForm').addEventListener('submit', function (e) {
                const transactionInput = document.getElementById('modal_transaction_id');
                if (transactionInput.value.trim().length <= 10) {
                    e.preventDefault();
                    Swal.fire({
                        icon: 'error',
                        title: 'Invalid Transaction ID',
                        text: 'Transaction ID must be more than 10 characters.',
                        confirmButtonColor: '#3085d6',
                    }).then(() => {
                        transactionInput.focus();
                    });
                }
            });
        </script>

    </div>

    <div class="modal fade" id="updateModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <form method="POST" class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Update Transaction ID</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="update_payment_id" id="update_payment_id">
                    <p><strong>Subject:</strong> <span id="update_subject"></span></p>
                    <p><strong>Tutor:</strong> <span id="update_tutor"></span></p>
                    <p><strong>Date:</strong> <span id="update_date"></span></p>
                    <p><strong>Amount:</strong> <span id="update_amount"></span></p>
                    <div class="mb-3">
                        <label for="update_transaction_id" class="form-label">New Transaction ID (MoMo)</label>
                        <input type="text" name="update_transaction_id" id="update_transaction_id" class="form-control"
                            required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" name="update_payment" class="btn btn-warning">Update</button>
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
                document.getElementById('modal_date').textContent = session.session_date;
                document.getElementById('modal_time').textContent = session.start_time + ' - ' + session.end_time;
                document.getElementById('modal_location').textContent = session.location;
                document.getElementById('modal_amount').textContent = 'RWF ' + parseInt(session.total_amount).toLocaleString();
            });
        });
    </script>
    <script>
        document.querySelectorAll('.update-btn').forEach(button => {
            button.addEventListener('click', function () {
                const payment = JSON.parse(this.dataset.payment);
                document.getElementById('update_payment_id').value = payment.id;
                document.getElementById('update_subject').textContent = payment.subject_name;
                document.getElementById('update_tutor').textContent = payment.tutor_first + ' ' + payment.tutor_last;
                document.getElementById('update_date').textContent = payment.session_date;
                document.getElementById('update_amount').textContent = 'RWF ' + parseInt(payment.amount).toLocaleString();
                document.getElementById('update_transaction_id').value = payment.external_transaction_id;
            });
        });
    </script>
    <?= $alert ?>
    <?php require 'footer.php'; ?>