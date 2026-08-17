<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * EnrolmentsFixture
 */
class EnrolmentsFixture extends TestFixture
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
                'user_id' => '3823ff2a-ad61-4bc7-9e8c-fb4e5ee07038',
                'course_id' => 1,
                'status' => 'Lorem ipsum dolor ',
                'enrolled_at' => 1786930453,
                'started_at' => 1786930453,
                'last_accessed_at' => 1786930453,
                'completed_at' => 1786930453,
                'created' => 1786930453,
                'modified' => 1786930453,
            ],
        ];
        parent::init();
    }
}
