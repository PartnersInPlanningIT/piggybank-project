<?php
declare(strict_types=1);

/**
 * CakePHP(tm) : Rapid Development Framework (https://cakephp.org)
 * Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 *
 * Licensed under The MIT License
 * For full copyright and license information, please see the LICENSE.txt
 * Redistributions of files must retain the above copyright notice.
 *
 * @copyright Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 * @link      https://cakephp.org CakePHP(tm) Project
 * @since     0.2.9
 * @license   https://opensource.org/licenses/mit-license.php MIT License
 */

namespace App\Controller;

use App\Service\NotificationEmailService;
use Cake\Controller\Controller;
use Cake\Event\EventInterface;
use Cake\Http\Response;
use Throwable;

/**
 * Application Controller
 *
 * Add your application-wide methods in the class below, your controllers
 * will inherit them.
 *
 * @link https://book.cakephp.org/5/en/controllers.html#the-app-controller
 * @property \Authentication\Controller\Component\AuthenticationComponent $Authentication
 */
class AppController extends Controller
{
    /** Deliver committed outbox entries without failing the original request on SMTP errors. */
    public function afterFilter(EventInterface $event): void
    {
        parent::afterFilter($event);
        if (
            $this->request->is('post') && $this->request->getAttribute('identity') &&
            $this->response->getStatusCode() < 400
        ) {
            try {
                (new NotificationEmailService())->deliverPending(10);
            } catch (Throwable) {
                // The durable outbox can be drained by the CLI worker if delivery is unavailable.
                $this->log('Notification outbox could not be processed.', 'error');
            }
        }
    }

    /** Populate the shared learner bell for each rendered page. */
    public function beforeRender(EventInterface $event): void
    {
        parent::beforeRender($event);
        if ($this->hasRole('learner')) {
            $recipients = $this->fetchTable('NotificationRecipients');
            $userId = $this->request->getAttribute('identity')->getIdentifier();
            $conditions = ['NotificationRecipients.user_id' => $userId, 'NotificationRecipients.read_at IS' => null];
            $unreadCount = $recipients->find()->where($conditions)->where(['read_at IS' => null])->count();
            $this->set('notificationUnreadCount', $unreadCount);
            $this->set('recentNotifications', $recipients->find()->where($conditions)->contain(['Notifications'])
                ->orderBy(['Notifications.created' => 'DESC', 'NotificationRecipients.id' => 'DESC'])->limit(5)->all());
        }
    }

    /**
     * Initialization hook method.
     *
     * Use this method to add common initialization code like loading components.
     *
     * e.g. `$this->loadComponent('FormProtection');`
     *
     * @return void
     */
    public function initialize(): void
    {
        parent::initialize();

        $this->loadComponent('Flash');

        // Load the component supplied by the Authentication plugin.
        $this->loadComponent('Authentication.Authentication');
    }

    /**
     * Return the authenticated user's fields used by controller guards.
     *
     * @return array<string, mixed>|null
     */
    protected function getCurrentUser(): ?array
    {
        if (!$this->components()->has('Authentication')) {
            return null;
        }

        /** @var \Authentication\IdentityInterface|null $identity */
        $identity = $this->Authentication->getIdentity();
        if ($identity === null || $identity->get('id') === null) {
            return null;
        }

        return [
            'id' => $identity->get('id'),
            'full_name' => (string)$identity->get('full_name'),
            'email' => (string)$identity->get('email'),
            'role' => (string)$identity->get('role'),
            'phone' => (string)$identity->get('phone'),
            'status' => (string)$identity->get('status'),
            'avatar_path' => (string)$identity->get('avatar_path'),
            'profile_photo_file_id' => $identity->get('profile_photo_file_id'),
        ];
    }

    /**
     * Check whether the current request has an authenticated identity.
     */
    protected function isLoggedIn(): bool
    {
        return $this->getCurrentUser() !== null;
    }

    /**
     * Check whether the authenticated user has one of the supplied roles.
     *
     * @param array<string>|string $roles Allowed role or roles.
     */
    protected function hasRole(string|array $roles): bool
    {
        $user = $this->getCurrentUser();
        if ($user === null) {
            return false;
        }

        $roleList = is_array($roles) ? $roles : [$roles];

        return in_array((string)($user['role'] ?? ''), $roleList, true);
    }

    /**
     * Redirect unauthenticated users to the login page.
     */
    protected function requireLogin(): ?Response
    {
        if ($this->isLoggedIn()) {
            return null;
        }

        $this->Flash->error(__('Please log in to access the portal.'));

        return $this->redirect([
            'plugin' => false,
            'prefix' => false,
            'controller' => 'Auth',
            'action' => 'login',
        ]);
    }

    /**
     * Require authentication and one of the supplied roles.
     *
     * @param array<string>|string $roles Allowed role or roles.
     */
    protected function requireRole(string|array $roles): ?Response
    {
        $loginRedirect = $this->requireLogin();
        if ($loginRedirect !== null) {
            return $loginRedirect;
        }

        if ($this->hasRole($roles)) {
            return null;
        }

        $this->Flash->error(__('You do not have permission to access that area.'));
        // TODO: check if all flashes have been replaced with toasts

        return $this->redirect([
            'plugin' => false,
            'prefix' => false,
            'controller' => 'Auth',
            'action' => 'login',
        ]);
    }
}
