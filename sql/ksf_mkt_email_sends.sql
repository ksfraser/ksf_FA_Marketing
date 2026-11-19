-- ksf_FA_Marketing module database schema for FrontAccounting
-- Table: 0_ksf_mkt_email_sends

CREATE TABLE IF NOT EXISTS `0_ksf_mkt_email_sends` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `campaign_id` INT(11) NOT NULL,
    `lead_id` INT(11) NOT NULL,
    `email_template_id` INT(11) DEFAULT NULL,
    `subject` VARCHAR(255) NOT NULL,
    `status` ENUM('queued','sent','delivered','bounced','failed') NOT NULL DEFAULT 'queued',
    `sent_at` DATETIME DEFAULT NULL,
    `message_id` VARCHAR(255) DEFAULT NULL COMMENT 'External message id from mail provider',
    PRIMARY KEY (`id`),
    KEY `campaign_id` (`campaign_id`),
    KEY `lead_id` (`lead_id`),
    KEY `status` (`status`),
    CONSTRAINT `fk_email_sends_campaign` FOREIGN KEY (`campaign_id`) REFERENCES `0_ksf_mkt_campaigns` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_email_sends_lead` FOREIGN KEY (`lead_id`) REFERENCES `0_ksf_mkt_leads` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_email_sends_template` FOREIGN KEY (`email_template_id`) REFERENCES `0_ksf_mkt_email_templates` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
