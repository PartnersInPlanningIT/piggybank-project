<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Course $course
 * @var \App\Model\Entity\Quiz $quiz
 * @var \App\Model\Entity\QuizAttempt $attempt
 * @var \App\Model\Entity\Enrolment $enrolment
 */
$this->Html->css('course-quiz', ['block' => true]);
$this->assign('title', 'Quiz result');

$passed = (bool)$attempt->passed;
?>

<div class="
    quiz-result-page
    <?= $passed ? 'is-passed' : 'is-failed' ?>
">
    <header class="quiz-result-header">
        <p><?= h($course->title) ?></p>

        <h1><?= h($quiz->title) ?> result</h1>

        <h2>
            <?= $passed ? __('Quiz passed') : __('Quiz not passed yet') ?>
        </h2>

        <p class="quiz-result-score">
            <?= h((string)$attempt->score_percentage) ?>%
        </p>

        <p>
            You answered
            <?= h((string)$attempt->correct_count) ?>
            of
            <?= h((string)$attempt->question_count) ?>
            questions correctly.
        </p>

        <p>
            Required score:
            <?= h((string)$attempt->pass_percentage_snapshot) ?>%
        </p>
    </header>

    <section class="quiz-result-answers">
        <h2><?= __('Your answers') ?></h2>

        <?php foreach ($attempt->quiz_responses as $index => $response): ?>
            <article class="quiz-result-answer">
                <h3>
                    <?= h(($index + 1) . '. ' .
                        $response->question_prompt_snapshot) ?>
                </h3>

                <?php
                $selectedOptionIds = [];

                foreach ($response->quiz_response_options as $selectedOption) {
                    $selectedOptionIds[] = (string)$selectedOption->option_id;
                }
                ?>

                <div class="quiz-result-options">

                    <?php foreach (
                        $response->quiz_question->quiz_question_options
                        as $option
                    ): ?>

                        <?php
                        $isSelected = in_array(
                            (string)$option->id,
                            $selectedOptionIds,
                            true
                        );

                        $isCorrect = (
                            $option->option_text ===
                            $response->correct_answer_snapshot
                        );

                        $optionClasses = [
                            'quiz-result-option',
                        ];

                        if ($isCorrect) {
                            $optionClasses[] = 'is-correct';
                        }

                        if ($isSelected) {
                            $optionClasses[] = 'is-selected';
                        }

                        if ($isSelected && !$isCorrect) {
                            $optionClasses[] = 'is-incorrect';
                        }
                        ?>

                        <div class="<?= h(implode(' ', $optionClasses)) ?>">

            <span>
                <?= h($option->option_text) ?>
            </span>

                            <span class="quiz-result-option-status">

                <?php if ($isSelected && $isCorrect): ?>

                    <?= __('Your answer · Correct') ?>

                <?php elseif ($isSelected): ?>

                    <?= __('Your answer') ?>

                <?php elseif ($isCorrect): ?>

                    <?= __('Correct answer') ?>

                <?php endif; ?>

            </span>

                        </div>

                    <?php endforeach; ?>

                </div>

                <?php if (!empty($response->feedback_snapshot)): ?>

                    <p class="quiz-result-feedback">
                        <strong><?= __('Explanation:') ?></strong>

                        <?= h($response->feedback_snapshot) ?>
                    </p>

                <?php endif; ?>
            </article>
        <?php endforeach; ?>
    </section>

    <div class="quiz-result-actions">
        <?= $this->Html->link(
            __('Return to course'),
            [
                'action' => 'content',
                $course->slug,
            ],
            [
                'class' => 'button button-secondary',
            ]
        ) ?>

        <?php if (!$passed): ?>
            <?= $this->Form->postLink(
                __('Retry quiz'),
                [
                    'action' => 'retryQuiz',
                    $course->slug,
                    $attempt->id,
                ],
                [
                    'class' => 'button button-primary',
                    'confirm' => __('Start a new quiz attempt?'),
                ]
            ) ?>
        <?php endif; ?>
    </div>
</div>
