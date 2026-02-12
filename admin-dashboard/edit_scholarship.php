<?php


// Start output buffering to prevent headers already sent error
ob_start();

require '../config/database.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$db = (new Database())->getConnection();

// Fetch scholarship details
$query = "SELECT * FROM scholarships WHERE id = ?";
$stmt = $db->prepare($query);
$stmt->execute([$id]);
$scholarship = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$scholarship) {
    $_SESSION['message'] = "Scholarship not found!";
    $_SESSION['message_type'] = "error";
    header("Location: admin_scholarships.php");
    exit;
}

// Fetch schools for dropdown
$schools = $db->query("SELECT * FROM schools ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_scholarship'])) {
    $school_id = (int)$_POST['school_id'];
    $title = trim($_POST['title']);
    $short_description = trim($_POST['short_description']);
    $full_description = trim($_POST['full_description']);
    $eligibility_criteria = trim($_POST['eligibility_criteria']);
    $location = trim($_POST['location'] ?? '');
    $application_deadline = $_POST['application_deadline'];
    $scholarship_amount = trim($_POST['scholarship_amount'] ?? '');
    $application_method = $_POST['application_method'];
    $application_url = ($application_method === 'external_link') ? trim($_POST['application_url']) : '';
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    
    try {
        $stmt = $db->prepare("UPDATE scholarships SET 
            school_id = ?, title = ?, short_description = ?, full_description = ?,
            eligibility_criteria = ?, location = ?, application_deadline = ?,
            scholarship_amount = ?, application_method = ?, application_url = ?, is_active = ?
            WHERE id = ?");
        
        $stmt->execute([
            $school_id, $title, $short_description, $full_description, $eligibility_criteria,
            $location, $application_deadline, $scholarship_amount, $application_method,
            $application_url, $is_active, $id
        ]);
        
        $_SESSION['message'] = "Scholarship updated successfully!";
        $_SESSION['message_type'] = "success";
        header("Location: admin_scholarships.php");
        exit;
    } catch (PDOException $e) {
        $error = "Error updating scholarship: " . $e->getMessage();
    }
}

// Now output HTML
require 'header.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Scholarship - Admin Panel</title>
    <style>
        .form-container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            padding: 30px;
        }
        
        .form-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 10px 10px 0 0;
            margin: -30px -30px 30px -30px;
        }
        
        .form-label {
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 8px;
        }
        
        .required::after {
            content: " *";
            color: #e53e3e;
        }
        
        .form-control, .form-select {
            border-radius: 8px;
            border: 1px solid #e2e8f0;
            padding: 10px 15px;
            transition: all 0.3s ease;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        
        .textarea-counter {
            font-size: 0.85rem;
            color: #718096;
            margin-top: 5px;
        }
        
        .btn-custom {
            padding: 10px 30px;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .btn-custom-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
        }
        
        .btn-custom-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
            color: white;
        }
    </style>
</head>
<body>
    <div class="dashboard-wrapper">
        <div class="container-fluid dashboard-content py-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="fw-bold text-primary mb-1">Edit Scholarship</h2>
                    <p class="text-muted mb-0">Update scholarship information</p>
                </div>
                <a href="admin_scholarships.php" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-1"></i> Back to List
                </a>
            </div>
            
            <?php if (isset($error)): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?php echo htmlspecialchars($error); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
            
            <div class="form-container">
                <form method="POST" id="editScholarshipForm">
                    <div class="form-header">
                        <h4 class="mb-0"><i class="fas fa-edit me-2"></i>Edit Scholarship Details</h4>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="school_id" class="form-label required">School</label>
                                <select class="form-select" id="school_id" name="school_id" required>
                                    <option value="">Select School</option>
                                    <?php foreach ($schools as $school): ?>
                                        <option value="<?php echo $school['id']; ?>"
                                            <?php echo $school['id'] == $scholarship['school_id'] ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($school['name']); ?>
                                            <?php echo !$school['is_active'] ? ' (Inactive)' : ''; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="title" class="form-label required">Scholarship Title</label>
                                <input type="text" class="form-control" id="title" name="title" 
                                       value="<?php echo htmlspecialchars($scholarship['title']); ?>" required
                                       placeholder="e.g., Academic Excellence Scholarship">
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="short_description" class="form-label required">Short Description</label>
                        <textarea class="form-control" id="short_description" name="short_description" 
                                  rows="2" maxlength="500" required
                                  placeholder="Brief description (1-2 lines)"><?php echo htmlspecialchars($scholarship['short_description']); ?></textarea>
                        <div class="textarea-counter">
                            <span id="short_desc_counter"><?php echo strlen($scholarship['short_description']); ?></span>/500 characters
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="full_description" class="form-label required">Full Description</label>
                        <textarea class="form-control" id="full_description" name="full_description" 
                                  rows="4" required><?php echo htmlspecialchars($scholarship['full_description']); ?></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label for="eligibility_criteria" class="form-label required">Eligibility Criteria</label>
                        <textarea class="form-control" id="eligibility_criteria" name="eligibility_criteria" 
                                  rows="3" required><?php echo htmlspecialchars($scholarship['eligibility_criteria']); ?></textarea>
                        <small class="text-muted">List each criterion on a new line or separate with bullet points</small>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="location" class="form-label">Location</label>
                                <input type="text" class="form-control" id="location" name="location" 
                                       value="<?php echo htmlspecialchars($scholarship['location']); ?>"
                                       placeholder="e.g., Nairobi Campus, Main Campus">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="application_deadline" class="form-label required">Application Deadline</label>
                                <input type="date" class="form-control" id="application_deadline" name="application_deadline" 
                                       value="<?php echo htmlspecialchars($scholarship['application_deadline']); ?>" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="scholarship_amount" class="form-label">Scholarship Amount/Type</label>
                                <input type="text" class="form-control" id="scholarship_amount" name="scholarship_amount" 
                                       value="<?php echo htmlspecialchars($scholarship['scholarship_amount']); ?>"
                                       placeholder="e.g., Full Scholarship, 50% Tuition, KES 100,000">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="application_method" class="form-label required">Application Method</label>
                                <select class="form-select" id="application_method" name="application_method" required>
                                    <option value="external_link" <?php echo $scholarship['application_method'] === 'external_link' ? 'selected' : ''; ?>>
                                        External Link (Google Form/Meet)
                                    </option>
                                    <option value="internal" <?php echo $scholarship['application_method'] === 'internal' ? 'selected' : ''; ?>>
                                        Internal Application
                                    </option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3" id="url_field" style="<?php echo $scholarship['application_method'] === 'internal' ? 'display: none;' : ''; ?>">
                        <label for="application_url" class="form-label <?php echo $scholarship['application_method'] === 'external_link' ? 'required' : ''; ?>" 
                               id="url_label">
                            Application URL
                        </label>
                        <input type="url" class="form-control" id="application_url" name="application_url" 
                               value="<?php echo htmlspecialchars($scholarship['application_url']); ?>"
                               placeholder="https://forms.google.com/your-form-link"
                               <?php echo $scholarship['application_method'] === 'external_link' ? 'required' : ''; ?>>
                        <small class="text-muted">Enter the full URL for the external application form</small>
                    </div>
                    
                    <div class="mb-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="is_active" name="is_active" 
                                   value="1" <?php echo $scholarship['is_active'] ? 'checked' : ''; ?>>
                            <label class="form-check-label" for="is_active">
                                <strong>Active Scholarship</strong> (Visible to users)
                            </label>
                        </div>
                        <small class="text-muted">Uncheck to temporarily hide this scholarship from users</small>
                    </div>
                    
                    <div class="d-flex justify-content-end gap-3 mt-4 pt-4 border-top">
                        <a href="admin_scholarships.php" class="btn btn-outline-secondary btn-custom">
                            <i class="fas fa-times me-1"></i> Cancel
                        </a>
                        <button type="submit" name="update_scholarship" class="btn btn-custom-primary btn-custom">
                            <i class="fas fa-save me-1"></i> Update Scholarship
                        </button>
                    </div>
                </form>
            </div>
            
            <!-- Scholarship Preview Card -->
            <div class="card mt-4">
                <div class="card-header bg-light">
                    <h5 class="mb-0"><i class="fas fa-eye me-2"></i>Preview</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="card">
                                <div class="card-body">
                                    <h6 class="text-primary">How it will appear to users:</h6>
                                    <div class="preview-content">
                                        <div class="d-flex align-items-center mb-3">
                                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" 
                                                 style="width: 40px; height: 40px;">
                                                <i class="fas fa-school"></i>
                                            </div>
                                            <div class="ms-3">
                                                <strong id="preview_school"><?php echo htmlspecialchars($scholarship['school_name'] ?? 'School Name'); ?></strong>
                                                <div class="text-muted small" id="preview_location"><?php echo htmlspecialchars($scholarship['location']); ?></div>
                                            </div>
                                        </div>
                                        <h6 id="preview_title" class="mb-2"><?php echo htmlspecialchars($scholarship['title']); ?></h6>
                                        <p class="small text-muted mb-2" id="preview_short_desc"><?php echo htmlspecialchars($scholarship['short_description']); ?></p>
                                        <div class="d-flex justify-content-between small text-muted">
                                            <span id="preview_amount"><?php echo htmlspecialchars($scholarship['scholarship_amount']); ?></span>
                                            <span id="preview_deadline"><?php echo date('M d, Y', strtotime($scholarship['application_deadline'])); ?></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-8">
                            <div class="row">
                                <div class="col-6">
                                    <div class="mb-3">
                                        <small class="text-muted">Status:</small>
                                        <div>
                                            <span class="badge bg-<?php echo $scholarship['is_active'] ? 'success' : 'danger'; ?>" id="preview_status">
                                                <?php echo $scholarship['is_active'] ? 'Active' : 'Inactive'; ?>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="mb-3">
                                        <small class="text-muted">Application Method:</small>
                                        <div>
                                            <span class="badge bg-<?php echo $scholarship['application_method'] === 'external_link' ? 'info' : 'warning'; ?>" id="preview_method">
                                                <?php echo $scholarship['application_method'] === 'external_link' ? 'External Link' : 'Internal'; ?>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="mb-3">
                                        <small class="text-muted">Full Description Preview:</small>
                                        <div class="border rounded p-3 bg-light" style="max-height: 200px; overflow-y: auto;">
                                            <?php echo nl2br(htmlspecialchars(substr($scholarship['full_description'], 0, 300) . (strlen($scholarship['full_description']) > 300 ? '...' : ''))); ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Character counter for short description
        const shortDescInput = document.getElementById('short_description');
        const shortDescCounter = document.getElementById('short_desc_counter');
        
        shortDescInput.addEventListener('input', function() {
            shortDescCounter.textContent = this.value.length;
        });
        
        // Toggle URL field based on application method
        const applicationMethod = document.getElementById('application_method');
        const urlField = document.getElementById('url_field');
        const urlInput = document.getElementById('application_url');
        const urlLabel = document.getElementById('url_label');
        
        applicationMethod.addEventListener('change', function() {
            if (this.value === 'external_link') {
                urlField.style.display = 'block';
                urlInput.required = true;
                urlLabel.classList.add('required');
            } else {
                urlField.style.display = 'none';
                urlInput.required = false;
                urlLabel.classList.remove('required');
            }
        });
        
        // Live preview updates
        const formInputs = document.querySelectorAll('#editScholarshipForm input, #editScholarshipForm select, #editScholarshipForm textarea');
        
        formInputs.forEach(input => {
            input.addEventListener('input', updatePreview);
            input.addEventListener('change', updatePreview);
        });
        
        function updatePreview() {
            // Update title preview
            const titleInput = document.getElementById('title');
            if (titleInput) {
                document.getElementById('preview_title').textContent = titleInput.value || 'Scholarship Title';
            }
            
            // Update short description preview
            const shortDescInput = document.getElementById('short_description');
            if (shortDescInput) {
                document.getElementById('preview_short_desc').textContent = shortDescInput.value || 'Short description will appear here';
            }
            
            // Update location preview
            const locationInput = document.getElementById('location');
            if (locationInput) {
                document.getElementById('preview_location').textContent = locationInput.value || 'Location not specified';
            }
            
            // Update amount preview
            const amountInput = document.getElementById('scholarship_amount');
            if (amountInput) {
                document.getElementById('preview_amount').textContent = amountInput.value || 'Amount not specified';
            }
            
            // Update deadline preview
            const deadlineInput = document.getElementById('application_deadline');
            if (deadlineInput && deadlineInput.value) {
                const date = new Date(deadlineInput.value);
                document.getElementById('preview_deadline').textContent = date.toLocaleDateString('en-US', { 
                    month: 'short', 
                    day: 'numeric', 
                    year: 'numeric' 
                });
            }
            
            // Update school preview (would need to fetch school name from selected option)
            const schoolSelect = document.getElementById('school_id');
            if (schoolSelect) {
                const selectedOption = schoolSelect.options[schoolSelect.selectedIndex];
                if (selectedOption) {
                    document.getElementById('preview_school').textContent = selectedOption.text.replace(/ \(Inactive\)$/, '');
                }
            }
            
            // Update status preview
            const statusCheckbox = document.getElementById('is_active');
            const statusBadge = document.getElementById('preview_status');
            if (statusCheckbox && statusBadge) {
                if (statusCheckbox.checked) {
                    statusBadge.textContent = 'Active';
                    statusBadge.className = 'badge bg-success';
                } else {
                    statusBadge.textContent = 'Inactive';
                    statusBadge.className = 'badge bg-danger';
                }
            }
            
            // Update method preview
            const methodSelect = document.getElementById('application_method');
            const methodBadge = document.getElementById('preview_method');
            if (methodSelect && methodBadge) {
                if (methodSelect.value === 'external_link') {
                    methodBadge.textContent = 'External Link';
                    methodBadge.className = 'badge bg-info';
                } else {
                    methodBadge.textContent = 'Internal';
                    methodBadge.className = 'badge bg-warning';
                }
            }
        }
        
        // Form validation
        document.getElementById('editScholarshipForm').addEventListener('submit', function(e) {
            const title = document.getElementById('title').value.trim();
            const shortDesc = document.getElementById('short_description').value.trim();
            const fullDesc = document.getElementById('full_description').value.trim();
            const eligibility = document.getElementById('eligibility_criteria').value.trim();
            const deadline = document.getElementById('application_deadline').value;
            const method = document.getElementById('application_method').value;
            const url = document.getElementById('application_url').value.trim();
            
            // Check required fields
            if (!title || !shortDesc || !fullDesc || !eligibility || !deadline) {
                e.preventDefault();
                Swal.fire('Error', 'Please fill in all required fields.', 'error');
                return;
            }
            
            // Validate URL if external link is selected
            if (method === 'external_link' && url) {
                try {
                    new URL(url);
                } catch (_) {
                    e.preventDefault();
                    Swal.fire('Error', 'Please enter a valid URL for the application form.', 'error');
                    return;
                }
            }
            
            // Validate deadline is not in the past
            const today = new Date();
            today.setHours(0, 0, 0, 0);
            const deadlineDate = new Date(deadline);
            
            if (deadlineDate < today) {
                e.preventDefault();
                Swal.fire({
                    title: 'Warning',
                    text: 'The application deadline is in the past. Do you want to continue?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Yes, save anyway',
                    cancelButtonText: 'Fix date'
                }).then((result) => {
                    if (!result.isConfirmed) {
                        e.preventDefault();
                    }
                });
            }
        });
        
        // Initialize preview on page load
        document.addEventListener('DOMContentLoaded', updatePreview);
    </script>
    
    <?php require 'footer.php'; ?>
</body>
</html>
<?php ob_end_flush(); ?>