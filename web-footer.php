<?php
// Include database connection
require_once 'config/database.php';

$database = new Database();
$db = $database->getConnection();

// Fetch platform settings
$settings = [];
try {
    $stmt = $db->query("SELECT * FROM platform_settings LIMIT 1");
    $settings = $stmt->fetch(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // Log the error, but don't stop page rendering for a footer
    error_log("Database error fetching platform settings: " . $e->getMessage());
    // Fallback to empty settings if there's a DB issue
    $settings = [];
}

// Set default values if settings are not found or empty
$platform_name = htmlspecialchars($settings['platform_name'] ?? 'IgaNow');

// Correctly construct the logo path from the uploads directory
// If $settings['logo'] is empty or not set, use a default image path.
// Assuming 'img/iconiganow.png' is located relative to the web root.
$default_logo_fallback_path = 'img/iconiganow.png';
$logo_path = !empty($settings['logo']) ? '../uploads/' . htmlspecialchars($settings['logo']) : $default_logo_fallback_path;

$support_email = htmlspecialchars($settings['support_email'] ?? '#');
$support_phone = htmlspecialchars($settings['support_phone'] ?? '#');
$contact_address = htmlspecialchars($settings['contact_address'] ?? 'Kigali, Rwanda');
$facebook_link = htmlspecialchars($settings['facebook_link'] ?? '#');
$twitter_link = htmlspecialchars($settings['twitter_link'] ?? '#'); // Ensure this matches your DB column 'twitter_link'
$instagram_link = htmlspecialchars($settings['instagram_link'] ?? '#');
$linkedln_link = htmlspecialchars($settings['linkedln_link'] ?? '#');

?>
<footer class="bg-dark text-white py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-4 mb-4">
                <h5 class="fw-bold mb-3 text-white">
                    <img src="<?= $logo_path ?>" alt="<?= $platform_name ?> Logo"
                        style="width: 3rem; margin-right: 0.5rem;"
                        onerror="this.onerror=null; this.src='<?= $default_logo_fallback_path ?>';" />
                    <?= $platform_name ?>
                </h5>
                <p class="text-white-50 mb-4">
                    Connecting students with qualified tutors across Rwanda for personalized learning experiences.
                    Your success is our mission.
                </p>
                <div class="social-links">
                    <a href="<?= $facebook_link ?>" class="text-white me-3 fs-5" target="_blank"
                        rel="noopener noreferrer" aria-label="Facebook"><i class="fab fa-facebook"></i></a>
                    <a href="<?= $twitter_link ?>" class="text-white me-3 fs-5" target="_blank"
                        rel="noopener noreferrer" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                    <a href="<?= $instagram_link ?>" class="text-white me-3 fs-5" target="_blank"
                        rel="noopener noreferrer" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                    <a href="<?= $linkedln_link ?>" class="text-white me-3 fs-5" target="_blank"
                        rel="noopener noreferrer" aria-label="LinkedIn"><i class="fab fa-linkedin"></i></a>
                    <!-- LinkedIn was in the original, but not in your DB schema. Added a placeholder if needed. -->
                    <!-- <a href="#" class="text-white me-3 fs-5" aria-label="LinkedIn"><i class="fab fa-linkedin"></i></a>  -->
                </div>
            </div>
            <div class="col-lg-2 col-md-6 mb-4">
                <h6 class="fw-bold mb-3">For Students</h6>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="find-tutors.php" class="text-white-50 text-decoration-none">Find
                            Tutors</a></li>
                    <li class="mb-2"><a href="how-it-works.php" class="text-white-50 text-decoration-none">How it
                            Works</a></li>
                    <li class="mb-2"><a href="how-it-works.php#pricing"
                            class="text-white-50 text-decoration-none">Pricing</a></li>
                    <li class="mb-2"><a href="#" class="text-white-50 text-decoration-none">Subjects</a></li>
                </ul>
            </div>
            <div class="col-lg-2 col-md-6 mb-4">
                <h6 class="fw-bold mb-3">For Tutors</h6>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="become-tutor.php" class="text-white-50 text-decoration-none">Become a
                            Tutor</a></li>
                    <li class="mb-2"><a href="#" class="text-white-50 text-decoration-none">Resources</a></li>
                    <li class="mb-2"><a href="#" class="text-white-50 text-decoration-none">Support</a></li>
                    <!-- <li class="mb-2"><a href="#" class="text-white-50 text-decoration-none">Guidelines</a></li> -->
                </ul>
            </div>
            <div class="col-lg-2 col-md-6 mb-4">
                <h6 class="fw-bold mb-3">Support</h6>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="#" class="text-white-50 text-decoration-none">Help Center</a></li>
                    <li class="mb-2"><a href="contact-us.php" class="text-white-50 text-decoration-none">Contact Us</a>
                    </li>
                    <li class="mb-2"><a href="#" class="text-white-50 text-decoration-none">Safety</a></li>
                    <li class="mb-2"><a href="#" class="text-white-50 text-decoration-none">FAQ</a></li>
                </ul>
            </div>
            <div class="col-lg-2 col-md-6 mb-4">
                <h6 class="fw-bold mb-3">Company</h6>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="about-us.php" class="text-white-50 text-decoration-none">About Us</a></li>
                    <li class="mb-2"><a href="#" class="text-white-50 text-decoration-none">Careers</a></li>
                    <li class="mb-2"><a href="#" class="text-white-50 text-decoration-none">Privacy Policy</a></li>
                    <li class="mb-2"><a href="#" class="text-white-50 text-decoration-none">Terms of Service</a></li>
                </ul>
            </div>
        </div>
        <hr class="my-4 border-secondary">
        <div class="row align-items-center">
            <div class="col-md-6">
                <p class="mb-0 text-white-50">&copy; <?= date('Y') ?> <?= $platform_name ?>. All rights reserved.</p>
            </div>
            <div class="col-md-6 text-md-end">
                <p class="mb-0 text-white-50 text-center text-md-end" title="Crafted with passion and precision">
                    Powered by <img src="" alt="">
                    <a href="#" class="fw-bold text-white text-decoration-none">
                        <img src="img/elenanda-icon.png" alt="Kubana Kevin"
                            style="width: 30px; height: 30px; border-radius: 50%; margin: 0 5px;" loading="lazy">
                        Elevanda Ventures
                    </a>
                </p>
                <!-- <p class="mb-0 text-white-50 text-center text-md-end" title="Crafted with passion and precision">
                    Developed by
                    <i class="fas fa-user-cog text-success mx-1"></i>
                    <a href="mailto:kubanakevin@gmail.com" class="fw-bold text-white text-decoration-none">
                        Kubana Kevin
                    </a>
                </p> -->


            </div>
        </div>
    </div>
</footer>
<a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i class="bi bi-arrow-up"></i></a>

<!-- JavaScript Libraries -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"
    integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"
    xintegrity="sha384-geWF76RCwLtnZ8qwWowPQNguL3RmwHVBC9FhGdlKrxdiJJigb/j/68SIy3Te4Bkz"
    crossorigin="anonymous"></script>
<script src="lib/wow/wow.min.js"></script>
<script src="lib/easing/easing.min.js"></script>
<script src="lib/waypoints/waypoints.min.js"></script>
<script src="lib/owlcarousel/owl.carousel.min.js"></script>
<script src="js/main.js"></script>
</body>

</html>