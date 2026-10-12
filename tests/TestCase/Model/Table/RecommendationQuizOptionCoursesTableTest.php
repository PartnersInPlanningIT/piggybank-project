<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\RecommendationQuizOptionCoursesTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\RecommendationQuizOptionCoursesTable Test Case
 */
class RecommendationQuizOptionCoursesTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\RecommendationQuizOptionCoursesTable
     */
    protected $RecommendationQuizOptionCourses;

    /**
     * Fixtures
     *
     * @var array<string>
     */
    protected array $fixtures = [
        'app.RecommendationQuizOptionCourses',
        'app.Options',
        'app.Questions',
        'app.Courses',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('RecommendationQuizOptionCourses') ? [] : ['className' => RecommendationQuizOptionCoursesTable::class];
        $this->RecommendationQuizOptionCourses = $this->getTableLocator()->get('RecommendationQuizOptionCourses', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->RecommendationQuizOptionCourses);

        parent::tearDown();
    }

    /**
     * Test buildRules method
     *
     * @return void
     * @link \App\Model\Table\RecommendationQuizOptionCoursesTable::buildRules()
     */
    public function testBuildRules(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
