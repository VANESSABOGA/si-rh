-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : ven. 05 juin 2026 à 18:20
-- Version du serveur : 8.4.3
-- Version de PHP : 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `gestion_rh`
--

-- --------------------------------------------------------

--
-- Structure de la table `absences`
--

CREATE TABLE `absences` (
  `id` bigint UNSIGNED NOT NULL,
  `agent_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `type_absence_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date_debut` date NOT NULL,
  `date_fin` date NOT NULL,
  `motif` text COLLATE utf8mb4_unicode_ci,
  `statut` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'en_attente',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `activity_logs`
--

CREATE TABLE `activity_logs` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `module` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `action` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `entity_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `entity_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `metadata` longtext COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `actualites`
--

CREATE TABLE `actualites` (
  `id` bigint UNSIGNED NOT NULL,
  `titre` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `contenu` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `fichier_joint` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `statut` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `visibilite` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'all',
  `auteur_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `validateur_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date_publication` datetime DEFAULT NULL,
  `date_validation` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `agents`
--

CREATE TABLE `agents` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `identifiant_agent` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `matricule` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nom` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `prenom` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sexe` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date_naissance` date DEFAULT NULL,
  `lieu_naissance` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nationalite` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `situation_familiale` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `photo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `statut` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'actif',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `agent_affectations`
--

CREATE TABLE `agent_affectations` (
  `id` bigint UNSIGNED NOT NULL,
  `agent_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `direction_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `departement_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `service_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `poste_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `superieur_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date_debut` date DEFAULT NULL,
  `date_fin` date DEFAULT NULL,
  `statut` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'actif',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `agent_connexions`
--

CREATE TABLE `agent_connexions` (
  `id` bigint UNSIGNED NOT NULL,
  `agent_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `login_at` datetime NOT NULL,
  `logout_at` datetime DEFAULT NULL,
  `ip_address` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `device` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `platform` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `statut` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'success',
  `session_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `agent_contacts`
--

CREATE TABLE `agent_contacts` (
  `id` bigint UNSIGNED NOT NULL,
  `agent_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `telephone_pro` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `telephone_perso` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `whatsapp` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email_pro` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email_perso` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `adresse` text COLLATE utf8mb4_unicode_ci,
  `ville` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `commune` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `agent_urgences`
--

CREATE TABLE `agent_urgences` (
  `id` bigint UNSIGNED NOT NULL,
  `agent_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nom` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `telephone` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `lien_parente` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `adresse` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `avenants`
--

CREATE TABLE `avenants` (
  `id` bigint UNSIGNED NOT NULL,
  `contrat_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `reference` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `motif` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `ancienne_valeur` text COLLATE utf8mb4_unicode_ci,
  `nouvelle_valeur` text COLLATE utf8mb4_unicode_ci,
  `date_effet` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `commentaires`
--

CREATE TABLE `commentaires` (
  `id` bigint UNSIGNED NOT NULL,
  `agent_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `module` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `element_id` bigint UNSIGNED NOT NULL,
  `contenu` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `ip_address` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `contrats`
--

CREATE TABLE `contrats` (
  `id` bigint UNSIGNED NOT NULL,
  `agent_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `reference` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type_contrat` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `date_debut` date NOT NULL,
  `date_fin` date DEFAULT NULL,
  `salaire_base` decimal(12,2) DEFAULT NULL,
  `statut` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'actif',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `departements`
--

CREATE TABLE `departements` (
  `id` bigint UNSIGNED NOT NULL,
  `direction_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `code` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `libelle` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `statut` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'actif',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `departements`
--

INSERT INTO `departements` (`id`, `direction_id`, `code`, `libelle`, `description`, `statut`, `created_at`, `updated_at`) VALUES
(1, '1', 'DG', 'Direction Générale', NULL, 'actif', '2026-06-05 18:02:23', '2026-06-05 18:02:23'),
(2, '1', 'AUDI', 'Audit Interne', NULL, 'actif', '2026-06-05 18:02:23', '2026-06-05 18:02:23'),
(3, '1', 'CINT', 'Contrôle Interne', NULL, 'actif', '2026-06-05 18:02:23', '2026-06-05 18:02:23'),
(4, '1', 'STRA', 'Stratégie & Développement', NULL, 'actif', '2026-06-05 18:02:23', '2026-06-05 18:02:23'),
(5, '2', 'MKTG', 'Marketing & Communication', NULL, 'actif', '2026-06-05 18:02:23', '2026-06-05 18:02:23'),
(6, '2', 'RELC', 'Relation Client', NULL, 'actif', '2026-06-05 18:02:23', '2026-06-05 18:02:23'),
(7, '2', 'DIGE', 'Digital & E-commerce', NULL, 'actif', '2026-06-05 18:02:23', '2026-06-05 18:02:23'),
(8, '3', 'DCOM', 'Direction Commerciale', NULL, 'actif', '2026-06-05 18:02:23', '2026-06-05 18:02:23'),
(9, '3', 'DEVCO', 'Développement Commercial', NULL, 'actif', '2026-06-05 18:02:23', '2026-06-05 18:02:23'),
(10, '4', 'GCV', 'Gestion des Contrats Vie', NULL, 'actif', '2026-06-05 18:02:23', '2026-06-05 18:02:23'),
(11, '4', 'GPRE', 'Gestion des Prestations', NULL, 'actif', '2026-06-05 18:02:23', '2026-06-05 18:02:23'),
(12, '4', 'GSIN', 'Gestion des Sinistres', NULL, 'actif', '2026-06-05 18:02:23', '2026-06-05 18:02:23'),
(13, '4', 'GPOR', 'Gestion des Portefeuilles', NULL, 'actif', '2026-06-05 18:02:23', '2026-06-05 18:02:23'),
(14, '4', 'BOFF', 'Back-Office', NULL, 'actif', '2026-06-05 18:02:23', '2026-06-05 18:02:23'),
(15, '4', 'FOFF', 'Front-Office', NULL, 'actif', '2026-06-05 18:02:23', '2026-06-05 18:02:23'),
(16, '4', 'ACVI', 'Actuariat Vie', NULL, 'actif', '2026-06-05 18:02:23', '2026-06-05 18:02:23'),
(17, '4', 'ACPR', 'Production', NULL, 'actif', '2026-06-05 18:02:23', '2026-06-05 18:02:23'),
(18, '4', 'ACPV', 'Actuariat Provisionnement', NULL, 'actif', '2026-06-05 18:02:23', '2026-06-05 18:02:23'),
(19, '4', 'GRIS', 'Gestion des Risques', NULL, 'actif', '2026-06-05 18:02:23', '2026-06-05 18:02:23'),
(20, '4', 'REAS', 'Réassurance', NULL, 'actif', '2026-06-05 18:02:23', '2026-06-05 18:02:23'),
(21, '5', 'COMP', 'Comptabilité', NULL, 'actif', '2026-06-05 18:02:23', '2026-06-05 18:02:23'),
(22, '5', 'CDGE', 'Contrôle de Gestion', NULL, 'actif', '2026-06-05 18:02:23', '2026-06-05 18:02:23'),
(23, '5', 'GPLA', 'Gestion des Placements', NULL, 'actif', '2026-06-05 18:02:23', '2026-06-05 18:02:23'),
(24, '5', 'ALM', 'Gestion Actif-Passif (ALM)', NULL, 'actif', '2026-06-05 18:02:23', '2026-06-05 18:02:23'),
(25, '5', 'TRES', 'Trésorerie', NULL, 'actif', '2026-06-05 18:02:23', '2026-06-05 18:02:23'),
(26, '6', 'CONF', 'Conformité & Compliance', NULL, 'actif', '2026-06-05 18:02:23', '2026-06-05 18:02:23'),
(27, '6', 'LCBF', 'Lutte Anti-Blanchiment', NULL, 'actif', '2026-06-05 18:02:23', '2026-06-05 18:02:23'),
(28, '6', 'DPO', 'Protection des Données (DPO)', NULL, 'actif', '2026-06-05 18:02:23', '2026-06-05 18:02:23'),
(29, '6', 'CONT', 'Contentieux', NULL, 'actif', '2026-06-05 18:02:23', '2026-06-05 18:02:23'),
(30, '7', 'RECR', 'Recrutement & Talent', NULL, 'actif', '2026-06-05 18:02:23', '2026-06-05 18:02:23'),
(31, '7', 'FORM', 'Formation & Développement', NULL, 'actif', '2026-06-05 18:02:23', '2026-06-05 18:02:23'),
(32, '7', 'PAIE', 'Paie & Administration RH', NULL, 'actif', '2026-06-05 18:02:23', '2026-06-05 18:02:23'),
(33, '7', 'RELS', 'Relations Sociales', NULL, 'actif', '2026-06-05 18:02:23', '2026-06-05 18:02:23'),
(34, '7', 'TDIG', 'Transformation', NULL, 'actif', '2026-06-05 18:02:23', '2026-06-05 18:02:23'),
(35, '7', 'ACHA', 'Moyens generaux', NULL, 'actif', '2026-06-05 18:02:23', '2026-06-05 18:02:23'),
(36, '8', 'DEVA', 'Développement Applicatif', NULL, 'actif', '2026-06-05 18:02:23', '2026-06-05 18:02:23'),
(37, '8', 'INFR', 'Infrastructure & Sécurité', NULL, 'actif', '2026-06-05 18:02:23', '2026-06-05 18:02:23'),
(38, '8', 'DATA', 'Data & Analytics', NULL, 'actif', '2026-06-05 18:02:23', '2026-06-05 18:02:23'),
(39, '8', 'SSGS', 'Support & Gestion des Services', NULL, 'actif', '2026-06-05 18:02:23', '2026-06-05 18:02:23');

-- --------------------------------------------------------

--
-- Structure de la table `directions`
--

CREATE TABLE `directions` (
  `id` int NOT NULL,
  `code` varchar(255) NOT NULL,
  `libelle` varchar(255) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `etat` tinyint(1) NOT NULL DEFAULT '1',
  `statut` enum('actif','inactif') NOT NULL DEFAULT 'actif',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `directions`
--

INSERT INTO `directions` (`id`, `code`, `libelle`, `description`, `etat`, `statut`, `created_at`, `updated_at`) VALUES
(1, 'DGEN', 'DIRECTION GÉNÉRALE', '', 1, 'actif', '2026-06-05 17:46:16', '2026-06-05 17:46:16'),
(2, 'DMRC', 'DIRECTION MARKETING, COMMUNICATION ET RELATIONS CLIENTS', '', 1, 'actif', '2026-06-05 17:46:16', '2026-06-05 17:46:16'),
(3, 'DDC', 'DIRECTION DU DÉVELOPPEMENT COMMERCIAL', '', 1, 'actif', '2026-06-05 17:46:16', '2026-06-05 17:46:16'),
(4, 'DTA', 'DIRECTION TECHNIQUE ET ACTUARIAT', '', 1, 'actif', '2026-06-05 17:46:16', '2026-06-05 17:46:16'),
(5, 'DFC', 'DIRECTION FINANCIÈRE ET COMPTABLE', '', 1, 'actif', '2026-06-05 17:46:16', '2026-06-05 17:46:16'),
(6, 'DCC', 'DIRECTION CONTRÔLE ET CONFORMITÉ', '', 1, 'actif', '2026-06-05 17:46:16', '2026-06-05 17:46:16'),
(7, 'DRHT', 'DIRECTION DES RESSOURCES HUMAINES ET DE LA TRANSFORMATION', '', 1, 'actif', '2026-06-05 17:46:16', '2026-06-05 17:46:16'),
(8, 'DSI', 'DIRECTION DES SYSTÈMES D\'INFORMATION', '', 1, 'actif', '2026-06-05 17:46:16', '2026-06-05 17:46:16');

-- --------------------------------------------------------

--
-- Structure de la table `documents`
--

CREATE TABLE `documents` (
  `id` bigint UNSIGNED NOT NULL,
  `agent_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `type_document` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `titre` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `fichier` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `date_expiration` date DEFAULT NULL,
  `statut` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'actif',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `evaluations`
--

CREATE TABLE `evaluations` (
  `id` bigint UNSIGNED NOT NULL,
  `agent_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `evaluateur_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `date_evaluation` date NOT NULL,
  `note_globale` decimal(5,2) DEFAULT NULL,
  `commentaire` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `formations`
--

CREATE TABLE `formations` (
  `id` bigint UNSIGNED NOT NULL,
  `agent_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `titre` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `organisme` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `date_debut` date NOT NULL,
  `date_fin` date DEFAULT NULL,
  `certificat` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `statut` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'en_cours',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `habilitations`
--

CREATE TABLE `habilitations` (
  `id` bigint UNSIGNED NOT NULL,
  `agent_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `numero_carte_professionnelle` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `expiration_carte` date DEFAULT NULL,
  `numero_permis_port_arme` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `expiration_permis` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `indicateurs_rh`
--

CREATE TABLE `indicateurs_rh` (
  `id` bigint UNSIGNED NOT NULL,
  `agent_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `taux_disponibilite` decimal(5,2) DEFAULT NULL,
  `taux_performance` decimal(5,2) DEFAULT NULL,
  `mois` int NOT NULL,
  `annee` int NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `likes`
--

CREATE TABLE `likes` (
  `id` bigint UNSIGNED NOT NULL,
  `agent_id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `module` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `element_id` bigint UNSIGNED NOT NULL,
  `type` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'like',
  `ip_address` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2026_06_03_101844_create_directions_table', 2),
(6, '2026_06_03_101844_create_services_table', 2),
(8, '2026_06_03_101856_create_agent_affectations_table', 4),
(9, '2026_06_03_101856_create_agents_table', 4),
(10, '2026_06_03_101857_create_agent_contacts_table', 4),
(11, '2026_06_03_101910_create_contrats_table', 4),
(12, '2026_06_03_101912_create_avenants_table', 4),
(13, '2026_06_03_101918_create_absences_table', 4),
(14, '2026_06_03_101919_create_formations_table', 4),
(15, '2026_06_03_101919_create_type_absences_table', 4),
(16, '2026_06_03_101921_create_missions_table', 4),
(17, '2026_06_03_101933_create_evaluations_table', 4),
(18, '2026_06_03_101934_create_objectifs_table', 4),
(19, '2026_06_03_101935_create_indicateur_rhs_table', 4),
(20, '2026_06_03_101944_create_documents_table', 4),
(21, '2026_06_03_101945_create_habilitations_table', 4),
(22, '2026_06_03_104303_create_agent_urgences_table', 4),
(23, '2026_06_03_105317_create_soldes_conges_table', 4),
(24, '2026_06_03_105522_create_agent_connexions_table', 4),
(25, '2026_06_03_105546_create_activity_logs_table', 4),
(26, '2026_06_03_105605_create_actualites_table', 4),
(27, '2026_06_03_105625_create_likes_table', 4),
(28, '2026_06_03_105646_create_commentaires_table', 4),
(29, '2026_06_03_111829_create_departements_table', 4),
(30, '2026_06_05_115219_create_permission_tables', 5),
(31, '2026_06_03_101847_create_postes_table', 6);

-- --------------------------------------------------------

--
-- Structure de la table `missions`
--

CREATE TABLE `missions` (
  `id` bigint UNSIGNED NOT NULL,
  `agent_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `reference` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `objet` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `lieu` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `date_depart` date NOT NULL,
  `date_retour` date NOT NULL,
  `statut` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'planifiee',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `model_has_permissions`
--

CREATE TABLE `model_has_permissions` (
  `permission_id` bigint UNSIGNED NOT NULL,
  `model_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `model_has_roles`
--

CREATE TABLE `model_has_roles` (
  `role_id` bigint UNSIGNED NOT NULL,
  `model_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `objectifs`
--

CREATE TABLE `objectifs` (
  `id` bigint UNSIGNED NOT NULL,
  `evaluation_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `libelle` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `poids` decimal(5,2) NOT NULL,
  `note` decimal(5,2) DEFAULT NULL,
  `commentaire` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `permissions`
--

CREATE TABLE `permissions` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `guard_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `postes`
--

CREATE TABLE `postes` (
  `id` bigint UNSIGNED NOT NULL,
  `nom` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `departement_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `code` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `libelle` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `categorie` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `actif` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `postes`
--

INSERT INTO `postes` (`id`, `nom`, `departement_id`, `code`, `libelle`, `categorie`, `description`, `actif`, `created_at`, `updated_at`) VALUES
(1, 'Directeur Général', '1', 'DG', 'Directeur Général', NULL, NULL, 1, '2026-06-05 18:05:33', '2026-06-05 18:05:33'),
(2, 'Directeur Général Adjoint', '1', 'DGA', 'Directeur Général Adjoint', NULL, NULL, 1, '2026-06-05 18:05:33', '2026-06-05 18:05:33'),
(3, 'Secrétaire Général', '1', 'SEGEN', 'Secrétaire Général', NULL, NULL, 1, '2026-06-05 18:05:33', '2026-06-05 18:05:33'),
(4, 'Auditeur Interne', '2', 'AUDIT', 'Auditeur Interne', NULL, NULL, 1, '2026-06-05 18:05:33', '2026-06-05 18:05:33'),
(5, 'Directeur Stratégie', '4', 'DIRS', 'Directeur Stratégie', NULL, NULL, 1, '2026-06-05 18:05:33', '2026-06-05 18:05:33'),
(6, 'Responsable Stratégie', '4', 'RESS', 'Responsable Stratégie', NULL, NULL, 1, '2026-06-05 18:05:33', '2026-06-05 18:05:33'),
(7, 'Directeur Marketing', '5', 'DIRMA', 'Directeur Marketing', NULL, NULL, 1, '2026-06-05 18:05:33', '2026-06-05 18:05:33'),
(8, 'Responsable Marketing', '5', 'RESMA', 'Responsable Marketing', NULL, NULL, 1, '2026-06-05 18:05:33', '2026-06-05 18:05:33'),
(9, 'Chargé de Clientèle', '6', 'CCLAS', 'Chargé de Clientèle', NULL, NULL, 1, '2026-06-05 18:05:33', '2026-06-05 18:05:33'),
(10, 'Chargé d’Accueil', '6', 'ACCU', 'Chargé d’Accueil', NULL, NULL, 1, '2026-06-05 18:05:33', '2026-06-05 18:05:33'),
(11, 'Responsable Commercial', '9', 'RESCOM', 'Responsable Commercial', NULL, NULL, 1, '2026-06-05 18:05:33', '2026-06-05 18:05:33'),
(12, 'Chargé d’Affaires', '9', 'CHAFF', 'Chargé d’Affaires', NULL, NULL, 1, '2026-06-05 18:05:33', '2026-06-05 18:05:33'),
(13, 'Gestionnaire de Contrats Vie', '10', 'GCVIE', 'Gestionnaire de Contrats Vie', NULL, NULL, 1, '2026-06-05 18:05:33', '2026-06-05 18:05:33'),
(14, 'Technicien Assurance Vie', '10', 'TASVI', 'Technicien Assurance Vie', NULL, NULL, 1, '2026-06-05 18:05:33', '2026-06-05 18:05:33'),
(15, 'Gestionnaire de Prestations', '11', 'GPRES', 'Gestionnaire de Prestations', NULL, NULL, 1, '2026-06-05 18:05:33', '2026-06-05 18:05:33'),
(16, 'Gestionnaire Sinistres', '12', 'GSINI', 'Gestionnaire Sinistres', NULL, NULL, 1, '2026-06-05 18:05:33', '2026-06-05 18:05:33'),
(17, 'Chargé de Liquidation', '12', 'CHLIQ', 'Chargé de Liquidation', NULL, NULL, 1, '2026-06-05 18:05:33', '2026-06-05 18:05:33'),
(18, 'Gestionnaire Back-Office', '14', 'GBOFF', 'Gestionnaire Back-Office', NULL, NULL, 1, '2026-06-05 18:05:33', '2026-06-05 18:05:33'),
(19, 'Actuaire', '16', 'ACTUA', 'Actuaire', NULL, NULL, 1, '2026-06-05 18:05:33', '2026-06-05 18:05:33'),
(20, 'Responsable Actuariat', '16', 'RESAC', 'Responsable Actuariat', NULL, NULL, 1, '2026-06-05 18:05:33', '2026-06-05 18:05:33'),
(21, 'Directeur Technique et Actuariat', '16', 'DIRAC', 'Directeur Technique et Actuariat', NULL, NULL, 1, '2026-06-05 18:05:33', '2026-06-05 18:05:33'),
(22, 'Risk Manager', '19', 'RISK', 'Risk Manager', NULL, NULL, 1, '2026-06-05 18:05:33', '2026-06-05 18:05:33'),
(23, 'Assistant Comptable', '21', 'ASCO', 'Assistant Comptable', NULL, NULL, 1, '2026-06-05 18:05:33', '2026-06-05 18:05:33'),
(24, 'Comptable', '21', 'COMPT', 'Comptable', NULL, NULL, 1, '2026-06-05 18:05:33', '2026-06-05 18:05:33'),
(25, 'Chef Comptable', '21', 'CHEFC', 'Chef Comptable', NULL, NULL, 1, '2026-06-05 18:05:34', '2026-06-05 18:05:34'),
(26, 'Contrôleur de Gestion', '22', 'CDGE', 'Contrôleur de Gestion', NULL, NULL, 1, '2026-06-05 18:05:34', '2026-06-05 18:05:34'),
(27, 'Trésorier', '25', 'TRESO', 'Trésorier', NULL, NULL, 1, '2026-06-05 18:05:34', '2026-06-05 18:05:34'),
(28, 'Responsable Conformité', '26', 'CONFO', 'Responsable Conformité', NULL, NULL, 1, '2026-06-05 18:05:34', '2026-06-05 18:05:34'),
(29, 'Juriste', '29', 'JURIS', 'Juriste', NULL, NULL, 1, '2026-06-05 18:05:34', '2026-06-05 18:05:34'),
(30, 'Assistant Juridique', '29', 'ASJU', 'Assistant Juridique', NULL, NULL, 1, '2026-06-05 18:05:34', '2026-06-05 18:05:34'),
(31, 'DRH', '30', 'DRH', 'DRH', NULL, NULL, 1, '2026-06-05 18:05:34', '2026-06-05 18:05:34'),
(32, 'Chargé de Recrutement', '30', 'CHREC', 'Chargé de Recrutement', NULL, NULL, 1, '2026-06-05 18:05:34', '2026-06-05 18:05:34'),
(33, 'Chargé de Formation', '31', 'CHFOR', 'Chargé de Formation', NULL, NULL, 1, '2026-06-05 18:05:34', '2026-06-05 18:05:34'),
(34, 'Gestionnaire de Paie', '32', 'GPAIE', 'Gestionnaire de Paie', NULL, NULL, 1, '2026-06-05 18:05:34', '2026-06-05 18:05:34'),
(35, 'Responsable Informatique', '36', 'DSI', 'Responsable Informatique', NULL, NULL, 1, '2026-06-05 18:05:34', '2026-06-05 18:05:34'),
(36, 'Développeur', '36', 'DEV', 'Développeur', NULL, NULL, 1, '2026-06-05 18:05:34', '2026-06-05 18:05:34'),
(37, 'Chef de Projet', '36', 'CHPRI', 'Chef de Projet', NULL, NULL, 1, '2026-06-05 18:05:34', '2026-06-05 18:05:34'),
(38, 'Administrateur Base de Données', '38', 'GDB', 'Administrateur Base de Données', NULL, NULL, 1, '2026-06-05 18:05:34', '2026-06-05 18:05:34'),
(39, 'Data Analyst', '38', 'DATA', 'Data Analyst', NULL, NULL, 1, '2026-06-05 18:05:34', '2026-06-05 18:05:34'),
(40, 'Technicien IT', '37', 'TECH', 'Technicien IT', NULL, NULL, 1, '2026-06-05 18:05:34', '2026-06-05 18:05:34'),
(41, 'Responsable Logistique', '35', 'LOGO', 'Responsable Logistique', NULL, NULL, 1, '2026-06-05 18:05:34', '2026-06-05 18:05:34'),
(42, 'Chargé des Achats', '35', 'ACHA', 'Chargé des Achats', NULL, NULL, 1, '2026-06-05 18:05:34', '2026-06-05 18:05:34');

-- --------------------------------------------------------

--
-- Structure de la table `roles`
--

CREATE TABLE `roles` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `guard_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `role_has_permissions`
--

CREATE TABLE `role_has_permissions` (
  `permission_id` bigint UNSIGNED NOT NULL,
  `role_id` bigint UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `soldes_conges`
--

CREATE TABLE `soldes_conges` (
  `id` bigint UNSIGNED NOT NULL,
  `agent_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `annee` int NOT NULL,
  `acquis` decimal(5,2) NOT NULL DEFAULT '0.00',
  `consomme` decimal(5,2) NOT NULL DEFAULT '0.00',
  `reste` decimal(5,2) NOT NULL DEFAULT '0.00',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `types_absences`
--

CREATE TABLE `types_absences` (
  `id` bigint UNSIGNED NOT NULL,
  `code` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `libelle` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `absences`
--
ALTER TABLE `absences`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `actualites`
--
ALTER TABLE `actualites`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `actualites_slug_unique` (`slug`);

--
-- Index pour la table `agents`
--
ALTER TABLE `agents`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `agents_uuid_unique` (`uuid`),
  ADD UNIQUE KEY `agents_identifiant_agent_unique` (`identifiant_agent`),
  ADD UNIQUE KEY `agents_matricule_unique` (`matricule`);

--
-- Index pour la table `agent_affectations`
--
ALTER TABLE `agent_affectations`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `agent_connexions`
--
ALTER TABLE `agent_connexions`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `agent_contacts`
--
ALTER TABLE `agent_contacts`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `agent_urgences`
--
ALTER TABLE `agent_urgences`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `avenants`
--
ALTER TABLE `avenants`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `avenants_reference_unique` (`reference`);

--
-- Index pour la table `commentaires`
--
ALTER TABLE `commentaires`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `contrats`
--
ALTER TABLE `contrats`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `contrats_reference_unique` (`reference`);

--
-- Index pour la table `departements`
--
ALTER TABLE `departements`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `departements_code_unique` (`code`);

--
-- Index pour la table `directions`
--
ALTER TABLE `directions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `code` (`code`);

--
-- Index pour la table `documents`
--
ALTER TABLE `documents`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `evaluations`
--
ALTER TABLE `evaluations`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Index pour la table `formations`
--
ALTER TABLE `formations`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `habilitations`
--
ALTER TABLE `habilitations`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `indicateurs_rh`
--
ALTER TABLE `indicateurs_rh`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `likes`
--
ALTER TABLE `likes`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `missions`
--
ALTER TABLE `missions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `missions_reference_unique` (`reference`);

--
-- Index pour la table `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`model_id`,`model_type`),
  ADD KEY `model_has_permissions_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Index pour la table `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD PRIMARY KEY (`role_id`,`model_id`,`model_type`),
  ADD KEY `model_has_roles_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Index pour la table `objectifs`
--
ALTER TABLE `objectifs`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Index pour la table `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`);

--
-- Index pour la table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Index pour la table `postes`
--
ALTER TABLE `postes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `postes_code_unique` (`code`);

--
-- Index pour la table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `roles_name_guard_name_unique` (`name`,`guard_name`);

--
-- Index pour la table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`role_id`),
  ADD KEY `role_has_permissions_role_id_foreign` (`role_id`);

--
-- Index pour la table `soldes_conges`
--
ALTER TABLE `soldes_conges`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `types_absences`
--
ALTER TABLE `types_absences`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `types_absences_code_unique` (`code`);

--
-- Index pour la table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `absences`
--
ALTER TABLE `absences`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `actualites`
--
ALTER TABLE `actualites`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `agents`
--
ALTER TABLE `agents`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `agent_affectations`
--
ALTER TABLE `agent_affectations`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `agent_connexions`
--
ALTER TABLE `agent_connexions`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `agent_contacts`
--
ALTER TABLE `agent_contacts`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `agent_urgences`
--
ALTER TABLE `agent_urgences`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `avenants`
--
ALTER TABLE `avenants`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `commentaires`
--
ALTER TABLE `commentaires`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `contrats`
--
ALTER TABLE `contrats`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `departements`
--
ALTER TABLE `departements`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT pour la table `directions`
--
ALTER TABLE `directions`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT pour la table `documents`
--
ALTER TABLE `documents`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `evaluations`
--
ALTER TABLE `evaluations`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `formations`
--
ALTER TABLE `formations`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `habilitations`
--
ALTER TABLE `habilitations`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `indicateurs_rh`
--
ALTER TABLE `indicateurs_rh`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `likes`
--
ALTER TABLE `likes`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT pour la table `missions`
--
ALTER TABLE `missions`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `objectifs`
--
ALTER TABLE `objectifs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `postes`
--
ALTER TABLE `postes`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT pour la table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `soldes_conges`
--
ALTER TABLE `soldes_conges`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `types_absences`
--
ALTER TABLE `types_absences`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD CONSTRAINT `model_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD CONSTRAINT `model_has_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Contraintes pour la table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
