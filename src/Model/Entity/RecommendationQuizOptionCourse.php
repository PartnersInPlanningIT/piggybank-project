<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * RecommendationQuizOptionCourse Entity
 *
 * @property int $option_id
 * @property int $question_id
 * @property int $course_id
 *
 * @property \App\Model\Entity\RecommendationQuizQuestionOption $option
 * @property \App\Model\Entity\RecommendationQuizQuestionOption $question
 * @property \App\Model\Entity\Course $course
 */
class RecommendationQuizOptionCourse extends Entity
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
        'option' => true,
        'question' => true,
        'course' => true,
    ];
}
