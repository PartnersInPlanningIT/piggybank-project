<?php
declare(strict_types=1);

use Migrations\BaseMigration;
use Migrations\Migration\IrreversibleMigrationException;

/**
 * Align migration-built databases with existing user profile fields.
 */
class AddUserProfileFields extends BaseMigration
{
    /**
     * Add only profile columns that are not already present.
     */
    public function up(): void
    {
        $users = $this->table('users');

        if (!$users->hasColumn('display_name')) {
            $users
                ->addColumn('display_name', 'string', [
                    'default' => null,
                    'limit' => 128,
                    'null' => true,
                ])
                ->update();
        }

        if (!$users->hasColumn('status')) {
            $users
                ->addColumn('status', 'string', [
                    'default' => 'active',
                    'limit' => 20,
                    'null' => false,
                ])
                ->update();
        }

        if (!$users->hasColumn('phone')) {
            $users
                ->addColumn('phone', 'string', [
                    'default' => null,
                    'limit' => 32,
                    'null' => true,
                ])
                ->update();
        }
    }

    /**
     * Preserve columns that may have existed before this reconciliation.
     *
     * @throws \Migrations\Migration\IrreversibleMigrationException Always.
     */
    public function down(): void
    {
        throw new IrreversibleMigrationException(
            'User profile columns may pre-date this compatibility migration.',
        );
    }
}
