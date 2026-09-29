<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * Lesson progress fixture.
 *
 * The table schema is supplied by the application migrations. Tests insert
 * only the records needed for each scenario.
 */
class LessonProgressFixture extends TestFixture
{
    public string $table = 'lesson_progress';
}
