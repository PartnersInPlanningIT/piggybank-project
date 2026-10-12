<?php
/**
 * Course quiz result.
 *
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Course $course
 * @var \App\Model\Entity\Quiz $quiz
 * @var \App\Model\Entity\QuizAttempt $attempt
 * @var \App\Model\Entity\Enrolment $enrolment
 * @var iterable<\App\Model\Entity\Lesson> $lessons
 * @var array $progressByLesson
 * @var int $lessonCount
 * @var int $completedLessonCount
 */

$this->Html->css('course-content', ['block' => true]);
$this->Html->css('course-quiz', ['block' => true]);
$this->Html->css('certificates', ['block' => true]);

$this->assign('title', 'Quiz result');
$this->set('courseContentLayout', true);

$passed = (bool)$attempt->passed;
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

    <div class="
        quiz-result-page
        <?= $passed ? 'is-passed' : 'is-failed' ?>
    ">

        <header class="quiz-result-header">

            <p>
                <?= h($course->title) ?>
            </p>

            <h1>
                <?= h($quiz->title) ?> result
            </h1>

            <h2>
                <?= $passed
                    ? __('Quiz passed')
                    : __('Quiz not passed yet') ?>
            </h2>

            <p class="quiz-result-score">
                <?= h((string)$attempt->score_percentage) ?>%
            </p>

            <div class="quiz-result-summary">

                <div class="quiz-result-summary-item">
                    <strong>
                        <?= h((string)$attempt->correct_count) ?>
                        /
                        <?= h((string)$attempt->question_count) ?>
                    </strong>

                    <span>
                        <?= __('Correct answers') ?>
                    </span>
                </div>

                <div class="quiz-result-summary-item">
                    <strong>
                        <?= h(
                            (string)$attempt
                                ->pass_percentage_snapshot
                        ) ?>%
                    </strong>

                    <span>
                        <?= __('Required to pass') ?>
                    </span>
                </div>

                <div class="quiz-result-summary-item">
                    <strong>
                        <?= h((string)$attempt->attempt_number) ?>
                    </strong>

                    <span>
                        <?= __('Attempt number') ?>
                    </span>
                </div>

            </div>

        </header>


        <?php if (
            $passed &&
            $enrolment->status === 'completed' &&
            $completedLessonCount === $lessonCount
        ): ?>
            <section class="quiz-completion-notice" aria-labelledby="course-completed-title">
                <span class="quiz-completion-icon" aria-hidden="true">🎉</span>
                <h2 id="course-completed-title">Course completed!</h2>
                <p>
                    You completed all lessons and passed the final quiz for
                    <strong><?= h($course->title) ?></strong>.
                </p>
                <p>
                    Completed on <?= h($enrolment->completed_at?->format('j F Y')) ?>.
                    Your certificate is ready.
                </p>
                <?= $this->Html->link(
                    __('View certificate'),
                    [
                        'controller' => 'Certificates',
                        'action' => 'completion',
                        $course->slug,
                    ],
                    ['class' => 'achievement-button'],
                ) ?>
            </section>

            <section class="quiz-feedback-prompt" aria-labelledby="course-feedback-title">
                <span class="quiz-feedback-icon" aria-hidden="true">★</span>
                <div class="quiz-feedback-copy">
                    <h2 id="course-feedback-title">How was this course?</h2>
                    <p>Your feedback helps us improve our courses for future learners.</p>
                </div>
                <?= $this->Html->link(
                    __('Share feedback'),
                    [
                        'controller' => 'CourseFeedback',
                        'action' => 'edit',
                        $course->slug,
                    ],
                    [
                        'class' => 'achievement-button is-secondary quiz-feedback-button',
                    ],
                ) ?>
            </section>
        <?php endif; ?>

        <section class="quiz-result-answers">

            <h2>
                <?= __('Your answers') ?>
            </h2>

            <?php foreach (
                $attempt->quiz_responses
                as $index => $response
            ): ?>

                <article class="
                    quiz-result-answer
                    <?= $response->is_correct
                    ? 'is-correct'
                    : 'is-incorrect' ?>
                ">

                    <h3 class="quiz-result-question-title">

                        <span class="quiz-result-question-number">
                            <?= h((string)($index + 1)) ?>
                        </span>

                        <span>
                            <?= h(
                                $response
                                    ->question_prompt_snapshot
                            ) ?>
                        </span>

                    </h3>

                    <?php
                    $selectedOptionIds = [];

                    foreach (
                    ($response->quiz_response_options ?? [])
                        as $selectedOption
                    ) {
                        $selectedOptionIds[] =
                            (string)$selectedOption->option_id;
                    }
                    ?>

                    <div class="quiz-result-options">

                        <?php foreach (
                        (
                            $response
                                ->quiz_question
                                ->quiz_question_options
                            ?? []
                        )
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
                                $response
                                    ->correct_answer_snapshot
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

                            <div class="<?= h(
                                implode(' ', $optionClasses)
                            ) ?>">

                                <span>
                                    <?= h($option->option_text) ?>
                                </span>

                                <span
                                    class="quiz-result-option-status"
                                >

                                    <?php if (
                                        $isSelected &&
                                        $isCorrect
                                    ): ?>

                                        <?= __(
                                            'Your answer · Correct'
                                        ) ?>

                                    <?php elseif ($isSelected): ?>

                                        <?= __('Your answer') ?>

                                    <?php elseif ($isCorrect): ?>

                                        <?= __('Correct answer') ?>

                                    <?php endif; ?>

                                </span>

                            </div>

                        <?php endforeach; ?>

                    </div>

                    <?php if (
                        !empty($response->feedback_snapshot)
                    ): ?>

                        <p class="quiz-result-feedback">
                            <strong>
                                <?= __('Explanation:') ?>
                            </strong>

                            <?= h(
                                $response->feedback_snapshot
                            ) ?>
                        </p>

                    <?php endif; ?>

                </article>

            <?php endforeach; ?>

        </section>


        <div class="quiz-result-actions">

            <?php if ($passed): ?>
                <?= $this->Html->link(
                    __('Return to course'),
                    [
                        'controller' => 'Courses',
                        'action' => 'content',
                        $course->slug,
                    ],
                    [
                        'class' => 'button button-secondary',
                    ]
                ) ?>

                <?= $this->Html->link(
                    __('View completion summary'),
                    [
                        'controller' => 'Certificates',
                        'action' => 'completion',
                        $course->slug,
                    ],
                    [
                        'class' => 'button button-primary',
                    ]
                ) ?>

            <?php else: ?>

                <?= $this->Html->link(
                    __('Return to course'),
                    [
                        'controller' => 'Courses',
                        'action' => 'content',
                        $course->slug,
                    ],
                    [
                        'class' => 'button button-secondary',
                    ]
                ) ?>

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

        </div>

    </div>

</div>
