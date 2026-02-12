<?php
require_once 'config/database.php';
$about_us_sections = [];
$main_page_title = "About us";
$main_page_description = "We believe in the power of education. Discover the people and passion behind our mission to connect learners and tutors in Rwanda.";
$public_upload_path = 'uploads/about_us_images/';
$database = new Database();
$conn = $database->getConnection();
if ($conn) {
    try {
        $sql = "SELECT id, title, content, image FROM about_us ORDER BY id ASC";
        $stmt = $conn->prepare($sql);
        $stmt->execute();
        $about_us_sections = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("About Us Query failed: " . $e->getMessage());
    }
} else {
    error_log("About Us Database connection failed.");
}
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
    <style>
        body {
            font-family: 'Heebo', sans-serif;
            background-color: #f0f2f5;
        }

        .section-header {
            background-color: #ffffff;
            padding: 4rem 2rem;
            border-radius: 20px;
            box-shadow: 0 12px 40px rgba(0, 0, 0, 0.08);
            margin-bottom: 3rem;
            animation: fadeInDown 1s ease-out;
        }

        .section-header h1 {
            font-family: 'Nunito', sans-serif;
            font-size: 3.5rem;
            color: #007bff;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.05);
        }

        .section-header .lead {
            font-size: 1.35rem;
            color: #5a6268;
        }

        .section-content-block {
            background-color: #ffffff;
            padding: 3rem;
            border-radius: 20px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.07);
            margin-bottom: 3rem;
            transition: transform 0.4s ease, box-shadow 0.4s ease;
            height: 100%;
        }

        .section-content-block:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
        }

        .section-content-block h3 {
            font-family: 'Nunito', sans-serif;
            color: #343a40;
            font-size: 2.25rem;
            margin-bottom: 1.5rem;
            border-bottom: 3px solid #e9ecef;
            padding-bottom: 1rem;
        }

        .section-content-block p {
            line-height: 1.9;
            color: #495057;
            font-size: 1.1rem;
        }

        .btn-primary {
            background-color: #007bff;
            border-color: #007bff;
            transition: background-color 0.3s ease, transform 0.3s ease, box-shadow 0.3s ease;
        }

        .btn-primary:hover {
            background-color: #0056b3;
            border-color: #0056b3;
            transform: translateY(-3px);
            box-shadow: 0 5px 10px rgba(0, 123, 255, 0.3);
        }

        .btn-outline-primary {
            border-color: #007bff;
            color: #007bff;
            transition: background-color 0.3s ease, color 0.3s ease, transform 0.3s ease, box-shadow 0.3s ease;
        }

        .btn-outline-primary:hover {
            background-color: #007bff;
            color: #ffffff;
            transform: translateY(-3px);
            box-shadow: 0 5px 10px rgba(0, 123, 255, 0.1);
        }

        .footer-cta {
            background-color: #e9f5ff;
            padding: 4rem;
            border-radius: 20px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.05);
            margin-top: 4rem;
        }

        .footer-cta p {
            color: #343a40;
            line-height: 1.5;
            font-size: 1.25rem;
        }

        .img-fluid.rounded {
            max-width: 100%;
            height: auto;
            border-radius: 15px !important;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
        }
    </style>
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
                    <a class="nav-link active" href="login.php"><button class="btn btn-outline-primary rounded-3">Sign
                            In</button></a>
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
            right: 0px;
            /* Flush to the right side */
            z-index: 1000;
            background-color: #25D366;
            color: white;
            border-radius: 20px 0 0 20px;
            /* Rounded only on the left side */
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
    <section class="container py-5 mt-4">
        <div class="text-center section-header">
            <h1 class="fw-bold"><?php echo htmlspecialchars($main_page_title); ?></h1>
            <p class="lead"><?php echo htmlspecialchars($main_page_description); ?></p>
            <div class="d-flex justify-content-center gap-3 mt-4">
                <a href="find-tutors.php" class="btn btn-primary rounded-pill px-4 py-2 shadow-sm">
                    <i class="fas fa-search me-2"></i>Find a Tutor
                </a>
                <a href="become-tutor.php" class="btn btn-outline-primary rounded-pill px-4 py-2 shadow-sm">
                    <i class="fas fa-chalkboard-teacher me-2"></i>Become a Tutor
                </a>
            </div>
        </div>
        <div class="row mb-5">
            <?php if (!empty($about_us_sections)): ?>
                <?php foreach ($about_us_sections as $section): ?>
                    <div class="col-lg-6 animate__animated animate__fadeInUp">
                        <div class="section-content-block">
                            <?php
                            $image_src = !empty($section['image']) ? $public_upload_path . $section['image'] : null;
                            ?>
                            <?php if ($image_src): ?>
                                <div class="text-center mb-4">
                                    <img src="<?php echo htmlspecialchars($image_src); ?>" class="img-fluid rounded shadow-sm"
                                        alt="<?php echo htmlspecialchars($section['title'] ?? 'About Image'); ?>"
                                        style="max-width: 100%; height: auto;"
                                        onerror="this.onerror=null;this.src='https://placehold.co/720x400/e0e0e0/333333?text=Image+Not+Found';">
                                </div>
                            <?php endif; ?>
                            <?php if (!empty($section['title'])): ?>
                                <h3 class="fw-semibold mb-3 mt-4">
                                    <?php echo htmlspecialchars($section['title']); ?>
                                </h3>
                            <?php endif; ?>
                            <?php if (!empty($section['content'])): ?>
                                <div class="text-muted fs-5 mb-4">
                                    <?php echo $section['content']; // Allow basic HTML ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12">
                    <div class="text-center section-content-block">
                        <p class="fs-5 text-muted mb-4">
                            We're currently preparing our detailed story for you. In the meantime, feel free to explore our
                            platform or reach out to us!
                        </p>
                        <a href="contact.php" class="btn btn-primary rounded-pill px-4 py-2 shadow-sm">
                            <i class="fas fa-envelope me-2"></i> Contact Us
                        </a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
        <div class="text-center footer-cta">
            <p class="fs-5 fw-medium mb-3">Still have questions? Find a tutor or become one today.</p>
            <a href="find-tutors.php" class="btn btn-primary me-2 px-4 py-2">
                <i class="fas fa-search me-1"></i>Find a Tutor
            </a>
            <a href="become-tutor.php" class="btn btn-outline-primary px-4 py-2">
                <i class="fas fa-chalkboard-teacher me-1"></i>Become a Tutor
            </a>
            <?php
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
            $support_email = htmlspecialchars($settings['support_email'] ?? 'support@iganow.com');
            $support_phone = htmlspecialchars($settings['support_phone'] ?? '+250 788 123 456');
            $contact_address = htmlspecialchars($settings['contact_address'] ?? 'Kigali, Rwanda');

            $facebook_link = htmlspecialchars($settings['facebook_link'] ?? '#');
            $twitter_link = htmlspecialchars($settings['twitter_link'] ?? '#');
            $instagram_link = htmlspecialchars($settings['instagram_link'] ?? '#');
            $linkedln_link = htmlspecialchars($settings['linkedln_link'] ?? '#');
            ?>
            <style>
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
                }

                .social-icon {
                    font-size: 2rem;
                    margin-right: 1.5rem;
                    transition: color 0.3s ease-in-out;
                }

                .social-icon.facebook:hover {
                    color: #3b5998 !important;
                }

                .social-icon.twitter:hover {
                    color: #00acee !important;
                }

                .social-icon.instagram:hover {
                    color: #C13584 !important;
                }

                .social-icon.linkedin:hover {
                    color: #0077B5 !important;
                }

                .form-control {
                    border-radius: 0.5rem;
                    padding: 0.75rem 1rem;
                    border: 1px solid #ced4da;
                }

                .form-control:focus {
                    border-color: var(--bs-primary);
                    box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
                }

                .btn-primary {
                    border-radius: 0.5rem;
                    padding: 0.75rem 2rem;
                    font-weight: bold;
                }
                @media (max-width: 767px) {
    /* Main container adjustments */
    .container {
        padding: 0 15px;
    }

    /* Footer CTA Section */
    .footer-cta {
        padding: 2rem 1rem;
        border-radius: 10px;
    }

    .footer-cta p {
        font-size: 1rem;
        margin-bottom: 1rem;
    }

    .footer-cta .btn {
        display: block;
        width: 100%;
        margin: 0.5rem 0 !important;
    }

    /* Contact Section */
    #contact-us {
        padding: 2rem 0;
    }

    .contact-card {
        margin-bottom: 1.5rem;
    }

    .contact-card .card-body {
        padding: 1.5rem;
    }

    .contact-info-item {
        flex-direction: column;
        align-items: flex-start;
        text-align: left;
        margin-bottom: 1.5rem;
    }

    .contact-info-item i {
        margin-right: 0;
        margin-bottom: 0.5rem;
        font-size: 1.25rem;
    }

    .contact-info-item h6 {
        font-size: 1rem;
    }

    .social-icon {
        font-size: 1.5rem;
        margin-right: 1rem;
    }

    .form-control {
        padding: 0.5rem 0.75rem;
    }

    .btn-primary.w-100 {
        padding: 0.75rem;
        font-size: 1rem;
    }
}
            </style>
            <section class="py-5 bg-light" id="contact-us">
                <div class="container">
                    <h2 class="mb-5 text-center text-dark fw-bold display-5" style="font-family: 'Nunito', sans-serif;">
                        Get In Touch
                    </h2>
                    <div class="row g-4 justify-content-center">
                        <div class="col-lg-5 col-md-8">
                            <div class="card contact-card h-100 p-4">
                                <div class="card-body">
                                    <h5 class="text-primary mb-4 fw-bold">Reach Out to Us</h5>
                                    <p class="text-muted mb-4">
                                        Have questions or need assistance? Feel free to contact us through any of the
                                        methods below. We're here to help!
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
                                        <a href="<?= $twitter_link ?>" class="text-info social-icon twitter"
                                            target="_blank" rel="noopener noreferrer" aria-label="Twitter"><i
                                                class="fab fa-twitter"></i></a>
                                        <a href="<?= $instagram_link ?>" class="text-danger social-icon instagram"
                                            target="_blank" rel="noopener noreferrer" aria-label="Instagram"><i
                                                class="fab fa-instagram"></i></a>
                                        <a href="<?= $linkedln_link ?>" class="text-primary social-icon linkedin"
                                            target="_blank" rel="noopener noreferrer" aria-label="LinkedIn"><i
                                                class="fab fa-linkedin"></i></a>

                                    </div>
                                </div>
                            </div>
                        </div>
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
            </section>
        </div>
    </section>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const toggleIcon = document.getElementById('toggleIcon');

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.classList.remove('fa-eye');
                toggleIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                toggleIcon.classList.remove('fa-eye-slash');
                toggleIcon.classList.add('fa-eye');
            }
        }
    </script>
    <?php
    require_once 'web-footer.php';
    ?>
</body>

</html>