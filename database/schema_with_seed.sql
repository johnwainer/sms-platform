-- SMS Platform schema + seed data
-- Import this file in phpMyAdmin (Virtualmin) to create DB, tables, and sample data

SET NAMES utf8mb4; SET time_zone = '+00:00'; SET sql_mode='NO_AUTO_VALUE_ON_ZERO'; SET FOREIGN_KEY_CHECKS=0;

-- Database
CREATE DATABASE IF NOT EXISTS `sms_platform` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci; USE `sms_platform`;

-- Drop existing tables (order matters)
DROP TABLE IF EXISTS `user_caller_ids`; DROP TABLE IF EXISTS `messages`; DROP TABLE IF EXISTS `caller_ids`; DROP TABLE IF EXISTS `users`;

-- users
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('admin','user') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'user',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`), UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- caller_ids
CREATE TABLE `caller_ids` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `phone_number` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`), UNIQUE KEY `caller_ids_phone_number_unique` (`phone_number`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- user_caller_ids (pivot)
CREATE TABLE `user_caller_ids` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `caller_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`), UNIQUE KEY `user_caller_unique` (`user_id`,`caller_id`),
  KEY `user_caller_ids_user_id_index` (`user_id`), KEY `user_caller_ids_caller_id_index` (`caller_id`),
  CONSTRAINT `user_caller_ids_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `user_caller_ids_caller_id_foreign` FOREIGN KEY (`caller_id`) REFERENCES `caller_ids` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- messages
CREATE TABLE `messages` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `from_number` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `to_number` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `content` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `folder` enum('inbox','sent','drafts','trash') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'drafts',
  `status` enum('draft','sent','delivered','failed','received') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `external_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sent_at` timestamp NULL DEFAULT NULL,
  `delivered_at` timestamp NULL DEFAULT NULL,
  `metadata` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`), KEY `messages_user_folder_index` (`user_id`,`folder`), KEY `messages_external_id_index` (`external_id`),
  CONSTRAINT `messages_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Seed data
-- Passwords use Laravel's default bcrypt hash for the string "password"
INSERT INTO `users` (`name`,`email`,`password`,`role`,`is_active`,`created_at`,`updated_at`) VALUES
('Administrator','admin@smsplatform.com','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','admin',1,NOW(),NOW()),
('Test User','user@smsplatform.com','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','user',1,NOW(),NOW());

INSERT INTO `caller_ids` (`phone_number`,`description`,`is_active`,`created_at`,`updated_at`) VALUES
('+1234567890','Main Business Line',1,NOW(),NOW()),
('+1987654321','Support Line',1,NOW(),NOW()),
('+1555123456','Marketing Line',1,NOW(),NOW());

-- Pivot assignments: admin gets all 3, user gets first 2
INSERT INTO `user_caller_ids` (`user_id`,`caller_id`,`created_at`,`updated_at`)
SELECT u.id, c.id, NOW(), NOW() FROM users u CROSS JOIN caller_ids c WHERE u.email='admin@smsplatform.com';
INSERT INTO `user_caller_ids` (`user_id`,`caller_id`,`created_at`,`updated_at`)
SELECT u.id, c.id, NOW(), NOW() FROM users u JOIN caller_ids c ON c.phone_number IN ('+1234567890','+1987654321') WHERE u.email='user@smsplatform.com';

-- Messages
INSERT INTO `messages` (`user_id`,`from_number`,`to_number`,`content`,`status`,`folder`,`sent_at`,`created_at`,`updated_at`)
SELECT u.id, '+1234567890', '+1111111111', 'Welcome to SMS Platform! This is a test message.','sent','sent', NOW() - INTERVAL 2 HOUR, NOW(), NOW()
FROM users u WHERE u.email='admin@smsplatform.com';

INSERT INTO `messages` (`user_id`,`from_number`,`to_number`,`content`,`status`,`folder`,`sent_at`,`created_at`,`updated_at`)
SELECT u.id, '+1987654321', '+1222222222', 'Your order has been confirmed and will be shipped soon.','sent','sent', NOW() - INTERVAL 1 HOUR, NOW(), NOW()
FROM users u WHERE u.email='admin@smsplatform.com';

INSERT INTO `messages` (`user_id`,`from_number`,`to_number`,`content`,`status`,`folder`,`created_at`,`updated_at`)
SELECT u.id, '+1234567890', '+1333333333', 'This is a draft message that hasn\'t been sent yet.','draft','drafts', NOW(), NOW()
FROM users u WHERE u.email='user@smsplatform.com';

INSERT INTO `messages` (`user_id`,`from_number`,`to_number`,`content`,`status`,`folder`,`sent_at`,`created_at`,`updated_at`)
SELECT u.id, '+1987654321', '+1444444444', 'Thank you for your inquiry. We will get back to you soon.','sent','sent', NOW() - INTERVAL 30 MINUTE, NOW(), NOW()
FROM users u WHERE u.email='user@smsplatform.com';

INSERT INTO `messages` (`user_id`,`from_number`,`to_number`,`content`,`status`,`folder`,`created_at`,`updated_at`)
SELECT u.id, '+1555555555', '+1234567890', 'Hello, I received your message. Thanks!','received','inbox', NOW(), NOW()
FROM users u WHERE u.email='admin@smsplatform.com';

SET FOREIGN_KEY_CHECKS=1;
