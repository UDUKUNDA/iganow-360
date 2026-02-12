<?php
require 'header.php';
require '../config/database.php';

$limit = 10; // Subjects per page
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int) $_GET['page'] : 1;
$offset = ($page - 1) * $limit;

try {
    $db = (new Database())->getConnection();

    // Get total number of subjects
    $countStmt = $db->query("SELECT COUNT(*) FROM subjects");
    $totalSubjects = $countStmt->fetchColumn();
    $totalPages = ceil($totalSubjects / $limit);

    // Get paginated subjects
    $stmt = $db->prepare("SELECT s.*, c.name as category FROM subjects s JOIN subject_categories c ON s.category_id = c.id ORDER BY s.id DESC LIMIT :limit OFFSET :offset");

    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    $subjects = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
}

if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $idToDelete = (int) $_GET['delete'];
    try {
        $stmt = $db->prepare("DELETE FROM subjects WHERE id = ?");
        $stmt->execute([$idToDelete]);
        header("Location: manage-subjects.php?deleted=1");
        exit;
    } catch (PDOException $e) {
        header("Location: manage-subjects.php?error=1");
        exit;
    }
}

// Pagination setup...
$limit = 10;
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int) $_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Total subjects
$countStmt = $db->query("SELECT COUNT(*) FROM subjects");
$totalSubjects = $countStmt->fetchColumn();
$totalPages = ceil($totalSubjects / $limit);

// Get subjects with pagination
$stmt = $db->prepare("SELECT s.*, c.name as category FROM subjects s JOIN subject_categories c ON s.category_id = c.id ORDER BY s.id DESC LIMIT :limit OFFSET :offset");
$stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$subjects = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<?php if (isset($_GET['added'])): ?>
    <script>
        window.addEventListener('DOMContentLoaded', () => {
            Swal.fire({
                icon: 'success',
                title: 'Subject added!',
                text: 'The new subject has been successfully added.',
                timer: 3000,
                showConfirmButton: false
            });
        });
    </script>
<?php elseif (isset($_GET['error'])): ?>
    <script>
        window.addEventListener('DOMContentLoaded', () => {
            Swal.fire({
                icon: 'error',
                title: 'Missing fields!',
                text: 'Please provide both subject name and category.',
                timer: 3000,
                showConfirmButton: false
            });
        });
    </script>
<?php endif; ?>

<?php if (isset($_GET['deleted'])): ?>
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Deleted!',
            text: 'Subject has been successfully deleted.',
            timer: 2500,
            showConfirmButton: false
        });
    </script>
<?php elseif (isset($_GET['error'])): ?>
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Error!',
            text: 'Could not delete the subject. Try again.',
            timer: 2500,
            showConfirmButton: false
        });
    </script>
<?php endif; ?>

<style>
    .nav-link.active_subjects {
        background-color: #0d6efd;
        /* Bootstrap primary color */
        color: #fff !important;
        font-weight: bold;
        border-radius: 0.375rem;
        /* rounded corners */
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.15);
        transition: background-color 0.3s ease;
    }

    .nav-link.active_subjects i {
        color: #fff !important;
    }
</style>

<div class="dashboard-wrapper">
    <div class="container-fluid dashboard-content py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3>Manage Subjects</h3>
            <!-- Button to open modal -->

            <a href="subject_categories.php" class="btn btn-info">
                <i class="fas fa-box"></i> All Categories
</a>
            <button type="button" class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
                <i class="fas fa-folder-plus"></i> Add Subjects Category
            </button>

            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addSubjectModal">
                <i class="fas fa-plus"></i> Add Subject
            </button>
        </div>

        <table class="table table-hover table-bordered align-middle" id="subjectsTable">
            <thead class="table-secondary">
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Description</th>
                    <th>Category</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($subjects)): ?>
                    <?php foreach ($subjects as $index => $subject): ?>
                        <tr>
                            <td><?= ($offset + $index + 1) ?></td>
                            <td><?= htmlspecialchars($subject['name']) ?></td>
                            <td><?= htmlspecialchars($subject['description'] ?: 'N/A') ?></td>
                            <td><?= htmlspecialchars($subject['category']) ?></td>
                            <td>

                                <button class="btn btn-sm btn-warning" onclick='openEditModal(<?= json_encode($subject) ?>)'>
                                    <i class="fas fa-edit"></i>
                                </button>

                                <button class="btn btn-sm btn-danger" onclick="confirmDelete(<?= $subject['id'] ?>)"><i
                                        class="fas fa-trash"></i></button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="text-center">No subjects found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <!-- Pagination -->
        <?php if ($totalPages > 1): ?>
            <nav>
                <ul class="pagination justify-content-center">
                    <li class="page-item <?= ($page <= 1) ? 'disabled' : '' ?>">
                        <a class="page-link" href="?page=<?= $page - 1 ?>">Previous</a>
                    </li>

                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                        <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
                            <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
                        </li>
                    <?php endfor; ?>

                    <li class="page-item <?= ($page >= $totalPages) ? 'disabled' : '' ?>">
                        <a class="page-link" href="?page=<?= $page + 1 ?>">Next</a>
                    </li>
                </ul>
            </nav>
        <?php endif; ?>
    </div>

    <!-- Edit Modal -->
    <div class="modal fade" id="editSubjectModal" tabindex="-1" aria-labelledby="editSubjectLabel" aria-hidden="true">
        <div class="modal-dialog">
            <form id="editSubjectForm">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="editSubjectLabel">Edit Subject</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="id" id="editSubjectId">

                        <div class="mb-3">
                            <label for="editName" class="form-label">Subject Name</label>
                            <input type="text" class="form-control" name="name" id="editName" required>
                        </div>

                        <div class="mb-3">
                            <label for="editDescription" class="form-label">Description</label>
                            <textarea class="form-control" name="description" id="editDescription" rows="3"></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="editCategory" class="form-label">Category</label>
                            <select class="form-select" name="category_id" id="editCategory" required>
                                <?php
                                // Fetch all categories
                                $catStmt = $db->query("SELECT * FROM subject_categories");
                                while ($cat = $catStmt->fetch(PDO::FETCH_ASSOC)) {
                                    echo "<option value=\"{$cat['id']}\">" . htmlspecialchars($cat['name']) . "</option>";
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Update</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Add Subject Modal -->
    <div class="modal fade" id="addSubjectModal" tabindex="-1" aria-labelledby="addSubjectModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <form action="add-subject.php" method="POST" class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addSubjectModalLabel">Add New Subject</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="subjectName" class="form-label">Subject Name</label>
                        <input type="text" name="name" id="subjectName" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="subjectDescription" class="form-label">Description</label>
                        <textarea name="description" id="subjectDescription" class="form-control" rows="3"></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="categoryId" class="form-label">Category</label>
                        <select name="category_id" id="categoryId" class="form-select form-control" required>
                            <option value="">-- Select Category --</option>
                            <?php
                            // Load categories from database
                            $catStmt = $db->query("SELECT id, name FROM subject_categories ORDER BY name ASC");
                            $categories = $catStmt->fetchAll(PDO::FETCH_ASSOC);
                            foreach ($categories as $cat) {
                                echo "<option value=\"{$cat['id']}\">" . htmlspecialchars($cat['name']) . "</option>";
                            }
                            ?>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-success">Save Subject</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                </div>
            </form>
        </div>
    </div>
    <!-- Add Subject Category Modal -->
    <div class="modal fade" id="addCategoryModal" tabindex="-1" aria-labelledby="addCategoryModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <form method="POST" action="add-category.php">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Add Subject Category</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="name" class="form-label">Category Name</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea name="description" class="form-control"></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="icon" class="form-label">Icon (Font Awesome class)</label>
                            <input type="text" name="icon" class="form-control" placeholder="e.g. fa-book-open">
                        </div>
                        <div class="mb-3">
                            <label for="sort_order" class="form-label">Sort Order</label>
                            <input type="number" name="sort_order" class="form-control" value="1">
                        </div>
                        <div class="mb-3">
                            <label for="status" class="form-label">Status</label>
                            <select name="status" class="form-control">
                                <option value="1">Active</option>
                                <option value="0">Inactive</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" name="add_category" class="btn btn-success">Add Category</button>
                    </div>
                </div>
            </form>
        </div>
    </div>


    <!-- Bootstrap JS (required for modal) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>


    <!-- SweetAlert -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        <?php if (isset($_GET['deleted']) && $_GET['deleted'] == 1): ?>
            Swal.fire({
                icon: 'success',
                title: 'Deleted!',
                text: 'The subject has been deleted successfully.',
                timer: 2000,
                showConfirmButton: false
            });
        <?php elseif (isset($_GET['error']) && $_GET['error'] == 1): ?>
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: 'Something went wrong while deleting the subject.',
            });
        <?php elseif (isset($_GET['invalid']) && $_GET['invalid'] == 1): ?>
            Swal.fire({
                icon: 'warning',
                title: 'Invalid Request',
                text: 'No valid subject ID was provided.',
            });
        <?php endif; ?>
    </script>
    <script>
        function confirmDelete(id) {
            Swal.fire({
                title: 'Are you sure?',
                text: "This subject will be deleted permanently.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = 'delete-subject.php?id=' + id;
                }
            });
        }
    </script>
    <script>
        function openEditModal(subject) {
            document.getElementById('editSubjectId').value = subject.id;
            document.getElementById('editName').value = subject.name;
            document.getElementById('editDescription').value = subject.description || '';
            document.getElementById('editCategory').value = subject.category_id;

            new bootstrap.Modal(document.getElementById('editSubjectModal')).show();
        }

        document.getElementById('editSubjectForm').addEventListener('submit', function(e) {
            e.preventDefault();

            const formData = new FormData(this);

            fetch('update-subject.php', {
                    method: 'POST',
                    body: formData
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire('Updated!', data.message, 'success').then(() => {
                            location.reload();
                        });
                    } else {
                        Swal.fire('Error', data.message, 'error');
                    }
                })
                .catch(() => {
                    Swal.fire('Error', 'Something went wrong.', 'error');
                });
        });
    </script>
    <?php
    require 'footer.php';
    ?>