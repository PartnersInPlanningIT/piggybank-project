<?php
declare(strict_types=1);

namespace App\Test\TestCase\Controller;

use Cake\Core\Configure;
use Cake\Datasource\ConnectionManager;
use Cake\TestSuite\EmailTrait;
use Cake\TestSuite\IntegrationTestTrait;
use Cake\TestSuite\TestCase;
use Cake\TestSuite\TestEmailTransport;
use function Cake\Core\env;

/**
 * Public Contact Us submission tests.
 */
class EnquiriesControllerTest extends TestCase
{
    use EmailTrait;
    use IntegrationTestTrait;

    private const MAIL_FROM = 'fixed-sender@example.com';

    private const MAIL_TO = 'configured-inbox@example.com';

    private const FOOTER_EMAIL = 'footer-only@example.com';

    /**
     * @var array<string>
     */
    protected array $fixtures = [
        'app.Users',
        'app.Enquiries',
    ];

    /**
     * @var array<string, mixed>
     */
    private array $originalEnquiryMailConfig = [];

    protected function setUp(): void
    {
        parent::setUp();

        $this->originalEnquiryMailConfig = (array)Configure::read('EnquiryMail');
        Configure::write('EnquiryMail', [
            'to' => self::MAIL_TO,
            'from' => self::MAIL_FROM,
        ]);

        ConnectionManager::get('test')->update(
            'content_blocks',
            ['value' => self::FOOTER_EMAIL],
            ['slug' => 'footer-email-address'],
        );
    }

    protected function tearDown(): void
    {
        Configure::write('EnquiryMail', $this->originalEnquiryMailConfig);

        parent::tearDown();
    }

    public function testContactPageIsPublic(): void
    {
        $this->get('/contact');

        $this->assertResponseOk();
        $this->assertResponseContains('Send enquiry');
    }

    public function testSuccessPageRequiresACompletedSubmission(): void
    {
        $this->get('/contact/success');

        $this->assertRedirect('/contact');
    }

    public function testValidSubmissionIsSavedAndSendsConfirmationAndAdminAlert(): void
    {
        $this->enableCsrfToken();
        $this->enableSecurityToken();
        $this->post('/contact', [
            'full_name' => 'Jordan Sender',
            'email' => 'jordan.sender@example.com',
            'subject' => 'Help with budgeting',
            'message' => 'Could you recommend a course for a first-time budget?',
        ]);

        $this->assertRedirect('/contact/success');
        $this->assertMailCount(2);
        $this->assertMailSentToAt(0, 'jordan.sender@example.com');
        $this->assertMailSentToAt(1, self::MAIL_TO);
        $this->assertMailSentFromAt(0, self::MAIL_FROM);
        $this->assertMailSentFromAt(1, self::MAIL_FROM);
        $this->assertMailSentWithAt(0, self::MAIL_FROM, 'replyTo');
        $this->assertMailSentWithAt(1, 'jordan.sender@example.com', 'replyTo');
        $this->assertMailSubjectContainsAt(0, 'Help with budgeting');
        $this->assertMailContainsAt(0, 'first-time budget');

        $expectedReturnPath = (string)env(
            'EMAIL_RETURN_PATH',
            env('EMAIL_DEFAULT_FROM', 'admin@u26s1151.iedev.org'),
        );
        foreach (TestEmailTransport::getMessages() as $message) {
            $this->assertArrayHasKey($expectedReturnPath, $message->getReturnPath());
        }

        $enquiry = $this->fetchTable('Enquiries')
            ->find()
            ->where(['email' => 'jordan.sender@example.com'])
            ->firstOrFail();

        $this->assertSame('new', $enquiry->status);
        $this->assertNotNull($enquiry->confirmation_sent_at);
        $this->assertNull($enquiry->assigned_admin_id);

        $this->session(['Contact.confirmation_sent' => true]);
        $this->get('/contact/success');
        $this->assertResponseOk();
        $this->assertResponseContains('sent a confirmation email');
    }

    public function testFooterContentBlockDoesNotControlEnquiryMail(): void
    {
        ConnectionManager::get('test')->update(
            'content_blocks',
            ['value' => 'not-an-email'],
            ['slug' => 'footer-email-address'],
        );

        $this->enableCsrfToken();
        $this->enableSecurityToken();
        $this->post('/contact', [
            'full_name' => 'Jordan Sender',
            'email' => 'jordan.sender@example.com',
            'subject' => 'Email transport fallback',
            'message' => 'Please keep this enquiry even when email is unavailable.',
        ]);

        $this->assertRedirect('/contact/success');
        $this->assertMailCount(2);
        $this->assertMailSentToAt(1, self::MAIL_TO);
        $this->assertMailSentFromAt(0, self::MAIL_FROM);
        $this->assertMailSentFromAt(1, self::MAIL_FROM);
        $this->assertSame(1, $this->fetchTable('Enquiries')->find()->count());

        $enquiry = $this->fetchTable('Enquiries')->find()->firstOrFail();
        $this->assertNotNull($enquiry->confirmation_sent_at);

        $this->session(['Contact.confirmation_sent' => true]);
        $this->get('/contact/success');
        $this->assertResponseOk();
        $this->assertResponseContains('sent a confirmation email');
    }

    public function testSubmissionIsSavedWhenFixedSenderConfigIsInvalid(): void
    {
        Configure::write('EnquiryMail.from', 'not-an-email');

        $this->enableCsrfToken();
        $this->enableSecurityToken();
        $this->post('/contact', [
            'full_name' => 'Jordan Sender',
            'email' => 'jordan.sender@example.com',
            'subject' => 'Email transport fallback',
            'message' => 'Please keep this enquiry even when email is unavailable.',
        ]);

        $this->assertRedirect('/contact/success');
        $this->assertNoMailSent();
        $this->assertSame(1, $this->fetchTable('Enquiries')->find()->count());

        $this->session(['Contact.confirmation_sent' => false]);
        $this->get('/contact/success');
        $this->assertResponseOk();
        $this->assertResponseContains('could not send the usual confirmation email');
    }

    public function testInvalidAdminInboxStillSendsSubmitterConfirmation(): void
    {
        Configure::write('EnquiryMail.to', 'not-an-email');

        $this->enableCsrfToken();
        $this->enableSecurityToken();
        $this->post('/contact', [
            'full_name' => 'Jordan Sender',
            'email' => 'jordan.sender@example.com',
            'subject' => 'Confirmation should still send',
            'message' => 'Please save this enquiry and confirm it to me.',
        ]);

        $this->assertRedirect('/contact/success');
        $this->assertMailCount(1);
        $this->assertMailSentTo('jordan.sender@example.com');
        $this->assertMailSentFrom(self::MAIL_FROM);

        $enquiry = $this->fetchTable('Enquiries')->find()->firstOrFail();
        $this->assertNotNull($enquiry->confirmation_sent_at);
    }

    public function testInvalidEmailIsNotSavedOrMailed(): void
    {
        $this->enableCsrfToken();
        $this->enableSecurityToken();
        $this->post('/contact', [
            'full_name' => 'Jordan Sender',
            'email' => 'not-an-email',
            'subject' => 'Help with budgeting',
            'message' => 'Could you help?',
        ]);

        $this->assertResponseOk();
        $this->assertNoMailSent();
        $this->assertSame(0, $this->fetchTable('Enquiries')->find()->count());
        $this->assertResponseContains('Enter a valid email address.');
        $this->assertResponseContains('not-an-email');
    }

    public function testRepeatedEmailDomainSectionsAreRejected(): void
    {
        $this->enableCsrfToken();
        $this->enableSecurityToken();
        $this->post('/contact', [
            'full_name' => 'Maggie Wilson',
            'email' => 'maggie_wilson@u26s1151.iedev.org.au.org.au.org',
            'subject' => 'Help with a course',
            'message' => 'Could you please help?',
        ]);

        $this->assertResponseOk();
        $this->assertNoMailSent();
        $this->assertSame(0, $this->fetchTable('Enquiries')->find()->count());
        $this->assertResponseContains('Enter a valid email address.');
    }

    public function testOverlongMessageIsRejectedBeforePersistence(): void
    {
        $this->enableCsrfToken();
        $this->enableSecurityToken();
        $this->post('/contact', [
            'full_name' => 'Jordan Sender',
            'email' => 'jordan.sender@example.com',
            'subject' => 'Long message',
            'message' => str_repeat('a', 16001),
        ]);

        $this->assertResponseOk();
        $this->assertNoMailSent();
        $this->assertSame(0, $this->fetchTable('Enquiries')->find()->count());
        $this->assertResponseContains('16,000 characters');
    }

    public function testPublicSubmissionCannotSetWorkflowFields(): void
    {
        $this->enableCsrfToken();
        $this->enableSecurityToken();
        $this->post('/contact', [
            'full_name' => 'Jordan Sender',
            'email' => 'jordan.sender@example.com',
            'subject' => 'Workflow protection',
            'message' => 'This should remain a new enquiry.',
            'status' => 'resolved',
            'assigned_admin_id' => '10000000-0000-4000-8000-000000000001',
            'reply_message' => 'Injected response',
        ]);

        $this->assertRedirect('/contact/success');
        $enquiry = $this->fetchTable('Enquiries')->find()->firstOrFail();
        $this->assertSame('new', $enquiry->status);
        $this->assertNull($enquiry->assigned_admin_id);
        $this->assertNull($enquiry->reply_message);
    }
}
