<?php
/**
 * admin/edit_track.php
 * Éditer une track existante
 */

require_once '../config.php';
require_once '../db.php';
require_once '../includes/security.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';

// Vérifie l'authentification
requireLogin();

$error = '';
$success = '';

// Récupère l'ID de la track
$track_id = intval($_GET['id'] ?? 0);

if ($track_id === 0) {
    $error = "❌ Track non trouvée.";
    header('Location: ' . BASE_URL . 'admin/dashboard.php');
    exit;
}

// Récupère les données actuelles
$track = getTrackById($conn, $track_id);

if (!$track) {
    $error = "❌ Track non trouvée.";
    header('Location: ' . BASE_URL . 'admin/dashboard.php');
    exit;
}

// Traite le formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (empty($_POST['csrf_token']) || !verifyCSRFToken($_POST['csrf_token'])) {
        $error = "❌ Erreur de sécurité. Réessayez.";
    } else {
        $title = sanitize($_POST['title'] ?? '');
        $year = intval($_POST['year'] ?? 0);
        $style = sanitize($_POST['style'] ?? '');
        $soundcloud_link = sanitize($_POST['soundcloud_link'] ?? '');
        $description = sanitize($_POST['description'] ?? '');
        
        if (empty($title)) {
            $error = "❌ Le titre est obligatoire.";
        } elseif ($year < 1980 || $year > date('Y') + 1) {
            $error = "❌ L'année doit être valide.";
        } else {
            // Gestion upload fichier audio
            $local_audio = $track['local_audio'];
            
            if (!empty($_FILES['audio_file']['name'])) {
                $file = $_FILES['audio_file'];
                
                if ($file['error'] === UPLOAD_ERR_OK) {
                    if ($file['size'] > 50 * 1024 * 1024) {
                        $error = "❌ Fichier audio trop volumineux.";
                    } elseif (!validateFileExtension($file['name'], ['mp3', 'wav', 'ogg', 'm4a'])) {
                        $error = "❌ Format audio non autorisé.";
                    } else {
                        // Supprime l'ancien fichier
                        if (!empty($local_audio) && file_exists(UPLOADS_AUDIO . $local_audio)) {
                            unlink(UPLOADS_AUDIO . $local_audio);
                        }
                        
                        $filename = generateSafeFilename($file['name']);
                        if (move_uploaded_file($file['tmp_name'], UPLOADS_AUDIO . $filename)) {
                            $local_audio = $filename;
                        } else {
                            $error = "❌ Erreur upload audio.";
                        }
                    }
                }
            }
            
            // Gestion upload image
            $image = $track['image'];
            
            if (empty($error) && !empty($_FILES['image_file']['name'])) {
                $file = $_FILES['image_file'];
                
                if ($file['error'] === UPLOAD_ERR_OK) {
                    if ($file['size'] > 5 * 1024 * 1024) {
                        $error = "❌ Image trop volumineuse.";
                    } elseif (!validateFileExtension($file['name'], ['jpg', 'jpeg', 'png', 'webp'])) {
                        $error = "❌ Format image non autorisé.";
                    } else {
                        // Supprime l'ancienne image
                        if (!empty($image) && file_exists(UPLOADS_IMAGES . $image)) {
                            unlink(UPLOADS_IMAGES . $image);
                        }
                        
                        $filename = generateSafeFilename($file['name']);
                        if (move_uploaded_file($file['tmp_name'], UPLOADS_IMAGES . $filename)) {
                            $image = $filename;
                        } else {
                            $error = "❌ Erreur upload image.";
                        }
                    }
                }
            }
            
            // Met à jour en base de données
            if (empty($error)) {
                $query = "UPDATE tracks SET title = ?, year = ?, style = ?, soundcloud_link = ?, local_audio = ?, image = ?, description = ? 
                          WHERE id = ?";
                
                $stmt = $conn->prepare($query);
                if (!$stmt) {
                    $error = "❌ Erreur de préparation.";
                } else {
                    $stmt->bind_param('sisssssi', $title, $year, $style, $soundcloud_link, $local_audio, $image, $description, $track_id);
                    if ($stmt->execute()) {
                        $success = "✅ Track mise à jour avec succès !";
                        // Récharge les données
                        $track = getTrackById($conn, $track_id);
                    } else {
                        $error = "❌ Erreur lors de la mise à jour.";
                    }
                }
            }
        }
    }
}

$csrf_token = generateCSRFToken();

?>

<?php require_once '../includes/admin-header.php'; ?>

    <!-- Navbar -->
    <nav class="admin-navbar" style="display:none;">
        <div class="navbar-container">
            <div class="navbar-logo">
                <a href="<?php echo BASE_URL; ?>admin/dashboard.php">Admin</a>
            </div>
            <div class="navbar-info">
                <span class="user-info">👤 <?php echo safeOutput(getLoggedInUsername()); ?></span>
                <a href="<?php echo BASE_URL; ?>admin/logout.php" class="btn btn-logout">Déconnexion</a>
            </div>
        </div>
    </nav>

    <!-- Contenu -->
    <main class="admin-main">
        <div class="container">
            <div class="form-header">
                <a href="<?php echo BASE_URL; ?>admin/dashboard.php" class="back-link">← Retour</a>
                <h1>Éditer : <?php echo safeOutput($track['title']); ?></h1>
            </div>
            
            <!-- Messages -->
            <?php if (!empty($error)): ?>
                <div class="alert alert-error">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>
            
            <?php if (!empty($success)): ?>
                <div class="alert alert-success">
                    <?php echo $success; ?>
                </div>
            <?php endif; ?>
            
            <!-- Formulaire -->
            <form method="POST" enctype="multipart/form-data" class="form-container">
                <!-- Informations de base -->
                <fieldset class="form-section">
                    <legend>Informations Générales</legend>
                    
                    <div class="form-group">
                        <label for="title">Titre *</label>
                        <input 
                            type="text" 
                            id="title" 
                            name="title" 
                            value="<?php echo safeOutput($track['title']); ?>"
                            required
                        >
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="year">Année *</label>
                            <input 
                                type="number" 
                                id="year" 
                                name="year" 
                                min="1980" 
                                max="<?php echo date('Y') + 1; ?>"
                                value="<?php echo $track['year']; ?>"
                                required
                            >
                        </div>
                        
                        <div class="form-group">
                            <label for="style">Style *</label>
                            <input 
                                type="text" 
                                id="style" 
                                name="style" 
                                value="<?php echo safeOutput($track['style']); ?>"
                                required
                            >
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea 
                            id="description" 
                            name="description" 
                            rows="4"
                        ><?php echo safeOutput($track['description']); ?></textarea>
                    </div>
                </fieldset>
                
                <!-- Source audio -->
                <fieldset class="form-section">
                    <legend>Source Audio</legend>
                    
                    <div class="form-group">
                        <label for="soundcloud_link">Lien SoundCloud</label>
                        <input 
                            type="url" 
                            id="soundcloud_link" 
                            name="soundcloud_link" 
                            value="<?php echo safeOutput($track['soundcloud_link']); ?>"
                        >
                    </div>
                    
                    <!-- Affiche le fichier local existant -->
                    <?php if (!empty($track['local_audio'])): ?>
                        <div class="current-file">
                            <p>
                                📁 Fichier actuel : <strong><?php echo safeOutput($track['local_audio']); ?></strong>
                            </p>
                        </div>
                    <?php endif; ?>
                    
                    <div class="form-group">
                        <label for="audio_file">Remplacer le fichier audio</label>
                        <input 
                            type="file" 
                            id="audio_file" 
                            name="audio_file" 
                            accept=".mp3,.wav,.ogg,.m4a"
                        >
                        <small>Laissez vide pour conserver le fichier actuel</small>
                    </div>
                </fieldset>
                
                <!-- Image -->
                <fieldset class="form-section">
                    <legend>Image</legend>
                    
                    <!-- Affiche l'image existante -->
                    <?php if (!empty($track['image']) && file_exists(UPLOADS_IMAGES . $track['image'])): ?>
                        <div class="current-image">
                            <p>Image actuelle :</p>
                            <img src="<?php echo BASE_URL; ?>assets/uploads/images/<?php echo safeOutput($track['image']); ?>" 
                                 alt="<?php echo safeOutput($track['title']); ?>"
                                 style="max-width: 200px; border-radius: 8px;">
                        </div>
                    <?php endif; ?>
                    
                    <div class="form-group">
                        <label for="image_file">Remplacer l'image</label>
                        <input 
                            type="file" 
                            id="image_file" 
                            name="image_file" 
                            accept=".jpg,.jpeg,.png,.webp"
                        >
                        <small>Laissez vide pour conserver l'image actuelle</small>
                    </div>
                </fieldset>
                
                <!-- Actions -->
                <div class="form-actions">
                    <a href="<?php echo BASE_URL; ?>admin/dashboard.php" class="btn btn-secondary">
                        Annuler
                    </a>
                    <button type="submit" class="btn btn-primary">
                        💾 Enregistrer les modifications
                    </button>
                </div>
                
                <!-- Token CSRF -->
                <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
            </form>
        </div>
    </main>

<?php require_once '../includes/admin-footer.php'; ?>