<?php
require 'header.php';
require '../config/database.php';

$db = (new Database())->getConnection();

$filterStatus = $_GET['status'] ?? '';
$filterDate = $_GET['date'] ?? '';

// Build query dynamically
$query = "SELECT s.*, 
                 st.first_name AS student_name, 
                 t.first_name AS tutor_name, 
                 sub.name AS subject_name
          FROM sessions s
          JOIN users st ON s.student_id = st.id
          JOIN users t ON s.tutor_id = t.id
          JOIN subjects sub ON s.subject_id = sub.id
          WHERE 1 ";

if ($filterStatus !== '') {
    $query .= "AND s.status = :status ";
}
if ($filterDate !== '') {
    $query .= "AND s.session_date = :date ";
}
$query .= "ORDER BY s.session_date DESC";

$stmt = $db->prepare($query);

if ($filterStatus !== '')
    $stmt->bindParam(':status', $filterStatus);
if ($filterDate !== '')
    $stmt->bindParam(':date', $filterDate);

$stmt->execute();
$sessions = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Totals
$totalRevenue = 0;
$totalCommission = 0;
$totalTutorPayout = 0;

foreach ($sessions as $s) {
    $totalRevenue += $s['total_amount'];
    $totalCommission += $s['commission_amount'];
    $totalTutorPayout += $s['tutor_amount'];
}
?>

<!-- DataTables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

<style>
    .nav-link.active_reports {
        background-color: #0d6efd;
        color: #fff !important;
        font-weight: bold;
        border-radius: 0.375rem;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.15);
        transition: background-color 0.3s ease;
    }

    .nav-link.active_reports i {
        color: #fff !important;
    }
</style>

<div class="dashboard-wrapper">
    <div class="container-fluid dashboard-content py-4">
        <h3 class="mb-4">Financial Reports</h3>

        <form method="GET" class="row mb-3">
            <div class="col-md-3">
                <input type="date" name="date" value="<?= htmlspecialchars($filterDate) ?>" class="form-control">
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select">
                    <option value="">All Statuses</option>
                    <option value="completed" <?= $filterStatus == 'completed' ? 'selected' : '' ?>>Completed</option>
                    <option value="pending" <?= $filterStatus == 'pending' ? 'selected' : '' ?>>Pending</option>
                    <option value="confirmed" <?= $filterStatus == 'confirmed' ? 'selected' : '' ?>>Confirmed</option>
                    <option value="in-progress" <?= $filterStatus == 'in-progress' ? 'selected' : '' ?>>In-progress
                    </option>
                    <option value="cancelled" <?= $filterStatus == 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
                </select>
            </div>
            <div class="col-md-2">
                <button class="btn btn-primary" type="submit">Filter</button>
            </div>
        </form>

        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card text-white bg-success mb-3">
                    <div class="card-body">
                        <h5 class="card-title">Total Revenue</h5>
                        <p class="card-text"><?= number_format($totalRevenue, 2) ?> RWF</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-white bg-info mb-3">
                    <div class="card-body">
                        <h5 class="card-title">Total Commission</h5>
                        <p class="card-text"><?= number_format($totalCommission, 2) ?> RWF</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-white bg-primary mb-3">
                    <div class="card-body">
                        <h5 class="card-title">Tutor Payouts</h5>
                        <p class="card-text"><?= number_format($totalTutorPayout, 2) ?> RWF</p>
                    </div>
                </div>
            </div>
        </div>

        <table id="reportTable" class="table table-bordered table-striped">
            <thead class="table-secondary">
                <tr>
                    <th>Date</th>
                    <th>Student</th>
                    <th>Tutor</th>
                    <th>Subject</th>
                    <th>Status</th>
                    <th>Total RWF</th>
                    <th>Commission (RWF)</th>
                    <th>Tutor Earned (RWF)</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($sessions as $s): ?>
                    <tr>
                        <td><?= $s['session_date'] ?></td>
                        <td><?= htmlspecialchars($s['student_name']) ?></td>
                        <td><?= htmlspecialchars($s['tutor_name']) ?></td>
                        <td><?= htmlspecialchars($s['subject_name']) ?></td>
                        <td>
                            <span class="badge bg-<?= match ($s['status']) {
                                'completed' => 'success',
                                'confirmed' => 'success',
                                'pending' => 'primary',
                                'cancelled' => 'danger',
                                default => 'secondary'
                            } ?>">
                                <?= ucfirst($s['status']) ?>
                            </span>
                        </td>
                        <td><?= number_format($s['total_amount'], 2) ?> RWF</td>
                        <td><?= number_format($s['commission_amount'], 2) ?> RWF</td>
                        <td><?= number_format($s['tutor_amount'], 2) ?> RWF</td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

<!-- Initialize DataTable -->
<script>
    $(document).ready(function () {
        $('#reportTable').DataTable({
            pageLength: 10,
            lengthMenu: [5, 10, 25, 50],
            order: [[0, 'desc']],
            language: {
                search: "🔍 Search:",
                lengthMenu: "Show _MENU_ entries",
                info: "Showing _START_ to _END_ of _TOTAL_ records",
                paginate: {
                    previous: "←",
                    next: "→"
                }
            }
        });
    });
</script>

<?php require 'footer.php'; ?>