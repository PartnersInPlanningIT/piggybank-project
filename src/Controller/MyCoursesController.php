<?php
declare(strict_types=1);

namespace App\Controller;

use App\Model\Entity\Enrolment;
use App\Model\Entity\User;
use App\Service\LearnerCoursesService;
use Cake\Http\Exception\ForbiddenException;

class MyCoursesController extends AppController
{
    /** Filter and sort the learner's current enrolments, including unavailable courses. */
    public function index(): void
    {
        $this->request->allowMethod(['get']);
        $identity = $this->request->getAttribute('identity');
        if ((string)$identity?->get('role') !== User::ROLE_LEARNER) {
            throw new ForbiddenException(__('My courses is available to learners only.'));
        }

        $courseCards = (new LearnerCoursesService())->forLearner((string)$identity->getIdentifier(), true);
        $statusOptions = [
            'enrolled' => __('Enrolled'),
            Enrolment::STATUS_IN_PROGRESS => __('In progress'),
            Enrolment::STATUS_COMPLETED => __('Completed'),
        ];
        $sortOptions = [
            'recent' => __('Most recent activity'),
            'title' => __('Course name (A–Z)'),
            'progress_desc' => __('Progress (high to low)'),
            'progress_asc' => __('Progress (low to high)'),
        ];
        $status = $this->request->getQuery('status', 'enrolled');
        $status = is_string($status) && isset($statusOptions[$status]) ? $status : 'enrolled';
        $sort = $this->request->getQuery('sort', 'recent');
        $sort = is_string($sort) && isset($sortOptions[$sort]) ? $sort : 'recent';

        $courseCounts = array_fill_keys(array_keys($statusOptions), 0);
        $courseCounts['enrolled'] = count($courseCards);
        foreach ($courseCards as $card) {
            $enrolmentStatus = $card['enrolment']->status;
            if (isset($courseCounts[$enrolmentStatus])) {
                $courseCounts[$enrolmentStatus]++;
            }
        }

        if ($status !== 'enrolled') {
            $courseCards = array_values(array_filter(
                $courseCards,
                static fn(array $card): bool => $card['enrolment']->status === $status,
            ));
        }

        if ($sort !== 'recent') {
            usort($courseCards, static function (array $left, array $right) use ($sort): int {
                $comparison = match ($sort) {
                    'title' => strnatcasecmp((string)$left['course']->title, (string)$right['course']->title),
                    'progress_desc' => $right['progress_percentage'] <=> $left['progress_percentage'],
                    'progress_asc' => $left['progress_percentage'] <=> $right['progress_percentage'],
                };

                return $comparison ?: (
                    [$right['activity_timestamp'], $right['course']->id]
                    <=> [$left['activity_timestamp'], $left['course']->id]
                );
            });
        }

        $this->viewBuilder()->setLayout('learner');
        $this->set('activeLearnerNav', 'my-courses');
        $this->set(compact('courseCards', 'courseCounts', 'statusOptions', 'sortOptions', 'status', 'sort'));
    }
}
