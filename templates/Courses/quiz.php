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
$this->Html->css('course-content', ['block' => true]);
$this->set('courseContentLayout', true);
?>

<div class="course-content-page">

    <?= $this->element(
        'course_content_header',
        compact(
            'course',
            'completedLessonCount',
            'lessonCount'
        )
    ) ?>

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

        <div class="quiz-header-summary">
            <div class="quiz-header-summary-item">
                <strong>
                    <?= h((string)$attempt->attempt_number) ?>
                </strong>

                <span><?= __('Attempt number') ?></span>
            </div>

            <div class="quiz-header-summary-item">
                <strong>
                    <?= h((string)count($quiz->quiz_questions)) ?>
                </strong>

                <span><?= __('Questions') ?></span>
            </div>

            <div class="quiz-header-summary-item">
                <strong>
                    <?= h(number_format((float)$quiz->pass_percentage, 0)) ?>%
                </strong>

                <span><?= __('Required to pass') ?></span>
            </div>
        </div>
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
    <span class="quiz-question-number">
        <?= h((string)($index + 1)) ?>
    </span>

                <span>
        <?= h($question->prompt) ?>
    </span>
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
</div>
