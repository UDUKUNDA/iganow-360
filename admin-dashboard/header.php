<?php
session_start();
// Fallback values for testing
$firstName = $_SESSION['first_name'] ?? 'Admin';
$lastName = $_SESSION['last_name'] ?? '';
$email = $_SESSION['email'] ?? 'admin@iganow.rw';
$profileImage = $_SESSION['profile_image'] ?? '../uploads/default-avatar.png';
// $imageSrc = '../uploads/' . htmlspecialchars($profileImage);
if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
}

?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="stylesheet" href="assets/vendor/bootstrap/css/bootstrap.min.css">
    <link href="assets/vendor/fonts/circular-std/style.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/libs/css/style.css">
    <link rel="stylesheet" href="assets/vendor/fonts/fontawesome/css/fontawesome-all.css">
    <link rel="stylesheet" href="assets/vendor/charts/chartist-bundle/chartist.css">
    <link rel="stylesheet" href="assets/vendor/charts/morris-bundle/morris.css">
    <link rel="stylesheet" href="assets/vendor/fonts/material-design-iconic-font/css/materialdesignicons.min.css">
    <link rel="stylesheet" href="assets/vendor/charts/c3charts/c3.css">
    <link rel="stylesheet" href="assets/vendor/fonts/flag-icon-css/flag-icon.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../img/iconiganow.png" rel="icon">


    <title>IgaNow Admin Dashboard</title>
</head>

<body>
    <div class="dashboard-main-wrapper">

        <!-- Top navbar -->
        <div class="dashboard-header">
            <nav class="navbar navbar-expand-lg bg-white fixed-top">
                <a class="navbar-brand" href="admin-dashboard.php"><img src="../img/gblogo.png" style="width: 10rem;" alt=""></a>
                <button class="navbar-toggler" type="button" data-toggle="collapse"
                    data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
                    aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse " id="navbarSupportedContent">
                    <ul class="navbar-nav ml-auto navbar-right-top">
                        <!-- Notification -->
                        <li class="nav-item dropdown notification">
                            <a class="nav-link nav-icons" href="#" id="navbarDropdownMenuLink1" data-toggle="dropdown"
                                aria-haspopup="true" aria-expanded="false"><i class="fas fa-fw fa-bell"></i> <span
                                    class="indicator"></span></a>
                            <ul class="dropdown-menu dropdown-menu-right notification-dropdown">
                                <li>
                                    <div class="notification-title"> Notification</div>
                                    <!-- <div class="notification-list"> -->
                                        <!-- <div class="list-group"> -->
                                            <!-- <a href="#" class="list-group-item list-group-item-action active"> -->
                                                <!-- <div class="notification-info"> -->
                                                    <!-- <div class="notification-list-user-img">
                                                        <img src="assets/images/avatar-2.jpg" alt=""
                                                            class="user-avatar-md rounded-circle">
                                                    </div> -->
                                                    <!-- <div class="notification-list-user-block"> -->
                                                        <!-- <span class="notification-list-user-name">Jeremy -->
                                                            <!-- Rakestraw</span> -->
                                                        <!-- accepted your invitation to join the team. -->
                                                        <!-- <div class="notification-date">2 min ago</div> -->
                                                    <!-- </div> -->
                                                <!-- </div> -->
                                            <!-- </a> -->
                                        <!-- </div> -->
                                    <!-- </div> -->
                                </li>
                                <li>
                                    <div class="list-footer"> <a href="admin-messages.php">View all notifications</a></div>
                                </li>
                            </ul>
                        </li>

                        <!-- User dropdown -->
                        <li class="nav-item dropdown nav-user">


                            <a class="nav-link nav-user-img" href="#" id="navbarDropdownMenuLink2"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <img src="../uploads/<?php echo htmlspecialchars($profileImage); ?>" alt="Admin"
                                    class="user-avatar-md rounded-circle">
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
                                <a class="dropdown-item" href="platform-settings.php"><i class="fas fa-cog mr-2"></i>Setting</a>
                                <a class="dropdown-item" href="#" onclick="confirmLogout()"><i
                                        class="fas fa-power-off mr-2"></i>Logout</a>
                            </div>
                        </li>
                    </ul>
                </div>
            </nav>
        </div>


        <!-- Sidebar -->
        <div class="nav-left-sidebar sidebar-dark">
            <div class="menu-list">
                <nav class="navbar navbar-expand-lg navbar-light">
                    <!-- <a class="d-xl-none d-lg-none" href="#">Dashboard</a> -->
                    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav"
                        aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="navbarNav">
                        <ul class="navbar-nav flex-column">
                            <li class="nav-divider">Welcome, <?php echo htmlspecialchars($firstName); ?></li>
                            <li class="nav-item">
                                <a class="nav-link active_dash" href="admin-dashboard.php"><i
                                        class="fas fa-tachometer-alt"></i>
                                    Dashboard</a>
                            </li>
                            <li class="nav-item ">
                                <a class="nav-link active_users" href="manage-users.php"><i class="fas fa-users"></i>
                                    Manage
                                    Users</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link active_sessions" href="manage-sessions.php"><i
                                        class="fas fa-calendar-alt"></i>
                                    Manage Sessions</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link active_subjects" href="manage-subjects.php"><i
                                        class="fas fa-book"></i> Manage
                                    Subjects</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link active_tutor_subjects" href="tutor-subject.php"><i
                                        class="fas fa-user-plus"></i> Manage Tutot
                                    Subjects</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link active_message" href="admin-messages.php"><i class="fas fa-sms"></i>
                                    Messages
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link active_payment" href="payment.php">
                                    <i class="fas fa-credit-card"></i> Payment
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link active_transaction" href="transactions.php">
                                    <i class="fas fa-exchange-alt"></i> Transactions
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link active_reports" href="financial-reports.php"><i class="fas fa-chart-line me-2"></i>
                                    Financial Reports</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link active_withdraw" href="withdraw.php"><i class="fas fa-wallet me-2"></i>
                                    Withdraw</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link active_about" href="about-us.php"><i class="fas fa-wallet me-2"></i>
                                    About Us</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link active_settings" href="platform-settings.php"><i
                                        class="fas fa-cogs"></i> Platform
                                    Settings</a>
                            </li>
                            
                             <li class="nav-item">
                                <a class="nav-link active_settings" href="admin_scholarships.php"><i
                                        class="fas fa-exchange-alt"></i> Scholarships</a>
                            </li>

                            <li class="nav-item">
                                <a href="#" onclick="confirmLogout()" class="nav-link text-danger">
                                    <i class="fas fa-sign-out-alt"></i> Logout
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