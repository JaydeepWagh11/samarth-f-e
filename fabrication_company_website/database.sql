-- Database setup for Samarth Fabrication & Electrical site
-- Import this in phpMyAdmin, then update credentials in config.php.

CREATE DATABASE IF NOT EXISTS `fabrication_site`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `fabrication_site`;

-- Users table for authentication
CREATE TABLE IF NOT EXISTS `users` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(120) NOT NULL,
  `email` VARCHAR(160) NOT NULL UNIQUE,
  `phone` VARCHAR(40) NOT NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Contact messages table
CREATE TABLE IF NOT EXISTS `contact_messages` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(120) NOT NULL,
  `email` VARCHAR(160) NOT NULL,
  `phone` VARCHAR(40) DEFAULT NULL,
  `service` VARCHAR(80) DEFAULT NULL,
  `message` TEXT NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Optional seed user (password: Password123)
-- DELETE this row in production.
INSERT INTO `users` (`name`, `email`, `phone`, `password_hash`)
VALUES ('Demo User', 'devahiray123@gmail.com', '+1 555 111 2222', '$2y$10$dUtWk4V2oEOn63Bi8Fqg1OpFv6YvW9IeZCvYkXV5tOfvtTDHkJYdS');

