<?php
/**
 * install_dates.php
 * Script d'installation de la table dates et insertion des données d'exemple
 * À exécuter une fois: http://localhost/techno-portfolio/install_dates.php
 */

require_once 'config.php';
require_once 'db.php';

// Début de la page
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Installation - Gestion des Dates</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #0a0a0a 0%, #1a1a1a 100%);
            color: #e0e0e0;
            padding: 40px 20px;
            min-height: 100vh;
        }
        .container {
            max-width: 700px;
            margin: 0 auto;
            background: rgba(26, 26, 26, 0.8);
            border: 1px solid #2a2a2a;
            border-radius: 8px;
            padding: 40px;
        }
        h1 {
            color: #fbeb57;
            text-align: center;
            margin-bottom: 30px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        .step {
            margin-bottom: 30px;
        }
        .step-title {
            color: #fbeb57;
            font-weight: bold;
            margin-bottom: 10px;
            font-size: 1.1rem;
        }
        .step-content {
            background: rgba(0, 0, 0, 0.3);
            padding: 15px;
            border-left: 3px solid #fbeb57;
            border-radius: 4px;
            line-height: 1.6;
        }
        .success {
            color: #00d464;
        }
        .error {
            color: #ff3333;
        }
        .warning {
            color: #ffb700;
        }
        .code {
            background: rgba(0, 0, 0, 0.5);
            padding: 10px;
            border-radius: 4px;
            font-family: 'Courier New', monospace;
            font-size: 0.9em;
            margin: 10px 0;
            overflow-x: auto;
        }
        .button {
            display: inline-block;
            background: #fbeb57;
            color: #0a0a0a;
            padding: 12px 30px;
            border-radius: 4px;
            text-decoration: none;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            border: none;
            cursor: pointer;
            margin-top: 15px;
        }
        .button:hover {
            opacity: 0.9;
        }
        .button.secondary {
            background: transparent;
            color: #fbeb57;
            border: 2px solid #fbeb57;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>⚙️ Installation - Gestion des Dates</h1>

        <?php
        $table_created = false;
        $rows_inserted = 0;
        $errors = [];

        // Étape 1: Créer la table
        echo '<div class="step">';
        echo '<div class="step-title">Étape 1: Création de la table</div>';
        echo '<div class="step-content">';

        $sql_create = "CREATE TABLE IF NOT EXISTS `dates` (
          `id` INT AUTO_INCREMENT PRIMARY KEY,
          `event_date` DATE NOT NULL,
          `venue` VARCHAR(255) NOT NULL COMMENT 'Nom du lieu',
          `location` VARCHAR(255) NOT NULL COMMENT 'Localisation (ville, pays)',
          `start_time` TIME NOT NULL COMMENT 'Heure de début',
          `end_time` TIME NOT NULL COMMENT 'Heure de fin',
          `event_type` VARCHAR(255) NOT NULL COMMENT 'Type d\'événement',
          `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
          `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
          INDEX `idx_event_date` (`event_date`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";

        if ($conn->query($sql_create)) {
            echo '<span class="success">✅ Table créée avec succès!</span>';
            $table_created = true;
        } else {
            $error_msg = $conn->error;
            echo '<span class="error">❌ Erreur: ' . htmlspecialchars($error_msg) . '</span>';
            $errors[] = $error_msg;
        }

        echo '</div>';
        echo '</div>';

        // Étape 2: Insérer les données d'exemple
        if ($table_created) {
            echo '<div class="step">';
            echo '<div class="step-title">Étape 2: Insertion des données d\'exemple</div>';
            echo '<div class="step-content">';

            $sample_dates = [
                [
                    'event_date' => '2026-02-28',
                    'venue' => 'LOFT UNDERGROUND',
                    'location' => 'Paris, France',
                    'start_time' => '23:00:00',
                    'end_time' => '04:00:00',
                    'event_type' => 'Techno | Underground'
                ],
                [
                    'event_date' => '2026-03-15',
                    'venue' => 'WAREHOUSE SESSION',
                    'location' => 'Amsterdam, Pays-Bas',
                    'start_time' => '22:00:00',
                    'end_time' => '06:00:00',
                    'event_type' => 'Elektronika | Experimental'
                ],
                [
                    'event_date' => '2026-04-02',
                    'venue' => 'DARK PULSE FESTIVAL',
                    'location' => 'Berlin, Allemagne',
                    'start_time' => '20:00:00',
                    'end_time' => '05:00:00',
                    'event_type' => 'Festival | Minimal Tech'
                ],
                [
                    'event_date' => '2026-04-24',
                    'venue' => 'NUIT NOIRE SESSIONS',
                    'location' => 'Bruxelles, Belgique',
                    'start_time' => '21:00:00',
                    'end_time' => '07:00:00',
                    'event_type' => 'Rave | Dark Ambient'
                ],
                [
                    'event_date' => '2026-05-17',
                    'venue' => 'SOUND DIMENSION',
                    'location' => 'Zurich, Suisse',
                    'start_time' => '23:00:00',
                    'end_time' => '05:00:00',
                    'event_type' => 'Club | Hypnotic Beats'
                ],
                [
                    'event_date' => '2026-06-09',
                    'venue' => 'ÉLECTRO NUIT',
                    'location' => 'Barcelone, Espagne',
                    'start_time' => '22:00:00',
                    'end_time' => '06:00:00',
                    'event_type' => 'Espace Culturel | Technopop'
                ]
            ];

            foreach ($sample_dates as $date) {
                $sql = "INSERT INTO `dates` (event_date, venue, location, start_time, end_time, event_type) 
                        VALUES (?, ?, ?, ?, ?, ?)";
                
                $stmt = $conn->prepare($sql);
                if (!$stmt) {
                    $errors[] = "Erreur prepare: " . $conn->error;
                    continue;
                }

                $stmt->bind_param(
                    'ssssss',
                    $date['event_date'],
                    $date['venue'],
                    $date['location'],
                    $date['start_time'],
                    $date['end_time'],
                    $date['event_type']
                );

                if ($stmt->execute()) {
                    $rows_inserted++;
                } else {
                    $errors[] = "Erreur insert: " . $stmt->error;
                }
                $stmt->close();
            }

            echo '<span class="success">✅ ' . $rows_inserted . ' dates insérées!</span><br>';
            echo 'Dates ajoutées:';
            echo '<ul>';
            foreach ($sample_dates as $date) {
                echo '<li>' . $date['venue'] . ' (' . $date['location'] . ')</li>';
            }
            echo '</ul>';

            echo '</div>';
            echo '</div>';
        }

        // Résumé final
        echo '<div class="step">';
        echo '<div class="step-title">✅ Résumé</div>';
        echo '<div class="step-content">';

        if (count($errors) === 0 && $rows_inserted > 0) {
            echo '<span class="success">✅ Installation réussie!</span><br><br>';
            echo 'Tu peux maintenant:<br>';
            echo '<ul>';
            echo '<li>Aller à <a href="' . BASE_URL . 'admin/dates_manager.php" style="color: #fbeb57;">l\'admin</a> pour gérer les dates</li>';
            echo '<li>Voir les dates sur la <a href="' . BASE_URL . '" style="color: #fbeb57;">page d\'accueil</a></li>';
            echo '</ul>';
        } else {
            echo '<span class="error">❌ Erreurs détectées:</span><br>';
            foreach ($errors as $error) {
                echo '<div style="margin-top: 10px; padding: 10px; background: rgba(255, 51, 51, 0.1); border-left: 3px solid #ff3333; border-radius: 4px;">';
                echo htmlspecialchars($error);
                echo '</div>';
            }
        }

        echo '</div>';
        echo '</div>';

        // Boutons
        echo '<div style="text-align: center;">';
        echo '<a href="' . BASE_URL . '" class="button">Retour à l\'accueil</a>';
        echo '<a href="' . BASE_URL . 'admin/" class="button secondary">Aller à l\'admin</a>';
        echo '</div>';
        ?>

    </div>
</body>
</html>
