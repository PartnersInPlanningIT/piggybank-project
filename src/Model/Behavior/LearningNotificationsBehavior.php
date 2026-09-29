<?php
declare(strict_types=1);

namespace App\Model\Behavior;

use App\Service\NotificationService;
use Cake\Datasource\EntityInterface;
use Cake\Event\EventInterface;
use Cake\ORM\Behavior;
use Cake\ORM\Locator\LocatorAwareTrait;

/** In-app messages and email outbox rows commit or roll back with the business event. */
class LearningNotificationsBehavior extends Behavior
{
    use LocatorAwareTrait;

    /** Record relevant changes before the source transaction commits. */
    public function afterSave(EventInterface $event, EntityInterface $entity): void
    {
        $service = new NotificationService();
        switch ($this->table()->getAlias()) {
            case 'Certificates':
                if ($entity->isNew()) {
                    $enrolment = $this->fetchTable('Enrolments')->get($entity->enrolment_id);
                    $service->event(
                        'certificate:' . $entity->id,
                        'certificate',
                        array_filter([$enrolment->user_id]),
                        'Your certificate is ready',
                        'Congratulations on completing your course. ' .
                        'Your certificate is available from your learning dashboard.',
                        (int)$enrolment->course_id,
                    );
                }
                break;
            case 'Enquiries':
                if ($entity->isDirty('reply_message') && $entity->reply_message && $entity->user_id) {
                    $service->event(
                        'enquiry:' . $entity->id . ':' . hash('sha256', $entity->reply_message),
                        'enquiry_reply',
                        [$entity->user_id],
                        'Your enquiry has a reply',
                        $entity->reply_message,
                    );
                }
                break;
            case 'CourseReviews':
                if ($entity->isDirty('admin_reply') && $entity->admin_reply && $entity->user_id) {
                    $service->event(
                        'feedback:' . $entity->id . ':' . hash('sha256', $entity->admin_reply),
                        'feedback_reply',
                        [$entity->user_id],
                        'Your feedback has a reply',
                        $entity->admin_reply,
                        (int)$entity->course_id,
                    );
                }
                break;
            case 'Courses':
                if (array_diff($entity->getDirty(), ['modified']) !== []) {
                    $service->courseUpdated((int)$entity->id);
                }
                break;
            case 'Lessons':
                $service->courseUpdated((int)$entity->course_id);
                break;
            case 'LessonBlocks':
                $lesson = $this->fetchTable('Lessons')->get($entity->lesson_id);
                $service->courseUpdated((int)$lesson->course_id);
                break;
        }
    }
}
