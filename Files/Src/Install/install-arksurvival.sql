-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Anamakine: localhost:3306
-- Üretim Zamanı: 06 Eki 2025, 16:42:59
-- Sunucu sürümü: 10.3.39-MariaDB-0ubuntu0.20.04.2
-- PHP Sürümü: 8.4.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Veritabanı: `zonely_236_f3dbda`
--

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `afk`
--

CREATE TABLE `afk` (
  `id` int(11) NOT NULL,
  `userid` int(255) NOT NULL,
  `coin` int(11) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT '1000-01-01 00:00:00',
  `oneTapDate` datetime NOT NULL DEFAULT '1000-01-01 00:00:00'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `allocations`
--

CREATE TABLE `allocations` (
  `id` int(10) UNSIGNED NOT NULL,
  `node_id` int(10) UNSIGNED NOT NULL,
  `ip` varchar(191) NOT NULL,
  `ip_alias` text DEFAULT NULL,
  `port` mediumint(8) UNSIGNED NOT NULL,
  `server_id` int(10) UNSIGNED DEFAULT NULL,
  `notes` varchar(191) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `appeals`
--

CREATE TABLE `appeals` (
  `id` int(11) NOT NULL,
  `userid` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `allow_reapply` tinyint(1) DEFAULT 1,
  `row_order` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `appeal_answers`
--

CREATE TABLE `appeal_answers` (
  `id` int(11) NOT NULL,
  `row_order` int(11) NOT NULL,
  `appeal_id` int(11) NOT NULL,
  `question_id` int(11) NOT NULL,
  `userid` int(11) DEFAULT NULL,
  `status` enum('pending','approved','rejected') DEFAULT 'pending',
  `reason` text DEFAULT NULL,
  `answer` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `appeal_questions`
--

CREATE TABLE `appeal_questions` (
  `id` int(11) NOT NULL,
  `appeal_id` int(11) NOT NULL,
  `question` text NOT NULL,
  `type` enum('short','long','radio','checkbox') NOT NULL,
  `variables` text DEFAULT NULL,
  `row_order` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `areas`
--

CREATE TABLE `areas` (
  `id` int(11) NOT NULL,
  `row_order` int(11) DEFAULT NULL,
  `userid` int(11) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `type` enum('text','number') NOT NULL,
  `is_public` tinyint(1) DEFAULT 1,
  `is_required` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `auctionservers`
--

CREATE TABLE `auctionservers` (
  `id` int(11) NOT NULL,
  `userid` int(11) DEFAULT NULL,
  `row_order` int(11) DEFAULT NULL,
  `parentID` int(11) NOT NULL DEFAULT 0,
  `name` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `slug` varchar(255) NOT NULL,
  `image_id` char(32) NOT NULL,
  `image_type` varchar(6) NOT NULL DEFAULT 'jpg',
  `server_id` text DEFAULT NULL,
  `gui` text DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT '1000-01-01 00:00:00'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `auction_items`
--

CREATE TABLE `auction_items` (
  `id` int(11) NOT NULL,
  `row_order` int(11) DEFAULT NULL,
  `server_id` int(11) NOT NULL,
  `creator_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `material` varchar(64) NOT NULL,
  `custom_title` varchar(128) NOT NULL,
  `description` text DEFAULT NULL,
  `enchantments` text DEFAULT NULL,
  `durability_current` int(11) NOT NULL,
  `durability_max` int(11) NOT NULL,
  `item_data` longtext NOT NULL,
  `credit_cost` int(11) NOT NULL,
  `approved` tinyint(1) NOT NULL DEFAULT 0,
  `buyer_name` varchar(255) DEFAULT NULL,
  `buyer_user_id` int(11) DEFAULT NULL,
  `status` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `auth_nonces`
--

CREATE TABLE `auth_nonces` (
  `provider` text DEFAULT NULL,
  `nonce` text DEFAULT NULL,
  `created_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `available_eggs`
--

CREATE TABLE `available_eggs` (
  `id` int(10) UNSIGNED NOT NULL,
  `egg_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `backups`
--

CREATE TABLE `backups` (
  `id` int(11) NOT NULL,
  `userid` int(11) NOT NULL,
  `backup_data` longtext NOT NULL,
  `created_at` datetime NOT NULL,
  `row_order` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `banneds`
--

CREATE TABLE `banneds` (
  `id` int(11) NOT NULL,
  `row_order` int(11) DEFAULT NULL,
  `userid` int(11) NOT NULL,
  `reasonID` int(11) NOT NULL DEFAULT 1,
  `reason` text DEFAULT NULL,
  `expiry_at` datetime NOT NULL DEFAULT '1000-01-01 00:00:00',
  `created_at` datetime NOT NULL DEFAULT '1000-01-01 00:00:00'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `broadcasts`
--

CREATE TABLE `broadcasts` (
  `id` int(11) NOT NULL,
  `row_order` int(11) DEFAULT NULL,
  `userid` int(11) NOT NULL,
  `image_id` char(32) NOT NULL,
  `image_type` varchar(6) NOT NULL DEFAULT 'jpg',
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `views` int(11) UNSIGNED NOT NULL DEFAULT 0,
  `commentscheck` enum('0','1') NOT NULL DEFAULT '1',
  `updated_at` datetime NOT NULL DEFAULT '1000-01-01 00:00:00',
  `created_at` datetime NOT NULL DEFAULT '1000-01-01 00:00:00',
  `category` text DEFAULT NULL,
  `date_timeout` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `broadcastscategories`
--

CREATE TABLE `broadcastscategories` (
  `id` int(11) NOT NULL,
  `row_order` text DEFAULT NULL,
  `userid` int(11) DEFAULT NULL,
  `name` text DEFAULT NULL,
  `slug` text DEFAULT NULL,
  `color` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `broadcastscomments`
--

CREATE TABLE `broadcastscomments` (
  `id` int(11) NOT NULL,
  `row_order` int(11) DEFAULT NULL,
  `userid` int(11) NOT NULL,
  `broadcastsID` int(11) NOT NULL,
  `message` text NOT NULL,
  `status` enum('0','1') NOT NULL DEFAULT '0',
  `created_at` datetime NOT NULL DEFAULT '1000-01-01 00:00:00'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `broadcaststags`
--

CREATE TABLE `broadcaststags` (
  `id` int(11) NOT NULL,
  `broadcastsID` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `campaings`
--

CREATE TABLE `campaings` (
  `id` int(10) UNSIGNED NOT NULL,
  `userid` int(10) UNSIGNED NOT NULL,
  `week` varchar(20) NOT NULL,
  `start_date` text NOT NULL,
  `end_date` text NOT NULL,
  `dataJson` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `cartproducts`
--

CREATE TABLE `cartproducts` (
  `id` int(11) NOT NULL,
  `cart_id` int(11) NOT NULL DEFAULT 0,
  `ipAdress` text DEFAULT NULL,
  `productid` int(11) NOT NULL DEFAULT 0,
  `orderid` int(11) DEFAULT NULL,
  `packets_id` int(11) DEFAULT NULL,
  `auctions_id` int(11) DEFAULT NULL,
  `skinaffiliation_id` int(11) DEFAULT NULL,
  `cosmetic_id` int(11) DEFAULT NULL,
  `skin_id` int(11) DEFAULT NULL,
  `quantity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `carts`
--

CREATE TABLE `carts` (
  `id` int(11) NOT NULL,
  `userid` int(11) NOT NULL DEFAULT 0,
  `ipAdress` text DEFAULT NULL,
  `coupon_id` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT '1000-01-01 00:00:00'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `choosewin`
--

CREATE TABLE `choosewin` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL DEFAULT 'Belirlenmemiş',
  `type` varchar(255) NOT NULL DEFAULT '0',
  `hours` varchar(255) NOT NULL DEFAULT '0',
  `price` varchar(255) NOT NULL DEFAULT '0',
  `date` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci ROW_FORMAT=DYNAMIC;

--
-- Tablo döküm verisi `choosewin`
--

INSERT INTO `choosewin` (`id`, `name`, `type`, `hours`, `price`, `date`) VALUES
(1, 'Test', '0', '24', '0', '04.03.2023 19:59:17');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `choosewinhistory`
--

CREATE TABLE `choosewinhistory` (
  `id` int(11) NOT NULL,
  `userID` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `cardID` int(11) NOT NULL,
  `reward` varchar(255) NOT NULL,
  `rewardType` varchar(255) NOT NULL DEFAULT 'winner',
  `date` varchar(255) NOT NULL,
  `timeStamp` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `choosewinitem`
--

CREATE TABLE `choosewinitem` (
  `id` int(11) NOT NULL,
  `cardID` int(11) NOT NULL,
  `name` varchar(255) NOT NULL DEFAULT 'Belirlenmemiş',
  `reward` varchar(255) NOT NULL DEFAULT '0',
  `type` varchar(255) NOT NULL DEFAULT '0',
  `image` varchar(255) NOT NULL DEFAULT '/main/includes/packages/layouts/card/image/default.png',
  `chance` varchar(255) NOT NULL DEFAULT '100'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci ROW_FORMAT=DYNAMIC;

--
-- Tablo döküm verisi `choosewinitem`
--

INSERT INTO `choosewinitem` (`id`, `cardID`, `name`, `reward`, `type`, `image`, `chance`) VALUES
(1, 1, '12 Kredi', '12', '1', 'https://www.iconpacks.net/icons/1/free-coin-icon-794-thumb.png', '1'),
(2, 1, 'pass', '0', '0', 'https://static.vecteezy.com/system/resources/previews/012/042/292/original/warning-sign-icon-transparent-background-free-png.png', '48'),
(3, 1, '5 Kredi', '5', '1', 'https://www.iconpacks.net/icons/1/free-coin-icon-794-thumb.png', '1'),
(4, 1, 'pass', '0', '0', 'https://static.vecteezy.com/system/resources/previews/012/042/292/original/warning-sign-icon-transparent-background-free-png.png', '49'),
(5, 1, '7 Kredi', '7', '1', 'https://www.iconpacks.net/icons/1/free-coin-icon-794-thumb.png', '1');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `commentlist`
--

CREATE TABLE `commentlist` (
  `id` int(11) NOT NULL,
  `row_order` int(11) DEFAULT NULL,
  `userid` int(255) NOT NULL,
  `team` text NOT NULL DEFAULT 'example network',
  `serverIP` text NOT NULL DEFAULT 'example.net',
  `serverLogo` text DEFAULT NULL,
  `serverLogoType` text DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT '1000-01-01 00:00:00'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `consultations`
--

CREATE TABLE `consultations` (
  `id` int(11) NOT NULL,
  `row_order` int(11) DEFAULT NULL,
  `userid` int(11) DEFAULT NULL,
  `categoryid` int(11) DEFAULT NULL,
  `name` text DEFAULT NULL,
  `slug` text DEFAULT NULL,
  `content` text DEFAULT NULL,
  `views` int(11) DEFAULT 0,
  `likes` int(11) DEFAULT 0,
  `dislikes` int(11) DEFAULT 0,
  `updated_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `consultationsmessages`
--

CREATE TABLE `consultationsmessages` (
  `id` int(11) NOT NULL,
  `row_order` int(11) DEFAULT NULL,
  `userid` int(11) DEFAULT NULL,
  `consultationsid` int(11) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `consultationssections`
--

CREATE TABLE `consultationssections` (
  `id` int(11) NOT NULL,
  `row_order` int(11) DEFAULT NULL,
  `parentID` int(11) DEFAULT NULL,
  `userid` int(11) DEFAULT NULL,
  `name` text DEFAULT NULL,
  `content` text DEFAULT NULL,
  `slug` text DEFAULT NULL,
  `image_id` text DEFAULT NULL,
  `image_type` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `credits`
--

CREATE TABLE `credits` (
  `id` int(11) NOT NULL,
  `row_order` int(11) DEFAULT NULL,
  `userid` int(11) DEFAULT NULL,
  `data` text DEFAULT NULL,
  `created_date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `credits_process`
--

CREATE TABLE `credits_process` (
  `id` int(11) NOT NULL,
  `userid` int(11) NOT NULL,
  `typeid` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `currencies`
--

CREATE TABLE `currencies` (
  `id` int(10) UNSIGNED NOT NULL,
  `code` varchar(10) NOT NULL,
  `symbol` text DEFAULT NULL,
  `label` varchar(50) DEFAULT NULL,
  `prefix` varchar(10) DEFAULT NULL,
  `suffix` varchar(10) DEFAULT NULL,
  `rate` decimal(20,10) DEFAULT 1.0000000000,
  `is_default` tinyint(1) DEFAULT 0,
  `auto_update` tinyint(1) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1,
  `row_order` int(11) DEFAULT 0,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Tablo döküm verisi `currencies`
--

INSERT INTO `currencies` (`id`, `code`, `symbol`, `label`, `prefix`, `suffix`, `rate`, `is_default`, `auto_update`, `is_active`, `row_order`, `created_at`, `updated_at`) VALUES
(1, 'TRY', '?', 'TL', '', 'TL', 1.0000000000, 1, 0, 1, 1, '2025-04-10 19:43:36', '2025-05-21 16:17:14'),
(2, 'USD', '$', 'USD', '', 'USD', 0.0263546020, 0, 0, 1, 2, '2025-04-10 19:43:36', '2025-05-20 14:47:45'),
(3, 'EUR', '€', 'EUR', '', 'EUR', 0.0240680810, 0, 1, 1, 0, '2025-04-10 19:43:36', '2025-05-21 16:17:14'),
(4, 'GBP', '£', 'GBP', '', 'GBP', 0.0205571203, 0, 0, 1, 4, '2025-04-10 19:43:36', '2025-04-11 16:50:45'),
(5, 'JPY', '¥', 'JPY', '', 'JPY', 3.8849003368, 0, 0, 1, 6, '2025-04-10 19:43:36', '2025-04-10 20:22:59'),
(6, 'AUD', 'A$', 'AUD', '', 'AUD', 0.0545793864, 0, 0, 1, 3, '2025-04-10 19:43:36', '2025-04-11 16:50:44'),
(7, 'CAD', 'C$', 'CAD', '', 'CAD', 0.0371792351, 0, 0, 1, 5, '2025-04-10 19:43:36', '2025-04-10 20:22:59'),
(8, 'CZK', 'CZK', 'CZK', '', 'CZK', 0.4379346500, 0, 1, 1, 8, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP),
(9, 'INR', 'INR', 'INR', '', 'INR', 1.8715538100, 0, 1, 1, 9, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP),
(10, 'HUF', 'HUF', 'HUF', '', 'HUF', 6.5636369000, 0, 1, 1, 10, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP),
(11, 'NOK', 'NOK', 'NOK', '', 'NOK', 0.1901019500, 0, 1, 1, 11, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP),
(12, 'PLN', 'PLN', 'PLN', '', 'PLN', 0.0791225550, 0, 1, 1, 12, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP),
(13, 'BRL', 'BRL', 'BRL', '', 'BRL', 0.1121091100, 0, 1, 1, 13, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP),
(14, 'RON', 'RON', 'RON', '', 'RON', 0.0960460410, 0, 1, 1, 14, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP),
(15, 'RUB', 'RUB', 'RUB', '', 'RUB', 1.6448796900, 0, 1, 1, 15, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP),
(16, 'SEK', 'SEK', 'SEK', '', 'SEK', 0.1991613300, 0, 1, 1, 16, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP),
(17, 'VND', 'VND', 'VND', '', 'VND', 510.0224040800, 0, 1, 1, 17, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP),
(18, 'CNY', 'CNY', 'CNY', '', 'CNY', 0.1325203300, 0, 1, 1, 18, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP);

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `databases`
--

CREATE TABLE `databases` (
  `id` int(10) UNSIGNED NOT NULL,
  `server_id` int(10) UNSIGNED NOT NULL,
  `database_host_id` int(10) UNSIGNED NOT NULL,
  `database` varchar(191) NOT NULL,
  `username` varchar(191) NOT NULL,
  `remote` varchar(191) NOT NULL DEFAULT '%',
  `password` text NOT NULL,
  `max_connections` int(11) DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `discordlogged`
--

CREATE TABLE `discordlogged` (
  `id` int(11) NOT NULL,
  `serverID` text NOT NULL,
  `userID` text NOT NULL,
  `status` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `dns`
--

CREATE TABLE `dns` (
  `id` int(11) NOT NULL,
  `userid` int(255) NOT NULL,
  `domainID` int(11) NOT NULL,
  `cloudflareID` text NOT NULL,
  `created_at` date NOT NULL DEFAULT '1000-01-01'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `domains`
--

CREATE TABLE `domains` (
  `id` int(11) NOT NULL,
  `row_order` int(11) DEFAULT NULL,
  `userid` int(255) NOT NULL,
  `domainName` text NOT NULL,
  `statusMCServer` int(11) DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT '1000-01-01 00:00:00'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `eggs`
--

CREATE TABLE `eggs` (
  `id` int(10) UNSIGNED NOT NULL,
  `uuid` char(36) NOT NULL,
  `nest_id` int(10) UNSIGNED NOT NULL,
  `author` varchar(191) NOT NULL,
  `name` varchar(191) NOT NULL,
  `description` text DEFAULT NULL,
  `thumbnail` varchar(191) DEFAULT NULL,
  `features` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`features`)),
  `docker_images` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`docker_images`)),
  `file_denylist` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`file_denylist`)),
  `update_url` text DEFAULT NULL,
  `config_files` text DEFAULT NULL,
  `config_startup` text DEFAULT NULL,
  `config_logs` text DEFAULT NULL,
  `config_stop` varchar(191) DEFAULT NULL,
  `config_from` int(10) UNSIGNED DEFAULT NULL,
  `startup` text DEFAULT NULL,
  `script_container` varchar(191) NOT NULL DEFAULT 'alpine:3.4',
  `copy_script_from` int(10) UNSIGNED DEFAULT NULL,
  `script_entry` varchar(191) NOT NULL DEFAULT 'ash',
  `script_is_privileged` tinyint(1) NOT NULL DEFAULT 1,
  `script_install` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Tablo döküm verisi `eggs`
--

INSERT INTO `eggs` (`id`, `uuid`, `nest_id`, `author`, `name`, `description`, `thumbnail`, `features`, `docker_images`, `file_denylist`, `update_url`, `config_files`, `config_startup`, `config_logs`, `config_stop`, `config_from`, `startup`, `script_container`, `copy_script_from`, `script_entry`, `script_is_privileged`, `script_install`, `created_at`, `updated_at`) VALUES
(1, '9e018037-28bc-4ba6-903c-bd715fb476cb', 1, '', 'Bungeecord', 'Bungeecord', 'https://www.zonely.gen.tr/assets/img/bungeecord.png', '[\"eula\",\"java_version\",\"pid_limit\"]', '[\"ghcr.io\\/pterodactyl\\/yolks:java_8\",\"ghcr.io\\/pterodactyl\\/yolks:java_11\",\"ghcr.io\\/pterodactyl\\/yolks:java_16\",\"ghcr.io\\/pterodactyl\\/yolks:java_17\"]', '[]', NULL, '{\r\n    \"config.yml\": {\r\n        \"parser\": \"yaml\",\r\n        \"find\": {\r\n            \"listeners[0].query_port\": \"{{server.build.default.port}}\",\r\n            \"listeners[0].host\": \"0.0.0.0:{{server.build.default.port}}\",\r\n            \"servers.*.address\": {\r\n                \"regex:^(127\\\\.0\\\\.0\\\\.1|localhost)(:\\\\d{1,5})?$\": \"{{config.docker.interface}}$2\"\r\n            }\r\n        }\r\n    }\r\n}', '{\r\n    \"done\": \"Listening on \"\r\n}', '{}', 'end', NULL, 'java -Xms128M -Xmx{{SERVER_MEMORY}}M -jar {{SERVER_JARFILE}}', 'ghcr.io/pterodactyl/installers:alpine', NULL, 'ash', 1, '#!/bin/ash\r\n# Bungeecord Installation Script\r\n#\r\n# Server Files: /mnt/server\r\n\r\ncd /mnt/server\r\n\r\nif [ -z \"${BUNGEE_VERSION}\" ] || [ \"${BUNGEE_VERSION}\" == \"latest\" ]; then\r\n    BUNGEE_VERSION=\"lastStableBuild\"\r\nfi\r\n\r\ncurl -o ${SERVER_JARFILE} https://ci.md-5.net/job/BungeeCord/${BUNGEE_VERSION}/artifact/bootstrap/target/BungeeCord.jar', '2022-06-05 08:54:34', '2023-01-07 10:24:40'),
(6, '0d0c5f53-199a-46b6-a742-8e69146bfcbe', 2, 'dev@shepper.fr', 'Ark: Survival Evolved', 'As a man or woman stranded, naked, freezing, and starving on the unforgiving shores of a mysterious island called ARK, use your skill and cunning to kill or tame and ride the plethora of leviathan dinosaurs and other primeval creatures roaming the land. Hunt, harvest resources, craft items, grow crops, research technologies, and build shelters to withstand the elements and store valuables, all while teaming up with (or preying upon) hundreds of other players to survive, dominate... and escape! — Gamepedia: ARK', NULL, '[\"steam_disk_space\"]', '[\"quay.io\\/parkervcp\\/pterodactyl-images:debian_source\"]', '[]', NULL, '{}', '{\r\n    \"done\": \"Waiting commands for 127.0.0.1:\"\r\n}', '{}', '^C', NULL, 'rmv() { echo -e \"stopping server\"; rcon -t rcon -a 127.0.0.1:${RCON_PORT} -p ${ARK_ADMIN_PASSWORD} -c saveworld && rcon -a 127.0.0.1:${RCON_PORT} -p ${ARK_ADMIN_PASSWORD} -c DoExit; }; trap rmv 15; cd ShooterGame/Binaries/Linux && ./ShooterGameServer {{SERVER_MAP}}?listen?SessionName=\"{{SESSION_NAME}}\"?ServerPassword={{ARK_PASSWORD}}?ServerAdminPassword={{ARK_ADMIN_PASSWORD}}?Port={{SERVER_PORT}}?RCONPort={{RCON_PORT}}?QueryPort={{QUERY_PORT}}?RCONEnabled=True$( [ \"$BATTLE_EYE\" == \"1\" ] || printf %s \' -NoBattlEye\' ) -server {{ARGS}} -log & until echo \"waiting for rcon connection...\"; rcon -t rcon -a 127.0.0.1:${RCON_PORT} -p ${ARK_ADMIN_PASSWORD}; do sleep 5; done', 'ghcr.io/pterodactyl/installers:debian', NULL, 'bash', 1, '#!/bin/bash\r\n# steamcmd Base Installation Script\r\n#\r\n# Server Files: /mnt/server\r\n# Image to install with is \'ubuntu:18.04\'\r\n\r\n## just in case someone removed the defaults.\r\nif [ \"${STEAM_USER}\" == \"\" ]; then\r\n    STEAM_USER=anonymous\r\n    STEAM_PASS=\"\"\r\n    STEAM_AUTH=\"\"\r\nfi\r\n\r\n## download and install steamcmd\r\ncd /tmp\r\nmkdir -p /mnt/server/steamcmd\r\ncurl -sSL -o steamcmd.tar.gz https://steamcdn-a.akamaihd.net/client/installer/steamcmd_linux.tar.gz\r\ntar -xzvf steamcmd.tar.gz -C /mnt/server/steamcmd\r\n\r\nmkdir -p /mnt/server/Engine/Binaries/ThirdParty/SteamCMD/Linux\r\ntar -xzvf steamcmd.tar.gz -C /mnt/server/Engine/Binaries/ThirdParty/SteamCMD/Linux\r\nmkdir -p /mnt/server/steamapps # Fix steamcmd disk write error when this folder is missing\r\ncd /mnt/server/steamcmd\r\n\r\n# SteamCMD fails otherwise for some reason, even running as root.\r\n# This is changed at the end of the install process anyways.\r\nchown -R root:root /mnt\r\nexport HOME=/mnt/server\r\n\r\n## install game using steamcmd\r\n./steamcmd.sh +force_install_dir /mnt/server +login ${STEAM_USER} ${STEAM_PASS} ${STEAM_AUTH} +app_update ${SRCDS_APPID} ${EXTRA_FLAGS} +quit ## other flags may be needed depending on install. looking at you cs 1.6\r\n\r\n## set up 32 bit libraries\r\nmkdir -p /mnt/server/.steam/sdk32\r\ncp -v linux32/steamclient.so ../.steam/sdk32/steamclient.so\r\n\r\n## set up 64 bit libraries\r\nmkdir -p /mnt/server/.steam/sdk64\r\ncp -v linux64/steamclient.so ../.steam/sdk64/steamclient.so\r\n\r\n## create a symbolic link for loading mods\r\ncd /mnt/server/Engine/Binaries/ThirdParty/SteamCMD/Linux\r\nln -sf ../../../../../Steam/steamapps steamapps\r\ncd /mnt/server', '2022-06-05 08:54:34', '2022-06-05 08:54:34'),
(7, '99416add-22e6-4f0e-a50b-001c31e638fb', 2, 'support@pterodactyl.io', 'Counter-Strike: Global Offensive', 'Counter-Strike: Global Offensive is a multiplayer first-person shooter video game developed by Hidden Path Entertainment and Valve Corporation.', NULL, '[\"gsl_token\",\"steam_disk_space\"]', '[\"ghcr.io\\/pterodactyl\\/games:source\"]', '[]', NULL, '{}', '{\r\n    \"done\": \"Connection to Steam servers successful\"\r\n}', '{}', 'quit', NULL, './srcds_run -game csgo -console -port {{SERVER_PORT}} +ip 0.0.0.0 +map {{SRCDS_MAP}} -strictportbind -norestart +sv_setsteamaccount {{STEAM_ACC}}', 'ghcr.io/pterodactyl/installers:debian', NULL, 'bash', 1, '#!/bin/bash\r\n# steamcmd Base Installation Script\r\n#\r\n# Server Files: /mnt/server\r\n\r\n## just in case someone removed the defaults.\r\nif [ \"${STEAM_USER}\" == \"\" ]; then\r\n    STEAM_USER=anonymous\r\n    STEAM_PASS=\"\"\r\n    STEAM_AUTH=\"\"\r\nfi\r\n\r\n## download and install steamcmd\r\ncd /tmp\r\nmkdir -p /mnt/server/steamcmd\r\ncurl -sSL -o steamcmd.tar.gz https://steamcdn-a.akamaihd.net/client/installer/steamcmd_linux.tar.gz\r\ntar -xzvf steamcmd.tar.gz -C /mnt/server/steamcmd\r\nmkdir -p /mnt/server/steamapps # Fix steamcmd disk write error when this folder is missing\r\ncd /mnt/server/steamcmd\r\n\r\n# SteamCMD fails otherwise for some reason, even running as root.\r\n# This is changed at the end of the install process anyways.\r\nchown -R root:root /mnt\r\nexport HOME=/mnt/server\r\n\r\n## install game using steamcmd\r\n./steamcmd.sh +force_install_dir /mnt/server +login ${STEAM_USER} ${STEAM_PASS} ${STEAM_AUTH} +app_update ${SRCDS_APPID} ${EXTRA_FLAGS} +quit ## other flags may be needed depending on install. looking at you cs 1.6\r\n\r\n## set up 32 bit libraries\r\nmkdir -p /mnt/server/.steam/sdk32\r\ncp -v linux32/steamclient.so ../.steam/sdk32/steamclient.so\r\n\r\n## set up 64 bit libraries\r\nmkdir -p /mnt/server/.steam/sdk64\r\ncp -v linux64/steamclient.so ../.steam/sdk64/steamclient.so', '2022-06-05 08:54:34', '2022-06-05 08:54:34'),
(8, 'af7c473a-5162-4d71-b51b-0986f5a7a34d', 2, 'support@pterodactyl.io', 'Custom Source Engine Game', 'This option allows modifying the startup arguments and other details to run a custom SRCDS based game on the panel.', NULL, '[\"steam_disk_space\"]', '[\"ghcr.io\\/pterodactyl\\/games:source\"]', '[]', NULL, '{}', '{\r\n    \"done\": \"gameserver Steam ID\"\r\n}', '{}', 'quit', NULL, './srcds_run -game {{SRCDS_GAME}} -console -port {{SERVER_PORT}} +map {{SRCDS_MAP}} +ip 0.0.0.0 -strictportbind -norestart', 'ghcr.io/pterodactyl/installers:debian', NULL, 'bash', 1, '#!/bin/bash\r\n# steamcmd Base Installation Script\r\n#\r\n# Server Files: /mnt/server\r\n\r\n##\r\n#\r\n# Variables\r\n# STEAM_USER, STEAM_PASS, STEAM_AUTH - Steam user setup. If a user has 2fa enabled it will most likely fail due to timeout. Leave blank for anon install.\r\n# WINDOWS_INSTALL - if it\'s a windows server you want to install set to 1\r\n# SRCDS_APPID - steam app id ffound here - https://developer.valvesoftware.com/wiki/Dedicated_Servers_List\r\n# EXTRA_FLAGS - when a server has extra glas for things like beta installs or updates.\r\n#\r\n##\r\n\r\n\r\n## just in case someone removed the defaults.\r\nif [ \"${STEAM_USER}\" == \"\" ]; then\r\n    echo -e \"steam user is not set.\\n\"\r\n    echo -e \"Using anonymous user.\\n\"\r\n    STEAM_USER=anonymous\r\n    STEAM_PASS=\"\"\r\n    STEAM_AUTH=\"\"\r\nelse\r\n    echo -e \"user set to ${STEAM_USER}\"\r\nfi\r\n\r\n## download and install steamcmd\r\ncd /tmp\r\nmkdir -p /mnt/server/steamcmd\r\ncurl -sSL -o steamcmd.tar.gz https://steamcdn-a.akamaihd.net/client/installer/steamcmd_linux.tar.gz\r\ntar -xzvf steamcmd.tar.gz -C /mnt/server/steamcmd\r\nmkdir -p /mnt/server/steamapps # Fix steamcmd disk write error when this folder is missing\r\ncd /mnt/server/steamcmd\r\n\r\n# SteamCMD fails otherwise for some reason, even running as root.\r\n# This is changed at the end of the install process anyways.\r\nchown -R root:root /mnt\r\nexport HOME=/mnt/server\r\n\r\n## install game using steamcmd\r\n./steamcmd.sh +force_install_dir /mnt/server +login ${STEAM_USER} ${STEAM_PASS} ${STEAM_AUTH} $( [[ \"${WINDOWS_INSTALL}\" == \"1\" ]] && printf %s \'+@sSteamCmdForcePlatformType windows\' ) +app_update ${SRCDS_APPID} ${EXTRA_FLAGS} validate +quit ## other flags may be needed depending on install. looking at you cs 1.6\r\n\r\n## set up 32 bit libraries\r\nmkdir -p /mnt/server/.steam/sdk32\r\ncp -v linux32/steamclient.so ../.steam/sdk32/steamclient.so\r\n\r\n## set up 64 bit libraries\r\nmkdir -p /mnt/server/.steam/sdk64\r\ncp -v linux64/steamclient.so ../.steam/sdk64/steamclient.so', '2022-06-05 08:54:34', '2022-06-05 08:54:34'),
(9, 'b1717a2e-2396-421c-95bc-093cf394e51e', 2, 'support@pterodactyl.io', 'Garrys Mod', 'Garrys Mod, is a sandbox physics game created by Garry Newman, and developed by his company, Facepunch Studios.', NULL, '[\"gsl_token\",\"steam_disk_space\"]', '[\"ghcr.io\\/pterodactyl\\/games:source\"]', '[]', NULL, '{}', '{\r\n    \"done\": \"gameserver Steam ID\"\r\n}', '{}', 'quit', NULL, './srcds_run -game garrysmod -console -port {{SERVER_PORT}} +ip 0.0.0.0 +host_workshop_collection {{WORKSHOP_ID}} +map {{SRCDS_MAP}} +gamemode {{GAMEMODE}} -strictportbind -norestart +sv_setsteamaccount {{STEAM_ACC}} +maxplayers {{MAX_PLAYERS}}  -tickrate {{TICKRATE}}  $( [ \"$LUA_REFRESH\" == \"1\" ] || printf %s \'-disableluarefresh\' )', 'ghcr.io/pterodactyl/installers:debian', NULL, 'bash', 1, '#!/bin/bash\r\n# steamcmd Base Installation Script\r\n#\r\n# Server Files: /mnt/server\r\n\r\n## just in case someone removed the defaults.\r\nif [ \"${STEAM_USER}\" == \"\" ]; then\r\n    echo -e \"steam user is not set.\\n\"\r\n    echo -e \"Using anonymous user.\\n\"\r\n    STEAM_USER=anonymous\r\n    STEAM_PASS=\"\"\r\n    STEAM_AUTH=\"\"\r\nelse\r\n    echo -e \"user set to ${STEAM_USER}\"\r\nfi\r\n\r\n## download and install steamcmd\r\ncd /tmp\r\nmkdir -p /mnt/server/steamcmd\r\ncurl -sSL -o steamcmd.tar.gz https://steamcdn-a.akamaihd.net/client/installer/steamcmd_linux.tar.gz\r\ntar -xzvf steamcmd.tar.gz -C /mnt/server/steamcmd\r\nmkdir -p /mnt/server/steamapps # Fix steamcmd disk write error when this folder is missing\r\ncd /mnt/server/steamcmd\r\n\r\n# SteamCMD fails otherwise for some reason, even running as root.\r\n# This is changed at the end of the install process anyways.\r\nchown -R root:root /mnt\r\nexport HOME=/mnt/server\r\n\r\n## install game using steamcmd\r\n./steamcmd.sh +force_install_dir /mnt/server +login ${STEAM_USER} ${STEAM_PASS} ${STEAM_AUTH} $( [[ \"${WINDOWS_INSTALL}\" == \"1\" ]] && printf %s \'+@sSteamCmdForcePlatformType windows\' ) +app_update ${SRCDS_APPID} ${EXTRA_FLAGS} validate +quit ## other flags may be needed depending on install. looking at you cs 1.6\r\n\r\n## set up 32 bit libraries\r\nmkdir -p /mnt/server/.steam/sdk32\r\ncp -v linux32/steamclient.so ../.steam/sdk32/steamclient.so\r\n\r\n## set up 64 bit libraries\r\nmkdir -p /mnt/server/.steam/sdk64\r\ncp -v linux64/steamclient.so ../.steam/sdk64/steamclient.so\r\n\r\n# Creating needed default files for the game\r\ncd /mnt/server/garrysmod/lua/autorun/server\r\necho \'\r\n-- Docs: https://wiki.garrysmod.com/page/resource/AddWorkshop\r\n-- Place the ID of the workshop addon you want to be downloaded to people who join your server, not the collection ID\r\n-- Use https://beta.configcreator.com/create/gmod/resources.lua to easily create a list based on your collection ID\r\n\r\nresource.AddWorkshop( \"\" )\r\n\' > workshop.lua\r\n\r\ncd /mnt/server/garrysmod/cfg\r\necho \'\r\n// Please do not set RCon in here, use the startup parameters.\r\n\r\nhostname		\"New Gmod Server\"\r\nsv_password		\"\"\r\nsv_loadingurl   \"\"\r\nsv_downloadurl  \"\"\r\n\r\n// Steam Server List Settings\r\n// sv_location \"eu\"\r\nsv_region \"255\"\r\nsv_lan \"0\"\r\nsv_max_queries_sec_global \"30000\"\r\nsv_max_queries_window \"45\"\r\nsv_max_queries_sec \"5\"\r\n\r\n// Server Limits\r\nsbox_maxprops		100\r\nsbox_maxragdolls	5\r\nsbox_maxnpcs		10\r\nsbox_maxballoons	10\r\nsbox_maxeffects		10\r\nsbox_maxdynamite	10\r\nsbox_maxlamps		10\r\nsbox_maxthrusters	10\r\nsbox_maxwheels		10\r\nsbox_maxhoverballs	10\r\nsbox_maxvehicles	20\r\nsbox_maxbuttons		10\r\nsbox_maxsents		20\r\nsbox_maxemitters	5\r\nsbox_godmode		0\r\nsbox_noclip		    0\r\n\r\n// Network Settings - Please keep these set to default.\r\n\r\nsv_minrate		75000\r\nsv_maxrate		0\r\ngmod_physiterations	2\r\nnet_splitpacket_maxrate	45000\r\ndecalfrequency		12 \r\n\r\n// Execute Ban Files - Please do not edit\r\nexec banned_ip.cfg \r\nexec banned_user.cfg \r\n\r\n// Add custom lines under here\r\n\' > server.cfg', '2022-06-05 08:54:34', '2022-06-05 08:54:34'),
(10, '66075db6-3f10-4d23-9fcb-ebf47129b625', 2, 'support@pterodactyl.io', 'Insurgency', 'Take to the streets for intense close quarters combat, where a team\'s survival depends upon securing crucial strongholds and destroying enemy supply in this multiplayer and cooperative Source Engine based experience.', NULL, '[\"steam_disk_space\"]', '[\"ghcr.io\\/pterodactyl\\/games:source\"]', '[]', NULL, '{}', '{\r\n    \"done\": \"gameserver Steam ID\"\r\n}', '{}', 'quit', NULL, './srcds_run -game insurgency -console -port {{SERVER_PORT}} +map {{SRCDS_MAP}} +ip 0.0.0.0 -strictportbind -norestart', 'ghcr.io/pterodactyl/installers:debian', NULL, 'bash', 1, '#!/bin/bash\r\n# steamcmd Base Installation Script\r\n#\r\n# Server Files: /mnt/server\r\n\r\n## download and install steamcmd\r\ncd /tmp\r\nmkdir -p /mnt/server/steamcmd\r\ncurl -sSL -o steamcmd.tar.gz https://steamcdn-a.akamaihd.net/client/installer/steamcmd_linux.tar.gz\r\ntar -xzvf steamcmd.tar.gz -C /mnt/server/steamcmd\r\ncd /mnt/server/steamcmd\r\n\r\n# SteamCMD fails otherwise for some reason, even running as root.\r\n# This is changed at the end of the install process anyways.\r\nchown -R root:root /mnt\r\nexport HOME=/mnt/server\r\n\r\n## install game using steamcmd\r\n./steamcmd.sh +force_install_dir /mnt/server +login anonymous +app_update ${SRCDS_APPID} ${EXTRA_FLAGS} +quit\r\n\r\n## set up 32 bit libraries\r\nmkdir -p /mnt/server/.steam/sdk32\r\ncp -v linux32/steamclient.so ../.steam/sdk32/steamclient.so\r\n\r\n## set up 64 bit libraries\r\nmkdir -p /mnt/server/.steam/sdk64\r\ncp -v linux64/steamclient.so ../.steam/sdk64/steamclient.so', '2022-06-05 08:54:34', '2022-06-05 08:54:34'),
(11, '0ecc5976-e142-4389-8f13-715c369c26cf', 2, 'support@pterodactyl.io', 'Team Fortress 2', 'Team Fortress 2 is a team-based first-person shooter multiplayer video game developed and published by Valve Corporation. It is the sequel to the 1996 mod Team Fortress for Quake and its 1999 remake.', NULL, '[\"steam_disk_space\"]', '[\"ghcr.io\\/pterodactyl\\/games:source\"]', '[]', NULL, '{}', '{\r\n    \"done\": \"gameserver Steam ID\"\r\n}', '{}', 'quit', NULL, './srcds_run -game tf -console -port {{SERVER_PORT}} +map {{SRCDS_MAP}} +ip 0.0.0.0 -strictportbind -norestart', 'ghcr.io/pterodactyl/installers:debian', NULL, 'bash', 1, '#!/bin/bash\r\n# steamcmd Base Installation Script\r\n#\r\n# Server Files: /mnt/server\r\n# Image to install with is \'debian:buster-slim\'\r\n\r\n##\r\n#\r\n# Variables\r\n# STEAM_USER, STEAM_PASS, STEAM_AUTH - Steam user setup. If a user has 2fa enabled it will most likely fail due to timeout. Leave blank for anon install.\r\n# WINDOWS_INSTALL - if it\'s a windows server you want to install set to 1\r\n# SRCDS_APPID - steam app id ffound here - https://developer.valvesoftware.com/wiki/Dedicated_Servers_List\r\n# EXTRA_FLAGS - when a server has extra glas for things like beta installs or updates.\r\n#\r\n##\r\n\r\n## just in case someone removed the defaults.\r\nif [ \"${STEAM_USER}\" == \"\" ]; then\r\n    echo -e \"steam user is not set.\\n\"\r\n    echo -e \"Using anonymous user.\\n\"\r\n    STEAM_USER=anonymous\r\n    STEAM_PASS=\"\"\r\n    STEAM_AUTH=\"\"\r\nelse\r\n    echo -e \"user set to ${STEAM_USER}\"\r\nfi\r\n\r\n## download and install steamcmd\r\ncd /tmp\r\nmkdir -p /mnt/server/steamcmd\r\ncurl -sSL -o steamcmd.tar.gz https://steamcdn-a.akamaihd.net/client/installer/steamcmd_linux.tar.gz\r\ntar -xzvf steamcmd.tar.gz -C /mnt/server/steamcmd\r\nmkdir -p /mnt/server/steamapps # Fix steamcmd disk write error when this folder is missing\r\ncd /mnt/server/steamcmd\r\n\r\n# SteamCMD fails otherwise for some reason, even running as root.\r\n# This is changed at the end of the install process anyways.\r\nchown -R root:root /mnt\r\nexport HOME=/mnt/server\r\n\r\n## install game using steamcmd\r\n./steamcmd.sh +force_install_dir /mnt/server +login ${STEAM_USER} ${STEAM_PASS} ${STEAM_AUTH} $( [[ \"${WINDOWS_INSTALL}\" == \"1\" ]] && printf %s \'+@sSteamCmdForcePlatformType windows\' ) +app_update ${SRCDS_APPID} ${EXTRA_FLAGS} validate +quit ## other flags may be needed depending on install. looking at you cs 1.6\r\n\r\n## set up 32 bit libraries\r\nmkdir -p /mnt/server/.steam/sdk32\r\ncp -v linux32/steamclient.so ../.steam/sdk32/steamclient.so\r\n\r\n## set up 64 bit libraries\r\nmkdir -p /mnt/server/.steam/sdk64\r\ncp -v linux64/steamclient.so ../.steam/sdk64/steamclient.so', '2022-06-05 08:54:35', '2022-06-05 08:54:35'),
(12, '10b2b22b-1840-4ef2-b0b9-909d9944cafa', 3, 'support@pterodactyl.io', 'Mumble Server', 'Mumble is an open source, low-latency, high quality voice chat software primarily intended for use while gaming.', NULL, NULL, '[\"ghcr.io\\/pterodactyl\\/yolks:alpine\"]', '[]', NULL, '{\r\n    \"murmur.ini\": {\r\n        \"parser\": \"ini\",\r\n        \"find\": {\r\n            \"logfile\": \"murmur.log\",\r\n            \"port\": \"{{server.build.default.port}}\",\r\n            \"host\": \"0.0.0.0\",\r\n            \"users\": \"{{server.build.env.MAX_USERS}}\"\r\n        }\r\n    }\r\n}', '{\r\n    \"done\": \"Server listening on\"\r\n}', '{\r\n    \"custom\": true,\r\n    \"location\": \"logs/murmur.log\"\r\n}', '^C', NULL, './murmur.x86 -fg', 'ghcr.io/pterodactyl/installers:alpine', NULL, 'ash', 1, '#!/bin/ash\r\n# Mumble Installation Script\r\n#\r\n# Server Files: /mnt/server\r\nGITHUB_PACKAGE=mumble-voip/mumble\r\nMATCH=murmur-static\r\n\r\nif [ ! -d /mnt/server/ ]; then\r\n    mkdir /mnt/server/\r\nfi\r\n\r\ncd /mnt/server\r\n\r\nif [ -z \"${GITHUB_USER}\" ] && [ -z \"${GITHUB_OAUTH_TOKEN}\" ] ; then\r\n    echo -e \"using anon api call\"\r\nelse\r\n    echo -e \"user and oauth token set\"\r\n    alias curl=\'curl -u ${GITHUB_USER}:${GITHUB_OAUTH_TOKEN} \'\r\nfi\r\n\r\n## get release info and download links\r\nLATEST_JSON=$(curl --silent \"https://api.github.com/repos/${GITHUB_PACKAGE}/releases/latest\")\r\nRELEASES=$(curl --silent \"https://api.github.com/repos/${GITHUB_PACKAGE}/releases\")\r\n\r\nif [ -z \"${VERSION}\" ] || [ \"${VERSION}\" == \"latest\" ]; then\r\n    DOWNLOAD_LINK=$(echo ${LATEST_JSON} | jq .assets | jq -r .[].browser_download_url | grep -m 1 -i ${MATCH})\r\nelse\r\n    VERSION_CHECK=$(echo ${RELEASES} | jq -r --arg VERSION \"${VERSION}\" \'.[] | select(.tag_name==$VERSION) | .tag_name\')\r\n    if [ \"${VERSION}\" == \"${VERSION_CHECK}\" ]; then\r\n        DOWNLOAD_LINK=$(echo ${RELEASES} | jq -r --arg VERSION \"${VERSION}\" \'.[] | select(.tag_name==$VERSION) | .assets[].browser_download_url\' | grep -m 1 -i ${MATCH})\r\n    else\r\n        echo -e \"defaulting to latest release\"\r\n        DOWNLOAD_LINK=$(echo ${LATEST_JSON} | jq .assets | jq -r .[].browser_download_url)\r\n    fi\r\nfi\r\n\r\ncurl -L ${DOWNLOAD_LINK} | tar xjv --strip-components=1', '2022-06-05 08:54:35', '2022-06-05 08:54:35'),
(13, '4663d5c9-7473-45a1-89ed-646efdb42eb9', 3, 'support@pterodactyl.io', 'Teamspeak3 Server', 'VoIP software designed with security in mind, featuring crystal clear voice quality, endless customization options, and scalabilty up to thousands of simultaneous users.', NULL, NULL, '[\"ghcr.io\\/pterodactyl\\/yolks:debian\"]', '[]', NULL, '{}', '{\r\n    \"done\": \"listening on 0.0.0.0:\"\r\n}', '{\r\n    \"custom\": true,\r\n    \"location\": \"logs/ts3.log\"\r\n}', '^C', NULL, './ts3server default_voice_port={{SERVER_PORT}} query_port={{QUERY_PORT}} filetransfer_ip=0.0.0.0 filetransfer_port={{FILE_TRANSFER}} license_accepted=1', 'ghcr.io/pterodactyl/installers:alpine', NULL, 'ash', 1, '#!/bin/ash\r\n# TS3 Installation Script\r\n#\r\n# Server Files: /mnt/server\r\n\r\nif [ -z ${TS_VERSION} ] || [ ${TS_VERSION} == latest ]; then\r\n    TS_VERSION=$(curl -sSL https://teamspeak.com/versions/server.json | jq -r \'.linux.x86_64.version\')\r\nfi\r\n\r\ncd /mnt/server\r\n\r\necho -e \"getting files from http://files.teamspeak-services.com/releases/server/${TS_VERSION}/teamspeak3-server_linux_amd64-${TS_VERSION}.tar.bz2\" \r\ncurl -L http://files.teamspeak-services.com/releases/server/${TS_VERSION}/teamspeak3-server_linux_amd64-${TS_VERSION}.tar.bz2 | tar -xvj --strip-components=1', '2022-06-05 08:54:35', '2022-06-05 08:54:35'),
(14, '11068c79-ce46-4bdd-8ba5-055870914bf7', 4, 'support@pterodactyl.io', 'Rust', 'The only aim in Rust is to survive. To do this you will need to overcome struggles such as hunger, thirst and cold. Build a fire. Build a shelter. Kill animals for meat. Protect yourself from other players, and kill them for meat. Create alliances with other players and form a town. Do whatever it takes to survive.', NULL, '[\"steam_disk_space\"]', '[\"quay.io\\/pterodactyl\\/core:rust\"]', '[]', NULL, '{}', '{\r\n    \"done\": \"Server startup complete\"\r\n}', '{}', 'quit', NULL, './RustDedicated -batchmode +server.port {{SERVER_PORT}} +server.identity \"rust\" +rcon.port {{RCON_PORT}} +rcon.web true +server.hostname \\\"{{HOSTNAME}}\\\" +server.level \\\"{{LEVEL}}\\\" +server.description \\\"{{DESCRIPTION}}\\\" +server.url \\\"{{SERVER_URL}}\\\" +server.headerimage \\\"{{SERVER_IMG}}\\\" +server.logoimage \\\"{{SERVER_LOGO}}\\\" +server.maxplayers {{MAX_PLAYERS}} +rcon.password \\\"{{RCON_PASS}}\\\" +server.saveinterval {{SAVEINTERVAL}} +app.port {{APP_PORT}}  $( [ -z ${MAP_URL} ] && printf %s \"+server.worldsize \\\"{{WORLD_SIZE}}\\\" +server.seed \\\"{{WORLD_SEED}}\\\"\" || printf %s \"+server.levelurl {{MAP_URL}}\" ) {{ADDITIONAL_ARGS}}', 'ghcr.io/pterodactyl/installers:debian', NULL, 'bash', 1, '#!/bin/bash\r\n# steamcmd Base Installation Script\r\n#\r\n# Server Files: /mnt/server\r\n\r\nSRCDS_APPID=258550\r\n\r\n## just in case someone removed the defaults.\r\nif [ \"${STEAM_USER}\" == \"\" ]; then\r\n    echo -e \"steam user is not set.\\n\"\r\n    echo -e \"Using anonymous user.\\n\"\r\n    STEAM_USER=anonymous\r\n    STEAM_PASS=\"\"\r\n    STEAM_AUTH=\"\"\r\nelse\r\n    echo -e \"user set to ${STEAM_USER}\"\r\nfi\r\n\r\n## download and install steamcmd\r\ncd /tmp\r\nmkdir -p /mnt/server/steamcmd\r\ncurl -sSL -o steamcmd.tar.gz https://steamcdn-a.akamaihd.net/client/installer/steamcmd_linux.tar.gz\r\ntar -xzvf steamcmd.tar.gz -C /mnt/server/steamcmd\r\nmkdir -p /mnt/server/steamapps # Fix steamcmd disk write error when this folder is missing\r\ncd /mnt/server/steamcmd\r\n\r\n# SteamCMD fails otherwise for some reason, even running as root.\r\n# This is changed at the end of the install process anyways.\r\nchown -R root:root /mnt\r\nexport HOME=/mnt/server\r\n\r\n## install game using steamcmd\r\n./steamcmd.sh +force_install_dir /mnt/server +login ${STEAM_USER} ${STEAM_PASS} ${STEAM_AUTH} +app_update ${SRCDS_APPID} ${EXTRA_FLAGS} validate +quit ## other flags may be needed depending on install. looking at you cs 1.6\r\n\r\n## set up 32 bit libraries\r\nmkdir -p /mnt/server/.steam/sdk32\r\ncp -v linux32/steamclient.so ../.steam/sdk32/steamclient.so\r\n\r\n## set up 64 bit libraries\r\nmkdir -p /mnt/server/.steam/sdk64\r\ncp -v linux64/steamclient.so ../.steam/sdk64/steamclient.so', '2022-06-05 08:54:35', '2022-06-05 08:54:35'),
(15, '7a3af548-5f7f-4d50-a7c2-0af0d00a06d1', 5, 'parker@parkervcp.com', 'discord.js generic', 'a generic discord js bot egg\r\n\r\nThis will clone a git repo for a bot. it defaults to master if no branch is specified.\r\n\r\nInstalls the node_modules on install. If you set user_upload then I assume you know what you are doing.', NULL, NULL, '[\"ghcr.io\\/parkervcp\\/yolks:nodejs_18\",\"ghcr.io\\/parkervcp\\/yolks:nodejs_17\",\"ghcr.io\\/parkervcp\\/yolks:nodejs_16\",\"ghcr.io\\/parkervcp\\/yolks:nodejs_15\",\"ghcr.io\\/parkervcp\\/yolks:nodejs_14\",\"ghcr.io\\/parkervcp\\/yolks:nodejs_12\"]', '[]', NULL, '{}', '{\r\n    \"done\": \"change this part\"\r\n}', '{}', '^^C', NULL, 'if [[ -d .git ]] && [[ {{AUTO_UPDATE}} == \"1\" ]]; then git pull; fi; if [[ ! -z ${NODE_PACKAGES} ]]; then /usr/local/bin/npm install ${NODE_PACKAGES}; fi; if [[ ! -z ${UNNODE_PACKAGES} ]]; then /usr/local/bin/npm uninstall ${UNNODE_PACKAGES}; fi; if [ -f /home/container/package.json ]; then /usr/local/bin/npm install; fi; /usr/local/bin/node /home/container/{{BOT_JS_FILE}}', 'node:14-buster-slim', NULL, 'bash', 1, '#!/bin/bash\r\n# NodeJS Bot Installation Script\r\n#\r\n# Server Files: /mnt/server\r\napt update\r\napt install -y git curl jq file unzip make gcc g++ python python-dev libtool\r\n\r\nmkdir -p /mnt/server\r\ncd /mnt/server\r\n\r\nif [ \"${USER_UPLOAD}\" == \"true\" ] || [ \"${USER_UPLOAD}\" == \"1\" ]; then\r\n    echo -e \"assuming user knows what they are doing have a good day.\"\r\n    exit 0\r\nfi\r\n\r\n## add git ending if it\'s not on the address\r\nif [[ ${GIT_ADDRESS} != *.git ]]; then\r\n    GIT_ADDRESS=${GIT_ADDRESS}.git\r\nfi\r\n\r\nif [ -z \"${USERNAME}\" ] && [ -z \"${ACCESS_TOKEN}\" ]; then\r\n    echo -e \"using anon api call\"\r\nelse\r\n    GIT_ADDRESS=\"https://${USERNAME}:${ACCESS_TOKEN}@$(echo -e ${GIT_ADDRESS} | cut -d/ -f3-)\"\r\nfi\r\n\r\n## pull git js bot repo\r\nif [ \"$(ls -A /mnt/server)\" ]; then\r\n    echo -e \"/mnt/server directory is not empty.\"\r\n    if [ -d .git ]; then\r\n        echo -e \".git directory exists\"\r\n        if [ -f .git/config ]; then\r\n            echo -e \"loading info from git config\"\r\n            ORIGIN=$(git config --get remote.origin.url)\r\n        else\r\n            echo -e \"files found with no git config\"\r\n            echo -e \"closing out without touching things to not break anything\"\r\n            exit 10\r\n        fi\r\n    fi\r\n\r\n    if [ \"${ORIGIN}\" == \"${GIT_ADDRESS}\" ]; then\r\n        echo \"pulling latest from github\"\r\n        git pull\r\n    fi\r\nelse\r\n    echo -e \"/mnt/server is empty.\\ncloning files into repo\"\r\n    if [ -z ${BRANCH} ]; then\r\n        echo -e \"cloning default branch\"\r\n        git clone ${GIT_ADDRESS} .\r\n    else\r\n        echo -e \"cloning ${BRANCH}\'\"\r\n        git clone --single-branch --branch ${BRANCH} ${GIT_ADDRESS} .\r\n    fi\r\n\r\nfi\r\n\r\necho \"Installing nodejs packages\"\r\nif [[ ! -z ${NODE_PACKAGES} ]]; then\r\n    /usr/local/bin/npm install ${NODE_PACKAGES}\r\nfi\r\n\r\nif [ -f /mnt/server/package.json ]; then\r\n    /usr/local/bin/npm install --production\r\nfi\r\n\r\necho -e \"install complete\"\r\nexit 0', '2022-06-06 06:32:58', '2022-11-06 17:18:49'),
(16, 'e38ee2fb-ad01-41d9-b35e-019441d54102', 1, '', 'Paper 1.8.8', 'Optimizeli 1.8 için ücretsiz fork', 'https://www.zonely.gen.tr/assets/img/paperspigot-1.8.png', '[\"eula\"]', '[\"ghcr.io\\/pterodactyl\\/yolks:java_8\",\"ghcr.io\\/pterodactyl\\/yolks:java_11\",\"ghcr.io\\/pterodactyl\\/yolks:java_16\",\"ghcr.io\\/pterodactyl\\/yolks:java_17\"]', '[]', NULL, '{\r\n    \"server.properties\": {\r\n        \"parser\": \"properties\",\r\n        \"find\": {\r\n            \"server-ip\": \"0.0.0.0\",\r\n            \"server-port\": \"{{server.build.default.port}}\"\r\n        }\r\n    }\r\n}', '{\r\n    \"done\": \")! For help, type \",\r\n    \"userInteraction\": [\r\n        \"Go to eula.txt for more info.\"\r\n    ]\r\n}', '{}', 'stop', NULL, 'java -Xms256M -Xmx$(({{SERVER_MEMORY}} - ({{SERVER_MEMORY}}/10)))M -XX:+UseG1GC -XX:+ParallelRefProcEnabled -XX:MaxGCPauseMillis=200 -XX:+UnlockExperimentalVMOptions -XX:+DisableExplicitGC -XX:G1broadcastsizePercent=30 -XX:G1MaxbroadcastsizePercent=40 -XX:G1HeapRegionSize=8M -XX:G1ReservePercent=20 -XX:G1HeapWastePercent=5 -XX:G1MixedGCCountTarget=4 -XX:InitiatingHeapOccupancyPercent=15 -XX:G1MixedGCLiveThresholdPercent=90 -XX:G1RSetUpdatingPauseTimePercent=5 -XX:SurvivorRatio=32 -XX:+PerfDisableSharedMem -XX:MaxTenuringThreshold=1 -Dusing.aikars.flags=https://mcflags.emc.gs -Daikars.new.flags=true -jar {{SERVER_JARFILE}}', 'ghcr.io/pterodactyl/installers:alpine', NULL, 'ash', 1, 'apt update\r\napt install -y curl jq\r\n\r\ncd /mnt/server\r\ncurl -o server.jar https://papermc.io/api/v2/projects/paper/versions/1.8.8/builds/445/downloads/paper-1.8.8-445.jar\r\n\r\nif [ ! -f server.properties ]; then\r\n    echo -e \"server.properties indiriliyor.\"\r\n    curl -o server.properties https://raw.githubusercontent.com/parkervcp/eggs/master/game_eggs/minecraft/java/server.properties\r\nfi', '2022-06-07 07:27:24', '2023-01-07 10:23:50'),
(17, '86c9481b-3bf6-4484-bab7-070fe425673e', 1, '', 'Paper 1.12.2', 'Optimizeli 1.12 için ücretsiz fork', 'https://www.zonely.gen.tr/assets/img/paperspigot-1.12.png', '[\"eula\"]', '[\"ghcr.io\\/pterodactyl\\/yolks:java_8\",\"ghcr.io\\/pterodactyl\\/yolks:java_11\",\"ghcr.io\\/pterodactyl\\/yolks:java_16\",\"ghcr.io\\/pterodactyl\\/yolks:java_17\"]', '[]', NULL, '{\r\n    \"server.properties\": {\r\n        \"parser\": \"properties\",\r\n        \"find\": {\r\n            \"server-ip\": \"0.0.0.0\",\r\n            \"server-port\": \"{{server.build.default.port}}\"\r\n        }\r\n    }\r\n}', '{\r\n    \"done\": \")! For help, type \",\r\n    \"userInteraction\": [\r\n        \"Go to eula.txt for more info.\"\r\n    ]\r\n}', '{}', 'stop', NULL, 'java -Xms256M -Xmx$(({{SERVER_MEMORY}} - ({{SERVER_MEMORY}}/10)))M -XX:+UseG1GC -XX:+ParallelRefProcEnabled -XX:MaxGCPauseMillis=200 -XX:+UnlockExperimentalVMOptions -XX:+DisableExplicitGC -XX:G1broadcastsizePercent=30 -XX:G1MaxbroadcastsizePercent=40 -XX:G1HeapRegionSize=8M -XX:G1ReservePercent=20 -XX:G1HeapWastePercent=5 -XX:G1MixedGCCountTarget=4 -XX:InitiatingHeapOccupancyPercent=15 -XX:G1MixedGCLiveThresholdPercent=90 -XX:G1RSetUpdatingPauseTimePercent=5 -XX:SurvivorRatio=32 -XX:+PerfDisableSharedMem -XX:MaxTenuringThreshold=1 -Dusing.aikars.flags=https://mcflags.emc.gs -Daikars.new.flags=true -jar {{SERVER_JARFILE}}', 'ghcr.io/pterodactyl/installers:alpine', NULL, 'ash', 1, 'apt update\r\napt install -y curl jq\r\n\r\ncd /mnt/server\r\ncurl -o server.jar https://papermc.io/api/v2/projects/paper/versions/1.12.2/builds/1618/downloads/paper-1.12.2-1618.jar\r\n\r\nif [ ! -f server.properties ]; then\r\n    echo -e \"server.properties indiriliyor.\"\r\n    curl -o server.properties https://raw.githubusercontent.com/parkervcp/eggs/master/game_eggs/minecraft/java/server.properties\r\nfi', '2022-06-07 07:58:28', '2023-01-07 10:22:52'),
(18, 'a67b2f6f-af4e-4e68-a33a-2160466c3618', 1, '', 'Custom', 'Özelleştirilebilir', 'https://www.zonely.gen.tr/assets/img/custom.png', '[\"eula\"]', '[\"ghcr.io\\/pterodactyl\\/yolks:java_8\",\"ghcr.io\\/pterodactyl\\/yolks:java_11\",\"ghcr.io\\/pterodactyl\\/yolks:java_16\",\"ghcr.io\\/pterodactyl\\/yolks:java_17\"]', '[]', NULL, '{\r\n    \"server.properties\": {\r\n        \"parser\": \"properties\",\r\n        \"find\": {\r\n            \"server-ip\": \"0.0.0.0\",\r\n            \"server-port\": \"{{server.build.default.port}}\"\r\n        }\r\n    }\r\n}', '{\r\n    \"done\": \")! For help, type \",\r\n    \"userInteraction\": [\r\n        \"Go to eula.txt for more info.\"\r\n    ]\r\n}', '{}', 'stop', NULL, 'java -Xms256M -Xmx$(({{SERVER_MEMORY}} - ({{SERVER_MEMORY}}/10)))M -XX:+UseG1GC -XX:+ParallelRefProcEnabled -XX:MaxGCPauseMillis=200 -XX:+UnlockExperimentalVMOptions -XX:+DisableExplicitGC -XX:G1broadcastsizePercent=30 -XX:G1MaxbroadcastsizePercent=40 -XX:G1HeapRegionSize=8M -XX:G1ReservePercent=20 -XX:G1HeapWastePercent=5 -XX:G1MixedGCCountTarget=4 -XX:InitiatingHeapOccupancyPercent=15 -XX:G1MixedGCLiveThresholdPercent=90 -XX:G1RSetUpdatingPauseTimePercent=5 -XX:SurvivorRatio=32 -XX:+PerfDisableSharedMem -XX:MaxTenuringThreshold=1 -Dusing.aikars.flags=https://mcflags.emc.gs -Daikars.new.flags=true -jar {{SERVER_JARFILE}}', 'ghcr.io/pterodactyl/installers:alpine', NULL, 'ash', 1, 'apt update\r\napt install -y curl jq\r\n\r\ncd /mnt/server\r\nif [ ! -f server.properties ]; then\r\n    echo -e \"server.properties indiriliyor.\"\r\n    curl -o server.properties https://raw.githubusercontent.com/parkervcp/eggs/master/game_eggs/minecraft/java/server.properties\r\nfi', '2022-06-07 08:05:02', '2023-01-07 10:25:05'),
(19, '93b9a8c4-20cc-41d3-9f64-b532d7100f6b', 6, 'admin@pterodactyl.shop', 'VPS Egg', 'Pterodactyl Egg - VPS Egg', NULL, NULL, '[\"quay.io\\/parkervcp\\/pterodactyl-images:base_debian\"]', '[]', NULL, '{}', '{}', '{}', 'exit', NULL, './dist/proot -0 -r /home/container /bin/bash', 'ghcr.io/pterodactyl/installers:debian', NULL, 'bash', 1, '#!/bin/bash\r\n# Debian Proot Installation Script\r\n#\r\n# Server Files: /mnt/server\r\n\r\napt update\r\napt install curl unzip -y\r\n\r\ncd /mnt/server\r\n\r\ncurl -o ptero-vm.zip https://fatgrizzly.mehost.us/ptero-vm.zip\r\nunzip ptero-vm.zip\r\ntar -xvf root.tar.gz\r\nunzip root.zip\r\nrm main.py main.sh ptero-vm.zip root.sh root.tar.gz root.zip\r\necho \"nameserver 8.8.8.8\" > /mnt/server/etc/resolv.conf', '2022-06-10 13:08:54', '2022-06-10 13:08:54'),
(20, 'cf015907-74c2-4164-a05e-741f82315ae8', 7, 'support@disadmin.me', 'Minecraft Console Client', 'Minecraft Console Client Pterodactyl EGG', NULL, NULL, '[\"bettd\\/ubuntu-mono-ptero\"]', '[]', NULL, '{}', '{\r\n    \"done\": \"Console Client for MC\",\r\n    \"userInteraction\": []\r\n}', '{}', '/exit', NULL, 'mono {{FILENAME}} BasicIO-NoColor', 'alpine:latest', NULL, 'ash', 1, '#!/bin/ash\r\n# MinecraftConsoleClient installation script\r\n#\r\n# Server Files: /mnt/server\r\n\r\napk update\r\napk add curl unzip\r\n\r\ncd /mnt/server\r\ncurl -o MinecraftClient.exe -sSLO https://github.com/MCCTeam/Minecraft-Console-Client/releases/download/20220506-20/MinecraftClient.exe', '2022-06-21 07:59:23', '2022-06-21 10:24:07'),
(24, '38febd1e-33fb-4400-aeeb-3812b10c39b7', 8, 'axel@axelnetwork.tk', 'Wordpress', 'Wordpress Egg running on Nginx', NULL, NULL, '[\"registry.gitlab.com\\/tmunsch\\/pterodactyl-wordpress\"]', '[]', NULL, '{\r\n    \"nginx/conf.d/default.conf\": {\r\n        \"parser\": \"file\",\r\n        \"find\": {\r\n            \"    listen \": \"    listen {{server.build.default.port}};\"\r\n        }\r\n    }\r\n}', '{\r\n    \"done\": \"\",\r\n    \"userInteraction\": []\r\n}', '{\r\n    \"custom\": false,\r\n    \"location\": \"logs/latest.log\"\r\n}', '^C', NULL, '{{STARTUP_CMD}}', 'alpine:latest', NULL, 'ash', 1, '#!/bin/ash\r\n\r\ncd /mnt/server\r\n\r\napk --update add git\r\n\r\ngit clone https://gitlab.com/tmunsch/pterodactyl-wordpress ./temp\r\n\r\ncp -r ./temp/nginx /mnt/server/\r\ncp -r ./temp/php-fpm /mnt/server/\r\ncp -r ./temp/webroot /mnt/server/\r\ncp ./temp/start.sh /mnt/server/\r\n\r\nrm /mnt/server/webroot/index.php\r\ncp -a /mnt/server/wordpress/. /mnt/server/webroot/\r\nrm -rf /mnt/server/wordpress/\r\n\r\nchmod +x /mnt/server/start.sh\r\n\r\nrm -rf ./temp\r\n\r\ncd /mnt/server/webroot/\r\nwget http://wordpress.org/latest.tar.gz\r\ntar xfz latest.tar.gz\r\nmv wordpress/* ./\r\nrmdir ./wordpress/\r\nrm -f latest.tar.gz\r\nchmod -R 755 /var/lib/nginx/logs', '2022-06-30 20:18:25', '2022-06-30 20:24:19'),
(25, 'b8958b7c-0fbc-4c86-bb75-77d47d96e1cd', 6, 'doge@chiragdev.xyz', 'Multi-egg', 'A multi egg by chirag350.', NULL, NULL, '[\"quay.io\\/chirag350\\/multi-egg\"]', '[]', NULL, '{}', '{\r\n    \"done\": \")! For help, type \",\r\n    \"userInteraction\": [\r\n        \"Go to eula.txt for more info.\"\r\n    ]\r\n}', '{}', 'stop', NULL, './t.sh', 'debian:buster-slim', NULL, 'bash', 1, '#!/bin/bash\r\necho \"Hello\"', '2022-08-04 17:16:41', '2022-08-04 17:16:41'),
(26, '5bdce37f-489b-4bc7-912f-427ffff3e7a3', 6, 'samcothepug@gmail.com', 'VPS - Egg', 'Run an Ubuntu VPS in pterodactyl!', NULL, NULL, '[\"quay.io\\/samcothepug0\\/vps-egg\"]', '[]', NULL, '{\r\n    \"vps.config\": {\r\n        \"parser\": \"properties\",\r\n        \"find\": {\r\n            \"internalip\": \"0.0.0.0\",\r\n            \"port\": \"{{server.build.default.port}}\"\r\n        }\r\n    }\r\n}', '{\r\n    \"done\": \")! Welcome \",\r\n    \"userInteraction\": [\r\n        \"Go to eula.txt for more info.\"\r\n    ]\r\n}', '{}', 'stop', NULL, '#!/bin/bash\r\nsleep 2\r\n\r\ncd /home/container\r\nMODIFIED_STARTUP=`eval echo $(echo ${STARTUP} | sed -e \'s/{{/${/g\' -e \'s/}}/}/g\')`\r\n\r\n# Make internal Docker IP address available to processes.\r\nexport INTERNAL_IP=`ip route get 1 | awk \'{print $NF;exit}\'`\r\nrm start.sh\r\ncurl -Lo ./start.sh https://gitlab.com/samcozza03/pterodactyl-vps-egg/raw/main/start.sh\r\nchmod +x ./start.sh\r\n# Run the Server\r\nbash ./start.sh', 'debian:10.1-slim', NULL, 'bash', 1, 'echo \"started\"\r\ndocmd() {\r\n    read -p \"user@MyVPS:~ \" CMD\r\n    eval \"$CMD\"\r\n    echo \"user@MyVPS:~ \"\r\n    docmd2\r\n}\r\ndocmd2() {\r\n    read -p \"user@MyVPS:~ \" CMD2\r\n    eval \"$CMD2\"\r\n    echo \"user@MyVPS:~ \"\r\n    docmd\r\n}\r\ndocmd', '2022-08-04 17:39:51', '2022-08-04 17:41:13'),
(27, '8134c685-a8d3-4161-99f9-170f92ff2588', 6, 'admin@pterodactyl.shop', 'VPS Eggoaa', 'Pterodactyl Egg - VPS Egg', NULL, NULL, '[\"quay.io\\/parkervcp\\/pterodactyl-images:base_debian\"]', '[]', NULL, '{}', '{}', '{}', 'exit', NULL, './dist/proot -0 -r /home/container /bin/bash', 'ghcr.io/pterodactyl/installers:debian', NULL, 'bash', 1, '#!/bin/bash\r\n# Debian Proot Installation Script\r\n#\r\n# Server Files: /mnt/server\r\n\r\napt update\r\napt install curl unzip -y\r\n\r\ncd /mnt/server\r\n\r\ncurl -o Ptero-vm-main.zip https://zonely.gen.tr/autovm/Ptero-vm-main.zip\r\nunzip Ptero-vm-main.zip\r\ntar -xvf root.tar.gz\r\nunzip root.zip\r\nrm main.py main.sh ptero-vm.zip root.sh root.tar.gz root.zip\r\necho \"nameserver 8.8.8.8\" > /mnt/server/etc/resolv.conf', '2022-08-04 17:43:34', '2022-08-04 17:49:44'),
(28, '129d9b80-7e33-464d-902e-a519b8af9042', 6, 'pterodactylmarket@kitten.systems', 'Debian Proot3', 'Debian Proot. Source based off https://github.com/afnan007a/Ptero-vm', NULL, NULL, '[\"ghcr.io\\/pterodactyl\\/yolks:debian\"]', '[]', NULL, '{}', '{}', '{}', 'exit', NULL, 'bash install.sh', 'ghcr.io/pterodactyl/installers:debian', NULL, 'bash', 1, '#!/bin/bash\r\n# hello\r\ncd /mnt/server\r\ncurl https://cdn2.mythicalkitten.com/pterodactylmarket/ptero-vm/install.sh -o install.sh\r\n\r\necho \"meow\"', '2022-08-04 18:00:43', '2022-08-04 18:00:52'),
(29, '1249cfdc-853d-4fbe-8988-4c5bcc0e2b98', 9, 'unknown@unknown.com', 'Nginx', 'An Nginx egg to host any Website', NULL, NULL, '[\"ghcr.io\\/finnie2006\\/nginx-ptero\"]', '[]', NULL, '{\r\n    \"nginx/conf.d/default.conf\": {\r\n        \"parser\": \"file\",\r\n        \"find\": {\r\n            \"    listen \": \"    listen {{server.build.default.port}};\"\r\n        }\r\n    }\r\n}', '{\r\n    \"done\": \"\",\r\n    \"userInteraction\": []\r\n}', '{\r\n    \"custom\": false,\r\n    \"location\": \"logs/latest.log\"\r\n}', '^C', NULL, '{{STARTUP_CMD}}', 'alpine:latest', NULL, 'ash', 1, '#!/bin/ash\r\n\r\ncd /mnt/server\r\n\r\napk --update add git\r\n\r\ngit clone https://github.com/finnie2006/ptero-nginx ./temp\r\n\r\ncp -r ./temp/nginx /mnt/server/\r\ncp -r ./temp/php-fpm /mnt/server/\r\ncp -r ./temp/webroot /mnt/server/\r\ncp ./temp/start.sh /mnt/server/\r\n\r\nchmod +x /mnt/server/start.sh\r\n\r\nrm -rf ./temp', '2022-11-13 10:37:03', '2022-11-13 10:37:03'),
(30, 'ea74b0b3-beae-4c97-92cc-cd5f6286ec17', 10, 'yajtpg@gmail.com', 'Python-Universal', 'Python egg with compatibility for multiple Python versions.', NULL, NULL, '[\"quay.io\\/yajtpg\\/pterodactyl-images:python-2.7\",\"quay.io\\/yajtpg\\/pterodactyl-images:python-3.8\",\"quay.io\\/yajtpg\\/pterodactyl-images:python-3.9\",\"quay.io\\/yajtpg\\/pterodactyl-images:python-3.10\",\"quay.io\\/yajtpg\\/pterodactyl-images:python-3.11\"]', '[]', NULL, '{}', '{\r\n    \"done\": \"\",\r\n    \"userInteraction\": []\r\n}', '{\r\n    \"custom\": true,\r\n    \"location\": \"logs/latest.log\"\r\n}', '^C', NULL, '/start.sh', 'alpine:latest', NULL, 'ash', 1, '#!/bin/ash\r\ncd\r\n\r\napk --update add git\r\n\r\ngit clone https://github.com/tingirifistik/Enough', '2022-12-14 19:07:28', '2022-12-14 19:31:59'),
(31, '2dfcc2cb-987c-4a71-bdcb-c43755e3f6db', 1, '', 'Paper 1.14.4', 'Optimizeli 1.14 için ücretsiz fork', NULL, '[\"eula\"]', '[\"ghcr.io\\/pterodactyl\\/yolks:java_8\",\"ghcr.io\\/pterodactyl\\/yolks:java_11\",\"ghcr.io\\/pterodactyl\\/yolks:java_16\",\"ghcr.io\\/pterodactyl\\/yolks:java_17\"]', '[]', NULL, '{\r\n    \"server.properties\": {\r\n        \"parser\": \"properties\",\r\n        \"find\": {\r\n            \"server-ip\": \"0.0.0.0\",\r\n            \"server-port\": \"{{server.build.default.port}}\"\r\n        }\r\n    }\r\n}', '{\r\n    \"done\": \")! For help, type \",\r\n    \"userInteraction\": [\r\n        \"Go to eula.txt for more info.\"\r\n    ]\r\n}', '{}', 'stop', NULL, 'java -Xms256M -Xmx$(({{SERVER_MEMORY}} - ({{SERVER_MEMORY}}/10)))M -XX:+UseG1GC -XX:+ParallelRefProcEnabled -XX:MaxGCPauseMillis=200 -XX:+UnlockExperimentalVMOptions -XX:+DisableExplicitGC -XX:G1broadcastsizePercent=30 -XX:G1MaxbroadcastsizePercent=40 -XX:G1HeapRegionSize=8M -XX:G1ReservePercent=20 -XX:G1HeapWastePercent=5 -XX:G1MixedGCCountTarget=4 -XX:InitiatingHeapOccupancyPercent=15 -XX:G1MixedGCLiveThresholdPercent=90 -XX:G1RSetUpdatingPauseTimePercent=5 -XX:SurvivorRatio=32 -XX:+PerfDisableSharedMem -XX:MaxTenuringThreshold=1 -Dusing.aikars.flags=https://mcflags.emc.gs -Daikars.new.flags=true -jar {{SERVER_JARFILE}}', 'ghcr.io/pterodactyl/installers:alpine', NULL, 'ash', 1, 'apt update\r\napt install -y curl jq\r\n\r\ncd /mnt/server\r\ncurl -o server.jar https://api.papermc.io/v2/projects/paper/versions/1.14.4/builds/245/downloads/paper-1.14.4-245.jar\r\n\r\nif [ ! -f server.properties ]; then\r\n    echo -e \"server.properties indiriliyor.\"\r\n    curl -o server.properties https://raw.githubusercontent.com/parkervcp/eggs/master/game_eggs/minecraft/java/server.properties\r\nfi', '2023-01-07 10:38:18', '2023-01-07 11:56:49'),
(32, '05c76731-344f-451e-b294-7fd6facec40d', 1, '', 'Paper 1.16.5', 'Optimizeli 1.16 için ücretsiz fork', NULL, '[\"eula\"]', '[\"ghcr.io\\/pterodactyl\\/yolks:java_8\",\"ghcr.io\\/pterodactyl\\/yolks:java_11\",\"ghcr.io\\/pterodactyl\\/yolks:java_16\",\"ghcr.io\\/pterodactyl\\/yolks:java_17\"]', '[]', NULL, '{\r\n    \"server.properties\": {\r\n        \"parser\": \"properties\",\r\n        \"find\": {\r\n            \"server-ip\": \"0.0.0.0\",\r\n            \"server-port\": \"{{server.build.default.port}}\"\r\n        }\r\n    }\r\n}', '{\r\n    \"done\": \")! For help, type \",\r\n    \"userInteraction\": [\r\n        \"Go to eula.txt for more info.\"\r\n    ]\r\n}', '{}', 'stop', NULL, 'java -Xms256M -Xmx$(({{SERVER_MEMORY}} - ({{SERVER_MEMORY}}/10)))M -XX:+UseG1GC -XX:+ParallelRefProcEnabled -XX:MaxGCPauseMillis=200 -XX:+UnlockExperimentalVMOptions -XX:+DisableExplicitGC -XX:G1broadcastsizePercent=30 -XX:G1MaxbroadcastsizePercent=40 -XX:G1HeapRegionSize=8M -XX:G1ReservePercent=20 -XX:G1HeapWastePercent=5 -XX:G1MixedGCCountTarget=4 -XX:InitiatingHeapOccupancyPercent=15 -XX:G1MixedGCLiveThresholdPercent=90 -XX:G1RSetUpdatingPauseTimePercent=5 -XX:SurvivorRatio=32 -XX:+PerfDisableSharedMem -XX:MaxTenuringThreshold=1 -Dusing.aikars.flags=https://mcflags.emc.gs -Daikars.new.flags=true -jar {{SERVER_JARFILE}}', 'ghcr.io/pterodactyl/installers:alpine', NULL, 'ash', 1, 'apt update\r\napt install -y curl jq\r\n\r\ncd /mnt/server\r\ncurl -o server.jar https://api.papermc.io/v2/projects/paper/versions/1.16.5/builds/794/downloads/paper-1.16.5-794.jar\r\n\r\nif [ ! -f server.properties ]; then\r\n    echo -e \"server.properties indiriliyor.\"\r\n    curl -o server.properties https://raw.githubusercontent.com/parkervcp/eggs/master/game_eggs/minecraft/java/server.properties\r\nfi', '2023-01-07 10:46:19', '2023-01-07 10:46:48'),
(33, '21f8bacb-5906-4ae1-9626-8917c0a728f9', 1, '', 'Paper 1.17.1', 'Optimizeli 1.17 için ücretsiz fork', NULL, '[\"eula\"]', '[\"ghcr.io\\/pterodactyl\\/yolks:java_8\",\"ghcr.io\\/pterodactyl\\/yolks:java_11\",\"ghcr.io\\/pterodactyl\\/yolks:java_16\",\"ghcr.io\\/pterodactyl\\/yolks:java_17\"]', '[]', NULL, '{\r\n    \"server.properties\": {\r\n        \"parser\": \"properties\",\r\n        \"find\": {\r\n            \"server-ip\": \"0.0.0.0\",\r\n            \"server-port\": \"{{server.build.default.port}}\"\r\n        }\r\n    }\r\n}', '{\r\n    \"done\": \")! For help, type \",\r\n    \"userInteraction\": [\r\n        \"Go to eula.txt for more info.\"\r\n    ]\r\n}', '{}', 'stop', NULL, 'java -Xms256M -Xmx$(({{SERVER_MEMORY}} - ({{SERVER_MEMORY}}/10)))M -XX:+UseG1GC -XX:+ParallelRefProcEnabled -XX:MaxGCPauseMillis=200 -XX:+UnlockExperimentalVMOptions -XX:+DisableExplicitGC -XX:G1broadcastsizePercent=30 -XX:G1MaxbroadcastsizePercent=40 -XX:G1HeapRegionSize=8M -XX:G1ReservePercent=20 -XX:G1HeapWastePercent=5 -XX:G1MixedGCCountTarget=4 -XX:InitiatingHeapOccupancyPercent=15 -XX:G1MixedGCLiveThresholdPercent=90 -XX:G1RSetUpdatingPauseTimePercent=5 -XX:SurvivorRatio=32 -XX:+PerfDisableSharedMem -XX:MaxTenuringThreshold=1 -Dusing.aikars.flags=https://mcflags.emc.gs -Daikars.new.flags=true -jar {{SERVER_JARFILE}}', 'ghcr.io/pterodactyl/installers:alpine', NULL, 'ash', 1, 'apt update\r\napt install -y curl jq\r\n\r\ncd /mnt/server\r\ncurl -o server.jar https://api.papermc.io/v2/projects/paper/versions/1.17.1/builds/411/downloads/paper-1.17.1-411.jar\r\n\r\nif [ ! -f server.properties ]; then\r\n    echo -e \"server.properties indiriliyor.\"\r\n    curl -o server.properties https://raw.githubusercontent.com/parkervcp/eggs/master/game_eggs/minecraft/java/server.properties\r\nfi', '2023-01-07 10:48:22', '2023-01-07 10:48:59'),
(34, '1b6aa8df-097f-4d82-b3f9-8aea819c970f', 1, '', 'Paper 1.18.2', 'Optimizeli 1.18 için ücretsiz fork', NULL, '[\"eula\"]', '[\"ghcr.io\\/pterodactyl\\/yolks:java_8\",\"ghcr.io\\/pterodactyl\\/yolks:java_11\",\"ghcr.io\\/pterodactyl\\/yolks:java_16\",\"ghcr.io\\/pterodactyl\\/yolks:java_17\"]', '[]', NULL, '{\r\n    \"server.properties\": {\r\n        \"parser\": \"properties\",\r\n        \"find\": {\r\n            \"server-ip\": \"0.0.0.0\",\r\n            \"server-port\": \"{{server.build.default.port}}\"\r\n        }\r\n    }\r\n}', '{\r\n    \"done\": \")! For help, type \",\r\n    \"userInteraction\": [\r\n        \"Go to eula.txt for more info.\"\r\n    ]\r\n}', '{}', 'stop', NULL, 'java -Xms256M -Xmx$(({{SERVER_MEMORY}} - ({{SERVER_MEMORY}}/10)))M -XX:+UseG1GC -XX:+ParallelRefProcEnabled -XX:MaxGCPauseMillis=200 -XX:+UnlockExperimentalVMOptions -XX:+DisableExplicitGC -XX:G1broadcastsizePercent=30 -XX:G1MaxbroadcastsizePercent=40 -XX:G1HeapRegionSize=8M -XX:G1ReservePercent=20 -XX:G1HeapWastePercent=5 -XX:G1MixedGCCountTarget=4 -XX:InitiatingHeapOccupancyPercent=15 -XX:G1MixedGCLiveThresholdPercent=90 -XX:G1RSetUpdatingPauseTimePercent=5 -XX:SurvivorRatio=32 -XX:+PerfDisableSharedMem -XX:MaxTenuringThreshold=1 -Dusing.aikars.flags=https://mcflags.emc.gs -Daikars.new.flags=true -jar {{SERVER_JARFILE}}', 'ghcr.io/pterodactyl/installers:alpine', NULL, 'ash', 1, 'apt update\r\napt install -y curl jq\r\n\r\ncd /mnt/server\r\ncurl -o server.jar https://api.papermc.io/v2/projects/paper/versions/1.18.2/builds/388/downloads/paper-1.18.2-388.jar\r\n\r\nif [ ! -f server.properties ]; then\r\n    echo -e \"server.properties indiriliyor.\"\r\n    curl -o server.properties https://raw.githubusercontent.com/parkervcp/eggs/master/game_eggs/minecraft/java/server.properties\r\nfi', '2023-01-07 10:50:09', '2023-01-07 10:50:37');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `egg_variables`
--

CREATE TABLE `egg_variables` (
  `id` int(10) UNSIGNED NOT NULL,
  `egg_id` int(10) UNSIGNED NOT NULL,
  `name` varchar(191) NOT NULL,
  `description` text NOT NULL,
  `env_variable` varchar(191) NOT NULL,
  `default_value` text NOT NULL,
  `user_viewable` tinyint(3) UNSIGNED NOT NULL,
  `user_editable` tinyint(3) UNSIGNED NOT NULL,
  `rules` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Tablo döküm verisi `egg_variables`
--

INSERT INTO `egg_variables` (`id`, `egg_id`, `name`, `description`, `env_variable`, `default_value`, `user_viewable`, `user_editable`, `rules`, `created_at`, `updated_at`) VALUES
(1, 1, 'Bungeecord Versiyonu', 'İndirmek ve kullanmak için Bungeecord sürümü.', 'BUNGEE_VERSION', 'latest', 1, 1, 'required|alpha_num|between:1,6', '2022-06-05 08:54:34', '2022-06-07 08:30:14'),
(2, 1, 'Bungeecord Jarı', 'Bungeecord\'u çalıştırırken kullanılacak Jar dosyasının adı.', 'SERVER_JARFILE', 'bungeecord.jar', 1, 1, 'required|regex:/^([\\w\\d._-]+)(\\.jar)$/', '2022-06-05 08:54:34', '2022-06-07 08:30:19'),
(15, 6, 'Server Password', 'If specified, players must provide this password to join the server.', 'ARK_PASSWORD', '', 1, 1, 'nullable|alpha_dash|between:1,100', '2022-06-05 08:54:34', '2022-06-05 08:54:34'),
(16, 6, 'Admin Password', 'If specified, players must provide this password (via the in-game console) to gain access to administrator commands on the server.', 'ARK_ADMIN_PASSWORD', 'PleaseChangeMe', 1, 1, 'required|alpha_dash|between:1,100', '2022-06-05 08:54:34', '2022-06-05 08:54:34'),
(17, 6, 'Server Map', 'Available Maps: TheIsland, TheCenter, Ragnarok, ScorchedEarth_P, Aberration_P, Extinction, Valguero_P, Genesis, CrystalIsles, Gen2, LostIsland', 'SERVER_MAP', 'TheIsland', 1, 1, 'required|string|max:20', '2022-06-05 08:54:34', '2022-06-05 08:54:34'),
(18, 6, 'Server Name', 'ARK server name', 'SESSION_NAME', 'A Pterodactyl Hosted ARK Server', 1, 1, 'required|string|max:128', '2022-06-05 08:54:34', '2022-06-05 08:54:34'),
(19, 6, 'Rcon Port', 'ARK rcon port used by rcon tools.', 'RCON_PORT', '27020', 1, 1, 'required|numeric', '2022-06-05 08:54:34', '2022-06-05 08:54:34'),
(20, 6, 'Query Port', 'ARK query port used by steam server browser and ark client server browser.', 'QUERY_PORT', '27015', 1, 1, 'required|numeric', '2022-06-05 08:54:34', '2022-06-05 08:54:34'),
(21, 6, 'Auto-update server', 'This is to enable auto-updating for servers.\r\n\r\nDefault is 0. Set to 1 to update', 'AUTO_UPDATE', '0', 1, 1, 'required|boolean', '2022-06-05 08:54:34', '2022-06-05 08:54:34'),
(22, 6, 'Battle Eye', 'Enable BattleEye\r\n\r\n0 to disable\r\n1 to enable\r\n\r\ndefault=\"1\"', 'BATTLE_EYE', '1', 1, 1, 'required|boolean', '2022-06-05 08:54:34', '2022-06-05 08:54:34'),
(23, 6, 'App ID', 'ARK steam app id for auto updates. Leave blank to avoid auto update.', 'SRCDS_APPID', '376030', 1, 0, 'nullable|numeric', '2022-06-05 08:54:34', '2022-06-05 08:54:34'),
(24, 6, 'Additional Arguments', 'Specify additional launch parameters such as -crossplay. You must include a dash - and separate each parameter with space: -crossplay -exclusivejoin', 'ARGS', '', 1, 1, 'nullable|string', '2022-06-05 08:54:34', '2022-06-05 08:54:34'),
(25, 7, 'Map', 'The default map for the server.', 'SRCDS_MAP', 'de_dust2', 1, 1, 'required|string|alpha_dash', '2022-06-05 08:54:34', '2022-06-05 08:54:34'),
(26, 7, 'Steam Account Token', 'The Steam Account Token required for the server to be displayed publicly.', 'STEAM_ACC', '', 1, 1, 'required|string|alpha_num|size:32', '2022-06-05 08:54:34', '2022-06-05 08:54:34'),
(27, 7, 'Source AppID', 'Required for game to update on server restart. Do not modify this.', 'SRCDS_APPID', '740', 0, 0, 'required|string|max:20', '2022-06-05 08:54:34', '2022-06-05 08:54:34'),
(28, 8, 'Game ID', 'The ID corresponding to the game to download and run using SRCDS.', 'SRCDS_APPID', '', 1, 0, 'required|numeric|digits_between:1,6', '2022-06-05 08:54:34', '2022-06-05 08:54:34'),
(29, 8, 'Game Name', 'The name corresponding to the game to download and run using SRCDS.', 'SRCDS_GAME', '', 1, 0, 'required|alpha_dash|between:1,100', '2022-06-05 08:54:34', '2022-06-05 08:54:34'),
(30, 8, 'Map', 'The default map for the server.', 'SRCDS_MAP', '', 1, 1, 'required|string|alpha_dash', '2022-06-05 08:54:34', '2022-06-05 08:54:34'),
(31, 8, 'Steam Username', '', 'STEAM_USER', '', 1, 1, 'nullable|string', '2022-06-05 08:54:34', '2022-06-05 08:54:34'),
(32, 8, 'Steam Password', '', 'STEAM_PASS', '', 1, 1, 'nullable|string', '2022-06-05 08:54:34', '2022-06-05 08:54:34'),
(33, 8, 'Steam Auth', '', 'STEAM_AUTH', '', 1, 1, 'nullable|string', '2022-06-05 08:54:34', '2022-06-05 08:54:34'),
(34, 9, 'Map', 'The default map for the server.', 'SRCDS_MAP', 'gm_flatgrass', 1, 1, 'required|string|alpha_dash', '2022-06-05 08:54:34', '2022-06-05 08:54:34'),
(35, 9, 'Steam Account Token', 'The Steam Account Token required for the server to be displayed publicly.', 'STEAM_ACC', '', 1, 1, 'nullable|string|alpha_num|size:32', '2022-06-05 08:54:34', '2022-06-05 08:54:34'),
(36, 9, 'Source AppID', 'Required for game to update on server restart. Do not modify this.', 'SRCDS_APPID', '4020', 0, 0, 'required|string|max:20', '2022-06-05 08:54:34', '2022-06-05 08:54:34'),
(37, 9, 'Workshop ID', 'The ID of your workshop collection (the numbers at the end of the URL)', 'WORKSHOP_ID', '', 1, 1, 'nullable|integer', '2022-06-05 08:54:34', '2022-06-05 08:54:34'),
(38, 9, 'Gamemode', 'The gamemode of your server.', 'GAMEMODE', 'sandbox', 1, 1, 'required|string', '2022-06-05 08:54:34', '2022-06-05 08:54:34'),
(39, 9, 'Max Players', 'The maximum amount of players allowed on your game server.', 'MAX_PLAYERS', '32', 1, 1, 'required|integer|max:128', '2022-06-05 08:54:34', '2022-06-05 08:54:34'),
(40, 9, 'Tickrate', 'The tickrate defines how fast the server will update each entities location.', 'TICKRATE', '22', 1, 1, 'required|integer|max:100', '2022-06-05 08:54:34', '2022-06-05 08:54:34'),
(41, 9, 'Lua Refresh', '0 = disable Lua refresh,\r\n1 = enable Lua refresh', 'LUA_REFRESH', '0', 1, 1, 'required|boolean', '2022-06-05 08:54:34', '2022-06-05 08:54:34'),
(42, 10, 'Game ID', 'The ID corresponding to the game to download and run using SRCDS.', 'SRCDS_APPID', '237410', 1, 0, 'required|regex:/^(237410)$/', '2022-06-05 08:54:34', '2022-06-05 08:54:34'),
(43, 10, 'Default Map', 'The default map to use when starting the server.', 'SRCDS_MAP', 'sinjar', 1, 1, 'required|regex:/^(\\w{1,20})$/', '2022-06-05 08:54:34', '2022-06-05 08:54:34'),
(44, 11, 'Game ID', 'The ID corresponding to the game to download and run using SRCDS.', 'SRCDS_APPID', '232250', 1, 0, 'required|regex:/^(232250)$/', '2022-06-05 08:54:35', '2022-06-05 08:54:35'),
(45, 11, 'Default Map', 'The default map to use when starting the server.', 'SRCDS_MAP', 'cp_dustbowl', 1, 1, 'required|regex:/^(\\w{1,20})$/', '2022-06-05 08:54:35', '2022-06-05 08:54:35'),
(46, 12, 'Maximum Users', 'Maximum concurrent users on the mumble server.', 'MAX_USERS', '100', 1, 0, 'required|numeric|digits_between:1,5', '2022-06-05 08:54:35', '2022-06-05 08:54:35'),
(47, 12, 'Server Version', 'Version of Mumble Server to download and use.', 'MUMBLE_VERSION', 'latest', 1, 1, 'required|string', '2022-06-05 08:54:35', '2022-06-05 08:54:35'),
(48, 13, 'Server Version', 'The version of Teamspeak 3 to use when running the server.', 'TS_VERSION', 'latest', 1, 1, 'required|string|max:6', '2022-06-05 08:54:35', '2022-06-05 08:54:35'),
(49, 13, 'File Transfer Port', 'The Teamspeak file transfer port', 'FILE_TRANSFER', '30033', 1, 0, 'required|integer|between:1,65535', '2022-06-05 08:54:35', '2022-06-05 08:54:35'),
(50, 13, 'Query Port', 'The Teamspeak Query Port', 'QUERY_PORT', '10011', 1, 0, 'required|integer|between:1,65535', '2022-06-05 08:54:35', '2022-06-05 08:54:35'),
(51, 14, 'Server Name', 'The name of your server in the public server list.', 'HOSTNAME', 'A Rust Server', 1, 1, 'required|string|max:60', '2022-06-05 08:54:35', '2022-06-05 08:54:35'),
(52, 14, 'OxideMod', 'Set whether you want the server to use and auto update OxideMod or not. Valid options are \"1\" for true and \"0\" for false.', 'OXIDE', '0', 1, 1, 'required|boolean', '2022-06-05 08:54:35', '2022-06-05 08:54:35'),
(53, 14, 'Level', 'The world file for Rust to use.', 'LEVEL', 'Procedural Map', 1, 1, 'required|string|max:20', '2022-06-05 08:54:35', '2022-06-05 08:54:35'),
(54, 14, 'Description', 'The description under your server title. Commonly used for rules & info. Use \\n for newlines.', 'DESCRIPTION', 'Powered by Pterodactyl', 1, 1, 'required|string', '2022-06-05 08:54:35', '2022-06-05 08:54:35'),
(55, 14, 'URL', 'The URL for your server. This is what comes up when clicking the \"Visit Website\" button.', 'SERVER_URL', 'http://pterodactyl.io', 1, 1, 'nullable|url', '2022-06-05 08:54:35', '2022-06-05 08:54:35'),
(56, 14, 'World Size', 'The world size for a procedural map.', 'WORLD_SIZE', '3000', 1, 1, 'required|integer', '2022-06-05 08:54:35', '2022-06-05 08:54:35'),
(57, 14, 'World Seed', 'The seed for a procedural map.', 'WORLD_SEED', '', 1, 1, 'nullable|string', '2022-06-05 08:54:35', '2022-06-05 08:54:35'),
(58, 14, 'Max Players', 'The maximum amount of players allowed in the server at once.', 'MAX_PLAYERS', '40', 1, 1, 'required|integer', '2022-06-05 08:54:35', '2022-06-05 08:54:35'),
(59, 14, 'Server Image', 'The header image for the top of your server listing.', 'SERVER_IMG', '', 1, 1, 'nullable|url', '2022-06-05 08:54:35', '2022-06-05 08:54:35'),
(60, 14, 'RCON Port', 'Port for RCON connections.', 'RCON_PORT', '28016', 1, 0, 'required|integer', '2022-06-05 08:54:35', '2022-06-05 08:54:35'),
(61, 14, 'RCON Password', 'RCON access password.', 'RCON_PASS', 'CHANGEME', 1, 1, 'required|regex:/^[\\w.-]*$/|max:64', '2022-06-05 08:54:35', '2022-06-05 08:54:35'),
(62, 14, 'Save Interval', 'Sets the server’s auto-save interval in seconds.', 'SAVEINTERVAL', '60', 1, 1, 'required|integer', '2022-06-05 08:54:35', '2022-06-05 08:54:35'),
(63, 14, 'Additional Arguments', 'Add additional startup parameters to the server.', 'ADDITIONAL_ARGS', '', 1, 1, 'nullable|string', '2022-06-05 08:54:35', '2022-06-05 08:54:35'),
(64, 14, 'App Port', 'Port for the Rust+ App. -1 to disable.', 'APP_PORT', '28082', 1, 0, 'required|integer', '2022-06-05 08:54:35', '2022-06-05 08:54:35'),
(65, 14, 'Server Logo', 'The circular server logo for the Rust+ app.', 'SERVER_LOGO', '', 1, 1, 'nullable|url', '2022-06-05 08:54:35', '2022-06-05 08:54:35'),
(66, 14, 'Custom Map URL', 'Overwrites the map with the one from the direct download URL. Invalid URLs will cause the server to crash.', 'MAP_URL', '', 1, 1, 'nullable|url', '2022-06-05 08:54:35', '2022-06-05 08:54:35'),
(67, 15, 'Git Repo Address', 'GitHub Repo to clone\r\n\r\nI.E. https://github.com/parkervcp/repo_name', 'GIT_ADDRESS', '', 1, 1, 'nullable|string', '2022-06-06 06:32:58', '2022-06-06 06:32:58'),
(68, 15, 'Install Branch', 'The branch of the bot to install.', 'BRANCH', '', 1, 1, 'nullable|string', '2022-06-06 06:32:58', '2022-06-06 06:32:58'),
(69, 15, 'User Uploaded Files', 'Skip all the install stuff if you are letting a user upload files.\r\n\r\n0 = false (default)\r\n1 = true', 'USER_UPLOAD', '0', 1, 1, 'required|boolean', '2022-06-06 06:32:58', '2022-06-06 06:32:58'),
(70, 15, 'Auto Update', 'Pull the latest files on startup when using a GitHub repo.', 'AUTO_UPDATE', '0', 1, 1, 'required|boolean', '2022-06-06 06:32:58', '2022-06-06 06:32:58'),
(71, 15, 'Bot js file', 'The file that starts the bot.', 'BOT_JS_FILE', 'index.js', 1, 1, 'required|string', '2022-06-06 06:32:58', '2022-06-06 06:32:58'),
(72, 15, 'Additional Node packages', 'Install additional node packages.\r\n\r\nUse spaces to separate.', 'NODE_PACKAGES', '', 1, 1, 'nullable|string', '2022-06-06 06:32:58', '2022-06-06 06:32:58'),
(73, 15, 'Git Username', 'Username to auth with git.', 'USERNAME', '', 1, 1, 'nullable|string', '2022-06-06 06:32:58', '2022-06-06 06:32:58'),
(74, 15, 'Git Access Token', 'Password to use with git.\r\n\r\nIt\'s best practice to use a Personal Access Token.\r\nhttps://github.com/settings/tokens\r\nhttps://gitlab.com/-/profile/personal_access_tokens', 'ACCESS_TOKEN', '', 1, 1, 'nullable|string', '2022-06-06 06:32:58', '2022-06-06 06:32:58'),
(75, 15, 'Uninstall Node packages', 'Uninstall node packages.\r\n\r\nUse spaces to separate.', 'UNNODE_PACKAGES', '', 1, 1, 'nullable|string', '2022-06-06 06:32:58', '2022-06-06 06:32:58'),
(76, 16, 'Minecraft Sürümü', 'Her zaman en son sürümü almak için en geç bırakın. Geçersiz sürümler varsayılan olarak en son sürüm olacaktır.', 'MINECRAFT_VERSION', '1.8.8', 1, 1, 'nullable|string|max:20', '2022-06-07 07:27:24', '2022-06-07 08:32:05'),
(77, 16, 'Sunucu Jarı', 'Sunucunun çalıştırılacağı sunucu jar dosyasının adı.', 'SERVER_JARFILE', 'server.jar', 1, 1, 'required|string|max:20', '2022-06-07 07:27:24', '2022-06-07 08:31:08'),
(78, 16, 'Sunucudan İndirme', 'Yükleme komut dosyasındakiler yerine server.jar\'ı indirmek için kullanılacak bir URL. Bu, kullanıcı tarafından görüntülenemez.', 'DL_PATH', '', 0, 0, 'nullable|string', '2022-06-07 07:27:24', '2022-06-07 08:31:02'),
(79, 16, 'Yapı Numarası', 'Paper spigot için yapı numarası.\r\n\r\nHer zaman en son sürümü almak için en geç bırakın. Geçersiz sürümler varsayılan olarak en son sürüm olacaktır.', 'BUILD_NUMBER', 'latest', 1, 0, 'required|string|max:20', '2022-06-07 07:27:24', '2022-06-07 08:31:23'),
(80, 16, 'Başlangıç', 'jvm ek yükü için telafi', 'SMART_STARTUP', 'true', 1, 1, 'required|string|max:20', '2022-06-07 07:27:24', '2022-06-07 08:31:38'),
(81, 17, 'Minecraft Sürümü', 'Indirmek için minecraft sürümü.\r\n\r\nHer zaman en son sürümü almak için en geç bırakın. Geçersiz sürümler varsayılan olarak en son sürüm olacaktır.', 'MINECRAFT_VERSION', '1.12', 1, 1, 'nullable|string|max:20', '2022-06-07 07:58:28', '2022-06-07 08:35:42'),
(82, 17, 'Sunucu Jarı', 'Sunucunun çalıştırılacağı sunucu jar dosyasının adı.', 'SERVER_JARFILE', 'server.jar', 1, 1, 'required|string|max:20', '2022-06-07 07:58:28', '2022-06-07 08:32:23'),
(83, 17, 'Sunucudan İndirme', 'Yükleme komut dosyasındakiler yerine server.jar\'ı indirmek için kullanılacak bir URL. Bu, kullanıcı tarafından görüntülenemez.', 'DL_PATH', '', 0, 0, 'nullable|string', '2022-06-07 07:58:28', '2022-06-07 08:33:42'),
(84, 17, 'Yapı Numarası', 'Paper spigot için yapı numarası.\r\n\r\nHer zaman en son sürümü almak için en geç bırakın. Geçersiz sürümler varsayılan olarak en son sürüm olacaktır.', 'BUILD_NUMBER', 'latest', 1, 0, 'required|string|max:20', '2022-06-07 07:58:28', '2022-06-07 08:33:23'),
(85, 17, 'Başlangıç', 'jvm ek yükü için telafi', 'SMART_STARTUP', 'true', 1, 1, 'required|string|max:20', '2022-06-07 07:58:28', '2022-06-07 08:33:34'),
(86, 18, 'Minecraft Sürümü', 'Her zaman en son sürümü almak için en geç bırakın. Geçersiz sürümler varsayılan olarak en son sürüm olacaktır.', 'MINECRAFT_VERSION', 'Custom', 1, 1, 'nullable|string|max:20', '2022-06-07 08:05:02', '2022-06-07 08:34:44'),
(87, 18, 'Sunucu Jarı', 'Sunucunun çalıştırılacağı sunucu jar dosyasının adı.', 'SERVER_JARFILE', 'server.jar', 1, 1, 'required|string|max:20', '2022-06-07 08:05:02', '2022-06-07 08:34:15'),
(88, 18, 'Sunucudan İndirme', 'Yükleme komut dosyasındakiler yerine server.jar\'ı indirmek için kullanılacak bir URL. Bu, kullanıcı tarafından görüntülenemez.', 'DL_PATH', '', 0, 0, 'nullable|string', '2022-06-07 08:05:02', '2022-06-07 08:34:39'),
(89, 18, 'Yapı Numarası', 'Her zaman en son sürümü almak için en geç bırakın. Geçersiz sürümler varsayılan olarak en son sürüm olacaktır.', 'BUILD_NUMBER', 'latest', 1, 0, 'required|string|max:20', '2022-06-07 08:05:02', '2022-06-07 08:35:02'),
(90, 18, 'Başlangıç', 'jvm ek yükü için telafi', 'SMART_STARTUP', 'true', 1, 1, 'required|string|max:20', '2022-06-07 08:05:02', '2022-06-07 08:35:12'),
(91, 20, 'Filename', 'Name of the file to execute', 'FILENAME', 'MinecraftClient.exe', 1, 1, 'required|string|max:64', '2022-06-21 07:59:23', '2022-06-21 07:59:23'),
(97, 24, 'Startup Command', 'The command to start', 'STARTUP_CMD', './start.sh', 1, 1, 'present', '2022-06-30 20:18:25', '2022-06-30 20:18:25'),
(98, 25, 'Java Version', '', 'JAVA_VERSION', '', 1, 1, 'nullable|string|max:200', '2022-08-04 17:16:41', '2022-08-04 17:16:41'),
(99, 25, 'Java Arguments', '', 'JAVA_ARGUMENTS', '', 1, 1, 'nullable|string|max:2000', '2022-08-04 17:16:41', '2022-08-04 17:16:41'),
(100, 25, 'Bot File Name', '', 'BOT_FILENAME', '', 1, 1, 'nullable|string|max:100', '2022-08-04 17:16:41', '2022-08-04 17:16:41'),
(101, 25, 'NodeJS Version', '', 'NODE_VERSION', '', 1, 1, 'nullable|string|max:2', '2022-08-04 17:16:41', '2022-08-04 17:16:41'),
(102, 25, 'Query Port', 'required for teamspeak 3 or teaspeak', 'QUERY_PORT', '', 1, 1, 'nullable|string|max:2000', '2022-08-04 17:16:42', '2022-08-04 17:16:42'),
(103, 25, 'File Port', 'Required for teamspeak 3 or teaspeak', 'FILE_PORT', '', 1, 1, 'nullable|string|max:2000', '2022-08-04 17:16:42', '2022-08-04 17:16:42'),
(104, 29, 'Startup Command', 'The command to start', 'STARTUP_CMD', './start.sh', 1, 1, 'present', '2022-11-13 10:37:03', '2022-11-13 10:37:03'),
(105, 30, 'Startup Command 1', 'First Startup Command', 'STARTUP_CMD', 'pip install -r requirements.txt', 1, 1, 'required|string|max:256', '2022-12-14 19:07:28', '2022-12-14 19:07:28'),
(106, 30, 'Startup Command 2 (Optional)', 'Second Startup Command', 'SECOND_CMD', 'python bot.py', 1, 1, 'nullable|string|max:256', '2022-12-14 19:07:28', '2022-12-14 19:07:28'),
(107, 31, 'Minecraft Sürümü', 'Indirmek için minecraft sürümü.\r\n\r\nHer zaman en son sürümü almak için en geç bırakın. Geçersiz sürümler varsayılan olarak en son sürüm olacaktır.', 'MINECRAFT_VERSION', '1.14', 1, 1, 'nullable|string|max:20', '2023-01-07 10:38:19', '2023-01-07 10:38:19'),
(108, 31, 'Sunucu Jarı', 'Sunucunun çalıştırılacağı sunucu jar dosyasının adı.', 'SERVER_JARFILE', 'server.jar', 1, 1, 'required|string|max:20', '2023-01-07 10:38:19', '2023-01-07 10:38:19'),
(109, 31, 'Sunucudan İndirme', 'Yükleme komut dosyasındakiler yerine server.jar\'ı indirmek için kullanılacak bir URL. Bu, kullanıcı tarafından görüntülenemez.', 'DL_PATH', '', 0, 0, 'nullable|string', '2023-01-07 10:38:19', '2023-01-07 10:38:19'),
(110, 31, 'Yapı Numarası', 'Paper spigot için yapı numarası.\r\n\r\nHer zaman en son sürümü almak için en geç bırakın. Geçersiz sürümler varsayılan olarak en son sürüm olacaktır.', 'BUILD_NUMBER', 'latest', 1, 0, 'required|string|max:20', '2023-01-07 10:38:19', '2023-01-07 10:38:19'),
(111, 31, 'Başlangıç', 'jvm ek yükü için telafi', 'SMART_STARTUP', 'true', 1, 1, 'required|string|max:20', '2023-01-07 10:38:20', '2023-01-07 10:38:20'),
(112, 32, 'Minecraft Sürümü', 'Indirmek için minecraft sürümü.\r\n\r\nHer zaman en son sürümü almak için en geç bırakın. Geçersiz sürümler varsayılan olarak en son sürüm olacaktır.', 'MINECRAFT_VERSION', '1.14', 1, 1, 'nullable|string|max:20', '2023-01-07 10:46:20', '2023-01-07 10:46:20'),
(113, 32, 'Sunucu Jarı', 'Sunucunun çalıştırılacağı sunucu jar dosyasının adı.', 'SERVER_JARFILE', 'server.jar', 1, 1, 'required|string|max:20', '2023-01-07 10:46:20', '2023-01-07 10:46:20'),
(114, 32, 'Sunucudan İndirme', 'Yükleme komut dosyasındakiler yerine server.jar\'ı indirmek için kullanılacak bir URL. Bu, kullanıcı tarafından görüntülenemez.', 'DL_PATH', '', 0, 0, 'nullable|string', '2023-01-07 10:46:20', '2023-01-07 10:46:20'),
(115, 32, 'Yapı Numarası', 'Paper spigot için yapı numarası.\r\n\r\nHer zaman en son sürümü almak için en geç bırakın. Geçersiz sürümler varsayılan olarak en son sürüm olacaktır.', 'BUILD_NUMBER', 'latest', 1, 0, 'required|string|max:20', '2023-01-07 10:46:21', '2023-01-07 10:46:21'),
(116, 32, 'Başlangıç', 'jvm ek yükü için telafi', 'SMART_STARTUP', 'true', 1, 1, 'required|string|max:20', '2023-01-07 10:46:21', '2023-01-07 10:46:21'),
(117, 33, 'Minecraft Sürümü', 'Indirmek için minecraft sürümü.\r\n\r\nHer zaman en son sürümü almak için en geç bırakın. Geçersiz sürümler varsayılan olarak en son sürüm olacaktır.', 'MINECRAFT_VERSION', '1.14', 1, 1, 'nullable|string|max:20', '2023-01-07 10:48:22', '2023-01-07 10:48:22'),
(118, 33, 'Sunucu Jarı', 'Sunucunun çalıştırılacağı sunucu jar dosyasının adı.', 'SERVER_JARFILE', 'server.jar', 1, 1, 'required|string|max:20', '2023-01-07 10:48:22', '2023-01-07 10:48:22'),
(119, 33, 'Sunucudan İndirme', 'Yükleme komut dosyasındakiler yerine server.jar\'ı indirmek için kullanılacak bir URL. Bu, kullanıcı tarafından görüntülenemez.', 'DL_PATH', '', 0, 0, 'nullable|string', '2023-01-07 10:48:22', '2023-01-07 10:48:22'),
(120, 33, 'Yapı Numarası', 'Paper spigot için yapı numarası.\r\n\r\nHer zaman en son sürümü almak için en geç bırakın. Geçersiz sürümler varsayılan olarak en son sürüm olacaktır.', 'BUILD_NUMBER', 'latest', 1, 0, 'required|string|max:20', '2023-01-07 10:48:23', '2023-01-07 10:48:23'),
(121, 33, 'Başlangıç', 'jvm ek yükü için telafi', 'SMART_STARTUP', 'true', 1, 1, 'required|string|max:20', '2023-01-07 10:48:23', '2023-01-07 10:48:23'),
(122, 34, 'Minecraft Sürümü', 'Indirmek için minecraft sürümü.\r\n\r\nHer zaman en son sürümü almak için en geç bırakın. Geçersiz sürümler varsayılan olarak en son sürüm olacaktır.', 'MINECRAFT_VERSION', '1.14', 1, 1, 'nullable|string|max:20', '2023-01-07 10:50:09', '2023-01-07 10:50:09'),
(123, 34, 'Sunucu Jarı', 'Sunucunun çalıştırılacağı sunucu jar dosyasının adı.', 'SERVER_JARFILE', 'server.jar', 1, 1, 'required|string|max:20', '2023-01-07 10:50:10', '2023-01-07 10:50:10'),
(124, 34, 'Sunucudan İndirme', 'Yükleme komut dosyasındakiler yerine server.jar\'ı indirmek için kullanılacak bir URL. Bu, kullanıcı tarafından görüntülenemez.', 'DL_PATH', '', 0, 0, 'nullable|string', '2023-01-07 10:50:10', '2023-01-07 10:50:10'),
(125, 34, 'Yapı Numarası', 'Paper spigot için yapı numarası.\r\n\r\nHer zaman en son sürümü almak için en geç bırakın. Geçersiz sürümler varsayılan olarak en son sürüm olacaktır.', 'BUILD_NUMBER', 'latest', 1, 0, 'required|string|max:20', '2023-01-07 10:50:10', '2023-01-07 10:50:10'),
(126, 34, 'Başlangıç', 'jvm ek yükü için telafi', 'SMART_STARTUP', 'true', 1, 1, 'required|string|max:20', '2023-01-07 10:50:11', '2023-01-07 10:50:11');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `expiries`
--

CREATE TABLE `expiries` (
  `id` int(11) NOT NULL,
  `licenseID` int(255) NOT NULL,
  `expiry_at` datetime DEFAULT '1000-01-01 00:00:00',
  `startDate` datetime NOT NULL DEFAULT '1000-01-01 00:00:00'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `faqs`
--

CREATE TABLE `faqs` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `footermenus`
--

CREATE TABLE `footermenus` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `icon` varchar(255) DEFAULT NULL,
  `link` varchar(255) DEFAULT NULL,
  `target` enum('_self','_blank') DEFAULT '_self',
  `menu_type` enum('link','modal') NOT NULL DEFAULT 'link',
  `modal_type` enum('text','buttons') DEFAULT NULL,
  `modal_text` text DEFAULT NULL,
  `button_json` text DEFAULT NULL,
  `description` text DEFAULT NULL,
  `parent_id` int(11) DEFAULT NULL,
  `row_order` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Tablo döküm verisi `footermenus`
--

INSERT INTO `footermenus` (`id`, `title`, `icon`, `link`, `target`, `menu_type`, `modal_type`, `modal_text`, `button_json`, `description`, `parent_id`, `row_order`, `created_at`, `updated_at`) VALUES
(5, 'test', '', '/', '_self', 'link', '', '', NULL, '', 6, 1, '2025-06-17 15:47:38', '2025-06-17 15:47:46'),
(9, 'Hızlı Erişim', 'empty', '', '_self', 'link', '', '', NULL, '', NULL, 1, '2025-07-04 16:57:10', '2025-07-04 16:57:38'),
(10, 'Ana Sayfa', 'fas fa-home', '/', '_self', 'link', '', '', NULL, '', 9, 1, '2025-07-04 16:57:29', '2025-07-04 16:58:06'),
(11, 'Mağaza', 'fas fa-shopping-cart', '/shop', '_self', 'link', '', '', NULL, '', 9, 2, '2025-07-04 16:57:58', '2025-07-04 16:58:06'),
(12, 'Oyunlar', 'fas fa-play', '/games', '_self', 'link', '', '', NULL, '', 9, 3, '2025-07-04 16:58:26', '2025-07-04 16:58:32'),
(14, 'Sosyal Medya', 'empty', '', '_self', 'link', '', '', NULL, '', NULL, 3, '2025-07-04 16:59:16', '2025-07-07 16:40:37'),
(15, 'Youtube', 'fab fa-youtube', '/youtube', '_self', 'link', '', '', NULL, '', 14, 1, '2025-07-04 16:59:27', '2025-07-04 16:59:28'),
(16, 'X', 'fab fa-twitter', '/twitter', '_self', 'link', '', '', NULL, '', 14, 2, '2025-07-04 16:59:55', '2025-07-04 16:59:57'),
(17, 'Sözleşmeler', 'empty', '', '_self', 'link', '', '', NULL, '', NULL, 2, '2025-07-04 17:00:21', '2025-07-07 16:40:37'),
(18, 'Gizlilik Sözleşmesi', 'fas fa-align-center', '/terms/privacy', '_self', 'link', '', '', NULL, '', 17, 1, '2025-07-04 17:00:48', '2025-07-07 16:39:36'),
(20, 'İstişare', 'fas fa-align-justify', '/consultations', '_self', 'link', '', '', NULL, '', 19, 1, '2025-07-04 17:02:00', '2025-07-04 17:02:05'),
(21, 'Kayıt Sözleşmesi', 'fas fa-align-left', '/terms/register', '_self', 'link', '', '', NULL, '', 17, 2, '2025-07-07 16:40:17', '2025-07-07 16:40:21');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `forks`
--

CREATE TABLE `forks` (
  `id` int(11) NOT NULL,
  `userid` int(255) NOT NULL,
  `forkName` text NOT NULL,
  `forkImage` text DEFAULT NULL,
  `forkDescription` text NOT NULL,
  `forkURL` text NOT NULL,
  `downloadList` int(11) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `games`
--

CREATE TABLE `games` (
  `id` int(11) NOT NULL,
  `row_order` int(11) DEFAULT NULL,
  `userid` int(11) DEFAULT NULL,
  `name` text DEFAULT NULL,
  `content` text DEFAULT NULL,
  `image` text DEFAULT NULL,
  `image_type` text DEFAULT NULL,
  `created_at` date DEFAULT '1000-01-01'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `giveaway`
--

CREATE TABLE `giveaway` (
  `id` int(11) NOT NULL,
  `row_order` int(11) DEFAULT NULL,
  `userid` int(255) NOT NULL,
  `endedType` int(11) NOT NULL,
  `name` text NOT NULL,
  `description` text NOT NULL,
  `imageURL` text DEFAULT NULL,
  `durationType` int(11) NOT NULL,
  `startDate` datetime NOT NULL DEFAULT '1000-01-01 00:00:00',
  `embedLibe` int(11) NOT NULL DEFAULT 0,
  `limitedUsers` int(255) NOT NULL,
  `servers` text DEFAULT NULL,
  `image` text DEFAULT NULL,
  `image_type` text NOT NULL,
  `expiry_at` datetime NOT NULL DEFAULT '1000-01-01 00:00:00',
  `created_at` datetime NOT NULL DEFAULT '1000-01-01 00:00:00'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `giveawaydesk`
--

CREATE TABLE `giveawaydesk` (
  `id` int(11) NOT NULL,
  `type` int(11) NOT NULL,
  `embed` text NOT NULL,
  `hookID` int(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `giveawayproducts`
--

CREATE TABLE `giveawayproducts` (
  `id` int(11) NOT NULL,
  `hookID` int(255) NOT NULL,
  `discord_id` int(255) DEFAULT NULL,
  `code` int(11) DEFAULT NULL,
  `winners` int(255) NOT NULL,
  `name` text DEFAULT NULL,
  `description` text DEFAULT NULL,
  `imageURL` text DEFAULT NULL,
  `userid` int(255) NOT NULL,
  `hookType` int(11) NOT NULL,
  `licenseID` text DEFAULT NULL,
  `nodeID` int(255) DEFAULT NULL,
  `ram` int(255) DEFAULT NULL,
  `disk` int(255) DEFAULT NULL,
  `cpu` int(255) DEFAULT NULL,
  `gold` int(255) DEFAULT NULL,
  `supportName` text DEFAULT NULL,
  `supportCategory` int(255) DEFAULT NULL,
  `supporttitle` text DEFAULT NULL,
  `supportDesc` text DEFAULT NULL,
  `supportStatus` text DEFAULT NULL,
  `otherPrice` int(255) DEFAULT NULL,
  `zonelyCredit` int(255) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT '1000-01-01 00:00:00'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `giveawayusers`
--

CREATE TABLE `giveawayusers` (
  `id` int(11) NOT NULL,
  `userid` int(255) NOT NULL,
  `hookID` int(255) NOT NULL,
  `luck` text NOT NULL,
  `statusWinner` int(11) DEFAULT 0,
  `productDelivery` int(255) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT '1000-01-01 00:00:00'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `goals`
--

CREATE TABLE `goals` (
  `id` int(11) NOT NULL,
  `userid` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `is_public` tinyint(1) DEFAULT 0,
  `is_required` tinyint(1) DEFAULT 0,
  `current` decimal(10,2) DEFAULT 0.00,
  `target` decimal(10,2) DEFAULT 100.00,
  `repeatable` tinyint(1) DEFAULT 0,
  `active` tinyint(1) DEFAULT 1,
  `row_order` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `golds`
--

CREATE TABLE `golds` (
  `id` int(11) NOT NULL,
  `row_order` int(11) DEFAULT NULL,
  `userid` int(11) NOT NULL,
  `name` text CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `hookType` varchar(50) DEFAULT NULL,
  `jsonProduct` text DEFAULT NULL,
  `hostID` int(11) DEFAULT NULL,
  `credit` int(11) DEFAULT NULL,
  `gold` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT '1000-01-01 00:00:00'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `headercontents`
--

CREATE TABLE `headercontents` (
  `id` int(11) NOT NULL,
  `board_id` int(11) DEFAULT NULL,
  `title` varchar(255) DEFAULT NULL,
  `icon` varchar(255) DEFAULT NULL,
  `class` varchar(50) DEFAULT NULL,
  `parent_item_id` int(11) DEFAULT NULL,
  `board_order` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `headertabs`
--

CREATE TABLE `headertabs` (
  `id` int(11) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `icon` varchar(255) DEFAULT NULL,
  `class` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `helpcenter`
--

CREATE TABLE `helpcenter` (
  `id` int(11) NOT NULL,
  `row_order` int(11) DEFAULT NULL,
  `userid` int(11) NOT NULL,
  `issue` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `views` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `likes` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `dislikes` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `updated_at` datetime NOT NULL DEFAULT '1000-01-01 00:00:00',
  `created_at` datetime NOT NULL DEFAULT '1000-01-01 00:00:00'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `helptopics`
--

CREATE TABLE `helptopics` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `color` text NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `image_id` char(32) NOT NULL,
  `image_type` varchar(6) NOT NULL DEFAULT 'jpg'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `hostingnodes`
--

CREATE TABLE `hostingnodes` (
  `id` int(11) NOT NULL,
  `nodeID` int(11) NOT NULL,
  `ip` text DEFAULT NULL,
  `alias` text DEFAULT NULL,
  `title` text DEFAULT NULL,
  `slug` text NOT NULL,
  `content` text DEFAULT NULL,
  `svg` text DEFAULT NULL,
  `serverOption` int(11) DEFAULT NULL,
  `eggOption` int(11) DEFAULT 0,
  `price` int(11) DEFAULT NULL,
  `ram` int(11) DEFAULT NULL,
  `disk` int(11) DEFAULT NULL,
  `cpu` int(11) DEFAULT NULL,
  `port` int(11) DEFAULT NULL,
  `mysql` int(11) DEFAULT NULL,
  `backup` int(11) DEFAULT NULL,
  `suspension` int(11) DEFAULT NULL,
  `color` text DEFAULT NULL,
  `image` text DEFAULT NULL,
  `image_type` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `image`
--

CREATE TABLE `image` (
  `id` int(11) NOT NULL,
  `productid` int(255) NOT NULL,
  `imageName` text NOT NULL,
  `image_type` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `inbox`
--

CREATE TABLE `inbox` (
  `id` int(11) NOT NULL,
  `supportID` int(11) DEFAULT NULL,
  `sendID` int(255) NOT NULL,
  `title` text NOT NULL,
  `baglanti` text NOT NULL,
  `created_at` datetime NOT NULL DEFAULT '1000-01-01 00:00:00'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `introductions`
--

CREATE TABLE `introductions` (
  `id` int(11) NOT NULL,
  `row_order` text DEFAULT NULL,
  `userid` int(255) NOT NULL,
  `serverType` text DEFAULT NULL,
  `serverVotes` int(255) DEFAULT NULL,
  `serverBanner` text DEFAULT NULL,
  `serverBannerType` text DEFAULT NULL,
  `team` text DEFAULT NULL,
  `serverIP` text DEFAULT NULL,
  `serverWeb` text DEFAULT NULL,
  `serverVersions` text DEFAULT NULL,
  `serverContent` text DEFAULT NULL,
  `serverDiscordID` text DEFAULT NULL,
  `serverDiscordLink` text DEFAULT NULL,
  `votifierType` int(11) DEFAULT NULL,
  `votifierIP` text DEFAULT NULL,
  `votifierPort` int(255) DEFAULT NULL,
  `votifierPublic` text DEFAULT NULL,
  `youtube` text DEFAULT NULL,
  `facebook` text DEFAULT NULL,
  `tiktok` text DEFAULT NULL,
  `instagram` text DEFAULT NULL,
  `updated_at` datetime DEFAULT '1000-01-01 00:00:00',
  `created_at` datetime DEFAULT '1000-01-01 00:00:00'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `ipbans`
--

CREATE TABLE `ipbans` (
  `id` int(11) NOT NULL,
  `ip_server` varchar(255) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT '1000-01-01 00:00:00'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `ips`
--

CREATE TABLE `ips` (
  `id` int(11) NOT NULL,
  `userid` int(255) NOT NULL,
  `ip` text NOT NULL,
  `created_at` datetime NOT NULL DEFAULT '1000-01-01 00:00:00'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `languages`
--

CREATE TABLE `languages` (
  `id` int(10) UNSIGNED NOT NULL,
  `userid` int(10) UNSIGNED NOT NULL COMMENT 'Ekleyen kullanıcı ID’si',
  `name` varchar(10) NOT NULL COMMENT 'Dil kodu / klasör adı (örn. tr_TR, en_US)',
  `flag` varchar(8) NOT NULL COMMENT 'Bayrak kodu (ISO iki harf, tr, us, gb vs.)',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `is_default` tinyint(1) NOT NULL DEFAULT 0,
  `row_order` int(11) DEFAULT NULL COMMENT 'Sıralama için <?= _("(opsiyonel)"); ?>',
  `created_at` datetime NOT NULL COMMENT 'Oluşturulma zamanı'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Tablo döküm verisi `languages`
--

INSERT INTO `languages` (`id`, `userid`, `name`, `flag`, `is_active`, `is_default`, `row_order`, `created_at`) VALUES
(1, 1, 'cs_CZ', 'Czech Republic', 1, 0, NULL, '2025-05-22 14:02:01'),
(2, 1, 'de_DE', 'Germany', 1, 0, NULL, '2025-05-22 14:02:01'),
(3, 1, 'en_US', 'United States', 1, 0, NULL, '2025-05-22 14:02:01'),
(4, 1, 'es_ES', 'Spain', 1, 0, NULL, '2025-05-22 14:02:01'),
(5, 1, 'fr_FR', 'France', 1, 0, NULL, '2025-05-22 14:02:01'),
(6, 1, 'hi_IN', 'India', 1, 0, NULL, '2025-05-22 14:02:01'),
(7, 1, 'hu_HU', 'Hungary', 1, 0, NULL, '2025-05-22 14:02:01'),
(8, 1, 'it_IT', 'Italy', 1, 0, NULL, '2025-05-22 14:02:01'),
(9, 1, 'ja_JP', 'Japan', 1, 0, NULL, '2025-05-22 14:02:01'),
(10, 1, 'nb_NO', 'Norway', 1, 0, NULL, '2025-05-22 14:02:01'),
(11, 1, 'nl_NL', 'Netherlands', 1, 0, NULL, '2025-05-22 14:02:01'),
(12, 1, 'pl_PL', 'Poland', 1, 0, NULL, '2025-05-22 14:02:01'),
(13, 1, 'pt_BR', 'Brazil', 1, 0, NULL, '2025-05-22 14:02:01'),
(14, 1, 'ro_RO', 'Romania', 1, 0, NULL, '2025-05-22 14:02:01'),
(15, 1, 'ru_RU', 'Russia', 1, 0, NULL, '2025-05-22 14:02:01'),
(16, 1, 'sv_SE', 'Sweden', 1, 0, NULL, '2025-05-22 14:02:01'),
(17, 1, 'tr_TR', 'Turkey', 1, 1, NULL, '2025-05-22 14:02:01'),
(18, 1, 'vi_VN', 'Vietnam', 1, 0, NULL, '2025-05-22 14:02:01'),
(19, 1, 'zh_CN', 'China', 1, 0, NULL, '2025-05-22 14:02:01');


-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `lastcredits`
--

CREATE TABLE `lastcredits` (
  `id` int(11) NOT NULL,
  `row_order` int(11) DEFAULT NULL,
  `userid` int(11) NOT NULL,
  `payment` varchar(255) NOT NULL DEFAULT '0',
  `api` varchar(255) NOT NULL DEFAULT 'other',
  `status` enum('0','1') NOT NULL DEFAULT '0',
  `type` enum('1','2','3','4','5','6') NOT NULL DEFAULT '1',
  `price` int(4) UNSIGNED NOT NULL DEFAULT 0,
  `gain` int(4) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT '1000-01-01 00:00:00',
  `sended` text DEFAULT '0',
  `token` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `lastedbuys`
--

CREATE TABLE `lastedbuys` (
  `id` int(11) NOT NULL,
  `userid` int(11) NOT NULL,
  `productid` int(11) NOT NULL,
  `price` int(4) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT '1000-01-01 00:00:00'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `lastedspinwin`
--

CREATE TABLE `lastedspinwin` (
  `id` int(11) NOT NULL,
  `userid` int(11) NOT NULL,
  `award_id` int(11) UNSIGNED NOT NULL,
  `created_at` datetime NOT NULL DEFAULT '1000-01-01 00:00:00'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `licenses`
--

CREATE TABLE `licenses` (
  `id` int(11) NOT NULL,
  `row_order` int(11) DEFAULT NULL,
  `productlicenses_id` int(255) DEFAULT NULL,
  `userid` int(255) DEFAULT NULL,
  `productid` int(11) NOT NULL,
  `domainAdress` text DEFAULT NULL,
  `licenseIP` varchar(255) DEFAULT 'example.com',
  `lastIP` text DEFAULT 'example.com',
  `suspendStatus` int(11) NOT NULL DEFAULT 1,
  `totalStart` int(11) DEFAULT 0,
  `mcm-status` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT '1000-01-01 00:00:00',
  `dues` int(11) NOT NULL DEFAULT 1,
  `selectedSkin` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `locations`
--

CREATE TABLE `locations` (
  `id` int(10) UNSIGNED NOT NULL,
  `short` varchar(191) NOT NULL,
  `long` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Tablo döküm verisi `locations`
--

INSERT INTO `locations` (`id`, `short`, `long`, `created_at`, `updated_at`) VALUES
(1, 'Turkey Server', NULL, '2022-06-05 16:04:34', '2022-06-05 16:04:34');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `mailer`
--

CREATE TABLE `mailer` (
  `id` int(11) NOT NULL,
  `userid` int(255) NOT NULL,
  `inboxID` int(11) NOT NULL,
  `status` int(11) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT '1000-01-01 00:00:00'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `menus`
--

CREATE TABLE `menus` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `icon` varchar(255) DEFAULT NULL,
  `link` varchar(255) DEFAULT NULL,
  `target` enum('_self','_blank') DEFAULT '_self',
  `menu_type` enum('link','modal') NOT NULL DEFAULT 'link',
  `modal_type` enum('text','buttons') DEFAULT NULL,
  `modal_text` text DEFAULT NULL,
  `button_json` text DEFAULT NULL,
  `description` text DEFAULT NULL,
  `parent_id` int(11) DEFAULT NULL,
  `row_order` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  `rgb` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Tablo döküm verisi `menus`
--

INSERT INTO `menus` (`id`, `title`, `icon`, `link`, `target`, `menu_type`, `modal_type`, `modal_text`, `button_json`, `description`, `parent_id`, `row_order`, `created_at`, `updated_at`, `rgb`) VALUES
(3, 'Ev', 'fas fa-home', '/', '_self', 'link', '', '', NULL, '', NULL, 1, '2025-04-13 00:55:30', '2025-05-07 20:53:26', NULL),
(5, 'Mağaza', 'fas fa-shopping-cart', '/shop', '_self', 'link', '', '', NULL, '', NULL, 3, '2025-04-13 00:56:26', '2025-07-04 16:47:53', NULL),
(6, 'Çekiliş', 'fas fa-bell', '/giveaway', '_self', 'link', '', '', NULL, 'Sitemizde yapılan etkinlikler burada yer alır.', 7, 6, '2025-04-13 00:56:43', '2025-07-07 16:27:37', NULL),
(7, 'Sayfalar', '', '', '_self', 'link', '', '', NULL, '', NULL, 6, '2025-04-13 00:57:13', '2025-07-04 11:11:41', NULL),
(8, 'İstişare', 'fas fa-align-justify', '/consultations', '_self', 'link', '', '', NULL, 'Üyelerimizle birlikte sohbet edebilir ve yardımlaşabilirsiniz.', NULL, 5, '2025-04-13 00:57:58', '2025-07-04 11:11:41', NULL),
(10, 'Sözleşmeler', '', '', '_self', 'modal', 'buttons', '', '[{\"title\":\"Kayıt\",\"url\":\"\\/terms\\/register\",\"color\":\"btn-light-success\"},{\"title\":\"Gizlilik\",\"url\":\"\\/terms\\/privacy\",\"color\":\"btn-light-info\"},{\"title\":\"Diğer\",\"url\":\"\\/terms\\/sale\",\"color\":\"btn-light-dark\"}]', 'Kayıt & Gizlilik & Diğer', 7, 7, '2025-04-13 01:00:09', '2025-07-07 16:27:37', NULL),
(11, 'Videolar', 'fas fa-video', '/videos', '_self', 'link', '', '', NULL, 'Paylaştığımız videolar.', 7, 9, '2025-04-13 01:01:12', '2025-07-07 16:27:37', NULL),
(13, 'Yardım Merkezi', 'fas fa-help-circle', '/help', '_self', 'link', '', '', NULL, 'Sorunlarınızı otomatik cevaplar çözebilir.', 7, 10, '2025-04-13 01:02:19', '2025-07-07 16:27:37', NULL),
(14, 'Duyurular', 'fas fa-book-open', '/broadcasts', '_self', 'link', '', '', NULL, 'Tüm duyuruları görüntüleyebileceğiniz yer.', 7, 8, '2025-04-13 01:02:58', '2025-07-07 16:27:37', NULL),
(15, 'Dosyalar', 'fas fa-download', '/fork', '_self', 'link', '', '', NULL, 'Dosyaları indirin.', 7, 11, '2025-04-13 01:03:31', '2025-07-07 16:27:37', NULL),
(17, 'Oyunlar', 'fas fa-play-circle', '/games', '_self', 'link', '', '', NULL, 'Oyunlarımızı görüntüleyebilirsin.', NULL, 4, '2025-05-09 12:34:03', '2025-05-27 05:36:09', NULL),
(18, 'Sezonlar', 'fas fa-clock', '/seasons', '_self', 'link', '', '', NULL, 'Belirli tarihlerdeki sezonları görüntüleyebilirsin.', NULL, 2, '2025-05-11 18:39:04', '2025-05-27 05:35:59', NULL),
(20, 'Oylama', 'fas fa-file', '/vote', '_self', 'link', '', '', NULL, 'Oyun sunucusuna buradan oy verebilirsin.', 7, 5, '2025-05-21 19:51:28', '2025-07-07 16:27:37', NULL),
(24, 'Cezalar', 'fas fa-archive', '/punishments', '_self', 'link', '', '', NULL, '', 7, 4, '2025-06-17 19:35:08', '2025-07-07 16:28:50', NULL),
(26, 'Durum', 'fas fa-database', '/status', '_self', 'link', '', '', NULL, '', 7, 12, '2025-06-24 15:23:07', '2025-07-07 16:31:08', NULL),
(27, 'Öneriler', 'fas fa-bookmark', '/suggestions', '_self', 'link', '', '', NULL, '', 7, 1, '2025-06-24 15:23:53', '2025-07-07 16:29:53', NULL),
(28, 'Kampanyalar', '', '/campaigns', '_self', 'link', '', '', NULL, '', 7, 2, '2025-06-24 19:11:07', '2025-07-07 16:27:37', NULL);

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `mutes`
--

CREATE TABLE `mutes` (
  `id` int(11) NOT NULL,
  `row_order` int(11) DEFAULT NULL,
  `target` varchar(255) NOT NULL,
  `type` enum('MUTE','IP_MUTE','HWID_MUTE') NOT NULL,
  `duration` varchar(50) DEFAULT NULL,
  `reason` text DEFAULT NULL,
  `executor` varchar(255) NOT NULL,
  `server` varchar(255) DEFAULT NULL,
  `date` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `nodes`
--

CREATE TABLE `nodes` (
  `id` int(10) UNSIGNED NOT NULL,
  `uuid` char(36) NOT NULL,
  `public` smallint(5) UNSIGNED NOT NULL,
  `name` varchar(191) NOT NULL,
  `description` text DEFAULT NULL,
  `location_id` int(10) UNSIGNED NOT NULL,
  `fqdn` varchar(191) NOT NULL,
  `scheme` varchar(191) NOT NULL DEFAULT 'https',
  `behind_proxy` tinyint(1) NOT NULL DEFAULT 0,
  `maintenance_mode` tinyint(1) NOT NULL DEFAULT 0,
  `memory` int(10) UNSIGNED NOT NULL,
  `memory_overallocate` int(11) NOT NULL DEFAULT 0,
  `disk` int(10) UNSIGNED NOT NULL,
  `disk_overallocate` int(11) NOT NULL DEFAULT 0,
  `upload_size` int(10) UNSIGNED NOT NULL DEFAULT 100,
  `daemon_token_id` char(16) NOT NULL,
  `daemon_token` text NOT NULL,
  `daemonListen` smallint(5) UNSIGNED NOT NULL DEFAULT 8080,
  `daemonSFTP` smallint(5) UNSIGNED NOT NULL DEFAULT 2022,
  `daemonBase` varchar(191) NOT NULL DEFAULT '/home/daemon-files',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `notifications`
--

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL,
  `row_order` int(11) DEFAULT NULL,
  `userid` int(255) NOT NULL,
  `sendID` int(255) DEFAULT 0,
  `title` text NOT NULL,
  `baglanti` text NOT NULL,
  `logoIcon` text NOT NULL,
  `logoIconType` text NOT NULL,
  `created_at` datetime NOT NULL DEFAULT '1000-01-01 00:00:00'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `online`
--

CREATE TABLE `online` (
  `id` int(11) NOT NULL,
  `serverID` int(255) DEFAULT NULL,
  `serverOnline` int(255) DEFAULT NULL,
  `serverMax` int(255) DEFAULT NULL,
  `serverVersion` text DEFAULT NULL,
  `serverPingedIP` text DEFAULT NULL,
  `serverPort` int(11) DEFAULT NULL,
  `serverIcon` text DEFAULT NULL,
  `serverMotd` text DEFAULT NULL,
  `serverMotdFooter` text DEFAULT NULL,
  `serverStatus` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `onlineuserslist`
--

CREATE TABLE `onlineuserslist` (
  `userid` int(11) NOT NULL,
  `expiry_at` datetime NOT NULL DEFAULT '1000-01-01 00:00:00',
  `created_at` datetime NOT NULL DEFAULT '1000-01-01 00:00:00'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `orderproducts`
--

CREATE TABLE `orderproducts` (
  `orderID` int(11) NOT NULL,
  `productid` int(11) NOT NULL,
  `quantity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `userid` int(11) NOT NULL,
  `coupon` varchar(255) DEFAULT NULL,
  `total` int(11) NOT NULL,
  `discount` int(11) NOT NULL,
  `subtotal` int(11) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT '1000-01-01 00:00:00'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `pages`
--

CREATE TABLE `pages` (
  `id` int(11) NOT NULL,
  `headerHtml` text CHARACTER SET utf8 COLLATE utf8_general_ci DEFAULT NULL,
  `htmlHeaderAlt` text CHARACTER SET utf8 COLLATE utf8_general_ci DEFAULT NULL,
  `htmlGizlilik` text CHARACTER SET utf8 COLLATE utf8_general_ci DEFAULT NULL,
  `htmlKayit` text CHARACTER SET utf8 COLLATE utf8_general_ci DEFAULT NULL,
  `htmlSatis` text CHARACTER SET utf8 COLLATE utf8_general_ci DEFAULT NULL,
  `premiumPage` text CHARACTER SET utf8 COLLATE utf8_general_ci DEFAULT NULL,
  `portfolyo` text CHARACTER SET utf8 COLLATE utf8_general_ci DEFAULT NULL,
  `videos` text CHARACTER SET utf8 COLLATE utf8_general_ci DEFAULT NULL,
  `whois` text CHARACTER SET utf8 COLLATE utf8_general_ci DEFAULT NULL,
  `scriptsHome` text CHARACTER SET utf8 COLLATE utf8_general_ci DEFAULT NULL,
  `footerBroadcasts` text CHARACTER SET utf8 COLLATE utf8_general_ci DEFAULT NULL,
  `editorType` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `updated_at` datetime DEFAULT '1000-01-01 00:00:00'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Tablo döküm verisi `pages`
--

INSERT INTO `pages` (`id`, `headerHtml`, `htmlHeaderAlt`, `htmlGizlilik`, `htmlKayit`, `htmlSatis`, `premiumPage`, `portfolyo`, `videos`, `whois`, `scriptsHome`, `footerBroadcasts`, `editorType`, `updated_at`) VALUES
(1, '<div id=\"zonely_header\" class=\"zonelygame d-flex flex-column text-white\">\n    <div class=\"mobile\" id=\"particles-js\"></div>\n    <div class=\"container-fluid container-white zonely-expand d-flex justify-content-center\">\n        <div class=\"col-12 row justify-content-between align-items-center text-center\">\n            <div class=\"col-md-4 mb-3 mb-md-0 d-flex align-items-center justify-content-start mobile\" style=\"margin-left:80px;\">\n                <a data-ip=\"%server-ip%\" class=\"copy-ip hover-expand d-flex align-items-center gap-5\">\n                    <div class=\"card p-3 d-flex justify-content-center align-items-center h-80px\">\n                        %heart-svg%\n                    </div>\n                    <div class=\"text-white text-start fs-5\">\n                        <div class=\"fw-bold\"><span data-players=\"%server-ip%\"></span> OYUNCU AKTİF</div>\n                        <div class=\"text-uppercase fw-bolder\">%server-ip%</div>\n                    </div>\n                </a>\n            </div>\n\n            <a href=\"/\" class=\"col-md-2 mb-3 mb-md-0 d-flex justify-content-center pulse infinite animated\">\n                <img src=\"%logo%\" alt=\"Logo\" class=\"img-fluid\" style=\"max-height: 100px;\">\n            </a>\n\n            <div class=\"col-md-4 d-flex align-items-center px-6  justify-content-end mobile\" style=\"margin-right:80px;\">\n                <a target=\"_blank\" href=\"%discord-url%\" class=\"hover-expand d-flex align-items-center gap-5\">\n                    <div class=\"text-white text-end fs-5\">\n                        <div class=\"fw-bold\"><span class=\"discord-status\" data-discord-id=\"%discord-id%\">0/1</span> ÜYE ÇEVRİMİÇİ</div>\n                        <div class=\"fw-bolder\">DISCORD TOPLULUĞU</div>\n                    </div>\n                    <div class=\"card p-4 d-flex justify-content-center align-items-center h-80px\">\n                        %discord-svg%\n                    </div>\n                </a>\n            </div>\n        </div>\n    </div>\n    <div class=\"zigzag-full\" style=\"top:-60px;\">\n        <div class=\"zigzag-corner zigzag-left\"></div>\n        <div class=\"zigzag-center\">\n            <div class=\"zigzag-left-center\"></div>\n            <a data-ip=\"%server-ip%\" class=\"copy-ip zigzag-middle\" style=\"font-size:40px;\">OYNA</a>\n            <div class=\"zigzag-right-center\"></div>\n        </div>\n        <div class=\"zigzag-corner zigzag-right\"></div>\n    </div>\n</div>', '<div class=\"headerina d-flex justify-content-center align-items-center\" id=\"header-background\" style=\"height: 700px;margin-top:-90px;background: var(--variant-bg);\"><div class=\"container-fluid container-white d-flex justify-content-center align-items-center row\" style=\"margin-top:50px;\"><div class=\"col-xl-7\"><h1 class=\"text-left fw-bold\"><span class=\"fw-4\" style=\"font-size:40px;\"><span id=\"typed\">Zonely</span></span> ile e-Ticaret&#39;in Lideri %scripts%</h1><p class=\"my-4 mt-10 text-left\">Zonely, farklı sekt&ouml;rlerin ihtiya&ccedil;larını tek &ccedil;atı altında buluşturan gelişmiş bir site yazılımıdır. Ana yapısını e-Ticaret altyapısının oluşturduğu Zonely ile dijital satış yapabilir, dağıtımlı sunucu hizmetleri sunabilir veya oyun sunucularıyla birebir entegre satış yapabilir, alan adı hizmetleri sunabilir ve &uuml;cretli tanıtım pazarlaması sayesinde satış yapmaya başlayabilirsiniz. G&uuml;&ccedil;l&uuml; tema edit&ouml;r&uuml; sayesinde &ouml;zg&uuml;n temalar tasarlayabilir, reklam y&ouml;netim ara&ccedil;larıyla satışlarınızı artırabilir, domain satışları ger&ccedil;ekleştirebilir ve kendi topluluğunuzu kolayca oluşturabilirsiniz.</p><p class=\"text-left mt-6 mb-6\"><strong class=\"badge badge-light-info\">300+</strong> hazır mod&uuml;l ve <strong class=\"badge badge-light-primary\">10.000+</strong> API entegrasyonuyla benzersiz bir deneyim yaşayın, topluluğunuzu kolayca b&uuml;y&uuml;t&uuml;n ve işinizi bir adım &ouml;teye taşıyın.</p><div class=\"d-flex gap-4 text-left\">%discord% %youtube%</div></div><div class=\"mobile col-lg-3 d-flex justify-content-end\"><img style=\"max-height: 500px; max-width: 100%; height: auto; opacity: 1;\" class=\"lozad fr-fil fr-dib\" data-src=\"/Files/Assets/img/mainheader.png\" data-original-src=\"/Files/Assets/img/mainheader.png\" data-loaded=\"true\"></div><div class=\"mobile col-header-2\"><div class=\"d-flex align-items-end flex-column gap-3\">%references%</div></div></div></div>', '<p>G&uuml;venliğiniz bizim i&ccedil;in &ouml;nemli. Bu sebeple bizimle paylaşacağınız kişisel verileriz hassasiyetle korunmaktadır.</p><p>Sitemiz i&ccedil;in veri sorumlusu olarak, bu gizlilik ve kişisel verilerin korunması politikası ile, hangi kişisel verilerinizin hangi ama&ccedil;la işleneceği, işlenen verilerin kimlerle ve neden paylaşılabileceği, veri işleme y&ouml;ntemimiz ve hukuki sebeplerimiz ile; işlenen verilerinize ilişkin haklarınızın neler olduğu hususunda sizleri aydınlatmayı ama&ccedil;lıyoruz.</p><p>Toplanan Kişisel Verileriniz, Toplanma Y&ouml;ntemi ve Hukuki Sebebi</p><p>Kimlik, (isim, soy isim, doğum tarihi gibi) iletişim, (adres, e-posta adresi, telefon, IP, konum gibi) &ouml;zl&uuml;k, sosyal medya, finans bilgileriniz ile g&ouml;rsel ve işitsel kayıtlarınız tarafımızca, &ccedil;erezler (cookies) vb. teknolojiler vasıtasıyla, otomatik veya otomatik olmayan y&ouml;ntemlerle ve bazen de analitik sağlayıcılar, reklam ağları, arama bilgi sağlayıcıları, teknoloji sağlayıcıları gibi &uuml;&ccedil;&uuml;nc&uuml; taraflardan elde edilerek, kaydedilerek, depolanarak ve g&uuml;ncellenerek, aramızdaki hizmet ve s&ouml;zleşme ilişkisi &ccedil;er&ccedil;evesinde ve s&uuml;resince, meşru menfaat işleme şartına dayanılarak işlenecektir.</p><p>Kişisel Verilerinizin İşlenme Amacı</p><p>Bizimle paylaştığınız kişisel verileriniz; hizmetlerimizden faydalanabilmeniz amacıyla sizlerle s&ouml;zleşmeler kurabilmek, sunduğumuz hizmetlerin gerekliliklerini en iyi şekilde ve aramızdaki s&ouml;zleşmelere uygun olarak yerine getirebilmek, bu s&ouml;zleşmelerden doğan haklarınızın tarafınızca kullanılmasını sağlayabilmek, &uuml;r&uuml;n ve hizmetlerimizi, ihtiya&ccedil;larınız doğrultusunda geliştirebilmek ve bu gelişmelerden sizleri haberdar edebilmek, ayrıca sizleri daha geniş kapsamlı hizmet sağlayıcıları ile yasal &ccedil;er&ccedil;eveler i&ccedil;erisinde buluşturabilmek ve kanundan doğan zorunlulukların (kişisel verilerin talep halinde adli ve idari makamlarla paylaşılması) yerine getirilebilmesi amacıyla, s&ouml;zleşme ve hizmet s&uuml;resince, amacına uygun ve &ouml;l&ccedil;&uuml;l&uuml; bir şekilde işlenecek ve g&uuml;ncellenecektir.</p><p>Toplanan Kişisel Verilerin Kimlere ve Hangi Ama&ccedil;larla Aktarılabileceği</p><p>Bizimle paylaştığınız kişisel verileriniz; faaliyetlerimizi y&uuml;r&uuml;tmek &uuml;zere hizmet aldığımız ve/veya verdiğimiz, s&ouml;zleşmesel ilişki i&ccedil;erisinde bulunduğumuz, iş birliği yaptığımız, yurt i&ccedil;i ve yurt dışındaki 3. şahıslar ile kurum ve kuruluşlara ve talep halinde adli ve idari makamlara, gerekli teknik ve idari &ouml;nlemler alınması koşulu ile aktarılabilecektir.</p><p>Kişisel Verileri İşlenen Kişi Olarak Haklarınız</p><p>KVKK madde 11 uyarınca herkes, veri sorumlusuna başvurarak aşağıdaki haklarını kullanabilir:</p><p>Kişisel veri işlenip işlenmediğini &ouml;ğrenme,Kişisel verileri işlenmişse buna ilişkin bilgi talep etme,Kişisel verilerin işlenme amacını ve bunların amacına uygun kullanılıp kullanılmadığını &ouml;ğrenme,Yurt i&ccedil;inde veya yurt dışında kişisel verilerin aktarıldığı &uuml;&ccedil;&uuml;nc&uuml; kişileri bilme,Kişisel verilerin eksik veya yanlış işlenmiş olması h&acirc;linde bunların d&uuml;zeltilmesini isteme,Kişisel verilerin silinmesini veya yok edilmesini isteme,(e) ve (f) bentleri uyarınca yapılan işlemlerin, kişisel verilerin aktarıldığı &uuml;&ccedil;&uuml;nc&uuml; kişilere bildirilmesini isteme,İşlenen verilerin m&uuml;nhasıran otomatik sistemler vasıtasıyla analiz edilmesi suretiyle kişinin kendisi aleyhine bir sonucun ortaya &ccedil;ıkmasına itiraz etme,Kişisel verilerin kanuna aykırı olarak işlenmesi sebebiyle zarara uğraması h&acirc;linde zararın giderilmesini talep etme, haklarına sahiptir.</p><p>Yukarıda sayılan haklarınızı kullanmak &uuml;zere iletişim formu &uuml;zerinden bizimle iletişime ge&ccedil;ebilirsiniz.</p><p>İletişim</p><p>Sizlere talepleriniz doğrultusunda hizmet sunabilmek amacıyla, sadece gerekli olan kişisel verilerinizin, işbu gizlilik ve kişisel verilerin işlenmesi politikası uyarınca işlenmesini, kabul edip etmemek hususunda tamamen &ouml;zg&uuml;rs&uuml;n&uuml;z. Siteyi kullanmaya devam ettiğiniz takdirde kabul etmiş olduğunuz tarafımızca varsayılacak olup, daha ayrıntılı bilgi i&ccedil;in bizimle destek b&ouml;l&uuml;m&uuml;m&uuml;zden iletişime ge&ccedil;mekten l&uuml;tfen &ccedil;ekinmeyiniz.</p>', '<p>Sitemizin yazılı i&ccedil;eriğini hi&ccedil;bir şekilde &ccedil;oğaltamaz, kendi veya bir başkasının sitesi veya diğer herhangi bir mecrada yayınlayamaz. Bu y&uuml;k&uuml;ml&uuml;l&uuml;ğe uymamanız sebebiyle sitemizin herhangi bir zarara uğraması halinde kullanıcı bu zararları sitemizin ilk talebinde herhangi bir ihtara veya ihbara gerek kalmaksızın tazmin etmeyi kabul, beyan ve taahh&uuml;t eder.</p><p>Hi&ccedil; bir şekilde başka bir sitenin i&ccedil;inde/i&ccedil;erisinde frame, iframe ve benzeri şekillerde yayınlanamaz engellemeye tabi tutulur.</p><p><?= _(\"Kullanıcı\"); ?>, sitenin kullanımından doğan t&uuml;m sorumluluğu ve riski &uuml;stlendiğini kabul eder. Sitenin ve i&ccedil;eriğine d&acirc;hil t&uuml;m unsurları oldukları/olduğunca gibi veyahut tam haliyle sağlamaktadır ve site hakkında veya site yoluyla sağlanan hi&ccedil;bir servis, bilgi veya site i&ccedil;eriğine dahil herhangi bir unsur veya sitenin herhangi bir şekilde kullanımı hakkında a&ccedil;ık veya dolaylı garantiler sağlamamaktadır. Site yoluyla sağlanan t&uuml;m d&uuml;ş&uuml;nce, tavsiye, hizmet veya diğer bilgi ve materyalin doğruluk, tamlık ve kullanılırlığını değerlendirmek yalnızca kullanıcının sorumluluğu altındadır.</p><p><?= _(\"Kullanıcı\"); ?> site kullanımı ile bağlantılı olarak şunları yapmayacağını kabul etmektedir:</p><p>Y&uuml;r&uuml;rl&uuml;kteki hi&ccedil;bir D&uuml;nya yasasını, uluslar arası s&ouml;zleşmeyi veya diğer herhangi bir devletin yasalarını herhangi bir şekilde ihlal etmeyeceğini.</p><p>D&uuml;nya Yasalarına, D&uuml;nyanin taraf olduğu uluslararası s&ouml;zleşmelere, diğer uluslararası s&ouml;zleşmelere ve diğer &uuml;lke yasalarına aykırı, zararlı, tehdit, hakaret ve s&ouml;vme i&ccedil;eren, suiistimal veya taciz edici, haksız fiil veya iftira niteliğinde, kaba, m&uuml;stehcen, k&ouml;t&uuml;leyici veya başka birinin gizlilik haklarını ihlal edebilecek şekilde veya diğer herhangi bir bi&ccedil;imde Kullanıcının hukuki ve cezai sorumluluğunu gerektiren hi&ccedil;bir mesaj, bilgi, veri, metin, yazılım veya imajlar veya diğer herhangi bir t&uuml;r materyali iletmeyeceğini.</p><p>Sitemizin yetkililerini, kurucusunu veya geliştiricisini kapsayan ancak bununla sınırlı olmayarak, herhangi bir kişi veya işletmeyi o kişi veya işletmenin temsilcisiymiş gibi 3. şahıslar nezdinde temsil etmeyeceğini veya yanıltıcı ve halkın kafasında iltibas yaratabilecek bi&ccedil;imde bu kişi ve işletmeler ile ilgisi olduğunu ifade etmeyeceğini,</p><p>Site i&ccedil;eriğine, g&ouml;revlilerinin veya diğer ger&ccedil;ek veya t&uuml;zel kişilerin ilettiği metin, resim, grafik, tescilli markalar, ticari unvanlar ve isimler gibi ve bunlarla sınırlı olmayarak site i&ccedil;eriğine dahil edilen herhangi bir materyali değiştirmeyeceğini, silmeyeceğini ve 3. Şahıslarla paylaşmayacağını, Vir&uuml;sler, truva atları, casus programlar ve dialer programları gibi her t&uuml;rl&uuml; k&ouml;t&uuml; ama&ccedil;lı kodları ve materyalleri yerleştirmeyeceğini veya iletmeyeceğini,</p><p>Sitenin iletişim &ouml;zelliklerini, sitenin kaynaklarını herhangi bir y&ouml;ntemle diğer Kullanıcıların elde edebilmesini kısıtlayacak veya yok edecek bi&ccedil;imde kullanmayacağını, Hi&ccedil;bir talep edilmeyen reklam, promosyonal materyal, junk mail veya spam, zincir mektuplar, ticari fikir ve duyurular veya başka herhangi bir bi&ccedil;imde ticari ama&ccedil;lı metin, resim, ses, grafik ve diğer her t&uuml;rl&uuml; materyali yerleştirmeyeceğini veya iletmeyeceğini, benzer seyir teknolojilerini kullanarak siteyi kendi ama&ccedil;ları doğrultusunda y&ouml;nlendirmeyeceğini veya başka bir bi&ccedil;imde g&ouml;r&uuml;nt&uuml;lemeyeceğini ve kullanıcı bilgilerini 3. Şahıslarla paylaşmayacağını.</p><p>Son olarak sitemizin kullanımından kaynaklanan hi&ccedil;bir hukuk ve ceza davasının muhatabı değildir. Sitemizin, kullanıcıların veya &uuml;&ccedil;&uuml;nc&uuml; şahısların fiillerinden doğabilecek zarar, ziyan, masraf ve diğer her t&uuml;rl&uuml; talepten doğrudan veya dolaylı olarak sorumlu değildir.</p><p class=\"fw-bolder fs-4\"><?= _(\"Kullanıcı\"); ?> bu bildirgeye uymazsa sitemiz &uuml;zerinden t&uuml;m verilerinin kalıcı veya s&uuml;reli olarak askıya alınacağını ve yasaklanacağını bilmesi gerekmektedir.</p>', '<h3 data-end=\"284\" data-start=\"256\">1. <strong data-end=\"284\" data-start=\"263\">Saygı ve Davranış</strong></h3><ul data-end=\"441\" data-start=\"285\"><li data-end=\"337\" data-start=\"285\"><p data-end=\"337\" data-start=\"287\">T&uuml;m oyunculara ve y&ouml;neticilere karşı saygılı olun.</p></li><li data-end=\"394\" data-start=\"338\"><p data-end=\"394\" data-start=\"340\">Hakaret, k&uuml;f&uuml;r, ayrımcılık ve nefret s&ouml;ylemi yasaktır.</p></li><li data-end=\"441\" data-start=\"395\"><p data-end=\"441\" data-start=\"397\">Spam, flood ve caps lock kullanımı yasaktır.</p></li></ul><h3 data-end=\"476\" data-start=\"443\">2. <strong data-end=\"476\" data-start=\"450\">Hile ve Haksız Avantaj</strong></h3><ul data-end=\"682\" data-start=\"477\"><li data-end=\"542\" data-start=\"477\"><p data-end=\"542\" data-start=\"479\">X-Ray, Fly, Speed gibi hilelerin kullanımı kesinlikle yasaktır.</p></li><li data-end=\"616\" data-start=\"543\"><p data-end=\"616\" data-start=\"545\"><?= _(\"Oyun\"); ?> i&ccedil;i a&ccedil;ıkları veya bug&#39;ları kullanmak ve k&ouml;t&uuml;ye kullanmak yasaktır.</p></li><li data-end=\"682\" data-start=\"617\"><p data-end=\"682\" data-start=\"619\">Otomatik tıklayıcı (autoclicker) veya makro kullanımı yasaktır.</p></li></ul><h3 data-end=\"713\" data-start=\"684\">3. <strong data-end=\"713\" data-start=\"691\">Hırsızlık ve Grief</strong></h3><ul data-end=\"864\" data-start=\"714\"><li data-end=\"781\" data-start=\"714\"><p data-end=\"781\" data-start=\"716\">Başka oyuncuların yapılarında izinsiz değişiklik yapmak yasaktır.</p></li><li data-end=\"864\" data-start=\"782\"><p data-end=\"864\" data-start=\"784\">Hırsızlık ve oyuncu eşyalarını &ccedil;almak yasaktır (&ouml;zellikle survival sunucularda).</p></li></ul><h3 data-end=\"899\" data-start=\"866\">4. <strong data-end=\"899\" data-start=\"873\">Reklam ve Dış Bağlantı</strong></h3><ul data-end=\"1026\" data-start=\"900\"><li data-end=\"946\" data-start=\"900\"><p data-end=\"946\" data-start=\"902\">Diğer sunucuların reklamını yapmak yasaktır.</p></li><li data-end=\"1026\" data-start=\"947\"><p data-end=\"1026\" data-start=\"949\">Discord, sosyal medya, link paylaşımı yalnızca izinli kanallarda yapılabilir.</p></li></ul><h3 data-end=\"1048\" data-start=\"1028\">5. <strong data-end=\"1048\" data-start=\"1035\">Adil Oyun</strong></h3><ul data-end=\"1207\" data-start=\"1049\"><li data-end=\"1122\" data-start=\"1049\"><p data-end=\"1122\" data-start=\"1051\">PvP sunucularında spawn kill yasaktır (yeniden doğan oyuncuya saldırı).</p></li><li data-end=\"1207\" data-start=\"1123\"><p data-end=\"1207\" data-start=\"1125\">Ekipman haksızlığı oluşturacak şekilde oyuncu &ouml;ld&uuml;r&uuml;p s&uuml;rekli eşya almak yasaktır.</p></li></ul><h3 data-end=\"1238\" data-start=\"1209\">6. <strong data-end=\"1238\" data-start=\"1216\">Y&ouml;netici Yetkileri</strong></h3><ul data-end=\"1410\" data-start=\"1239\"><li data-end=\"1322\" data-start=\"1239\"><p data-end=\"1322\" data-start=\"1241\">Sunucu y&ouml;neticilerine saygı duyulmalı, yetkilerini sorgulamak cezalandırılabilir.</p></li><li data-end=\"1410\" data-start=\"1323\"><p data-end=\"1410\" data-start=\"1325\">Y&ouml;neticilerin kararlarına karşı davranmak ve kuralların arkasından dolaşmak yasaktır.</p></li></ul><h3 data-end=\"1454\" data-start=\"1412\">7. <strong data-end=\"1454\" data-start=\"1419\">&Ouml;zel Alanlar ve Claim Kuralları</strong></h3><ul data-end=\"1579\" data-start=\"1455\"><li data-end=\"1529\" data-start=\"1455\"><p data-end=\"1529\" data-start=\"1457\">Claim yapılmış (koruma altına alınmış) b&ouml;lgelere izinsiz giriş yasaktır.</p></li><li data-end=\"1579\" data-start=\"1530\"><p data-end=\"1579\" data-start=\"1532\">Ortak kullanılan alanlara zarar verilmemelidir.</p></li></ul><h3 data-end=\"1617\" data-start=\"1581\">8. <strong data-end=\"1617\" data-start=\"1588\">Ticaret ve Dolandırıcılık</strong></h3><ul data-end=\"1740\" data-start=\"1618\"><li data-end=\"1667\" data-start=\"1618\"><p data-end=\"1667\" data-start=\"1620\">Oyuncular arası ticaretlerde d&uuml;r&uuml;stl&uuml;k esastır.</p></li><li data-end=\"1740\" data-start=\"1668\"><p data-end=\"1740\" data-start=\"1670\">Dolandırıcılık yapan oyuncular kalıcı olarak sunucudan uzaklaştırılır.</p></li></ul><h3 data-end=\"1767\" data-start=\"1742\">9. <strong data-end=\"1767\" data-start=\"1749\">Chat Kullanımı</strong></h3><ul data-end=\"1898\" data-start=\"1768\"><li data-end=\"1831\" data-start=\"1768\"><p data-end=\"1831\" data-start=\"1770\">K&uuml;f&uuml;r, siyasi/dini tartışmalar, provokatif mesajlar yasaktır.</p></li><li data-end=\"1898\" data-start=\"1832\"><p data-end=\"1898\" data-start=\"1834\">Sohbet sadece T&uuml;rk&ccedil;e yapılmalıdır (eğer sunucu dili T&uuml;rk&ccedil;e ise).</p></li></ul><h3 data-end=\"1926\" data-start=\"1900\">10. <strong data-end=\"1926\" data-start=\"1908\">Sunucuya Zarar</strong></h3><ul data-end=\"2034\" data-start=\"1927\"><li data-end=\"2034\" data-start=\"1927\"><p data-end=\"2034\" data-start=\"1929\">Sunucuya kasıtlı lag yaratmak, sistem a&ccedil;ıklarını denemek veya veri bozmaya &ccedil;alışmak kalıcı ban sebebidir.</p></li></ul>', '<div class=\"row g-0 g-xl-5 g-xxl-8 d-flex justify-content-center\"><div class=\"col-md-6 col-xxl-3 p-6\"><div class=\"col-12 d-flex justify-content-center\"><div class=\"rounded bg-light-danger d-flex justify-content-center p-6\">%hosting%</div></div><div class=\"col-12 text-center\" style=\"margin-top:40px;\"><h1 class=\"text-danger text-uppercase\" style=\"font-size:22px;\">Minecraft Hosting</h1><p style=\"font-size:16px;\">Minecraft sunucunuz i&ccedil;in 3 gb ram, 9 gb disk, 30 veritabanı, 30 yedekleme, 30 port veya daha fazla barındırmaya erişim.</p></div></div><div class=\"col-md-6 col-xxl-3 p-6\"><div class=\"col-12 d-flex justify-content-center\"><div class=\"rounded bg-light-danger d-flex justify-content-center p-6\">%discordbot%</div></div><div class=\"col-12 text-center\" style=\"margin-top:40px;\"><h1 class=\"text-danger text-uppercase\" style=\"font-size:22px;\">Discord Bot Hosting</h1><p style=\"font-size:16px;\">Discord botunuz i&ccedil;in 4 gb disk, 30 veritabanı, 30 yedekleme, 30 port veya daha fazla barındırmaya erişim.</p></div></div><div class=\"col-md-6 col-xxl-3 p-6\"><div class=\"col-12 d-flex justify-content-center\"><div class=\"rounded bg-light-danger d-flex justify-content-center p-6\">%adverst%</div></div><div class=\"col-12 text-center\" style=\"margin-top:40px;\"><h1 class=\"text-danger text-uppercase\" style=\"font-size:22px;\">Sunucu Reklamı</h1><p style=\"font-size:16px;\">Minecraft sunucunuzun reklamını &uuml;cretsiz bir şekilde &uuml;st sıralarda yapabilirsiniz.</p></div></div><div class=\"col-md-6 col-xxl-3 p-6\"><div class=\"col-12 d-flex justify-content-center\"><div class=\"rounded bg-light-danger d-flex justify-content-center p-6\">%noads%</div></div><div class=\"col-12 text-center\" style=\"margin-top:40px;\"><h1 class=\"text-danger text-uppercase\" style=\"font-size:22px;\">Reklamlar Yok</h1><p style=\"font-size:16px;\">Bu &uuml;yeliğe sahipseniz sitemizde bulunan t&uuml;m reklamlar kalkıyor.</p></div></div><div class=\"col-md-6 col-xxl-3 p-6\"><div class=\"col-12 d-flex justify-content-center\"><div class=\"rounded bg-light-danger d-flex justify-content-center p-6\">%subdomain%</div></div><div class=\"col-12 text-center\" style=\"margin-top:40px;\"><h1 class=\"text-danger text-uppercase\" style=\"font-size:22px;\">Alt Alan Adı</h1><p style=\"font-size:16px;\">Toplamda 3 adet alt alan adınızı oluşturabilir, verilen makine adresini bağlayabilir ve onları d&uuml;zenleyebilirsiniz.</p></div></div><div class=\"col-md-6 col-xxl-3 p-6\"><div class=\"col-12 d-flex justify-content-center\"><div class=\"rounded bg-light-danger d-flex justify-content-center p-6\">%glow%</div></div><div class=\"col-12 text-center\" style=\"margin-top:40px;\"><h1 class=\"text-danger text-uppercase\" style=\"font-size:22px;\">İsmin Parlasın</h1><p style=\"font-size:16px;\">Sitemizde isim etiketiniz ve rol kutucuğunuz belirli renklerle g&ouml;sterilir.<br>&Ouml;rnek; <span class=\"premium-tag fw-bolder\">Or&ccedil;un D.</span></p></div></div><div class=\"col-md-6 col-xxl-3 p-6\"><div class=\"col-12 d-flex justify-content-center\"><div class=\"rounded bg-light-danger d-flex justify-content-center p-6\">%premiumsupport%</div></div><div class=\"col-12 text-center\" style=\"margin-top:40px;\"><h1 class=\"text-danger text-uppercase\" style=\"font-size:22px;\">Hızlı Destek</h1><p style=\"font-size:16px;\">Destek sistemimizde yetkililerimizin cevabını beklerken &uuml;st sıralara &ccedil;ıkmanıza olanak sağlar. Daha hızlı yanıt alabilirsiniz.</p></div></div><div class=\"col-md-6 col-xxl-3 p-6\"><div class=\"col-12 d-flex justify-content-center\"><div class=\"rounded bg-light-danger d-flex justify-content-center p-6\">%references%</div></div><div class=\"col-12 text-center\" style=\"margin-top:40px;\"><h1 class=\"text-danger text-uppercase\" style=\"font-size:22px;\">Logonu <?= _(\"Ekle\"); ?></h1><p style=\"font-size:16px;\">Sitemizin referanslar b&ouml;l&uuml;m&uuml;ne sunucunuzun veya firmanızın logosunu sabitleyebilirsiniz. Profil kısmından ekleyebilirsiniz.</p></div></div><div class=\"col-md-6 col-xxl-3 p-6\"><div class=\"col-12 d-flex justify-content-center\"><div class=\"rounded bg-light-danger d-flex justify-content-center p-6\">%skeleton%</div></div><div class=\"col-12 text-center\" style=\"margin-top:40px;\"><h1 class=\"text-danger text-uppercase\" style=\"font-size:22px;\">&Ouml;zelleştirilmiş G&ouml;r&uuml;n&uuml;m</h1><p style=\"font-size:16px;\">Sitemizin iskeleti premium &uuml;yelerde farklı g&ouml;r&uuml;n&uuml;r. Tasarım olarakta farklıdır. Forum vb. sayfalarda buna rastlayabilirsiniz.</p></div></div><div class=\"col-md-6 col-xxl-3 p-6\"><div class=\"col-12 d-flex justify-content-center\"><div class=\"rounded bg-light-danger d-flex justify-content-center p-6\">%discordperm%</div></div><div class=\"col-12 text-center\" style=\"margin-top:40px;\"><h1 class=\"text-danger text-uppercase\" style=\"font-size:22px;\">Discord Rol</h1><p style=\"font-size:16px;\">Premium hesabınızı eşlerseniz discord sunucumuzda hem &uuml;r&uuml;n hemde premium rol&uuml;ne sahip olabilirsiniz. Sunucu adresiniz kullanıcı adınıza eklenir.</p></div></div><div class=\"col-md-6 col-xxl-3 p-6\"><div class=\"col-12 d-flex justify-content-center\"><div class=\"rounded bg-light-danger d-flex justify-content-center p-6\">%reviews%</div></div><div class=\"col-12 text-center\" style=\"margin-top:40px;\"><h1 class=\"text-danger text-uppercase\" style=\"font-size:22px;\">&Uuml;r&uuml;n Puanlamaları</h1><p style=\"font-size:16px;\">Askıya alınmamış &uuml;r&uuml;nlere puanlama ve yorum eklemesi yapabilirsiniz. &Uuml;r&uuml;n satışlarımızda etkili bir rol olacaktır. Buradanda reklam elde edebilirsiniz.</p></div></div></div><p class=\"fw-bolder text-center text-dark\" style=\"margin-top:20px;font-size:20px;\">&Uuml;r&uuml;n satın alımınızda lisansınız askıya alınmadığı taktirde t&uuml;m bu avantajlara ve daha fazlasına sahip olursunuz.</p><p class=\"text-center text-dark\">Premium &uuml;yelik sınırsızdır fakat makine b&ouml;l&uuml;m&uuml;nde erişim devamlılık sağlamada zorlanırsak her an makineye erişim sonlanabilir.</p>', '\n<div class=\"row d-flex align-items-stretch justify-content-center\"> <div class=\"col-12 mb-3 mt-6 text-center row\"> <p class=\"d-none d-sm-block mt-4 fw-bolder fs-2 col-sm-12 text-center\">Neden Biz?</p> </div> <div class=\"col-md-3 mb-4\"> <div class=\"card card-body rounded-3 p-4 h-100\"> <div class=\"d-flex justify-content-center align-items-center w-60px h-60px rounded-3 card 0 mb-4\"> <i data-feather=\"shopping-bag\" class=\"text-white fs-3\"></i> </div> <h5 class=\"mb-3\">Anlık Ürün Satışı</h5> <p> Ürünlerim bölümüne anında tanımlanır; stok ve satış verilerinizi doğrudan sayfanızdan yönetin. </p> </div> </div> <div class=\"col-md-3 mb-4\"> <div class=\"card card-body rounded-3 p-4 h-100\"> <div class=\"d-flex justify-content-center align-items-center w-60px h-60px rounded-3 card 0 mb-4\"> <i data-feather=\"help-circle\" class=\"text-white fs-3\"></i> </div> <h5 class=\"mb-3\">7/24 Canlı Destek</h5> <p> Canlı chat, telefon ve e-posta ile günün her saati sorularınıza anında yanıt veriyoruz. </p> </div> </div> <div class=\"col-md-3 mb-4\"> <div class=\"card card-body rounded-3 p-4 h-100\"> <div class=\"d-flex justify-content-center align-items-center w-60px h-60px rounded-3 card 0 mb-4\"> <i data-feather=\"lock\" class=\"text-white fs-3\"></i> </div> <h5 class=\"mb-3\">Güvenli Ödeme</h5> <p> Kredi kartı, kapıda ödeme ve 3D Secure desteği ile alışverişiniz her an koruma altında. </p> </div> </div> <div class=\"col-md-3 mb-4\"> <div class=\"card card-body rounded-3 p-4 h-100\"> <div class=\"d-flex justify-content-center align-items-center w-60px h-60px rounded-3 card 0 mb-4\"> <i data-feather=\"refresh-ccw\" class=\"text-white fs-3\"></i> </div> <h5 class=\"mb-3\">Kolay İade &amp; Değişim</h5> <p> 30 gün içinde ücretsiz iade ve değişim garantisiyle içiniz rahat etsin. </p> </div> </div> </div>', NULL, '<div class=\"row d-flex align-items-stretch justify-content-between align-items-center\"><div class=\"col-xl-6 text-left\"><div style=\"margin-top:10%;\"><div class=\"mb-3\"><h2>Neden bizi tercih etmelisiniz?</h2><p class=\"d-none d-sm-block mt-4\">Siz olan sadık otoritemizi korumamızın yollarını anlatıyoruz.</p></div><div class=\"row d-flex flex-column\"><div class=\"alert alert-dismissible bg-light-info d-flex flex-column flex-sm-row w-100 p-5 mb-5\"><div class=\"d-flex flex-column text-dark pe-0 pe-sm-10\"><h4 class=\"mb-2 text-dark\">M&uuml;kemmelliyet&ccedil;i Destek Hizmetimiz</h4><span>Sitemizin destek b&ouml;l&uuml;m&uuml;nde isteklerini eksiksiz bir şekilde yerine getiriyor. Sunucunuz i&ccedil;in en iyi hizmeti yaşatıyoruz.</span></div></div><div class=\"alert alert-dismissible bg-light-warning d-flex flex-column flex-sm-row w-100 p-5 mb-5\"><div class=\"d-flex flex-column text-dark pe-0 pe-sm-10\"><h4 class=\"mb-2 text-dark\">M&uuml;kemmelliyet&ccedil;i Otomasyon Hizmetimiz</h4><span>&Uuml;r&uuml;nlerimizi otomasyon halinde getirerek sizin i&ccedil;in ve kullanıcılarınız i&ccedil;in daha kolay olmasını ama&ccedil;ladık.</span></div></div><div class=\"alert alert-dismissible bg-light-success d-flex flex-column flex-sm-row w-100 p-5 mb-5\"><div class=\"d-flex flex-column text-dark pe-0 pe-sm-10\"><h4 class=\"mb-2 text-dark\">Kullandığımız &Ouml;deme Sistemi</h4><span>Aldığınız &uuml;r&uuml;n&uuml;n saniyesi saniyesine &uuml;r&uuml;n&uuml;n&uuml;z hesabınıza aktarılıyor. Sitemizin kullandığı PayTR &ouml;deme sistemiyle g&uuml;venle hesabınıza kredi y&uuml;kleyebilirsiniz.</span></div></div></div></div></div><div class=\"mobile col-5 text-end\" style=\"margin-top:30px;\"><img style=\"max-width: 100%; height: auto; opacity: 1;\" alt=\"\" class=\"fr-fic fr-dii lozad\" data-src=\"/Files/Assets/img/chart.png\" data-original-src=\"/Files/Assets/img/chart.png\"></div></div>', 'var options = {\r\n  strings: [\"Dijital Pazarlama\", \"Oyun İçi Pazarlama\", \"Dağıtımlı Sunucu Pazarlama\", \"Alan Adı Pazarlama\", \"Tanıtım Pazarlama\"],\r\n  typeSpeed: 70,\r\n  loop: true\r\n}\r\nvar typed = new Typed(\"#typed\", options);', '', '1', '2025-07-07 19:38:46');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `payment`
--

CREATE TABLE `payment` (
  `id` int(11) NOT NULL,
  `row_order` int(11) DEFAULT NULL,
  `apiID` varchar(255) NOT NULL DEFAULT 'other',
  `title` varchar(255) NOT NULL,
  `type` enum('1','2','3') NOT NULL DEFAULT '1',
  `created_at` datetime DEFAULT '1000-01-01 00:00:00'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `paymentlist`
--

CREATE TABLE `paymentlist` (
  `id` int(255) NOT NULL,
  `userid` int(11) NOT NULL,
  `status` int(11) NOT NULL DEFAULT 0,
  `payment` text NOT NULL,
  `credit` text NOT NULL,
  `created_at` datetime NOT NULL DEFAULT '1000-01-01 00:00:00'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `paymentsettings`
--

CREATE TABLE `paymentsettings` (
  `name` varchar(255) NOT NULL,
  `row_order` int(11) DEFAULT NULL,
  `slug` varchar(255) NOT NULL,
  `variables` text NOT NULL,
  `status` enum('0','1') NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `perms_legacy_20251006_161126`
--

CREATE TABLE `perms_legacy_20251006_161126` (
  `id` int(11) NOT NULL,
  `row_order` int(11) DEFAULT NULL,
  `userid` int(255) NOT NULL,
  `permName` text NOT NULL,
  `permStyle` text NOT NULL,
  `permNameStyle` text NOT NULL,
  `permNameStyleFooter` text NOT NULL,
  `permSettings` text DEFAULT NULL,
  `created_at` datetime DEFAULT '1000-01-01 00:00:00'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Tablo döküm verisi `perms_legacy_20251006_161126`
--

INSERT INTO `perms_legacy_20251006_161126` (`id`, `row_order`, `userid`, `permName`, `permStyle`, `permNameStyle`, `permNameStyleFooter`, `permSettings`, `created_at`) VALUES
(1, 5, 1, 'Site Sahibi', '<div><span class=\"d-flex justify-content-center gap-2 align-items-center fw-bolder fs-6 px-4 py-2 rounded bg-danger align-middle  bg-opacity-10 text-center siksenkopek\" style=\"display: inline-block;\"><div style=\"margin-top:2px;\">Site Sahibi</div></span></div>', '<span class=\"text-danger\">', '</span>', '[\"support\",\"supportcenter\",\"consultations\",\"comments\",\"reports\",\"domains\",\"broadcasts\",\"notifications\",\"giveaways\",\"introductions\",\"products\",\"golds\",\"hosting\",\"licenses\",\"updates\",\"pays\",\"users\",\"perms\",\"engellemeler\",\"references\",\"reviews\",\"settings\",\"generalsettings\",\"shopsettings\",\"webhooks\",\"supportsettings\",\"mail\",\"maileditor\",\"pages\",\"routefilters\",\"themeeditor\",\"themesettings\",\"upgrades\",\"addons\",\"logs\",\"backups\",\"currencies\",\"roadmaps\",\"menus\",\"apikeys\",\"seo\",\"packets\",\"question\",\"servers\",\"specialpages\",\"games\",\"seasons\",\"areas\",\"appeals\",\"redemptions\",\"histories\",\"goals\",\"votes\",\"sliders\",\"languages\",\"variants\",\"auctions\",\"footer\",\"css\",\"status\",\"creditdisplay\",\"campaing\",\"suggestions\",\"convert\"]', '2025-02-10 04:03:07');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `players`
--

CREATE TABLE `players` (
  `id` int(11) NOT NULL,
  `uuid` text NOT NULL,
  `cpu` text NOT NULL,
  `ram` text NOT NULL,
  `disk` text NOT NULL,
  `status` int(11) NOT NULL,
  `DateTimer` text NOT NULL,
  `expiry_at` datetime NOT NULL DEFAULT '1000-01-01 00:00:00',
  `created_at` datetime NOT NULL DEFAULT '1000-01-01 00:00:00'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `plugin_servers`
--

CREATE TABLE `plugin_servers` (
  `id` int(11) NOT NULL,
  `userid` int(11) NOT NULL,
  `row_order` int(11) DEFAULT NULL,
  `name` text NOT NULL,
  `plugin_id` int(11) NOT NULL,
  `ip` text NOT NULL,
  `port` text NOT NULL,
  `password` text NOT NULL,
  `created_at` date NOT NULL DEFAULT '1000-01-01'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `popup`
--

CREATE TABLE `popup` (
  `id` int(11) NOT NULL,
  `row_order` int(11) DEFAULT NULL,
  `name` text DEFAULT NULL,
  `content` text DEFAULT NULL,
  `image` text DEFAULT NULL,
  `image_type` text DEFAULT NULL,
  `userid` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `productcategories`
--

CREATE TABLE `productcategories` (
  `id` int(11) NOT NULL,
  `userid` int(11) DEFAULT NULL,
  `row_order` int(11) DEFAULT NULL,
  `parentID` int(11) NOT NULL DEFAULT 0,
  `name` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `slug` varchar(255) NOT NULL,
  `image_id` char(32) NOT NULL,
  `image_type` varchar(6) NOT NULL DEFAULT 'jpg',
  `gui` text DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT '1000-01-01 00:00:00'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `productcoupons`
--

CREATE TABLE `productcoupons` (
  `id` int(11) NOT NULL,
  `row_order` int(11) DEFAULT NULL,
  `userid` text DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `products` text DEFAULT NULL,
  `discount` int(3) UNSIGNED DEFAULT 0,
  `piece` int(11) DEFAULT 0,
  `expiry_at` datetime DEFAULT '1000-01-01 00:00:00',
  `created_at` datetime DEFAULT '1000-01-01 00:00:00'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `productcouponslasts`
--

CREATE TABLE `productcouponslasts` (
  `id` int(11) NOT NULL,
  `userid` int(11) NOT NULL,
  `coupon_id` int(11) UNSIGNED NOT NULL DEFAULT 0,
  `productid` int(11) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT '1000-01-01 00:00:00'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `productlicenses`
--

CREATE TABLE `productlicenses` (
  `id` int(11) NOT NULL,
  `userid` int(11) NOT NULL,
  `productid` int(11) NOT NULL,
  `status` enum('0','1') NOT NULL DEFAULT '0',
  `minecraft` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT '1000-01-01 00:00:00'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `productpackets`
--

CREATE TABLE `productpackets` (
  `id` int(10) UNSIGNED NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `userid` int(10) UNSIGNED NOT NULL,
  `name` text DEFAULT NULL,
  `productsStatus` int(11) DEFAULT NULL,
  `products` text NOT NULL,
  `price` int(11) DEFAULT NULL,
  `expiry_at` date DEFAULT '1000-01-01',
  `created_at` date DEFAULT '1000-01-01',
  `row_order` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `row_order` int(11) DEFAULT NULL,
  `categoryID` int(11) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `developerID` int(11) DEFAULT NULL,
  `slug` text DEFAULT NULL,
  `init` text DEFAULT NULL,
  `entry` text DEFAULT NULL,
  `image_id` char(32) DEFAULT NULL,
  `image_type` varchar(6) DEFAULT 'jpg',
  `details` text DEFAULT NULL,
  `contents` text DEFAULT NULL,
  `price` int(4) UNSIGNED DEFAULT 0,
  `discountedPrice` int(4) UNSIGNED DEFAULT 0,
  `discountexpiry_at` datetime DEFAULT '1000-01-01 00:00:00',
  `duration` int(4) DEFAULT NULL,
  `stock` int(5) DEFAULT -1,
  `paidFreeStatus` int(11) DEFAULT 0,
  `downloadURL` text DEFAULT NULL,
  `gamemodes` text DEFAULT NULL,
  `fork` text DEFAULT NULL,
  `views` int(11) DEFAULT 0,
  `versions` text DEFAULT NULL,
  `tags` text DEFAULT NULL,
  `videos` text DEFAULT NULL,
  `videosImage` text DEFAULT NULL,
  `discordRole` text DEFAULT NULL,
  `created_at` datetime DEFAULT '1000-01-01 00:00:00',
  `productType` varchar(20) DEFAULT 'software',
  `gametype` int(11) DEFAULT NULL,
  `featureComparison` longtext DEFAULT NULL,
  `minecraftData` longtext DEFAULT NULL,
  `stock_type` enum('unlimited','limited') DEFAULT 'unlimited',
  `sale_duration` int(11) DEFAULT 0,
  `required_products` text DEFAULT NULL,
  `require_only_one` tinyint(1) DEFAULT 0,
  `plugin_data` longtext DEFAULT NULL COMMENT 'Minecraft ürünlerinin sunucu, komut ve özellik yapılarını JSON olarak tutar',
  `skin_data` text DEFAULT NULL,
  `cosmetic_data` text DEFAULT NULL,
  `plugin_features` longtext DEFAULT NULL COMMENT 'Karşılaştırmalı özellik tablosu',
  `grant_role_ids` longtext NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `profiles`
--

CREATE TABLE `profiles` (
  `id` int(11) NOT NULL,
  `userid` int(255) NOT NULL,
  `discord` text NOT NULL,
  `location` text NOT NULL,
  `minecraft` text NOT NULL,
  `instagram` text NOT NULL,
  `facebook` text NOT NULL,
  `twitter` text NOT NULL,
  `imza` text DEFAULT NULL,
  `info` text DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT '1000-01-01 00:00:00'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `pterodactylusers`
--

CREATE TABLE `pterodactylusers` (
  `id` int(11) NOT NULL,
  `userid` int(255) NOT NULL,
  `password` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `punishments`
--

CREATE TABLE `punishments` (
  `id` int(11) NOT NULL,
  `row_order` int(11) DEFAULT NULL,
  `target` varchar(255) NOT NULL,
  `type` enum('BAN','IP_BAN','HWID_BAN') NOT NULL,
  `duration` varchar(50) DEFAULT NULL,
  `reason` text DEFAULT NULL,
  `executor` varchar(255) NOT NULL,
  `server` varchar(255) DEFAULT NULL,
  `date` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `reader`
--

CREATE TABLE `reader` (
  `id` int(11) NOT NULL,
  `userid` int(255) NOT NULL,
  `notificationID` int(11) NOT NULL,
  `status` int(11) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT '1000-01-01 00:00:00'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `recovers`
--

CREATE TABLE `recovers` (
  `userid` int(11) NOT NULL,
  `token` char(32) DEFAULT NULL,
  `created_ip` varchar(40) NOT NULL DEFAULT '127.0.0.1',
  `expiry_at` datetime NOT NULL DEFAULT '1000-01-01 00:00:00',
  `created_at` datetime NOT NULL DEFAULT '1000-01-01 00:00:00'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `redemptions`
--

CREATE TABLE `redemptions` (
  `id` int(11) NOT NULL,
  `userid` int(11) NOT NULL,
  `code` varchar(64) NOT NULL,
  `duration_status` tinyint(1) DEFAULT 0,
  `duration` datetime DEFAULT NULL,
  `products` text NOT NULL,
  `stock_type` enum('unlimited','limited') DEFAULT 'unlimited',
  `stock` int(11) DEFAULT 0,
  `row_order` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `redemptions_usage`
--

CREATE TABLE `redemptions_usage` (
  `id` int(11) NOT NULL,
  `userid` int(11) NOT NULL,
  `redemption_id` int(11) NOT NULL,
  `used_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `reports`
--

CREATE TABLE `reports` (
  `id` int(11) NOT NULL,
  `row_order` int(11) DEFAULT NULL,
  `userid` int(255) NOT NULL,
  `issue_id` int(255) NOT NULL,
  `reportCategory` text NOT NULL,
  `reportContent` text NOT NULL,
  `created_at` datetime NOT NULL DEFAULT '1000-01-01 00:00:00'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `reviews`
--

CREATE TABLE `reviews` (
  `id` int(11) NOT NULL,
  `row_order` int(11) DEFAULT NULL,
  `userid` int(255) NOT NULL,
  `productid` int(11) NOT NULL,
  `content` text NOT NULL,
  `rating` text NOT NULL,
  `created_at` datetime NOT NULL DEFAULT '1000-01-01 00:00:00'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `roadmaps`
--

CREATE TABLE `roadmaps` (
  `id` int(11) NOT NULL,
  `bolum_id` int(11) NOT NULL,
  `date` date NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `roadmapssections`
--

CREATE TABLE `roadmapssections` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `routefilters`
--

CREATE TABLE `routefilters` (
  `id` int(11) NOT NULL,
  `row_order` int(11) DEFAULT NULL,
  `userid` text DEFAULT NULL,
  `lastUrl` text DEFAULT NULL,
  `newUrl` text DEFAULT NULL,
  `created_at` datetime DEFAULT '1000-01-01 00:00:00'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `seasons`
--

CREATE TABLE `seasons` (
  `id` int(10) UNSIGNED NOT NULL,
  `row_order` int(11) DEFAULT NULL,
  `userid` int(10) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `connection_type` enum('local','remote') NOT NULL DEFAULT 'local',
  `host` varchar(255) DEFAULT NULL,
  `port` varchar(10) DEFAULT NULL,
  `database` varchar(255) DEFAULT NULL,
  `username` varchar(255) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `table_name` varchar(255) NOT NULL,
  `username_column` varchar(255) DEFAULT NULL,
  `score_column` varchar(255) DEFAULT NULL,
  `season_mode` enum('fixed','permanent') NOT NULL DEFAULT 'fixed',
  `season_start` datetime DEFAULT NULL,
  `season_end` datetime DEFAULT NULL,
  `season_active` tinyint(1) NOT NULL DEFAULT 1,
  `table_columns` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`table_columns`)),
  `has_reward` tinyint(1) NOT NULL DEFAULT 0,
  `servers_json` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`servers_json`)),
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `seo_settings`
--

CREATE TABLE `seo_settings` (
  `id` int(11) NOT NULL,
  `route` varchar(255) NOT NULL,
  `title` text CHARACTER SET utf8 COLLATE utf8_general_ci DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Tablo döküm verisi `seo_settings`
--

INSERT INTO `seo_settings` (`id`, `route`, `title`, `description`, `image`) VALUES
(97, 'profiles.home', 'Profilim', '', ''),
(98, 'profiles.myproducts', 'Ürünlerim Bölümü', NULL, NULL),
(99, 'main.shop', 'Mağaza', NULL, NULL),
(100, 'main.skins', 'Ciltler', NULL, NULL),
(101, 'profiles.logs', 'Kayıtlar', NULL, NULL),
(102, 'profiles.goldbanks', 'Gold', NULL, NULL),
(103, 'profiles.hosting', 'Sunucu Bölümü', NULL, NULL),
(104, 'profiles.domains', 'Alan Adı', NULL, NULL),
(105, 'profiles.livesupports', 'Destek Bölümü', NULL, NULL),
(106, 'main.forks', 'Fork İndirme Bölümü', NULL, NULL),
(107, 'main.page.premium', 'Premium Üye Bilgisi', NULL, NULL),
(108, 'main.home', 'Oyunlarımızla eğlenceye atıl!', '', ''),
(109, 'main.videos', 'Videolar', NULL, NULL),
(110, 'main.giveaways', 'Çekilişler', NULL, NULL),
(111, 'main.faqs', 'Yardım Merkezi', NULL, NULL),
(112, 'main.broadcasts.list', 'Tüm Duyurular', NULL, NULL),
(113, 'main.tfa', 'TFA', NULL, NULL),
(114, 'main.tfa-recover', 'TFA Yenileme', NULL, NULL),
(115, 'main.votes', 'Tanıtımlar', NULL, NULL),
(116, 'main.broadcasts', 'Duyuru Bülteni', NULL, NULL),
(117, 'main.maintenance', 'Bakımdayız!', NULL, NULL),
(118, 'entries.login', 'Giriş Bölümü', NULL, NULL),
(119, 'entries.register', 'Kayıt Yaptırma Bölümü', NULL, NULL),
(120, 'entries.recover', 'Şifre Sıfırlama Bölümü', NULL, NULL),
(121, 'main.license.check', 'Lisans Sorgulama', NULL, NULL),
(122, 'main.consultations', 'İstişare', NULL, NULL),
(123, 'main.user', 'Kullanıcı Görüntüle', NULL, NULL),
(124, 'main.addons', 'Eklentiler', NULL, NULL),
(125, 'main.banneds', 'Engellemeler', NULL, NULL),
(126, 'main.dns', 'DNS Yönetimi', NULL, NULL),
(127, 'main.golds', 'Altın Bankası', NULL, NULL),
(128, 'main.graphics', 'Maliyet Analizi', NULL, NULL),
(129, 'main.hosting', 'Hosting', NULL, NULL),
(130, 'main.introuctions', 'Tanıtımlar', NULL, NULL),
(131, 'main.licenses', 'Siparişler', '', ''),
(132, 'main.livesupports', 'Canlı Destek', NULL, NULL),
(133, 'main.notifications', 'Bildirimler', NULL, NULL),
(134, 'main.pages', 'Sayfa Yönetimi', NULL, NULL),
(135, 'main.payments', 'Ödeme', NULL, NULL),
(136, 'main.permissions', 'Yetkililer', NULL, NULL),
(137, 'main.references', 'Referanslar', NULL, NULL),
(138, 'main.reports', 'Raporlar', NULL, NULL),
(139, 'main.routefilters', 'Rota Filtreleri', NULL, NULL),
(140, 'main.reviews', 'Müşteri Yorumları', NULL, NULL),
(141, 'main.settings', 'Sistem Ayarları', NULL, NULL),
(142, 'main.themes', 'Tema Ayarları', NULL, NULL),
(143, 'main.updates', 'Güncellemeler', NULL, NULL),
(144, 'main.users', 'Kullanıcılar', NULL, NULL);

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `servers`
--

CREATE TABLE `servers` (
  `id` int(10) UNSIGNED NOT NULL,
  `external_id` varchar(191) DEFAULT NULL,
  `uuid` char(36) NOT NULL,
  `uuidShort` char(8) NOT NULL,
  `node_id` int(10) UNSIGNED NOT NULL,
  `name` varchar(191) NOT NULL,
  `description` text NOT NULL,
  `available_eggs` text NOT NULL DEFAULT 'a:0:{}',
  `status` varchar(191) DEFAULT NULL,
  `skip_scripts` tinyint(1) NOT NULL DEFAULT 0,
  `owner_id` int(10) UNSIGNED NOT NULL,
  `memory` int(10) UNSIGNED NOT NULL,
  `swap` int(11) NOT NULL,
  `disk` int(10) UNSIGNED NOT NULL,
  `io` int(10) UNSIGNED NOT NULL,
  `cpu` int(10) UNSIGNED NOT NULL,
  `threads` varchar(191) DEFAULT NULL,
  `oom_disabled` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
  `allocation_id` int(10) UNSIGNED NOT NULL,
  `nest_id` int(10) UNSIGNED NOT NULL,
  `egg_id` int(10) UNSIGNED NOT NULL,
  `startup` text NOT NULL,
  `image` varchar(191) NOT NULL,
  `allocation_limit` int(10) UNSIGNED DEFAULT NULL,
  `database_limit` int(10) UNSIGNED DEFAULT 0,
  `backup_limit` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `exp_date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `server_transfers`
--

CREATE TABLE `server_transfers` (
  `id` int(10) UNSIGNED NOT NULL,
  `server_id` int(10) UNSIGNED NOT NULL,
  `successful` tinyint(1) DEFAULT NULL,
  `old_node` int(10) UNSIGNED NOT NULL,
  `new_node` int(10) UNSIGNED NOT NULL,
  `old_allocation` int(10) UNSIGNED NOT NULL,
  `new_allocation` int(10) UNSIGNED NOT NULL,
  `old_additional_allocations` longtext DEFAULT NULL COMMENT '(DC2Type:json)',
  `new_additional_allocations` longtext DEFAULT NULL COMMENT '(DC2Type:json)',
  `archived` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `sessions`
--

CREATE TABLE `sessions` (
  `id` int(11) NOT NULL,
  `licenseID` int(255) NOT NULL,
  `rayID` char(32) DEFAULT NULL,
  `ipServer` text NOT NULL,
  `expiry_at` datetime NOT NULL DEFAULT '1000-01-01 00:00:00',
  `created_at` datetime NOT NULL DEFAULT '1000-01-01 00:00:00'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `settings`
--

CREATE TABLE `settings` (
  `id` int(11) NOT NULL,
  `team` varchar(255) NOT NULL,
  `slogan` varchar(32) NOT NULL,
  `onlineBar` text DEFAULT NULL,
  `desc` varchar(155) DEFAULT NULL,
  `tags` text DEFAULT NULL,
  `supporttemplate` text NOT NULL,
  `facebook` varchar(255) NOT NULL DEFAULT '0',
  `twitter` varchar(255) NOT NULL DEFAULT '0',
  `instagram` varchar(255) NOT NULL DEFAULT '0',
  `youtube` varchar(255) NOT NULL DEFAULT '0',
  `discord` varchar(255) NOT NULL DEFAULT '0',
  `mail` varchar(255) NOT NULL DEFAULT '0',
  `phone` varchar(255) NOT NULL DEFAULT '0',
  `whatsapp` varchar(255) NOT NULL DEFAULT '0',
  `adress` varchar(255) NOT NULL DEFAULT '0',
  `creditbonus` int(3) UNSIGNED NOT NULL DEFAULT 0,
  `ssl` text DEFAULT NULL,
  `maintenance` text DEFAULT NULL,
  `maintenance_message` TEXT DEFAULT NULL,
  `announcement` TEXT DEFAULT NULL,
  `announcement_message` TEXT DEFAULT NULL,
  `announcement_color` TEXT DEFAULT NULL,
  `voice` TEXT DEFAULT NULL,
  `hidePublicProfiles` TINYINT(1) NOT NULL DEFAULT 0,
  `creditcheck` enum('0','1') NOT NULL DEFAULT '1',
  `tfa_status` enum('0','1') NOT NULL DEFAULT '0',
  `debug` text DEFAULT NULL,
  `limitregister` text DEFAULT NULL,
  `commentscheck` enum('0','1') NOT NULL DEFAULT '1',
  `globaldiscounts` int(3) UNSIGNED NOT NULL DEFAULT 0,
  `globaldiscountsexpiry_at` datetime NOT NULL DEFAULT '1000-01-01 00:00:00',
  `globaldiscountsProducts` text NOT NULL,
  `minPay` int(5) UNSIGNED NOT NULL DEFAULT 1,
  `maxPay` int(5) UNSIGNED NOT NULL DEFAULT 100,
  `server` varchar(255) DEFAULT NULL,
  `port` varchar(255) DEFAULT NULL,
  `secure` enum('1','2') NOT NULL DEFAULT '1',
  `name` varchar(255) DEFAULT NULL,
  `username` text DEFAULT NULL,
  `passwd` varchar(255) DEFAULT NULL,
  `passwdtemplate` text NOT NULL,
  `tfatemplate` text NOT NULL,
  `creditwebhook` varchar(255) NOT NULL DEFAULT '0',
  `storewebhook` varchar(255) NOT NULL DEFAULT '0',
  `supportwebhook` varchar(255) NOT NULL DEFAULT '0',
  `broadcastswebhook` varchar(255) NOT NULL DEFAULT '0',
  `spinwinwebhook` varchar(255) NOT NULL DEFAULT '0',
  `webhookcredittitle` varchar(255) NOT NULL DEFAULT 'Kredi',
  `webhookstoretitle` varchar(255) NOT NULL DEFAULT 'Mağaza',
  `webhooksupporttitle` varchar(255) NOT NULL DEFAULT 'Destek',
  `webhookbroadcaststitle` varchar(255) NOT NULL DEFAULT 'Haberler',
  `webhookspiwintitle` varchar(255) NOT NULL DEFAULT 'Döndür Kazan',
  `webhookcreditmsg` text NOT NULL,
  `webhookstoremsg` text NOT NULL,
  `webhooksupportmsg` text NOT NULL,
  `webhookbroadcastmsg` text NOT NULL,
  `webhookspinwinmsg` text NOT NULL,
  `webhookcreditembed` text NOT NULL,
  `webhookstoreembed` text NOT NULL,
  `webhooksupportembed` text NOT NULL,
  `webhookbroadcastsembed` text NOT NULL,
  `webhookspinwinembed` text NOT NULL,
  `analyticscheck` text DEFAULT NULL,
  `analyticsoptions` text DEFAULT NULL,
  `turnstileStatus` text DEFAULT NULL,
  `turnstilesitekey` text DEFAULT NULL,
  `turnstilesecretkey` text DEFAULT NULL,
  `cfGlobalKey` text DEFAULT NULL,
  `hostingStatus` text DEFAULT NULL,
  `PTERODACTYL_KEY` text DEFAULT NULL,
  `PTERODACTYL_URL` text DEFAULT NULL,
  `discordLoginStatus` text DEFAULT NULL,
  `OAUTH2_CLIENT_ID` text DEFAULT NULL,
  `OAUTH2_CLIENT_SECRET` text DEFAULT NULL,
  `googleLoginStatus` text DEFAULT NULL,
  `LOGIN_GOOGLE_CLIENT_ID` text DEFAULT NULL,
  `LOGIN_GOOGLE_CLIENT_SECRET` text DEFAULT NULL,
  `domainCreator` text DEFAULT NULL,
  `giveawayStatus` text DEFAULT NULL,
  `giveawayTime` text DEFAULT NULL,
  `giveawayInfoWebhook` text DEFAULT NULL,
  `giveawayInfoAccountWebhook` text DEFAULT NULL,
  `licenseStatus` text DEFAULT NULL,
  `licenseBroadcasts` text DEFAULT NULL,
  `aidatStatus` text DEFAULT NULL,
  `aidatSuresi` text DEFAULT NULL,
  `payAidat` text DEFAULT NULL,
  `infoDiscordWebhooks` text DEFAULT NULL,
  `goldStatus` text DEFAULT NULL,
  `linkvertise` text DEFAULT NULL,
  `golServers` text DEFAULT NULL,
  `serverStatus` text DEFAULT NULL,
  `spinwinStatus` text DEFAULT NULL,
  `cartStatus` text DEFAULT NULL,
  `uptimeURL` text DEFAULT NULL,
  `logo` text DEFAULT NULL,
  `logoType` text DEFAULT NULL,
  `favicon` text DEFAULT NULL,
  `faviconType` text DEFAULT NULL,
  `discordServerID` text DEFAULT NULL,
  `pterodactyl` text DEFAULT NULL,
  `pterodactylType` text DEFAULT NULL,
  `discordBotToken` text DEFAULT NULL,
  `dmcaStatus` text DEFAULT NULL,
  `footerWiki` text DEFAULT NULL,
  `addons` text DEFAULT NULL,
  `themes` text DEFAULT NULL,
  `themesBg` text DEFAULT NULL,
  `themesBgType` text DEFAULT NULL,
  `commission` int(11) DEFAULT NULL,
  `api_key` varchar(255) DEFAULT NULL,
  `discordIDwidget` text DEFAULT NULL,
  `api_status` tinyint(1) DEFAULT 0,
  `reviewStatus` int(11) DEFAULT NULL,
  `ingameStatus` int(11) DEFAULT NULL,
  `ingameServer` text DEFAULT NULL,
  `installStatus` int(11) DEFAULT 0,
  `css` text DEFAULT NULL,
  `shopURLStatus` text DEFAULT NULL,
  `shopURL` text DEFAULT NULL,
  `popularProducts` text DEFAULT NULL,
  `virgulluFiyat` text DEFAULT NULL,
  `shopMailSend` text DEFAULT NULL,
  `mailSupport` text DEFAULT NULL,
  `limitedBoxNumber` text DEFAULT NULL,
  `timezone` text DEFAULT NULL,
  `cyrpto` text DEFAULT NULL,
  `regex` text DEFAULT NULL,
  `updatesNotification` text DEFAULT NULL,
  `registerStatus` text DEFAULT NULL,
  `headerBg` text DEFAULT NULL,
  `headerBgType` text DEFAULT NULL,
  `usernamelogin` int(11) DEFAULT NULL,
  `maillogin` int(11) DEFAULT NULL,
  `usernameregister` int(11) DEFAULT NULL,
  `namelastnameregister` int(11) DEFAULT NULL,
  `filters` text DEFAULT NULL,
  `birfatura` text DEFAULT NULL,
  `cashback` int(11) DEFAULT NULL,
  `cashName` text DEFAULT NULL,
  `client_id` varchar(255) DEFAULT NULL,
  `client_secret` varchar(255) DEFAULT NULL,
  `firma_id` varchar(100) DEFAULT NULL,
  `kasa_banka_id` int(11) DEFAULT NULL,
  `urun_id` int(11) DEFAULT NULL,
  `verification_type` enum('email-password','oauth') DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `dev_mode` tinyint(1) DEFAULT NULL,
  `ROBLOX_CLIENT_ID` text DEFAULT NULL,
  `ROBLOX_CLIENT_SECRET` text DEFAULT NULL,
  `phoneCheck` tinyint(1) NOT NULL DEFAULT 0,
  `addressCheck` tinyint(1) NOT NULL DEFAULT 0,
  `tcCheck` tinyint(1) NOT NULL DEFAULT 0,
  `dtCheck` tinyint(1) NOT NULL DEFAULT 0,
  `lightthemesBg` text DEFAULT NULL,
  `lightthemesBgType` text DEFAULT NULL,
  `game` text DEFAULT NULL,
  `verifytemplate` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Tablo döküm verisi `settings`
--

INSERT INTO `settings` (`id`, `team`, `slogan`, `onlineBar`, `desc`, `tags`, `supporttemplate`, `facebook`, `twitter`, `instagram`, `youtube`, `discord`, `mail`, `phone`, `whatsapp`, `adress`, `creditbonus`, `ssl`, `maintenance`, `creditcheck`, `tfa_status`, `debug`, `limitregister`, `commentscheck`, `globaldiscounts`, `globaldiscountsexpiry_at`, `globaldiscountsProducts`, `minPay`, `maxPay`, `server`, `port`, `secure`, `name`, `username`, `passwd`, `passwdtemplate`, `tfatemplate`, `creditwebhook`, `storewebhook`, `supportwebhook`, `broadcastswebhook`, `spinwinwebhook`, `webhookcredittitle`, `webhookstoretitle`, `webhooksupporttitle`, `webhookbroadcaststitle`, `webhookspiwintitle`, `webhookcreditmsg`, `webhookstoremsg`, `webhooksupportmsg`, `webhookbroadcastmsg`, `webhookspinwinmsg`, `webhookcreditembed`, `webhookstoreembed`, `webhooksupportembed`, `webhookbroadcastsembed`, `webhookspinwinembed`, `analyticscheck`, `analyticsoptions`, `turnstileStatus`, `turnstilesitekey`, `turnstilesecretkey`, `cfGlobalKey`, `hostingStatus`, `PTERODACTYL_KEY`, `PTERODACTYL_URL`, `discordLoginStatus`, `OAUTH2_CLIENT_ID`, `OAUTH2_CLIENT_SECRET`, `googleLoginStatus`, `LOGIN_GOOGLE_CLIENT_ID`, `LOGIN_GOOGLE_CLIENT_SECRET`, `domainCreator`, `giveawayStatus`, `giveawayTime`, `giveawayInfoWebhook`, `giveawayInfoAccountWebhook`, `licenseStatus`, `licenseBroadcasts`, `aidatStatus`, `aidatSuresi`, `payAidat`, `infoDiscordWebhooks`, `goldStatus`, `linkvertise`, `golServers`, `serverStatus`, `spinwinStatus`, `cartStatus`, `uptimeURL`, `logo`, `logoType`, `favicon`, `faviconType`, `discordServerID`, `pterodactyl`, `pterodactylType`, `discordBotToken`, `dmcaStatus`, `footerWiki`, `addons`, `themes`, `themesBg`, `themesBgType`, `commission`, `api_key`, `discordIDwidget`, `api_status`, `reviewStatus`, `ingameStatus`, `ingameServer`, `installStatus`, `css`, `shopURLStatus`, `shopURL`, `popularProducts`, `virgulluFiyat`, `shopMailSend`, `mailSupport`, `limitedBoxNumber`, `timezone`, `cyrpto`, `regex`, `updatesNotification`, `registerStatus`, `headerBg`, `headerBgType`, `usernamelogin`, `maillogin`, `usernameregister`, `namelastnameregister`, `filters`, `birfatura`, `cashback`, `cashName`, `client_id`, `client_secret`, `firma_id`, `kasa_banka_id`, `urun_id`, `verification_type`, `email`, `password`, `dev_mode`, `ROBLOX_CLIENT_ID`, `ROBLOX_CLIENT_SECRET`, `phoneCheck`, `addressCheck`, `tcCheck`, `dtCheck`, `lightthemesBg`, `lightthemesBgType`, `game`, `verifytemplate`) VALUES
(1, 'asas', 'Sunucu Adresi', 'mcsrvstat.us', 'E-ticaret yazılımımız, güçlü ve dinamik bir altyapıya sahip olup, yeni nesil projelerin gereksinimlerini karşılayacak şekilde geliştirilmiştir.', '[{&quot;value&quot;:&quot;zonely e-ticaret&quot;},{&quot;value&quot;:&quot;zonely yazılım&quot;}]', '<p>%message%</p>', '/facebook', '/twitter', '/instagram', '/youtube', '', '', '', '', '', 0, '1', '1', '1', '1', '0', NULL, '1', 0, '2025-08-07 00:00:00', '0', 1, 1000, '', '', '1', '', '', '', '<div><div style=\"font-size:15px;color:rgb(47,41,54);padding:0;font-family:Helvetica Neue,Helvetica,sans-serif;width:100%;font-weight:400;margin:0;background-color:rgb(255,255,255);background:#ffffff;\"><div style=\"padding: 0px; font-size: 0px; display: none; max-height: 0px; font-weight: 400; line-height: 0;\"><br></div><table style=\"border-radius:4px;font-size:15px;color:rgb(47,41,54);border-collapse:separate;border-spacing:0;max-width:700px;font-family:Helvetica Neue,helvetica,sans-serif;border:1.0px solid rgb(199,208,212);padding:0;width:100%;font-weight:400;margin:15.0px auto;background-color:rgb(255,255,255);\"><tbody><tr style=\"font-weight:400;\"><td style=\"padding:0;font-weight:400;margin:0;text-align:center;\"><div style=\"padding:25px 0 25px 0;font-size:14px;font-weight:400;border-bottom:1.0px solid rgb(222,231,235);\"><div style=\"padding:0 20px;max-width:600px;font-weight:400;margin:0 auto;text-align:left;\"><table style=\"width:100%;font-weight:400;margin-bottom:0;border-collapse:collapse;\"><tbody><tr style=\"font-weight:400;\"><td style=\"padding:0;font-weight:400;margin:0;text-align:center;\" width=\"125px\"><h1 style=\"font-size:38px;color:rgb(0,0,0);letter-spacing:-1px;padding:0;font-weight:normal;margin:0;line-height:42px;\"><img data-src=\"https://zonely.gen.tr/Files/Assets/img/logo.png\" style=\"width: 300px;\" class=\"fr-fic fr-dib lozad\" data-loaded=\"true\" data-original-src=\"https://zonely.gen.tr/Files/Assets/img/logo.png\"></h1></td><td style=\"padding:0;font-weight:400;margin:0;text-align:right;\"><span style=\"font-weight:600;font-size:14px;\">your account&nbsp;</span><br><span style=\"font-size:14px;\">%username%&nbsp;</span></td></tr></tbody></table></div></div></td></tr><tr style=\"font-weight:400;\"><td style=\"padding:0;font-weight:400;margin:0;text-align:center;\"><div style=\"padding:0 20px;max-width:600px;font-weight:400;margin:0 auto;text-align:left;\"><div style=\"padding:30.0px 0 20px;font-weight:400;background-color:rgb(255,255,255);\"><h3 style=\"font-size:22px;font-weight:500;margin:0 0 20px;\">Hello, %username%</h3><p>We received a notification that you do not remember your login information.</p><p>If this notification belongs to you, you can set a new password and log in by clicking the link below.</p><p>If you are not aware of this situation, please ignore this message.</p><div style=\"background:#f6f6f6;border-radius:10px;border:1px solid #dfdfdf;margin-bottom:35px;margin-left:35px;margin-right:35px;margin-top:35px;padding:40px 0px;text-align:center;width:90%;\">Please click to reset your password;<br><a href=\"http://%url%\" rel=\"noopener noreferrer\" style=\"padding:15px 35px;margin-bottom:0px;background-color:#8bc34a;color:white;font-size:18px;font-weight:400;text-decoration:none;margin-top:20px;display:inline-block;border-radius:50px;\" target=\"_blank\">Reset My Password</a></div></div></div><div style=\"max-width:600px;padding:0 20px;font-weight:400;margin:0 auto;text-align:left;\"><div style=\"padding:20px 0 40px 0;border-top:1px solid rgb(231,235,238);font-weight:400;\"><a href=\"https://%url%/login\" rel=\"noopener noreferrer\" style=\"color:rgb(104,114,118);float:right;font-weight:500;text-decoration:none;\" target=\"_blank\">Account Login</a> <a href=\"https://%url%/support\" rel=\"noopener noreferrer\" style=\"color:rgb(104,114,118);font-weight:500;text-decoration:none;\" target=\"_blank\">Support</a></div></div></td></tr></tbody></table><div class=\"yj6qo\"><br></div><div class=\"adL\"><br></div></div><div class=\"adL\"><br></div></div>', '<div><div style=\"font-size:15px;color:rgb(47,41,54);padding:0;font-family:Helvetica Neue,Helvetica,sans-serif;width:100%;font-weight:400;margin:0;background-color:rgb(255,255,255);background:#ffffff;\"><div style=\"padding: 0px; font-size: 0px; display: none; max-height: 0px; font-weight: 400; line-height: 0;\"><br></div><table style=\"border-radius:4px;font-size:15px;color:rgb(47,41,54);border-collapse:separate;border-spacing:0;max-width:700px;font-family:Helvetica Neue,helvetica,sans-serif;border:1.0px solid rgb(199,208,212);padding:0;width:100%;font-weight:400;margin:15.0px auto;background-color:rgb(255,255,255);\"><tbody><tr style=\"font-weight:400;\"><td style=\"padding:0;font-weight:400;margin:0;text-align:center;\"><div style=\"padding:25px 0 25px 0;font-size:14px;font-weight:400;border-bottom:1.0px solid rgb(222,231,235);\"><div style=\"padding:0 20px;max-width:600px;font-weight:400;margin:0 auto;text-align:left;\"><table style=\"width:100%;font-weight:400;margin-bottom:0;border-collapse:collapse;\"><tbody><tr style=\"font-weight:400;\"><td style=\"padding:0;font-weight:400;margin:0;text-align:center;\" width=\"125px\"><h1 style=\"font-size:38px;color:rgb(0,0,0);letter-spacing:-1px;padding:0;font-weight:normal;margin:0;line-height:42px;\"><img data-src=\"https://zonely.gen.tr/Files/Assets/img/logo.png\" style=\"width: 300px;\" class=\"fr-fic fr-dib lozad\" data-loaded=\"true\" data-original-src=\"https://zonely.gen.tr/Files/Assets/img/logo.png\"></h1></td><td style=\"padding:0;font-weight:400;margin:0;text-align:right;\"><span style=\"font-weight:600;font-size:14px;\">your account&nbsp;</span><br><span style=\"font-size:14px;\">%username%&nbsp;</span></td></tr></tbody></table></div></div></td></tr><tr style=\"font-weight:400;\"><td style=\"padding:0;font-weight:400;margin:0;text-align:center;\"><div style=\"padding:0 20px;max-width:600px;font-weight:400;margin:0 auto;text-align:left;\"><div style=\"padding:30.0px 0 20px;font-weight:400;background-color:rgb(255,255,255);\"><h3 style=\"font-size:22px;font-weight:500;margin:0 0 20px;\">Hello, %username%</h3><p>We&#39;ve received your request to reset two-step verification. You can reset two-step verification using the link below.</p><div style=\"margin: 1.25rem 0 !important;\"><a href=\"%url%\" style=\"color: #ffffff !important; background-color: #2dce89 !important; padding: .5rem 1.5rem !important; margin-bottom: 1rem !important; text-decoration: none !important; text-align: center !important; vertical-align: middle !important; border-radius: 2rem !important; transition: color .15s ease-in-out, background-color .15s ease-in-out, border-color .15s ease-in-out, box-shadow .15s ease-in-out !important;\" target=\"_blank\">Sıfırla</a></div><p style=\"margin-top: 0 !important; margin-bottom: 1rem !important; color: #6c757d !important;\">Didn&#39;t work? You can use the link below</p><a href=\"%url%\" style=\"color: #f5365c !important; text-decoration: none !important;\" target=\"_blank\">%url%</a></div></div><div style=\"max-width:600px;padding:0 20px;font-weight:400;margin:0 auto;text-align:left;\"><div style=\"padding:20px 0 40px 0;border-top:1px solid rgb(231,235,238);font-weight:400;\"><a href=\"https://%url%/login\" rel=\"noopener noreferrer\" style=\"color:rgb(104,114,118);float:right;font-weight:500;text-decoration:none;\" target=\"_blank\">Account Login</a> <a href=\"https://%url%/support\" rel=\"noopener noreferrer\" style=\"color:rgb(104,114,118);font-weight:500;text-decoration:none;\" target=\"_blank\">Support</a></div></div></td></tr></tbody></table><div class=\"yj6qo\"><br></div><div class=\"adL\"><br></div></div><div class=\"adL\"><br></div></div>', '0', '0', '0', '0', '0', 'Kredi', 'Mağaza', 'Destek', 'Duyurular', 'Döndür Kazan', '@everyone', '@everyone', '@everyone', '@everyone', '@everyone', '**%username%** adlı kullanıcı **%credit% kredi** (%money% TL) yükledi.', '**%username%** adlı kullanıcı **%server%** sunucusundan **%product%** ürününü satın aldı.', '**%username%** adlı kullanıcı destek mesajı gönderdi.\r\n%panelurl%', '**%username%** adlı kullanıcı habere yorum yaptı.\r\n%posturl%\r\n%panelurl%', '**%username%** adlı kullanıcı **%lottery%** adlı Döndür Kazanten **%award%** adlı ödülü kazandı.', '0', 'asdasdd', '0', '', '', '1', '0', '', '', '0', '', '', '0', '', '', '0', '1', '1', '', '', '0', '', '1', '', '', '0', '1', '', '[{\"discord_id\":\"\",\"discord_url\":\"\"}]', '0', '1', '1', '', 'ae7d7b49bde260b78c702065631aee19', 'jpeg', '05e76cd6fed67b58a1a090b738cade55', 'png', '', NULL, NULL, '', '0', 'https://help.zonely.gen.tr', '{\"game\":\"arksurvival\",\"support\":1,\"ai\":0,\"analyticscheck\":0,\"turnstileStatus\":0,\"discordLoginStatus\":0,\"googleLoginStatus\":0,\"discordRole\":0,\"licenseStatus\":0,\"visitorsupport\":1,\"packets\":1,\"spintowin\":1,\"choosetowin\":1,\"consultations\":1,\"hosting\":0,\"cookies\":1,\"giveaways\":1,\"votelist\":0,\"golds\":1,\"references\":0,\"domains\":0,\"skins\":0,\"reviews\":0,\"ingame\":1,\"tfa_status\":0,\"commentscheck\":1,\"dmcaStatus\":0,\"cosmetics\":1,\"privateAvatars\":1,\"videos\":1,\"forks\":1,\"discord-widget\":0,\"countdown\":0,\"statusBarH\":0,\"notifications\":1,\"inboxes\":1,\"contentBlock\":0,\"social\":0,\"birfatura\":0,\"parasut\":0,\"mail\":0,\"creditGive\":1,\"pwa\":0,\"remember_me\":0,\"credit_load\":1,\"mailupdate\":0}', '{\"defaultTheme\":\"2\",\"colorPalette\":\"8\",\"collapse\":\"1\",\"align_right\":\"1\",\"lastOrdersWidget\":\"1\",\"lastCreditsWidget\":\"1\",\"totalCreditsWidget\":\"1\",\"supportCentersWidget\":\"1\",\"broadcastsWidget\":\"1\",\"socialBar\":\"1\",\"headerSearch\":\"1\",\"lastRegisters\":\"1\",\"pagesSettingsLoad\":\"1\",\"headerSettings\":\"1\",\"header_remove\":\"1\",\"bg_remove\":\"\",\"--bs-blue\":\"#ffffff\",\"--bs-indigo\":\"#7137cd\",\"--bs-purple\":\"#c28642\",\"--bs-pink\":\"#ce3b85\",\"--bs-red\":\"#d14343\",\"--bs-orange\":\"#c1d143\",\"--bs-yellow\":\"#664b00\",\"--bs-green\":\"#1f7d7b\",\"--bs-teal\":\"#2fbdba\",\"--bs-cyan\":\"#ccc733\",\"--bs-gray\":\"#7e839a\",\"--bs-gray-dark\":\"#404354\",\"--bs-gray-100\":\"#212121\",\"--bs-gray-200\":\"#e7e7e7\",\"--bs-gray-300\":\"#22263a\",\"--bs-gray-400\":\"#535365\",\"--bs-gray-500\":\"#5f657c\",\"--bs-gray-600\":\"#7e839a\",\"--bs-gray-700\":\"#5e6278\",\"--bs-gray-800\":\"#404354\",\"--bs-gray-900\":\"#191d34\",\"--bs-white\":\"#fbfbfb\",\"--bs-light\":\"#ffffff\",\"--bs-primary\":\"#82fbc9\",\"--bs-secondary\":\"#22263a\",\"--bs-success\":\"#7c8200\",\"--bs-info\":\"#d96900\",\"--bs-warning\":\"#8f7b25\",\"--bs-danger\":\"#ffffff\",\"--bs-dark\":\"#636468\",\"--bs-black\":\"#111111\",\"--bs-active-primary\":\"#19a8b5\",\"--bs-active-success\":\"#0098da\",\"--bs-active-info\":\"#41058e\",\"--bs-active-warning\":\"#b29228\",\"--bs-active-danger\":\"#d94c21\",\"--bs-active-dark\":\"#131628\",\"--bs-light-white\":\"#1c1c21\",\"--bs-light-light\":\"#212121\",\"--bs-light-primary\":\"#c46531\",\"--bs-light-secondary\":\"#817ff0\",\"--bs-light-success\":\"#ae4f14\",\"--bs-light-info\":\"#aa5727\",\"--bs-light-warning\":\"#eaf07f\",\"--bs-light-danger\":\"#9b4e22\",\"--bs-light-dark\":\"#7f7ff0\",\"--bs-body-color\":\"#191d34\",\"--bs-body-bg\":\"#5a1d66\",\"--bs-gradient-1\":\"\",\"--bs-gradient-2\":\"\",\"--variant-bg\":\"#ffe8d6\",\"--variant-body-bg\":\"#ffc6a6\",\"--variant-body-bg-gradiant-1\":\"#ffaa00c6\",\"--variant-body-bg-gradiant-2\":\"#e6ff94\",\"--variant-button\":\"#00d4ff\",\"--variant-scrollbar-thumb-hover\":\"#020202\",\"--variant-support-button\":\"#c9613a99\",\"--variant-support-button-hover\":\"#004fb7\",\"--variant-support-button-color\":\"#3b82f6\",\"--variant-support-button-active\":\"#0351b7\",\"--variant-support-button-active-hover\":\"#31a1e6\",\"--variant-support-button-active-color\":\"#3b82f6\",\"--variant-support-button-close\":\"#ff4c4c\",\"--variant-support-button-close-color\":\"#ffffff\",\"--variant-support-pre-menu\":\"#b35614bc\",\"--variant-support-pre-menu-color\":\"#ffffff\",\"--variant-support-menu\":\"#ffffff\",\"--variant-support-editor\":\"#ffffff\",\"--variant-support-editor-color\":\"#000000\",\"--variant-support-editor-toolbar\":\"#ffffff\",\"--variant-support-editor-toolbar-color\":\"#1d1d1d\",\"--variant-drawer\":\"#000000\",\"--variant-footer-product-1\":\"#ff5e007c\",\"--variant-footer-product-2\":\"#ff620044\",\"--variant-button-nav-active-color\":\"#ffffff\",\"--variant-footer-bg\":\"#3c1b00\",\"--variant-header-search\":\"#e9e9e9\",\"--variant-header-search-color\":\"#353535\",\"--variant-header-search-sticky\":\"#0d0d0d6d\",\"--variant-header-search-color-sticky\":\"#ffffff\",\"--variant-card-border\":\"#e7e7e7\",\"--variant-header-button\":\"#000000\",\"--variant-header-search-input\":\"#e0e0e0\",\"--bs-dark-blue\":\"#3190c4\",\"--bs-dark-indigo\":\"#cc9837\",\"--bs-dark-purple\":\"#c24f42\",\"--bs-dark-pink\":\"#ce3b85\",\"--bs-dark-red\":\"#d14a43\",\"--bs-dark-orange\":\"#d08343\",\"--bs-dark-yellow\":\"#662200\",\"--bs-dark-green\":\"#207e52\",\"--bs-dark-teal\":\"#2fbc91\",\"--bs-dark-cyan\":\"#33b2cc\",\"--bs-dark-gray\":\"#7e839a\",\"--bs-dark-gray-dark\":\"#404354\",\"--bs-dark-gray-100\":\"#212121\",\"--bs-dark-gray-200\":\"#101010\",\"--bs-dark-gray-300\":\"#22263a\",\"--bs-dark-gray-400\":\"#535365\",\"--bs-dark-gray-500\":\"#5f657c\",\"--bs-dark-gray-600\":\"#7e839a\",\"--bs-dark-gray-700\":\"#5e6278\",\"--bs-dark-gray-800\":\"#404354\",\"--bs-dark-gray-900\":\"#191d34\",\"--bs-dark-white\":\"#fbfbfb\",\"--bs-dark-light\":\"#d2d2d2\",\"--bs-dark-primary\":\"#31c487\",\"--bs-dark-secondary\":\"#22263a\",\"--bs-dark-success\":\"#339ecc\",\"--bs-dark-info\":\"#9c3e27\",\"--bs-dark-warning\":\"#ffbb00\",\"--bs-dark-danger\":\"#d6795c\",\"--bs-dark-dark\":\"#191d34\",\"--bs-dark-black\":\"#ffffff\",\"--bs-dark-active-primary\":\"#2aa773\",\"--bs-dark-active-success\":\"#2c88af\",\"--bs-dark-active-info\":\"#75391d\",\"--bs-dark-active-warning\":\"#dba100\",\"--bs-dark-active-danger\":\"#32c7c2\",\"--bs-dark-active-dark\":\"#14172a\",\"--bs-dark-light-white\":\"#1c1c21\",\"--bs-dark-light-light\":\"#212121\",\"--bs-dark-light-primary\":\"#3d1e0f\",\"--bs-dark-light-secondary\":\"#000000\",\"--bs-dark-light-success\":\"#0d2735\",\"--bs-dark-light-info\":\"#361d0d\",\"--bs-dark-light-warning\":\"#420d00\",\"--bs-dark-light-danger\":\"#36180d\",\"--bs-dark-light-dark\":\"#262626\",\"--bs-dark-body-color\":\"#191d34\",\"--bs-dark-body-bg\":\"#54260a\",\"--bs-dark-gradient-1\":\"\",\"--bs-dark-gradient-2\":\"\",\"--variant-dark-bg\":\"#00000033\",\"--variant-dark-body-bg\":\"#330f01\",\"--variant-dark-body-bg-gradiant-1\":\"#ff990075\",\"--variant-dark-body-bg-gradiant-2\":\"#f000003f\",\"--variant-dark-button\":\"#00d4ff\",\"--variant-dark-scrollbar-thumb-hover\":\"#020202\",\"--variant-dark-support-button\":\"#ff5500a5\",\"--variant-dark-support-button-hover\":\"#004fb7\",\"--variant-dark-support-button-color\":\"#3b82f6\",\"--variant-dark-support-button-active\":\"#0351b7\",\"--variant-dark-support-button-active-hover\":\"#31a1e6\",\"--variant-dark-support-button-active-color\":\"#3b82f6\",\"--variant-dark-support-button-close\":\"#ff4c4c\",\"--variant-dark-support-button-close-color\":\"#ffffff\",\"--variant-dark-support-pre-menu\":\"#ba381193\",\"--variant-dark-support-pre-menu-color\":\"#ffffff\",\"--variant-dark-support-menu\":\"#272727\",\"--variant-dark-support-editor\":\"#2e2e2e\",\"--variant-dark-support-editor-color\":\"#2e2e2e\",\"--variant-dark-support-editor-toolbar\":\"#242424\",\"--variant-dark-support-editor-toolbar-color\":\"#ffffff\",\"--variant-dark-drawer\":\"#4d1c0060\",\"--variant-dark-footer-product-1\":\"#6b1d00a3\",\"--variant-dark-footer-product-2\":\"#7d36009b\",\"--variant-dark-button-nav-active-color\":\"#ffffff\",\"--variant-dark-footer-bg\":\"#ac220066\",\"--variant-dark-header-search\":\"#212121\",\"--variant-dark-header-search-color\":\"#ffffff\",\"--variant-dark-header-search-sticky\":\"#282828\",\"--variant-dark-header-search-color-sticky\":\"#2b2b2b\",\"--variant-dark-card-border\":\"#ffffff2b\",\"--variant-dark-header-button\":\"#ffffff\",\"--variant-dark-header-search-input\":\"#21212172\",\"csrf-token\":\"641106186dc767b691cdceae1d8c98990339f5f9c240406ef32c835479201341\",\"csrf_token\":\"undefined\"}', NULL, NULL, 1, NULL, '', 0, 0, 1, 'https://cfx.re/join/6r9ob4', 1, '', '0', '', '0', '0', '0', '0', NULL, 'oyav-Europe/Istanbul', 'SHA256', '^[a-zA-Z0-9_]{3,16}$', '1', '1', NULL, NULL, 1, 0, 1, 0, '0', NULL, NULL, 'Kredi', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, 0, 0, NULL, NULL, NULL, '<div>\n<div style=\"font-size:15px;color:#2f2936;padding:0;font-family:Helvetica Neue,Helvetica,sans-serif;width:100%;margin:0;background-color:#ffffff;\">\n    <table style=\"border-radius:4px;font-size:15px;color:#2f2936;border-collapse:separate;border-spacing:0;max-width:700px;font-family:Helvetica Neue,helvetica,sans-serif;border:1px solid #c7d0d4;padding:0;width:100%;margin:15px auto;background-color:#ffffff;\">\n    <tr>\n        <td style=\"text-align:center;padding:0;\">\n        <div style=\"padding:25px 0;font-size:14px;border-bottom:1px solid #dee7eb;\">\n            <table style=\"width:100%;margin-bottom:0;border-collapse:collapse;\">\n            <tr>\n                <td width=\"125\" style=\"text-align:center;\">\n                <h1 style=\"font-size:38px;letter-spacing:-1px;margin:0;line-height:42px;\">\n                    <img src=\"https://zonely.gen.tr/Files/Assets/img/logo.png\" style=\"width:300px;\">\n                </h1>\n                </td>\n                <td style=\"text-align:right;padding:0;\">\n                <span style=\"font-weight:600;font-size:14px;\">Account Verification</span><br>\n                <span style=\"font-size:14px;\">%username%</span>\n                </td>\n            </tr>\n            </table>\n        </div>\n        </td>\n    </tr>\n    <tr>\n        <td style=\"text-align:center;padding:0;\">\n        <div style=\"padding:30px 20px;background-color:#ffffff;text-align:left;max-width:600px;margin:0 auto;\">\n            <h3 style=\"font-size:22px;font-weight:500;margin:0 0 20px;\">Hello, %username%</h3>\n            <p>Welcome! Thank you for creating an account with us. To complete your registration, please verify your email address by clicking the button below.</p>\n            <p>If you did not sign up for this account, you can safely ignore this message.</p>\n            <div style=\"background:#f6f6f6;border-radius:10px;border:1px solid #dfdfdf;margin:35px auto;padding:40px;text-align:center;max-width:90%;\">\n            <p style=\"margin-bottom:20px;font-size:16px;\">Click the button below to verify your email:</p>\n            <a href=\"%url%\" target=\"_blank\" rel=\"noopener noreferrer\" style=\"display:inline-block;padding:15px 35px;background-color:#4CAF50;color:#ffffff;font-size:18px;font-weight:500;text-decoration:none;border-radius:50px;\">\n                Verify My Email\n            </a>\n            </div>\n        </div>\n        </td>\n    </tr>\n    <tr>\n        <td style=\"text-align:left;padding:20px;max-width:600px;margin:0 auto;border-top:1px solid #e7ebee;\">\n        <a href=\"%url%\" target=\"_blank\" rel=\"noopener noreferrer\" style=\"float:right;font-weight:500;text-decoration:none;color:#687276;margin-left:20px;\">Account Login</a>\n        <a href=\"%url%/support\" target=\"_blank\" rel=\"noopener noreferrer\" style=\"font-weight:500;text-decoration:none;color:#687276;\">Support</a>\n        </td>\n    </tr>\n    </table>\n</div>\n</div>');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `sliders`
--

CREATE TABLE `sliders` (
  `id` int(11) NOT NULL,
  `row_order` int(11) DEFAULT NULL,
  `name` text DEFAULT NULL,
  `content` text DEFAULT NULL,
  `image` text DEFAULT NULL,
  `image_type` text DEFAULT NULL,
  `userid` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `image2` text DEFAULT NULL,
  `image_type2` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `specialpages`
--

CREATE TABLE `specialpages` (
  `id` int(11) NOT NULL,
  `row_order` int(11) DEFAULT NULL,
  `name` text DEFAULT NULL,
  `tag` text DEFAULT NULL,
  `content` text DEFAULT NULL,
  `userid` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT '1000-01-01 00:00:00'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `spinwin`
--

CREATE TABLE `spinwin` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `price` int(4) UNSIGNED NOT NULL DEFAULT 5,
  `duration` int(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Tablo döküm verisi `spinwin`
--

INSERT INTO `spinwin` (`id`, `title`, `slug`, `price`, `duration`) VALUES
(1, 'Ücretsiz Felek #1', 'ucretsiz-felek-1', 0, 24);

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `spinwinawards`
--

CREATE TABLE `spinwinawards` (
  `id` int(11) NOT NULL,
  `spinwin_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `chance` int(3) UNSIGNED NOT NULL,
  `type` enum('1','2','3') NOT NULL DEFAULT '1',
  `award` int(11) NOT NULL,
  `color` varchar(32) NOT NULL DEFAULT '#000000'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Tablo döküm verisi `spinwinawards`
--

INSERT INTO `spinwinawards` (`id`, `spinwin_id`, `title`, `chance`, `type`, `award`, `color`) VALUES
(6, 1, '5 TL', 2, '1', 4, '#FF5733'),
(7, 1, '10 TL', 1, '1', 10, '#FFFF33'),
(8, 1, 'Pas', 49, '3', 0, '#000000'),
(9, 1, '15 TL', 0, '1', 15, '#C900FF'),
(10, 1, 'Pas', 48, '3', 0, '#000000');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `sql_logs`
--

CREATE TABLE `sql_logs` (
  `id` int(11) NOT NULL,
  `row_order` int(11) DEFAULT NULL,
  `action_type` varchar(20) DEFAULT NULL,
  `executed_sql` text DEFAULT NULL,
  `executed_by` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `status`
--

CREATE TABLE `status` (
  `id` int(11) NOT NULL,
  `userid` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `ip` varchar(255) NOT NULL,
  `port` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `row_order` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `status_logs`
--

CREATE TABLE `status_logs` (
  `id` int(11) NOT NULL,
  `status_id` int(11) NOT NULL,
  `status` enum('up','down') NOT NULL,
  `checked_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `suggessionsmessages`
--

CREATE TABLE `suggessionsmessages` (
  `id` int(11) NOT NULL,
  `row_order` int(11) DEFAULT NULL,
  `userid` int(11) DEFAULT NULL,
  `suggestionsid` int(11) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `updates_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `suggestions`
--

CREATE TABLE `suggestions` (
  `id` int(11) NOT NULL,
  `row_order` int(11) DEFAULT NULL,
  `userid` int(11) DEFAULT NULL,
  `categoryid` int(11) DEFAULT NULL,
  `name` text DEFAULT NULL,
  `slug` text DEFAULT NULL,
  `content` text DEFAULT NULL,
  `views` int(11) DEFAULT 0,
  `likes` int(11) DEFAULT 0,
  `dislikes` int(11) DEFAULT 0,
  `updated_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `suggestionscategories`
--

CREATE TABLE `suggestionscategories` (
  `id` int(11) NOT NULL,
  `row_order` int(11) DEFAULT NULL,
  `userid` int(11) DEFAULT NULL,
  `name` text DEFAULT NULL,
  `slug` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `supportanswers`
--

CREATE TABLE `supportanswers` (
  `id` int(11) NOT NULL,
  `row_order` int(11) DEFAULT NULL,
  `userid` int(11) DEFAULT NULL,
  `created_at` date DEFAULT '1000-01-01',
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `supportbanneds`
--

CREATE TABLE `supportbanneds` (
  `id` int(11) NOT NULL,
  `support_id` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT '1000-01-01 00:00:00'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `supportcategories`
--

CREATE TABLE `supportcategories` (
  `id` int(11) NOT NULL,
  `row_order` int(11) DEFAULT NULL,
  `userid` int(11) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `created_at` date DEFAULT '1000-01-01'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `supportmsgs`
--

CREATE TABLE `supportmsgs` (
  `id` int(11) NOT NULL,
  `userid` int(11) NOT NULL,
  `support_id` int(11) UNSIGNED NOT NULL DEFAULT 0,
  `message` text NOT NULL,
  `location` enum('1','2') NOT NULL DEFAULT '1',
  `created_at` datetime NOT NULL DEFAULT '1000-01-01 00:00:00'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `supports`
--

CREATE TABLE `supports` (
  `id` int(11) NOT NULL,
  `row_order` int(11) DEFAULT NULL,
  `ipAdress` text DEFAULT NULL,
  `userid` int(11) NOT NULL,
  `categoryID` int(11) NOT NULL,
  `serverID` int(11) DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `statusID` enum('0','1','2','3','4') NOT NULL DEFAULT '1',
  `readed` enum('0','1') NOT NULL DEFAULT '0',
  `cookie` text DEFAULT NULL,
  `updated_at` datetime NOT NULL DEFAULT '1000-01-01 00:00:00',
  `created_at` datetime NOT NULL DEFAULT '1000-01-01 00:00:00'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `support_presence`
--

CREATE TABLE `support_presence` (
  `support_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `role` enum('agent','user') NOT NULL,
  `last_seen` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `support_typing`
--

CREATE TABLE `support_typing` (
  `support_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `role` enum('agent','user') NOT NULL,
  `typing_until` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `talk`
--

CREATE TABLE `talk` (
  `id` int(11) NOT NULL,
  `senderID` int(255) NOT NULL,
  `goatID` int(255) NOT NULL,
  `title` text NOT NULL,
  `content` text NOT NULL,
  `checkType` int(11) NOT NULL DEFAULT 0,
  `updated_at` datetime NOT NULL DEFAULT '1000-01-01 00:00:00',
  `created_at` datetime NOT NULL DEFAULT '1000-01-01 00:00:00'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `talkers`
--

CREATE TABLE `talkers` (
  `id` int(11) NOT NULL,
  `talkID` int(255) NOT NULL,
  `userid` int(255) NOT NULL,
  `messageContent` text NOT NULL,
  `updated_at` datetime DEFAULT '1000-01-01 00:00:00',
  `created_at` datetime NOT NULL DEFAULT '1000-01-01 00:00:00'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `tfarecovers`
--

CREATE TABLE `tfarecovers` (
  `userid` int(11) NOT NULL,
  `token` char(32) DEFAULT NULL,
  `created_ip` varchar(40) NOT NULL DEFAULT '127.0.0.1',
  `expiry_at` datetime NOT NULL DEFAULT '1000-01-01 00:00:00',
  `created_at` datetime NOT NULL DEFAULT '1000-01-01 00:00:00'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `updates`
--

CREATE TABLE `updates` (
  `id` int(11) NOT NULL,
  `row_order` int(11) DEFAULT NULL,
  `userid` int(255) NOT NULL,
  `productid` int(255) NOT NULL,
  `version` text NOT NULL,
  `content` text NOT NULL,
  `downloads` int(11) NOT NULL DEFAULT 0,
  `downloadURL` text NOT NULL,
  `created_at` datetime NOT NULL DEFAULT '1000-01-01 00:00:00'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `uptime`
--

CREATE TABLE `uptime` (
  `id` int(11) NOT NULL,
  `serverID` int(255) NOT NULL,
  `status` int(11) NOT NULL DEFAULT 0,
  `online` int(11) NOT NULL DEFAULT 0,
  `expiry_at` datetime NOT NULL DEFAULT '1000-01-01 00:00:00',
  `created_at` datetime NOT NULL DEFAULT '1000-01-01 00:00:00'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `userinfo`
--

CREATE TABLE `userinfo` (
  `userid` int(11) NOT NULL,
  `subname` varchar(255) NOT NULL,
  `lastname` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `adress` text DEFAULT NULL,
  `tcno` text DEFAULT NULL,
  `created_at` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `users`
--

CREATE TABLE `users` (
  `id` int(10) UNSIGNED NOT NULL,
  `external_id` varchar(191) DEFAULT NULL,
  `uuid` char(36) NOT NULL,
  `username` varchar(191) NOT NULL,
  `email` varchar(191) NOT NULL,
  `name_first` varchar(191) DEFAULT NULL,
  `name_last` varchar(191) DEFAULT NULL,
  `password` text NOT NULL,
  `remember_token` varchar(191) DEFAULT NULL,
  `language` char(5) NOT NULL DEFAULT 'en',
  `root_admin` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
  `staff` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `use_totp` tinyint(3) UNSIGNED NOT NULL,
  `totp_secret` text DEFAULT NULL,
  `totp_authenticated_at` timestamp NULL DEFAULT NULL,
  `gravatar` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `role` smallint(6) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `userskey`
--

CREATE TABLE `userskey` (
  `userid` int(11) NOT NULL,
  `secretKey` char(16) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `userslist`
--

CREATE TABLE `userslist` (
  `id` int(11) NOT NULL,
  `uuid` text DEFAULT NULL,
  `row_order` int(11) DEFAULT NULL,
  `subname` varchar(255) NOT NULL DEFAULT '0',
  `lastname` varchar(255) DEFAULT NULL,
  `nick` text DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `discord_id` text DEFAULT NULL,
  `avatar` text DEFAULT NULL,
  `google_avatar` text DEFAULT NULL,
  `userperms` text DEFAULT NULL,
  `header_background` text DEFAULT NULL,
  `header_background_type` text DEFAULT NULL,
  `avatar_background` text DEFAULT NULL,
  `avatar_background_type` text DEFAULT NULL,
  `body_background` text DEFAULT NULL,
  `body_background_type` text DEFAULT NULL,
  `lastlogin` datetime DEFAULT '1000-01-01 00:00:00',
  `is_logged` smallint(6) NOT NULL DEFAULT 0,
  `credit` int(5) UNSIGNED NOT NULL DEFAULT 0,
  `gold` int(255) DEFAULT 0,
  `gift_gold` int(255) DEFAULT 0,
  `tfa_status` enum('0','1') NOT NULL DEFAULT '0',
  `created_ip` varchar(40) NOT NULL DEFAULT '127.0.0.1',
  `linkvertise_gold` int(255) DEFAULT 0,
  `hwid` text DEFAULT NULL,
  `has_session` text DEFAULT NULL,
  `ip` text DEFAULT NULL,
  `x` text DEFAULT NULL,
  `y` text DEFAULT NULL,
  `z` text DEFAULT NULL,
  `world` text DEFAULT NULL,
  `regip` text DEFAULT NULL,
  `yaw` text DEFAULT NULL,
  `pitch` text DEFAULT NULL,
  `totp` text DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT '1000-01-01 00:00:00',
  `cfxre_id` text DEFAULT NULL,
  `cfxre_username` text DEFAULT NULL,
  `roblox_username` text DEFAULT NULL,
  `roblox_id` text DEFAULT NULL,
  `steam_id` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `userssesions`
--

CREATE TABLE `userssesions` (
  `id` int(11) NOT NULL,
  `userid` int(11) NOT NULL,
  `loginToken` char(32) DEFAULT NULL,
  `created_ip` varchar(40) NOT NULL DEFAULT '127.0.0.1',
  `expiry_at` datetime NOT NULL DEFAULT '1000-01-01 00:00:00',
  `created_at` datetime NOT NULL DEFAULT '1000-01-01 00:00:00',
  `userAgent` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `users_areas`
--

CREATE TABLE `users_areas` (
  `id` int(11) NOT NULL,
  `userid` int(11) NOT NULL,
  `area_id` int(11) NOT NULL,
  `value` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `user_verifications`
--

CREATE TABLE `user_verifications` (
  `id` int(11) NOT NULL,
  `userid` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `created_at` datetime NOT NULL,
  `verified` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `variants`
--

CREATE TABLE `variants` (
  `id` int(10) UNSIGNED NOT NULL,
  `userid` int(10) UNSIGNED NOT NULL,
  `identifier` varchar(100) NOT NULL,
  `name` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `type` enum('text','number','dropdown') NOT NULL,
  `row_order` int(11) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `variant_options`
--

CREATE TABLE `variant_options` (
  `id` int(10) UNSIGNED NOT NULL,
  `variant_id` int(10) UNSIGNED NOT NULL,
  `option_name` varchar(150) NOT NULL,
  `option_value` varchar(150) NOT NULL,
  `option_price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `row_order` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `visitors`
--

CREATE TABLE `visitors` (
  `id` int(11) NOT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `visit_time` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `votepage`
--

CREATE TABLE `votepage` (
  `id` int(11) NOT NULL,
  `row_order` int(11) DEFAULT NULL,
  `name` text DEFAULT NULL,
  `url` text DEFAULT NULL,
  `userid` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `votes`
--

CREATE TABLE `votes` (
  `id` int(11) NOT NULL,
  `mcNick` text NOT NULL,
  `ipAdress` text NOT NULL,
  `serverID` int(255) NOT NULL,
  `lastDate` datetime NOT NULL DEFAULT '1000-01-01 00:00:00',
  `created_at` datetime NOT NULL DEFAULT '1000-01-01 00:00:00'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `votespayment`
--

CREATE TABLE `votespayment` (
  `id` int(11) NOT NULL,
  `serverID` int(255) NOT NULL,
  `userid` int(255) NOT NULL,
  `apiID` varchar(255) NOT NULL DEFAULT 'other',
  `title` varchar(255) NOT NULL,
  `type` enum('1','2','3') NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `votespaymentsettings`
--

CREATE TABLE `votespaymentsettings` (
  `id` int(11) NOT NULL,
  `serverID` int(255) NOT NULL,
  `userid` int(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `variables` text NOT NULL,
  `status` enum('0','1') NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `warnings`
--

CREATE TABLE `warnings` (
  `id` int(11) NOT NULL,
  `row_order` int(11) DEFAULT NULL,
  `target` varchar(255) NOT NULL,
  `type` enum('WARNING','IP_WARNING','HWID_WARNING') NOT NULL,
  `reason` text DEFAULT NULL,
  `executor` varchar(255) NOT NULL,
  `server` varchar(255) DEFAULT NULL,
  `date` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `wCosmetics`
--

CREATE TABLE `wCosmetics` (
  `name` varchar(32) NOT NULL,
  `cosmetics` text DEFAULT NULL,
  `selected` text DEFAULT NULL,
  `petSettings` text DEFAULT NULL,
  `companionsNames` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `webhooks`
--

CREATE TABLE `webhooks` (
  `id` int(11) NOT NULL,
  `row_order` text DEFAULT NULL,
  `userid` int(11) DEFAULT NULL,
  `botName` text DEFAULT NULL,
  `botAvatar` text DEFAULT NULL,
  `data` text DEFAULT NULL,
  `webhook` text DEFAULT NULL,
  `webhookurl` text DEFAULT NULL,
  `type` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `zonely_cache`
--

CREATE TABLE `zonely_cache` (
  `name` varchar(16) NOT NULL,
  `uuid` varchar(36) DEFAULT NULL,
  `timestamp` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `zonely_cooldowns`
--

CREATE TABLE `zonely_cooldowns` (
  `uuid` varchar(36) NOT NULL,
  `group_name` varchar(36) NOT NULL,
  `creation_time` bigint(20) NOT NULL,
  `duration` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `zonely_custom_skins`
--

CREATE TABLE `zonely_custom_skins` (
  `name` varchar(36) NOT NULL,
  `display_name` text DEFAULT NULL,
  `value` text NOT NULL,
  `signature` text NOT NULL,
  `product_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `zonely_perms_actions`
--

CREATE TABLE `zonely_perms_actions` (
  `id` int(11) NOT NULL,
  `time` bigint(20) NOT NULL,
  `actor_uuid` varchar(36) NOT NULL,
  `actor_name` varchar(100) NOT NULL,
  `type` char(1) NOT NULL,
  `acted_uuid` varchar(36) NOT NULL,
  `acted_name` varchar(36) NOT NULL,
  `action` varchar(300) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `zonely_perms_groups`
--

CREATE TABLE `zonely_perms_groups` (
  `id` int(11) NOT NULL,
  `userid` int(11) DEFAULT NULL,
  `name` varchar(36) NOT NULL,
  `default_role` text DEFAULT NULL,
  `web_perms` text DEFAULT NULL,
  `re_applied` text DEFAULT NULL,
  `banned_role` text DEFAULT NULL,
  `muted_role` text DEFAULT NULL,
  `html` text DEFAULT NULL,
  `duration` text DEFAULT NULL,
  `created_at` datetime DEFAULT '1000-01-01 00:00:00',
  `frame` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `zonely_perms_groups`
--

INSERT INTO `zonely_perms_groups` (`id`, `userid`, `name`, `default_role`, `web_perms`, `re_applied`, `banned_role`, `muted_role`, `html`, `duration`, `created_at`, `frame`) VALUES
(1, 1, 'sahip', '0', '[\"support\",\"supportcenter\",\"consultations\",\"ai\",\"comments\",\"reports\",\"domains\",\"broadcasts\",\"notifications\",\"giveaways\",\"introductions\",\"products\",\"golds\",\"hosting\",\"licenses\",\"updates\",\"pays\",\"users\",\"perms\",\"roleperms\",\"engellemeler\",\"references\",\"reviews\",\"settings\",\"generalsettings\",\"shopsettings\",\"webhooks\",\"supportsettings\",\"mail\",\"maileditor\",\"pages\",\"routefilters\",\"themeeditor\",\"themesettings\",\"upgrades\",\"addons\",\"logs\",\"backups\",\"currencies\",\"roadmaps\",\"menus\",\"apikeys\",\"seo\",\"packets\",\"question\",\"servers\",\"specialpages\",\"games\",\"seasons\",\"areas\",\"appeals\",\"redemptions\",\"histories\",\"goals\",\"votes\",\"sliders\",\"languages\",\"variants\",\"auctions\",\"footer\",\"css\",\"status\",\"creditdisplay\",\"campaing\",\"suggestions\",\"convert\"]', '1', '0', '0', '<span class=\"role-prefix pfx-chip\" data-pfx-text=\"Site Sahibi\" data-pfx-style=\"soft\" data-pfx-color=\"#ef4444\" style=\"display:inline-flex;align-items:center;gap:.35rem;padding:.2rem .56rem;border-radius:.6rem;border:1px solid transparent;user-select:none;background:rgba(239,68,68,0.18); border-color:rgba(239,68,68,0.35);color:#ef4444;\">Site Sahibi</span> <span class=\"role-name\" data-name-style=\"solid\" data-name-value=\"#ef4444\" style=\"color:#ef4444;text-shadow:none;\">%username%</span>', NULL, '2025-10-06 16:11:26', NULL),
(36, 1, 'üye', '1', 'null', '', '', '', '<span class=\"role-prefix pfx-chip\" data-pfx-text=\"Üye\" data-pfx-style=\"outline\" data-pfx-color=\"#b3b3b3\" style=\"display:inline-flex;align-items:center;gap:.35rem;padding:.2rem .56rem;border-radius:.6rem;border:1px solid transparent;user-select:none;background:transparent;border-color:#b3b3b3;color:#b3b3b3;\">Üye</span> <span class=\"role-name\" data-name-style=\"solid\" data-name-value=\"#94a3b8\" style=\"color:#94a3b8;text-shadow:none;\">%username%</span>', NULL, '2025-10-06 16:11:26', NULL);

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `zonely_perms_group_permissions`
--

CREATE TABLE `zonely_perms_group_permissions` (
  `id` int(11) NOT NULL,
  `name` varchar(36) NOT NULL,
  `row_order` int(11) DEFAULT NULL,
  `permission` varchar(200) NOT NULL,
  `value` tinyint(1) NOT NULL,
  `server` varchar(36) NOT NULL,
  `world` varchar(64) NOT NULL,
  `expiry` bigint(20) NOT NULL,
  `contexts` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `zonely_perms_group_permissions`
--

INSERT INTO `zonely_perms_group_permissions` (`id`, `name`, `row_order`, `permission`, `value`, `server`, `world`, `expiry`, `contexts`) VALUES
(1, 'sahip', 1, 'group.sahip', 1, 'global', 'global', 0, '{}'),
(2, 'üye', 1, 'displayname.', 1, 'global', 'global', 0, '{}'),
(3, 'üye', 2, 'prefix.0.', 1, 'global', 'global', 0, '{}'),
(4, 'üye', 3, 'group.üye', 1, 'global', 'global', 0, '{}'),
(5, 'sahip', 0, 'weight.0', 1, 'global', 'global', 0, '{}'),
(6, 'üye', 0, 'weight.1', 1, 'global', 'global', 0, '{}');

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `zonely_perms_messenger`
--

CREATE TABLE `zonely_perms_messenger` (
  `id` int(11) NOT NULL,
  `time` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `msg` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `zonely_perms_players`
--

CREATE TABLE `zonely_perms_players` (
  `uuid` varchar(36) NOT NULL,
  `username` varchar(16) NOT NULL,
  `userid` int(11) DEFAULT NULL,
  `primary_group` varchar(36) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `zonely_perms_players`
--


-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `zonely_perms_tracks`
--

CREATE TABLE `zonely_perms_tracks` (
  `name` varchar(36) NOT NULL,
  `groups` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `zonely_perms_user_permissions`
--

CREATE TABLE `zonely_perms_user_permissions` (
  `id` int(11) NOT NULL,
  `row_order` int(11) DEFAULT NULL,
  `uuid` varchar(36) NOT NULL,
  `permission` varchar(200) NOT NULL,
  `value` tinyint(1) NOT NULL,
  `server` varchar(36) NOT NULL,
  `world` varchar(64) NOT NULL,
  `expiry` bigint(20) NOT NULL,
  `contexts` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Tablo döküm verisi `zonely_perms_user_permissions`
--


-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `zonely_players`
--

CREATE TABLE `zonely_players` (
  `uuid` varchar(36) NOT NULL,
  `skin_identifier` varchar(2083) DEFAULT NULL,
  `skin_variant` varchar(20) DEFAULT NULL,
  `skin_type` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `zonely_player_favourites`
--

CREATE TABLE `zonely_player_favourites` (
  `uuid` varchar(36) NOT NULL,
  `timestamp` bigint(20) NOT NULL,
  `skin_identifier` varchar(2083) NOT NULL,
  `skin_variant` varchar(20) DEFAULT NULL,
  `skin_type` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `zonely_player_history`
--

CREATE TABLE `zonely_player_history` (
  `uuid` varchar(36) NOT NULL,
  `timestamp` bigint(20) NOT NULL,
  `skin_identifier` varchar(2083) NOT NULL,
  `skin_variant` varchar(20) DEFAULT NULL,
  `skin_type` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `zonely_player_skins`
--

CREATE TABLE `zonely_player_skins` (
  `uuid` varchar(36) NOT NULL,
  `last_known_name` varchar(16) DEFAULT NULL,
  `value` text NOT NULL,
  `signature` text NOT NULL,
  `timestamp` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `zonely_skins`
--

CREATE TABLE `zonely_skins` (
  `id` int(11) NOT NULL,
  `userid` int(11) NOT NULL,
  `name` text DEFAULT NULL,
  `type` text DEFAULT NULL,
  `license_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `zonely_url_index`
--

CREATE TABLE `zonely_url_index` (
  `url` varchar(266) NOT NULL,
  `skin_variant` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Tablo için tablo yapısı `zonely_url_skins`
--

CREATE TABLE `zonely_url_skins` (
  `url` varchar(266) NOT NULL,
  `mine_skin_id` varchar(36) DEFAULT NULL,
  `value` text NOT NULL,
  `signature` text NOT NULL,
  `skin_variant` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dökümü yapılmış tablolar için indeksler
--

--
-- Tablo için indeksler `afk`
--
ALTER TABLE `afk`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `allocations`
--
ALTER TABLE `allocations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `allocations_node_id_ip_port_unique` (`node_id`,`ip`,`port`),
  ADD KEY `allocations_server_id_foreign` (`server_id`);

--
-- Tablo için indeksler `appeals`
--
ALTER TABLE `appeals`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `appeal_answers`
--
ALTER TABLE `appeal_answers`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `appeal_questions`
--
ALTER TABLE `appeal_questions`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `areas`
--
ALTER TABLE `areas`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `auctionservers`
--
ALTER TABLE `auctionservers`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `auction_items`
--
ALTER TABLE `auction_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_server` (`server_id`),
  ADD KEY `idx_approved` (`approved`),
  ADD KEY `idx_creator` (`creator_id`),
  ADD KEY `idx_buyer` (`buyer_user_id`);

--
-- Tablo için indeksler `available_eggs`
--
ALTER TABLE `available_eggs`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `backups`
--
ALTER TABLE `backups`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `banneds`
--
ALTER TABLE `banneds`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `broadcasts`
--
ALTER TABLE `broadcasts`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `broadcastscategories`
--
ALTER TABLE `broadcastscategories`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `broadcastscomments`
--
ALTER TABLE `broadcastscomments`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `broadcaststags`
--
ALTER TABLE `broadcaststags`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `campaings`
--
ALTER TABLE `campaings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_user_week_dates` (`userid`,`week`),
  ADD KEY `idx_user` (`userid`);

--
-- Tablo için indeksler `cartproducts`
--
ALTER TABLE `cartproducts`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `carts`
--
ALTER TABLE `carts`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `choosewin`
--
ALTER TABLE `choosewin`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `choosewinhistory`
--
ALTER TABLE `choosewinhistory`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `choosewinitem`
--
ALTER TABLE `choosewinitem`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `commentlist`
--
ALTER TABLE `commentlist`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `consultations`
--
ALTER TABLE `consultations`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `consultationsmessages`
--
ALTER TABLE `consultationsmessages`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `consultationssections`
--
ALTER TABLE `consultationssections`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `credits`
--
ALTER TABLE `credits`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `credits_process`
--
ALTER TABLE `credits_process`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `currencies`
--
ALTER TABLE `currencies`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `databases`
--
ALTER TABLE `databases`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `databases_database_host_id_username_unique` (`database_host_id`,`username`),
  ADD UNIQUE KEY `databases_database_host_id_server_id_database_unique` (`database_host_id`,`server_id`,`database`),
  ADD KEY `databases_server_id_foreign` (`server_id`);

--
-- Tablo için indeksler `discordlogged`
--
ALTER TABLE `discordlogged`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `dns`
--
ALTER TABLE `dns`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `domains`
--
ALTER TABLE `domains`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `eggs`
--
ALTER TABLE `eggs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `service_options_uuid_unique` (`uuid`),
  ADD KEY `service_options_nest_id_foreign` (`nest_id`),
  ADD KEY `eggs_config_from_foreign` (`config_from`),
  ADD KEY `eggs_copy_script_from_foreign` (`copy_script_from`);

--
-- Tablo için indeksler `egg_variables`
--
ALTER TABLE `egg_variables`
  ADD PRIMARY KEY (`id`),
  ADD KEY `service_variables_egg_id_foreign` (`egg_id`);

--
-- Tablo için indeksler `expiries`
--
ALTER TABLE `expiries`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `faqs`
--
ALTER TABLE `faqs`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `footermenus`
--
ALTER TABLE `footermenus`
  ADD PRIMARY KEY (`id`),
  ADD KEY `parent_id` (`parent_id`);

--
-- Tablo için indeksler `forks`
--
ALTER TABLE `forks`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `games`
--
ALTER TABLE `games`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `giveaway`
--
ALTER TABLE `giveaway`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `giveawaydesk`
--
ALTER TABLE `giveawaydesk`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `giveawayproducts`
--
ALTER TABLE `giveawayproducts`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `giveawayusers`
--
ALTER TABLE `giveawayusers`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `goals`
--
ALTER TABLE `goals`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `golds`
--
ALTER TABLE `golds`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `headercontents`
--
ALTER TABLE `headercontents`
  ADD PRIMARY KEY (`id`),
  ADD KEY `board_id` (`board_id`),
  ADD KEY `parent_item_id` (`parent_item_id`);

--
-- Tablo için indeksler `headertabs`
--
ALTER TABLE `headertabs`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `helpcenter`
--
ALTER TABLE `helpcenter`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `helptopics`
--
ALTER TABLE `helptopics`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `hostingnodes`
--
ALTER TABLE `hostingnodes`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `image`
--
ALTER TABLE `image`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `inbox`
--
ALTER TABLE `inbox`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `introductions`
--
ALTER TABLE `introductions`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `ipbans`
--
ALTER TABLE `ipbans`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `ips`
--
ALTER TABLE `ips`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `languages`
--
ALTER TABLE `languages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_userid` (`userid`),
  ADD KEY `idx_row_order` (`row_order`);

--
-- Tablo için indeksler `lastcredits`
--
ALTER TABLE `lastcredits`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `lastedbuys`
--
ALTER TABLE `lastedbuys`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `lastedspinwin`
--
ALTER TABLE `lastedspinwin`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `licenses`
--
ALTER TABLE `licenses`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `mailer`
--
ALTER TABLE `mailer`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `menus`
--
ALTER TABLE `menus`
  ADD PRIMARY KEY (`id`),
  ADD KEY `parent_id` (`parent_id`);

--
-- Tablo için indeksler `mutes`
--
ALTER TABLE `mutes`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `online`
--
ALTER TABLE `online`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `onlineuserslist`
--
ALTER TABLE `onlineuserslist`
  ADD PRIMARY KEY (`userid`);

--
-- Tablo için indeksler `orderproducts`
--
ALTER TABLE `orderproducts`
  ADD PRIMARY KEY (`orderID`,`productid`);

--
-- Tablo için indeksler `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `pages`
--
ALTER TABLE `pages`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `payment`
--
ALTER TABLE `payment`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `paymentlist`
--
ALTER TABLE `paymentlist`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `paymentsettings`
--
ALTER TABLE `paymentsettings`
  ADD PRIMARY KEY (`slug`);

--
-- Tablo için indeksler `perms_legacy_20251006_161126`
--
ALTER TABLE `perms_legacy_20251006_161126`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `players`
--
ALTER TABLE `players`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `plugin_servers`
--
ALTER TABLE `plugin_servers`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `popup`
--
ALTER TABLE `popup`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `productcategories`
--
ALTER TABLE `productcategories`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `productcoupons`
--
ALTER TABLE `productcoupons`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `productcouponslasts`
--
ALTER TABLE `productcouponslasts`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `productlicenses`
--
ALTER TABLE `productlicenses`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `productpackets`
--
ALTER TABLE `productpackets`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `profiles`
--
ALTER TABLE `profiles`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `pterodactylusers`
--
ALTER TABLE `pterodactylusers`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `punishments`
--
ALTER TABLE `punishments`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `reader`
--
ALTER TABLE `reader`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `recovers`
--
ALTER TABLE `recovers`
  ADD PRIMARY KEY (`userid`),
  ADD UNIQUE KEY `token` (`token`);

--
-- Tablo için indeksler `redemptions`
--
ALTER TABLE `redemptions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `code` (`code`);

--
-- Tablo için indeksler `redemptions_usage`
--
ALTER TABLE `redemptions_usage`
  ADD PRIMARY KEY (`id`),
  ADD KEY `userid` (`userid`),
  ADD KEY `redemption_id` (`redemption_id`);

--
-- Tablo için indeksler `reports`
--
ALTER TABLE `reports`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `roadmaps`
--
ALTER TABLE `roadmaps`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `bolum_id` (`bolum_id`);

--
-- Tablo için indeksler `roadmapssections`
--
ALTER TABLE `roadmapssections`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `routefilters`
--
ALTER TABLE `routefilters`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `seasons`
--
ALTER TABLE `seasons`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `seo_settings`
--
ALTER TABLE `seo_settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `route` (`route`);

--
-- Tablo için indeksler `servers`
--
ALTER TABLE `servers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `servers_uuid_unique` (`uuid`),
  ADD UNIQUE KEY `servers_uuidshort_unique` (`uuidShort`),
  ADD UNIQUE KEY `servers_allocation_id_unique` (`allocation_id`),
  ADD UNIQUE KEY `servers_external_id_unique` (`external_id`),
  ADD KEY `servers_node_id_foreign` (`node_id`),
  ADD KEY `servers_owner_id_foreign` (`owner_id`),
  ADD KEY `servers_nest_id_foreign` (`nest_id`),
  ADD KEY `servers_egg_id_foreign` (`egg_id`);

--
-- Tablo için indeksler `server_transfers`
--
ALTER TABLE `server_transfers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `server_transfers_server_id_foreign` (`server_id`);

--
-- Tablo için indeksler `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `rayID` (`rayID`);

--
-- Tablo için indeksler `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `sliders`
--
ALTER TABLE `sliders`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `specialpages`
--
ALTER TABLE `specialpages`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `spinwin`
--
ALTER TABLE `spinwin`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `title` (`title`);

--
-- Tablo için indeksler `spinwinawards`
--
ALTER TABLE `spinwinawards`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `sql_logs`
--
ALTER TABLE `sql_logs`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `status`
--
ALTER TABLE `status`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `status_logs`
--
ALTER TABLE `status_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `status_id` (`status_id`);

--
-- Tablo için indeksler `suggessionsmessages`
--
ALTER TABLE `suggessionsmessages`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `suggestions`
--
ALTER TABLE `suggestions`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `suggestionscategories`
--
ALTER TABLE `suggestionscategories`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `supportanswers`
--
ALTER TABLE `supportanswers`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `supportbanneds`
--
ALTER TABLE `supportbanneds`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `supportcategories`
--
ALTER TABLE `supportcategories`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `supportmsgs`
--
ALTER TABLE `supportmsgs`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `supports`
--
ALTER TABLE `supports`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `support_presence`
--
ALTER TABLE `support_presence`
  ADD PRIMARY KEY (`support_id`,`user_id`,`role`),
  ADD KEY `idx_seen` (`last_seen`);

--
-- Tablo için indeksler `support_typing`
--
ALTER TABLE `support_typing`
  ADD PRIMARY KEY (`support_id`,`user_id`,`role`),
  ADD KEY `idx_typ` (`typing_until`);

--
-- Tablo için indeksler `talk`
--
ALTER TABLE `talk`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `talkers`
--
ALTER TABLE `talkers`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `tfarecovers`
--
ALTER TABLE `tfarecovers`
  ADD PRIMARY KEY (`userid`),
  ADD UNIQUE KEY `token` (`token`);

--
-- Tablo için indeksler `updates`
--
ALTER TABLE `updates`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `uptime`
--
ALTER TABLE `uptime`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `userinfo`
--
ALTER TABLE `userinfo`
  ADD PRIMARY KEY (`userid`);

--
-- Tablo için indeksler `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_uuid_unique` (`uuid`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD UNIQUE KEY `users_username_unique` (`username`),
  ADD KEY `users_external_id_index` (`external_id`);

--
-- Tablo için indeksler `userskey`
--
ALTER TABLE `userskey`
  ADD PRIMARY KEY (`userid`);

--
-- Tablo için indeksler `userslist`
--
ALTER TABLE `userslist`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `userssesions`
--
ALTER TABLE `userssesions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `loginToken` (`loginToken`);

--
-- Tablo için indeksler `users_areas`
--
ALTER TABLE `users_areas`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `user_verifications`
--
ALTER TABLE `user_verifications`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `userid` (`userid`);

--
-- Tablo için indeksler `variants`
--
ALTER TABLE `variants`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`userid`);

--
-- Tablo için indeksler `variant_options`
--
ALTER TABLE `variant_options`
  ADD PRIMARY KEY (`id`),
  ADD KEY `variant_id` (`variant_id`);

--
-- Tablo için indeksler `visitors`
--
ALTER TABLE `visitors`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `votepage`
--
ALTER TABLE `votepage`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `votes`
--
ALTER TABLE `votes`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `votespayment`
--
ALTER TABLE `votespayment`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `votespaymentsettings`
--
ALTER TABLE `votespaymentsettings`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `warnings`
--
ALTER TABLE `warnings`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `wCosmetics`
--
ALTER TABLE `wCosmetics`
  ADD PRIMARY KEY (`name`),
  ADD KEY `namex` (`name`);

--
-- Tablo için indeksler `webhooks`
--
ALTER TABLE `webhooks`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `zonely_cache`
--
ALTER TABLE `zonely_cache`
  ADD PRIMARY KEY (`name`);

--
-- Tablo için indeksler `zonely_cooldowns`
--
ALTER TABLE `zonely_cooldowns`
  ADD PRIMARY KEY (`uuid`,`group_name`);

--
-- Tablo için indeksler `zonely_custom_skins`
--
ALTER TABLE `zonely_custom_skins`
  ADD PRIMARY KEY (`name`);

--
-- Tablo için indeksler `zonely_perms_actions`
--
ALTER TABLE `zonely_perms_actions`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `zonely_perms_groups`
--
ALTER TABLE `zonely_perms_groups`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `zonely_perms_group_permissions`
--
ALTER TABLE `zonely_perms_group_permissions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `zonely_perms_group_permissions_name` (`name`);

--
-- Tablo için indeksler `zonely_perms_messenger`
--
ALTER TABLE `zonely_perms_messenger`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `zonely_perms_players`
--
ALTER TABLE `zonely_perms_players`
  ADD PRIMARY KEY (`uuid`),
  ADD KEY `zonely_perms_players_username` (`username`);

--
-- Tablo için indeksler `zonely_perms_tracks`
--
ALTER TABLE `zonely_perms_tracks`
  ADD PRIMARY KEY (`name`);

--
-- Tablo için indeksler `zonely_perms_user_permissions`
--
ALTER TABLE `zonely_perms_user_permissions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `zonely_perms_user_permissions_uuid` (`uuid`);

--
-- Tablo için indeksler `zonely_players`
--
ALTER TABLE `zonely_players`
  ADD PRIMARY KEY (`uuid`);

--
-- Tablo için indeksler `zonely_player_favourites`
--
ALTER TABLE `zonely_player_favourites`
  ADD PRIMARY KEY (`uuid`,`timestamp`);

--
-- Tablo için indeksler `zonely_player_history`
--
ALTER TABLE `zonely_player_history`
  ADD PRIMARY KEY (`uuid`,`timestamp`);

--
-- Tablo için indeksler `zonely_player_skins`
--
ALTER TABLE `zonely_player_skins`
  ADD PRIMARY KEY (`uuid`);

--
-- Tablo için indeksler `zonely_skins`
--
ALTER TABLE `zonely_skins`
  ADD PRIMARY KEY (`id`);

--
-- Tablo için indeksler `zonely_url_index`
--
ALTER TABLE `zonely_url_index`
  ADD PRIMARY KEY (`url`);

--
-- Tablo için indeksler `zonely_url_skins`
--
ALTER TABLE `zonely_url_skins`
  ADD PRIMARY KEY (`url`);

--
-- Dökümü yapılmış tablolar için AUTO_INCREMENT değeri
--

--
-- Tablo için AUTO_INCREMENT değeri `afk`
--
ALTER TABLE `afk`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `allocations`
--
ALTER TABLE `allocations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `appeals`
--
ALTER TABLE `appeals`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `appeal_answers`
--
ALTER TABLE `appeal_answers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `appeal_questions`
--
ALTER TABLE `appeal_questions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `areas`
--
ALTER TABLE `areas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `auctionservers`
--
ALTER TABLE `auctionservers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `auction_items`
--
ALTER TABLE `auction_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `available_eggs`
--
ALTER TABLE `available_eggs`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `backups`
--
ALTER TABLE `backups`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `banneds`
--
ALTER TABLE `banneds`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `broadcasts`
--
ALTER TABLE `broadcasts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `broadcastscategories`
--
ALTER TABLE `broadcastscategories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `broadcastscomments`
--
ALTER TABLE `broadcastscomments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `broadcaststags`
--
ALTER TABLE `broadcaststags`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `campaings`
--
ALTER TABLE `campaings`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `cartproducts`
--
ALTER TABLE `cartproducts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `carts`
--
ALTER TABLE `carts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `choosewin`
--
ALTER TABLE `choosewin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Tablo için AUTO_INCREMENT değeri `choosewinhistory`
--
ALTER TABLE `choosewinhistory`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `choosewinitem`
--
ALTER TABLE `choosewinitem`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Tablo için AUTO_INCREMENT değeri `commentlist`
--
ALTER TABLE `commentlist`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `consultations`
--
ALTER TABLE `consultations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `consultationsmessages`
--
ALTER TABLE `consultationsmessages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `consultationssections`
--
ALTER TABLE `consultationssections`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `credits`
--
ALTER TABLE `credits`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `credits_process`
--
ALTER TABLE `credits_process`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `currencies`
--
ALTER TABLE `currencies`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- Tablo için AUTO_INCREMENT değeri `databases`
--
ALTER TABLE `databases`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `discordlogged`
--
ALTER TABLE `discordlogged`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `dns`
--
ALTER TABLE `dns`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `domains`
--
ALTER TABLE `domains`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `eggs`
--
ALTER TABLE `eggs`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- Tablo için AUTO_INCREMENT değeri `egg_variables`
--
ALTER TABLE `egg_variables`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=127;

--
-- Tablo için AUTO_INCREMENT değeri `expiries`
--
ALTER TABLE `expiries`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `faqs`
--
ALTER TABLE `faqs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `footermenus`
--
ALTER TABLE `footermenus`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- Tablo için AUTO_INCREMENT değeri `forks`
--
ALTER TABLE `forks`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `games`
--
ALTER TABLE `games`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `giveaway`
--
ALTER TABLE `giveaway`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `giveawaydesk`
--
ALTER TABLE `giveawaydesk`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `giveawayproducts`
--
ALTER TABLE `giveawayproducts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `giveawayusers`
--
ALTER TABLE `giveawayusers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `goals`
--
ALTER TABLE `goals`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `golds`
--
ALTER TABLE `golds`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `headercontents`
--
ALTER TABLE `headercontents`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `headertabs`
--
ALTER TABLE `headertabs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `helpcenter`
--
ALTER TABLE `helpcenter`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `helptopics`
--
ALTER TABLE `helptopics`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `hostingnodes`
--
ALTER TABLE `hostingnodes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `image`
--
ALTER TABLE `image`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `inbox`
--
ALTER TABLE `inbox`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `introductions`
--
ALTER TABLE `introductions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `ipbans`
--
ALTER TABLE `ipbans`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `ips`
--
ALTER TABLE `ips`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `languages`
--
ALTER TABLE `languages`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Tablo için AUTO_INCREMENT değeri `lastcredits`
--
ALTER TABLE `lastcredits`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `lastedbuys`
--
ALTER TABLE `lastedbuys`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `lastedspinwin`
--
ALTER TABLE `lastedspinwin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `licenses`
--
ALTER TABLE `licenses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `mailer`
--
ALTER TABLE `mailer`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `menus`
--
ALTER TABLE `menus`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- Tablo için AUTO_INCREMENT değeri `mutes`
--
ALTER TABLE `mutes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `online`
--
ALTER TABLE `online`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `pages`
--
ALTER TABLE `pages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Tablo için AUTO_INCREMENT değeri `payment`
--
ALTER TABLE `payment`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `paymentlist`
--
ALTER TABLE `paymentlist`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `perms_legacy_20251006_161126`
--
ALTER TABLE `perms_legacy_20251006_161126`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Tablo için AUTO_INCREMENT değeri `players`
--
ALTER TABLE `players`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `plugin_servers`
--
ALTER TABLE `plugin_servers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `popup`
--
ALTER TABLE `popup`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `productcategories`
--
ALTER TABLE `productcategories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `productcoupons`
--
ALTER TABLE `productcoupons`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `productcouponslasts`
--
ALTER TABLE `productcouponslasts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `productlicenses`
--
ALTER TABLE `productlicenses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `productpackets`
--
ALTER TABLE `productpackets`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `profiles`
--
ALTER TABLE `profiles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `pterodactylusers`
--
ALTER TABLE `pterodactylusers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `punishments`
--
ALTER TABLE `punishments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `reader`
--
ALTER TABLE `reader`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `redemptions`
--
ALTER TABLE `redemptions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `redemptions_usage`
--
ALTER TABLE `redemptions_usage`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `reports`
--
ALTER TABLE `reports`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `roadmaps`
--
ALTER TABLE `roadmaps`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `roadmapssections`
--
ALTER TABLE `roadmapssections`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `routefilters`
--
ALTER TABLE `routefilters`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `seasons`
--
ALTER TABLE `seasons`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `seo_settings`
--
ALTER TABLE `seo_settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=145;

--
-- Tablo için AUTO_INCREMENT değeri `servers`
--
ALTER TABLE `servers`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `server_transfers`
--
ALTER TABLE `server_transfers`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `sessions`
--
ALTER TABLE `sessions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `settings`
--
ALTER TABLE `settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Tablo için AUTO_INCREMENT değeri `sliders`
--
ALTER TABLE `sliders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `specialpages`
--
ALTER TABLE `specialpages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `spinwin`
--
ALTER TABLE `spinwin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Tablo için AUTO_INCREMENT değeri `spinwinawards`
--
ALTER TABLE `spinwinawards`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Tablo için AUTO_INCREMENT değeri `sql_logs`
--
ALTER TABLE `sql_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `status`
--
ALTER TABLE `status`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `status_logs`
--
ALTER TABLE `status_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `suggessionsmessages`
--
ALTER TABLE `suggessionsmessages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `suggestions`
--
ALTER TABLE `suggestions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `suggestionscategories`
--
ALTER TABLE `suggestionscategories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `supportanswers`
--
ALTER TABLE `supportanswers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `supportbanneds`
--
ALTER TABLE `supportbanneds`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `supportcategories`
--
ALTER TABLE `supportcategories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `supportmsgs`
--
ALTER TABLE `supportmsgs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `supports`
--
ALTER TABLE `supports`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `talk`
--
ALTER TABLE `talk`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `talkers`
--
ALTER TABLE `talkers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `updates`
--
ALTER TABLE `updates`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `uptime`
--
ALTER TABLE `uptime`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `userslist`
--
ALTER TABLE `userslist`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `userssesions`
--
ALTER TABLE `userssesions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `users_areas`
--
ALTER TABLE `users_areas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `user_verifications`
--
ALTER TABLE `user_verifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `variants`
--
ALTER TABLE `variants`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `variant_options`
--
ALTER TABLE `variant_options`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `visitors`
--
ALTER TABLE `visitors`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `votepage`
--
ALTER TABLE `votepage`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `votes`
--
ALTER TABLE `votes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `votespayment`
--
ALTER TABLE `votespayment`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `votespaymentsettings`
--
ALTER TABLE `votespaymentsettings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `warnings`
--
ALTER TABLE `warnings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `webhooks`
--
ALTER TABLE `webhooks`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `zonely_perms_actions`
--
ALTER TABLE `zonely_perms_actions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `zonely_perms_groups`
--
ALTER TABLE `zonely_perms_groups`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- Tablo için AUTO_INCREMENT değeri `zonely_perms_group_permissions`
--
ALTER TABLE `zonely_perms_group_permissions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Tablo için AUTO_INCREMENT değeri `zonely_perms_messenger`
--
ALTER TABLE `zonely_perms_messenger`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Tablo için AUTO_INCREMENT değeri `zonely_perms_user_permissions`
--
ALTER TABLE `zonely_perms_user_permissions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Tablo için AUTO_INCREMENT değeri `zonely_skins`
--
ALTER TABLE `zonely_skins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Dökümü yapılmış tablolar için kısıtlamalar
--

--
-- Tablo kısıtlamaları `headercontents`
--
ALTER TABLE `headercontents`
  ADD CONSTRAINT `headercontents_ibfk_1` FOREIGN KEY (`board_id`) REFERENCES `headertabs` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `headercontents_ibfk_2` FOREIGN KEY (`parent_item_id`) REFERENCES `headercontents` (`id`) ON DELETE CASCADE;

--
-- Tablo kısıtlamaları `menus`
--
ALTER TABLE `menus`
  ADD CONSTRAINT `menus_ibfk_1` FOREIGN KEY (`parent_id`) REFERENCES `menus` (`id`) ON DELETE SET NULL;

--
-- Tablo kısıtlamaları `status_logs`
--
ALTER TABLE `status_logs`
  ADD CONSTRAINT `status_logs_ibfk_1` FOREIGN KEY (`status_id`) REFERENCES `status` (`id`) ON DELETE CASCADE;

--
-- Tablo kısıtlamaları `variant_options`
--
ALTER TABLE `variant_options`
  ADD CONSTRAINT `fk_vo_variant` FOREIGN KEY (`variant_id`) REFERENCES `variants` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
