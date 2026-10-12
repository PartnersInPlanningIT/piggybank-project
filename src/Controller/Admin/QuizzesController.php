<?php
declare(strict_types=1);

namespace App\Controller\Admin;

use Cake\Http\Response;
use Cake\I18n\DateTime;

/**
 * Administrator final-quiz management.
 */
class QuizzesController extends AppController
{
    /**
     * Display the course’s final quiz.
     */
    public function index(int $courseId): void
    {
        $this->request->allowMethod(['get']);

        $course = $this->fetchTable('Courses')->get($courseId);

        $quiz = $this->fetchTable('Quizzes')
            ->find()
            ->where([
                'Quizzes.course_id' => $courseId,
            ])
            ->contain([
                'QuizQuestions' => [
                    'QuizQuestionOptions',
                ],
                'QuizAttempts',
            ])
            ->first();

        $this->set([
            'activeNav' => 'admin',
            'activeAdminNav' => 'courses',
            'course' => $course,
            'quiz' => $quiz,
        ]);
    }

    /**
     * Create the single final quiz for a course.
     *
     * @return \Cake\Http\Response|null|void
     */
    public function add(int $courseId)
    {
        $coursesTable = $this->fetchTable('Courses');
        $quizzesTable = $this->fetchTable('Quizzes');

        $course = $coursesTable->get($courseId);

        if ($quizzesTable->exists(['course_id' => $courseId])) {
            $this->Flash->warning(
                __('This course already has a final quiz.')
            );

            return $this->redirect([
                'prefix' => 'Admin',
                'controller' => 'Quizzes',
                'action' => 'index',
                $courseId,
            ]);
        }

        $quiz = $quizzesTable->newEntity([
            'course_id' => $courseId,
            'title' => $course->title . ' Knowledge Check',
            'slug' => $course->slug . '-final-quiz',
            'quiz_type' => 'course_final',
            'pass_percentage' => 100,
            'maximum_attempts' => null,
            'shuffle_questions' => false,
            'shuffle_options' => false,
            'status' => 'draft',
        ], [
            'validate' => false,
        ]);

        if ($this->request->is('post')) {
            $data = $this->quizData(
                $this->request->getData(),
                $course,
                null
            );

            $quiz = $quizzesTable->patchEntity($quiz, $data);

            if ($quizzesTable->save($quiz)) {
                $this->Flash->success(
                    __('The final quiz has been created.')
                );

                return $this->redirect([
                    'prefix' => 'Admin',
                    'controller' => 'Quizzes',
                    'action' => 'index',
                    $courseId,
                ]);
            }

            $this->Flash->error(
                __(
                    'The final quiz could not be created. ' .
                    'Please check the form and try again.'
                )
            );
        }

        $this->set([
            'activeNav' => 'admin',
            'activeAdminNav' => 'courses',
            'course' => $course,
            'quiz' => $quiz,
        ]);
    }

    /**
     * Edit the course’s final quiz.
     *
     * @return \Cake\Http\Response|null|void
     */
    public function edit(int $courseId, int $quizId)
    {
        $course = $this->fetchTable('Courses')->get($courseId);
        $quizzesTable = $this->fetchTable('Quizzes');

        $quiz = $quizzesTable
            ->find()
            ->where([
                'Quizzes.id' => $quizId,
                'Quizzes.course_id' => $courseId,
            ])
            ->firstOrFail();

        $originalPublishedAt = $quiz->published_at;

        if ($this->request->is(['patch', 'post', 'put'])) {
            $data = $this->quizData(
                $this->request->getData(),
                $course,
                $originalPublishedAt
            );

            $quiz = $quizzesTable->patchEntity($quiz, $data);

            if ($quiz->status === 'published') {
                $publishedQuestionCount = $this->fetchTable('QuizQuestions')
                        ->find()
                        ->where(['quiz_id' => $quizId])
                        ->count();

                        if ($publishedQuestionCount < 1) {
                    $quiz->setError('status', [
                        'requirements' => 'A quiz must have at least one quiz question before it can be published.',
                    ]);
                }
            }

            if ($quizzesTable->save($quiz)) {
                $this->Flash->success(
                    __('The final quiz has been updated.')
                );

                return $this->redirect([
                    'prefix' => 'Admin',
                    'controller' => 'Quizzes',
                    'action' => 'index',
                    $courseId,
                ]);
            }

            $this->Flash->error(
                __(
                    'The final quiz could not be updated. ' .
                    'Please check the form and try again.'
                )
            );
        }

        $this->set([
            'activeNav' => 'admin',
            'activeAdminNav' => 'courses',
            'course' => $course,
            'quiz' => $quiz,
        ]);
    }

    /**
     * Delete a quiz that has no learner attempts.
     */
    public function delete(
        int $courseId,
        int $quizId
    ): Response {
        $this->request->allowMethod(['post']);

        $quizzesTable = $this->fetchTable('Quizzes');

        $quiz = $quizzesTable
            ->find()
            ->where([
                'Quizzes.id' => $quizId,
                'Quizzes.course_id' => $courseId,
            ])
            ->firstOrFail();

        if ($quizzesTable->QuizAttempts->exists([
            'quiz_id' => $quizId,
        ])) {
            $this->Flash->warning(
                __(
                    'This quiz has learner attempts and cannot be ' .
                    'deleted. Archive it instead.'
                )
            );

            return $this->redirect([
                'prefix' => 'Admin',
                'controller' => 'Quizzes',
                'action' => 'index',
                $courseId,
            ]);
        }

        $deleted = $quizzesTable
            ->getConnection()
            ->transactional(function () use (
                $quizzesTable,
                $quiz,
                $quizId
            ): bool {
                $questionsTable = $quizzesTable->QuizQuestions;
                $optionsTable =
                    $questionsTable->QuizQuestionOptions;

                $questionIds = $questionsTable
                    ->find()
                    ->select(['id'])
                    ->where(['quiz_id' => $quizId])
                    ->all()
                    ->extract('id')
                    ->toList();

                if ($questionIds !== []) {
                    $optionsTable->deleteAll([
                        'question_id IN' => $questionIds,
                    ]);

                    $questionsTable->deleteAll([
                        'quiz_id' => $quizId,
                    ]);
                }

                return $quizzesTable->delete($quiz);
            });

        if ($deleted) {
            $this->Flash->success(
                __('The final quiz has been deleted.')
            );
        } else {
            $this->Flash->error(
                __('The final quiz could not be deleted.')
            );
        }

        return $this->redirect([
            'prefix' => 'Admin',
            'controller' => 'Courses',
            'action' => 'view',
            $courseId,
        ]);
    }

    /**
     * Build fixed and editable quiz values.
     *
     * @param array<string, mixed> $requestData Request data.
     * @param object $course Course entity.
     * @param mixed $originalPublishedAt Original publication time.
     * @return array<string, mixed>
     */
    private function quizData(
        array $requestData,
        object $course,
        mixed $originalPublishedAt
    ): array {
        $status = (string)($requestData['status'] ?? 'draft');

        if ($status === 'published') {
            $publishedAt =
                $originalPublishedAt ?? DateTime::now();
        } elseif ($status === 'archived') {
            $publishedAt = $originalPublishedAt;
        } else {
            $publishedAt = null;
        }

        $maximumAttempts = $requestData['maximum_attempts'] ?? null;

        if ($maximumAttempts === '') {
            $maximumAttempts = null;
        }

        return [
            'course_id' => $course->id,
            'title' => trim(
                (string)($requestData['title'] ?? '')
            ),
            'slug' => $course->slug . '-final-quiz',
            'description' => trim(
                (string)($requestData['description'] ?? '')
            ),
            'quiz_type' => 'course_final',
            'pass_percentage' =>
                $requestData['pass_percentage'] ?? null,
            'maximum_attempts' => $maximumAttempts,
            'shuffle_questions' => false,
            'shuffle_options' => false,
            'status' => $status,
            'published_at' => $publishedAt,
        ];
    }
}
