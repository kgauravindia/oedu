<?php
// database/create_books_table.php — Create and populate dedicated `books` table
require_once dirname(__DIR__) . '/includes/db.php';

echo "Creating dedicated `books` table...\n";

$sql = "
CREATE TABLE IF NOT EXISTS `books` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `title` VARCHAR(255) NOT NULL,
    `title_hi` VARCHAR(255) NULL,
    `slug` VARCHAR(255) NOT NULL UNIQUE,
    `book_code` VARCHAR(50) NULL,
    `class_number` VARCHAR(50) NOT NULL,
    `class_numeric` TINYINT UNSIGNED NOT NULL DEFAULT 1,
    `subject_id` INT NULL,
    `subject_name` VARCHAR(100) NULL,
    `board_id` INT NULL DEFAULT 1,
    `board_code` VARCHAR(50) NULL DEFAULT 'CBSE',
    `education_level_id` INT NULL,
    `language` VARCHAR(50) NOT NULL DEFAULT 'bilingual',
    `edition` VARCHAR(100) NOT NULL DEFAULT '2024–2026 NEP Edition',
    `rationalized` TINYINT(1) NOT NULL DEFAULT 1,
    `total_chapters` INT UNSIGNED NOT NULL DEFAULT 0,
    `official_portal_url` VARCHAR(500) NULL,
    `download_zip_url` VARCHAR(500) NULL,
    `pdf_preview_url` VARCHAR(500) NULL,
    `cover_image` VARCHAR(500) NULL,
    `description` TEXT NULL,
    `chapters_json` LONGTEXT NULL,
    `views_count` INT UNSIGNED NOT NULL DEFAULT 0,
    `downloads_count` INT UNSIGNED NOT NULL DEFAULT 0,
    `is_active` TINYINT(1) NOT NULL DEFAULT 1,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_class_numeric` (`class_numeric`),
    INDEX `idx_class_number` (`class_number`),
    INDEX `idx_subject_id` (`subject_id`),
    INDEX `idx_language` (`language`),
    INDEX `idx_is_active` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
";

$pdo->exec($sql);
echo "`books` table created successfully or already exists.\n";
