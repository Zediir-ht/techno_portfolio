<?php
// includes/security.php - fonctions utilitaires simples
function sanitize($s) {
    return htmlspecialchars(trim($s), ENT_QUOTES, 'UTF-8');
}
function generateCSRFToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(16));
    }
    return $_SESSION['csrf_token'];
}
function verifyCSRFToken($t) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $t);
}
?>
