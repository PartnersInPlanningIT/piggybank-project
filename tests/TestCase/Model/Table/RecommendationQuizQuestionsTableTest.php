<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\RecommendationQuizQuestionsTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\RecommendationQuizQuestionsTable Test Case
 */
class RecommendationQuizQuestionsTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\RecommendationQuizQuestionsTable
     */
    protected $RecommendationQuizQuestions;

    /**
     * Fixtures
     *
     * @var array<string>
     */
    protected array $fixtures = [
        'app.RecommendationQuizQuestions',
        'app.Quizzes',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('RecommendationQuizQuestions') ? [] : ['className' => RecommendationQuizQuestionsTable::class];
        $this->RecommendationQuizQuestions = $this->getTableLocator()->get('RecommendationQuizQuestions', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->RecommendationQuizQuestions);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @link \App\Model\Table\RecommendationQuizQuestionsTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }

    /**
     * Test buildRules method
     *
     * @return void
     * @link \App\Model\Table\RecommendationQuizQuestionsTable::buildRules()
     */
    public function testBuildRules(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
