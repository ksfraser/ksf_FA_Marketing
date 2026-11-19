-- ksf_FA_Marketing module database schema for FrontAccounting
-- Table: 0_ksf_mkt_campaigns

CREATE TABLE IF NOT EXISTS `0_ksf_mkt_campaigns` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(255) NOT NULL,
    `slug` VARCHAR(100) NOT NULL,
    `description` TEXT,
    `type` ENUM('email','social','advertising','event','other') NOT NULL DEFAULT 'email',
    `status` ENUM('draft','active','paused','completed','archived') NOT NULL DEFAULT 'draft',
    `start_date` DATETIME DEFAULT NULL,
    `end_date` DATETIME DEFAULT NULL,
    `budget` DECIMAL(12,2) DEFAULT NULL,
    `currency` CHAR(3) DEFAULT 'USD',
    `owner_id` INT(11) DEFAULT NULL COMMENT 'FA user id',
    `created_by` INT(11) DEFAULT NULL,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_slug` (`slug`),
    KEY `status` (`status`),
    KEY `owner_id` (`owner_id`),
    KEY `type` (`type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
