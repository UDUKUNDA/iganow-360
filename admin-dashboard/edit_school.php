<?php
// NO WHITESPACE BEFORE THIS TAG
session_start();
ob_start(); // Start output buffering

require '../config/database.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$db = (new Database())->getConnection();

// Fetch school details
$query = "SELECT * FROM schools WHERE id = ?";
$stmt = $db->prepare($query);
$stmt->execute([$id]);
$school = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$school) {
    $_SESSION['message'] = "School not found!";
    $_SESSION['message_type'] = "error";
    header("Location: admin_scholarships.php");
    exit;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_school'])) {
    $name = trim($_POST['name']);
    $location = trim($_POST['location']);
    $description = trim($_POST['description'] ?? '');
    $contact_email = trim($_POST['contact_email'] ?? '');
    $contact_phone = trim($_POST['contact_phone'] ?? '');
    $website = trim($_POST['website'] ?? '');
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    
    // Handle file upload if new file is provided
    $logo = $school['logo']; // Keep existing logo by default
    
    if (isset($_FILES['logo']) && $_FILES['logo']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = '../uploads/schools/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }
        
        // Delete old logo if exists and not default
        if ($logo && file_exists($upload_dir . $logo)) {
            unlink($upload_dir . $logo);
        }
        
        $file_extension = pathinfo($_FILES['logo']['name'], PATHINFO_EXTENSION);
        $file_name = 'school_' . time() . '_' . uniqid() . '.' . $file_extension;
        $target_file = $upload_dir . $file_name;
        
        $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];
        if (in_array(strtolower($file_extension), $allowed_types)) {
            if (move_uploaded_file($_FILES['logo']['tmp_name'], $target_file)) {
                $logo = $file_name;
            }
        }
    }
    
    // Handle logo removal if requested
    if (isset($_POST['remove_logo']) && $_POST['remove_logo'] == '1') {
        if ($logo && file_exists('../uploads/schools/' . $logo)) {
            unlink('../uploads/schools/' . $logo);
        }
        $logo = '';
    }
    
    try {
        $stmt = $db->prepare("UPDATE schools SET 
            name = ?, logo = ?, location = ?, description = ?, 
            contact_email = ?, contact_phone = ?, website = ?, is_active = ?
            WHERE id = ?");
        
        $stmt->execute([
            $name, $logo, $location, $description, 
            $contact_email, $contact_phone, $website, $is_active, $id
        ]);
        
        $_SESSION['message'] = "School updated successfully!";
        $_SESSION['message_type'] = "success";
        header("Location: admin_scholarships.php");
        exit;
    } catch (PDOException $e) {
        $error = "Error updating school: " . $e->getMessage();
    }
}

require 'header.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit School - Admin Panel</title>
    <style>
        .logo-preview {
            width: 150px;
            height: 150px;
            border-radius: 10px;
            object-fit: cover;
            border: 2px dashed #dee2e6;
            padding: 5px;
            background: #f8f9fa;
        }
        
        .logo-upload-area {
            border: 2px dashed #0d6efd;
            border-radius: 10px;
            padding: 30px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            background: #f8f9fa;
        }
        
        .logo-upload-area:hover {
            background: #e7f1ff;
            border-color: #0a58ca;
        }
        
        .logo-upload-area i {
            font-size: 3rem;
            color: #0d6efd;
            margin-bottom: 15px;
        }
        
        .current-logo {
            position: relative;
            display: inline-block;
        }
        
        .remove-logo-btn {
            position: absolute;
            top: -10px;
            right: -10px;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: #dc3545;
            color: white;
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.8rem;
        }
    </style>
</head>
<body>
    <div class="dashboard-wrapper">
        <div class="container-fluid dashboard-content py-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="fw-bold text-primary mb-1">Edit School</h2>
                    <p class="text-muted mb-0">Update school information</p>
                </div>
                <a href="admin_scholarships.php" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-1"></i> Back to List
                </a>
            </div>
            
            <?php if (isset($error)): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <div class="card">
                <div class="card-body">
                    <form method="POST" enctype="multipart/form-data">
                        <div class="row">
                            <div class="col-md-8">
                                <div class="mb-3">
                                    <label class="form-label">School Name *</label>
                                    <input type="text" class="form-control" name="name" 
                                           value="<?php echo htmlspecialchars($school['name']); ?>" required>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Location *</label>
                                            <input type="text" class="form-control" name="location" 
                                                   value="<?php echo htmlspecialchars($school['location']); ?>" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Contact Email</label>
                                            <input type="email" class="form-control" name="contact_email" 
                                                   value="<?php echo htmlspecialchars($school['contact_email']); ?>">
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Contact Phone</label>
                                            <input type="text" class="form-control" name="contact_phone" 
                                                   value="<?php echo htmlspecialchars($school['contact_phone']); ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Website</label>
                                            <input type="url" class="form-control" name="website" 
                                                   value="<?php echo htmlspecialchars($school['website']); ?>">
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Description</label>
                                    <textarea class="form-control" name="description" rows="4"><?php echo htmlspecialchars($school['description']); ?></textarea>
                                </div>
                                
                                <div class="mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="is_active" name="is_active" 
                                               value="1" <?php echo $school['is_active'] ? 'checked' : ''; ?>>
                                        <label class="form-check-label" for="is_active">
                                            Active (School will be visible to users)
                                        </label>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">School Logo</label>
                                    
                                    <?php if ($school['logo'] && file_exists('../uploads/schools/' . $school['logo'])): ?>
                                        <div class="current-logo mb-3">
                                            <img src="../uploads/schools/<?php echo $school['logo']; ?>" 
                                                 alt="Current Logo" class="logo-preview">
                                            <button type="button" class="remove-logo-btn" onclick="removeLogo()">
                                                <i class="fas fa-times"></i>
                                            </button>
                                            <input type="hidden" name="remove_logo" id="remove_logo" value="0">
                                        </div>
                                        <p class="text-muted small">Current logo. Click "Choose New Logo" to replace.</p>
                                    <?php endif; ?>
                                    
                                    <div class="logo-upload-area" onclick="document.getElementById('logo_input').click()">
                                        <i class="fas fa-cloud-upload-alt"></i>
                                        <p class="mb-2">Click to upload new logo</p>
                                        <p class="small text-muted mb-0">JPG, PNG, GIF (Max 2MB)</p>
                                        <input type="file" id="logo_input" name="logo" accept="image/*" 
                                               style="display: none;" onchange="previewLogo(this)">
                                    </div>
                                    
                                    <div id="new_logo_preview" class="mt-3" style="display: none;">
                                        <img id="logo_preview" src="#" alt="New Logo Preview" class="logo-preview">
                                        <button type="button" class="btn btn-sm btn-outline-danger mt-2" 
                                                onclick="cancelLogoUpload()">
                                            <i class="fas fa-times me-1"></i> Cancel
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <a href="admin_scholarships.php" class="btn btn-secondary">Cancel</a>
                            <button type="submit" name="update_school" class="btn btn-primary">
                                <i class="fas fa-save me-1"></i> Update School
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function previewLogo(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    document.getElementById('logo_preview').src = e.target.result;
                    document.getElementById('new_logo_preview').style.display = 'block';
                    
                    // Hide current logo section if exists
                    const currentLogo = document.querySelector('.current-logo');
                    if (currentLogo) {
                        currentLogo.style.display = 'none';
                    }
                    
                    // Set remove logo flag
                    document.getElementById('remove_logo').value = '0';
                }
                
                reader.readAsDataURL(input.files[0]);
            }
        }
        
        function cancelLogoUpload() {
            document.getElementById('logo_input').value = '';
            document.getElementById('new_logo_preview').style.display = 'none';
            
            // Show current logo section if exists
            const currentLogo = document.querySelector('.current-logo');
            if (currentLogo) {
                currentLogo.style.display = 'inline-block';
            }
        }
        
        function removeLogo() {
            if (confirm('Are you sure you want to remove the current logo?')) {
                document.getElementById('remove_logo').value = '1';
                document.querySelector('.current-logo').style.display = 'none';
            }
        }
    </script>
    
    <?php require 'footer.php'; ?>
</body>
</html>
<?php ob_end_flush(); ?>