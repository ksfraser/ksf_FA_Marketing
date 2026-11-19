-- ksf_FA_Marketing module database schema for FrontAccounting
-- Table: 0_ksf_mkt_lead_lists

CREATE TABLE IF NOT EXISTS `0_ksf_mkt_lead_lists` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(255) NOT NULL,
    `description` TEXT,
    `is_dynamic` TINYINT(1) NOT NULL DEFAULT 0 COMMENT '1 = dynamic (rule-based), 0 = static',
    `filter_criteria` TEXT COMMENT 'JSON filter rules for dynamic lists',
    `created_by` INT(11) DEFAULT NULL,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `is_dynamic` (`is_dynamic`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
