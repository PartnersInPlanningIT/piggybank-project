<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * LessonProgress Entity
 *
 * @property int $id
 * @property int $enrolment_id
 * @property int $lesson_id
 * @property int $course_id
 * @property string $status
 * @property int|null $resume_block_id
 * @property int $resume_offset_seconds
 * @property \Cake\I18n\DateTime|null $started_at
 * @property \Cake\I18n\DateTime|null $last_accessed_at
 * @property \Cake\I18n\DateTime|null $completed_at
 * @property \Cake\I18n\DateTime $created
 * @property \Cake\I18n\DateTime $modified
 *
 * @property \App\Model\Entity\Enrolment $enrolment
 * @property \App\Model\Entity\Lesson $lesson
 * @property \App\Model\Entity\Course $course
 * @property \App\Model\Entity\LessonBlock $resume_block
 */
class LessonProgress extends Entity
{
    public const STATUS_NOT_STARTED = 'not_started';

    public const STATUS_IN_PROGRESS = 'in_progress';

    public const STATUS_COMPLETED = 'completed';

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
        'enrolment_id' => true,
        'lesson_id' => true,
        'course_id' => true,
        'status' => true,
        'resume_block_id' => true,
        'resume_offset_seconds' => true,
        'started_at' => true,
        'last_accessed_at' => true,
        'completed_at' => true,
        'created' => true,
        'modified' => true,
        'enrolment' => true,
        'lesson' => true,
        'course' => true,
        'resume_block' => true,
    ];
}
