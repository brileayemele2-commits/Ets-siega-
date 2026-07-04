-- ============================================================
-- ETS SIEGA — Migration v2 (compatible MariaDB 10.4)
-- À exécuter dans phpMyAdmin → onglet SQL
-- ============================================================

-- 1. Table devis
CREATE TABLE IF NOT EXISTS `devis` (
  `id_devis` int(11) NOT NULL AUTO_INCREMENT,
  `societe` varchar(150) NOT NULL,
  `email` varchar(150) NOT NULL,
  `produit` varchar(50) NOT NULL,
  `quantite` varchar(50) NOT NULL,
  `port` varchar(150) NOT NULL,
  `message` text DEFAULT NULL,
  `statut` enum('nouveau','traite','archive') DEFAULT 'nouveau',
  `date_creation` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id_devis`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Table messages
CREATE TABLE IF NOT EXISTS `messages` (
  `id_message` int(11) NOT NULL AUTO_INCREMENT,
  `id_utilisateur` int(11) NOT NULL,
  `expediteur` enum('client','admin') NOT NULL,
  `contenu` text NOT NULL,
  `lu` tinyint(1) DEFAULT 0,
  `date_envoi` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id_message`),
  KEY `fk_messages_utilisateur` (`id_utilisateur`),
  CONSTRAINT `fk_messages_utilisateur` FOREIGN KEY (`id_utilisateur`) REFERENCES `utilisateurs` (`id_utilisateur`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Table logs admin
CREATE TABLE IF NOT EXISTS `logs_admin` (
  `id_log` int(11) NOT NULL AUTO_INCREMENT,
  `id_admin` int(11) NOT NULL,
  `action` varchar(255) NOT NULL,
  `details` text DEFAULT NULL,
  `ip` varchar(45) DEFAULT NULL,
  `date_action` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id_log`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Table tentatives connexion
CREATE TABLE IF NOT EXISTS `login_attempts` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `email` varchar(150) NOT NULL,
  `ip` varchar(45) NOT NULL,
  `date_tentative` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_email_ip` (`email`,`ip`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. Colonnes filiere et photo (ignorer l'erreur si elles existent déjà)
ALTER TABLE `produits` ADD COLUMN `filiere` VARCHAR(20) NOT NULL DEFAULT 'Cacao' AFTER `id_produit`;
ALTER TABLE `produits` ADD COLUMN `photo` VARCHAR(255) DEFAULT NULL AFTER `specifications`;

-- 6. Colonnes dates étapes commandes
ALTER TABLE `commandes` ADD COLUMN `date_etape_1` timestamp NULL DEFAULT NULL;
ALTER TABLE `commandes` ADD COLUMN `date_etape_2` timestamp NULL DEFAULT NULL;
ALTER TABLE `commandes` ADD COLUMN `date_etape_3` timestamp NULL DEFAULT NULL;
ALTER TABLE `commandes` ADD COLUMN `date_etape_4` timestamp NULL DEFAULT NULL;
ALTER TABLE `commandes` ADD COLUMN `date_etape_5` timestamp NULL DEFAULT NULL;

-- 7. Colonne notif_email utilisateurs
ALTER TABLE `utilisateurs` ADD COLUMN `notif_email` tinyint(1) DEFAULT 1;

-- 8. Table contacts (messages du formulaire public)
CREATE TABLE IF NOT EXISTS `contacts` (
  `id_contact` int(11) NOT NULL AUTO_INCREMENT,
  `nom` varchar(150) NOT NULL,
  `email` varchar(150) NOT NULL,
  `sujet` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `lu` tinyint(1) DEFAULT 0,
  `date_envoi` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id_contact`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
