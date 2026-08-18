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

        $this->Authentication->allowUnauthenticated([
            'index',
            'enrol',
        ]);    }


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
     * Enrol the current user in a course, or resume it if already enrolled.
     *
     * @param string|null $courseSlug Course slug.
     * @return \Cake\Http\Response
     */
    public function enrol(?string $courseSlug = null)
    {
        $this->request->allowMethod(['post']);

        $identity = $this->request->getAttribute('identity');
        $userId = $identity?->getIdentifier();

        if (!$userId) {
            $this->request->getSession()->write(
                'PendingCourse.slug',
                $courseSlug
            );

            return $this->redirect([
                'controller' => 'Auth',
                'action' => 'login',
            ]);
        }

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
            ])
            ->first();

        if (!$course) {
            $this->Flash->error(
                __('This course is no longer available.')
            );

            return $this->redirect([
                'action' => 'index',
            ]);
        }

        if (empty($course->lessons)) {
            $this->Flash->warning(
                __('This course does not have any lessons available yet.')
            );

            return $this->redirect([
                'action' => 'index',
            ]);
        }

        $enrolmentsTable = $this->Courses->Enrolments;

        $enrolment = $enrolmentsTable->find()
            ->where([
                'Enrolments.user_id' => $userId,
                'Enrolments.course_id' => $course->id,
            ])
            ->first();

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
        $identity = $this->request->getAttribute('identity');
        $userId = $identity?->getIdentifier();

        if (!$userId) {
            return $this->redirect([
                'controller' => 'Auth',
                'action' => 'login',
            ]);
        }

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

        $enrolment = $course->enrolments[0] ?? null;

        $session = $this->request->getSession();
        $pendingCourseSlug = $session->read('PendingCourse.slug');

        if (
            !$enrolment &&
            $pendingCourseSlug === $course->slug
        ) {
            $now = new \Cake\I18n\DateTime();

            $enrolment = $this->Courses->Enrolments->newEntity([
                'user_id' => $userId,
                'course_id' => $course->id,
                'status' => 'not_started',
                'enrolled_at' => $now,
                'last_accessed_at' => $now,
            ]);

            $this->Courses->Enrolments->saveOrFail($enrolment);

            $enrolment->lesson_progress = [];

            $session->delete('PendingCourse.slug');
        }

        if (!$enrolment) {
            $this->Flash->warning(
                __('Please enrol in this course before accessing its lessons.')
            );

            return $this->redirect([
                'action' => 'index',
            ]);
        }

        $lessons = $course->lessons;


        if (empty($lessons)) {
            $this->Flash->warning(
                __('This course does not have any lessons available yet.')
            );

            return $this->redirect([
                'action' => 'index',
            ]);
        }

        $currentLesson = null;

        if ($lessonSlug !== null) {
            foreach ($lessons as $lesson) {
                if ($lesson->slug === $lessonSlug) {
                    $currentLesson = $lesson;
                    break;
                }
            }

            if (!$currentLesson) {
                throw new NotFoundException(
                    __('Lesson not found.')
                );
            }
        } else {
            /*
             * No lesson supplied:
             * resume an in-progress lesson first.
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
             * Otherwise start at the first lesson.
             */
            $currentLesson ??= $lessons[0];
        }

        /*
         * Index progress by lesson ID.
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
            if ($currentProgress->status !== 'completed') {
                $currentProgress->status = 'in_progress';
                $currentProgress->started_at ??= new \Cake\I18n\DateTime();
            }

            $currentProgress->last_accessed_at = new \Cake\I18n\DateTime();

            $this->Courses->Enrolments->LessonProgress
                ->saveOrFail($currentProgress);
        } else {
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
         * Calculate course progress.
         */
        $completedLessonCount = 0;

        foreach ($progressByLesson as $progress) {
            if ($progress->status === 'completed') {
                $completedLessonCount++;
            }
        }

        $lessonCount = count($lessons);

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
    )
    {
        $this->request->allowMethod(['post']);

        $identity = $this->request->getAttribute('identity');
        $userId = $identity?->getIdentifier();

        if (!$userId) {
            return $this->redirect([
                'controller' => 'Auth',
                'action' => 'login',
            ]);
        }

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
         * Defensive check in case a course loses all lessons
         * after enrolment.
         */
        if (empty($course->lessons)) {
            $this->Flash->error(__('This course does not have any lessons available yet.'));
            return $this->redirect([
                'action' => 'index',
            ]);
        }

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

        $now = new \Cake\I18n\DateTime();

        $currentProgress->status = 'completed';
        $currentProgress->started_at ??= $now;
        $currentProgress->last_accessed_at = $now;
        $currentProgress->completed_at ??= $now;

        $lessonProgressTable->saveOrFail($currentProgress);

        $nextLesson = $course->lessons[$currentIndex + 1] ?? null;

        if ($nextLesson) {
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
  *
  * Completing the course should guarantee that every
  * published lesson in the course is marked completed.
  */
        foreach ($course->lessons as $lesson) {
            $progress = $lessonProgressTable->find()
                ->where([
                    'enrolment_id' => $enrolment->id,
                    'lesson_id' => $lesson->id,
                ])
                ->first();

            if (!$progress) {
                $progress = $lessonProgressTable->newEntity([
                    'enrolment_id' => $enrolment->id,
                    'lesson_id' => $lesson->id,
                    'course_id' => $course->id,
                    'status' => 'completed',
                    'resume_offset_seconds' => 0,
                    'started_at' => $now,
                    'last_accessed_at' => $now,
                    'completed_at' => $now,
                ]);
            } else {
                $progress->status = 'completed';
                $progress->started_at ??= $now;
                $progress->last_accessed_at = $now;
                $progress->completed_at ??= $now;
            }

            $lessonProgressTable->saveOrFail($progress);
        }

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
