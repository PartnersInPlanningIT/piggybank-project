<?php
declare(strict_types=1);

use Migrations\BaseMigration;

/**
 * Create the shared users table used by learners and administrators.
 */
class CreateUsers extends BaseMigration
{
    /**
     * Create the users table.
     *
     * @return void
     */
    public function up(): void
    {
        $this->table('users', ['id' => false, 'primary_key' => ['id']])
            ->addColumn('id', 'uuid', [
                'default' => null,
                'null' => false,
            ])
            ->addColumn('first_name', 'string', [
                'default' => null,
                'limit' => 128,
                'null' => false,
            ])
            ->addColumn('last_name', 'string', [
                'default' => null,
                'limit' => 128,
                'null' => false,
            ])
            ->addColumn('email', 'string', [
                'default' => null,
                'limit' => 254,
                'null' => false,
            ])
            ->addColumn('password', 'string', [
                'default' => null,
                'limit' => 255,
                'null' => false,
            ])
            ->addColumn('role', 'string', [
                'default' => 'learner',
                'limit' => 20,
                'null' => false,
            ])
            ->addColumn('created', 'timestamp', [
                'default' => 'CURRENT_TIMESTAMP',
                'null' => false,
            ])
            ->addColumn('modified', 'timestamp', [
                'default' => 'CURRENT_TIMESTAMP',
                'update' => 'CURRENT_TIMESTAMP',
                'null' => false,
            ])
            ->addIndex(['email'], [
                'name' => 'users_email_unique',
                'unique' => true,
            ])
            ->create();
    }

    /**
     * Remove the users table.
     *
     * @return void
     */
    public function down(): void
    {
        $this->table('users')->drop()->save();
    }
}
