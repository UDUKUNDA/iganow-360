<link href="../img/iconiganow.png" rel="icon">
<?php
// Include the Database class file
require '../config/database.php';
session_start(); // Start the session to access $_SESSION variables

// Instantiate Database class and get connection
$db = (new Database())->getConnection();

// Check if database connection was successful
if ($db === null) {
    // In a production environment, you might log this error and show a generic message.
    die("Database connection failed. Please check config/database.php and database credentials.");
}

// Get the current user's ID from the session. If not set, redirect to login.
$userId = $_SESSION['user_id'] ?? null;

if (!$userId) {
    // Redirect to login page if user is not logged in
    header("Location: ../login.php"); // Adjust redirect path if necessary
    exit;
}

// --- ADD TRANSACTION LOGIC ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_transaction'])) {
    $transaction_description = trim($_POST['transaction']); // 'transacion' column in DB
    $status = $_POST['status'];

    // Basic validation: ensure description is not empty
    if (empty($transaction_description)) {
        header("Location: transactions.php?error=empty_description");
        exit;
    }

    try {
        // Check for duplicate transaction description for this user
        $check_stmt = $db->prepare("SELECT COUNT(*) FROM transactions WHERE user_id = ? AND transacion = ?");
        $check_stmt->execute([$userId, $transaction_description]);
        if ($check_stmt->fetchColumn() > 0) {
            header("Location: transactions.php?error=duplicate");
            exit;
        }

        // Insert new transaction into the database
        $insert_stmt = $db->prepare("INSERT INTO transactions (user_id, transacion, status) VALUES (?, ?, ?)");
        if ($insert_stmt->execute([$userId, $transaction_description, $status])) {
            header("Location: transactions.php?added=1");
        } else {
            header("Location: transactions.php?error=add_failed");
        }
    } catch (PDOException $e) {
        // Log the PDO exception for debugging (e.g., error_log($e->getMessage());)
        header("Location: transactions.php?error=db_error");
    }
    exit; // Stop script execution after redirect
}

// --- EDIT TRANSACTION LOGIC ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_transaction_submit'])) {
    $transactionId = $_POST['transaction_id'];
    $edited_transaction_description = trim($_POST['edit_transaction_description']);
    $edited_status = $_POST['edit_status'];

    // Basic validation: ensure essential fields are not empty and ID is numeric
    if (empty($transactionId) || !is_numeric($transactionId) || empty($edited_transaction_description)) {
        header("Location: transactions.php?error=edit_invalid_data");
        exit;
    }

    try {
        // Update transaction description, status, and set updated_at to current timestamp
        $update_stmt = $db->prepare("UPDATE transactions SET transacion = ?, status = ?, updated_at = NOW() WHERE transaction_id = ? AND user_id = ?");
        if ($update_stmt->execute([$edited_transaction_description, $edited_status, $transactionId, $userId])) {
            header("Location: transactions.php?updated=1");
        } else {
            header("Location: transactions.php?error=update_failed");
        }
    } catch (PDOException $e) {
        // Log the PDO exception for debugging
        header("Location: transactions.php?error=db_error");
    }
    exit; // Stop script execution after redirect
}

// --- DELETE TRANSACTION LOGIC ---
if (isset($_GET['delete'])) {
    $transactionId = $_GET['delete'];

    // Basic validation: ensure ID is not empty and is numeric
    if (empty($transactionId) || !is_numeric($transactionId)) {
        header("Location: transactions.php?error=invalid_delete_id");
        exit;
    }

    try {
        // Optional: Add a check here to ensure only 'pending' transactions can be deleted.
        // This prevents users from deleting 'confirmed' or other locked statuses.
        // Uncomment and adapt if needed:
        /*
        $check_status_stmt = $db->prepare("SELECT status FROM transactions WHERE transaction_id = ? AND user_id = ?");
        $check_status_stmt->execute([$transactionId, $userId]);
        $status_check = $check_status_stmt->fetchColumn();
        if ($status_check !== 'pending') {
            header("Location: transactions.php?error=cannot_delete_confirmed");
            exit;
        }
        */

        // Delete the transaction from the database
        $delete_stmt = $db->prepare("DELETE FROM transactions WHERE transaction_id = ? AND user_id = ?");
        if ($delete_stmt->execute([$transactionId, $userId])) {
            header("Location: transactions.php?deleted=1");
        } else {
            header("Location: transactions.php?error=delete_failed");
        }
    } catch (PDOException $e) {
        // Log the PDO exception for debugging
        header("Location: transactions.php?error=db_error");
    }
    exit; // Stop script execution after redirect
}

// --- FETCH TRANSACTIONS FOR DISPLAY ---
// This part runs every time the page is loaded (GET request or after a POST redirect)
try {
    $fetch_stmt = $db->prepare("SELECT * FROM transactions WHERE user_id = ? ORDER BY created_at DESC");
    $fetch_stmt->execute([$userId]);
    $transactions = $fetch_stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // Log the PDO exception for debugging
    $transactions = []; // Initialize as empty array to prevent PHP errors in the HTML loop
    // Optionally, set an error message to display to the user or redirect
    // header("Location: transactions.php?error=fetch_failed");
}

// Include the header file, which usually contains HTML <head> and top navigation/dashboard elements
require 'header.php';
?>

<style>
    /* Styling for active navigation link */
    .nav-link.active_transaction {
        background-color: #0d6efd; /* Bootstrap primary color */
        color: #fff !important;
        font-weight: bold;
        border-radius: 0.375rem; /* rounded corners */
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.15);
        transition: background-color 0.3s ease;
    }

    .nav-link.active_transaction i {
        color: #fff !important;
    }

    /* Basic table styling for DataTables compatibility */
    #transactionsTable {
        width: 100%;
        margin: 20px 0;
    }
    #transactionsTable thead th {
        background-color: #e9ecef; /* Light gray for table header */
        color: #495057;
    }
</style>

<div class="dashboard-wrapper">
    <div class="container-fluid dashboard-content py-4">
        <div class="d-flex justify-content-between mb-3 align-items-center">
            <h4>Transactions</h4>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">Add Transaction</button>
        </div>

        <div class="card">
            <div class="card-body">
                <table id="transactionsTable" class="table table-bordered table-striped">
                    <thead class="table-secondary">
                        <tr>
                            <th>ID</th>
                            <th>Description</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($transactions)): ?>
                            <?php foreach ($transactions as $t): ?>
                                <tr>
                                    <td><?= htmlspecialchars($t['transaction_id']) ?></td>
                                    <td><?= htmlspecialchars($t['transacion']) ?></td>
                                    <td>
                                        <span class="badge bg-<?= $t['status'] == 'confirmed' ? 'success' : ($t['status'] == 'pending' ? 'warning' : 'info') ?>">
                                            <?= htmlspecialchars(ucfirst($t['status'])) ?>
                                        </span>
                                    </td>
                                    <td><?= htmlspecialchars($t['created_at']) ?></td>
                                    <td>
                                        <?php if ($t['status'] === 'pending'): ?>
                                            <button class="btn btn-sm btn-info edit-btn"
                                                data-id="<?= htmlspecialchars($t['transaction_id']) ?>"
                                                data-transaction="<?= htmlspecialchars($t['transacion']) ?>"
                                                data-status="<?= htmlspecialchars($t['status']) ?>"
                                                data-bs-toggle="modal" data-bs-target="#editModal">
                                                <i class="fas fa-edit"></i> Edit
                                            </button>
                                            <button class="btn btn-sm btn-danger" onclick="confirmDelete(<?= htmlspecialchars($t['transaction_id']) ?>)">
                                                <i class="fas fa-trash-alt"></i> Delete
                                            </button>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">Locked</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center">No transactions found for this user.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    <!-- </div> -->
<!-- </div> -->

<div class="modal fade" id="addModal" tabindex="-1" aria-labelledby="addModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" class="modal-content">
            <input type="hidden" name="add_transaction" value="1">
            <div class="modal-header">
                <h5 class="modal-title" id="addModalLabel">Add New Transaction</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label for="transaction_description" class="form-label">Description</label>
                    <input type="text" name="transaction" id="transaction_description" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label for="status" class="form-label">Status</label>
                    <select name="status" id="status" class="form-select">
                        <option value="pending">Pending</option>
                        <option value="confirmed">Confirmed</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-success">Add Transaction</button>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" class="modal-content">
            <input type="hidden" name="edit_transaction_submit" value="1">
            <input type="hidden" name="transaction_id" id="edit_transaction_id">
            <div class="modal-header">
                <h5 class="modal-title" id="editModalLabel">Edit Transaction</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label for="edit_transaction_description" class="form-label">Description</label>
                    <input type="text" name="edit_transaction_description" id="edit_transaction_description" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label for="edit_status" class="form-label">Status</label>
                    <select name="edit_status" id="edit_status" class="form-select">
                        <option value="pending">Pending</option>
                        <option value="confirmed">Confirmed</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-info">Update Transaction</button>
            </div>
        </form>
    </div>
</div>

<?php require 'footer.php'; ?>

<script>
    $(document).ready(function () {
        // Initialize DataTables for the transactions table
        $('#transactionsTable').DataTable({
            "paging": true,      // Enable pagination
            "ordering": true,    // Enable column sorting
            "info": true,        // Show "Showing X to Y of Z entries"
            "responsive": true   // Make table responsive on smaller screens
        });

        // Event listener to populate the Edit Modal fields when an "Edit" button is clicked
        $('.edit-btn').on('click', function () {
            // Get data from the clicked button's data-attributes
            const transactionId = $(this).data('id');
            const transactionDescription = $(this).data('transaction');
            const transactionStatus = $(this).data('status');

            // Set the values in the edit modal's input fields
            $('#edit_transaction_id').val(transactionId);
            $('#edit_transaction_description').val(transactionDescription);
            $('#edit_status').val(transactionStatus);
        });

        // SweetAlert messages based on URL parameters
        <?php if (isset($_GET['added'])): ?>
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: 'Transaction added successfully.',
                timer: 3000, // Auto-close after 3 seconds
                showConfirmButton: false // Hide "OK" button
            });
        <?php elseif (isset($_GET['updated'])): ?>
            Swal.fire({
                icon: 'success',
                title: 'Updated!',
                text: 'Transaction updated successfully.',
                timer: 3000,
                showConfirmButton: false
            });
        <?php elseif (isset($_GET['deleted'])): ?>
            Swal.fire({
                icon: 'success',
                title: 'Deleted!',
                text: 'Transaction deleted successfully.',
                timer: 3000,
                showConfirmButton: false
            });
        <?php elseif (isset($_GET['error'])): ?>
            <?php
                // Map specific error codes to user-friendly messages
                $errorMessage = "An unknown error occurred. Please try again.";
                if ($_GET['error'] === 'duplicate') {
                    $errorMessage = "Transaction with this description already exists for your account.";
                } elseif ($_GET['error'] === 'empty_description') {
                    $errorMessage = "Transaction description cannot be empty.";
                } elseif ($_GET['error'] === 'add_failed') {
                    $errorMessage = "Failed to add transaction. Please try again.";
                } elseif ($_GET['error'] === 'edit_invalid_data') {
                    $errorMessage = "Invalid data provided for editing. Please ensure all fields are filled.";
                } elseif ($_GET['error'] === 'update_failed') {
                    $errorMessage = "Failed to update transaction. Please try again.";
                } elseif ($_GET['error'] === 'invalid_delete_id') {
                    $errorMessage = "Invalid transaction ID for deletion.";
                } elseif ($_GET['error'] === 'delete_failed') {
                    $errorMessage = "Failed to delete transaction. Please try again.";
                } elseif ($_GET['error'] === 'db_error') {
                    $errorMessage = "A database error occurred. Please try again later or contact support.";
                }
            ?>
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: '<?= htmlspecialchars($errorMessage, ENT_QUOTES, 'UTF-8') ?>' // Escape for safe display in JS
            });
        <?php endif; ?>

        // Clear URL parameters after SweetAlerts are displayed
        // This prevents the alerts from reappearing if the user refreshes the page
        if (window.history.replaceState) {
            const url = new URL(window.location.href);
            url.searchParams.delete('added');
            url.searchParams.delete('updated');
            url.searchParams.delete('deleted');
            url.searchParams.delete('error');
            window.history.replaceState({path: url.href}, '', url.href);
        }
    });

    // JavaScript function to confirm delete action using SweetAlert2
    function confirmDelete(id) {
        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                // If confirmed, redirect to delete URL
                window.location.href = "transactions.php?delete=" + id;
            }
        });
    }
</script>