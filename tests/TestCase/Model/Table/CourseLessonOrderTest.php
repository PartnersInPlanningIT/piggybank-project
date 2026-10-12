<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use Cake\Datasource\ConnectionManager;
use Cake\TestSuite\TestCase;

class CourseLessonOrderTest extends TestCase
{
    protected array $fixtures = [
        'app.CourseCategories',
        'app.Courses',
        'app.Lessons',
    ];

    protected function setUp(): void
    {
        parent::setUp();

        $db = ConnectionManager::get('test');
        $db->insert('course_categories', [
            'id' => 100,
            'name' => 'Money foundations',
            'slug' => 'money-foundations-order-test',
            'display_order' => 100,
            'is_active' => true,
            'created' => '2026-09-01 00:00:00',
            'modified' => '2026-09-01 00:00:00',
        ]);
        $db->insert('courses', [
            'id' => 100,
            'category_id' => 100,
            'title' => 'Money Basics',
            'slug' => 'money-basics-order-test',
            'short_description' => 'Learn money fundamentals.',
            'difficulty' => 'beginner',
            'is_free' => true,
            'status' => 'published',
            'display_order' => 100,
            'created' => '2026-09-01 00:00:00',
            'modified' => '2026-09-01 00:00:00',
        ]);

        foreach ([
            [1, 'Investing', 2],
            [2, 'Saving & Budgeting', 1],
            [3, 'Superannuation', 3],
        ] as [$id, $title, $position]) {
            $db->insert('lessons', [
                'id' => $id,
                'course_id' => 100,
                'title' => $title,
                'slug' => 'order-test-lesson-' . $id,
                'summary' => 'Lesson summary.',
                'estimated_minutes' => 10,
                'display_order' => $position,
                'is_preview' => false,
                'status' => 'published',
                'created' => '2026-09-01 00:00:00',
                'modified' => '2026-09-01 00:00:00',
            ]);
        }
    }

    public function testCourseLessonsAreOrderedByDisplayOrder(): void
    {
        $course = $this->getTableLocator()->get('Courses')->get(100, contain: ['Lessons']);

        $this->assertSame([1, 2, 3], array_map(
            static fn($lesson): int => (int)$lesson->display_order,
            $course->lessons,
        ));
        $this->assertSame(
            ['Saving & Budgeting', 'Investing', 'Superannuation'],
            array_map(static fn($lesson): string => $lesson->title, $course->lessons),
        );
    }
}
