-- ksf_FA_Marketing module database schema for FrontAccounting
-- Table: 0_ksf_mkt_leads

CREATE TABLE IF NOT EXISTS `0_ksf_mkt_leads` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `email` VARCHAR(255) NOT NULL,
    `first_name` VARCHAR(100) DEFAULT NULL,
    `last_name` VARCHAR(100) DEFAULT NULL,
    `company` VARCHAR(255) DEFAULT NULL,
    `phone` VARCHAR(50) DEFAULT NULL,
    `title` VARCHAR(100) DEFAULT NULL,
    `source` ENUM('web','import','api','square','woocommerce','manual','other') NOT NULL DEFAULT 'manual',
    `status` ENUM('new','contacted','qualified','unqualified','converted','lost') NOT NULL DEFAULT 'new',
    `lead_score` INT(11) NOT NULL DEFAULT 0,
    `owner_id` INT(11) DEFAULT NULL COMMENT 'FA user id',
    `converted_to_debtor_no` INT(11) DEFAULT NULL COMMENT 'FA debtor_no if converted',
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_email` (`email`),
    KEY `status` (`status`),
    KEY `source` (`source`),
    KEY `owner_id` (`owner_id`),
    KEY `lead_score` (`lead_score`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
