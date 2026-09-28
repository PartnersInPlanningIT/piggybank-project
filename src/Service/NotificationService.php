<?php
declare(strict_types=1);

namespace App\Service;

use App\Model\Entity\User;
use Cake\I18n\DateTime;
use Cake\ORM\Locator\LocatorAwareTrait;
use Cake\Utility\Text;
use InvalidArgumentException;

class NotificationService
{
    use LocatorAwareTrait;

    /** Resolve and freeze recipients before the administrator confirms delivery. */
    public function preview(array $data, string $senderId): array
    {
        $title = is_string($data['title'] ?? null) ? trim($data['title']) : '';
        $body = is_string($data['body'] ?? null) ? trim($data['body']) : '';
        $audience = is_string($data['audience'] ?? null) ? $data['audience'] : '';
        if ($title === '' || mb_strlen($title) > 180 || $body === '' || mb_strlen($body) > 10000) {
            throw new InvalidArgumentException(
                'Enter a title (up to 180 characters) and message (up to 10,000 characters).',
            );
        }
        $query = $this->fetchTable('Users')->find()
            ->select(['Users.id', 'Users.first_name', 'Users.last_name', 'Users.email'])
            ->where(['Users.role' => User::ROLE_LEARNER]);
        $label = 'All learners';
        if ($audience === 'course') {
            $course = $this->fetchTable('Courses')->find()
                ->where(['id' => (int)($data['audience_course_id'] ?? 0)])->first();
            if (!$course) {
                throw new InvalidArgumentException('Choose a course for the recipient group.');
            }
            $query->innerJoinWith('Enrolments', function ($q) use ($course) {
                return $q->where(['Enrolments.course_id' => $course->id, 'Enrolments.status !=' => 'withdrawn']);
            })->distinct(['Users.id']);
            $label = 'Course: ' . $course->title;
        } elseif ($audience === 'selected') {
            $ids = array_values(array_unique(array_filter((array)($data['learner_ids'] ?? []), 'is_string')));
            if (!$ids) {
                throw new InvalidArgumentException('Select at least one learner.');
            }
            $query->where(['Users.id IN' => $ids]);
            $label = 'Selected learners';
        } elseif ($audience !== 'all') {
            throw new InvalidArgumentException('Choose a valid recipient group.');
        }
        $learners = $query->orderBy(['Users.first_name' => 'ASC', 'Users.last_name' => 'ASC'])->all()->toList();
        if (!$learners) {
            throw new InvalidArgumentException('There are no learners in this recipient group.');
        }
        if ($audience === 'selected' && count($learners) !== count($ids)) {
            throw new InvalidArgumentException(
                'One or more selected learners are no longer available. Please select again.',
            );
        }
        $courseId = null;
        if (!empty($data['course_id'])) {
            $linkedCourse = $this->fetchTable('Courses')->find()
                ->where(['id' => (int)$data['course_id'], 'status' => 'published'])->first();
            if (!$linkedCourse) {
                throw new InvalidArgumentException('Choose a published course for the optional course link.');
            }
            $courseId = $linkedCourse->id;
        }

        return [
            'id' => Text::uuid(), 'sender_id' => $senderId,
            'title' => $title, 'body' => $body, 'audience' => $audience,
            'audience_label' => mb_substr($label, 0, 255), 'course_id' => $courseId,
            'course_title' => $linkedCourse->title ?? null,
            'form' => $data,
            'recipient_count' => count($learners),
            'recipients' => array_map(static fn($user) => [
                'id' => $user->id,
                'label' => $user->first_name . ' ' . $user->last_name . ' (' . $user->email . ')',
            ], $learners),
        ];
    }

    /** The preview UUID makes a retried submission idempotent. */
    public function send(array $draft): void
    {
        $notifications = $this->fetchTable('Notifications');
        $notifications->getConnection()->transactional(function () use ($notifications, $draft): void {
            if ($notifications->exists(['id' => $draft['id']])) {
                return;
            }
            $ids = array_column($draft['recipients'], 'id');
            $users = $this->fetchTable('Users')->find()->where(['id IN' => $ids, 'role' => 'learner'])
                ->all()->indexBy('id')->toArray();
            if (count($users) !== count($ids)) {
                throw new InvalidArgumentException(
                    'The recipient list has changed. Please return to compose and preview again.',
                );
            }
            if (
                empty($draft['event_key']) &&
                !(new NotificationRateLimiter())->take('sender:' . $draft['sender_id'], 5, 60)
            ) {
                throw new InvalidArgumentException('Sending limit reached. Please wait a minute before sending again.');
            }
            $data = array_intersect_key($draft, array_flip([
                'id', 'sender_id', 'title', 'body', 'audience', 'audience_label', 'course_id', 'recipient_count',
                'kind', 'event_key',
            ]));
            $data['created'] = new DateTime();
            $notifications->saveOrFail($notifications->newEntity($data));
            $recipients = $this->fetchTable('NotificationRecipients');
            foreach ($draft['recipients'] as $recipient) {
                $user = $users[$recipient['id']];
                $recipients->saveOrFail($recipients->newEntity([
                    'notification_id' => $draft['id'], 'user_id' => $recipient['id'],
                    'email_status' => $user->notification_emails ? 'pending' : 'skipped',
                ]));
            }
        });
    }

    /** Store automatic events in the same transaction as the originating change. */
    public function event(
        string $key,
        string $kind,
        array $userIds,
        string $title,
        string $body,
        ?int $courseId = null,
    ): void {
        if (!$userIds || $this->fetchTable('Notifications')->exists(['event_key' => $key])) {
            return;
        }
        $users = $this->fetchTable('Users')->find()->select(['id'])
            ->where(['id IN' => array_unique($userIds), 'role' => 'learner'])->all();
        if ($users->isEmpty()) {
            return;
        }
        $this->send([
            'id' => Text::uuid(), 'sender_id' => null, 'title' => $title, 'body' => $body,
            'audience' => 'selected', 'audience_label' => 'Automatic learning update',
            'course_id' => $courseId, 'recipient_count' => count($users), 'kind' => $kind, 'event_key' => $key,
            'recipients' => array_map(static fn($user) => ['id' => $user->id], $users->toList()),
        ]);
    }

    /** Coalesce repeated course edits to one alert per course per hour. */
    public function courseUpdated(int $courseId): void
    {
        $course = $this->fetchTable('Courses')->get($courseId);
        if ($course->status !== 'published') {
            return;
        }
        $ids = $this->fetchTable('Enrolments')->find()->select(['user_id'])
            ->where(['course_id' => $courseId, 'status !=' => 'withdrawn', 'user_id IS NOT' => null])
            ->all()->extract('user_id')->toList();
        if (!$ids || !(new NotificationRateLimiter())->take('course:' . $courseId, 1, 3600)) {
            return;
        }
        $this->event(
            'course:' . $courseId . ':' . intdiv(time(), 3600),
            'course_update',
            $ids,
            'Your course has been updated',
            'New or updated content is available in ' . $course->title . '.',
            $courseId,
        );
    }
}
