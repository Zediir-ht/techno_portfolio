<?php
/**
 * admin/add_track.php
 * Ajouter une nouvelle track
 */

require_once '../config.php';
require_once '../db.php';
require_once '../includes/security.php';
require_once '../includes/auth.php';

// Vérifie l'authentification
requireLogin();

$error = '';
$success = '';

// Traite le formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Vérifie le token CSRF
    if (empty($_POST['csrf_token']) || !verifyCSRFToken($_POST['csrf_token'])) {
        $error = "❌ Erreur de sécurité. Réessayez.";
    } else {
        // Récupère et valide les données
        $title = $_POST['title'] ?? '';
        $year = intval($_POST['year'] ?? 0);
        $style = $_POST['style'] ?? '';
        $soundcloud_link = $_POST['soundcloud_link'] ?? '';
        $description = $_POST['description'] ?? '';
        
        // Validation basique
        if (empty($title)) {
            $error = "❌ Le titre est obligatoire.";
        } elseif ($year < 1980 || $year > date('Y') + 1) {
            $error = "❌ L'année doit être valide.";
        } else {
            // Sanitize
            $title = sanitize($title);
            $style = sanitize($style);
            $soundcloud_link = sanitize($soundcloud_link);
            $description = sanitize($description);
            
            // Gestion des fichiers
            $local_audio = '';
            $image = '';
            
            // Upload fichier audio
            if (!empty($_FILES['audio_file']['name'])) {
                $file = $_FILES['audio_file'];
                
                if ($file['error'] === UPLOAD_ERR_OK) {
                    if ($file['size'] > 50 * 1024 * 1024) {
                        $error = "❌ Le fichier audio est trop volumineux (max 50 MB).";
                    } elseif (!validateFileExtension($file['name'], ['mp3', 'wav', 'ogg', 'm4a'])) {
                        $error = "❌ Format audio non autorisé. (mp3, wav, ogg, m4a)";
                    } else {
                        $filename = generateSafeFilename($file['name']);
                        if (move_uploaded_file($file['tmp_name'], UPLOADS_AUDIO . $filename)) {
                            $local_audio = $filename;
                        } else {
                            $error = "❌ Erreur lors du téléchargement du fichier audio.";
                        }
                    }
                }
            }
            
            // Upload image
            if (empty($error) && !empty($_FILES['image_file']['name'])) {
                $file = $_FILES['image_file'];
                
                if ($file['error'] === UPLOAD_ERR_OK) {
                    if ($file['size'] > 5 * 1024 * 1024) {
                        $error = "❌ L'image est trop volumineuse (max 5 MB).";
                    } elseif (!validateFileExtension($file['name'], ['jpg', 'jpeg', 'png', 'webp'])) {
                        $error = "❌ Format image non autorisé. (jpg, png, webp)";
                    } else {
                        $filename = generateSafeFilename($file['name']);
                        if (move_uploaded_file($file['tmp_name'], UPLOADS_IMAGES . $filename)) {
                            $image = $filename;
                        } else {
                            $error = "❌ Erreur lors du téléchargement de l'image.";
                        }
                    }
                }
            }
            
            // Insère en base de données si pas d'erreur
            if (empty($error)) {
                $query = "INSERT INTO tracks (title, year, style, soundcloud_link, local_audio, image, description) 
                          VALUES (?, ?, ?, ?, ?, ?, ?)";
                
                $stmt = $conn->prepare($query);
                if (!$stmt) {
                    $error = "❌ Erreur de préparation.";
                } else {
                    $stmt->bind_param('sisssss', $title, $year, $style, $soundcloud_link, $local_audio, $image, $description);
                    if ($stmt->execute()) {
                        $success = "✅ Track ajoutée avec succès !";
                        $_POST = [];
                    } else {
                        $error = "❌ Erreur lors de l'ajout de la track.";
                    }
                }
            }
        }
    }
}

$csrf_token = generateCSRFToken();
$current_year = date('Y');

?>

<?php require_once '../includes/admin-header.php'; ?>

    <!-- Contenu -->
    <main class="admin-main">
        <div class="container">
            <div class="form-header">
                <a href="<?php echo BASE_URL; ?>admin/dashboard.php" class="back-link">← Retour</a>
                <h1>Ajouter une Track</h1>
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
                    <a href="<?php echo BASE_URL; ?>admin/dashboard.php" style="margin-left: 1rem;">
                        Voir le dashboard →
                    </a>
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
                            placeholder="Ex: Dark Groove #1"
                            value="<?php echo safeOutput($_POST['title'] ?? ''); ?>"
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
                                value="<?php echo $_POST['year'] ?? $current_year; ?>"
                                required
                            >
                        </div>
                        
                        <div class="form-group">
                            <label for="style">Style *</label>
                            <input 
                                type="text" 
                                id="style" 
                                name="style" 
                                placeholder="Ex: Hardgroove, Groovy Techno"
                                value="<?php echo safeOutput($_POST['style'] ?? ''); ?>"
                                required
                            >
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea 
                            id="description" 
                            name="description" 
                            placeholder="Décrivez votre track..."
                            rows="4"
                        ><?php echo safeOutput($_POST['description'] ?? ''); ?></textarea>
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
                            placeholder="https://soundcloud.com/..."
                            value="<?php echo safeOutput($_POST['soundcloud_link'] ?? ''); ?>"
                        >
                        <small>Optionnel : URL complète vers SoundCloud</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="audio_file">Ou télécharger un fichier audio</label>
                        <input 
                            type="file" 
                            id="audio_file" 
                            name="audio_file" 
                            accept=".mp3,.wav,.ogg,.m4a"
                        >
                        <small>Formats autorisés : MP3, WAV, OGG, M4A (max 50 MB)</small>
                    </div>
                </fieldset>
                
                <!-- Image -->
                <fieldset class="form-section">
                    <legend>Image (optionnelle)</legend>
                    
                    <div class="form-group">
                        <label for="image_file">Télécharger une image</label>
                        <input 
                            type="file" 
                            id="image_file" 
                            name="image_file" 
                            accept=".jpg,.jpeg,.png,.webp"
                        >
                        <small>Formats : JPG, PNG, WebP (max 5 MB)</small>
                    </div>
                </fieldset>
                
                <!-- Actions -->
                <div class="form-actions">
                    <a href="<?php echo BASE_URL; ?>admin/dashboard.php" class="btn btn-secondary">
                        Annuler
                    </a>
                    <button type="submit" class="btn btn-primary">
                        ➕ Ajouter la Track
                    </button>
                </div>
                
                <!-- Token CSRF -->
                <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>">
            </form>
        </div>
    </main>

<?php require_once '../includes/admin-footer.php'; ?>