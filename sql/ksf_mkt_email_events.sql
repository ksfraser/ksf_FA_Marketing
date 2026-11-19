-- ksf_FA_Marketing module database schema for FrontAccounting
-- Table: 0_ksf_mkt_email_events

CREATE TABLE IF NOT EXISTS `0_ksf_mkt_email_events` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `email_send_id` INT(11) NOT NULL,
    `event_type` ENUM('sent','delivered','opened','clicked','bounced','unsubscribed','spam') NOT NULL,
    `event_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `ip_address` VARCHAR(45) DEFAULT NULL,
    `user_agent` TEXT,
    `link_url` VARCHAR(500) DEFAULT NULL COMMENT 'URL clicked for click events',
    PRIMARY KEY (`id`),
    KEY `email_send_id` (`email_send_id`),
    KEY `event_type` (`event_type`),
    KEY `event_at` (`event_at`),
    CONSTRAINT `fk_email_events_send` FOREIGN KEY (`email_send_id`) REFERENCES `0_ksf_mkt_email_sends` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
