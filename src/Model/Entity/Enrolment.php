<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Enrolment Entity
 *
 * @property int $id
 * @property string|null $user_id
 * @property int $course_id
 * @property string $status
 * @property \Cake\I18n\DateTime $enrolled_at
 * @property \Cake\I18n\DateTime|null $started_at
 * @property \Cake\I18n\DateTime|null $last_accessed_at
 * @property int|null $last_lesson_id
 * @property \Cake\I18n\DateTime|null $completed_at
 * @property \Cake\I18n\DateTime $created
 * @property \Cake\I18n\DateTime $modified
 *
 * @property \App\Model\Entity\User $user
 * @property \App\Model\Entity\Course $course
 * @property \App\Model\Entity\Certificate $certificate
 * @property \App\Model\Entity\EnrolmentProgressSummary[] $enrolment_progress_summary
 * @property \App\Model\Entity\LessonProgress[] $lesson_progress
 * @property \App\Model\Entity\QuizAttempt[] $quiz_attempts
 */
class Enrolment extends Entity
{
    public const STATUS_NOT_STARTED = 'not_started';

    public const STATUS_IN_PROGRESS = 'in_progress';

    public const STATUS_COMPLETED = 'completed';

    public const STATUS_WITHDRAWN = 'withdrawn';

    /**
     * Fields that can be mass assigned using newEntity() or patchEntity().
     *
     * Note that when '*' is set to true, this allows all unspecified fields to
     * be mass assigned. For security purposes, it is advised to set '*' to false
     * (or remove it), and explicitly make individual fields accessible as needed.
     *
     * @var array<string, bool>
     */
    protected array $_accessible = [
        'user_id' => true,
        'course_id' => true,
        'status' => true,
        'enrolled_at' => true,
        'started_at' => true,
        'last_accessed_at' => true,
        'last_lesson_id' => false,
        'completed_at' => true,
        'created' => true,
        'modified' => true,
        'user' => true,
        'course' => true,
        'certificate' => true,
        'enrolment_progress_summary' => true,
        'lesson_progress' => true,
        'quiz_attempts' => true,
    ];
}
