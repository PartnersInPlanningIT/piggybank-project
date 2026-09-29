<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\CertificatesTable;
use Cake\Database\Connection;
use Cake\Datasource\ConnectionManager;
use Cake\I18n\DateTime;
use Cake\TestSuite\TestCase;
use InvalidArgumentException;

/**
 * App\Model\Table\CertificatesTable Test Case.
 */
class CertificatesTableTest extends TestCase
{
    use \App\Test\TestCase\Support\CertificateTestDataTrait;
    private const LEARNER_ID = '50000000-0000-4000-8000-000000000001';

    /**
     * @var array<string>
     */
    protected array $fixtures = [
        'app.Users',
        'app.CourseCategories',
        'app.Courses',
        'app.Enrolments',
        'app.Certificates',
        'app.Lessons', 'app.LessonProgress', 'app.Quizzes', 'app.QuizAttempts',
        'app.Notifications', 'app.NotificationRecipients', 'app.NotificationRateLimits',
    ];

    private CertificatesTable $Certificates;

    private Connection $connection;

    protected function setUp(): void
    {
        parent::setUp();

        /** @var \Cake\Database\Connection $connection */
        $connection = ConnectionManager::get('test');
        $this->connection = $connection;
        $this->Certificates = $this->fetchTable('Certificates');

        $this->seedCompletedEnrolments();
    }

    protected function tearDown(): void
    {
        unset($this->Certificates, $this->connection);

        parent::tearDown();
    }

    public function testIssueForEnrolmentCreatesPersistedCertificate(): void
    {
        $issuedAt = new DateTime('2026-08-12 09:30:00');

        $certificate = $this->Certificates->issueForEnrolment(1, self::LEARNER_ID, $issuedAt);

        $this->assertNotNull($certificate->id);
        $this->assertSame(1, $certificate->enrolment_id);
        $this->assertMatchesRegularExpression(
            '/^PBP-[A-F0-9]{24}$/',
            $certificate->certificate_code,
        );
        $this->assertSame(
            '2026-08-12 09:30:00',
            $certificate->issued_at->format('Y-m-d H:i:s'),
        );
        $this->assertNull($certificate->revoked_at);
        $this->assertSame(1, $this->Certificates->find()->count());
    }

    public function testIssueForEnrolmentIsIdempotent(): void
    {
        $first = $this->Certificates->issueForEnrolment(
            1,
            self::LEARNER_ID,
            new DateTime('2026-08-12 09:30:00'),
        );
        $second = $this->Certificates->issueForEnrolment(
            1,
            self::LEARNER_ID,
            new DateTime('2026-09-01 12:00:00'),
        );

        $this->assertSame($first->id, $second->id);
        $this->assertSame($first->certificate_code, $second->certificate_code);
        $this->assertSame(
            '2026-08-12 09:30:00',
            $second->issued_at->format('Y-m-d H:i:s'),
        );
        $this->assertSame(1, $this->Certificates->find()->count());
    }

    public function testIssueForEnrolmentRejectsIncompleteEnrolment(): void
    {
        $this->connection->update(
            'enrolments',
            [
                'status' => 'in_progress',
                'completed_at' => null,
                'modified' => '2026-09-01 12:00:00',
            ],
            ['id' => 2],
        );

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('completed enrolments');

        $this->Certificates->issueForEnrolment(2, self::LEARNER_ID);
    }

    public function testValidationRequiresIssuanceFields(): void
    {
        $certificate = $this->Certificates->newEntity([]);
        $errors = $certificate->getErrors();

        $this->assertArrayHasKey('enrolment_id', $errors);
        $this->assertArrayHasKey('certificate_code', $errors);
        $this->assertArrayHasKey('issued_at', $errors);
    }

    public function testRulesRejectDuplicateCertificateCode(): void
    {
        $existing = $this->Certificates->issueForEnrolment(1, self::LEARNER_ID);
        $duplicate = $this->Certificates->newEntity([
            'enrolment_id' => 2,
            'certificate_code' => $existing->certificate_code,
            'issued_at' => new DateTime('2026-09-02 12:00:00'),
        ]);

        $this->assertFalse($this->Certificates->save($duplicate));
        $this->assertArrayHasKey('certificate_code', $duplicate->getErrors());
    }

    public function testRulesRejectUnknownEnrolment(): void
    {
        $certificate = $this->Certificates->newEntity([
            'enrolment_id' => 999,
            'certificate_code' => 'PBP-000000000000000000000001',
            'issued_at' => new DateTime('2026-09-02 12:00:00'),
        ]);

        $this->assertFalse($this->Certificates->save($certificate));
        $this->assertArrayHasKey('enrolment_id', $certificate->getErrors());
    }

}
