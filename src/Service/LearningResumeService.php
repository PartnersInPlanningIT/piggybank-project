<?php
declare(strict_types=1);

namespace App\Service;

use App\Model\Entity\Enrolment;
use App\Model\Entity\Lesson;
use DateTimeInterface;

/** Resolve a lesson using only an authenticated learner's scoped enrolment and progress. */
class LearningResumeService
{
    /** Return a published lesson in this course, including safe fallbacks for old or removed bookmarks. */
    public function lesson(array $lessons, Enrolment $enrolment): ?Lesson
    {
        $lessons = array_values(array_filter($lessons, static function (Lesson $lesson) use ($enrolment): bool {
            return $lesson->status === 'published' && (int)$lesson->course_id === (int)$enrolment->course_id;
        }));
        usort($lessons, static function (Lesson $left, Lesson $right): int {
            return [$left->display_order, $left->id] <=> [$right->display_order, $right->id];
        });
        $progressByLesson = [];
        foreach ($enrolment->lesson_progress ?? [] as $progress) {
            if (
                (int)$progress->enrolment_id === (int)$enrolment->id &&
                (int)$progress->course_id === (int)$enrolment->course_id
            ) {
                $progressByLesson[(int)$progress->lesson_id] = $progress;
            }
        }
        $latest = null;
        $latestAt = null;
        foreach ($lessons as $lesson) {
            if ((int)$lesson->id === (int)$enrolment->last_lesson_id) {
                return $lesson;
            }
            $at = $progressByLesson[(int)$lesson->id]->last_accessed_at ?? null;
            if ($at instanceof DateTimeInterface && ($latestAt === null || $at >= $latestAt)) {
                $latest = $lesson;
                $latestAt = $at;
            }
        }
        if ($latest !== null) {
            return $latest;
        }
        foreach ($lessons as $lesson) {
            if (($progressByLesson[(int)$lesson->id]->status ?? null) !== 'completed') {
                return $lesson;
            }
        }

        return $lessons ? $lessons[count($lessons) - 1] : null;
    }
}
