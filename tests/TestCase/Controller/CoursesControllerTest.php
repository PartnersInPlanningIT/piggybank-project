<?php
declare(strict_types=1);

namespace App\Test\TestCase\Controller;

use App\Controller\CoursesController;
use Cake\TestSuite\IntegrationTestTrait;
use Cake\TestSuite\TestCase;

/**
 * App\Controller\CoursesController Test Case
 *
 * @link \App\Controller\CoursesController
 */
class CoursesControllerTest extends TestCase
{
    use IntegrationTestTrait;

    /**
     * Fixtures
     *
     * @var array<string>
     */
    protected array $fixtures = [
        'app.Courses',
        'app.Categories',
        'app.Quizzes',
        'app.CourseBookmarks',
        'app.CourseCatalogueSummary',
        'app.CourseRecommendations',
        'app.CourseReviews',
        'app.EnrolmentProgressSummary',
        'app.Enrolments',
        'app.LessonProgress',
        'app.Lessons',
        'app.QuizAttempts',
        'app.RecommendationOptionCourses',
        'app.Audiences',
        'app.Tags',
        'app.CoursesAudiences',
        'app.CoursesTags',
    ];

    /**
     * Test index method
     *
     * @return void
     * @link \App\Controller\CoursesController::index()
     */
    public function testIndex(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }

    /**
     * Test view method
     *
     * @return void
     * @link \App\Controller\CoursesController::view()
     */
    public function testView(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }

    /**
     * Test add method
     *
     * @return void
     * @link \App\Controller\CoursesController::add()
     */
    public function testAdd(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }

    /**
     * Test edit method
     *
     * @return void
     * @link \App\Controller\CoursesController::edit()
     */
    public function testEdit(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }

    /**
     * Test delete method
     *
     * @return void
     * @link \App\Controller\CoursesController::delete()
     */
    public function testDelete(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
