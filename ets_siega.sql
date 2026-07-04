-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : jeu. 02 juil. 2026 à 15:42
-- Version du serveur : 9.1.0
-- Version de PHP : 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `ets_siega`
--

-- --------------------------------------------------------

--
-- Structure de la table `commandes`
--

DROP TABLE IF EXISTS `commandes`;
CREATE TABLE IF NOT EXISTS `commandes` (
  `id_commande` int NOT NULL AUTO_INCREMENT,
  `reference` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_utilisateur` int NOT NULL,
  `date_creation` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `statut_logistique` tinyint DEFAULT '0',
  `port_destination` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `instructions` text COLLATE utf8mb4_unicode_ci,
  `pdf_proforma` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pdf_phytosanitaire` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pdf_connaissement` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date_etape_1` timestamp NULL DEFAULT NULL,
  `date_etape_2` timestamp NULL DEFAULT NULL,
  `date_etape_3` timestamp NULL DEFAULT NULL,
  `date_etape_4` timestamp NULL DEFAULT NULL,
  `date_etape_5` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id_commande`),
  UNIQUE KEY `reference` (`reference`),
  KEY `fk_commandes_utilisateurs` (`id_utilisateur`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `commandes`
--

INSERT INTO `commandes` (`id_commande`, `reference`, `id_utilisateur`, `date_creation`, `statut_logistique`, `port_destination`, `instructions`, `pdf_proforma`, `pdf_phytosanitaire`, `pdf_connaissement`, `date_etape_1`, `date_etape_2`, `date_etape_3`, `date_etape_4`, `date_etape_5`) VALUES
(1, 'CMD-2026-018', 2, '2026-06-28 16:18:26', 5, 'Hambourg, Allemagne', 'Livraison standard par conteneur ventilé.', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(2, 'CMD-2026-575', 3, '2026-07-01 11:47:46', 5, 'Bruxelles', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(3, 'CMD-2026-706', 3, '2026-07-02 14:42:32', 5, 'Amsterdam', 'la commande est très urgent nous sommes en rupture', NULL, NULL, NULL, '2026-07-02 14:43:20', '2026-07-02 14:43:34', '2026-07-02 14:43:41', '2026-07-02 14:43:46', '2026-07-02 14:44:00');

-- --------------------------------------------------------

--
-- Structure de la table `contacts`
--

DROP TABLE IF EXISTS `contacts`;
CREATE TABLE IF NOT EXISTS `contacts` (
  `id_contact` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sujet` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `lu` tinyint(1) DEFAULT '0',
  `date_envoi` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_contact`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `contacts`
--

INSERT INTO `contacts` (`id_contact`, `nom`, `email`, `sujet`, `message`, `lu`, `date_envoi`) VALUES
(1, 'Kaba Mai', 'kabamaimouna994@gmail.com', 'Demande d\'info', 'je veux avoir plus d\'informations sur vos produits', 1, '2026-07-02 15:36:50');

-- --------------------------------------------------------

--
-- Structure de la table `devis`
--

DROP TABLE IF EXISTS `devis`;
CREATE TABLE IF NOT EXISTS `devis` (
  `id_devis` int NOT NULL AUTO_INCREMENT,
  `societe` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `produit` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `quantite` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `port` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `message` text COLLATE utf8mb4_unicode_ci,
  `statut` enum('nouveau','traite','archive') COLLATE utf8mb4_unicode_ci DEFAULT 'nouveau',
  `date_creation` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_devis`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `devis`
--

INSERT INTO `devis` (`id_devis`, `societe`, `email`, `produit`, `quantite`, `port`, `message`, `statut`, `date_creation`) VALUES
(1, 'Pâtisserie', 'kabamaimouna994@gmail.com', 'Premiere classe', '23 Tonnes', 'Conakry', 'Nous voulons être livrer avant le 24 juillet.', 'archive', '2026-07-02 15:25:40'),
(2, 'Pâtisserie', 'mounette994@gmail.com', 'bio', '12 Tonnes', 'Conakry', 'Je veux être livrer avant le 12', 'archive', '2026-07-02 15:31:18');

-- --------------------------------------------------------

--
-- Structure de la table `lignes_commande`
--

DROP TABLE IF EXISTS `lignes_commande`;
CREATE TABLE IF NOT EXISTS `lignes_commande` (
  `id_commande` int NOT NULL,
  `id_produit` int NOT NULL,
  `quantite_tonnes` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id_commande`,`id_produit`),
  KEY `fk_lignes_produits` (`id_produit`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `lignes_commande`
--

INSERT INTO `lignes_commande` (`id_commande`, `id_produit`, `quantite_tonnes`) VALUES
(1, 1, 24.00),
(2, 2, 3.00),
(3, 7, 64.00);

-- --------------------------------------------------------

--
-- Structure de la table `login_attempts`
--

DROP TABLE IF EXISTS `login_attempts`;
CREATE TABLE IF NOT EXISTS `login_attempts` (
  `id` int NOT NULL AUTO_INCREMENT,
  `email` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ip` varchar(45) COLLATE utf8mb4_unicode_ci NOT NULL,
  `date_tentative` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_email_ip` (`email`,`ip`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `logs_admin`
--

DROP TABLE IF EXISTS `logs_admin`;
CREATE TABLE IF NOT EXISTS `logs_admin` (
  `id_log` int NOT NULL AUTO_INCREMENT,
  `id_admin` int NOT NULL,
  `action` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `details` text COLLATE utf8mb4_unicode_ci,
  `ip` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date_action` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_log`),
  KEY `fk_logs_admin` (`id_admin`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `logs_admin`
--

INSERT INTO `logs_admin` (`id_log`, `id_admin`, `action`, `details`, `ip`, `date_action`) VALUES
(1, 1, 'MESSAGE_ENVOYÉ', 'Client #3', '::1', '2026-07-02 13:42:54'),
(2, 1, 'AVANCE_STATUT', 'Commande #3 → étape 1', '::1', '2026-07-02 14:43:22'),
(3, 1, 'AVANCE_STATUT', 'Commande #3 → étape 2', '::1', '2026-07-02 14:43:36'),
(4, 1, 'AVANCE_STATUT', 'Commande #3 → étape 3', '::1', '2026-07-02 14:43:43'),
(5, 1, 'AVANCE_STATUT', 'Commande #3 → étape 4', '::1', '2026-07-02 14:43:48'),
(6, 1, 'AVANCE_STATUT', 'Commande #3 → étape 5', '::1', '2026-07-02 14:44:02'),
(7, 1, 'MESSAGE_ENVOYÉ', 'Client #3', '::1', '2026-07-02 15:34:58');

-- --------------------------------------------------------

--
-- Structure de la table `messages`
--

DROP TABLE IF EXISTS `messages`;
CREATE TABLE IF NOT EXISTS `messages` (
  `id_message` int NOT NULL AUTO_INCREMENT,
  `id_utilisateur` int NOT NULL,
  `expediteur` enum('client','admin') COLLATE utf8mb4_unicode_ci NOT NULL,
  `contenu` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `lu` tinyint(1) DEFAULT '0',
  `date_envoi` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_message`),
  KEY `fk_messages_utilisateur` (`id_utilisateur`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `messages`
--

INSERT INTO `messages` (`id_message`, `id_utilisateur`, `expediteur`, `contenu`, `lu`, `date_envoi`) VALUES
(1, 3, 'client', 'j\'ai un problème avec ma commande', 1, '2026-07-02 13:30:18'),
(2, 3, 'admin', 'problème résolu', 1, '2026-07-02 13:42:52'),
(3, 3, 'admin', 'je suis fatiguer', 1, '2026-07-02 15:34:56');

-- --------------------------------------------------------

--
-- Structure de la table `produits`
--

DROP TABLE IF EXISTS `produits`;
CREATE TABLE IF NOT EXISTS `produits` (
  `id_produit` int NOT NULL AUTO_INCREMENT,
  `filiere` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Cacao',
  `code_grade` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nom_variete` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `specifications` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `photo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id_produit`),
  UNIQUE KEY `code_grade` (`code_grade`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `produits`
--

INSERT INTO `produits` (`id_produit`, `filiere`, `code_grade`, `nom_variete`, `description`, `specifications`, `photo`) VALUES
(1, 'Cacao', 'grade1', 'Cacao Fin de Fermentation', 'Nos fèves Grade 1 sont issues d\'une fermentation maîtrisée de 6 à 7 jours, garantissant un profil aromatique complexe et des tanins équilibrés.', 'Humidité : ≤ 7,5 % | Fèves défectueuses : ≤ 3% | Fermentation : 6-7 jours', 'uploads/produits/produit_1783002327_664.webp'),
(2, 'Cacao', 'grade2', 'Cacao de Production', 'Fèves robustes et régulières, conformes aux normes ICCO pour la production industrielle. Idéal pour la fabrication de chocolat.', 'Humidité : ≤ 8 % | Fèves défectueuses : ≤ 5% | Fermentation : 5-6 jours', 'uploads/produits/produit_1783002347_178.webp'),
(3, 'Cacao', 'bio', 'Cacao Biologique', 'Cultivé sans intrants chimiques de synthèse, avec traçabilité parcelle à parcelle. Certification biologique européenne.', 'Certification : Agriculture Bio EU | Traçabilité : Parcelle à parcelle', 'uploads/produits/produit_1783002364_478.webp'),
(6, 'Café', 'arabica', 'Nescafé', 'Notre Café est de très bonne qualité', 'Humidité : ≤ 8 % | Fèves défectueuses : ≤ 5% | Fermentation : 5-6 jours', 'uploads/produits/produit_1783002379_244.webp'),
(7, 'Café', 'grade4', 'Café noir', 'Produit très parfumée', 'Humité <70%', 'uploads/produits/produit_1783002392_265.webp'),
(8, 'Café', 'Premiere classe', 'Café au lait', 'y a pas meilleur café au monde', 'Humidité : ≤ 8 % | Fèves défectueuses : ≤ 5% | Fermentation : 5-6 jours', 'uploads/produits/produit_1783002406_506.webp');

-- --------------------------------------------------------

--
-- Structure de la table `utilisateurs`
--

DROP TABLE IF EXISTS `utilisateurs`;
CREATE TABLE IF NOT EXISTS `utilisateurs` (
  `id_utilisateur` int NOT NULL AUTO_INCREMENT,
  `raison_sociale` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `siret` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `secteur` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `pays` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `adresse` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `prenom` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nom` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `fonction` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `mot_de_passe` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('client','admin') COLLATE utf8mb4_unicode_ci DEFAULT 'client',
  `statut_compte` enum('en_attente','actif','suspendu') COLLATE utf8mb4_unicode_ci DEFAULT 'en_attente',
  `date_inscription` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `notif_email` tinyint(1) DEFAULT '1',
  PRIMARY KEY (`id_utilisateur`),
  UNIQUE KEY `siret` (`siret`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `utilisateurs`
--

INSERT INTO `utilisateurs` (`id_utilisateur`, `raison_sociale`, `siret`, `secteur`, `pays`, `adresse`, `prenom`, `nom`, `fonction`, `email`, `mot_de_passe`, `role`, `statut_compte`, `date_inscription`, `notif_email`) VALUES
(1, 'ETS SIEGA', '999999999', 'Administration', 'Cameroun', 'Quartier Bastos, Yaoundé', 'Admin', 'SIEGA', 'Gestionnaire', 'admin@ets-siega.cm', '$2y$10$WHt8G7FekAi2OEL8mlYbO.rc2yiG5QFL5UAbwUBmQFVbPY/MW0uQK', 'admin', 'actif', '2026-06-28 16:18:26', 1),
(2, 'Chocolaterie Dupont SAS', '12345678900012', 'chocolatier', 'France', '12 rue des Chocolatiers, 75000 Paris', 'Marie', 'Dupont', 'Directeur des Achats', 'm.dupont@chocolaterie.com', '$2y$10$wE8bXUuKkG2SgYn6/5z1x.386H3ZbyW1rB7ZUXK79/6Xw6fT8vI8.', 'client', 'actif', '2026-06-28 16:18:26', 1),
(3, 'Usine', '123678898898', 'Industrie agroalimentaire', 'France', '59 Avenue George Sand chez Kone sekou', 'Abdoul', 'Diallo', 'Directeur', 'diallo25@gmail.com', '$2y$10$uHpXfTUAb12KPDw/Ic7AaeZ0G7UUtJiEbKPDZ/H.84TyFMgo8kmOW', 'client', 'actif', '2026-07-01 11:36:54', 1),
(4, 'pâtisserie', '2255625553', 'Chocolaterie', 'France', '1 rue', 'Maïmouna', 'Kaba', 'Directrice', 'mounette994@gmail.com', '$2y$10$6bipw3eJAywJ3Ga8Pw1POu77jAYqtI7J2f4oqNc9OWgdUBbFryQdC', 'client', 'actif', '2026-07-02 15:28:32', 1);

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `commandes`
--
ALTER TABLE `commandes`
  ADD CONSTRAINT `fk_commandes_utilisateurs` FOREIGN KEY (`id_utilisateur`) REFERENCES `utilisateurs` (`id_utilisateur`) ON UPDATE CASCADE;

--
-- Contraintes pour la table `lignes_commande`
--
ALTER TABLE `lignes_commande`
  ADD CONSTRAINT `fk_lignes_commandes` FOREIGN KEY (`id_commande`) REFERENCES `commandes` (`id_commande`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_lignes_produits` FOREIGN KEY (`id_produit`) REFERENCES `produits` (`id_produit`);

--
-- Contraintes pour la table `messages`
--
ALTER TABLE `messages`
  ADD CONSTRAINT `fk_messages_utilisateur` FOREIGN KEY (`id_utilisateur`) REFERENCES `utilisateurs` (`id_utilisateur`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
