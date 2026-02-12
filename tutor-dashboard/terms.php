<?php
// Start session if not already started.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Include database configuration.
require_once '../config/database.php';

// Create a new database instance and get the connection.
$database = new Database();
$db = $database->getConnection();

// Initialize the terms_and_conditions_path variable.
$terms_and_conditions_path = '';
$error_message = ''; // Initialize error message

try {
    // Fetch the terms_and_conditions path from the platform_settings table.
    $stmt = $db->query("SELECT terms_and_conditions FROM platform_settings LIMIT 1");
    $settings = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($settings && !empty($settings['terms_and_conditions'])) {
        $raw_db_path = $settings['terms_and_conditions'];

        // Correct the path for display on terms.php (located at web root 'iganow/')
        // If the path stored in DB is like '../uploads/file.pdf' (relative to admin-dashboard/)
        // it needs to become 'uploads/file.pdf' (relative to iganow/)
        if (strpos($raw_db_path, 'uploads/') === 0) {
            $terms_and_conditions_path = htmlspecialchars(substr($raw_db_path, 3)); // Remove '../'
        } else {
            // Otherwise, use the path as is (e.g., if it's already 'uploads/file.pdf' or an absolute URL)
            $terms_and_conditions_path = htmlspecialchars($raw_db_path);
        }
    }
} catch (PDOException $e) {
    // Log the error for debugging purposes (e.g., to your server's error log).
    error_log("Database error fetching terms and conditions: " . $e->getMessage());
    // Set a user-friendly error message to display on the page.
    $error_message = "Could not load terms and conditions due to a database error. Please try again later.";
}

// Set the active page for the header navigation.
$activePage = 'terms';

// Include the header file.
// require_once 'header.php';
?>

<style>
    /* Styles from platform-settings.php adapted for terms.php */
    .dashboard-wrapper {
        padding: 20px; /* Consistent padding */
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
    .terms-pdf-viewer {
        width: 100%;
        min-height: 80vh; /* Make the PDF viewer take up most of the viewport height */
        border: 1px solid #e0e0e0;
        border-radius: 8px;
        margin-top: 1rem; /* Add some space above the viewer */
    }
    .no-terms-message {
        text-align: center;
        padding: 50px;
        color: #6c757d;
        font-size: 1.2rem;
    }
    /* Specific styling for the PDF link button */
    .btn-outline-primary-custom {
        color: #0d6efd;
        border-color: #0d6efd;
        background-color: transparent;
        transition: all 0.2s ease-in-out;
    }
    .btn-outline-primary-custom:hover {
        color: #fff;
        background-color: #0d6efd;
        border-color: #0d6efd;
    }
</style>

<div class="dashboard-wrapper">
    <div class="container-fluid dashboard-content py-4 px-3 sm:px-4 md:px-6 lg:px-8">
        <h3 class="mb-4 text-primary text-xl sm:text-2xl md:text-3xl" style="font-family: 'Nunito', sans-serif;">
            <i class="fas fa-file-contract me-2"></i>Terms and Conditions
        </h3>

        <div class="card shadow-sm rounded-3 mb-4 settings-card">
            <div class="card-header bg-white py-3 px-3 sm:px-4 d-flex flex-col sm:flex-row justify-content-between items-center">
                <h5 class="mb-2 sm:mb-0 text-lg sm:text-xl">Terms and Conditions Document</h5>
            </div>
            <div class="card-body p-4 sm:p-5">
                <div class="settings-item">
                    <strong class="text-base sm:text-lg">Current Terms and Conditions Document:</strong>
                    <?php if (!empty($terms_and_conditions_path)): ?>
                        <a href="<?= $terms_and_conditions_path ?>" target="_blank" class="btn btn-sm btn-outline-primary-custom mt-2 text-sm sm:text-base">
                            <i class="fas fa-file-pdf me-1"></i> View PDF
                        </a>
                        <small class="d-block text-muted mt-1 text-xs sm:text-sm">
                            File: <?= htmlspecialchars(basename($terms_and_conditions_path)) ?>
                        </small>
                        <iframe src="<?= $terms_and_conditions_path ?>" class="terms-pdf-viewer" frameborder="0">
                            This browser does not support PDFs. Please download the PDF to view it:
                            <a href="<?= $terms_and_conditions_path ?>" target="_blank">Download PDF</a>
                        </iframe>
                    <?php elseif (!empty($error_message)): ?>
                        <div class="alert alert-danger mt-3 text-sm sm:text-base" role="alert">
                            <?= htmlspecialchars($error_message) ?>
                        </div>
                    <?php else: ?>
                        <div class="no-terms-message text-sm sm:text-base">
                            <p><i class="fas fa-info-circle me-2"></i>No Terms and Conditions document has been uploaded yet.</p>
                            <p>Please contact the administrator or check back later.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
// Include the footer file.
// require_once 'footer.php';
?>
