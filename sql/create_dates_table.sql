-- Créer la table dates pour les soirées
CREATE TABLE IF NOT EXISTS `dates` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `event_date` DATE NOT NULL,
  `venue` VARCHAR(255) NOT NULL COMMENT 'Nom du lieu',
  `location` VARCHAR(255) NOT NULL COMMENT 'Localisation (ville, pays)',
  `start_time` TIME NOT NULL COMMENT 'Heure de début',
  `end_time` TIME NOT NULL COMMENT 'Heure de fin',
  `event_type` VARCHAR(255) NOT NULL COMMENT 'Type d\'événement (Techno, Underground, Festival, etc.)',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX `idx_event_date` (`event_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
