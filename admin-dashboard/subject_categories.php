<?php

require_once '../config/database.php';
// session_start();

// Initialize DB connection
$database = new Database();
$conn = $database->getConnection();

// Alert message
$alert = '';
if (isset($_SESSION['alert'])) {
    $alert = $_SESSION['alert'];
    unset($_SESSION['alert']);
}

// Add
if (isset($_POST['addCategory'])) {
    $stmt = $conn->prepare("INSERT INTO subject_categories (name, description, icon, sort_order, status) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([
        $_POST['name'],
        $_POST['description'],
        $_POST['icon'],
        $_POST['sort_order'],
        $_POST['status']
    ]);
    $_SESSION['alert'] = '<div class="alert alert-success">Category added successfully.</div>';
    header("Location: subject_categories.php");
    exit();
}

// Update
if (isset($_POST['updateCategory'])) {
    $stmt = $conn->prepare("UPDATE subject_categories SET name=?, description=?, icon=?, sort_order=?, status=? WHERE id=?");
    $stmt->execute([
        $_POST['name'],
        $_POST['description'],
        $_POST['icon'],
        $_POST['sort_order'],
        $_POST['status'],
        $_POST['id']
    ]);
    $_SESSION['alert'] = '<div class="alert alert-info">Category updated successfully.</div>';
    header("Location: subject_categories.php");
    exit();
}

// Delete
if (isset($_GET['delete'])) {
    $stmt = $conn->prepare("DELETE FROM subject_categories WHERE id=?");
    $stmt->execute([$_GET['delete']]);
    $_SESSION['alert'] = '<div class="alert alert-danger">Category deleted.</div>';
    header("Location: subject_categories.php");
    exit();
}

// Fetch All
$stmt = $conn->prepare("SELECT * FROM subject_categories ORDER BY sort_order ASC");
$stmt->execute();
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
require_once 'header.php';
?>

<style>
    .nav-link.active_subjects {
        background-color: #0d6efd;
        color: #fff !important;
        font-weight: bold;
        border-radius: 0.375rem;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.15);
        transition: background-color 0.3s ease;
    }

    .nav-link.active_subjects i {
        color: #fff !important;
    }
</style>

<div class="dashboard-wrapper">
    <div class="container-fluid dashboard-content py-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="fw-bold">Subject Categories</h4>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
                <i class="fa fa-plus me-1"></i> Add New
            </button>
        </div>

        <?= $alert ?>

        <div class="table-responsive">
            <table class="table table-bordered bg-white">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Description</th>
                        <th>Icon</th>
                        <th>Sort</th>
                        <th>Status</th>
                        <th width="140">Actions</th>
                    </tr>
                </thead>
                <tbody>
<?php foreach ($categories as $i => $cat): ?>
    <tr>
        <td><?= $i + 1 ?></td>
        <td><?= htmlspecialchars($cat['name']) ?></td>
        <td><?= htmlspecialchars($cat['description']) ?></td>
        <td><i class="<?= $cat['icon'] ?>"></i> <?= $cat['icon'] ?></td>
        <td><?= $cat['sort_order'] ?></td>
        <td>
            <span class="badge bg-<?= $cat['status'] == 'active' ? 'success' : 'secondary' ?>">
                <?= $cat['status'] ?>
            </span>
        </td>
        <td>
            <button class="btn btn-sm btn-info text-white" data-bs-toggle="modal" data-bs-target="#editModal<?= $cat['id'] ?>">
                <i class="fa fa-edit"></i>
            </button>
            <a href="?delete=<?= $cat['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">
                <i class="fa fa-trash"></i>
            </a>
        </td>
    </tr>
<?php endforeach; ?>
</tbody>

            </table>
        </div>
<?php foreach ($categories as $cat): ?>
<!-- Edit Modal -->
<div class="modal fade" id="editModal<?= $cat['id'] ?>" tabindex="-1" aria-labelledby="editModalLabel<?= $cat['id'] ?>" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" class="modal-content">
            <input type="hidden" name="id" value="<?= $cat['id'] ?>">
            <div class="modal-header">
                <h5 class="modal-title" id="editModalLabel<?= $cat['id'] ?>">Edit Category</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Name</label>
                    <input type="text" name="name" class="form-control" required value="<?= htmlspecialchars($cat['name']) ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control"><?= htmlspecialchars($cat['description']) ?></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Icon (FontAwesome)</label>
                    <input type="text" name="icon" class="form-control" value="<?= htmlspecialchars($cat['icon']) ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">Sort Order</label>
                    <input type="number" name="sort_order" class="form-control" value="<?= $cat['sort_order'] ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="active" <?= $cat['status'] === 'active' ? 'selected' : '' ?>>Active</option>
                        <option value="inactive" <?= $cat['status'] === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" name="updateCategory" class="btn btn-primary">Update</button>
            </div>
        </form>
    </div>
</div>
<?php endforeach; ?>

        <!-- Add Modal -->
        <div class="modal fade" id="addModal" tabindex="-1">
            <div class="modal-dialog">
                <form method="POST" class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Add Category</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Name</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control"></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Icon (FontAwesome)</label>
                            <input type="text" name="icon" class="form-control" placeholder="e.g., fa fa-book">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Sort Order</label>
                            <input type="number" name="sort_order" class="form-control" value="0">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select">
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" name="addCategory" class="btn btn-success">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once 'footer.php'; ?>