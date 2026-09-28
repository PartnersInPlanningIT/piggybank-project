<?php
declare(strict_types=1);

namespace App\Test\TestCase\Controller\Admin;

use App\Service\CertificateTemplateService;
use App\Test\TestCase\Support\CertificateTestDataTrait;
use Cake\Database\Connection;
use Cake\Datasource\ConnectionManager;
use Cake\TestSuite\IntegrationTestTrait;
use Cake\TestSuite\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;

class CertificateTemplatesControllerTest extends TestCase
{
    use IntegrationTestTrait;
    use CertificateTestDataTrait;

    private const LEARNER_ID = '50000000-0000-4000-8000-000000000001';
    private const ADMIN_ID = '50000000-0000-4000-8000-000000000099';
    private const URL = '/admin/manage-content/certificate-template';
    private Connection $connection;
    private array $originalBlock;
    protected array $fixtures = [
        'app.Users', 'app.CourseCategories', 'app.Courses', 'app.Enrolments', 'app.Certificates',
        'app.Lessons', 'app.LessonProgress', 'app.Quizzes', 'app.QuizAttempts',
        'app.Notifications', 'app.NotificationRecipients', 'app.NotificationRateLimits',
    ];

    protected function setUp(): void
    {
        parent::setUp();
        $this->connection = ConnectionManager::get('test');
        $this->seedCompletedEnrolments();
        $this->connection->insert('users', ['id' => self::ADMIN_ID, 'role' => 'admin', 'first_name' => 'Peter',
            'last_name' => 'Admin', 'email' => 'admin@example.com', 'password' => 'unused',
            'created' => '2026-09-01 10:00:00', 'modified' => '2026-09-01 10:00:00']);
        $this->originalBlock = $this->fetchTable('ContentBlocks.ContentBlocks')->find()
            ->where(['slug' => CertificateTemplateService::SLUG])->enableHydration(false)->firstOrFail();
    }

    protected function tearDown(): void
    {
        $this->connection->update('content_blocks', [
            'value' => $this->originalBlock['value'], 'previous_value' => $this->originalBlock['previous_value'],
            'modified' => $this->originalBlock['modified']->format('Y-m-d H:i:s'),
        ], ['id' => $this->originalBlock['id']]);
        parent::tearDown();
    }

    private function login(string $role = 'admin'): void
    {
        $this->session(['Auth' => ['id' => $role === 'admin' ? self::ADMIN_ID : self::LEARNER_ID,
            'role' => $role, 'first_name' => 'Peter', 'last_name' => 'Admin']]);
    }

    public function testOnlyAdminCanReadAndSaveTemplate(): void
    {
        $this->get(self::URL);
        $this->assertRedirectContains('/auth/login');
        $this->enableCsrfToken();
        $this->post(self::URL, ['template' => (new CertificateTemplateService())->defaults()]);
        $this->assertRedirectContains('/auth/login');
        $this->login('learner');
        $this->get(self::URL);
        $this->assertRedirect('/dashboard');
        $this->post(self::URL, ['template' => ['brand' => 'Unauthorised edit']]);
        $this->assertRedirect('/dashboard');
        $this->assertSame($this->originalBlock['value'], $this->fetchTable('ContentBlocks.ContentBlocks')->get($this->originalBlock['id'])->value);
    }

    public function testManageContentLinksToEditorAndPreview(): void
    {
        $this->login();
        $this->get('/admin/manage-content');
        $this->assertResponseOk();
        $this->assertResponseContains('href="' . self::URL . '"');
        $this->get(self::URL);
        $this->assertResponseOk();
        $this->assertResponseContains('Certificate preview');
        $this->assertResponseContains('PBP-SAMPLE-0001');
        $this->assertResponseContains('name="template[brand]"');
        $this->assertResponseNotContains('name="learnerName"');
    }

    public function testSaveSanitisesAndUpdatesLearnerCertificateWithoutChangingAchievement(): void
    {
        $service = new CertificateTemplateService();
        $input = $service->defaults();
        $input['brand'] = ' <b>Partners &amp; Planning</b> <script>alert(1)</script> ';
        $input['title'] = 'Learning achievement';
        $input['footer'] = 'Build a confident financial future.';
        $certificate = $this->fetchTable('Certificates')->issueForEnrolment(1, self::LEARNER_ID);
        $this->login();
        $this->enableCsrfToken();
        $this->post(self::URL, ['template' => $input + ['learner_name' => 'Forged name'], 'user_id' => 'forged']);
        $this->assertRedirect(self::URL);
        $this->assertSame('Partners & Planning', $service->get()['brand']);
        $this->assertArrayNotHasKey('learner_name', $service->get());
        $saved = $this->fetchTable('ContentBlocks.ContentBlocks')->get($this->originalBlock['id']);
        $this->assertSame($this->originalBlock['value'], $saved->previous_value);
        $this->assertStringNotContainsString('<script>', $saved->value);
        $this->login('learner');
        $this->get('/certificates/' . $certificate->id);
        $this->assertResponseOk();
        $this->assertResponseContains('Partners &amp; Planning');
        $this->assertResponseContains('Learning achievement');
        $this->assertResponseContains('Margaret Wilson');
        $this->assertResponseContains('Budgeting basics');
        $this->assertResponseContains('1 August 2026');
        $this->assertResponseContains($certificate->certificate_code);
        $this->assertResponseNotContains('Forged name');
        $this->get('/certificates/' . $certificate->id . '/download');
        $this->assertContentType('application/pdf');
        $this->assertStringStartsWith('%PDF-', (string)$this->_response->getBody());
        $this->assertSame(1, $this->fetchTable('Certificates')->find()->count());
    }

    public static function invalidValues(): array
    {
        return [
            'empty' => [''], 'whitespace' => ['   '], 'array' => [['malicious']],
            'too long' => [str_repeat('A', 71)], 'script only' => ['<script>alert(1)</script>'],
        ];
    }

    #[DataProvider('invalidValues')]
    public function testInvalidFieldsDoNotPartiallySave(mixed $value): void
    {
        $input = (new CertificateTemplateService())->defaults();
        $input['brand'] = $value;
        $input['footer'] = 'Should not be saved';
        $this->login();
        $this->enableCsrfToken();
        $this->post(self::URL, ['template' => $input]);
        $this->assertResponseCode(422);
        $this->assertResponseContains('aria-invalid="true"');
        $this->assertSame($this->originalBlock['value'], $this->fetchTable('ContentBlocks.ContentBlocks')->get($this->originalBlock['id'])->value);
    }

    public function testSaveRequiresCsrfAndOnlyGetOrPost(): void
    {
        $this->login();
        $this->post(self::URL, ['template' => (new CertificateTemplateService())->defaults()]);
        $this->assertResponseCode(403);
        $this->enableCsrfToken();
        $this->put(self::URL, ['template' => []]);
        $this->assertResponseCode(405);
    }

    public function testGenericContentEditorCannotBypassTemplateValidation(): void
    {
        $this->login();
        $this->enableCsrfToken();
        $id = $this->originalBlock['id'];
        $this->post('/content-blocks/content-blocks/edit/' . $id, ['value' => '<script>bad()</script>', 'label' => 'Wrong']);
        $this->assertRedirect(self::URL);
        $this->post('/content-blocks/content-blocks/restore/' . $id);
        $this->assertRedirect(self::URL);
        $this->assertSame($this->originalBlock['value'], $this->fetchTable('ContentBlocks.ContentBlocks')->get($id)->value);
    }
}
