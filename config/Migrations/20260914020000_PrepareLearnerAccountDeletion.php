<?php
declare(strict_types=1);

use Migrations\BaseMigration;
use Migrations\Migration\IrreversibleMigrationException;

/**
 * Preserve anonymous learning history while removing personal enquiries.
 */
class PrepareLearnerAccountDeletion extends BaseMigration
{
    /**
     * Update user relationships used by learner account deletion.
     */
    public function up(): void
    {
        if ($this->hasTable('enrolments')) {
            $enrolments = $this->table('enrolments');

            if ($enrolments->hasForeignKey('user_id')) {
                $enrolments
                    ->dropForeignKey('user_id')
                    ->save();
            }

            $enrolments
                ->changeColumn('user_id', 'char', [
                    'default' => null,
                    'limit' => 36,
                    'null' => true,
                ])
                ->addForeignKey('user_id', 'users', 'id', [
                    'constraint' => 'fk_enrolments_user',
                    'delete' => 'SET_NULL',
                    'update' => 'RESTRICT',
                ])
                ->save();
        }

        if ($this->hasTable('enquiries')) {
            $enquiries = $this->table('enquiries');

            if ($enquiries->hasForeignKey('user_id')) {
                $enquiries
                    ->dropForeignKey('user_id')
                    ->save();
            }

            $enquiries
                ->addForeignKey('user_id', 'users', 'id', [
                    'constraint' => 'fk_enquiries_user',
                    'delete' => 'CASCADE',
                    'update' => 'RESTRICT',
                ])
                ->save();
        }
    }

    /**
     * Restoring required user IDs could destroy anonymous learning history.
     *
     * @throws \Migrations\Migration\IrreversibleMigrationException Always.
     */
    public function down(): void
    {
        throw new IrreversibleMigrationException(
            'Learner deletion relationships cannot be safely reversed.',
        );
    }
}
