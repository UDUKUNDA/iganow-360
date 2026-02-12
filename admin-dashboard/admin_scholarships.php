<?php
// Start session and include files at the VERY TOP
session_start();
require '../config/database.php';

$db = (new Database())->getConnection();

// ===== HANDLE SCHOLARSHIP OPERATIONS FIRST =====
// Process all actions BEFORE any HTML output

// Handle POST requests
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Add new scholarship
    if (isset($_POST['add_scholarship'])) {
        $school_id = (int)$_POST['school_id'];
        $title = trim($_POST['title']);
        $short_description = trim($_POST['short_description']);
        $full_description = trim($_POST['full_description']);
        $eligibility_criteria = trim($_POST['eligibility_criteria']);
        $location = trim($_POST['location'] ?? '');
        $application_deadline = $_POST['application_deadline'];
        $scholarship_amount = trim($_POST['scholarship_amount'] ?? '');
        $application_method = $_POST['application_method'];
        $application_url = trim($_POST['application_url'] ?? '');
        $is_active = isset($_POST['is_active']) ? 1 : 0;
        
        $sql = "INSERT INTO scholarships (school_id, title, short_description, full_description, eligibility_criteria, 
                location, application_deadline, scholarship_amount, application_method, application_url, is_active, created_at) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())";
        
        $stmt = $db->prepare($sql);
        $stmt->execute([
            $school_id, $title, $short_description, $full_description, $eligibility_criteria,
            $location, $application_deadline, $scholarship_amount, $application_method, 
            $application_url, $is_active
        ]);
        
        $_SESSION['message'] = "Scholarship added successfully!";
        $_SESSION['message_type'] = "success";
        header("Location: admin_scholarships.php");
        exit;
    }
    
    // Update scholarship
    if (isset($_POST['update_scholarship'])) {
        $id = (int)$_POST['scholarship_id'];
        $school_id = (int)$_POST['school_id'];
        $title = trim($_POST['title']);
        $short_description = trim($_POST['short_description']);
        $full_description = trim($_POST['full_description']);
        $eligibility_criteria = trim($_POST['eligibility_criteria']);
        $location = trim($_POST['location'] ?? '');
        $application_deadline = $_POST['application_deadline'];
        $scholarship_amount = trim($_POST['scholarship_amount'] ?? '');
        $application_method = $_POST['application_method'];
        $application_url = trim($_POST['application_url'] ?? '');
        $is_active = isset($_POST['is_active']) ? 1 : 0;
        
        $sql = "UPDATE scholarships SET 
                school_id = ?, 
                title = ?, 
                short_description = ?, 
                full_description = ?, 
                eligibility_criteria = ?, 
                location = ?, 
                application_deadline = ?, 
                scholarship_amount = ?, 
                application_method = ?, 
                application_url = ?, 
                is_active = ?, 
                updated_at = NOW() 
                WHERE id = ?";
        
        $stmt = $db->prepare($sql);
        $stmt->execute([
            $school_id, $title, $short_description, $full_description, $eligibility_criteria,
            $location, $application_deadline, $scholarship_amount, $application_method, 
            $application_url, $is_active, $id
        ]);
        
        $_SESSION['message'] = "Scholarship updated successfully!";
        $_SESSION['message_type'] = "success";
        header("Location: admin_scholarships.php");
        exit;
    }
}

// Handle GET actions
if (isset($_GET['action'])) {
    // Delete scholarship
    if ($_GET['action'] === 'delete' && isset($_GET['id'])) {
        $id = (int)$_GET['id'];
        $stmt = $db->prepare("DELETE FROM scholarships WHERE id = ?");
        $stmt->execute([$id]);
        
        $_SESSION['message'] = "Scholarship deleted successfully!";
        $_SESSION['message_type'] = "success";
        header("Location: admin_scholarships.php");
        exit;
    }
    
    // Toggle status
    if ($_GET['action'] === 'toggle' && isset($_GET['id'])) {
        $id = (int)$_GET['id'];
        $stmt = $db->prepare("UPDATE scholarships SET is_active = NOT is_active WHERE id = ?");
        $stmt->execute([$id]);
        
        $_SESSION['message'] = "Scholarship status updated!";
        $_SESSION['message_type'] = "success";
        header("Location: admin_scholarships.php");
        exit;
    }
}

// Now include header AFTER all header redirects
require 'header.php';

// Get all scholarships with school info
$scholarships = $db->query("
    SELECT s.*, sc.name as school_name, sc.logo as school_logo 
    FROM scholarships s 
    LEFT JOIN schools sc ON s.school_id = sc.id 
    ORDER BY s.created_at DESC
")->fetchAll(PDO::FETCH_ASSOC);

// Get all active schools for dropdown
$schools = $db->query("SELECT id, name FROM schools WHERE is_active = 1 ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);

// Get scholarship data for edit
$editScholarship = null;
if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $stmt = $db->prepare("SELECT * FROM scholarships WHERE id = ?");
    $stmt->execute([$id]);
    $editScholarship = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Scholarships</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f5f7fb; }
        .dashboard-content { max-width: 1400px; margin: 0 auto; }
        .page-header { background: white; border-radius: 15px; padding: 30px; margin-bottom: 30px; box-shadow: 0 5px 15px rgba(0,0,0,0.08); }
        .btn-custom { border-radius: 8px; padding: 10px 25px; font-weight: 500; }
        .btn-primary-custom { background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); border: none; }
        .table-container { background: white; border-radius: 15px; padding: 30px; box-shadow: 0 5px 15px rgba(0,0,0,0.08); }
        .table th { background: #f8f9fa; border-bottom: 2px solid #e9ecef; }
        .table td { vertical-align: middle; }
        .school-logo-small { width: 40px; height: 40px; border-radius: 5px; object-fit: cover; }
        .status-badge { padding: 5px 12px; border-radius: 20px; font-size: 0.85rem; font-weight: 500; }
        .status-active { background: #d1fae5; color: #065f46; }
        .status-inactive { background: #fee2e2; color: #991b1b; }
        .action-buttons { display: flex; gap: 8px; }
        .btn-action { padding: 6px 12px; border-radius: 6px; border: none; font-size: 0.85rem; }
        .btn-edit { background: #48bb78; color: white; }
        .btn-delete { background: #f56565; color: white; }
        .btn-toggle { background: #4299e1; color: white; }
        .btn-view { background: #9f7aea; color: white; }
        .modal-content { border-radius: 15px; }
        .modal-header { background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); color: white; border-radius: 15px 15px 0 0; }
        .deadline-warning { color: #e53e3e; font-weight: 600; }
        .deadline-safe { color: #38a169; font-weight: 600; }
    </style>
</head>
<body>
    <div class="dashboard-wrapper">
        <div class="container-fluid dashboard-content py-4">
            <!-- Page Header -->
            <div class="page-header">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h2 class="fw-bold text-primary mb-2">Manage Scholarships</h2>
                        <p class="text-muted mb-0">Add, edit, and manage all scholarships</p>
                    </div>
                    <div>
                        <a href="admin_schools.php" class="btn btn-secondary btn-custom me-2">
                            <i class="fas fa-school me-1"></i> Schools
                        </a>
                        <button class="btn btn-primary btn-custom btn-primary-custom" data-bs-toggle="modal" data-bs-target="#addScholarshipModal">
                            <i class="fas fa-plus me-1"></i> Add Scholarship
                        </button>
                    </div>
                </div>
            </div>

            <!-- Message Alert -->
            <?php if (isset($_SESSION['message'])): ?>
                <div class="alert alert-<?php echo $_SESSION['message_type'] === 'error' ? 'danger' : 'success'; ?> alert-dismissible fade show" role="alert">
                    <?php echo htmlspecialchars($_SESSION['message']); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php unset($_SESSION['message'], $_SESSION['message_type']); ?>
            <?php endif; ?>

            <!-- Scholarships Table -->
            <div class="table-container">
                <?php if (empty($scholarships)): ?>
                    <div class="text-center py-5">
                        <i class="fas fa-graduation-cap fa-4x text-muted mb-3"></i>
                        <h4>No Scholarships Found</h4>
                        <p class="text-muted">Start by adding your first scholarship</p>
                        <button class="btn btn-primary btn-custom btn-primary-custom" data-bs-toggle="modal" data-bs-target="#addScholarshipModal">
                            <i class="fas fa-plus me-1"></i> Add Scholarship
                        </button>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>School</th>
                                    <th>Scholarship Title</th>
                                    <th>Amount</th>
                                    <th>Deadline</th>
                                    <th>Status</th>
                                    <th>Created</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($scholarships as $scholarship): 
                                    $deadline = strtotime($scholarship['application_deadline']);
                                    $now = time();
                                    $daysLeft = floor(($deadline - $now) / (60 * 60 * 24));
                                ?>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <?php if ($scholarship['school_logo']): ?>
                                                    <img src="../uploads/schools/<?php echo htmlspecialchars($scholarship['school_logo']); ?>" 
                                                         alt="Logo" class="school-logo-small">
                                                <?php else: ?>
                                                    <div class="school-logo-small bg-light d-flex align-items-center justify-content-center">
                                                        <i class="fas fa-school text-muted"></i>
                                                    </div>
                                                <?php endif; ?>
                                                <div>
                                                    <div class="small fw-bold"><?php echo htmlspecialchars($scholarship['school_name'] ?? 'Unknown'); ?></div>
                                                    <div class="small text-muted"><?php echo htmlspecialchars($scholarship['location']); ?></div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <strong><?php echo htmlspecialchars($scholarship['title']); ?></strong>
                                            <p class="text-muted mb-0 small"><?php echo substr(htmlspecialchars($scholarship['short_description']), 0, 60); ?>...</p>
                                        </td>
                                        <td><?php echo htmlspecialchars($scholarship['scholarship_amount']); ?></td>
                                        <td>
                                            <div class="<?php echo $daysLeft < 7 ? 'deadline-warning' : 'deadline-safe'; ?>">
                                                <?php echo date('M d, Y', $deadline); ?>
                                                <br>
                                                <small class="text-muted">
                                                    <?php if ($daysLeft > 0): ?>
                                                        (<?php echo $daysLeft; ?> days left)
                                                    <?php elseif ($daysLeft == 0): ?>
                                                        (Today)
                                                    <?php else: ?>
                                                        (Expired)
                                                    <?php endif; ?>
                                                </small>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="status-badge <?php echo $scholarship['is_active'] ? 'status-active' : 'status-inactive'; ?>">
                                                <?php echo $scholarship['is_active'] ? 'Active' : 'Inactive'; ?>
                                            </span>
                                        </td>
                                        <td><?php echo date('M d, Y', strtotime($scholarship['created_at'])); ?></td>
                                        <td>
                                            <div class="action-buttons">
                                                <a href="view_scholarship.php?id=<?php echo $scholarship['id']; ?>" 
                                                   class="btn-action btn-view" title="View" target="_blank">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <button class="btn-action btn-edit" 
                                                        onclick="editScholarship(<?php echo $scholarship['id']; ?>)"
                                                        data-bs-toggle="modal" 
                                                        data-bs-target="#addScholarshipModal"
                                                        title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <button class="btn-action btn-toggle" 
                                                        onclick="toggleScholarship(<?php echo $scholarship['id']; ?>)" 
                                                        title="Toggle Status">
                                                    <i class="fas fa-power-off"></i>
                                                </button>
                                                <button class="btn-action btn-delete" 
                                                        onclick="deleteScholarship(<?php echo $scholarship['id']; ?>)" 
                                                        title="Delete">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Add/Edit Scholarship Modal -->
    <div class="modal fade" id="addScholarshipModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="scholarshipModalTitle">Add New Scholarship</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" id="scholarshipForm">
                    <div class="modal-body">
                        <input type="hidden" id="scholarship_id" name="scholarship_id">
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">School *</label>
                                <select class="form-select" name="school_id" id="scholarship_school_id" required>
                                    <option value="">Select School</option>
                                    <?php foreach ($schools as $school): ?>
                                        <option value="<?php echo $school['id']; ?>"><?php echo htmlspecialchars($school['name']); ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <?php if (empty($schools)): ?>
                                    <div class="text-danger small mt-1">
                                        <i class="fas fa-exclamation-triangle"></i> No active schools found. 
                                        <a href="admin_schools.php">Add a school first</a>.
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Scholarship Title *</label>
                                <input type="text" class="form-control" name="title" id="scholarship_title" required>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Short Description *</label>
                            <textarea class="form-control" name="short_description" id="short_description" rows="2" maxlength="500" required></textarea>
                            <div class="form-text">Max 500 characters</div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Full Description *</label>
                            <textarea class="form-control" name="full_description" id="full_description" rows="4" required></textarea>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Eligibility Criteria *</label>
                            <textarea class="form-control" name="eligibility_criteria" id="eligibility_criteria" rows="3" required></textarea>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Location</label>
                                <input type="text" class="form-control" name="location" id="scholarship_location">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Application Deadline *</label>
                                <input type="date" class="form-control" name="application_deadline" id="application_deadline" required>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Scholarship Amount/Type</label>
                                <input type="text" class="form-control" name="scholarship_amount" id="scholarship_amount" 
                                       placeholder="e.g., Full Scholarship, 50% Tuition, KES 100,000">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Application Method *</label>
                                <select class="form-select" name="application_method" id="application_method" required>
                                    <option value="external_link">External Link</option>
                                    <option value="internal">Internal Form</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="mb-3" id="urlField">
                            <label class="form-label">Application URL *</label>
                            <input type="url" class="form-control" name="application_url" id="application_url" 
                                   placeholder="https://forms.google.com/your-form-link">
                        </div>
                        
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="is_active" id="scholarship_is_active" value="1" checked>
                            <label class="form-check-label" for="scholarship_is_active">Active</label>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary" name="add_scholarship" id="scholarshipSubmitBtn">Save Scholarship</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
    // Toggle URL field based on application method
    document.getElementById('application_method').addEventListener('change', function() {
        const urlField = document.getElementById('urlField');
        const urlInput = document.getElementById('application_url');
        if (this.value === 'internal') {
            urlField.style.display = 'none';
            urlInput.required = false;
        } else {
            urlField.style.display = 'block';
            urlInput.required = true;
        }
    });

    // Set minimum date for deadline
    const deadlineInput = document.getElementById('application_deadline');
    const today = new Date().toISOString().split('T')[0];
    deadlineInput.min = today;

    // Edit scholarship function
    function editScholarship(id) {
        fetch(`get_scholarship.php?id=${id}`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const scholarship = data.scholarship;
                    document.getElementById('scholarshipModalTitle').textContent = 'Edit Scholarship';
                    document.getElementById('scholarship_id').value = scholarship.id;
                    document.getElementById('scholarship_school_id').value = scholarship.school_id;
                    document.getElementById('scholarship_title').value = scholarship.title;
                    document.getElementById('short_description').value = scholarship.short_description;
                    document.getElementById('full_description').value = scholarship.full_description;
                    document.getElementById('eligibility_criteria').value = scholarship.eligibility_criteria;
                    document.getElementById('scholarship_location').value = scholarship.location || '';
                    document.getElementById('application_deadline').value = scholarship.application_deadline;
                    document.getElementById('scholarship_amount').value = scholarship.scholarship_amount || '';
                    document.getElementById('application_method').value = scholarship.application_method;
                    document.getElementById('application_url').value = scholarship.application_url || '';
                    document.getElementById('scholarship_is_active').checked = scholarship.is_active == 1;
                    
                    // Change form action
                    const submitBtn = document.getElementById('scholarshipSubmitBtn');
                    submitBtn.name = 'update_scholarship';
                    submitBtn.textContent = 'Update Scholarship';
                    
                    // Toggle URL field
                    const urlField = document.getElementById('urlField');
                    if (scholarship.application_method === 'internal') {
                        urlField.style.display = 'none';
                    } else {
                        urlField.style.display = 'block';
                    }
                }
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire('Error', 'Failed to load scholarship data', 'error');
            });
    }

    // Delete scholarship function
    function deleteScholarship(id) {
        Swal.fire({
            title: 'Are you sure?',
            text: "This scholarship will be permanently deleted!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = `admin_scholarships.php?action=delete&id=${id}`;
            }
        });
    }

    // Toggle scholarship status
    function toggleScholarship(id) {
        Swal.fire({
            title: 'Toggle Status',
            text: "Are you sure you want to change the status of this scholarship?",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            confirmButtonText: 'Yes, toggle it!'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = `admin_scholarships.php?action=toggle&id=${id}`;
            }
        });
    }

    // Reset modal when closed
    document.getElementById('addScholarshipModal').addEventListener('hidden.bs.modal', function () {
        const form = document.getElementById('scholarshipForm');
        form.reset();
        document.getElementById('scholarshipModalTitle').textContent = 'Add New Scholarship';
        document.getElementById('scholarship_id').value = '';
        document.getElementById('urlField').style.display = 'block';
        
        const submitBtn = document.getElementById('scholarshipSubmitBtn');
        submitBtn.name = 'add_scholarship';
        submitBtn.textContent = 'Save Scholarship';
        
        // Reset minimum date
        deadlineInput.min = today;
    });
    </script>
</body>
</html>