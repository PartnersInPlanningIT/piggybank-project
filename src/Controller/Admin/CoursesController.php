<?php
declare(strict_types=1);

namespace App\Controller\Admin;

/**
 * Administrator course-content management.
 */
class CoursesController extends AppController
{
    /**
     * Display all courses and their content summary.
     *
     * @return void
     */
    public function index(): void
    {
        $this->request->allowMethod(['get']);

        $coursesTable = $this->fetchTable('Courses');

        $courses = $coursesTable
            ->find()
            ->contain([
                'Categories',
                'Lessons',
                'Quizzes',
            ])
            ->orderBy([
                'Courses.display_order' => 'ASC',
                'Courses.title' => 'ASC',
            ])
            ->all();

        $this->set([
            'activeNav' => 'admin',
            'activeAdminNav' => 'courses',
            'courses' => $courses,
        ]);
    }
}
