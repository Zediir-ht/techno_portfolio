<?php
// config.php - adapter les valeurs
define('ARTIST_NAME', 'Your Techno Name');
define('SITE_TITLE', 'Techno Portfolio');
define('SITE_DESC', 'Portfolio minimaliste sombre');

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'techno_portfolio');

define('BASE_URL', 'http://localhost/techno-portfolio/');
define('ROOT_PATH', dirname(__FILE__) . '/');
define('UPLOADS_PATH', ROOT_PATH . 'assets/uploads/');
define('UPLOADS_IMAGES', UPLOADS_PATH . 'images/');
define('UPLOADS_AUDIO', UPLOADS_PATH . 'audio/');

session_start();
date_default_timezone_set('Europe/Paris');
