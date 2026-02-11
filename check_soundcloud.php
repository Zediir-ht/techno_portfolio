<?php
/**
 * Vérifier les URLs SoundCloud en base de données
 */

require_once 'config.php';
require_once 'db.php';

$query = "SELECT id, title, soundcloud_link FROM tracks LIMIT 5";
$result = $conn->query($query);

echo "=== URLs SoundCloud en base ===\n";

if ($result) {
    while ($row = $result->fetch_assoc()) {
        echo "ID: " . $row['id'] . "\n";
        echo "Titre: " . $row['title'] . "\n";
        echo "URL: " . $row['soundcloud_link'] . "\n";
        echo "---\n";
    }
} else {
    echo "Erreur: " . $conn->error;
}

$conn->close();
?>
