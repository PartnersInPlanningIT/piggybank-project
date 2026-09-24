<?php
declare(strict_types=1);

namespace App\Test\TestCase\Controller\Admin;

use App\Service\EmailSignatureService;
use Cake\Core\Configure;
use Cake\Database\Connection;
use Cake\Datasource\ConnectionManager;
use Cake\I18n\DateTime;
use Cake\TestSuite\EmailTrait;
use Cake\TestSuite\IntegrationTestTrait;
use Cake\TestSuite\TestCase;
use Cake\TestSuite\TestEmailTransport;
use function Cake\Core\env;

/**
 * Administrator enquiry inbox tests.
 */
class EnquiriesControllerTest extends TestCase
{
    use EmailTrait;
    use IntegrationTestTrait;

    private const ADMIN_ID = '10000000-0000-4000-8000-000000000001';

    private const LEARNER_ID = '10000000-0000-4000-8000-000000000002';

    private const MAIL_FROM = 'fixed-sender@example.com';

    private const MAIL_TO = 'configured-inbox@example.com';

    private const FOOTER_EMAIL = 'footer-only@example.com';

    private const EMAIL_SIGNATURE_HTML = '<p>Kind regards,</p>'
        . '<p><strong>Managed Signature Team</strong></p>'
        . '<img src="/content-blocks/uploads/signature.png" alt="Signature mark">';

    /**
     * @var array<string>
     */
    protected array $fixtures = [
        'app.Users',
        'app.Enquiries',
    ];

    private Connection $connection;

    /**
     * @var array<string, mixed>
     */
    private array $originalEnquiryMailConfig = [];

    protected function setUp(): void
    {
        parent::setUp();

        /** @var \Cake\Database\Connection $connection */
        $connection = ConnectionManager::get('test');
        $this->connection = $connection;
        $this->originalEnquiryMailConfig = (array)Configure::read('EnquiryMail');
        Configure::write('EnquiryMail', [
            'to' => self::MAIL_TO,
            'from' => self::MAIL_FROM,
        ]);
        $this->seedUsers();
        $this->seedEnquiries();
        $this->connection->update(
            'content_blocks',
            ['value' => self::FOOTER_EMAIL],
            ['slug' => 'footer-email-address'],
        );
        $this->connection->update(
            'content_blocks',
            ['value' => self::EMAIL_SIGNATURE_HTML],
            ['slug' => EmailSignatureService::EMAIL_SIGNATURE_SLUG],
        );
    }

    protected function tearDown(): void
    {
        Configure::write('EnquiryMail', $this->originalEnquiryMailConfig);
        unset($this->connection);

        parent::tearDown();
    }

    public function testGuestIsRedirectedToLogin(): void
    {
        $this->get('/admin/enquiries');

        $this->assertRedirectContains('/auth/login');
        $this->assertRedirectContains('redirect=%2Fadmin%2Fenquiries');
    }

    public function testLearnerCannotAccessInbox(): void
    {
        $this->loginAs(self::LEARNER_ID, 'learner');

        $this->get('/admin/enquiries');

        $this->assertRedirect('/dashboard');
    }

    public function testAdminCanViewAllEnquiriesNewestFirst(): void
    {
        $this->loginAs(self::ADMIN_ID, 'admin');

        $this->get('/admin/enquiries');

        $this->assertResponseOk();
        $this->assertResponseContains('Enquiry management');
        $this->assertResponseContains('Quick reply');
        $this->assertResponseContains(self::MAIL_FROM);
        $body = (string)$this->_response->getBody();
        $this->assertStringContainsString('Older question', $body);
        $this->assertStringContainsString('Latest question', $body);
        $this->assertLessThan(
            strpos($body, 'Older question'),
            strpos($body, 'Latest question'),
            'The newest enquiry should appear first.',
        );
    }

    public function testStatusAndSearchFiltersNarrowTheInbox(): void
    {
        $this->loginAs(self::ADMIN_ID, 'admin');

        $this->get('/admin/enquiries?status=new&q=Older');

        $this->assertResponseOk();
        $this->assertResponseContains('Older question');
        $this->assertResponseNotContains('Latest question');
    }

    public function testDetailEscapesMessageAndOffersServerSideReply(): void
    {
        $this->connection->update(
            'enquiries',
            ['message' => '<script>alert("xss")</script>'],
            ['id' => 2],
        );
        $this->loginAs(self::ADMIN_ID, 'admin');

        $this->get('/admin/enquiries/2');

        $this->assertResponseOk();
        $this->assertResponseContains('&lt;script&gt;alert(&quot;xss&quot;)&lt;/script&gt;');
        $this->assertResponseNotContains('<script>alert("xss")</script>');
        $this->assertResponseContains('name="reply_message"');
        $this->assertResponseContains(self::MAIL_FROM);
        $this->assertResponseContains('Email signature');
        $this->assertResponseContains('Managed Signature Team');
        $this->assertResponseRegExp('/href="\/admin\/manage-content\/edit\/\d+"/');
    }

    public function testValidQuickReplyUsesConfiguredEmailAndTracksResponse(): void
    {
        $this->loginAs(self::ADMIN_ID, 'admin');
        $this->enableCsrfToken();
        $this->post('/admin/enquiries/1/reply', [
            'reply_subject' => 'Re: Older question',
            'reply_message' => 'Thanks for getting in touch. Here is the answer you need.',
        ]);

        $this->assertRedirect('/admin/enquiries/1');
        $this->assertMailCount(1);
        $this->assertMailSentTo('older.sender@example.com');
        $this->assertMailSentFrom(self::MAIL_FROM);
        $this->assertMailSentWith(self::MAIL_FROM, 'replyTo');
        $this->assertMailSubjectContains('Re: Older question');
        $this->assertMailContains('Here is the answer');
        $this->assertMailContains('Managed Signature Team');

        $expectedReturnPath = (string)env(
            'EMAIL_RETURN_PATH',
            env('EMAIL_DEFAULT_FROM', 'admin@u26s1151.iedev.org'),
        );
        $message = TestEmailTransport::getMessages()[0];
        $this->assertArrayHasKey($expectedReturnPath, $message->getReturnPath());
        $htmlBody = $message->getBodyHtml();
        $messagePosition = strpos($htmlBody, 'Here is the answer');
        $signaturePosition = strpos($htmlBody, 'Managed Signature Team');
        $this->assertNotFalse($messagePosition);
        $this->assertNotFalse($signaturePosition);
        $this->assertLessThan($signaturePosition, $messagePosition);
        $this->assertStringContainsString(
            'src="http://localhost/content-blocks/uploads/signature.png"',
            $htmlBody,
        );

        $enquiry = $this->fetchTable('Enquiries')->get(1);
        $this->assertSame('in_progress', $enquiry->status);
        $this->assertSame(self::ADMIN_ID, $enquiry->assigned_admin_id);
        $this->assertSame(self::MAIL_FROM, $enquiry->reply_from_email);
        $this->assertSame('Re: Older question', $enquiry->reply_subject);
        $this->assertNotNull($enquiry->replied_at);
        $this->assertNull($enquiry->resolved_at);
    }

    public function testBlankSignatureDoesNotPreventReply(): void
    {
        $this->connection->update(
            'content_blocks',
            ['value' => ''],
            ['slug' => EmailSignatureService::EMAIL_SIGNATURE_SLUG],
        );
        $this->loginAs(self::ADMIN_ID, 'admin');
        $this->enableCsrfToken();
        $this->post('/admin/enquiries/1/reply', [
            'reply_subject' => 'Re: Older question',
            'reply_message' => 'A reply without a configured signature.',
        ]);

        $this->assertRedirect('/admin/enquiries/1');
        $this->assertMailCount(1);
        $message = TestEmailTransport::getMessages()[0];
        $this->assertStringContainsString(
            'A reply without a configured signature.',
            $message->getBodyHtml(),
        );
        $this->assertStringNotContainsString('Managed Signature Team', $message->getBodyHtml());
    }

    public function testReplyCanResolveTheEnquiry(): void
    {
        $this->loginAs(self::ADMIN_ID, 'admin');
        $this->enableCsrfToken();
        $this->post('/admin/enquiries/1/reply', [
            'reply_subject' => 'Re: Older question',
            'reply_message' => 'This resolves your enquiry.',
            'mark_resolved' => '1',
        ]);

        $this->assertRedirect('/admin/enquiries/1');
        $enquiry = $this->fetchTable('Enquiries')->get(1);
        $this->assertSame('resolved', $enquiry->status);
        $this->assertNotNull($enquiry->resolved_at);
    }

    public function testEmptyReplyDoesNotSendOrChangeWorkflow(): void
    {
        $this->loginAs(self::ADMIN_ID, 'admin');
        $this->enableCsrfToken();
        $this->post('/admin/enquiries/1/reply', [
            'reply_subject' => 'Re: Older question',
            'reply_message' => '   ',
        ]);

        $this->assertRedirect('/admin/enquiries/1#reply');
        $this->assertNoMailSent();
        $enquiry = $this->fetchTable('Enquiries')->get(1);
        $this->assertSame('new', $enquiry->status);
        $this->assertNull($enquiry->replied_at);
    }

    public function testInvalidFixedSenderPreventsQuickReply(): void
    {
        Configure::write('EnquiryMail.from', 'not-an-email');
        $this->loginAs(self::ADMIN_ID, 'admin');
        $this->enableCsrfToken();
        $this->post('/admin/enquiries/1/reply', [
            'reply_subject' => 'Re: Older question',
            'reply_message' => 'This message must not be sent.',
        ]);

        $this->assertRedirect('/admin/enquiries/1#reply');
        $this->assertNoMailSent();
        $enquiry = $this->fetchTable('Enquiries')->get(1);
        $this->assertSame('new', $enquiry->status);
        $this->assertNull($enquiry->replied_at);
    }

    public function testStatusCanBeUpdatedWithoutSendingEmail(): void
    {
        $this->loginAs(self::ADMIN_ID, 'admin');
        $this->enableCsrfToken();
        $this->post('/admin/enquiries/1/status', ['status' => 'resolved']);

        $this->assertRedirect('/admin/enquiries/1');
        $this->assertNoMailSent();
        $enquiry = $this->fetchTable('Enquiries')->get(1);
        $this->assertSame('resolved', $enquiry->status);
        $this->assertSame(self::ADMIN_ID, $enquiry->assigned_admin_id);
        $this->assertNotNull($enquiry->resolved_at);
    }

    public function testReplyEndpointRejectsGet(): void
    {
        $this->loginAs(self::ADMIN_ID, 'admin');

        $this->get('/admin/enquiries/1/reply');

        $this->assertResponseCode(405);
    }

    private function seedUsers(): void
    {
        $this->connection->insert('users', [
            'id' => self::ADMIN_ID,
            'first_name' => 'Peter',
            'last_name' => 'Admin',
            'email' => 'peter.admin@example.com',
            'password' => 'not-used-in-this-test',
            'role' => 'admin',
        ]);
        $this->connection->insert('users', [
            'id' => self::LEARNER_ID,
            'first_name' => 'Alex',
            'last_name' => 'Learner',
            'email' => 'alex.learner@example.com',
            'password' => 'not-used-in-this-test',
            'role' => 'learner',
        ]);
    }

    private function seedEnquiries(): void
    {
        $this->connection->insert('enquiries', [
            'id' => 1,
            'full_name' => 'Older Sender',
            'email' => 'older.sender@example.com',
            'subject' => 'Older question',
            'message' => 'This enquiry arrived first.',
            'status' => 'new',
            'created' => DateTime::now()->subDays(2),
            'modified' => DateTime::now()->subDays(2),
        ]);
        $this->connection->insert('enquiries', [
            'id' => 2,
            'full_name' => 'Latest Sender',
            'email' => 'latest.sender@example.com',
            'subject' => 'Latest question',
            'message' => 'This enquiry arrived most recently.',
            'status' => 'in_progress',
            'confirmation_sent_at' => DateTime::now()->subDays(1),
            'created' => DateTime::now()->subDays(1),
            'modified' => DateTime::now()->subDays(1),
        ]);
    }

    private function loginAs(string $id, string $role): void
    {
        $isAdmin = $role === 'admin';
        $this->session([
            'Auth' => [
                'id' => $id,
                'first_name' => $isAdmin ? 'Peter' : 'Alex',
                'last_name' => $isAdmin ? 'Admin' : 'Learner',
                'email' => $isAdmin ? 'peter.admin@example.com' : 'alex.learner@example.com',
                'role' => $role,
            ],
        ]);
    }
}
