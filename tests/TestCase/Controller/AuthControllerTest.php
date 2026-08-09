<?php
declare(strict_types=1);

namespace App\Test\TestCase\Controller;

use App\Model\Entity\User;
use App\Model\Table\UsersTable;
use Authentication\PasswordHasher\DefaultPasswordHasher;
use Cake\I18n\DateTime;
use Cake\TestSuite\EmailTrait;
use Cake\TestSuite\IntegrationTestTrait;
use Cake\TestSuite\TestCase;

/**
 * App\Controller\AuthController Test Case.
 */
class AuthControllerTest extends TestCase
{
    use EmailTrait;
    use IntegrationTestTrait;

    private const RESET_MESSAGE =
        'Please check your inbox (or spam folder) for an email regarding how to reset your account password.';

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

    public function testLoginPageIsPublic(): void
    {
        $this->get('/auth/login');

        $this->assertResponseOk();
    }

    public function testLoginPageLinksToForgetPassword(): void
    {
        $this->get('/auth/login');

        $this->assertResponseOk();
        $this->assertResponseRegExp(
            '/<a[^>]+href="\/auth\/forget-password"[^>]*>\s*Forgot password\?\s*<\/a>/',
        );
    }

    public function testRegisterPageIsPublic(): void
    {
        $this->get('/auth/register');

        $this->assertResponseOk();
    }

    public function testRegisterPageHasPasswordVisibilityControls(): void
    {
        $this->get('/auth/register');

        $this->assertResponseOk();
        $this->assertResponseContains('id="register-password"');
        $this->assertResponseContains('aria-controls="register-password"');
        $this->assertResponseContains('id="register-password-confirm"');
        $this->assertResponseContains('aria-controls="register-password-confirm"');

        $body = (string)$this->_response->getBody();
        $this->assertSame(2, substr_count($body, 'data-password-toggle'));
    }

    public function testForgetPasswordPageIsPublic(): void
    {
        $this->get('/auth/forget-password');

        $this->assertResponseOk();
        $this->assertSessionNotHasKey('Auth');
    }

    public function testResetPasswordPageIsPublicWithValidNonce(): void
    {
        $user = $this->createUser();
        $nonce = $this->setResetNonce($user);

        $this->get('/auth/reset-password/' . $nonce);

        $this->assertResponseOk();
        $this->assertSessionNotHasKey('Auth');
    }

    public function testForgetPasswordUsesSameResponseForUnknownEmail(): void
    {
        $this->enableCsrfToken();
        $this->post('/auth/forget-password', ['email' => 'unknown@example.com']);

        $this->assertRedirect('/auth/login');
        $this->assertFlashMessage(self::RESET_MESSAGE);
        $this->assertNoMailSent();
    }

    public function testForgetPasswordStoresNonceAndSendsCapturedEmail(): void
    {
        $user = $this->createUser();

        $this->enableCsrfToken();
        $this->post('/auth/forget-password', ['email' => $user->email]);

        $this->assertRedirect('/auth/login');
        $this->assertFlashMessage(self::RESET_MESSAGE);
        $this->assertMailCount(1);
        $this->assertMailSentTo($user->email);
        $this->assertMailSubjectContains('Reset your account password');

        $updatedUser = $this->Users->get($user->id);
        $this->assertNotNull($updatedUser->nonce);
        $this->assertSame(128, strlen($updatedUser->nonce));
        $this->assertNotNull($updatedUser->nonce_expiry);
        $this->assertGreaterThan(DateTime::now(), $updatedUser->nonce_expiry);
        $this->assertMailContains($updatedUser->nonce);
    }

    public function testResetPasswordChangesHashInvalidatesNonceAndCredentials(): void
    {
        $oldPassword = 'SecurePassword123!';
        $newPassword = 'NewSecurePassword456!';
        $user = $this->createUser(['password' => $oldPassword, 'password_confirm' => $oldPassword]);
        $nonce = $this->setResetNonce($user);

        $this->enableCsrfToken();
        $this->post('/auth/reset-password/' . $nonce, [
            'password' => $newPassword,
            'password_confirm' => $newPassword,
        ]);

        $this->assertRedirect('/auth/login');
        $this->assertFlashMessage('Your password has been successfully reset. Please log in with your new password.');

        $updatedUser = $this->Users->get($user->id);
        $hasher = new DefaultPasswordHasher();
        $this->assertTrue($hasher->check($newPassword, $updatedUser->password));
        $this->assertFalse($hasher->check($oldPassword, $updatedUser->password));
        $this->assertNull($updatedUser->nonce);
        $this->assertNull($updatedUser->nonce_expiry);

        $this->postLogin($user->email, $oldPassword);
        $this->assertResponseOk();
        $this->assertSessionNotHasKey('Auth');

        $this->postLogin($user->email, $newPassword);
        $this->assertRedirect('/');
        $this->assertSessionHasKey('Auth');
    }

    public function testResetPasswordLogsOutExistingSession(): void
    {
        $user = $this->createUser();
        $nonce = $this->setResetNonce($user);
        $this->session(['Auth' => $user->toArray()]);

        $this->enableCsrfToken();
        $this->post('/auth/reset-password/' . $nonce, [
            'password' => 'NewSecurePassword456!',
            'password_confirm' => 'NewSecurePassword456!',
        ]);

        $this->assertRedirect('/auth/login');
        $this->assertSessionNotHasKey('Auth');
    }

    public function testResetPasswordRejectsUnknownNonce(): void
    {
        $this->get('/auth/reset-password/' . str_repeat('x', 128));

        $this->assertRedirect('/auth/forget-password');
        $this->assertFlashMessage('Your link is invalid or expired. Please try again.');
    }

    public function testResetPasswordRejectsExpiredNonce(): void
    {
        $user = $this->createUser();
        $nonce = $this->setResetNonce($user, new DateTime('-1 minute'));

        $this->get('/auth/reset-password/' . $nonce);

        $this->assertRedirect('/auth/forget-password');
        $this->assertFlashMessage('Your link is invalid or expired. Please try again.');
    }

    public function testResetPasswordRejectsMismatchedPasswordsAndKeepsNonce(): void
    {
        $oldPassword = 'SecurePassword123!';
        $newPassword = 'NewSecurePassword456!';
        $user = $this->createUser(['password' => $oldPassword, 'password_confirm' => $oldPassword]);
        $nonce = $this->setResetNonce($user);

        $this->enableCsrfToken();
        $this->post('/auth/reset-password/' . $nonce, [
            'password' => $newPassword,
            'password_confirm' => 'DifferentPassword789!',
        ]);

        $this->assertResponseOk();
        $this->assertResponseContains('Both passwords must match');
        $updatedUser = $this->Users->get($user->id);
        $this->assertTrue((new DefaultPasswordHasher())->check($oldPassword, $updatedUser->password));
        $this->assertSame($nonce, $updatedUser->nonce);
        $this->assertNotNull($updatedUser->nonce_expiry);
    }

    public function testRegisterAlwaysCreatesLearnerWithHashedPassword(): void
    {
        $plainPassword = 'SecurePassword123!';
        $this->enableCsrfToken();
        $this->post('/auth/register', [
            'first_name' => 'New',
            'last_name' => 'Learner',
            'email' => 'new.learner@example.com',
            'password' => $plainPassword,
            'password_confirm' => $plainPassword,
            // A public request must never be able to elevate its own role.
            'role' => 'admin',
        ]);

        $this->assertRedirect('/auth/login');

        $user = $this->Users->findByEmail('new.learner@example.com')->firstOrFail();
        $this->assertSame('learner', $user->role);
        $this->assertNotSame($plainPassword, $user->password);
        $this->assertTrue((new DefaultPasswordHasher())->check($plainPassword, $user->password));
    }

    public function testRegisterRejectsDuplicateEmail(): void
    {
        $this->createUser(['email' => 'duplicate@example.com']);

        $this->enableCsrfToken();
        $this->post('/auth/register', [
            'first_name' => 'Duplicate',
            'last_name' => 'Learner',
            'email' => 'duplicate@example.com',
            'password' => 'AnotherPassword123!',
            'password_confirm' => 'AnotherPassword123!',
        ]);

        $this->assertResponseOk();
        $this->assertSame(
            1,
            $this->Users->find()->where(['email' => 'duplicate@example.com'])->count(),
        );
    }

    public function testValidLoginCreatesSessionAndRedirectsHome(): void
    {
        $this->createUser();

        $this->login();

        $this->assertRedirect('/');
        $this->assertSessionHasKey('Auth');
    }

    public function testValidLoginUsesRequestedRedirectTarget(): void
    {
        $this->createUser();

        $this->enableCsrfToken();
        $this->post('/auth/login?redirect=%2Fcourses', [
            'email' => 'learner@example.com',
            'password' => 'SecurePassword123!',
        ]);

        $this->assertRedirect('/courses');
        $this->assertSessionHasKey('Auth');
    }

    public function testInvalidLoginDoesNotCreateSession(): void
    {
        $this->createUser();

        $this->enableCsrfToken();
        $this->post('/auth/login', [
            'email' => 'learner@example.com',
            'password' => 'wrong-password',
        ]);

        $this->assertResponseOk();
        $this->assertSessionNotHasKey('Auth');
    }

    public function testUnauthenticatedLogoutRedirectsToLoginWithTarget(): void
    {
        $this->get('/auth/logout');

        $this->assertRedirectContains('/auth/login');
        $this->assertRedirectContains('redirect=%2Fauth%2Flogout');
    }

    public function testLogoutClearsAuthenticatedSession(): void
    {
        $user = $this->createUser();
        $this->session(['Auth' => $user->toArray()]);

        $this->get('/auth/logout');

        $this->assertRedirect('/auth/login');
        $this->assertSessionNotHasKey('Auth');
    }

    /**
     * @param array<string, mixed> $overrides
     */
    private function createUser(array $overrides = []): User
    {
        $data = array_replace([
            'first_name' => 'Test',
            'last_name' => 'Learner',
            'email' => 'learner@example.com',
            'password' => 'SecurePassword123!',
            'password_confirm' => 'SecurePassword123!',
            'role' => 'learner',
        ], $overrides);
        $user = $this->Users->newEntity($data);

        $this->assertSame([], $user->getErrors());

        /** @var \App\Model\Entity\User $savedUser */
        $savedUser = $this->Users->saveOrFail($user);

        return $savedUser;
    }

    private function login(): void
    {
        $this->postLogin('learner@example.com', 'SecurePassword123!');
    }

    private function postLogin(string $email, string $password): void
    {
        $this->enableCsrfToken();
        $this->post('/auth/login', [
            'email' => $email,
            'password' => $password,
        ]);
    }

    private function setResetNonce(User $user, ?DateTime $expiry = null): string
    {
        $nonce = str_repeat('a', 128);
        $user->set('nonce', $nonce);
        $user->set('nonce_expiry', $expiry ?? new DateTime('+1 hour'));
        $this->Users->saveOrFail($user);

        return $nonce;
    }
}
