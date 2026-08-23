<?php
declare(strict_types=1);

namespace App\Controller\Admin;

use Cake\Http\Response;

/**
 * Administrator quiz-question management.
 */
class QuizQuestionsController extends AppController
{
    public function index(int $courseId, int $quizId): void
    {
        $this->request->allowMethod(['get']);

        [$course, $quiz] = $this->courseAndQuiz(
            $courseId,
            $quizId
        );

        $questions = $this->fetchTable('QuizQuestions')
            ->find()
            ->where([
                'QuizQuestions.quiz_id' => $quizId,
            ])
            ->contain([
                'QuizQuestionOptions',
                'QuizResponses',
            ])
            ->orderBy([
                'QuizQuestions.display_order' => 'ASC',
                'QuizQuestions.id' => 'ASC',
            ])
            ->all();

        $this->set([
            'activeNav' => 'admin',
            'activeAdminNav' => 'courses',
            'course' => $course,
            'quiz' => $quiz,
            'questions' => $questions,
        ]);
    }

    public function add(int $courseId, int $quizId)
    {
        [$course, $quiz] = $this->courseAndQuiz(
            $courseId,
            $quizId
        );

        $questionsTable = $this->fetchTable('QuizQuestions');
        $orderedIds = $this->orderedQuestionIds($quizId);
        $maximumPosition = count($orderedIds) + 1;
        $selectedPosition = $maximumPosition;

        $question = $questionsTable->newEntity([
            'quiz_id' => $quizId,
            'question_type' => 'single_choice',
            'points' => 1,
            'display_order' => $maximumPosition,
            'is_required' => true,
        ], [
            'validate' => false,
        ]);

        $optionValues = ['', '', '', ''];
        $correctOption = 0;

        if ($this->request->is('post')) {
            $data = $this->request->getData();

            $optionValues = $this->optionValues($data);
            $correctOption = $this->correctOption($data);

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
            }

            $question = $questionsTable->patchEntity($question, [
                'quiz_id' => $quizId,
                'prompt' => trim(
                    (string)($data['prompt'] ?? '')
                ),
                'question_type' => 'single_choice',
                'points' => 1,
                'feedback' => trim(
                    (string)($data['feedback'] ?? '')
                ),
                'display_order' => $maximumPosition,
                'is_required' => true,
            ]);

            $this->validateQuestionForm(
                $question,
                $optionValues,
                $correctOption,
                $submittedPosition,
                $maximumPosition
            );

            if (!$question->hasErrors()) {
                $saved = $questionsTable
                    ->getConnection()
                    ->transactional(function () use (
                        $questionsTable,
                        $question,
                        $optionValues,
                        $correctOption,
                        $orderedIds,
                        $selectedPosition
                    ): bool {
                        if (!$questionsTable->save($question)) {
                            return false;
                        }

                        if (!$this->saveOptions(
                            $questionsTable,
                            $question,
                            $optionValues,
                            $correctOption
                        )) {
                            return false;
                        }

                        array_splice(
                            $orderedIds,
                            $selectedPosition - 1,
                            0,
                            [(int)$question->id]
                        );

                        $this->normaliseQuestionOrder(
                            $questionsTable,
                            $orderedIds
                        );

                        return true;
                    });

                if ($saved) {
                    $this->Flash->success(
                        __('The quiz question has been created.')
                    );

                    return $this->redirect([
                        'prefix' => 'Admin',
                        'controller' => 'QuizQuestions',
                        'action' => 'index',
                        $courseId,
                        $quizId,
                    ]);
                }
            }

            $this->Flash->error(
                __(
                    'The question could not be created. ' .
                    'Please check the form and try again.'
                )
            );
        }

        $this->setFormVariables(
            $course,
            $quiz,
            $question,
            $this->positionOptions($maximumPosition),
            $selectedPosition,
            $optionValues,
            $correctOption
        );
    }

    public function edit(
        int $courseId,
        int $quizId,
        int $questionId
    ) {
        [$course, $quiz] = $this->courseAndQuiz(
            $courseId,
            $quizId
        );

        $questionsTable = $this->fetchTable('QuizQuestions');

        $question = $questionsTable
            ->find()
            ->where([
                'QuizQuestions.id' => $questionId,
                'QuizQuestions.quiz_id' => $quizId,
            ])
            ->contain(['QuizQuestionOptions'])
            ->firstOrFail();

        $options = array_values(
            $question->quiz_question_options ?? []
        );

        $optionValues = [];

        for ($index = 0; $index < 4; $index++) {
            $optionValues[$index] =
                (string)($options[$index]->option_text ?? '');
        }

        $correctOption = 0;

        foreach ($options as $index => $option) {
            if ($option->is_correct && $index < 4) {
                $correctOption = $index;
                break;
            }
        }

        $orderedIds = $this->orderedQuestionIds($quizId);
        $maximumPosition = count($orderedIds);

        $currentIndex = array_search(
            $questionId,
            $orderedIds,
            true
        );

        $currentPosition = $currentIndex === false
            ? 1
            : $currentIndex + 1;

        $selectedPosition = $currentPosition;
        $originalDisplayOrder = (int)$question->display_order;

        if ($this->request->is(['patch', 'post', 'put'])) {
            $data = $this->request->getData();

            $optionValues = $this->optionValues($data);
            $correctOption = $this->correctOption($data);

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
            }

            $question = $questionsTable->patchEntity($question, [
                'prompt' => trim(
                    (string)($data['prompt'] ?? '')
                ),
                'question_type' => 'single_choice',
                'points' => 1,
                'feedback' => trim(
                    (string)($data['feedback'] ?? '')
                ),
                'display_order' => $originalDisplayOrder,
                'is_required' => true,
            ]);

            $this->validateQuestionForm(
                $question,
                $optionValues,
                $correctOption,
                $submittedPosition,
                $maximumPosition
            );

            if (!$question->hasErrors()) {
                $saved = $questionsTable
                    ->getConnection()
                    ->transactional(function () use (
                        $questionsTable,
                        $question,
                        $optionValues,
                        $correctOption,
                        $orderedIds,
                        $selectedPosition,
                        $questionId
                    ): bool {
                        if (!$questionsTable->save($question)) {
                            return false;
                        }

                        if (!$this->saveOptions(
                            $questionsTable,
                            $question,
                            $optionValues,
                            $correctOption
                        )) {
                            return false;
                        }

                        $reorderedIds = array_values(array_filter(
                            $orderedIds,
                            static fn(int $id): bool =>
                                $id !== $questionId
                        ));

                        array_splice(
                            $reorderedIds,
                            $selectedPosition - 1,
                            0,
                            [$questionId]
                        );

                        $this->normaliseQuestionOrder(
                            $questionsTable,
                            $reorderedIds
                        );

                        return true;
                    });

                if ($saved) {
                    $this->Flash->success(
                        __('The quiz question has been updated.')
                    );

                    return $this->redirect([
                        'prefix' => 'Admin',
                        'controller' => 'QuizQuestions',
                        'action' => 'index',
                        $courseId,
                        $quizId,
                    ]);
                }
            }

            $this->Flash->error(
                __(
                    'The question could not be updated. ' .
                    'Please check the form and try again.'
                )
            );
        }

        $this->setFormVariables(
            $course,
            $quiz,
            $question,
            $this->positionOptions($maximumPosition),
            $selectedPosition,
            $optionValues,
            $correctOption
        );
    }

    public function delete(
        int $courseId,
        int $quizId,
        int $questionId
    ): Response {
        $this->request->allowMethod(['post']);

        $this->courseAndQuiz($courseId, $quizId);

        $questionsTable = $this->fetchTable('QuizQuestions');

        $question = $questionsTable
            ->find()
            ->where([
                'QuizQuestions.id' => $questionId,
                'QuizQuestions.quiz_id' => $quizId,
            ])
            ->firstOrFail();

        if ($questionsTable->QuizResponses->exists([
            'question_id' => $questionId,
        ])) {
            $this->Flash->warning(
                __(
                    'This question has learner responses and cannot ' .
                    'be deleted. Edit it or archive the quiz instead.'
                )
            );

            return $this->redirect([
                'prefix' => 'Admin',
                'controller' => 'QuizQuestions',
                'action' => 'index',
                $courseId,
                $quizId,
            ]);
        }

        $deleted = $questionsTable
            ->getConnection()
            ->transactional(function () use (
                $questionsTable,
                $question,
                $questionId
            ): bool {
                $questionsTable->QuizQuestionOptions->deleteAll([
                    'question_id' => $questionId,
                ]);

                return $questionsTable->delete($question);
            });

        if ($deleted) {
            $this->normaliseQuestionOrder(
                $questionsTable,
                $this->orderedQuestionIds($quizId)
            );

            $this->Flash->success(
                __('The quiz question has been deleted.')
            );
        } else {
            $this->Flash->error(
                __('The quiz question could not be deleted.')
            );
        }

        return $this->redirect([
            'prefix' => 'Admin',
            'controller' => 'QuizQuestions',
            'action' => 'index',
            $courseId,
            $quizId,
        ]);
    }

    private function courseAndQuiz(
        int $courseId,
        int $quizId
    ): array {
        $course = $this->fetchTable('Courses')->get($courseId);

        $quiz = $this->fetchTable('Quizzes')
            ->find()
            ->where([
                'Quizzes.id' => $quizId,
                'Quizzes.course_id' => $courseId,
            ])
            ->firstOrFail();

        return [$course, $quiz];
    }

    private function optionValues(array $data): array
    {
        $submitted = $data['options'] ?? [];
        $values = [];

        for ($index = 0; $index < 4; $index++) {
            $values[$index] = trim(
                (string)($submitted[$index]['option_text'] ?? '')
            );
        }

        return $values;
    }

    private function correctOption(array $data): int
    {
        $value = filter_var(
            $data['correct_option'] ?? null,
            FILTER_VALIDATE_INT
        );

        return $value === false ? -1 : $value;
    }

    private function validateQuestionForm(
        object $question,
        array $optionValues,
        int $correctOption,
        mixed $submittedPosition,
        int $maximumPosition
    ): void {
        foreach ($optionValues as $value) {
            if ($value === '') {
                $question->setError('options', [
                    'required' =>
                        'Enter text for all four answer options.',
                ]);
                break;
            }
        }

        if ($correctOption < 0 || $correctOption > 3) {
            $question->setError('correct_option', [
                'required' => 'Choose the correct answer.',
            ]);
        }

        if (
            $submittedPosition === false ||
            $submittedPosition < 1 ||
            $submittedPosition > $maximumPosition
        ) {
            $question->setError('position', [
                'range' =>
                    'Choose a question position between 1 and ' .
                    $maximumPosition . '.',
            ]);
        }
    }

    private function saveOptions(
        object $questionsTable,
        object $question,
        array $optionValues,
        int $correctOption
    ): bool {
        $optionsTable = $questionsTable->QuizQuestionOptions;

        $existingOptions = $optionsTable
            ->find()
            ->where([
                'question_id' => $question->id,
            ])
            ->orderBy([
                'display_order' => 'ASC',
                'id' => 'ASC',
            ])
            ->toArray();

        for ($index = 0; $index < 4; $index++) {
            $option = $existingOptions[$index] ??
                $optionsTable->newEmptyEntity();

            $option = $optionsTable->patchEntity($option, [
                'question_id' => $question->id,
                'option_text' => $optionValues[$index],
                'is_correct' => $index === $correctOption,
                'feedback' => null,
                'display_order' => $index + 1,
            ]);

            if (!$optionsTable->save($option)) {
                return false;
            }
        }

        return true;
    }

    private function orderedQuestionIds(int $quizId): array
    {
        $questions = $this->fetchTable('QuizQuestions')
            ->find()
            ->select(['id'])
            ->where([
                'QuizQuestions.quiz_id' => $quizId,
            ])
            ->orderBy([
                'QuizQuestions.display_order' => 'ASC',
                'QuizQuestions.id' => 'ASC',
            ])
            ->toArray();

        return array_map(
            static fn($question): int => (int)$question->id,
            $questions
        );
    }

    private function positionOptions(int $maximum): array
    {
        $options = [];

        for ($position = 1; $position <= $maximum; $position++) {
            $options[$position] = $position === $maximum
                ? $position . ' — Last'
                : (string)$position;
        }

        return $options;
    }

    private function normaliseQuestionOrder(
        object $questionsTable,
        array $orderedIds
    ): void {
        foreach ($orderedIds as $index => $questionId) {
            $questionsTable->updateAll(
                ['display_order' => 60000 + $index],
                ['id' => $questionId]
            );
        }

        foreach ($orderedIds as $index => $questionId) {
            $questionsTable->updateAll(
                ['display_order' => $index + 1],
                ['id' => $questionId]
            );
        }
    }

    private function setFormVariables(
        object $course,
        object $quiz,
        object $question,
        array $positionOptions,
        int $selectedPosition,
        array $optionValues,
        int $correctOption
    ): void {
        $this->set([
            'activeNav' => 'admin',
            'activeAdminNav' => 'courses',
            'course' => $course,
            'quiz' => $quiz,
            'question' => $question,
            'positionOptions' => $positionOptions,
            'selectedPosition' => $selectedPosition,
            'optionValues' => $optionValues,
            'correctOption' => $correctOption,
        ]);
    }
}
