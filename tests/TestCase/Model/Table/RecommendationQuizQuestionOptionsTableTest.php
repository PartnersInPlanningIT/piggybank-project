<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\RecommendationQuizQuestionOptionsTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\RecommendationQuizQuestionOptionsTable Test Case
 */
class RecommendationQuizQuestionOptionsTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\RecommendationQuizQuestionOptionsTable
     */
    protected $RecommendationQuizQuestionOptions;

    /**
     * Fixtures
     *
     * @var array<string>
     */
    protected array $fixtures = [
        'app.RecommendationQuizQuestionOptions',
        'app.Questions',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('RecommendationQuizQuestionOptions') ? [] : ['className' => RecommendationQuizQuestionOptionsTable::class];
        $this->RecommendationQuizQuestionOptions = $this->getTableLocator()->get('RecommendationQuizQuestionOptions', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->RecommendationQuizQuestionOptions);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @link \App\Model\Table\RecommendationQuizQuestionOptionsTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }

    /**
     * Test buildRules method
     *
     * @return void
     * @link \App\Model\Table\RecommendationQuizQuestionOptionsTable::buildRules()
     */
    public function testBuildRules(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
