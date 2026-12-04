<?php
declare(strict_types=1);

use Migrations\BaseMigration;

/**
 * Store login sessions in the database instead of on the web server's disk.
 *
 * Free hosting (e.g. Render Free) discards the container's files whenever it sleeps or redeploys,
 * which logged everyone out. Table layout follows CakePHP's config/schema/sessions.sql.
 */
class CreateSessions extends BaseMigration
{
    public function up(): void
    {
        $this->execute(
            'CREATE TABLE IF NOT EXISTS `sessions` (
                `id` CHAR(40) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
                `created` DATETIME DEFAULT CURRENT_TIMESTAMP,
                `modified` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                `data` BLOB DEFAULT NULL,
                `expires` INT UNSIGNED DEFAULT NULL,
                PRIMARY KEY (`id`),
                KEY `idx_sessions_expires` (`expires`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci'
        );
    }

    public function down(): void
    {
        $this->execute('DROP TABLE IF EXISTS `sessions`');
    }
}
