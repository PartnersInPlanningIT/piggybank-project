<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Http\Exception\NotFoundException;

/**
 * Courses Controller
 *
 * @property \App\Model\Table\CoursesTable $Courses
 */
class CoursesController extends AppController
{

    public function initialize(): void
    {
        parent::initialize();

        $this->Authentication->allowUnauthenticated(['index']);
    }


/**
     * Index method
     *
     * @return \Cake\Http\Response|null|void
     */
    public function index()
    {
        $search = $this->request->getQuery('search');
        $tag = $this->request->getQuery('tag');

        $options = [];

        if ($search) {
            $options['search'] = $search;
        }

        if ($tag) {
            $options['tag'] = $tag;
        }

        $query = $this->Courses->find('filtered', $options)
            ->contain([
                'Categories',
                'Tags',
                'Lessons',
            ]);

        $courses = $this->paginate($query);

        $tags = $this->Courses->Tags->find()
            ->matching('Courses', function ($query) {
                return $query->where([
                    'Courses.status' => 'published',
                ]);
            })
            ->distinct(['Tags.id'])
            ->orderBy(['Tags.name' => 'ASC'])
            ->all();

        $this->set(compact(
            'courses',
            'tags',
            'search',
            'tag'
        ));
    }

    /**
     * View method
     *
     * @param string|null $id Course id.
     * @return \Cake\Http\Response|null|void
     */
    public function view($id = null)
    {
        $course = $this->Courses->get(
            $id,
            contain: [
                'Categories',
                'Audiences',
                'Tags',
                'Quizzes',
                'CourseBookmarks',
                'CourseCatalogueSummary',
                'CourseRecommendations',
                'CourseReviews',
                'EnrolmentProgressSummary',
                'Enrolments',
                'LessonProgress',
                'Lessons',
                'QuizAttempts',
                'RecommendationOptionCourses',
            ]
        );

        $this->set(compact('course'));
    }

    /**
     * Enrol the current user or resume their existing enrolment.
     *
     * @param string|null $courseSlug Course slug.
     * @return \Cake\Http\Response
     */
    public function enrolOrResume(?string $courseSlug = null)
    {
        $this->request->allowMethod(['post']);

        $identity = $this->request->getAttribute('identity');
        $userId = $identity?->getIdentifier();

        if (!$userId) {
            return $this->redirect([
                'controller' => 'Users',
                'action' => 'login',
            ]);
        }

        $course = $this->Courses->find()
            ->where([
                'Courses.slug' => $courseSlug,
                'Courses.status' => 'published',
            ])
            ->firstOrFail();

        $enrolmentsTable = $this->Courses->Enrolments;

        $enrolment = $enrolmentsTable->find()
            ->where([
                'Enrolments.user_id' => $userId,
                'Enrolments.course_id' => $course->id,
            ])
            ->first();

        /*
         * No existing enrolment — create one.
         */
        if (!$enrolment) {
            $now = new \Cake\I18n\DateTime();

            $enrolment = $enrolmentsTable->newEntity([
                'user_id' => $userId,
                'course_id' => $course->id,
                'status' => 'not_started',
                'enrolled_at' => $now,
                'last_accessed_at' => $now,
            ]);

            $enrolmentsTable->saveOrFail($enrolment);
        }

        /*
         * Existing enrolment — content() handles resuming
         * the correct lesson.
         */
        return $this->redirect([
            'action' => 'content',
            $course->slug,
        ]);
    }

    /**
     * Course content method.
     *
     * Loads a published course, its lessons and lesson blocks,
     * plus the current user's enrolment and lesson progress.
     *
     * @param string|null $courseSlug Course slug.
     * @param string|null $lessonSlug Optional lesson slug.
     * @return \Cake\Http\Response|null|void
     */
    public function content(
        ?string $courseSlug = null,
        ?string $lessonSlug = null
    ) {
        /*
         * Get the currently logged-in user.
         */
        $identity = $this->request->getAttribute('identity');
        $userId = $identity?->getIdentifier();

        if (!$userId) {
            return $this->redirect([
                'controller' => 'Users',
                'action' => 'login',
            ]);
        }

        /*
         * Load:
         *
         * Course
         * ├── Lessons
         * │   └── LessonBlocks
         * └── Current user's Enrolment
         *     └── LessonProgress
         */
        $course = $this->Courses->find()
            ->where([
                'Courses.slug' => $courseSlug,
                'Courses.status' => 'published',
            ])
            ->contain([
                'Lessons' => function ($query) {
                    return $query
                        ->where([
                            'Lessons.status' => 'published',
                        ])
                        ->orderBy([
                            'Lessons.display_order' => 'ASC',
                        ]);
                },

                'Lessons.LessonBlocks' => function ($query) {
                    return $query
                        ->orderBy([
                            'LessonBlocks.display_order' => 'ASC',
                        ]);
                },

                'Enrolments' => function ($query) use ($userId) {
                    return $query
                        ->where([
                            'Enrolments.user_id' => $userId,
                            'Enrolments.status !=' => 'withdrawn',
                        ])
                        ->contain([
                            'LessonProgress' => function ($query) {
                                return $query
                                    ->orderBy([
                                        'LessonProgress.lesson_id' => 'ASC',
                                    ]);
                            },
                        ]);
                },
            ])
            ->firstOrFail();

        /*
         * Because user/course is unique, there should be at most
         * one active enrolment for this user and course.
         */
        $enrolment = $course->enrolments[0] ?? null;

        /*
         * Automatic enrolment is outside the current scope.
         */
        if (!$enrolment) {
            $this->Flash->error(
                __('You are not enrolled in this course.')
            );

            return $this->redirect([
                'action' => 'index',
            ]);
        }

        $lessons = $course->lessons;

        /*
         * Course must contain at least one published lesson.
         */
        if (empty($lessons)) {
            throw new NotFoundException(
                __('This course has no published lessons.')
            );
        }

        /*
         * Determine which lesson should be displayed.
         */
        $currentLesson = null;

        /*
         * If the URL specifies a lesson, find that lesson.
         */
        if ($lessonSlug !== null) {
            foreach ($lessons as $lesson) {
                if ($lesson->slug === $lessonSlug) {
                    $currentLesson = $lesson;
                    break;
                }
            }

            /*
             * Prevent loading a lesson that does not belong
             * to this course.
             */
            if (!$currentLesson) {
                throw new NotFoundException(
                    __('Lesson not found.')
                );
            }
        } else {
            /*
             * No lesson supplied.
             *
             * First try to resume a lesson marked in_progress.
             */
            foreach ($enrolment->lesson_progress as $progress) {
                if ($progress->status === 'in_progress') {
                    foreach ($lessons as $lesson) {
                        if ($lesson->id === $progress->lesson_id) {
                            $currentLesson = $lesson;
                            break 2;
                        }
                    }
                }
            }

            /*
             * If there is nothing to resume, start at Lesson 1.
             */
            $currentLesson ??= $lessons[0];
        }

        /*
         * Convert lesson progress into an easy lookup:
         *
         * $progressByLesson[1]
         * $progressByLesson[2]
         * etc.
         */
        $progressByLesson = [];

        foreach ($enrolment->lesson_progress as $progress) {
            $progressByLesson[$progress->lesson_id] = $progress;
        }

        /*
 * Track access to the current lesson.
 */
        $currentProgress = $progressByLesson[$currentLesson->id] ?? null;

        if ($currentProgress) {
            /*
             * Existing progress:
             * update access time, but never downgrade completed lessons.
             */
            if ($currentProgress->status !== 'completed') {
                $currentProgress->status = 'in_progress';
                $currentProgress->started_at ??= new \Cake\I18n\DateTime();
            }

            $currentProgress->last_accessed_at = new \Cake\I18n\DateTime();

            $this->Courses->Enrolments->LessonProgress
                ->saveOrFail($currentProgress);
        } else {
            /*
             * First time opening this lesson:
             * create its progress record.
             */
            $currentProgress = $this->Courses->Enrolments->LessonProgress
                ->newEntity([
                    'enrolment_id' => $enrolment->id,
                    'lesson_id' => $currentLesson->id,
                    'course_id' => $course->id,
                    'status' => 'in_progress',
                    'resume_offset_seconds' => 0,
                    'started_at' => new \Cake\I18n\DateTime(),
                    'last_accessed_at' => new \Cake\I18n\DateTime(),
                ]);

            $this->Courses->Enrolments->LessonProgress
                ->saveOrFail($currentProgress);

            $progressByLesson[$currentLesson->id] = $currentProgress;
        }

        /*
         * Update enrolment activity.
         */
        $enrolment->last_accessed_at = new \Cake\I18n\DateTime();

        if ($enrolment->status === 'not_started') {
            $enrolment->status = 'in_progress';
            $enrolment->started_at ??= new \Cake\I18n\DateTime();
        }

        $this->Courses->Enrolments->saveOrFail($enrolment);

        /*
         * Calculate completed lesson count.
         */
        $completedLessonCount = 0;

        foreach ($progressByLesson as $progress) {
            if ($progress->status === 'completed') {
                $completedLessonCount++;
            }
        }

        $lessonCount = count($lessons);


        /*
         * These variables will later be used by:
         *
         * templates/Courses/courses_content.php
         */
        $this->set(compact(
            'course',
            'lessons',
            'currentLesson',
            'enrolment',
            'progressByLesson',
            'completedLessonCount',
            'lessonCount'
        ));

        $this->render('courses_content');
    }

    /**
     * Complete the current lesson and advance to the next lesson.
     *
     * @param string|null $courseSlug Course slug.
     * @param string|null $lessonSlug Current lesson slug.
     * @return \Cake\Http\Response
     */
    public function completeLesson(
        ?string $courseSlug = null,
        ?string $lessonSlug = null
    ) {
        $this->request->allowMethod(['post']);

        $identity = $this->request->getAttribute('identity');
        $userId = $identity?->getIdentifier();

        if (!$userId) {
            return $this->redirect([
                'controller' => 'Users',
                'action' => 'login',
            ]);
        }

        /*
         * Load course and published lessons in order.
         */
        $course = $this->Courses->find()
            ->where([
                'Courses.slug' => $courseSlug,
                'Courses.status' => 'published',
            ])
            ->contain([
                'Lessons' => function ($query) {
                    return $query
                        ->where([
                            'Lessons.status' => 'published',
                        ])
                        ->orderBy([
                            'Lessons.display_order' => 'ASC',
                        ]);
                },
                'Enrolments' => function ($query) use ($userId) {
                    return $query->where([
                        'Enrolments.user_id' => $userId,
                        'Enrolments.status !=' => 'withdrawn',
                    ]);
                },
            ])
            ->firstOrFail();

        $enrolment = $course->enrolments[0] ?? null;

        if (!$enrolment) {
            throw new NotFoundException(
                __('Enrolment not found.')
            );
        }

        /*
         * Find the current lesson and its position.
         */
        $currentLesson = null;
        $currentIndex = null;

        foreach ($course->lessons as $index => $lesson) {
            if ($lesson->slug === $lessonSlug) {
                $currentLesson = $lesson;
                $currentIndex = $index;
                break;
            }
        }

        if (!$currentLesson) {
            throw new NotFoundException(
                __('Lesson not found.')
            );
        }

        $lessonProgressTable = $this->Courses
            ->Enrolments
            ->LessonProgress;

        /*
         * Find or create progress for the current lesson.
         */
        $currentProgress = $lessonProgressTable->find()
            ->where([
                'enrolment_id' => $enrolment->id,
                'lesson_id' => $currentLesson->id,
            ])
            ->first();

        if (!$currentProgress) {
            $currentProgress = $lessonProgressTable->newEntity([
                'enrolment_id' => $enrolment->id,
                'lesson_id' => $currentLesson->id,
                'course_id' => $course->id,
                'status' => 'not_started',
                'resume_offset_seconds' => 0,
            ]);
        }

        /*
         * Complete the current lesson.
         */
        $now = new \Cake\I18n\DateTime();

        $currentProgress->status = 'completed';
        $currentProgress->started_at ??= $now;
        $currentProgress->last_accessed_at = $now;
        $currentProgress->completed_at ??= $now;

        $lessonProgressTable->saveOrFail($currentProgress);

        /*
         * Determine whether another lesson exists.
         */
        $nextLesson = $course->lessons[$currentIndex + 1] ?? null;

        if ($nextLesson) {
            /*
             * Course is still in progress.
             */
            $enrolment->status = 'in_progress';
            $enrolment->started_at ??= $now;
            $enrolment->last_accessed_at = $now;

            $this->Courses->Enrolments->saveOrFail($enrolment);

            return $this->redirect([
                'action' => 'content',
                $course->slug,
                $nextLesson->slug,
            ]);
        }

        /*
         * Final lesson completed.
         */
        $enrolment->status = 'completed';
        $enrolment->started_at ??= $now;
        $enrolment->last_accessed_at = $now;
        $enrolment->completed_at ??= $now;

        $this->Courses->Enrolments->saveOrFail($enrolment);

        return $this->redirect([
            'action' => 'content',
            $course->slug,
            $currentLesson->slug,
        ]);
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void
     */
    public function add()
    {
        $course = $this->Courses->newEmptyEntity();

        if ($this->request->is('post')) {
            $course = $this->Courses->patchEntity(
                $course,
                $this->request->getData()
            );

            if ($this->Courses->save($course)) {
                $this->Flash->success(
                    __('The course has been saved.')
                );

                return $this->redirect([
                    'action' => 'index',
                ]);
            }

            $this->Flash->error(
                __('The course could not be saved. Please, try again.')
            );
        }

        $categories = $this->Courses->Categories
            ->find('list', limit: 200)
            ->all();

        $audiences = $this->Courses->Audiences
            ->find('list', limit: 200)
            ->all();

        $tags = $this->Courses->Tags
            ->find('list', limit: 200)
            ->all();

        $this->set(compact(
            'course',
            'categories',
            'audiences',
            'tags'
        ));
    }

    /**
     * Edit method
     *
     * @param string|null $id Course id.
     * @return \Cake\Http\Response|null|void
     */
    public function edit($id = null)
    {
        $course = $this->Courses->get(
            $id,
            contain: [
                'Audiences',
                'Tags',
            ]
        );

        if ($this->request->is([
            'patch',
            'post',
            'put',
        ])) {
            $course = $this->Courses->patchEntity(
                $course,
                $this->request->getData()
            );

            if ($this->Courses->save($course)) {
                $this->Flash->success(
                    __('The course has been saved.')
                );

                return $this->redirect([
                    'action' => 'index',
                ]);
            }

            $this->Flash->error(
                __('The course could not be saved. Please, try again.')
            );
        }

        $categories = $this->Courses->Categories
            ->find('list', limit: 200)
            ->all();

        $audiences = $this->Courses->Audiences
            ->find('list', limit: 200)
            ->all();

        $tags = $this->Courses->Tags
            ->find('list', limit: 200)
            ->all();

        $this->set(compact(
            'course',
            'categories',
            'audiences',
            'tags'
        ));
    }

    /**
     * Delete method
     *
     * @param string|null $id Course id.
     * @return \Cake\Http\Response|null
     */
    public function delete($id = null)
    {
        $this->request->allowMethod([
            'post',
            'delete',
        ]);

        $course = $this->Courses->get($id);

        if ($this->Courses->delete($course)) {
            $this->Flash->success(
                __('The course has been deleted.')
            );
        } else {
            $this->Flash->error(
                __('The course could not be deleted. Please, try again.')
            );
        }

        return $this->redirect([
            'action' => 'index',
        ]);
    }
}
