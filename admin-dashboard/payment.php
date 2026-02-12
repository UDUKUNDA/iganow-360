<?php
require 'header.php';
require '../config/database.php';

$db = (new Database())->getConnection();

// Filters
$filterStatus = $_GET['status'] ?? '';
$filterTutor = $_GET['tutor_id'] ?? '';
$filterMethod = $_GET['payment_method'] ?? '';
$filterDateFrom = $_GET['date_from'] ?? '';
$filterDateTo = $_GET['date_to'] ?? '';

// Tutors & Methods
$tutorsStmt = $db->query("SELECT id, first_name FROM users WHERE user_type = 'tutor'");
$tutors = $tutorsStmt->fetchAll(PDO::FETCH_ASSOC);
$methodsStmt = $db->query("SELECT DISTINCT payment_method FROM payments");
$methods = $methodsStmt->fetchAll(PDO::FETCH_COLUMN);

// Query
$query = "SELECT 
            p.*, 
            s.session_date, 
            t.first_name AS tutor_name, 
            sub.name AS subject_name,
            payer.first_name AS payer_name
          FROM payments p
          JOIN sessions s ON p.session_id = s.id
          JOIN users t ON s.tutor_id = t.id
          JOIN subjects sub ON s.subject_id = sub.id
          JOIN users payer ON p.payer_id = payer.id
          WHERE 1";
$params = [];

if ($filterStatus !== '') {
    $query .= " AND p.status = :status";
    $params[':status'] = $filterStatus;
}
if ($filterTutor !== '') {
    $query .= " AND u.id = :tutor_id";
    $params[':tutor_id'] = $filterTutor;
}
if ($filterMethod !== '') {
    $query .= " AND p.payment_method = :method";
    $params[':method'] = $filterMethod;
}
if ($filterDateFrom !== '') {
    $query .= " AND p.paid_at >= :date_from";
    $params[':date_from'] = $filterDateFrom . " 00:00:00";
}
if ($filterDateTo !== '') {
    $query .= " AND p.paid_at <= :date_to";
    $params[':date_to'] = $filterDateTo . " 23:59:59";
}

$query .= " ORDER BY p.paid_at DESC";
$stmt = $db->prepare($query);
$stmt->execute($params);
$payments = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Total
$totalAmount = array_sum(array_column($payments, 'amount'));
?>

<!-- Include CSS (DataTables + SweetAlert2) -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.12/dist/sweetalert2.min.css">
<style>
    .nav-link.active_payment {
        background-color: #0d6efd;
        /* Bootstrap primary color */
        color: #fff !important;
        font-weight: bold;
        border-radius: 0.375rem;
        /* rounded corners */
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.15);
        transition: background-color 0.3s ease;
    }

    .nav-link.active_payment i {
        color: #fff !important;
    }
</style>
<div class="dashboard-wrapper">
    <div class="container-fluid dashboard-content py-4">
        <h3>Admin Payments Management</h3>

        <!-- Filters -->
        <form method="GET" class="row mb-4 g-3">
            <div class="col-md-2"><input type="date" name="date_from" value="<?= htmlspecialchars($filterDateFrom) ?>"
                    class="form-control"></div>
            <div class="col-md-2"><input type="date" name="date_to" value="<?= htmlspecialchars($filterDateTo) ?>"
                    class="form-control"></div>
            <div class="col-md-2">
                <select name="status" class="form-select">
                    <option value="">All Status</option>
                    <?php foreach (['pending', 'processing', 'completed', 'failed', 'refunded'] as $status): ?>
                        <option value="<?= $status ?>" <?= $filterStatus === $status ? 'selected' : '' ?>>
                            <?= ucfirst($status) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <select name="tutor_id" class="form-select">
                    <option value="">All Tutors</option>
                    <?php foreach ($tutors as $tutor): ?>
                        <option value="<?= $tutor['id'] ?>" <?= $filterTutor == $tutor['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($tutor['first_name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <select name="payment_method" class="form-select">
                    <option value="">All Methods</option>
                    <?php foreach ($methods as $method): ?>
                        <option value="<?= $method ?>" <?= $filterMethod == $method ? 'selected' : '' ?>>
                            <?= htmlspecialchars(ucfirst($method)) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2"><button class="btn btn-primary w-100" type="submit">Filter</button></div>
        </form>

        <div class="mb-3"><strong>Total Amount:</strong> <?= number_format($totalAmount, 2) ?> RWF</div>

        <!-- Table -->
        <table id="paymentsTable" class="table table-striped table-bordered">
            <thead class="table-secondary">
                <tr>
                    <th>Payment Date</th>
                    <th>Student</th>
                    <th>Tutor</th>
                    <th>Subject</th>
                    <th>Amount (RWF)</th>
                    <th>Currency</th>
                    <th>Method</th>
                    <th>Status</th> 
                    <th>Reference</th>
                    <th>Transaction ID</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($payments as $pay): ?>
                    <tr>
                        <td><?= htmlspecialchars($pay['paid_at']) ?></td>
                        <td><?= htmlspecialchars($pay['payer_name']) ?></td>
                        <td><?= htmlspecialchars($pay['tutor_name']) ?></td>
                        <td><?= htmlspecialchars($pay['subject_name']) ?></td>
                        <td><?= number_format($pay['amount'], 2) ?></td>
                        <td><?= strtoupper($pay['currency']) ?></td>
                        <td><?= ucfirst($pay['payment_method']) ?></td>
                        <td>
                            <?php
                            $badgeClass = match ($pay['status']) {
                                'pending' => 'bg-warning text-dark',
                                'processing' => 'bg-primary',
                                'completed' => 'bg-success',
                                'failed' => 'bg-danger',
                                'refunded' => 'bg-info text-dark',
                                default => 'bg-secondary'
                            };
                            ?>
                            <span class="badge <?= $badgeClass ?>"><?= ucfirst($pay['status']) ?></span>
                        </td>
                        <td><?= htmlspecialchars($pay['payment_reference']) ?></td>
                        <td><?= htmlspecialchars($pay['external_transaction_id']) ?></td>
                        <td>
                            <?php if (in_array($pay['status'], ['completed', 'processing'])): ?>
                                <button type="button" class="btn btn-sm btn-warning refund-btn"
                                    data-id="<?= $pay['id'] ?>">Refund</button>

                            <?php else: ?>
                                <button class="btn btn-sm btn-secondary" disabled>Refunded</button>
                            <?php endif; ?>
                        </td>

                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

<!-- JS: jQuery + DataTables + SweetAlert2 -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.12/dist/sweetalert2.all.min.js"></script>

<?php if (isset($_GET['refunded'])): ?>
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Refund Successful',
            text: 'The payment was successfully marked as refunded.',
            timer: 3000,
            showConfirmButton: false
        });
    </script>
<?php elseif (isset($_GET['error']) && $_GET['error'] === 'invalid_refund'): ?>
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Refund Error',
            text: 'This payment cannot be refunded.',
            timer: 3000,
            showConfirmButton: false
        });
    </script>
<?php endif; ?>

<script>
    $('.refund-btn').on('click', function () {
        const paymentId = $(this).data('id');
        Swal.fire({
            title: 'Are you sure?',
            text: 'This payment will be marked as refunded.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, refund it!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: 'refund_payment.php',
                    type: 'POST',
                    data: { payment_id: paymentId },
                    dataType: 'json',
                    success: function (response) {
                        if (response.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Refunded!',
                                text: response.message,
                                timer: 3000,
                                showConfirmButton: false
                            }).then(() => {
                                location.reload(); // Reload to reflect refund
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Refund Failed',
                                text: response.message || 'Something went wrong.',
                            });
                        }
                    },
                    error: function () {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Server error occurred while processing the refund.',
                        });
                    }
                });
            }
        });
    });


</script>

<?php require 'footer.php'; ?>