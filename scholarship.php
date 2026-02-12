<?php require_once 'config/config.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>IgaNow - Scholarships & Educational Opportunities</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">
    <link href="img/iconiganow.png" rel="icon">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --primary: #0d6efd;
            --secondary: #6c757d;
            --accent: #ffc107;
            --light: #f8f9fa;
            --dark: #212529;
            --success: #198754;
            --warning: #ffc107;
            --danger: #dc3545;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8f9fa;
            color: #333;
            line-height: 1.6;
        }

        /* Hero Section */
        .hero-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 100px 0 60px;
            position: relative;
            overflow: hidden;
        }
        
        /* School Scholarships List */
.school-scholarships-list {
    background: #f8f9fa;
    border-radius: 8px;
    padding: 15px;
    border: 1px solid #e9ecef;
    margin: 15px 0;
}

.school-scholarships-list .list-group-item {
    background: rgba(13, 110, 253, 0.05);
    border-left: 3px solid var(--primary);
    transition: all 0.3s ease;
}

.school-scholarships-list .list-group-item:hover {
    background: rgba(13, 110, 253, 0.1);
    transform: translateX(5px);
}

.school-scholarships-list .list-group-item.bg-light {
    border-left: 3px solid #6c757d;
}

.school-scholarships-list .list-group-item.bg-light:hover {
    background: rgba(108, 117, 125, 0.1);
}

        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.05);
        }

        .hero-title {
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 20px;
        }

        .hero-subtitle {
            font-size: 1.2rem;
            opacity: 0.9;
            margin-bottom: 30px;
        }

        /* Stats Cards */
        .stats-section {
            margin-top: -40px;
            position: relative;
            z-index: 10;
        }

        .stat-card {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            text-align: center;
            height: 100%;
            border-top: 4px solid var(--primary);
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.12);
        }

        .stat-number {
            font-size: 2.2rem;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 8px;
            display: block;
        }

        .stat-label {
            color: var(--secondary);
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-weight: 500;
        }

        /* Filter Section */
        .filter-section {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.06);
            margin-bottom: 30px;
            border: 1px solid #e9ecef;
        }

        .filter-title {
            font-size: 1rem;
            font-weight: 600;
            color: var(--dark);
            margin-bottom: 10px;
        }

        .filter-input {
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 10px 15px;
            transition: all 0.3s ease;
        }

        .filter-input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.1);
        }

        .btn-filter {
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 8px;
            padding: 10px 20px;
            font-weight: 500;
            transition: all 0.3s ease;
            width: 100%;
        }

        .btn-filter:hover {
            background: #0b5ed7;
            transform: translateY(-2px);
        }

        /* Scholarship Cards */
        .scholarship-cards {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 25px;
            padding: 20px 0;
        }

        .scholarship-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            position: relative;
            border: 1px solid #e9ecef;
        }

        .scholarship-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.12);
        }

        .card-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            z-index: 2;
        }

        .badge-new {
            background: var(--accent);
            color: #212529;
        }

        .badge-expired {
            background: var(--secondary);
            color: white;
        }

        .badge-closing {
            background: var(--warning);
            color: #212529;
        }

        .card-header {
            background: var(--primary);
            color: white;
            padding: 20px;
            position: relative;
        }

        .school-logo {
            width: 50px;
            height: 50px;
            border-radius: 8px;
            object-fit: cover;
            border: 2px solid white;
            background: white;
            margin-bottom: 10px;
        }

        .school-name {
            font-size: 1rem;
            font-weight: 600;
            margin-bottom: 5px;
        }

        .school-location {
            font-size: 0.85rem;
            opacity: 0.9;
        }

        .card-body {
            padding: 20px;
        }

        .scholarship-title {
            font-size: 1.2rem;
            font-weight: 600;
            color: var(--dark);
            margin-bottom: 10px;
            line-height: 1.4;
        }

        .scholarship-description {
            color: var(--secondary);
            font-size: 0.9rem;
            line-height: 1.5;
            margin-bottom: 15px;
        }

        .scholarship-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 15px;
        }

        .meta-item {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 0.85rem;
            color: var(--secondary);
        }

        .meta-item i {
            color: var(--primary);
            font-size: 0.9rem;
        }

        .scholarship-amount {
            background: var(--primary);
            color: white;
            padding: 6px 12px;
            border-radius: 6px;
            font-weight: 500;
            display: inline-block;
            margin-bottom: 15px;
            font-size: 0.9rem;
        }

        .card-footer {
            padding: 15px 20px;
            background: #f8f9fa;
            border-top: 1px solid #e9ecef;
            display: flex;
            gap: 10px;
        }

        .btn-view {
            flex: 1;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 6px;
            padding: 10px;
            font-weight: 500;
            transition: all 0.3s ease;
            text-align: center;
            text-decoration: none;
            font-size: 0.9rem;
        }

        .btn-view:hover {
            background: #0b5ed7;
            color: white;
        }

        /* Schools Partners Section */
        .schools-section {
            background: white;
            padding: 80px 0;
            margin-top: 60px;
            border-top: 1px solid #e9ecef;
        }

        .schools-header {
            text-align: center;
            margin-bottom: 40px;
        }

        .schools-title {
            font-size: 2.2rem;
            font-weight: 600;
            margin-bottom: 10px;
            color: var(--dark);
        }

        .schools-subtitle {
            color: var(--secondary);
            font-size: 1.1rem;
            max-width: 600px;
            margin: 0 auto;
        }

        .schools-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 25px;
            padding: 20px 0;
        }

        .school-card {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            text-align: center;
            border: 1px solid #e9ecef;
            position: relative;
        }

        .school-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.12);
        }

        .school-card-logo {
            width: 80px;
            height: 80px;
            border-radius: 12px;
            object-fit: cover;
            border: 3px solid #f8f9fa;
            margin-bottom: 20px;
            padding: 5px;
            background: white;
            box-shadow: 0 3px 10px rgba(0,0,0,0.08);
        }

        .school-card-name {
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 8px;
            color: var(--dark);
        }

        .school-card-location {
            color: var(--secondary);
            font-size: 0.9rem;
            margin-bottom: 15px;
        }

        .school-card-description {
            color: var(--secondary);
            font-size: 0.85rem;
            line-height: 1.5;
            margin-bottom: 15px;
            min-height: 60px;
        }

        .school-card-stats {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-bottom: 20px;
            padding: 15px 0;
            border-top: 1px solid #f1f3f5;
            border-bottom: 1px solid #f1f3f5;
        }

        .school-stat {
            text-align: center;
        }

        .school-stat-number {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 5px;
        }

        .school-stat-label {
            font-size: 0.8rem;
            color: var(--secondary);
        }

        .school-card-actions {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .school-link {
            color: var(--primary);
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 500;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .school-link:hover {
            color: #0b5ed7;
            gap: 12px;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 50px 20px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.06);
            border: 1px solid #e9ecef;
        }

        .empty-state-icon {
            font-size: 3rem;
            color: #dee2e6;
            margin-bottom: 15px;
        }

        /* How to Apply Steps */
        .steps-section {
            padding: 60px 0;
            background: #f8f9fa;
        }

        .step-card {
            text-align: center;
            padding: 25px 15px;
            border-radius: 12px;
            background: white;
            box-shadow: 0 4px 12px rgba(0,0,0,0.06);
            height: 100%;
            transition: all 0.3s ease;
        }

        .step-card:hover {
            box-shadow: 0 8px 20px rgba(0,0,0,0.09);
        }

        .step-number {
            width: 40px;
            height: 40px;
            background: var(--primary);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            font-weight: 600;
            margin: 0 auto 15px;
        }

        /* Section Headers */
        .section-header {
            text-align: center;
            margin-bottom: 40px;
        }

        .section-title {
            font-size: 2.2rem;
            font-weight: 600;
            margin-bottom: 10px;
            color: var(--dark);
        }

        .section-subtitle {
            color: var(--secondary);
            font-size: 1.1rem;
            max-width: 600px;
            margin: 0 auto;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.2rem;
            }
            
            .scholarship-cards {
                grid-template-columns: 1fr;
            }
            
            .schools-grid {
                grid-template-columns: 1fr;
            }
            
            .schools-title {
                font-size: 1.8rem;
            }
            
            .section-title {
                font-size: 1.8rem;
            }
        }

        @media (max-width: 576px) {
            .hero-title {
                font-size: 1.8rem;
            }
            
            .hero-section {
                padding: 80px 0 40px;
            }
            
            .filter-section .row {
                flex-direction: column;
                gap: 15px;
            }
            
            .filter-section .col-md-4,
            .filter-section .col-md-3,
            .filter-section .col-md-2 {
                width: 100%;
            }
        }

        /* Animation */
        .fade-in {
            opacity: 0;
            transform: translateY(20px);
            transition: all 0.6s ease;
        }

        .fade-in.visible {
            opacity: 1;
            transform: translateY(0);
        }
    </style>
</head>

<body>
    <!-- Spinner -->
    <div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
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
                <a href="index.php" class="nav-item nav-link">Home</a>
                <a href="find-tutors.php" class="nav-item nav-link">Find Tutors</a>
                <a href="become-tutor.php" class="nav-item nav-link">Become a tutor</a>
                <a href="how-it-works.php" class="nav-item nav-link">How it works</a>
                <a href="about-us.php" class="nav-item nav-link">About Us</a>
                <a href="scholarship.php" class="nav-item nav-link active">Scholarships</a>
            </div>
            <ul class="navbar-nav d-flex align-items-center ms-lg-3">
                <li class="nav-item">
                    <a class="nav-link" href="login.php">
                        <button class="btn btn-outline-primary rounded-3">Sign In</button>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="register.php">
                        <button class="btn btn-outline-primary rounded-3">Sign Up</button>
                    </a>
                </li>
            </ul>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8 mx-auto text-center">
                    <h1 class="hero-title fade-in">Discover Scholarships & Education Opportunities</h1>
                    <p class="hero-subtitle fade-in">
                        Find financial aid and scholarships to support your educational journey in Rwanda and beyond
                    </p>
                    <div class="d-flex justify-content-center gap-3 flex-wrap fade-in">
                        <a href="#scholarships" class="btn btn-light btn-lg">
                            <i class="fas fa-search me-2"></i>Browse Scholarships
                        </a>
                        <a href="#school-partners" class="btn btn-outline-light btn-lg">
                            <i class="fas fa-school me-2"></i>View School Partners
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php
    // Database connection
    require_once 'config/database.php';
    $database = new Database();
    $db = $database->getConnection();

    // Get filter parameters
    $school_filter = isset($_GET['school']) ? $_GET['school'] : '';
    $deadline_filter = isset($_GET['deadline']) ? $_GET['deadline'] : '';
    $search_query = isset($_GET['search']) ? $_GET['search'] : '';

    // Build scholarships query
    $query = "SELECT s.*, sc.name as school_name, sc.logo as school_logo, 
                     sc.contact_email as school_email, sc.website as school_website,
                     sc.location as school_location
              FROM scholarships s 
              JOIN schools sc ON s.school_id = sc.id 
              WHERE s.is_active = 1";

    $params = [];

    // Add filters
    if (!empty($school_filter)) {
        $query .= " AND sc.id = ?";
        $params[] = $school_filter;
    }

    if (!empty($deadline_filter)) {
        if ($deadline_filter === 'this_month') {
            $query .= " AND MONTH(s.application_deadline) = MONTH(CURRENT_DATE()) 
                        AND YEAR(s.application_deadline) = YEAR(CURRENT_DATE())";
        } elseif ($deadline_filter === 'next_month') {
            $query .= " AND MONTH(s.application_deadline) = MONTH(DATE_ADD(CURRENT_DATE(), INTERVAL 1 MONTH)) 
                        AND YEAR(s.application_deadline) = YEAR(DATE_ADD(CURRENT_DATE(), INTERVAL 1 MONTH))";
        } elseif ($deadline_filter === 'upcoming') {
            $query .= " AND s.application_deadline >= CURDATE()";
        } elseif ($deadline_filter === 'expired') {
            $query .= " AND s.application_deadline < CURDATE()";
        }
    }

    if (!empty($search_query)) {
        $query .= " AND (s.title LIKE ? OR s.short_description LIKE ? OR s.full_description LIKE ? 
                        OR sc.name LIKE ? OR s.location LIKE ?)";
        $search_term = "%$search_query%";
        $params = array_merge($params, [$search_term, $search_term, $search_term, $search_term, $search_term]);
    }

    $query .= " ORDER BY s.application_deadline ASC, s.created_at DESC";

    // Prepare and execute scholarships query
    $stmt = $db->prepare($query);
    $stmt->execute($params);
    $scholarships = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Get all schools (including those without scholarships)
    $schools_query = "SELECT s.*, 
        (SELECT COUNT(*) FROM scholarships WHERE school_id = s.id AND is_active = 1) as scholarship_count
        FROM schools s 
        WHERE s.is_active = 1 
        ORDER BY s.name ASC";
    $schools_stmt = $db->query($schools_query);
    $all_schools = $schools_stmt->fetchAll(PDO::FETCH_ASSOC);

    // Get schools for filter dropdown (only schools with scholarships)
    $filter_schools = $db->query("SELECT DISTINCT s.id, s.name 
        FROM schools s 
        JOIN scholarships sch ON s.id = sch.school_id 
        WHERE sch.is_active = 1 
        ORDER BY s.name")->fetchAll(PDO::FETCH_ASSOC);

    // Get statistics
    $stats = [
        'total_scholarships' => count($scholarships),
        'active_scholarships' => $db->query("SELECT COUNT(*) FROM scholarships WHERE is_active = 1")->fetchColumn(),
        'upcoming_scholarships' => $db->query("SELECT COUNT(*) FROM scholarships WHERE is_active = 1 AND application_deadline >= CURDATE()")->fetchColumn(),
        'total_schools' => count($all_schools),
        'schools_with_scholarships' => $db->query("SELECT COUNT(DISTINCT school_id) FROM scholarships WHERE is_active = 1")->fetchColumn(),
        'expired_scholarships' => $db->query("SELECT COUNT(*) FROM scholarships WHERE is_active = 1 AND application_deadline < CURDATE()")->fetchColumn()
    ];
    ?>

    <!-- Statistics Section -->
    <section class="stats-section">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-3 col-sm-6">
                    <div class="stat-card fade-in">
                        <span class="stat-number"><?php echo $stats['total_scholarships']; ?></span>
                        <span class="stat-label">Available Scholarships</span>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="stat-card fade-in">
                        <span class="stat-number"><?php echo $stats['upcoming_scholarships']; ?></span>
                        <span class="stat-label">Upcoming Deadlines</span>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="stat-card fade-in">
                        <span class="stat-number"><?php echo $stats['total_schools']; ?></span>
                        <span class="stat-label">Partner Schools</span>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="stat-card fade-in">
                        <span class="stat-number"><?php echo $stats['schools_with_scholarships']; ?></span>
                        <span class="stat-label">Schools with Offers</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Filter Section -->
    <section class="py-4" id="scholarships">
        <div class="container">
            <div class="filter-section fade-in">
                <form method="GET" action="scholarship.php" class="row g-3 align-items-end">
                    <div class="col-md-4">
                        <div class="filter-group">
                            <label class="filter-title">Search Scholarships</label>
                            <input type="text" class="form-control filter-input" name="search" 
                                   value="<?php echo htmlspecialchars($search_query); ?>" 
                                   placeholder="Search by title, school, or location..."
                                   id="searchInput">
                        </div>
                    </div>
                    
                    <div class="col-md-3">
                        <div class="filter-group">
                            <label class="filter-title">Filter by School</label>
                            <select class="form-select filter-input" name="school" id="schoolFilter">
                                <option value="">All Schools</option>
                                <?php foreach ($filter_schools as $school): ?>
                                    <option value="<?php echo $school['id']; ?>" 
                                        <?php echo ($school_filter == $school['id']) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($school['name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    
                    <div class="col-md-3">
                        <div class="filter-group">
                            <label class="filter-title">Filter by Deadline</label>
                            <select class="form-select filter-input" name="deadline" id="deadlineFilter">
                                <option value="">All Deadlines</option>
                                <option value="upcoming" <?php echo ($deadline_filter == 'upcoming') ? 'selected' : ''; ?>>
                                    Upcoming Only
                                </option>
                                <option value="this_month" <?php echo ($deadline_filter == 'this_month') ? 'selected' : ''; ?>>
                                    This Month
                                </option>
                                <option value="next_month" <?php echo ($deadline_filter == 'next_month') ? 'selected' : ''; ?>>
                                    Next Month
                                </option>
                                <option value="expired" <?php echo ($deadline_filter == 'expired') ? 'selected' : ''; ?>>
                                    Expired (Reference)
                                </option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="col-md-2">
                        <button type="submit" class="btn-filter">
                            <i class="fas fa-filter me-2"></i> Apply Filters
                        </button>
                    </div>
                </form>
                
                <?php if (!empty($search_query) || !empty($school_filter) || !empty($deadline_filter)): ?>
                <div class="mt-3">
                    <p class="mb-0">
                        <small class="text-muted">
                            <?php if (!empty($search_query)): ?>
                                Search: <span class="text-primary">"<?php echo htmlspecialchars($search_query); ?>"</span> •
                            <?php endif; ?>
                            <?php if (!empty($school_filter)): ?>
                                <?php 
                                $selected_school_name = '';
                                foreach ($filter_schools as $school) {
                                    if ($school['id'] == $school_filter) {
                                        $selected_school_name = $school['name'];
                                        break;
                                    }
                                }
                                ?>
                                School: <span class="text-primary"><?php echo htmlspecialchars($selected_school_name); ?></span> •
                            <?php endif; ?>
                            <?php if (!empty($deadline_filter)): ?>
                                Deadline: <span class="text-primary">
                                    <?php 
                                    $deadline_labels = [
                                        'upcoming' => 'Upcoming',
                                        'this_month' => 'This Month',
                                        'next_month' => 'Next Month',
                                        'expired' => 'Expired'
                                    ];
                                    echo $deadline_labels[$deadline_filter];
                                    ?>
                                </span> •
                            <?php endif; ?>
                            Found <?php echo count($scholarships); ?> scholarship<?php echo count($scholarships) != 1 ? 's' : ''; ?>
                            <a href="scholarship.php" class="ms-2">
                                <small><i class="fas fa-times"></i> Clear All</small>
                            </a>
                        </small>
                    </p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Scholarships Section -->
    <section class="py-5">
        <div class="container">
            <div class="section-header fade-in">
                <h2 class="section-title">Available Scholarships</h2>
                <p class="section-subtitle">
                    Discover financial aid opportunities from our partner institutions
                </p>
            </div>

            <?php if (count($scholarships) > 0): ?>
                <div class="scholarship-cards">
                    <?php foreach ($scholarships as $index => $scholarship): 
                        // Calculate deadline status
                        $deadline_date = new DateTime($scholarship['application_deadline']);
                        $today = new DateTime();
                        $is_expired = $deadline_date < $today;
                        $days_remaining = $today->diff($deadline_date)->days;
                        $is_new = (strtotime($scholarship['created_at']) > strtotime('-30 days'));
                        $is_closing_soon = !$is_expired && $days_remaining <= 7;
                        
                        // Format date
                        $formatted_deadline = date('M d, Y', strtotime($scholarship['application_deadline']));
                    ?>
                        <div class="scholarship-card fade-in" style="animation-delay: <?php echo $index * 0.1; ?>s">
                            <!-- Badges -->
                            <?php if ($is_new): ?>
                                <span class="card-badge badge-new">
                                    <i class="fas fa-star me-1"></i>New
                                </span>
                            <?php elseif ($is_expired): ?>
                                <span class="card-badge badge-expired">
                                    <i class="fas fa-clock me-1"></i>Expired
                                </span>
                            <?php elseif ($is_closing_soon): ?>
                                <span class="card-badge badge-closing">
                                    <i class="fas fa-exclamation-triangle me-1"></i>Closing Soon
                                </span>
                            <?php endif; ?>
                            
                            <!-- Card Header -->
                            <div class="card-header">
                                <?php if ($scholarship['school_logo'] && file_exists('uploads/schools/' . $scholarship['school_logo'])): ?>
                                    <img src="uploads/schools/<?php echo htmlspecialchars($scholarship['school_logo']); ?>" 
                                         alt="<?php echo htmlspecialchars($scholarship['school_name']); ?>" 
                                         class="school-logo">
                                <?php else: ?>
                                    <div class="school-logo bg-light d-flex align-items-center justify-content-center">
                                        <i class="fas fa-school text-muted"></i>
                                    </div>
                                <?php endif; ?>
                                <div>
                                    <div class="school-name"><?php echo htmlspecialchars($scholarship['school_name']); ?></div>
                                    <div class="school-location">
                                        <i class="fas fa-map-marker-alt me-1"></i>
                                        <?php echo htmlspecialchars($scholarship['location']); ?>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Card Body -->
                            <div class="card-body">
                                <h4 class="scholarship-title">
                                    <?php echo htmlspecialchars($scholarship['title']); ?>
                                </h4>
                                
                                <p class="scholarship-description">
                                    <?php echo htmlspecialchars($scholarship['short_description']); ?>
                                </p>
                                
                                <?php if ($scholarship['scholarship_amount']): ?>
                                    <div class="scholarship-amount">
                                        <i class="fas fa-award me-1"></i>
                                        <?php echo htmlspecialchars($scholarship['scholarship_amount']); ?>
                                    </div>
                                <?php endif; ?>
                                
                                <div class="scholarship-meta">
                                    <div class="meta-item">
                                        <i class="fas fa-calendar-alt"></i>
                                        <span><?php echo $formatted_deadline; ?></span>
                                    </div>
                                    <div class="meta-item">
                                        <i class="fas fa-clock"></i>
                                        <span class="<?php echo $is_expired ? 'text-danger' : ($is_closing_soon ? 'text-warning' : 'text-success'); ?>">
                                            <?php echo $is_expired ? 'Expired' : $days_remaining . ' days left'; ?>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Card Footer -->
                            <div class="card-footer">
                                <a href="scholarship-detail.php?id=<?php echo $scholarship['id']; ?>" 
                                   class="btn-view">
                                    <i class="fas fa-eye me-1"></i> View Details
                                </a>
                                <?php if (!$is_expired && $scholarship['application_method'] === 'external_link' && !empty($scholarship['application_url'])): ?>
                                    <a href="<?php echo htmlspecialchars($scholarship['application_url']); ?>" 
                                       target="_blank" class="btn-view">
                                        <i class="fas fa-external-link-alt me-1"></i> Apply Now
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="empty-state fade-in">
                    <i class="fas fa-graduation-cap empty-state-icon"></i>
                    <h4>No Scholarships Found</h4>
                    <p class="text-muted mb-3">We couldn't find any scholarships matching your criteria.</p>
                    <p>Try:</p>
                    <ul class="text-muted">
                        <li>Adjusting your search filters</li>
                        <li>Clearing the search box</li>
                        <li>Checking back later for new opportunities</li>
                    </ul>
                    <a href="scholarship.php" class="btn btn-primary mt-3">
                        <i class="fas fa-redo me-2"></i> Clear All Filters
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </section>

<!-- School Partners Section -->
<section class="schools-section" id="school-partners">
    <div class="container">
        <div class="schools-header">
            <h2 class="schools-title">Our School Partners</h2>
            <p class="schools-subtitle">
                Explore educational institutions offering opportunities in Rwanda. 
                <?php if (count($all_schools) > 0): ?>
                    Showing <?php echo count($all_schools); ?> partner school<?php echo count($all_schools) != 1 ? 's' : ''; ?>.
                <?php endif; ?>
            </p>
        </div>

        <?php if (count($all_schools) > 0): ?>
            <div class="schools-grid">
                <?php foreach ($all_schools as $index => $school): 
                    $has_scholarships = $school['scholarship_count'] > 0;
                    
                    // Get all active scholarships for this school
                    $school_scholarships = [];
                    if ($has_scholarships) {
                        $sch_query = "SELECT id, title, short_description, application_deadline 
                                     FROM scholarships 
                                     WHERE school_id = ? AND is_active = 1 
                                     ORDER BY application_deadline ASC 
                                     LIMIT 3";
                        $sch_stmt = $db->prepare($sch_query);
                        $sch_stmt->execute([$school['id']]);
                        $school_scholarships = $sch_stmt->fetchAll(PDO::FETCH_ASSOC);
                    }
                    
                    // Shorten description
                    $short_description = '';
                    if (!empty($school['description'])) {
                        $short_description = strlen($school['description']) > 120 
                            ? substr($school['description'], 0, 120) . '...' 
                            : $school['description'];
                    }
                ?>
                    <div class="school-card fade-in" style="animation-delay: <?php echo $index * 0.1; ?>s">
                        <?php if ($school['logo'] && file_exists('uploads/schools/' . $school['logo'])): ?>
                            <img src="uploads/schools/<?php echo htmlspecialchars($school['logo']); ?>" 
                                 alt="<?php echo htmlspecialchars($school['name']); ?>" 
                                 class="school-card-logo">
                        <?php else: ?>
                            <div class="school-card-logo bg-light d-flex align-items-center justify-content-center">
                                <i class="fas fa-school fa-3x text-muted"></i>
                            </div>
                        <?php endif; ?>
                        
                        <h5 class="school-card-name">
                            <?php echo htmlspecialchars($school['name']); ?>
                        </h5>
                        
                        <div class="school-card-location">
                            <i class="fas fa-map-marker-alt me-1"></i>
                            <?php echo htmlspecialchars($school['location']); ?>
                        </div>
                        
                        <?php if ($short_description): ?>
                            <p class="school-card-description">
                                <?php echo htmlspecialchars($short_description); ?>
                            </p>
                        <?php endif; ?>
                        
                        <div class="school-card-stats">
                            <div class="school-stat">
                                <div class="school-stat-number"><?php echo $school['scholarship_count']; ?></div>
                                <div class="school-stat-label">Active Scholarships</div>
                            </div>
                            <div class="school-stat">
                                <div class="school-stat-number">
                                    <?php 
                                    $created_year = date('Y', strtotime($school['created_at']));
                                    echo $created_year;
                                    ?>
                                </div>
                                <div class="school-stat-label">Partner Since</div>
                            </div>
                        </div>
                        
                        <!-- Dynamic Scholarships List for this School -->
                        <?php if ($has_scholarships && count($school_scholarships) > 0): ?>
                            <div class="school-scholarships-list mb-3">
                                <h6 class="fw-bold mb-2 text-primary">
                                    <i class="fas fa-graduation-cap me-1"></i>Recent Scholarships:
                                </h6>
                                <div class="list-group">
                                    <?php foreach ($school_scholarships as $scholarship): 
                                        $deadline_date = new DateTime($scholarship['application_deadline']);
                                        $today = new DateTime();
                                        $is_expired = $deadline_date < $today;
                                        $formatted_deadline = date('M d, Y', strtotime($scholarship['application_deadline']));
                                    ?>
                                        <a href="scholarship-detail.php?id=<?php echo $scholarship['id']; ?>" 
                                           class="list-group-item list-group-item-action border-0 py-2 px-3 mb-1 rounded-3 
                                                  <?php echo $is_expired ? 'bg-light' : 'bg-primary bg-opacity-10'; ?>">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <div class="flex-grow-1">
                                                    <div class="fw-semibold text-dark" style="font-size: 0.85rem;">
                                                        <?php echo htmlspecialchars($scholarship['title']); ?>
                                                    </div>
                                                    <?php if (!empty($scholarship['short_description'])): ?>
                                                        <div class="text-muted" style="font-size: 0.75rem; line-height: 1.3;">
                                                            <?php 
                                                            $desc = strlen($scholarship['short_description']) > 60 
                                                                ? substr($scholarship['short_description'], 0, 60) . '...' 
                                                                : $scholarship['short_description'];
                                                            echo htmlspecialchars($desc);
                                                            ?>
                                                        </div>
                                                    <?php endif; ?>
                                                </div>
                                                <div class="text-end ms-2">
                                                    <div class="small <?php echo $is_expired ? 'text-danger' : 'text-success'; ?>">
                                                        <?php echo $is_expired ? 'Expired' : $formatted_deadline; ?>
                                                    </div>
                                                    <span class="badge bg-primary bg-opacity-25 text-primary p-1" style="font-size: 0.65rem;">
                                                        View Details
                                                    </span>
                                                </div>
                                            </div>
                                        </a>
                                    <?php endforeach; ?>
                                    
                                    <!-- View All Link -->
                                    <?php if ($school['scholarship_count'] > 3): ?>
                                        <a href="scholarship.php?school=<?php echo $school['id']; ?>" 
                                           class="list-group-item list-group-item-action border-0 py-2 px-3 mt-2 rounded-3 bg-light text-center">
                                            <small class="text-primary fw-semibold">
                                                View all <?php echo $school['scholarship_count']; ?> scholarships →
                                            </small>
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endif; ?>
                        
                        <div class="school-card-actions">
                            <?php if ($has_scholarships): ?>
                                <a href="scholarship.php?school=<?php echo $school['id']; ?>" 
                                   class="school-link mb-2">
                                    <i class="fas fa-graduation-cap"></i>
                                    View All Scholarships (<?php echo $school['scholarship_count']; ?>)
                                </a>
                            <?php else: ?>
                                <span class="text-muted small mb-2">
                                    <i class="fas fa-info-circle me-1"></i> No current scholarships
                                </span>
                            <?php endif; ?>
                            
                            <?php if ($school['website']): ?>
                                <a href="<?php echo htmlspecialchars($school['website']); ?>" 
                                   target="_blank" class="school-link mb-2">
                                    <i class="fas fa-globe"></i>
                                    Visit Website
                                </a>
                            <?php endif; ?>
                            
                            <?php if ($school['contact_email']): ?>
                                <a href="mailto:<?php echo htmlspecialchars($school['contact_email']); ?>" 
                                   class="school-link">
                                    <i class="fas fa-envelope"></i>
                                    Contact School
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state fade-in">
                <i class="fas fa-school empty-state-icon"></i>
                <h4>No School Partners Found</h4>
                <p class="text-muted mb-3">We're currently working to add more school partners.</p>
                <p>Check back soon for updates!</p>
            </div>
        <?php endif; ?>
    </div>
</section>

    <!-- How to Apply Section -->
    <section class="steps-section">
        <div class="container">
            <div class="section-header fade-in">
                <h2 class="section-title">How to Apply for Scholarships</h2>
                <p class="section-subtitle">Follow these simple steps to secure your educational funding</p>
            </div>
            
            <div class="row g-4">
                <div class="col-lg-3 col-md-6">
                    <div class="step-card fade-in">
                        <div class="step-number">1</div>
                        <h5 class="fw-bold mb-3">Find Opportunities</h5>
                        <p class="text-muted mb-0">Browse our scholarships list and find ones matching your qualifications.</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="step-card fade-in">
                        <div class="step-number">2</div>
                        <h5 class="fw-bold mb-3">Check Requirements</h5>
                        <p class="text-muted mb-0">Review eligibility criteria and required documents for each scholarship.</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="step-card fade-in">
                        <div class="step-number">3</div>
                        <h5 class="fw-bold mb-3">Prepare Documents</h5>
                        <p class="text-muted mb-0">Gather transcripts, recommendation letters, and personal statements.</p>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="step-card fade-in">
                        <div class="step-number">4</div>
                        <h5 class="fw-bold mb-3">Submit Application</h5>
                        <p class="text-muted mb-0">Complete your application before the deadline and submit all materials.</p>
                    </div>
                </div>
            </div>
            
            <!-- Tips Section -->
            <div class="mt-5 fade-in">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <h4 class="card-title text-primary mb-4">
                            <i class="fas fa-lightbulb me-2"></i>Tips for Successful Applications
                        </h4>
                        <div class="row">
                            <div class="col-md-6">
                                <ul class="list-unstyled">
                                    <li class="mb-3">
                                        <i class="fas fa-check-circle text-success me-2"></i>
                                        <strong>Start Early:</strong> Give yourself plenty of time to prepare quality materials
                                    </li>
                                    <li class="mb-3">
                                        <i class="fas fa-check-circle text-success me-2"></i>
                                        <strong>Follow Instructions:</strong> Carefully read and follow all application guidelines
                                    </li>
                                    <li class="mb-3">
                                        <i class="fas fa-check-circle text-success me-2"></i>
                                        <strong>Proofread Everything:</strong> Check for spelling and grammar errors
                                    </li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <ul class="list-unstyled">
                                    <li class="mb-3">
                                        <i class="fas fa-check-circle text-success me-2"></i>
                                        <strong>Be Authentic:</strong> Write genuine personal statements
                                    </li>
                                    <li class="mb-3">
                                        <i class="fas fa-check-circle text-success me-2"></i>
                                        <strong>Get Recommendations:</strong> Request letters from teachers who know you well
                                    </li>
                                    <li class="mb-3">
                                        <i class="fas fa-check-circle text-success me-2"></i>
                                        <strong>Apply Multiple:</strong> Increase chances by applying to several scholarships
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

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
            const spinner = document.getElementById('spinner');
            spinner.style.transition = 'opacity 0.5s ease';
            spinner.style.opacity = '0';
            setTimeout(() => {
                spinner.style.display = 'none';
            }, 500);
        }

        // Filter form auto-submit
        document.addEventListener('DOMContentLoaded', function() {
            const filterInputs = document.querySelectorAll('.filter-input');
            filterInputs.forEach(input => {
                input.addEventListener('change', function() {
                    this.closest('form').submit();
                });
            });

            // Search debouncing
            let searchTimer;
            const searchInput = document.getElementById('searchInput');
            if (searchInput) {
                searchInput.addEventListener('input', function() {
                    clearTimeout(searchTimer);
                    searchTimer = setTimeout(() => {
                        this.closest('form').submit();
                    }, 800);
                });
            }

            // Update days remaining counter
            function updateDeadlineCounters() {
                const today = new Date();
                document.querySelectorAll('.scholarship-meta .meta-item:nth-child(2) span').forEach(element => {
                    const text = element.textContent;
                    if (text.includes('days left')) {
                        const daysMatch = text.match(/(\d+)\s+days left/);
                        if (daysMatch) {
                            const daysRemaining = parseInt(daysMatch[1]);
                            if (daysRemaining <= 7) {
                                element.classList.remove('text-success');
                                element.classList.add('text-warning');
                            }
                            if (daysRemaining === 0) {
                                element.textContent = 'Today';
                                element.classList.remove('text-success', 'text-warning');
                                element.classList.add('text-danger');
                            }
                        }
                    }
                });
            }

            updateDeadlineCounters();

            // Scroll animations
            function checkScroll() {
                const elements = document.querySelectorAll('.fade-in');
                elements.forEach(element => {
                    const position = element.getBoundingClientRect();
                    if (position.top < window.innerHeight - 100) {
                        element.classList.add('visible');
                    }
                });
            }

            window.addEventListener('scroll', checkScroll);
            window.addEventListener('load', checkScroll);
            checkScroll(); // Initial check

            // Smooth scrolling for anchor links
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function (e) {
                    e.preventDefault();
                    
                    const targetId = this.getAttribute('href');
                    if (targetId === '#') return;
                    
                    const targetElement = document.querySelector(targetId);
                    if (targetElement) {
                        window.scrollTo({
                            top: targetElement.offsetTop - 80,
                            behavior: 'smooth'
                        });
                    }
                });
            });

            // Add hover effects to cards
            const cards = document.querySelectorAll('.scholarship-card, .school-card');
            cards.forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-5px)';
                });
                
                card.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                });
            });
        });

        // Update days remaining every hour
        setInterval(() => {
            const elements = document.querySelectorAll('.scholarship-meta .meta-item:nth-child(2) span');
            elements.forEach(element => {
                const text = element.textContent;
                if (text.includes('days left')) {
                    const daysMatch = text.match(/(\d+)\s+days left/);
                    if (daysMatch) {
                        const currentDays = parseInt(daysMatch[1]);
                        if (currentDays > 0) {
                            const newDays = currentDays - 1;
                            if (newDays === 0) {
                                element.textContent = 'Today';
                                element.classList.remove('text-success', 'text-warning');
                                element.classList.add('text-danger');
                            } else {
                                element.textContent = newDays + ' days left';
                                if (newDays <= 7) {
                                    element.classList.remove('text-success');
                                    element.classList.add('text-warning');
                                }
                            }
                        }
                    }
                }
            });
        }, 3600000); // Update every hour
    </script>
</body>
</html>