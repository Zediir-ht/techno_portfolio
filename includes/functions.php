<?php
// includes/functions.php - stubs pour tracks
function getAllTracks($conn) {
    $res = $conn->query("SELECT * FROM tracks ORDER BY year DESC, created_at DESC");
    $out = [];
    if ($res) {
        while ($row = $res->fetch_assoc()) $out[] = $row;
    }
    return $out;
}
function getTrackById($conn, $id) {
    $stmt = $conn->prepare("SELECT * FROM tracks WHERE id = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}
?>
