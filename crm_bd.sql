-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : mar. 10 mars 2026 à 22:53
-- Version du serveur : 10.4.32-MariaDB
-- Version de PHP : 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `crm_bd`
--

-- --------------------------------------------------------

--
-- Structure de la table `article`
--

CREATE TABLE `article` (
  `id_article` int(11) NOT NULL,
  `article_name` varchar(200) NOT NULL,
  `descriptionA` text DEFAULT NULL,
  `unit_price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `start_warranty` date DEFAULT NULL,
  `article_type` enum('Product','Service') NOT NULL,
  `date_creationA` datetime DEFAULT NULL,
  `date_modificationA` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `article`
--

INSERT INTO `article` (`id_article`, `article_name`, `descriptionA`, `unit_price`, `start_warranty`, `article_type`, `date_creationA`, `date_modificationA`) VALUES
(1, 'Laptop Dell Latitude 5540', 'Business laptop 15\", Intel i7, 16GB RAM, 512GB SSD', 1250.00, '2024-01-01', 'Product', '2024-01-15 09:00:00', NULL),
(2, 'Écran Samsung 27\"', 'Moniteur Full HD 27 pouces, IPS, 75Hz', 320.00, '2024-01-01', 'Product', '2024-01-15 09:10:00', NULL),
(3, 'Imprimante HP LaserJet', 'Imprimante laser monochrome, 30 ppm, réseau WiFi', 450.00, '2024-01-01', 'Product', '2024-01-15 09:20:00', NULL),
(4, 'Switch Cisco 24 ports', 'Switch réseau manageable 24 ports Gigabit', 890.00, '2024-01-01', 'Product', '2024-01-15 09:30:00', NULL),
(5, 'Serveur HP ProLiant DL380', 'Serveur rack 2U, Xeon, 32GB RAM, 2TB HDD', 3500.00, '2024-01-01', 'Product', '2024-01-15 09:40:00', NULL),
(6, 'Développement Application Web', 'Conception et développement d application web sur mesure', 5000.00, NULL, 'Service', '2024-01-16 09:00:00', NULL),
(7, 'Maintenance Informatique', 'Contrat de maintenance mensuel parc informatique', 800.00, NULL, 'Service', '2024-01-16 09:10:00', NULL),
(8, 'Formation Cybersécurité', 'Formation sécurité informatique - 2 jours', 1200.00, NULL, 'Service', '2024-01-16 09:20:00', NULL),
(9, 'Audit Système Informatique', 'Audit complet infrastructure et recommandations', 2500.00, NULL, 'Service', '2024-01-16 09:30:00', NULL),
(10, 'Cloud Hosting Annuel', 'Hébergement cloud sécurisé, 99.9% uptime, 100GB', 1500.00, NULL, 'Service', '2024-01-16 09:40:00', NULL);

-- --------------------------------------------------------

--
-- Structure de la table `company`
--

CREATE TABLE `company` (
  `id_company` int(11) NOT NULL,
  `id_contact` int(11) NOT NULL,
  `company_name` varchar(200) NOT NULL,
  `web_site` varchar(255) DEFAULT NULL,
  `matricule_fiscal` varchar(100) DEFAULT NULL,
  `activity_field` varchar(150) DEFAULT NULL,
  `nb_employees` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `company`
--

INSERT INTO `company` (`id_company`, `id_contact`, `company_name`, `web_site`, `matricule_fiscal`, `activity_field`, `nb_employees`) VALUES
(1, 1, 'TechSolve Tunisia', 'www.techsolve.tn', 'MF-2018-001234', 'Information Technology', 45),
(2, 2, 'SoftVision', 'www.softvision.tn', 'MF-2019-005678', 'Software Development', 30),
(3, 3, 'Global Import Co.', 'www.globalimport.tn', 'MF-2015-009012', 'Import & Export', 120),
(4, 4, 'MediaPro Agency', 'www.mediapro.tn', 'MF-2020-003456', 'Marketing & Media', 18),
(5, 5, 'ConstructPlus', 'www.constructplus.tn', 'MF-2012-007890', 'Construction', 200),
(6, 6, 'AgriTech Solutions', 'www.agritech.tn', 'MF-2021-002345', 'Agriculture Technology', 25);

-- --------------------------------------------------------

--
-- Structure de la table `contact`
--

CREATE TABLE `contact` (
  `id_contact` int(11) NOT NULL,
  `email` varchar(150) NOT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `adresse` varchar(255) DEFAULT NULL,
  `type_contact` enum('person','company') NOT NULL,
  `id_user` int(11) NOT NULL,
  `date_creationCon` datetime DEFAULT NULL,
  `date_modificationCon` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `contact`
--

INSERT INTO `contact` (`id_contact`, `email`, `phone`, `adresse`, `type_contact`, `id_user`, `date_creationCon`, `date_modificationCon`) VALUES
(1, 'contact@techsolve.tn', '+216 71 100 200', '10 Rue de la Liberté, Tunis', 'company', 2, '2024-02-01 09:00:00', NULL),
(2, 'info@softvision.tn', '+216 71 200 300', '25 Avenue Habib Bourguiba, Sfax', 'company', 2, '2024-02-05 10:00:00', NULL),
(3, 'hello@globalimport.tn', '+216 73 300 400', '5 Rue du Commerce, Sousse', 'company', 3, '2024-02-10 11:00:00', NULL),
(4, 'contact@mediapro.tn', '+216 71 400 500', '18 Avenue de la République, Tunis', 'company', 3, '2024-02-15 09:30:00', NULL),
(5, 'info@constructplus.tn', '+216 74 500 600', '32 Rue Industrielle, Monastir', 'company', 4, '2024-03-01 10:00:00', NULL),
(6, 'contact@agritech.tn', '+216 76 600 700', '7 Route de Bizerte, Bizerte', 'company', 4, '2024-03-05 11:00:00', NULL),
(7, 'ali.boughanmi@gmail.com', '+216 22 111 222', '14 Rue Ibn Khaldoun, Tunis', 'person', 2, '2024-02-20 09:00:00', NULL),
(8, 'fatma.salem@yahoo.fr', '+216 25 222 333', '8 Avenue Farhat Hached, Sfax', 'person', 2, '2024-02-22 10:00:00', NULL),
(9, 'omar.khelifi@outlook.com', '+216 20 333 444', '3 Rue de la Paix, Sousse', 'person', 3, '2024-03-01 09:30:00', NULL),
(10, 'yasmine.gharbi@gmail.com', '+216 27 444 555', '21 Avenue de Carthage, Tunis', 'person', 3, '2024-03-05 10:00:00', NULL),
(11, 'nizar.hamdi@gmail.com', '+216 23 555 666', '9 Rue des Fleurs, Nabeul', 'person', 4, '2024-03-10 11:00:00', NULL),
(12, 'rania.dridi@gmail.com', '+216 29 666 777', '15 Avenue de la Médina, Kairouan', 'person', 4, '2024-03-15 09:00:00', NULL);

-- --------------------------------------------------------

--
-- Structure de la table `offre`
--

CREATE TABLE `offre` (
  `id_offer` int(11) NOT NULL,
  `title` varchar(200) NOT NULL,
  `id_contact` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `status` enum('Pending','Active','Cancelled','Confirmed') NOT NULL DEFAULT 'Pending',
  `offer_type` enum('service','product') NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `date_creationO` datetime DEFAULT NULL,
  `date_modificationO` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `offre`
--

INSERT INTO `offre` (`id_offer`, `title`, `id_contact`, `id_user`, `status`, `offer_type`, `description`, `price`, `date_creationO`, `date_modificationO`) VALUES
(1, 'Offre Équipement Informatique - TechSolve', 1, 2, 'Confirmed', 'product', 'Fourniture de matériel informatique complet pour bureau de 10 postes', 15800.00, '2024-03-01 10:00:00', NULL),
(2, 'Offre Développement Plateforme - SoftVision', 2, 2, 'Active', 'service', 'Développement d une plateforme de gestion interne', 12000.00, '2024-03-05 11:00:00', NULL),
(3, 'Offre Réseau & Infrastructure - Global Import', 3, 3, 'Pending', 'product', 'Installation réseau complet pour nouveau entrepôt', 9500.00, '2024-03-10 09:30:00', NULL),
(4, 'Offre Maintenance Annuelle - MediaPro', 4, 3, 'Confirmed', 'service', 'Contrat de maintenance annuel pour 15 postes', 9600.00, '2024-03-12 10:00:00', NULL),
(5, 'Offre Serveur & Stockage - ConstructPlus', 5, 4, 'Active', 'product', 'Acquisition serveur et solution de stockage centralisée', 8500.00, '2024-03-15 11:00:00', NULL),
(6, 'Offre Formation & Audit - AgriTech', 6, 4, 'Pending', 'service', 'Formation cybersécurité + audit système pour équipe technique', 3700.00, '2024-03-18 09:00:00', NULL),
(7, 'Offre Cloud & Hosting - Ali Boughanmi', 7, 2, 'Cancelled', 'service', 'Solution hébergement cloud pour projet personnel', 1500.00, '2024-03-20 10:00:00', NULL),
(8, 'Offre Laptop - Yasmine Gharbi', 10, 3, 'Confirmed', 'product', 'Fourniture laptop professionnel', 1250.00, '2024-03-22 11:00:00', NULL);

-- --------------------------------------------------------

--
-- Structure de la table `offre_article`
--

CREATE TABLE `offre_article` (
  `id_offer_article` int(11) NOT NULL,
  `id_offre` int(11) NOT NULL,
  `id_article` int(11) NOT NULL,
  `quantite` int(11) NOT NULL DEFAULT 1,
  `unit_price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `total` decimal(10,2) NOT NULL DEFAULT 0.00,
  `add_date` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `offre_article`
--

INSERT INTO `offre_article` (`id_offer_article`, `id_offre`, `id_article`, `quantite`, `unit_price`, `total`, `add_date`) VALUES
(1, 1, 1, 10, 1250.00, 12500.00, '2024-03-01 10:05:00'),
(2, 1, 2, 10, 320.00, 3200.00, '2024-03-01 10:06:00'),
(3, 1, 3, 1, 450.00, 450.00, '2024-03-01 10:07:00'),
(4, 2, 6, 1, 5000.00, 5000.00, '2024-03-05 11:05:00'),
(5, 2, 10, 1, 1500.00, 1500.00, '2024-03-05 11:06:00'),
(6, 3, 4, 5, 890.00, 4450.00, '2024-03-10 09:35:00'),
(7, 3, 1, 5, 1250.00, 6250.00, '2024-03-10 09:36:00'),
(8, 4, 7, 12, 800.00, 9600.00, '2024-03-12 10:05:00'),
(9, 5, 5, 2, 3500.00, 7000.00, '2024-03-15 11:05:00'),
(10, 5, 4, 1, 890.00, 890.00, '2024-03-15 11:06:00'),
(11, 6, 8, 1, 1200.00, 1200.00, '2024-03-18 09:05:00'),
(12, 6, 9, 1, 2500.00, 2500.00, '2024-03-18 09:06:00'),
(13, 7, 10, 1, 1500.00, 1500.00, '2024-03-20 10:05:00'),
(14, 8, 1, 1, 1250.00, 1250.00, '2024-03-22 11:05:00');

-- --------------------------------------------------------

--
-- Structure de la table `orders`
--

CREATE TABLE `orders` (
  `id_order` int(11) NOT NULL,
  `id_offer` int(11) NOT NULL,
  `id_contact` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `statusOR` enum('Pending','In Progress','Delivered','Cancelled') NOT NULL DEFAULT 'Pending',
  `date_delivery` date DEFAULT NULL,
  `payment_type` varchar(100) DEFAULT NULL,
  `price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `date_creationOR` datetime DEFAULT NULL,
  `date_modificationOR` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `orders`
--

INSERT INTO `orders` (`id_order`, `id_offer`, `id_contact`, `id_user`, `statusOR`, `date_delivery`, `payment_type`, `price`, `date_creationOR`, `date_modificationOR`) VALUES
(1, 1, 1, 2, 'Delivered', '2024-04-15', 'Virement bancaire', 15800.00, '2024-03-20 10:00:00', NULL),
(2, 4, 4, 3, 'In Progress', '2024-05-01', 'Chèque', 9600.00, '2024-03-25 11:00:00', NULL),
(3, 8, 10, 3, 'Delivered', '2024-04-10', 'Espèces', 1250.00, '2024-03-28 09:00:00', NULL),
(4, 2, 2, 2, 'Pending', '2024-06-01', 'Virement bancaire', 12000.00, '2024-04-01 10:00:00', NULL),
(5, 5, 5, 4, 'In Progress', '2024-05-20', 'Virement bancaire', 8500.00, '2024-04-05 11:00:00', NULL);

-- --------------------------------------------------------

--
-- Structure de la table `order_article`
--

CREATE TABLE `order_article` (
  `id_order_article` int(11) NOT NULL,
  `id_order` int(11) NOT NULL,
  `article_name` varchar(200) NOT NULL,
  `unit_price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `total` decimal(10,2) NOT NULL DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `order_article`
--

INSERT INTO `order_article` (`id_order_article`, `id_order`, `article_name`, `unit_price`, `quantity`, `total`) VALUES
(1, 1, 'Laptop Dell Latitude 5540', 1250.00, 10, 12500.00),
(2, 1, 'Écran Samsung 27\"', 320.00, 10, 3200.00),
(3, 1, 'Imprimante HP LaserJet', 450.00, 1, 450.00),
(4, 2, 'Maintenance Informatique', 800.00, 12, 9600.00),
(5, 3, 'Laptop Dell Latitude 5540', 1250.00, 1, 1250.00),
(6, 4, 'Développement Application Web', 5000.00, 1, 5000.00),
(7, 4, 'Cloud Hosting Annuel', 1500.00, 1, 1500.00),
(8, 5, 'Serveur HP ProLiant DL380', 3500.00, 2, 7000.00),
(9, 5, 'Switch Cisco 24 ports', 890.00, 1, 890.00);

-- --------------------------------------------------------

--
-- Structure de la table `permission`
--

CREATE TABLE `permission` (
  `id_permission` int(11) NOT NULL,
  `nom_permission` varchar(100) NOT NULL,
  `descriptionPerm` text DEFAULT NULL,
  `date_creationPerm` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `permission`
--

INSERT INTO `permission` (`id_permission`, `nom_permission`, `descriptionPerm`, `date_creationPerm`) VALUES
(1, 'manage_users', 'Create, edit and delete users', '2024-01-10 08:00:00'),
(2, 'manage_contacts', 'Create, edit and delete contacts', '2024-01-10 08:00:00'),
(3, 'manage_offers', 'Create, edit and delete offers', '2024-01-10 08:00:00'),
(4, 'manage_orders', 'Create, edit and delete orders', '2024-01-10 08:00:00'),
(5, 'manage_articles', 'Create, edit and delete articles', '2024-01-10 08:00:00'),
(6, 'manage_tasks', 'Create, edit and delete tasks', '2024-01-10 08:00:00'),
(7, 'view_reports', 'View dashboards and reports', '2024-01-10 08:00:00'),
(8, 'export_data', 'Export data to CSV or PDF', '2024-01-10 08:00:00');

-- --------------------------------------------------------

--
-- Structure de la table `person`
--

CREATE TABLE `person` (
  `id_person` int(11) NOT NULL,
  `id_contact` int(11) NOT NULL,
  `nom` varchar(150) NOT NULL,
  `responsability` varchar(150) DEFAULT NULL,
  `date_naissance` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `person`
--

INSERT INTO `person` (`id_person`, `id_contact`, `nom`, `responsability`, `date_naissance`) VALUES
(1, 7, 'Ali Boughanmi', 'Directeur Commercial', '1985-04-12'),
(2, 8, 'Fatma Salem', 'Responsable Achats', '1990-07-23'),
(3, 9, 'Omar Khelifi', 'Ingénieur Informatique', '1988-11-05'),
(4, 10, 'Yasmine Gharbi', 'Chef de Projet', '1992-03-18'),
(5, 11, 'Nizar Hamdi', 'Consultant', '1987-09-30'),
(6, 12, 'Rania Dridi', 'Directrice Marketing', '1993-01-14');

-- --------------------------------------------------------

--
-- Structure de la table `task`
--

CREATE TABLE `task` (
  `id_task` int(11) NOT NULL,
  `title_task` varchar(200) NOT NULL,
  `id_contact` int(11) DEFAULT NULL,
  `id_user` int(11) NOT NULL,
  `statut_task` enum('To do','Planned','Done','Cancelled') NOT NULL DEFAULT 'To do',
  `due_date` date DEFAULT NULL,
  `descriptionT` text DEFAULT NULL,
  `type_task` enum('Meeting','Call','Deadline','Task') NOT NULL,
  `priority_task` enum('Low','Medium','High','Urgent') NOT NULL DEFAULT 'Medium',
  `date_creationT` datetime DEFAULT NULL,
  `date_modificationT` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `task`
--

INSERT INTO `task` (`id_task`, `title_task`, `id_contact`, `id_user`, `statut_task`, `due_date`, `descriptionT`, `type_task`, `priority_task`, `date_creationT`, `date_modificationT`) VALUES
(1, 'Appel de suivi - TechSolve', 1, 2, 'Done', '2024-03-05', 'Appel pour confirmer les détails de la commande', 'Call', 'High', '2024-03-01 10:00:00', NULL),
(2, 'Réunion présentation - SoftVision', 2, 2, 'Planned', '2024-03-11', 'Présentation de la proposition de développement', 'Meeting', 'Medium', '2024-03-05 11:00:00', '2026-03-10 22:33:42'),
(3, 'Envoi devis - Global Import', 3, 3, 'Done', '2024-03-12', 'Envoyer le devis final pour l infrastructure réseau', 'Task', 'Medium', '2024-03-10 09:00:00', NULL),
(4, 'Relance offre - MediaPro', 4, 3, 'Done', '2024-03-15', 'Relancer le client pour validation du contrat maintenance', 'Call', 'Medium', '2024-03-12 10:00:00', NULL),
(5, 'Visite technique - ConstructPlus', 5, 4, 'Done', '2024-03-20', 'Visite sur site pour évaluation besoins serveur', 'Meeting', 'High', '2024-03-15 11:00:00', NULL),
(6, 'Audit préliminaire - AgriTech', 6, 4, 'Planned', '2024-04-10', 'Réaliser un audit préliminaire du système informatique', 'Task', 'Medium', '2024-03-18 09:00:00', NULL),
(7, 'Suivi livraison - TechSolve', 1, 2, 'Done', '2024-04-16', 'Confirmer la bonne réception du matériel livré', 'Call', 'Low', '2024-04-15 08:00:00', NULL),
(8, 'Deadline contrat - SoftVision', 2, 2, 'To do', '2024-05-30', 'Date limite signature contrat développement', 'Deadline', 'Urgent', '2024-04-01 10:00:00', NULL),
(9, 'Formation utilisateurs - MediaPro', 4, 3, 'Planned', '2024-05-10', 'Former les utilisateurs sur les nouveaux outils', 'Meeting', 'Medium', '2024-03-25 11:00:00', NULL),
(10, 'Relance - Omar Khelifi', 9, 3, 'To do', '2024-04-25', 'Reprendre contact pour proposition consulting', 'Call', 'Low', '2024-04-01 09:00:00', NULL),
(11, 'Réunion bilan Q1', NULL, 1, 'Done', '2024-04-05', 'Réunion interne bilan du premier trimestre commercial', 'Meeting', 'High', '2024-03-30 08:00:00', NULL),
(12, 'Mise à jour CRM', NULL, 1, 'To do', '2024-04-30', 'Mettre à jour toutes les fiches contacts dans le CRM', 'Task', 'Medium', '2024-04-01 08:00:00', NULL);

-- --------------------------------------------------------

--
-- Structure de la table `user`
--

CREATE TABLE `user` (
  `id_user` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `responsability` enum('admin','commercial') NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `date_creationUser` datetime DEFAULT NULL,
  `date_modificationUser` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `user`
--

INSERT INTO `user` (`id_user`, `username`, `email`, `password`, `responsability`, `is_active`, `date_creationUser`, `date_modificationUser`) VALUES
(1, 'Elae Abdennebi', 'elae@crm.tn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 1, '2024-01-10 08:00:00', '2026-03-10 22:49:54'),
(2, 'Sonia Trabelsi', 'sonia.trabelsi@crm.tn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'commercial', 1, '2024-01-12 09:00:00', NULL),
(3, 'Karim Mansour', 'karim.mansour@crm.tn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'commercial', 1, '2024-02-01 10:00:00', NULL),
(4, 'Lina Chahed', 'lina.chahed@crm.tn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'commercial', 1, '2024-02-15 11:00:00', NULL),
(5, 'Mohamed Jlassi', 'mohamed.jlassi@crm.tn', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 0, '2024-03-01 08:30:00', NULL);

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `article`
--
ALTER TABLE `article`
  ADD PRIMARY KEY (`id_article`);

--
-- Index pour la table `company`
--
ALTER TABLE `company`
  ADD PRIMARY KEY (`id_company`),
  ADD KEY `fk_company_contact` (`id_contact`);

--
-- Index pour la table `contact`
--
ALTER TABLE `contact`
  ADD PRIMARY KEY (`id_contact`),
  ADD KEY `fk_contact_user` (`id_user`);

--
-- Index pour la table `offre`
--
ALTER TABLE `offre`
  ADD PRIMARY KEY (`id_offer`),
  ADD KEY `fk_offre_contact` (`id_contact`),
  ADD KEY `fk_offre_user` (`id_user`);

--
-- Index pour la table `offre_article`
--
ALTER TABLE `offre_article`
  ADD PRIMARY KEY (`id_offer_article`),
  ADD KEY `fk_oa_offre` (`id_offre`),
  ADD KEY `fk_oa_article` (`id_article`);

--
-- Index pour la table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id_order`),
  ADD KEY `fk_orders_offer` (`id_offer`),
  ADD KEY `fk_orders_contact` (`id_contact`),
  ADD KEY `fk_orders_user` (`id_user`);

--
-- Index pour la table `order_article`
--
ALTER TABLE `order_article`
  ADD PRIMARY KEY (`id_order_article`),
  ADD KEY `fk_order_article_order` (`id_order`);

--
-- Index pour la table `permission`
--
ALTER TABLE `permission`
  ADD PRIMARY KEY (`id_permission`);

--
-- Index pour la table `person`
--
ALTER TABLE `person`
  ADD PRIMARY KEY (`id_person`),
  ADD KEY `fk_person_contact` (`id_contact`);

--
-- Index pour la table `task`
--
ALTER TABLE `task`
  ADD PRIMARY KEY (`id_task`),
  ADD KEY `fk_task_contact` (`id_contact`),
  ADD KEY `fk_task_user` (`id_user`);

--
-- Index pour la table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `article`
--
ALTER TABLE `article`
  MODIFY `id_article` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT pour la table `company`
--
ALTER TABLE `company`
  MODIFY `id_company` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT pour la table `contact`
--
ALTER TABLE `contact`
  MODIFY `id_contact` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT pour la table `offre`
--
ALTER TABLE `offre`
  MODIFY `id_offer` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT pour la table `offre_article`
--
ALTER TABLE `offre_article`
  MODIFY `id_offer_article` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT pour la table `orders`
--
ALTER TABLE `orders`
  MODIFY `id_order` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT pour la table `order_article`
--
ALTER TABLE `order_article`
  MODIFY `id_order_article` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT pour la table `permission`
--
ALTER TABLE `permission`
  MODIFY `id_permission` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT pour la table `person`
--
ALTER TABLE `person`
  MODIFY `id_person` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT pour la table `task`
--
ALTER TABLE `task`
  MODIFY `id_task` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT pour la table `user`
--
ALTER TABLE `user`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `company`
--
ALTER TABLE `company`
  ADD CONSTRAINT `fk_company_contact` FOREIGN KEY (`id_contact`) REFERENCES `contact` (`id_contact`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `contact`
--
ALTER TABLE `contact`
  ADD CONSTRAINT `fk_contact_user` FOREIGN KEY (`id_user`) REFERENCES `user` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `offre`
--
ALTER TABLE `offre`
  ADD CONSTRAINT `fk_offre_contact` FOREIGN KEY (`id_contact`) REFERENCES `contact` (`id_contact`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_offre_user` FOREIGN KEY (`id_user`) REFERENCES `user` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `offre_article`
--
ALTER TABLE `offre_article`
  ADD CONSTRAINT `fk_oa_article` FOREIGN KEY (`id_article`) REFERENCES `article` (`id_article`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_oa_offre` FOREIGN KEY (`id_offre`) REFERENCES `offre` (`id_offer`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `fk_orders_contact` FOREIGN KEY (`id_contact`) REFERENCES `contact` (`id_contact`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_orders_offer` FOREIGN KEY (`id_offer`) REFERENCES `offre` (`id_offer`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_orders_user` FOREIGN KEY (`id_user`) REFERENCES `user` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `order_article`
--
ALTER TABLE `order_article`
  ADD CONSTRAINT `fk_order_article_order` FOREIGN KEY (`id_order`) REFERENCES `orders` (`id_order`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `person`
--
ALTER TABLE `person`
  ADD CONSTRAINT `fk_person_contact` FOREIGN KEY (`id_contact`) REFERENCES `contact` (`id_contact`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `task`
--
ALTER TABLE `task`
  ADD CONSTRAINT `fk_task_contact` FOREIGN KEY (`id_contact`) REFERENCES `contact` (`id_contact`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_task_user` FOREIGN KEY (`id_user`) REFERENCES `user` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
