<?php
/**
 * admin/delete_track.php
 * Supprimer une track
 */

require_once '../config.php';
require_once '../db.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';

// Vérifie l'authentification
requireLogin();

// Récupère l'ID
$track_id = intval($_GET['id'] ?? 0);

if ($track_id === 0) {
    header('Location: ' . BASE_URL . 'admin/dashboard.php');
    exit;
}

// Récupère la track
$track = getTrackById($conn, $track_id);

if (!$track) {
    header('Location: ' . BASE_URL . 'admin/dashboard.php');
    exit;
}

// Supprime la track
$query = "DELETE FROM tracks WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param('i', $track_id);

if ($stmt->execute()) {
    // Supprime les fichiers associés
    if (!empty($track['local_audio']) && file_exists(UPLOADS_AUDIO . $track['local_audio'])) {
        unlink(UPLOADS_AUDIO . $track['local_audio']);
    }
    
    if (!empty($track['image']) && file_exists(UPLOADS_IMAGES . $track['image'])) {
        unlink(UPLOADS_IMAGES . $track['image']);
    }
}

// Redirige vers le dashboard
header('Location: ' . BASE_URL . 'admin/dashboard.php');
exit;

?>