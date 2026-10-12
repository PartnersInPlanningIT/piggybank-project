<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\RecommendationQuizTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\RecommendationQuizTable Test Case
 */
class RecommendationQuizTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\RecommendationQuizTable
     */
    protected $RecommendationQuiz;

    /**
     * Fixtures
     *
     * @var array<string>
     */
    protected array $fixtures = [
        'app.RecommendationQuiz',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('RecommendationQuiz') ? [] : ['className' => RecommendationQuizTable::class];
        $this->RecommendationQuiz = $this->getTableLocator()->get('RecommendationQuiz', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->RecommendationQuiz);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @link \App\Model\Table\RecommendationQuizTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
