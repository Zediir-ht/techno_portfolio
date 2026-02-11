<?php
/**
 * admin/dashboard.php
 * Tableau de bord admin
 */

require_once '../config.php';
require_once '../db.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';

// Vérifie l'authentification
requireLogin();

// Récupère toutes les tracks
$tracks = getAllTracks($conn);

// Compte les messages non lus (messages ayant le status "new")
$query_messages = "SELECT COUNT(*) as count FROM messages WHERE status = 'new'";
$result_messages = executeQuery($conn, $query_messages);
$messages_count = $result_messages->fetch_assoc()['count'];
?>

<?php require_once '../includes/admin-header.php'; ?>

    <!-- ============================================
         CONTENU PRINCIPAL
         ============================================ -->
    <main class="admin-main">
        <div class="container">
            <!-- Titre -->
            <div class="admin-header">
                <h1>Tableau de Bord</h1>
                <p class="subtitle">Gestion du portfolio</p>
            </div>
            
            <!-- Statistiques -->
            <section class="stats-grid">
                <!-- Nombre de tracks -->
                <div class="stat-card">
                    <div class="stat-icon">🎵</div>
                    <div class="stat-content">
                        <p class="stat-label">Tracks</p>
                        <p class="stat-value"><?php echo count($tracks); ?></p>
                    </div>
                </div>
                
                <!-- Nombre de messages reçus -->
                <div class="stat-card">
                    <div class="stat-icon">📧</div>
                    <div class="stat-content">
                        <p class="stat-label">Messages</p>
                        <p class="stat-value">
                            <a href="<?php echo BASE_URL; ?>admin/contact_requests.php">
                                <?php echo $messages_count; ?> nouveaux
                            </a>
                        </p>
                    </div>
                </div>
                
                <!-- Dernière connexion -->
                <div class="stat-card">
                    <div class="stat-icon">📅</div>
                    <div class="stat-content">
                        <p class="stat-label">Dernier accès</p>
                        <p class="stat-value"><?php echo date('d/m/Y', $_SESSION['login_time']); ?></p>
                    </div>
                </div>
            </section>
            
            <!-- Actions rapides -->
            <section class="quick-actions">
                <h2>Actions Rapides</h2>
                <div class="actions-grid">
                    <a href="<?php echo BASE_URL; ?>admin/add_track.php" class="action-btn add-track">
                        <span class="icon">➕</span>
                        <span class="text">Ajouter une track</span>
                    </a>
                    <a href="<?php echo BASE_URL; ?>admin/contact_requests.php" class="action-btn view-messages">
                        <span class="icon">📧</span>
                        <span class="text">Voir les messages</span>
                    </a>
                    <a href="<?php echo BASE_URL; ?>admin/dates_manager.php" class="action-btn manage-dates">
                        <span class="icon">📅</span>
                        <span class="text">Gérer les dates</span>
                    </a>
                </div>
            </section>
            
            <!-- Liste des tracks -->
            <section class="tracks-management">
                <h2>Gestion des Tracks</h2>
                
                <?php if (count($tracks) > 0): ?>
                    <div class="tracks-table-wrapper">
                        <table class="tracks-table">
                            <thead>
                                <tr>
                                    <th>Titre</th>
                                    <th>Année</th>
                                    <th>Style</th>
                                    <th>Source</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($tracks as $track): ?>
                                    <tr class="track-row">
                                        <td class="track-title-cell">
                                            <strong><?php echo safeOutput($track['title']); ?></strong>
                                        </td>
                                        <td><?php echo $track['year']; ?></td>
                                        <td>
                                            <span class="badge"><?php echo safeOutput($track['style']); ?></span>
                                        </td>
                                        <td>
                                            <?php if (!empty($track['soundcloud_link'])): ?>
                                                <span class="source-badge soundcloud">SoundCloud</span>
                                            <?php elseif (!empty($track['local_audio'])): ?>
                                                <span class="source-badge local">Local</span>
                                            <?php else: ?>
                                                <span class="source-badge none">Aucun</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="actions-cell">
                                            <a href="<?php echo BASE_URL; ?>admin/edit_track.php?id=<?php echo $track['id']; ?>" 
                                               class="btn btn-edit">
                                                ✏️ Éditer
                                            </a>
                                            <a href="<?php echo BASE_URL; ?>admin/delete_track.php?id=<?php echo $track['id']; ?>" 
                                               class="btn btn-delete" 
                                               onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette track ?');">
                                                🗑️ Supprimer
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p class="empty-state">
                        Aucune track pour le moment. 
                        <a href="<?php echo BASE_URL; ?>admin/add_track.php">Ajouter la première track</a>
                    </p>
                <?php endif; ?>
            </section>
        </div>
    </main>

<?php require_once '../includes/admin-footer.php'; ?>