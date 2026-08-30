<?php
declare(strict_types=1);

namespace App\Test\TestCase\Controller;

use Cake\Datasource\ConnectionManager;
use Cake\TestSuite\EmailTrait;
use Cake\TestSuite\IntegrationTestTrait;
use Cake\TestSuite\TestCase;

/**
 * Public Contact Us submission tests.
 */
class EnquiriesControllerTest extends TestCase
{
    use EmailTrait;
    use IntegrationTestTrait;

    private const ADMIN_EMAIL = 'support@example.com';

    /**
     * @var array<string>
     */
    protected array $fixtures = [
        'app.Users',
        'app.Enquiries',
    ];

    protected function setUp(): void
    {
        parent::setUp();

        ConnectionManager::get('test')->update(
            'content_blocks',
            ['value' => self::ADMIN_EMAIL],
            ['slug' => 'footer-email-address'],
        );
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
        $this->assertMailSentToAt(1, self::ADMIN_EMAIL);
        $this->assertMailSentFromAt(0, self::ADMIN_EMAIL);
        $this->assertMailSentFromAt(1, self::ADMIN_EMAIL);
        $this->assertMailSubjectContainsAt(0, 'Help with budgeting');
        $this->assertMailContainsAt(0, 'first-time budget');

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

    public function testSubmissionIsSavedWhenAdminEmailIsInvalid(): void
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
        $this->assertNoMailSent();
        $this->assertSame(1, $this->fetchTable('Enquiries')->find()->count());

        $this->session(['Contact.confirmation_sent' => false]);
        $this->get('/contact/success');
        $this->assertResponseOk();
        $this->assertResponseContains('could not send the usual confirmation email');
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
        $this->assertResponseContains('not-an-email');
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
