<?php
/**
 * admin/dates_manager.php
 * Gestion des dates (soirées) de l'artiste
 */

require_once '../config.php';
require_once '../db.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';
require_once '../includes/security.php';

// Vérifie l'authentification
requireLogin();

$error = '';
$success = '';
$dates = getAllDates($conn);

// Traitement du formulaire d'ajout/modification
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (empty($_POST['csrf_token']) || !verifyCSRFToken($_POST['csrf_token'])) {
        $error = "❌ Erreur de sécurité. Réessayez.";
    } else {
        $action = $_POST['action'] ?? '';
        $event_date = $_POST['event_date'] ?? '';
        $venue = $_POST['venue'] ?? '';
        $location = $_POST['location'] ?? '';
        $start_time = $_POST['start_time'] ?? '';
        $end_time = $_POST['end_time'] ?? '';
        $event_type = $_POST['event_type'] ?? '';
        
        // Validation basique
        if (empty($event_date) || empty($venue) || empty($location) || empty($start_time) || empty($end_time)) {
            $error = "❌ Tous les champs sont obligatoires.";
        } else {
            // Sanitize
            $venue = sanitize($venue);
            $location = sanitize($location);
            $event_type = sanitize($event_type);
            
            // Prépare les données
            $data = [
                'event_date' => $event_date,
                'venue' => $venue,
                'location' => $location,
                'start_time' => $start_time,
                'end_time' => $end_time,
                'event_type' => $event_type
            ];
            
            if ($action === 'add') {
                if (createDate($conn, $data)) {
                    $success = "✅ Date ajoutée avec succès!";
                    $dates = getAllDates($conn);
                } else {
                    $error = "❌ Erreur lors de l'ajout.";
                }
            } elseif ($action === 'edit') {
                $id = intval($_POST['id'] ?? 0);
                if ($id > 0 && updateDate($conn, $id, $data)) {
                    $success = "✅ Date mise à jour avec succès!";
                    $dates = getAllDates($conn);
                } else {
                    $error = "❌ Erreur lors de la mise à jour.";
                }
            }
        }
    }
}

// Traitement suppression
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    if ($id > 0 && deleteDate($conn, $id)) {
        $success = "✅ Date supprimée avec succès!";
        $dates = getAllDates($conn);
    } else {
        $error = "❌ Erreur lors de la suppression.";
    }
}

// Récupère une date à éditer (si applicable)
$edit_date = null;
if (isset($_GET['edit'])) {
    $id = intval($_GET['edit']);
    $edit_date = getDateById($conn, $id);
}
?>

<?php require_once '../includes/admin-header.php'; ?>

    <!-- ============================================
         CONTENU PRINCIPAL
         ============================================ -->
    <main class="admin-main">
        <div class="container">
            <!-- Titre -->
            <div class="admin-header">
                <h1>Gestion des Dates</h1>
                <p class="subtitle">Ajoute, modifie ou supprime les dates de soirées</p>
            </div>
            
            <!-- Messages -->
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <!-- Formulaire ajout/modification -->
            <section class="form-section">
                <h2><?php echo $edit_date ? 'Modifier une date' : 'Ajouter une nouvelle date'; ?></h2>
                
                <form method="POST" class="form-grid">
                    <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                    <input type="hidden" name="action" value="<?php echo $edit_date ? 'edit' : 'add'; ?>">
                    
                    <?php if ($edit_date): ?>
                        <input type="hidden" name="id" value="<?php echo $edit_date['id']; ?>">
                    <?php endif; ?>
                    
                    <div class="form-group">
                        <label for="event_date">📅 Date de l'événement *</label>
                        <input 
                            type="date" 
                            id="event_date" 
                            name="event_date" 
                            value="<?php echo $edit_date['event_date'] ?? ''; ?>"
                            required
                        >
                    </div>
                    
                    <div class="form-group">
                        <label for="venue">🎤 Lieu/Nom du lieu *</label>
                        <input 
                            type="text" 
                            id="venue" 
                            name="venue" 
                            placeholder="Ex: LOFT UNDERGROUND"
                            value="<?php echo safeOutput($edit_date['venue'] ?? ''); ?>"
                            maxlength="255"
                            required
                        >
                    </div>
                    
                    <div class="form-group">
                        <label for="location">📍 Localisation (Ville, Pays) *</label>
                        <input 
                            type="text" 
                            id="location" 
                            name="location" 
                            placeholder="Ex: Paris, France"
                            value="<?php echo safeOutput($edit_date['location'] ?? ''); ?>"
                            maxlength="255"
                            required
                        >
                    </div>
                    
                    <div class="form-group">
                        <label for="start_time">🕐 Heure de début *</label>
                        <input 
                            type="time" 
                            id="start_time" 
                            name="start_time" 
                            value="<?php echo $edit_date['start_time'] ?? ''; ?>"
                            required
                        >
                    </div>
                    
                    <div class="form-group">
                        <label for="end_time">🕰️ Heure de fin *</label>
                        <input 
                            type="time" 
                            id="end_time" 
                            name="end_time" 
                            value="<?php echo $edit_date['end_time'] ?? ''; ?>"
                            required
                        >
                    </div>
                    
                    <div class="form-group">
                        <label for="event_type">🎵 Type d'événement *</label>
                        <input 
                            type="text" 
                            id="event_type" 
                            name="event_type" 
                            placeholder="Ex: Techno | Underground"
                            value="<?php echo safeOutput($edit_date['event_type'] ?? ''); ?>"
                            maxlength="255"
                            required
                        >
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">
                            <?php echo $edit_date ? '💾 Mettre à jour' : '➕ Ajouter'; ?>
                        </button>
                        
                        <?php if ($edit_date): ?>
                            <a href="?edit=" class="btn btn-secondary">Annuler</a>
                        <?php endif; ?>
                    </div>
                </form>
            </section>
            
            <!-- Liste des dates -->
            <section class="list-section">
                <h2>Dates Existantes (<?php echo count($dates); ?>)</h2>
                
                <?php if (empty($dates)): ?>
                    <p class="empty-state">Aucune date pour le moment. Ajoutes-en une ci-dessus!</p>
                <?php else: ?>
                    <div class="dates-list">
                        <?php foreach ($dates as $date): ?>
                            <article class="date-item">
                                <div class="date-item-header">
                                    <div class="date-badge">
                                        <div class="date-badge-day"><?php echo date('d', strtotime($date['event_date'])); ?></div>
                                        <div class="date-badge-month"><?php echo strtoupper(date('M', strtotime($date['event_date']))); ?></div>
                                    </div>
                                    <div class="date-item-info">
                                        <h3><?php echo safeOutput($date['venue']); ?></h3>
                                        <p class="location">📍 <?php echo safeOutput($date['location']); ?></p>
                                    </div>
                                </div>
                                
                                <div class="date-item-details">
                                    <p class="time">🕐 <?php echo substr($date['start_time'], 0, 5); ?> - <?php echo substr($date['end_time'], 0, 5); ?></p>
                                    <p class="type"><?php echo safeOutput($date['event_type']); ?></p>
                                </div>
                                
                                <div class="date-item-actions">
                                    <a href="?edit=<?php echo $date['id']; ?>" class="btn-icon" title="Modifier">✏️</a>
                                    <a href="?delete=<?php echo $date['id']; ?>" class="btn-icon delete" onclick="return confirm('Supprimer cette date?');" title="Supprimer">🗑️</a>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </section>
        </div>
    </main>

<?php require_once '../includes/admin-footer.php'; ?>
