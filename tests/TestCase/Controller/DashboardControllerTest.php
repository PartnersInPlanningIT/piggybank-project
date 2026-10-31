<?php
declare(strict_types=1);

namespace App\Test\TestCase\Controller;

use Cake\Database\Connection;
use Cake\Database\Schema\TableSchema;
use Cake\Datasource\ConnectionManager;
use Cake\I18n\DateTime;
use Cake\TestSuite\IntegrationTestTrait;
use Cake\TestSuite\TestCase;

/**
 * App\Controller\DashboardController Test Case.
 */
class DashboardControllerTest extends TestCase
{
    use IntegrationTestTrait;

    private const LEARNER_ID = '60000000-0000-4000-8000-000000000001';

    private const OTHER_LEARNER_ID = '60000000-0000-4000-8000-000000000002';

    private const ADMIN_ID = '60000000-0000-4000-8000-000000000003';

    private const EMPTY_LEARNER_ID = '60000000-0000-4000-8000-000000000004';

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
        'app.Certificates',
        'app.CourseReviews',
        'app.Quizzes',
    ];

    private Connection $connection;

    private bool $createdLessonBlocks = false;

    protected function setUp(): void
    {
        parent::setUp();

        /** @var \Cake\Database\Connection $connection */
        $connection = ConnectionManager::get('test');
        $this->connection = $connection;

        // This legacy table is supplied by piggy_bank_project.sql, not the migration-only test bootstrap.
        if (!in_array('lesson_blocks', $connection->getSchemaCollection()->listTables(), true)) {
            $schema = new TableSchema('lesson_blocks');
            $schema->addColumn('id', ['type' => 'integer']);
            $schema->addColumn('lesson_id', ['type' => 'integer']);
            $schema->addColumn('display_order', ['type' => 'integer']);
            foreach (['block_type', 'title', 'body', 'media_url', 'media_alt_text'] as $column) {
                $schema->addColumn($column, ['type' => 'text', 'null' => true]);
            }
            foreach ($schema->createSql($connection) as $sql) {
                $connection->execute($sql);
            }
            $this->createdLessonBlocks = true;
        }

        $this->seedUsers();
        $this->seedCourses();
        $this->seedLearningActivity();
        $this->seedCertificates();
    }

    protected function tearDown(): void
    {
        if ($this->createdLessonBlocks) {
            $this->connection->execute('DROP TABLE lesson_blocks');
        }
        unset($this->connection);

        parent::tearDown();
    }

    public function testGuestIsRedirectedToLoginWithRequestedTarget(): void
    {
        $this->get('/dashboard');

        $this->assertRedirectContains('/auth/login');
        $this->assertRedirectContains('redirect=%2Fdashboard');
    }

    public function testAdminCannotAccessLearnerDashboard(): void
    {
        $this->loginAs(self::ADMIN_ID, 'admin');

        $this->get('/dashboard');

        $this->assertResponseCode(403);
    }

    public function testDashboardUsesLearnerSidebarNavigation(): void
    {
        $this->loginAs(self::LEARNER_ID);

        $this->get('/dashboard');

        $this->assertResponseOk();
        $this->assertResponseContains('id="learner-sidebar"');
        $this->assertResponseContains('aria-controls="learner-sidebar"');
        $this->assertResponseContains('aria-label="Learner navigation"');
        $this->assertResponseContains('aria-current="page"');
        $this->assertResponseContains('href="/dashboard"');
        $this->assertResponseContains('<span>Dashboard</span>');
        $this->assertResponseContains('<span>Feedback</span>');
        $this->assertResponseContains('href="/feedback"');
        $this->assertResponseNotContains('href="#dashboard-overview"');
        $this->assertResponseNotContains('href="#dashboard-resume"');
        $this->assertResponseNotContains('href="#dashboard-courses"');
        $this->assertResponseNotContains('href="#dashboard-certificates"');
    }

    public function testDashboardLinksToFullFeedbackPage(): void
    {
        $this->loginAs(self::LEARNER_ID);

        $this->get('/dashboard');

        $this->assertResponseOk();
        $this->assertResponseContains('id="feedback-given"');
        $this->assertResponseContains('View all feedback');
        $this->assertResponseContains('href="/feedback"');
        $this->assertResponseNotContains('Submit feedback');
        $this->assertResponseNotContains('href="/courses/money-basics/feedback"');
    }

    public function testDashboardShowsOnlyCurrentLearnersFeedbackAndEditLink(): void
    {
        $this->connection->insert('course_reviews', [
            'user_id' => self::LEARNER_ID,
            'course_id' => 2,
            'rating' => 4,
            'review_text' => 'Clear lessons <script>alert(1)</script>',
            'status' => 'pending',
            'created' => '2026-09-10 10:00:00',
            'modified' => '2026-09-10 10:00:00',
        ]);
        $this->connection->insert('course_reviews', [
            'user_id' => self::OTHER_LEARNER_ID,
            'course_id' => 2,
            'rating' => 2,
            'review_text' => 'Other learner private comment',
            'status' => 'pending',
            'created' => '2026-09-10 11:00:00',
            'modified' => '2026-09-10 11:00:00',
        ]);
        $this->loginAs(self::LEARNER_ID);

        $this->get('/dashboard');

        $this->assertResponseOk();
        $this->assertCount(1, $this->viewVariable('feedbackGiven'));
        $this->assertResponseContains('View/edit feedback');
        $this->assertResponseContains('Feedback submitted');
        $this->assertResponseNotContains('Submit feedback');
        $this->assertResponseContains('4 out of 5 stars');
        $this->assertResponseContains('Clear lessons &lt;script&gt;alert(1)&lt;/script&gt;');
        $this->assertResponseNotContains('Other learner private comment');
    }

    public function testDashboardPreviewsAtMostTwoMostRecentReviews(): void
    {
        $this->connection->insert('enrolments', [
            'id' => 6,
            'user_id' => self::LEARNER_ID,
            'course_id' => 6,
            'status' => 'completed',
            'enrolled_at' => '2026-06-01 10:00:00',
            'completed_at' => '2026-06-10 10:00:00',
            'created' => '2026-06-01 10:00:00',
            'modified' => '2026-06-10 10:00:00',
        ]);
        foreach (
            [
            [2, 'Newest review', '2026-09-12 10:00:00'],
            [4, 'Middle review', '2026-09-11 10:00:00'],
            [6, 'Oldest review', '2026-09-10 10:00:00'],
            ] as [$courseId, $comment, $created]
        ) {
            $this->connection->insert('course_reviews', [
                'user_id' => self::LEARNER_ID,
                'course_id' => $courseId,
                'rating' => 4,
                'review_text' => $comment,
                'status' => 'pending',
                'created' => $created,
                'modified' => $created,
            ]);
        }

        $this->loginAs(self::LEARNER_ID);
        $this->get('/dashboard');

        $this->assertResponseOk();
        $this->assertResponseContains('Newest review');
        $this->assertResponseContains('Middle review');
        $this->assertResponseNotContains('Oldest review');
        $this->assertResponseContains('View all feedback');
    }

    public function testDashboardShowsOnlyEnrolledPublishedCoursesAndScopedProgress(): void
    {
        $this->loginAs(self::LEARNER_ID);

        $this->get('/dashboard');

        $this->assertResponseOk();
        $this->assertSame(3, $this->viewVariable('courseCount'));
        $this->assertSame(2, $this->viewVariable('completedCourseCount'));
        $this->assertSame(67, $this->viewVariable('overallProgressPercentage'));
        $this->assertResponseContains('of 3 enrolled courses completed');

        $courseCards = $this->viewVariable('courseCards');
        $this->assertIsArray($courseCards);
        $this->assertSame(
            [
                'Money basics',
                'Saving smarter',
                'Debt-free foundations',
            ],
            array_map(
                static fn(array $card): string => (string)$card['course']->title,
                $courseCards,
            ),
        );

        $moneyBasics = $this->courseCard('Money basics');
        $this->assertSame(2, $moneyBasics['lesson_count']);
        $this->assertSame(1, $moneyBasics['completed_lesson_count']);
        $this->assertSame(50, $moneyBasics['progress_percentage']);
        $this->assertSame('in_progress', $moneyBasics['state']);

        $savingSmarter = $this->courseCard('Saving smarter');
        $this->assertSame(1, $savingSmarter['lesson_count']);
        $this->assertSame(1, $savingSmarter['completed_lesson_count']);
        $this->assertSame(100, $savingSmarter['progress_percentage']);
        $this->assertSame('completed', $savingSmarter['state']);

        $this->assertResponseContains('Money basics');
        $this->assertResponseContains('Saving smarter');
        $this->assertResponseNotContains('Investing essentials');
        $this->assertResponseContains('Debt-free foundations');
        $this->assertResponseNotContains('Unpublished course');
        $this->assertResponseNotContains('Archived course');
        $this->assertResponseNotContains('Other Learner');
    }

    public function testDashboardFeaturesMostRecentlyAccessedActiveCourse(): void
    {
        $this->loginAs(self::LEARNER_ID);

        $this->get('/dashboard');

        $this->assertResponseOk();
        $featuredCourse = $this->viewVariable('featuredCourse');
        $this->assertIsArray($featuredCourse);
        $this->assertSame('Money basics', $featuredCourse['course']->title);
        $this->assertSame(1, $featuredCourse['enrolment']->id);
        $this->assertResponseRegExp(
            '/<a[^>]+href="\/courses\/money-basics\/build-a-budget"[^>]*>.*?Resume.*?<\/a>/is',
        );
    }

    public function testResumeRemembersBackwardNavigationAndKeepsOtherProgressPrivate(): void
    {
        $this->loginAs(self::LEARNER_ID);
        $otherBefore = $this->connection->execute('SELECT * FROM lesson_progress WHERE enrolment_id = 5')->fetchAll('assoc');
        $this->get('/courses/money-basics/build-a-budget');
        $this->assertResponseOk();
        $this->get('/courses/money-basics/money-habits?enrolment_id=5');
        $this->assertResponseOk();
        $this->assertSame(1, $this->getTableLocator()->get('Enrolments')->get(1)->last_lesson_id);

        // Timestamps can tie when navigating quickly; the explicit bookmark must win.
        $this->connection->update('lesson_progress', ['last_accessed_at' => '2099-01-01 00:00:00'], ['id' => 2]);
        $this->get('/courses/money-basics');
        $this->assertResponseOk();
        $this->assertSame(1, $this->viewVariable('currentLesson')->id);
        $this->get('/dashboard?user_id=' . self::OTHER_LEARNER_ID);
        $this->assertResponseOk();
        $this->assertSame(1, $this->viewVariable('featuredCourse')['resume_lesson']->id);
        $this->assertResponseContains('href="/courses/money-basics/money-habits"');
        $this->assertResponseNotContains('Investing essentials');
        $this->assertSame($otherBefore, $this->connection->execute('SELECT * FROM lesson_progress WHERE enrolment_id = 5')->fetchAll('assoc'));
        $this->assertNull($this->getTableLocator()->get('Enrolments')->get(5)->last_lesson_id);
    }

    public function testMostRecentCourseIsFeaturedWithOtherCourseResumeLinks(): void
    {
        $this->connection->update('enrolments', [
            'status' => 'in_progress', 'last_accessed_at' => '2026-09-20 10:00:00', 'last_lesson_id' => 4,
        ], ['id' => 2]);
        $this->loginAs(self::LEARNER_ID);
        $this->get('/dashboard');

        $this->assertResponseOk();
        $this->assertSame(2, $this->viewVariable('featuredCourse')['course']->id);
        $this->assertSame(1, $this->viewVariable('recentCourses')[0]['course']->id);
        $this->assertResponseContains('Other courses to continue');
        $this->assertResponseContains('href="/courses/saving-smarter/choose-a-savings-goal"');
        $this->assertResponseContains('href="/courses/money-basics/build-a-budget"');
        $this->assertResponseContains('href="#my-courses"');
    }

    public function testNewEnrolmentDoesNotReplaceRecentlyStudiedCourse(): void
    {
        $this->connection->update('enrolments', [
            'status' => 'not_started', 'started_at' => null, 'last_accessed_at' => '2099-01-01 00:00:00',
        ], ['id' => 2]);
        $this->loginAs(self::LEARNER_ID);
        $this->get('/dashboard');
        $this->assertResponseOk();
        $this->assertSame(1, $this->viewVariable('featuredCourse')['course']->id);
    }

    public function testOldProgressUsesLatestAccessRatherThanFirstInProgressLesson(): void
    {
        $this->connection->update('lesson_progress', ['last_accessed_at' => '2026-09-20 00:00:00'], ['id' => 1]);
        $this->loginAs(self::LEARNER_ID);
        $this->get('/dashboard');
        $this->assertResponseOk();
        $this->assertSame(1, $this->viewVariable('featuredCourse')['resume_lesson']->id);
        $this->get('/courses/money-basics');
        $this->assertResponseOk();
        $this->assertSame(1, $this->viewVariable('currentLesson')->id);
    }

    public function testResumeIgnoresDraftAndForeignCourseBookmarks(): void
    {
        $this->loginAs(self::LEARNER_ID);
        foreach ([3, 5] as $invalidLessonId) {
            $this->connection->update('enrolments', ['last_lesson_id' => $invalidLessonId], ['id' => 1]);
            $this->get('/dashboard');
            $this->assertResponseOk();
            $this->assertSame(2, $this->viewVariable('featuredCourse')['resume_lesson']->id);
            $this->get('/courses/money-basics');
            $this->assertResponseOk();
            $this->assertSame(2, $this->viewVariable('currentLesson')->id);
        }
    }

    public function testLearnerCannotResumeAnotherLearnersEnrolment(): void
    {
        $this->loginAs(self::EMPTY_LEARNER_ID);
        $before = $this->connection->execute('SELECT * FROM lesson_progress ORDER BY id')->fetchAll('assoc');
        $this->get('/courses/money-basics/build-a-budget?enrolment_id=1&user_id=' . self::LEARNER_ID);
        $this->assertRedirect('/courses');
        $this->assertSame($before, $this->connection->execute('SELECT * FROM lesson_progress ORDER BY id')->fetchAll('assoc'));
        $this->assertNull($this->getTableLocator()->get('Enrolments')->get(1)->last_lesson_id);
    }

    public function testOpeningLaterLessonDoesNotCompleteSkippedLessons(): void
    {
        $this->connection->update('lesson_progress', ['status' => 'not_started', 'completed_at' => null], ['enrolment_id' => 1, 'lesson_id' => 1]);
        $this->loginAs(self::LEARNER_ID);
        $this->get('/courses/money-basics/build-a-budget');
        $this->assertResponseOk();
        $progress = $this->fetchTable('LessonProgress')->find()->where(['enrolment_id' => 1, 'lesson_id' => 1])->firstOrFail();
        $this->assertSame('not_started', $progress->status);
        $this->assertNull($progress->completed_at);
    }

    public function testNewLearnerStartsAtFirstPublishedLesson(): void
    {
        $this->loginAs(self::EMPTY_LEARNER_ID);
        $this->enableCsrfToken();
        $this->post('/courses/money-basics/enrol', ['last_lesson_id' => 2]);
        $this->assertRedirect('/dashboard');
        $this->get('/dashboard');
        $this->assertResponseOk();
        $this->assertSame(1, $this->viewVariable('featuredCourse')['resume_lesson']->id);
        $this->assertResponseContains('Start learning');
        $this->get('/courses/money-basics');
        $this->assertResponseOk();
        $this->assertSame(1, $this->viewVariable('currentLesson')->id);
        $this->assertSame(self::EMPTY_LEARNER_ID, $this->viewVariable('enrolment')->user_id);
        $this->assertSame('in_progress', $this->viewVariable('enrolment')->status);
    }

    public function testDashboardHasNoFeaturedCourseWhenLearningIsComplete(): void
    {
        $this->connection->update(
            'enrolments',
            [
                'status' => 'completed',
                'completed_at' => '2026-08-21 10:00:00',
                'modified' => '2026-08-21 10:00:00',
            ],
            ['id' => 1],
        );
        $this->loginAs(self::LEARNER_ID);

        $this->get('/dashboard');

        $this->assertResponseOk();
        $this->assertNull($this->viewVariable('featuredCourse'));
        $this->assertResponseNotContains('aria-label="Resume Money basics"');
    }

    public function testCompletedCourseRemainsCompleteWhenPublishedLessonsAreAdded(): void
    {
        $this->connection->insert('lessons', [
            'id' => 7,
            'course_id' => 2,
            'title' => 'A newly published lesson',
            'slug' => 'newly-published-lesson',
            'estimated_minutes' => 10,
            'display_order' => 2,
            'is_preview' => false,
            'status' => 'published',
            'created' => '2026-09-01 10:00:00',
            'modified' => '2026-09-01 10:00:00',
        ]);
        $this->loginAs(self::LEARNER_ID);

        $this->get('/dashboard');

        $this->assertResponseOk();
        $course = $this->courseCard('Saving smarter');
        $this->assertSame(2, $course['lesson_count']);
        $this->assertSame(2, $course['completed_lesson_count']);
        $this->assertSame(100, $course['progress_percentage']);
        $this->assertSame('completed', $course['state']);
    }

    public function testDashboardShowsProfileFallbackAndLearningSinceDate(): void
    {
        $this->loginAs(self::LEARNER_ID);

        $this->get('/dashboard');

        $this->assertResponseOk();
        $learner = $this->viewVariable('learner');
        $learningSince = $this->viewVariable('learningSince');

        $this->assertSame(self::LEARNER_ID, $learner->id);
        $this->assertSame('Margaret Wilson', $learner->full_name);
        $this->assertNull($learner->avatar_path);
        $this->assertInstanceOf(DateTime::class, $learningSince);
        $this->assertSame('2026-01-20', $learningSince->format('Y-m-d'));
        $this->assertResponseContains('Margaret Wilson');
        $this->assertResponseContains('MW');
    }

    public function testDashboardRendersPersistedProfileImage(): void
    {
        $this->connection->update(
            'users',
            ['avatar_path' => '/img/avatars/margaret.jpg'],
            ['id' => self::LEARNER_ID],
        );
        $this->loginAs(self::LEARNER_ID, avatarPath: '/img/avatars/margaret.jpg');

        $this->get('/dashboard');

        $this->assertResponseOk();
        $this->assertResponseRegExp(
            '/<img(?=[^>]*src="[^"]*margaret\.jpg")(?=[^>]*alt="[^"]*Margaret Wilson[^"]*")[^>]*>/i',
        );
    }

    public function testLearningSinceIncludesEarlierWithdrawnEnrolment(): void
    {
        $this->connection->update(
            'enrolments',
            [
                'enrolled_at' => '2025-12-01 10:00:00',
                'started_at' => '2025-12-01 10:05:00',
                'modified' => '2026-09-01 10:00:00',
            ],
            ['id' => 3],
        );
        $this->loginAs(self::LEARNER_ID);

        $this->get('/dashboard');

        $this->assertResponseOk();
        $learningSince = $this->viewVariable('learningSince');
        $this->assertInstanceOf(DateTime::class, $learningSince);
        $this->assertSame('2025-12-01', $learningSince->format('Y-m-d'));
    }

    public function testDashboardDisplaysOnlyActiveCertificates(): void
    {
        $this->loginAs(self::LEARNER_ID);

        $this->get('/dashboard');

        $this->assertResponseOk();
        $certificates = $this->viewVariable('certificates');
        $this->assertIsArray($certificates);
        $this->assertCount(1, $certificates);
        $this->assertSame('Saving smarter', $certificates[0]['course']->title);
        $this->assertSame(
            'PBP-ACTIVE000000000000000001',
            $certificates[0]['certificate']->certificate_code,
        );
        $this->assertResponseContains('PBP-ACTIVE000000000000000001');
        $this->assertResponseNotContains('PBP-REVOKED0000000000000001');
    }

    public function testActiveCertificateRemainsVisibleAfterCourseIsArchived(): void
    {
        $this->connection->insert('enrolments', [
            'id' => 6,
            'user_id' => self::LEARNER_ID,
            'course_id' => 6,
            'status' => 'completed',
            'enrolled_at' => '2026-05-01 10:00:00',
            'started_at' => '2026-05-01 10:05:00',
            'last_accessed_at' => '2026-08-20 10:00:00',
            'completed_at' => '2026-08-20 10:00:00',
            'created' => '2026-05-01 10:00:00',
            'modified' => '2026-08-20 10:00:00',
        ]);
        $this->connection->insert('certificates', [
            'id' => 3,
            'enrolment_id' => 6,
            'certificate_code' => 'PBP-ARCHIVED0000000000000001',
            'issued_at' => '2026-08-20 10:00:00',
            'revoked_at' => null,
            'created' => '2026-08-20 10:00:00',
            'modified' => '2026-08-20 10:00:00',
        ]);
        $this->loginAs(self::LEARNER_ID);

        $this->get('/dashboard');

        $this->assertResponseOk();
        $certificates = $this->viewVariable('certificates');
        $this->assertCount(2, $certificates);
        $this->assertSame('Archived course', $certificates[0]['course']->title);
        $this->assertSame(
            'PBP-ARCHIVED0000000000000001',
            $certificates[0]['certificate']->certificate_code,
        );
        $this->assertResponseContains('Archived course');
        $this->assertResponseContains('PBP-ARCHIVED0000000000000001');
    }

    public function testDashboardHandlesLearnerWithoutEnrolments(): void
    {
        $this->loginAs(self::EMPTY_LEARNER_ID);

        $this->get('/dashboard');

        $this->assertResponseOk();
        $this->assertSame(0, $this->viewVariable('courseCount'));
        $this->assertSame([], $this->viewVariable('courseCards'));
        $this->assertResponseContains('No enrolled courses yet');
        $this->assertResponseNotContains('Money basics');
        $this->assertSame(0, $this->viewVariable('completedCourseCount'));
        $this->assertSame(0, $this->viewVariable('overallProgressPercentage'));
        $this->assertNull($this->viewVariable('featuredCourse'));
        $this->assertSame([], $this->viewVariable('certificates'));

        $learningSince = $this->viewVariable('learningSince');
        $this->assertInstanceOf(DateTime::class, $learningSince);
        $this->assertSame('2026-06-15', $learningSince->format('Y-m-d'));
    }

    public function testDashboardHandlesPublishedCourseWithoutLessons(): void
    {
        $this->connection->insert('courses', [
            'id' => 7,
            'category_id' => 1,
            'title' => 'Course coming soon',
            'slug' => 'course-coming-soon',
            'short_description' => 'Published before its first lesson is ready.',
            'difficulty' => 'beginner',
            'is_free' => true,
            'status' => 'published',
            'display_order' => 7,
            'published_at' => '2026-08-01 00:00:00',
            'created' => '2026-08-01 00:00:00',
            'modified' => '2026-08-01 00:00:00',
        ]);
        $this->connection->insert('enrolments', [
            'id' => 6,
            'user_id' => self::LEARNER_ID,
            'course_id' => 7,
            'status' => 'not_started',
            'enrolled_at' => '2026-08-01 00:00:00',
            'created' => '2026-08-01 00:00:00',
            'modified' => '2026-08-01 00:00:00',
        ]);
        $this->loginAs(self::LEARNER_ID);

        $this->get('/dashboard');

        $this->assertResponseOk();
        $course = $this->courseCard('Course coming soon');
        $this->assertSame(0, $course['lesson_count']);
        $this->assertSame(0, $course['completed_lesson_count']);
        $this->assertSame(0, $course['progress_percentage']);
        $this->assertNull($course['resume_lesson']);
        $this->assertSame(1, $this->viewVariable('featuredCourse')['course']->id);
    }

    public function testDashboardOnlyAcceptsGetRequests(): void
    {
        $this->loginAs(self::LEARNER_ID);
        $this->enableCsrfToken();

        $this->post('/dashboard');

        $this->assertResponseCode(405);
    }

    public function testEnrollingAddsOnlySelectedCourseToCurrentLearnerDashboard(): void
    {
        $this->loginAs(self::EMPTY_LEARNER_ID);
        $this->enableCsrfToken();

        $this->post('/courses/money-basics/enrol', ['user_id' => self::OTHER_LEARNER_ID]);
        $this->assertRedirect('/dashboard');

        $this->get('/dashboard');
        $this->assertResponseOk();
        $this->assertSame(1, $this->viewVariable('courseCount'));
        $card = $this->courseCard('Money basics');
        $this->assertSame(self::EMPTY_LEARNER_ID, $card['enrolment']->user_id);
        $this->assertSame('not_started', $card['enrolment']->status);
        $this->assertNull($card['enrolment']->started_at);
        $this->assertSame(0, $card['progress_percentage']);
        $this->assertResponseNotContains('Saving smarter');
        $this->assertResponseContains('Start course');

        $this->post('/courses/money-basics/enrol');
        $this->assertRedirect('/dashboard');
        $this->assertSame(1, $this->getTableLocator()->get('Enrolments')->find()->where([
            'user_id' => self::EMPTY_LEARNER_ID,
            'course_id' => 1,
        ])->count());
    }

    public function testPendingCourseEnrolmentStaysNotStartedUntilLessonIsOpened(): void
    {
        $this->loginAs(self::EMPTY_LEARNER_ID);
        $this->session(['PendingCourse' => ['slug' => 'money-basics']]);

        $this->get('/courses/money-basics');

        $this->assertRedirect('/dashboard');
        $this->assertSessionNotHasKey('PendingCourse.slug');
        $enrolment = $this->fetchTable('Enrolments')->find()
            ->where(['user_id' => self::EMPTY_LEARNER_ID, 'course_id' => 1])
            ->firstOrFail();
        $this->assertSame('not_started', $enrolment->status);
        $this->assertNull($enrolment->started_at);
        $this->assertSame(0, $this->fetchTable('LessonProgress')->find()
            ->where(['enrolment_id' => $enrolment->id])->count());

        // Synthetic requests do not carry the response session into the next request.
        $this->session(['PendingCourse' => []]);
        $this->get('/courses/money-basics');

        $this->assertResponseOk();
        $this->assertSame('in_progress', $this->fetchTable('Enrolments')->get($enrolment->id)->status);
    }

    public function testReenrollingRestoresWithdrawnCourseWithoutLosingProgress(): void
    {
        $this->loginAs(self::LEARNER_ID);
        $this->enableCsrfToken();
        $this->post('/courses/investing-essentials/enrol');
        $this->assertRedirect('/dashboard');

        $this->get('/dashboard');
        $this->assertResponseOk();
        $card = $this->courseCard('Investing essentials');
        $this->assertSame(3, $card['enrolment']->id);
        $this->assertSame('in_progress', $card['enrolment']->status);
        $this->assertSame(1, $card['completed_lesson_count']);
        $this->assertSame(4, $this->viewVariable('courseCount'));
        $this->assertSame(5, $this->getTableLocator()->get('Enrolments')->find()->count());
    }

    public function testGuestCannotCreateEnrolment(): void
    {
        $this->enableCsrfToken();
        $this->post('/courses/money-basics/enrol');
        $this->assertRedirectContains('/auth/login');
        $this->assertSame(5, $this->getTableLocator()->get('Enrolments')->find()->count());
    }

    public function testAdminCannotEnrol(): void
    {
        $this->loginAs(self::ADMIN_ID, 'admin');
        $this->enableCsrfToken();
        $this->post('/courses/money-basics/enrol');
        $this->assertResponseCode(403);
        $this->assertSame(5, $this->getTableLocator()->get('Enrolments')->find()->count());
    }

    public function testUnavailableCoursesCannotBeEnrolledIn(): void
    {
        $this->loginAs(self::EMPTY_LEARNER_ID);
        $this->enableCsrfToken();
        foreach (['unpublished-course', 'archived-course', 'missing-course'] as $slug) {
            $this->post('/courses/' . $slug . '/enrol');
            $this->assertRedirect('/courses');
        }
        $this->connection->update('lessons', ['status' => 'draft'], ['course_id' => 1]);
        $this->post('/courses/money-basics/enrol');
        $this->assertRedirect('/courses');
        $this->assertSame(5, $this->getTableLocator()->get('Enrolments')->find()->count());
    }

    /**
     * @return array<string, mixed>
     */
    private function courseCard(string $title): array
    {
        foreach ($this->viewVariable('courseCards') as $card) {
            if ((string)$card['course']->title === $title) {
                return $card;
            }
        }

        $this->fail(sprintf('Expected a dashboard card for "%s".', $title));
    }

    private function seedUsers(): void
    {
        $users = [
            [
                'id' => self::LEARNER_ID,
                'first_name' => 'Margaret',
                'last_name' => 'Wilson',
                'email' => 'margaret@example.com',
                'role' => 'learner',
                'created' => '2026-01-15 09:00:00',
            ],
            [
                'id' => self::OTHER_LEARNER_ID,
                'first_name' => 'Other',
                'last_name' => 'Learner',
                'email' => 'other@example.com',
                'role' => 'learner',
                'created' => '2026-02-01 09:00:00',
            ],
            [
                'id' => self::ADMIN_ID,
                'first_name' => 'Peter',
                'last_name' => 'Admin',
                'email' => 'admin@example.com',
                'role' => 'admin',
                'created' => '2026-01-01 09:00:00',
            ],
            [
                'id' => self::EMPTY_LEARNER_ID,
                'first_name' => 'Empty',
                'last_name' => 'Learner',
                'email' => 'empty@example.com',
                'role' => 'learner',
                'created' => '2026-06-15 09:00:00',
            ],
        ];

        foreach ($users as $user) {
            $this->connection->insert('users', [
                ...$user,
                'password' => 'not-used-in-this-test',
                'avatar_path' => null,
                'modified' => $user['created'],
            ]);
        }
    }

    private function seedCourses(): void
    {
        $this->connection->insert('course_categories', [
            'id' => 1,
            'name' => 'Money foundations',
            'slug' => 'money-foundations',
            'description' => 'Practical money skills.',
            'display_order' => 1,
            'is_active' => true,
            'created' => '2026-01-01 00:00:00',
            'modified' => '2026-01-01 00:00:00',
        ]);

        $courses = [
            [1, 'Money basics', 'money-basics', 'published', 1],
            [2, 'Saving smarter', 'saving-smarter', 'published', 2],
            [3, 'Investing essentials', 'investing-essentials', 'published', 3],
            [4, 'Debt-free foundations', 'debt-free-foundations', 'published', 4],
            [5, 'Unpublished course', 'unpublished-course', 'draft', 5],
            [6, 'Archived course', 'archived-course', 'archived', 6],
        ];

        foreach ($courses as [$id, $title, $slug, $status, $displayOrder]) {
            $this->connection->insert('courses', [
                'id' => $id,
                'category_id' => 1,
                'title' => $title,
                'slug' => $slug,
                'short_description' => $title . ' course description.',
                'difficulty' => 'beginner',
                'is_free' => true,
                'status' => $status,
                'display_order' => $displayOrder,
                'published_at' => $status === 'published'
                    ? '2026-01-01 00:00:00'
                    : null,
                'created' => '2026-01-01 00:00:00',
                'modified' => '2026-01-01 00:00:00',
            ]);
        }

        $lessons = [
            [1, 1, 'Money habits', 'money-habits', 'published', 1],
            [2, 1, 'Build a budget', 'build-a-budget', 'published', 2],
            [3, 1, 'Draft lesson', 'draft-lesson', 'draft', 3],
            [4, 2, 'Choose a savings goal', 'choose-a-savings-goal', 'published', 1],
            [5, 3, 'Diversification', 'diversification', 'published', 1],
            [6, 4, 'Debt repayment', 'debt-repayment', 'published', 1],
        ];

        foreach ($lessons as [$id, $courseId, $title, $slug, $status, $displayOrder]) {
            $this->connection->insert('lessons', [
                'id' => $id,
                'course_id' => $courseId,
                'title' => $title,
                'slug' => $slug,
                'estimated_minutes' => 10,
                'display_order' => $displayOrder,
                'is_preview' => false,
                'status' => $status,
                'created' => '2026-01-01 00:00:00',
                'modified' => '2026-01-01 00:00:00',
            ]);
        }
    }

    private function seedLearningActivity(): void
    {
        $enrolments = [
            [1, self::LEARNER_ID, 1, 'in_progress', '2026-01-20', '2026-08-20', null],
            [2, self::LEARNER_ID, 2, 'completed', '2026-02-10', '2026-08-30', '2026-08-10'],
            [3, self::LEARNER_ID, 3, 'withdrawn', '2026-03-01', '2026-09-01', null],
            [4, self::LEARNER_ID, 4, 'completed', '2026-04-01', '2026-07-01', '2026-07-01'],
            [5, self::OTHER_LEARNER_ID, 3, 'in_progress', '2026-05-01', '2026-09-02', null],
        ];

        foreach (
            $enrolments as [
                $id,
                $userId,
                $courseId,
                $status,
                $enrolledAt,
                $lastAccessedAt,
                $completedAt,
            ]
        ) {
            $this->connection->insert('enrolments', [
                'id' => $id,
                'user_id' => $userId,
                'course_id' => $courseId,
                'status' => $status,
                'enrolled_at' => $enrolledAt . ' 10:00:00',
                'started_at' => $enrolledAt . ' 10:05:00',
                'last_accessed_at' => $lastAccessedAt
                    ? $lastAccessedAt . ' 10:00:00'
                    : null,
                'completed_at' => $completedAt ? $completedAt . ' 10:00:00' : null,
                'created' => $enrolledAt . ' 10:00:00',
                'modified' => ($lastAccessedAt ?? $enrolledAt) . ' 10:00:00',
            ]);
        }

        $progressRows = [
            [1, 1, 1, 1, 'completed'],
            [2, 1, 2, 1, 'in_progress'],
            [3, 2, 4, 2, 'completed'],
            [4, 3, 5, 3, 'completed'],
            [5, 4, 6, 4, 'completed'],
            [6, 5, 5, 3, 'completed'],
        ];

        foreach ($progressRows as [$id, $enrolmentId, $lessonId, $courseId, $status]) {
            $this->connection->insert('lesson_progress', [
                'id' => $id,
                'enrolment_id' => $enrolmentId,
                'lesson_id' => $lessonId,
                'course_id' => $courseId,
                'status' => $status,
                'resume_offset_seconds' => 0,
                'started_at' => '2026-07-01 10:00:00',
                'last_accessed_at' => '2026-08-01 10:00:00',
                'completed_at' => $status === 'completed'
                    ? '2026-08-01 10:00:00'
                    : null,
                'created' => '2026-07-01 10:00:00',
                'modified' => '2026-08-01 10:00:00',
            ]);
        }
    }

    private function seedCertificates(): void
    {
        $this->connection->insert('certificates', [
            'id' => 1,
            'enrolment_id' => 2,
            'certificate_code' => 'PBP-ACTIVE000000000000000001',
            'issued_at' => '2026-08-10 10:00:00',
            'revoked_at' => null,
            'created' => '2026-08-10 10:00:00',
            'modified' => '2026-08-10 10:00:00',
        ]);
        $this->connection->insert('certificates', [
            'id' => 2,
            'enrolment_id' => 4,
            'certificate_code' => 'PBP-REVOKED0000000000000001',
            'issued_at' => '2026-07-01 10:00:00',
            'revoked_at' => '2026-08-01 10:00:00',
            'created' => '2026-07-01 10:00:00',
            'modified' => '2026-08-01 10:00:00',
        ]);
    }

    private function loginAs(
        string $id,
        string $role = 'learner',
        ?string $avatarPath = null,
    ): void {
        $isAdmin = $role === 'admin';
        $this->session([
            'Auth' => [
                'id' => $id,
                'first_name' => $isAdmin ? 'Peter' : 'Margaret',
                'last_name' => $isAdmin ? 'Admin' : 'Wilson',
                'email' => $isAdmin ? 'admin@example.com' : 'margaret@example.com',
                'role' => $role,
                'avatar_path' => $avatarPath,
            ],
        ]);
    }
}
