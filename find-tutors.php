<?php
// require 'header.php';
require_once 'config/config.php';
require_once 'config/database.php';

$database = new Database();
$db = $database->getConnection();

// Function to get all unique sectors from the database
function getSectors($db) {
    $query = "SELECT DISTINCT sector FROM tutor_profiles WHERE sector IS NOT NULL AND sector != '' ORDER BY sector";
    $stmt = $db->prepare($query);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Get search parameters
$subject = $_GET['subject'] ?? '';
$location = $_GET['location'] ?? '';
$sector = $_GET['sector'] ?? ''; // Added sector filter
$min_price = $_GET['min_price'] ?? '';
$max_price = $_GET['max_price'] ?? '';
$rating = $_GET['rating'] ?? '';
$session_type = $_GET['session_type'] ?? '';
$availability = $_GET['availability'] ?? '';

// Build search query
$where_conditions = ["u.user_type = 'tutor'", "u.is_verified = 1", "tp.verification_status = 'approved'"];
$params = [];

if ($subject) {
    $where_conditions[] = "s.name LIKE ?";
    $params[] = "%$subject%";
}

if ($location) {
    $where_conditions[] = "tp.location LIKE ?";
    $params[] = "%$location%";
}

// Added condition for sector
if ($sector) {
    $where_conditions[] = "tp.sector LIKE ?";
    $params[] = "%$sector%";
}

if ($min_price) {
    $where_conditions[] = "tp.hourly_rate >= ?";
    $params[] = $min_price;
}

if ($max_price) {
    $where_conditions[] = "tp.hourly_rate <= ?";
    $params[] = $max_price;
}

if ($rating) {
    $where_conditions[] = "tp.average_rating >= ?";
    $params[] = $rating;
}

$where_clause = implode(' AND ', $where_conditions);

$query = "SELECT DISTINCT u.id, u.first_name, u.last_name, u.profile_image, 
                    tp.hourly_rate,tp.month_rate, tp.average_rating, tp.total_sessions, tp.bio, tp.location,
                    tp.response_rate, tp.availability_status, u.is_verified,
                    GROUP_CONCAT(DISTINCT sub.name) as subjects
             FROM users u 
             JOIN tutor_profiles tp ON u.id = tp.user_id 
             LEFT JOIN tutor_subjects ts ON tp.id = ts.tutor_id
             LEFT JOIN subjects sub ON ts.subject_id = sub.id
             LEFT JOIN subjects s ON ts.subject_id = s.id
             WHERE $where_clause AND u.is_verified = 1
             GROUP BY u.id
             ORDER BY tp.average_rating DESC, tp.total_sessions DESC";

$tutors_stmt = $db->prepare($query);
$tutors_stmt->execute($params);
$tutors = $tutors_stmt->fetchAll(PDO::FETCH_ASSOC);

// Get all subjects for filter
$subjects_query = "SELECT DISTINCT name FROM subjects ORDER BY name";
$subjects_stmt = $db->prepare($subjects_query);
$subjects_stmt->execute();
$all_subjects = $subjects_stmt->fetchAll(PDO::FETCH_ASSOC);

// Get all sectors for filter
$all_sectors = getSectors($db);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>IgaNow - Find Your Perfect Tutor in Rwanda</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">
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

</head>

<body>
    <div id="spinner"
        class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
        <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
            <span class="sr-only"> IgaNow </span>
        </div>
    </div>
    <nav class="navbar navbar-expand-lg bg-white navbar-light shadow sticky-top p-0">
        <a href="index.php" class="navbar-brand d-flex align-items-center px-4 px-lg-5">
            <img src="img/gblogo.png" style="width: 10rem;" alt="">
        </a>
        <button type="button" class="navbar-toggler me-4" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarCollapse">
            <div class="navbar-nav ms-auto p-4 p-lg-0">
                  <a href="index.php" class="nav-item nav-link ">Home</a>
                <a href="find-tutors.php" class="nav-item nav-link ">Find Tutors</a>
                <a href="become-tutor.php" class="nav-item nav-link">Become a tutor</a>
                <a href="how-it-works.php" class="nav-item nav-link active">How it works</a>
                <a href="about-us.php" class="nav-item nav-link">About Us</a>
                <a href="scholarship.php" class="nav-item nav-link">Scholarships</a>
            </div>
            <ul class="navbar-nav d-flex align-items-center ms-lg-3">
                <li class="nav-item">
                    <a class="nav-link" href="login.php"><button
                                class="btn btn-outline-primary rounded-3">Sign In</button></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="register.php"><button class="btn btn-outline-primary rounded-3"> Sign
                                Up</button></a>
                </li>
            </ul>
        </div>

    </nav>
<div id="whatsapp-float" title="Chat with us on WhatsApp 📱">
  <a href="https://wa.me/250792880567" target="_blank">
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

    <style>
        .nav-link.active_find {
            background-color: rgb(124, 67, 3);
            /* Bootstrap primary color */
            color: #fff !important;
            font-weight: bold;
            border-radius: 0.375rem;
            /* rounded corners */
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.15);
            transition: background-color 0.3s ease;
        }

        .nav-link.active_find i {
            color: #fff !important;
        }
    </style>
    <div class="dashboard-wrapper">
        <div class="container-fluid dashboard-content py-4">
            <div class="row">
                <div class="col-lg-3 mb-4">
                    <div class="card">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0"><i class="fas fa-filter me-2"></i>Filters</h5>
                        </div>
                        <div class="card-body">
                            <form method="GET" id="filterForm">
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Subject</label>
                                    <select class="form-select" name="subject">
                                        <option value="">All Subjects</option>
                                        <?php foreach ($all_subjects as $subj): ?>
                                            <option value="<?php echo htmlspecialchars($subj['name']); ?>"
                                                <?php echo $subject == $subj['name'] ? 'selected' : ''; ?>>
                                                <?php echo htmlspecialchars($subj['name']); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-bold">Location</label>
                                    <select class="form-select" name="location">
                                        <option value="">All Locations</option>
                                        <option value="Bugesera" <?php echo $location == 'Bugesera' ? 'selected' : ''; ?>>Bugesera</option>
                                        <option value="Burera" <?php echo $location == 'Burera' ? 'selected' : ''; ?>>Burera</option>
                                        <option value="Gakenke" <?php echo $location == 'Gakenke' ? 'selected' : ''; ?>>Gakenke</option>
                                        <option value="Gasabo" <?php echo $location == 'Gasabo' ? 'selected' : ''; ?>>Gasabo</option>
                                        <option value="Gatsibo" <?php echo $location == 'Gatsibo' ? 'selected' : ''; ?>>Gatsibo</option>
                                        <option value="Gicumbi" <?php echo $location == 'Gicumbi' ? 'selected' : ''; ?>>Gicumbi</option>
                                        <option value="Gisagara" <?php echo $location == 'Gisagara' ? 'selected' : ''; ?>>Gisagara</option>
                                        <option value="Huye" <?php echo $location == 'Huye' ? 'selected' : ''; ?>>Huye</option>
                                        <option value="Kamonyi" <?php echo $location == 'Kamonyi' ? 'selected' : ''; ?>>Kamonyi</option>
                                        <option value="Karongi" <?php echo $location == 'Karongi' ? 'selected' : ''; ?>>Karongi</option>
                                        <option value="Kayonza" <?php echo $location == 'Kayonza' ? 'selected' : ''; ?>>Kayonza</option>
                                        <option value="Kicukiro" <?php echo $location == 'Kicukiro' ? 'selected' : ''; ?>>Kicukiro</option>
                                        <option value="Kirehe" <?php echo $location == 'Kirehe' ? 'selected' : ''; ?>>Kirehe</option>
                                        <option value="Muhanga" <?php echo $location == 'Muhanga' ? 'selected' : ''; ?>>Muhanga</option>
                                        <option value="Musanze" <?php echo $location == 'Musanze' ? 'selected' : ''; ?>>Musanze</option>
                                        <option value="Ngoma" <?php echo $location == 'Ngoma' ? 'selected' : ''; ?>>Ngoma</option>
                                        <option value="Ngororero" <?php echo $location == 'Ngororero' ? 'selected' : ''; ?>>Ngororero</option>
                                        <option value="Nyabihu" <?php echo $location == 'Nyabihu' ? 'selected' : ''; ?>>Nyabihu</option>
                                        <option value="Nyagatare" <?php echo $location == 'Nyagatare' ? 'selected' : ''; ?>>Nyagatare</option>
                                        <option value="Nyamagabe" <?php echo $location == 'Nyamagabe' ? 'selected' : ''; ?>>Nyamagabe</option>
                                        <option value="Nyamasheke" <?php echo $location == 'Nyamasheke' ? 'selected' : ''; ?>>Nyamasheke</option>
                                        <option value="Nyanza" <?php echo $location == 'Nyanza' ? 'selected' : ''; ?>>Nyanza</option>
                                        <option value="Nyarugenge" <?php echo $location == 'Nyarugenge' ? 'selected' : ''; ?>>Nyarugenge</option>
                                        <option value="Nyaruguru" <?php echo $location == 'Nyaruguru' ? 'selected' : ''; ?>>Nyaruguru</option>
                                        <option value="Rubavu" <?php echo $location == 'Rubavu' ? 'selected' : ''; ?>>Rubavu</option>
                                        <option value="Ruhango" <?php echo $location == 'Ruhango' ? 'selected' : ''; ?>>Ruhango</option>
                                        <option value="Rulindo" <?php echo $location == 'Rulindo' ? 'selected' : ''; ?>>Rulindo</option>
                                        <option value="Rusizi" <?php echo $location == 'Rusizi' ? 'selected' : ''; ?>>Rusizi</option>
                                        <option value="Rutsiro" <?php echo $location == 'Rutsiro' ? 'selected' : ''; ?>>Rutsiro</option>
                                        <option value="Rwamagana" <?php echo $location == 'Rwamagana' ? 'selected' : ''; ?>>Rwamagana</option>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-bold">Sector</label>
                                    <select class="form-select" name="sector">
                                        <option value="">All Sectors</option>
                                        <?php foreach ($all_sectors as $sec): ?>
                                            <option value="<?php echo htmlspecialchars($sec['sector']); ?>"
                                                <?php echo $sector == $sec['sector'] ? 'selected' : ''; ?>>
                                                <?php echo htmlspecialchars($sec['sector']); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Session Type</label>
                                    <select class="form-select" name="session_type">
                                        <option value="">Both</option>
                                        <option value="online" <?php echo $session_type == 'online' ? 'selected' : ''; ?>>Online</option>
                                        <option value="in-person" <?php echo $session_type == 'in-person' ? 'selected' : ''; ?>>In-Person</option>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-bold">Availability</label>
                                    <select class="form-select" name="availability">
                                        <option value="">Any</option>
                                        <option value="available" <?php echo $availability == 'available' ? 'selected' : ''; ?>>Available Now</option>
                                    </select>
                                </div>

                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="fas fa-search me-2"></i>Apply Filters
                                </button>
                                <a href="find-tutors.php" class="btn btn-outline-secondary w-100 mt-2">
                                    <i class="fas fa-times me-2"></i>Clear Filters
                                </a>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-lg-9">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h2 class="fw-bold">Find Your Perfect Tutor</h2>
                        <div class="text-muted">
                            <?php echo count($tutors); ?> tutor(s) found
                        </div>
                    </div>

                    <?php if (empty($tutors)): ?>
                        <div class="text-center py-5">
                            <i class="fas fa-search text-muted" style="font-size: 4rem;"></i>
                            <h4 class="mt-3 text-muted">No tutors found</h4>
                            <p class="text-muted">Try adjusting your search criteria</p>
                            <a href="find-tutors.php" class="btn btn-primary">Clear Filters</a>
                        </div>
                    <?php else: ?>
                        <div class="row">
                            <?php foreach ($tutors as $tutor): ?>
                                <div class="col-lg-6 mb-4">
                                    <div class="card tutor-card h-100">
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-4">
                                                    <div class="position-relative">
                                                        <?php
                                                        $profileImage = !empty($tutor['profile_image']) && file_exists("uploads/" . $tutor['profile_image'])
                                                            ? "uploads/" . htmlspecialchars($tutor['profile_image'])
                                                            : "https://via.placeholder.com/300x180?text=No+Image";
                                                        ?>
                                                        <img src="<?= $profileImage ?>" class="card-img-top" alt="Profile Picture" style="height: 300px; object-fit: cover;">
                                                        <?php if ($tutor['availability_status'] == 'available'): ?>
                                                            <span class="verified-badge">
                                                                <i class="fas fa-check"></i>
                                                            </span>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                                <div class="col-8">
                                                    <h5 class="card-title mb-1">
                                                        <?php echo htmlspecialchars($tutor['first_name'] . ' ' . $tutor['last_name']); ?>
                                                    </h5>
                                                    <p class="text-muted small mb-2">
                                                        <i class="fas fa-map-marker-alt me-1"></i>
                                                        <?php echo htmlspecialchars($tutor['location'] ?: 'Kigali'); ?>
                                                    </p>

                                                    <div class="d-flex align-items-center mb-2">
                                                        <div class="rating me-2">
                                                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                                                <i class="fas fa-star <?php echo $i <= $tutor['average_rating'] ? 'text-warning' : 'text-muted'; ?>"></i>
                                                            <?php endfor; ?>
                                                        </div>
                                                        <small class="text-muted">
                                                            <?php echo number_format($tutor['average_rating'], 1); ?>
                                                            <?php echo $tutor['total_sessions']; ?>
                                                        </small>
                                                    </div>

                                                    <?php if ($tutor['hourly_rate'] > 0): ?>
                                                        <div class="price mb-2">
                                                            <span class="h5 text-primary"><?php echo formatCurrency($tutor['hourly_rate']); ?></span>
                                                            <span class="text-muted">/hour</span>
                                                        </div>
                                                    <?php endif; ?>

                                                    <?php if ($tutor['month_rate'] > 0): ?>
                                                        <div class="price mb-2">
                                                            <span class="h5 text-primary"><?php echo formatCurrency($tutor['month_rate']); ?></span>
                                                            <span class="text-muted">/month</span>
                                                        </div>
                                                    <?php endif; ?>


                                                    <div class="mb-2">
                                                        <span class="badge bg-success">
                                                            <?php echo $tutor['response_rate']; ?>% response rate
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="mt-3">
                                                <p class="text-muted small mb-2">
                                                    <strong>Subjects:</strong> <?php echo htmlspecialchars($tutor['subjects']); ?>
                                                </p>
                                                <?php if ($tutor['bio']): ?>
                                                    <p class="text-muted small">
                                                        <?php echo htmlspecialchars(substr($tutor['bio'], 0, 100)) . (strlen($tutor['bio']) > 100 ? '...' : ''); ?>
                                                    </p>
                                                <?php endif; ?>
                                            </div>

                                            <div class="d-flex gap-2 mt-3">
                                                <a href="tutor-profile.php?id=<?php echo $tutor['id']; ?>"
                                                    class="btn btn-outline-primary flex-fill">
                                                    <i class="fas fa-eye me-1"></i>View Profile
                                                </a>
                                                <?php if (isLoggedIn()): ?>
                                                    <a href="login.php"
                                                        class="btn btn-primary flex-fill">
                                                        <i class="fas fa-calendar-plus me-1"></i>Book Now
                                                    </a>
                                                <?php else: ?>
                                                    <a href="login.php" class="btn btn-primary flex-fill">
                                                        <i class="fas fa-sign-in-alt me-1"></i>Sign in to Book
                                                    </a>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>


                <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
                <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
                <script>
                    // Auto-submit form when filters change
                    document.querySelectorAll('#filterForm select, #filterForm input').forEach(element => {
                        element.addEventListener('change', function() {
                            document.getElementById('filterForm').submit();
                        });
                    });
                </script>
                <?php
    require_once 'web-footer.php';
    ?>