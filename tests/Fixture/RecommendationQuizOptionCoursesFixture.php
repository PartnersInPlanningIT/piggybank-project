<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * RecommendationQuizOptionCoursesFixture
 */
class RecommendationQuizOptionCoursesFixture extends TestFixture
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
                'option_id' => 1,
                'question_id' => 1,
                'course_id' => 1,
            ],
        ];
        parent::init();
    }
}
