CREATE DATABASE IF NOT EXISTS refined_db
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE refined_db;

DROP USER IF EXISTS 'refine'@'localhost';
DROP USER IF EXISTS 'refine'@'127.0.0.1';

CREATE USER 'refine'@'localhost' IDENTIFIED BY '';
CREATE USER 'refine'@'127.0.0.1' IDENTIFIED BY '';

GRANT ALL PRIVILEGES ON refined_db.* TO 'refine'@'localhost';
GRANT ALL PRIVILEGES ON refined_db.* TO 'refine'@'127.0.0.1';

FLUSH PRIVILEGES;

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

CREATE TABLE `admin` (
    `id` INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
    `datetime` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `username` VARCHAR(200) NOT NULL,
    `password` VARCHAR(255) NOT NULL,
    `addedby` VARCHAR(200) NOT NULL,

    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_admin_username` (`username`),
    INDEX `idx_admin_addedby` (`addedby`),
    INDEX `idx_admin_datetime` (`datetime`)
) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `admin_panel` (
    `id` INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
    `datetime` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `title` VARCHAR(200) NOT NULL,
    `category` VARCHAR(100) NOT NULL,
    `author` VARCHAR(100) NOT NULL,
    `image` VARCHAR(255) NOT NULL,
    `post` MEDIUMTEXT NOT NULL,

    PRIMARY KEY (`id`),
    INDEX `idx_admin_panel_category` (`category`),
    INDEX `idx_admin_panel_author` (`author`),
    INDEX `idx_admin_panel_datetime` (`datetime`),
    FULLTEXT KEY `ft_admin_panel_title_post` (`title`, `post`)
) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `post` (
    `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `title` VARCHAR(255) NOT NULL,
    `content` LONGTEXT NOT NULL,
    `author` VARCHAR(100) NOT NULL,
    `image_url` VARCHAR(255) DEFAULT NULL,
    `category` ENUM('news','blog','tutorial','event','educational') NOT NULL,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    PRIMARY KEY (`id`),
    INDEX `idx_post_author` (`author`),
    INDEX `idx_post_category` (`category`),
    INDEX `idx_post_created_at` (`created_at`),
    FULLTEXT KEY `ft_post_title_content` (`title`, `content`)
) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `category` (
    `id` INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
    `datetime` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `name` VARCHAR(100) NOT NULL,
    `matnum` VARCHAR(50) NOT NULL,
    `dept` VARCHAR(255) NOT NULL,
    `level` INT(11) NOT NULL,
    `amount` INT(11) NOT NULL,
    `rn` TEXT NOT NULL,
    `creatorname` VARCHAR(200) NOT NULL,

    PRIMARY KEY (`id`),
    INDEX `idx_category_name` (`name`),
    INDEX `idx_category_matnum` (`matnum`),
    INDEX `idx_category_dept` (`dept`),
    INDEX `idx_category_creatorname` (`creatorname`)
) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `comments` (
    `id` INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
    `datetime` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `name` VARCHAR(200) NOT NULL,
    `email` VARCHAR(200) NOT NULL,
    `comment` TEXT NOT NULL,
    `status` VARCHAR(20) NOT NULL,

    PRIMARY KEY (`id`),
    INDEX `idx_comments_email` (`email`),
    INDEX `idx_comments_status` (`status`),
    INDEX `idx_comments_datetime` (`datetime`)
) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `message` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `message` TEXT NOT NULL,
    `date` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

    PRIMARY KEY (`id`),
    INDEX `idx_message_date` (`date`)
) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `test` (
    `id` INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
    `datetime` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `name` VARCHAR(200) NOT NULL,
    `email` VARCHAR(200) NOT NULL,
    `comment` TEXT NOT NULL,
    `approved_by` VARCHAR(200) NOT NULL,
    `status` VARCHAR(10) NOT NULL,
    `admin_panel_id` INT(10) UNSIGNED NOT NULL,

    PRIMARY KEY (`id`),
    INDEX `idx_test_email` (`email`),
    INDEX `idx_test_status` (`status`),
    INDEX `idx_test_admin_panel_id` (`admin_panel_id`),

    CONSTRAINT `fk_test_admin_panel`
        FOREIGN KEY (`admin_panel_id`)
        REFERENCES `admin_panel` (`id`)
        ON DELETE CASCADE
        ON UPDATE CASCADE
) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;

COMMIT;