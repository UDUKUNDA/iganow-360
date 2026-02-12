<?php
require 'header.php';
require '../config/database.php';

$db = (new Database())->getConnection();

$stmt = $db->query("SELECT s.*, 
                           st.first_name AS student_name, 
                           t.first_name AS tutor_name, 
                           sub.name AS subject_name
                    FROM sessions s
                    JOIN users st ON s.student_id = st.id
                    JOIN users t ON s.tutor_id = t.id
                    JOIN subjects sub ON s.subject_id = sub.id
                    ORDER BY s.id DESC");

$sessions = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<style>
    .nav-link.active_sessions {
        background-color: #0d6efd;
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
                    <th>Tutor</th>
                    <th>Subject</th>
                    <th>Date & Time</th>
                    <th>Type</th>
                    <th>Status</th>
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
                        <td><?= htmlspecialchars($s['tutor_name']) ?></td>
                        <td><?= htmlspecialchars($s['subject_name']) ?></td>
                        <td>
                            <?= htmlspecialchars($s['session_date']) ?><br>
                            <?= htmlspecialchars($s['start_time']) ?> - <?= htmlspecialchars($s['end_time']) ?>
                        </td>
                        <td><?= ucfirst($s['session_type']) ?></td>
                        <td>
                            <span class="badge bg-<?= match ($s['status']) {
                                'scheduled' => 'primary',
                                'completed' => 'success',
                                'cancelled' => 'danger',
                                default => 'secondary'
                            } ?>">
                                <?= ucfirst($s['status']) ?>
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
                            <button class="btn btn-sm btn-info" data-bs-toggle="modal"
                                data-bs-target="#editSessionModal<?= $s['id'] ?>">
                                <i class="fas fa-edit"></i> Edit
                            </button>
                        </td>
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
                                            <label>Status</label>
                                            <select class="form-select" name="status">
                                                <option value="scheduled" <?= $s['status'] === 'scheduled' ? 'selected' : '' ?>>Scheduled</option>
                                                <option value="completed" <?= $s['status'] === 'completed' ? 'selected' : '' ?>>Completed</option>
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

            // Events
            searchInput.addEventListener('input', () => renderTable(filterRows()));
            statusFilter.addEventListener('change', () => renderTable(filterRows()));

            // Initial render
            renderTable(originalRows);
        });
    </script>

    <?php
    require 'footer.php';
    ?>