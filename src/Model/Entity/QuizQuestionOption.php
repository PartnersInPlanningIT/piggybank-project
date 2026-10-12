<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

class QuizQuestionOption extends Entity
{
    protected array $_accessible = [
        'question_id' => true,
        'option_text' => true,
        'is_correct' => true,
        'feedback' => true,
        'display_order' => true,
        'created' => true,
        'modified' => true,
        'quiz_question' => true,
        'quiz_responses' => true,
    ];
}
