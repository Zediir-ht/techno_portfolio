<?php
require_once 'config.php';
require_once 'db.php';
require_once 'includes/functions.php';

$tracks = getAllTracks($conn);

echo "<h1>🎵 TEST TRACKS</h1>";
echo "<p>Nombre de tracks : " . count($tracks) . "</p>";

if (count($tracks) > 0) {
    echo "<ul>";
    foreach ($tracks as $track) {
        echo "<li>" . $track['title'] . " (" . $track['year'] . ")</li>";
    }
    echo "</ul>";
} else {
    echo "❌ Aucune track en base !";
}

?>