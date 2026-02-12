<?php
require 'config/database.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$id) {
    header("Location: scholarship.php");
    exit;
}

// Database connection
$database = new Database();
$db = $database->getConnection();

// Fetch scholarship details
$query = "SELECT s.*, sc.name as school_name, sc.logo as school_logo, 
                 sc.contact_email as school_email, sc.contact_phone as school_phone,
                 sc.website as school_website, sc.description as school_description,
                 sc.location as school_location
          FROM scholarships s 
          JOIN schools sc ON s.school_id = sc.id 
          WHERE s.id = ?";
$stmt = $db->prepare($query);
$stmt->execute([$id]);
$scholarship = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$scholarship) {
    header("Location: scholarship.php");
    exit;
}

// Check if deadline has passed
$deadline_date = new DateTime($scholarship['application_deadline']);
$today = new DateTime();
$is_expired = $deadline_date < $today;
$days_remaining = $today->diff($deadline_date)->days;

// Get related scholarships
$related_query = "SELECT s.*, sc.name as school_name 
                  FROM scholarships s 
                  JOIN schools sc ON s.school_id = sc.id 
                  WHERE s.school_id = ? AND s.id != ? AND s.is_active = 1 
                  ORDER BY s.application_deadline ASC 
                  LIMIT 3";
$related_stmt = $db->prepare($related_query);
$related_stmt->execute([$scholarship['school_id'], $id]);
$related_scholarships = $related_stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title><?php echo htmlspecialchars($scholarship['title']); ?> - IgaNow Scholarships</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="<?php echo htmlspecialchars($scholarship['short_description']); ?>" name="description">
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
    <link href="css/style.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Heebo', sans-serif;
            background-color: #f8f9fa;
            line-height: 1.6;
        }

        .container {
            max-width: 1200px;
        }

        .detail-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 60px 0;
            border-bottom-left-radius: 30px;
            border-bottom-right-radius: 30px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .school-logo-large {
            width: 120px;
            height: 120px;
            border-radius: 15px;
            object-fit: cover;
            border: 5px solid white;
            background: white;
        }

        .detail-content {
            background: white;
            border-radius: 15px;
            padding: 40px;
            margin-top: -30px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        }

        .section-title {
            color: #2d3748;
            font-family: 'Nunito', sans-serif;
            font-weight: 700;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #e2e8f0;
        }

        .info-box {
            background: #f7f9fc;
            border-radius: 10px;
            padding: 25px;
            margin-bottom: 30px;
            border-left: 4px solid #667eea;
        }

        .info-item {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
        }

        .info-item i {
            width: 30px;
            color: #667eea;
            font-size: 1.2rem;
        }

        .btn-apply {
            background: linear-gradient(135deg, #48bb78 0%, #38a169 100%);
            color: white;
            border: none;
            padding: 15px 40px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
            margin-top: 20px;
        }

        .btn-apply:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 15px rgba(72, 187, 120, 0.3);
            color: white;
        }

        .btn-back {
            background: #6c757d;
            color: white;
            border: none;
            padding: 10px 25px;
            border-radius: 8px;
            font-weight: 500;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            transition: all 0.3s ease;
        }

        .btn-back:hover {
            background: #5a6268;
            color: white;
        }

        .deadline-alert {
            position: fixed;
            top: 100px;
            right: 20px;
            z-index: 1000;
            animation: slideInRight 0.5s ease;
        }

        @keyframes slideInRight {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }

        .related-card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 15px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
        }

        .related-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        @media (max-width: 768px) {
            .detail-header {
                padding: 40px 0;
                border-bottom-left-radius: 20px;
                border-bottom-right-radius: 20px;
            }
            
            .detail-content {
                padding: 20px;
                margin-top: -20px;
            }
            
            .school-logo-large {
                width: 80px;
                height: 80px;
            }
            
            .deadline-alert {
                position: static;
                margin-bottom: 20px;
            }
        }
    </style>
</head>
<body>
    <!-- Spinner -->
    <div id="spinner"
        class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
        <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
            <span class="sr-only">Loading...</span>
        </div>
    </div>

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg bg-white navbar-light shadow sticky-top p-0">
        <a href="index.php" class="navbar-brand d-flex align-items-center px-4 px-lg-5">
            <img src="img/gblogo.png" style="width: 10rem;" alt="IgaNow">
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
        </div>
    </nav>

    <!-- Deadline Alert -->
    <?php if (!$is_expired && $days_remaining <= 7): ?>
        <div class="deadline-alert">
            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-triangle me-2"></i>
                <strong>Hurry!</strong> This scholarship closes in <?php echo $days_remaining; ?> days!
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        </div>
    <?php endif; ?>

    <!-- Header -->
    <div class="detail-header">
        <div class="container">
            <a href="scholarship.php" class="btn-back mb-4">
                <i class="fas fa-arrow-left me-2"></i> Back to Scholarships
            </a>
            
            <div class="row align-items-center">
                <div class="col-md-2 text-center">
                    <?php if ($scholarship['school_logo'] && file_exists('uploads/schools/' . $scholarship['school_logo'])): ?>
                        <img src="uploads/schools/<?php echo htmlspecialchars($scholarship['school_logo']); ?>" 
                             alt="<?php echo htmlspecialchars($scholarship['school_name']); ?>" 
                             class="school-logo-large">
                    <?php else: ?>
                        <div class="school-logo-large d-inline-flex align-items-center justify-content-center bg-light">
                            <i class="fas fa-school fa-3x text-muted"></i>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="col-md-10">
                    <h1 class="display-5 fw-bold"><?php echo htmlspecialchars($scholarship['title']); ?></h1>
                    <h3 class="fw-normal opacity-90"><?php echo htmlspecialchars($scholarship['school_name']); ?></h3>
                    <div class="mt-3">
                        <span class="badge bg-light text-dark me-2">
                            <i class="fas fa-map-marker-alt me-1"></i><?php echo htmlspecialchars($scholarship['location']); ?>
                        </span>
                        <span class="badge bg-light text-dark me-2">
                            <i class="fas fa-money-bill-wave me-1"></i><?php echo htmlspecialchars($scholarship['scholarship_amount']); ?>
                        </span>
                        <span class="badge bg-light text-dark">
                            <i class="fas fa-calendar-alt me-1"></i>
                            Deadline: <?php echo date('F d, Y', strtotime($scholarship['application_deadline'])); ?>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="container py-5">
        <div class="row">
            <div class="col-lg-8">
                <div class="detail-content">
                    <!-- Scholarship Details -->
                    <h3 class="section-title">Scholarship Details</h3>
                    <div class="mb-4">
                        <h5 class="fw-bold mb-3">Description</h5>
                        <p class="text-muted"><?php echo nl2br(htmlspecialchars($scholarship['full_description'])); ?></p>
                    </div>

                    <!-- Eligibility Criteria -->
                    <h3 class="section-title">Eligibility Criteria</h3>
                    <div class="mb-4">
                        <p class="text-muted"><?php echo nl2br(htmlspecialchars($scholarship['eligibility_criteria'])); ?></p>
                    </div>

                    <!-- Application Information -->
                    <h3 class="section-title">Application Information</h3>
                    <div class="info-box">
                        <div class="info-item">
                            <i class="fas fa-calendar-check"></i>
                            <div>
                                <strong>Application Deadline:</strong><br>
                                <?php echo date('l, F d, Y', strtotime($scholarship['application_deadline'])); ?>
                                <?php if (!$is_expired): ?>
                                    <br><span class="text-success">(<?php echo $days_remaining; ?> days remaining)</span>
                                <?php else: ?>
                                    <br><span class="text-danger">(Application Closed)</span>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <div class="info-item">
                            <i class="fas fa-money-bill-wave"></i>
                            <div>
                                <strong>Scholarship Value:</strong><br>
                                <?php echo htmlspecialchars($scholarship['scholarship_amount']); ?>
                            </div>
                        </div>
                        
                        <div class="info-item">
                            <i class="fas fa-location-dot"></i>
                            <div>
                                <strong>Location:</strong><br>
                                <?php echo htmlspecialchars($scholarship['location']); ?>
                            </div>
                        </div>
                        
                        <div class="info-item">
                            <i class="fas fa-link"></i>
                            <div>
                                <strong>Application Method:</strong><br>
                                <?php if ($scholarship['application_method'] === 'external_link'): ?>
                                    External Application Link
                                <?php else: ?>
                                    Internal Application Form (Coming Soon)
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- How to Apply -->
                    <h3 class="section-title">How to Apply</h3>
                    <div class="mb-4">
                        <?php if ($is_expired): ?>
                            <div class="alert alert-danger">
                                <i class="fas fa-times-circle me-2"></i>
                                <strong>Application Closed:</strong> The deadline for this scholarship has passed.
                            </div>
                        <?php elseif ($scholarship['application_method'] === 'external_link' && $scholarship['application_url']): ?>
                            <p class="mb-3">To apply for this scholarship, click the button below to visit the official application page:</p>
                            <a href="<?php echo htmlspecialchars($scholarship['application_url']); ?>" 
                               target="_blank" class="btn-apply">
                                <i class="fas fa-external-link-alt me-2"></i> Apply Now (External Form)
                            </a>
                            <p class="text-muted mt-2">
                                <small>
                                    <i class="fas fa-info-circle me-1"></i>
                                    You will be redirected to an external application form. Make sure to read all instructions carefully.
                                </small>
                            </p>
                        <?php else: ?>
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle me-2"></i>
                                <strong>Internal Application:</strong> The internal application system is currently under development. 
                                Please check back soon or contact the school directly for application instructions.
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <!-- School Information -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="fas fa-school me-2"></i>About the School</h5>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title"><?php echo htmlspecialchars($scholarship['school_name']); ?></h5>
                        <?php if ($scholarship['school_description']): ?>
                            <p class="card-text text-muted"><?php echo nl2br(htmlspecialchars(substr($scholarship['school_description'], 0, 200) . '...')); ?></p>
                        <?php endif; ?>
                        
                        <div class="mt-3">
                            <?php if ($scholarship['school_location']): ?>
                                <p class="mb-2">
                                    <i class="fas fa-map-marker-alt text-primary me-2"></i>
                                    <?php echo htmlspecialchars($scholarship['school_location']); ?>
                                </p>
                            <?php endif; ?>
                            
                            <?php if ($scholarship['school_email']): ?>
                                <p class="mb-2">
                                    <i class="fas fa-envelope text-primary me-2"></i>
                                    <a href="mailto:<?php echo htmlspecialchars($scholarship['school_email']); ?>">
                                        <?php echo htmlspecialchars($scholarship['school_email']); ?>
                                    </a>
                                </p>
                            <?php endif; ?>
                            
                            <?php if ($scholarship['school_phone']): ?>
                                <p class="mb-2">
                                    <i class="fas fa-phone text-primary me-2"></i>
                                    <a href="tel:<?php echo htmlspecialchars($scholarship['school_phone']); ?>">
                                        <?php echo htmlspecialchars($scholarship['school_phone']); ?>
                                    </a>
                                </p>
                            <?php endif; ?>
                            
                            <?php if ($scholarship['school_website']): ?>
                                <p class="mb-0">
                                    <i class="fas fa-globe text-primary me-2"></i>
                                    <a href="<?php echo htmlspecialchars($scholarship['school_website']); ?>" target="_blank">
                                        Visit Website
                                    </a>
                                </p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Related Scholarships -->
                <?php if (!empty($related_scholarships)): ?>
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-success text-white">
                            <h5 class="mb-0"><i class="fas fa-graduation-cap me-2"></i>Other Scholarships from <?php echo htmlspecialchars($scholarship['school_name']); ?></h5>
                        </div>
                        <div class="card-body">
                            <?php foreach ($related_scholarships as $related): 
                                $related_deadline = new DateTime($related['application_deadline']);
                                $related_expired = $related_deadline < $today;
                            ?>
                                <div class="related-card">
                                    <h6 class="fw-bold mb-2"><?php echo htmlspecialchars($related['title']); ?></h6>
                                    <p class="text-muted small mb-2"><?php echo htmlspecialchars(substr($related['short_description'], 0, 100) . '...'); ?></p>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="badge bg-<?php echo $related_expired ? 'danger' : 'success'; ?>">
                                            <?php echo date('M d', strtotime($related['application_deadline'])); ?>
                                        </span>
                                        <a href="scholarship-detail.php?id=<?php echo $related['id']; ?>" 
                                           class="btn btn-sm btn-outline-primary">
                                            View Details
                                        </a>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                            <div class="text-center mt-3">
                                <a href="scholarship.php?school=<?php echo $scholarship['school_id']; ?>" 
                                   class="btn btn-outline-success btn-sm">
                                    View All Scholarships
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Share Section -->
                <div class="card border-0 shadow-sm mt-4">
                    <div class="card-body text-center">
                        <h6 class="card-title mb-3">Share This Scholarship</h6>
                        <div class="d-flex justify-content-center gap-2">
                            <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode('https://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']); ?>" 
                               target="_blank" class="btn btn-sm btn-primary">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                            <a href="https://twitter.com/intent/tweet?url=<?php echo urlencode('https://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']); ?>&text=<?php echo urlencode('Check out this scholarship: ' . $scholarship['title']); ?>" 
                               target="_blank" class="btn btn-sm btn-info">
                                <i class="fab fa-twitter"></i>
                            </a>
                            <a href="https://wa.me/?text=<?php echo urlencode('Check out this scholarship on IgaNow: ' . $scholarship['title'] . ' - ' . 'https://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']); ?>" 
                               target="_blank" class="btn btn-sm btn-success">
                                <i class="fab fa-whatsapp"></i>
                            </a>
                            <a href="mailto:?subject=Scholarship Opportunity: <?php echo urlencode($scholarship['title']); ?>&body=Check out this scholarship: <?php echo urlencode('https://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']); ?>" 
                               class="btn btn-sm btn-danger">
                                <i class="fas fa-envelope"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <?php require_once 'web-footer.php'; ?>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Spinner
        window.onload = function () {
            window.setTimeout(fadeout, 500);
        }

        function fadeout() {
            document.getElementById('spinner').style.opacity = '0';
            document.getElementById('spinner').style.display = 'none';
        }

        // Copy link functionality
        document.getElementById('copyLink').addEventListener('click', function() {
            const url = window.location.href;
            navigator.clipboard.writeText(url).then(() => {
                const originalText = this.innerHTML;
                this.innerHTML = '<i class="fas fa-check me-1"></i>Copied!';
                setTimeout(() => {
                    this.innerHTML = originalText;
                }, 2000);
            });
        });

        // Deadline countdown
        function updateCountdown() {
            const deadlineElement = document.querySelector('.info-item:nth-child(1) .text-success');
            if (deadlineElement) {
                const text = deadlineElement.textContent;
                const daysMatch = text.match(/\((\d+) days remaining\)/);
                if (daysMatch) {
                    const days = parseInt(daysMatch[1]);
                    if (days > 1) {
                        deadlineElement.textContent = `(${days - 1} days remaining)`;
                    } else if (days === 1) {
                        deadlineElement.textContent = '(Last day to apply!)';
                        deadlineElement.className = 'text-warning';
                    }
                }
            }
        }

        // Update countdown every hour
        setInterval(updateCountdown, 3600000);
    </script>
</body>
</html>