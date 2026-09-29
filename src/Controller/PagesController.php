<?php

declare(strict_types=1);

/**
 * CakePHP(tm) : Rapid Development Framework (https://cakephp.org)
 * Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 *
 * Licensed under The MIT License
 * For full copyright and license information, please see the LICENSE.txt
 * Redistributions of files must retain the above copyright notice.
 *
 * @copyright Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 * @link      https://cakephp.org CakePHP(tm) Project
 * @since     0.2.9
 * @license   https://opensource.org/licenses/mit-license.php MIT License
 */

namespace App\Controller;

use Cake\Core\Configure;
use Cake\Http\Exception\ForbiddenException;
use Cake\Http\Exception\NotFoundException;
use Cake\Http\Response;
use Cake\View\Exception\MissingTemplateException;

/**
 * Static content controller
 *
 * This controller will render views from templates/Pages/
 *
 * @link https://book.cakephp.org/5/en/controllers/pages-controller.html
 *
 * @property \App\Model\Table\CoursesTable $Courses
 */
class PagesController extends AppController
{
    /**
     * Allow public access to the static website pages.
     *
     * @return void
     */
    public function initialize(): void
    {
        parent::initialize();

        $this->Authentication->allowUnauthenticated([
            'display',
            'home',
            'recommendationQuiz',
        ]);
    }

    /**
     * Displays a view
     *
     * @param string ...$path Path segments.
     * @return \Cake\Http\Response|null
     * @throws \Cake\Http\Exception\ForbiddenException When a directory traversal attempt.
     * @throws \Cake\View\Exception\MissingTemplateException When the view file could not
     *   be found and in debug mode.
     * @throws \Cake\Http\Exception\NotFoundException When the view file could not
     *   be found and not in debug mode.
     * @throws \Cake\View\Exception\MissingTemplateException In debug mode.
     */
    public function display(string ...$path): ?Response
    {
        if (!$path) {
            return $this->redirect('/');
        }
        if (in_array('..', $path, true) || in_array('.', $path, true)) {
            throw new ForbiddenException();
        }
        $page = $subpage = null;

        if (!empty($path[0])) {
            $page = $path[0];
        }
        if (!empty($path[1])) {
            $subpage = $path[1];
        }
        $this->set(compact('page', 'subpage'));

        try {
            return $this->render(implode('/', $path));
        } catch (MissingTemplateException $exception) {
            if (Configure::read('debug')) {
                throw $exception;
            }
            throw new NotFoundException();
        }
    }

    public function home()
    {
        $coursesTable = $this->fetchTable('Courses');

        /*
         * Only show published courses on the public homepage.
         * Load published lessons so the homepage stats match
         * the actual course content available to users.
         */
        $query = $coursesTable
            ->find('all')
            ->where([
                'Courses.status' => 'published',
            ])
            ->contain([
                'Tags',
                'Lessons' => function ($query) {
                    return $query->where([
                        'Lessons.status' => 'published',
                    ]);
                },
            ])
            ->orderBy([
                'Courses.display_order' => 'ASC',
            ]);

        $userId = $this->request->getAttribute('identity')?->getIdentifier();
        if ($userId) {
            $query->contain(['Enrolments' => function ($query) use ($userId) {
                return $query->where([
                    'Enrolments.user_id' => $userId,
                    'Enrolments.status !=' => 'withdrawn',
                ]);
            }]);
        }
        $courses = $query->toArray();

        /*
         * Homepage statistics.
         */
        $courseCount = count($courses);

        $lessonCount = 0;

        foreach ($courses as $course) {
            $lessonCount += count($course->lessons ?? []);
        }

        $this->set(compact(
            'courses',
            'courseCount',
            'lessonCount'
        ));
    }

    /**
     * Display a notice for the future recommendation quiz.
     *
     * @return \Cake\Http\Response
     */
    public function recommendationQuiz(): Response
    {
        $this->request->allowMethod(['get']);

        $this->Flash->warning(
            __(
                'The course recommendation quiz is not available yet. ' .
                'Please browse our available courses in the meantime.'
            )
        );

        return $this->redirect([
            'controller' => 'Courses',
            'action' => 'index',
        ]);
    }
}
