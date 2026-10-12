<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

class Quiz extends Entity
{
    protected array $_accessible = [
        'course_id' => true,
        'title' => true,
        'slug' => true,
        'description' => true,
        'quiz_type' => true,
        'pass_percentage' => true,
        'maximum_attempts' => true,
        'shuffle_questions' => true,
        'shuffle_options' => true,
        'status' => true,
        'published_at' => true,
        'created' => true,
        'modified' => true,
        'course' => true,
        'quiz_questions' => true,
        'quiz_attempts' => true,
    ];
}
