<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * Quiz question fixture whose schema is supplied by application migrations.
 */
class QuizQuestionsFixture extends TestFixture
{
    public string $table = 'quiz_questions';
}
