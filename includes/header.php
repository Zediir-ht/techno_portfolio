<?php
/**
 * header.php
 * Header et navigation commune à toutes les pages
 */
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php echo SITE_DESC; ?>">
    <meta http-equiv="Permissions-Policy" content="encrypted-media=*">
    
    <title><?php echo SITE_TITLE; ?> - <?php echo ARTIST_NAME; ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Space+Mono:wght@400;700&family=IBM+Plex+Mono:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/style.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/contact-style.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/about-style.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/shop-style.css">
</head>
<body>
    <!-- ============================================
         NAVIGATION
         ============================================ -->
    <nav class="navbar">
        <div class="navbar-container">
            <div class="navbar-logo">
                <a href="<?php echo BASE_URL; ?>">
                    <span class="logo-text"><?php echo ARTIST_NAME; ?></span>
                </a>
            </div>
            
            <ul class="nav-menu">
                <li><a href="<?php echo BASE_URL; ?>" class="<?php echo basename($_SERVER['PHP_SELF']) === 'index.php' ? 'active' : ''; ?>">Accueil</a></li>
                <li><a href="<?php echo BASE_URL; ?>public/about.php" class="<?php echo basename($_SERVER['PHP_SELF']) === 'about.php' ? 'active' : ''; ?>">Bio</a></li>
                <li><a href="<?php echo BASE_URL; ?>contact.php" class="<?php echo basename($_SERVER['PHP_SELF']) === 'contact.php' ? 'active' : ''; ?>">Contact</a></li>
                <li><a href="<?php echo BASE_URL; ?>public/shop.php" class="<?php echo basename($_SERVER['PHP_SELF']) === 'shop.php' ? 'active' : ''; ?>">Shop</a></li>
                <li><a href="<?php echo BASE_URL; ?>admin/login.php" class="admin-link">Admin</a></li>
            </ul>
            
            <!-- Menu mobile -->
            <div class="hamburger">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
    </nav>
