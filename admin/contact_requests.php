<?php
/**
 * @file contact_requests.php
 * @description Page permettant à l'administrateur de gérer les messages soumis par les artistes.
 */

// Démarrage de la session et inclusion des fichiers nécessaires
session_start();
require_once '../config.php';  // Fichier contenant la configuration globale
require_once '../db.php';      // Fichier pour la connexion à la base de données
require_once '../includes/functions.php'; // Fichier contenant des fonctions utilitaires
require_once '../includes/auth.php';      // Fichier gérant l'authentification utilisateur

// Vérifie que l'utilisateur est authentifié avant d'accéder à cette page
requireLogin();

// Gestion de la suppression d'un message
if (isset($_POST['delete_message'])) {
    // Récupère et sécurise l'ID du message à supprimer
    $message_id = (int) $_POST['message_id']; 

    // Prépare et exécute la requête de suppression
    $delete_query = "DELETE FROM messages WHERE id = ?";
    $stmt = $conn->prepare($delete_query);
    $stmt->bind_param("i", $message_id);

    if ($stmt->execute()) {
        // Affiche un message de succès si la suppression a réussi
        echo "<p style='color: green;'>Message #{$message_id} supprimé avec succès.</p>";
    } else {
        // Affiche un message d'erreur si la suppression a échoué
        echo "<p style='color: red;'>Erreur lors de la suppression du message.</p>";
    }
}

// Requête pour récupérer tous les messages depuis la table 'messages'
$query = "SELECT * FROM messages ORDER BY created_at DESC";
$result = $conn->query($query); // Exécute la requête et retourne les résultats
?>

<?php require_once '../includes/admin-header.php'; ?>

<main class="admin-container">
    <section class="admin-section">
        <!-- Header -->
        <div class="section-header">
            <div class="header-content">
                <h1 class="section-title">📬 Messages des Artistes</h1>
                <p class="section-subtitle">Gère les démos et messages reçus</p>
            </div>
            <a href="dashboard.php" class="btn btn-secondary">← Retour</a>
        </div>

        <!-- Stats Bar -->
        <?php 
        $count_query = "SELECT COUNT(*) as total FROM messages";
        $count_result = $conn->query($count_query);
        $count_row = $count_result->fetch_assoc();
        $total_messages = $count_row['total'];
        ?>
        <div class="stats-bar">
            <div class="stat">
                <span class="stat-icon">📧</span>
                <div class="stat-info">
                    <p class="stat-label">Total des messages</p>
                    <p class="stat-value"><?php echo $total_messages; ?></p>
                </div>
            </div>
            <div class="stat">
                <span class="stat-icon">⚡</span>
                <div class="stat-info">
                    <p class="stat-label">Dernière soumission</p>
                    <p class="stat-value" id="last-submission">--</p>
                </div>
            </div>
        </div>

        <!-- Messages Table -->
        <div class="messages-container">
            <?php if ($result && $result->num_rows > 0): ?>
                <div class="messages-list">
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <div class="message-card">
                            <!-- Card Header -->
                            <div class="message-header">
                                <div class="message-info">
                                    <h3 class="artist-name"><?php echo htmlspecialchars($row['artist_name']); ?></h3>
                                    <p class="message-date">
                                        <span class="date-icon">📅</span>
                                        <?php echo date('d/m/Y à H:i', strtotime($row['created_at'])); ?>
                                    </p>
                                </div>
                                <span class="message-id">ID: #<?php echo $row['id']; ?></span>
                            </div>

                            <!-- Card Body -->
                            <div class="message-body">
                                <p class="message-text"><?php echo nl2br(htmlspecialchars($row['message'])); ?></p>
                            </div>

                            <!-- Card Footer -->
                            <div class="message-footer">
                                <div class="file-section">
                                    <?php if (!empty($row['demo_file'])): ?>
                                        <a href="../assets/uploads/demos/<?php echo htmlspecialchars($row['demo_file']); ?>" 
                                           class="btn btn-audio" target="_blank" download>
                                            🎵 Télécharger la démo
                                        </a>
                                    <?php else: ?>
                                        <span class="no-file">Aucun fichier audio</span>
                                    <?php endif; ?>
                                </div>
                                
                                <form action="contact_requests.php" method="post" class="delete-form" 
                                      onsubmit="return confirm('Supprimer ce message de ' + '<?php echo htmlspecialchars($row['artist_name']); ?>' + ' ?');">
                                    <input type="hidden" name="message_id" value="<?php echo $row['id']; ?>">
                                    <button type="submit" name="delete_message" class="btn btn-delete">🗑️ Supprimer</button>
                                </form>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <div class="empty-icon">📭</div>
                    <h2>Aucun message pour le moment</h2>
                    <p>Les artistes qui envoient une démo via le formulaire de contact apparaîtront ici.</p>
                </div>
            <?php endif; ?>
        </div>
    </section>
</main>

<style>
    .admin-container {
        max-width: 1000px;
        margin: 0 auto;
        padding: 2rem;
    }

    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2rem;
        gap: 2rem;
    }

    .header-content h1 {
        font-size: 2rem;
        color: #fbeb57;
        margin-bottom: 0.5rem;
    }

    .section-subtitle {
        color: #e0e0e0;
        font-size: 0.95rem;
    }

    .stats-bar {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    .stat {
        background: rgba(26, 26, 26, 0.8);
        border: 1px solid #2a2a2a;
        border-radius: 8px;
        padding: 1.5rem;
        display: flex;
        gap: 1rem;
        align-items: center;
    }

    .stat-icon {
        font-size: 2rem;
    }

    .stat-label {
        color: #888;
        font-size: 0.85rem;
        margin: 0;
    }

    .stat-value {
        color: #fbeb57;
        font-size: 1.5rem;
        font-weight: bold;
        margin: 0;
    }

    .messages-list {
        display: grid;
        gap: 1.5rem;
    }

    .message-card {
        background: rgba(26, 26, 26, 0.9);
        border: 1px solid #2a2a2a;
        border-radius: 8px;
        overflow: hidden;
        transition: all 0.3s ease;
    }

    .message-card:hover {
        border-color: #fbeb57;
        box-shadow: 0 4px 20px rgba(251, 235, 87, 0.1);
    }

    .message-header {
        padding: 1.5rem;
        border-bottom: 1px solid #2a2a2a;
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
    }

    .artist-name {
        color: #fbeb57;
        font-size: 1.2rem;
        margin: 0 0 0.5rem 0;
    }

    .message-date {
        color: #888;
        font-size: 0.85rem;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .date-icon {
        font-size: 0.9rem;
    }

    .message-id {
        background: rgba(251, 235, 87, 0.1);
        color: #fbeb57;
        padding: 0.25rem 0.75rem;
        border-radius: 4px;
        font-size: 0.85rem;
        font-weight: bold;
    }

    .message-body {
        padding: 1.5rem;
        border-bottom: 1px solid #2a2a2a;
    }

    .message-text {
        color: #e0e0e0;
        line-height: 1.6;
        margin: 0;
        word-break: break-word;
    }

    .message-footer {
        padding: 1.5rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 1rem;
    }

    .file-section {
        flex: 1;
    }

    .btn-audio {
        background: rgba(251, 235, 87, 0.2);
        border: 1px solid #fbeb57;
        color: #fbeb57;
        padding: 0.5rem 1rem;
        border-radius: 4px;
        text-decoration: none;
        font-size: 0.9rem;
        transition: all 0.3s;
        display: inline-block;
    }

    .btn-audio:hover {
        background: #fbeb57;
        color: #0a0a0a;
    }

    .no-file {
        color: #888;
        font-size: 0.9rem;
    }

    .delete-form {
        margin: 0;
    }

    .btn-delete {
        background: rgba(244, 67, 54, 0.2);
        border: 1px solid #f44336;
        color: #f44336;
        padding: 0.5rem 1rem;
        border-radius: 4px;
        cursor: pointer;
        font-size: 0.9rem;
        transition: all 0.3s;
    }

    .btn-delete:hover {
        background: #f44336;
        color: #fff;
    }

    .empty-state {
        text-align: center;
        padding: 4rem 2rem;
    }

    .empty-icon {
        font-size: 4rem;
        margin-bottom: 1rem;
    }

    .empty-state h2 {
        color: #fbeb57;
        font-size: 1.5rem;
        margin-bottom: 0.5rem;
    }

    .empty-state p {
        color: #888;
    }

    .btn-secondary {
        background: transparent;
        border: 1px solid #fbeb57;
        color: #fbeb57;
        padding: 0.75rem 1.5rem;
        border-radius: 4px;
        text-decoration: none;
        font-size: 0.9rem;
        cursor: pointer;
        transition: all 0.3s;
        display: inline-block;
    }

    .btn-secondary:hover {
        background: #fbeb57;
        color: #0a0a0a;
    }

    @media (max-width: 768px) {
        .section-header {
            flex-direction: column;
            align-items: flex-start;
        }

        .header-content h1 {
            font-size: 1.5rem;
        }

        .message-header {
            flex-direction: column;
            gap: 1rem;
        }

        .message-footer {
            flex-direction: column;
            align-items: stretch;
        }

        .file-section,
        .delete-form {
            width: 100%;
        }

        .btn-audio,
        .btn-delete {
            width: 100%;
            text-align: center;
        }
    }
</style>

<?php require_once '../includes/admin-footer.php'; ?>