<?php
/**
 * admin/logout.php
 * Déconnexion admin sécurisée
 */

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once '../config.php';
require_once '../includes/security.php';
require_once '../includes/auth.php';

// Verify user was actually logged in
if (!isLoggedIn()) {
    // If not logged in, just redirect
    header('Location: ' . BASE_URL);
    exit;
}

// Log logout event
$username = getLoggedInUsername();
logSecurityEvent('LOGOUT', 'User logged out: ' . $username, 'INFO');

// Destroy session securely
destroySession();

// Redirect to home with success message
header('Location: ' . BASE_URL . '?logged_out=1');
exit;
?>