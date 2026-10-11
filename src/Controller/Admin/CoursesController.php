<?php

declare(strict_types=1);

namespace App\Controller\Admin;

use App\Model\Entity\Course;
use Cake\I18n\DateTime;
use Cake\Utility\Text;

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

    /**
     * Create a course.
     *
     * @return \Cake\Http\Response|null|void
     */
    public function add()
    {
        $coursesTable = $this->fetchTable('Courses');

        $categories = $coursesTable->Categories
            ->find('list', keyField: 'id', valueField: 'name')
            ->orderBy([
                'Categories.display_order' => 'ASC',
                'Categories.name' => 'ASC',
            ])
            ->toArray();

        $tags = $coursesTable->Tags
            ->find('list', keyField: 'id', valueField: 'name')
            ->orderBy([
                'Tags.name' => 'ASC',
            ])
            ->toArray();

        /*
         * Read the current order before creating the new course.
         */
        $existingCourses = $coursesTable
            ->find()
            ->select([
                'id',
                'display_order',
            ])
            ->orderBy([
                'display_order' => 'ASC',
                'id' => 'ASC',
            ])
            ->toArray();

        $maximumPosition = count($existingCourses) + 1;

        $positionOptions = [];

        for ($position = 1; $position <= $maximumPosition; $position++) {
            $positionOptions[$position] = $position === $maximumPosition
                ? $position . ' — Last'
                : (string)$position;
        }

        $selectedPosition = $maximumPosition;

        $course = $coursesTable->newEntity([
            'difficulty' => Course::DIFFICULTY_BEGINNER,
            'is_free' => true,
            'status' => Course::STATUS_DRAFT,
            'display_order' => $maximumPosition,
        ], [
            'validate' => false,
        ]);

        if ($this->request->is('post')) {
            $data = $this->request->getData();

            $title = trim((string)($data['title'] ?? ''));

            /*
             * Slugs are generated automatically and are never entered
             * manually by an administrator.
             */
            $data['slug'] = strtolower(Text::slug($title));

            /*
             * Every course is currently free.
             */
            $data['is_free'] = true;

            /*
             * Position is a friendly form field. display_order is the
             * corresponding database field.
             */
            $submittedPosition = filter_var(
                $data['position'] ?? null,
                FILTER_VALIDATE_INT
            );

            if (
                $submittedPosition !== false &&
                $submittedPosition >= 1 &&
                $submittedPosition <= $maximumPosition
            ) {
                $selectedPosition = $submittedPosition;
                $data['display_order'] = $submittedPosition;
            } else {
                $data['display_order'] = $maximumPosition;
            }

            unset($data['position']);

            if (
                ($data['status'] ?? null) ===
                Course::STATUS_PUBLISHED
            ) {
                $data['published_at'] = DateTime::now();

                // Prevent publishing upon creation since no content exists yet
                $course->setError('status', [
                    'requirements' => 'A course must have at least one lesson and one quiz question before it can be published.',
                ]);
            } else {
                $data['published_at'] = null;
            }

            $course = $coursesTable->patchEntity(
                $course,
                $data,
                [
                    'associated' => ['Tags'],
                ]
            );

            if (
                $submittedPosition === false ||
                $submittedPosition < 1 ||
                $submittedPosition > $maximumPosition
            ) {
                $course->setError('position', [
                    'range' =>
                    'Choose a course position between 1 and ' .
                        $maximumPosition . '.',
                ]);
            }

            /*
             * Put duplicate-slug feedback against the visible title
             * field because the slug itself is no longer shown.
             */
            if (
                $data['slug'] !== '' &&
                $coursesTable->exists([
                    'slug' => $data['slug'],
                ])
            ) {
                $course->setError('title', [
                    'unique' =>
                    'A course with this title already exists.',
                ]);
            }

            $identity = $this->Authentication->getIdentity();

            if ($identity !== null) {
                $course->created_by =
                    (string)$identity->getIdentifier();
            }

            if (!$course->hasErrors()) {
                $saved = $coursesTable
                    ->getConnection()
                    ->transactional(function () use (
                        $coursesTable,
                        $course,
                        $existingCourses,
                        $selectedPosition
                    ): bool {
                        if (!$coursesTable->save($course, [
                            'associated' => ['Tags'],
                        ])) {
                            return false;
                        }

                        $orderedCourseIds = array_map(
                            static fn($existingCourse): int =>
                            (int)$existingCourse->id,
                            $existingCourses
                        );

                        array_splice(
                            $orderedCourseIds,
                            $selectedPosition - 1,
                            0,
                            [(int)$course->id]
                        );

                        /*
                         * Normalise course positions to 1, 2, 3...
                         */
                        foreach (
                            $orderedCourseIds as $index => $courseId
                        ) {
                            $coursesTable->updateAll(
                                [
                                    'display_order' => $index + 1,
                                ],
                                [
                                    'id' => $courseId,
                                ]
                            );
                        }

                        return true;
                    });

                if ($saved) {
                    $this->Flash->success(
                        __('The course has been created.')
                    );

                    return $this->redirect([
                        'prefix' => 'Admin',
                        'controller' => 'Courses',
                        'action' => 'index',
                    ]);
                }
            }

            $this->Flash->error(
                __(
                    'The course could not be created. ' .
                        'Please check the form and try again.'
                )
            );
        }

        $this->set([
            'activeNav' => 'admin',
            'activeAdminNav' => 'courses',
            'course' => $course,
            'categories' => $categories,
            'tags' => $tags,
            'positionOptions' => $positionOptions,
            'selectedPosition' => $selectedPosition,
        ]);
    }

    /**
     * Edit a course and its position.
     *
     * @param int $id Course ID.
     * @return \Cake\Http\Response|null|void
     */
    public function edit(int $id)
    {
        $coursesTable = $this->fetchTable('Courses');

        $course = $coursesTable->get($id, contain: [
            'Tags',
        ]);

        $categories = $coursesTable->Categories
            ->find('list', keyField: 'id', valueField: 'name')
            ->orderBy([
                'Categories.display_order' => 'ASC',
                'Categories.name' => 'ASC',
            ])
            ->toArray();

        $tags = $coursesTable->Tags
            ->find('list', keyField: 'id', valueField: 'name')
            ->orderBy([
                'Tags.name' => 'ASC',
            ])
            ->toArray();

        $orderedCourses = $coursesTable
            ->find()
            ->select([
                'id',
                'display_order',
            ])
            ->orderBy([
                'display_order' => 'ASC',
                'id' => 'ASC',
            ])
            ->toArray();

        $orderedCourseIds = array_map(
            static fn($orderedCourse): int =>
            (int)$orderedCourse->id,
            $orderedCourses
        );

        $currentIndex = array_search(
            $id,
            $orderedCourseIds,
            true
        );

        $currentPosition = $currentIndex === false
            ? 1
            : $currentIndex + 1;

        $maximumPosition = count($orderedCourseIds);
        $positionOptions = [];

        for ($position = 1; $position <= $maximumPosition; $position++) {
            $positionOptions[$position] = $position === $maximumPosition
                ? $position . ' — Last'
                : (string)$position;
        }

        $selectedPosition = $currentPosition;
        $originalPublishedAt = $course->published_at;

        if ($this->request->is(['patch', 'post', 'put'])) {
            $data = $this->request->getData();

            $title = trim((string)($data['title'] ?? ''));

            /*
             * Keep the URL synchronized with the title.
             */
            $data['slug'] = strtolower(Text::slug($title));

            /*
             * All courses are free.
             */
            $data['is_free'] = true;

            $submittedPosition = filter_var(
                $data['position'] ?? null,
                FILTER_VALIDATE_INT
            );

            if (
                $submittedPosition !== false &&
                $submittedPosition >= 1 &&
                $submittedPosition <= $maximumPosition
            ) {
                $selectedPosition = $submittedPosition;
                $data['display_order'] = $submittedPosition;
            } else {
                $data['display_order'] = $currentPosition;
            }

            unset($data['position']);

            if (
                ($data['status'] ?? null) ===
                Course::STATUS_PUBLISHED
            ) {
                $data['published_at'] =
                    $originalPublishedAt ?? DateTime::now();
            } elseif (
                ($data['status'] ?? null) ===
                Course::STATUS_DRAFT
            ) {
                $data['published_at'] = null;
            } else {
                /*
                 * An archived course keeps its original publication date.
                 */
                $data['published_at'] = $originalPublishedAt;
            }

            $course = $coursesTable->patchEntity(
                $course,
                $data,
                [
                    'associated' => ['Tags'],
                ]
            );

            if (
                $submittedPosition === false ||
                $submittedPosition < 1 ||
                $submittedPosition > $maximumPosition
            ) {
                $course->setError('position', [
                    'range' =>
                    'Choose a course position between 1 and ' .
                        $maximumPosition . '.',
                ]);
            }

            if (
                $data['slug'] !== '' &&
                $coursesTable->exists([
                    'slug' => $data['slug'],
                    'id !=' => $id,
                ])
            ) {
                $course->setError('title', [
                    'unique' =>
                    'Another course already uses this title.',
                ]);
            }

            // 3. Apply custom validation checks AFTER patching
            if ($course->status === Course::STATUS_PUBLISHED) {
                $publishedLessonCount = $this->fetchTable('Lessons')
                    ->find()
                    ->where(['course_id' => $id, 'status' => 'published'])
                    ->count();

                $quiz = $this->fetchTable('Quizzes')
                    ->find()
                    ->where(['course_id' => $id, 'status' => 'published'])
                    ->first();

                $publishedQuestionCount = 0;
                if ($quiz !== null) {
                    $publishedQuestionCount = $this->fetchTable('QuizQuestions')
                        ->find()
                        ->where(['quiz_id' => $quiz->id])
                        ->count();
                }

                if ($publishedLessonCount < 1 || $publishedQuestionCount < 1) {
                    $course->setError('status', [
                        'requirements' => 'A course must have at least one published lesson and one published quiz question before it can be published.',
                    ]);
                }
            }

            if (!$course->hasErrors()) {
                $saved = $coursesTable
                    ->getConnection()
                    ->transactional(function () use (
                        $coursesTable,
                        $course,
                        $orderedCourseIds,
                        $selectedPosition,
                        $id
                    ): bool {
                        if (!$coursesTable->save($course, [
                            'associated' => ['Tags'],
                        ])) {
                            return false;
                        }

                        /*
                         * Remove the course from its old position.
                         */
                        $reorderedIds = array_values(array_filter(
                            $orderedCourseIds,
                            static fn(int $courseId): bool =>
                            $courseId !== $id
                        ));

                        /*
                         * Insert it into the selected position.
                         */
                        array_splice(
                            $reorderedIds,
                            $selectedPosition - 1,
                            0,
                            [$id]
                        );

                        foreach (
                            $reorderedIds as $index => $courseId
                        ) {
                            $coursesTable->updateAll(
                                [
                                    'display_order' => $index + 1,
                                ],
                                [
                                    'id' => $courseId,
                                ]
                            );
                        }

                        return true;
                    });

                if ($saved) {
                    $this->Flash->success(
                        __('The course details have been updated.')
                    );

                    return $this->redirect([
                        'prefix' => 'Admin',
                        'controller' => 'Courses',
                        'action' => 'view',
                        $course->id,
                    ]);
                }
            }

            $this->Flash->error(
                __(
                    'The course could not be updated. ' .
                        'Please check the form and try again.'
                )
            );
        }

        $this->set([
            'activeNav' => 'admin',
            'activeAdminNav' => 'courses',
            'course' => $course,
            'categories' => $categories,
            'tags' => $tags,
            'positionOptions' => $positionOptions,
            'selectedPosition' => $selectedPosition,
        ]);
    }

    /**
     * Display an admin-only course overview.
     *
     * This action is read-only and does not create learner enrolments,
     * lesson progress or quiz attempts.
     *
     * @param int $id Course ID.
     * @return void
     */
    public function view(int $id): void
    {
        $this->request->allowMethod(['get']);

        $coursesTable = $this->fetchTable('Courses');

        $course = $coursesTable->get($id, contain: [
            'Categories',
            'Tags',
            'Lessons' => [
                'LessonBlocks',
            ],
            'Quizzes' => [
                'QuizQuestions' => [
                    'QuizQuestionOptions',
                ],
            ],
        ]);

        $this->set([
            'activeNav' => 'admin',
            'activeAdminNav' => 'courses',
            'course' => $course,
        ]);
    }
}
