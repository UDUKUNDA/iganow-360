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
    <!--<div id="spinner"-->
    <!--    class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">-->
    <!--    <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">-->
    <!--        <span class="sr-only"> IgaNow </span>-->
    <!--    </div>-->
    <!--</div>-->
    <nav class="navbar navbar-expand-lg bg-white navbar-light shadow sticky-top p-0">
        <a href="index.php" class="navbar-brand d-flex align-items-center px-4 px-lg-5">
            <!-- <h2 class="m-0 text-primary"><img src="img/iconiganow.png"  alt="" style="width: 3rem"> IgaNow</h2> -->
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
                    <a class="nav-link" href="login.php"><button class="btn btn-outline-primary rounded-3">Sign
                            In</button></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="register.php"><button class="btn btn-outline-primary rounded-3"> Sign
                            Up</button></a>
                </li>
            </ul>
        </div>

    </nav>
    <div class="container-fluid p-0 mb-5">
        <?php
        // Include database connection
        require_once 'config/database.php'; // Assuming this file is in the same directory as this snippet (e.g., index.php)
        
        $database = new Database();
        $db = $database->getConnection();

        // Fetch the video path
        $video_path = '';
        try {
            $stmt = $db->query("SELECT platform_video FROM platform_settings LIMIT 1");
            $settings = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!empty($settings['platform_video'])) {
                $raw_video_path = htmlspecialchars($settings['platform_video']);
                // Adjust path for front-end display if it's stored with '../uploads/'
                // Assuming this file (e.g., index.php) is in the web root, and 'uploads' is also in the web root.
                if (strpos($raw_video_path, '../uploads/') === 0) {
                    $video_path = str_replace('../uploads/', 'uploads/', $raw_video_path);
                } else {
                    $video_path = $raw_video_path; // Use as is if it's already a direct path or relative without '../'
                }
            }
        } catch (PDOException $e) {
            error_log("Database error fetching platform video: " . $e->getMessage());
            // $video_path remains empty, which will trigger the "No video available" message
        }
        ?>

        <style>
            /* Ensure the carousel item is relative for absolute positioning of video and overlay */
            .owl-carousel-item {
                position: relative;
                width: 100%;
                height: 100vh;
                /* Full viewport height */
                overflow: hidden;
                /* Hide overflow from video */
                display: flex;
                align-items: center;
                justify-content: center;
            }

            /* Video container to manage aspect ratio and cover */
            .video-container {
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                overflow: hidden;
            }

            .video-container video {
                min-width: 100%;
                min-height: 100%;
                width: auto;
                height: auto;
                position: absolute;
                top: 50%;
                left: 50%;
                transform: translate(-50%, -50%);
                object-fit: cover;
                /* Ensures the video covers the entire container */
                filter: brightness(70%);
                /* Slightly darken the video for text readability */
            }

            /* Overlay for text content */
            .position-absolute.top-0.start-0.w-100.h-100 {
                z-index: 1;
                /* Ensure text is above the video */
            }

            /* Styling for "No video available" message */
            .no-video-message {
                color: #fff;
                font-size: 1.5rem;
                text-align: center;
                padding: 2rem;
                background-color: rgba(0, 0, 0, 0.5);
                border-radius: 10px;
                position: relative;
                /* Ensure it's above the default carousel background */
                z-index: 1;
            }

            /* Responsive adjustments for smaller screens */
            @media (max-width: 768px) {
                .owl-carousel-item {
                    height: 70vh;
                    /* Adjust height for mobile */
                }

                .display-3 {
                    font-size: 2.5rem;
                }

                .fs-5 {
                    font-size: 1rem;
                }
            }
        </style>

        <div class="owl-carousel header-carousel position-relative">
            <!-- Slide 1 -->
            <div class="owl-carousel-item position-relative">
                <?php if (!empty($video_path) && file_exists($video_path)): // Check if file exists on server ?>
                    <div class="video-container">
                        <video src="<?= $video_path ?>" autoplay muted playsinline loop>
                            Your browser does not support the video tag.
                        </video>
                    </div>
                <?php else: ?>
                    <div class="no-video-message">
                        <p>No platform video available. Please upload one via the admin settings.</p>
                        <img src="https://placehold.co/600x400/333333/FFFFFF?text=Video+Placeholder" alt="Video Placeholder"
                            class="img-fluid rounded shadow mt-3">
                    </div>
                <?php endif; ?>

                <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center"
                    style="background: rgba(24, 29, 56, .7);">
                    <div class="container">
                        <div class="row justify-content-start">
                            <div class="col-sm-10 col-lg-8">
                                <h5 class="text-primary text-uppercase mb-3 animated slideInDown">Your Learning
                                    Companion</h5>
                                <h1 class="display-3 text-white animated slideInDown">Find Your Perfect Tutor Everywhere
                                </h1>
                                <p class="fs-5 text-white mb-4 pb-2">IgaNow connects you with verified tutors for
                                    personalized learning online or at home, when and where you need it.</p>
                                <a href="find-tutors.php"
                                    class="btn btn-primary py-md-3 px-md-5 me-3 animated slideInLeft">Find
                                    a Tutor</a>
                                <a href="find-tutors.php"
                                    class="btn btn-light py-md-3 px-md-5 animated slideInRight">Find Nearby
                                    Tutor</a>
                                <a href="become-tutor.php"
                                    class="btn btn-light py-md-3 px-md-5 animated slideInRight mt-3 ms-3">Become a Tutor</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>


    </div>
    <div class="container-xxl py-5">
        <?php
        require_once 'config/database.php';
        $db = new Database();
        $conn = $db->getConnection();

        try {
            $stmt = $conn->prepare("
            SELECT u.*, tp.bio,tp.location as location, tp.hourly_rate, tp.month_rate, tp.average_rating 
            FROM users u
            JOIN tutor_profiles tp ON u.id = tp.user_id
            WHERE u.user_type = 'tutor' 
              AND u.is_verified = 1 
              AND (tp.hourly_rate > 0 OR tp.month_rate > 0)
            ORDER BY u.level DESC 
            LIMIT 16
        ");
            $stmt->execute();
            $tutors = $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            die("Error: " . $e->getMessage());
        }
        ?>

        <!-- Font Awesome CDN -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />

        <style>
            .truncate-text {
                display: -webkit-box;
                -webkit-line-clamp: 3;
                -webkit-box-orient: vertical;
                overflow: hidden;
            }

            .team-item {
                border-radius: 15px;
                box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
                transition: all 0.3s ease-in-out;
            }

            .team-item:hover {
                transform: translateY(-5px);
                box-shadow: 0 6px 18px rgba(0, 0, 0, 0.12);
            }

            .star-rating i {
                font-size: 14px;
                margin-right: 2px;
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

        <div class="container">
            <div class="text-center wow fadeInUp mb-5" data-wow-delay="0.1s">
                <h6 class="section-title bg-white text-center text-primary px-3">Instructors</h6>
                <h1 class="mb-3">Meet Our Top-Rated Tutors</h1>
                <p class="text-muted">Carefully selected, verified, and rated by students</p>
            </div>

            <div class="row g-4">
                <?php foreach ($tutors as $index => $tutor): ?>
                    <?php
                    $name = htmlspecialchars($tutor['first_name'] . ' ' . $tutor['last_name']);
                    $designation = htmlspecialchars($tutor['city'] ?? 'Tutor');
                    $imageFile = (!empty($tutor['profile_image'])) ? 'uploads/' . $tutor['profile_image'] : 'uploads/default.jpg';
                    $delay = 0.1 + ($index * 0.2);
                    $bio = htmlspecialchars($tutor['bio'] ?? 'No bio provided');

                    $rateDisplay = '';
                    if ($tutor['month_rate'] > 0) {
                        $rateDisplay = 'RWF ' . number_format($tutor['month_rate']) . ' / Month';
                    } elseif ($tutor['hourly_rate'] > 0) {
                        $rateDisplay = 'RWF ' . number_format($tutor['hourly_rate']) . '/ Hour';
                    }

                    $avgRating = isset($tutor['average_rating']) ? number_format($tutor['average_rating'], 1) : 'N/A';
                    ?>
                    <div class="col-lg-3 col-md-6 wow fadeInUp" data-wow-delay="<?= $delay ?>s">
                        <div class="team-item bg-white">
                            <div class="overflow-hidden rounded-top">
                                <a href="tutor-profile.php?id=<?= $tutor['id']; ?>">
                                    <img class="img-fluid w-100" src="<?= $imageFile ?>" alt="<?= $name ?>'s photo"
                                        style="height: 300px; object-fit: cover;">
                                </a>
                            </div>
                            <div class="text-center p-3">
                                <h5 class="mb-1"><?= $name ?></h5>
                                <small class="text-muted">  <?= 
                            htmlspecialchars($tutor['location'] ?? 'N/A') 
                            ?></small>

                                <?php if (!empty($rateDisplay)): ?>
                                    <p class="text-primary fw-semibold mt-2"><?= $rateDisplay ?></p>
                                <?php endif; ?>

                                <p class="text-muted small truncate-text" title="<?= $bio ?>">
                                    <?= strlen($bio) > 100 ? substr($bio, 0, 100) . '...' : $bio ?>
                                </p>

                                <?php if ($tutor['average_rating'] !== null): ?>
                                    <div class="star-rating mb-2">
                                        <?php
                                        $rating = round($tutor['average_rating']);
                                        for ($i = 1; $i <= 5; $i++) {
                                            echo $i <= $rating
                                                ? '<i class="fas fa-star text-warning"></i>'
                                                : '<i class="far fa-star text-secondary"></i>';
                                        }
                                        ?>
                                        <!-- <span class="text-muted ms-1">(<?= $avgRating ?>)</span> -->
                                    </div>
                                <?php endif; ?>

                                <a href="tutor-profile.php?id=<?= $tutor['id']; ?>"
                                    class="btn btn-outline-primary btn-sm mt-2">
                                    <i class="fas fa-eye me-1"></i>View Profile
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>

                <div class="text-center mt-5">
                    <a href="find-tutors.php" class="btn btn-outline-primary btn-lg">
                        <i class="fas fa-search me-2"></i>View All Tutors
                    </a>
                </div>
            </div>
        </div>
    </div>


    <style>
        /* Add some CSS to truncate the bio and show full text on hover */
        .truncate-text {
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            cursor: help;
            /* Indicate that it's truncated */
        }
    </style>
    <div class="container-xxl py-5 category">
        <div class="container">
            <div class="text-center wow fadeInUp" data-wow-delay="0.1s">
                <h6 class="section-title bg-white text-center text-primary px-3">Categories</h6>
                <h1 class="mb-5">Courses Categories</h1>
            </div>
            <?php
            require_once 'config/database.php'; // adjust the path if needed
            
            $db = new Database();
            $conn = $db->getConnection();

            try {
                $stmt = $conn->prepare("SELECT * FROM subject_categories WHERE status = 'active' ORDER BY sort_order ASC LIMIT 6");
                $stmt->execute();
                $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
            } catch (PDOException $e) {
                die("Query failed: " . $e->getMessage());
            }
            ?>

            <!-- Font Awesome for icons -->
            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />

            <div class="row g-4">
                <?php foreach ($categories as $cat): ?>
                    <?php
                    $isFontIcon = str_contains($cat['icon'], 'fa'); // Detect if it's a Font Awesome icon
                    $defaultImage = 'img/course-2.jpg';
                    ?>
                    <div class="col-lg-4 col-md-6">
                        <div class="card h-100 shadow-sm border-0 wow fadeInUp" data-wow-delay="0.2s">
                            <div class="card-body text-center">
                                <?php if ($isFontIcon): ?>
                                    <div class="mb-3">
                                        <i class="<?= htmlspecialchars($cat['icon']) ?> fa-3x text-primary"></i>
                                    </div>
                                <?php else: ?>
                                    <img src="<?= !empty($cat['icon']) ? htmlspecialchars($cat['icon']) : $defaultImage ?>"
                                        alt="" class="img-fluid mb-3" style="max-height: 100px; object-fit: contain;">
                                <?php endif; ?>
                                <h5 class="card-title"><?= htmlspecialchars($cat['name']) ?></h5>
                                <p class="card-text text-muted"><?= htmlspecialchars($cat['description']) ?></p>
                            </div>
                            <div class="card-footer bg-white border-0 text-center">
                                <!-- <a href="find-tutors.php" class="btn btn-sm btn-outline-primary">Explore</a> -->
                                <a href="find-tutors.php" class="btn btn-sm btn-outline-success ms-5">Join now</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

        </div>
    </div>
    <div class="container-xxl py-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="service-item text-center pt-3">
                        <div class="p-4">
                            <i class="fa fa-3x fa-user-check text-primary mb-4"></i>
                            <h5 class="mb-3">Verified Tutors</h5>
                            <p>All tutors are ID and degree verified, ensuring trusted academic support for students.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-delay="0.3s">
                    <div class="service-item text-center pt-3">
                        <div class="p-4">
                            <i class="fa fa-3x fa-chalkboard-teacher text-primary mb-4"></i>
                            <h5 class="mb-3">1-on-1 Sessions</h5>
                            <p>Choose between in-person or online tutoring for flexible and personalized learning.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-delay="0.5s">
                    <div class="service-item text-center pt-3">
                        <div class="p-4">
                            <i class="fa fa-3x fa-wallet text-primary mb-4"></i>
                            <h5 class="mb-3">Secure Payments</h5>
                            <p>Pay safely through MTN MoMo or Airtel Money. Tutors receive their earnings instantly.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-delay="0.7s">
                    <div class="service-item text-center pt-3">
                        <div class="p-4">
                            <i class="fa fa-3x fa-search text-primary mb-4"></i>
                            <h5 class="mb-3">Smart Search</h5>
                            <p>Find tutors by subject, level, location, or ratingâ€”all in under 2 seconds.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
    <?php
    require_once 'config/database.php'; // adjust this path if needed
    
    // Fetch the first about_us entry with status = 'frontend'
    $stmt = $conn->prepare("SELECT * FROM about_us WHERE status = 'frontend' ORDER BY id ASC LIMIT 1");
    $stmt->execute();
    $aboutUs = $stmt->fetch(PDO::FETCH_ASSOC);
    ?>
    <?php if ($aboutUs): ?>
        <div class="container-xxl py-5">
            <div class="container">
                <div class="row g-5">
                    <!-- Image Column -->
                    <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s" style="min-height: 400px;">
                        <div class="position-relative h-100">
                            <img class="img-fluid position-absolute w-100 h-100 rounded"
                                src="uploads/about_us_images/<?php echo htmlspecialchars($aboutUs['image']); ?>"
                                alt="<?php echo htmlspecialchars($aboutUs['title']); ?>" style="object-fit: cover;">

                        </div>
                    </div>

                    <!-- Content Column -->
                    <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.3s">
                        <h6 class="section-title bg-white text-start text-primary pe-3">About Us</h6>
                        <h1 class="mb-4"><?php echo htmlspecialchars($aboutUs['title']); ?></h1>
                        <p class="mb-4"><?php echo nl2br($aboutUs['content']); ?></p>

                        <!-- Optional Button or More Info Link -->
                        <a class="btn btn-primary py-3 px-5 mt-2" href="about-us.php">Read More</a>
                    </div>
                </div>
            </div>
        </div>
    <?php else: ?>
        <div class="container py-5">
            <p class="text-center text-muted fs-5">About Us content is not available.</p>
        </div>
    <?php endif; ?>


    <section class="py-5 bg-primary text-white">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <h2 class="fw-bold mb-3">Ready to Start Learning?</h2>
                    <p class="lead mb-0">Join thousands of students who have improved their grades with IgaNow tutors.
                    </p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <a href="register.php" class="btn btn-light btn-lg me-3">
                        <i class="fas fa-user-plus me-2"></i>Sign Up Now
                    </a>
                    <a href="find-tutors.php" class="btn btn-outline-light btn-lg">
                        <i class="fas fa-search me-2"></i>Find Tutors
                    </a>
                </div>
            </div>
        </div>
    </section>
    <?php
    // Include database connection
    require_once 'config/database.php'; // Adjust path if this file is not in the web root
    
    $database = new Database();
    $db = $database->getConnection();

    try {
        $stmt = $db->query("SELECT * FROM platform_settings LIMIT 1");
        $settings = $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Database error fetching platform settings for contact page: " . $e->getMessage());
        $settings = []; // Fallback to empty array on error
    }

    // Use fallback values if settings are not found or specific fields are empty
    $support_email = htmlspecialchars($settings['support_email'] ?? 'support@iganow.com');
    $support_phone = htmlspecialchars($settings['support_phone'] ?? '+250 788 123 456');
    $contact_address = htmlspecialchars($settings['contact_address'] ?? 'Kigali, Rwanda');

    $facebook_link = htmlspecialchars($settings['facebook_link'] ?? '#');
    $twitter_link = htmlspecialchars($settings['twitter_link'] ?? '#');
    $instagram_link = htmlspecialchars($settings['instagram_link'] ?? '#');
    ?>

    <style>
        /* Custom styles for the contact section */
        .contact-card {
            border-radius: 1rem;
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease-in-out;
        }

        .contact-card:hover {
            transform: translateY(-5px);
        }

        .contact-info-item {
            display: flex;
            align-items: center;
            margin-bottom: 1rem;
        }

        .contact-info-item i {
            font-size: 1.5rem;
            margin-right: 1rem;
            color: var(--bs-primary);
            /* Use Bootstrap primary color variable */
        }

        .social-icon {
            font-size: 2rem;
            margin-right: 1.5rem;
            transition: color 0.3s ease-in-out;
        }

        .social-icon.facebook:hover {
            color: #3b5998 !important;
            /* Facebook blue */
        }

        .social-icon.twitter:hover {
            color: #00acee !important;
            /* Twitter blue */
        }

        .social-icon.instagram:hover {
            color: #C13584 !important;
            /* Instagram gradient-like color */
        }

        .social-icon.linkedin:hover {
            color: #0077B5 !important;
            /* LinkedIn blue */
        }

        .form-control {
            border-radius: 0.5rem;
            padding: 0.75rem 1rem;
            border: 1px solid #ced4da;
        }

        .form-control:focus {
            border-color: var(--bs-primary);
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
            /* Primary color shadow */
        }

        .btn-primary {
            border-radius: 0.5rem;
            padding: 0.75rem 2rem;
            font-weight: bold;
        }
    </style>

    <section class="py-5 bg-light" id="contact-us">
        <div class="container">
            <h2 class="mb-5 text-center text-dark fw-bold display-5" style="font-family: 'Nunito', sans-serif;">
                Get In Touch
            </h2>
            <div class="row g-4 justify-content-center">
                <!-- Contact Information Card -->
                <div class="col-lg-5 col-md-8">
                    <div class="card contact-card h-100 p-4">
                        <div class="card-body">
                            <h5 class="text-primary mb-4 fw-bold">Reach Out to Us</h5>
                            <p class="text-muted mb-4">
                                Have questions or need assistance? Feel free to contact us through any of the methods
                                below. We're here to help!
                            </p>

                            <div class="contact-info-item">
                                <i class="fas fa-map-marker-alt text-primary"></i>
                                <div>
                                    <h6 class="mb-0 text-dark fw-bold">Our Office Address</h6>
                                    <span class="text-muted"><?= $contact_address ?></span>
                                </div>
                            </div>

                            <div class="contact-info-item">
                                <i class="fas fa-phone-alt text-primary"></i>
                                <div>
                                    <h6 class="mb-0 text-dark fw-bold">Call Us</h6>
                                    <a href="tel:<?= $support_phone ?>"
                                        class="text-decoration-none text-muted"><?= $support_phone ?></a>
                                </div>
                            </div>

                            <div class="contact-info-item">
                                <i class="fas fa-envelope text-primary"></i>
                                <div>
                                    <h6 class="mb-0 text-dark fw-bold">Email Us</h6>
                                    <a href="mailto:<?= $support_email ?>"
                                        class="text-decoration-none text-muted"><?= $support_email ?></a>
                                </div>
                            </div>

                            <div class="mt-5 border-top pt-4">
                                <h6 class="text-primary mb-3 fw-bold">Connect on Social Media</h6>
                                <a href="<?= $facebook_link ?>" class="text-primary social-icon facebook"
                                    target="_blank" rel="noopener noreferrer" aria-label="Facebook"><i
                                        class="fab fa-facebook-f"></i></a>
                                <a href="<?= $twitter_link ?>" class="text-info social-icon twitter" target="_blank"
                                    rel="noopener noreferrer" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                                <a href="<?= $instagram_link ?>" class="text-danger social-icon instagram"
                                    target="_blank" rel="noopener noreferrer" aria-label="Instagram"><i
                                        class="fab fa-instagram"></i></a>
                                <!-- Add LinkedIn if it's part of your actual settings and schema -->
                                <a href="#" class="text-primary social-icon linkedin" aria-label="LinkedIn"><i
                                        class="fab fa-linkedin"></i></a>
                            </div>
                        </div>
                    </div>
                </div>


                <!-- Send a Message Form Card -->
                <div class="col-lg-7 col-md-10">
                    <div class="card contact-card h-100 p-4">
                        <div class="card-body">
                            <h5 class="text-primary mb-4 fw-bold">Send Us a Message</h5>
                            <form method="post" action="https://formsubmit.co/<?= $support_email ?>"
                                class="needs-validation" novalidate>
                                <div class="mb-3">
                                    <label for="name" class="form-label text-dark">Your Name</label>
                                    <input type="text" id="name" name="name" class="form-control"
                                        placeholder="Enter your name" required>
                                    <input type="hidden" name="_captcha" value="false">
                                    <input type="hidden" name="_next" value="https://iganow.tech/thanks.php">
                                    <!-- <input type="hidden" name="_next" value="localhost/iganow/thanks.php"> -->
                                </div>
                                <div class="mb-3">
                                    <label for="email" class="form-label text-dark">Your Email</label>
                                    <input type="email" id="email" name="email" class="form-control"
                                        placeholder="Enter your email address" required>
                                </div>
                                <div class="mb-3">
                                    <label for="subject" class="form-label text-dark">Subject</label>
                                    <input type="text" id="subject" name="subject" class="form-control"
                                        placeholder="Subject of your message" required>
                                </div>
                                <div class="mb-4">
                                    <label for="message" class="form-label text-dark">Your Message</label>
                                    <textarea id="message" name="message" rows="5" class="form-control"
                                        placeholder="Type your message here..." required></textarea>
                                </div>
                                <button type="submit" class="btn btn-primary w-100 py-3">Send Message</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section><!-- WhatsApp Floating Button -->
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



    <div class="container-xxl py-5 wow fadeInUp" data-wow-delay="0.1s">
        <?php
        require_once 'config/database.php';

        $db = new Database();
        $conn = $db->getConnection();

        try {
            // Get student users with status = 1
            $stmt = $conn->prepare("SELECT * FROM users 
WHERE (user_type = 'student' OR user_type = 'parent') 
  AND testimonial IS NOT NULL 
  AND testimonial != '' 
ORDER BY level DESC 
LIMIT 8;
");
            $stmt->execute();
            $students = $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            die("Error loading testimonials: " . $e->getMessage());
        }
        ?>

        <div class="container">
            <div class="text-center">
                <h6 class="section-title bg-white text-center text-primary px-3">Testimonial</h6>
                <h1 class="mb-5">Testimonials</h1>
            </div>
            <div class="owl-carousel testimonial-carousel position-relative">
                <?php foreach ($students as $student): ?>
                    <?php
                    $fullName = htmlspecialchars($student['first_name'] . ' ' . $student['last_name']);
                    $profession = htmlspecialchars($student['city'] ?: 'Student');
                    $testimonial = htmlspecialchars($student['testimonial'] ?: 'I had a great experience learning through this platform!');
                    // $message = htmlspecialchars($student['bio'] ?: 'I had a great experience learning through this platform!');
                    $image = !empty($student['profile_image']) && file_exists('uploads/' . $student['profile_image'])
                        ? 'uploads/' . $student['profile_image']
                        : 'uploads/default-avatar.png';
                    ?>
                    <div class="testimonial-item text-center">
                        <img class="border rounded-circle p-2 mx-auto mb-3" src="<?= $image ?>"
                            style="width: 80px; height: 80px;" alt="<?= $fullName ?>">
                        <h5 class="mb-0"><?= $fullName ?></h5>
                        <p><?= $profession ?></p>
                        <div class="testimonial-text bg-light text-center p-4">
                            <p class="mb-0"><?= $testimonial ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

    </div>

    <?php
    require_once 'web-footer.php';
    ?>