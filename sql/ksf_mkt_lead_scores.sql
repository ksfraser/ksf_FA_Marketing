-- ksf_FA_Marketing module database schema for FrontAccounting
-- Table: 0_ksf_mkt_lead_scores

CREATE TABLE IF NOT EXISTS `0_ksf_mkt_lead_scores` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `lead_id` INT(11) NOT NULL,
    `score_delta` INT(11) NOT NULL DEFAULT 0,
    `reason` VARCHAR(255) NOT NULL,
    `rule_name` VARCHAR(100) DEFAULT NULL,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `lead_id` (`lead_id`),
    KEY `created_at` (`created_at`),
    CONSTRAINT `fk_lead_scores_lead` FOREIGN KEY (`lead_id`) REFERENCES `0_ksf_mkt_leads` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
