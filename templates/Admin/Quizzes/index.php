<?php

/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Course $course
 * @var \App\Model\Entity\Quiz|null $quiz
 */

$this->assign('title', 'Manage final quiz');
$this->set('activeNav', 'admin');
$this->set('activeAdminNav', 'courses');

$questions = $quiz?->quiz_questions ?? [];
$attempts = $quiz?->quiz_attempts ?? [];
?>

<header class="admin-page-heading">
    <div class="admin-page-heading-copy">
        <?= $this->Html->link(
            '← Course overview',
            [
                'prefix' => 'Admin',
                'controller' => 'Courses',
                'action' => 'view',
                '#' => 'course-quiz',
                $course->id,
            ],
            ['class' => 'course-management-back-link']
        ) ?>

        <span class="admin-page-eyebrow">
            <i class="fa-solid fa-circle-question" aria-hidden="true"></i>
            <?= h($course->title) ?>
        </span>

        <h1 class="admin-page-title">Manage final quiz</h1>
    </div>
</header>

<?php if ($quiz === null): ?>
    <section class="admin-state-card">
        <span class="admin-state-icon">
            <i class="fa-solid fa-circle-question" aria-hidden="true"></i>
        </span>

        <h2 class="admin-state-title">No final quiz yet</h2>

        <p class="admin-state-copy">
            This course can have one final quiz.
        </p>

        <div class="course-management-bottom-action">
            <?= $this->Html->link(
                'Create final quiz',
                [
                    'prefix' => 'Admin',
                    'controller' => 'Quizzes',
                    'action' => 'add',
                    $course->id,
                ],
                ['class' => 'btn btn-info']
            ) ?>
        </div>
    </section>
<?php else: ?>
    <section class="admin-panel course-management-section">
        <div class="admin-panel-header">
            <div>
                <h2 class="admin-panel-title">
                    <?= h($quiz->title) ?>
                </h2>

                <p class="admin-panel-description">
                    <?= h($quiz->description ?: 'Final course quiz') ?>
                </p>
            </div>

            <span class="admin-status is-<?= h($quiz->status) ?>">
                <?= h($quiz->status) ?>
            </span>
        </div>

        <div class="admin-panel-body">
            <dl class="course-management-details">
                <div>
                    <dt>Pass mark</dt>
                    <dd><?= h(number_format((float)$quiz->pass_percentage, 0)) ?>%</dd>
                </div>

                <div>
                    <dt>Maximum attempts</dt>
                    <dd>
                        <?= $quiz->maximum_attempts === null
                            ? 'Unlimited'
                            : h((string)$quiz->maximum_attempts) ?>
                    </dd>
                </div>

                <div>
                    <dt>Questions</dt>
                    <dd><?= count($questions) ?></dd>
                </div>

                <div>
                    <dt>Learner attempts</dt>
                    <dd><?= count($attempts) ?></dd>
                </div>
            </dl>

            <div class="course-management-item-actions">
                <?= $this->Html->link(
                    '<i class="fa-solid fa-pen" aria-hidden="true"></i>' .
                        '<span>Edit</span>',
                    [
                        'prefix' => 'Admin',
                        'controller' => 'Quizzes',
                        'action' => 'edit',
                        $course->id,
                        $quiz->id,
                    ],
                    [
                        'class' =>
                        'btn btn-sm btn-outline-primary ' .
                            'course-management-edit-button',
                        'escape' => false,
                    ]
                ) ?>

                <?= $this->Form->postLink(
                    'Delete quiz',
                    [
                        'prefix' => 'Admin',
                        'controller' => 'Quizzes',
                        'action' => 'delete',
                        $course->id,
                        $quiz->id,
                    ],
                    [
                        'class' => 'btn btn-sm btn-outline-danger',
                        'confirm' =>
                        'Delete this quiz and all its questions? ' .
                            'This cannot be undone.',
                    ]
                ) ?>
            </div>
        </div>
    </section>


    <section class="admin-panel course-management-section">
        <div class="admin-panel-header">
            <div>
                <h2 class="admin-panel-title">Questions</h2>

                <p class="admin-panel-description">
                    Edit questions, explanations and answer options.
                </p>
            </div>

            <div class="course-management-section-actions">
                <span class="course-management-count">
                    <?= count($questions) ?>
                    <?= count($questions) === 1
                        ? 'question'
                        : 'questions' ?>
                </span>

                <?= $this->Html->link(
                    '<i class="fa-solid fa-plus" aria-hidden="true"></i>' .
                        '<span>Add Question</span>',
                    [
                        'prefix' => 'Admin',
                        'controller' => 'QuizQuestions',
                        'action' => 'add',
                        $course->id,
                        $quiz->id,
                    ],
                    [
                        'class' => 'btn btn-sm btn-secondary',
                        'escape' => false,
                    ]
                ) ?>
            </div>
        </div>

        <?php if ($questions === []): ?>
            <div class="admin-empty-state">
                <i class="fa-solid fa-list-check" aria-hidden="true"></i>
                <strong>No questions yet</strong>
                <p>Add the first question to build this quiz.</p>
            </div>
        <?php else: ?>
            <div class="admin-panel-body">
                <ol class="course-management-question-list">
                    <?php foreach ($questions as $question): ?>
                        <?php
                        $options = $question->quiz_question_options ?? [];
                        $responses = $question->quiz_responses ?? [];
                        ?>

                        <li class="course-management-question">
                            <div class="course-management-question-heading">
                                <span class="course-management-order">
                                    <?= h(
                                        (string)$question->display_order
                                    ) ?>
                                </span>

                                <strong><?= h($question->prompt) ?></strong>
                            </div>

                            <ul class="course-management-option-list">
                                <?php foreach ($options as $option): ?>
                                    <li class="<?=
                                                $option->is_correct
                                                    ? 'is-correct'
                                                    : ''
                                                ?>">
                                        <i
                                            class="<?=
                                                    $option->is_correct
                                                        ? 'fa-solid fa-circle-check'
                                                        : 'fa-regular fa-circle'
                                                    ?>"
                                            aria-hidden="true"></i>

                                        <span>
                                            <?= h($option->option_text) ?>
                                        </span>

                                        <?php if ($option->is_correct): ?>
                                            <strong>Correct</strong>
                                        <?php endif; ?>
                                    </li>
                                <?php endforeach; ?>
                            </ul>

                            <?php if (!empty($question->feedback)): ?>
                                <p class="course-management-feedback">
                                    <strong>Explanation:</strong>
                                    <?= h($question->feedback) ?>
                                </p>
                            <?php endif; ?>

                            <div class="course-management-item-actions">
                                <?= $this->Html->link(
                                    '<i class="fa-solid fa-pen" aria-hidden="true"></i>' .
                                        '<span>Edit</span>',
                                    [
                                        'prefix' => 'Admin',
                                        'controller' => 'QuizQuestions',
                                        'action' => 'edit',
                                        $course->id,
                                        $quiz->id,
                                        $question->id,
                                    ],
                                    [
                                        'class' =>
                                        'btn btn-sm btn-outline-primary ' .
                                            'course-management-edit-button',
                                        'escape' => false,
                                    ]
                                ) ?>

                                <?= $this->Form->postLink(
                                    'Delete',
                                    [
                                        'prefix' => 'Admin',
                                        'controller' => 'QuizQuestions',
                                        'action' => 'delete',
                                        $course->id,
                                        $quiz->id,
                                        $question->id,
                                    ],
                                    [
                                        'class' =>
                                        'btn btn-sm ' .
                                            'btn-outline-danger',
                                        'confirm' =>
                                        'Delete this question and its ' .
                                            'options? This cannot be undone.',
                                    ]
                                ) ?>

                                <?php if ($responses !== []): ?>
                                    <span class="admin-table-secondary">
                                        Learner responses exist; deletion
                                        will be blocked.
                                    </span>
                                <?php endif; ?>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ol>
            </div>
        <?php endif; ?>
    </section>
<?php endif; ?>
