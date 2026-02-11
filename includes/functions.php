<?php
/**
 * includes/functions.php
 * Fonctions utilitaires du site
 */

require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/security.php';

// ============================================
// FONCTIONS DE FICHIERS
// ============================================

/**
 * Valide l'extension d'un fichier
 * @param string $filename Nom du fichier
 * @param array $allowed Extensions autorisées
 * @return bool true si valide
 */
function validateFileExtension($filename, $allowed = ['mp3', 'wav']) {
    $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
    return in_array($ext, $allowed);
}

// ============================================
// FONCTIONS TRACKS
// ============================================

/**
 * Récupère toutes les tracks triées
 * @param mysqli $conn Connexion DB
 * @return array Liste des tracks
 */
function getAllTracks($conn) {
    $query = "SELECT * FROM tracks ORDER BY year DESC, created_at DESC";
    $result = $conn->query($query);
    
    $tracks = [];
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $tracks[] = $row;
        }
    }
    
    return $tracks;
}

/**
 * Récupère une track par ID
 * @param mysqli $conn Connexion DB
 * @param int $id ID de la track
 * @return array|null Données de la track ou null
 */
function getTrackById($conn, $id) {
    $id = intval($id);
    $query = "SELECT * FROM tracks WHERE id = ?";
    $stmt = $conn->prepare($query);
    
    if (!$stmt) {
        return null;
    }
    
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    return $result->fetch_assoc();
}

/**
 * Crée une track (admin)
 * @param mysqli $conn Connexion DB
 * @param array $data Données de la track
 * @return bool|int ID de la track créée ou false
 */
function createTrack($conn, $data) {
    $query = "INSERT INTO tracks (title, year, style, soundcloud_link, local_audio, image, description) 
              VALUES (?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = $conn->prepare($query);
    if (!$stmt) {
        return false;
    }
    
    $stmt->bind_param(
        'sissss',
        $data['title'],
        $data['year'],
        $data['style'],
        $data['soundcloud_link'],
        $data['local_audio'],
        $data['image'],
        $data['description']
    );
    
    if ($stmt->execute()) {
        return $conn->insert_id;
    }
    
    return false;
}

/**
 * Met à jour une track (admin)
 * @param mysqli $conn Connexion DB
 * @param int $id ID de la track
 * @param array $data Données à mettre à jour
 * @return bool true si succès
 */
function updateTrack($conn, $id, $data) {
    $id = intval($id);
    $query = "UPDATE tracks SET title = ?, year = ?, style = ?, soundcloud_link = ?, local_audio = ?, image = ?, description = ? 
              WHERE id = ?";
    
    $stmt = $conn->prepare($query);
    if (!$stmt) {
        return false;
    }
    
    $stmt->bind_param(
        'sissssi',
        $data['title'],
        $data['year'],
        $data['style'],
        $data['soundcloud_link'],
        $data['local_audio'],
        $data['image'],
        $data['description'],
        $id
    );
    
    return $stmt->execute();
}

/**
 * Supprime une track (admin)
 * @param mysqli $conn Connexion DB
 * @param int $id ID de la track
 * @return bool true si succès
 */
function deleteTrack($conn, $id) {
    $id = intval($id);
    $query = "DELETE FROM tracks WHERE id = ?";
    $stmt = $conn->prepare($query);
    
    if (!$stmt) {
        return false;
    }
    
    $stmt->bind_param('i', $id);
    return $stmt->execute();
}
/**
 * Récupère l'image SoundCloud associée à l'URL de la track
 * @param string $soundcloud_url URL d'une piste SoundCloud
 * @return string|null URL de l'image de couverture ou NULL en cas d'échec
 */
function getSoundcloudImage($soundcloud_url) {
    $oembed_url = 'https://soundcloud.com/oembed?url=' . urlencode($soundcloud_url) . '&format=json';

    // Récupérer les métadonnées en JSON depuis l'API SoundCloud
    $response = @file_get_contents($oembed_url);

    // Si une réponse valide est obtenue
    if ($response !== false) {
        $data = json_decode($response, true);
        return $data['thumbnail_url'] ?? null; // Retourne l'image si elle existe
    }

    return null; // Échec de récupération ou image inexistante
}

// ============================================
// FONCTIONS MESSAGES
// ============================================

/**
 * Récupère tous les messages
 * @param mysqli $conn Connexion DB
 * @param string $status Filtre par statut (optional)
 * @return array Liste des messages
 */
function getAllMessages($conn, $status = null) {
    $query = "SELECT * FROM messages";
    
    if ($status) {
        $query .= " WHERE status = ?";
    }
    
    $query .= " ORDER BY created_at DESC";
    
    $stmt = $conn->prepare($query);
    
    if ($status) {
        $stmt->bind_param('s', $status);
    }
    
    $stmt->execute();
    $result = $stmt->get_result();
    
    $messages = [];
    while ($row = $result->fetch_assoc()) {
        $messages[] = $row;
    }
    
    return $messages;
}

/**
 * Récupère un message par ID
 * @param mysqli $conn Connexion DB
 * @param int $id ID du message
 * @return array|null Données du message ou null
 */
function getMessageById($conn, $id) {
    $id = intval($id);
    $query = "SELECT * FROM messages WHERE id = ?";
    $stmt = $conn->prepare($query);
    
    if (!$stmt) {
        return null;
    }
    
    $stmt->bind_param('i', $id);
    $stmt->execute();
    
    return $stmt->get_result()->fetch_assoc();
}

/**
 * Crée un message (contact)
 * @param mysqli $conn Connexion DB
 * @param string $name Nom
 * @param string $email Email
 * @param string $subject Sujet
 * @param string $message Message
 * @return bool|int ID du message créé ou false
 */
function createMessage($conn, $name, $email, $subject, $message) {
    $query = "INSERT INTO messages (name, email, subject, message) VALUES (?, ?, ?, ?)";
    
    $stmt = $conn->prepare($query);
    if (!$stmt) {
        return false;
    }
    
    $stmt->bind_param('ssss', $name, $email, $subject, $message);
    
    if ($stmt->execute()) {
        return $conn->insert_id;
    }
    
    return false;
}

/**
 * Met à jour le statut d'un message
 * @param mysqli $conn Connexion DB
 * @param int $id ID du message
 * @param string $status Nouveau statut (new, read, archived)
 * @return bool true si succès
 */
function updateMessageStatus($conn, $id, $status) {
    $id = intval($id);
    $allowed_statuses = ['new', 'read', 'archived'];
    
    if (!in_array($status, $allowed_statuses)) {
        return false;
    }
    
    $query = "UPDATE messages SET status = ? WHERE id = ?";
    $stmt = $conn->prepare($query);
    
    if (!$stmt) {
        return false;
    }
    
    $stmt->bind_param('si', $status, $id);
    return $stmt->execute();
}

/**
 * Supprime un message
 * @param mysqli $conn Connexion DB
 * @param int $id ID du message
 * @return bool true si succès
 */
function deleteMessage($conn, $id) {
    $id = intval($id);
    $query = "DELETE FROM messages WHERE id = ?";
    $stmt = $conn->prepare($query);
    
    if (!$stmt) {
        return false;
    }
    
    $stmt->bind_param('i', $id);
    return $stmt->execute();
}


// ============================================
// FONCTIONS DATES
// ============================================

/**
 * Récupère toutes les dates triées
 * @param mysqli $conn Connexion DB
 * @return array Liste des dates
 */
function getAllDates($conn) {
    $query = "SELECT * FROM dates ORDER BY event_date ASC";
    $result = $conn->query($query);
    
    $dates = [];
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $dates[] = $row;
        }
    }
    
    return $dates;
}

/**
 * Récupère une date par ID
 * @param mysqli $conn Connexion DB
 * @param int $id ID de la date
 * @return array|null Données de la date ou null
 */
function getDateById($conn, $id) {
    $id = intval($id);
    $query = "SELECT * FROM dates WHERE id = ?";
    $stmt = $conn->prepare($query);
    
    if (!$stmt) {
        return null;
    }
    
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    return $result->fetch_assoc();
}

/**
 * Crée une date (admin)
 * @param mysqli $conn Connexion DB
 * @param array $data Données de la date
 * @return bool|int ID de la date créée ou false
 */
function createDate($conn, $data) {
    $query = "INSERT INTO dates (event_date, venue, location, start_time, end_time, event_type) 
              VALUES (?, ?, ?, ?, ?, ?)";
    
    $stmt = $conn->prepare($query);
    if (!$stmt) {
        return false;
    }
    
    $stmt->bind_param(
        'ssssss',
        $data['event_date'],
        $data['venue'],
        $data['location'],
        $data['start_time'],
        $data['end_time'],
        $data['event_type']
    );
    
    if ($stmt->execute()) {
        return $conn->insert_id;
    }
    
    return false;
}

/**
 * Met à jour une date (admin)
 * @param mysqli $conn Connexion DB
 * @param int $id ID de la date
 * @param array $data Données à mettre à jour
 * @return bool true si succès
 */
function updateDate($conn, $id, $data) {
    $id = intval($id);
    $query = "UPDATE dates SET event_date = ?, venue = ?, location = ?, start_time = ?, end_time = ?, event_type = ? 
              WHERE id = ?";
    
    $stmt = $conn->prepare($query);
    if (!$stmt) {
        return false;
    }
    
    $stmt->bind_param(
        'sssssi',
        $data['event_date'],
        $data['venue'],
        $data['location'],
        $data['start_time'],
        $data['end_time'],
        $data['event_type'],
        $id
    );
    
    return $stmt->execute();
}

/**
 * Supprime une date (admin)
 * @param mysqli $conn Connexion DB
 * @param int $id ID de la date
 * @return bool true si succès
 */
function deleteDate($conn, $id) {
    $id = intval($id);
    $query = "DELETE FROM dates WHERE id = ?";
    $stmt = $conn->prepare($query);
    
    if (!$stmt) {
        return false;
    }
    
    $stmt->bind_param('i', $id);
    return $stmt->execute();
}

// ============================================
// FONCTIONS UTILITAIRES
// ============================================



/**
 * Formate une date
 * @param string $date Date (format DB)
 * @param string $format Format de sortie
 * @return string Date formatée
 */
function formatDate($date, $format = 'd/m/Y H:i') {
    if (empty($date)) {
        return '-';
    }
    
    try {
        $dt = new DateTime($date);
        return $dt->format($format);
    } catch (Exception $e) {
        return $date;
    }
}

/**
 * Calcule le temps écoulé depuis une date
 * @param string $date Date (format DB)
 * @return string Texte relatif (ex: "il y a 2 jours")
 */
function timeAgo($date) {
    if (empty($date)) {
        return '-';
    }
    
    try {
        $dt = new DateTime($date);
        $now = new DateTime();
        $interval = $now->diff($dt);
        
        if ($interval->y > 0) return "il y a {$interval->y} an(s)";
        if ($interval->m > 0) return "il y a {$interval->m} mois";
        if ($interval->d > 0) return "il y a {$interval->d} jour(s)";
        if ($interval->h > 0) return "il y a {$interval->h} heure(s)";
        if ($interval->i > 0) return "il y a {$interval->i} minute(s)";
        return "à l'instant";
    } catch (Exception $e) {
        return $date;
    }
}

?>