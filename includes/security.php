<?php
require_once 'config.php';

/**
 * Encrypt sensitive data using AES-256-CBC
 */
function encrypt_data($data) {
    $iv_length = openssl_cipher_iv_length('aes-256-cbc');
    $iv = openssl_random_pseudo_bytes($iv_length);
    $encrypted = openssl_encrypt($data, 'aes-256-cbc', ENCRYPTION_KEY, 0, $iv);
    return base64_encode($iv . $encrypted);
}

/**
 * Decrypt data encrypted with encrypt_data()
 */
function decrypt_data($data) {
    $data = base64_decode($data);
    $iv_length = openssl_cipher_iv_length('aes-256-cbc');
    $iv = substr($data, 0, $iv_length);
    $encrypted = substr($data, $iv_length);
    return openssl_decrypt($encrypted, 'aes-256-cbc', ENCRYPTION_KEY, 0, $iv);
}

/**
 * Log activity to the database
 */
function log_activity($pdo, $user_id, $action, $details = null) {
    try {
        $stmt = $pdo->prepare("INSERT INTO activity_logs (user_id, action, details, ip_address) VALUES (?, ?, ?, ?)");
        $stmt->execute([$user_id, $action, $details, $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1']);
    } catch (Exception $e) {
        // Silent error for logging
    }
}

/**
 * Sanitize input
 */
function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

/**
 * CSRF Protection
 */
function get_csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf_token($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Auth Middleware
 */
function check_auth($role = null) {
    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit();
    }
    if ($role && $_SESSION['role'] !== $role) {
        header("Location: " . BASE_URL . "/index.php");
        exit();
    }
}

/**
 * Login Lockout Check
 */
function is_login_blocked($pdo, $ip, $email) {
    $threshold = MAX_LOGIN_ATTEMPTS;
    $minutes = LOCKOUT_TIME;
    
    $stmt = $pdo->prepare("
        SELECT COUNT(*) as failed_attempts 
        FROM activity_logs 
        WHERE action = 'Failed Login' 
        AND (ip_address = ? OR details LIKE ?) 
        AND created_at > (NOW() - INTERVAL ? MINUTE)
    ");
    
    $stmt->execute([$ip, "%email: $email%", $minutes]);
    $result = $stmt->fetch();
    
    return $result['failed_attempts'] >= $threshold;
}
?>
