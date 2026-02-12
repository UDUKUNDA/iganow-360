<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
}
require_once '../config/database.php';
require_once '../config/config.php'; // Make sure this path is correct, potentially for functions like formatCurrency
$database = new Database();
$db = $database->getConnection();
$upload_dir = '../uploads/';
if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0777, true); // Create directory if it doesn't exist
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $message = '';
    $status = 'error';
    try {
        $current_settings_stmt = $db->query("SELECT logo, favicon, platform_video, terms_and_conditions FROM platform_settings LIMIT 1");
        $current_settings = $current_settings_stmt->fetch(PDO::FETCH_ASSOC);

        $logo_path = $current_settings['logo'];
        if (isset($_FILES['logo']) && $_FILES['logo']['error'] === UPLOAD_ERR_OK) {
            $logo_tmp_name = $_FILES['logo']['tmp_name'];
            $logo_name = basename($_FILES['logo']['name']);
            $logo_target_file = $upload_dir . $logo_name;
            if ($logo_path && file_exists($logo_path) && $logo_path !== $logo_target_file) {
                unlink($logo_path); // Delete old logo if it's different and exists
            }
            if (move_uploaded_file($logo_tmp_name, $logo_target_file)) {
                $logo_path = $logo_target_file; // Update path for database
            } else {
                throw new Exception("Failed to upload logo.");
            }
        }

        $favicon_path = $current_settings['favicon'];
        if (isset($_FILES['favicon']) && $_FILES['favicon']['error'] === UPLOAD_ERR_OK) {
            $favicon_tmp_name = $_FILES['favicon']['tmp_name'];
            $favicon_name = basename($_FILES['favicon']['name']);
            $favicon_target_file = $upload_dir . $favicon_name;
            if ($favicon_path && file_exists($favicon_path) && $favicon_path !== $favicon_target_file) {
                unlink($favicon_path); // Delete old favicon if it's different and exists
            }
            if (move_uploaded_file($favicon_tmp_name, $favicon_target_file)) {
                $favicon_path = $favicon_target_file; // Update path for database
            } else {
                throw new Exception("Failed to upload favicon.");
            }
        }

        $platform_video_path = $current_settings['platform_video'];
        if (isset($_FILES['platform_video']) && $_FILES['platform_video']['error'] === UPLOAD_ERR_OK) {
            $video_tmp_name = $_FILES['platform_video']['tmp_name'];
            $video_name = basename($_FILES['platform_video']['name']);
            $video_target_file = $upload_dir . $video_name;
            if ($platform_video_path && file_exists($platform_video_path) && $platform_video_path !== $video_target_file) {
                unlink($platform_video_path); // Delete old video if it's different and exists
            }
            if (move_uploaded_file($video_tmp_name, $video_target_file)) {
                $platform_video_path = $video_target_file; // Update path for database
            } else {
                throw new Exception("Failed to upload video.");
            }
        }

        // Handle terms_and_conditions PDF upload
        $terms_and_conditions_path = $current_settings['terms_and_conditions'];
        if (isset($_FILES['terms_and_conditions']) && $_FILES['terms_and_conditions']['error'] === UPLOAD_ERR_OK) {
            $file_tmp_name = $_FILES['terms_and_conditions']['tmp_name'];
            $file_name = basename($_FILES['terms_and_conditions']['name']);
            $file_target_file = $upload_dir . $file_name;
            $file_type = strtolower(pathinfo($file_target_file, PATHINFO_EXTENSION));

            if ($file_type != "pdf") {
                throw new Exception("Only PDF files are allowed for Terms and Conditions.");
            }

            if ($terms_and_conditions_path && file_exists($terms_and_conditions_path) && $terms_and_conditions_path !== $file_target_file) {
                unlink($terms_and_conditions_path); // Delete old PDF if it's different and exists
            }
            if (move_uploaded_file($file_tmp_name, $file_target_file)) {
                $terms_and_conditions_path = $file_target_file; // Update path for database
            } else {
                throw new Exception("Failed to upload Terms and Conditions PDF.");
            }
        } else if (isset($_POST['remove_terms_and_conditions']) && $_POST['remove_terms_and_conditions'] == '1') {
            // Option to remove the existing PDF
            if ($terms_and_conditions_path && file_exists($terms_and_conditions_path)) {
                unlink($terms_and_conditions_path);
            }
            $terms_and_conditions_path = ''; // Clear path in database
        }


        $query = "UPDATE platform_settings SET
                    platform_name = :platform_name,
                    logo = :logo,
                    favicon = :favicon,
                    platform_video = :platform_video,
                    support_email = :support_email,
                    support_phone = :support_phone,
                    contact_address = :contact_address,
                    default_language = :default_language,
                    supported_languages = :supported_languages,
                    session_commission_rate = :session_commission_rate,
                    currency = :currency,
                    payment_momo_number = :payment_momo_number,
                    payment_momo_name = :payment_momo_name,
                    payment_airtel_number = :payment_airtel_number,
                    payment_airtel_name = :payment_airtel_name,
                    bank_account_info = :bank_account_info,
                    maintenance_mode = :maintenance_mode,
                    maintenance_message = :maintenance_message,
                    facebook_link = :facebook_link,
                    twitter_link = :twitter_link,
                    instagram_link = :instagram_link,
                    linkedln_link = :linkedln_link,
                    terms_and_conditions = :terms_and_conditions,
                    updated_at = NOW()
                  LIMIT 1"; // LIMIT 1 ensures only the single settings row is updated
        $stmt = $db->prepare($query);

        // Bind parameters
        $stmt->bindParam(':platform_name', $_POST['platform_name']);
        $stmt->bindParam(':logo', $logo_path); // Bound after file upload logic
        $stmt->bindParam(':favicon', $favicon_path); // Bound after file upload logic
        $stmt->bindParam(':platform_video', $platform_video_path); // Bound after video upload logic
        $stmt->bindParam(':support_email', $_POST['support_email']);
        $stmt->bindParam(':support_phone', $_POST['support_phone']);
        $stmt->bindParam(':contact_address', $_POST['contact_address']);
        $stmt->bindParam(':default_language', $_POST['default_language']);
        $stmt->bindParam(':supported_languages', $_POST['supported_languages']);
        $stmt->bindParam(':session_commission_rate', $_POST['session_commission_rate']);
        $stmt->bindParam(':currency', $_POST['currency']);
        $stmt->bindParam(':payment_momo_number', $_POST['payment_momo_number']);
        $stmt->bindParam(':payment_momo_name', $_POST['payment_momo_name']);
        $stmt->bindParam(':payment_airtel_number', $_POST['payment_airtel_number']);
        $stmt->bindParam(':payment_airtel_name', $_POST['payment_airtel_name']);
        $stmt->bindParam(':bank_account_info', $_POST['bank_account_info']);
        $stmt->bindParam(':maintenance_mode', $_POST['maintenance_mode']);
        $stmt->bindParam(':maintenance_message', $_POST['maintenance_message']);
        $stmt->bindParam(':facebook_link', $_POST['facebook_link']);
        $stmt->bindParam(':twitter_link', $_POST['twitter_link']);
        $stmt->bindParam(':instagram_link', $_POST['instagram_link']);
        $stmt->bindParam(':linkedln_link', $_POST['linkedln_link']);
        $stmt->bindParam(':terms_and_conditions', $terms_and_conditions_path); // Bound after file upload logic

        $stmt->execute();

        $message = 'Platform settings updated successfully!';
        $status = 'success';

    } catch (Exception $e) {
        $message = 'Error: ' . $e->getMessage();
        $status = 'error';
    }
    header("Location: platform-settings.php?status=" . $status . "&message=" . urlencode($message));
    exit;
}

// Fetch current settings for display and pre-filling the form
$stmt = $db->query("SELECT * FROM platform_settings LIMIT 1");
$settings = $stmt->fetch(PDO::FETCH_ASSOC);

// Provide default values if no settings are found (e.g., first time setup)
if (!$settings) {
    $settings = [
        'platform_name' => '',
        'logo' => '',
        'favicon' => '',
        'platform_video' => '',
        'support_email' => '',
        'support_phone' => '',
        'contact_address' => '',
        'default_language' => 'English',
        'supported_languages' => 'English, Kinyarwanda',
        'session_commission_rate' => 0.00,
        'currency' => 'RWF',
        'payment_momo_number' => '',
        'payment_momo_name' => '',
        'payment_airtel_number' => '',
        'payment_airtel_name' => '',
        'bank_account_info' => '',
        'maintenance_mode' => 0,
        'maintenance_message' => 'Our platform is currently undergoing scheduled maintenance. We will be back shortly!',
        'facebook_link' => '',
        'twitter_link' => '',
        'instagram_link' => '',
        'linkedln_link' => '',
        'terms_and_conditions' => '',
        'created_at' => '',
        'updated_at' => ''
    ];
}

$activePage = 'settings';
require 'header.php';
?>

<style>
    .nav-link.active_settings {
        background-color: #0d6efd; /* Bootstrap primary color */
        color: #fff !important;
        font-weight: bold;
        border-radius: 0.375rem;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.15);
        transition: background-color 0.3s ease;
    }
    .nav-link.active_settings i {
        color: #fff !important;
    }
    .settings-card .card-header {
        background-color: #f8f9fa; /* Lighter header for display cards */
        color: #343a40;
        font-weight: bold;
        border-bottom: 1px solid #e9ecef;
    }
    .settings-item {
        padding: 0.75rem 0;
        border-bottom: 1px dashed #e9ecef; /* Dashed line for separation */
    }
    .settings-item:last-child {
        border-bottom: none;
    }
    .settings-item strong {
        color: #495057;
        display: block; /* Ensures label is on its own line */
        margin-bottom: 0.25rem;
        font-size: 0.9rem;
    }
    .settings-item span {
        color: #6c757d;
        font-size: 1rem;
    }
    .settings-item img, .settings-item video {
        max-width: 100%;
        height: auto;
        border-radius: 5px;
        border: 1px solid #dee2e6;
        padding: 5px;
        display: block; /* Ensure video takes full width */
        margin-top: 0.5rem;
    }
    .modal-content {
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
    }
    .modal-header {
        background-color: #0d6efd;
        color: white;
        border-top-left-radius: 15px;
        border-top-right-radius: 15px;
        border-bottom: none;
        padding: 1.5rem;
    }
    .modal-header .btn-close {
        filter: invert(1) grayscale(100%) brightness(200%); /* White close button */
    }
    .modal-body {
        padding: 2rem;
    }
    .modal-footer {
        border-top: none;
        padding: 1.5rem;
    }
    .form-control, .form-select, .form-check-input {
        border-radius: 0.5rem;
    }
    .form-label {
        font-weight: 600;
        color: #343a40;
    }
</style>

<div class="dashboard-wrapper">
    <div class="container-fluid dashboard-content py-4">
        <h3 class="mb-4 text-primary" style="font-family: 'Nunito', sans-serif;"><i class="fas fa-cogs me-2"></i>Platform Settings</h3>

        <?php if (isset($_GET['status']) && isset($_GET['message'])): ?>
            <div class="alert alert-<?= htmlspecialchars($_GET['status'] == 'success' ? 'success' : 'danger') ?> alert-dismissible fade show" role="alert">
                <?= htmlspecialchars(urldecode($_GET['message'])) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <div class="card shadow-sm rounded-3 mb-4 settings-card">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Current Settings Overview</h5>
                <button type="button" class="btn btn-primary rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#editSettingsModal">
                    <i class="fas fa-edit me-2"></i>Edit Settings
                </button>
            </div>
            <div class="card-body p-4">
                <div class="row">
                    <div class="col-md-6">
                        <h6 class="text-secondary mb-3">General Information</h6>
                        <div class="settings-item">
                            <strong>Platform Name:</strong> <span><?= htmlspecialchars($settings['platform_name']) ?></span>
                        </div>
                        <div class="settings-item">
                            <strong>Logo:</strong> 
                            <?php if (!empty($settings['logo'])): ?>
                                <img src="<?= htmlspecialchars($settings['logo']) ?>" alt="Platform Logo" class="img-fluid mt-2">
                                <small class="d-block text-muted mt-1"><a href="<?= htmlspecialchars($settings['logo']) ?>" target="_blank">View Current Logo</a></small>
                            <?php else: ?>
                                <span>N/A</span>
                            <?php endif; ?>
                        </div>
                        <div class="settings-item">
                            <strong>Favicon:</strong> 
                            <?php if (!empty($settings['favicon'])): ?>
                                <img src="<?= htmlspecialchars($settings['favicon']) ?>" alt="Platform Favicon" class="img-fluid mt-2" style="width: 32px; height: 32px;">
                                <small class="d-block text-muted mt-1"><a href="<?= htmlspecialchars($settings['favicon']) ?>" target="_blank">View Current Favicon</a></small>
                            <?php else: ?>
                                <span>N/A</span>
                            <?php endif; ?>
                        </div>
                        <div class="settings-item">
                            <strong>Platform Video:</strong> 
                            <?php if (!empty($settings['platform_video'])): ?>
                                <video controls src="<?= htmlspecialchars($settings['platform_video']) ?>" class="img-fluid mt-2">
                                    Your browser does not support the video tag.
                                </video>
                                <small class="d-block text-muted mt-1"><a href="<?= htmlspecialchars($settings['platform_video']) ?>" target="_blank">View Current Video</a></small>
                            <?php else: ?>
                                <span>N/A</span>
                            <?php endif; ?>
                        </div>
                        <div class="settings-item">
                            <strong>Default Language:</strong> <span><?= htmlspecialchars($settings['default_language']) ?></span>
                        </div>
                        <div class="settings-item">
                            <strong>Supported Languages:</strong> <span><?= htmlspecialchars($settings['supported_languages'] ?: 'N/A') ?></span>
                        </div>
                        <div class="settings-item">
                            <strong>Currency:</strong> <span><?= htmlspecialchars($settings['currency']) ?></span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-secondary mb-3">Contact & System</h6>
                        <div class="settings-item">
                            <strong>Support Email:</strong> <span><?= htmlspecialchars($settings['support_email']) ?></span>
                        </div>
                        <div class="settings-item">
                            <strong>Support Phone:</strong> <span><?= htmlspecialchars($settings['support_phone']) ?></span>
                        </div>
                        <div class="settings-item">
                            <strong>Contact Address:</strong> <span><?= htmlspecialchars($settings['contact_address']) ?></span>
                        </div>
                        <div class="settings-item">
                            <strong>Session Commission Rate:</strong> <span><?= htmlspecialchars($settings['session_commission_rate']) ?>%</span>
                        </div>
                        <div class="settings-item">
                            <strong>MoMo Number:</strong> <span><?= htmlspecialchars($settings['payment_momo_number'] ?: 'N/A') ?></span>
                        </div>
                        <div class="settings-item">
                            <strong>MoMo Name:</strong> <span><?= htmlspecialchars($settings['payment_momo_name'] ?: 'N/A') ?></span>
                        </div>
                        <div class="settings-item">
                            <strong>Airtel Money Number:</strong> <span><?= htmlspecialchars($settings['payment_airtel_number'] ?: 'N/A') ?></span>
                        </div>
                        <div class="settings-item">
                            <strong>Airtel Money Name:</strong> <span><?= htmlspecialchars($settings['payment_airtel_name'] ?: 'N/A') ?></span>
                        </div>
                        <div class="settings-item">
                            <strong>Bank Account Info:</strong> <span><?= nl2br(htmlspecialchars($settings['bank_account_info'] ?: 'N/A')) ?></span>
                        </div>
                        <div class="settings-item">
                            <strong>Maintenance Mode:</strong> 
                            <span class="badge text-white bg-<?= $settings['maintenance_mode'] == 1 ? 'danger' : 'success' ?>">
                                <?= $settings['maintenance_mode'] == 1 ? 'On' : 'Off' ?>
                            </span>
                        </div>
                        <?php if ($settings['maintenance_mode'] == 1): ?>
                        <div class="settings-item">
                            <strong>Maintenance Message:</strong> <span><?= nl2br(htmlspecialchars($settings['maintenance_message'])) ?></span>
                        </div>
                        <?php endif; ?>
                        <div class="settings-item">
                            <strong>Terms & Conditions:</strong> 
                            <?php if (!empty($settings['terms_and_conditions'])): ?>
                                <a href="<?= htmlspecialchars($settings['terms_and_conditions']) ?>" target="_blank" class="btn btn-sm btn-outline-primary mt-1">
                                    <i class="fas fa-file-pdf me-1"></i> View PDF
                                </a>
                                <small class="d-block text-muted mt-1">Current: <?= htmlspecialchars(basename($settings['terms_and_conditions'])) ?></small>
                            <?php else: ?>
                                <span>N/A</span>
                            <?php endif; ?>
                        </div>
                        <h6 class="text-secondary mt-4 mb-3">Social Media Links</h6>
                        <div class="settings-item">
                            <strong>Facebook:</strong> <a href="<?= htmlspecialchars($settings['facebook_link']) ?>" target="_blank"><?= htmlspecialchars($settings['facebook_link'] ?: 'N/A') ?></a>
                        </div>
                        <div class="settings-item">
                            <strong>Twitter:</strong> <a href="<?= htmlspecialchars($settings['twitter_link']) ?>" target="_blank"><?= htmlspecialchars($settings['twitter_link'] ?: 'N/A') ?></a>
                        </div>
                        <div class="settings-item">
                            <strong>Instagram:</strong> <a href="<?= htmlspecialchars($settings['instagram_link']) ?>" target="_blank"><?= htmlspecialchars($settings['instagram_link'] ?: 'N/A') ?></a>
                        </div>
                        <div class="settings-item">
                            <strong>LinkedIn:</strong> <a href="<?= htmlspecialchars($settings['linkedln_link']) ?>" target="_blank"><?= htmlspecialchars($settings['linkedln_link'] ?: 'N/A') ?></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

<div class="modal fade" id="editSettingsModal" tabindex="-1" aria-labelledby="editSettingsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <form action="platform-settings.php" method="POST" enctype="multipart/form-data" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editSettingsModalLabel">Edit Platform Settings</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body row g-3">
                <div class="col-md-6">
                    <label for="platform_name" class="form-label">Platform Name</label>
                    <input type="text" class="form-control" id="platform_name" name="platform_name" value="<?= htmlspecialchars($settings['platform_name']) ?>">
                </div>
                <div class="col-md-6">
                    <label for="logo" class="form-label">Logo (Current: <a href="<?= htmlspecialchars($settings['logo']) ?>" target="_blank">Link</a>)</label>
                    <input type="file" class="form-control" id="logo" name="logo" accept="image/*">
                    <small class="form-text text-muted">Upload a new image to replace the current logo.</small>
                </div>
                <div class="col-md-6">
                    <label for="favicon" class="form-label">Favicon (Current: <a href="<?= htmlspecialchars($settings['favicon']) ?>" target="_blank">Link</a>)</label>
                    <input type="file" class="form-control" id="favicon" name="favicon" accept="image/*">
                    <small class="form-text text-muted">Upload a new image to replace the current favicon.</small>
                </div>
                <div class="col-md-6">
                    <label for="platform_video" class="form-label">Platform Video (Current: <a href="<?= htmlspecialchars($settings['platform_video']) ?>" target="_blank">Link</a>)</label>
                    <input type="file" class="form-control" id="platform_video" name="platform_video" accept="video/*">
                    <small class="form-text text-muted">Upload a new video to replace the current one.</small>
                </div>
                <div class="col-md-6">
                    <label for="support_email" class="form-label">Support Email</label>
                    <input type="email" class="form-control" id="support_email" name="support_email" value="<?= htmlspecialchars($settings['support_email']) ?>">
                </div>
                <div class="col-md-6">
                    <label for="support_phone" class="form-label">Support Phone</label>
                    <input type="text" class="form-control" id="support_phone" name="support_phone" value="<?= htmlspecialchars($settings['support_phone']) ?>">
                </div>
                <div class="col-md-6">
                    <label for="contact_address" class="form-label">Contact Address</label>
                    <input type="text" class="form-control" id="contact_address" name="contact_address" value="<?= htmlspecialchars($settings['contact_address']) ?>">
                </div>
                <div class="col-md-6">
                    <label for="default_language" class="form-label">Default Language</label>
                    <input type="text" class="form-control" id="default_language" name="default_language" value="<?= htmlspecialchars($settings['default_language']) ?>">
                </div>
                <div class="col-md-6">
                    <label for="supported_languages" class="form-label">Supported Languages (comma-separated)</label>
                    <input type="text" class="form-control" id="supported_languages" name="supported_languages" value="<?= htmlspecialchars($settings['supported_languages']) ?>">
                    <small class="form-text text-muted">e.g., English, Kinyarwanda, French</small>
                </div>
                <div class="col-md-6">
                    <label for="session_commission_rate" class="form-label">Session Commission Rate (%)</label>
                    <input type="number" step="0.01" class="form-control" id="session_commission_rate" name="session_commission_rate" value="<?= htmlspecialchars($settings['session_commission_rate']) ?>">
                </div>
                <div class="col-md-6">
                    <label for="currency" class="form-label">Currency</label>
                    <input type="text" class="form-control" id="currency" name="currency" value="<?= htmlspecialchars($settings['currency']) ?>">
                </div>
                <div class="col-md-6">
                    <label for="payment_momo_number" class="form-label">MoMo Number</label>
                    <input type="text" class="form-control" id="payment_momo_number" name="payment_momo_number" value="<?= htmlspecialchars($settings['payment_momo_number']) ?>">
                </div>
                <div class="col-md-6">
                    <label for="payment_momo_name" class="form-label">MoMo Account Name</label>
                    <input type="text" class="form-control" id="payment_momo_name" name="payment_momo_name" value="<?= htmlspecialchars($settings['payment_momo_name']) ?>">
                </div>
                <div class="col-md-6">
                    <label for="payment_airtel_number" class="form-label">Airtel Money Number</label>
                    <input type="text" class="form-control" id="payment_airtel_number" name="payment_airtel_number" value="<?= htmlspecialchars($settings['payment_airtel_number']) ?>">
                </div>
                <div class="col-md-6">
                    <label for="payment_airtel_name" class="form-label">Airtel Money Account Name</label>
                    <input type="text" class="form-control" id="payment_airtel_name" name="payment_airtel_name" value="<?= htmlspecialchars($settings['payment_airtel_name']) ?>">
                </div>
                <div class="col-12">
                    <label for="bank_account_info" class="form-label">Bank Account Info</label>
                    <textarea class="form-control" id="bank_account_info" name="bank_account_info" rows="3"><?= htmlspecialchars($settings['bank_account_info']) ?></textarea>
                </div>
                <div class="col-md-6">
                    <label for="maintenance_mode" class="form-label">Maintenance Mode</label>
                    <select class="form-select" id="maintenance_mode" name="maintenance_mode">
                        <option value="0" <?= $settings['maintenance_mode'] == 0 ? 'selected' : '' ?>>Off</option>
                        <option value="1" <?= $settings['maintenance_mode'] == 1 ? 'selected' : '' ?>>On</option>
                    </select>
                </div>
                <div class="col-12">
                    <label for="maintenance_message" class="form-label">Maintenance Message</label>
                    <textarea class="form-control" id="maintenance_message" name="maintenance_message" rows="3"><?= htmlspecialchars($settings['maintenance_message']) ?></textarea>
                </div>
                <div class="col-md-4">
                    <label for="facebook_link" class="form-label">Facebook Link</label>
                    <input type="url" class="form-control" id="facebook_link" name="facebook_link" value="<?= htmlspecialchars($settings['facebook_link']) ?>">
                </div>
                <div class="col-md-4">
                    <label for="twitter_link" class="form-label">Twitter Link</label>
                    <input type="url" class="form-control" id="twitter_link" name="twitter_link" value="<?= htmlspecialchars($settings['twitter_link']) ?>">
                </div>
                <div class="col-md-4">
                    <label for="instagram_link" class="form-label">Instagram Link</label>
                    <input type="url" class="form-control" id="instagram_link" name="instagram_link" value="<?= htmlspecialchars($settings['instagram_link']) ?>">
                </div>
                <div class="col-md-4">
                    <label for="linkedln_link" class="form-label">LinkedIn Link</label>
                    <input type="url" class="form-control" id="linkedln_link" name="linkedln_link" value="<?= htmlspecialchars($settings['linkedln_link']) ?>">
                </div>
                <div class="col-12">
                    <label for="terms_and_conditions" class="form-label">Terms and Conditions (PDF)</label>
                    <input type="file" class="form-control" id="terms_and_conditions" name="terms_and_conditions" accept=".pdf">
                    <small class="form-text text-muted">Upload a new PDF file for terms and conditions.</small>
                    <?php if (!empty($settings['terms_and_conditions'])): ?>
                        <div class="form-check mt-2">
                            <input class="form-check-input" type="checkbox" value="1" id="remove_terms_and_conditions" name="remove_terms_and_conditions">
                            <label class="form-check-label" for="remove_terms_and_conditions">
                                Remove current PDF (<?= htmlspecialchars(basename($settings['terms_and_conditions'])) ?>)
                            </label>
                        </div>
                        <small class="d-block text-muted mt-1">Current PDF: <a href="<?= htmlspecialchars($settings['terms_and_conditions']) ?>" target="_blank">View</a></small>
                    <?php endif; ?>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-success rounded-pill px-4"><i class="fas fa-save me-2"></i>Save Changes</button>
                <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal"><i class="fas fa-times-circle me-2"></i>Cancel</button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    // Display SweetAlert for status messages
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
            // Remove URL parameters after displaying the alert to prevent re-showing on refresh
            const newUrl = window.location.protocol + '//' + window.location.host + window.location.pathname;
            window.history.replaceState({ path: newUrl }, '', newUrl);
        });
    }
</script>

<?php require 'footer.php'; ?>
