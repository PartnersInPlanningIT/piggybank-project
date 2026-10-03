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
    /**
     * Process the recommendation quiz results and provide course recommendations.
     */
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
        $courseTallies = [];

        // Load the mapping table to calculate course scores
        $optionCoursesTable = $this->fetchTable('RecommendationQuizOptionCourses');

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

            // Fetch course mappings for the selected question and option
            $mappedCourses = $optionCoursesTable->find()
                ->where([
                    'question_id' => $question->id,
                    'option_id' => $selectedOptionId
                ])
                ->all();

            // Increment the tally for each mapped course
            foreach ($mappedCourses as $mapping) {
                $cId = $mapping->course_id;
                $courseTallies[$cId] = ($courseTallies[$cId] ?? 0) + 1;
            }
        }

        // Determine which course(s) have the highest score
        $recommendedCourseIds = [];
        if (!empty($courseTallies)) {
            arsort($courseTallies);
            $maxScore = reset($courseTallies); // Get the highest tally value

            foreach ($courseTallies as $cId => $score) {
                if ($score === $maxScore) {
                    $recommendedCourseIds[] = $cId;
                }
            }
        }

        $coursesTable = $this->fetchTable('Courses');

        $query = $coursesTable
            ->find('all')
            ->where([
                'Courses.status' => 'published',
            ]);

        // Filter the query to only include the top-recommended courses
        if (!empty($recommendedCourseIds)) {
            $query->where(['Courses.id IN' => $recommendedCourseIds]);
        } else {
            // Fallback if no courses matched the quiz results
            $query->where(['Courses.id IS' => null]);
        }

        $query->contain([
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
}
