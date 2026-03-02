-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Hôte : localhost:3306
-- Généré le : lun. 02 mars 2026 à 05:35
-- Version du serveur : 10.11.16-MariaDB
-- Version de PHP : 8.4.17

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `devcreativ_db`
--

-- --------------------------------------------------------

--
-- Structure de la table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2024_03_19_000000_create_service_requests_table', 1),
(5, '2024_03_21_000000_create_services_table', 1),
(6, '2024_03_22_000001_add_is_admin_to_users_table', 1),
(7, '2024_03_25_000001_update_admin_role', 1),
(8, '2024_03_25_000002_create_service_packs_table', 1),
(9, '2025_05_22_104343_add_fields_to_services_and_service_packs_tables', 1),
(10, '2025_05_25_181416_create_newsletters_table', 1);

-- --------------------------------------------------------

--
-- Structure de la table `newsletters`
--

CREATE TABLE `newsletters` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `email` varchar(255) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `subscribed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `newsletters`
--


-- --------------------------------------------------------

--
-- Structure de la table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `services`
--

CREATE TABLE `services` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `icon` varchar(255) DEFAULT NULL,
  `redirect_route` varchar(255) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `services`
--

INSERT INTO `services` (`id`, `title`, `description`, `icon`, `redirect_route`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Création de site web', '* Création de site vitrine, e-commerce ou blog\r\n* Design moderne et responsive (mobile,tablette)\r\n* Achat du nom de domaine et hébergement inclus\r\n* Intégration des pages essentielles :accueil,services,contact\r\n* Optimisation SEO\r\n* Sécurité(certificat SSL, protection contre les attaques)\r\n* Formation pour gérer le site en autonomie\r\n* Support technique après livraison', NULL, 'service', 1, '2025-05-27 13:25:05', '2025-05-31 18:17:00'),
(2, 'Google Ads', '*Analyse des objectifs marketing et audit des besoins\n*Recherche approfondie des mots-clés les plus pertinents\n*Création et rédaction des annonces attractives\n*Paramétrage des campagnes (recherche, display, shopping)\n*Suivi des conversions et optimisation continue\n*Gestion du budget publicitaire pour un maximum de ROI\n*Conseils stratégiques pour améliorer les résultats', NULL, 'serviceOne', 1, '2025-05-27 13:25:05', '2025-05-27 13:25:05'),
(3, 'Meta Ads', '*Mise en place d\'une stratégie publicitaire sur mesure\n*Création des visuels (images, carrousels, vidéos courtes)\n*Rédaction des textes et des accroches percutantes\n*Ciblage précis : sexe, âge, centres d\'intérêt, zones géographiques\n*Installation du pixel Facebook pour le suivi des conversions\n*Rapport des résultats et recommandations mensuelles\n*Gestion de l\'engagement (réponses aux commentaires)', NULL, 'serviceTwo', 1, '2025-05-27 13:25:05', '2025-05-27 13:25:05'),
(4, 'Community Management', '*Analyse des objectifs marketing et audit des besoins\n*Diagnostic et audit des réseaux sociaux existants\n*Élaboration d\'un calendrier éditorial mensuel\n*Création des publications (images, vidéos, stories, reels)\n*Gestion quotidienne des réseaux sociaux (Facebook, Instagram, LinkedIn, etc.)\n*Modération et interaction avec la communauté\n*Organisation de jeux concours et campagnes d\'engagement\n*Analyse des statistiques et reporting mensuel\n*Conseil stratégique pour améliorer l\'image de marque', NULL, 'serviceThree', 1, '2025-05-27 13:25:05', '2025-05-27 13:25:05'),
(5, 'Rebranding & Identité Visuelle', '* Analyse des objectifs de marque et positionnement du client\r\n* Étude concurrentielle et audit de l\'identité actuelle\r\n* Conception ou refonte du logo (adapté aux supports print et web)\r\n* Définition d\'une palette de couleurs harmonieuse\r\n* Sélection typographique (titres, textes, accent)\r\n* Création d\'une charte graphique professionnelle\r\n* Déclinaisons visuelles pour les réseaux sociaux\r\n* Création de templates visuels\r\n* Conseil en stratégie visuelle\r\n*Intégration des éléments graphiques dans les supports', NULL, 'serviceFour', 1, '2025-05-27 13:25:05', '2025-05-30 09:18:07'),
(6, 'Maintenance & Support Technique', '* Surveillance continue de la performance du site web\r\n* Mises à jour régulières des CMS, plugins et thèmes\r\n* Sauvegardes automatiques du site\r\n* Détection et correction des failles de sécurité\r\n* Optimisation de la vitesse du site\r\n* Support technique par mail, WhatsApp ou ticket\r\n* Intervention en cas de bug ou d\'anomalie\r\n* Recommandations techniques pour améliorer les performances\r\n*Suivi du temps de disponibilité (uptime monitoring) 24/7\r\n*Analyse régulière des journaux d’erreurs et de sécurité', NULL, 'serviceDetails', 1, '2025-05-27 13:25:05', '2025-05-30 09:15:50');

-- --------------------------------------------------------

--
-- Structure de la table `service_packs`
--

CREATE TABLE `service_packs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `service_id` bigint(20) UNSIGNED NOT NULL,
  `pack_type` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `features` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`features`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `service_packs`
--

INSERT INTO `service_packs` (`id`, `service_id`, `pack_type`, `price`, `features`, `created_at`, `updated_at`, `is_active`) VALUES
(1, 1, 'Basic', 11.00, '[\"Site vitrine simple\", \"Design responsive\", \"Formulaire de contact\", \"Une seule page principale\", \"Livraison en 7 jours\"]', '2025-05-27 13:54:19', '2025-05-30 10:46:35', 1),
(2, 1, 'Pro', 49.00, '[\"Site vitrine avancé\", \"Design personnalisé\", \"Formulaires avancés\", \"Intégration réseaux sociaux\", \"SEO optimisé\"]', '2025-05-27 13:54:19', '2025-05-30 10:45:17', 1),
(3, 1, 'Premium', 299.00, '[\"Site e-commerce complet\", \"Design sur mesure\", \"Pages illimitées et SEO avancé\", \"Système de paiement\", \"Support premium\"]', '2025-05-27 13:54:19', '2025-05-30 10:59:19', 1),
(4, 2, 'Basic', 19.00, '[\"Mise en place d\'une campagne Search\", \"Rédaction de 3 annonces\", \"Suivi des clics\", \"Rapport après 15 jours\"]', '2025-05-27 13:54:19', '2025-05-27 13:54:19', 1),
(5, 2, 'Pro', 49.00, '[\"Tout le Basic\", \"Gestion de plusieurs campagnes (Search, Display)\", \"Optimisation hebdomadaire\", \"Rapport détaillé + recommandations\"]', '2025-05-27 13:54:19', '2025-05-27 13:54:19', 1),
(6, 2, 'Premium', 99.00, '[\"Tout le Pro\", \"Gestion multi-campagnes avancée\", \"Optimisation quotidienne\", \"Stratégie personnalisée\", \"Support dédié\"]', '2025-05-27 13:54:19', '2025-05-27 13:54:19', 1),
(7, 3, 'Basic', 19.00, '[\"Mise en place d\'une campagne simple\", \"Création de 2 visuels + 2 textes\", \"Ciblage basique\", \"Rapport après 15 jours\"]', '2025-05-27 13:54:19', '2025-05-27 13:54:19', 1),
(8, 3, 'Pro', 49.00, '[\"Tout le Basic\", \"Gestion de plusieurs audiences\", \"Création de 4 visuels + 4 textes\", \"Test A/B\", \"Rapport hebdomadaire\"]', '2025-05-27 13:54:19', '2025-05-27 13:54:19', 1),
(9, 3, 'Premium', 99.00, '[\"Tout le Pro\", \"Stratégie publicitaire complète\", \"Création de 8 visuels + 8 textes\", \"Tests avancés & Support prioritaire\", \"Optimisation quotidienne\"]', '2025-05-27 13:54:19', '2025-05-30 10:48:53', 1),
(10, 4, 'Basic', 19.00, '[\"3 publications / semaine\", \"Gestion d\'une plateforme (Facebook ou Instagram)\", \"Modération des commentaires/messages\", \"Rapport mensuel\"]', '2025-05-27 13:54:19', '2025-05-27 13:54:19', 1),
(11, 4, 'Pro', 49.00, '[\"Tout le Basic\", \"5 publications / semaine\", \"Gestion de 2 plateformes\", \"Création de stories/reels\", \"Reporting détaillé\", \"Visuels personnalisés inclus\"]', '2025-05-27 13:54:19', '2025-05-30 10:51:03', 1),
(12, 4, 'Premium', 99.00, '[\"Tout le Pro\", \"7 publications / semaine\", \"Gestion de 3 plateformes\", \"Organisation de concours\", \"Analyse approfondie + recommandations stratégiques\"]', '2025-05-27 13:54:19', '2025-05-27 13:54:19', 1),
(13, 5, 'Basic', 79.00, '[\"Création d\'un logo simple\", \"Palette de couleurs\", \"Kit de base pour réseaux sociaux\", \"typographie\", \"Formats livrés : PNG, JPG, PDF\"]', '2025-05-27 13:54:19', '2025-05-30 10:52:33', 1),
(14, 5, 'Pro', 249.00, '[\"Branding complet\", \"stratégie visuelle\", \"Identité cohérente multi-supports\", \"Création de visuels personnalisés pour site, pub et réseaux\"]', '2025-05-27 13:54:19', '2025-05-30 10:53:22', 1),
(15, 5, 'Premium', 499.00, '[\"Tout le Pro\", \"Logo professionnel avec déclinaisons\", \"Templates pour tous les réseaux\", \"Guide d\'utilisation de la marque\", \"Support de communication premium\"]', '2025-05-27 13:54:19', '2025-05-30 10:54:20', 1),
(16, 6, 'Basic', 39.00, '[\"Mises à jour mensuelles (plugins + sécurité)\", \"Sauvegarde hebdomadaire\", \"Support par mail (réponse en 48h)\", \"Rapport mensuel des interventions\"]', '2025-05-27 13:54:19', '2025-05-30 10:55:36', 1),
(17, 6, 'Pro', 70.00, '[\"Tout le Basic\", \"Mises à jour hebdomadaires\", \"Monitoring de performance (uptime + vitesse)\", \"Support mail + WhatsApp\"]', '2025-05-27 13:54:19', '2025-05-30 10:55:46', 1),
(18, 6, 'Premium', 299.00, '[\"Tout le Pro\", \"Maintenance proactive 7j/7\", \"Interventions illimitées en cas de bug\", \"Priorité au support\", \"Rapport mensuel de performance\"]', '2025-05-27 13:54:19', '2025-05-27 19:36:24', 1);

-- --------------------------------------------------------

--
-- Structure de la table `service_requests`
--

CREATE TABLE `service_requests` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nom` varchar(255) NOT NULL,
  `prenom` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `contact` varchar(255) NOT NULL,
  `service` varchar(255) NOT NULL,
  `pack` varchar(255) NOT NULL,
  `message` text DEFAULT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `service_requests`
--


-- --------------------------------------------------------

--
-- Structure de la table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `sessions`
--


-- --------------------------------------------------------

--
-- Structure de la table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `is_admin` tinyint(1) NOT NULL DEFAULT 0,
  `role` varchar(255) NOT NULL DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `users`
--


--
-- Index pour les tables déchargées
--

--
-- Index pour la table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Index pour la table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Index pour la table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Index pour la table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Index pour la table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `newsletters`
--
ALTER TABLE `newsletters`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `newsletters_email_unique` (`email`);

--
-- Index pour la table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Index pour la table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `service_packs`
--
ALTER TABLE `service_packs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `service_packs_service_id_foreign` (`service_id`);

--
-- Index pour la table `service_requests`
--
ALTER TABLE `service_requests`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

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
-- AUTO_INCREMENT pour la table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT pour la table `newsletters`
--
ALTER TABLE `newsletters`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT pour la table `services`
--
ALTER TABLE `services`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT pour la table `service_packs`
--
ALTER TABLE `service_packs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT pour la table `service_requests`
--
ALTER TABLE `service_requests`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=72;

--
-- AUTO_INCREMENT pour la table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `service_packs`
--
ALTER TABLE `service_packs`
  ADD CONSTRAINT `service_packs_service_id_foreign` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
