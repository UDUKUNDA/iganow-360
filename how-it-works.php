<?php require_once 'config/config.php'; ?>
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
        /* General Body Styling */
        body {
            font-family: 'Heebo', sans-serif;
            background-color: #f8f9fa;
            line-height: 1.6;
            color: #333;
        }

        .container {
            max-width: 1200px;
        }

        /* Hero Section Styling */
        .hero-section {
            background-color: #007bff;
            color: white;
            padding: 80px 0;
            text-align: center;
            border-bottom-left-radius: 50px;
            border-bottom-right-radius: 50px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .hero-section h1 {
            font-family: 'Nunito', sans-serif;
            font-size: 3.5rem;
            font-weight: 800;
            margin-bottom: 20px;
        }

        .hero-section p.lead {
            font-size: 1.25rem;
            opacity: 0.9;
        }

        /* Section Headings */
        .section-heading {
            text-align: center;
            margin-bottom: 50px;
        }

        .section-heading h2 {
            font-family: 'Nunito', sans-serif;
            font-size: 2.5rem;
            font-weight: 700;
            color: #343a40;
            margin-bottom: 10px;
        }

        .section-heading p {
            font-size: 1.1rem;
            color: #6c757d;
        }

        /* Step Cards (For Students & Parents, For Tutors) */
        .step-card {
            background-color: #ffffff;
            border-radius: 15px;
            padding: 30px;
            text-align: center;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            height: 100%;
            /* Ensure cards are same height */
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .step-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }

        .step-number {
            width: 60px;
            height: 60px;
            font-size: 1.8rem;
            font-weight: bold;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            margin: 0 auto 20px;
            flex-shrink: 0;
            /* Prevent shrinking */
        }

        .step-icon {
            font-size: 3rem;
            margin-bottom: 20px;
            flex-shrink: 0;
            /* Prevent shrinking */
        }

        .step-card h5 {
            font-family: 'Nunito', sans-serif;
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 15px;
            color: #212529;
        }

        .step-card p {
            font-size: 1rem;
            color: #495057;
        }

        /* Feature Cards (Platform Features) */
        .feature-card {
            background-color: #ffffff;
            border-radius: 15px;
            padding: 30px;
            text-align: center;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            height: 100%;
            /* Ensure cards are same height */
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }

        .feature-icon {
            width: 100px;
            /* Adjusted size */
            height: 100px;
            /* Adjusted size */
            font-size: 45px;
            /* Adjusted icon size */
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            margin: 0 auto 25px;
            color: #fff;
            flex-shrink: 0;
        }

        .feature-card h5 {
            font-family: 'Nunito', sans-serif;
            font-size: 1.6rem;
            font-weight: 600;
            margin-bottom: 15px;
            color: #212529;
        }

        .feature-card p {
            font-size: 1.05rem;
            color: #495057;
        }

        /* Pricing Cards */
        .card.border-primary,
        .card.border-success {
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            height: 100%;
            /* Ensure cards are same height */
        }

        .card.border-primary:hover,
        .card.border-success:hover {
            transform: translateY(-10px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }

        .card-body {
            padding: 30px;
        }

        .card-body i {
            margin-bottom: 20px;
        }

        .card-body h4 {
            font-family: 'Nunito', sans-serif;
            font-size: 1.8rem;
            font-weight: 700;
            color: #212529;
            margin-bottom: 25px;
        }

        .card-body ul {
            padding-left: 0;
            list-style: none;
        }

        .card-body ul li {
            margin-bottom: 10px;
            font-size: 1.05rem;
            color: #495057;
        }

        .card-body ul li i {
            margin-right: 10px;
            font-size: 1.1rem;
        }

        /* Accordion (FAQ) Styling */
        .accordion-item {
            border: 1px solid #e9ecef;
            border-radius: 10px;
            margin-bottom: 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
            transition: box-shadow 0.3s ease;
        }

        .accordion-item:hover {
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .accordion-button {
            background-color: #f8f9fa;
            color: #343a40;
            font-weight: 600;
            font-size: 1.1rem;
            border-radius: 10px !important;
            padding: 18px 25px;
            transition: background-color 0.3s ease;
        }

        .accordion-button:not(.collapsed) {
            background-color: #007bff;
            color: white;
            box-shadow: inset 0 -1px 0 rgba(0, 0, 0, .125);
        }

        .accordion-body {
            padding: 20px 25px;
            font-size: 1rem;
            color: #495057;
        }

        /* Call to Action Section */
        .cta-section {
            background-color: #007bff;
            color: white;
            padding: 80px 0;
            text-align: center;
            border-top-left-radius: 50px;
            border-top-right-radius: 50px;
            box-shadow: 0 -5px 15px rgba(0, 0, 0, 0.1);
        }

        .cta-section h2 {
            font-family: 'Nunito', sans-serif;
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 20px;
        }

        .cta-section p.lead {
            font-size: 1.25rem;
            opacity: 0.9;
            margin-bottom: 40px;
        }

        .cta-section .btn-light {
            background-color: #fff;
            color: #007bff;
            border: none;
            padding: 15px 40px;
            font-size: 1.1rem;
            font-weight: 600;
            border-radius: 50px;
            transition: background-color 0.3s ease, transform 0.3s ease, box-shadow 0.3s ease;
        }

        .cta-section .btn-light:hover {
            background-color: #e2e6ea;
            transform: translateY(-3px);
            box-shadow: 0 8px 15px rgba(255, 255, 255, 0.3);
        }

        .cta-section .btn-outline-light {
            border: 2px solid #fff;
            color: #fff;
            padding: 15px 40px;
            font-size: 1.1rem;
            font-weight: 600;
            border-radius: 50px;
            transition: background-color 0.3s ease, color 0.3s ease, transform 0.3s ease, box-shadow 0.3s ease;
        }

        .cta-section .btn-outline-light:hover {
            background-color: #fff;
            color: #007bff;
            transform: translateY(-3px);
            box-shadow: 0 8px 15px rgba(255, 255, 255, 0.3);
        }

        /* Footer Styling (from original code, ensure consistency) */
        footer {
            background-color: #212529;
            color: #dee2e6;
            padding: 50px 0;
        }

        footer h5,
        footer h6 {
            color: #fff;
        }

        footer a {
            color: #dee2e6;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        footer a:hover {
            color: #007bff;
        }

        .social-links a {
            font-size: 1.5rem;
        }

        /* Responsive Adjustments */
        @media (max-width: 991.98px) {
            .hero-section h1 {
                font-size: 2.8rem;
            }

            .hero-section p.lead {
                font-size: 1.1rem;
            }

            .section-heading h2 {
                font-size: 2rem;
            }

            .step-card,
            .feature-card,
            .card {
                margin-bottom: 20px;
                /* Add space between cards on smaller screens */
            }
        }

        @media (max-width: 767.98px) {
            .hero-section {
                padding: 60px 0;
                border-bottom-left-radius: 30px;
                border-bottom-right-radius: 30px;
            }

            .hero-section h1 {
                font-size: 2.2rem;
            }

            .hero-section p.lead {
                font-size: 1rem;
            }

            .section-heading {
                margin-bottom: 30px;
            }

            .section-heading h2 {
                font-size: 1.8rem;
            }

            .step-card,
            .feature-card,
            .card {
                padding: 20px;
            }

            .step-number,
            .feature-icon {
                width: 50px;
                height: 50px;
                font-size: 1.5rem;
            }

            .feature-icon {
                width: 80px;
                height: 80px;
                font-size: 35px;
            }

            .step-icon {
                font-size: 2.5rem;
            }

            .card-body h4 {
                font-size: 1.5rem;
            }

            .cta-section {
                padding: 60px 0;
                border-top-left-radius: 30px;
                border-top-right-radius: 30px;
            }

            .cta-section h2 {
                font-size: 2.2rem;
            }

            .cta-section p.lead {
                font-size: 1rem;
                margin-bottom: 30px;
            }

            .cta-section .btn {
                padding: 12px 30px;
                font-size: 1rem;
                display: block;
                /* Stack buttons */
                width: 100%;
                margin-bottom: 10px;
            }

            .cta-section .btn:last-child {
                margin-bottom: 0;
            }
        }

        @media (max-width: 575.98px) {
            .hero-section {
                padding: 40px 0;
            }

            .hero-section h1 {
                font-size: 1.8rem;
            }

            .hero-section p.lead {
                font-size: 0.9rem;
            }

            .section-heading h2 {
                font-size: 1.5rem;
            }

            .step-card h5,
            .feature-card h5,
            .card-body h4 {
                font-size: 1.2rem;
            }

            .step-card p,
            .feature-card p,
            .card-body ul li {
                font-size: 0.9rem;
            }

            .cta-section h2 {
                font-size: 1.8rem;
            }

            .cta-section .btn {
                font-size: 0.9rem;
                padding: 10px 25px;
            }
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

    <section class="hero-section">
        <div class="container">
            <div class="text-center">
                <h1 class="display-4 fw-bold mb-4 animate__animated animate__fadeInDown">How IgaNow Works</h1>
                <p class="lead animate__animated animate__fadeInUp">Join thousands of students and tutors already using IgaNow</p>
                <div class="d-flex justify-content-center gap-3 flex-wrap animate__animated animate__fadeInUp animate__delay-1s">
                    <a href="find-tutors.php" class="btn btn-light btn-lg">
                        <i class="fas fa-search me-2"></i>Find a Tutor
                    </a>
                    <a href="become-tutor.php" class="btn btn-outline-light btn-lg">
                        <i class="fas fa-chalkboard-teacher me-2"></i>Become a Tutor
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <div class="section-heading">
                <h2 class="fw-bold animate__animated animate__fadeInUp">For Students & Parents</h2>
                <p class="text-muted animate__animated animate__fadeInUp">Get personalized tutoring in just a few steps</p>
            </div>
            <div class="row g-4">
                <div class="col-lg-3 col-md-6 animate__animated animate__fadeInUp">
                    <div class="step-card">
                        <div>
                            <div class="step-number bg-primary text-white">
                                <span>1</span>
                            </div>
                            <div class="step-icon text-primary">
                                <i class="fas fa-search"></i>
                            </div>
                            <h5 class="fw-bold">Search & Browse</h5>
                            <p class="text-muted">Find tutors by subject, location, price, and ratings. View detailed
                                profiles and reviews.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 animate__animated animate__fadeInUp animate__delay-0-2s">
                    <div class="step-card">
                        <div>
                            <div class="step-number bg-primary text-white">
                                <span>2</span>
                            </div>
                            <div class="step-icon text-primary">
                                <i class="fas fa-comments"></i>
                            </div>
                            <h5 class="fw-bold">Message & Book</h5>
                            <p class="text-muted">Chat with tutors. Schedule online or in-person sessions
                                that fit your schedule.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 animate__animated animate__fadeInUp animate__delay-0-4s">
                    <div class="step-card">
                        <div>
                            <div class="step-number bg-primary text-white">
                                <span>3</span>
                            </div>
                            <div class="step-icon text-primary">
                                <i class="fas fa-graduation-cap"></i>
                            </div>
                            <h5 class="fw-bold">Learn & Grow</h5>
                            <p class="text-muted">Attend your tutoring session and get personalized help to improve your
                                understanding.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 animate__animated animate__fadeInUp animate__delay-0-6s">
                    <div class="step-card">
                        <div>
                            <div class="step-number bg-primary text-white">
                                <span>4</span>
                            </div>
                            <div class="step-icon text-primary">
                                <i class="fas fa-star"></i>
                            </div>
                            <h5 class="fw-bold">Rate & Review</h5>
                            <p class="text-muted">Leave feedback to help other students and build our community of trusted
                                tutors.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5 bg-light">
        <div class="container">
            <div class="section-heading">
                <h2 class="fw-bold animate__animated animate__fadeInUp">For Tutors</h2>
                <p class="text-muted animate__animated animate__fadeInUp">Start earning by sharing your knowledge</p>
            </div>
            <div class="row g-4">
                <div class="col-lg-3 col-md-6 animate__animated animate__fadeInUp">
                    <div class="step-card">
                        <div>
                            <div class="step-number bg-success text-white">
                                <span>1</span>
                            </div>
                            <div class="step-icon text-success">
                                <i class="fas fa-user-plus"></i>
                            </div>
                            <h5 class="fw-bold">Apply & Verify</h5>
                            <p class="text-muted">Submit your application with credentials. We verify your identity and
                                qualifications.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 animate__animated animate__fadeInUp animate__delay-0-2s">
                    <div class="step-card">
                        <div>
                            <div class="step-number bg-success text-white">
                                <span>2</span>
                            </div>
                            <div class="step-icon text-success">
                                <i class="fas fa-cog"></i>
                            </div>
                            <h5 class="fw-bold">Set Up Profile</h5>
                            <p class="text-muted">Create your profile, set your rates, availability, and subjects you teach.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 animate__animated animate__fadeInUp animate__delay-0-4s">
                    <div class="step-card">
                        <div>
                            <div class="step-number bg-success text-white">
                                <span>3</span>
                            </div>
                            <div class="step-icon text-success">
                                <i class="fas fa-chalkboard-teacher"></i>
                            </div>
                            <h5 class="fw-bold">Teach & Earn</h5>
                            <p class="text-muted">Accept bookings, teach students, and earn money. Keep 85% of what you
                                charge.</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 animate__animated animate__fadeInUp animate__delay-0-6s">
                    <div class="step-card">
                        <div>
                            <div class="step-number bg-success text-white">
                                <span>4</span>
                            </div>
                            <div class="step-icon text-success">
                                <i class="fas fa-money-bill-wave"></i>
                            </div>
                            <h5 class="fw-bold">Get Paid</h5>
                            <p class="text-muted">Receive payments securely via MTN MoMo or Airtel Money after each session.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <div class="section-heading">
                <h2 class="fw-bold animate__animated animate__fadeInUp">Platform Features</h2>
                <p class="text-muted animate__animated animate__fadeInUp">Everything you need for successful tutoring</p>
            </div>

            <div class="row g-4">
                <div class="col-lg-4 col-md-6 animate__animated animate__fadeInUp">
                    <div class="feature-card">
                        <div class="feature-icon bg-primary">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <h5 class="fw-bold">Verified Tutors</h5>
                        <p class="text-muted">All tutors undergo ID and credential verification for your safety and
                            trust.</p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 animate__animated animate__fadeInUp animate__delay-0-2s">
                    <div class="feature-card">
                        <div class="feature-icon bg-success">
                            <i class="fas fa-mobile-alt"></i>
                        </div>
                        <h5 class="fw-bold">Mobile Payments</h5>
                        <p class="text-muted">Secure payments via MTN MoMo and Airtel Money. No cash handling required.
                        </p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 animate__animated animate__fadeInUp animate__delay-0-4s">
                    <div class="feature-card">
                        <div class="feature-icon bg-warning">
                            <i class="fas fa-calendar-alt"></i>
                        </div>
                        <h5 class="fw-bold">Flexible Scheduling</h5>
                        <p class="text-muted">Book sessions that fit your schedule with easy rescheduling options.</p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 animate__animated animate__fadeInUp">
                    <div class="feature-card">
                        <div class="feature-icon bg-info">
                            <i class="fas fa-video"></i>
                        </div>
                        <h5 class="fw-bold">Online & In-Person</h5>
                        <p class="text-muted">Choose between online video sessions or meet in person for face-to-face
                            learning.</p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 animate__animated animate__fadeInUp animate__delay-0-2s">
                    <div class="feature-card">
                        <div class="feature-icon bg-danger">
                            <i class="fas fa-comments"></i>
                        </div>
                        <h5 class="fw-bold">Messaging System</h5>
                        <p class="text-muted">Chat with tutors before booking to ensure they're the right fit for your
                            needs.</p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 animate__animated animate__fadeInUp animate__delay-0-4s">
                    <div class="feature-card">
                        <div class="feature-icon bg-secondary">
                            <i class="fas fa-star"></i>
                        </div>
                        <h5 class="fw-bold">Reviews & Ratings</h5>
                        <p class="text-muted">Read honest reviews from other students to make informed decisions.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5 bg-light">
        <div class="container">
            <div class="section-heading">
                <h2 class="fw-bold animate__animated animate__fadeInUp">Transparent Pricing</h2>
                <p class="text-muted animate__animated animate__fadeInUp">No hidden fees, just honest pricing</p>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="row g-4">
                        <div class="col-md-6 animate__animated animate__fadeInUp">
                            <div class="card h-100 border-primary">
                                <div class="card-body text-center">
                                    <i class="fas fa-user-graduate text-primary" style="font-size: 3rem;"></i>
                                    <h4 class="fw-bold">For Students</h4>
                                    <ul class="list-unstyled text-start mt-4">
                                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Pay only for
                                            sessions you book</li>
                                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Transparent
                                            pricing set by tutors</li>
                                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Secure mobile
                                            money payments</li>
                                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Referral
                                            discounts available</li>
                                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i>No subscription
                                            fees</li>
                                        <?php
                                        // Include your database connection
                                        require_once 'config/database.php';

                                        $database = new Database();
                                        $db = $database->getConnection();

                                        // Fetch platform settings
                                        try {
                                            $stmt = $db->query("SELECT payment_momo_number, payment_momo_name, payment_airtel_number, payment_airtel_name FROM platform_settings LIMIT 1");
                                            $settings = $stmt->fetch(PDO::FETCH_ASSOC);
                                        } catch (PDOException $e) {
                                            die("Database error: " . $e->getMessage());
                                        }

                                        // Sanitize
                                        $payment_momo_number = htmlspecialchars($settings['payment_momo_number'] ?? '');
                                        $payment_momo_name = htmlspecialchars($settings['payment_momo_name'] ?? '');
                                        $payment_airtel_number = htmlspecialchars($settings['payment_airtel_number'] ?? '');
                                        $payment_airtel_name = htmlspecialchars($settings['payment_airtel_name'] ?? '');
                                        ?>

                                        <!DOCTYPE html>
                                        <html lang="en">

                                        <head>
                                            <meta charset="UTF-8">
                                            <title>Payment Codes - IgaNow</title>
                                            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
                                            <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
                                        </head>

                                        <body class="bg-light">
                                            <div class="container mt-5">
                                                <div class="card shadow-sm border-0">
                                                    <div class="card-body">
                                                        <h4 class="mb-4 text-center text-primary">ðŸ“± Payment Methods</h4>

                                                        <?php if (!empty($payment_momo_number) || !empty($payment_airtel_number)): ?>
                                                            <ul class="list-group list-group-flush fs-6">
                                                                <?php if (!empty($payment_momo_number)): ?>
                                                                    <li class="list-group-item">
                                                                        <strong><i class="fas fa-mobile-alt text-warning me-2"></i> Pay with MTN MoMo:</strong>
                                                                        <code><?= $payment_momo_number ?></code><br>
                                                                        <small class="text-muted">Name: <?= $payment_momo_name ?></small>
                                                                    </li>
                                                                <?php endif; ?>

                                                                <?php if (!empty($payment_airtel_number)): ?>
                                                                    <li class="list-group-item">
                                                                        <strong><i class="fas fa-mobile-alt text-danger me-2"></i> Pay with Airtel Money:</strong>
                                                                        <code><?= $payment_airtel_number ?></code><br>
                                                                        <small class="text-muted">Name: <?= $payment_airtel_name ?></small>
                                                                    </li>
                                                                <?php endif; ?>
                                                            </ul>
                                                        <?php else: ?>
                                                            <div class="alert alert-info">Payment codes are not yet available.</div>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </body>

                                        </html>


                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 animate__animated animate__fadeInUp animate__delay-0-2s">
                            <div class="card h-100 border-success">
                                <div class="card-body text-center">
                                    <i class="fas fa-chalkboard-teacher text-success" style="font-size: 3rem;"></i>
                                    <h4 class="fw-bold">For Tutors</h4>
                                    <ul class="list-unstyled text-start mt-4">
                                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Keep 85% of your
                                            earnings</li>
                                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i>15% platform
                                            commission</li>
                                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Set your own
                                            rates</li>
                                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Weekly payments
                                            via mobile money</li>
                                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i>No listing or
                                            membership fees</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <div class="section-heading">
                <h2 class="fw-bold animate__animated animate__fadeInUp">Frequently Asked Questions</h2>
                <p class="text-muted animate__animated animate__fadeInUp">Got questions? We've got answers</p>
            </div>

            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="accordion" id="faqAccordion">
                        <div class="accordion-item animate__animated animate__fadeInUp">
                            <h2 class="accordion-header">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#faq1">
                                    How do I book a tutoring session?
                                </button>
                            </h2>
                            <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Simply browse our tutors, view their profiles, and click "Book Now" on your
                                    preferred tutor. You can message them first to discuss your needs before booking.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item animate__animated animate__fadeInUp animate__delay-0-2s">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#faq2">
                                    How are tutors verified?
                                </button>
                            </h2>
                            <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    All tutors must submit their ID and educational credentials. Our team manually
                                    reviews each application to ensure quality and safety.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item animate__animated animate__fadeInUp animate__delay-0-4s">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#faq3">
                                    What payment methods do you accept?
                                </button>
                            </h2>
                            <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    We accept MTN MoMo and Airtel Money for secure, convenient payments. No cash
                                    handling required.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item animate__animated animate__fadeInUp animate__delay-0-6s">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#faq4">
                                    Can I reschedule or cancel a session?
                                </button>
                            </h2>
                            <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Yes, you can reschedule or cancel sessions up to 24 hours before the scheduled time
                                    for a full refund.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item animate__animated animate__fadeInUp animate__delay-0-8s">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#faq5">
                                    How much do tutors earn?
                                </button>
                            </h2>
                            <div id="faq5" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Tutors keep 85% of their hourly rate. IgaNow takes a 15% commission to maintain the
                                    platform and provide support services.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="cta-section">
        <div class="container">
            <div class="text-center">
                <h2 class="fw-bold mb-4 animate__animated animate__fadeInDown">Ready to Get Started?</h2>
                <p class="lead mb-4 animate__animated animate__fadeInUp">Join thousands of students and tutors already using IgaNow</p>
                <div class="d-flex justify-content-center gap-3 flex-wrap animate__animated animate__fadeInUp animate__delay-1s">
                    <a href="find-tutors.php" class="btn btn-light btn-lg">
                        <i class="fas fa-search me-2"></i>Find a Tutor
                    </a>
                    <a href="become-tutor.php" class="btn btn-outline-light btn-lg">
                        <i class="fas fa-chalkboard-teacher me-2"></i>Become a Tutor
                    </a>
                </div>
            </div>
        </div>
    </section>

    <?php
    require_once 'web-footer.php';
    ?>