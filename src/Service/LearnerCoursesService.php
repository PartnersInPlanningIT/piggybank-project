<?php
declare(strict_types=1);

namespace App\Service;

use App\Model\Entity\Enrolment;
use App\Model\Entity\LessonProgress;
use Cake\ORM\Locator\LocatorAwareTrait;
use DateTimeInterface;

/** Shared course progress and resume cards, scoped to one authenticated learner. */
class LearnerCoursesService
{
    use LocatorAwareTrait;

    /** @return list<array<string, mixed>> */
    public function forLearner(string $userId, bool $includeUnavailable = false): array
    {
        $courses = $this->fetchTable('Courses')
            ->find()
            ->innerJoinWith('Enrolments', function ($query) use ($userId) {
                return $query->where([
                    'Enrolments.user_id' => $userId,
                    'Enrolments.status !=' => Enrolment::STATUS_WITHDRAWN,
                ]);
            })
            ->where($includeUnavailable ? [] : ['Courses.status' => 'published'])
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
        $resumeService = new LearningResumeService();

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
                'resume_lesson' => $enrolment ? $resumeService->lesson($course->lessons ?? [], $enrolment) : null,
                'is_available' => $course->status === 'published',
                'has_learning_activity' => $enrolment && $enrolment->status !== Enrolment::STATUS_NOT_STARTED,
            ];

            $activityAt = $enrolment->last_accessed_at ?? $enrolment->started_at ?? $enrolment->enrolled_at;
            $card['activity_timestamp'] = $activityAt instanceof DateTimeInterface ? $activityAt->getTimestamp() : 0;
            $courseCards[] = $card;
        }

        usort($courseCards, static function (array $left, array $right): int {
            return [$right['activity_timestamp'], $right['course']->id]
                <=> [$left['activity_timestamp'], $left['course']->id];
        });

        return $courseCards;
    }
}
