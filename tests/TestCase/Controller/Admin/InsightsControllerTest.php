<?php
declare(strict_types=1);

namespace App\Test\TestCase\Controller\Admin;

use Cake\Database\Connection;
use Cake\Datasource\ConnectionManager;
use Cake\I18n\DateTime;
use Cake\TestSuite\IntegrationTestTrait;
use Cake\TestSuite\TestCase;

/**
 * App\Controller\Admin\InsightsController Test Case.
 */
class InsightsControllerTest extends TestCase
{
    use IntegrationTestTrait;

    private const ADMIN_ID = '00000000-0000-4000-8000-000000000001';

    private const LEARNER_ONE_ID = '00000000-0000-4000-8000-000000000002';

    private const LEARNER_TWO_ID = '00000000-0000-4000-8000-000000000003';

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
    ];

    private Connection $connection;

    protected function setUp(): void
    {
        parent::setUp();

        /** @var \Cake\Database\Connection $connection */
        $connection = ConnectionManager::get('test');
        $this->connection = $connection;

        $this->seedUsers();
        $this->seedCourses();
        $this->seedLearningActivity();
    }

    protected function tearDown(): void
    {
        unset($this->connection);

        parent::tearDown();
    }

    public function testGuestIsRedirectedToLoginWithRequestedTarget(): void
    {
        $this->get('/admin/insights');

        $this->assertRedirectContains('/auth/login');
        $this->assertRedirectContains('redirect=%2Fadmin%2Finsights');
    }

    public function testLearnerCannotAccessInsights(): void
    {
        $this->loginAs(self::LEARNER_ONE_ID, 'learner');

        $this->get('/admin/insights');

        $this->assertRedirect('/dashboard');
    }

    public function testAdminCanViewAllTimeInsightsAndAdminNavigation(): void
    {
        $this->loginAs(self::ADMIN_ID, 'admin');

        $this->get('/admin/insights');

        $this->assertResponseOk();
        $this->assertResponseRegExp('/Course participation (?:&|&amp;) completion/');
        $this->assertResponseContains('Enrolments');
        $this->assertResponseContains('Participating learners');
        $this->assertResponseContains('Completions');
        $this->assertResponseContains('Completion rate');
        $this->assertResponseContains('Manage content');
        $this->assertResponseContains('Admin');
        $this->assertResponseRegExp(
            '/<a[^>]+href="\/admin\/insights"[^>]*>.*?\bAdmin\b.*?<\/a>/is',
        );
        $this->assertResponseRegExp(
            '/<a[^>]+href="\/admin\/manage-content"[^>]*>.*?Manage content.*?<\/a>/is',
        );

        $this->assertMetricValue('Enrolments', '3');
        $this->assertMetricValue('Participating learners', '2');
        $this->assertMetricValue('Completions', '1');
        $this->assertMetricValue('Completion rate', '33.3%');
    }

    public function testCourseFilterScopesTheMetrics(): void
    {
        $this->loginAs(self::ADMIN_ID, 'admin');

        $this->get('/admin/insights?course=1');

        $this->assertResponseOk();
        $this->assertResponseContains('Budgeting basics');
        $this->assertMetricValue('Enrolments', '2');
        $this->assertMetricValue('Participating learners', '2');
        $this->assertMetricValue('Completions', '1');
        $this->assertMetricValue('Completion rate', '50%');
    }

    public function testContentManagementUsesTheSharedAdminSidebar(): void
    {
        $this->loginAs(self::ADMIN_ID, 'admin');

        $this->get('/admin/manage-content');

        $this->assertResponseOk();
        $this->assertResponseContains('id="admin-sidebar"');
        $this->assertResponseContains('Course insights');
        $this->assertResponseContains('Manage content');
        $this->assertResponseContains('Email Content');
        $this->assertResponseContains('Email Signature');
    }

    public function testInvalidPeriodFallsBackToAllTime(): void
    {
        $this->loginAs(self::ADMIN_ID, 'admin');

        $this->get('/admin/insights?period=not-a-real-period');

        $this->assertResponseOk();
        $this->assertResponseRegExp(
            '/<option(?=[^>]*value="all")(?=[^>]*selected(?:="selected")?)[^>]*>\s*All time\s*<\/option>/i',
        );
        $this->assertResponseNotContains('not-a-real-period');
        $this->assertMetricValue('Enrolments', '3');
        $this->assertMetricValue('Completions', '1');
        $this->assertMetricValue('Completion rate', '33.3%');
    }

    public function testInsightsOnlyAcceptsGetRequests(): void
    {
        $this->loginAs(self::ADMIN_ID, 'admin');
        $this->enableCsrfToken();

        $this->post('/admin/insights');

        $this->assertResponseCode(405);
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

    private function seedCourses(): void
    {
        $this->connection->insert('course_categories', [
            'id' => 1,
            'name' => 'Money foundations',
            'slug' => 'money-foundations',
            'description' => 'Core financial literacy courses.',
            'display_order' => 1,
            'is_active' => true,
        ]);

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
                'category_id' => 1,
                'title' => 'Saving smarter',
                'slug' => 'saving-smarter',
                'short_description' => 'Turn saving goals into habits.',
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
                'title' => 'Know where your money goes',
                'slug' => 'know-where-your-money-goes',
                'estimated_minutes' => 10,
                'display_order' => 1,
                'is_preview' => false,
                'status' => 'published',
                'published_at' => $this->dateTime('-80 days'),
            ],
            [
                'id' => 2,
                'course_id' => 1,
                'title' => 'Make your first budget',
                'slug' => 'make-your-first-budget',
                'estimated_minutes' => 15,
                'display_order' => 2,
                'is_preview' => false,
                'status' => 'published',
                'published_at' => $this->dateTime('-80 days'),
            ],
            [
                'id' => 3,
                'course_id' => 2,
                'title' => 'Choose a savings goal',
                'slug' => 'choose-a-savings-goal',
                'estimated_minutes' => 12,
                'display_order' => 1,
                'is_preview' => false,
                'status' => 'published',
                'published_at' => $this->dateTime('-50 days'),
            ],
        ];

        foreach ($lessons as $lesson) {
            $this->connection->insert('lessons', $lesson);
        }
    }

    private function seedLearningActivity(): void
    {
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
                'status' => 'not_started',
                'enrolled_at' => $this->dateTime('-10 days'),
                'started_at' => null,
                'last_accessed_at' => null,
                'completed_at' => null,
            ],
        ];

        foreach ($enrolments as $enrolment) {
            $this->connection->insert('enrolments', $enrolment);
        }

        $lessonProgress = [
            [
                'id' => 1,
                'enrolment_id' => 1,
                'lesson_id' => 1,
                'course_id' => 1,
                'status' => 'completed',
                'resume_offset_seconds' => 0,
                'started_at' => $this->dateTime('-28 days'),
                'last_accessed_at' => $this->dateTime('-10 days'),
                'completed_at' => $this->dateTime('-10 days'),
            ],
            [
                'id' => 2,
                'enrolment_id' => 1,
                'lesson_id' => 2,
                'course_id' => 1,
                'status' => 'completed',
                'resume_offset_seconds' => 0,
                'started_at' => $this->dateTime('-9 days'),
                'last_accessed_at' => $this->dateTime('-5 days'),
                'completed_at' => $this->dateTime('-5 days'),
            ],
            [
                'id' => 3,
                'enrolment_id' => 2,
                'lesson_id' => 1,
                'course_id' => 1,
                'status' => 'in_progress',
                'resume_offset_seconds' => 120,
                'started_at' => $this->dateTime('-18 days'),
                'last_accessed_at' => $this->dateTime('-1 day'),
                'completed_at' => null,
            ],
            [
                'id' => 4,
                'enrolment_id' => 3,
                'lesson_id' => 3,
                'course_id' => 2,
                'status' => 'not_started',
                'resume_offset_seconds' => 0,
                'started_at' => null,
                'last_accessed_at' => null,
                'completed_at' => null,
            ],
        ];

        foreach ($lessonProgress as $progress) {
            $this->connection->insert('lesson_progress', $progress);
        }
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

    private function dateTime(string $modifier): string
    {
        return DateTime::now()->modify($modifier)->format('Y-m-d H:i:s');
    }
}
