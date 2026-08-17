-- Legacy filename retained for compatibility.
--
-- New installations must use config/schema/team151_app.sql. This file keeps
-- only the original minimal users-table example and now targets team151_app,
-- so it cannot accidentally create the retired piggy_bank_project database.

CREATE DATABASE IF NOT EXISTS `team151_app`
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE `team151_app`;

CREATE TABLE `users` (
    `id` CHAR(36) NOT NULL,
    `first_name` VARCHAR(128) NOT NULL,
    `last_name` VARCHAR(128) NOT NULL,
    `email` VARCHAR(254) NOT NULL,
    `password` VARCHAR(255) NOT NULL,
    `role` VARCHAR(20) NOT NULL DEFAULT 'learner',
    `created` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `modified` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    `nonce` CHAR(128) DEFAULT NULL,
    `nonce_expiry` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `users_email_unique` (`email`),
    CONSTRAINT `chk_role` CHECK (`role` IN ('learner', 'admin'))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Keep CakePHP Migrations aware that this imported schema already contains
-- both application migrations. This prevents a later migrations command from
-- trying to create the users table or password-reset columns a second time.
CREATE TABLE `cake_migrations` (
    `id` INT NOT NULL AUTO_INCREMENT,
    `version` BIGINT NOT NULL,
    `migration_name` VARCHAR(100) DEFAULT NULL,
    `plugin` VARCHAR(100) DEFAULT NULL,
    `start_time` TIMESTAMP NULL DEFAULT NULL,
    `end_time` TIMESTAMP NULL DEFAULT NULL,
    `breakpoint` TINYINT(1) NOT NULL DEFAULT 0,
    PRIMARY KEY (`id`),
    UNIQUE KEY `version_plugin_unique` (`version`, `plugin`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `cake_migrations` (
    `version`,
    `migration_name`,
    `plugin`,
    `start_time`,
    `end_time`,
    `breakpoint`
) VALUES
    (20260809000000, 'CreateUsers', NULL, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP, 0),
    (20260809220000, 'AddPasswordResetToUsers', NULL, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP, 0);
