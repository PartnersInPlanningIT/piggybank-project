<?php

/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Course $course
 * @var \App\Model\Entity\Quiz|null $quiz
 * @var \App\Model\Entity\QuizQuestion[]|\Cake\Collection\CollectionInterface $questions
 */
$this->assign('title', 'Manage quiz questions');
$this->set('activeNav', 'admin');
$this->set('activeAdminNav', 'courses');

$questionList = is_array($questions)
    ? $questions
    : iterator_to_array($questions);
?>

<header class="admin-page-heading">
    <div class="admin-page-heading-copy">
        <?= $this->Html->link(
            '← Manage quiz',
            [
                'prefix' => 'Admin',
                'controller' => 'Quizzes',
                'action' => 'index',
                $course->id,
            ],
            ['class' => 'course-management-back-link']
        ) ?>

        <span class="admin-page-eyebrow">
            <i class="fa-solid fa-list-check" aria-hidden="true"></i>
            <?= h($quiz->title) ?>
        </span>

        <h1 class="admin-page-title">Manage questions</h1>
    </div>

    <div class="course-management-heading-actions">
        <?= $this->Html->link(
            '<i class="fa-solid fa-plus" aria-hidden="true"></i>' .
                '<span>Add question</span>',
            [
                'prefix' => 'Admin',
                'controller' => 'QuizQuestions',
                'action' => 'add',
                $course->id,
                $quiz->id,
            ],
            [
                'class' => 'btn btn-info',
                'escape' => false,
            ]
        ) ?>
    </div>
</header>

<section class="admin-panel course-management-section">
    <div class="admin-panel-header">
        <div>
            <h2 class="admin-panel-title">Questions</h2>

            <p class="admin-panel-description">
                Edit questions, explanations and answer options.
            </p>
        </div>

        <span class="course-management-count">
            <?= count($questionList) ?>
            <?= count($questionList) === 1
                ? 'question'
                : 'questions' ?>
        </span>
    </div>

    <?php if ($questionList === []): ?>
        <div class="admin-empty-state">
            <i class="fa-solid fa-list-check" aria-hidden="true"></i>
            <strong>No questions yet</strong>
            <p>Add the first question to build this quiz.</p>
        </div>
    <?php else: ?>
        <div class="admin-panel-body">
            <ol class="course-management-question-list">
                <?php foreach ($questionList as $question): ?>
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