<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * LessonBlock Entity
 *
 * @property int $id
 * @property int $lesson_id
 * @property string $block_type
 * @property string|null $title
 * @property string|null $body
 * @property string|null $media_url
 * @property string|null $media_alt_text
 * @property int $display_order
 * @property \Cake\I18n\DateTime $created
 * @property \Cake\I18n\DateTime $modified
 *
 * @property \App\Model\Entity\Lesson $lesson
 */
class LessonBlock extends Entity
{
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
        'lesson_id' => true,
        'block_type' => true,
        'title' => true,
        'body' => true,
        'media_url' => true,
        'media_alt_text' => true,
        'display_order' => true,
        'created' => true,
        'modified' => true,
        'lesson' => true,
    ];
}
