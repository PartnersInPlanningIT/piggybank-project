<?php
declare(strict_types=1);

namespace App\Test\TestCase\Controller;

use App\Model\Entity\User;
use App\Model\Table\UsersTable;
use App\Security\NumericCaptcha;
use App\Service\EmailSignatureService;
use Authentication\PasswordHasher\DefaultPasswordHasher;
use Cake\I18n\DateTime;
use Cake\TestSuite\EmailTrait;
use Cake\TestSuite\IntegrationTestTrait;
use Cake\TestSuite\TestCase;
use Cake\TestSuite\TestEmailTransport;
use Cake\Utility\Hash;

/**
 * App\Controller\AuthController Test Case.
 */
class AuthControllerTest extends TestCase
{
    use EmailTrait;
    use IntegrationTestTrait;

    private const RESET_MESSAGE =
        'Please check your inbox (or spam folder) for an email regarding how to reset your account password.';

    private const CAPTCHA_ERROR =
        'The security answer is incorrect. Please try the new question.';

    private const EMAIL_SIGNATURE_HTML = '<p>Kind regards,</p>'
        . '<p><strong>Password Signature Team</strong></p>';

    /**
     * @var array<string>
     */
    protected array $fixtures = ['app.Users'];

    private UsersTable $Users;

    protected function setUp(): void
    {
        parent::setUp();

        $this->Users = $this->fetchTable('Users');
        $this->fetchTable('ContentBlocks.ContentBlocks')->updateAll(
            ['value' => self::EMAIL_SIGNATURE_HTML],
            ['slug' => EmailSignatureService::EMAIL_SIGNATURE_SLUG],
        );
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
        $this->assertArithmeticCaptchaIsRendered();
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
        $this->assertArithmeticCaptchaIsRendered();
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
        $this->assertGreaterThan(DateTime::now()->addMinutes(59), $updatedUser->nonce_expiry);
        $this->assertLessThan(DateTime::now()->addMinutes(61), $updatedUser->nonce_expiry);
        $this->assertMailContains($updatedUser->nonce);
        $this->assertMailContainsHtml('Password Signature Team');
        $this->assertMailContainsText("Kind regards,\nPassword Signature Team");

        $message = TestEmailTransport::getMessages()[0];
        $htmlBody = $message->getBodyHtml();
        $textBody = $message->getBodyText();
        $this->assertLessThan(
            strpos($htmlBody, 'Password Signature Team'),
            strpos($htmlBody, 'If you did not request a password reset'),
        );
        $this->assertLessThan(
            strpos($textBody, 'Password Signature Team'),
            strpos($textBody, 'If you did not request a password reset'),
        );
    }

    public function testBlankSignatureDoesNotPreventPasswordResetEmail(): void
    {
        $this->fetchTable('ContentBlocks.ContentBlocks')->updateAll(
            ['value' => ''],
            ['slug' => EmailSignatureService::EMAIL_SIGNATURE_SLUG],
        );
        $user = $this->createUser();

        $this->enableCsrfToken();
        $this->post('/auth/forget-password', ['email' => $user->email]);

        $this->assertRedirect('/auth/login');
        $this->assertMailCount(1);
        $message = TestEmailTransport::getMessages()[0];
        $this->assertStringNotContainsString('Password Signature Team', $message->getBodyHtml());
        $this->assertStringNotContainsString('Password Signature Team', $message->getBodyText());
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
        $this->assertMailCount(1);
        $this->assertMailSentTo($user->email);
        $this->assertMailSubjectContains('Your account password was changed');
        $this->assertMailContains('If you did not make this change');

        $message = TestEmailTransport::getMessages()[0];
        $this->assertStringNotContainsString($oldPassword, $message->getBodyText());
        $this->assertStringNotContainsString($newPassword, $message->getBodyText());
        $this->assertStringNotContainsString($oldPassword, $message->getBodyHtml());
        $this->assertStringNotContainsString($newPassword, $message->getBodyHtml());

        $this->postLogin($user->email, $oldPassword);
        $this->assertResponseOk();
        $this->assertSessionNotHasKey('Auth');

        $this->postLogin($user->email, $newPassword);
        $this->assertRedirect('/');
        $this->assertSessionHasKey('Auth');
    }

    public function testSuccessfulResetLinkCannotBeReused(): void
    {
        $user = $this->createUser();
        $nonce = $this->setResetNonce($user);

        $this->enableCsrfToken();
        $this->post('/auth/reset-password/' . $nonce, [
            'password' => 'NewSecurePassword456!',
            'password_confirm' => 'NewSecurePassword456!',
        ]);
        $this->assertRedirect('/auth/login');

        $this->get('/auth/reset-password/' . $nonce);

        $this->assertRedirect('/auth/forget-password');
        $this->assertFlashMessage('Your link is invalid or expired. Please try again.');
    }

    public function testRequestingAnotherResetInvalidatesPreviousToken(): void
    {
        $user = $this->createUser();

        $this->enableCsrfToken();
        $this->post('/auth/forget-password', ['email' => $user->email]);
        $firstNonce = (string)$this->Users->get($user->id)->nonce;

        $this->post('/auth/forget-password', ['email' => $user->email]);
        $secondNonce = (string)$this->Users->get($user->id)->nonce;

        $this->assertNotSame($firstNonce, $secondNonce);
        $this->get('/auth/reset-password/' . $firstNonce);
        $this->assertRedirect('/auth/forget-password');
        $this->get('/auth/reset-password/' . $secondNonce);
        $this->assertResponseOk();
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
        $captcha = $this->loadCaptcha('/auth/register');
        $this->enableCsrfToken();
        $this->post('/auth/register', [
            'first_name' => 'New',
            'last_name' => 'Learner',
            'email' => 'new.learner@example.com',
            'password' => $plainPassword,
            'password_confirm' => $plainPassword,
            ...$captcha,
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

        $captcha = $this->loadCaptcha('/auth/register');
        $this->enableCsrfToken();
        $this->post('/auth/register', [
            'first_name' => 'Duplicate',
            'last_name' => 'Learner',
            'email' => 'duplicate@example.com',
            'password' => 'AnotherPassword123!',
            'password_confirm' => 'AnotherPassword123!',
            ...$captcha,
        ]);

        $this->assertResponseOk();
        $this->assertSame(
            1,
            $this->Users->find()->where(['email' => 'duplicate@example.com'])->count(),
        );
    }

    public function testInvalidCaptchaDoesNotRegisterUser(): void
    {
        $captcha = $this->loadCaptcha('/auth/register');
        $captcha['captcha_answer'] = '999999';

        $this->enableCsrfToken();
        $this->post('/auth/register', [
            'first_name' => 'Blocked',
            'last_name' => 'Learner',
            'email' => 'blocked@example.com',
            'password' => 'SecurePassword123!',
            'password_confirm' => 'SecurePassword123!',
            ...$captcha,
        ]);

        $this->assertResponseOk();
        $this->assertResponseContains(self::CAPTCHA_ERROR);
        $this->assertSame(0, $this->Users->findByEmail('blocked@example.com')->count());
        $this->assertCaptchaWasRotated($captcha['captcha_id']);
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

        $captcha = $this->loadCaptcha('/auth/login');
        $this->enableCsrfToken();
        $this->post('/auth/login?redirect=%2Fcourses', [
            'email' => 'learner@example.com',
            'password' => 'SecurePassword123!',
            ...$captcha,
        ]);

        $this->assertRedirect('/courses');
        $this->assertSessionHasKey('Auth');
    }

    public function testValidLoginReturnsToPendingCourse(): void
    {
        $this->createUser();
        $this->session(['PendingCourse' => ['slug' => 'money-basics']]);

        $captcha = $this->loadCaptcha('/auth/login');
        $this->enableCsrfToken();
        $this->post('/auth/login?redirect=%2Fcourses', [
            'email' => 'learner@example.com',
            'password' => 'SecurePassword123!',
            ...$captcha,
        ]);

        $this->assertRedirect('/courses/money-basics');
        $this->assertSessionHasKey('Auth');
    }

    public function testInvalidLoginDoesNotCreateSession(): void
    {
        $this->createUser();

        $captcha = $this->loadCaptcha('/auth/login');
        $this->enableCsrfToken();
        $this->post('/auth/login', [
            'email' => 'learner@example.com',
            'password' => 'wrong-password',
            ...$captcha,
        ]);

        $this->assertResponseOk();
        $this->assertSessionNotHasKey('Auth');
        $this->assertCaptchaWasRotated($captcha['captcha_id']);
    }

    public function testInvalidCaptchaWithCorrectCredentialsDoesNotCreateSession(): void
    {
        $this->createUser();
        $captcha = $this->loadCaptcha('/auth/login');
        $captcha['captcha_answer'] = '999999';

        $this->enableCsrfToken();
        $this->post('/auth/login', [
            'email' => 'learner@example.com',
            'password' => 'SecurePassword123!',
            ...$captcha,
        ]);

        $this->assertResponseOk();
        $this->assertResponseContains(self::CAPTCHA_ERROR);
        $this->assertSessionNotHasKey('Auth');
        $this->assertCaptchaWasRotated($captcha['captcha_id']);
    }

    public function testMissingCaptchaWithCorrectCredentialsDoesNotCreateSession(): void
    {
        $this->createUser();
        $this->loadCaptcha('/auth/login');

        $this->enableCsrfToken();
        $this->post('/auth/login', [
            'email' => 'learner@example.com',
            'password' => 'SecurePassword123!',
        ]);

        $this->assertResponseOk();
        $this->assertResponseContains(self::CAPTCHA_ERROR);
        $this->assertSessionNotHasKey('Auth');
        $this->assertArithmeticCaptchaIsRendered();
    }

    public function testConsumedCaptchaCannotBeReplayedForLogin(): void
    {
        $this->createUser();
        $captcha = $this->loadCaptcha('/auth/login');

        $this->enableCsrfToken();
        $this->post('/auth/login', [
            'email' => 'learner@example.com',
            'password' => 'wrong-password',
            ...$captcha,
        ]);

        $this->assertResponseOk();
        $this->assertSessionNotHasKey('Auth');
        $this->assertCaptchaWasRotated($captcha['captcha_id']);

        $this->enableCsrfToken();
        $this->post('/auth/login', [
            'email' => 'learner@example.com',
            'password' => 'SecurePassword123!',
            ...$captcha,
        ]);

        $this->assertResponseOk();
        $this->assertResponseContains(self::CAPTCHA_ERROR);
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
        $captcha = $this->loadCaptcha('/auth/login');
        $this->enableCsrfToken();
        $this->post('/auth/login', [
            'email' => $email,
            'password' => $password,
            ...$captcha,
        ]);
    }

    /**
     * @return array{captcha_id: string, captcha_answer: string}
     */
    private function loadCaptcha(string $url): array
    {
        $this->get($url);

        $this->assertResponseOk();

        return $this->captchaFromResponse();
    }

    /**
     * @return array{captcha_id: string, captcha_answer: string}
     */
    private function captchaFromResponse(): array
    {
        $body = (string)$this->_response->getBody();
        $text = html_entity_decode(strip_tags($body), ENT_QUOTES | ENT_HTML5);

        $questionMatched = preg_match(
            '/What is\s+(\d+)\s*\+\s*(\d+)\s*\?/',
            $text,
            $question,
        );
        $this->assertSame(1, $questionMatched, 'Expected an arithmetic CAPTCHA question.');

        $idMatched = preg_match(
            '/<input(?=[^>]*\bname="captcha_id")(?=[^>]*\bvalue="([^"]+)")[^>]*>/i',
            $body,
            $id,
        );
        $this->assertSame(1, $idMatched, 'Expected a CAPTCHA challenge identifier.');

        $captchaId = html_entity_decode($id[1], ENT_QUOTES | ENT_HTML5);
        $answer = (int)$question[1] + (int)$question[2];
        // Server::run() closes the request Session. Cake's own session
        // constraints therefore inspect $_SESSION instead of calling read(),
        // which would start a fresh session and erase the captured data.
        $challenges = Hash::get($_SESSION, NumericCaptcha::SESSION_KEY);
        $this->assertIsArray($challenges, 'Expected CAPTCHA challenges in the response session.');
        $this->assertSame(
            $answer,
            $challenges[NumericCaptcha::CONTEXT_LOGIN][$captchaId]['answer']
                ?? $challenges[NumericCaptcha::CONTEXT_REGISTER][$captchaId]['answer']
                ?? null,
            'The rendered arithmetic question must match its server-side answer.',
        );

        // IntegrationTestTrait does not automatically copy a response session
        // into the next synthetic request as a browser session cookie would.
        $this->session([NumericCaptcha::SESSION_KEY => $challenges]);

        return [
            'captcha_id' => $captchaId,
            'captcha_answer' => (string)$answer,
        ];
    }

    private function assertArithmeticCaptchaIsRendered(): void
    {
        $captcha = $this->captchaFromResponse();
        $body = (string)$this->_response->getBody();

        $this->assertNotSame('', $captcha['captcha_id']);
        $this->assertMatchesRegularExpression(
            '/<input(?=[^>]*\bname="captcha_answer")[^>]*>/i',
            $body,
        );
    }

    private function assertCaptchaWasRotated(string $previousId): void
    {
        $nextCaptcha = $this->captchaFromResponse();

        $this->assertNotSame($previousId, $nextCaptcha['captcha_id']);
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
