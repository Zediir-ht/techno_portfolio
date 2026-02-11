<?php
/**
 * clean_database.php
 * Script pour nettoyer les données fictives de la base de données
 */

require_once 'config.php';
require_once 'db.php';

echo "<h1>🧹 Nettoyage de la base de données</h1>";

// Nettoyer les tracks fictives (exemple/track)
$query = "DELETE FROM tracks WHERE soundcloud_link LIKE '%example%' OR soundcloud_link LIKE '%soundcloud.com/example%'";
$result = $conn->query($query);

if ($result) {
    echo "<p style='color: green;'>✅ Tracks fictives SoundCloud supprimées</p>";
} else {
    echo "<p style='color: red;'>❌ Erreur: " . $conn->error . "</p>";
}

// Mettre à jour les tracks avec des URLs vides si nécessaire
$query = "UPDATE tracks SET soundcloud_link = NULL WHERE soundcloud_link = '' OR soundcloud_link IS NULL";
$conn->query($query);

echo "<p style='color: blue;'>ℹ️ Toutes les tracks fictives ont été supprimées</p>";
echo "<p><a href='test_tracks.php'>Voir les tracks restantes →</a></p>";

$conn->close();
?>
