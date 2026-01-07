<?php
// One-time setup script to create the database and tables if they don't exist.
// Run in browser: http://localhost/plantcare_with_auth/fabrication_company_website/setup.php

require_once __DIR__ . '/config.php';

$dbSql = "
CREATE DATABASE IF NOT EXISTS `fabrication_site`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;
";

$tablesSql = "
USE `fabrication_site`;

CREATE TABLE IF NOT EXISTS `users` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(120) NOT NULL,
  `email` VARCHAR(160) NOT NULL UNIQUE,
  `phone` VARCHAR(40) NOT NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
";

$errors = [];

if (!$conn->query($dbSql)) {
    $errors[] = 'DB creation failed: ' . $conn->error;
}

if (!$conn->multi_query($tablesSql)) {
    $errors[] = 'Table creation failed: ' . $conn->error;
}

// Flush remaining results from multi_query
while ($conn->more_results() && $conn->next_result()) { /* noop */ }

if ($errors) {
    http_response_code(500);
    echo "<h3>Setup failed</h3><pre>" . htmlspecialchars(implode("\n", $errors)) . "</pre>";
    exit;
}

echo "<h3>Setup complete</h3><p>Database and tables are ready.</p>";
exit;

