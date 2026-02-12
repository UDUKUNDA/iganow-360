<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
}
$firstName = $_SESSION['first_name'] ?? 'Student';
$lastName = $_SESSION['last_name'] ?? '';
$email = $_SESSION['email'] ?? 'student@example.com';
$profileImage = $_SESSION['profile_image'] ?? '../uploads/default-avatar.png';
$user_id = $_SESSION['user_id'];
require '../config/database.php';
$db = new Database();
$conn = $db->getConnection();
// Fetch user info from `users` table
$stmt = $conn->prepare("SELECT first_name, last_name, profile_image FROM users WHERE id = :id");
$stmt->execute([':id' => $user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

// Fallback profile image if none exists
$profileImage = $user && !empty($user['profile_image']) ? $user['profile_image'] : 'default-avatar.png';
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <link rel="stylesheet" href="assets/vendor/bootstrap/css/bootstrap.min.css" />
    <link href="assets/vendor/fonts/circular-std/style.css" rel="stylesheet" />
    <link rel="stylesheet" href="assets/libs/css/style.css" />
    <link rel="stylesheet" href="assets/vendor/fonts/fontawesome/css/fontawesome-all.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <!-- <link href="../img/iconiganow.png" rel="icon"> -->
    <link href="../img/iconiganow.png" rel="icon">
    <title>IgaNow Student Dashboard</title>
</head>

<body>
    <div class="dashboard-main-wrapper">
        <div class="dashboard-header">
            <nav class="navbar navbar-expand-lg bg-white fixed-top">
                <a class="navbar-brand" href="student-dashboard.php"><img src="../img/gblogo.png" style="width: 10rem;" alt=""></a>
                <button class="navbar-toggler" type="button" data-toggle="collapse"
                    data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
                    aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav ml-auto navbar-right-top">

                        <li class="nav-item dropdown nav-user">
                            <a class="nav-link nav-user-img" href="#" id="navbarDropdownMenuLink2"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <?php
                                $profileImage = !empty($profileImage) ? $profileImage : 'default-avatar.png';
                                ?>
                                <img src="../uploads/<?php echo htmlspecialchars($profileImage); ?>"
                                    alt="User"
                                    class="user-avatar-md rounded-circle"
                                    onerror="this.onerror=null; this.src='../uploads/default-avatar.png';" />

                            </a>
                            <div class="dropdown-menu dropdown-menu-right nav-user-dropdown"
                                aria-labelledby="navbarDropdownMenuLink2">
                                <div class="nav-user-info">
                                    <h5 class="mb-0 text-white nav-user-name">
                                        <?php echo htmlspecialchars($firstName . ' ' . $lastName); ?>
                                    </h5>
                                    <span class="status"></span><span
                                        class="ml-2"><?php echo htmlspecialchars($email); ?></span>
                                </div>
                                <a class="dropdown-item" href="profile.php"><i class="fas fa-user mr-2"></i>Account</a>
                                <!-- <a class="dropdown-item" href="#"><i class="fas fa-cog mr-2"></i>Settings</a> -->
                                <a class="dropdown-item" href="#" onclick="confirmLogout()"><i
                                        class="fas fa-power-off mr-2"></i>Logout</a>
                            </div>
                        </li>
                    </ul>
                </div>
            </nav>
        </div>
        <div class="nav-left-sidebar sidebar-dark">
            <div class="menu-list">
                <nav class="navbar navbar-expand-lg navbar-light">
                    <!-- <a class="d-xl-none d-lg-none" href="#">Student Dashboard</a> -->
                    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav"
                        aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                    </button>

                    <div class="collapse navbar-collapse" id="navbarNav">
                        <ul class="navbar-nav flex-column">
                            <li class="nav-divider">Welcome, <?php echo htmlspecialchars($firstName); ?></li>
                            <li class="nav-item">
                                <a class="nav-link active_dashb <?php echo ($activePage == 'dashboard') ? 'active' : ''; ?>"
                                    href="student-dashboard.php">
                                    🏠 Dashboard
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link active_find <?php echo ($activePage == 'search-tutors') ? 'active' : ''; ?>"
                                    href="find-tutors.php">
                                    🔍 Find Tutors
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link active_my <?php echo ($activePage == 'payments') ? 'active' : ''; ?>"
                                    href="my-sessions.php">
                                    <i class="fa fa-book"></i> My Sessions
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link active_make <?php echo ($activePage == 'payments') ? 'active' : ''; ?>"
                                    href="payment-history.php">
                                    💳 Make Payments
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link active_attend <?php echo ($activePage == 'attend-sessions') ? 'active' : ''; ?>"
                                    href="attend-sessions.php">
                                    🎓 Attend Sessions
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link active_messag <?php echo ($activePage == 'messages') ? 'active' : ''; ?>"
                                    href="student-messages.php">
                                    💬 Messages
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="#" onclick="confirmLogout()" class="nav-link text-danger">
                                    🚪 Logout
                                </a>
                            </li>
                        </ul>
                    </div>
                </nav>
            </div>
        </div>
        <script>
            function confirmLogout() {
                Swal.fire({
                    title: 'Are you sure?',
                    text: "You will be logged out!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Yes, logout'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = 'logout.php';
                    }
                });
            }
        </script>