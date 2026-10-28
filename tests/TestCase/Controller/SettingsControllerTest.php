<?php
declare(strict_types=1);

namespace App\Test\TestCase\Controller;

use Authentication\PasswordHasher\DefaultPasswordHasher;
use Cake\Database\Connection;
use Cake\Datasource\ConnectionManager;
use Cake\TestSuite\EmailTrait;
use Cake\TestSuite\IntegrationTestTrait;
use Cake\TestSuite\TestCase;
use Cake\TestSuite\TestEmailTransport;
use DOMDocument;
use DOMElement;
use DOMXPath;
use Laminas\Diactoros\UploadedFile;

/**
 * App\Controller\SettingsController Test Case.
 */
class SettingsControllerTest extends TestCase
{
    use EmailTrait;
    use IntegrationTestTrait;

    private const CURRENT_PASSWORD = 'CurrentPassword1!';

    private const CURRENT_PASSWORD_HASH =
        '$2y$12$12e6NKHSaIdJfqCzyaBTUeK72mmr23nx.ScP/Ljlpbfpt2KKV2feC';

    private const NEW_PASSWORD = 'NewPassword2@';

    private const LEARNER_ID = '80000000-0000-4000-8000-000000000001';

    private const OTHER_LEARNER_ID = '80000000-0000-4000-8000-000000000002';

    private const ADMIN_ID = '80000000-0000-4000-8000-000000000003';

    private const TEST_CATEGORY_ID = 980001;

    private const TEST_COURSE_ID = 980001;

    private const TEST_ENROLMENT_ID = 980001;

    private const TEST_ENQUIRY_ID = 980001;

    /**
     * @var array<string>
     */
    protected array $fixtures = [
        'app.StoredFiles',
        'app.Users',
    ];

    private Connection $connection;

    /**
     * @var array<string>
     */
    private array $existingAvatarFiles = [];

    protected function setUp(): void
    {
        parent::setUp();

        /** @var \Cake\Database\Connection $connection */
        $connection = ConnectionManager::get('test');
        $this->connection = $connection;
        $this->existingAvatarFiles = glob(WWW_ROOT . 'uploads' . DS . 'avatars' . DS . '*') ?: [];

        $this->insertUser(self::LEARNER_ID, 'Margaret', 'Learner', 'margaret@example.com', 'learner');
        $this->insertUser(self::OTHER_LEARNER_ID, 'Other', 'Learner', 'other@example.com', 'learner');
        $this->insertUser(self::ADMIN_ID, 'Peter', 'Admin', 'admin@example.com', 'admin');
    }

    protected function tearDown(): void
    {
        $this->connection->delete('enquiries', ['id' => self::TEST_ENQUIRY_ID]);
        $this->connection->delete('enrolments', ['id' => self::TEST_ENROLMENT_ID]);
        $this->connection->delete('courses', ['id' => self::TEST_COURSE_ID]);
        $this->connection->delete('course_categories', ['id' => self::TEST_CATEGORY_ID]);

        $avatarFiles = glob(WWW_ROOT . 'uploads' . DS . 'avatars' . DS . '*') ?: [];

        foreach (array_diff($avatarFiles, $this->existingAvatarFiles) as $avatarFile) {
            if (is_file($avatarFile)) {
                unlink($avatarFile);
            }
        }

        unset($this->connection);

        parent::tearDown();
    }

    public function testGuestIsRedirectedToLogin(): void
    {
        $this->get('/settings');

        $this->assertRedirectContains('/auth/login');
    }

    public function testAdminCannotAccessLearnerSettings(): void
    {
        $this->loginAs(self::ADMIN_ID, 'admin');

        $this->get('/settings');

        $this->assertResponseCode(403);
    }

    public function testLearnerCanViewCurrentProfile(): void
    {
        $this->loginAs(self::LEARNER_ID);

        $this->get('/settings');

        $this->assertResponseOk();
        $this->assertResponseContains('Account settings');
        $this->assertResponseContains('Margaret');
        $this->assertResponseContains('margaret@example.com');
        $this->assertResponseContains('href="/settings"');
        $this->assertResponseContains('aria-current="page"');
    }

    public function testLearnerCanSaveNotificationPreferencesUsingRenderedForm(): void
    {
        $this->loginAs(self::LEARNER_ID);
        $this->get('/settings');
        $this->assertResponseOk();
        $this->cookie('csrfToken', $this->_response->getCookie('csrfToken')['value']);

        foreach ([true, false] as $enabled) {
            $document = new DOMDocument();
            $document->loadHTML((string)$this->_response->getBody(), LIBXML_NOERROR | LIBXML_NOWARNING);
            $xpath = new DOMXPath($document);
            $form = $xpath->query('//section[@id="notification-preferences"]/form')->item(0);
            $this->assertInstanceOf(DOMElement::class, $form);
            $this->assertSame('post', strtolower($form->getAttribute('method')));

            // Include generated hidden fields so CakePHP method overrides are exercised.
            $data = [];
            foreach ($xpath->query('.//input[@type="hidden"]', $form) as $input) {
                $data[$input->getAttribute('name')] = $input->getAttribute('value');
            }
            $checkbox = $xpath->query('.//input[@type="checkbox" and @name="notification_emails"]', $form)->item(0);
            $this->assertInstanceOf(DOMElement::class, $checkbox);
            if ($enabled) {
                $data[$checkbox->getAttribute('name')] = $checkbox->getAttribute('value');
            }

            $this->post($form->getAttribute('action'), $data);

            $this->assertRedirect('/settings#notification-preferences');
            $this->assertSame($enabled, $this->fetchTable('Users')->get(self::LEARNER_ID)->notification_emails);
            $this->assertSession($enabled, 'Auth.notification_emails');

            $this->get('/settings');
            $this->assertResponseOk();
            $document->loadHTML((string)$this->_response->getBody(), LIBXML_NOERROR | LIBXML_NOWARNING);
            $xpath = new DOMXPath($document);
            $this->assertSame($enabled, $xpath->evaluate(
                'boolean(//section[@id="notification-preferences"]//input[@name="notification_emails" and @checked])',
            ));
        }
    }

    public function testLearnerCanViewChangePasswordInterface(): void
    {
        $this->loginAs(self::LEARNER_ID);

        $this->get('/settings/password');

        $this->assertResponseOk();
        $this->assertResponseContains('Change password');
        $this->assertResponseContains('Current password');
        $this->assertResponseContains('New password');
        $this->assertResponseContains('Confirm new password');
        $this->assertResponseNotContains('disabled="disabled"');
    }

    public function testAdminCannotAccessChangePasswordInterface(): void
    {
        $this->loginAs(self::ADMIN_ID, 'admin');

        $this->get('/settings/password');

        $this->assertResponseCode(403);
    }

    public function testLearnerCanViewDeleteAccountInterface(): void
    {
        $this->loginAs(self::LEARNER_ID);

        $this->get('/settings/delete-account');

        $this->assertResponseOk();
        $this->assertResponseContains('Delete your account');
        $this->assertResponseContains('Type DELETE to confirm');
        $this->assertResponseContains('Current password');
    }

    public function testAdminCannotAccessDeleteAccountInterface(): void
    {
        $this->loginAs(self::ADMIN_ID, 'admin');

        $this->get('/settings/delete-account');

        $this->assertResponseCode(403);
    }

    public function testGuestCannotAccessDeleteAccountInterface(): void
    {
        $this->get('/settings/delete-account');

        $this->assertRedirectContains('/auth/login');
    }

    public function testIncorrectPasswordPreventsAccountDeletion(): void
    {
        $this->loginAs(self::LEARNER_ID);
        $this->enableCsrfToken();

        $this->put('/settings/delete-account', [
            'current_password' => 'IncorrectPassword1!',
            'delete_confirmation' => 'DELETE',
        ]);

        $this->assertResponseOk();
        $this->assertResponseContains('The current password is incorrect.');
        $this->assertNotNull(
            $this->fetchTable('Users')->find()->where(['id' => self::LEARNER_ID])->first(),
        );
        $this->assertNoMailSent();
    }

    public function testIncorrectConfirmationPreventsAccountDeletion(): void
    {
        $this->loginAs(self::LEARNER_ID);
        $this->enableCsrfToken();

        $this->put('/settings/delete-account', [
            'current_password' => self::CURRENT_PASSWORD,
            'delete_confirmation' => 'delete',
        ]);

        $this->assertResponseOk();
        $this->assertResponseContains('Enter DELETE exactly as shown');
        $this->assertNotNull(
            $this->fetchTable('Users')->find()->where(['id' => self::LEARNER_ID])->first(),
        );
        $this->assertNoMailSent();
    }

    public function testLearnerCanPermanentlyDeleteAccountAndSession(): void
    {
        $avatarPath = '/uploads/avatars/delete-account-test.png';
        $avatarFile = WWW_ROOT . 'uploads' . DS . 'avatars' . DS . 'delete-account-test.png';
        file_put_contents($avatarFile, 'test avatar');
        $storedFile = $this->fetchTable('StoredFiles')->newEntity([
            'mime_type' => 'image/png',
            'byte_size' => 3,
            'file_data' => 'png',
            'is_public' => false,
        ]);
        $this->fetchTable('StoredFiles')->saveOrFail($storedFile);
        $this->fetchTable('Users')->updateAll(
            [
                'avatar_path' => $avatarPath,
                'profile_photo_file_id' => $storedFile->id,
            ],
            ['id' => self::LEARNER_ID],
        );

        $this->loginAs(self::LEARNER_ID);
        $this->enableCsrfToken();

        $this->put('/settings/delete-account', [
            'current_password' => self::CURRENT_PASSWORD,
            'delete_confirmation' => 'DELETE',
        ]);

        $this->assertRedirect('/account-deleted');
        $this->assertNull(
            $this->fetchTable('Users')->find()->where(['id' => self::LEARNER_ID])->first(),
        );
        $this->assertSessionNotHasKey('Auth');
        $this->assertFileDoesNotExist($avatarFile);
        $this->assertFalse(
            $this->fetchTable('StoredFiles')->exists(['id' => $storedFile->id]),
        );
        $this->assertMailCount(1);
        $this->assertMailSentTo('margaret@example.com');
        $this->assertMailSubjectContains('Your account has been deleted');
        $this->assertMailContains('permanently deleted');

        $message = TestEmailTransport::getMessages()[0];
        $this->assertStringNotContainsString(self::CURRENT_PASSWORD, $message->getBodyText());
        $this->assertStringNotContainsString(self::CURRENT_PASSWORD, $message->getBodyHtml());
    }

    public function testDeletionPreservesAnonymousEnrolmentAndRemovesEnquiry(): void
    {
        $this->insertDeletionRelatedRecords();
        $this->loginAs(self::LEARNER_ID);
        $this->enableCsrfToken();

        $this->put('/settings/delete-account', [
            'current_password' => self::CURRENT_PASSWORD,
            'delete_confirmation' => 'DELETE',
        ]);

        $this->assertRedirect('/account-deleted');

        $enrolment = $this->connection
            ->execute(
                'SELECT user_id FROM enrolments WHERE id = :id',
                ['id' => self::TEST_ENROLMENT_ID],
            )
            ->fetch('assoc');
        $this->assertIsArray($enrolment);
        $this->assertNull($enrolment['user_id']);

        $enquiry = $this->connection
            ->execute(
                'SELECT id FROM enquiries WHERE id = :id',
                ['id' => self::TEST_ENQUIRY_ID],
            )
            ->fetch('assoc');
        $this->assertFalse($enquiry);
    }

    public function testDeletedConfirmationPageIsPublic(): void
    {
        $this->get('/account-deleted');

        $this->assertResponseOk();
        $this->assertResponseContains('Your account has been deleted');
    }

    public function testLearnerCanChangePasswordAndReceivesConfirmationEmail(): void
    {
        $this->loginAs(self::LEARNER_ID);
        $this->enableCsrfToken();

        $this->put('/settings/password', [
            'current_password' => self::CURRENT_PASSWORD,
            'password' => self::NEW_PASSWORD,
            'password_confirm' => self::NEW_PASSWORD,
        ]);

        $this->assertRedirect('/settings/password');
        $learner = $this->fetchTable('Users')->get(self::LEARNER_ID);
        $hasher = new DefaultPasswordHasher();
        $this->assertFalse($hasher->check(self::CURRENT_PASSWORD, $learner->password));
        $this->assertTrue($hasher->check(self::NEW_PASSWORD, $learner->password));
        $this->assertMailCount(1);
        $this->assertMailSentTo('margaret@example.com');
        $this->assertMailSubjectContains('Your account password was changed');
        $this->assertMailContains('If you did not make this change');
    }

    public function testIncorrectCurrentPasswordIsRejected(): void
    {
        $this->loginAs(self::LEARNER_ID);
        $this->enableCsrfToken();

        $this->post('/settings/password', [
            'current_password' => 'IncorrectPassword1!',
            'password' => self::NEW_PASSWORD,
            'password_confirm' => self::NEW_PASSWORD,
        ]);

        $this->assertResponseOk();
        $this->assertResponseContains('The current password is incorrect.');
        $learner = $this->fetchTable('Users')->get(self::LEARNER_ID);
        $this->assertTrue((new DefaultPasswordHasher())->check(self::CURRENT_PASSWORD, $learner->password));
        $this->assertNoMailSent();
    }

    public function testCurrentPasswordCannotBeReused(): void
    {
        $this->loginAs(self::LEARNER_ID);
        $this->enableCsrfToken();

        $this->post('/settings/password', [
            'current_password' => self::CURRENT_PASSWORD,
            'password' => self::CURRENT_PASSWORD,
            'password_confirm' => self::CURRENT_PASSWORD,
        ]);

        $this->assertResponseOk();
        $this->assertResponseContains('Your new password must be different from your current password.');
        $this->assertNoMailSent();
    }

    public function testNewPasswordRulesAndConfirmationAreEnforced(): void
    {
        $this->loginAs(self::LEARNER_ID);
        $this->enableCsrfToken();

        $this->post('/settings/password', [
            'current_password' => self::CURRENT_PASSWORD,
            'password' => 'weak',
            'password_confirm' => 'different',
        ]);

        $this->assertResponseOk();
        $this->assertResponseContains('Password must be at least 8 characters long');
        $this->assertResponseContains('Both passwords must match');
        $this->assertNoMailSent();
    }

    public function testLearnerCanUpdateAllowlistedProfileFields(): void
    {
        $this->loginAs(self::LEARNER_ID);
        $this->enableCsrfToken();

        $this->post('/settings', [
            'first_name' => '  Margaret  ',
            'last_name' => '  Wilson  ',
            'display_name' => '  Maggie  ',
            'email' => 'maggie@example.com',
            'phone' => '0412345678',
            'role' => 'admin',
            'status' => 'disabled',
        ]);

        $this->assertRedirect('/settings');
        $learner = $this->fetchTable('Users')->get(self::LEARNER_ID);
        $this->assertSame('Margaret', $learner->first_name);
        $this->assertSame('Wilson', $learner->last_name);
        $this->assertSame('Maggie', $learner->display_name);
        $this->assertSame('Maggie', $learner->full_name);
        $this->assertSame('maggie@example.com', $learner->email);
        $this->assertSame('0412345678', $learner->phone);
        $this->assertSame('learner', $learner->role);
        $this->assertSame('active', $learner->status);
        $this->assertSession('Maggie', 'Auth.display_name');
        $this->assertSession('maggie@example.com', 'Auth.email');
    }

    public function testDuplicateEmailIsRejected(): void
    {
        $this->loginAs(self::LEARNER_ID);
        $this->enableCsrfToken();

        $this->post('/settings', [
            'first_name' => 'Margaret',
            'last_name' => 'Learner',
            'email' => 'other@example.com',
        ]);

        $this->assertResponseOk();
        $this->assertResponseContains('Please correct the highlighted fields.');
        $learner = $this->fetchTable('Users')->get(self::LEARNER_ID);
        $this->assertSame('margaret@example.com', $learner->email);
    }

    public function testInvalidPhoneIsRejected(): void
    {
        $this->loginAs(self::LEARNER_ID);
        $this->enableCsrfToken();

        $this->post('/settings', [
            'first_name' => 'Margaret',
            'last_name' => 'Learner',
            'email' => 'margaret@example.com',
            'phone' => '0412 345 678',
        ]);

        $this->assertResponseOk();
        $this->assertResponseContains('Enter a 10-digit phone number without spaces.');
        $learner = $this->fetchTable('Users')->get(self::LEARNER_ID);
        $this->assertNull($learner->phone);
    }

    public function testPlaceholderPhoneIsRejected(): void
    {
        $this->loginAs(self::LEARNER_ID);
        $this->enableCsrfToken();

        $this->post('/settings', [
            'first_name' => 'Margaret',
            'last_name' => 'Learner',
            'email' => 'margaret@example.com',
            'phone' => '0000000000',
        ]);

        $this->assertResponseOk();
        $this->assertResponseContains('Enter a 10-digit phone number without spaces.');
        $this->assertNull($this->fetchTable('Users')->get(self::LEARNER_ID)->phone);
    }

    public function testNonImageAvatarIsRejected(): void
    {
        $temporaryFile = tempnam(sys_get_temp_dir(), 'avatar-test-');
        $this->assertNotFalse($temporaryFile);
        file_put_contents($temporaryFile, 'This is not an image.');

        $this->loginAs(self::LEARNER_ID);
        $this->enableCsrfToken();
        $this->post('/settings', [
            'first_name' => 'Margaret',
            'last_name' => 'Learner',
            'email' => 'margaret@example.com',
            'avatar_upload' => new UploadedFile(
                $temporaryFile,
                filesize($temporaryFile),
                UPLOAD_ERR_OK,
                'avatar.png',
                'image/png',
            ),
        ]);

        $this->assertResponseOk();
        $this->assertResponseContains('Profile photos must be PNG or JPEG files.');
        $learner = $this->fetchTable('Users')->get(self::LEARNER_ID);
        $this->assertNull($learner->avatar_path);
        $this->assertNull($learner->profile_photo_file_id);
        $this->assertSame(0, $this->fetchTable('StoredFiles')->find()->count());
        unlink($temporaryFile);
    }

    public function testValidPngAvatarIsStoredInDatabaseAndServedToOwner(): void
    {
        $temporaryFile = tempnam(sys_get_temp_dir(), 'avatar-test-');
        $this->assertNotFalse($temporaryFile);
        $png = base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=',
            true,
        );
        $this->assertNotFalse($png);
        file_put_contents($temporaryFile, $png);

        $this->loginAs(self::LEARNER_ID);
        $this->enableCsrfToken();
        $this->post('/settings', [
            'first_name' => 'Margaret',
            'last_name' => 'Learner',
            'email' => 'margaret@example.com',
            'avatar_upload' => new UploadedFile(
                $temporaryFile,
                filesize($temporaryFile),
                UPLOAD_ERR_OK,
                'unsafe-original-name.png',
                'image/png',
            ),
        ]);

        $this->assertRedirect('/settings');
        $learner = $this->fetchTable('Users')->get(self::LEARNER_ID);
        $this->assertNotNull($learner->profile_photo_file_id);
        $this->assertNull($learner->avatar_path);
        $storedFile = $this->fetchTable('StoredFiles')->find()
            ->select(['id', 'mime_type', 'byte_size', 'file_data', 'is_public'])
            ->where(['id' => (int)$learner->profile_photo_file_id])
            ->firstOrFail();
        $this->assertSame('image/png', $storedFile->mime_type);
        $this->assertSame(strlen($png), $storedFile->byte_size);
        $this->assertFalse($storedFile->is_public);

        $this->get('/settings/profile-photo');
        $this->assertResponseOk();
        $this->assertHeader('Content-Type', 'image/png');
        $this->assertHeader('Cache-Control', 'private, no-store');
        $this->assertHeader('X-Content-Type-Options', 'nosniff');
        $this->assertSame($png, (string)$this->_response->getBody());
        unlink($temporaryFile);
    }

    public function testGuestCannotAccessProfilePhoto(): void
    {
        $this->get('/settings/profile-photo');

        $this->assertRedirectContains('/auth/login');
    }

    public function testAdminCannotAccessLearnerProfilePhoto(): void
    {
        $this->loginAs(self::ADMIN_ID, 'admin');

        $this->get('/settings/profile-photo');

        $this->assertResponseCode(403);
    }

    public function testProfilePhotoLargerThanOneMegabyteIsRejected(): void
    {
        $temporaryFile = tempnam(sys_get_temp_dir(), 'avatar-test-');
        $this->assertNotFalse($temporaryFile);
        file_put_contents($temporaryFile, 'not read because the declared upload is too large');

        $this->loginAs(self::LEARNER_ID);
        $this->enableCsrfToken();
        $this->post('/settings', [
            'first_name' => 'Margaret',
            'last_name' => 'Learner',
            'email' => 'margaret@example.com',
            'avatar_upload' => new UploadedFile(
                $temporaryFile,
                1048577,
                UPLOAD_ERR_OK,
                'large-profile.png',
                'image/png',
            ),
        ]);

        $this->assertResponseOk();
        $this->assertResponseContains('Profile photos must be no larger than 1 MB.');
        $this->assertSame(0, $this->fetchTable('StoredFiles')->find()->count());
        unlink($temporaryFile);
    }

    public function testMissingProfilePhotoReturnsNotFound(): void
    {
        $this->loginAs(self::LEARNER_ID);

        $this->get('/settings/profile-photo');

        $this->assertResponseCode(404);
    }

    private function insertUser(
        string $id,
        string $firstName,
        string $lastName,
        string $email,
        string $role,
    ): void {
        $this->connection->insert('users', [
            'id' => $id,
            'first_name' => $firstName,
            'last_name' => $lastName,
            'display_name' => null,
            'email' => $email,
            'password' => self::CURRENT_PASSWORD_HASH,
            'role' => $role,
            'status' => 'active',
            'phone' => null,
            'avatar_path' => null,
            'profile_photo_file_id' => null,
            'created' => '2026-09-01 10:00:00',
            'modified' => '2026-09-01 10:00:00',
        ]);
    }

    private function insertDeletionRelatedRecords(): void
    {
        $this->connection->insert('course_categories', [
            'id' => self::TEST_CATEGORY_ID,
            'name' => 'Deletion test category',
            'slug' => 'deletion-test-category',
            'display_order' => 999,
            'is_active' => 1,
        ]);
        $this->connection->insert('courses', [
            'id' => self::TEST_COURSE_ID,
            'category_id' => self::TEST_CATEGORY_ID,
            'title' => 'Deletion test course',
            'slug' => 'deletion-test-course',
            'short_description' => 'Used only to test account deletion.',
            'difficulty' => 'beginner',
            'is_free' => 1,
            'status' => 'published',
            'display_order' => 999,
        ]);
        $this->connection->insert('enrolments', [
            'id' => self::TEST_ENROLMENT_ID,
            'user_id' => self::LEARNER_ID,
            'course_id' => self::TEST_COURSE_ID,
            'status' => 'in_progress',
        ]);
        $this->connection->insert('enquiries', [
            'id' => self::TEST_ENQUIRY_ID,
            'user_id' => self::LEARNER_ID,
            'full_name' => 'Margaret Learner',
            'email' => 'margaret@example.com',
            'subject' => 'Deletion test enquiry',
            'message' => 'Personal enquiry content.',
            'status' => 'new',
        ]);
    }

    private function loginAs(string $id, string $role = 'learner'): void
    {
        $isAdmin = $role === 'admin';
        $this->session([
            'Auth' => [
                'id' => $id,
                'first_name' => $isAdmin ? 'Peter' : 'Margaret',
                'last_name' => $isAdmin ? 'Admin' : 'Learner',
                'display_name' => null,
                'email' => $isAdmin ? 'admin@example.com' : 'margaret@example.com',
                'role' => $role,
                'status' => 'active',
                'phone' => null,
                'avatar_path' => null,
                'profile_photo_file_id' => null,
            ],
        ]);
    }
}
