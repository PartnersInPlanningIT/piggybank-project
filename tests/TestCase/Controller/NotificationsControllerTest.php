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
    use \Cake\TestSuite\EmailTrait;

    private const ADMIN = '70000000-0000-4000-8000-000000000001';
    private const LEARNER = '70000000-0000-4000-8000-000000000002';
    private const OTHER = '70000000-0000-4000-8000-000000000003';

    protected array $fixtures = [
        'app.Users', 'app.CourseCategories', 'app.Courses', 'app.Enrolments',
        'app.Notifications', 'app.NotificationRecipients', 'app.NotificationRateLimits',
        'app.CourseReviews', 'app.Certificates', 'app.Enquiries',
        'app.Lessons', 'app.LessonProgress', 'app.Quizzes', 'app.QuizAttempts',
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

    public function testComposeDoesNotEmbedTheLearnerDirectory(): void
    {
        $this->login(self::ADMIN, 'admin');
        $this->get('/admin/notifications');
        $this->assertResponseOk();
        $this->assertResponseNotContains('margaret@example.com');
        $this->assertResponseNotContains('other@example.com');
        $this->assertResponseContains('Type at least 2 characters');
        $this->assertSame([], $this->viewVariable('learners'));
    }

    public function testLearnerSearchMatchesNameAndEmailWithoutReturningAdmins(): void
    {
        $this->login(self::ADMIN, 'admin');
        foreach (['MARGARET Test', 'margaret@example.com'] as $query) {
            $this->get('/admin/notifications/learners?q=' . urlencode($query));
            $this->assertResponseOk();
            $this->assertContentType('application/json');
            $data = json_decode((string)$this->_response->getBody(), true);
            $this->assertSame([self::LEARNER], array_column($data['learners'], 'id'));
            $this->assertFalse($data['has_more']);
            $this->assertArrayNotHasKey('password', $data['learners'][0]);
        }
        foreach (['', 'a', 'admin', '%%', '__', 'not-a-real-name', str_repeat('a', 101)] as $query) {
            $this->get('/admin/notifications/learners?q=' . urlencode($query));
            $this->assertResponseOk();
            $this->assertSame([], json_decode((string)$this->_response->getBody(), true)['learners']);
        }
    }

    public function testLearnerSearchLimitsResultsAndIndicatesMoreMatches(): void
    {
        $db = ConnectionManager::get('test');
        for ($index = 1; $index <= 22; $index++) {
            $db->insert('users', [
                'id' => sprintf('71000000-0000-4000-8000-%012d', $index), 'role' => 'learner',
                'first_name' => 'Searchable', 'last_name' => (string)$index,
                'email' => 'search' . $index . '@example.com', 'password' => 'unused',
                'created' => '2026-09-01 00:00:00', 'modified' => '2026-09-01 00:00:00',
            ]);
        }
        $this->login(self::ADMIN, 'admin');
        $this->get('/admin/notifications/learners?q=Searchable');
        $this->assertResponseOk();
        $data = json_decode((string)$this->_response->getBody(), true);
        $this->assertCount(20, $data['learners']);
        $this->assertTrue($data['has_more']);
    }

    public function testLearnerSearchRequiresAdminAndGet(): void
    {
        $this->get('/admin/notifications/learners?q=Margaret');
        $this->assertRedirectContains('/auth/login');
        $this->login(self::LEARNER);
        $this->get('/admin/notifications/learners?q=Margaret');
        $this->assertRedirect('/dashboard');
        $this->assertResponseNotContains('margaret@example.com');
        $this->login(self::ADMIN, 'admin');
        $this->enableCsrfToken();
        $this->post('/admin/notifications/learners', ['q' => 'Margaret']);
        $this->assertResponseCode(405);
    }

    public function testSelectedRecipientsSurvivePreviewReturnAndValidationErrors(): void
    {
        $this->login(self::ADMIN, 'admin');
        $this->enableCsrfToken();
        $this->post('/admin/notifications', [
            'title' => 'Selected update', 'body' => 'Hello', 'audience' => 'selected',
            'learner_ids' => [self::LEARNER],
        ]);
        $this->assertRedirect('/admin/notifications/preview');
        $this->session(['NotificationDraft' => $_SESSION['NotificationDraft']]);
        $this->get('/admin/notifications');
        $this->assertResponseOk();
        $this->assertResponseContains('margaret@example.com');
        $this->assertResponseNotContains('other@example.com');
        $this->assertResponseContains('data-selected-id="' . self::LEARNER . '"');
        $this->post('/admin/notifications', [
            'title' => '', 'body' => 'Hello', 'audience' => 'selected', 'learner_ids' => [self::OTHER],
        ]);
        $this->assertResponseOk();
        $this->assertResponseContains('data-selected-id="' . self::OTHER . '"');
        $this->assertResponseNotContains('margaret@example.com');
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
        $this->enableCsrfToken();
        $this->post('/notifications/mark-all', ['state' => 'unread']);
        $this->assertRedirect('/notifications');
        $this->assertNull($table->find()->where(['user_id' => self::LEARNER])->firstOrFail()->read_at);
        $this->enableCsrfToken();
        $this->post('/notifications/mark-all', ['state' => 'invalid']);
        $this->assertResponseCode(400);
    }

    public function testCourseUpdatesExcludeWithdrawnLearnersAndCoalesce(): void
    {
        $table = $this->getTableLocator()->get('Courses');
        $course = $table->get(1);
        $course->title = 'Updated money basics';
        $table->saveOrFail($course);
        $course->title = 'Another edit';
        $table->saveOrFail($course);
        $this->assertSame(1, $this->getTableLocator()->get('Notifications')->find()->count());
        $recipients = $this->getTableLocator()->get('NotificationRecipients')->find()->all();
        $this->assertCount(1, $recipients);
        $this->assertSame(self::LEARNER, $recipients->first()->user_id);
    }

    public function testCertificateCreatesExactlyOneNotification(): void
    {
        $db = ConnectionManager::get('test');
        $this->getTableLocator()->get('Enrolments')->updateAll(['status' => 'completed', 'completed_at' => '2026-09-28 10:00:00'], ['id' => 1]);
        $db->insert('lessons', ['id' => 1, 'course_id' => 1, 'title' => 'Required lesson', 'slug' => 'required', 'status' => 'published', 'display_order' => 1]);
        $db->insert('lesson_progress', ['enrolment_id' => 1, 'course_id' => 1, 'lesson_id' => 1, 'status' => 'completed']);
        $db->insert('quizzes', ['id' => 1, 'course_id' => 1, 'title' => 'Final quiz', 'slug' => 'final', 'quiz_type' => 'course_final', 'status' => 'published', 'pass_percentage' => 80]);
        $db->insert('quiz_attempts', ['id' => 1, 'quiz_id' => 1, 'course_id' => 1, 'enrolment_id' => 1, 'attempt_number' => 1, 'quiz_title_snapshot' => 'Final quiz', 'pass_percentage_snapshot' => 80, 'status' => 'submitted', 'question_count' => 1, 'correct_count' => 1, 'possible_points' => 1, 'earned_points' => 1, 'score_percentage' => 100, 'passed' => 1, 'submitted_at' => '2026-09-28 10:00:00', 'started_at' => '2026-09-28 09:00:00', 'modified' => '2026-09-28 10:00:00']);
        $table = $this->getTableLocator()->get('Certificates');
        $table->issueForEnrolment(1, self::LEARNER);
        $table->issueForEnrolment(1, self::LEARNER);
        $notifications = $this->getTableLocator()->get('Notifications')->find()->where(['kind' => 'certificate']);
        $this->assertSame(1, $notifications->count());
    }

    public function testFeedbackReplyIsPrivateAndCannotBeSentByLearner(): void
    {
        ConnectionManager::get('test')->insert('course_reviews', [
            'id' => 1, 'user_id' => self::LEARNER, 'course_id' => 1, 'rating' => 5,
            'review_text' => 'Useful', 'status' => 'pending',
            'created' => '2026-09-28 00:00:00', 'modified' => '2026-09-28 00:00:00',
        ]);
        $this->login(self::OTHER);
        $this->enableCsrfToken();
        $this->post('/admin/feedback/reply/1', ['admin_reply' => 'Not allowed']);
        $this->assertRedirect('/dashboard');
        $this->assertSame(0, $this->getTableLocator()->get('Notifications')->find()->count());
        $this->login(self::ADMIN, 'admin');
        $this->enableCsrfToken();
        $this->post('/admin/feedback/reply/1', ['admin_reply' => 'Thanks for your feedback.']);
        $this->assertRedirect('/admin/feedback');
        $recipient = $this->getTableLocator()->get('NotificationRecipients')->find()->firstOrFail();
        $this->assertSame(self::LEARNER, $recipient->user_id);
    }

    public function testEmailPreferenceOnlyChangesOwnAccount(): void
    {
        $this->login(self::LEARNER);
        $this->enableCsrfToken();
        $this->post('/settings/notifications', ['notification_emails' => '1', 'id' => self::OTHER]);
        $this->assertRedirect('/settings#notification-preferences');
        $users = $this->getTableLocator()->get('Users');
        $this->assertTrue($users->get(self::LEARNER)->notification_emails);
        $this->assertFalse($users->get(self::OTHER)->notification_emails);
        $this->enableCsrfToken();
        $this->post('/settings/notifications', ['notification_emails' => '0']);
        $this->assertFalse($users->get(self::LEARNER)->notification_emails);
    }

    public function testEmailsAreGenericOptInAndSentOnlyOnce(): void
    {
        $this->getTableLocator()->get('Users')->updateAll(['notification_emails' => true], ['id' => self::LEARNER]);
        $this->send(['title' => 'PRIVATE TITLE', 'body' => 'PRIVATE BODY']);
        $service = new \App\Service\NotificationEmailService();
        $this->assertSame(1, $service->deliverPending());
        $this->assertSame(0, $service->deliverPending());
        $this->assertMailCount(1);
        $this->assertMailSentTo('margaret@example.com');
        $this->assertMailContains('Sign in to read it');
        $mail = \Cake\TestSuite\TestEmailTransport::getMessages()[0];
        $this->assertStringNotContainsString('PRIVATE', $mail->getBodyString());
        $this->assertStringNotContainsString('Margaret', $mail->getBodyString());
    }

    public function testOptOutCancelsQueuedEmail(): void
    {
        $users = $this->getTableLocator()->get('Users');
        $users->updateAll(['notification_emails' => true], ['id' => self::LEARNER]);
        $this->send();
        $users->updateAll(['notification_emails' => false], ['id' => self::LEARNER]);
        $this->assertSame(0, (new \App\Service\NotificationEmailService())->deliverPending());
        $this->assertMailCount(0);
    }

    public function testSendLimitRejectsSixthMessageWithoutPartialDelivery(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->send();
        }
        try {
            $this->send();
            $this->fail('The sixth message must be rejected.');
        } catch (InvalidArgumentException $exception) {
            $this->assertStringContainsString('limit reached', $exception->getMessage());
        }
        $this->assertSame(5, $this->getTableLocator()->get('Notifications')->find()->count());
        $this->assertSame(10, $this->getTableLocator()->get('NotificationRecipients')->find()->count());
    }

    public function testMarkPreservesUnreadFilter(): void
    {
        $this->send();
        $recipient = $this->getTableLocator()->get('NotificationRecipients')->find()->where(['user_id' => self::LEARNER])->firstOrFail();
        $this->login(self::LEARNER);
        $this->enableCsrfToken();
        $this->post('/notifications/mark/' . $recipient->id, ['state' => 'read', 'filter' => 'unread']);
        $this->assertRedirect('/notifications?filter=unread');
    }

    public function testEnquiryReplyUsesAccountIdAndNeverMatchesByEmail(): void
    {
        $db = ConnectionManager::get('test');
        foreach ([1 => self::LEARNER, 2 => null] as $id => $userId) {
            $db->insert('enquiries', ['id' => $id, 'user_id' => $userId, 'full_name' => 'Test',
                'email' => 'margaret@example.com', 'subject' => 'Help', 'message' => 'Question', 'status' => 'new',
                'created' => '2026-09-28 00:00:00', 'modified' => '2026-09-28 00:00:00']);
            $table = $this->getTableLocator()->get('Enquiries');
            $enquiry = $table->get($id);
            $enquiry->reply_message = 'A private reply';
            $table->saveOrFail($enquiry);
        }
        $this->assertSame(1, $this->getTableLocator()->get('Notifications')->find()->where(['kind' => 'enquiry_reply'])->count());
        $this->assertSame(self::LEARNER, $this->getTableLocator()->get('NotificationRecipients')->find()->firstOrFail()->user_id);
    }

    public function testFailedBusinessTransactionRollsBackNotification(): void
    {
        $db = ConnectionManager::get('test');
        $db->begin();
        $table = $this->getTableLocator()->get('Courses');
        $course = $table->get(1);
        $course->title = 'Not committed';
        $table->saveOrFail($course);
        $this->assertSame(1, $this->getTableLocator()->get('Notifications')->find()->count());
        $db->rollback();
        $this->assertSame(0, $this->getTableLocator()->get('Notifications')->find()->count());
        $this->assertSame(0, $this->getTableLocator()->get('NotificationRecipients')->find()->count());
    }

    public function testEmailLimitDefersRatherThanDropsRemainingAlerts(): void
    {
        $this->getTableLocator()->get('Users')->updateAll(['notification_emails' => true], ['id' => self::LEARNER]);
        $service = new NotificationService();
        for ($i = 0; $i < 6; $i++) {
            $service->event('email-limit-' . $i, 'certificate', [self::LEARNER], 'Certificate ready', 'Private content');
        }
        $mailer = new \App\Service\NotificationEmailService();
        $this->assertSame(5, $mailer->deliverPending());
        $table = $this->getTableLocator()->get('NotificationRecipients');
        $this->assertSame(1, $table->find()->where(['email_status' => 'pending'])->count());
        $this->assertSame(0, $mailer->deliverPending());
        $this->assertMailCount(5);
        $this->getTableLocator()->get('NotificationRateLimits')->updateAll(['window_start' => 0], []);
        $table->updateAll(['email_attempted_at' => null], ['email_status' => 'pending']);
        $this->assertSame(1, $mailer->deliverPending());
        $this->assertMailCount(6);
    }

    public function testChangedRecipientRoleInvalidatesPreview(): void
    {
        $draft = $this->draft();
        $this->getTableLocator()->get('Users')->updateAll(['role' => 'admin'], ['id' => self::OTHER]);
        $this->expectException(InvalidArgumentException::class);
        (new NotificationService())->send($draft);
    }
}
