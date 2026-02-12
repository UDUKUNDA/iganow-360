<?php
require 'header.php';
// require '../config/database.php';

$db = (new Database())->getConnection();

$stmt = $db->prepare("
    SELECT 
        s.*, 
        st.first_name AS student_name, 
        t.first_name AS tutor_name, 
        sub.name AS subject_name,
        p.id AS payment_id,
        p.payer_id,
        p.amount AS payment_amount,
        p.currency,
        p.payment_method,
        p.payment_reference,
        p.external_transaction_id,
        p.status AS payment_status,
        p.paid_at,
        p.refunded_at,
        p.refund_reason,
        p.created_at AS payment_created_at,
        p.updated_at AS payment_updated_at
    FROM sessions s
    JOIN users st ON s.student_id = st.id
    JOIN users t ON s.tutor_id = t.id
    JOIN subjects sub ON s.subject_id = sub.id
    LEFT JOIN payments p ON s.id = p.session_id
    WHERE s.student_id = :user_id OR s.tutor_id = :user_id
    ORDER BY s.id DESC
");

$stmt->execute(['user_id' => $user_id]);

$sessions = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_student_feedback'])) {
    require_once 'config/database.php';
    $db = (new Database())->getConnection();

    $session_id = $_POST['session_id'];
    $student_feedback = trim($_POST['student_feedback']);
    $rating = $_POST['rating'];

    try {
        $stmt = $db->prepare("UPDATE sessions SET student_feedback = ?, rating = ? WHERE id = ?");
        $stmt->execute([$student_feedback, $rating, $session_id]);

        echo "<script>
            alert('Thank you for your feedback!');
            window.location.href = 'sessions.php';
        </script>";
        exit;
    } catch (PDOException $e) {
        echo "<script>alert('Failed to save feedback.');</script>";
    }
}
?>

<style>
    .nav-link.active_sessions {
        background-color: rgb(3, 124, 40);
        /* Bootstrap primary color */
        color: #fff !important;
        font-weight: bold;
        border-radius: 0.375rem;
        /* rounded corners */
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.15);
        transition: background-color 0.3s ease;
    }

    .nav-link.active_sessions i {
        color: #fff !important;
    }
</style>
<div class="dashboard-wrapper">
    <div class="container-fluid dashboard-content py-4">
        <h3 class="mb-4">Manage Sessions</h3>
        <div class="row mb-3">
            <div class="col-md-4">
                <input type="text" id="searchInput" class="form-control"
                    placeholder="Search by student, tutor, or subject...">
            </div>
            <div class="col-md-3">
                <select id="statusFilter" class="form-select">
                    <option value="">All Statuses</option>
                    <option value="scheduled">Scheduled</option>
                    <option value="completed">Completed</option>
                    <option value="cancelled">Cancelled</option>
                </select>
            </div>
        </div>

        <table class="table table-bordered table-striped">
            <thead class="table-secondary">
                <tr>
                    <th>Student</th>
                    <th>Student Location</th>
                    <th>Subject</th>
                    <th>Date & Time</th>
                    <th>Type</th>
                    <th>Status</th>
                    <th>Payment</th>
                    <th>Amount</th>
                    <th>Meeting</th>
                    <th>Notes</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="sessionTableBody">

                <?php foreach ($sessions as $s): ?>
                    <tr>
                        <td><?= htmlspecialchars($s['student_name']) ?></td>
                        <td><?= htmlspecialchars($s['location']) ?></td>
                        <td><?= htmlspecialchars($s['subject_name']) ?></td>
                        <td>
                            <?= htmlspecialchars($s['session_date']) ?><br>
                            <?= htmlspecialchars($s['start_time']) ?> - <?= htmlspecialchars($s['end_time']) ?>
                        </td>
                        <td><?= ucfirst($s['session_type']) ?></td>
                        <td>
                            <span class="badge bg-<?= match ($s['status']) {
                                'pending' => 'primary',
                                'completed' => 'success',
                                'cancelled' => 'danger',
                                default => 'secondary'
                            } ?>">
                                <?= ucfirst($s['status']) ?>
                            </span>
                        </td>
                        <td>
                            <span class="badge bg-<?= match ($s['payment_status'] ?? 'none') {
                                'completed' => 'success',
                                'pending' => 'danger',
                                'failed' => 'danger',
                                'refunded' => 'info',
                                default => 'danger'
                            } ?>">
                                <?= ucfirst($s['payment_status'] ?? 'Not Paid') ?>
                            </span>
                        </td>

                        <td><?= number_format($s['total_amount'], 2) ?> RWF</td>
                        <td>
                            <!-- <div class="col-md-2"> -->
                            <strong>🔗 Meeting Link</strong><br>
                            <?php if (!empty($s['meeting_link'])): ?>
                                <a href="<?= htmlspecialchars($s['meeting_link']) ?>" target="_blank"
                                    class="btn btn-sm btn-outline-primary mt-1" title="Click to join the meeting">
                                    <i class="fas fa-video"></i> Join Meeting
                                </a>
                            <?php else: ?>
                                <span class="text-muted"><i class="far fa-times-circle"></i> No link provided</span>
                            <?php endif; ?>
                            <!-- </div> -->

                        </td>
                        <td>
                            <?php
                            $shortNotes = strlen($s['notes']) > 15 ? substr($s['notes'], 0, 15) . '...' : $s['notes'];
                            echo htmlspecialchars($shortNotes);
                            ?>
                            <?php if (strlen($s['notes']) > 15): ?>
                                <a href="#" data-bs-toggle="modal" data-bs-target="#viewNotesModal<?= $s['id'] ?>"
                                    title="View full notes">
                                    <i class="fas fa-eye text-primary ms-2"></i>
                                </a>
                            <?php endif; ?>
                            <?php if (strlen($s['notes']) > 15): ?>
                                <!-- View Notes Modal -->
                                <div class="modal fade" id="viewNotesModal<?= $s['id'] ?>" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Full Notes</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <p><?= nl2br(htmlspecialchars($s['notes'])) ?></p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </td>

                        <td>
                            <?php if ($s['payment_status'] === 'completed'): ?>
                                <!-- Always show Edit button -->
                                 <button class="btn btn-sm btn-info" data-bs-toggle="modal"
                                        data-bs-target="#editSessionModal<?= $s['id'] ?>">
                                        <i class="fas fa-edit"></i> Edit
                                    </button>
                                <?php if ($s['status'] === 'confirmed'): ?>
                                    
                                    <form action="update_session_status.php" method="post" class="d-inline status-form"
                                        id="complete-form-<?= $s['id'] ?>">
                                        <input type="hidden" name="session_id" value="<?= $s['id'] ?>">
                                        <input type="hidden" name="new_status" value="completed">
                                        <button type="button" class="btn btn-sm btn-success status-btn"
                                            data-form-id="complete-form-<?= $s['id'] ?>" data-status="completed">
                                            <i class="fas fa-check"></i> Complete
                                        </button>
                                    </form>

                                    <form action="update_session_status.php" method="post" class="d-inline status-form"
                                        id="cancel-form-<?= $s['id'] ?>">
                                        <input type="hidden" name="session_id" value="<?= $s['id'] ?>">
                                        <input type="hidden" name="new_status" value="cancelled">
                                        <button type="button" class="btn btn-sm btn-danger status-btn"
                                            data-form-id="cancel-form-<?= $s['id'] ?>" data-status="cancelled">
                                            <i class="fas fa-times"></i> Cancel
                                        </button>
                                    </form>

                                <?php elseif ($s['status'] === 'completed'): ?>
                                    <span class="badge bg-success">Completed</span>

                                    <!-- Feedback button for student -->
                                    <button class="btn btn-sm btn-primary mt-1" data-bs-toggle="modal"
                                        data-bs-target="#feedbackModal<?= $s['id'] ?>">
                                        <i class="fas fa-star"></i>Feedback
                                    </button>

                                <?php elseif ($s['status'] === 'cancelled'): ?>
                                    <span class="badge bg-danger">Canceled</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary"><?= htmlspecialchars($s['status']) ?></span>
                                <?php endif; ?>

                            <?php else: ?>
                                <span class="text-muted">Waiting for Payment</span>
                            <?php endif; ?>
                        </td>
                        <div class="modal fade" id="feedbackModal<?= $s['id'] ?>" tabindex="-1"
                            aria-labelledby="feedbackModalLabel<?= $s['id'] ?>" aria-hidden="true">
                            <div class="modal-dialog">
                                <form method="post">
                                    <input type="hidden" name="session_id" value="<?= $s['id'] ?>">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="feedbackModalLabel<?= $s['id'] ?>">Rate this Session
                                            </h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label for="student_feedback" class="form-label">Your Feedback</label>
                                                <textarea name="student_feedback" class="form-control" rows="4"
                                                    required></textarea>
                                            </div>

                                        </div>
                                        <div class="modal-footer">
                                            <button type="submit" name="submit_student_feedback"
                                                class="btn btn-primary">Submit</button>
                                            <button type="button" class="btn btn-secondary"
                                                data-bs-dismiss="modal">Cancel</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>

                    </tr>
                    <!-- Edit Modal -->
                    <div class="modal fade" id="editSessionModal<?= $s['id'] ?>" tabindex="-1">
                        <div class="modal-dialog">
                            <form method="POST" action="update-session.php">
                                <input type="hidden" name="session_id" value="<?= $s['id'] ?>">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Edit Session</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="mb-2">
                                            <label>Session Type</label>
                                            <select class="form-select" name="session_type" required>
                                                <option value="hourly" <?= $s['session_type'] === 'hourly' ? 'selected' : '' ?>>Hourly</option>
                                                <option value="monthly" <?= $s['session_type'] === 'monthly' ? 'selected' : '' ?>>Monthly</option>
                                            </select>
                                        </div>

                                        <div class="mb-2">
                                            <label>Session Date</label>
                                            <input type="date" name="session_date" class="form-control"
                                                value="<?= $s['session_date'] ?>" required>
                                        </div>

                                        <div class="mb-2">
                                            <label>Hourly Rate</label>
                                            <input type="text" name="hourly_rate" class="form-control"
                                                value="<?= htmlspecialchars($s['hourly_rate']) ?>" readonly>
                                        </div>

                                        <div class="mb-2">
                                            <label>Monthly Rate</label>
                                            <input type="text" name="month_rate" class="form-control"
                                                value="<?= htmlspecialchars($s['month_rate']) ?>" readonly>
                                        </div>

                                        <div class="mb-2">
                                            <label>Start Time</label>
                                            <input type="time" name="start_time" class="form-control"
                                                value="<?= $s['start_time'] ?>">
                                        </div>

                                        <div class="mb-2">
                                            <label>End Time</label>
                                            <input type="time" name="end_time" class="form-control"
                                                value="<?= $s['end_time'] ?>">
                                        </div>

                                        <div class="mb-2">
                                            <label>Status</label>
                                            <select class="form-select" name="status">
                                                <option value="confirmed" <?= $s['status'] === 'confirmed' ? 'selected' : '' ?>>Confirmed</option>
                                                <option value="cancelled" <?= $s['status'] === 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
                                            </select>
                                        </div>

                                        <div class="mb-2">
                                            <label>Meeting Link</label>
                                            <input type="text" name="meeting_link" class="form-control"
                                                value="<?= htmlspecialchars($s['meeting_link']) ?>">
                                        </div>

                                        <div class="mb-2">
                                            <label>Notes</label>
                                            <textarea name="notes"
                                                class="form-control"><?= htmlspecialchars($s['notes']) ?></textarea>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button class="btn btn-primary" type="submit">Update</button>
                                        <button class="btn btn-secondary" type="button"
                                            data-bs-dismiss="modal">Cancel</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                <?php endforeach; ?>
            </tbody>
        </table>
        <div id="paginationControls" class="mt-3 d-flex flex-wrap gap-1"></div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const searchInput = document.getElementById('searchInput');
            const statusFilter = document.getElementById('statusFilter');
            const tableBody = document.getElementById('sessionTableBody');
            const paginationContainer = document.getElementById('paginationControls');
            const originalRows = Array.from(tableBody.querySelectorAll('tr'));
            const rowsPerPage = 10;
            let currentPage = 1;
            function filterRows() {
                const query = searchInput.value.toLowerCase();
                const selectedStatus = statusFilter.value;

                return originalRows.filter(row => {
                    const cells = row.querySelectorAll('td');
                    const student = cells[0].textContent.toLowerCase();
                    const tutor = cells[1].textContent.toLowerCase();
                    const subject = cells[2].textContent.toLowerCase();
                    const status = cells[5].textContent.toLowerCase();

                    const matchSearch = student.includes(query) || tutor.includes(query) || subject.includes(query);
                    const matchStatus = !selectedStatus || status === selectedStatus;

                    return matchSearch && matchStatus;
                });
            }
            function renderTable(rows) {
                tableBody.innerHTML = '';
                const totalPages = Math.ceil(rows.length / rowsPerPage);
                currentPage = Math.min(currentPage, totalPages) || 1;
                const start = (currentPage - 1) * rowsPerPage;
                const visibleRows = rows.slice(start, start + rowsPerPage);
                visibleRows.forEach(row => tableBody.appendChild(row));
                renderPagination(totalPages);
            }

            function renderPagination(totalPages) {
                paginationContainer.innerHTML = '';
                for (let i = 1; i <= totalPages; i++) {
                    const btn = document.createElement('button');
                    btn.textContent = i;
                    btn.className = 'btn btn-sm ' + (i === currentPage ? 'btn-primary' : 'btn-outline-primary');
                    btn.addEventListener('click', () => {
                        currentPage = i;
                        renderTable(filterRows());
                    });
                    paginationContainer.appendChild(btn);
                }
            }
            searchInput.addEventListener('input', () => renderTable(filterRows()));
            statusFilter.addEventListener('change', () => renderTable(filterRows()));
            renderTable(originalRows);
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.querySelectorAll('.status-btn').forEach(button => {
            button.addEventListener('click', function () {
                const formId = this.getAttribute('data-form-id');
                const status = this.getAttribute('data-status');
                const form = document.getElementById(formId);

                Swal.fire({
                    title: `Are you sure you want to  ${status} this session?`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: `Yes, ${status}`,
                    cancelButtonText: 'No, cancel',
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });
    </script>

    <?php
    require 'footer.php';
    ?>