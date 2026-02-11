<?php
/**
 * config.php
 * Configuration globale du site - sécurité renforcée
 */

// ============================================
// SECURITY MODE
// ============================================

// Set to false in production to hide errors
define('DEBUG_MODE', true);

// Enable error reporting only for logging
error_reporting(E_ALL);
ini_set('display_errors', DEBUG_MODE ? '1' : '0');
ini_set('log_errors', '1');
ini_set('error_log', __DIR__ . '/logs/php_errors.log');

// ============================================
// DATABASE
// ============================================

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'techno_portfolio');

// ============================================
// SITE
// ============================================

define('SITE_TITLE', 'Techno Portfolio');
define('SITE_DESC', 'Portfolio de musique électronique sombre et minimaliste');
define('BASE_URL', 'http://localhost/techno-portfolio/');

// ============================================
// ARTIST
// ============================================

define('ARTIST_NAME', 'ZEDIIR');
define('ARTIST_BIO_SHORT', 'Producteur de musique électronique');
define('ARTIST_BIO_LONG', 'Artiste indépendant spécialisé dans la musique électronique sombre, minimaliste et hypnotique. Basé sur des influences techno, hardgroove et ambient.');
define('ARTIST_EMAIL', 'contact@zediir.local');

// ============================================
// FILE PATHS
// ============================================

define('UPLOADS_IMAGES', __DIR__ . '/assets/uploads/images/');
define('UPLOADS_AUDIO', __DIR__ . '/assets/uploads/audio/');
define('UPLOADS_DEMOS', __DIR__ . '/assets/uploads/demos/');

// Create upload directories if they don't exist
foreach ([UPLOADS_IMAGES, UPLOADS_AUDIO, UPLOADS_DEMOS] as $dir) {
    if (!is_dir($dir)) {
        mkdir($dir, 0750, true);
    }
}

// ============================================
// SESSION & SECURITY
// ============================================

// Set secure session options before starting
$session_options = [
    'lifetime' => 1800,  // 30 minutes
    'path' => '/',
    'domain' => $_SERVER['HTTP_HOST'] ?? 'localhost',
    'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'httponly' => true,
    'samesite' => 'Strict'
];

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params($session_options);
    session_start();
}

define('SESSION_TIMEOUT', 1800); // 30 minutes

// ============================================
// FILE UPLOAD LIMITS
// ============================================

define('MAX_UPLOAD_SIZE', 52428800); // 50MB in bytes
define('ALLOWED_AUDIO_EXT', ['mp3', 'wav']);
define('ALLOWED_IMAGE_EXT', ['jpg', 'jpeg', 'png', 'gif', 'webp']);

// ============================================
// SECURITY HEADERS
// ============================================

// Apply security headers
require_once __DIR__ . '/includes/security.php';
setSecurityHeaders();

?>