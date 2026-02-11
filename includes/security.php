<?php
/**
 * includes/security.php
 * Fonctions de sécurité renforcée
 */

// ============================================
// SESSION SECURITY HEADERS
// ============================================

/**
 * Initialise les paramètres de sécurité de session
 */
function initSecureSession() {
    // Configuration session sécurisée
    $options = [
        'lifetime' => 1800,  // 30 minutes
        'path' => '/',
        'domain' => $_SERVER['HTTP_HOST'],
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',  // HTTPS only
        'httponly' => true,   // JavaScript no access
        'samesite' => 'Strict' // CSRF protection
    ];
    
    session_set_cookie_params($options);
    session_start();
}

// ============================================
// SECURITY HEADERS
// ============================================

/**
 * Configure les headers de sécurité HTTP
 */
function setSecurityHeaders() {
    // Prevent MIME type sniffing
    header('X-Content-Type-Options: nosniff');
    
    // Enable XSS protection
    header('X-XSS-Protection: 1; mode=block');
    
    // Prevent clickjacking
    header('X-Frame-Options: SAMEORIGIN');
    
    // Referrer Policy
    header('Referrer-Policy: strict-origin-when-cross-origin');
    
    // Permissions Policy (Feature Policy)
    header('Permissions-Policy: geolocation=(), microphone=(), camera=()');
    
    // Content Security Policy (basic)
    header("Content-Security-Policy: default-src 'self'; script-src 'self' 'unsafe-inline'; style-src 'self' 'unsafe-inline' https://fonts.googleapis.com; font-src 'self' https://fonts.gstatic.com; img-src 'self' data: https:; frame-src https://w.soundcloud.com;");
    
    // Strict Transport Security (HSTS)
    if (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') {
        header('Strict-Transport-Security: max-age=31536000; includeSubDomains');
    }
}

// ============================================
// INPUT SANITIZATION & VALIDATION
// ============================================

/**
 * Sanitize string input - prevent XSS
 * @param string $input Input to sanitize
 * @return string Sanitized input
 */
function sanitize($input) {
    if (!is_string($input)) {
        return '';
    }
    // Remove null bytes
    $input = str_replace(chr(0), '', $input);
    // Trim whitespace
    $input = trim($input);
    // HTML escape
    return htmlspecialchars($input, ENT_QUOTES, 'UTF-8');
}

/**
 * Sanitize for HTML output (prevents XSS)
 * @param string $text Text to output
 * @return string Escaped HTML
 */
function safeOutput($text) {
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}

/**
 * Validate email address
 * @param string $email Email to validate
 * @return bool True if valid
 */
function validateEmail($email) {
    $email = trim($email);
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Validate URL
 * @param string $url URL to validate
 * @return bool True if valid
 */
function validateUrl($url) {
    return filter_var($url, FILTER_VALIDATE_URL) !== false;
}

// ============================================
// CSRF TOKEN MANAGEMENT
// ============================================

/**
 * Generate CSRF token
 * @return string CSRF token
 */
function generateCSRFToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32)); // 64 char token
        $_SESSION['csrf_token_time'] = time();
    }
    return $_SESSION['csrf_token'];
}

/**
 * Verify CSRF token
 * @param string $token Token to verify
 * @return bool True if valid
 */
function verifyCSRFToken($token) {
    // Check token exists
    if (!isset($_SESSION['csrf_token']) || empty($token)) {
        return false;
    }
    
    // Check token matches
    if (!hash_equals($_SESSION['csrf_token'], $token)) {
        return false;
    }
    
    // Check token not expired (1 hour)
    if (isset($_SESSION['csrf_token_time']) && (time() - $_SESSION['csrf_token_time']) > 3600) {
        return false;
    }
    
    return true;
}

/**
 * Refresh CSRF token after successful form submission
 */
function refreshCSRFToken() {
    unset($_SESSION['csrf_token']);
    unset($_SESSION['csrf_token_time']);
    return generateCSRFToken();
}

// ============================================
// FILE UPLOAD SECURITY
// ============================================

/**
 * Validate file upload
 * @param array $file $_FILES array element
 * @param array $allowed_extensions Allowed file extensions
 * @param int $max_size Max file size in bytes
 * @return array|bool Array with validation result or false
 */
function validateFileUpload($file, $allowed_extensions = ['mp3', 'wav'], $max_size = 52428800) {
    // Check if file was uploaded without errors
    if (!isset($file['error']) || $file['error'] !== UPLOAD_ERR_OK) {
        return ['valid' => false, 'error' => 'Upload error'];
    }
    
    // Check file size
    if ($file['size'] > $max_size) {
        return ['valid' => false, 'error' => 'File too large'];
    }
    
    // Check file size is not empty
    if ($file['size'] <= 0) {
        return ['valid' => false, 'error' => 'File is empty'];
    }
    
    // Check file extension
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowed_extensions, true)) {
        return ['valid' => false, 'error' => 'Invalid file type'];
    }
    
    // Check MIME type
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime_type = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);
    
    $allowed_mimes = [
        'audio/mpeg',   // mp3
        'audio/wav',    // wav
        'audio/x-wav'   // wav alternative
    ];
    
    if (!in_array($mime_type, $allowed_mimes, true)) {
        return ['valid' => false, 'error' => 'Invalid MIME type'];
    }
    
    return ['valid' => true, 'mime' => $mime_type];
}

/**
 * Generate safe filename
 * @param string $filename Original filename
 * @return string Safe filename
 */
function generateSafeFilename($filename) {
    $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
    $name = pathinfo($filename, PATHINFO_FILENAME);
    
    // Remove special chars
    $name = preg_replace('/[^a-zA-Z0-9_-]/', '', $name);
    
    // Limit length
    $name = substr($name, 0, 30);
    
    // Add random suffix to prevent overwrite
    return $name . '_' . bin2hex(random_bytes(8)) . '.' . $ext;
}

// ============================================
// PASSWORD SECURITY
// ============================================

/**
 * Hash password securely
 * @param string $password Password to hash
 * @return string Hashed password
 */
function hashPassword($password) {
    return password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
}

/**
 * Verify password
 * @param string $password Plain password
 * @param string $hash Hashed password
 * @return bool True if matches
 */
function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}

/**
 * Check if password needs rehashing
 * @param string $hash Hashed password
 * @return bool True if rehash needed
 */
function passwordNeedsRehash($hash) {
    return password_needs_rehash($hash, PASSWORD_BCRYPT, ['cost' => 12]);
}

// ============================================
// RATE LIMITING (Simple in-memory)
// ============================================

/**
 * Check rate limit for login attempts
 * @param string $identifier IP or username
 * @param int $max_attempts Max attempts allowed
 * @param int $window Time window in seconds
 * @return bool True if within limit
 */
function checkRateLimit($identifier, $max_attempts = 5, $window = 900) {
    $key = 'rate_limit_' . md5($identifier);
    
    if (!isset($_SESSION[$key])) {
        $_SESSION[$key] = ['attempts' => 0, 'first_attempt' => time()];
    }
    
    $data = $_SESSION[$key];
    $elapsed = time() - $data['first_attempt'];
    
    // Reset if window expired
    if ($elapsed > $window) {
        $_SESSION[$key] = ['attempts' => 0, 'first_attempt' => time()];
        return true;
    }
    
    // Increment attempts
    $_SESSION[$key]['attempts']++;
    
    return $_SESSION[$key]['attempts'] <= $max_attempts;
}

/**
 * Get client IP address (safe)
 * @return string Client IP
 */
function getClientIp() {
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
        return sanitize($_SERVER['HTTP_CLIENT_IP']);
    } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        // Handle multiple IPs (take first)
        $ips = explode(',', $_SERVER['HTTP_X_FORWARDED_FOR']);
        return sanitize(trim($ips[0]));
    } else {
        return sanitize($_SERVER['REMOTE_ADDR'] ?? 'Unknown');
    }
}

// ============================================
// LOGGING & ERROR HANDLING
// ============================================

/**
 * Log security event
 * @param string $type Type of event
 * @param string $message Event message
 * @param string $severity Severity level (INFO, WARNING, ERROR)
 */
function logSecurityEvent($type, $message, $severity = 'INFO') {
    $log_file = __DIR__ . '/../logs/security.log';
    
    // Create logs directory if doesn't exist
    if (!is_dir(dirname($log_file))) {
        mkdir(dirname($log_file), 0750, true);
    }
    
    $timestamp = date('Y-m-d H:i:s');
    $ip = getClientIp();
    $log_entry = "[$timestamp] [$severity] [$type] IP: $ip | $message\n";
    
    error_log($log_entry, 3, $log_file);
}

/**
 * Handle errors securely (no info leak)
 * @param int $errno Error number
 * @param string $errstr Error string
 * @param string $errfile File where error occurred
 * @param int $errline Line number
 */
function secureErrorHandler($errno, $errstr, $errfile, $errline) {
    $log_message = "Error: $errstr in $errfile on line $errline";
    logSecurityEvent('PHP_ERROR', $log_message, 'ERROR');
    
    // Don't expose errors to user
    if (!DEBUG_MODE) {
        die('An error occurred. Please contact administrator.');
    }
    
    return true;
}

// Set custom error handler
set_error_handler('secureErrorHandler');

?>
