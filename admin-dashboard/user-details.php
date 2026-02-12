<?php
require '../config/database.php'; // Path to your database connection file

// --- NEW: Handle POST request for testimonial and level update ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_user_info'])) {
    $userId = filter_input(INPUT_POST, 'user_id', FILTER_VALIDATE_INT);
    $testimonial = filter_input(INPUT_POST, 'testimonial', FILTER_SANITIZE_SPECIAL_CHARS);
    $level = filter_input(INPUT_POST, 'level', FILTER_VALIDATE_INT);

    $db = (new Database())->getConnection();

    if ($userId && $level) {
        try {
            $stmt = $db->prepare("UPDATE users SET testimonial = ?, level = ? WHERE id = ?");
            $success = $stmt->execute([$testimonial, $level, $userId]);
            
            // Redirect to the same page to prevent form resubmission
            if ($success) {
                header("Location: user-details.php?id=" . $userId . "&success=update_successful");
            } else {
                header("Location: user-details.php?id=" . $userId . "&error=db_error");
            }
            exit();

        } catch (PDOException $e) {
            error_log("Database update failed: " . $e->getMessage());
            header("Location: user-details.php?id=" . $userId . "&error=exception");
            exit();
        }
    }
}
// --- END NEW LOGIC ---

// Validate user ID from GET request
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: tutors.php");
    exit("Invalid user ID provided.");
}

$id = (int) $_GET['id'];
$db = (new Database())->getConnection();

// Fetch user and tutor_profile data using a LEFT JOIN
$stmt = $db->prepare("
    SELECT 
        u.id, u.first_name, u.last_name, u.email, u.phone, u.national_id, 
        u.profile_image, u.status, u.is_verified, u.email_verified_at, 
        u.last_login, u.created_at, u.date_of_birth, u.gender, u.address, u.city, u.country,
        u.testimonial, u.level,
        tp.bio, tp.hourly_rate, tp.month_rate, tp.experience_years, tp.education_level,
        tp.university, tp.degree, tp.certifications, tp.languages, tp.location,
        tp.teaching_preference, tp.availability_status, tp.verification_status,
        tp.verification_documents, tp.admin_notes, tp.average_rating,
        tp.total_sessions, tp.total_earnings, tp.response_rate, tp.completion_rate,
        tp.other_subject
    FROM users u
    LEFT JOIN tutor_profiles tp ON u.id = tp.user_id
    WHERE u.id = ?
");
$stmt->execute([$id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    header("Location: manage-users.php");
    exit("Tutor not found or invalid user type.");
}

// Fetch subjects taught by this tutor
$tutor_subjects = [];
if ($user['bio']) {
    $subjects_stmt = $db->prepare("
        SELECT s.name, s.category_id
        FROM tutor_subjects ts
        JOIN subjects s ON ts.subject_id = s.id
        WHERE ts.tutor_id = (SELECT id FROM tutor_profiles WHERE user_id = ?)
        ORDER BY s.category_id, s.name
    ");
    $subjects_stmt->execute([$id]);
    $tutor_subjects = $subjects_stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Define the path for uploaded files relative to this script
$upload_base_path = '../uploads/';
require 'header.php';
?>
<style>
     .nav-link.active_users {
        background-color: #0d6efd;
        color: #fff !important;
        font-weight: bold;
        border-radius: 0.375rem;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.15);
        transition: background-color 0.3s ease;
    }
    .nav-link.active_users i {
        color: #fff !important;
    }

</style>
<div class="dashboard-wrapper">
    <div class="container-fluid dashboard-content py-4">
        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <strong>Success!</strong> Tutor information updated successfully.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php elseif (isset($_GET['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Error!</strong> Something went wrong. Please try again.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
        
        <div class="card shadow-lg border-0 rounded-4">
            <div class="row g-0">
                <div class="col-md-4 bg-light text-center p-4 rounded-start-4 d-flex flex-column align-items-center justify-content-center">
                    <img src="<?= htmlspecialchars($upload_base_path . ($user['profile_image'] ?: 'default-avatar.png')) ?>"
                        class="rounded-circle mb-3 shadow-sm border border-2 border-primary" width="160" height="160" alt="Profile Image"
                        style="object-fit: cover; cursor: pointer;" data-bs-toggle="modal" data-bs-target="#profileImageModal"
                        onerror="this.onerror=null;this.src='<?= htmlspecialchars($upload_base_path . 'default-avatar.png') ?>';">
                    
                    <h4 class="mt-2 mb-1 fw-bold"><?= htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) ?></h4>
                    
                    <span class="badge rounded-pill bg-<?= $user['status'] === 'active' ? 'success' : 'secondary' ?> px-3 py-2 fs-6">
                        <i class="fas fa-circle me-1" style="font-size: 0.7em;"></i> <?= ucfirst($user['status']) ?>
                    </span>

                    <?php if ($user['bio']): ?>
                        <hr class="w-75 my-3">
                        <p class="text-muted small px-3"><?= nl2br(htmlspecialchars(substr($user['bio'], 0, 150))) ?><?= strlen($user['bio']) > 150 ? '...' : '' ?></p>
                    <?php endif; ?>
                </div>

                <div class="col-md-8">
                    <div class="card-body p-4">
                        <h5 class="card-title text-primary mb-3"><i class="fas fa-address-card me-2"></i>Contact Information</h5>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <p class="mb-1"><strong>Email:</strong> <?= htmlspecialchars($user['email']) ?></p>
                            </div>
                            <div class="col-md-6">
                                <p class="mb-1"><strong>Phone:</strong> <?= htmlspecialchars($user['phone'] ?: 'N/A') ?></p>
                            </div>
                            <div class="col-md-6">
                                <p class="mb-1"><strong>National ID:</strong> <?= htmlspecialchars($user['national_id'] ?: 'N/A') ?></p>
                            </div>
                            <div class="col-md-6">
                                <p class="mb-1"><strong>Location:</strong> <?= htmlspecialchars($user['location'] ?: 'N/A') ?></p>
                            </div>
                        </div>

                        <?php if ($user['certifications']): ?>
                            <h5 class="card-title text-primary mt-4 mb-3"><i class="fas fa-file-alt me-2"></i>Certifications / CV</h5>
                            <?php
                            $certPath = $upload_base_path . htmlspecialchars($user['certifications']);
                            $ext = strtolower(pathinfo($user['certifications'], PATHINFO_EXTENSION));
                            $imageTypes = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
                            $documentTypes = ['pdf', 'doc', 'docx']; // Added document types
                            ?>
                            <div class="mb-3">
                                <?php if (file_exists($certPath)): ?>
                                    <?php if (in_array($ext, $imageTypes)): ?>
                                        <p class="mb-2 text-muted">Click image to view full size:</p>
                                        <img src="<?= $certPath ?>"
                                            class="img-fluid rounded shadow-sm border border-secondary" style="max-height:200px; cursor:pointer; object-fit: contain;"
                                            data-bs-toggle="modal" data-bs-target="#certModal" alt="Certification Image"
                                            onerror="this.onerror=null;this.src='https://placehold.co/200x150/e0e0e0/333333?text=Image+Error';">
                                    <?php elseif (in_array($ext, $documentTypes)): ?>
                                        <p class="mb-2 text-muted">Click to open document in a new tab:</p>
                                        <a href="<?= $certPath ?>" target="_blank" class="btn btn-outline-primary rounded-pill px-4 py-2">
                                            <i class="fas fa-file-pdf me-2"></i> View Certification (<?= strtoupper($ext) ?>)
                                        </a>
                                    <?php else: ?>
                                        <p class="text-warning"><i class="fas fa-exclamation-circle me-2"></i>Unsupported file type for preview. <a href="<?= $certPath ?>" target="_blank">Download file</a></p>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <p class="text-danger"><i class="fas fa-times-circle me-2"></i>Certification file not found.</p>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>

                        <hr class="my-4">

                        <h5 class="card-title text-primary mb-3"><i class="fas fa-briefcase me-2"></i>Professional Information</h5>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <p class="mb-1"><strong>Bio:</strong> <?= nl2br(htmlspecialchars($user['bio'] ?: 'N/A')) ?></p>
                            </div>
                            <div class="col-md-6">
                                <p class="mb-1"><strong>Hourly Rate:</strong> <?= $user['hourly_rate'] ? htmlspecialchars($user['hourly_rate']) . ' RWF' : 'N/A' ?></p>
                            </div>
                            <div class="col-md-6">
                                <p class="mb-1"><strong>Monthly Rate:</strong> <?= $user['month_rate'] ? htmlspecialchars($user['month_rate']) . ' RWF' : 'N/A' ?></p>
                            </div>
                            <div class="col-md-6">
                                <p class="mb-1"><strong>Experience:</strong> <?= htmlspecialchars($user['experience_years'] ?: 'N/A') ?> years</p>
                            </div>
                        </div>
                        
                        <h6 class="text-secondary mb-2"><i class="fas fa-book-open me-2"></i>Subjects Taught:</h6>
                        <?php if (!empty($tutor_subjects)): ?>
                            <ul class="list-unstyled row g-2">
                                <?php 
                                $current_category = '';
                                foreach ($tutor_subjects as $subject): 
                                    if ($current_category !== $subject['category_id']):
                                        if ($current_category !== '') echo '</div>';
                                        echo '<div class="col-12"><strong class="text-info">' . htmlspecialchars(ucfirst(str_replace('_', ' ', $subject['category_id']))) . ':</strong></div><div class="col-12 row g-2">';
                                        $current_category = $subject['category_id'];
                                    endif;
                                ?>
                                    <li class="col-md-6 col-lg-4"><span class="badge bg-light text-dark border border-secondary px-3 py-2"><i class="fas fa-check-circle me-1"></i><?= htmlspecialchars($subject['name']) ?></span></li>
                                <?php endforeach; ?>
                                <?php if ($current_category !== '') echo '</div>'; ?>
                            </ul>
                        <?php else: ?>
                            <p class="text-muted">No subjects listed.</p>
                        <?php endif; ?>
                        <?php if (!empty($user['other_subject'])): ?>
                            <p class="mb-1 mt-3"><strong>Other Subjects:</strong> <?= htmlspecialchars($user['other_subject']) ?></p>
                        <?php endif; ?>

                        <hr class="my-4">

                        <h5 class="card-title text-primary mb-3"><i class="fas fa-user-graduate me-2"></i>Educational Background</h5>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <p class="mb-1"><strong>Education Level:</strong> <?= htmlspecialchars($user['education_level'] ?: 'N/A') ?></p>
                            </div>
                            <div class="col-md-6">
                                <p class="mb-1"><strong>University:</strong> <?= htmlspecialchars($user['university'] ?: 'N/A') ?></p>
                            </div>
                            <div class="col-md-12">
                                <p class="mb-1"><strong>Degree/Field:</strong> <?= htmlspecialchars($user['degree'] ?: 'N/A') ?></p>
                            </div>
                        </div>

                        <hr class="my-4">

                        <h5 class="card-title text-primary mb-3"><i class="fas fa-info-circle me-2"></i>Account Information</h5>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <p class="mb-1"><strong>Verified:</strong>
                                    <?= $user['is_verified'] ? '<span class="badge bg-success">Yes</span>' : '<span class="badge bg-warning text-dark">No</span>' ?>
                                </p>
                            </div>
                            <div class="col-md-6">
                                <p class="mb-1"><strong>Email Verified At:</strong>
                                    <?= $user['email_verified_at'] ? date('M d, Y H:i', strtotime($user['email_verified_at'])) : 'Not yet' ?>
                                </p>
                            </div>
                            <div class="col-md-6">
                                <p class="mb-1"><strong>Last Login:</strong>
                                    <?= $user['last_login'] ? date('M d, Y H:i', strtotime($user['last_login'])) : 'Never' ?>
                                </p>
                            </div>
                            <div class="col-md-6">
                                <p class="mb-1"><strong>Joined:</strong> <?= date('M d, Y', strtotime($user['created_at'])) ?></p>
                            </div>
                        </div>

                        <hr class="my-4">

                        <h5 class="card-title text-primary mb-3"><i class="fas fa-chart-line me-2"></i>Performance Metrics</h5>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <p class="mb-1"><strong>Average Rating:</strong> <?= $user['average_rating'] !== null ? htmlspecialchars(number_format($user['average_rating'], 2)) . ' <i class="fas fa-star text-warning"></i>' : 'N/A' ?></p>
                            </div>
                            <div class="col-md-6">
                                <p class="mb-1"><strong>Total Sessions:</strong> <?= htmlspecialchars($user['total_sessions'] ?: 0) ?></p>
                            </div>
                            <div class="col-md-6">
                                <p class="mb-1"><strong>Total Earnings:</strong> <?= $user['total_earnings'] !== null ? htmlspecialchars(number_format($user['total_earnings'], 0)) . ' RWF' : 'N/A' ?></p>
                            </div>
                            <div class="col-md-6">
                                <p class="mb-1"><strong>Response Rate:</strong> <?= $user['response_rate'] !== null ? htmlspecialchars($user['response_rate']) . '%' : 'N/A' ?></p>
                            </div>
                            <div class="col-md-6">
                                <p class="mb-1"><strong>Completion Rate:</strong> <?= $user['completion_rate'] !== null ? htmlspecialchars($user['completion_rate']) . '%' : 'N/A' ?></p>
                            </div>
                        </div>

                        <hr class="my-4">

                        <h5 class="card-title text-primary mb-3"><i class="fas fa-clipboard-check me-2"></i>Admin & Verification</h5>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <p class="mb-1"><strong>Verification Status:</strong>
                                    <span class="badge bg-<?= $user['verification_status'] === 'verified' ? 'success' : ($user['verification_status'] === 'pending' ? 'warning text-dark' : 'danger') ?>">
                                        <?= ucfirst(htmlspecialchars($user['verification_status'] ?: 'N/A')) ?>
                                    </span>
                                </p>
                            </div>
                            <div class="col-md-6">
                                <p class="mb-1"><strong>User Level:</strong>
                                    <span class="badge bg-info text-dark">
                                        <?= htmlspecialchars($user['level'] ?: 'N/A') ?>
                                    </span>
                                </p>
                            </div>
                            <div class="col-md-12 mt-2">
                                <p class="mb-1"><strong>Testimonial:</strong> <?= nl2br(htmlspecialchars($user['testimonial'] ?: 'No testimonial added.')) ?></p>
                            </div>
                            <div class="col-md-12 mt-2">
                                <p class="mb-1"><strong>Admin Notes:</strong> <?= nl2br(htmlspecialchars($user['admin_notes'] ?: 'No notes.')) ?></p>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end mt-4">
                            <button type="button" class="btn btn-primary me-2" data-bs-toggle="modal" data-bs-target="#editModal">
                                <i class="fas fa-edit me-2"></i>Edit Testimonial & Level
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<!-- </div> -->

<div class="modal fade" id="profileImageModal" tabindex="-1" aria-labelledby="profileImageModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content bg-dark">
            <div class="modal-header border-0">
                <h5 class="modal-title text-white" id="profileImageModalLabel">Full Profile Image</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <img src="<?= htmlspecialchars($upload_base_path . ($user['profile_image'] ?: 'default-avatar.png')) ?>"
                    class="img-fluid rounded" alt="Full-size Profile Image"
                    onerror="this.onerror=null;this.src='<?= htmlspecialchars($upload_base_path . 'default-avatar.png') ?>';">
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="certModal" tabindex="-1" aria-labelledby="certModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content bg-dark">
            <div class="modal-header border-0">
                <h5 class="modal-title text-white" id="certModalLabel">Certification Preview</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <?php if ($user['certifications'] && file_exists($upload_base_path . $user['certifications'])): ?>
                    <?php if (in_array($ext, $imageTypes)): ?>
                        <img src="<?= $certPath ?>" class="img-fluid rounded" alt="Certification Image"
                            onerror="this.onerror=null;this.src='https://placehold.co/700x500/e0e0e0/333333?text=Image+Error';">
                    <?php elseif (in_array($ext, $documentTypes)): ?>
                        <p class="text-white mb-3">This is a document file. Click the button below to open it in a new tab.</p>
                        <a href="<?= $certPath ?>" target="_blank" class="btn btn-primary px-4 py-2">
                            <i class="fas fa-file-pdf me-2"></i> Open Document (<?= strtoupper($ext) ?>)
                        </a>
                    <?php else: ?>
                        <p class="text-warning"><i class="fas fa-exclamation-circle me-2"></i>Unsupported file type for preview. <a href="<?= $certPath ?>" target="_blank" class="text-white text-decoration-underline">Download file</a></p>
                    <?php endif; ?>
                <?php else: ?>
                    <p class="text-danger"><i class="fas fa-times-circle me-2"></i>Certification file not found.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editModalLabel">Edit Tutor Testimonial & Level</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="user-details.php?id=<?= htmlspecialchars($user['id']) ?>" method="POST">
                <div class="modal-body">
                    <input type="hidden" name="update_user_info" value="1">
                    <input type="hidden" name="user_id" value="<?= htmlspecialchars($user['id']) ?>">
                    <div class="mb-3">
                        <label for="testimonial" class="form-label">Testimonial</label>
                        <textarea class="form-control" id="testimonial" name="testimonial" rows="4"><?= htmlspecialchars($user['testimonial'] ?: '') ?></textarea>
                        <div class="form-text">A brief testimonial to be displayed on the website.</div>
                    </div>
                    <div class="mb-3">
                        <label for="level" class="form-label">User Level</label>
                        <select class="form-select" id="level" name="level" required>
                            <option value="">Select a level</option>
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <option value="<?= $i ?>" <?= $user['level'] == $i ? 'selected' : '' ?>>Level <?= $i ?></option>
                            <?php endfor; ?>
                        </select>
                        <div class="form-text">The tutor's level, from 1 to 5.</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save changes</button>
                </div>
            </form>
        </div>
    </div>
</div>


<?php
require 'footer.php'; // Assumed to include necessary closing HTML tags and scripts
?>