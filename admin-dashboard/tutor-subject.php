<?php
require 'header.php';
require '../config/database.php';

$database = new Database();
$pdo = $database->getConnection();

echo '<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>';

// Process Add form
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add') {
    $tutor_id = $_POST['tutor_id'] ?? null;
    $subject_id = $_POST['subject_id'] ?? null;
    $proficiency_level = $_POST['proficiency_level'] ?? null;

    if ($tutor_id && $subject_id && $proficiency_level) {
        $check = $pdo->prepare("SELECT * FROM tutor_subjects WHERE tutor_id = ? AND subject_id = ?");
        $check->execute([$tutor_id, $subject_id]);

        if ($check->rowCount() > 0) {
            echo "<script>
                Swal.fire('Warning', 'This tutor already teaches that subject!', 'warning');
            </script>";
        } else {
            $stmt = $pdo->prepare("INSERT INTO tutor_subjects (tutor_id, subject_id, proficiency_level, created_at) VALUES (?, ?, ?, NOW())");
            $stmt->execute([$tutor_id, $subject_id, $proficiency_level]);
            echo "<script>
                Swal.fire('Success', 'Tutor subject added!', 'success').then(() => {
                    window.location.href = window.location.href.split('?')[0];
                });
            </script>";
            exit;
        }
    } else {
        echo "<script>
            Swal.fire('Warning', 'All fields are required.', 'warning');
        </script>";
    }
}

// Process Edit form
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'edit') {
    $id = $_POST['id'] ?? null;
    $tutor_id = $_POST['tutor_id'] ?? null;
    $subject_id = $_POST['subject_id'] ?? null;
    $proficiency_level = $_POST['proficiency_level'] ?? null;

    if ($id && $tutor_id && $subject_id && $proficiency_level) {
        $stmt = $pdo->prepare("UPDATE tutor_subjects SET tutor_id = ?, subject_id = ?, proficiency_level = ? WHERE id = ?");
        $stmt->execute([$tutor_id, $subject_id, $proficiency_level, $id]);
        echo "<script>
            Swal.fire('Updated', 'Tutor subject updated.', 'success').then(() => {
                window.location.href = window.location.href.split('?')[0];
            });
        </script>";
        exit;
    } else {
        echo "<script>
            Swal.fire('Warning', 'All fields are required for update.', 'warning');
        </script>";
    }
}

// Handle Delete (via GET param but using JS trigger)
if (isset($_GET['delete_id'])) {
    $id = $_GET['delete_id'];
    $pdo->prepare("DELETE FROM tutor_subjects WHERE id = ?")->execute([$id]);
    echo "<script>
        Swal.fire('Deleted', 'Tutor subject deleted.', 'success').then(() => {
            window.location.href = window.location.href.split('?')[0];
        });
    </script>";
    exit;
}

// Fetch data
$tutors = $pdo->query("
    SELECT tp.id AS tutor_id, u.first_name, u.last_name
    FROM tutor_profiles tp
    JOIN users u ON tp.user_id = u.id
    ORDER BY u.first_name ASC
")->fetchAll(PDO::FETCH_ASSOC);

$subjects = $pdo->query("
    SELECT id, name
    FROM subjects
    WHERE status = 'active'
    ORDER BY name ASC
")->fetchAll(PDO::FETCH_ASSOC);

$tutorSubjects = $pdo->query("
    SELECT ts.id, ts.tutor_id, ts.subject_id, ts.proficiency_level, ts.created_at,
           CONCAT(u.first_name, ' ', u.last_name) AS tutor_name,
           s.name AS subject_name
    FROM tutor_subjects ts
    JOIN tutor_profiles tp ON ts.tutor_id = tp.id
    JOIN users u ON tp.user_id = u.id
    JOIN subjects s ON ts.subject_id = s.id
    ORDER BY ts.created_at DESC
")->fetchAll(PDO::FETCH_ASSOC);
?>

<style>
    .nav-link.active_tutor_subjects {
        background-color: #0d6efd;
        /* Bootstrap primary color */
        color: #fff !important;
        font-weight: bold;
        border-radius: 0.375rem;
        /* rounded corners */
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.15);
        transition: background-color 0.3s ease;
    }

    .nav-link.active_tutor_subjects i {
        color: #fff !important;
    }
</style>




<!-- Modal for Add -->
<div class="modal fade" id="addModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form method="POST" class="modal-content" id="addForm">
        <input type="hidden" name="action" value="add">
        <div class="modal-header">
            <h5 class="modal-title">Add Tutor Subject</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
            <div class="mb-3">
                <label for="addTutor" class="form-label">Tutor</label>
                <select name="tutor_id" id="addTutor" class="form-select" required>
                    <option value="">Choose Tutor</option>
                    <?php foreach ($tutors as $t): ?>
                        <option value="<?= $t['tutor_id'] ?>"><?= htmlspecialchars($t['first_name'] . ' ' . $t['last_name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-3">
                <label for="addSubject" class="form-label">Subject</label>
                <select name="subject_id" id="addSubject" class="form-select" required>
                    <option value="">Choose Subject</option>
                    <?php foreach ($subjects as $s): ?>
                        <option value="<?= $s['id'] ?>"><?= htmlspecialchars($s['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-3">
                <label for="addProficiency" class="form-label">Proficiency Level</label>
                <select name="proficiency_level" id="addProficiency" class="form-select" required>
                    <option value="">Select Level</option>
                    <option value="Beginner">Beginner</option>
                    <option value="Intermediate">Intermediate</option>
                    <option value="Advanced">Advanced</option>
                    <option value="Expert">Expert</option>
                </select>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-primary">Add</button>
        </div>
    </form>
  </div>
</div>
 <div class="dashboard-wrapper">
        <div class="container-fluid dashboard-content py-4">
    <div class="container-fluid dashboard-content py-4">
        <h4 class="mb-4">Tutor Subjects</h4>
        <button class="btn btn-success mb-3" data-bs-toggle="modal" data-bs-target="#addModal">+ Add Tutor Subject</button>

        <div class="table-responsive">
            <div class="mb-3">
  <input type="text" id="searchInput" class="form-control" placeholder="Search tutors, subjects, levels...">
</div>

            <table id="tutorSubjectsTable" class="table table-bordered table-striped align-middle">
                <thead class="table-secondary">
                    <tr>
                        <th>#</th>
                        <th>Tutor</th>
                        <th>Subject</th>
                        <th>Level</th>
                        <th>Created At</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($tutorSubjects as $index => $row): ?>
                        <tr>
                            <td><?= $index + 1 ?></td>
                            <td><?= htmlspecialchars($row['tutor_name']) ?></td>
                            <td><?= htmlspecialchars($row['subject_name']) ?></td>
                            <td><?= htmlspecialchars($row['proficiency_level']) ?></td>
                            <td><?= htmlspecialchars($row['created_at']) ?></td>
                            <td>
                                <!-- Edit Modal Trigger -->
                                <button class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#editModal<?= $row['id'] ?>">Edit</button>

                                <!-- Delete Button -->
                                <button class="btn btn-sm btn-danger btn-delete" data-id="<?= $row['id'] ?>">Delete</button>
                            </td>
                        </tr>

                        <!-- Edit Modal -->
                        <div class="modal fade" id="editModal<?= $row['id'] ?>" tabindex="-1" aria-labelledby="editModalLabel<?= $row['id'] ?>" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg"> <!-- optional size class modal-lg -->
    <div class="modal-content">
      <form method="POST" id="editForm<?= $row['id'] ?>" class="editForm">
        <input type="hidden" name="action" value="edit">
        <input type="hidden" name="id" value="<?= $row['id'] ?>">

        <div class="modal-header">
          <h5 class="modal-title" id="editModalLabel<?= $row['id'] ?>">Edit Subject</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>

        <div class="modal-body">
          <!-- form groups here -->
          <div class="mb-3">
            <label for="tutorSelect<?= $row['id'] ?>" class="form-label">Tutor</label>
            <select name="tutor_id" id="tutorSelect<?= $row['id'] ?>" class="form-select" required>
              <?php foreach ($tutors as $t): ?>
                <option value="<?= $t['tutor_id'] ?>" <?= $t['tutor_id'] == $row['tutor_id'] ? 'selected' : '' ?>>
                  <?= htmlspecialchars($t['first_name'] . ' ' . $t['last_name']) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="mb-3">
            <label for="subjectSelect<?= $row['id'] ?>" class="form-label">Subject</label>
            <select name="subject_id" id="subjectSelect<?= $row['id'] ?>" class="form-select" required>
              <?php foreach ($subjects as $s): ?>
                <option value="<?= $s['id'] ?>" <?= $s['id'] == $row['subject_id'] ? 'selected' : '' ?>>
                  <?= htmlspecialchars($s['name']) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="mb-3">
            <label for="levelSelect<?= $row['id'] ?>" class="form-label">Proficiency Level</label>
            <select name="proficiency_level" id="levelSelect<?= $row['id'] ?>" class="form-select" required>
              <?php foreach (["Beginner", "Intermediate", "Advanced", "Expert"] as $level): ?>
                <option value="<?= $level ?>" <?= $level == $row['proficiency_level'] ? 'selected' : '' ?>>
                  <?= $level ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary">Update</button>
        </div>
      </form>
    </div>
  </div>
</div>


                    <?php endforeach; ?>
                </tbody>
            </table>
            <!-- Pagination Controls -->
<nav aria-label="Page navigation example">
  <ul class="pagination justify-content-center" id="pagination"></ul>
</nav>

        </div>
    </div>
</div>

<script>
// Delete with SweetAlert confirmation
document.querySelectorAll('.btn-delete').forEach(btn => {
    btn.addEventListener('click', function() {
        const id = this.dataset.id;
        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                // Redirect to delete handler
                window.location.href = '?delete_id=' + id;
            }
        });
    });
});

</script>
<script>
document.addEventListener('DOMContentLoaded', function() {
  const table = document.getElementById('tutorSubjectsTable');
  const tbody = table.querySelector('tbody');
  const allRows = Array.from(tbody.querySelectorAll('tr'));
  const pagination = document.getElementById('pagination');
  const searchInput = document.getElementById('searchInput');
  const rowsPerPage = 10;

  let filteredRows = allRows.slice(); // copy all rows initially
  let currentPage = 1;

  function filterRows() {
    const query = searchInput.value.toLowerCase().trim();
    filteredRows = allRows.filter(row => {
      // Check if any cell text contains the search query
      return Array.from(row.cells).some(cell => 
        cell.textContent.toLowerCase().includes(query)
      );
    });
  }

  function showPage(page) {
    currentPage = page;

    // Hide all rows first
    allRows.forEach(row => row.style.display = 'none');

    // Calculate start/end index for filtered rows
    const start = (page - 1) * rowsPerPage;
    const end = start + rowsPerPage;

    // Show filtered rows for current page
    filteredRows.slice(start, end).forEach(row => row.style.display = '');

    renderPagination();
  }

  function renderPagination() {
    pagination.innerHTML = '';
    const totalPages = Math.ceil(filteredRows.length / rowsPerPage) || 1;

    // Previous button
    const prevLi = document.createElement('li');
    prevLi.classList.add('page-item');
    if (currentPage === 1) prevLi.classList.add('disabled');
    prevLi.innerHTML = `<a class="page-link" href="#" aria-label="Previous">&laquo;</a>`;
    prevLi.addEventListener('click', e => {
      e.preventDefault();
      if (currentPage > 1) showPage(currentPage - 1);
    });
    pagination.appendChild(prevLi);

    // Page numbers
    for(let i = 1; i <= totalPages; i++) {
      const li = document.createElement('li');
      li.classList.add('page-item');
      if(i === currentPage) li.classList.add('active');
      li.innerHTML = `<a class="page-link" href="#">${i}</a>`;
      li.addEventListener('click', e => {
        e.preventDefault();
        showPage(i);
      });
      pagination.appendChild(li);
    }

    // Next button
    const nextLi = document.createElement('li');
    nextLi.classList.add('page-item');
    if (currentPage === totalPages) nextLi.classList.add('disabled');
    nextLi.innerHTML = `<a class="page-link" href="#" aria-label="Next">&raquo;</a>`;
    nextLi.addEventListener('click', e => {
      e.preventDefault();
      if (currentPage < totalPages) showPage(currentPage + 1);
    });
    pagination.appendChild(nextLi);
  }

  // On typing in search input
  searchInput.addEventListener('input', () => {
    filterRows();
    showPage(1); // Reset to page 1 after filtering
  });

  // Initialize
  filterRows();
  showPage(1);
});
</script>



<?php require 'footer.php'; ?>
