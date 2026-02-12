<?php
require 'header.php';
require '../config/database.php';

if (!isset($_GET['id'])) {
    header("Location: admin_scholarships.php");
    exit;
}

$id = (int)$_GET['id'];
$db = (new Database())->getConnection();

$query = "SELECT s.*, sc.name as school_name, sc.logo as school_logo, 
                 sc.contact_email as school_email, sc.contact_phone as school_phone,
                 sc.website as school_website, sc.location as school_location
          FROM scholarships s 
          LEFT JOIN schools sc ON s.school_id = sc.id 
          WHERE s.id = ?";
$stmt = $db->prepare($query);
$stmt->execute([$id]);
$scholarship = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$scholarship) {
    echo "<div class='container py-5'>
            <div class='alert alert-danger'>Scholarship not found!</div>
            <a href='admin_scholarships.php' class='btn btn-primary'>Back to Scholarships</a>
          </div>";
    require 'footer.php';
    exit;
}

$deadline = strtotime($scholarship['application_deadline']);
$now = time();
$daysLeft = floor(($deadline - $now) / (60 * 60 * 24));
$isExpired = $daysLeft < 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($scholarship['title']); ?> - Scholarship Details</title>
    <style>
        .dashboard-wrapper {
            background: #f5f7fb;
            min-height: 100vh;
        }
        
        .dashboard-content {
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .page-header {
            background: white;
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 30px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .deadline-alert {
            background: <?php echo $isExpired ? '#fff5f5' : ($daysLeft < 7 ? '#fffaf0' : '#f0fff4'); ?>;
            border: 2px solid <?php echo $isExpired ? '#fed7d7' : ($daysLeft < 7 ? '#fbd38d' : '#c6f6d5'); ?>;
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 30px;
            text-align: center;
            box-shadow: 0 3px 10px rgba(0,0,0,0.05);
        }
        
        .deadline-alert h3 {
            color: <?php echo $isExpired ? '#e53e3e' : ($daysLeft < 7 ? '#d69e2e' : '#38a169'); ?>;
            margin-bottom: 10px;
        }
        
        .deadline-countdown {
            font-size: 2rem;
            font-weight: 700;
            color: <?php echo $isExpired ? '#c53030' : ($daysLeft < 7 ? '#b7791f' : '#2f855a'); ?>;
            margin: 10px 0;
        }
        
        .scholarship-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        }
        
        .school-header {
            display: flex;
            align-items: center;
            gap: 25px;
            margin-bottom: 30px;
            padding-bottom: 25px;
            border-bottom: 2px solid #f1f5f9;
        }
        
        .school-logo-large {
            width: 120px;
            height: 120px;
            border-radius: 12px;
            object-fit: cover;
            border: 3px solid #e2e8f0;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        }
        
        .school-info h1 {
            color: #2d3748;
            margin-bottom: 8px;
            font-weight: 700;
        }
        
        .school-info .school-name {
            color: #4a5568;
            font-size: 1.2rem;
            margin-bottom: 10px;
        }
        
        .scholarship-details-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
            margin-bottom: 30px;
        }
        
        .detail-card {
            background: #f8fafc;
            border-radius: 12px;
            padding: 20px;
            border: 1px solid #e2e8f0;
        }
        
        .detail-title {
            color: #4a5568;
            font-weight: 600;
            margin-bottom: 10px;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .detail-content {
            color: #2d3748;
            font-size: 1rem;
            line-height: 1.5;
        }
        
        .content-section {
            margin-bottom: 35px;
        }
        
        .section-title {
            color: #2d3748;
            font-weight: 700;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid #edf2f7;
            font-size: 1.3rem;
        }
        
        .content-box {
            background: #f8fafc;
            border-radius: 12px;
            padding: 25px;
            border: 1px solid #e2e8f0;
            line-height: 1.6;
            color: #4a5568;
        }
        
        .contact-info {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            margin-top: 25px;
            padding-top: 25px;
            border-top: 2px solid #f1f5f9;
        }
        
        .contact-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 18px;
            background: white;
            border-radius: 10px;
            border: 1px solid #e2e8f0;
            min-width: 200px;
        }
        
        .contact-icon {
            color: #667eea;
            font-size: 1.2rem;
            width: 40px;
            height: 40px;
            background: #ebf4ff;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .contact-text {
            flex: 1;
        }
        
        .contact-label {
            font-size: 0.85rem;
            color: #718096;
            margin-bottom: 3px;
        }
        
        .contact-value {
            color: #2d3748;
            font-weight: 500;
            font-size: 0.95rem;
        }
        
        .action-buttons {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin-top: 40px;
            padding-top: 30px;
            border-top: 2px solid #f1f5f9;
        }
        
        .btn-apply {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 15px 40px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 1.1rem;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
            transition: all 0.3s ease;
        }
        
        .btn-apply:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
            color: white;
        }
        
        .btn-secondary {
            background: #718096;
            color: white;
            border: none;
            padding: 15px 30px;
            border-radius: 10px;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .btn-secondary:hover {
            background: #4a5568;
            color: white;
        }
        
        .status-badge {
            display: inline-flex;
            align-items: center;
            padding: 8px 16px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.9rem;
            margin-left: 15px;
        }
        
        .status-active {
            background: #d1fae5;
            color: #065f46;
        }
        
        .status-inactive {
            background: #fee2e2;
            color: #991b1b;
        }
        
        .back-button {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #4a5568;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.3s ease;
        }
        
        .back-button:hover {
            color: #2d3748;
            gap: 12px;
        }
        
        .application-method-badge {
            display: inline-flex;
            align-items: center;
            padding: 6px 12px;
            border-radius: 15px;
            font-weight: 500;
            font-size: 0.85rem;
            margin-left: 10px;
        }
        
        .method-external {
            background: #bee3f8;
            color: #2c5282;
        }
        
        .method-internal {
            background: #fed7d7;
            color: #742a2a;
        }
        
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 15px;
            margin-top: 20px;
        }
        
        .info-item {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid #e2e8f0;
        }
        
        .info-item:last-child {
            border-bottom: none;
        }
        
        .info-label {
            color: #718096;
            font-weight: 500;
        }
        
        .info-value {
            color: #2d3748;
            font-weight: 600;
        }
        
        .amount-badge {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: white;
            padding: 8px 16px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 1.1rem;
        }
    </style>
</head>
<body>
    <div class="dashboard-wrapper">
        <div class="container-fluid dashboard-content py-4">
            <!-- Page Header -->
            <div class="page-header">
                <div>
                    <h2 class="fw-bold text-primary mb-2">Scholarship Details</h2>
                    <p class="text-muted mb-0">Complete information about this scholarship</p>
                </div>
                <a href="admin_scholarships.php" class="back-button">
                    <i class="fas fa-arrow-left"></i> Back to Scholarships
                </a>
            </div>

            <!-- Deadline Alert -->
            <div class="deadline-alert">
                <h3>
                    <i class="fas fa-clock me-2"></i>
                    Application Deadline: <?php echo date('F d, Y', $deadline); ?>
                </h3>
                <div class="deadline-countdown">
                    <?php if ($isExpired): ?>
                        <span>EXPIRED</span>
                    <?php elseif ($daysLeft == 0): ?>
                        <span>ENDS TODAY</span>
                    <?php else: ?>
                        <span><?php echo $daysLeft; ?> DAYS LEFT</span>
                    <?php endif; ?>
                </div>
                <p class="text-muted mb-0">
                    <?php if ($isExpired): ?>
                        <i class="fas fa-exclamation-circle me-1"></i> This scholarship application period has ended
                    <?php elseif ($daysLeft == 0): ?>
                        <i class="fas fa-exclamation-triangle me-1"></i> Last day to apply!
                    <?php elseif ($daysLeft < 7): ?>
                        <i class="fas fa-exclamation-triangle me-1"></i> Only <?php echo $daysLeft; ?> days remaining to apply
                    <?php else: ?>
                        <i class="fas fa-check-circle me-1"></i> <?php echo $daysLeft; ?> days remaining to apply
                    <?php endif; ?>
                </p>
            </div>

            <!-- Main Scholarship Card -->
            <div class="scholarship-card">
                <!-- School Header -->
                <div class="school-header">
                    <div>
                        <?php if ($scholarship['school_logo']): ?>
                            <img src="../uploads/schools/<?php echo htmlspecialchars($scholarship['school_logo']); ?>" 
                                 alt="School Logo" class="school-logo-large">
                        <?php else: ?>
                            <div class="school-logo-large bg-light d-flex align-items-center justify-content-center">
                                <i class="fas fa-school fa-3x text-muted"></i>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="school-info" style="flex: 1;">
                        <h1><?php echo htmlspecialchars($scholarship['title']); ?></h1>
                        <div class="school-name">
                            <i class="fas fa-school me-2"></i>
                            <?php echo htmlspecialchars($scholarship['school_name']); ?>
                        </div>
                        <div class="d-flex align-items-center gap-3 mt-2">
                            <?php if ($scholarship['location']): ?>
                                <span class="d-flex align-items-center gap-2 text-muted">
                                    <i class="fas fa-map-marker-alt"></i>
                                    <?php echo htmlspecialchars($scholarship['location']); ?>
                                </span>
                            <?php endif; ?>
                            
                            <span class="status-badge <?php echo $scholarship['is_active'] ? 'status-active' : 'status-inactive'; ?>">
                                <i class="fas fa-circle me-1" style="font-size: 0.7rem;"></i>
                                <?php echo $scholarship['is_active'] ? 'Active' : 'Inactive'; ?>
                            </span>
                            
                            <span class="application-method-badge <?php echo $scholarship['application_method'] === 'external_link' ? 'method-external' : 'method-internal'; ?>">
                                <i class="fas fa-<?php echo $scholarship['application_method'] === 'external_link' ? 'external-link-alt' : 'file-alt'; ?> me-1"></i>
                                <?php echo $scholarship['application_method'] === 'external_link' ? 'External Application' : 'Internal Form'; ?>
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Scholarship Amount -->
                <?php if ($scholarship['scholarship_amount']): ?>
                    <div class="text-center mb-4">
                        <span class="amount-badge">
                            <i class="fas fa-award me-2"></i>
                            <?php echo htmlspecialchars($scholarship['scholarship_amount']); ?>
                        </span>
                    </div>
                <?php endif; ?>

                <!-- Quick Details Grid -->
                <div class="scholarship-details-grid">
                    <div class="detail-card">
                        <div class="detail-title">Application Deadline</div>
                        <div class="detail-content">
                            <i class="fas fa-calendar-alt me-2"></i>
                            <?php echo date('F d, Y', $deadline); ?>
                        </div>
                    </div>
                    
                    <div class="detail-card">
                        <div class="detail-title">School Location</div>
                        <div class="detail-content">
                            <i class="fas fa-map-marker-alt me-2"></i>
                            <?php echo htmlspecialchars($scholarship['school_location']); ?>
                        </div>
                    </div>
                    
                    <div class="detail-card">
                        <div class="detail-title">Created Date</div>
                        <div class="detail-content">
                            <i class="fas fa-calendar-plus me-2"></i>
                            <?php echo date('F d, Y', strtotime($scholarship['created_at'])); ?>
                        </div>
                    </div>
                </div>

                <!-- Short Description -->
                <div class="content-section">
                    <h3 class="section-title">Overview</h3>
                    <div class="content-box">
                        <?php echo nl2br(htmlspecialchars($scholarship['short_description'])); ?>
                    </div>
                </div>

                <!-- Full Description -->
                <div class="content-section">
                    <h3 class="section-title">Full Description</h3>
                    <div class="content-box">
                        <?php echo nl2br(htmlspecialchars($scholarship['full_description'])); ?>
                    </div>
                </div>

                <!-- Eligibility Criteria -->
                <div class="content-section">
                    <h3 class="section-title">Eligibility Criteria</h3>
                    <div class="content-box">
                        <?php echo nl2br(htmlspecialchars($scholarship['eligibility_criteria'])); ?>
                    </div>
                </div>

                <!-- Additional Information -->
                <div class="content-section">
                    <h3 class="section-title">Additional Information</h3>
                    <div class="content-box">
                        <div class="info-grid">
                            <div class="info-item">
                                <span class="info-label">Application Method:</span>
                                <span class="info-value">
                                    <?php if ($scholarship['application_method'] === 'external_link'): ?>
                                        <span class="badge bg-info">External Link</span>
                                    <?php else: ?>
                                        <span class="badge bg-warning">Internal Form</span>
                                    <?php endif; ?>
                                </span>
                            </div>
                            
                            <div class="info-item">
                                <span class="info-label">Status:</span>
                                <span class="info-value">
                                    <?php if ($scholarship['is_active']): ?>
                                        <span class="badge bg-success">Active</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger">Inactive</span>
                                    <?php endif; ?>
                                </span>
                            </div>
                            
                            <div class="info-item">
                                <span class="info-label">Days Remaining:</span>
                                <span class="info-value <?php echo $daysLeft < 7 ? 'text-danger' : 'text-success'; ?>">
                                    <?php echo $daysLeft; ?> days
                                </span>
                            </div>
                            
                            <div class="info-item">
                                <span class="info-label">Last Updated:</span>
                                <span class="info-value">
                                    <?php echo date('M d, Y', strtotime($scholarship['updated_at'] ?: $scholarship['created_at'])); ?>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- School Contact Information -->
                <?php if ($scholarship['school_email'] || $scholarship['school_phone'] || $scholarship['school_website']): ?>
                    <div class="content-section">
                        <h3 class="section-title">School Contact Information</h3>
                        <div class="contact-info">
                            <?php if ($scholarship['school_email']): ?>
                                <div class="contact-item">
                                    <div class="contact-icon">
                                        <i class="fas fa-envelope"></i>
                                    </div>
                                    <div class="contact-text">
                                        <div class="contact-label">Email</div>
                                        <div class="contact-value">
                                            <a href="mailto:<?php echo htmlspecialchars($scholarship['school_email']); ?>">
                                                <?php echo htmlspecialchars($scholarship['school_email']); ?>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?>
                            
                            <?php if ($scholarship['school_phone']): ?>
                                <div class="contact-item">
                                    <div class="contact-icon">
                                        <i class="fas fa-phone"></i>
                                    </div>
                                    <div class="contact-text">
                                        <div class="contact-label">Phone</div>
                                        <div class="contact-value"><?php echo htmlspecialchars($scholarship['school_phone']); ?></div>
                                    </div>
                                </div>
                            <?php endif; ?>
                            
                            <?php if ($scholarship['school_website']): ?>
                                <div class="contact-item">
                                    <div class="contact-icon">
                                        <i class="fas fa-globe"></i>
                                    </div>
                                    <div class="contact-text">
                                        <div class="contact-label">Website</div>
                                        <div class="contact-value">
                                            <a href="<?php echo htmlspecialchars($scholarship['school_website']); ?>" target="_blank">
                                                Visit Website
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Action Buttons -->
                <div class="action-buttons">
                    <a href="admin_scholarships.php" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-2"></i> Back to List
                    </a>
                    
                    <?php if ($scholarship['application_method'] === 'external_link' && !empty($scholarship['application_url']) && !$isExpired): ?>
                        <a href="<?php echo htmlspecialchars($scholarship['application_url']); ?>" 
                           target="_blank" class="btn-apply">
                            <i class="fas fa-external-link-alt me-2"></i> Apply Now
                        </a>
                    <?php elseif (!$isExpired): ?>
                        <button class="btn-apply" onclick="alert('Internal application form will be available soon.')">
                            <i class="fas fa-file-alt me-2"></i> Apply Now
                        </button>
                    <?php endif; ?>
                    
                    <a href="edit_scholarship.php?id=<?php echo $scholarship['id']; ?>" 
                       class="btn btn-primary">
                        <i class="fas fa-edit me-2"></i> Edit Scholarship
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script>
    // Add animation to deadline countdown
    document.addEventListener('DOMContentLoaded', function() {
        const countdown = document.querySelector('.deadline-countdown');
        if (countdown) {
            countdown.style.opacity = '0';
            countdown.style.transform = 'translateY(-10px)';
            
            setTimeout(() => {
                countdown.style.transition = 'all 0.5s ease';
                countdown.style.opacity = '1';
                countdown.style.transform = 'translateY(0)';
            }, 300);
        }
        
        // Add hover effects to contact items
        const contactItems = document.querySelectorAll('.contact-item');
        contactItems.forEach(item => {
            item.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-3px)';
                this.style.boxShadow = '0 5px 15px rgba(0,0,0,0.1)';
                this.style.transition = 'all 0.3s ease';
            });
            
            item.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
                this.style.boxShadow = 'none';
            });
        });
        
        // Add smooth scroll to sections
        const sectionTitles = document.querySelectorAll('.section-title');
        sectionTitles.forEach(title => {
            title.style.cursor = 'pointer';
            title.addEventListener('click', function() {
                const content = this.nextElementSibling;
                if (content.style.maxHeight && content.style.maxHeight !== '0px') {
                    content.style.maxHeight = '0';
                    content.style.opacity = '0';
                } else {
                    content.style.maxHeight = content.scrollHeight + 'px';
                    content.style.opacity = '1';
                }
            });
        });
    });
    </script>
    
    <?php require 'footer.php'; ?>
</body>
</html>