<?php
declare(strict_types=1);

use Migrations\BaseMigration;

/**
 * Preserve enquiries created through the legacy `contact_enquiries` schema.
 */
class MigrateLegacyContactEnquiries extends BaseMigration
{
    /**
     * Adopt the legacy table, or copy its rows when both schemas coexist.
     */
    public function up(): void
    {
        if (!$this->hasTable('contact_enquiries')) {
            return;
        }

        if (!$this->hasTable('enquiries')) {
            $legacyTable = $this->table('contact_enquiries');

            if ($legacyTable->hasColumn('sender_name')) {
                $legacyTable->renameColumn('sender_name', 'full_name');
            }
            if ($legacyTable->hasColumn('sender_email')) {
                $legacyTable->renameColumn('sender_email', 'email');
            }

            $legacyTable->update();
            $this->table('contact_enquiries')->rename('enquiries')->update();
            $this->addTrackingColumns();

            return;
        }

        $legacyTable = $this->table('contact_enquiries');
        $nameColumn = $legacyTable->hasColumn('sender_name')
            ? 'sender_name'
            : 'full_name';
        $emailColumn = $legacyTable->hasColumn('sender_email')
            ? 'sender_email'
            : 'email';

        if (!$legacyTable->hasColumn($nameColumn) || !$legacyTable->hasColumn($emailColumn)) {
            throw new RuntimeException('The legacy enquiry sender columns could not be identified.');
        }

        $this->addTrackingColumns();
        $this->execute(sprintf(
            'INSERT INTO `enquiries` '
            . '(`user_id`, `full_name`, `email`, `subject`, `message`, `status`, '
            . '`assigned_admin_id`, `resolved_at`, `created`, `modified`) '
            . 'SELECT legacy.`user_id`, legacy.`%1$s`, legacy.`%2$s`, legacy.`subject`, '
            . 'legacy.`message`, legacy.`status`, legacy.`assigned_admin_id`, '
            . 'legacy.`resolved_at`, legacy.`created`, legacy.`modified` '
            . 'FROM `contact_enquiries` legacy '
            . 'WHERE NOT EXISTS ('
            . 'SELECT 1 FROM `enquiries` current '
            . 'WHERE current.`full_name` = legacy.`%1$s` '
            . 'AND current.`email` = legacy.`%2$s` '
            . 'AND current.`subject` = legacy.`subject` '
            . 'AND current.`message` = legacy.`message` '
            . 'AND current.`created` = legacy.`created`'
            . ')',
            $nameColumn,
            $emailColumn,
        ));
    }

    /**
     * Add tracking fields when adopting a table from an older schema.
     */
    private function addTrackingColumns(): void
    {
        $table = $this->table('enquiries');
        $changed = false;

        if (!$table->hasColumn('confirmation_sent_at')) {
            $table->addColumn('confirmation_sent_at', 'timestamp', [
                'default' => null,
                'null' => true,
            ]);
            $changed = true;
        }
        if (!$table->hasColumn('reply_subject')) {
            $table->addColumn('reply_subject', 'string', [
                'default' => null,
                'limit' => 255,
                'null' => true,
            ]);
            $changed = true;
        }
        if (!$table->hasColumn('reply_message')) {
            $table->addColumn('reply_message', 'text', [
                'default' => null,
                'null' => true,
            ]);
            $changed = true;
        }
        if (!$table->hasColumn('reply_from_email')) {
            $table->addColumn('reply_from_email', 'string', [
                'default' => null,
                'limit' => 254,
                'null' => true,
            ]);
            $changed = true;
        }
        if (!$table->hasColumn('replied_at')) {
            $table->addColumn('replied_at', 'timestamp', [
                'default' => null,
                'null' => true,
            ]);
            $changed = true;
        }

        if ($changed) {
            $table->update();
        }
    }

    /**
     * Copied enquiry rows cannot be identified safely for automatic removal.
     */
    public function down(): void
    {
    }
}
