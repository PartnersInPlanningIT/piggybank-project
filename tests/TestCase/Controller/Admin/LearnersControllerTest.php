<?php
declare(strict_types=1);

namespace App\Test\TestCase\Controller\Admin;

use Cake\Database\Connection;
use Cake\Database\Schema\TableSchema;
use Cake\Datasource\ConnectionManager;
use Cake\I18n\DateTime;
use Cake\TestSuite\IntegrationTestTrait;
use Cake\TestSuite\TestCase;
use DOMDocument;
use DOMXPath;

/**
 * App\Controller\Admin\LearnersController Test Case.
 */
class LearnersControllerTest extends TestCase
{
    use IntegrationTestTrait;

    private const ADMIN_ID = '10000000-0000-4000-8000-000000000001';

    private const LEARNER_ONE_ID = '10000000-0000-4000-8000-000000000002';

    private const LEARNER_TWO_ID = '10000000-0000-4000-8000-000000000003';

    /**
     * @var array<string>
     */
    protected array $fixtures = [
        'app.Users',
        'app.CourseCategories',
        'app.Courses',
        'app.Lessons',
        'app.Enrolments',
        'app.LessonProgress',
        'app.Quizzes',
        'app.QuizQuestions',
        'app.QuizAttempts',
        'app.QuizResponses',
    ];

    private Connection $connection;

    /**
     * @var list<string>
     */
    private array $createdTagTables = [];

    /**
     * @var list<int>
     */
    private array $insertedTagIds = [];

    protected function setUp(): void
    {
        parent::setUp();

        /** @var \Cake\Database\Connection $connection */
        $connection = ConnectionManager::get('test');
        $this->connection = $connection;

        $this->createTagTables();
        $this->seedUsers();
        $this->seedCoursesAndProgress();
        $this->seedQuizResults();
    }

    protected function tearDown(): void
    {
        foreach ($this->insertedTagIds as $tagId) {
            $this->connection->delete('courses_tags', ['tag_id' => $tagId]);
            $this->connection->delete('tags', ['id' => $tagId]);
        }
        foreach (array_reverse($this->createdTagTables) as $table) {
            foreach ((new TableSchema($table))->dropSql($this->connection) as $sql) {
                $this->connection->execute($sql);
            }
        }
        unset($this->connection);

        parent::tearDown();
    }

    public function testGuestIsRedirectedToLoginWithRequestedTarget(): void
    {
        $this->get('/admin/learners');

        $this->assertRedirectContains('/auth/login');
        $this->assertRedirectContains('redirect=%2Fadmin%2Flearners');
    }

    public function testLearnerCannotAccessAdminLearnerResults(): void
    {
        $this->loginAs(self::LEARNER_ONE_ID, 'learner');

        $this->get('/admin/learners');

        $this->assertRedirect('/dashboard');
    }

    public function testAdminCanViewLearnerResultsProgressAndLowScoringQuestions(): void
    {
        $this->loginAs(self::ADMIN_ID, 'admin');

        $this->get('/admin/learners');

        $this->assertResponseOk();
        $this->assertResponseContains('Quiz results &amp; course progress');
        $this->assertResponseContains('Learner results &amp; progress');
        $this->assertResponseContains('Admin reporting');
        $this->assertResponseContains('Alex Learner');
        $this->assertResponseContains('Sam Learner');
        $this->assertResponseContains('In Progress');
        $this->assertResponseContains('50%');
        $this->assertResponseContains('60%');
        $this->assertResponseContains('Questions needing review');
        $this->assertResponseContains('Which cost should be paid first?');
        $this->assertResponseContains('What is a needs-based budget?');

        $this->assertMetricValue('Learners', '2');
        $this->assertMetricValue('Quiz attempts', '4');
        $this->assertMetricValue('Average quiz score', '67.5%');
        $this->assertMetricValue('Course completion', '66.7%');
    }

    public function testCourseFilterShowsOnlyRelevantResultsAndQuestions(): void
    {
        $this->loginAs(self::ADMIN_ID, 'admin');

        $this->get('/admin/learners?course=1');

        $this->assertResponseOk();
        $learnerTable = $this->tableText('learner-results-table');
        $this->assertStringContainsString('Budgeting basics', $learnerTable);
        $this->assertStringNotContainsString('Investing essentials', $learnerTable);
        $this->assertResponseContains('Which cost should be paid first?');
        $this->assertResponseNotContains('What does diversification reduce?');
        $this->assertMetricValue('Quiz attempts', '3');
        $this->assertMetricValue('Average quiz score', '60%');
        $this->assertMetricValue('Course completion', '50%');
    }

    public function testTopicFilterShowsOnlyCoursesInThatTopic(): void
    {
        $this->loginAs(self::ADMIN_ID, 'admin');

        $this->get('/admin/learners?topic=2');

        $this->assertResponseOk();
        $learnerTable = $this->tableText('learner-results-table');
        $this->assertStringContainsString('Investing essentials', $learnerTable);
        $this->assertStringNotContainsString('Budgeting basics', $learnerTable);
        $this->assertResponseNotContains('Which cost should be paid first?');
        $this->assertMetricValue('Learners', '1');
        $this->assertMetricValue('Quiz attempts', '1');
        $this->assertMetricValue('Average quiz score', '90%');
        $this->assertMetricValue('Course completion', '100%');
    }

    public function testInvalidFiltersFallBackToTheUnfilteredReport(): void
    {
        $this->loginAs(self::ADMIN_ID, 'admin');

        $this->get('/admin/learners?course=999&topic=not-a-topic');

        $this->assertResponseOk();
        $this->assertResponseContains('Budgeting basics');
        $this->assertResponseContains('Investing essentials');
        $this->assertResponseNotContains('not-a-topic');
        $this->assertMetricValue('Quiz attempts', '4');
    }

    public function testCombinedTopicAndCourseFiltersIncludeMatchingCourseTags(): void
    {
        $this->seedTaggedMoneyBasics();
        $this->loginAs(self::ADMIN_ID, 'admin');

        $this->get('/admin/learners?topic=3&course=1');

        $this->assertResponseOk();
        $this->assertSame(['course' => 1, 'topic' => 3], $this->viewVariable('filters'));
        $this->assertCount(2, $this->viewVariable('learnerResults'));
        $this->assertCount(2, $this->viewVariable('lowScoringQuestions'));
        $this->assertSame(2, $this->viewVariable('summary')['learner_count']);
        $this->assertSame(3, $this->viewVariable('summary')['quiz_attempt_count']);
        $this->assertSame(60.0, $this->viewVariable('summary')['average_score']);
        $this->assertSame(50.0, $this->viewVariable('summary')['completion_rate']);
        $this->assertStringContainsString('Money Basics', $this->tableText('learner-results-table'));
        $this->assertResponseContains('Which cost should be paid first?');
        $this->assertResponseNotContains('What does diversification reduce?');
    }

    public function testTopicFilterIncludesTaggedCoursesWithoutADuplicateCount(): void
    {
        $this->seedTaggedMoneyBasics();
        $this->loginAs(self::ADMIN_ID, 'admin');

        foreach ([3, 1] as $topicId) {
            $this->get('/admin/learners?topic=' . $topicId);

            $this->assertResponseOk();
            $this->assertCount(2, $this->viewVariable('learnerResults'));
            $this->assertSame(2, $this->viewVariable('summary')['enrolment_count']);
            $this->assertSame(3, $this->viewVariable('summary')['quiz_attempt_count']);
            $this->assertSame(60.0, $this->viewVariable('summary')['average_score']);
            $this->assertCount(2, $this->viewVariable('lowScoringQuestions'));
            $this->assertSame([3, 3], array_column($this->viewVariable('lowScoringQuestions'), 'response_count'));
        }
    }

    public function testTopicAndCourseWithoutAnyMatchingCategoryOrTagRemainEmpty(): void
    {
        $this->seedTaggedMoneyBasics();
        $this->loginAs(self::ADMIN_ID, 'admin');

        $this->get('/admin/learners?topic=3&course=2');

        $this->assertResponseOk();
        $this->assertSame(['course' => 2, 'topic' => 3], $this->viewVariable('filters'));
        $this->assertSame([], $this->viewVariable('learnerResults'));
        $this->assertSame([], $this->viewVariable('lowScoringQuestions'));
        $this->assertSame(0, $this->viewVariable('summary')['learner_count']);
        $this->assertSame(0, $this->viewVariable('summary')['quiz_attempt_count']);
        $this->assertResponseContains('No learner results match these filters');
    }

    public function testMatchingResultsAndLowQuestionsAreNotSilentlyTruncated(): void
    {
        for ($index = 1; $index <= 251; $index++) {
            $userId = sprintf('30000000-0000-4000-8000-%012d', $index);
            $this->connection->insert('users', [
                'id' => $userId,
                'first_name' => 'Learner',
                'last_name' => (string)$index,
                'email' => sprintf('learner-%03d@example.com', $index),
                'password' => 'not-used-in-this-test',
                'role' => 'learner',
            ]);
            $this->connection->insert('enrolments', [
                'id' => 1000 + $index,
                'user_id' => $userId,
                'course_id' => 1,
                'status' => 'not_started',
                'enrolled_at' => $this->dateTime('-1 day'),
            ]);
        }

        for ($index = 1; $index <= 21; $index++) {
            $questionId = 100 + $index;
            $this->connection->insert('quiz_questions', [
                'id' => $questionId,
                'quiz_id' => 2,
                'prompt' => sprintf('Additional review question %d', $index),
                'question_type' => 'single_choice',
                'points' => 1,
                'display_order' => 1 + $index,
                'is_required' => 1,
            ]);
            $this->connection->insert('quiz_responses', [
                'id' => 100 + $index,
                'attempt_id' => 4,
                'question_id' => $questionId,
                'quiz_id' => 2,
                'question_prompt_snapshot' => sprintf('Additional review question %d', $index),
                'question_type_snapshot' => 'single_choice',
                'answer_text' => 'Incorrect answer',
                'is_correct' => 0,
                'points_awarded' => 0,
                'feedback_shown' => 1,
                'answered_at' => $this->dateTime('-1 day'),
            ]);
        }

        $this->loginAs(self::ADMIN_ID, 'admin');
        $this->get('/admin/learners');

        $this->assertResponseOk();
        $this->assertSame(254, $this->tableBodyRowCount('learner-results-table'));
        $this->assertSame(23, $this->tableBodyRowCount('learner-question-table'));
    }

    public function testLearnerResultsOnlyAcceptsGetRequests(): void
    {
        $this->loginAs(self::ADMIN_ID, 'admin');
        $this->enableCsrfToken();

        $this->post('/admin/learners');

        $this->assertResponseCode(405);
    }

    private function createTagTables(): void
    {
        // These legacy catalogue tables are supplied by the SQL schema, not the migrations.
        $availableTables = $this->connection->getSchemaCollection()->listTables();
        $tags = new TableSchema('tags');
        $tags->addColumn('id', ['type' => 'integer']);
        $tags->addColumn('name', ['type' => 'string', 'length' => 100]);
        $tags->addColumn('slug', ['type' => 'string', 'length' => 100]);
        $tags->addConstraint('primary', ['type' => 'primary', 'columns' => ['id']]);
        $courseTags = new TableSchema('courses_tags');
        $courseTags->addColumn('course_id', ['type' => 'integer']);
        $courseTags->addColumn('tag_id', ['type' => 'integer']);
        $courseTags->addConstraint('primary', ['type' => 'primary', 'columns' => ['course_id', 'tag_id']]);
        foreach ([$tags, $courseTags] as $schema) {
            if (in_array($schema->name(), $availableTables, true)) {
                continue;
            }
            foreach ($schema->createSql($this->connection) as $sql) {
                $this->connection->execute($sql);
            }
            $this->createdTagTables[] = $schema->name();
        }
    }

    private function seedTaggedMoneyBasics(): void
    {
        $this->connection->update('courses', ['title' => 'Money Basics', 'slug' => 'money-basics'], ['id' => 1]);
        $this->connection->insert('course_categories', [
            'id' => 3, 'name' => 'Budgeting', 'slug' => 'budgeting', 'display_order' => 3, 'is_active' => true,
        ]);
        // Tag IDs deliberately differ from category IDs; topics match by their slug.
        $tagId = (int)$this->connection->execute('SELECT COALESCE(MAX(id), 0) + 100 FROM tags')->fetchColumn(0);
        foreach (['Budgeting' => 'budgeting', 'Money foundations' => 'money-foundations'] as $name => $slug) {
            $this->connection->insert('tags', ['id' => $tagId, 'name' => $name, 'slug' => $slug]);
            $this->insertedTagIds[] = $tagId;
            $this->connection->insert('courses_tags', ['course_id' => 1, 'tag_id' => $tagId]);
            $tagId++;
        }
    }

    private function seedUsers(): void
    {
        $users = [
            [
                'id' => self::ADMIN_ID,
                'first_name' => 'Peter',
                'last_name' => 'Admin',
                'email' => 'peter.admin@example.com',
                'password' => 'not-used-in-this-test',
                'role' => 'admin',
            ],
            [
                'id' => self::LEARNER_ONE_ID,
                'first_name' => 'Alex',
                'last_name' => 'Learner',
                'email' => 'alex.learner@example.com',
                'password' => 'not-used-in-this-test',
                'role' => 'learner',
            ],
            [
                'id' => self::LEARNER_TWO_ID,
                'first_name' => 'Sam',
                'last_name' => 'Learner',
                'email' => 'sam.learner@example.com',
                'password' => 'not-used-in-this-test',
                'role' => 'learner',
            ],
        ];

        foreach ($users as $user) {
            $this->connection->insert('users', $user);
        }
    }

    private function seedCoursesAndProgress(): void
    {
        $topics = [
            [
                'id' => 1,
                'name' => 'Money foundations',
                'slug' => 'money-foundations',
                'description' => 'Core financial literacy.',
                'display_order' => 1,
                'is_active' => true,
            ],
            [
                'id' => 2,
                'name' => 'Investing',
                'slug' => 'investing',
                'description' => 'Investing fundamentals.',
                'display_order' => 2,
                'is_active' => true,
            ],
        ];
        foreach ($topics as $topic) {
            $this->connection->insert('course_categories', $topic);
        }

        $courses = [
            [
                'id' => 1,
                'category_id' => 1,
                'title' => 'Budgeting basics',
                'slug' => 'budgeting-basics',
                'short_description' => 'Build a practical household budget.',
                'difficulty' => 'beginner',
                'is_free' => true,
                'status' => 'published',
                'display_order' => 1,
                'published_at' => $this->dateTime('-90 days'),
                'created_by' => self::ADMIN_ID,
            ],
            [
                'id' => 2,
                'category_id' => 2,
                'title' => 'Investing essentials',
                'slug' => 'investing-essentials',
                'short_description' => 'Understand investing risk and return.',
                'difficulty' => 'beginner',
                'is_free' => true,
                'status' => 'published',
                'display_order' => 2,
                'published_at' => $this->dateTime('-60 days'),
                'created_by' => self::ADMIN_ID,
            ],
        ];
        foreach ($courses as $course) {
            $this->connection->insert('courses', $course);
        }

        $lessons = [
            [
                'id' => 1,
                'course_id' => 1,
                'title' => 'Budget priorities',
                'slug' => 'budget-priorities',
                'estimated_minutes' => 10,
                'display_order' => 1,
                'is_preview' => false,
                'status' => 'published',
            ],
            [
                'id' => 2,
                'course_id' => 1,
                'title' => 'Build your budget',
                'slug' => 'build-your-budget',
                'estimated_minutes' => 15,
                'display_order' => 2,
                'is_preview' => false,
                'status' => 'published',
            ],
            [
                'id' => 3,
                'course_id' => 2,
                'title' => 'Diversification',
                'slug' => 'diversification',
                'estimated_minutes' => 12,
                'display_order' => 1,
                'is_preview' => false,
                'status' => 'published',
            ],
        ];
        foreach ($lessons as $lesson) {
            $this->connection->insert('lessons', $lesson);
        }

        $enrolments = [
            [
                'id' => 1,
                'user_id' => self::LEARNER_ONE_ID,
                'course_id' => 1,
                'status' => 'completed',
                'enrolled_at' => $this->dateTime('-30 days'),
                'started_at' => $this->dateTime('-28 days'),
                'last_accessed_at' => $this->dateTime('-5 days'),
                'completed_at' => $this->dateTime('-5 days'),
            ],
            [
                'id' => 2,
                'user_id' => self::LEARNER_TWO_ID,
                'course_id' => 1,
                'status' => 'in_progress',
                'enrolled_at' => $this->dateTime('-20 days'),
                'started_at' => $this->dateTime('-18 days'),
                'last_accessed_at' => $this->dateTime('-1 day'),
                'completed_at' => null,
            ],
            [
                'id' => 3,
                'user_id' => self::LEARNER_TWO_ID,
                'course_id' => 2,
                'status' => 'completed',
                'enrolled_at' => $this->dateTime('-15 days'),
                'started_at' => $this->dateTime('-14 days'),
                'last_accessed_at' => $this->dateTime('-2 days'),
                'completed_at' => $this->dateTime('-2 days'),
            ],
            [
                'id' => 4,
                'user_id' => self::ADMIN_ID,
                'course_id' => 2,
                'status' => 'completed',
                'enrolled_at' => $this->dateTime('-12 days'),
                'started_at' => $this->dateTime('-11 days'),
                'last_accessed_at' => $this->dateTime('-3 days'),
                'completed_at' => $this->dateTime('-3 days'),
            ],
        ];
        foreach ($enrolments as $enrolment) {
            $this->connection->insert('enrolments', $enrolment);
        }

        $progressRows = [
            $this->progressRow(1, 1, 1, 1, 'completed'),
            $this->progressRow(2, 1, 2, 1, 'completed'),
            $this->progressRow(3, 2, 1, 1, 'completed'),
            $this->progressRow(4, 3, 3, 2, 'completed'),
        ];
        foreach ($progressRows as $progress) {
            $this->connection->insert('lesson_progress', $progress);
        }
    }

    private function seedQuizResults(): void
    {
        $quizzes = [
            [
                'id' => 1,
                'course_id' => 1,
                'title' => 'Budgeting final quiz',
                'slug' => 'budgeting-final-quiz',
                'quiz_type' => 'course_final',
                'pass_percentage' => 70,
                'maximum_attempts' => null,
                'status' => 'published',
            ],
            [
                'id' => 2,
                'course_id' => 2,
                'title' => 'Investing final quiz',
                'slug' => 'investing-final-quiz',
                'quiz_type' => 'course_final',
                'pass_percentage' => 70,
                'maximum_attempts' => null,
                'status' => 'published',
            ],
        ];
        foreach ($quizzes as $quiz) {
            $this->connection->insert('quizzes', $quiz);
        }

        $questions = [
            [
                'id' => 1,
                'quiz_id' => 1,
                'prompt' => 'Which cost should be paid first?',
                'question_type' => 'single_choice',
                'points' => 1,
                'display_order' => 1,
                'is_required' => 1,
            ],
            [
                'id' => 2,
                'quiz_id' => 1,
                'prompt' => 'What is a needs-based budget?',
                'question_type' => 'single_choice',
                'points' => 1,
                'display_order' => 2,
                'is_required' => 1,
            ],
            [
                'id' => 3,
                'quiz_id' => 2,
                'prompt' => 'What does diversification reduce?',
                'question_type' => 'single_choice',
                'points' => 1,
                'display_order' => 1,
                'is_required' => 1,
            ],
        ];
        foreach ($questions as $question) {
            $this->connection->insert('quiz_questions', $question);
        }

        $attempts = [
            $this->attemptRow(1, 1, 1, 1, 80, true, '-10 days'),
            $this->attemptRow(2, 1, 2, 1, 40, false, '-8 days'),
            $this->attemptRow(3, 1, 2, 2, 60, false, '-1 day'),
            $this->attemptRow(4, 2, 3, 1, 90, true, '-2 days'),
        ];
        foreach ($attempts as $attempt) {
            $this->connection->insert('quiz_attempts', $attempt);
        }

        $responses = [
            $this->responseRow(1, 1, 1, 1, 'Which cost should be paid first?', true),
            $this->responseRow(2, 1, 2, 1, 'What is a needs-based budget?', false),
            $this->responseRow(3, 2, 1, 1, 'Which cost should be paid first?', false),
            $this->responseRow(4, 2, 2, 1, 'What is a needs-based budget?', false),
            $this->responseRow(5, 3, 1, 1, 'Which cost should be paid first?', true),
            $this->responseRow(6, 3, 2, 1, 'What is a needs-based budget?', false),
            $this->responseRow(7, 4, 3, 2, 'What does diversification reduce?', true),
        ];
        foreach ($responses as $response) {
            $this->connection->insert('quiz_responses', $response);
        }
    }

    /**
     * @return array<string, mixed>
     */
    private function progressRow(
        int $id,
        int $enrolmentId,
        int $lessonId,
        int $courseId,
        string $status,
    ): array {
        return [
            'id' => $id,
            'enrolment_id' => $enrolmentId,
            'lesson_id' => $lessonId,
            'course_id' => $courseId,
            'status' => $status,
            'resume_offset_seconds' => 0,
            'started_at' => $this->dateTime('-20 days'),
            'last_accessed_at' => $this->dateTime('-1 day'),
            'completed_at' => $status === 'completed' ? $this->dateTime('-1 day') : null,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function attemptRow(
        int $id,
        int $quizId,
        int $enrolmentId,
        int $attemptNumber,
        float $score,
        bool $passed,
        string $submittedAt,
    ): array {
        return [
            'id' => $id,
            'quiz_id' => $quizId,
            'course_id' => $quizId,
            'enrolment_id' => $enrolmentId,
            'attempt_number' => $attemptNumber,
            'quiz_title_snapshot' => $quizId === 1 ? 'Budgeting final quiz' : 'Investing final quiz',
            'pass_percentage_snapshot' => 70,
            'status' => 'submitted',
            'question_count' => $quizId === 1 ? 2 : 1,
            'correct_count' => $passed ? 1 : 0,
            'possible_points' => $quizId === 1 ? 2 : 1,
            'earned_points' => $score / 100 * ($quizId === 1 ? 2 : 1),
            'score_percentage' => $score,
            'passed' => $passed ? 1 : 0,
            'started_at' => $this->dateTime($submittedAt . ' -10 minutes'),
            'submitted_at' => $this->dateTime($submittedAt),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function responseRow(
        int $id,
        int $attemptId,
        int $questionId,
        int $quizId,
        string $prompt,
        bool $isCorrect,
    ): array {
        return [
            'id' => $id,
            'attempt_id' => $attemptId,
            'question_id' => $questionId,
            'quiz_id' => $quizId,
            'question_prompt_snapshot' => $prompt,
            'question_type_snapshot' => 'single_choice',
            'answer_text' => $isCorrect ? 'Correct answer' : 'Incorrect answer',
            'is_correct' => $isCorrect ? 1 : 0,
            'points_awarded' => $isCorrect ? 1 : 0,
            'feedback_shown' => 1,
            'answered_at' => $this->dateTime('-1 day'),
        ];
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

    private function assertMetricValue(string $label, string $value): void
    {
        $labelPattern = preg_quote($label, '/');
        $valuePattern = preg_quote($value, '/');
        $responseText = html_entity_decode(
            strip_tags((string)$this->_response->getBody()),
            ENT_QUOTES | ENT_HTML5,
            'UTF-8',
        );
        $responseText = (string)preg_replace('/\s+/u', ' ', $responseText);

        $this->assertMatchesRegularExpression(
            '/(?:' . $labelPattern . '.{0,120}' . $valuePattern .
            '|' . $valuePattern . '.{0,120}' . $labelPattern . ')/i',
            $responseText,
            sprintf('Expected metric "%s" to display "%s".', $label, $value),
        );
    }

    private function tableText(string $className): string
    {
        $document = new DOMDocument();
        $previousState = libxml_use_internal_errors(true);
        $document->loadHTML((string)$this->_response->getBody());
        libxml_clear_errors();
        libxml_use_internal_errors($previousState);

        $xpath = new DOMXPath($document);
        $classLiteral = sprintf(' %s ', $className);
        $nodes = $xpath->query(sprintf(
            '//table[contains(concat(" ", normalize-space(@class), " "), "%s")]',
            $classLiteral,
        ));
        $table = $nodes !== false ? $nodes->item(0) : null;
        $this->assertNotNull($table, sprintf('Expected table with class "%s".', $className));

        return trim((string)preg_replace('/\s+/u', ' ', (string)$table?->textContent));
    }

    private function tableBodyRowCount(string $className): int
    {
        $document = new DOMDocument();
        $previousState = libxml_use_internal_errors(true);
        $document->loadHTML((string)$this->_response->getBody());
        libxml_clear_errors();
        libxml_use_internal_errors($previousState);

        $xpath = new DOMXPath($document);
        $classLiteral = sprintf(' %s ', $className);
        $rows = $xpath->query(sprintf(
            '//table[contains(concat(" ", normalize-space(@class), " "), "%s")]/tbody/tr',
            $classLiteral,
        ));
        $this->assertNotFalse($rows);

        return $rows->length;
    }

    private function dateTime(string $modifier): string
    {
        return DateTime::now()->modify($modifier)->format('Y-m-d H:i:s');
    }
}
