<?php

declare(strict_types=1);

use Migrations\BaseSeed;
use Authentication\PasswordHasher\DefaultPasswordHasher;
use Cake\Utility\Text; // Import Text utility

/**
 * DefaultUsers seed.
 */
class DefaultUsersSeed extends BaseSeed
{
    /**
     * Run Method.
     *
     * Write your database seeder using this method.
     *
     * More information on writing seeds is available here:
     * https://book.cakephp.org/phinx/0/en/seeding.html
     *
     * @return void
     */
    public function run(): void
    {
        $hasher = new DefaultPasswordHasher();

        $data = [
            [
                'id' => Text::uuid(),
                'first_name' => 'Jeff',
                'last_name' => 'Blakely',
                'email' => 'admin@u26s1151.iedev.org',
                'password' => $hasher->hash('Admin123!'),
                'role' => 'admin',
                'status' => 'active',
                'created' => date('Y-m-d H:i:s'),
                'modified' => date('Y-m-d H:i:s'),
            ],
            [
                'id' => Text::uuid(),
                'first_name' => 'Margaret',
                'last_name' => 'Wilson',
                'email' => 'maggie_wilson@u26s1151.iedev.org',
                'password' => $hasher->hash('Learner123!'),
                'role' => 'learner',
                'status' => 'active',
                'created' => date('Y-m-d H:i:s'),
                'modified' => date('Y-m-d H:i:s'),
            ],
            [
                'id' => Text::uuid(),
                'first_name' => 'Emily',
                'last_name' => 'Chen',
                'email' => 'em_chen@u26s1151.iedev.org',
                'password' => $hasher->hash('Learner456!'),
                'role' => 'learner',
                'status' => 'active',
                'created' => date('Y-m-d H:i:s'),
                'modified' => date('Y-m-d H:i:s'),
            ],

        ];

        $table = $this->table('users');
        $table->insert($data)->save();
    }
}
