<?php
// require 'header.php';
require_once 'config/config.php';
require_once 'config/database.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid tutor ID.");
}

$tutorId = intval($_GET['id']);
$database = new Database();
$db = $database->getConnection();

// Fetch tutor basic info
$tutorStmt = $db->prepare("SELECT * FROM users WHERE id = :id AND user_type = 'tutor'");
$tutorStmt->execute([':id' => $tutorId]);
$tutor = $tutorStmt->fetch(PDO::FETCH_ASSOC);

if (!$tutor) {
    die("Tutor not found.");
}

// Fetch tutor profile details
$profileStmt = $db->prepare("SELECT * FROM tutor_profiles WHERE user_id = :id");
$profileStmt->execute([':id' => $tutorId]);
$profile = $profileStmt->fetch(PDO::FETCH_ASSOC);

// Fetch tutor subjects
$subjectsStmt = $db->prepare("
    SELECT s.name AS subject_name, sc.name AS category_name, ts.proficiency_level
    FROM tutor_subjects ts
    JOIN subjects s ON ts.subject_id = s.id
    JOIN subject_categories sc ON s.category_id = sc.id
    WHERE ts.tutor_id = :tutor_id
");
$subjectsStmt->execute([':tutor_id' => $profile['id'] ?? 0]);
$subjects = $subjectsStmt->fetchAll(PDO::FETCH_ASSOC);

// The formatCurrency() function is now expected to be in config.php.
// So, we don't need to declare it again here.

// Helper function to check if a user is logged in
// function isLoggedIn() {
//     return false;
// }
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>IgaNow - Find Your Perfect Tutor in Rwanda</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <link href="img/iconiganow.png" rel="icon">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;600&family=Nunito:wght@600;700;800&display=swap"
        rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="lib/animate/animate.min.css" rel="stylesheet">
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        .profile-header {
            background-color: #f8f9fa;
            border-bottom: 1px solid #e9ecef;
        }

        .profile-img-container {
            position: relative;
            width: 150px;
            height: 150px;
            border-radius: 50%;
            overflow: hidden;
            border: 4px solid #fff;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .profile-img-container img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .verified-badge {
            position: absolute;
            bottom: 5px;
            right: 5px;
            background-color: #28a745;
            color: white;
            border-radius: 50%;
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            border: 2px solid white;
        }

        .rate-card {
            background-color: #fff;
            border-radius: 1rem;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08);
        }

        .list-group-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
    </style>
    
</head>

<body>
    <div id="spinner"
        class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
        <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
            <span class="sr-only">IgaNow</span>
        </div>
    </div>
<div id="whatsapp-float" title="Chat with us on WhatsApp 📱">
    <a href="https://wa.me/250738697377" target="_blank">
        <img src="https://img.icons8.com/color/24/000000/whatsapp--v1.png" alt="WhatsApp">
        <span class="wa-text">Text Us</span>
    </a>
</div>

<style>
    #whatsapp-float {
        position: fixed;
        top: 80px;
        right: 0px; /* Flush to the right side */
        z-index: 1000;
        background-color: #25D366;
        color: white;
        border-radius: 20px 0 0 20px; /* Rounded only on the left side */
        padding: 6px 10px;
        box-shadow: -2px 2px 8px rgba(0, 0, 0, 0.15);
        font-size: 14px;
        font-weight: 500;
        transition: transform 0.3s ease;
    }

    #whatsapp-float:hover {
        transform: scale(1.05);
        cursor: pointer;
    }

    #whatsapp-float img {
        vertical-align: middle;
        margin-right: 6px;
    }

    #whatsapp-float a {
        color: white;
        text-decoration: none;
        display: flex;
        align-items: center;
    }

    .wa-text {
        display: inline-block;
    }
</style>

<script>
  const waBtn = document.getElementById('whatsapp-float');
  const tooltip = document.getElementById('wa-tooltip');

  waBtn.addEventListener('mouseenter', () => {
    tooltip.style.display = 'block';
  });

  waBtn.addEventListener('mouseleave', () => {
    tooltip.style.display = 'none';
  });
</script>

    <nav class="navbar navbar-expand-lg bg-white navbar-light shadow sticky-top p-0">
        <a href="index.php" class="navbar-brand d-flex align-items-center px-4 px-lg-5">
            <img src="img/gblogo.png" style="width: 10rem;" alt="">
        </a>
        <button type="button" class="navbar-toggler me-4" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarCollapse">
            <div class="navbar-nav ms-auto p-4 p-lg-0">
                <a href="index.php" class="nav-item nav-link">Home</a>
                <a href="find-tutors.php" class="nav-item nav-link active">Find Tutors</a>
                <a href="become-tutor.php" class="nav-item nav-link">Become a tutor</a>
                <a href="how-it-works.php" class="nav-item nav-link">How it works</a>
                <a href="about-us.php" class="nav-item nav-link">About Us</a>
            </div>
            <ul class="navbar-nav d-flex align-items-center ms-lg-3">
                <li class="nav-item">
                    <a class="nav-link" href="login.php"><button
                            class="btn btn-outline-primary rounded-3">Login</button></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="register.php"><button class="btn btn-outline-primary rounded-3">Sign
                            Up</button></a>
                </li>
            </ul>
        </div>
    </nav>

    <div class="container py-5">
        <div class="row">
            <div class="col-lg-4 mb-4">
                <div class="card shadow-sm h-100">
                    <div class="card-body text-center d-flex flex-column align-items-center">
                        <?php
                        $profileImage = !empty($tutor['profile_image']) && file_exists("uploads/" . $tutor['profile_image'])
                            ? "uploads/" . htmlspecialchars($tutor['profile_image'])
                            : "https://via.placeholder.com/300x180?text=No+Image";
                        ?>
                        <div class="profile-img-container mb-3">
                            <img src="<?= $profileImage ?>" alt="Profile Picture">
                            <?php if ($tutor['is_verified'] == 1): ?>
                                <span class="verified-badge"><i class="fas fa-check"></i></span>
                            <?php endif; ?>
                        </div>
                        <h4 class="fw-bold mb-1">
                            <?= htmlspecialchars($tutor['first_name'] . ' ' . $tutor['last_name']) ?></h4>
                        <p class="text-muted mb-2">
                            <i class="fas fa-map-marker-alt me-1"></i>
                            <?= 
                            htmlspecialchars($profile['location'] ?? 'N/A') 
                            ?>
                        </p>
                        <div class="d-flex align-items-center mb-3">
                            <div class="rating me-2 text-warning">
                                <?php
                                $rating = $profile['average_rating'] ?? 0;
                                for ($i = 1; $i <= 5; $i++): ?>
                                    <i class="fas fa-star <?= $i <= $rating ? '' : 'text-muted'; ?>"></i>
                                <?php endfor; ?>
                            </div>
                            <small class="text-muted">
                                <?= number_format($rating, 1) ?> <?= $profile['total_sessions'] ?? 0 ?> 
                            </small>
                        </div>
                        <p class="text-muted small mb-3">
                            <?= htmlspecialchars($profile['bio'] ?? 'N/A') ?>
                        </p>

                        <div class="d-grid mt-auto w-100">
                            <?php if (isLoggedIn()): ?>
                                <button class="btn btn-primary btn-lg"><i class="fas fa-calendar-plus me-2"></i>Book
                                    Session</button>
                            <?php else: ?>
                                <a href="login.php" class="btn btn-primary btn-lg"><i
                                        class="fas fa-sign-in-alt me-2"></i>Sign in to Book</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="card shadow-sm mb-4 rate-card">
                    <div class="card-body">
                        <h5 class="card-title fw-bold">Rates</h5>
                        <div class="row">
                            <?php if ($profile['hourly_rate'] > 0): ?>
                                <div class="col-md-6 mb-3">
                                    <div class="p-3 border rounded">
                                        <h6 class="text-primary mb-1">Hourly Rate</h6>
                                        <h4 class="fw-bold"><?= formatCurrency($profile['hourly_rate']) ?></h4>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <?php if ($profile['month_rate'] > 0): ?>
                                <div class="col-md-6 mb-3">
                                    <div class="p-3 border rounded">
                                        <h6 class="text-primary mb-1">Monthly Rate</h6>
                                        <h4 class="fw-bold"><?= formatCurrency($profile['month_rate']) ?></h4>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <?php if ($profile['hourly_rate'] <= 0 && $profile['month_rate'] <= 0): ?>
                                <div class="col-12">
                                    <p class="text-muted">No rates provided.</p>
                                </div>
                            <?php endif; ?>
                        </div>

                    </div>
                </div>

                <div class="card shadow-sm mb-4">
                    <div class="card-body">
                        <h5 class="card-title fw-bold mb-3">Subjects</h5>
                        <?php if ($subjects): ?>
                            <ul class="list-group list-group-flush">
                                <?php foreach ($subjects as $sub): ?>
                                    <li class="list-group-item">
                                        <span><?= htmlspecialchars($sub['subject_name']) ?> <small
                                                class="text-muted">(<?= htmlspecialchars($sub['category_name']) ?>)</small></span>
                                        <span
                                            class="badge bg-primary rounded-pill"><?= htmlspecialchars($sub['proficiency_level']) ?></span>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php else: ?>
                            <p class="text-muted">No subjects assigned.</p>
                        <?php endif; ?>
                    </div>
                </div>
                
                
                
                <?php if (!empty($profile['other_subject'])): ?>
<div class="card shadow-sm mb-4">
    <div class="card-body">
        <h5 class="card-title fw-bold mb-3">Other Subjects</h5>
        <ul class="list-group list-group-flush">
            <li class="list-group-item">
                <span><?= htmlspecialchars($profile['other_subject']) ?></span>
                <span class="badge bg-primary rounded-pill">Other subject</span>
            </li>
        </ul>
    </div>
</div>
<?php endif; ?>



                <div class="card shadow-sm mb-4">
                    <div class="card-body">
                        <h5 class="card-title fw-bold mb-3">Additional Information</h5>
                        <p class="mb-2"><strong>Experience:</strong>
                            <?= htmlspecialchars($profile['experience_years'] ?? 'N/A') ?> years</p>
                        <p class="mb-2"><strong>Education:</strong>
                            <?= htmlspecialchars($profile['education_level'] ?? 'N/A') ?></p>
                        <p class="mb-2"><strong>Location:</strong>
                            <?= htmlspecialchars($profile['location'] ?? 'N/A') ?></p>
                        <p class="mb-2"><strong>Response Rate:</strong>
                            <?= htmlspecialchars($profile['response_rate'] ?? 'N/A') ?>%</p>
                        <p class="mb-0"><strong>Status:</strong>
                            <?php if ($tutor['status'] == 'active'): ?>
                                <span class="text-success fw-bold">Available Now</span>
                            <?php else: ?>
                                <span class="text-danger fw-bold">Offline</span>
                            <?php endif; ?>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php
    require_once 'web-footer.php';
    ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</body>

</html>