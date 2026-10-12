<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * RecommendationQuizQuestionOption Entity
 *
 * @property int $option_id
 * @property int $question_id
 * @property string $option_text
 *
 * @property \App\Model\Entity\RecommendationQuizQuestion $question
 */
class RecommendationQuizQuestionOption extends Entity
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
        'option_text' => true,
        'question' => true,
    ];
}
