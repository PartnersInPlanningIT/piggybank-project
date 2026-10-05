<?php
declare(strict_types=1);

namespace App\Test\TestCase\Controller;

use Cake\TestSuite\IntegrationTestTrait;
use Cake\TestSuite\TestCase;

class CourseLoginJourneyTest extends TestCase
{
    use IntegrationTestTrait;

    public function testGuestCourseContentStoresCourseAndRedirectsToLogin(): void
    {
        $this->get('/courses/money-basics');

        $this->assertRedirect('/auth/login');
        $this->assertSession('money-basics', 'PendingCourse.slug');
    }
}
