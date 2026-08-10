<?php
declare(strict_types=1);

use Migrations\BaseMigration;

/**
 * Add password reset details to users.
 */
class AddPasswordResetToUsers extends BaseMigration
{
    /**
     * Add the reset nonce and its expiry time.
     *
     * @return void
     */
    public function change(): void
    {
        $this->table('users')
            ->addColumn('nonce', 'char', [
                'default' => null,
                'limit' => 128,
                'null' => true,
            ])
            ->addColumn('nonce_expiry', 'timestamp', [
                'default' => null,
                'null' => true,
            ])
            ->update();
    }
}
