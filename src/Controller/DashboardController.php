<?php
declare(strict_types=1);

namespace App\Controller;

use App\Model\Entity\Enrolment;
use App\Model\Entity\LessonProgress;
use App\Model\Entity\User;
use Cake\Http\Exception\ForbiddenException;
use DateTimeInterface;

/**
 * Learner dashboard controller.
 */
class DashboardController extends AppController
{
    /**
     * Show the signed-in learner's courses, progress, and achievements.
     *
     * @return void
     */
    public function index(): void
    {
        $this->request->allowMethod(['get']);

        $identity = $this->request->getAttribute('identity');

        if ((string)$identity?->get('role') !== User::ROLE_LEARNER) {
            throw new ForbiddenException(
                __('The learner dashboard is only available to learner accounts.'),
            );
        }

        $userId = (string)$identity->getIdentifier();
        $this->viewBuilder()->setLayout('learner');
        $this->set('activeLearnerNav', 'dashboard');
        $learner = $this->fetchTable('Users')->get($userId);

        $courses = $this->fetchTable('Courses')
            ->find('published')
            ->innerJoinWith('Enrolments', function ($query) use ($userId) {
                return $query->where([
                    'Enrolments.user_id' => $userId,
                    'Enrolments.status !=' => Enrolment::STATUS_WITHDRAWN,
                ]);
            })
            ->distinct(['Courses.id'])
            ->contain([
                'Lessons' => function ($query) {
                    return $query
                        ->where(['Lessons.status' => 'published'])
                        ->orderBy(['Lessons.display_order' => 'ASC']);
                },
                'Enrolments' => function ($query) use ($userId) {
                    return $query
                        ->where([
                            'Enrolments.user_id' => $userId,
                            'Enrolments.status !=' => Enrolment::STATUS_WITHDRAWN,
                        ])
                        ->contain([
                            'LessonProgress',
                        ]);
                },
            ])
            ->orderBy([
                'Courses.display_order' => 'ASC',
                'Courses.title' => 'ASC',
            ])
            ->all();

        $courseCards = [];
        $completedCourseCount = 0;
        $featuredCourse = null;
        $featuredActivityAt = null;

        foreach ($courses as $course) {
            $enrolment = $course->enrolments[0] ?? null;
            $publishedLessonIds = [];

            foreach ($course->lessons ?? [] as $lesson) {
                $publishedLessonIds[(int)$lesson->id] = true;
            }

            $lessonCount = count($publishedLessonIds);
            $completedLessonIds = [];

            foreach ($enrolment?->lesson_progress ?? [] as $progress) {
                if (
                    $progress->status === LessonProgress::STATUS_COMPLETED &&
                    isset($publishedLessonIds[(int)$progress->lesson_id])
                ) {
                    $completedLessonIds[(int)$progress->lesson_id] = true;
                }
            }

            $completedLessonCount = count($completedLessonIds);
            $isCompleted = $enrolment?->status === Enrolment::STATUS_COMPLETED;

            if ($isCompleted) {
                $completedCourseCount++;
                $completedLessonCount = $lessonCount;
                $progressPercentage = 100;
                $state = 'completed';
                $stateLabel = __('Completed');
            } elseif ($enrolment) {
                $progressPercentage = $lessonCount > 0
                    ? (int)round($completedLessonCount / $lessonCount * 100)
                    : 0;
                $state = 'in_progress';
                $stateLabel = $enrolment->status === Enrolment::STATUS_NOT_STARTED
                    ? __('Ready to start')
                    : __('In progress');
            } else {
                $progressPercentage = 0;
                $state = 'available';
                $stateLabel = __('Not started');
            }

            $card = [
                'course' => $course,
                'enrolment' => $enrolment,
                'lesson_count' => $lessonCount,
                'completed_lesson_count' => $completedLessonCount,
                'progress_percentage' => $progressPercentage,
                'state' => $state,
                'state_label' => $stateLabel,
            ];

            $courseCards[] = $card;

            if ($enrolment) {
                $activityAt = $enrolment->last_accessed_at
                    ?? $enrolment->started_at
                    ?? $enrolment->enrolled_at;

                if (
                    !$isCompleted &&
                    $activityAt instanceof DateTimeInterface &&
                    (
                        !$featuredActivityAt instanceof DateTimeInterface ||
                        $activityAt->getTimestamp() > $featuredActivityAt->getTimestamp()
                    )
                ) {
                    $featuredCourse = $card;
                    $featuredActivityAt = $activityAt;
                }
            }
        }

        $firstEnrolment = $this->fetchTable('Enrolments')
            ->find()
            ->select(['enrolled_at'])
            ->where(['Enrolments.user_id' => $userId])
            ->orderBy(['Enrolments.enrolled_at' => 'ASC'])
            ->first();
        $learningSince = $firstEnrolment?->enrolled_at ?? $learner->created;

        $certificateRecords = $this->fetchTable('Certificates')
            ->find()
            ->innerJoinWith(
                'Enrolments',
                function ($query) use ($userId) {
                    return $query->where(['Enrolments.user_id' => $userId]);
                },
            )
            ->contain(['Enrolments.Courses'])
            ->where(['Certificates.revoked_at IS' => null])
            ->orderBy(['Certificates.issued_at' => 'DESC'])
            ->all();

        $certificates = [];

        foreach ($certificateRecords as $certificate) {
            $course = $certificate->enrolment->course ?? null;

            if ($course) {
                $certificates[] = compact('course', 'certificate');
            }
        }

        $feedbackGiven = $this->fetchTable('CourseReviews')
            ->find()
            ->where(['CourseReviews.user_id' => $userId])
            ->innerJoinWith('Courses.Enrolments', function ($query) use ($userId) {
                return $query->where([
                    'Enrolments.user_id' => $userId,
                    'Enrolments.status' => Enrolment::STATUS_COMPLETED,
                ]);
            })
            ->contain(['Courses'])
            ->orderBy(['CourseReviews.created' => 'DESC'])
            ->toArray();

        $feedbackByCourseId = [];
        foreach ($feedbackGiven as $review) {
            $feedbackByCourseId[(int)$review->course_id] = $review;
        }

        $completedFeedbackCourses = $this->fetchTable('Enrolments')
            ->find()
            ->where([
                'Enrolments.user_id' => $userId,
                'Enrolments.status' => Enrolment::STATUS_COMPLETED,
            ])
            ->contain(['Courses'])
            ->orderBy(['Enrolments.completed_at' => 'DESC'])
            ->toArray();

        $courseCount = count($courseCards);
        $overallProgressPercentage = $courseCount > 0
            ? (int)round($completedCourseCount / $courseCount * 100)
            : 0;

        $this->set(compact(
            'learner',
            'courseCards',
            'completedCourseCount',
            'courseCount',
            'overallProgressPercentage',
            'featuredCourse',
            'certificates',
            'feedbackGiven',
            'feedbackByCourseId',
            'completedFeedbackCourses',
            'learningSince',
        ));
    }
}
