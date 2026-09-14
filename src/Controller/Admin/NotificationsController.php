<?php
declare(strict_types=1);

namespace App\Controller\Admin;

use App\Service\NotificationService;
use Cake\Http\Exception\BadRequestException;
use Cake\Http\Response;
use InvalidArgumentException;

class NotificationsController extends AppController
{
    /** Compose a notification and list previously sent messages. */
    public function index(): ?Response
    {
        $this->request->allowMethod(['get', 'post']);
        $this->set('activeAdminNav', 'notifications');
        $draft = $this->request->getSession()->read('NotificationDraft');
        $formData = $this->fetchTable('Notifications')->newEntity($draft['form'] ?? [], ['validate' => false]);
        $this->set(compact('formData'));
        if ($this->request->is('post')) {
            try {
                $draft = (new NotificationService())->preview(
                    $this->request->getData(),
                    (string)$this->request->getAttribute('identity')->getIdentifier(),
                );
                $this->request->getSession()->write('NotificationDraft', $draft);

                return $this->redirect(['action' => 'preview']);
            } catch (InvalidArgumentException $exception) {
                $this->Flash->error($exception->getMessage());
            }
        }
        $courses = $this->fetchTable('Courses')->find('list')->orderBy(['title' => 'ASC'])->all();
        $linkedCourses = $this->fetchTable('Courses')->find('list')
            ->where(['status' => 'published'])->orderBy(['title' => 'ASC'])->all();
        $learners = $this->fetchTable('Users')->find()
            ->select(['id', 'first_name', 'last_name', 'email'])->where(['role' => 'learner'])
            ->orderBy(['first_name' => 'ASC', 'last_name' => 'ASC'])->all();
        $history = $this->paginate($this->fetchTable('Notifications')->find()
            ->orderBy(['created' => 'DESC', 'id' => 'DESC']), ['limit' => 20]);
        $this->set(compact('courses', 'linkedCourses', 'learners', 'history'));

        return null;
    }

    /** Review the exact message and recipient snapshot. */
    public function preview(): ?Response
    {
        $this->request->allowMethod(['get']);
        $draft = $this->request->getSession()->read('NotificationDraft');
        if (!$draft || $draft['sender_id'] !== (string)$this->request->getAttribute('identity')->getIdentifier()) {
            return $this->redirect(['action' => 'index']);
        }
        $this->set(compact('draft'));
        $this->set('activeAdminNav', 'notifications');

        return null;
    }

    /** Persist the confirmed notification and recipient records together. */
    public function send(): Response
    {
        $this->request->allowMethod(['post']);
        $session = $this->request->getSession();
        $draft = $session->read('NotificationDraft');
        if (
            !$draft || $draft['id'] !== $this->request->getData('draft_id') ||
            $draft['sender_id'] !== (string)$this->request->getAttribute('identity')->getIdentifier()
        ) {
            throw new BadRequestException('This preview has expired. Please prepare the notification again.');
        }
        (new NotificationService())->send($draft);
        $session->delete('NotificationDraft');
        $this->Flash->success(__('Notification sent to {0} learners.', $draft['recipient_count']));

        return $this->redirect(['action' => 'index']);
    }

    /** Show a sent message and its delivery audience. */
    public function view(string $id): void
    {
        $this->request->allowMethod(['get']);
        $notification = $this->fetchTable('Notifications')->get($id, contain: ['Courses', 'Senders']);
        $recipients = $this->paginate($this->fetchTable('NotificationRecipients')->find()
            ->where(['notification_id' => $id])->contain(['Users'])->orderBy(['NotificationRecipients.id' => 'ASC']));
        $this->set(compact('notification', 'recipients'));
        $this->set('activeAdminNav', 'notifications');
    }
}
