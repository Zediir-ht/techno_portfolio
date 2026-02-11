<?php
/**
 * admin/login.php
 * Page de connexion admin
 */

require_once '../config.php';
require_once '../db.php';
require_once '../includes/security.php';
require_once '../includes/auth.php';

// Si déjà connecté, redirige vers dashboard
if (isLoggedIn()) {
    header('Location: ' . BASE_URL . 'admin/dashboard.php');
    exit;
}

$error = '';
$success = '';

// Traite le formulaire de connexion
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Vérifie le token CSRF
    if (empty($_POST['csrf_token']) || !verifyCSRFToken($_POST['csrf_token'])) {
        $error = "❌ Erreur de sécurité. Réessayez.";
    } else {
        $username = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';
        
        if (empty($username) || empty($password)) {
            $error = "❌ Veuillez remplir tous les champs.";
        } else {
            // Tentative de connexion
            if (authenticateUser($conn, $username, $password)) {
                $success = "✅ Connexion réussie ! Redirection...";
                header('Location: ' . BASE_URL . 'admin/dashboard.php', true, 303);
                exit;
            } else {
                $error = "❌ Identifiants incorrects.";
                error_log("[SECURITY] Failed login attempt for user: $username at " . date('Y-m-d H:i:s'));
            }
        }
    }
}

// Génère un token CSRF
$csrf_token = generateCSRFToken();

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Connexion | <?php echo SITE_TITLE; ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Mono:wght@400;700&family=IBM+Plex+Mono:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/login-style.css">
</head>
<body class="login-page">
    <div class="login-container">
        <div class="login-box">
            <h1 class="login-title">Admin</h1>
            <p class="login-subtitle"><?php echo ARTIST_NAME; ?></p>
            
            <!-- Messages -->
            <?php if (!empty($error)): ?>
                <div class="alert alert-error">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>
            
            <?php if (!empty($success)): ?>
                <div class="alert alert-success">
                    <?php echo $success; ?>
                </div>
            <?php endif; ?>
            
            <!-- Formulaire de connexion -->
            <form method="POST" class="login-form">
                <div class="form-group">
                    <label for="username">Nom d'utilisateur</label>
                    <input 
                        type="text" 
                        id="username" 
                        name="username" 
                        placeholder="admin" 
                        required
                        autocomplete="username"
                    >
                </div>
                
                <div class="form-group">
                    <label for="password">Mot de passe</label>
                    <input 
                        type="password" 
                        id="password" 
                        name="password" 
                        placeholder="••••••••" 
                        required
                        autocomplete="current-password"
                    >
                </div>
                
                <!-- Token CSRF -->
                <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
                
                <button type="submit" class="btn btn-primary">
                    Connexion
                </button>
            </form>
            
            <!-- Lien retour -->
            <p class="login-footer">
                <a href="<?php echo BASE_URL; ?>">← Retour au site</a>
            </p>
        </div>
    </div>
</body>
</html>