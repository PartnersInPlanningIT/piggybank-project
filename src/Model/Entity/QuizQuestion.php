<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

class QuizQuestion extends Entity
{
    protected array $_accessible = [
        'quiz_id' => true,
        'prompt' => true,
        'question_type' => true,
        'points' => true,
        'feedback' => true,
        'display_order' => true,
        'is_required' => true,
        'created' => true,
        'modified' => true,
        'quiz' => true,
        'quiz_question_options' => true,
        'quiz_responses' => true,
    ];
}
