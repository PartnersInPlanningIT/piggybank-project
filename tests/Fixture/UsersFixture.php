<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * Users fixture.
 *
 * The schema is provided by the application migration. Individual tests create
 * the records they need so passwords always pass through the real entity setter.
 */
class UsersFixture extends TestFixture
{
    /**
     * @var string
     */
    public string $table = 'users';
}
