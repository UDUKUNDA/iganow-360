<?php
// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Database configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'iganow_db');
define('DB_USER', 'root');
define('DB_PASS', '');

// Site configuration
define('SITE_NAME', 'IgaNow');
define('SITE_URL', 'http://localhost/iganow-tutor-marketplace');
define('UPLOAD_PATH', 'uploads/');
define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5MB

// Email configuration
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USERNAME', 'your-email@gmail.com');
define('SMTP_PASSWORD', 'your-app-password');
define('FROM_EMAIL', 'noreply@iganow.com');
define('FROM_NAME', 'IgaNow');

// Payment configuration
define('MTN_MOMO_API_KEY', 'your-mtn-api-key');
define('AIRTEL_MONEY_API_KEY', 'your-airtel-api-key');

// Security settings
define('PASSWORD_MIN_LENGTH', 6);
define('SESSION_TIMEOUT', 3600); // 1 hour
define('MAX_LOGIN_ATTEMPTS', 5);
define('LOGIN_LOCKOUT_TIME', 900); // 15 minutes

// Platform settings
define('DEFAULT_COMMISSION_RATE', 15.00);
define('MIN_HOURLY_RATE', 1000);
define('MAX_HOURLY_RATE', 50000);
define('DEFAULT_SESSION_DURATION', 60);

// Helper functions
function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

function getUserType() {
    return $_SESSION['user_type'] ?? null;
}

function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: ' . SITE_URL . '/login.php');
        exit();
    }
}

function requireUserType($type) {
    requireLogin();
    if (getUserType() !== $type) {
        header('Location: ' . SITE_URL . '/dashboard.php');
        exit();
    }
}

function formatCurrency($amount, $currency = 'RWF') {
    return $currency . ' ' . number_format($amount, 0);
}

function timeAgo($datetime) {
    $time = time() - strtotime($datetime);
    
    if ($time < 60) return 'just now';
    if ($time < 3600) return floor($time/60) . ' min ago';
    if ($time < 86400) return floor($time/3600) . ' hr ago';
    if ($time < 2592000) return floor($time/86400) . ' days ago';
    if ($time < 31536000) return floor($time/2592000) . ' months ago';
    return floor($time/31536000) . ' years ago';
}

function sanitizeInput($input) {
    return htmlspecialchars(strip_tags(trim($input)), ENT_QUOTES, 'UTF-8');
}

function generateToken($length = 32) {
    return bin2hex(random_bytes($length));
}

function sendEmail($to, $subject, $body, $isHTML = true) {
    // Email sending implementation
    // This would integrate with your preferred email service
    return true; // Placeholder
}

function logActivity($user_id, $action, $details = null) {
    try {
        $database = new Database();
        $db = $database->getConnection();
        
        $query = "INSERT INTO audit_logs (admin_id, action, table_name, record_id, ip_address, user_agent, created_at) 
                  VALUES (?, ?, ?, ?, ?, ?, NOW())";
        $stmt = $db->prepare($query);
        $stmt->execute([
            $user_id,
            $action,
            'system',
            null,
            $_SERVER['REMOTE_ADDR'] ?? 'unknown',
            $_SERVER['HTTP_USER_AGENT'] ?? 'unknown'
        ]);
    } catch (Exception $e) {
        error_log("Failed to log activity: " . $e->getMessage());
    }
}

function getPlatformSetting($key, $default = null) {
    try {
        $database = new Database();
        $db = $database->getConnection();
        
        $query = "SELECT setting_value, setting_type FROM platform_settings WHERE setting_key = ?";
        $stmt = $db->prepare($query);
        $stmt->execute([$key]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($result) {
            $value = $result['setting_value'];
            switch ($result['setting_type']) {
                case 'boolean':
                    return filter_var($value, FILTER_VALIDATE_BOOLEAN);
                case 'number':
                    return is_numeric($value) ? (float)$value : $default;
                case 'json':
                    return json_decode($value, true) ?: $default;
                default:
                    return $value;
            }
        }
        
        return $default;
    } catch (Exception $e) {
        return $default;
    }
}

function setPlatformSetting($key, $value, $type = 'string') {
    try {
        $database = new Database();
        $db = $database->getConnection();
        
        if ($type === 'json') {
            $value = json_encode($value);
        } elseif ($type === 'boolean') {
            $value = $value ? 'true' : 'false';
        }
        
        $query = "INSERT INTO platform_settings (setting_key, setting_value, setting_type, updated_at) 
                  VALUES (?, ?, ?, NOW()) 
                  ON DUPLICATE KEY UPDATE setting_value = ?, setting_type = ?, updated_at = NOW()";
        $stmt = $db->prepare($query);
        $stmt->execute([$key, $value, $type, $value, $type]);
        
        return true;
    } catch (Exception $e) {
        return false;
    }
}

// Error handling
function handleError($errno, $errstr, $errfile, $errline) {
    error_log("Error: [$errno] $errstr in $errfile on line $errline");
    
    if (!(error_reporting() & $errno)) {
        return false;
    }
    
    // Don't show errors to users in production
    if (defined('ENVIRONMENT') && ENVIRONMENT === 'production') {
        return true;
    }
    
    return false;
}

set_error_handler('handleError');

// Timezone
date_default_timezone_set('Africa/Kigali');

// Security headers
if (!headers_sent()) {
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: DENY');
    header('X-XSS-Protection: 1; mode=block');
    header('Referrer-Policy: strict-origin-when-cross-origin');
}
?>
