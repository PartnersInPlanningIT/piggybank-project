<?php

/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Course $course
 * @var iterable<\App\Model\Entity\Lesson> $lessons
 */

$this->assign('title', 'Manage lessons');
$this->set('activeNav', 'admin');
$this->set('activeAdminNav', 'courses');

$lessonList = is_array($lessons)
    ? $lessons
    : iterator_to_array($lessons);
?>

<header class="admin-page-heading">
    <div class="admin-page-heading-copy">
        <?= $this->Html->link(
            '← Course overview',
            [
                'prefix' => 'Admin',
                'controller' => 'Courses',
                'action' => 'view',
                $course->id,
            ],
            [
                'class' => 'course-management-back-link',
            ]
        ) ?>

        <span class="admin-page-eyebrow">
            <i class="fa-solid fa-list" aria-hidden="true"></i>
            <?= h($course->title) ?>
        </span>

        <h1 class="admin-page-title">
            Manage lessons
        </h1>

        <p class="admin-page-description">
            Edit, reorder or remove the lessons in this course.
        </p>
    </div>


        <div class="course-management-heading-actions">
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
                    'class' => 'btn btn-info',
                    'escape' => false,
                ]
            ) ?>
        </div>
</header>

<section class="admin-panel course-management-section">
    <div class="admin-panel-header">
        <div>
            <h2 class="admin-panel-title">Lessons</h2>

            <p class="admin-panel-description">
                Select a lesson to update its details and content blocks.
            </p>
        </div>

        <span class="course-management-count">
            <?= count($lessonList) ?>
            <?= count($lessonList) === 1 ? 'lesson' : 'lessons' ?>
        </span>
    </div>

    <?php if ($lessonList === []): ?>
        <div class="admin-empty-state">
            <i class="fa-solid fa-list" aria-hidden="true"></i>
            <strong>No lessons yet</strong>
            <p>Add the first lesson to begin building this course.</p>
        </div>
    <?php else: ?>
        <div class="admin-panel-body">
            <ol class="course-management-lesson-list">
                <?php foreach ($lessonList as $lesson): ?>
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