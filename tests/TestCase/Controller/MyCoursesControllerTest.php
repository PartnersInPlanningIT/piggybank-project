<?php
declare(strict_types=1);

namespace App\Test\TestCase\Controller;

use Cake\Database\Connection;
use Cake\Datasource\ConnectionManager;
use Cake\TestSuite\IntegrationTestTrait;
use Cake\TestSuite\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;

class MyCoursesControllerTest extends TestCase
{
    use IntegrationTestTrait;

    private const LEARNER_ID = '70000000-0000-4000-8000-000000000001';

    private const OTHER_LEARNER_ID = '70000000-0000-4000-8000-000000000002';

    /**
     * @var array<string>
     */
    protected array $fixtures = [
        'app.Users', 'app.CourseCategories', 'app.Courses', 'app.Enrolments',
        'app.Lessons', 'app.LessonProgress',
    ];

    private Connection $connection;

    protected function setUp(): void
    {
        parent::setUp();
        $this->connection = ConnectionManager::get('test');
        $timestamps = ['created' => '2026-09-01 10:00:00', 'modified' => '2026-09-01 10:00:00'];
        foreach ([self::LEARNER_ID, self::OTHER_LEARNER_ID] as $index => $userId) {
            $this->connection->insert('users', [
                ...$timestamps,
                'id' => $userId,
                'first_name' => 'Learner',
                'last_name' => (string)$index,
                'email' => 'learner' . $index . '@example.com',
                'password' => 'not-used-in-this-test',
                'role' => 'learner',
            ]);
        }
        $this->connection->insert('course_categories', [
            ...$timestamps,
            'id' => 1, 'name' => 'Money', 'slug' => 'money', 'is_active' => true,
        ]);
        $courses = [
            [1, 'Budgeting basics', 'not_started', 'published'],
            [2, 'Saving smarter', 'in_progress', 'published'],
            [3, 'Debt-free foundations', 'completed', 'archived'],
            [4, 'Investing essentials', 'in_progress', 'published'],
            [5, 'Other learner course', 'in_progress', 'published'],
            [6, 'Withdrawn course', 'withdrawn', 'published'],
            [7, 'Unenrolled course', null, 'published'],
        ];
        foreach ($courses as [$id, $title, $status, $publicationStatus]) {
            $this->connection->insert('courses', [
                ...$timestamps,
                'id' => $id, 'category_id' => 1, 'title' => $title, 'slug' => 'course-' . $id,
                'short_description' => 'A practical money course.',
                'status' => $publicationStatus, 'difficulty' => 'beginner', 'is_free' => true,
            ]);
            if ($status === null) {
                continue;
            }
            $activityAt = sprintf('2026-09-%02d 10:00:00', 5 - $id + ($id > 4 ? 10 : 0));
            $this->connection->insert('enrolments', [
                ...$timestamps,
                'id' => $id, 'course_id' => $id,
                'user_id' => $id === 5 ? self::OTHER_LEARNER_ID : self::LEARNER_ID,
                'status' => $status, 'enrolled_at' => $activityAt,
                'last_accessed_at' => $status === 'not_started' ? null : $activityAt,
            ]);
            foreach ([1, 2] as $lessonNumber) {
                $lessonId = $id * 2 + $lessonNumber;
                $this->connection->insert('lessons', [
                    ...$timestamps,
                    'id' => $lessonId, 'course_id' => $id, 'title' => 'Lesson ' . $lessonNumber,
                    'slug' => 'lesson-' . $lessonId, 'status' => 'published', 'display_order' => $lessonNumber,
                ]);
            }
        }
        $this->connection->insert('lesson_progress', [
            ...$timestamps,
            'enrolment_id' => 2, 'course_id' => 2, 'lesson_id' => 5, 'status' => 'completed',
        ]);
    }

    public function testGuestIsRedirectedAndAdminIsForbidden(): void
    {
        $this->get('/my-courses?status=completed');
        $this->assertRedirectContains('/auth/login');

        $this->session(['Auth' => ['id' => self::LEARNER_ID, 'role' => 'admin']]);
        $this->get('/my-courses');
        $this->assertResponseCode(403);
    }

    public function testEnrolledIncludesAllCurrentStatusesWithUnfilteredCounts(): void
    {
        $this->login();
        $this->get('/my-courses?user_id=' . self::OTHER_LEARNER_ID);

        $this->assertResponseOk();
        $this->assertCourseIds([1, 2, 3, 4]);
        $this->assertSame(['enrolled' => 4, 'in_progress' => 2, 'completed' => 1], $this->viewVariable('courseCounts'));
        $this->assertResponseContains('Filter courses by status');
        $this->assertResponseContains('Ready to start');
        $this->assertResponseContains('Currently unavailable');
        $this->assertResponseNotContains('Other learner course');
        $this->assertResponseNotContains('Withdrawn course');
        $this->assertResponseNotContains('Unenrolled course');
    }

    /** @return array<string, array{string, list<int>}> */
    public static function statusProvider(): array
    {
        return [
            'enrolled' => ['enrolled', [1, 2, 3, 4]],
            'started only' => ['in_progress', [2, 4]],
            'completed including archived' => ['completed', [3]],
        ];
    }

    #[DataProvider('statusProvider')]
    public function testStatusFiltersUseEnrolmentStatus(string $status, array $expectedIds): void
    {
        $this->login();
        $this->get('/my-courses?status=' . $status);

        $this->assertResponseOk();
        $this->assertCourseIds($expectedIds);
        $this->assertSame($status, $this->viewVariable('status'));
        $this->assertSame(['enrolled' => 4, 'in_progress' => 2, 'completed' => 1], $this->viewVariable('courseCounts'));
        $this->assertResponseRegExp('/<a[^>]+status=' . $status . '[^>]+aria-current="page"/');
    }

    /** @return array<string, array{string, list<int>}> */
    public static function sortProvider(): array
    {
        return [
            'recent activity' => ['recent', [1, 2, 3, 4]],
            'alphabetical' => ['title', [1, 3, 4, 2]],
            'highest progress with recent ties' => ['progress_desc', [3, 2, 1, 4]],
            'lowest progress with recent ties' => ['progress_asc', [1, 4, 2, 3]],
        ];
    }

    #[DataProvider('sortProvider')]
    public function testSorting(string $sort, array $expectedIds): void
    {
        $this->login();
        $this->get('/my-courses?sort=' . $sort);

        $this->assertResponseOk();
        $this->assertCourseIds($expectedIds);
    }

    public function testStatusAndSortArePreservedTogether(): void
    {
        $this->login();
        $this->get('/my-courses?status=in_progress&sort=title');

        $this->assertResponseOk();
        $this->assertCourseIds([4, 2]);
        $this->assertResponseContains('status=completed&amp;sort=title');
        $this->assertResponseContains('name="status" value="in_progress"');
        $this->assertResponseContains('value="title" selected="selected"');
        $this->assertResponseContains('method="get"');
    }

    public function testInvalidAndArrayQueryValuesFallBackToDefaults(): void
    {
        $this->login();
        foreach (['status=unknown&sort=unknown', 'status[]=completed&sort[]=title'] as $query) {
            $this->get('/my-courses?' . $query);

            $this->assertResponseOk();
            $this->assertCourseIds([1, 2, 3, 4]);
            $this->assertSame('enrolled', $this->viewVariable('status'));
            $this->assertSame('recent', $this->viewVariable('sort'));
        }
    }

    public function testEmptyFiltersExplainStatusAndLinkBackToEnrolledCourses(): void
    {
        $this->connection->update('enrolments', ['status' => 'not_started'], ['user_id' => self::LEARNER_ID]);
        $this->login();
        foreach (['completed' => 'No completed courses yet', 'in_progress' => 'No courses in progress'] as $status => $message) {
            $this->get('/my-courses?status=' . $status . '&sort=title');

            $this->assertResponseOk();
            $this->assertCourseIds([]);
            $this->assertResponseContains($message);
            $this->assertResponseContains('View enrolled courses');
            $this->assertResponseContains('status=enrolled&amp;sort=title');
            $this->assertResponseNotContains('No enrolled courses yet');
        }
    }

    public function testLearnerWithoutEnrolmentsSeesOriginalEmptyState(): void
    {
        $this->connection->delete('enrolments', ['user_id' => self::OTHER_LEARNER_ID]);
        $this->session(['Auth' => ['id' => self::OTHER_LEARNER_ID, 'role' => 'learner']]);
        $this->get('/my-courses?status=completed');

        $this->assertResponseOk();
        $this->assertCourseIds([]);
        $this->assertResponseContains('No enrolled courses yet');
    }

    /** @param list<int> $expectedIds */
    private function assertCourseIds(array $expectedIds): void
    {
        $this->assertSame($expectedIds, array_map(
            static fn(array $card): int => (int)$card['course']->id,
            $this->viewVariable('courseCards'),
        ));
    }

    private function login(): void
    {
        $this->session(['Auth' => ['id' => self::LEARNER_ID, 'role' => 'learner']]);
    }
}
