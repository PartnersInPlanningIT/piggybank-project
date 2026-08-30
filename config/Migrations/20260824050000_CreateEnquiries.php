<?php
declare(strict_types=1);

use Migrations\BaseMigration;

/**
 * Create or extend the enquiries table with email/reply tracking fields.
 *
 * The complete SQL schema may already have created the base table. This
 * migration therefore creates it only when missing and otherwise limits
 * itself to adding the newer nullable tracking fields.
 */
class CreateEnquiries extends BaseMigration
{
    /**
     * Create the base table when needed and add all tracking fields.
     *
     * @return void
     */
    public function up(): void
    {
        if (!$this->hasTable('enquiries') && $this->hasTable('contact_enquiries')) {
            $legacyTable = $this->table('contact_enquiries');

            if ($legacyTable->hasColumn('sender_name')) {
                $legacyTable->renameColumn('sender_name', 'full_name');
            }
            if ($legacyTable->hasColumn('sender_email')) {
                $legacyTable->renameColumn('sender_email', 'email');
            }

            $legacyTable->update();
            $this->table('contact_enquiries')->rename('enquiries')->update();
        }

        if (!$this->hasTable('enquiries')) {
            $keyType = $this->getAdapter()->getAdapterType() === 'sqlite'
                ? 'integer'
                : 'biginteger';

            $this->table('enquiries', [
                'id' => false,
                'engine' => 'InnoDB',
            ])
                ->addColumn('id', $keyType, [
                    'autoIncrement' => true,
                    'null' => false,
                    'signed' => false,
                ])
                ->addPrimaryKey('id')
                ->addColumn('user_id', 'uuid', [
                    'default' => null,
                    'null' => true,
                ])
                ->addColumn('full_name', 'string', [
                    'limit' => 180,
                    'null' => false,
                ])
                ->addColumn('email', 'string', [
                    'limit' => 254,
                    'null' => false,
                ])
                ->addColumn('subject', 'string', [
                    'limit' => 180,
                    'null' => false,
                ])
                ->addColumn('message', 'text', [
                    'null' => false,
                ])
                ->addColumn('status', 'string', [
                    'default' => 'new',
                    'limit' => 20,
                    'null' => false,
                ])
                ->addColumn('assigned_admin_id', 'uuid', [
                    'default' => null,
                    'null' => true,
                ])
                ->addColumn('resolved_at', 'timestamp', [
                    'default' => null,
                    'null' => true,
                ])
                ->addColumn('confirmation_sent_at', 'timestamp', [
                    'default' => null,
                    'null' => true,
                ])
                ->addColumn('reply_subject', 'string', [
                    'default' => null,
                    'limit' => 255,
                    'null' => true,
                ])
                ->addColumn('reply_message', 'text', [
                    'default' => null,
                    'null' => true,
                ])
                ->addColumn('reply_from_email', 'string', [
                    'default' => null,
                    'limit' => 254,
                    'null' => true,
                ])
                ->addColumn('replied_at', 'timestamp', [
                    'default' => null,
                    'null' => true,
                ])
                ->addColumn('created', 'timestamp', [
                    'default' => 'CURRENT_TIMESTAMP',
                    'null' => false,
                ])
                ->addColumn('modified', 'timestamp', [
                    'default' => 'CURRENT_TIMESTAMP',
                    'null' => false,
                    'update' => 'CURRENT_TIMESTAMP',
                ])
                ->addIndex(['status', 'created'], [
                    'name' => 'idx_enquiries_status_created',
                ])
                ->addIndex(['user_id', 'created'], [
                    'name' => 'idx_enquiries_user',
                ])
                ->addIndex(['assigned_admin_id', 'status'], [
                    'name' => 'idx_enquiries_assignee',
                ])
                ->addForeignKey('user_id', 'users', 'id', [
                    'constraint' => 'fk_enquiries_user',
                    'delete' => 'SET_NULL',
                    'update' => 'RESTRICT',
                ])
                ->addForeignKey('assigned_admin_id', 'users', 'id', [
                    'constraint' => 'fk_enquiries_assignee',
                    'delete' => 'SET_NULL',
                    'update' => 'RESTRICT',
                ])
                ->addCheckConstraint(
                    "status IN ('new', 'in_progress', 'resolved', 'spam')",
                    ['name' => 'chk_enquiries_status'],
                )
                ->addCheckConstraint(
                    "status <> 'resolved' OR resolved_at IS NOT NULL",
                    ['name' => 'chk_enquiries_resolved_at'],
                )
                ->create();

            return;
        }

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
     * Remove only fields introduced by this migration.
     *
     * The base table can pre-date this migration and may contain application
     * data, so it is deliberately retained on rollback.
     *
     * @return void
     */
    public function down(): void
    {
        if (!$this->hasTable('enquiries')) {
            return;
        }

        $table = $this->table('enquiries');
        $changed = false;

        $trackingColumns = [
            'confirmation_sent_at',
            'reply_subject',
            'reply_message',
            'reply_from_email',
            'replied_at',
        ];
        foreach ($trackingColumns as $column) {
            if ($table->hasColumn($column)) {
                $table->removeColumn($column);
                $changed = true;
            }
        }

        if ($changed) {
            $table->update();
        }
    }
}
