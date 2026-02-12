<?php
// Include the database connection class
require_once '../config/database.php'; // Adjusted path as per your provided snippet

// Define the upload directory (make sure this directory exists and is writable)
// This path is relative to the script's location.
$upload_dir = '../uploads/about_us_images/'; 

// Define the public path for displaying images. This is relative to your web root.
// IMPORTANT: Adjust this if your 'uploads' folder is not directly under your web root
// or if your admin page is in a different subdirectory.
// Example: If your web root is 'public_html' and 'uploads' is inside it,
// and 'about-us.php' is in 'public_html/admin/', then this path should be '../uploads/about_us_images/'.
// If 'about-us.php' is directly in 'public_html/', then it would be 'uploads/about_us_images/'.
$public_upload_path = '../uploads/about_us_images/'; 

// Create the upload directory if it doesn't exist
if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0777, true); // 0777 grants full permissions, adjust for production
}

// Instantiate the Database class and get the PDO connection object
$database = new Database();
$conn = $database->getConnection();

// Initialize variables for Bootstrap alerts
$alert_status = '';
$alert_message = '';

// Function to handle file upload
// Now returns only the filename, not the full path.
function handleFileUpload($file_input_name, $upload_dir, $current_image_filename = null) {
    if (isset($_FILES[$file_input_name]) && $_FILES[$file_input_name]['error'] === UPLOAD_ERR_OK) {
        $file_tmp_name = $_FILES[$file_input_name]['tmp_name'];
        $file_name = basename($_FILES[$file_input_name]['name']);
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        $allowed_ext = ['jpg', 'jpeg', 'png', 'gif'];

        if (in_array($file_ext, $allowed_ext)) {
            // Generate a unique filename to prevent overwrites
            $new_file_name = uniqid('img_', true) . '.' . $file_ext;
            $destination = $upload_dir . $new_file_name;

            if (move_uploaded_file($file_tmp_name, $destination)) {
                // If a current image filename exists and a new one is uploaded, delete the old file
                // Ensure the old path is valid and not the same as the new one (e.g., if re-uploading the same file)
                if ($current_image_filename && file_exists($upload_dir . $current_image_filename) && $current_image_filename !== $new_file_name) {
                    unlink($upload_dir . $current_image_filename);
                }
                return $new_file_name; // Return only the filename
            } else {
                return false; // Failed to move uploaded file
            }
        } else {
            return false; // Invalid file type
        }
    }
    return null; // No file uploaded or an error occurred
}

// Handle POST requests for add, edit, delete actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? ''; // 'add', 'edit', 'delete'
    $id = $_POST['id'] ?? null;

    if (!$conn) {
        $alert_status = 'danger';
        $alert_message = "Database connection error. Cannot perform action.";
    } else {
        try {
            switch ($action) {
                case 'add':
                    // Sanitize and validate inputs based on the new table schema
                    $title = htmlspecialchars(strip_tags($_POST['title']));
                    $content = $_POST['content']; // Allow HTML content, but consider further sanitization if from user input
                    $created_at = date('Y-m-d H:i:s');
                    $updated_at = date('Y-m-d H:i:s');

                    // Handle image upload - will return just the filename
                    $image_filename = handleFileUpload('image', $upload_dir);
                    if ($image_filename === false) {
                        $alert_status = 'danger';
                        $alert_message = 'Error: Invalid image file or upload failed.';
                        break; // Exit switch and proceed to render page with error
                    }

                    // Prepare SQL INSERT statement for the new schema
                    $sql = "INSERT INTO about_us (title, content, image, created_at, updated_at) VALUES (:title, :content, :image, :created_at, :updated_at)";
                    $stmt = $conn->prepare($sql);

                    // Bind parameters
                    $stmt->bindParam(':title', $title);
                    $stmt->bindParam(':content', $content);
                    $stmt->bindParam(':image', $image_filename); // Store only the filename
                    $stmt->bindParam(':created_at', $created_at);
                    $stmt->bindParam(':updated_at', $updated_at);

                    // Execute and set alert message
                    if ($stmt->execute()) {
                        $alert_status = 'success';
                        $alert_message = 'Section added successfully!';
                    } else {
                        $alert_status = 'danger';
                        $alert_message = 'Failed to add section.';
                    }
                    break;

                case 'edit':
                    // Ensure ID is provided for editing
                    if (empty($id)) {
                        $alert_status = 'danger';
                        $alert_message = 'Error: Section ID missing for edit.';
                        break;
                    }

                    // First, get the current image filename from the database to potentially delete it later
                    $current_image_sql = "SELECT image FROM about_us WHERE id = :id ";
                    $current_image_stmt = $conn->prepare($current_image_sql);
                    $current_image_stmt->bindParam(':id', $id, PDO::PARAM_INT);
                    $current_image_stmt->execute();
                    $current_image_row = $current_image_stmt->fetch(PDO::FETCH_ASSOC);
                    $old_image_filename = $current_image_row ? $current_image_row['image'] : null;

                    // Handle image upload - will return just the filename
                    $new_image_filename = handleFileUpload('image', $upload_dir, $old_image_filename);
                    if ($new_image_filename === false) {
                        $alert_status = 'danger';
                        $alert_message = 'Error: Invalid image file or upload failed.';
                        break;
                    }
                    // If no new image was uploaded, retain the old one
                    $image_to_save = ($new_image_filename !== null) ? $new_image_filename : $old_image_filename;

                    // Sanitize and validate inputs based on the new table schema
                    $title = htmlspecialchars(strip_tags($_POST['title']));
                    $content = $_POST['content']; // Allow HTML content
                    $updated_at = date('Y-m-d H:i:s');
                    $pstatus = $_POST['status'];

                    // Prepare SQL UPDATE statement for the new schema
                    $sql = "UPDATE about_us SET title = :title, content = :content, image = :image, status = :status, updated_at = :updated_at WHERE id = :id";
                    $stmt = $conn->prepare($sql);

                    // Bind parameters
                    $stmt->bindParam(':title', $title);
                    $stmt->bindParam(':content', $content);
                    $stmt->bindParam(':image', $image_to_save); // Store the filename
                    $stmt->bindParam(':status', $pstatus); // Store the filename
                    $stmt->bindParam(':updated_at', $updated_at);
                    $stmt->bindParam(':id', $id, PDO::PARAM_INT);

                    // Execute and set alert message
                    if ($stmt->execute()) {
                        $alert_status = 'success';
                        $alert_message = 'Section updated successfully!';
                    } else {
                        $alert_status = 'danger';
                        $alert_message = 'Failed to update section.';
                    }
                    break;

                case 'delete':
                    // Ensure ID is provided for deletion
                    if (empty($id)) {
                        $alert_status = 'danger';
                        $alert_message = 'Error: Section ID missing for deletion.';
                        break;
                    }

                    // Get the image filename before deleting the record
                    $current_image_sql = "SELECT image FROM about_us WHERE id = :id";
                    $current_image_stmt = $conn->prepare($current_image_sql);
                    $current_image_stmt->bindParam(':id', $id, PDO::PARAM_INT);
                    $current_image_stmt->execute();
                    $current_image_row = $current_image_stmt->fetch(PDO::FETCH_ASSOC);
                    $image_filename_to_delete = $current_image_row ? $current_image_row['image'] : null;

                    // Prepare SQL DELETE statement
                    $sql = "DELETE FROM about_us WHERE id = :id";
                    $stmt = $conn->prepare($sql);
                    $stmt->bindParam(':id', $id, PDO::PARAM_INT);

                    // Execute and set alert message
                    if ($stmt->execute()) {
                        // If deletion from DB is successful, try to delete the image file
                        if ($image_filename_to_delete && file_exists($upload_dir . $image_filename_to_delete)) {
                            unlink($upload_dir . $image_filename_to_delete);
                        }
                        $alert_status = 'success';
                        $alert_message = 'Section deleted successfully!';
                    } else {
                        $alert_status = 'danger';
                        $alert_message = 'Failed to delete section.';
                    }
                    break;

                default:
                    // Invalid action
                    $alert_status = 'danger';
                    $alert_message = 'Invalid action specified.';
                    break;
            }
        } catch (PDOException $e) {
            // Catch any PDO exceptions during the operation
            $alert_status = 'danger';
            $alert_message = 'Database error: ' . htmlspecialchars($e->getMessage());
        }
    }
}

// Check for status and message parameters in the URL (for initial page load or after a GET redirect)
// This will override any messages set by POST if a redirect happened.
if (isset($_GET['status']) && isset($_GET['message'])) {
    $alert_status = htmlspecialchars($_GET['status']);
    $alert_message = htmlspecialchars($_GET['message']);
}


// Fetch sections for display (always fetch after potential modifications)
$about_us_sections = [];
if ($conn) {
    try {
        // Updated SELECT query for the new schema
        $sql = "SELECT id, title, content, image, status FROM about_us ORDER BY id ASC"; // Ordering by ID as display_order is removed
        $stmt = $conn->prepare($sql);
        $stmt->execute();
        $about_us_sections = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch(PDOException $e) {
        $alert_status = 'danger';
        $alert_message = "Database query failed during display fetch: " . htmlspecialchars($e->getMessage());
    }
} else {
    $alert_status = 'danger';
    $alert_message = "Database connection failed. Please check your config/database.php.";
}

// Include the header file for the admin panel
include 'header.php';
?>
<style>
    .nav-link.active_about {
        background-color: #0d6efd;
        /* Bootstrap primary color */
        color: #fff !important;
        font-weight: bold;
        border-radius: 0.375rem;
        /* rounded corners */
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.15);
        transition: background-color 0.3s ease;
    }

    .nav-link.active_about i {
        color: #fff !important;
    }
</style>

<div class="dashboard-wrapper">
    <div class="container-fluid dashboard-content py-4">
        <!-- <h1 class="fw-bold text-primary mb-3" style="font-family: 'Nunito', sans-serif;">Manage About Us Content</h1> -->
        <!-- <p class="lead text-muted mb-4">Review and manage the content displayed on the public "About Us" page. Keep your site's information up-to-date effortlessly.</p> -->
        <button type="button" class="btn btn-success rounded-pill px-3 py-2 shadow-sm animate__animated animate__fadeInUp" data-bs-toggle="modal" data-bs-target="#addSectionModal"
            style="transition: all 0.3s ease; transform: translateY(0); background-image: linear-gradient(to right, #28a745, #218838); border: none;">
            <i class="fas fa-plus-circle me-2"></i>Add New Section
        </button>
    </div>

    <?php if ($alert_message): ?>
        <div class="alert alert-<?php echo $alert_status; ?> alert-dismissible fade show rounded-3 shadow-sm" role="alert">
            <?php echo $alert_message; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php if (!empty($about_us_sections)): ?>
        <div class="table-responsive bg-white rounded-4 shadow-sm p-3">
            <table class="table table-hover table-bordered align-middle rounded-3 overflow-hidden">
                <thead class="table-primary">
                    <tr>
                        <th scope="col" class="text-center">ID</th>
                        <th scope="col">Title</th>
                        <th scope="col">Content (Snippet)</th>
                        <th scope="col" class="text-center">Image</th>
                        <th scope="col" class="text-center">Status</th>
                        <th scope="col" class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($about_us_sections as $section): ?>
                        <tr class="animate__animated animate__fadeIn">
                            <td class="text-center"><?php echo htmlspecialchars($section['id']); ?></td>
                            <td><?php echo htmlspecialchars($section['title']); ?></td>
                            <td><?php echo htmlspecialchars(substr(strip_tags($section['content']), 0, 100)) . (strlen(strip_tags($section['content'])) > 100 ? '...' : ''); ?></td>
                            <td class="text-center">
                                <?php if (!empty($section['image'])): ?>
                                    <img src="<?php echo htmlspecialchars($public_upload_path . $section['image']); ?>" 
                                         alt="Section Image" 
                                         class="img-thumbnail rounded-3" 
                                         style="width: 60px; height: 60px; object-fit: cover;"
                                         onerror="this.onerror=null;this.src='https://placehold.co/60x60/e0e0e0/333333?text=N/A';">
                                <?php else: ?>
                                    N/A
                                <?php endif; ?>
                            </td>
                            <td><?php echo htmlspecialchars($section['status']); ?></td>
                            <td class="text-center">
                                <button type="button" class="btn btn-sm btn-outline-primary rounded-pill mb-1 edit-btn shadow-sm"
                                    data-bs-toggle="modal" data-bs-target="#editSectionModal"
                                    data-id="<?php echo htmlspecialchars($section['id']); ?>"
                                    data-title="<?php echo htmlspecialchars($section['title']); ?>"
                                    data-content="<?php echo htmlspecialchars($section['content']); ?>"
                                    data-image="<?php echo htmlspecialchars($section['image']); ?>">
                                    <i class="fas fa-edit me-1"></i>Edit
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-danger rounded-pill delete-btn shadow-sm"
                                    data-bs-toggle="modal" data-bs-target="#deleteConfirmModal"
                                    data-id="<?php echo htmlspecialchars($section['id']); ?>">
                                    <i class="fas fa-trash-alt me-1"></i>Delete
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="alert alert-info text-center rounded-3 shadow-sm p-4" role="alert">
            <h4 class="alert-heading"><i class="fas fa-info-circle me-2"></i>No 'About Us' sections found!</h4>
            <p>It looks like there's no content for the "About Us" page yet. Click the "Add New Section" button to get started.</p>
        </div>
    <?php endif; ?>
<!-- </div> -->

<!-- Add Section Modal -->
<div class="modal fade" id="addSectionModal" tabindex="-1" aria-labelledby="addSectionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content rounded-4 shadow-lg">
            <div class="modal-header bg-primary text-white rounded-top-4">
                <h5 class="modal-title" id="addSectionModalLabel"><i class="fas fa-plus-circle me-2"></i>Add New About Us Section</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="about-us.php" method="POST" enctype="multipart/form-data">
                <div class="modal-body p-4">
                    <input type="hidden" name="action" value="add">
                    <div class="mb-3">
                        <label for="add_title" class="form-label fw-semibold">Title <span class="text-danger">*</span></label>
                        <input type="text" class="form-control rounded-pill" id="add_title" name="title" required placeholder="e.g., Who We Are">
                    </div>
                    <div class="mb-3">
                        <label for="add_content" class="form-label fw-semibold">Content <span class="text-danger">*</span></label>
                        <textarea class="form-control rounded-3" id="add_content" name="content" rows="5" required placeholder="Enter the detailed content for this section."></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="add_image" class="form-label fw-semibold">Image Upload</label>
                        <input type="file" class="form-control rounded-pill" id="add_image" name="image" accept="image/*">
                        <small class="form-text text-muted">Upload an image for this section.</small>
                    </div>
                </div>
                <div class="modal-footer rounded-bottom-4 bg-light">
                    <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4">Save Section</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Section Modal -->
<div class="modal fade" id="editSectionModal" tabindex="-1" aria-labelledby="editSectionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content rounded-4 shadow-lg">
            <div class="modal-header bg-primary text-white rounded-top-4">
                <h5 class="modal-title" id="editSectionModalLabel"><i class="fas fa-edit me-2"></i>Edit About Us Section</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="about-us.php" method="POST" enctype="multipart/form-data">
                <div class="modal-body p-4">
                    <input type="hidden" name="action" value="edit">
                    <input type="hidden" name="id" id="edit_id">
                    <div class="mb-3">
                        <label for="edit_title" class="form-label fw-semibold">Title <span class="text-danger">*</span></label>
                        <input type="text" class="form-control rounded-pill" id="edit_title" name="title" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_content" class="form-label fw-semibold">Content <span class="text-danger">*</span></label>
                        <textarea class="form-control rounded-3" id="edit_content" name="content" rows="5" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="edit_image" class="form-label fw-semibold">Image Upload</label>
                        <input type="file" class="form-control rounded-pill" id="edit_image" name="image" accept="image/*">
                        <small class="form-text text-muted">Upload a new image to replace the current one. Leave blank to keep current image.</small>
                        <div id="current_image_preview" class="mt-2">
                            <!-- Current image will be displayed here by JavaScript -->
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="edit_title" class="form-label fw-semibold">Status <span class="text-danger">*</span></label>
                        <select name="status" id=""  class="form-control rounded-3">
                            <option value="frontend">Frontend</option>
                            <option value="backend">Backend</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer rounded-bottom-4 bg-light">
                    <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4">Update Section</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteConfirmModal" tabindex="-1" aria-labelledby="deleteConfirmModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 shadow-lg">
            <div class="modal-header bg-danger text-white rounded-top-4">
                <h5 class="modal-title" id="deleteConfirmModalLabel"><i class="fas fa-exclamation-triangle me-2"></i>Confirm Deletion</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <p class="fs-5 text-center">Are you sure you want to delete this section?</p>
                <p class="text-danger text-center fw-bold">This action cannot be undone.</p>
            </div>
            <div class="modal-footer rounded-bottom-4 bg-light justify-content-center">
                <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                <form action="about-us.php" method="POST" style="display:inline;">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" id="delete_id">
                    <button type="submit" class="btn btn-danger rounded-pill px-4">Delete</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    // JavaScript to handle populating the edit modal
    document.addEventListener('DOMContentLoaded', function() {
        var editModal = document.getElementById('editSectionModal');
        editModal.addEventListener('show.bs.modal', function (event) {
            // Button that triggered the modal
            var button = event.relatedTarget; 

            // Extract info from data-bs-* attributes
            var id = button.getAttribute('data-id');
            var title = button.getAttribute('data-title');
            var content = button.getAttribute('data-content');
            var image_filename = button.getAttribute('data-image'); // This is now the image filename

            // Define the public path to the images (must match $public_upload_path in PHP)
            const publicUploadPath = '<?php echo $public_upload_path; ?>';

            // Update the modal's content.
            var modalIdInput = editModal.querySelector('#edit_id');
            var modalTitleInput = editModal.querySelector('#edit_title');
            var modalContentTextarea = editModal.querySelector('#edit_content');
            var currentImagePreview = editModal.querySelector('#current_image_preview');

            modalIdInput.value = id;
            modalTitleInput.value = title;
            modalContentTextarea.value = content;
            
            // Display current image preview using the constructed public path
            if (image_filename && image_filename !== 'N/A') {
                currentImagePreview.innerHTML = '<p class="text-muted mb-1">Current Image:</p><img src="' + publicUploadPath + image_filename + '" class="img-thumbnail rounded-3" style="max-width: 150px; height: auto; object-fit: cover;">';
            } else {
                currentImagePreview.innerHTML = '<p class="text-muted">No current image.</p>';
            }
        });

        // JavaScript to handle populating the delete confirmation modal
        var deleteModal = document.getElementById('deleteConfirmModal');
        deleteModal.addEventListener('show.bs.modal', function (event) {
            var button = event.relatedTarget; // Button that triggered the modal
            var id = button.getAttribute('data-id'); // Extract info from data-id attribute
            var modalDeleteIdInput = deleteModal.querySelector('#delete_id');
            modalDeleteIdInput.value = id;
        });
    });
</script>

<?php
include 'footer.php';
?>
