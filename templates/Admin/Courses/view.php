<?php

/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Course $course
 */

$this->assign('title', $course->title);
$this->set('activeNav', 'admin');
$this->set('activeAdminNav', 'courses');

$lessons = $course->lessons ?? [];
$quiz = $course->quiz ?? null;
$tags = $course->tags ?? [];
?>

<header class="admin-page-heading">
    <div class="admin-page-heading-copy">
        <?= $this->Html->link(
            '← All courses',
            [
                'prefix' => 'Admin',
                'controller' => 'Courses',
                'action' => 'index',
            ],
            [
                'class' => 'course-management-back-link',
            ]
        ) ?>

        <span class="admin-page-eyebrow">
            <i class="fa-solid fa-book-open" aria-hidden="true"></i>
            Course overview
        </span>

        <h1 class="admin-page-title">
            <?= h($course->title) ?>
        </h1>

        <p class="admin-page-description">
            <?= h($course->short_description) ?>
        </p>
    </div>
</header>

<section class="course-management-summary-grid">
    <article class="admin-kpi-card">
        <div class="admin-kpi-heading">
            <p class="admin-kpi-label">Course status</p>

            <span class="admin-kpi-icon">
                <i class="fa-solid fa-circle-check" aria-hidden="true"></i>
            </span>
        </div>

        <div class="course-management-summary-value">
            <span class="admin-status is-<?= h($course->status) ?>">
                <?= h($course->status) ?>
            </span>
        </div>

        <p class="admin-kpi-meta">
            Current learner-facing publication state
        </p>
    </article>

    <article class="admin-kpi-card">
        <div class="admin-kpi-heading">
            <p class="admin-kpi-label">Lessons</p>

            <span class="admin-kpi-icon">
                <i class="fa-solid fa-list" aria-hidden="true"></i>
            </span>
        </div>

        <div class="admin-kpi-value">
            <?= count($lessons) ?>
        </div>

        <p class="admin-kpi-meta">
            Lessons currently attached to this course
        </p>
    </article>

    <article class="admin-kpi-card">
        <div class="admin-kpi-heading">
            <p class="admin-kpi-label">Final quiz</p>

            <span class="admin-kpi-icon">
                <i class="fa-solid fa-circle-question" aria-hidden="true"></i>
            </span>
        </div>

        <div class="course-management-summary-value">
            <?php if ($quiz !== null): ?>
                <span class="admin-status is-<?= h($quiz->status) ?>">
                    <?= h($quiz->status) ?>
                </span>
            <?php else: ?>
                <span class="admin-status is-draft">
                    Not created
                </span>
            <?php endif; ?>
        </div>

        <p class="admin-kpi-meta">
            <?= $quiz !== null
                ? count($quiz->quiz_questions ?? []) . ' questions'
                : 'No quiz is currently attached' ?>
        </p>
    </article>
</section>

<section class="admin-panel course-management-section">
    <div class="admin-panel-header">
        <div>
            <h2 class="admin-panel-title">
                Course details
            </h2>

            <p class="admin-panel-description">
                General information shown in the course catalogue.
            </p>
        </div>

        <div class="course-management-section-actions">
            <?= $this->Html->link(
                '<i class="fa-solid fa-pen" aria-hidden="true"></i>' .
                    '<span>Edit</span>',
                [
                    'prefix' => 'Admin',
                    'controller' => 'Courses',
                    'action' => 'edit',
                    $course->id,
                ],
                [
                    'class' =>
                    'btn btn-sm btn-outline-primary ' .
                        'course-management-edit-button',
                    'escape' => false,
                ]
            ) ?>
        </div>
    </div>

    <div class="admin-panel-body">
        <dl class="course-management-details">
            <div>
                <dt>Topic</dt>
                <dd>
                    <?= h($course->category?->name ?? 'Uncategorised') ?>
                </dd>
            </div>

            <div>
                <dt>Difficulty</dt>
                <dd><?= h(ucfirst($course->difficulty)) ?></dd>
            </div>


            <div>
                <dt>Display order</dt>
                <dd><?= h((string)$course->display_order) ?></dd>
            </div>

        </dl>

        <?php if (!empty($course->description)): ?>
            <div class="course-management-description">
                <h3>Description</h3>
                <p><?= nl2br(h($course->description)) ?></p>
            </div>
        <?php endif; ?>

        <?php if ($tags !== []): ?>
            <div class="course-management-taxonomy">
                <h3>Tags</h3>

                <div class="course-management-chip-list">
                    <?php foreach ($tags as $tag): ?>
                        <span class="course-management-chip">
                            <?= h($tag->name) ?>
                        </span>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

    </div>
</section>

<section class="admin-panel course-management-section" id="course-lessons">
    <div class="admin-panel-header">
        <div>
            <h2 class="admin-panel-title">
                Lessons
            </h2>

            <p class="admin-panel-description">
                Review the structured learning content in this course.
            </p>
        </div>

        <div class="course-management-section-actions">
            <span class="course-management-count">
                <?= count($lessons) ?>
                <?= count($lessons) === 1 ? 'lesson' : 'lessons' ?>
            </span>

            <?= $this->Html->link(
                '<i class="fa-solid fa-plus" aria-hidden="true"></i>' .
                    '<span>Add lesson</span>',
                [
                    'prefix' => 'Admin',
                    'controller' => 'Lessons',
                    'action' => 'add',
                    $course->id,
                ],
                [
                    'class' =>
                    'btn btn-sm btn-secondary',
                    'escape' => false,
                ]
            ) ?>
        </div>
    </div>

    <?php if ($lessons === []): ?>
        <div class="admin-empty-state">
            <i class="fa-solid fa-list" aria-hidden="true"></i>
            <strong>No lessons yet</strong>
            <p>Add the first lesson to begin building this course.</p>
        </div>
    <?php else: ?>
        <div class="admin-panel-body">
            <ol class="course-management-lesson-list">
                <?php foreach ($lessons as $lesson): ?>
                    <?php
                    $blocks = $lesson->lesson_blocks ?? [];
                    $progress = $lesson->lesson_progress ?? [];
                    ?>

                    <li class="course-management-lesson-card">
                        <span class="course-management-order">
                            <?= h((string)$lesson->display_order) ?>
                        </span>

                        <div class="course-management-lesson-copy">
                            <div class="course-management-lesson-heading">
                                <div>
                                    <h3><?= h($lesson->title) ?></h3>

                                    <span class="admin-table-secondary">
                                        <?= h(
                                            (string)$lesson
                                                ->estimated_minutes
                                        ) ?>
                                        minutes ·
                                        <?= count($blocks) ?>
                                        <?= count($blocks) === 1
                                            ? 'block'
                                            : 'blocks' ?>
                                    </span>
                                </div>

                                <span
                                    class="
                                        admin-status
                                        is-<?= h($lesson->status) ?>
                                    ">
                                    <?= h($lesson->status) ?>
                                </span>
                            </div>

                            <?php if (!empty($lesson->summary)): ?>
                                <p><?= h($lesson->summary) ?></p>
                            <?php endif; ?>

                            <div class="course-management-item-actions">
                                <?= $this->Html->link(
                                    '<i class="fa-solid fa-pen" aria-hidden="true"></i>' .
                                        '<span>Edit</span>',
                                    [
                                        'prefix' => 'Admin',
                                        'controller' => 'Lessons',
                                        'action' => 'edit',
                                        $course->id,
                                        $lesson->id,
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
                                        'controller' => 'Lessons',
                                        'action' => 'delete',
                                        $course->id,
                                        $lesson->id,
                                    ],
                                    [
                                        'class' =>
                                        'btn btn-sm ' .
                                            'btn-outline-danger',
                                        'confirm' =>
                                        'Delete “' .
                                            $lesson->title .
                                            '”? This cannot be undone.',
                                        'disabled' => $progress !== [] ? true : false,
                                    ]
                                ) ?>

                                <?php if ($progress !== []): ?>
                                    <span class="admin-table-secondary">
                                        Learner progress exists; deletion
                                        will be blocked.
                                    </span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ol>
        </div>
    <?php endif; ?>
</section>

<section class="admin-panel course-management-section" id="course-quiz">
    <div class="admin-panel-header">
        <div>
            <h2 class="admin-panel-title">
                Final quiz
            </h2>

            <p class="admin-panel-description">
                Review quiz questions and answer options without creating
                a learner attempt.
            </p>
        </div>

        <div class="course-management-section-actions">
            <?php if ($quiz !== null): ?>
                <span class="admin-status is-<?= h($quiz->status) ?>">
                    <?= h($quiz->status) ?>
                </span>
            <?php endif; ?>

            <?= $this->Html->link(
                '<i class="fa-solid fa-pen" aria-hidden="true"></i>' .
                    '<span>Edit</span>',
                [
                    'prefix' => 'Admin',
                    'controller' => 'Quizzes',
                    'action' => 'index',
                    $course->id,
                ],
                [
                    'class' =>
                    'btn btn-sm btn-outline-primary ' .
                        'course-management-edit-button',
                    'escape' => false,
                ]
            ) ?>
        </div>
    </div>

    <?php if ($quiz === null): ?>
        <div class="admin-empty-state">
            <i class="fa-solid fa-circle-question" aria-hidden="true"></i>
            <strong>No final quiz created</strong>
            <p>This course does not currently have a final quiz.</p>
        </div>
    <?php else: ?>
        <div class="admin-panel-body">
            <div class="course-management-quiz-heading">
                <div>
                    <h3><?= h($quiz->title) ?></h3>

                    <?php if (!empty($quiz->description)): ?>
                        <p><?= h($quiz->description) ?></p>
                    <?php endif; ?>
                </div>

                <span class="course-management-pass-mark">
                    Pass mark:
                    <?= h(number_format((float)$quiz->pass_percentage, 0)) ?>%
                </span>
            </div>

            <ol class="course-management-question-list">
                <?php foreach (
                    $quiz->quiz_questions ?? [] as $question
                ): ?>
                    <li class="course-management-question">
                        <div class="course-management-question-heading">
                            <span class="course-management-order">
                                <?= h((string)$question->display_order) ?>
                            </span>

                            <strong><?= h($question->prompt) ?></strong>
                        </div>

                        <ul class="course-management-option-list">
                            <?php foreach (
                                $question->quiz_question_options ?? []
                                as $option
                            ): ?>
                                <li
                                    class="<?=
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

                                    <span><?= h($option->option_text) ?></span>

                                    <?php if ($option->is_correct): ?>
                                        <strong>Correct answer</strong>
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
                    </li>
                <?php endforeach; ?>
            </ol>
        </div>
    <?php endif; ?>
