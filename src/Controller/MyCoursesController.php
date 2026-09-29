<?php
declare(strict_types=1);

namespace App\Controller;

use App\Model\Entity\User;
use App\Service\LearnerCoursesService;
use Cake\Http\Exception\ForbiddenException;

class MyCoursesController extends AppController
{
    /** Show every current enrolment, including completed and temporarily unavailable courses. */
    public function index(): void
    {
        $this->request->allowMethod(['get']);
        $identity = $this->request->getAttribute('identity');
        if ((string)$identity?->get('role') !== User::ROLE_LEARNER) {
            throw new ForbiddenException(__('My courses is available to learners only.'));
        }

        $courseCards = (new LearnerCoursesService())->forLearner((string)$identity->getIdentifier(), true);
        $this->viewBuilder()->setLayout('learner');
        $this->set('activeLearnerNav', 'my-courses');
        $this->set(compact('courseCards'));
    }
}
