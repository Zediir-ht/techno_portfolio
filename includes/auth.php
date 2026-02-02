<?php
// includes/auth.php - stubs d'auth
require_once __DIR__ . '/security.php';
function isLoggedIn() {
    return !empty($_SESSION['admin_id']);
}
function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: /admin/login.php');
        exit;
    }
}
?>
