<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\LessonProgressTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\LessonProgressTable Test Case
 */
class LessonProgressTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\LessonProgressTable
     */
    protected $LessonProgress;

    /**
     * Fixtures
     *
     * @var array<string>
     */
    protected array $fixtures = [
        'app.LessonProgress',
        'app.Enrolments',
        'app.Lessons',
        'app.Courses',
        'app.ResumeBlocks',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('LessonProgress') ? [] : ['className' => LessonProgressTable::class];
        $this->LessonProgress = $this->getTableLocator()->get('LessonProgress', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->LessonProgress);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @link \App\Model\Table\LessonProgressTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }

    /**
     * Test buildRules method
     *
     * @return void
     * @link \App\Model\Table\LessonProgressTable::buildRules()
     */
    public function testBuildRules(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
