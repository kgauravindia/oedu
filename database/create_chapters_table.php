<?php
// database/create_chapters_table.php — Create dedicated `chapters` table
require_once dirname(__DIR__) . '/includes/db.php';

echo "Creating dedicated `chapters` table...\n";

$sql = "
CREATE TABLE IF NOT EXISTS `chapters` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `book_id` INT UNSIGNED NOT NULL,
    `chapter_number` INT UNSIGNED NOT NULL,
    `title` VARCHAR(255) NOT NULL,
    `title_hi` VARCHAR(255) NULL,
    `slug` VARCHAR(255) NOT NULL,
    `pdf_url` VARCHAR(500) NOT NULL,
    `read_online_url` VARCHAR(500) NULL,
    `summary` TEXT NULL,
    `downloads_count` INT UNSIGNED NOT NULL DEFAULT 0,
    `views_count` INT UNSIGNED NOT NULL DEFAULT 0,
    `is_active` TINYINT(1) NOT NULL DEFAULT 1,
    `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_book_id` (`book_id`),
    INDEX `idx_chapter_no` (`chapter_number`),
    INDEX `idx_slug` (`slug`),
    INDEX `idx_active` (`is_active`),
    UNIQUE KEY `uniq_book_chapter` (`book_id`, `chapter_number`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
";

$pdo->exec($sql);
echo "`chapters` table created successfully or already exists.\n";
