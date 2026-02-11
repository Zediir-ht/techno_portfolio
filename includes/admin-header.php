<?php
/**
 * admin-header.php
 * Header spécifique pour les pages admin
 */
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin | <?php echo SITE_TITLE; ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Space+Mono:wght@400;700&family=IBM+Plex+Mono:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/admin-style.css">
</head>
<body class="admin-page">
    <!-- ============================================
         NAVBAR ADMIN
         ============================================ -->
    <nav class="admin-navbar">
        <div class="navbar-container">
            <div class="navbar-logo">
                <a href="<?php echo BASE_URL; ?>admin/dashboard.php">
                    <span>Admin</span>
                </a>
            </div>
            
            <div class="navbar-info">
                <span class="user-info">👤 <?php echo safeOutput(getLoggedInUsername()); ?></span>
                <a href="<?php echo BASE_URL; ?>admin/logout.php" class="btn btn-logout">Déconnexion</a>
            </div>
        </div>
    </nav>
