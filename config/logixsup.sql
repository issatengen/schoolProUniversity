-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : lun. 22 juin 2026 à 13:29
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
-- Base de données : `logixsup`
--

-- --------------------------------------------------------

--
-- Structure de la table `classe`
--

CREATE TABLE `classe` (
  `id` int(11) NOT NULL,
  `school_id` int(11) NOT NULL,
  `shool_year_id` int(11) NOT NULL,
  `school_level_id` int(11) DEFAULT NULL,
  `class_code` varchar(10) NOT NULL,
  `class_label` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `classe`
--

INSERT INTO `classe` (`id`, `school_id`, `shool_year_id`, `school_level_id`, `class_code`, `class_label`) VALUES
(1, 1, 1, NULL, 'GENINFO', 'GÉNIE INFORMATIQUE'),
(2, 2, 1, NULL, 'INFONUM', 'INFORMATIQUE ET NUMERIQUE'),
(3, 2, 1, NULL, 'SANTE', 'SANTE ET PARAMEDICAL'),
(4, 1, 1, NULL, 'DRO', 'DROIT ET SCIENCES JURIDIQUES'),
(5, 1, 2, NULL, 'GENINFO', 'GÉNIE INFORMATIQUE'),
(6, 2, 2, NULL, 'INFONUM', 'INFORMATIQUE ET NUMERIQUE'),
(7, 2, 2, NULL, 'SANTE', 'SANTE ET PARAMEDICAL'),
(8, 1, 2, NULL, 'DRO', 'DROIT ET SCIENCES JURIDIQUES');

-- --------------------------------------------------------

--
-- Structure de la table `coefficient`
--

CREATE TABLE `coefficient` (
  `id` int(11) NOT NULL,
  `subject_id` int(11) NOT NULL,
  `speciality_id` int(11) NOT NULL,
  `code` varchar(10) DEFAULT NULL,
  `value` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `credit`
--

CREATE TABLE `credit` (
  `id` int(11) NOT NULL,
  `value` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `credit_subject`
--

CREATE TABLE `credit_subject` (
  `credit_id` int(11) NOT NULL,
  `subject_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `deduction`
--

CREATE TABLE `deduction` (
  `id` int(11) NOT NULL,
  `date` date NOT NULL,
  `amount` int(11) NOT NULL,
  `description` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `deduction`
--

INSERT INTO `deduction` (`id`, `date`, `amount`, `description`) VALUES
(1, '2026-06-12', 50000, 'Ordinateur portable');

-- --------------------------------------------------------

--
-- Structure de la table `deduction_registration`
--

CREATE TABLE `deduction_registration` (
  `deduction_id` int(11) NOT NULL,
  `registration_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `deduction_registration`
--

INSERT INTO `deduction_registration` (`deduction_id`, `registration_id`) VALUES
(1, 16),
(1, 20);

-- --------------------------------------------------------

--
-- Structure de la table `doctrine_migration_versions`
--

CREATE TABLE `doctrine_migration_versions` (
  `version` varchar(191) NOT NULL,
  `executed_at` datetime DEFAULT NULL,
  `execution_time` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Déchargement des données de la table `doctrine_migration_versions`
--

INSERT INTO `doctrine_migration_versions` (`version`, `executed_at`, `execution_time`) VALUES
('DoctrineMigrations\\Version20260611022853', '2026-06-11 04:29:45', 91738);

-- --------------------------------------------------------

--
-- Structure de la table `evaluated_competence`
--

CREATE TABLE `evaluated_competence` (
  `id` int(11) NOT NULL,
  `classe_id` int(11) NOT NULL,
  `subject_id` int(11) NOT NULL,
  `code` varchar(20) NOT NULL,
  `description` longtext DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `expense`
--

CREATE TABLE `expense` (
  `id` int(11) NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `created_by_id` int(11) DEFAULT NULL,
  `approved_by_id` int(11) DEFAULT NULL,
  `school_id` int(11) DEFAULT NULL,
  `school_year_id` int(11) DEFAULT NULL,
  `code` varchar(10) DEFAULT NULL,
  `label` varchar(70) DEFAULT NULL,
  `description` longtext DEFAULT NULL,
  `amount` int(11) DEFAULT NULL,
  `date` date DEFAULT NULL,
  `status` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `expense`
--

INSERT INTO `expense` (`id`, `category_id`, `created_by_id`, `approved_by_id`, `school_id`, `school_year_id`, `code`, `label`, `description`, `amount`, `date`, `status`) VALUES
(1, 2, NULL, NULL, 1, 2, 'EXP1', 'Marketing digital', 'Marketing sur Facebook et Google', 100000, '2026-06-22', '0'),
(2, 2, NULL, NULL, 1, 2, 'EXP2', 'Affiches publicitaires', 'Affiches publicitaires et banderoles', 100000, '2026-06-22', '1');

-- --------------------------------------------------------

--
-- Structure de la table `expense_category`
--

CREATE TABLE `expense_category` (
  `id` int(11) NOT NULL,
  `school_id` int(11) DEFAULT NULL,
  `code` varchar(10) NOT NULL,
  `label` varchar(70) NOT NULL,
  `text` longtext DEFAULT NULL,
  `budget` int(11) DEFAULT NULL,
  `status` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `expense_category`
--

INSERT INTO `expense_category` (`id`, `school_id`, `code`, `label`, `text`, `budget`, `status`) VALUES
(1, 1, 'EXPCATSAL', 'SALAIRE', 'Salaire du personnel administratif et des enseignants', NULL, '0'),
(2, 1, 'EXPCATPUB', 'PUBLICITÉ', 'Budget alloué au marketing', 300000, '0'),
(3, 1, 'EXPCATMAT', 'FOURNITURES / MATÉRIELS / LOGICIEL', 'Fournitures et matériels', 3000000, '0'),
(4, 1, 'EXPCATMAIN', 'MAINTENANCE', 'Maintenance du matériel endommagé', 400000, '0');

-- --------------------------------------------------------

--
-- Structure de la table `installment`
--

CREATE TABLE `installment` (
  `id` int(11) NOT NULL,
  `code` varchar(10) NOT NULL,
  `label` varchar(70) DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date NOT NULL,
  `amount` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `installment`
--

INSERT INTO `installment` (`id`, `code`, `label`, `start_date`, `end_date`, `amount`) VALUES
(1, 'PTBTSIND', 'Première tranche BTS industrielle', '2026-10-01', '2026-12-12', 250000),
(2, 'DTBTSIND', 'Deuxième tranche BTS industrielle', '2026-12-12', '2027-01-12', 200000),
(3, 'TTBTSIND', 'Troisième tranche BTS industrielle', '2027-01-12', '2027-02-12', 50000),
(4, 'PTINFOAQP', 'Première tranche INFO AQP', '2026-06-01', '2026-06-20', 150000),
(5, 'DTINFOAQP', 'Deuxième tranche INFO AQP', '2026-06-20', '2026-07-15', 100000),
(6, 'TTINFOAQP', 'Troisième tranche INFO AQP', '2026-07-15', '2026-08-01', 50000),
(7, 'PTSANTEDQP', 'Première tranche santé DQP', '2026-07-01', '2026-09-01', 250000),
(8, 'DTSANTEDQP', 'Deuxième tranche santé DQP', '2026-08-01', '2026-09-01', 200000),
(9, 'TTSANTEDQP', 'troisième tranche santé DQP', '2026-09-01', '2026-09-15', 50000),
(10, 'PTBTSDPV', 'Première tranche BTS droit', '2026-10-10', '2026-12-11', 200000),
(11, 'DTBTSDPV', 'Deuxième tranche BTS droit', '2026-12-12', '2027-01-12', 150000),
(12, 'TTBTSDPV', 'Troisième tranche BTS droit', '2027-01-01', '2027-02-02', 50000);

-- --------------------------------------------------------

--
-- Structure de la table `installment_speciality_classe`
--

CREATE TABLE `installment_speciality_classe` (
  `installment_id` int(11) NOT NULL,
  `speciality_classe_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `installment_speciality_classe`
--

INSERT INTO `installment_speciality_classe` (`installment_id`, `speciality_classe_id`) VALUES
(1, 1),
(2, 1),
(3, 1),
(4, 2),
(5, 2),
(6, 2),
(7, 3),
(8, 3),
(9, 3),
(10, 14),
(11, 14),
(12, 14);

-- --------------------------------------------------------

--
-- Structure de la table `language`
--

CREATE TABLE `language` (
  `id` int(11) NOT NULL,
  `code` varchar(5) NOT NULL,
  `label` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `language`
--

INSERT INTO `language` (`id`, `code`, `label`) VALUES
(1, 'FR', 'Français'),
(2, 'EN', 'English');

-- --------------------------------------------------------

--
-- Structure de la table `level`
--

CREATE TABLE `level` (
  `id` int(11) NOT NULL,
  `code` varchar(10) NOT NULL,
  `label` varchar(70) DEFAULT NULL,
  `status` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `level`
--

INSERT INTO `level` (`id`, `code`, `label`, `status`) VALUES
(1, 'BTS1', 'BREVET DE TECHNICIEN SUPÉRIEUR 1', 'A'),
(2, 'BTS2', 'BREVET DE TECHNICIEN SUPÉRIEUR 2', 'A'),
(3, 'LICENCE', 'LICENCE', 'A'),
(4, 'MASTER1', 'MASTER 1', 'A'),
(5, 'MASTER2', 'MASTER 2', 'A'),
(6, 'CQP', 'Certificat de Qualification Professionnelle', 'A'),
(7, 'DQP', 'Diplôme de Qualification Professionnelle', 'A'),
(8, 'AQP', 'Attestation de Qualification Professionnelle', 'A');

-- --------------------------------------------------------

--
-- Structure de la table `mark`
--

CREATE TABLE `mark` (
  `id` int(11) NOT NULL,
  `subject_id` int(11) NOT NULL,
  `sequence_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `registration_id` int(11) NOT NULL,
  `value` double NOT NULL,
  `date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `mark`
--

INSERT INTO `mark` (`id`, `subject_id`, `sequence_id`, `user_id`, `registration_id`, `value`, `date`) VALUES
(1, 9, 1, 1, 14, 16, '2026-06-14'),
(2, 9, 1, 1, 18, 19, '2026-06-14'),
(3, 9, 1, 1, 16, 19, '2026-06-14'),
(4, 9, 1, 1, 15, 15, '2026-06-14'),
(5, 9, 1, 1, 17, 22, '2026-06-14'),
(6, 5, 1, 1, 14, 17, '2026-06-14'),
(7, 5, 1, 1, 18, 13, '2026-06-14'),
(8, 5, 1, 1, 16, 25, '2026-06-14'),
(9, 5, 1, 1, 15, 19, '2026-06-14'),
(10, 5, 1, 1, 17, 19, '2026-06-14'),
(11, 9, 1, 1, 20, 25, '2026-06-16'),
(12, 9, 1, 1, 19, 28, '2026-06-16'),
(13, 9, 2, 1, 20, 45, '2026-06-16'),
(14, 9, 2, 1, 19, 39, '2026-06-16'),
(15, 9, 3, 1, 10, 16, '2026-06-17'),
(16, 9, 3, 1, 11, 15, '2026-06-17'),
(17, 9, 3, 1, 4, 18, '2026-06-17'),
(18, 9, 3, 1, 2, 16, '2026-06-17'),
(19, 9, 3, 1, 8, 14, '2026-06-17'),
(20, 9, 3, 1, 5, 19, '2026-06-17'),
(21, 9, 3, 1, 9, 12, '2026-06-17'),
(22, 9, 3, 1, 6, 13, '2026-06-17'),
(23, 9, 3, 1, 7, 16, '2026-06-17'),
(24, 9, 3, 1, 3, 15, '2026-06-17'),
(25, 9, 7, 1, 10, 10, '2026-06-17'),
(26, 9, 7, 1, 11, 13, '2026-06-17'),
(27, 9, 7, 1, 4, 10, '2026-06-17'),
(28, 9, 7, 1, 2, 15, '2026-06-17'),
(29, 9, 7, 1, 8, 14, '2026-06-17'),
(30, 9, 7, 1, 5, 12, '2026-06-17'),
(31, 9, 7, 1, 9, 11, '2026-06-17'),
(32, 9, 7, 1, 6, 10, '2026-06-17'),
(33, 9, 7, 1, 7, 12, '2026-06-17'),
(34, 9, 7, 1, 3, 13, '2026-06-17'),
(35, 9, 6, 1, 10, 20, '2026-06-17'),
(36, 9, 6, 1, 11, 21, '2026-06-17'),
(37, 9, 6, 1, 4, 21, '2026-06-17'),
(38, 9, 6, 1, 2, 20, '2026-06-17'),
(39, 9, 6, 1, 8, 16, '2026-06-17'),
(40, 9, 6, 1, 5, 18, '2026-06-17'),
(41, 9, 6, 1, 9, 19, '2026-06-17'),
(42, 9, 6, 1, 6, 17, '2026-06-17'),
(43, 9, 6, 1, 7, 15, '2026-06-17'),
(44, 9, 6, 1, 3, 13, '2026-06-17'),
(45, 9, 5, 1, 10, 15, '2026-06-17'),
(46, 9, 5, 1, 11, 19, '2026-06-17'),
(47, 9, 5, 1, 4, 16, '2026-06-17'),
(48, 9, 5, 1, 2, 14, '2026-06-17'),
(49, 9, 5, 1, 8, 15, '2026-06-17'),
(50, 9, 5, 1, 5, 18, '2026-06-17'),
(51, 9, 5, 1, 9, 16, '2026-06-17'),
(52, 9, 5, 1, 6, 15, '2026-06-17'),
(53, 9, 5, 1, 7, 19, '2026-06-17'),
(54, 9, 5, 1, 3, 20, '2026-06-17'),
(55, 9, 4, 1, 10, 16, '2026-06-17'),
(56, 9, 4, 1, 11, 17, '2026-06-17'),
(57, 9, 4, 1, 4, 17, '2026-06-17'),
(58, 9, 4, 1, 2, 17, '2026-06-17'),
(59, 9, 4, 1, 8, 18, '2026-06-17'),
(60, 9, 4, 1, 5, 16, '2026-06-17'),
(61, 9, 4, 1, 9, 16, '2026-06-17'),
(62, 9, 4, 1, 6, 18, '2026-06-17'),
(63, 9, 4, 1, 7, 17, '2026-06-17'),
(64, 9, 4, 1, 3, 18, '2026-06-17'),
(65, 5, 3, 1, 10, 15, '2026-06-17'),
(66, 5, 3, 1, 11, 15, '2026-06-17'),
(67, 5, 3, 1, 4, 15, '2026-06-17'),
(68, 5, 3, 1, 2, 14, '2026-06-17'),
(69, 5, 3, 1, 8, 14, '2026-06-17'),
(70, 5, 3, 1, 5, 14, '2026-06-17'),
(71, 5, 3, 1, 9, 16, '2026-06-17'),
(72, 5, 3, 1, 6, 15, '2026-06-17'),
(73, 5, 3, 1, 7, 13, '2026-06-17'),
(74, 5, 3, 1, 3, 14, '2026-06-17'),
(75, 5, 7, 1, 10, 9, '2026-06-17'),
(76, 5, 7, 1, 11, 10, '2026-06-17'),
(77, 5, 7, 1, 4, 10, '2026-06-17'),
(78, 5, 7, 1, 2, 12, '2026-06-17'),
(79, 5, 7, 1, 8, 13, '2026-06-17'),
(80, 5, 7, 1, 5, 13, '2026-06-17'),
(81, 5, 7, 1, 9, 14, '2026-06-17'),
(82, 5, 7, 1, 6, 14, '2026-06-17'),
(83, 5, 7, 1, 7, 14, '2026-06-17'),
(84, 5, 7, 1, 3, 12, '2026-06-17'),
(85, 5, 6, 1, 10, 23, '2026-06-17'),
(86, 5, 6, 1, 11, 16, '2026-06-17'),
(87, 5, 6, 1, 4, 19, '2026-06-17'),
(88, 5, 6, 1, 2, 20, '2026-06-17'),
(89, 5, 6, 1, 8, 20, '2026-06-17'),
(90, 5, 6, 1, 5, 21, '2026-06-17'),
(91, 5, 6, 1, 9, 22, '2026-06-17'),
(92, 5, 6, 1, 6, 21, '2026-06-17'),
(93, 5, 6, 1, 7, 20, '2026-06-17'),
(94, 5, 6, 1, 3, 20, '2026-06-17'),
(95, 5, 5, 1, 10, 20, '2026-06-17'),
(96, 5, 5, 1, 11, 19, '2026-06-17'),
(97, 5, 5, 1, 4, 18, '2026-06-17'),
(98, 5, 5, 1, 2, 19, '2026-06-17'),
(99, 5, 5, 1, 8, 19, '2026-06-17'),
(100, 5, 5, 1, 5, 19, '2026-06-17'),
(101, 5, 5, 1, 9, 20, '2026-06-17'),
(102, 5, 5, 1, 6, 18, '2026-06-17'),
(103, 5, 5, 1, 7, 18, '2026-06-17'),
(104, 5, 5, 1, 3, 19, '2026-06-17'),
(105, 5, 4, 1, 10, 18, '2026-06-17'),
(106, 5, 4, 1, 11, 17, '2026-06-17'),
(107, 5, 4, 1, 7, 19, '2026-06-17'),
(108, 5, 4, 1, 3, 18, '2026-06-17'),
(109, 5, 4, 1, 4, 15, '2026-06-17'),
(110, 5, 4, 1, 2, 17, '2026-06-17'),
(111, 5, 4, 1, 8, 18, '2026-06-17'),
(112, 5, 4, 1, 5, 18, '2026-06-17'),
(113, 5, 4, 1, 9, 18, '2026-06-17'),
(114, 5, 4, 1, 6, 18, '2026-06-17'),
(115, 5, 1, 1, 20, 16, '2026-06-18'),
(116, 5, 1, 1, 19, 21, '2026-06-18'),
(117, 5, 2, 1, 20, 33, '2026-06-18'),
(118, 5, 2, 1, 19, 29, '2026-06-18');

-- --------------------------------------------------------

--
-- Structure de la table `messenger_messages`
--

CREATE TABLE `messenger_messages` (
  `id` bigint(20) NOT NULL,
  `body` longtext NOT NULL,
  `headers` longtext NOT NULL,
  `queue_name` varchar(190) NOT NULL,
  `created_at` datetime NOT NULL COMMENT '(DC2Type:datetime_immutable)',
  `available_at` datetime NOT NULL COMMENT '(DC2Type:datetime_immutable)',
  `delivered_at` datetime DEFAULT NULL COMMENT '(DC2Type:datetime_immutable)'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `payment`
--

CREATE TABLE `payment` (
  `id` int(11) NOT NULL,
  `payment_reason_id` int(11) DEFAULT NULL,
  `date` date NOT NULL,
  `amount` int(11) NOT NULL,
  `author` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `payment`
--

INSERT INTO `payment` (`id`, `payment_reason_id`, `date`, `amount`, `author`) VALUES
(1, NULL, '2026-06-12', 50000, NULL),
(2, NULL, '2026-06-12', 60000, NULL),
(3, NULL, '2026-06-12', 200000, NULL),
(4, NULL, '2026-06-12', 300000, NULL),
(5, NULL, '2026-06-12', 205000, NULL),
(6, NULL, '2026-06-01', 45000, NULL),
(7, NULL, '2026-06-02', 50000, NULL),
(8, NULL, '2026-06-21', 250000, NULL),
(9, NULL, '2026-06-21', 150000, NULL),
(10, NULL, '2026-06-21', 2000, NULL);

-- --------------------------------------------------------

--
-- Structure de la table `payment_reason`
--

CREATE TABLE `payment_reason` (
  `id` int(11) NOT NULL,
  `code` varchar(10) DEFAULT NULL,
  `label` varchar(60) DEFAULT NULL,
  `description` varchar(200) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `payment_registration`
--

CREATE TABLE `payment_registration` (
  `payment_id` int(11) NOT NULL,
  `registration_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `payment_registration`
--

INSERT INTO `payment_registration` (`payment_id`, `registration_id`) VALUES
(1, 14),
(2, 14),
(3, 15),
(4, 12),
(5, 9),
(6, 9),
(7, 3),
(8, 20),
(9, 20),
(10, 20);

-- --------------------------------------------------------

--
-- Structure de la table `permission`
--

CREATE TABLE `permission` (
  `id` int(11) NOT NULL,
  `code` varchar(10) NOT NULL,
  `level` int(11) NOT NULL,
  `actions` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `permission`
--

INSERT INTO `permission` (`id`, `code`, `level`, `actions`) VALUES
(3, 'CREERNOTE', 1, 'Creer note'),
(4, 'EDITERNOTE', 2, 'Modifier note'),
(5, 'CREERPAY', 3, 'Creer un payement'),
(6, 'EDITERPAY', 4, 'Modifier payement'),
(7, 'CREERETUD', 5, 'Creer etudiant'),
(8, 'EDITERETUD', 6, 'Modifier etudiant'),
(9, 'GENCARTE', 7, 'Generer cartes scolaire'),
(10, 'GENRELEVE', 8, 'Generer relevé de note'),
(11, 'ACCESGEST', 9, 'Accès à la gestion'),
(12, 'ACCESPEDAG', 10, 'Accès à la pédagogie'),
(13, 'GESTUTS', 11, 'Gestion des utilisateurs'),
(14, 'ADDUSER', 12, 'Ajouter des utilisateurs'),
(15, 'EDITUSER', 13, 'Modifier des utilisateurs'),
(16, 'SCHOOL', 20, 'Gestion de l\'établissement'),
(17, 'CC-CN', 14, 'Gestion de CC et SN'),
(18, 'LEVEL', 15, 'Gestion des niveaux'),
(19, 'ADDREDUCT', 16, 'Ajouter les réductions'),
(20, 'EDITREDUCT', 17, 'Modifier les réductions'),
(21, 'SHOWREDUCT', 18, 'Lire les réductions'),
(22, 'ADDREGIST', 19, 'Ajouter des inscriptions'),
(23, 'ADDREDUCT', 21, 'Ajouter les réductions'),
(24, 'EDITREDUCT', 22, 'Modifier les réductions'),
(25, 'SHOWREDUCT', 23, 'Lire les réductions'),
(26, 'SHOWCREDIT', 24, 'Lire les credits'),
(27, 'ADDCREDIT', 25, 'Ajouter les crédits'),
(28, 'ADDDEP', 26, 'Ajouter les filières'),
(29, 'EDITDEP', 27, 'Modifier les filières'),
(30, 'DELDEP', 28, 'Supprimer les filières'),
(31, 'SEMEST', 29, 'Gestion de semestre'),
(32, 'SCHOOLYEAR', 30, 'Gestion des années scolaires'),
(33, 'SCHOOL', 31, 'Gestion de l\'établissement'),
(34, 'INSTALLMT', 32, 'Tranches de scolarité'),
(35, 'FEES', 33, 'Gestion de Scolarité'),
(36, 'SUBJECT', 34, 'Gestion des Matières'),
(37, 'SPECIALITY', 35, 'Lire les spécialités'),
(38, 'ROLLCALL', 36, 'Appelle (Présence des étudiants)'),
(39, 'SCHOOLID', 37, 'Cartes scolaires'),
(40, 'SLIP', 38, 'Relevé de notes'),
(41, 'SETTINGS', 39, 'Paramètres'),
(42, 'ASSIDUITE', 40, 'Assiduité'),
(43, 'ASSIGNROLE', 41, 'Assigner des rôles'),
(44, 'ACCESCLASS', 42, 'Accès aux filières'),
(45, 'EXPENSE', 43, 'Dépenses');

-- --------------------------------------------------------

--
-- Structure de la table `permission_role`
--

CREATE TABLE `permission_role` (
  `permission_id` int(11) NOT NULL,
  `role_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `permission_role`
--

INSERT INTO `permission_role` (`permission_id`, `role_id`) VALUES
(3, 2),
(3, 4),
(3, 6),
(4, 1),
(5, 1),
(5, 3),
(5, 5),
(6, 1),
(6, 3),
(7, 4),
(7, 5),
(8, 4),
(8, 5),
(9, 1),
(9, 4),
(10, 1),
(10, 5),
(11, 3),
(11, 5),
(12, 4),
(12, 5),
(13, 1),
(13, 4),
(13, 5),
(14, 1),
(14, 5),
(15, 5),
(16, 5),
(17, 4),
(17, 5),
(18, 4),
(18, 5),
(19, 5),
(20, 5),
(21, 5),
(22, 4),
(22, 5),
(23, 1),
(23, 5),
(24, 5),
(25, 5),
(27, 1),
(27, 5),
(28, 1),
(28, 5),
(29, 5),
(31, 1),
(31, 5),
(32, 1),
(33, 1),
(34, 5),
(35, 1),
(35, 5),
(36, 1),
(36, 5),
(37, 1),
(37, 4),
(38, 1),
(38, 2),
(38, 5),
(39, 1),
(39, 4),
(39, 5),
(40, 1),
(40, 5),
(41, 1),
(41, 5),
(42, 4),
(42, 5),
(43, 5),
(44, 2),
(44, 4),
(44, 5),
(45, 3),
(45, 5);

-- --------------------------------------------------------

--
-- Structure de la table `registration`
--

CREATE TABLE `registration` (
  `id` int(11) NOT NULL,
  `student_id` int(11) DEFAULT NULL,
  `school_year_id` int(11) DEFAULT NULL,
  `code` varchar(20) NOT NULL,
  `date` datetime NOT NULL,
  `status` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `registration`
--

INSERT INTO `registration` (`id`, `student_id`, `school_year_id`, `code`, `date`, `status`) VALUES
(1, 12, 1, 'REG20260611163824', '2026-06-11 16:38:24', 'A'),
(2, 13, 1, 'REG20260612042420', '2026-06-12 04:24:20', 'A'),
(3, 14, 1, 'REG20260612042643', '2026-06-12 04:26:43', 'A'),
(4, 15, 1, 'REG20260612042847', '2026-06-12 04:28:47', 'A'),
(5, 16, 1, 'REG20260612042925', '2026-06-12 04:29:25', 'A'),
(6, 17, 1, 'REG20260612043019', '2026-06-12 04:30:19', 'A'),
(7, 18, 1, 'REG20260612043121', '2026-06-12 04:31:21', 'A'),
(8, 19, 1, 'REG20260612043211', '2026-06-12 04:32:11', 'A'),
(9, 20, 1, 'REG20260612043246', '2026-06-12 04:32:46', 'A'),
(10, 21, 1, 'REG20260612043431', '2026-06-12 04:34:31', 'A'),
(11, 22, 1, 'REG20260612043509', '2026-06-12 04:35:09', 'A'),
(12, 23, 1, 'REG20260612134002', '2026-06-12 13:40:02', 'A'),
(13, 24, 1, 'REG20260612134641', '2026-06-12 13:46:41', 'A'),
(14, 2, 1, 'REG202606126868', '2026-06-12 16:43:57', 'A'),
(15, 3, 1, 'REG202606125533', '2026-06-12 16:44:16', 'A'),
(16, 4, 1, 'REG202606127341', '2026-06-12 16:44:38', 'A'),
(17, 7, 1, 'REG202606121506', '2026-06-12 16:45:03', 'A'),
(18, 10, 1, 'REG202606128431', '2026-06-12 16:46:03', 'A'),
(19, 25, 1, 'REG20260615074736', '2026-06-15 07:47:36', 'A'),
(20, 26, 1, 'REG20260615090450', '2026-06-15 09:04:50', 'A');

-- --------------------------------------------------------

--
-- Structure de la table `role`
--

CREATE TABLE `role` (
  `id` int(11) NOT NULL,
  `role_code` varchar(10) NOT NULL,
  `role_label` varchar(30) DEFAULT NULL,
  `role_description` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `role`
--

INSERT INTO `role` (`id`, `role_code`, `role_label`, `role_description`) VALUES
(1, 'SUPERADMIN', 'SUPER ADMINISTRATEUR', 'SUPER ADMINISTRATEUR'),
(2, 'ENSEIGNANT', 'ENSEIGNANT', 'Enseignant'),
(3, 'COMPTABLE', 'COMPTABLE', 'COMPTABLE'),
(4, 'CORDO', 'CORDONATEUR', 'Cordonateur'),
(5, 'PROMO', 'PROMOTEUR', 'PROMOTEUR'),
(6, 'SECRETAIRE', 'SECRETAIRE', 'SECRETAIRE'),
(7, 'ETUDIANT', 'ETUDIANT', 'Étudiant');

-- --------------------------------------------------------

--
-- Structure de la table `school`
--

CREATE TABLE `school` (
  `id` int(11) NOT NULL,
  `name` varchar(200) NOT NULL,
  `code` varchar(30) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `city` varchar(50) NOT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `status` varchar(10) DEFAULT NULL,
  `stamp` varchar(100) DEFAULT NULL,
  `autorization_number` varchar(120) DEFAULT NULL,
  `website` varchar(100) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `ministry` varchar(120) DEFAULT NULL,
  `type` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `school`
--

INSERT INTO `school` (`id`, `name`, `code`, `address`, `city`, `logo`, `status`, `stamp`, `autorization_number`, `website`, `email`, `phone`, `ministry`, `type`) VALUES
(1, 'INSTITUT SUPERIEUR DES MÉTIERS DU DROIT ET DE LA GESTION', 'ISMED-G', 'BONAMOUSSADI', 'DOUALA', 'logo_lgx_6a1d3609021ba3.62832179.jpg', 'A', '6a1d36090aaa0.png', 'AUT. NO 426/21/MINESUP/SG/DESP/SDSGEPPESG du 17 Déc 2021', 'ismedg.com', 'info@ismedg.com', '670505421', 'MINISTÈRE DE L\'ENSEIGNEMENT SUPÉRIEUR', 'HIGHER'),
(2, 'ACADÉMIE DES MÉTIERS DE LA SANTE ET DU TERTIAIRE', 'AMSAT-IF', 'Makepe bloc L, Douala, Cameroon, 5331', 'DOUALA', 'logo_lgx_6a33ff230bfb63.56254817.png', 'A', NULL, 'AUT. NO 426/21/MINESUP/SG/DESP/SDSGEPPESG du 17 Déc 2021', 'isadouaula.com', 'info@isadouaula.com', '+237 6 56 86 96 39', 'MINISTERE DE LA FORMATION PROFESSIONNELLE', 'PROFESSIONAL');

-- --------------------------------------------------------

--
-- Structure de la table `schoolfees`
--

CREATE TABLE `schoolfees` (
  `id` int(11) NOT NULL,
  `speciality_id` int(11) DEFAULT NULL,
  `classe_id` int(11) DEFAULT NULL,
  `level_id` int(11) DEFAULT NULL,
  `fees` int(11) DEFAULT NULL,
  `code` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `schoolfees`
--

INSERT INTO `schoolfees` (`id`, `speciality_id`, `classe_id`, `level_id`, `fees`, `code`) VALUES
(1, 1, 1, 1, 500000, 'BTS1GL'),
(2, 21, 2, 8, 400000, 'INFO007AQP'),
(3, 22, 3, 7, 500000, 'SANTEDQP'),
(4, 23, 3, 7, 500000, 'SANTE02DQP'),
(5, 24, 3, 7, 500000, 'SANTE03DQP'),
(6, 25, 3, 7, 500000, 'SANTE04DQP'),
(7, 26, 3, 7, 500000, 'SANTE05DQP'),
(8, 15, 2, 8, 400000, 'INFO001AQP'),
(9, 16, 2, 8, 400000, 'INFO002AQP'),
(10, 17, 2, 8, 400000, 'INFO003AQP'),
(11, 18, 2, 8, 400000, 'INFO004AQP'),
(12, 19, 2, 8, 400000, 'INFO005AQP'),
(13, 20, 2, 8, 400000, 'INFO006AQP'),
(14, 29, 4, 1, 400000, 'BTS1DPV');

-- --------------------------------------------------------

--
-- Structure de la table `school_level`
--

CREATE TABLE `school_level` (
  `id` int(11) NOT NULL,
  `school_year_id` int(11) NOT NULL,
  `code` varchar(10) NOT NULL,
  `label` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `school_year`
--

CREATE TABLE `school_year` (
  `id` int(11) NOT NULL,
  `school_year_label` varchar(10) NOT NULL,
  `curent_year` date DEFAULT NULL,
  `status` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `school_year`
--

INSERT INTO `school_year` (`id`, `school_year_label`, `curent_year`, `status`) VALUES
(1, '2025/2026', '0000-00-00', NULL),
(2, '2026/2027', '2026-06-20', NULL);

-- --------------------------------------------------------

--
-- Structure de la table `sequence`
--

CREATE TABLE `sequence` (
  `id` int(11) NOT NULL,
  `term_id` int(11) DEFAULT NULL,
  `school_year_id` int(11) DEFAULT NULL,
  `sequence_code` varchar(10) NOT NULL,
  `sequence_label` varchar(30) NOT NULL,
  `status` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `sequence`
--

INSERT INTO `sequence` (`id`, `term_id`, `school_year_id`, `sequence_code`, `sequence_label`, `status`) VALUES
(1, 1, 1, 'CCI', 'CONTRÔLE CONTINU I', '1'),
(2, 1, 1, 'SNI', 'SESSION NORMALE I', '1'),
(3, 2, 1, 'CC', 'CONTRÔLE CONTNU', '1'),
(4, 2, 1, 'STAGE', 'STAGE PROFESSIONNEL', '1'),
(5, 2, 1, 'SOUTENANCE', 'SOUTENANCE DU RAPORT DE STAGE', '1'),
(6, 2, 1, 'EMSP', 'ÉPREUVE PRATIQUE', '1'),
(7, 2, 1, 'EPS', 'EPREUVE DE SYNTHÈSE', '1');

-- --------------------------------------------------------

--
-- Structure de la table `speciality`
--

CREATE TABLE `speciality` (
  `id` int(11) NOT NULL,
  `level_id` int(11) NOT NULL,
  `speciality_code` varchar(10) NOT NULL,
  `speciality_label` varchar(30) NOT NULL,
  `course_link` varchar(255) DEFAULT NULL,
  `agenda` longtext DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `speciality`
--

INSERT INTO `speciality` (`id`, `level_id`, `speciality_code`, `speciality_label`, `course_link`, `agenda`) VALUES
(1, 1, 'GL', 'Génie Logiciel', NULL, NULL),
(2, 1, 'MSI', 'Maintenance des SI', NULL, NULL),
(3, 1, 'RETEL', 'Réseau et Télécom', NULL, NULL),
(5, 1, 'CYBERSECU', 'Cyber sécurité', NULL, NULL),
(6, 1, 'ELECTRO', 'Électrotechnique', NULL, NULL),
(7, 1, 'MECATRO', 'Mecatronique', NULL, NULL),
(8, 1, 'CGE', 'Comptabilité et gestion d\'entr', NULL, NULL),
(9, 1, 'BFI', 'Banque et finances', NULL, NULL),
(10, 1, 'GRH', 'Gestion des ressources humaine', NULL, NULL),
(12, 1, 'GLT', 'Gestion Logistique et transp.', NULL, NULL),
(13, 2, 'GL', 'Génie Logiciel', NULL, NULL),
(15, 8, 'INF-01AQP', 'Développement d\'Applications', NULL, NULL),
(16, 8, 'INF-02AQP', 'Développement Web', 'https://classroom.google.com/c/Njc3NjU2Njc1OTY4', 'https://calendar.google.com/calendar/embed?src=classroom109239139891098858052%40group.calendar.google.com&ctz=Africa%2FLagos'),
(17, 8, 'INF-03AQP', 'Développement Mobile', NULL, NULL),
(18, 8, 'INF-04AQP', 'Maintenance Informatique', NULL, NULL),
(19, 8, 'INF-05AQP', 'Réseaux Informatiques', NULL, NULL),
(20, 8, 'INFO-06AQP', 'Webmaster / Web Designe', NULL, NULL),
(21, 8, 'INFO-07AQP', 'Infographie 2D/3D', NULL, NULL),
(22, 7, 'SANTE01DQP', 'Technicien de Laboratoire', NULL, NULL),
(23, 7, 'SANTE02DQP', 'Assistant Kinésithérapie', NULL, NULL),
(24, 7, 'SANTE03DQP', 'Délégué Médical', NULL, NULL),
(25, 7, 'SANTE04DQP', 'Vendeur en Pharmacie', NULL, NULL),
(26, 7, 'SANTE05DQP', 'Assistant Dentaire', NULL, NULL),
(27, 3, 'GL', 'GÉNIE LOGICIEL', NULL, NULL),
(29, 1, 'DROPV1', 'Droit Privé', 'https://classroom.google.com/c/ODY4MDIxMDkyNTI1?cjc=cmtehe4h', 'https://calendar.google.com/calendar/embed?src=classroom109239139891098858052%40group.calendar.google.com&ctz=Africa%2FLagos'),
(30, 2, 'DROPV2', 'Droit Privé', NULL, NULL),
(31, 1, 'DROPB1', 'Droit Public', NULL, NULL),
(32, 2, 'DROPB2', 'Droit Public', NULL, NULL),
(33, 1, 'DROAF1', 'Droit des Affaires', NULL, NULL),
(34, 2, 'DROAF2', 'Droit des Affaires', NULL, NULL);

-- --------------------------------------------------------

--
-- Structure de la table `speciality_classe`
--

CREATE TABLE `speciality_classe` (
  `speciality_id` int(11) NOT NULL,
  `classe_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `speciality_classe`
--

INSERT INTO `speciality_classe` (`speciality_id`, `classe_id`) VALUES
(1, 1),
(2, 1),
(3, 1),
(5, 1),
(13, 1),
(15, 2),
(16, 2),
(17, 2),
(18, 2),
(19, 2),
(20, 2),
(21, 2),
(22, 3),
(23, 3),
(24, 3),
(25, 3),
(26, 3),
(27, 1),
(29, 4),
(30, 4),
(31, 4),
(32, 4),
(33, 4),
(34, 4);

-- --------------------------------------------------------

--
-- Structure de la table `student`
--

CREATE TABLE `student` (
  `id` int(11) NOT NULL,
  `classe_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `speciality_id` int(11) DEFAULT NULL,
  `language_id` int(11) NOT NULL,
  `matricule` varchar(10) NOT NULL,
  `student_name` varchar(50) NOT NULL,
  `student_last_name` varchar(70) NOT NULL,
  `date_of_birth` date DEFAULT NULL,
  `sex` varchar(20) NOT NULL,
  `address` varchar(255) DEFAULT NULL,
  `parent_phone` int(11) DEFAULT NULL,
  `parent_email` varchar(100) DEFAULT NULL,
  `place_of_birth` varchar(70) DEFAULT NULL,
  `stdent_picture` varchar(100) DEFAULT NULL,
  `status` varchar(10) DEFAULT NULL,
  `user_account_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `student`
--

INSERT INTO `student` (`id`, `classe_id`, `user_id`, `speciality_id`, `language_id`, `matricule`, `student_name`, `student_last_name`, `date_of_birth`, `sex`, `address`, `parent_phone`, `parent_email`, `place_of_birth`, `stdent_picture`, `status`, `user_account_id`) VALUES
(1, 1, 1, 13, 1, 'GL0001', 'EPALLE', 'DOMINIQUE', '2003-08-12', 'M', NULL, NULL, NULL, 'DOUALA', '6a1cafebb40ff.jpg', 'A', NULL),
(2, 1, 1, 1, 1, 'GL0002', 'DJOGOUE', 'LETICIA', '2005-06-12', 'F', NULL, NULL, NULL, 'NKONGSAMBA', '6a1cb074c9406.jpg', 'A', NULL),
(3, 1, 1, 1, 1, 'GL0003', 'MEME', 'ALAIN', '2004-11-19', 'M', NULL, NULL, NULL, 'DOUALA', '6a1cb0e1303da.jpg', 'A', NULL),
(4, 1, 1, 1, 1, 'GL0004', 'KONGNI', 'MACHI', '2004-10-23', 'F', NULL, NULL, NULL, 'DOUALA', '6a1cb13c9b5da.jpg', 'A', NULL),
(5, 1, 1, 13, 1, 'GL0004', 'GOUMEDJIE TOUKAM', 'ARMAND', '2006-06-14', 'M', NULL, NULL, NULL, 'DOUALA', '6a1cb198b057d.jpg', 'A', NULL),
(6, 1, 1, 13, 1, 'GL0005', 'TENGEN', 'ISSA TENGEN', '2001-05-05', 'M', 'Ngwelle-Banabéri', 680369185, 'issatengen12@gmail.com', 'KULABEI', '6a1cb1f3b4845.jpg', 'A', NULL),
(7, 1, 1, 1, 1, '4521', 'TENGEN', 'OTTO TEKE', '2002-05-10', 'M', 'Ngwelle-Banabéri', 678671841, 'ottotengen@gmail.com', 'KUMBA', NULL, 'A', NULL),
(8, 1, 1, 13, 1, 'PS202537B5', 'TENGEN', 'MAXWELL', '2008-06-12', 'M', 'Ngwelle-Banabéri', NULL, NULL, 'NKONGSAMBA', '6a1fc2b1a4f0b.png', 'A', NULL),
(9, 1, 1, 5, 1, '4319', 'KAMGA', 'JEAN', '2005-09-30', 'M', 'BONABERI-DOUALA', 678671841, 'trustfultech2024@gmail.com', 'MANJO', '6a1fc61797fc9.png', 'A', NULL),
(10, 1, 1, 1, 1, '4520GL1', 'KAMGA', 'JEAN', '2010-06-08', 'M', NULL, NULL, NULL, 'DOUALA', '6a29296581c14.jpg', 'A', NULL),
(12, 2, 1, 16, 1, '4520INFO', 'KAMGA', 'JEAN XLAUDE', '2010-06-08', 'M', NULL, NULL, NULL, 'DOUALA', '6a2ac86081462.jpg', 'A', NULL),
(13, 3, 1, 22, 1, '2026LAB001', 'KEGNE', 'MAJOLIE INÈS', '2003-05-06', 'F', 'ECOLE PUBLIC DEIDO', 680369185, 'ECOLE PUBLIC DEIDO', 'DOUALA', '6a2b6e760935d.jpg', 'A', NULL),
(14, 3, 1, 22, 1, '2026LAB002', 'KUETCHE', 'FLORA MIREILLE', '2003-05-15', 'F', 'ECOLE PUBLIC DEIDO', NULL, NULL, 'DOUALA', '6a2b6e63afb16.jpg', 'A', NULL),
(15, 3, 1, 22, 1, '2026LAB003', 'KAMGA', 'JEAN CLAUDE', '2003-05-15', 'M', 'ECOLE PUBLIC DEIDO', NULL, 'ECOLE PUBLIC DEIDO', 'DOUALA', '6a2b6edfd135e.jpg', 'A', NULL),
(16, 3, 1, 22, 1, '2026LAB004', 'KENE', 'JEAN CLAUDE', '2003-05-15', 'M', 'ECOLE PUBLIC DEIDO', NULL, 'ECOLE PUBLIC DEIDO', 'DOUALA', '6a2b6f0504ca8.jpg', 'A', NULL),
(17, 3, 1, 22, 1, '2026LAB005', 'KENE', 'KENE CLAUDE', '2003-05-15', 'M', 'ECOLE PUBLIC DEIDO', NULL, 'ECOLE PUBLIC DEIDO', 'DOUALA', '6a2b6f3ae2c47.jpg', 'A', NULL),
(18, 3, 1, 22, 1, '2026LAB006', 'KENE', 'JEAN ;ARTIN', '2003-05-15', 'M', 'ECOLE PUBLIC DEIDO', NULL, 'ECOLE PUBLIC DEIDO', NULL, '6a2b6f79a42c8.jpg', 'A', NULL),
(19, 3, 1, 22, 1, '2026LAB007', 'KENE', 'MARTIN X', '2003-05-15', 'M', 'ECOLE PUBLIC DEIDO', NULL, 'ECOLE PUBLIC DEIDO', NULL, '6a2b6fabdb81d.jpg', 'A', NULL),
(20, 3, 1, 22, 1, '2026LAB008', 'KENE', 'MARTIN Y', '2003-05-15', 'M', 'ECOLE PUBLIC DEIDO', NULL, 'ECOLE PUBLIC DEIDO', NULL, '6a2b6fce61bd3.jpg', 'A', NULL),
(21, 3, 1, 22, 1, '2026LAB009', 'KAMDOUM', 'JASMINES', '2003-05-15', 'F', 'ECOLE PUBLIC DEIDO', NULL, 'ECOLE PUBLIC DEIDO', NULL, '6a2b70372800a.jpg', 'A', NULL),
(22, 3, 1, 22, 1, '2026LAB010', 'KAMDOUM', 'JASMINES X', '2003-05-15', 'F', 'ECOLE PUBLIC DEIDO', NULL, 'ECOLE PUBLIC DEIDO', NULL, '6a2b705d5e77a.jpg', 'A', NULL),
(23, 3, 1, 26, 1, '2026AD01', 'DONGMO', 'MIRANDA', '2005-05-09', 'F', 'Ngwelle-Banabéri', 680369185, 'issatengen@outlook.com', 'NKONGSAMBA', '6a2bf01295b73.jpg', 'A', NULL),
(24, 3, 1, 26, 1, '2026AD02', 'SALAMATOU', 'ALI', '2003-12-12', 'F', NULL, NULL, NULL, 'MAROUA', '6a2bf1a1d61de.jpg', 'A', NULL),
(25, 4, 3, 29, 1, 'DP3118', 'KAMGANG', 'DONALD', '2005-12-12', 'M', 'Ngwelle-Banabéri', 680369185, 'issatengen@outlook.com', 'DOUALA', '6a2f91f88166a.jpg', 'A', 6),
(26, 4, 3, 29, 1, 'DP20260450', 'CHENGANG', 'BRICE', '2003-12-10', 'M', 'Ngwelle-Banabéri', 698404117, 'issatengen@outlook.com', 'DOUALA', '6a2fa4128f970.jpg', 'A', 7);

-- --------------------------------------------------------

--
-- Structure de la table `student_attendance`
--

CREATE TABLE `student_attendance` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `date` date NOT NULL,
  `time` time NOT NULL,
  `status` int(11) NOT NULL,
  `subject_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `student_attendance`
--

INSERT INTO `student_attendance` (`id`, `user_id`, `date`, `time`, `status`, `subject_id`) VALUES
(44, 1, '2026-06-20', '10:06:37', 1, 9),
(45, 1, '2026-06-20', '10:06:37', 1, 9),
(46, 1, '2026-06-20', '10:06:37', 1, 9),
(47, 1, '2026-06-20', '10:06:37', 1, 9),
(48, 1, '2026-06-20', '10:06:37', 1, 9),
(49, 1, '2026-06-20', '10:06:37', 1, 9),
(50, 1, '2026-06-20', '10:06:37', 0, 9),
(51, 1, '2026-06-20', '10:06:37', 1, 9),
(52, 1, '2026-06-20', '10:06:37', 1, 9),
(53, 1, '2026-06-20', '10:06:37', 0, 9),
(54, 1, '2026-06-20', '10:08:18', 1, 5),
(55, 1, '2026-06-20', '10:08:18', 1, 5),
(56, 1, '2026-06-20', '10:08:18', 1, 5),
(57, 1, '2026-06-20', '10:08:18', 0, 5),
(58, 1, '2026-06-20', '10:08:18', 0, 5),
(59, 1, '2026-06-20', '10:08:18', 1, 5),
(60, 1, '2026-06-20', '10:08:18', 1, 5),
(61, 1, '2026-06-20', '10:08:18', 1, 5),
(62, 1, '2026-06-20', '10:08:18', 1, 5),
(63, 1, '2026-06-20', '10:08:18', 1, 5),
(64, 1, '2026-06-20', '10:11:03', 1, 9),
(65, 1, '2026-06-20', '10:11:03', 1, 9),
(66, 1, '2026-06-20', '10:11:21', 1, 5),
(67, 1, '2026-06-20', '10:11:21', 0, 5),
(68, 3, '2026-06-20', '10:18:21', 1, 15),
(69, 3, '2026-06-20', '10:18:21', 1, 15),
(70, 3, '2026-06-20', '10:18:21', 1, 15),
(71, 3, '2026-06-20', '10:18:21', 1, 15),
(72, 3, '2026-06-20', '10:18:21', 0, 15);

-- --------------------------------------------------------

--
-- Structure de la table `student_attendance_registration`
--

CREATE TABLE `student_attendance_registration` (
  `student_attendance_id` int(11) NOT NULL,
  `registration_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `student_attendance_registration`
--

INSERT INTO `student_attendance_registration` (`student_attendance_id`, `registration_id`) VALUES
(44, 11),
(45, 10),
(46, 4),
(47, 2),
(48, 6),
(49, 5),
(50, 8),
(51, 9),
(52, 7),
(53, 3),
(54, 11),
(55, 10),
(56, 4),
(57, 2),
(58, 6),
(59, 5),
(60, 8),
(61, 9),
(62, 7),
(63, 3),
(64, 20),
(65, 19),
(66, 20),
(67, 19),
(68, 14),
(69, 18),
(70, 16),
(71, 15),
(72, 17);

-- --------------------------------------------------------

--
-- Structure de la table `subject`
--

CREATE TABLE `subject` (
  `id` int(11) NOT NULL,
  `subject_code` varchar(10) NOT NULL,
  `subject_label` varchar(30) NOT NULL,
  `subject_description` varchar(70) DEFAULT NULL,
  `coefficient` int(11) NOT NULL,
  `hours` int(11) DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `hours_per_week` int(11) DEFAULT NULL,
  `hourly_rate` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `subject`
--

INSERT INTO `subject` (`id`, `subject_code`, `subject_label`, `subject_description`, `coefficient`, `hours`, `start_date`, `end_date`, `hours_per_week`, `hourly_rate`) VALUES
(1, 'DSC', 'Droit des sociétés commerciale', 'Droit des sociétés commerciales', 2, NULL, NULL, NULL, NULL, NULL),
(3, 'IGL111', 'Outil mathématique 1', 'Outil mathématique 1', 5, 75, NULL, NULL, NULL, 3000),
(4, 'IGL112', 'Environnement de base I', 'Environnement de base I', 4, 60, NULL, NULL, NULL, 2000),
(5, 'IGL113', 'Architecture', 'Architecture', 3, 44, NULL, NULL, NULL, 2000),
(6, 'IGL114', 'Initiation à l\'algorithmique', 'Initiation à l\'algorithmique', 5, 74, NULL, NULL, NULL, 2000),
(7, 'IGL115', 'Initiation au Génie logiciel', 'Initiation au Génie logiciel', 7, 105, NULL, NULL, NULL, 2000),
(8, 'IGL116', 'Données multimédias', 'Traitement des données multimédia', 2, 45, NULL, NULL, NULL, NULL),
(9, 'IGL117', 'Anglais', 'Anglais', 3, 19, NULL, NULL, NULL, NULL),
(10, 'IGL121', 'Outils mathématiques II', 'Outils mathématiques II', 4, 60, NULL, NULL, NULL, NULL),
(11, 'IGL122', 'Environnement de base II', 'Environnement de base II', 5, 74, NULL, NULL, NULL, NULL),
(12, 'IGL123', 'Programmation I', 'Programmation I', 3, 60, NULL, NULL, NULL, 2000),
(13, 'IGL124', 'Base de données et MERISE I', 'ase de données et MERISE I', 5, 75, NULL, NULL, NULL, 2000),
(14, 'IGL125', 'Programmation II', 'Programmation II', 5, 75, NULL, NULL, NULL, 2000),
(15, 'IGL126', 'Maintenance et Négociation', 'Maintenance et Négociation informatique', 4, 59, NULL, NULL, NULL, 2000),
(16, 'IGL127', 'EOE et Techniques d\'expression', 'EOE et Techniques d\'expression', 3, 45, NULL, NULL, NULL, NULL),
(17, '404', 'Aucune', 'Aucune matière', 0, NULL, NULL, NULL, NULL, 0);

-- --------------------------------------------------------

--
-- Structure de la table `subject_classe`
--

CREATE TABLE `subject_classe` (
  `subject_id` int(11) NOT NULL,
  `classe_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `subject_classe`
--

INSERT INTO `subject_classe` (`subject_id`, `classe_id`) VALUES
(3, 1),
(6, 1),
(7, 1),
(10, 1),
(15, 1);

-- --------------------------------------------------------

--
-- Structure de la table `subject_group`
--

CREATE TABLE `subject_group` (
  `id` int(11) NOT NULL,
  `code` varchar(10) NOT NULL,
  `label` varchar(100) NOT NULL,
  `status` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `subject_group_speciality`
--

CREATE TABLE `subject_group_speciality` (
  `subject_group_id` int(11) NOT NULL,
  `speciality_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `subject_group_subject`
--

CREATE TABLE `subject_group_subject` (
  `subject_group_id` int(11) NOT NULL,
  `subject_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `term`
--

CREATE TABLE `term` (
  `id` int(11) NOT NULL,
  `school_year_id` int(11) NOT NULL,
  `term_label` varchar(70) NOT NULL,
  `term_code` varchar(10) NOT NULL,
  `status` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `term`
--

INSERT INTO `term` (`id`, `school_year_id`, `term_label`, `term_code`, `status`) VALUES
(1, 1, 'SEMESTRE I', 'SEMI', 'A'),
(2, 1, 'DIPLÔME DE QUALIFICATION PROFESSIONNELLE', 'DQP', 'A');

-- --------------------------------------------------------

--
-- Structure de la table `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `language_id` int(11) NOT NULL,
  `email` varchar(180) NOT NULL,
  `password` varchar(255) NOT NULL,
  `user_name` varchar(70) NOT NULL,
  `user_last_name` varchar(70) NOT NULL,
  `phone` int(11) NOT NULL,
  `picture` varchar(100) DEFAULT NULL,
  `status` varchar(10) NOT NULL,
  `address` varchar(150) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `user`
--

INSERT INTO `user` (`id`, `language_id`, `email`, `password`, `user_name`, `user_last_name`, `phone`, `picture`, `status`, `address`) VALUES
(1, 1, 'issatengen12@gmail.com', '$2y$13$vpOoipu71PzSfLkNgc/97ObF3qnZ9DMWD2CzUDMVjjrxMZKGXI2AC', 'Issa', 'TENGEN', 680369185, 'pic_lgx_6a1a9247d9c401.03158534.jpg', 'A', NULL),
(2, 1, 'kueteandre@logix', '$2y$10$8LOp006rPdtLHBPu04gV0eAzxvJdXKXLeTZMY1XANRsubVIVQI1Tm', 'KUETE', 'ANDRE', 678525654, 'pic_lgx_6a1cbd6408b4c1.33907477.jpg', 'A', NULL),
(3, 1, 'kamgajean', '$2y$13$ztn6yGi9XujAn0YwHsJBLe443DBoFxw7//AkBN21upnCokgJuDmwe', 'KAMGA', 'JEAN', 2147483647, 'pic_lgx_6a1d640c25f5b5.98533587.png', 'A', NULL),
(4, 1, 'issaismael@logix', '$2y$13$DwLlBiZvoScDy3VIiVgFjOuSXcd.gzC5gIjB0P2fM4QiFueWTibSi', 'ISSA', 'ISMAEL', 679098787, 'pic_lgx_6a290129ecb3c5.53504172.jpg', 'A', NULL),
(5, 1, 'tengenismael@logix', '$2y$13$Kes8bVGFhcF54pd0IHqJZ.J72wp2HbtP7ZYkQkqhvxpGYo62tWV0q', 'TENGEN', 'ISMAEL', 680369085, 'pic_lgx_6a2d101ee480a0.30618002.jpg', 'A', NULL),
(6, 1, 'DP3118', '$2y$10$vSNFou8UY2FBRcVPbV4HouAH8HgOMFCIAegkzA6nde1BttRheGmfS', 'KAMGANG', 'DONALD', 680369185, NULL, 'A', 'Ngwelle-Banabéri'),
(7, 1, 'DP20260450', '$2y$13$dAjzhJoQfeVSm4FPrg9wEOvVH69PAe1CkqEp2lFzTVYUZ1BBA42SO', 'CHENGANG', 'BRICE', 698404117, NULL, 'A', 'Ngwelle-Banabéri');

-- --------------------------------------------------------

--
-- Structure de la table `user_role`
--

CREATE TABLE `user_role` (
  `user_id` int(11) NOT NULL,
  `role_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `user_role`
--

INSERT INTO `user_role` (`user_id`, `role_id`) VALUES
(1, 5),
(3, 2),
(4, 2),
(5, 3);

-- --------------------------------------------------------

--
-- Structure de la table `user_school`
--

CREATE TABLE `user_school` (
  `user_id` int(11) NOT NULL,
  `school_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `user_school`
--

INSERT INTO `user_school` (`user_id`, `school_id`) VALUES
(1, 1),
(1, 2),
(2, 1),
(3, 1),
(4, 1),
(5, 2),
(6, 1),
(7, 1);

-- --------------------------------------------------------

--
-- Structure de la table `user_school_assignment`
--

CREATE TABLE `user_school_assignment` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `school_id` int(11) NOT NULL,
  `assigned_date` date DEFAULT NULL,
  `code` varchar(20) NOT NULL,
  `status` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `user_school_assignment`
--

INSERT INTO `user_school_assignment` (`id`, `user_id`, `school_id`, `assigned_date`, `code`, `status`) VALUES
(1, 1, 1, NULL, 'R1S', 'A'),
(2, 3, 1, '2026-06-11', 'USR2', 'A'),
(3, 4, 2, '2026-06-11', 'USR3', 'A'),
(4, 1, 2, '2026-06-11', 'USR4', 'A'),
(5, 5, 2, '2026-06-13', 'USR5', 'A'),
(6, 7, 1, '2026-06-15', 'STD6', 'A'),
(7, 1, 2, '2026-06-15', 'USR7', 'A');

-- --------------------------------------------------------

--
-- Structure de la table `user_school_assignment_role`
--

CREATE TABLE `user_school_assignment_role` (
  `user_school_assignment_id` int(11) NOT NULL,
  `role_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `user_school_assignment_role`
--

INSERT INTO `user_school_assignment_role` (`user_school_assignment_id`, `role_id`) VALUES
(1, 1),
(1, 5),
(2, 2),
(2, 4),
(3, 3),
(4, 5),
(5, 3),
(6, 7),
(7, 5);

-- --------------------------------------------------------

--
-- Structure de la table `user_subject`
--

CREATE TABLE `user_subject` (
  `user_id` int(11) NOT NULL,
  `subject_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `user_subject`
--

INSERT INTO `user_subject` (`user_id`, `subject_id`) VALUES
(1, 5),
(1, 9),
(1, 13),
(3, 15),
(4, 12);

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `classe`
--
ALTER TABLE `classe`
  ADD PRIMARY KEY (`id`),
  ADD KEY `IDX_8F87BF96C32A47EE` (`school_id`),
  ADD KEY `IDX_8F87BF962E28C33E` (`shool_year_id`),
  ADD KEY `IDX_8F87BF96A1F77FE3` (`school_level_id`);

--
-- Index pour la table `coefficient`
--
ALTER TABLE `coefficient`
  ADD PRIMARY KEY (`id`),
  ADD KEY `IDX_3F061B6123EDC87` (`subject_id`),
  ADD KEY `IDX_3F061B613B5A08D7` (`speciality_id`);

--
-- Index pour la table `credit`
--
ALTER TABLE `credit`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `credit_subject`
--
ALTER TABLE `credit_subject`
  ADD PRIMARY KEY (`credit_id`,`subject_id`),
  ADD KEY `IDX_C14A5955CE062FF9` (`credit_id`),
  ADD KEY `IDX_C14A595523EDC87` (`subject_id`);

--
-- Index pour la table `deduction`
--
ALTER TABLE `deduction`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `deduction_registration`
--
ALTER TABLE `deduction_registration`
  ADD PRIMARY KEY (`deduction_id`,`registration_id`),
  ADD KEY `IDX_E742EBAC2319F88E` (`deduction_id`),
  ADD KEY `IDX_E742EBAC833D8F43` (`registration_id`);

--
-- Index pour la table `doctrine_migration_versions`
--
ALTER TABLE `doctrine_migration_versions`
  ADD PRIMARY KEY (`version`);

--
-- Index pour la table `evaluated_competence`
--
ALTER TABLE `evaluated_competence`
  ADD PRIMARY KEY (`id`),
  ADD KEY `IDX_9848BCF8F5EA509` (`classe_id`),
  ADD KEY `IDX_9848BCF23EDC87` (`subject_id`);

--
-- Index pour la table `expense`
--
ALTER TABLE `expense`
  ADD PRIMARY KEY (`id`),
  ADD KEY `IDX_2D3A8DA612469DE2` (`category_id`),
  ADD KEY `IDX_2D3A8DA6B03A8386` (`created_by_id`),
  ADD KEY `IDX_2D3A8DA62D234F6A` (`approved_by_id`),
  ADD KEY `IDX_2D3A8DA6C32A47EE` (`school_id`),
  ADD KEY `IDX_2D3A8DA6D2EECC3F` (`school_year_id`);

--
-- Index pour la table `expense_category`
--
ALTER TABLE `expense_category`
  ADD PRIMARY KEY (`id`),
  ADD KEY `IDX_C02DDB38C32A47EE` (`school_id`);

--
-- Index pour la table `installment`
--
ALTER TABLE `installment`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `installment_speciality_classe`
--
ALTER TABLE `installment_speciality_classe`
  ADD PRIMARY KEY (`installment_id`,`speciality_classe_id`),
  ADD KEY `IDX_8D5FAFE0F03B5436` (`installment_id`),
  ADD KEY `IDX_8D5FAFE087E4E00B` (`speciality_classe_id`);

--
-- Index pour la table `language`
--
ALTER TABLE `language`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `level`
--
ALTER TABLE `level`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `mark`
--
ALTER TABLE `mark`
  ADD PRIMARY KEY (`id`),
  ADD KEY `IDX_6674F27123EDC87` (`subject_id`),
  ADD KEY `IDX_6674F27198FB19AE` (`sequence_id`),
  ADD KEY `IDX_6674F271A76ED395` (`user_id`),
  ADD KEY `IDX_6674F271833D8F43` (`registration_id`);

--
-- Index pour la table `messenger_messages`
--
ALTER TABLE `messenger_messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `IDX_75EA56E0FB7336F0` (`queue_name`),
  ADD KEY `IDX_75EA56E0E3BD61CE` (`available_at`),
  ADD KEY `IDX_75EA56E016BA31DB` (`delivered_at`);

--
-- Index pour la table `payment`
--
ALTER TABLE `payment`
  ADD PRIMARY KEY (`id`),
  ADD KEY `IDX_6D28840D1A923ABA` (`payment_reason_id`);

--
-- Index pour la table `payment_reason`
--
ALTER TABLE `payment_reason`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `payment_registration`
--
ALTER TABLE `payment_registration`
  ADD PRIMARY KEY (`payment_id`,`registration_id`),
  ADD KEY `IDX_45810BD4C3A3BB` (`payment_id`),
  ADD KEY `IDX_45810BD833D8F43` (`registration_id`);

--
-- Index pour la table `permission`
--
ALTER TABLE `permission`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `permission_role`
--
ALTER TABLE `permission_role`
  ADD PRIMARY KEY (`permission_id`,`role_id`),
  ADD KEY `IDX_6A711CAFED90CCA` (`permission_id`),
  ADD KEY `IDX_6A711CAD60322AC` (`role_id`);

--
-- Index pour la table `registration`
--
ALTER TABLE `registration`
  ADD PRIMARY KEY (`id`),
  ADD KEY `IDX_62A8A7A7CB944F1A` (`student_id`),
  ADD KEY `IDX_62A8A7A7D2EECC3F` (`school_year_id`);

--
-- Index pour la table `role`
--
ALTER TABLE `role`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `school`
--
ALTER TABLE `school`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `schoolfees`
--
ALTER TABLE `schoolfees`
  ADD PRIMARY KEY (`id`),
  ADD KEY `IDX_616FFA033B5A08D7` (`speciality_id`),
  ADD KEY `IDX_616FFA038F5EA509` (`classe_id`),
  ADD KEY `IDX_616FFA035FB14BA7` (`level_id`);

--
-- Index pour la table `school_level`
--
ALTER TABLE `school_level`
  ADD PRIMARY KEY (`id`),
  ADD KEY `IDX_44107A09D2EECC3F` (`school_year_id`);

--
-- Index pour la table `school_year`
--
ALTER TABLE `school_year`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `sequence`
--
ALTER TABLE `sequence`
  ADD PRIMARY KEY (`id`),
  ADD KEY `IDX_5286D72BE2C35FC` (`term_id`),
  ADD KEY `IDX_5286D72BD2EECC3F` (`school_year_id`);

--
-- Index pour la table `speciality`
--
ALTER TABLE `speciality`
  ADD PRIMARY KEY (`id`),
  ADD KEY `IDX_F3D7A08E5FB14BA7` (`level_id`);

--
-- Index pour la table `speciality_classe`
--
ALTER TABLE `speciality_classe`
  ADD PRIMARY KEY (`speciality_id`,`classe_id`),
  ADD KEY `IDX_1887C2543B5A08D7` (`speciality_id`),
  ADD KEY `IDX_1887C2548F5EA509` (`classe_id`);

--
-- Index pour la table `student`
--
ALTER TABLE `student`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `UNIQ_B723AF333C0C9956` (`user_account_id`),
  ADD KEY `IDX_B723AF338F5EA509` (`classe_id`),
  ADD KEY `IDX_B723AF33A76ED395` (`user_id`),
  ADD KEY `IDX_B723AF333B5A08D7` (`speciality_id`),
  ADD KEY `IDX_B723AF3382F1BAF4` (`language_id`);

--
-- Index pour la table `student_attendance`
--
ALTER TABLE `student_attendance`
  ADD PRIMARY KEY (`id`),
  ADD KEY `IDX_803CE070A76ED395` (`user_id`),
  ADD KEY `IDX_803CE07023EDC87` (`subject_id`);

--
-- Index pour la table `student_attendance_registration`
--
ALTER TABLE `student_attendance_registration`
  ADD PRIMARY KEY (`student_attendance_id`,`registration_id`),
  ADD KEY `IDX_EE76AB843A1228B` (`student_attendance_id`),
  ADD KEY `IDX_EE76AB8833D8F43` (`registration_id`);

--
-- Index pour la table `subject`
--
ALTER TABLE `subject`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `subject_classe`
--
ALTER TABLE `subject_classe`
  ADD PRIMARY KEY (`subject_id`,`classe_id`),
  ADD KEY `IDX_79E76B123EDC87` (`subject_id`),
  ADD KEY `IDX_79E76B18F5EA509` (`classe_id`);

--
-- Index pour la table `subject_group`
--
ALTER TABLE `subject_group`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `subject_group_speciality`
--
ALTER TABLE `subject_group_speciality`
  ADD PRIMARY KEY (`subject_group_id`,`speciality_id`),
  ADD KEY `IDX_45F2E213C629992F` (`subject_group_id`),
  ADD KEY `IDX_45F2E2133B5A08D7` (`speciality_id`);

--
-- Index pour la table `subject_group_subject`
--
ALTER TABLE `subject_group_subject`
  ADD PRIMARY KEY (`subject_group_id`,`subject_id`),
  ADD KEY `IDX_42E493FC629992F` (`subject_group_id`),
  ADD KEY `IDX_42E493F23EDC87` (`subject_id`);

--
-- Index pour la table `term`
--
ALTER TABLE `term`
  ADD PRIMARY KEY (`id`),
  ADD KEY `IDX_A50FE78DD2EECC3F` (`school_year_id`);

--
-- Index pour la table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `UNIQ_IDENTIFIER_EMAIL` (`email`),
  ADD KEY `IDX_8D93D64982F1BAF4` (`language_id`);

--
-- Index pour la table `user_role`
--
ALTER TABLE `user_role`
  ADD PRIMARY KEY (`user_id`,`role_id`),
  ADD KEY `IDX_2DE8C6A3A76ED395` (`user_id`),
  ADD KEY `IDX_2DE8C6A3D60322AC` (`role_id`);

--
-- Index pour la table `user_school`
--
ALTER TABLE `user_school`
  ADD PRIMARY KEY (`user_id`,`school_id`),
  ADD KEY `IDX_9CCCC186A76ED395` (`user_id`),
  ADD KEY `IDX_9CCCC186C32A47EE` (`school_id`);

--
-- Index pour la table `user_school_assignment`
--
ALTER TABLE `user_school_assignment`
  ADD PRIMARY KEY (`id`),
  ADD KEY `IDX_7D7B7F63A76ED395` (`user_id`),
  ADD KEY `IDX_7D7B7F63C32A47EE` (`school_id`);

--
-- Index pour la table `user_school_assignment_role`
--
ALTER TABLE `user_school_assignment_role`
  ADD PRIMARY KEY (`user_school_assignment_id`,`role_id`),
  ADD KEY `IDX_25B7C72C43A07DB9` (`user_school_assignment_id`),
  ADD KEY `IDX_25B7C72CD60322AC` (`role_id`);

--
-- Index pour la table `user_subject`
--
ALTER TABLE `user_subject`
  ADD PRIMARY KEY (`user_id`,`subject_id`),
  ADD KEY `IDX_A3C32070A76ED395` (`user_id`),
  ADD KEY `IDX_A3C3207023EDC87` (`subject_id`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `classe`
--
ALTER TABLE `classe`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT pour la table `coefficient`
--
ALTER TABLE `coefficient`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `credit`
--
ALTER TABLE `credit`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `deduction`
--
ALTER TABLE `deduction`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `evaluated_competence`
--
ALTER TABLE `evaluated_competence`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `expense`
--
ALTER TABLE `expense`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `expense_category`
--
ALTER TABLE `expense_category`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT pour la table `installment`
--
ALTER TABLE `installment`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT pour la table `language`
--
ALTER TABLE `language`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `level`
--
ALTER TABLE `level`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT pour la table `mark`
--
ALTER TABLE `mark`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=119;

--
-- AUTO_INCREMENT pour la table `messenger_messages`
--
ALTER TABLE `messenger_messages`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `payment`
--
ALTER TABLE `payment`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT pour la table `payment_reason`
--
ALTER TABLE `payment_reason`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `permission`
--
ALTER TABLE `permission`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- AUTO_INCREMENT pour la table `registration`
--
ALTER TABLE `registration`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT pour la table `role`
--
ALTER TABLE `role`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT pour la table `school`
--
ALTER TABLE `school`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `schoolfees`
--
ALTER TABLE `schoolfees`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT pour la table `school_level`
--
ALTER TABLE `school_level`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT pour la table `school_year`
--
ALTER TABLE `school_year`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `sequence`
--
ALTER TABLE `sequence`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT pour la table `speciality`
--
ALTER TABLE `speciality`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT pour la table `student`
--
ALTER TABLE `student`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT pour la table `student_attendance`
--
ALTER TABLE `student_attendance`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=73;

--
-- AUTO_INCREMENT pour la table `subject`
--
ALTER TABLE `subject`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT pour la table `subject_group`
--
ALTER TABLE `subject_group`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `term`
--
ALTER TABLE `term`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT pour la table `user_school_assignment`
--
ALTER TABLE `user_school_assignment`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `classe`
--
ALTER TABLE `classe`
  ADD CONSTRAINT `FK_8F87BF962E28C33E` FOREIGN KEY (`shool_year_id`) REFERENCES `school_year` (`id`),
  ADD CONSTRAINT `FK_8F87BF96A1F77FE3` FOREIGN KEY (`school_level_id`) REFERENCES `school_level` (`id`),
  ADD CONSTRAINT `FK_8F87BF96C32A47EE` FOREIGN KEY (`school_id`) REFERENCES `school` (`id`);

--
-- Contraintes pour la table `coefficient`
--
ALTER TABLE `coefficient`
  ADD CONSTRAINT `FK_3F061B6123EDC87` FOREIGN KEY (`subject_id`) REFERENCES `subject` (`id`),
  ADD CONSTRAINT `FK_3F061B613B5A08D7` FOREIGN KEY (`speciality_id`) REFERENCES `speciality` (`id`);

--
-- Contraintes pour la table `credit_subject`
--
ALTER TABLE `credit_subject`
  ADD CONSTRAINT `FK_C14A595523EDC87` FOREIGN KEY (`subject_id`) REFERENCES `subject` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `FK_C14A5955CE062FF9` FOREIGN KEY (`credit_id`) REFERENCES `credit` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `deduction_registration`
--
ALTER TABLE `deduction_registration`
  ADD CONSTRAINT `FK_E742EBAC2319F88E` FOREIGN KEY (`deduction_id`) REFERENCES `deduction` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `FK_E742EBAC833D8F43` FOREIGN KEY (`registration_id`) REFERENCES `registration` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `evaluated_competence`
--
ALTER TABLE `evaluated_competence`
  ADD CONSTRAINT `FK_9848BCF23EDC87` FOREIGN KEY (`subject_id`) REFERENCES `subject` (`id`),
  ADD CONSTRAINT `FK_9848BCF8F5EA509` FOREIGN KEY (`classe_id`) REFERENCES `classe` (`id`);

--
-- Contraintes pour la table `expense`
--
ALTER TABLE `expense`
  ADD CONSTRAINT `FK_2D3A8DA612469DE2` FOREIGN KEY (`category_id`) REFERENCES `expense_category` (`id`),
  ADD CONSTRAINT `FK_2D3A8DA62D234F6A` FOREIGN KEY (`approved_by_id`) REFERENCES `user` (`id`),
  ADD CONSTRAINT `FK_2D3A8DA6B03A8386` FOREIGN KEY (`created_by_id`) REFERENCES `user` (`id`),
  ADD CONSTRAINT `FK_2D3A8DA6C32A47EE` FOREIGN KEY (`school_id`) REFERENCES `school` (`id`),
  ADD CONSTRAINT `FK_2D3A8DA6D2EECC3F` FOREIGN KEY (`school_year_id`) REFERENCES `school_year` (`id`);

--
-- Contraintes pour la table `expense_category`
--
ALTER TABLE `expense_category`
  ADD CONSTRAINT `FK_C02DDB38C32A47EE` FOREIGN KEY (`school_id`) REFERENCES `school` (`id`);

--
-- Contraintes pour la table `installment_speciality_classe`
--
ALTER TABLE `installment_speciality_classe`
  ADD CONSTRAINT `FK_8D5FAFE087E4E00B` FOREIGN KEY (`speciality_classe_id`) REFERENCES `schoolfees` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `FK_8D5FAFE0F03B5436` FOREIGN KEY (`installment_id`) REFERENCES `installment` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `mark`
--
ALTER TABLE `mark`
  ADD CONSTRAINT `FK_6674F27123EDC87` FOREIGN KEY (`subject_id`) REFERENCES `subject` (`id`),
  ADD CONSTRAINT `FK_6674F271833D8F43` FOREIGN KEY (`registration_id`) REFERENCES `registration` (`id`),
  ADD CONSTRAINT `FK_6674F27198FB19AE` FOREIGN KEY (`sequence_id`) REFERENCES `sequence` (`id`),
  ADD CONSTRAINT `FK_6674F271A76ED395` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`);

--
-- Contraintes pour la table `payment`
--
ALTER TABLE `payment`
  ADD CONSTRAINT `FK_6D28840D1A923ABA` FOREIGN KEY (`payment_reason_id`) REFERENCES `payment_reason` (`id`);

--
-- Contraintes pour la table `payment_registration`
--
ALTER TABLE `payment_registration`
  ADD CONSTRAINT `FK_45810BD4C3A3BB` FOREIGN KEY (`payment_id`) REFERENCES `payment` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `FK_45810BD833D8F43` FOREIGN KEY (`registration_id`) REFERENCES `registration` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `permission_role`
--
ALTER TABLE `permission_role`
  ADD CONSTRAINT `FK_6A711CAD60322AC` FOREIGN KEY (`role_id`) REFERENCES `role` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `FK_6A711CAFED90CCA` FOREIGN KEY (`permission_id`) REFERENCES `permission` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `registration`
--
ALTER TABLE `registration`
  ADD CONSTRAINT `FK_62A8A7A7CB944F1A` FOREIGN KEY (`student_id`) REFERENCES `student` (`id`),
  ADD CONSTRAINT `FK_62A8A7A7D2EECC3F` FOREIGN KEY (`school_year_id`) REFERENCES `school_year` (`id`);

--
-- Contraintes pour la table `schoolfees`
--
ALTER TABLE `schoolfees`
  ADD CONSTRAINT `FK_616FFA033B5A08D7` FOREIGN KEY (`speciality_id`) REFERENCES `speciality` (`id`),
  ADD CONSTRAINT `FK_616FFA035FB14BA7` FOREIGN KEY (`level_id`) REFERENCES `level` (`id`),
  ADD CONSTRAINT `FK_616FFA038F5EA509` FOREIGN KEY (`classe_id`) REFERENCES `classe` (`id`);

--
-- Contraintes pour la table `school_level`
--
ALTER TABLE `school_level`
  ADD CONSTRAINT `FK_44107A09D2EECC3F` FOREIGN KEY (`school_year_id`) REFERENCES `school_year` (`id`);

--
-- Contraintes pour la table `sequence`
--
ALTER TABLE `sequence`
  ADD CONSTRAINT `FK_5286D72BD2EECC3F` FOREIGN KEY (`school_year_id`) REFERENCES `school_year` (`id`),
  ADD CONSTRAINT `FK_5286D72BE2C35FC` FOREIGN KEY (`term_id`) REFERENCES `term` (`id`);

--
-- Contraintes pour la table `speciality`
--
ALTER TABLE `speciality`
  ADD CONSTRAINT `FK_F3D7A08E5FB14BA7` FOREIGN KEY (`level_id`) REFERENCES `level` (`id`);

--
-- Contraintes pour la table `speciality_classe`
--
ALTER TABLE `speciality_classe`
  ADD CONSTRAINT `FK_1887C2543B5A08D7` FOREIGN KEY (`speciality_id`) REFERENCES `speciality` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `FK_1887C2548F5EA509` FOREIGN KEY (`classe_id`) REFERENCES `classe` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `student`
--
ALTER TABLE `student`
  ADD CONSTRAINT `FK_B723AF333B5A08D7` FOREIGN KEY (`speciality_id`) REFERENCES `speciality` (`id`),
  ADD CONSTRAINT `FK_B723AF333C0C9956` FOREIGN KEY (`user_account_id`) REFERENCES `user` (`id`),
  ADD CONSTRAINT `FK_B723AF3382F1BAF4` FOREIGN KEY (`language_id`) REFERENCES `language` (`id`),
  ADD CONSTRAINT `FK_B723AF338F5EA509` FOREIGN KEY (`classe_id`) REFERENCES `classe` (`id`),
  ADD CONSTRAINT `FK_B723AF33A76ED395` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`);

--
-- Contraintes pour la table `student_attendance`
--
ALTER TABLE `student_attendance`
  ADD CONSTRAINT `FK_803CE07023EDC87` FOREIGN KEY (`subject_id`) REFERENCES `subject` (`id`),
  ADD CONSTRAINT `FK_803CE070A76ED395` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`);

--
-- Contraintes pour la table `student_attendance_registration`
--
ALTER TABLE `student_attendance_registration`
  ADD CONSTRAINT `FK_EE76AB843A1228B` FOREIGN KEY (`student_attendance_id`) REFERENCES `student_attendance` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `FK_EE76AB8833D8F43` FOREIGN KEY (`registration_id`) REFERENCES `registration` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `subject_classe`
--
ALTER TABLE `subject_classe`
  ADD CONSTRAINT `FK_79E76B123EDC87` FOREIGN KEY (`subject_id`) REFERENCES `subject` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `FK_79E76B18F5EA509` FOREIGN KEY (`classe_id`) REFERENCES `classe` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `subject_group_speciality`
--
ALTER TABLE `subject_group_speciality`
  ADD CONSTRAINT `FK_45F2E2133B5A08D7` FOREIGN KEY (`speciality_id`) REFERENCES `speciality` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `FK_45F2E213C629992F` FOREIGN KEY (`subject_group_id`) REFERENCES `subject_group` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `subject_group_subject`
--
ALTER TABLE `subject_group_subject`
  ADD CONSTRAINT `FK_42E493F23EDC87` FOREIGN KEY (`subject_id`) REFERENCES `subject` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `FK_42E493FC629992F` FOREIGN KEY (`subject_group_id`) REFERENCES `subject_group` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `term`
--
ALTER TABLE `term`
  ADD CONSTRAINT `FK_A50FE78DD2EECC3F` FOREIGN KEY (`school_year_id`) REFERENCES `school_year` (`id`);

--
-- Contraintes pour la table `user`
--
ALTER TABLE `user`
  ADD CONSTRAINT `FK_8D93D64982F1BAF4` FOREIGN KEY (`language_id`) REFERENCES `language` (`id`);

--
-- Contraintes pour la table `user_role`
--
ALTER TABLE `user_role`
  ADD CONSTRAINT `FK_2DE8C6A3A76ED395` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `FK_2DE8C6A3D60322AC` FOREIGN KEY (`role_id`) REFERENCES `role` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `user_school`
--
ALTER TABLE `user_school`
  ADD CONSTRAINT `FK_9CCCC186A76ED395` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `FK_9CCCC186C32A47EE` FOREIGN KEY (`school_id`) REFERENCES `school` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `user_school_assignment`
--
ALTER TABLE `user_school_assignment`
  ADD CONSTRAINT `FK_7D7B7F63A76ED395` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`),
  ADD CONSTRAINT `FK_7D7B7F63C32A47EE` FOREIGN KEY (`school_id`) REFERENCES `school` (`id`);

--
-- Contraintes pour la table `user_school_assignment_role`
--
ALTER TABLE `user_school_assignment_role`
  ADD CONSTRAINT `FK_25B7C72C43A07DB9` FOREIGN KEY (`user_school_assignment_id`) REFERENCES `user_school_assignment` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `FK_25B7C72CD60322AC` FOREIGN KEY (`role_id`) REFERENCES `role` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `user_subject`
--
ALTER TABLE `user_subject`
  ADD CONSTRAINT `FK_A3C3207023EDC87` FOREIGN KEY (`subject_id`) REFERENCES `subject` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `FK_A3C32070A76ED395` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
