<?php
// db.php - connexion MySQLi (procédural) - léger
require_once __DIR__ . '/config.php';
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($conn->connect_error) {
    die("Erreur DB: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");

// helper simple (SELECT)
function executeQuery($conn, $query, $types = '', $params = []) {
    $stmt = $conn->prepare($query);
    if (!$stmt) die("Prepare fail: " . $conn->error);
    if (!empty($params)) $stmt->bind_param($types, ...$params);
    $stmt->execute();
    return $stmt->get_result();
}
?>
