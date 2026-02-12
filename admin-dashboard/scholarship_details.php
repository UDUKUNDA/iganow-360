<?php
require '../config/database.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$db = (new Database())->getConnection();

$query = "SELECT s.*, sc.name as school_name, sc.logo as school_logo, 
                 sc.contact_email as school_email, sc.contact_phone as school_phone,
                 sc.website as school_website
          FROM scholarships s 
          JOIN schools sc ON s.school_id = sc.id 
          WHERE s.id = ?";
$stmt = $db->prepare($query);
$stmt->execute([$id]);
$scholarship = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$scholarship) {
    die("Scholarship not found!");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($scholarship['title']); ?> - Scholarship Details</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 40px 0;
        }
        
        .scholarship-detail-container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            overflow: hidden;
            margin: 0 auto;
            max-width: 900px;
        }
        
        .detail-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 40px;
            position: relative;
        }
        
        .school-logo-large {
            width: 100px;
            height: 100px;
            border-radius: 15px;
            object-fit: cover;
            border: 5px solid white;
            margin-bottom: 20px;
            background: white;
        }
        
        .detail-body {
            padding: 40px;
        }
        
        .section-title {
            color: #667eea;
            font-weight: 600;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid #e0e0e0;
        }
        
        .detail-content {
            line-height: 1.8;
            color: #333;
        }
        
        .info-box {
            background: #f7f9fc;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            border-left: 4px solid #667eea;
        }
        
        .info-item {
            display: flex;
            align-items: center;
            margin-bottom: 10px;
        }
        
        .info-item i {
            width: 30px;
            color: #667eea;
        }
        
        .apply-button {
            background: linear-gradient(135deg, #48bb78 0%, #38a169 100%);
            color: white;
            border: none;
            padding: 15px 40px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
            margin-top: 20px;
        }
        
        .apply-button:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(72, 187, 120, 0.3);
            color: white;
        }
        
        .back-button {
            position: absolute;
            top: 20px;
            left: 20px;
            background: rgba(255,255,255,0.2);
            border: none;
            color: white;
            padding: 10px 20px;
            border-radius: 50px;
            text-decoration: none;
            transition: all 0.3s ease;
        }
        
        .back-button:hover {
            background: rgba(255,255,255,0.3);
            color: white;
        }
    </style>
</head>
<body>
    <div class="scholarship-detail-container">
        <div class="detail-header text-center">
            <a href="admin_scholarships.php" class="back-button">
                <i class="fas fa-arrow-left me-2"></i> Back to List
            </a>
            
            <?php if ($scholarship['school_logo']): ?>
                <img src="../uploads/schools/<?php echo htmlspecialchars($scholarship['school_logo']); ?>" 
                     alt="<?php echo htmlspecialchars($scholarship['school_name']); ?>" 
                     class="school-logo-large">
            <?php else: ?>
                <div class="school-logo-large d-inline-flex align-items-center justify-content-center bg-light">
                    <i class="fas fa-school fa-3x text-muted"></i>
                </div>
            <?php endif; ?>
            
            <h1 class="display-5 fw-bold"><?php echo htmlspecialchars($scholarship['title']); ?></h1>
            <h3 class="fw-normal opacity-90"><?php echo htmlspecialchars($scholarship['school_name']); ?></h3>
        </div>
        
        <div class="detail-body">
            <div class="info-box">
                <h5 class="section-title">Basic Information</h5>
                <div class="row">
                    <div class="col-md-6">
                        <div class="info-item">
                            <i class="fas fa-map-marker-alt"></i>
                            <span><strong>Location:</strong> <?php echo htmlspecialchars($scholarship['location']); ?></span>
                        </div>
                        <div class="info-item">
                            <i class="fas fa-calendar-alt"></i>
                            <span><strong>Deadline:</strong> <?php echo date('F d, Y', strtotime($scholarship['application_deadline'])); ?></span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-item">
                            <i class="fas fa-money-bill-wave"></i>
                            <span><strong>Amount:</strong> <?php echo htmlspecialchars($scholarship['scholarship_amount']); ?></span>
                        </div>
                        <div class="info-item">
                            <i class="fas fa-link"></i>
                            <span><strong>Application:</strong> 
                                <?php if ($scholarship['application_method'] === 'external_link'): ?>
                                    External Link
                                <?php else: ?>
                                    Internal Form
                                <?php endif; ?>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="mb-4">
                <h5 class="section-title">Description</h5>
                <div class="detail-content">
                    <?php echo nl2br(htmlspecialchars($scholarship['full_description'])); ?>
                </div>
            </div>
            
            <div class="mb-4">
                <h5 class="section-title">Eligibility Criteria</h5>
                <div class="detail-content">
                    <?php echo nl2br(htmlspecialchars($scholarship['eligibility_criteria'])); ?>
                </div>
            </div>
            
            <div class="info-box">
                <h5 class="section-title">School Contact Information</h5>
                <div class="row">
                    <?php if ($scholarship['school_email']): ?>
                    <div class="col-md-6">
                        <div class="info-item">
                            <i class="fas fa-envelope"></i>
                            <span><?php echo htmlspecialchars($scholarship['school_email']); ?></span>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <?php if ($scholarship['school_phone']): ?>
                    <div class="col-md-6">
                        <div class="info-item">
                            <i class="fas fa-phone"></i>
                            <span><?php echo htmlspecialchars($scholarship['school_phone']); ?></span>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <?php if ($scholarship['school_website']): ?>
                    <div class="col-12">
                        <div class="info-item">
                            <i class="fas fa-globe"></i>
                            <span><a href="<?php echo htmlspecialchars($scholarship['school_website']); ?>" 
                                   target="_blank"><?php echo htmlspecialchars($scholarship['school_website']); ?></a></span>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <?php if ($scholarship['application_method'] === 'external_link' && $scholarship['application_url']): ?>
                <div class="text-center">
                    <a href="<?php echo htmlspecialchars($scholarship['application_url']); ?>" 
                       target="_blank" class="apply-button">
                        <i class="fas fa-external-link-alt me-2"></i> Apply Now (External Form)
                    </a>
                    <p class="text-muted mt-2">You will be redirected to the external application form</p>
                </div>
            <?php elseif ($scholarship['application_method'] === 'internal'): ?>
                <div class="text-center">
                    <button class="apply-button" onclick="alert('Internal application system coming soon!')">
                        <i class="fas fa-file-alt me-2"></i> Apply Internally
                    </button>
                    <p class="text-muted mt-2">Internal application system is under development</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>