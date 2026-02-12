<?php
// Start session and include files at the VERY TOP
session_start();
require '../config/database.php';

$db = (new Database())->getConnection();

// ===== HANDLE SCHOOL OPERATIONS FIRST =====
// Process all actions BEFORE any HTML output

// Handle POST requests
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Add new school
    if (isset($_POST['add_school'])) {
        $name = trim($_POST['name'] ?? '');
        $location = trim($_POST['location'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $contact_email = trim($_POST['contact_email'] ?? '');
        $contact_phone = trim($_POST['contact_phone'] ?? '');
        $website = trim($_POST['website'] ?? '');
        $is_active = isset($_POST['is_active']) ? 1 : 0;
        
        // Handle file upload
        $logo = null;
        if (isset($_FILES['logo']) && $_FILES['logo']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = '../uploads/schools/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
            
            $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
            $fileType = $_FILES['logo']['type'];
            
            if (in_array($fileType, $allowedTypes)) {
                $filename = 'school_' . time() . '_' . uniqid() . '.' . strtolower(pathinfo($_FILES['logo']['name'], PATHINFO_EXTENSION));
                $targetPath = $uploadDir . $filename;
                
                if (move_uploaded_file($_FILES['logo']['tmp_name'], $targetPath)) {
                    $logo = $filename;
                }
            }
        }
        
        $sql = "INSERT INTO schools (name, logo, description, location, contact_email, contact_phone, website, is_active, created_at) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())";
        $stmt = $db->prepare($sql);
        $stmt->execute([$name, $logo, $description, $location, $contact_email, $contact_phone, $website, $is_active]);
        
        $_SESSION['message'] = "School added successfully!";
        $_SESSION['message_type'] = "success";
        header("Location: admin_schools.php");
        exit;
    }
    
    // Update school
    if (isset($_POST['update_school'])) {
        $id = (int)$_POST['school_id'];
        $name = trim($_POST['name'] ?? '');
        $location = trim($_POST['location'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $contact_email = trim($_POST['contact_email'] ?? '');
        $contact_phone = trim($_POST['contact_phone'] ?? '');
        $website = trim($_POST['website'] ?? '');
        $is_active = isset($_POST['is_active']) ? 1 : 0;
        
        // Handle logo update
        $logo = $_POST['current_logo'] ?? null;
        if (isset($_FILES['logo']) && $_FILES['logo']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = '../uploads/schools/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
            
            $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
            $fileType = $_FILES['logo']['type'];
            
            if (in_array($fileType, $allowedTypes)) {
                $filename = 'school_' . time() . '_' . uniqid() . '.' . strtolower(pathinfo($_FILES['logo']['name'], PATHINFO_EXTENSION));
                $targetPath = $uploadDir . $filename;
                
                if (move_uploaded_file($_FILES['logo']['tmp_name'], $targetPath)) {
                    // Delete old logo if exists
                    if ($logo && file_exists($uploadDir . $logo)) {
                        unlink($uploadDir . $logo);
                    }
                    $logo = $filename;
                }
            }
        }
        
        $sql = "UPDATE schools SET 
                name = ?, 
                logo = ?, 
                description = ?, 
                location = ?, 
                contact_email = ?, 
                contact_phone = ?, 
                website = ?, 
                is_active = ?, 
                updated_at = NOW() 
                WHERE id = ?";
        $stmt = $db->prepare($sql);
        $stmt->execute([$name, $logo, $description, $location, $contact_email, $contact_phone, $website, $is_active, $id]);
        
        $_SESSION['message'] = "School updated successfully!";
        $_SESSION['message_type'] = "success";
        header("Location: admin_schools.php");
        exit;
    }
}

// Handle GET actions
if (isset($_GET['action'])) {
    // Delete school
    if ($_GET['action'] === 'delete' && isset($_GET['id'])) {
        $id = (int)$_GET['id'];
        
        // Check if school has scholarships
        $checkStmt = $db->prepare("SELECT COUNT(*) FROM scholarships WHERE school_id = ?");
        $checkStmt->execute([$id]);
        $scholarshipCount = $checkStmt->fetchColumn();
        
        if ($scholarshipCount > 0) {
            $_SESSION['message'] = "Cannot delete school. It has $scholarshipCount scholarship(s) associated.";
            $_SESSION['message_type'] = "error";
        } else {
            // Get and delete logo
            $logoStmt = $db->prepare("SELECT logo FROM schools WHERE id = ?");
            $logoStmt->execute([$id]);
            $logo = $logoStmt->fetchColumn();
            
            if ($logo && file_exists('../uploads/schools/' . $logo)) {
                unlink('../uploads/schools/' . $logo);
            }
            
            // Delete school
            $stmt = $db->prepare("DELETE FROM schools WHERE id = ?");
            $stmt->execute([$id]);
            
            $_SESSION['message'] = "School deleted successfully!";
            $_SESSION['message_type'] = "success";
        }
        header("Location: admin_schools.php");
        exit;
    }
    
    // Toggle status
    if ($_GET['action'] === 'toggle' && isset($_GET['id'])) {
        $id = (int)$_GET['id'];
        $stmt = $db->prepare("UPDATE schools SET is_active = NOT is_active WHERE id = ?");
        $stmt->execute([$id]);
        
        $_SESSION['message'] = "School status updated!";
        $_SESSION['message_type'] = "success";
        header("Location: admin_schools.php");
        exit;
    }
}

// Now include header AFTER all header redirects
require 'header.php';

// Get all schools for display
$schools = $db->query("SELECT * FROM schools ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);

// Get school data for edit
$editSchool = null;
if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $stmt = $db->prepare("SELECT * FROM schools WHERE id = ?");
    $stmt->execute([$id]);
    $editSchool = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Schools</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f5f7fb; }
        .dashboard-content { max-width: 1400px; margin: 0 auto; }
        .page-header { background: white; border-radius: 15px; padding: 30px; margin-bottom: 30px; box-shadow: 0 5px 15px rgba(0,0,0,0.08); }
        .btn-custom { border-radius: 8px; padding: 10px 25px; font-weight: 500; }
        .btn-primary-custom { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none; }
        .table-container { background: white; border-radius: 15px; padding: 30px; box-shadow: 0 5px 15px rgba(0,0,0,0.08); }
        .table th { background: #f8f9fa; border-bottom: 2px solid #e9ecef; }
        .table td { vertical-align: middle; }
        .school-logo { width: 60px; height: 60px; border-radius: 8px; object-fit: cover; border: 2px solid #e9ecef; }
        .status-badge { padding: 5px 12px; border-radius: 20px; font-size: 0.85rem; font-weight: 500; }
        .status-active { background: #d1fae5; color: #065f46; }
        .status-inactive { background: #fee2e2; color: #991b1b; }
        .action-buttons { display: flex; gap: 8px; }
        .btn-action { padding: 6px 12px; border-radius: 6px; border: none; font-size: 0.85rem; }
        .btn-edit { background: #48bb78; color: white; }
        .btn-delete { background: #f56565; color: white; }
        .btn-toggle { background: #4299e1; color: white; }
        .modal-content { border-radius: 15px; }
        .modal-header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border-radius: 15px 15px 0 0; }
    </style>
</head>
<body>
    <div class="dashboard-wrapper">
        <div class="container-fluid dashboard-content py-4">
            <!-- Page Header -->
            <div class="page-header">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h2 class="fw-bold text-primary mb-2">Manage Schools</h2>
                        <p class="text-muted mb-0">Add, edit, and manage all schools</p>
                    </div>
                    <div>
                        <a href="admin_scholarships.php" class="btn btn-secondary btn-custom me-2">
                            <i class="fas fa-graduation-cap me-1"></i> Scholarships
                        </a>
                        <button class="btn btn-primary btn-custom btn-primary-custom" data-bs-toggle="modal" data-bs-target="#addSchoolModal">
                            <i class="fas fa-plus me-1"></i> Add School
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

            <!-- Schools Table -->
            <div class="table-container">
                <?php if (empty($schools)): ?>
                    <div class="text-center py-5">
                        <i class="fas fa-school fa-4x text-muted mb-3"></i>
                        <h4>No Schools Found</h4>
                        <p class="text-muted">Start by adding your first school</p>
                        <button class="btn btn-primary btn-custom btn-primary-custom" data-bs-toggle="modal" data-bs-target="#addSchoolModal">
                            <i class="fas fa-plus me-1"></i> Add School
                        </button>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Logo</th>
                                    <th>School Name</th>
                                    <th>Location</th>
                                    <th>Contact</th>
                                    <th>Status</th>
                                    <th>Created</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($schools as $school): ?>
                                    <tr>
                                        <td>
                                            <?php if ($school['logo']): ?>
                                                <img src="../uploads/schools/<?php echo htmlspecialchars($school['logo']); ?>" 
                                                     alt="Logo" class="school-logo">
                                            <?php else: ?>
                                                <div class="school-logo bg-light d-flex align-items-center justify-content-center">
                                                    <i class="fas fa-school text-muted"></i>
                                                </div>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <strong><?php echo htmlspecialchars($school['name']); ?></strong>
                                            <?php if ($school['description']): ?>
                                                <p class="text-muted mb-0 small"><?php echo substr(htmlspecialchars($school['description']), 0, 50); ?>...</p>
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo htmlspecialchars($school['location']); ?></td>
                                        <td>
                                            <?php if ($school['contact_email']): ?>
                                                <div class="small"><?php echo htmlspecialchars($school['contact_email']); ?></div>
                                            <?php endif; ?>
                                            <?php if ($school['contact_phone']): ?>
                                                <div class="small"><?php echo htmlspecialchars($school['contact_phone']); ?></div>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <span class="status-badge <?php echo $school['is_active'] ? 'status-active' : 'status-inactive'; ?>">
                                                <?php echo $school['is_active'] ? 'Active' : 'Inactive'; ?>
                                            </span>
                                        </td>
                                        <td><?php echo date('M d, Y', strtotime($school['created_at'])); ?></td>
                                        <td>
                                            <div class="action-buttons">
                                                <button class="btn-action btn-edit" 
                                                        onclick="editSchool(<?php echo $school['id']; ?>)"
                                                        data-bs-toggle="modal" 
                                                        data-bs-target="#addSchoolModal"
                                                        title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <button class="btn-action btn-toggle" 
                                                        onclick="toggleSchool(<?php echo $school['id']; ?>)" 
                                                        title="Toggle Status">
                                                    <i class="fas fa-power-off"></i>
                                                </button>
                                                <button class="btn-action btn-delete" 
                                                        onclick="deleteSchool(<?php echo $school['id']; ?>)" 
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

    <!-- Add/Edit School Modal -->
    <div class="modal fade" id="addSchoolModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle">Add New School</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" enctype="multipart/form-data" id="schoolForm">
                    <div class="modal-body">
                        <input type="hidden" id="school_id" name="school_id">
                        <input type="hidden" id="current_logo" name="current_logo">
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">School Name *</label>
                                <input type="text" class="form-control" name="name" id="school_name" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Location *</label>
                                <input type="text" class="form-control" name="location" id="school_location" required>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea class="form-control" name="description" id="school_description" rows="3"></textarea>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Contact Email</label>
                                <input type="email" class="form-control" name="contact_email" id="contact_email">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Contact Phone</label>
                                <input type="text" class="form-control" name="contact_phone" id="contact_phone">
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Website</label>
                            <input type="url" class="form-control" name="website" id="website" placeholder="https://example.com">
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">School Logo</label>
                            <input type="file" class="form-control" name="logo" id="logo" accept="image/*">
                            <div class="form-text">Max 2MB. JPG, PNG, GIF, WebP allowed.</div>
                            <div id="logoPreview" class="mt-2"></div>
                        </div>
                        
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" checked>
                            <label class="form-check-label" for="is_active">Active</label>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary" name="add_school" id="submitBtn">Save School</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
    // Edit school function
    function editSchool(id) {
        fetch(`get_school.php?id=${id}`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const school = data.school;
                    document.getElementById('modalTitle').textContent = 'Edit School';
                    document.getElementById('school_id').value = school.id;
                    document.getElementById('school_name').value = school.name;
                    document.getElementById('school_location').value = school.location;
                    document.getElementById('school_description').value = school.description || '';
                    document.getElementById('contact_email').value = school.contact_email || '';
                    document.getElementById('contact_phone').value = school.contact_phone || '';
                    document.getElementById('website').value = school.website || '';
                    document.getElementById('current_logo').value = school.logo || '';
                    document.getElementById('is_active').checked = school.is_active == 1;
                    
                    // Change form action
                    const submitBtn = document.getElementById('submitBtn');
                    submitBtn.name = 'update_school';
                    submitBtn.textContent = 'Update School';
                    
                    // Show logo preview
                    const preview = document.getElementById('logoPreview');
                    preview.innerHTML = '';
                    if (school.logo) {
                        preview.innerHTML = `
                            <p class="small text-muted">Current Logo:</p>
                            <img src="../uploads/schools/${school.logo}" 
                                 alt="Current Logo" 
                                 style="max-width: 100px; border-radius: 5px; border: 1px solid #dee2e6;">
                        `;
                    }
                }
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire('Error', 'Failed to load school data', 'error');
            });
    }

    // Delete school function
    function deleteSchool(id) {
        Swal.fire({
            title: 'Are you sure?',
            text: "This school will be permanently deleted!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = `admin_schools.php?action=delete&id=${id}`;
            }
        });
    }

    // Toggle school status
    function toggleSchool(id) {
        Swal.fire({
            title: 'Toggle Status',
            text: "Are you sure you want to change the status of this school?",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            confirmButtonText: 'Yes, toggle it!'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = `admin_schools.php?action=toggle&id=${id}`;
            }
        });
    }

    // Reset modal when closed
    document.getElementById('addSchoolModal').addEventListener('hidden.bs.modal', function () {
        const form = document.getElementById('schoolForm');
        form.reset();
        document.getElementById('modalTitle').textContent = 'Add New School';
        document.getElementById('school_id').value = '';
        document.getElementById('current_logo').value = '';
        document.getElementById('logoPreview').innerHTML = '';
        
        const submitBtn = document.getElementById('submitBtn');
        submitBtn.name = 'add_school';
        submitBtn.textContent = 'Save School';
    });

    // Preview logo before upload
    document.getElementById('logo').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const preview = document.getElementById('logoPreview');
                preview.innerHTML = `
                    <p class="small text-muted">New Logo Preview:</p>
                    <img src="${e.target.result}" 
                         alt="Logo Preview" 
                         style="max-width: 100px; border-radius: 5px; border: 1px solid #dee2e6;">
                `;
            }
            reader.readAsDataURL(file);
        }
    });
    </script>
</body>
</html>