<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\LessonBlocksTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\LessonBlocksTable Test Case
 */
class LessonBlocksTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\LessonBlocksTable
     */
    protected $LessonBlocks;

    /**
     * Fixtures
     *
     * @var array<string>
     */
    protected array $fixtures = [
        'app.LessonBlocks',
        'app.Lessons',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('LessonBlocks') ? [] : ['className' => LessonBlocksTable::class];
        $this->LessonBlocks = $this->getTableLocator()->get('LessonBlocks', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->LessonBlocks);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @link \App\Model\Table\LessonBlocksTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }

    /**
     * Test buildRules method
     *
     * @return void
     * @link \App\Model\Table\LessonBlocksTable::buildRules()
     */
    public function testBuildRules(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
