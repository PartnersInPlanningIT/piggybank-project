<?php
declare(strict_types=1);

namespace App\Test\TestCase\Controller\Admin;

use Cake\Datasource\ConnectionManager;
use Cake\TestSuite\IntegrationTestTrait;
use Cake\TestSuite\TestCase;

class FeedbackControllerTest extends TestCase
{
    use IntegrationTestTrait;

    private const ADMIN_ID = '70000000-0000-4000-8000-000000000001';
    private const LEARNER_ID = '70000000-0000-4000-8000-000000000002';

    protected array $fixtures = [
        'app.Users',
        'app.CourseCategories',
        'app.Courses',
        'app.CourseReviews',
    ];

    protected function setUp(): void
    {
        parent::setUp();

        $db = ConnectionManager::get('test');
        foreach ([
            [self::ADMIN_ID, 'Peter', 'admin'],
            [self::LEARNER_ID, 'Margaret', 'learner'],
        ] as [$id, $name, $role]) {
            $db->insert('users', [
                'id' => $id,
                'first_name' => $name,
                'last_name' => 'Tester',
                'email' => strtolower($name) . '@example.com',
                'password' => 'unused',
                'role' => $role,
                'created' => '2026-09-01 00:00:00',
                'modified' => '2026-09-01 00:00:00',
            ]);
        }
        $db->insert('course_categories', [
            'id' => 1,
            'name' => 'Money',
            'slug' => 'money',
            'display_order' => 1,
            'is_active' => true,
            'created' => '2026-09-01 00:00:00',
            'modified' => '2026-09-01 00:00:00',
        ]);
        foreach ([[1, 'Smart Saving'], [2, 'Money Basics']] as [$id, $title]) {
            $db->insert('courses', [
                'id' => $id,
                'category_id' => 1,
                'title' => $title,
                'slug' => strtolower(str_replace(' ', '-', $title)),
                'short_description' => 'Test course.',
                'difficulty' => 'beginner',
                'is_free' => true,
                'status' => 'published',
                'display_order' => $id,
                'created' => '2026-09-01 00:00:00',
                'modified' => '2026-09-01 00:00:00',
            ]);
        }
        foreach ([[1, 5, 'Very useful'], [2, 2, 'Needs work']] as [$courseId, $rating, $comment]) {
            $db->insert('course_reviews', [
                'user_id' => self::LEARNER_ID,
                'course_id' => $courseId,
                'rating' => $rating,
                'review_text' => $comment,
                'status' => 'pending',
                'created' => '2026-09-10 00:00:00',
                'modified' => '2026-09-10 00:00:00',
            ]);
        }
    }

    public function testOnlyAdminsCanViewFeedback(): void
    {
        $this->get('/admin/feedback');
        $this->assertRedirectContains('/auth/login');

        $this->loginAs(self::LEARNER_ID, 'learner');
        $this->get('/admin/feedback');
        $this->assertRedirect('/dashboard');

        $this->loginAs(self::ADMIN_ID, 'admin');
        $this->get('/admin/feedback');
        $this->assertResponseOk();
        $this->assertCount(2, $this->viewVariable('feedback'));
        $this->assertResponseContains('href="/admin/feedback"');
        $this->assertResponseContains('Margaret Tester');
        $this->assertResponseContains('Submitted 10 Sep 2026');
        $this->assertResponseContains('id="feedback-course-filter"');
        $this->assertResponseContains('id="feedback-rating-filter"');
    }

    public function testCourseAndRatingFiltersCanBeCombined(): void
    {
        $this->loginAs(self::ADMIN_ID, 'admin');
        $this->get('/admin/feedback?course=1&rating=5');
        $this->assertResponseOk();
        $this->assertCount(1, $this->viewVariable('feedback'));
        $this->assertResponseContains('Very useful');
        $this->assertResponseNotContains('Needs work');

        $this->get('/admin/feedback?course=1&rating=2');
        $this->assertResponseOk();
        $this->assertSame([], $this->viewVariable('feedback'));
        $this->assertResponseContains('No feedback matches these filters');

        $this->get('/admin/feedback?course=2');
        $this->assertResponseOk();
        $this->assertResponseContains('Needs work');
        $this->assertResponseNotContains('Very useful');

        $this->get('/admin/feedback?rating=5');
        $this->assertResponseOk();
        $this->assertResponseContains('Very useful');
        $this->assertResponseNotContains('Needs work');
    }

    public function testInvalidFiltersAreIgnored(): void
    {
        $this->loginAs(self::ADMIN_ID, 'admin');
        $this->get('/admin/feedback?course=invalid&rating=9');
        $this->assertResponseOk();
        $this->assertCount(2, $this->viewVariable('feedback'));
    }

    public function testEmptyStatesDescribeNoFeedbackAndNoCourseFeedback(): void
    {
        $this->loginAs(self::ADMIN_ID, 'admin');
        $this->get('/admin/feedback?course=999');
        $this->assertResponseOk();
        $this->assertResponseContains('No feedback matches these filters');

        ConnectionManager::get('test')->delete('course_reviews', ['course_id' => 2]);
        $this->get('/admin/feedback?course=2');
        $this->assertResponseOk();
        $this->assertResponseContains('No feedback for Money Basics');

        ConnectionManager::get('test')->delete('course_reviews', ['course_id' => 1]);
        $this->get('/admin/feedback');
        $this->assertResponseOk();
        $this->assertResponseContains('No feedback yet');
    }

    public function testCommentsAreEscapedAndEmptyCommentsAreExplained(): void
    {
        $db = ConnectionManager::get('test');
        $db->update('course_reviews', [
            'review_text' => '<script>alert(1)</script>',
        ], ['course_id' => 1]);
        $db->update('course_reviews', [
            'review_text' => null,
        ], ['course_id' => 2]);

        $this->loginAs(self::ADMIN_ID, 'admin');
        $this->get('/admin/feedback');
        $this->assertResponseOk();
        $this->assertResponseContains('&lt;script&gt;alert(1)&lt;/script&gt;');
        $this->assertResponseNotContains('<script>alert(1)</script>');
        $this->assertResponseContains('No written comment provided.');
    }

    private function loginAs(string $id, string $role): void
    {
        $this->session(['Auth' => [
            'id' => $id,
            'first_name' => $role === 'admin' ? 'Peter' : 'Margaret',
            'last_name' => 'Tester',
            'email' => $role . '@example.com',
            'role' => $role,
        ]]);
    }
}
