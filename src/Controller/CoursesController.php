<?php
declare(strict_types=1);

namespace App\Controller;

use App\Model\Entity\Enrolment;
use App\Model\Entity\User;
use Cake\Http\Exception\ForbiddenException;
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
        $identity = $this->request->getAttribute('identity');
        $userId = $identity?->getIdentifier();
        $search = $this->request->getQuery('search');
        $tag = $this->request->getQuery('tag');

        $options = [];

        if ($search) {
            $options['search'] = $search;
        }

        if ($tag) {
            $options['tag'] = $tag;
        }

        $contain = [
            'Categories',
            'Tags',
            'Lessons' => function ($query) {
                return $query->where(['Lessons.status' => 'published']);
            },
        ];

        /*
         * Only load enrolment information for the current user.
         * Logged-out visitors do not receive enrolment state.
         */
        if ($userId) {
            $contain['Enrolments'] = function ($query) use ($userId) {
                return $query->where([
                    'Enrolments.user_id' => $userId,
                    'Enrolments.status !=' => 'withdrawn',
                ]);
            };
        }

        $query = $this->Courses
            ->find('filtered', $options)
            ->contain($contain);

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
            'tag',
            'userId'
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
     * Enrol the current learner in a course and show it on their dashboard.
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

        if ((string)$identity->get('role') !== User::ROLE_LEARNER) {
            throw new ForbiddenException(__('Only learner accounts can enrol in courses.'));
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
        } elseif ($enrolment->status === Enrolment::STATUS_WITHDRAWN) {
            $enrolment->status = $enrolment->completed_at
                ? Enrolment::STATUS_COMPLETED
                : ($enrolment->started_at ? Enrolment::STATUS_IN_PROGRESS : Enrolment::STATUS_NOT_STARTED);
            $enrolment->last_accessed_at = new \Cake\I18n\DateTime();
            $enrolmentsTable->saveOrFail($enrolment);
        }

        $this->Flash->success(__('This course is now in your learner dashboard.'));

        return $this->redirect([
            'controller' => 'Dashboard',
            'action' => 'index',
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
             * Index the learner's existing lesson progress.
             */
            $resumeProgressByLesson = [];

            foreach ($enrolment->lesson_progress as $progress) {
                $resumeProgressByLesson[$progress->lesson_id] =
                    $progress;
            }

            /*
             * Resume an in-progress lesson first.
             */
            foreach ($lessons as $lesson) {
                $progress =
                    $resumeProgressByLesson[$lesson->id] ?? null;

                if ($progress?->status === 'in_progress') {
                    $currentLesson = $lesson;
                    break;
                }
            }

            /*
             * Otherwise open the first lesson that has not yet
             * been completed.
             */
            if (!$currentLesson) {
                foreach ($lessons as $lesson) {
                    $progress =
                        $resumeProgressByLesson[$lesson->id] ?? null;

                    if ($progress?->status !== 'completed') {
                        $currentLesson = $lesson;
                        break;
                    }
                }
            }

            /*
             * If every lesson is complete, show the final lesson,
             * where the learner can continue to the final quiz.
             */
            if (!$currentLesson) {
                $currentLesson =
                    $lessons[count($lessons) - 1];
            }
        }

        /*
         * Index progress by lesson ID.
         */
        $progressByLesson = [];

        foreach ($enrolment->lesson_progress as $progress) {
            $progressByLesson[$progress->lesson_id] = $progress;
        }

        /*
 * ---------------------------------------------------------
 * COMPLETE EARLIER LESSONS
 * ---------------------------------------------------------
 *
 * Navigating forward through the course implies that the
 * learner has progressed past all earlier lessons.

 * Navigating backwards does not change already-completed
 * lessons.
 */

        $currentLessonIndex = null;

        foreach ($lessons as $index => $lesson) {
            if ($lesson->id === $currentLesson->id) {
                $currentLessonIndex = $index;
                break;
            }
        }

        if ($currentLessonIndex !== null) {
            $lessonProgressTable = $this->Courses
                ->Enrolments
                ->LessonProgress;

            $now = new \Cake\I18n\DateTime();

            for ($index = 0; $index < $currentLessonIndex; $index++) {
                $previousLesson = $lessons[$index];

                $previousProgress =
                    $progressByLesson[$previousLesson->id] ?? null;

                /*
                 * Create missing progress rows for lessons that
                 * were skipped via the sidebar.
                 */
                if (!$previousProgress) {
                    $previousProgress = $lessonProgressTable->newEntity([
                        'enrolment_id' => $enrolment->id,
                        'lesson_id' => $previousLesson->id,
                        'course_id' => $course->id,
                        'status' => 'completed',
                        'resume_offset_seconds' => 0,
                        'started_at' => $now,
                        'last_accessed_at' => $now,
                        'completed_at' => $now,
                    ]);
                } elseif ($previousProgress->status !== 'completed') {
                    /*
                     * Existing earlier lessons are promoted to
                     * completed.
                     */
                    $previousProgress->status = 'completed';
                    $previousProgress->started_at ??= $now;
                    $previousProgress->last_accessed_at = $now;
                    $previousProgress->completed_at ??= $now;
                }

                $lessonProgressTable->saveOrFail(
                    $previousProgress
                );

                $progressByLesson[$previousLesson->id] =
                    $previousProgress;
            }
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

        $allLessonsCompleted = (
            $lessonCount > 0 &&
            $completedLessonCount === $lessonCount
        );

        $quiz = $this->Courses->Quizzes
            ->find()
            ->where([
                'Quizzes.course_id' => $course->id,
                'Quizzes.quiz_type' => 'course_final',
                'Quizzes.status' => 'published',
            ])
            ->first();

        $latestQuizAttempt = null;

        if ($quiz) {
            $latestQuizAttempt = $this->fetchTable('QuizAttempts')
                ->find()
                ->where([
                    'QuizAttempts.quiz_id' => $quiz->id,
                    'QuizAttempts.enrolment_id' => $enrolment->id,
                ])
                ->orderBy([
                    'QuizAttempts.attempt_number' => 'DESC',
                ])
                ->first();
        }

        $this->set(compact(
            'course',
            'lessons',
            'currentLesson',
            'enrolment',
            'progressByLesson',
            'completedLessonCount',
            'lessonCount',
            'allLessonsCompleted',
            'quiz',
            'latestQuizAttempt'
        ));

        $this->render('courses_content');
    }

    /**
     * Display the final quiz for a course.
     *
     * The learner must:
     * - be authenticated
     * - be enrolled in the course
     * - have completed every published lesson
     *
     * @param string|null $courseSlug Course slug.
     * @return \Cake\Http\Response|null|void
     */
    public function quiz(
        ?string $courseSlug = null
    ) {
        $identity = $this->request->getAttribute(
            'identity'
        );

        $userId = $identity?->getIdentifier();

        if (!$userId) {
            return $this->redirect([
                'controller' => 'Auth',
                'action' => 'login',
            ]);
        }

        $course = $this->Courses
            ->find()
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
                    return $query
                        ->where([
                            'Enrolments.user_id' => $userId,
                            'Enrolments.status !=' => 'withdrawn',
                        ])
                        ->contain([
                            'LessonProgress',
                        ]);
                },

                'Quizzes' => function ($query) {
                    return $query
                        ->where([
                            'Quizzes.quiz_type' => 'course_final',
                            'Quizzes.status' => 'published',
                        ])
                        ->contain([
                            'QuizQuestions' => function ($query) {
                                return $query
                                    ->where([
                                        'QuizQuestions.question_type'
                                        => 'single_choice',
                                    ])
                                    ->orderBy([
                                        'QuizQuestions.display_order'
                                        => 'ASC',
                                    ])
                                    ->contain([
                                        'QuizQuestionOptions'
                                        => function ($query) {
                                            return $query
                                                ->orderBy([
                                                    'QuizQuestionOptions.display_order'
                                                    => 'ASC',
                                                ]);
                                        },
                                    ]);
                            },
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

        $enrolment = $course->enrolments[0] ?? null;

        if (!$enrolment) {
            $this->Flash->warning(
                __('Please enrol in this course first.')
            );

            return $this->redirect([
                'action' => 'index',
            ]);
        }

        /*
         * Index lesson progress.
         */
        $progressByLesson = [];

        foreach (
            $enrolment->lesson_progress as $progress
        ) {
            $progressByLesson[$progress->lesson_id] =
                $progress;
        }

        /*
         * All published lessons must be completed.
         */
        foreach ($course->lessons as $lesson) {
            $progress =
                $progressByLesson[$lesson->id] ?? null;

            if (
                !$progress ||
                $progress->status !== 'completed'
            ) {
                $this->Flash->warning(
                    __('Complete all lessons before starting the quiz.')
                );

                return $this->redirect([
                    'action' => 'content',
                    $course->slug,
                ]);
            }
        }

        $quiz = $course->quiz ?? null;

        if (!$quiz) {
            $this->Flash->warning(
                __('This course does not have a quiz available yet.')
            );

            return $this->redirect([
                'action' => 'content',
                $course->slug,
            ]);
        }

        /*
         * Find the learner's current in-progress attempt.
         */
        $quizAttemptsTable = $this->fetchTable(
            'QuizAttempts'
        );

        /*
 * A passed final quiz cannot be started again.
 */
        $passedAttempt = $quizAttemptsTable
            ->find()
            ->where([
                'QuizAttempts.quiz_id' => $quiz->id,
                'QuizAttempts.enrolment_id' => $enrolment->id,
                'QuizAttempts.status' => 'submitted',
                'QuizAttempts.passed' => true,
            ])
            ->orderBy([
                'QuizAttempts.attempt_number' => 'DESC',
            ])
            ->first();

        if ($passedAttempt) {
            $this->Flash->success(
                __(
                    'You have already passed this quiz with a score of {0}%.',
                    $passedAttempt->score_percentage
                )
            );

            return $this->redirect([
                'action' => 'content',
                $course->slug,
            ]);
        }

        $attempt = $quizAttemptsTable
            ->find()
            ->where([
                'QuizAttempts.quiz_id' => $quiz->id,
                'QuizAttempts.enrolment_id'
                => $enrolment->id,
                'QuizAttempts.status' => 'in_progress',
            ])
            ->orderBy([
                'QuizAttempts.attempt_number' => 'DESC',
            ])
            ->first();

        /*
         * Create an attempt if none exists.
         */
        if (!$attempt) {
            $latestAttempt = $quizAttemptsTable
                ->find()
                ->where([
                    'QuizAttempts.quiz_id' => $quiz->id,
                    'QuizAttempts.enrolment_id'
                    => $enrolment->id,
                ])
                ->orderBy([
                    'QuizAttempts.attempt_number'
                    => 'DESC',
                ])
                ->first();

            /*
 * A failed submitted attempt requires an explicit retry
 * request. Opening the quiz URL must not create another
 * attempt automatically.
 */
            if (
                $latestAttempt &&
                $latestAttempt->status === 'submitted' &&
                !$latestAttempt->passed
            ) {
                $retrySessionKey = sprintf(
                    'QuizRetry.%s.%s',
                    $quiz->id,
                    $enrolment->id
                );

                $session = $this->request->getSession();

                $retryAllowed =
                    $session->read($retrySessionKey) === true;

                /*
                 * The permission is single-use.
                 */
                $session->delete($retrySessionKey);

                if (!$retryAllowed) {
                    return $this->redirect([
                        'action' => 'quizResult',
                        $course->slug,
                        $latestAttempt->id,
                    ]);
                }
            }

            $attemptNumber =
                ($latestAttempt?->attempt_number ?? 0) + 1;

            $attempt = $quizAttemptsTable->newEntity([
                'quiz_id' => $quiz->id,
                'course_id' => $course->id,
                'enrolment_id' => $enrolment->id,
                'attempt_number' => $attemptNumber,
                'quiz_title_snapshot' => $quiz->title,
                'pass_percentage_snapshot' => $quiz->pass_percentage,
                'status' => 'in_progress',
                'question_count' => count($quiz->quiz_questions),
                'correct_count' => 0,
                'possible_points' => array_sum(
                    array_map(
                        static fn($question) => (float)$question->points,
                        $quiz->quiz_questions
                    )
                ),
                'earned_points' => 0,
                'started_at' => new \Cake\I18n\DateTime(),
            ]);

            $quizAttemptsTable->saveOrFail(
                $attempt
            );

            /*
             * Create one response row per question.
             */
            $quizResponsesTable = $this->fetchTable(
                'QuizResponses'
            );

            foreach ($quiz->quiz_questions as $question) {
                $correctOption = null;

                foreach (
                    $question->quiz_question_options
                    as $option
                ) {
                    if ($option->is_correct) {
                        $correctOption = $option;
                        break;
                    }
                }

                $response =
                    $quizResponsesTable->newEntity([
                        'attempt_id' => $attempt->id,
                        'question_id' => $question->id,
                        'quiz_id' => $quiz->id,
                        'question_prompt_snapshot'
                        => $question->prompt,
                        'question_type_snapshot'
                        => $question->question_type,
                        'correct_answer_snapshot'
                        => $correctOption?->option_text,
                        'feedback_snapshot'
                        => $question->feedback,
                        'feedback_shown' => false,
                    ]);

                $quizResponsesTable->saveOrFail(
                    $response
                );
            }
        }

        $lessons = $course->lessons;
        $lessonCount = count($lessons);
        $completedLessonCount = 0;

        foreach ($lessons as $lesson) {
            $progress = $progressByLesson[$lesson->id] ?? null;

            if ($progress?->status === 'completed') {
                $completedLessonCount++;
            }
        }

        $this->set(compact(
            'course',
            'quiz',
            'attempt',
            'enrolment',
            'lessons',
            'progressByLesson',
            'lessonCount',
            'completedLessonCount'
        ));
    }

    /**
     * Submit and mark a final course quiz.
     *
     * @param string|null $courseSlug Course slug.
     * @param int|null $attemptId Quiz attempt ID.
     * @return \Cake\Http\Response
     */
    public function submitQuiz(
        ?string $courseSlug = null,
        ?int $attemptId = null
    ) {
        $this->request->allowMethod(['post']);

        $identity = $this->request->getAttribute('identity');
        $userId = $identity?->getIdentifier();

        if (!$userId) {
            return $this->redirect([
                'controller' => 'Auth',
                'action' => 'login',
            ]);
        }

        /*
         * Load the published course and the current learner's
         * active enrolment.
         */
        $course = $this->Courses
            ->find()
            ->where([
                'Courses.slug' => $courseSlug,
                'Courses.status' => 'published',
            ])
            ->contain([
                'Enrolments' => function ($query) use ($userId) {
                    return $query->where([
                        'Enrolments.user_id' => $userId,
                        'Enrolments.status !=' => 'withdrawn',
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

        $enrolment = $course->enrolments[0] ?? null;

        if (!$enrolment) {
            $this->Flash->warning(
                __('Please enrol in this course first.')
            );

            return $this->redirect([
                'action' => 'index',
            ]);
        }

        /*
         * Load the attempt and ensure that it belongs to this
         * enrolment and course.
         */
        $quizAttemptsTable = $this->fetchTable('QuizAttempts');

        $attempt = $quizAttemptsTable
            ->find()
            ->where([
                'QuizAttempts.id' => $attemptId,
                'QuizAttempts.course_id' => $course->id,
                'QuizAttempts.enrolment_id' => $enrolment->id,
                'QuizAttempts.status' => 'in_progress',
            ])
            ->contain([
                'Quizzes' => function ($query) {
                    return $query->contain([
                        'QuizQuestions' => function ($query) {
                            return $query
                                ->where([
                                    'QuizQuestions.question_type'
                                    => 'single_choice',
                                ])
                                ->orderBy([
                                    'QuizQuestions.display_order'
                                    => 'ASC',
                                ])
                                ->contain([
                                    'QuizQuestionOptions',
                                ]);
                        },
                    ]);
                },
                'QuizResponses',
            ])
            ->first();

        if (!$attempt) {
            $this->Flash->error(
                __('This quiz attempt is unavailable or has already been submitted.')
            );

            return $this->redirect([
                'action' => 'content',
                $course->slug,
            ]);
        }

        $quiz = $attempt->quiz;
        $answers = $this->request->getData('answers');

        if (!is_array($answers)) {
            $answers = [];
        }

        /*
         * Index responses by question ID.
         */
        $responsesByQuestion = [];

        foreach ($attempt->quiz_responses as $response) {
            $responsesByQuestion[(string)$response->question_id] =
                $response;
        }

        /*
         * Validate every answer before changing the database.
         */
        $markedAnswers = [];

        foreach ($quiz->quiz_questions as $question) {
            $questionKey = (string)$question->id;
            $selectedOptionId = $answers[$questionKey] ?? null;

            if (!$selectedOptionId) {
                $this->Flash->warning(
                    __('Please answer every question before submitting.')
                );

                return $this->redirect([
                    'action' => 'quiz',
                    $course->slug,
                ]);
            }

            $selectedOption = null;

            foreach ($question->quiz_question_options as $option) {
                if ((string)$option->id === (string)$selectedOptionId) {
                    $selectedOption = $option;
                    break;
                }
            }

            /*
             * This also prevents an option belonging to another
             * question from being submitted.
             */
            if (!$selectedOption) {
                $this->Flash->error(
                    __('One of the submitted answers is invalid.')
                );

                return $this->redirect([
                    'action' => 'quiz',
                    $course->slug,
                ]);
            }

            $response = $responsesByQuestion[$questionKey] ?? null;

            if (!$response) {
                $this->Flash->error(
                    __('A quiz response record is missing.')
                );

                return $this->redirect([
                    'action' => 'quiz',
                    $course->slug,
                ]);
            }

            $markedAnswers[] = [
                'question' => $question,
                'option' => $selectedOption,
                'response' => $response,
            ];
        }

        $quizResponsesTable = $this->fetchTable('QuizResponses');
        $quizResponseOptionsTable =
            $this->fetchTable('QuizResponseOptions');

        $connection = $quizAttemptsTable->getConnection();

        try {
            $connection->transactional(
                function () use (
                    $markedAnswers,
                    $quizResponsesTable,
                    $quizResponseOptionsTable,
                    $quizAttemptsTable,
                    $attempt,
                    $quiz,
                    $enrolment
                ) {
                    $correctCount = 0;
                    $earnedPoints = 0.0;
                    $possiblePoints = 0.0;
                    $now = new \Cake\I18n\DateTime();

                    foreach ($markedAnswers as $markedAnswer) {
                        $question = $markedAnswer['question'];
                        $option = $markedAnswer['option'];
                        $response = $markedAnswer['response'];

                        $isCorrect = (bool)$option->is_correct;
                        $questionPoints = (float)$question->points;
                        $pointsAwarded =
                            $isCorrect ? $questionPoints : 0.0;

                        $possiblePoints += $questionPoints;
                        $earnedPoints += $pointsAwarded;

                        if ($isCorrect) {
                            $correctCount++;
                        }

                        $response->answer_text =
                            $option->option_text;

                        $response->is_correct = $isCorrect;
                        $response->points_awarded =
                            $pointsAwarded;

                        /*
                         * Prefer option-specific feedback when it
                         * exists; otherwise retain question feedback.
                         */
                        $response->feedback_snapshot =
                            $option->feedback
                                ?: $question->feedback;

                        $response->feedback_shown = false;
                        $response->answered_at = $now;

                        $quizResponsesTable->saveOrFail(
                            $response
                        );

                        /*
                         * Record the selected option in the
                         * quiz_response_options junction table.
                         */
                        $quizResponseOptionsTable->deleteAll([
                            'response_id' => $response->id,
                        ]);

                        $responseOption =
                            $quizResponseOptionsTable->newEntity([
                                'response_id' => $response->id,
                                'option_id' => $option->id,
                                'question_id' => $question->id,
                                'option_text_snapshot'
                                => $option->option_text,
                                'was_correct_snapshot'
                                => $isCorrect,
                            ]);

                        $quizResponseOptionsTable->saveOrFail(
                            $responseOption
                        );
                    }

                    $scorePercentage = $possiblePoints > 0
                        ? round(
                            ($earnedPoints / $possiblePoints) * 100,
                            2
                        )
                        : 0.0;

                    $passPercentage =
                        (float)$attempt->pass_percentage_snapshot;

                    $passed =
                        $scorePercentage >= $passPercentage;

                    $attempt->status = 'submitted';
                    $attempt->question_count =
                        count($markedAnswers);

                    $attempt->correct_count = $correctCount;
                    $attempt->possible_points = $possiblePoints;
                    $attempt->earned_points = $earnedPoints;
                    $attempt->score_percentage =
                        $scorePercentage;

                    $attempt->passed = $passed;
                    $attempt->submitted_at = $now;

                    $quizAttemptsTable->saveOrFail($attempt);

                    /*
                     * Only passing the final quiz completes the
                     * course enrolment.
                     */
                    if ($passed) {
                        $enrolment->status = 'completed';
                        $enrolment->completed_at = $now;
                        $enrolment->last_accessed_at = $now;

                        $quizAttemptsTable
                            ->Enrolments
                            ->saveOrFail($enrolment);

                        /*
                         * Course completion earns one durable certificate.
                         * The table method is idempotent, so retrying a
                         * request cannot issue duplicates.
                         */
                        $quizAttemptsTable
                            ->Enrolments
                            ->Certificates
                            ->issueForEnrolment(
                                (int)$enrolment->id,
                                $now,
                            );
                    }
                }
            );
        } catch (\Throwable $exception) {
            $this->Flash->error(
                __('The quiz could not be submitted. Please try again.')
            );

            return $this->redirect([
                'action' => 'quiz',
                $course->slug,
            ]);
        }

        if ($attempt->passed) {
            $this->Flash->success(
                __(
                    'Congratulations! You passed with a score of {0}%.',
                    $attempt->score_percentage
                )
            );
        } else {
            $this->Flash->warning(
                __(
                    'You scored {0}%. You need {1}% to pass.',
                    $attempt->score_percentage,
                    $attempt->pass_percentage_snapshot
                )
            );
        }

        return $this->redirect([
            'action' => 'quizResult',
            $course->slug,
            $attempt->id,
        ]);
    }

    /**
     * Display a submitted quiz result.
     *
     * @param string|null $courseSlug Course slug.
     * @param int|null $attemptId Attempt ID.
     * @return \Cake\Http\Response|null|void
     */
    public function quizResult(
        ?string $courseSlug = null,
        ?int $attemptId = null
    ) {
        $identity = $this->request->getAttribute('identity');
        $userId = $identity?->getIdentifier();

        if (!$userId) {
            return $this->redirect([
                'controller' => 'Auth',
                'action' => 'login',
            ]);
        }

        $course = $this->Courses
            ->find()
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
                    return $query
                        ->where([
                            'Enrolments.user_id' => $userId,
                            'Enrolments.status !=' => 'withdrawn',
                        ])
                        ->contain([
                            'LessonProgress',
                        ]);
                },
            ])
            ->first();

        if (!$course) {
            throw new NotFoundException(
                __('Course not found.')
            );
        }

        $enrolment = $course->enrolments[0] ?? null;

        if (!$enrolment) {
            throw new NotFoundException(
                __('Enrolment not found.')
            );
        }

        $quizAttemptsTable = $this->fetchTable(
            'QuizAttempts'
        );

        $attempt = $quizAttemptsTable
            ->find()
            ->where([
                'QuizAttempts.id' => $attemptId,
                'QuizAttempts.course_id' => $course->id,
                'QuizAttempts.enrolment_id' => $enrolment->id,
                'QuizAttempts.status' => 'submitted',
            ])
            ->contain([
                'Quizzes',
                'QuizResponses' => function ($query) {
                    return $query
                        ->orderBy([
                            'QuizResponses.question_id' => 'ASC',
                        ])
                        ->contain([
                            'QuizQuestions' => function ($query) {
                                return $query->contain([
                                    'QuizQuestionOptions' => function ($query) {
                                        return $query->orderBy([
                                            'QuizQuestionOptions.display_order' => 'ASC',
                                        ]);
                                    },
                                ]);
                            },
                            'QuizResponseOptions',
                        ]);
                },
            ])
            ->first();

        if (!$attempt) {
            throw new NotFoundException(
                __('Quiz result not found.')
            );
        }

        $quiz = $attempt->quiz;

        $lessons = $course->lessons ?? [];
        $progressByLesson = [];

        foreach (($enrolment->lesson_progress ?? []) as $progress) {
            $progressByLesson[$progress->lesson_id] = $progress;
        }

        $lessonCount = count($lessons);
        $completedLessonCount = 0;

        foreach ($lessons as $lesson) {
            $progress = $progressByLesson[$lesson->id] ?? null;

            if ($progress?->status === 'completed') {
                $completedLessonCount++;
            }
        }

        $this->set(compact(
            'course',
            'quiz',
            'attempt',
            'enrolment',
            'lessons',
            'progressByLesson',
            'lessonCount',
            'completedLessonCount'
        ));
    }

    /**
     * Authorise creation of a new attempt after a failed quiz.
     *
     * @param string|null $courseSlug Course slug.
     * @param int|null $attemptId Failed attempt ID.
     * @return \Cake\Http\Response
     */
    public function retryQuiz(
        ?string $courseSlug = null,
        ?int $attemptId = null
    ) {
        $this->request->allowMethod(['post']);

        $identity = $this->request->getAttribute('identity');
        $userId = $identity?->getIdentifier();

        if (!$userId) {
            return $this->redirect([
                'controller' => 'Auth',
                'action' => 'login',
            ]);
        }

        $course = $this->Courses
            ->find()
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
                    return $query
                        ->where([
                            'Enrolments.user_id' => $userId,
                            'Enrolments.status !=' => 'withdrawn',
                        ])
                        ->contain([
                            'LessonProgress',
                        ]);
                },
            ])
            ->first();

        if (!$course) {
            throw new NotFoundException(
                __('Course not found.')
            );
        }

        $enrolment = $course->enrolments[0] ?? null;

        if (!$enrolment) {
            throw new NotFoundException(
                __('Enrolment not found.')
            );
        }

        $quizAttemptsTable = $this->fetchTable(
            'QuizAttempts'
        );

        /*
         * The requested attempt must be a failed, submitted attempt
         * belonging to the current learner's enrolment.
         */
        $failedAttempt = $quizAttemptsTable
            ->find()
            ->where([
                'QuizAttempts.id' => $attemptId,
                'QuizAttempts.course_id' => $course->id,
                'QuizAttempts.enrolment_id' => $enrolment->id,
                'QuizAttempts.status' => 'submitted',
                'QuizAttempts.passed' => false,
            ])
            ->contain([
                'Quizzes',
            ])
            ->first();

        if (!$failedAttempt) {
            $this->Flash->error(
                __('This quiz attempt cannot be retried.')
            );

            return $this->redirect([
                'action' => 'content',
                $course->slug,
            ]);
        }

        $quiz = $failedAttempt->quiz;

        /*
         * Do not retry an older failure if a later attempt already
         * exists.
         */
        $latestAttempt = $quizAttemptsTable
            ->find()
            ->where([
                'QuizAttempts.quiz_id' => $quiz->id,
                'QuizAttempts.enrolment_id' => $enrolment->id,
            ])
            ->orderBy([
                'QuizAttempts.attempt_number' => 'DESC',
            ])
            ->first();

        if (!$latestAttempt || $latestAttempt->id !== $failedAttempt->id) {
            $this->Flash->warning(
                __('A newer quiz attempt already exists.')
            );

            return $this->redirect([
                'action' => 'quiz',
                $course->slug,
            ]);
        }

        /*
         * Respect maximum_attempts when it is configured.
         * NULL means unlimited attempts.
         */
        if (
            $quiz->maximum_attempts !== null &&
            (int)$latestAttempt->attempt_number >=
            (int)$quiz->maximum_attempts
        ) {
            $this->Flash->warning(
                __('You have reached the maximum number of attempts.')
            );

            return $this->redirect([
                'action' => 'quizResult',
                $course->slug,
                $failedAttempt->id,
            ]);
        }

        $retrySessionKey = sprintf(
            'QuizRetry.%s.%s',
            $quiz->id,
            $enrolment->id
        );

        $this->request
            ->getSession()
            ->write($retrySessionKey, true);

        return $this->redirect([
            'action' => 'quiz',
            $course->slug,
        ]);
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
            $enrolment->last_accessed_at = $now;

            if ($enrolment->status !== 'completed') {
                $enrolment->status = 'in_progress';
                $enrolment->started_at ??= $now;
            }

            $this->Courses->Enrolments->saveOrFail($enrolment);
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
         * The course itself remains in progress until the learner
         * successfully completes the final quiz.
         */

        $enrolment->last_accessed_at = $now;

        if ($enrolment->status !== 'completed') {
            $enrolment->status = 'in_progress';
            $enrolment->started_at ??= $now;
            $enrolment->completed_at = null;
        }

        $this->Courses->Enrolments->saveOrFail(
            $enrolment
        );

        return $this->redirect([
            'action' => 'quiz',
            $course->slug,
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
