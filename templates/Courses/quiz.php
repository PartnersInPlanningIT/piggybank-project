<?php
/**
 * Final quiz view.
 *
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Course $course
 * @var \App\Model\Entity\Quiz $quiz
 * @var \App\Model\Entity\QuizAttempt $attempt
 * @var \App\Model\Entity\Enrolment $enrolment
 */
$this->Html->css('course-quiz', ['block' => true]);
$this->assign('title', $quiz->title);
?>

<div class="quiz-page">
    <header class="quiz-header">
        <p>
            <?= h($course->title) ?>
        </p>

        <h1>
            <?= h($quiz->title) ?>
        </h1>

        <?php if (!empty($quiz->description)): ?>
            <p>
                <?= h($quiz->description) ?>
            </p>
        <?php endif; ?>

        <p>
            Attempt <?= h((string)$attempt->attempt_number) ?>
            · Pass mark <?= h((string)$quiz->pass_percentage) ?>%
        </p>
    </header>

    <?= $this->Form->create(null, [
        'url' => [
            'controller' => 'Courses',
            'action' => 'submitQuiz',
            $course->slug,
            $attempt->id,
        ],
    ]) ?>

    <?php foreach ($quiz->quiz_questions as $index => $question): ?>
        <fieldset class="quiz-question">
            <legend>
                <?= h(($index + 1) . '. ' . $question->prompt) ?>
            </legend>

            <?php foreach ($question->quiz_question_options as $option): ?>
                <div class="quiz-option">
                    <?= $this->Form->radio(
                        'answers.' . $question->id,
                        [
                            [
                                'value' => $option->id,
                                'text' => $option->option_text,
                            ],
                        ],
                        [
                            'hiddenField' => false,
                            'label' => true,
                        ]
                    ) ?>
                </div>
            <?php endforeach; ?>
        </fieldset>
    <?php endforeach; ?>

    <div class="quiz-actions">
        <?= $this->Html->link(
            __('Back to course'),
            [
                'action' => 'content',
                $course->slug,
            ],
            [
                'class' => 'button button-secondary',
            ]
        ) ?>

        <?= $this->Form->button(
            __('Submit quiz'),
            [
                'type' => 'submit',
                'class' => 'button button-primary',
            ]
        ) ?>
    </div>

    <?= $this->Form->end() ?>
</div>
