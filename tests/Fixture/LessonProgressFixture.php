<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * LessonProgressFixture
 */
class LessonProgressFixture extends TestFixture
{
    /**
     * Table name
     *
     * @var string
     */
    public string $table = 'lesson_progress';
    /**
     * Init method
     *
     * @return void
     */
    public function init(): void
    {
        $this->records = [
            [
                'id' => 1,
                'enrolment_id' => 1,
                'lesson_id' => 1,
                'course_id' => 1,
                'status' => 'Lorem ipsum dolor ',
                'resume_block_id' => 1,
                'resume_offset_seconds' => 1,
                'started_at' => 1786930539,
                'last_accessed_at' => 1786930539,
                'completed_at' => 1786930539,
                'created' => 1786930539,
                'modified' => 1786930539,
            ],
        ];
        parent::init();
    }
}
