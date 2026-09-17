<?php
declare(strict_types=1);

namespace App\Test\TestCase\Controller;

use App\Service\NotificationService;
use Cake\Datasource\ConnectionManager;
use Cake\TestSuite\IntegrationTestTrait;
use Cake\TestSuite\TestCase;
use InvalidArgumentException;

class NotificationsControllerTest extends TestCase
{
    use IntegrationTestTrait;

    private const ADMIN = '70000000-0000-4000-8000-000000000001';
    private const LEARNER = '70000000-0000-4000-8000-000000000002';
    private const OTHER = '70000000-0000-4000-8000-000000000003';

    protected array $fixtures = [
        'app.Users', 'app.CourseCategories', 'app.Courses', 'app.Enrolments',
        'app.Notifications', 'app.NotificationRecipients',
    ];

    protected function setUp(): void
    {
        parent::setUp();
        $db = ConnectionManager::get('test');
        foreach ([[self::ADMIN, 'admin', 'Admin'], [self::LEARNER, 'learner', 'Margaret'], [self::OTHER, 'learner', 'Other']] as [$id, $role, $name]) {
            $db->insert('users', ['id' => $id, 'role' => $role, 'first_name' => $name,
                'last_name' => 'Test', 'email' => strtolower($name) . '@example.com', 'password' => 'unused']);
        }
        $db->insert('course_categories', ['id' => 1, 'name' => 'Money', 'slug' => 'money']);
        $db->insert('courses', ['id' => 1, 'category_id' => 1, 'title' => 'Money basics', 'slug' => 'money-basics', 'status' => 'published', 'short_description' => 'Money skills']);
        $db->insert('enrolments', ['id' => 1, 'user_id' => self::LEARNER, 'course_id' => 1, 'status' => 'not_started']);
        $db->insert('enrolments', ['id' => 2, 'user_id' => self::OTHER, 'course_id' => 1, 'status' => 'withdrawn']);
        foreach (['users', 'course_categories', 'courses', 'enrolments'] as $table) {
            $db->update($table, ['created' => '2026-09-14 00:00:00', 'modified' => '2026-09-14 00:00:00'], []);
        }
        $db->update('enrolments', ['enrolled_at' => '2026-09-14 00:00:00'], []);
    }

    private function login(string $id, string $role = 'learner'): void
    {
        $this->session(['Auth' => ['id' => $id, 'role' => $role, 'first_name' => 'Test', 'last_name' => 'User', 'email' => 'test@example.com']]);
    }

    private function draft(array $overrides = []): array
    {
        return (new NotificationService())->preview($overrides + ['title' => 'New content', 'body' => 'Your learning update.', 'audience' => 'all'], self::ADMIN);
    }

    private function send(array $overrides = []): array
    {
        $draft = $this->draft($overrides);
        (new NotificationService())->send($draft);

        return $draft;
    }

    public function testRecipientScopesAndIdempotentSend(): void
    {
        $this->assertSame(2, $this->draft()['recipient_count']);
        $course = $this->draft(['audience' => 'course', 'audience_course_id' => 1]);
        $this->assertSame([self::LEARNER], array_column($course['recipients'], 'id'));
        $draft = $this->send(['audience' => 'selected', 'learner_ids' => [self::OTHER, self::OTHER]]);
        (new NotificationService())->send($draft);
        $this->assertSame(1, $this->getTableLocator()->get('Notifications')->find()->count());
        $recipients = $this->getTableLocator()->get('NotificationRecipients');
        $this->assertSame(1, $recipients->find()->count());
        $this->assertSame(self::OTHER, $recipients->find()->firstOrFail()->user_id);
    }

    public function testCannotSelectAdminAsLearner(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->draft(['audience' => 'selected', 'learner_ids' => [self::LEARNER, self::ADMIN]]);
    }

    public function testEmptyMessageRejected(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->draft(['body' => '   ']);
    }

    public function testLearnerCannotAccessAdminSend(): void
    {
        $this->login(self::LEARNER);
        $this->enableCsrfToken();
        $this->post('/admin/notifications/send');
        $this->assertRedirect('/dashboard');
    }

    public function testGuestMustLogIn(): void
    {
        $this->get('/notifications');
        $this->assertRedirectContains('/auth/login');
    }

    public function testAdminCannotAccessLearnerNotifications(): void
    {
        $this->login(self::ADMIN, 'admin');
        $this->get('/notifications');
        $this->assertResponseCode(403);
    }

    public function testAdminPreviewThenSendAndHistory(): void
    {
        $this->login(self::ADMIN, 'admin');
        $this->get('/admin/notifications');
        $this->assertResponseOk();
        $this->assertResponseContains('Search by name or email');
        $this->enableCsrfToken();
        $this->post('/admin/notifications', ['title' => 'Hello learners', 'body' => 'A new update', 'audience' => 'all']);
        $this->assertRedirect('/admin/notifications/preview');
        $this->assertSame(0, $this->getTableLocator()->get('Notifications')->find()->count());
        $draft = $_SESSION['NotificationDraft'];
        $this->session(['NotificationDraft' => $draft]);
        $this->get('/admin/notifications/preview');
        $this->assertResponseOk();
        $this->assertResponseContains('Send to 2 learners');
        $this->enableCsrfToken();
        $this->post('/admin/notifications/send', ['draft_id' => $draft['id']]);
        $this->assertRedirect('/admin/notifications');
        $this->assertSame(2, $this->getTableLocator()->get('NotificationRecipients')->find()->count());
        $this->get('/admin/notifications/view/' . $draft['id']);
        $this->assertResponseOk();
        $this->assertResponseContains('Hello learners');
        $this->assertResponseContains('margaret@example.com');
    }

    public function testMismatchedPreviewCannotSend(): void
    {
        $this->login(self::ADMIN, 'admin');
        $this->session(['NotificationDraft' => $this->draft()]);
        $this->enableCsrfToken();
        $this->post('/admin/notifications/send', ['draft_id' => 'wrong-preview']);
        $this->assertResponseCode(400);
        $this->assertSame(0, $this->getTableLocator()->get('Notifications')->find()->count());
    }

    public function testLearnerListEscapesContentAndViewMarksRead(): void
    {
        $this->send(['title' => '<script>alert(1)</script>', 'course_id' => 1]);
        $this->login(self::LEARNER);
        $this->get('/notifications');
        $this->assertResponseOk();
        $this->assertResponseContains('&lt;script&gt;alert(1)&lt;/script&gt;');
        $this->assertResponseContains('Notifications, 1 unread');
        $recipients = $this->getTableLocator()->get('NotificationRecipients');
        $own = $recipients->find()->where(['user_id' => self::LEARNER])->firstOrFail();
        $this->get('/notifications/view/' . $own->id);
        $this->assertResponseOk();
        $this->assertResponseContains('View course');
        $this->assertResponseContains('Notifications, 0 unread');
        $this->assertNotNull($recipients->get($own->id)->read_at);
        $this->get('/notifications?filter=unread');
        $this->assertResponseContains('You have no unread notifications.');
        $this->enableCsrfToken();
        $this->post('/notifications/mark/' . $own->id, ['state' => 'unread']);
        $this->assertRedirect('/notifications');
        $this->assertNull($recipients->get($own->id)->read_at);
    }

    public function testCannotReadOrChangeAnotherLearnersNotification(): void
    {
        $this->send(['audience' => 'selected', 'learner_ids' => [self::OTHER]]);
        $recipient = $this->getTableLocator()->get('NotificationRecipients')->find()->firstOrFail();
        $this->login(self::LEARNER);
        $this->get('/notifications/view/' . $recipient->id);
        $this->assertResponseCode(404);
        $this->enableCsrfToken();
        $this->post('/notifications/mark/' . $recipient->id, ['state' => 'read']);
        $this->assertResponseCode(404);
        $this->assertNull($this->getTableLocator()->get('NotificationRecipients')->get($recipient->id)->read_at);
    }

    public function testMarkAllAffectsOnlyCurrentLearnerAndRequiresPost(): void
    {
        $this->send();
        $this->login(self::LEARNER);
        $this->get('/notifications/mark-all');
        $this->assertResponseCode(405);
        $this->enableCsrfToken();
        $this->post('/notifications/mark-all');
        $this->assertRedirect('/notifications');
        $table = $this->getTableLocator()->get('NotificationRecipients');
        $this->assertNotNull($table->find()->where(['user_id' => self::LEARNER])->firstOrFail()->read_at);
        $this->assertNull($table->find()->where(['user_id' => self::OTHER])->firstOrFail()->read_at);
    }
}
