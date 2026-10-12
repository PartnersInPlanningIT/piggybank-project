<?php
declare(strict_types=1);

namespace App\Controller\Admin;

use App\Controller\AppController as BaseController;
use App\Model\Entity\User;
use Cake\Event\EventInterface;

/**
 * Shared controller guard and presentation defaults for administrator pages.
 */
class AppController extends BaseController
{
    /**
     * Use the shared administrator workspace layout.
     */
    public function initialize(): void
    {
        parent::initialize();

        $this->viewBuilder()->setLayout('admin');
    }

    /**
     * Reject authenticated non-administrators before an admin action runs.
     */
    public function beforeFilter(EventInterface $event): void
    {
        parent::beforeFilter($event);

        if ($this->Authentication->getIdentity() !== null && !$this->hasRole(User::ROLE_ADMIN)) {
            $this->Flash->error(__('You do not have permission to access that area.'));
            $event->setResult($this->redirect('/dashboard'));
            $event->stopPropagation();
        }
    }
}
