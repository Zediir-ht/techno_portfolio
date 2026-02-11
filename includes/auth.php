<?php
/**
 * includes/auth.php
 * Gestion de l'authentification admin avec sécurité renforcée
 */

require_once __DIR__ . '/security.php';
require_once __DIR__ . '/../db.php';

// ============================================
// SESSION SECURITY
// ============================================

/**
 * Initializes secure session
 */
function initAuthSession() {
    if (session_status() === PHP_SESSION_NONE) {
        initSecureSession();
    }
}

/**
 * Verify session integrity
 * @return bool True if session is valid
 */
function verifySessionIntegrity() {
    // Check session exists
    if (!isset($_SESSION['admin_id']) || !isset($_SESSION['session_ip'])) {
        return false;
    }
    
    // Verify IP hasn't changed (basic protection against session hijacking)
    $current_ip = getClientIp();
    if ($_SESSION['session_ip'] !== $current_ip) {
        logSecurityEvent('SESSION', 'IP mismatch - possible session hijacking', 'WARNING');
        return false;
    }
    
    // Check session timeout (30 minutes)
    if (isset($_SESSION['last_activity'])) {
        $timeout = 1800;
        if ((time() - $_SESSION['last_activity']) > $timeout) {
            logSecurityEvent('SESSION', 'Session timeout', 'INFO');
            destroySession();
            return false;
        }
    }
    
    // Update last activity
    $_SESSION['last_activity'] = time();
    
    return true;
}

/**
 * Check if user is logged in
 * @return bool True if logged in
 */
function isLoggedIn() {
    if (session_status() === PHP_SESSION_NONE) {
        initAuthSession();
    }
    
    return isset($_SESSION['admin_id']) && !empty($_SESSION['admin_id']) && verifySessionIntegrity();
}

/**
 * Require login - redirect if not logged in
 */
function requireLogin() {
    if (!isLoggedIn()) {
        // Clear any invalid session data
        destroySession();
        header('Location: ' . BASE_URL . 'admin/login.php?expired=1');
        exit;
    }
}

// ============================================
// AUTHENTICATION
// ============================================

/**
 * Authenticate user with rate limiting
 * @param mysqli $conn Database connection
 * @param string $username Username
 * @param string $password Password
 * @return array|false Authentication result or false
 */
function authenticateUser($conn, $username, $password) {
    // Rate limiting
    $ip = getClientIp();
    if (!checkRateLimit($ip . '_login', 5, 900)) {
        logSecurityEvent('LOGIN', 'Rate limit exceeded for IP: ' . $ip, 'WARNING');
        return false;
    }
    
    // Validate inputs
    if (empty($username) || empty($password)) {
        logSecurityEvent('LOGIN', 'Empty credentials attempt from IP: ' . $ip, 'WARNING');
        return false;
    }
    
    // Sanitize username for logging only
    $username_safe = sanitize($username);
    
    // Query user by username
    $query = "SELECT id, username, password FROM users WHERE username = ? LIMIT 1";
    $stmt = $conn->prepare($query);
    
    if (!$stmt) {
        logSecurityEvent('DATABASE', 'Prepare failed: ' . $conn->error, 'ERROR');
        return false;
    }
    
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows !== 1) {
        // User not found - still hash password to prevent timing attacks
        password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
        logSecurityEvent('LOGIN', 'User not found: ' . $username_safe, 'INFO');
        return false;
    }
    
    $user = $result->fetch_assoc();
    
    // Verify password
    if (!password_verify($password, $user['password'])) {
        logSecurityEvent('LOGIN', 'Wrong password for user: ' . $username_safe, 'WARNING');
        return false;
    }
    
    // Check if password needs rehashing
    if (passwordNeedsRehash($user['password'])) {
        $new_hash = hashPassword($password);
        $update_query = "UPDATE users SET password = ? WHERE id = ?";
        $update_stmt = $conn->prepare($update_query);
        $update_stmt->bind_param('si', $new_hash, $user['id']);
        $update_stmt->execute();
    }
    
    // Create secure session
    if (session_status() === PHP_SESSION_NONE) {
        initAuthSession();
    }
    
    $_SESSION['admin_id'] = $user['id'];
    $_SESSION['admin_username'] = $user['username'];
    $_SESSION['session_ip'] = $ip;
    $_SESSION['login_time'] = time();
    $_SESSION['last_activity'] = time();
    
    // Regenerate session ID to prevent fixation
    session_regenerate_id(true);
    
    logSecurityEvent('LOGIN', 'Successful login for user: ' . $user['username'], 'INFO');
    
    return [
        'success' => true,
        'user_id' => $user['id'],
        'username' => $user['username']
    ];
}

// ============================================
// LOGOUT & SESSION DESTRUCTION
// ============================================

/**
 * Destroy session securely
 */
function destroySession() {
    $username = $_SESSION['admin_username'] ?? 'Unknown';
    
    // Clear all session data
    $_SESSION = [];
    
    // Delete session cookie
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params['path'],
            $params['domain'],
            $params['secure'],
            $params['httponly']
        );
    }
    
    // Destroy session
    session_destroy();
    
    logSecurityEvent('LOGOUT', 'User logged out: ' . $username, 'INFO');
}

/**
 * Logout user
 */
function logoutUser() {
    destroySession();
}

/**
 * Get logged in user ID
 * @return int|null User ID or null
 */
function getLoggedInUserId() {
    return $_SESSION['admin_id'] ?? null;
}

/**
 * Get logged in username
 * @return string|null Username or null
 */
function getLoggedInUsername() {
    return $_SESSION['admin_username'] ?? null;
}

?>
