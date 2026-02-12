<?php
require '../config/database.php';

// Start session if not already started (redundant if header.php does it, but safe to include)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Redirect if user is not logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
}

$db = (new Database())->getConnection();

// Initialize success and error messages for SweetAlert2 redirection
$status_message = '';
$status_type = '';

// Handle POST update from modal form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Check which form was submitted
    if (isset($_POST['update_profile'])) {
        // Handle profile update logic
        $fields = [
            'first_name', 'last_name', 'email', 'phone', 'national_id',
            'date_of_birth', 'gender', 'address', 'city', 'country'
        ];
    
        $data = [];
        foreach ($fields as $field) {
            $data[$field] = trim($_POST[$field] ?? '');
        }
    
        // Handle profile image upload
        $uploadDir = '../uploads/';
        $profileImageName = null;
    
        // Fetch current profile image to handle deletion if a new one is uploaded
        $current_user_stmt = $db->prepare("SELECT profile_image FROM users WHERE id = ?");
        $current_user_stmt->execute([$_SESSION['user_id']]);
        $current_profile_image = $current_user_stmt->fetchColumn();
    
        if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] === UPLOAD_ERR_OK) {
            $fileTmpPath = $_FILES['profile_image']['tmp_name'];
            $fileName = $_FILES['profile_image']['name'];
            $fileSize = $_FILES['profile_image']['size'];
            $fileType = $_FILES['profile_image']['type'];
            $fileNameCmps = explode(".", $fileName);
            $fileExtension = strtolower(end($fileNameCmps));
    
            $allowedfileExtensions = ['jpg', 'jpeg', 'png', 'gif'];
            if (in_array($fileExtension, $allowedfileExtensions)) {
                // Generate new unique file name
                $newFileName = 'profile_' . $_SESSION['user_id'] . '_' . time() . '.' . $fileExtension;
                $destPath = $uploadDir . $newFileName;
    
                if (move_uploaded_file($fileTmpPath, $destPath)) {
                    $profileImageName = $newFileName;
                    // Delete old image if it exists and is different from the new one
                    if ($current_profile_image && $current_profile_image !== 'default-avatar.png' && file_exists($uploadDir . $current_profile_image)) {
                        unlink($uploadDir . $current_profile_image);
                    }
                } else {
                    $status_type = "error";
                    $status_message = "Error moving uploaded file.";
                }
            } else {
                $status_type = "error";
                $status_message = "Upload failed. Allowed file types: " . implode(", ", $allowedfileExtensions);
            }
        } else if (isset($_POST['remove_profile_image']) && $_POST['remove_profile_image'] === '1') {
            // User explicitly chose to remove the image
            if ($current_profile_image && $current_profile_image !== 'default-avatar.png' && file_exists($uploadDir . $current_profile_image)) {
                unlink($uploadDir . $current_profile_image);
            }
            $profileImageName = 'default-avatar.png'; // Set to default
        } else {
            // No new image uploaded, and not explicitly removed, keep current one
            $profileImageName = $current_profile_image;
        }
    
    
        if (empty($status_type)) { // Only proceed if no file upload error occurred
            try {
                if ($profileImageName !== null) { // Check if profileImageName was set/updated
                    // Update including profile_image
                    $stmt = $db->prepare("UPDATE users SET 
                        first_name = ?, last_name = ?, email = ?, phone = ?, national_id = ?, 
                        date_of_birth = ?, gender = ?, address = ?, city = ?, country = ?, profile_image = ?
                        WHERE id = ?");
                    $stmt->execute([
                        $data['first_name'], $data['last_name'], $data['email'], $data['phone'], $data['national_id'],
                        $data['date_of_birth'], $data['gender'], $data['address'], $data['city'], $data['country'],
                        $profileImageName,
                        $_SESSION['user_id']
                    ]);
                } else {
                    // Update without profile_image (should not happen if $profileImageName is always set)
                    $stmt = $db->prepare("UPDATE users SET 
                        first_name = ?, last_name = ?, email = ?, phone = ?, national_id = ?, 
                        date_of_birth = ?, gender = ?, address = ?, city = ?, country = ?
                        WHERE id = ?");
                    $stmt->execute([
                        $data['first_name'], $data['last_name'], $data['email'], $data['phone'], $data['national_id'],
                        $data['date_of_birth'], $data['gender'], $data['address'], $data['city'], $data['country'],
                        $_SESSION['user_id']
                    ]);
                }
    
                $status_type = "success";
                $status_message = "Profile updated successfully!";
            } catch (PDOException $e) {
                $status_type = "error";
                $status_message = "Update failed: " . $e->getMessage();
            }
        }
    } elseif (isset($_POST['change_password'])) {
        // Handle password change logic
        $currentPassword = trim($_POST['current_password'] ?? '');
        $newPassword = trim($_POST['new_password'] ?? '');
        $confirmNewPassword = trim($_POST['confirm_new_password'] ?? '');

        // Fetch current password hash from the database
        // CORRECTED: Use `password_hash` column
        $stmt = $db->prepare("SELECT password_hash FROM users WHERE id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        $userPasswordHash = $stmt->fetchColumn();

        if (password_verify($currentPassword, $userPasswordHash)) {
            if ($newPassword === $confirmNewPassword) {
                // Check password strength (e.g., minimum length)
                if (strlen($newPassword) >= 8) {
                    $newPasswordHash = password_hash($newPassword, PASSWORD_DEFAULT);
                    // CORRECTED: Update `password_hash` column
                    $updateStmt = $db->prepare("UPDATE users SET password_hash = ? WHERE id = ?");
                    $updateStmt->execute([$newPasswordHash, $_SESSION['user_id']]);

                    $status_type = "success";
                    $status_message = "Password changed successfully!";
                } else {
                    $status_type = "error";
                    $status_message = "New password must be at least 8 characters long.";
                }
            } else {
                $status_type = "error";
                $status_message = "New passwords do not match.";
            }
        } else {
            $status_type = "error";
            $status_message = "Incorrect current password.";
        }
    }
    // Redirect with status message
    header("Location: profile.php?status=" . $status_type . "&message=" . urlencode($status_message));
    exit;
}

// Fetch current user data (after potential update or on initial page load)
$stmt = $db->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

// Set the active page for sidebar highlighting (if applicable)
$activePage = 'profile'; // Assuming you have a sidebar and want to highlight 'profile'
require 'header.php'; // This outputs your page header, CSS, JS, etc.

?>

<style>
    /* Custom styles for the profile page */
    .profile-card {
        border-radius: 1rem;
        box-shadow: 0 0.5rem 1.5rem rgba(0, 0, 0, 0.1);
        background: linear-gradient(145deg, #ffffff, #f0f0f0);
    }

    .profile-image-display {
        width: 150px;
        height: 150px;
        object-fit: cover;
        border: 4px solid var(--bs-primary);
        box-shadow: 0 0 0 5px rgba(13, 110, 253, 0.2); /* Outer glow */
    }

    .info-item {
        margin-bottom: 1rem;
    }

    .info-item strong {
        color: #343a40;
        font-weight: 600;
        display: block; /* Ensures label is on its own line for better readability */
        margin-bottom: 0.25rem;
    }

    .info-item span {
        color: #6c757d;
        font-size: 0.95rem;
    }

    /* Modal specific styling */
    .modal-content {
        border-radius: 1rem;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
    }

    .modal-header {
        background-color: var(--bs-primary);
        color: white;
        border-top-left-radius: 1rem;
        border-top-right-radius: 1rem;
        border-bottom: none;
        padding: 1.5rem;
    }

    .modal-header .btn-close {
        filter: invert(1) grayscale(100%) brightness(200%); /* White close button */
    }

    /* Make modal body scrollable */
    .modal-body {
        padding: 2rem;
        max-height: calc(100vh - 250px); /* Adjust based on header/footer height and desired spacing */
        overflow-y: auto; /* Enable vertical scrolling */
    }

    .modal-footer {
        border-top: none;
        padding: 1.5rem;
    }

    .form-control, .form-select {
        border-radius: 0.5rem;
        padding: 0.75rem 1rem;
    }

    .form-label {
        font-weight: 600;
        color: #343a40;
        margin-bottom: 0.5rem;
    }

    #previewImage {
        width: 120px;
        height: 120px;
        object-fit: cover;
        border: 3px solid #ddd;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }

    .btn-primary, .btn-secondary {
        border-radius: 0.5rem;
        padding: 0.75rem 1.5rem;
        font-weight: 600;
    }
</style>

<div class="dashboard-wrapper">
    <div class="container-fluid dashboard-content py-4">
        <h2 class="mb-4 text-primary fw-bold" style="font-family: 'Nunito', sans-serif;"><i class="fas fa-user-circle me-2"></i>My Profile</h2>

        <div class="card profile-card mx-auto" style="max-width: 800px;">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center border-bottom">
                <h5 class="mb-0 text-dark">Personal Information</h5>
                
                <div class="btn-group" role="group" aria-label="Profile actions">
                    <button class="btn btn-primary rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#editProfileModal">
                        <i class="fas fa-edit me-2"></i> Edit Profile
                    </button>
                    <button class="btn btn-warning rounded-pill px-4 ms-2" data-bs-toggle="modal" data-bs-target="#changePasswordModal">
                        <i class="fas fa-lock me-2"></i> Change Password
                    </button>
                </div>
            </div>
            <div class="card-body p-4">
                <div class="text-center mb-5">
                    <img src="../uploads/<?= htmlspecialchars($user['profile_image'] ?: 'default-avatar.png') ?>" 
                        alt="Profile Image" class="rounded-circle profile-image-display">
                    <h3 class="mt-3 mb-1 text-dark fw-bold"><?= htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) ?></h3>
                    <p class="text-muted small mb-0"><?= htmlspecialchars(ucfirst($user['user_type'])) ?></p>
                    <?php if ($user['is_verified']): ?>
                        <span class="badge bg-success mt-2"><i class="fas fa-check-circle me-1"></i> Verified</span>
                    <?php else: ?>
                        <span class="badge bg-warning text-dark mt-2"><i class="fas fa-exclamation-triangle me-1"></i> Not Verified</span>
                    <?php endif; ?>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <div class="info-item">
                            <strong><i class="fas fa-envelope me-2 text-primary"></i>Email:</strong>
                            <span><?= htmlspecialchars($user['email']) ?></span>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="info-item">
                            <strong><i class="fas fa-phone-alt me-2 text-primary"></i>Phone:</strong>
                            <span><?= htmlspecialchars($user['phone'] ?: 'N/A') ?></span>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="info-item">
                            <strong><i class="fas fa-id-card me-2 text-primary"></i>National ID:</strong>
                            <span><?= htmlspecialchars($user['national_id'] ?: 'N/A') ?></span>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="info-item">
                            <strong><i class="fas fa-calendar-alt me-2 text-primary"></i>Date of Birth:</strong>
                            <span><?= $user['date_of_birth'] ? date('M d, Y', strtotime($user['date_of_birth'])) : 'N/A' ?></span>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="info-item">
                            <strong><i class="fas fa-venus-mars me-2 text-primary"></i>Gender:</strong>
                            <span><?= htmlspecialchars($user['gender'] ?: 'N/A') ?></span>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="info-item">
                            <strong><i class="fas fa-map-marker-alt me-2 text-primary"></i>Address:</strong>
                            <span><?= htmlspecialchars($user['address'] ?: 'N/A') ?></span>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="info-item">
                            <strong><i class="fas fa-city me-2 text-primary"></i>City:</strong>
                            <span><?= htmlspecialchars($user['city'] ?: 'N/A') ?></span>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="info-item">
                            <strong><i class="fas fa-globe-americas me-2 text-primary"></i>Country:</strong>
                            <span><?= htmlspecialchars($user['country'] ?: 'N/A') ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <!-- </div>
</div> -->

<div class="modal fade" id="editProfileModal" tabindex="-1" aria-labelledby="editProfileLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <form method="POST" action="profile.php" enctype="multipart/form-data">
                <input type="hidden" name="update_profile" value="1">
                <div class="modal-header">
                    <h5 class="modal-title" id="editProfileLabel">Edit Profile Information</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body row g-3">
                    <div class="col-md-6">
                        <label for="profile_image" class="form-label">Profile Image</label>
                        <input id="profile_image" name="profile_image" type="file" accept="image/*" class="form-control">
                        <small class="text-muted">Upload a new image to replace the current one.</small>
                    </div>

                    <div class="col-md-6 d-flex align-items-center justify-content-center">
                        <img id="previewImage" src="../uploads/<?= htmlspecialchars($user['profile_image'] ?: 'default-avatar.png') ?>" 
                            alt="Current Profile Image" class="rounded-circle" style="width: 100px; height: 100px; object-fit: cover; border: 2px solid #eee;">
                    </div>
                    
                    <div class="col-12 text-center">
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" id="remove_profile_image" name="remove_profile_image" value="1">
                            <label class="form-check-label" for="remove_profile_image">Remove Current Image</label>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label for="first_name" class="form-label">First Name</label>
                        <input id="first_name" name="first_name" type="text" class="form-control" value="<?= htmlspecialchars($user['first_name']) ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label for="last_name" class="form-label">Last Name</label>
                        <input id="last_name" name="last_name" type="text" class="form-control" value="<?= htmlspecialchars($user['last_name']) ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label for="email" class="form-label">Email</label>
                        <input id="email" name="email" type="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label for="phone" class="form-label">Phone</label>
                        <input id="phone" name="phone" type="text" class="form-control" value="<?= htmlspecialchars($user['phone']) ?>">
                    </div>
                    <div class="col-md-6">
                        <label for="national_id" class="form-label">National ID</label>
                        <input id="national_id" name="national_id" type="text" class="form-control" value="<?= htmlspecialchars($user['national_id']) ?>">
                    </div>
                    <div class="col-md-6">
                        <label for="date_of_birth" class="form-label">Date of Birth</label>
                        <input id="date_of_birth" name="date_of_birth" type="date" class="form-control" value="<?= htmlspecialchars($user['date_of_birth']) ?>">
                    </div>
                    <div class="col-md-6">
                        <label for="gender" class="form-label">Gender</label>
                        <select id="gender" name="gender" class="form-select">
                            <option value="">Select Gender</option>
                            <option value="Male" <?= $user['gender'] === 'Male' ? 'selected' : '' ?>>Male</option>
                            <option value="Female" <?= $user['gender'] === 'Female' ? 'selected' : '' ?>>Female</option>
                            <option value="Other" <?= $user['gender'] === 'Other' ? 'selected' : '' ?>>Other</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="address" class="form-label">Address</label>
                        <input id="address" name="address" type="text" class="form-control" value="<?= htmlspecialchars($user['address']) ?>">
                    </div>
                    <div class="col-md-6">
                        <label for="city" class="form-label">City</label>
                        <input id="city" name="city" type="text" class="form-control" value="<?= htmlspecialchars($user['city']) ?>">
                    </div>
                    <div class="col-md-6">
                        <label for="country" class="form-label">Country</label>
                        <input id="country" name="country" type="text" class="form-control" value="<?= htmlspecialchars($user['country']) ?>">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4">Save changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="changePasswordModal" tabindex="-1" aria-labelledby="changePasswordLabel" aria-hidden="true">
    <div class="modal-dialog modal-md modal-dialog-centered">
        <div class="modal-content">
            <form method="POST" action="profile.php" onsubmit="return validatePasswordForm(event);">
                <input type="hidden" name="change_password" value="1">
                <div class="modal-header">
                    <h5 class="modal-title" id="changePasswordLabel">Change Password</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body row g-3">
                    <div class="col-12">
                        <label for="current_password" class="form-label">Current Password</label>
                        <input id="current_password" name="current_password" type="password" class="form-control" required>
                    </div>
                    <div class="col-12">
                        <label for="new_password" class="form-label">New Password</label>
                        <input id="new_password" name="new_password" type="password" class="form-control" required>
                    </div>
                    <div class="col-12">
                        <label for="confirm_new_password" class="form-label">Confirm New Password</label>
                        <input id="confirm_new_password" name="confirm_new_password" type="password" class="form-control" required>
                        <div id="passwordMismatchFeedback" class="invalid-feedback d-none">
                            New passwords do not match.
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4">Change Password</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    // Preview uploaded image in modal before submitting
    document.getElementById('profile_image').addEventListener('change', function(event) {
        const [file] = event.target.files;
        if (file) {
            const preview = document.getElementById('previewImage');
            preview.src = URL.createObjectURL(file);
            document.getElementById('remove_profile_image').checked = false; // Uncheck remove if new image selected
        }
    });

    // Custom form validation for the password change modal
    function validatePasswordForm(event) {
        const newPassword = document.getElementById('new_password').value;
        const confirmNewPassword = document.getElementById('confirm_new_password').value;
        const feedbackElement = document.getElementById('passwordMismatchFeedback');

        if (newPassword !== confirmNewPassword) {
            feedbackElement.classList.remove('d-none');
            document.getElementById('confirm_new_password').classList.add('is-invalid');
            event.preventDefault(); // Prevent form submission
            return false;
        } else {
            feedbackElement.classList.add('d-none');
            document.getElementById('confirm_new_password').classList.remove('is-invalid');
        }
        return true;
    }

    // Handle SweetAlert2 messages from URL parameters
    document.addEventListener('DOMContentLoaded', function() {
        const urlParams = new URLSearchParams(window.location.search);
        const status = urlParams.get('status');
        const message = urlParams.get('message');

        if (status && message) {
            Swal.fire({
                icon: status, // 'success' or 'error'
                title: status === 'success' ? 'Success!' : 'Error!',
                text: decodeURIComponent(message),
                showConfirmButton: false,
                timer: 3000
            }).then(() => {
                // Clean the URL after displaying the message
                const newUrl = window.location.protocol + '//' + window.location.host + window.location.pathname;
                window.history.replaceState({ path: newUrl }, '', newUrl);
            });
        }
    });
</script>

<?php require 'footer.php'; ?>