-- ksf_FA_Marketing module database schema for FrontAccounting
-- Table: 0_ksf_mkt_campaign_leads

CREATE TABLE IF NOT EXISTS `0_ksf_mkt_campaign_leads` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `campaign_id` INT(11) NOT NULL,
    `lead_id` INT(11) NOT NULL,
    `status` ENUM('pending','sent','opened','clicked','converted','bounced','unsubscribed') NOT NULL DEFAULT 'pending',
    `sent_at` DATETIME DEFAULT NULL,
    `opened_at` DATETIME DEFAULT NULL,
    `clicked_at` DATETIME DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_campaign_lead` (`campaign_id`, `lead_id`),
    KEY `campaign_id` (`campaign_id`),
    KEY `lead_id` (`lead_id`),
    KEY `status` (`status`),
    CONSTRAINT `fk_campaign_leads_campaign` FOREIGN KEY (`campaign_id`) REFERENCES `0_ksf_mkt_campaigns` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_campaign_leads_lead` FOREIGN KEY (`lead_id`) REFERENCES `0_ksf_mkt_leads` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
