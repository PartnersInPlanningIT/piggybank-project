<?php

declare(strict_types=1);

namespace App\Controller;

use App\Model\Entity\User;
use Cake\Http\Exception\ForbiddenException;
use Cake\Http\Exception\NotFoundException;

/**
 * RecommendationQuiz Controller
 *
 * @property \App\Model\Table\RecommendationQuizTable $RecommendationQuiz
 */
class RecommendationQuizController extends AppController
{

    /**
     * Allow the signed-out deletion confirmation page.
     */
    public function initialize(): void
    {
        parent::initialize();

        $this->Authentication->allowUnauthenticated([
            'index',
            'recommendationQuizResult',
        ]);
    }


    /**
     * Display the recommendation quiz for a course.
     */
    public function index()
    {

        $quiz = $this->RecommendationQuiz->find()
            ->contain([
                'RecommendationQuizQuestions' => function ($query) {
                    return $query
                        ->orderBy([
                            'RecommendationQuizQuestions.id' => 'ASC',
                        ])
                        ->contain([
                            'RecommendationQuizQuestionOptions' => function ($query) {
                                return $query->orderBy([
                                    'RecommendationQuizQuestionOptions.option_id' => 'ASC',
                                ]);
                            },
                        ]);
                }
            ])
            ->first();
        if (!$quiz) {
            $this->Flash->warning(
                __('Recommendation quiz unavailable.')
            );

            return $this->redirect('/');
        }

        $this->set(compact(
            'quiz',
        ));
    }

    public function recommendationQuizResult()
    {
        $this->request->allowMethod(['post']);

        $quiz = $this->RecommendationQuiz->find()
            ->contain([
                'RecommendationQuizQuestions' => function ($query) {
                    return $query->contain(['RecommendationQuizQuestionOptions']);
                },
            ])
            ->first();
        $answers = $this->request->getData();

        foreach (($quiz?->recommendation_quiz_questions ?? []) as $question) {
            $selectedOptionId = $answers[(string)$question->id] ?? null;
            $isValidOption = false;

            foreach ($question->recommendation_quiz_question_options as $option) {
                if ((string)$option->option_id === (string)$selectedOptionId) {
                    $isValidOption = true;
                    break;
                }
            }

            if ($selectedOptionId === null || !$isValidOption) {
                $this->Flash->warning(
                    __('Please select an option for every question before submitting.'),
                );

                return $this->redirect(['action' => 'index']);
            }
        }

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
                'Courses.category_id' => '1',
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

    // /**
    //  * Display a submitted quiz result.
    //  *
    //  * @param string|null $courseSlug Course slug.
    //  * @param int|null $attemptId Attempt ID.
    //  * @return \Cake\Http\Response|null|void
    //  */
    // public function quizResult(
    //     ?string $courseSlug = null,
    //     ?int $attemptId = null
    // ) {
    //     $identity = $this->request->getAttribute('identity');
    //     $userId = $identity?->getIdentifier();

    //     if (!$userId) {
    //         return $this->redirect([
    //             'controller' => 'Auth',
    //             'action' => 'login',
    //         ]);
    //     }

    //     $course = $this->Courses
    //         ->find()
    //         ->where([
    //             'Courses.slug' => $courseSlug,
    //             'Courses.status' => 'published',
    //         ])
    //         ->contain([
    //             'Lessons' => function ($query) {
    //                 return $query
    //                     ->where([
    //                         'Lessons.status' => 'published',
    //                     ])
    //                     ->orderBy([
    //                         'Lessons.display_order' => 'ASC',
    //                     ]);
    //             },

    //             'Enrolments' => function ($query) use ($userId) {
    //                 return $query
    //                     ->where([
    //                         'Enrolments.user_id' => $userId,
    //                         'Enrolments.status !=' => 'withdrawn',
    //                     ])
    //                     ->contain([
    //                         'LessonProgress',
    //                     ]);
    //             },
    //         ])
    //         ->first();

    //     if (!$course) {
    //         throw new NotFoundException(
    //             __('Course not found.')
    //         );
    //     }

    //     $enrolment = $course->enrolments[0] ?? null;

    //     if (!$enrolment) {
    //         throw new NotFoundException(
    //             __('Enrolment not found.')
    //         );
    //     }

    //     $quizAttemptsTable = $this->fetchTable(
    //         'QuizAttempts'
    //     );

    //     $attempt = $quizAttemptsTable
    //         ->find()
    //         ->where([
    //             'QuizAttempts.id' => $attemptId,
    //             'QuizAttempts.course_id' => $course->id,
    //             'QuizAttempts.enrolment_id' => $enrolment->id,
    //             'QuizAttempts.status' => 'submitted',
    //         ])
    //         ->contain([
    //             'Quizzes',
    //             'QuizResponses' => function ($query) {
    //                 return $query
    //                     ->orderBy([
    //                         'QuizResponses.question_id' => 'ASC',
    //                     ])
    //                     ->contain([
    //                         'QuizQuestions' => function ($query) {
    //                             return $query->contain([
    //                                 'QuizQuestionOptions' => function ($query) {
    //                                     return $query->orderBy([
    //                                         'QuizQuestionOptions.display_order' => 'ASC',
    //                                     ]);
    //                                 },
    //                             ]);
    //                         },
    //                         'QuizResponseOptions',
    //                     ]);
    //             },
    //         ])
    //         ->first();

    //     if (!$attempt) {
    //         throw new NotFoundException(
    //             __('Quiz result not found.')
    //         );
    //     }

    //     $quiz = $attempt->quiz;

    //     $lessons = $course->lessons ?? [];
    //     $progressByLesson = [];

    //     foreach (($enrolment->lesson_progress ?? []) as $progress) {
    //         $progressByLesson[$progress->lesson_id] = $progress;
    //     }

    //     $lessonCount = count($lessons);
    //     $completedLessonCount = 0;

    //     foreach ($lessons as $lesson) {
    //         $progress = $progressByLesson[$lesson->id] ?? null;

    //         if ($progress?->status === 'completed') {
    //             $completedLessonCount++;
    //         }
    //     }

    //     $this->set(compact(
    //         'course',
    //         'quiz',
    //         'attempt',
    //         'enrolment',
    //         'lessons',
    //         'progressByLesson',
    //         'lessonCount',
    //         'completedLessonCount'
    //     ));
    // }
}
