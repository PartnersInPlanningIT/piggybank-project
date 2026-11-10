<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\UsersTable;
use Authentication\PasswordHasher\DefaultPasswordHasher;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\UsersTable Test Case.
 */
class UsersTableTest extends TestCase
{
    /**
     * @var array<string>
     */
    protected array $fixtures = ['app.Users'];

    private UsersTable $Users;

    protected function setUp(): void
    {
        parent::setUp();

        $this->Users = $this->fetchTable('Users');
    }

    protected function tearDown(): void
    {
        unset($this->Users);

        parent::tearDown();
    }

    public function testValidationAcceptsValidRegistrationData(): void
    {
        $user = $this->Users->newEntity($this->validUserData());

        $this->assertSame([], $user->getErrors());
    }

    public function testValidationRequiresRegistrationFields(): void
    {
        $user = $this->Users->newEntity([]);
        $errors = $user->getErrors();

        $this->assertArrayHasKey('first_name', $errors);
        $this->assertArrayHasKey('last_name', $errors);
        $this->assertArrayHasKey('email', $errors);
        $this->assertArrayHasKey('password', $errors);
        $this->assertArrayHasKey('password_confirm', $errors);
    }

    public function testValidationRejectsInvalidEmailAndMismatchedPasswords(): void
    {
        $user = $this->Users->newEntity($this->validUserData([
            'email' => 'not-an-email',
            'password_confirm' => 'DifferentPassword123!',
        ]));
        $errors = $user->getErrors();

        $this->assertArrayHasKey('email', $errors);
        $this->assertArrayHasKey('password_confirm', $errors);
    }

    public function testValidationRejectsRepeatedEmailDomainSections(): void
    {
        $user = $this->Users->newEntity($this->validUserData([
            'email' => 'maggie_wilson@u26s1151.iedev.org.au.org.au.org',
        ]));

        $this->assertArrayHasKey('email', $user->getErrors());
    }

    public function testValidationAcceptsAustralianPhoneNumbers(): void
    {
        foreach (['0412345678', '0391234567'] as $phone) {
            $user = $this->Users->newEntity($this->validUserData(['phone' => $phone]));
            $this->assertArrayNotHasKey('phone', $user->getErrors());
        }
    }

    public function testValidationRejectsPlaceholderPhoneNumber(): void
    {
        $user = $this->Users->newEntity($this->validUserData(['phone' => '0000000000']));

        $this->assertArrayHasKey('phone', $user->getErrors());
    }

    public function testValidationRejectsUnknownRole(): void
    {
        $user = $this->Users->newEntity($this->validUserData([
            'role' => 'owner',
        ]));

        $this->assertArrayHasKey('role', $user->getErrors());
    }

    public function testPasswordIsHashedByEntitySetter(): void
    {
        $plainPassword = 'SecurePassword123!';
        $user = $this->Users->newEntity($this->validUserData([
            'password' => $plainPassword,
            'password_confirm' => $plainPassword,
        ]));

        $this->assertNotSame($plainPassword, $user->password);
        $this->assertTrue((new DefaultPasswordHasher())->check($plainPassword, $user->password));
    }

    public function testEmailMustBeUnique(): void
    {
        $first = $this->Users->newEntity($this->validUserData());
        $this->assertNotFalse($this->Users->save($first));

        $duplicate = $this->Users->newEntity($this->validUserData([
            'first_name' => 'Second',
            'last_name' => 'Learner',
        ]));

        $this->assertFalse($this->Users->save($duplicate));
        $this->assertArrayHasKey('email', $duplicate->getErrors());
    }

    /**
     * @param array<string, mixed> $overrides
     * @return array<string, mixed>
     */
    private function validUserData(array $overrides = []): array
    {
        return array_replace([
            'first_name' => 'Test',
            'last_name' => 'Learner',
            'email' => 'learner@example.com',
            'password' => 'SecurePassword123!',
            'password_confirm' => 'SecurePassword123!',
            'role' => 'learner',
        ], $overrides);
    }
}
