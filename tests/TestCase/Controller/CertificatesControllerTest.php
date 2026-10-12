<?php
declare(strict_types=1);

namespace App\Test\TestCase\Controller;

use App\Test\TestCase\Support\CertificateTestDataTrait;
use Cake\Database\Connection;
use Cake\Datasource\ConnectionManager;
use Cake\TestSuite\IntegrationTestTrait;
use Cake\TestSuite\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;

class CertificatesControllerTest extends TestCase
{
    use IntegrationTestTrait;
    use CertificateTestDataTrait;

    private const LEARNER_ID = '50000000-0000-4000-8000-000000000001';
    private Connection $connection;
    protected array $fixtures = [
        'app.Users', 'app.CourseCategories', 'app.Courses', 'app.Enrolments', 'app.Certificates',
        'app.Lessons', 'app.LessonProgress', 'app.Quizzes', 'app.QuizAttempts',
        'app.QuizQuestions', 'app.QuizResponses', 'app.QuizQuestionOptions', 'app.QuizResponseOptions',
        'app.CourseReviews',
        'app.Notifications', 'app.NotificationRecipients', 'app.NotificationRateLimits',
    ];

    protected function setUp(): void
    {
        parent::setUp();
        $this->connection = ConnectionManager::get('test');
        $this->seedCompletedEnrolments();
    }

    private function login(string $id = self::LEARNER_ID, string $role = 'learner'): void
    {
        $this->session(['Auth' => ['id' => $id, 'role' => $role, 'first_name' => 'Margaret', 'last_name' => 'Wilson']]);
    }

    public function testCertificateListShowsOwnedActiveCertificatesAndCorrectLinks(): void
    {
        $first = $this->fetchTable('Certificates')->issueForEnrolment(1, self::LEARNER_ID);
        $second = $this->fetchTable('Certificates')->issueForEnrolment(2, self::LEARNER_ID);
        $this->login();
        $this->get('/certificates');
        $this->assertResponseOk();
        $this->assertResponseContains('2 earned');
        $this->assertResponseContains('Budgeting basics');
        $this->assertResponseContains('Saving smarter');
        $this->assertResponseContains('href="/certificates/' . $first->id . '"');
        $this->assertResponseContains('href="/certificates/' . $second->id . '/download"');
        $this->assertResponseNotContains('margaret@example.com');
        $this->get('/certificates/' . $second->id);
        $this->assertResponseOk();
        $this->assertResponseContains('Saving smarter');
        $this->assertResponseNotContains('Budgeting basics');

        $this->connection->update('certificates', ['revoked_at' => '2026-09-01 10:00:00'], ['id' => $second->id]);
        $this->connection->update('courses', ['status' => 'archived'], ['id' => 1]);
        $this->get('/certificates');
        $this->assertResponseContains('1 earned');
        $this->assertResponseContains('Budgeting basics');
        $this->assertResponseNotContains('Saving smarter');
    }

    public function testNewLearnerSeesEmptyCertificateList(): void
    {
        $this->fetchTable('Certificates')->issueForEnrolment(1, self::LEARNER_ID);
        $this->login('50000000-0000-4000-8000-000000000099');
        $this->get('/certificates');
        $this->assertResponseOk();
        $this->assertResponseContains('0 earned');
        $this->assertResponseContains('Your first certificate is waiting');
        $this->assertResponseNotContains('Budgeting basics');
    }

    public function testDownloadReturnsPrivatePdfWithoutIssuingAnotherCertificate(): void
    {
        $certificate = $this->fetchTable('Certificates')->issueForEnrolment(1, self::LEARNER_ID);
        $this->login();
        $this->get('/certificates/' . $certificate->id . '/download?user_id=another&course_id=2');
        $this->assertResponseOk();
        $this->assertContentType('application/pdf');
        $this->assertHeader('Cache-Control', 'private, no-store');
        $this->assertHeader('X-Content-Type-Options', 'nosniff');
        $this->assertHeaderContains('Content-Disposition', 'attachment;');
        $this->assertHeaderContains('Content-Disposition', 'certificate-' . $certificate->id . '.pdf');
        $body = (string)$this->_response->getBody();
        $this->assertStringStartsWith('%PDF-', $body);
        $this->assertStringContainsString('%%EOF', $body);
        $this->assertSame(1, $this->fetchTable('Certificates')->find()->count());
    }

    public function testDownloadRejectsGuestAdminForeignRevokedAndUnknownIds(): void
    {
        $certificate = $this->fetchTable('Certificates')->issueForEnrolment(1, self::LEARNER_ID);
        $url = '/certificates/' . $certificate->id . '/download';
        $this->get($url);
        $this->assertRedirectContains('/auth/login');
        $this->login(self::LEARNER_ID, 'admin');
        $this->get($url);
        $this->assertResponseCode(403);
        $this->login('50000000-0000-4000-8000-000000000099');
        foreach ([$url, '/certificates/download/' . $certificate->id] as $target) {
            $this->get($target . '?user_id=' . self::LEARNER_ID);
            $this->assertResponseCode(404);
            $this->assertStringNotContainsString('%PDF-', (string)$this->_response->getBody());
        }
        $this->login();
        $this->connection->update('certificates', ['revoked_at' => '2026-09-01 10:00:00'], ['id' => $certificate->id]);
        $this->get($url);
        $this->assertResponseCode(404);
        $this->get('/certificates/99999/download');
        $this->assertResponseCode(404);
    }

    public function testCertificateListIsPaginatedWithoutLosingRecords(): void
    {
        for ($id = 10; $id < 23; $id++) {
            $this->connection->insert('courses', ['id' => $id, 'category_id' => 1,
                'title' => 'Earned course ' . $id, 'slug' => 'earned-' . $id,
                'short_description' => 'A completed course.', 'status' => 'published']);
            $this->connection->insert('enrolments', ['id' => $id, 'user_id' => self::LEARNER_ID,
                'course_id' => $id, 'status' => 'completed', 'completed_at' => '2026-08-01 10:00:00']);
            $this->connection->insert('certificates', ['id' => $id, 'enrolment_id' => $id,
                'certificate_code' => 'PBP-TEST-' . $id, 'issued_at' => '2026-08-01 10:00:00',
                'created' => '2026-08-01 10:00:00', 'modified' => '2026-08-01 10:00:00']);
        }
        $this->login();
        $this->get('/certificates');
        $this->assertResponseOk();
        $this->assertResponseContains('13 earned');
        $this->assertResponseContains('Certificate pages');
        $this->assertCount(12, $this->viewVariable('certificates'));
        $this->get('/certificates?page=2');
        $this->assertResponseOk();
        $this->assertCount(1, $this->viewVariable('certificates'));
        $this->assertResponseContains('Earned course 10');
    }

    public function testGuestAndAdminCannotGenerate(): void
    {
        $this->enableCsrfToken();
        $this->post('/courses/budgeting-basics/certificate');
        $this->assertRedirectContains('/auth/login');
        $this->login(self::LEARNER_ID, 'admin');
        $this->post('/courses/budgeting-basics/certificate');
        $this->assertResponseCode(403);
        $this->assertSame(0, $this->fetchTable('Certificates')->find()->count());
    }

    public function testGenerationNeedsPostAndCsrf(): void
    {
        $this->login();
        $this->get('/courses/budgeting-basics/certificate');
        $this->assertResponseCode(405);
        $this->post('/courses/budgeting-basics/certificate');
        $this->assertResponseCode(403);
        $this->assertSame(0, $this->fetchTable('Certificates')->find()->count());
    }

    public function testCompletionAndCertificateUseStoredCourseAndCompletionDate(): void
    {
        $this->login();
        $this->get('/courses/budgeting-basics/completion');
        $this->assertResponseOk();
        $this->assertResponseContains('Course completed!');
        $this->assertResponseContains('Get my certificate');
        $this->assertResponseContains('Leave feedback');
        $this->assertResponseContains('/courses/budgeting-basics/feedback');
        $this->assertSame(0, $this->fetchTable('Certificates')->find()->count());
        $this->enableCsrfToken();
        $this->post('/courses/budgeting-basics/certificate', [
            'enrolment_id' => 2, 'course_id' => 2, 'user_id' => 'fake',
            'completed_at' => '2099-01-01', 'score_percentage' => 100, 'passed' => true,
        ]);
        $certificate = $this->fetchTable('Certificates')->find()->firstOrFail();
        $this->assertRedirect('/certificates/' . $certificate->id);
        $this->assertSame(1, $certificate->enrolment_id);
        $this->get('/certificates/' . $certificate->id);
        $this->assertResponseOk();
        $this->assertHeader('Cache-Control', 'private, no-store');
        $this->assertResponseContains('Margaret Wilson');
        $this->assertResponseContains('Budgeting basics');
        $this->assertResponseContains('1 August 2026');
        $this->assertResponseNotContains('2099');
        $this->assertResponseContains('Download PDF');
        $this->post('/courses/budgeting-basics/certificate');
        $this->assertSame(1, $this->fetchTable('Certificates')->find()->count());
        $this->assertSame(1, $this->fetchTable('Notifications')->find()->where(['kind' => 'certificate'])->count());
    }

    public function testCompletionLinksToExistingFeedbackForCurrentLearner(): void
    {
        $this->connection->insert('course_reviews', [
            'user_id' => self::LEARNER_ID,
            'course_id' => 1,
            'rating' => 5,
            'review_text' => 'A helpful course.',
            'status' => 'pending',
            'created' => '2026-08-01 10:00:00',
            'modified' => '2026-08-01 10:00:00',
        ]);
        $this->login();

        $this->get('/courses/budgeting-basics/completion');

        $this->assertResponseOk();
        $this->assertResponseContains('View or edit feedback');
        $this->assertResponseContains('/courses/budgeting-basics/feedback');
        $this->assertResponseNotContains('>Leave feedback<');
    }

    public function testAnotherLearnerCannotReadOrGenerateCertificate(): void
    {
        $certificate = $this->fetchTable('Certificates')->issueForEnrolment(1, self::LEARNER_ID);
        $this->login('50000000-0000-4000-8000-000000000099');
        $this->get('/certificates/' . $certificate->id);
        $this->assertResponseCode(404);
        $this->get('/courses/budgeting-basics/completion');
        $this->assertResponseCode(404);
        $this->enableCsrfToken();
        $this->post('/courses/budgeting-basics/certificate', ['user_id' => self::LEARNER_ID, 'enrolment_id' => 1]);
        $this->assertResponseCode(404);
    }

    public static function ineligibleStates(): array
    {
        return [
            'unfinished lesson' => ['lesson_progress', ['status' => 'in_progress'], ['enrolment_id' => 1]],
            'failed quiz' => ['quiz_attempts', ['passed' => 0, 'score_percentage' => 40], ['id' => 1]],
            'unsubmitted quiz' => ['quiz_attempts', ['status' => 'in_progress'], ['id' => 1]],
            'incorrect passed flag' => ['quiz_attempts', ['score_percentage' => 40], ['id' => 1]],
            'no passing requirement' => ['quiz_attempts', ['pass_percentage_snapshot' => null], ['id' => 1]],
            'empty quiz' => ['quiz_attempts', ['question_count' => 0, 'correct_count' => 0, 'possible_points' => 0, 'earned_points' => 0], ['id' => 1]],
            'draft quiz' => ['quizzes', ['status' => 'draft'], ['id' => 1]],
            'archived quiz' => ['quizzes', ['status' => 'archived'], ['id' => 1]],
            'incomplete enrolment' => ['enrolments', ['status' => 'in_progress', 'completed_at' => null], ['id' => 1]],
        ];
    }

    #[DataProvider('ineligibleStates')]
    public function testIneligibleLearnerCannotForgeCertificate(string $table, array $changes, array $where): void
    {
        $this->connection->update($table, $changes, $where);
        $this->login();
        $this->enableCsrfToken();
        $this->post('/courses/budgeting-basics/certificate', ['passed' => true, 'score_percentage' => 100, 'status' => 'completed']);
        $this->assertResponseCode(403);
        $this->assertSame(0, $this->fetchTable('Certificates')->find()->count());
        $this->get('/courses/budgeting-basics/completion');
        $this->assertRedirect('/courses/budgeting-basics');
    }

    public function testRevokedCertificateCannotBeReadOrReissued(): void
    {
        $certificate = $this->fetchTable('Certificates')->issueForEnrolment(1, self::LEARNER_ID);
        $this->connection->update('certificates', ['revoked_at' => '2026-09-01 10:00:00'], ['id' => $certificate->id]);
        $this->login();
        $this->get('/certificates/' . $certificate->id);
        $this->assertResponseCode(404);
        $this->enableCsrfToken();
        $this->post('/courses/budgeting-basics/certificate');
        $this->assertResponseCode(404);
        $this->assertSame(1, $this->fetchTable('Certificates')->find()->count());
    }

    private function prepareQuiz(): void
    {
        $this->connection->update('enrolments', ['status' => 'in_progress', 'completed_at' => null], ['id' => 1]);
        $this->connection->update('quiz_attempts', ['status' => 'in_progress', 'submitted_at' => null, 'passed' => null, 'score_percentage' => null], ['id' => 1]);
        $this->connection->insert('quiz_questions', ['id' => 1, 'quiz_id' => 1, 'prompt' => 'Save first?', 'question_type' => 'single_choice', 'points' => 1, 'display_order' => 1, 'is_required' => true]);
        foreach ([1 => true, 2 => false] as $id => $correct) {
            $this->connection->insert('quiz_question_options', ['id' => $id, 'question_id' => 1, 'option_text' => $correct ? 'Yes' : 'No', 'is_correct' => (int)$correct, 'display_order' => $id]);
        }
        $this->connection->insert('quiz_responses', ['id' => 1, 'attempt_id' => 1, 'question_id' => 1, 'quiz_id' => 1, 'question_prompt_snapshot' => 'Save first?', 'question_type_snapshot' => 'single_choice']);
        foreach (['quiz_questions', 'quiz_question_options', 'quiz_responses'] as $table) {
            $this->connection->update($table, ['created' => '2026-08-01 10:00:00', 'modified' => '2026-08-01 10:00:00'], []);
        }
        $this->login();
        $this->enableCsrfToken();
    }

    public function testPassingQuizAutomaticallyIssuesCertificate(): void
    {
        $this->prepareQuiz();
        $this->post('/courses/submit-quiz/budgeting-basics/1', ['answers' => [1 => 1]]);
        $this->assertRedirect('/courses/quiz-result/budgeting-basics/1');
        $this->assertSame('completed', $this->fetchTable('Enrolments')->get(1)->status);
        $this->assertSame(1, $this->fetchTable('Certificates')->find()->count());
        // SQLite's migration default stores the literal CURRENT_TIMESTAMP for this legacy junction table.
        $this->connection->update('quiz_response_options', ['created' => '2026-08-01 10:00:00'], []);
        $this->get('/courses/quiz-result/budgeting-basics/1');
        $this->assertResponseOk();
        $this->assertResponseContains('Course completed!');
        $this->assertResponseContains('View certificate');
        $this->assertResponseContains('How was this course?');
        $this->assertResponseContains('/courses/budgeting-basics/feedback');
        $this->assertResponseContains('Return to course');
        $this->assertResponseContains('View completion summary');
        $this->assertResponseContains('/courses/budgeting-basics/completion');
    }

    public function testFailingQuizIgnoresForgedPassingScore(): void
    {
        $this->prepareQuiz();
        $this->post('/courses/submit-quiz/budgeting-basics/1', ['answers' => [1 => 2], 'passed' => true, 'score_percentage' => 100]);
        $this->assertRedirect('/courses/quiz-result/budgeting-basics/1');
        $this->assertSame('in_progress', $this->fetchTable('Enrolments')->get(1)->status);
        $this->assertSame(0, $this->fetchTable('Certificates')->find()->count());
    }

    public function testQuizSubmissionRechecksContentCompletion(): void
    {
        $this->prepareQuiz();
        $this->connection->update('lesson_progress', ['status' => 'in_progress'], ['enrolment_id' => 1]);
        $this->post('/courses/submit-quiz/budgeting-basics/1', ['answers' => [1 => 1]]);
        $this->assertRedirect('/courses/budgeting-basics');
        $this->assertSame('in_progress', $this->fetchTable('QuizAttempts')->get(1)->status);
        $this->assertSame(0, $this->fetchTable('Certificates')->find()->count());
    }

    public function testCannotSubmitAnotherEnrolmentsAttempt(): void
    {
        $this->prepareQuiz();
        $this->post('/courses/submit-quiz/budgeting-basics/2', ['answers' => [1 => 1], 'attempt_id' => 1, 'enrolment_id' => 1]);
        $this->assertRedirect('/courses/budgeting-basics');
        $this->assertSame(0, $this->fetchTable('Certificates')->find()->count());
        $this->assertSame('in_progress', $this->fetchTable('QuizAttempts')->get(1)->status);
    }

    public function testMissingProgressOrQuizDoesNotQualify(): void
    {
        $this->connection->delete('lesson_progress', ['enrolment_id' => 1]);
        $this->connection->delete('quiz_attempts', ['enrolment_id' => 2]);
        $this->login();
        $this->enableCsrfToken();
        foreach (['budgeting-basics', 'saving-smarter'] as $slug) {
            $this->post('/courses/' . $slug . '/certificate', ['passed' => true]);
            $this->assertResponseCode(403);
        }
        $this->assertSame(0, $this->fetchTable('Certificates')->find()->count());
    }
}
