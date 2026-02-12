<?php



error_reporting(0);
require 'header.php'; // This outputs your page header, CSS, JS, etc.
require '../config/database.php';
$db = (new Database())->getConnection();
$limit = 10; // Number of users per page
$page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
$page = max($page, 1); // Ensure page is at least 1
$offset = ($page - 1) * $limit;
$totalStmt = $db->query("SELECT COUNT(*) as total FROM users");
$totalUsers = $totalStmt->fetch(PDO::FETCH_ASSOC)['total'];
$totalPages = ceil($totalUsers / $limit);
$stmt = $db->prepare("SELECT * FROM users ORDER BY created_at DESC LIMIT :limit OFFSET :offset");
$stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
$upload_base_path = '../uploads/';
?>
<?php if (isset($_GET['added'])): ?>
    <script>
        Swal.fire({
            icon: 'success',
            title: 'User Added!',
            text: 'The user has been added successfully.',
            showConfirmButton: false,
            timer: 2000 // Auto-close after 2 seconds
        });
    </script>
<?php endif; ?>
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

    .dashboard-wrapper {
        background-color: #f8f9fa;
        /* Light background for the dashboard area */
        min-height: calc(100vh - 56px);
        /* Adjust based on header height */
        padding-top: 20px;
    }

    .dashboard-content {
        background-color: #ffffff;
        border-radius: 10px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
        padding: 30px;
    }

    .table-hover tbody tr:hover {
        background-color: #f2f2f2;
    }

    .table-bordered {
        border-color: #dee2e6;
    }

    .table thead th {
        background-color: #e9ecef;
        color: #495057;
        font-weight: 600;
        border-bottom: 2px solid #dee2e6;
    }

    .table tbody td {
        vertical-align: middle;
        padding: 12px 15px;
    }

    .table img.rounded-circle {
        border: 1px solid #e9ecef;
        object-fit: cover;
    }

    .badge {
        font-size: 0.8em;
        padding: 0.4em 0.7em;
        border-radius: 0.25rem;
    }

    .dropdown-menu {
        border-radius: 0.5rem;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }

    .dropdown-item {
        padding: 0.75rem 1.25rem;
    }

    .dropdown-item:hover {
        background-color: #e9ecef;
    }

    .pagination .page-item .page-link {
        border-radius: 0.375rem;
        margin: 0 5px;
        transition: background-color 0.3s ease, color 0.3s ease;
    }

    .pagination .page-item.active .page-link {
        background-color: #0d6efd;
        border-color: #0d6efd;
        color: #fff;
    }

    .pagination .page-item .page-link:hover {
        background-color: #e9ecef;
        color: #0d6efd;
    }

    .modal-content {
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
    }

    .modal-header {
        border-bottom: none;
        padding: 1.5rem;
        background-color: #0d6efd;
        color: white;
        border-top-left-radius: 15px;
        border-top-right-radius: 15px;
    }

    .modal-header .btn-close {
        filter: invert(1) grayscale(100%) brightness(200%);
        /* White close button */
    }

    .modal-body {
        padding: 2rem;
    }

    .modal-footer {
        border-top: none;
        padding: 1.5rem;
    }

    .form-control,
    .form-select {
        border-radius: 0.5rem;
    }
</style>
<div class="dashboard-wrapper">
    <div class="container-fluid dashboard-content py-4">
        <h2 class="fw-bold text-primary mb-2" style="font-family: 'Nunito', sans-serif;">Manage Users</h2>
        <p class="lead text-muted mb-4">View, search, filter, and manage all user accounts on the platform.</p>

        <div class="row mb-4 align-items-end g-3">
            <div class="col-md-4">
                <label for="userSearch" class="form-label visually-hidden">Search users</label>
                <input type="text" id="userSearch" class="form-control rounded-pill shadow-sm"
                    placeholder="Search by name, email, or phone...">
            </div>
            <div class="col-md-3">
                <label for="filterUserType" class="form-label visually-hidden">Filter by User Type</label>
                <select id="filterUserType" class="form-select rounded-pill shadow-sm">
                    <option value="">All Types</option>
                    <option value="admin">Admin</option>
                    <option value="tutor">Tutor</option>
                    <option value="student">Student</option>
                </select>
            </div>
            <div class="col-md-3">
                <label for="filterStatus" class="form-label visually-hidden">Filter by Status</label>
                <select id="filterStatus" class="form-select rounded-pill shadow-sm">
                    <option value="">All Statuses</option>
                    <option value="active">Active</option>
                    <option value="suspended">Suspended</option>
                    <option value="inactive">Inactive</option>
                </select>
            </div>
            <div class="col-md-2 text-end">
                <button class="btn btn-primary rounded-pill shadow-sm w-100" data-bs-toggle="modal"
                    data-bs-target="#addUserModal">
                    <i class="fas fa-plus-circle me-1"></i> Add User
                </button>
            </div>
        </div>


        <div class="row">
            <div class="col-12 ">
                <!---Success Message--->

                <?php if ($_GET['msg']) { ?>


                <div class="alert alert-primary alert-dismissible fade show" role="alert">
                    <strong>Well Done!</strong>
                    <?php echo htmlentities($_GET['msg']); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>

                </div>

                <?php } ?>
                <!---Error Message--->
                <?php if ($_GET['error']) { ?>



                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Oh snap!</strong>
                    <?php echo htmlentities($_GET['error']); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>

                </div>


                <?php } ?>
            </div>
        </div>



        <div class="table-responsive">
            <table class="table table-hover table-bordered align-middle rounded-3 overflow-hidden">
                <thead class="table-light">
                    <tr>
                        <th scope="col">User</th>
                        <th scope="col">Type & Status</th>
                        <th scope="col">Contact</th>
                        <th scope="col">Personal Info</th>
                        <th scope="col">Last Login</th>
                        <th scope="col">Joined</th>
                        <th scope="col">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($users)): ?>
                    <?php foreach ($users as $user): ?>
                    <tr>
                        <td>
                            <img src="<?= htmlspecialchars($upload_base_path . ($user['profile_image'] ?: 'default-avatar.png')) ?>"
                                alt="Profile" class="rounded-circle me-2" width="45" height="45"
                                style="object-fit: cover; cursor: pointer;" data-bs-toggle="modal"
                                data-bs-target="#profileModal<?= $user['id'] ?>"
                                onerror="this.onerror=null;this.src='<?= htmlspecialchars($upload_base_path . 'default-avatar.png') ?>';">
                            <strong class="text-dark">
                                <?= htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) ?>
                            </strong><br>
                            <small class="text-muted"><i class="fas fa-user me-1"></i>
                                <?= htmlspecialchars(ucfirst($user['user_type'])) ?>
                            </small>
                        </td>
                        <td>
                            <strong>Status:</strong>
                            <span
                                class="badge bg-<?= $user['status'] === 'active' ? 'success' : ($user['status'] === 'suspended' ? 'warning text-dark' : 'secondary') ?> py-1 px-2">
                                <?= ucfirst($user['status']) ?>
                            </span><br>
                            <strong>Verified:</strong>
                            <?php if ($user['is_verified']): ?>
                            <span class="badge bg-success py-1 px-2"><i class="fas fa-check-circle me-1"></i>Yes</span>
                            <?php else: ?>
                            <span class="badge bg-danger py-1 px-2"><i class="fas fa-times-circle me-1"></i>No</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <i class="fas fa-envelope me-1"></i>
                            <?= htmlspecialchars($user['email']) ?><br>
                            <i class="fas fa-phone me-1"></i>
                            <?= htmlspecialchars($user['phone'] ?: 'N/A') ?><br>
                            <small class="text-muted">ID:
                                <?= htmlspecialchars($user['national_id'] ?: 'N/A') ?>
                            </small>
                        </td>
                        <td>
                            <strong>DOB:</strong>
                            <?= $user['date_of_birth'] ? date('M d, Y', strtotime($user['date_of_birth'])) : 'N/A' ?><br>
                            <strong>Gender:</strong>
                            <?= htmlspecialchars($user['gender'] ?: 'N/A') ?><br>
                            <strong>Location:</strong>
                            <?= htmlspecialchars(implode(', ', array_filter([$user['address'], $user['city'], $user['country']]))) ?: 'N/A' ?>
                        </td>
                        <td>
                            <?= $user['last_login'] ? date('M d, Y H:i', strtotime($user['last_login'])) : 'Never' ?>
                        </td>
                        <td>
                            <?= date('M d, Y', strtotime($user['created_at'])) ?>
                        </td>

                        <td>
                            <div class="dropdown">
                                <button class="btn btn-sm btn-outline-primary dropdown-toggle rounded-pill"
                                    type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    Actions
                                </button>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="user-details.php?id=<?= $user['id'] ?>"><i
                                                class="fas fa-eye me-1"></i> View Details</a></li>
                                    <?php if ($user['status'] === 'suspended'): ?>
                                    <li><a class="dropdown-item text-success" href="#"
                                            onclick="updateUserStatus(<?= $user['id'] ?>, 'active')"><i
                                                class="fas fa-play me-1"></i> Unsuspend</a></li>
                                    <?php elseif ($user['status'] === 'active'): ?>
                                    <li><a class="dropdown-item text-warning" href="#"
                                            onclick="updateUserStatus(<?= $user['id'] ?>, 'suspended')"><i
                                                class="fas fa-pause me-1"></i> Suspend</a></li>
                                    <?php endif; ?>
                                    <?php if ($user['status'] !== 'inactive'): ?>
                                    <li><a class="dropdown-item text-danger" href="#"
                                            onclick="updateUserStatus(<?= $user['id'] ?>, 'inactive')"><i
                                                class="fas fa-ban me-1"></i> Deactivate</a></li>
                                    <?php else: ?>
                                    <li><a class="dropdown-item text-success" href="#"
                                            onclick="updateUserStatus(<?= $user['id'] ?>, 'active')"><i
                                                class="fas fa-play me-1"></i> Reactivate</a></li>
                                    <?php endif; ?>
                                    <li>
                                        <a class="dropdown-item text-danger" href="#"
                                            onclick="deleteUser(<?= $user['id'] ?>, '<?= htmlspecialchars($user['first_name'] . ' ' . $user['last_name'], ENT_QUOTES) ?>')">
                                            <i class="fas fa-trash me-1"></i> Delete User
                                        </a>
                                    </li>

                                    <li>
                                        <a class="dropdown-item text-info" href="#" onclick="<?= $user['is_verified']
                                            ? "confirmUnverifyEmail('" . htmlspecialchars($user['email'], ENT_QUOTES) . "')"
                                            : "verifyEmail('" . htmlspecialchars($user['email'], ENT_QUOTES) . "')" ?>">
                                            <i class="fas fa-envelope-open-text me-1"></i>
                                            <?= $user['is_verified'] ? 'Unverify Email' : 'Verify Email' ?>
                                        </a>
                                    </li>
                                    <li><a class="dropdown-item" href="#"
                                            onclick="sendMessage('<?= htmlspecialchars($user['email'], ENT_QUOTES) ?>')"><i
                                                class="fas fa-paper-plane me-1"></i> Send Message</a></li>
                                </ul>
                            </div>
                        </td>
                    </tr>
                    <div class="modal fade" id="profileModal<?= $user['id'] ?>" tabindex="-1"
                        aria-labelledby="profileModalLabel<?= $user['id'] ?>" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered modal-lg">
                            <div class="modal-content bg-dark">
                                <div class="modal-header border-0">
                                    <h5 class="modal-title text-white" id="profileModalLabel<?= $user['id'] ?>">Profile
                                        Image</h5>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                                </div>
                                <div class="modal-body text-center">
                                    <img src="<?= htmlspecialchars($upload_base_path . ($user['profile_image'] ?: 'default-avatar.png')) ?>"
                                        class="img-fluid rounded" alt="Full-size Profile Image"
                                        onerror="this.onerror=null;this.src='<?= htmlspecialchars($upload_base_path . 'default-avatar.png') ?>';">
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    <?php else: ?>
                    <tr>
                        <td colspan="7" class="text-center py-4">No users found.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php if ($totalPages > 1): ?>
        <nav class="mt-4">
            <ul class="pagination justify-content-center">
                <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
                    <a class="page-link rounded-pill" href="?page=<?= $page - 1 ?>" aria-label="Previous">
                        &laquo; Previous
                    </a>
                </li>
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <li class="page-item <?= $i == $page ? 'active' : '' ?>">
                    <a class="page-link rounded-pill" href="?page=<?= $i ?>">
                        <?= $i ?>
                    </a>
                </li>
                <?php endfor; ?>
                <li class="page-item <?= $page >= $totalPages ? 'disabled' : '' ?>">
                    <a class="page-link rounded-pill" href="?page=<?= $page + 1 ?>" aria-label="Next">
                        Next &raquo;
                    </a>
                </li>
            </ul>
        </nav>
        <?php endif; ?>
    </div>
    <div class="modal fade" id="addUserModal" tabindex="-1" aria-labelledby="addUserModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <form method="POST" action="add-user.php" enctype="multipart/form-data" class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addUserModalLabel">Add New User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body row g-3">
                    <div class="col-md-6">
                        <label for="first_name" class="form-label">First Name</label>
                        <input type="text" name="first_name" id="first_name" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label for="last_name" class="form-label">Last Name</label>
                        <input type="text" name="last_name" id="last_name" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" name="email" id="email" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label for="phone" class="form-label">Phone</label>
                        <input type="text" name="phone" id="phone" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" name="password_hash" id="password" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label for="user_type" class="form-label">User Type</label>
                        <select name="user_type" id="user_type" class="form-select" required>
                            <option value="">Select Type</option>
                            <option value="admin">Admin</option>
                            <option value="tutor">Tutor</option>
                            <option value="student">Student</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="status" class="form-label">Status</label>
                        <select name="status" id="status" class="form-select">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                            <option value="suspended">Suspended</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="profile_image" class="form-label">Profile Image</label>
                        <input type="file" name="profile_image" id="profile_image" class="form-control"
                            accept="image/*">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-success rounded-pill px-4"><i class="fas fa-save me-1"></i>
                        Save User</button>
                    <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal"><i
                            class="fas fa-times-circle me-1"></i> Cancel</button>
                </div>
            </form>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function updateUserStatus(userId, newStatus) {
            const actionText = {
                'inactive': 'Deactivate',
                'suspended': 'Suspend',
                'active': 'Activate', // For reactivating from suspended/inactive
            };
            Swal.fire({
                title: `Are you sure you want to ${actionText[newStatus] || 'update'} this user?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, proceed',
                cancelButtonText: 'Cancel',
                confirmButtonColor: '#0d6efd',
                cancelButtonColor: '#dc3545'
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch('../api/update_user_status.php', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ user_id: userId, status: newStatus })
                    })
                        .then(res => res.json())
                        .then(data => {
                            if (data.success) {
                                Swal.fire('Success', data.message, 'success').then(() => {
                                    location.reload(); // Reload page to reflect changes
                                });
                            } else {
                                Swal.fire('Error', data.message || 'Failed to update user status.', 'error');
                            }
                        })
                        .catch(() => {
                            Swal.fire('Error', 'Network error. Please try again.', 'error');
                        });
                }
            });
        }



        function verifyEmail(email) {
            Swal.fire({
                title: `Verify email for ${email}?`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#0d6efd',
                cancelButtonColor: '#aaa',
                confirmButtonText: 'Verify Email'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = "verify_email.php?email=" + encodeURIComponent(email);
                }
            });
        }



        function confirmUnverifyEmail(email) {
            Swal.fire({
                title: `Unverify email for ${email}?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#aaa',
                confirmButtonText: 'Unverify Email'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = "unverify_email.php?email=" + encodeURIComponent(email);
                }
            });
        }


        function sendMessage(email) {
            Swal.fire({
                title: `Send message to ${email}`,
                input: 'textarea',
                inputLabel: 'Your Message',
                inputPlaceholder: 'Type your message here...',
                showCancelButton: true,
                inputValidator: (value) => {
                    if (!value) {
                        return 'You need to write something!';
                    }
                },
                confirmButtonColor: '#0d6efd',
                cancelButtonColor: '#6c757d'
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch('../api/send_message.php', { // Assuming send_message.php handles sending messages
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ email, message: result.value })
                    })
                        .then(res => res.json())
                        .then(data => {
                            if (data.success) {
                                Swal.fire('Sent!', data.message, 'success');
                            } else {
                                Swal.fire('Error', data.message || 'Failed to send', 'error');
                            }
                        })
                        .catch(() => {
                            Swal.fire('Error', 'Network error. Please try again.', 'error');
                        });
                }
            });
        }
        document.addEventListener('DOMContentLoaded', () => {
            const searchInput = document.getElementById('userSearch');
            const userTypeFilter = document.getElementById('filterUserType');
            const statusFilter = document.getElementById('filterStatus');
            const tableRows = document.querySelectorAll('table tbody tr');
            function filterUsers() {
                const search = searchInput.value.toLowerCase();
                const type = userTypeFilter.value.toLowerCase();
                const status = statusFilter.value.toLowerCase();
                tableRows.forEach(row => {
                    if (row.querySelector('td[colspan="7"]')) {
                        row.style.display = 'none'; // Always hide this if filtering
                        return;
                    }
                    const name = row.querySelector('td:nth-child(1) strong').textContent.toLowerCase();
                    const userType = row.querySelector('td:nth-child(1) small').textContent.toLowerCase();
                    const userStatus = row.querySelector('td:nth-child(2) .badge').textContent.toLowerCase();
                    const email = row.querySelector('td:nth-child(3)').textContent.toLowerCase(); // Includes phone and ID
                    const matchesSearch = name.includes(search) || email.includes(search);
                    const matchesType = !type || userType.includes(type);
                    const matchesStatus = !status || userStatus.includes(status);
                    if (matchesSearch && matchesType && matchesStatus) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                });
                const visibleRows = Array.from(tableRows).filter(row => row.style.display !== 'none' && !row.querySelector('td[colspan="7"]'));
                const noUsersMessageRow = document.querySelector('table tbody tr td[colspan="7"]');
                if (noUsersMessageRow) {
                    if (visibleRows.length === 0) {
                        noUsersMessageRow.parentNode.style.display = ''; // Show the parent row
                    } else {
                        noUsersMessageRow.parentNode.style.display = 'none'; // Hide the parent row
                    }
                }
            }
            searchInput.addEventListener('input', filterUsers);
            userTypeFilter.addEventListener('change', filterUsers);
            statusFilter.addEventListener('change', filterUsers);
            filterUsers();
        });

        function deleteUser(userId, userName) {
            Swal.fire({
                title: `Are you sure you want to delete ${userName}?`,
                text: "This action cannot be undone!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, delete!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch(`delete_user.php?id=${userId}`, {
                        method: 'GET'
                    })
                        .then(response => response.json())
                        .then(data => {
                            Swal.fire({
                                icon: data.status,
                                title: data.status === 'success' ? 'Deleted!' : 'Error!',
                                text: data.message,
                                timer: 2000,
                                showConfirmButton: false
                            }).then(() => {
                                if (data.status === 'success') {
                                    // Optionally remove the row from the table without reload
                                    document.getElementById('user-row-' + userId)?.remove();
                                }
                            });
                        })
                        .catch(err => {
                            Swal.fire('Error', 'Something went wrong!', 'error');
                        });
                }
            });
        }
    </script>



    <?php require 'footer.php'; ?>
</div>