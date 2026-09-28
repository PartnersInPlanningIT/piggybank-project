<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Event\EventInterface;
use Cake\Http\Exception\BadRequestException;
use Cake\Http\Exception\ForbiddenException;
use Cake\Http\Response;
use Cake\I18n\DateTime;
use Cake\ORM\Query\SelectQuery;

class NotificationsController extends AppController
{
    /** Protect all learner notification actions. */
    public function beforeFilter(EventInterface $event): void
    {
        parent::beforeFilter($event);
        if ($this->request->getAttribute('identity') !== null && !$this->hasRole('learner')) {
            throw new ForbiddenException('Notifications are only available to learners.');
        }
        $this->viewBuilder()->setLayout('learner');
        $this->set('activeLearnerNav', 'notifications');
    }

    /** Scope every read and state change to the authenticated learner. */
    private function ownedRecipients(): SelectQuery
    {
        return $this->fetchTable('NotificationRecipients')->find()
            ->where(['NotificationRecipients.user_id' => $this->request->getAttribute('identity')->getIdentifier()]);
    }

    /** Show all or unread notifications. */
    public function index(): void
    {
        $this->request->allowMethod(['get']);
        $unreadOnly = $this->request->getQuery('filter') === 'unread';
        $totalCount = $this->ownedRecipients()->count();
        $unreadCount = $this->ownedRecipients()->where(['read_at IS' => null])->count();
        $query = $this->ownedRecipients()->contain(['Notifications'])
            ->orderBy(['Notifications.created' => 'DESC', 'NotificationRecipients.id' => 'DESC']);
        if ($unreadOnly) {
            $query->where(['read_at IS' => null]);
        }
        $notifications = $this->paginate($query, ['limit' => 20]);
        $this->set(compact('notifications', 'unreadOnly', 'totalCount', 'unreadCount'));
    }

    /** Opening an owned notification marks it as read. */
    public function view(string $id): void
    {
        $this->request->allowMethod(['get']);
        $recipient = $this->ownedRecipients()->where(['NotificationRecipients.id' => $id])
            ->contain(['Notifications.Courses'])->firstOrFail();
        if ($recipient->read_at === null) {
            $recipient->read_at = new DateTime();
            $this->fetchTable('NotificationRecipients')->saveOrFail($recipient);
        }
        $this->set('notification', $recipient->notification);
        $this->set(compact('recipient'));
    }

    /** Explicitly set an owned notification to read or unread. */
    public function mark(string $id): Response
    {
        $this->request->allowMethod(['post']);
        $state = $this->request->getData('state');
        if (!in_array($state, ['read', 'unread'], true)) {
            throw new BadRequestException('Invalid notification state.');
        }
        $recipient = $this->ownedRecipients()->where(['NotificationRecipients.id' => $id])->firstOrFail();
        $recipient->read_at = $state === 'read' ? new DateTime() : null;
        $this->fetchTable('NotificationRecipients')->saveOrFail($recipient);

        $this->Flash->success($state === 'read' ? 'Notification marked as read.' : 'Notification marked as unread.');

        return $this->redirect(['action' => 'index', '?' => $this->request->getData('filter') === 'unread' ? ['filter' => 'unread'] : []]);
    }

    /** Set the read state of this learner's notifications only. */
    public function markAll(): Response
    {
        $this->request->allowMethod(['post']);
        $state = $this->request->getData('state', 'read');
        if (!in_array($state, ['read', 'unread'], true)) {
            throw new BadRequestException('Invalid notification state.');
        }
        $this->fetchTable('NotificationRecipients')->updateAll(['read_at' => $state === 'read' ? new DateTime() : null], [
            'user_id' => $this->request->getAttribute('identity')->getIdentifier(),
            $state === 'read' ? 'read_at IS' : 'read_at IS NOT' => null,
        ]);
        $this->Flash->success($state === 'read' ? 'All notifications marked as read.' : 'All notifications marked as unread.');

        return $this->redirect(['action' => 'index']);
    }
}
