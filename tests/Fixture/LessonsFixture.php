<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * LessonsFixture
 */
class LessonsFixture extends TestFixture
{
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
                'course_id' => 1,
                'title' => 'Lorem ipsum dolor sit amet',
                'slug' => 'Lorem ipsum dolor sit amet',
                'summary' => 'Lorem ipsum dolor sit amet',
                'estimated_minutes' => 1,
                'display_order' => 1,
                'is_preview' => 1,
                'status' => 'Lorem ipsum dolor ',
                'published_at' => 1786780332,
                'created' => 1786780332,
                'modified' => 1786780332,
            ],
        ];
        parent::init();
    }
}
