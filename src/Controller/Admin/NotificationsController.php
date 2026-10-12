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
        $this->viewBuilder()->setLayout('admin');
        $draft = $this->request->getSession()->read('NotificationDraft');
        // Audience selections are form fields, not columns in the notifications table.
        $formData = $this->fetchTable('Notifications')->newEmptyEntity();
        $formData->patch($draft['form'] ?? []);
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
        $selectedIds = array_values(array_unique(array_filter(
            (array)$this->request->getData('learner_ids', $formData->learner_ids ?? []),
            'is_string',
        )));
        $learners = $selectedIds ? $this->fetchTable('Users')->find()
            ->select(['id', 'first_name', 'last_name', 'email'])
            ->where(['role' => 'learner', 'id IN' => $selectedIds])
            ->orderBy(['first_name' => 'ASC', 'last_name' => 'ASC'])->all() : [];
        $sentCount = $this->fetchTable('Notifications')->find()->count();
        $history = $this->paginate($this->fetchTable('Notifications')->find()
            ->orderBy(['created' => 'DESC', 'id' => 'DESC']), ['limit' => 20]);
        $this->set(compact('courses', 'linkedCourses', 'learners', 'history', 'sentCount'));

        return null;
    }

    /** Search a bounded set of recipients without loading the learner directory. */
    public function learners(): Response
    {
        $this->request->allowMethod(['get']);
        $term = $this->request->getQuery('q');
        $term = is_string($term) ? trim($term) : '';
        $learners = [];
        if (mb_strlen($term) >= 2 && mb_strlen($term) <= 100) {
            $query = $this->fetchTable('Users')->find()
                ->select(['id', 'first_name', 'last_name', 'email'])
                ->where(['role' => 'learner']);
            foreach (preg_split('/\s+/u', mb_strtolower($term)) as $index => $word) {
                $pattern = '%' . strtr($word, ['!' => '!!', '%' => '!%', '_' => '!_']) . '%';
                $conditions = [];
                foreach (['first_name', 'last_name', 'email'] as $field) {
                    $parameter = 'search' . $index . '_' . $field;
                    $conditions[] = "LOWER($field) LIKE :$parameter ESCAPE '!'";
                    $query->bind(':' . $parameter, $pattern, 'string');
                }
                $query->where('(' . implode(' OR ', $conditions) . ')');
            }
            $learners = $query->orderBy(['first_name' => 'ASC', 'last_name' => 'ASC', 'id' => 'ASC'])
                ->limit(21)->enableHydration(false)->toArray();
        }

        return $this->response->withType('application/json')->withHeader('Cache-Control', 'no-store')
            ->withStringBody(json_encode([
                'learners' => array_slice($learners, 0, 20),
                'has_more' => count($learners) > 20,
            ], JSON_THROW_ON_ERROR));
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
        try {
            (new NotificationService())->send($draft);
        } catch (InvalidArgumentException $exception) {
            $this->Flash->error($exception->getMessage());

            return $this->redirect(['action' => 'preview']);
        }
        $session->delete('NotificationDraft');
        $this->Flash->success(__('Notification sent to {0} learners.', $draft['recipient_count']));

        return $this->redirect(['action' => 'index']);
    }

    /** Show a sent message and its delivery audience. */
    public function view(string $id): void
    {
        $this->request->allowMethod(['get']);
        $notification = $this->fetchTable('Notifications')->get($id, contain: ['Courses', 'Senders']);
        $readCount = $this->fetchTable('NotificationRecipients')->find()
            ->where(['notification_id' => $id, 'read_at IS NOT' => null])->count();
        $recipients = $this->paginate($this->fetchTable('NotificationRecipients')->find()
            ->where(['notification_id' => $id])->contain(['Users'])->orderBy(['NotificationRecipients.id' => 'ASC']));
        $this->set(compact('notification', 'recipients', 'readCount'));
        $this->set('activeAdminNav', 'notifications');
    }
}
