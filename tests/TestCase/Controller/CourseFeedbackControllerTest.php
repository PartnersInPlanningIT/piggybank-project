<?php
declare(strict_types=1);

namespace App\Test\TestCase\Controller;

use Cake\Datasource\ConnectionManager;
use Cake\TestSuite\IntegrationTestTrait;
use Cake\TestSuite\TestCase;

class CourseFeedbackControllerTest extends TestCase
{
    use IntegrationTestTrait;

    private const LEARNER_ID = '60000000-0000-4000-8000-000000000001';
    private const OTHER_ID = '60000000-0000-4000-8000-000000000002';
    private const ADMIN_ID = '60000000-0000-4000-8000-000000000003';

    protected array $fixtures = [
        'app.Users',
        'app.CourseCategories',
        'app.Courses',
        'app.Enrolments',
        'app.Certificates',
        'app.CourseReviews',
    ];

    protected function setUp(): void
    {
        parent::setUp();

        $db = ConnectionManager::get('test');
        foreach (
            [
                [self::LEARNER_ID, 'Margaret', 'learner'],
                [self::OTHER_ID, 'Other', 'learner'],
                [self::ADMIN_ID, 'Peter', 'admin'],
            ] as [$id, $name, $role]
        ) {
            $db->insert('users', [
                'id' => $id,
                'first_name' => $name,
                'last_name' => 'Learner',
                'email' => strtolower($name) . '@example.com',
                'password' => 'not-used-in-this-test',
                'role' => $role,
                'created' => '2026-09-01 00:00:00',
                'modified' => '2026-09-01 00:00:00',
            ]);
        }

        $db->insert('course_categories', [
            'id' => 1,
            'name' => 'Money foundations',
            'slug' => 'money-foundations',
            'display_order' => 1,
            'is_active' => true,
            'created' => '2026-09-01 00:00:00',
            'modified' => '2026-09-01 00:00:00',
        ]);
        $db->insert('courses', [
            'id' => 1,
            'category_id' => 1,
            'title' => 'Smart Saving',
            'slug' => 'smart-saving',
            'short_description' => 'Learn saving habits.',
            'difficulty' => 'beginner',
            'is_free' => true,
            'status' => 'published',
            'display_order' => 1,
            'created' => '2026-09-01 00:00:00',
            'modified' => '2026-09-01 00:00:00',
        ]);
        $db->insert('enrolments', [
            'id' => 1,
            'user_id' => self::LEARNER_ID,
            'course_id' => 1,
            'status' => 'completed',
            'enrolled_at' => '2026-09-01 00:00:00',
            'completed_at' => '2026-09-02 00:00:00',
            'created' => '2026-09-01 00:00:00',
            'modified' => '2026-09-02 00:00:00',
        ]);
        $db->insert('enrolments', [
            'id' => 2,
            'user_id' => self::OTHER_ID,
            'course_id' => 1,
            'status' => 'in_progress',
            'enrolled_at' => '2026-09-01 00:00:00',
            'created' => '2026-09-01 00:00:00',
            'modified' => '2026-09-01 00:00:00',
        ]);
    }

    public function testOnlyCompletedLearnerCanOpenForm(): void
    {
        $this->loginAs(self::LEARNER_ID);
        $this->get('/courses/smart-saving/feedback');
        $this->assertResponseOk();
        $this->assertResponseContains('Feedback for Smart Saving');
        $this->assertResponseNotContains('View certificate');

        $this->loginAs(self::OTHER_ID);
        $this->get('/courses/smart-saving/feedback');
        $this->assertRedirect('/dashboard#feedback-given');

        $this->loginAs(self::ADMIN_ID, 'admin');
        $this->get('/courses/smart-saving/feedback');
        $this->assertResponseCode(403);
    }

    public function testFeedbackFormLinksToOwnedActiveCertificate(): void
    {
        $db = ConnectionManager::get('test');
        $db->insert('certificates', [
            'id' => 1,
            'enrolment_id' => 1,
            'certificate_code' => 'PBP-FEEDBACK-0001',
            'issued_at' => '2026-09-02 00:00:00',
            'created' => '2026-09-02 00:00:00',
            'modified' => '2026-09-02 00:00:00',
        ]);
        $this->loginAs(self::LEARNER_ID);

        $this->get('/courses/smart-saving/feedback');

        $this->assertResponseOk();
        $this->assertResponseContains('View certificate');
        $this->assertResponseContains('href="/certificates/1"');
    }

    public function testFeedbackFormOmitsRevokedCertificate(): void
    {
        $db = ConnectionManager::get('test');
        $db->insert('certificates', [
            'id' => 1,
            'enrolment_id' => 1,
            'certificate_code' => 'PBP-FEEDBACK-0001',
            'issued_at' => '2026-09-02 00:00:00',
            'revoked_at' => '2026-09-03 00:00:00',
            'created' => '2026-09-02 00:00:00',
            'modified' => '2026-09-03 00:00:00',
        ]);
        $this->loginAs(self::LEARNER_ID);

        $this->get('/courses/smart-saving/feedback');

        $this->assertResponseOk();
        $this->assertResponseNotContains('View certificate');
    }

    public function testGuestIsRedirectedToLogin(): void
    {
        $this->get('/courses/smart-saving/feedback');
        $this->assertRedirectContains('/auth/login');
    }

    public function testFeedbackPageListsOnlyCompletedCoursesAndSubmissionStatus(): void
    {
        $this->loginAs(self::LEARNER_ID);
        $this->get('/feedback');
        $this->assertResponseOk();
        $this->assertResponseContains('We appreciate your feedback.');
        $this->assertResponseContains('Feedback not submitted');
        $this->assertResponseContains('Submit feedback');
        $this->assertResponseContains('href="/courses/smart-saving/feedback"');
        $this->assertResponseContains('Explore courses');
        $this->assertResponseContains('href="/courses"');

        $this->loginAs(self::OTHER_ID);
        $this->get('/feedback');
        $this->assertResponseOk();
        $this->assertResponseContains('No completed courses yet');
        $this->assertResponseNotContains('href="/courses/smart-saving/feedback"');
    }

    public function testIncompleteLearnerCannotSubmit(): void
    {
        $this->loginAs(self::OTHER_ID);
        $this->enableCsrfToken();
        $this->post('/courses/smart-saving/feedback', ['rating' => '5']);
        $this->assertRedirect('/dashboard#feedback-given');
        $this->assertSame(0, $this->getTableLocator()->get('CourseReviews')->find()->count());
    }

    public function testUnknownCourseRedirectsToFeedbackSection(): void
    {
        $this->loginAs(self::LEARNER_ID);
        $this->get('/courses/not-a-course/feedback');
        $this->assertRedirect('/dashboard#feedback-given');
    }

    public function testLearnerCanSubmitAndEditOnlyTheirOwnFeedback(): void
    {
        $this->loginAs(self::LEARNER_ID);
        $this->enableCsrfToken();
        $this->post('/courses/smart-saving/feedback', [
            'rating' => '4',
            'review_text' => 'Helpful lessons.',
            'user_id' => self::OTHER_ID,
            'course_id' => 999,
            'status' => 'published',
        ]);
        $this->assertRedirect('/feedback');

        $reviews = $this->getTableLocator()->get('CourseReviews');
        $review = $reviews->find()->firstOrFail();
        $this->assertSame(self::LEARNER_ID, $review->user_id);
        $this->assertSame(1, $review->course_id);
        $this->assertSame(4, $review->rating);
        $this->assertSame('pending', $review->status);
        $this->assertSame('Helpful lessons.', $review->review_text);
        $this->assertNotNull($review->created);
        $this->get('/feedback');
        $this->assertResponseOk();
        $this->assertResponseContains('Feedback submitted');
        $this->assertResponseContains('Helpful lessons.');

        $this->post('/courses/smart-saving/feedback', [
            'rating' => '5',
            'review_text' => 'Even more useful on a second look.',
        ]);
        $this->assertRedirect('/feedback');
        $this->assertSame(1, $reviews->find()->count());
        $updated = $reviews->get($review->id);
        $this->assertSame(5, $updated->rating);
        $this->assertSame('Even more useful on a second look.', $updated->review_text);
    }

    public function testInvalidRatingDoesNotSave(): void
    {
        $this->loginAs(self::LEARNER_ID);
        $this->enableCsrfToken();
        $this->post('/courses/smart-saving/feedback', [
            'rating' => '6',
            'review_text' => 'Too many stars.',
        ]);
        $this->assertResponseOk();
        $this->assertResponseContains('Choose a rating from 1 to 5 stars.');
        $this->assertSame(0, $this->getTableLocator()->get('CourseReviews')->find()->count());
    }

    public function testLearnerCanDeleteOwnFeedback(): void
    {
        $reviews = $this->getTableLocator()->get('CourseReviews');
        $reviews->saveOrFail($reviews->newEntity([
            'user_id' => self::LEARNER_ID,
            'course_id' => 1,
            'rating' => 4,
            'review_text' => 'Helpful.',
            'status' => 'pending',
        ]));

        $this->loginAs(self::LEARNER_ID);
        $this->get('/courses/smart-saving/feedback');
        $this->assertResponseContains('Delete feedback');

        $this->enableCsrfToken();
        $this->post('/courses/smart-saving/feedback/delete');
        $this->assertRedirect('/dashboard#feedback-given');
        $this->assertSame(0, $reviews->find()->count());
    }

    public function testLearnerCannotDeleteAnotherLearnersFeedback(): void
    {
        $reviews = $this->getTableLocator()->get('CourseReviews');
        $reviews->saveOrFail($reviews->newEntity([
            'user_id' => self::OTHER_ID,
            'course_id' => 1,
            'rating' => 3,
            'status' => 'pending',
        ]));

        $this->loginAs(self::LEARNER_ID);
        $this->enableCsrfToken();
        $this->post('/courses/smart-saving/feedback/delete');
        $this->assertRedirect('/dashboard#feedback-given');
        $this->assertSame(1, $reviews->find()->count());
    }

    public function testDeleteFeedbackRejectsGetRequests(): void
    {
        $this->loginAs(self::LEARNER_ID);
        $this->get('/courses/smart-saving/feedback/delete');
        $this->assertResponseCode(405);
    }

    private function loginAs(string $id, string $role = 'learner'): void
    {
        $this->session(['Auth' => [
            'id' => $id,
            'first_name' => $role === 'admin' ? 'Peter' : 'Margaret',
            'last_name' => 'Learner',
            'email' => 'margaret@example.com',
            'role' => $role,
        ]]);
    }
}
