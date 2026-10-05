<?php
declare(strict_types=1);

namespace App\Test\TestCase\View\Element;

use App\Model\Entity\Course;
use App\Model\Entity\Enrolment;
use App\View\AppView;
use Authentication\Identity;
use Cake\Http\ServerRequest;
use Cake\Routing\Router;
use Cake\TestSuite\TestCase;

class CourseCardTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Router::reload();
        $routes = require CONFIG . 'routes.php';
        $routes(Router::createRouteBuilder('/'));
    }

    public function testGuestSeesLoginLinkButNoEnrolmentForm(): void
    {
        $html = $this->renderCard();
        $this->assertStringContainsString('Log in to enrol', $html);
        $this->assertStringContainsString('href="/courses/money-basics"', $html);
        $this->assertStringNotContainsString('<form', $html);
        $this->assertStringNotContainsString('<button', $html);
    }

    public function testLearnerCanExplicitlyEnrolUsingPostForm(): void
    {
        $html = $this->renderCard('learner');
        $this->assertStringContainsString('Enrol in course', $html);
        $this->assertStringContainsString('method="post"', $html);
        $this->assertStringContainsString('<article class="course-card', $html);
        $this->assertStringNotContainsString('Log in to enrol', $html);
        $this->assertStringNotContainsString('<button type="submit" class="course-card', $html);
    }

    public function testEnrolledCoursesLinkToLearningWithoutRegisteringAgain(): void
    {
        $labels = [
            'not_started' => 'Start course',
            'in_progress' => 'Continue course',
            'completed' => 'Review course',
        ];
        foreach ($labels as $status => $label) {
            $html = $this->renderCard('learner', $status);
            $this->assertStringContainsString($label, $html);
            $this->assertStringNotContainsString('<form', $html);
            $this->assertStringNotContainsString('Enrol in course', $html);
        }
    }

    public function testAdminDoesNotSeeEnrolmentButton(): void
    {
        $html = $this->renderCard('admin');
        $this->assertStringNotContainsString('<form', $html);
        $this->assertStringNotContainsString('Enrol in course', $html);
    }

    private function renderCard(?string $role = null, ?string $status = null): string
    {
        $request = new ServerRequest();
        if ($role !== null) {
            $request = $request->withAttribute('identity', new Identity(['id' => 'test-learner', 'role' => $role]));
        }
        $view = new AppView($request);
        $course = new Course([
            'id' => 1,
            'slug' => 'money-basics',
            'title' => 'Money basics',
            'short_description' => 'Build confidence with money.',
            'is_free' => true,
            'tags' => [],
            'lessons' => [['id' => 1]],
            'enrolments' => $status === null ? [] : [new Enrolment(['status' => $status])],
        ]);

        return $view->element('course_card', compact('course'));
    }
}
