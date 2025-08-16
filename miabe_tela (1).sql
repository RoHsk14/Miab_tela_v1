-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 16, 2025 at 05:48 AM
-- Server version: 10.5.29-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `miabe_tela`
--

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `clients`
--

CREATE TABLE `clients` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tailleur_id` bigint(20) UNSIGNED NOT NULL,
  `nom` varchar(255) NOT NULL,
  `prenom` varchar(255) NOT NULL,
  `telephone` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `adresse` varchar(255) DEFAULT NULL,
  `date_naissance` date DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `clients`
--

INSERT INTO `clients` (`id`, `tailleur_id`, `nom`, `prenom`, `telephone`, `email`, `adresse`, `date_naissance`, `notes`, `created_at`, `updated_at`) VALUES
(1, 1, 'Diop', 'Aissatou', '+221 77 111 22 33', 'aissatou.diop@email.com', '123 Rue des Fleurs, Dakar', '1985-03-15', NULL, '2025-08-14 13:02:49', '2025-08-14 13:02:49'),
(2, 1, 'Ndiaye', 'Mamadou', '+221 76 222 33 44', 'mamadou.ndiaye@email.com', '456 Avenue de la Paix, Thiès', '1990-07-22', NULL, '2025-08-14 13:02:49', '2025-08-14 13:02:49'),
(3, 2, 'Gueye', 'Fatou', '+221 75 333 44 55', 'fatou.gueye@email.com', '789 Boulevard de la Liberté, Saint-Louis', '1988-11-08', NULL, '2025-08-14 13:02:49', '2025-08-14 13:02:49'),
(6, 4, 'DEVIA', 'Rod', '99468579', 'rodriguehessou14@gmail.com', 'Agoe-Nyive', '2006-03-14', NULL, '2025-08-15 16:03:20', '2025-08-15 23:45:41');

-- --------------------------------------------------------

--
-- Table structure for table `commandes`
--

CREATE TABLE `commandes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `client_id` bigint(20) UNSIGNED NOT NULL,
  `tailleur_id` bigint(20) UNSIGNED NOT NULL,
  `date_commande` date NOT NULL,
  `date_livraison` date NOT NULL,
  `statut` varchar(255) NOT NULL DEFAULT 'en_cours',
  `montant` decimal(10,2) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `commandes`
--

INSERT INTO `commandes` (`id`, `client_id`, `tailleur_id`, `date_commande`, `date_livraison`, `statut`, `montant`, `description`, `created_at`, `updated_at`) VALUES
(1, 1, 1, '2025-07-15', '2025-08-19', 'en_cours', 25000.00, 'Boubou traditionnel en wax', '2025-08-14 13:02:49', '2025-08-14 13:02:49'),
(2, 2, 1, '2025-07-20', '2025-08-16', 'terminee', 35000.00, 'Costume 3 pièces pour mariage', '2025-08-14 13:02:50', '2025-08-14 15:11:54'),
(3, 3, 2, '2025-07-25', '2025-08-09', 'terminee', 18000.00, 'Robe de soirée élégante', '2025-08-14 13:02:50', '2025-08-14 13:02:50'),
(7, 6, 4, '2025-08-15', '2025-08-22', 'en_cours', 9500.00, 'Boubou blanc 3 pièces', '2025-08-15 22:55:19', '2025-08-16 00:05:23');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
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
-- Table structure for table `items`
--

CREATE TABLE `items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `commande_id` bigint(20) UNSIGNED NOT NULL,
  `nom` varchar(255) NOT NULL,
  `quantite` int(11) NOT NULL DEFAULT 1,
  `prix` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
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
-- Table structure for table `job_batches`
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
-- Table structure for table `mesures`
--

CREATE TABLE `mesures` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `client_id` bigint(20) UNSIGNED NOT NULL,
  `tour_poitrine` decimal(8,2) NOT NULL,
  `tour_taille` decimal(8,2) NOT NULL,
  `tour_hanches` decimal(8,2) NOT NULL,
  `longueur` int(11) DEFAULT NULL,
  `epaules` int(11) DEFAULT NULL,
  `type` varchar(255) NOT NULL DEFAULT 'sur_mesure',
  `tour_bras` decimal(8,2) DEFAULT NULL,
  `longueur_pantalon` decimal(8,2) DEFAULT NULL,
  `tour_cuisse` decimal(8,2) DEFAULT NULL,
  `tour_genou` decimal(8,2) DEFAULT NULL,
  `tour_cheville` decimal(8,2) DEFAULT NULL,
  `date_mesure` date NOT NULL DEFAULT curdate(),
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `mesures`
--

INSERT INTO `mesures` (`id`, `client_id`, `tour_poitrine`, `tour_taille`, `tour_hanches`, `longueur`, `epaules`, `type`, `tour_bras`, `longueur_pantalon`, `tour_cuisse`, `tour_genou`, `tour_cheville`, `date_mesure`, `notes`, `created_at`, `updated_at`) VALUES
(1, 1, 95.50, 75.00, 98.00, 165, 42, 'retouche', -0.10, 0.10, 0.10, 0.10, -0.10, '2025-07-15', NULL, '2025-08-14 13:02:49', '2025-08-14 13:58:03'),
(3, 2, 110.00, 95.00, 115.00, 175, 48, 'sur_mesure', NULL, NULL, NULL, NULL, NULL, '2025-07-25', NULL, '2025-08-14 13:02:49', '2025-08-14 13:02:49'),
(4, 3, 88.00, 68.00, 92.00, 160, 38, 'sur_mesure', NULL, NULL, NULL, NULL, NULL, '2025-08-04', NULL, '2025-08-14 13:02:49', '2025-08-14 13:02:49'),
(7, 6, 25.00, 70.00, 22.00, NULL, NULL, 'sur_mesure', 9.00, 57.00, 10.00, 8.00, 7.00, '2025-08-15', 'Boutonnière', '2025-08-15 23:36:41', '2025-08-15 23:36:41');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2025_08_12_003407_add_role_to_users_table', 1),
(5, '2025_08_12_021059_create_personal_access_tokens_table', 1),
(6, '2025_08_12_035933_create_tailleurs_table', 1),
(7, '2025_08_12_040000_create_clients_table', 1),
(8, '2025_08_12_040100_create_mesures_table', 1),
(9, '2025_08_12_040200_create_commandes_table', 1),
(10, '2025_08_12_052443_create_rappels_table', 1),
(11, '2025_08_14_100526_add_type_to_mesures_table', 1),
(12, '2025_08_14_121651_create_items_table', 1),
(13, '2025_08_14_225648_add_client_id_to_rappels_table', 2),
(14, '2025_08_14_231710_add_statut_to_rappels_table', 2),
(15, '2025_08_15_232335_modify_longueur_in_mesures_table', 3),
(16, '2025_08_15_232912_modify_longueur_and_epaules_in_mesures_table', 4),
(17, '2025_08_15_233427_modify_date_mesure_in_mesures_table', 5);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` text NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `rappels`
--

CREATE TABLE `rappels` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `client_id` bigint(20) UNSIGNED NOT NULL,
  `commande_id` bigint(20) UNSIGNED NOT NULL,
  `date_rappel` datetime NOT NULL,
  `message` varchar(255) NOT NULL,
  `statut` varchar(255) NOT NULL DEFAULT 'En attente',
  `type` varchar(255) NOT NULL DEFAULT 'email',
  `envoye` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `rappels`
--

INSERT INTO `rappels` (`id`, `client_id`, `commande_id`, `date_rappel`, `message`, `statut`, `type`, `envoye`, `created_at`, `updated_at`) VALUES
(6, 3, 3, '2025-08-15 07:54:00', 'à livrer', 'envoye', 'livraison', 0, '2025-08-15 03:55:52', '2025-08-15 03:55:52'),
(8, 6, 7, '2025-08-22 00:47:00', 'N\'oubliez pas ma commande', 'envoye', 'retouche', 0, '2025-08-16 00:48:10', '2025-08-16 00:51:03');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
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
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('NeatPqR6Ow79fr3HE0LEDktYrSEYbHnw16z5kfqK', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiV0hKd3lITGJ2RUZFUEJoYVlVT25iMFF1UlVlMGJqc2JuQmhodnhjQSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czoyMToiaHR0cDovL2xvY2FsaG9zdDo4MDAwIjt9czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMC9sb2dpbiI7fX0=', 1755308929);

-- --------------------------------------------------------

--
-- Table structure for table `tailleurs`
--

CREATE TABLE `tailleurs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nom` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `telephone` varchar(255) DEFAULT NULL,
  `adresse` varchar(255) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tailleurs`
--

INSERT INTO `tailleurs` (`id`, `nom`, `email`, `telephone`, `adresse`, `password`, `created_at`, `updated_at`) VALUES
(1, 'Moussa Diallo', 'moussa.diallo@email.com', '+221 77 123 45 67', '123 Rue de la Couture, Dakar', '$2y$12$WF3K4ockjZEy1YmWPAHo0Oyfh8bJSrmAv6S0Q3ihLe7u3s396ta.G', '2025-08-14 13:02:49', '2025-08-14 13:02:49'),
(2, 'Fatou Sall', 'fatou.sall@email.com', '+221 76 234 56 78', '456 Avenue des Artisans, Thiès', '$2y$12$Va5pW57rRTnLRmNrkBtRAeoVXfqEf5rpx4RMTqUR05V6Nyp287AOq', '2025-08-14 13:02:49', '2025-08-14 13:02:49'),
(4, 'Tela', 'tela@gmail.com', '+228 99 46 85 79', 'Agoe-Nyive', '$2y$12$42HT2B9E3OBPvQlGI5.yt.XAMKckoSY3qzVlO9JapU0OTDByCb.bu', '2025-08-14 21:46:53', '2025-08-16 00:37:09');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(255) NOT NULL DEFAULT 'tailleur',
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Admin ', 'admin@gmail.com', NULL, '$2y$12$6HS7dxYIIxWhU6Pmszus.OcAefjqW9.ZU7I16TFXDXVEfZZYXfbta', 'admin', NULL, '2025-08-14 13:02:28', '2025-08-14 13:02:28'),
(2, 'Tailleur ', 'tailleur@gmail.com', NULL, '$2y$12$V83a8fxaXPnTl.hMcdFwgO089BpF9zRZM7DOs.ZUo7Jc8mHVU9uqG', 'tailleur', NULL, '2025-08-14 13:02:32', '2025-08-14 13:02:32'),
(3, 'Client ', 'client@gmail.com', NULL, '$2y$12$I4qBPlh7ZPUR3m2COQW/iuFiHTrGE3Gohw4.OdsvauHvOZCa5BMpW', 'client', NULL, '2025-08-14 13:02:36', '2025-08-14 13:02:36'),
(4, 'Admin Miab Tela', 'admin@miabtela.com', NULL, '$2y$12$lCFEXCXLtS/3a49tJ9hplOkguhP82lFbFyniVnaOdh1FzbYO45QW.', 'admin', NULL, '2025-08-14 13:02:40', '2025-08-14 13:02:40');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `clients`
--
ALTER TABLE `clients`
  ADD PRIMARY KEY (`id`),
  ADD KEY `clients_tailleur_id_foreign` (`tailleur_id`);

--
-- Indexes for table `commandes`
--
ALTER TABLE `commandes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `commandes_client_id_foreign` (`client_id`),
  ADD KEY `commandes_tailleur_id_foreign` (`tailleur_id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `items`
--
ALTER TABLE `items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `items_commande_id_foreign` (`commande_id`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `mesures`
--
ALTER TABLE `mesures`
  ADD PRIMARY KEY (`id`),
  ADD KEY `mesures_client_id_foreign` (`client_id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`),
  ADD KEY `personal_access_tokens_expires_at_index` (`expires_at`);

--
-- Indexes for table `rappels`
--
ALTER TABLE `rappels`
  ADD PRIMARY KEY (`id`),
  ADD KEY `rappels_commande_id_foreign` (`commande_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `tailleurs`
--
ALTER TABLE `tailleurs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `tailleurs_email_unique` (`email`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `clients`
--
ALTER TABLE `clients`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `commandes`
--
ALTER TABLE `commandes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `items`
--
ALTER TABLE `items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `mesures`
--
ALTER TABLE `mesures`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `rappels`
--
ALTER TABLE `rappels`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `tailleurs`
--
ALTER TABLE `tailleurs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `clients`
--
ALTER TABLE `clients`
  ADD CONSTRAINT `clients_tailleur_id_foreign` FOREIGN KEY (`tailleur_id`) REFERENCES `tailleurs` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `commandes`
--
ALTER TABLE `commandes`
  ADD CONSTRAINT `commandes_client_id_foreign` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `commandes_tailleur_id_foreign` FOREIGN KEY (`tailleur_id`) REFERENCES `tailleurs` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `items`
--
ALTER TABLE `items`
  ADD CONSTRAINT `items_commande_id_foreign` FOREIGN KEY (`commande_id`) REFERENCES `commandes` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `mesures`
--
ALTER TABLE `mesures`
  ADD CONSTRAINT `mesures_client_id_foreign` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `rappels`
--
ALTER TABLE `rappels`
  ADD CONSTRAINT `rappels_commande_id_foreign` FOREIGN KEY (`commande_id`) REFERENCES `commandes` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
