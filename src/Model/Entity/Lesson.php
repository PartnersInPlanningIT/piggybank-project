<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Lesson Entity
 *
 * @property int $id
 * @property int $course_id
 * @property string $title
 * @property string $slug
 * @property string|null $summary
 * @property int $estimated_minutes
 * @property int $display_order
 * @property bool $is_preview
 * @property string $status
 * @property \Cake\I18n\DateTime|null $published_at
 * @property \Cake\I18n\DateTime $created
 * @property \Cake\I18n\DateTime $modified
 *
 * @property \App\Model\Entity\Course $course
 * @property \App\Model\Entity\LessonBlock[] $lesson_blocks
 * @property \App\Model\Entity\LessonProgress[] $lesson_progress
 */
class Lesson extends Entity
{
    public const STATUS_DRAFT = 'draft';

    public const STATUS_PUBLISHED = 'published';

    public const STATUS_ARCHIVED = 'archived';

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
        'course_id' => true,
        'title' => true,
        'slug' => true,
        'summary' => true,
        'estimated_minutes' => true,
        'display_order' => true,
        'is_preview' => true,
        'status' => true,
        'published_at' => true,
        'created' => true,
        'modified' => true,
        'course' => true,
        'lesson_blocks' => true,
        'lesson_progress' => true,
    ];
}
