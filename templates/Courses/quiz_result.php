<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Course $course
 * @var \App\Model\Entity\Quiz $quiz
 * @var \App\Model\Entity\QuizAttempt $attempt
 * @var \App\Model\Entity\Enrolment $enrolment
 */

$this->assign('title', 'Quiz result');

$passed = (bool)$attempt->passed;
?>

<div class="quiz-result-page">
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

                <p>
                    <strong><?= __('Your answer:') ?></strong>
                    <?= h($response->answer_text ?: 'No answer') ?>
                </p>

                <p>
                    <?php if ($response->is_correct): ?>
                        <?= __('Correct') ?>
                    <?php else: ?>
                        <?= __('Incorrect') ?>
                    <?php endif; ?>
                </p>

                <?php if (!empty($response->feedback_snapshot)): ?>
                    <p>
                        <?= h($response->feedback_snapshot) ?>
                    </p>
                <?php endif; ?>
            </article>
        <?php endforeach; ?>
    </section>

    <div class="quiz-result-actions">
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
                    'confirm' => __(
                        'Start a new quiz attempt?'
                    ),
                ]
            ) ?>
        <?php endif; ?>

        <?= $this->Html->link(
            __('Return to course'),
            [
                'action' => 'content',
                $course->slug,
            ],
            [
                'class' => 'button button-primary',
            ]
        ) ?>
    </div>
</div>
