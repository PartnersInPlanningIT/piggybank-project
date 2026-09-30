<?php

/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Course $course
 * @var \App\Model\Entity\Lesson $lesson
 * @var iterable<\App\Model\Entity\LessonBlock> $blocks
 * @var array<string, string> $blockTypes
 */

$this->assign('title', 'Manage lesson content');
$this->set('activeNav', 'admin');
$this->set('activeAdminNav', 'courses');

$blockList = is_array($blocks)
    ? $blocks
    : iterator_to_array($blocks);
?>

<header class="admin-page-heading">
    <div class="admin-page-heading-copy">
        <?= $this->Html->link(
            '← Edit lesson',
            [
                'prefix' => 'Admin',
                'controller' => 'Lessons',
                'action' => 'edit',
                $course->id,
                $lesson->id,
            ],
            [
                'class' => 'course-management-back-link',
            ]
        ) ?>

        <span class="admin-page-eyebrow">
            <i class="fa-solid fa-cubes" aria-hidden="true"></i>
            <?= h($course->title) ?>
        </span>

        <h1 class="admin-page-title">
            <?= h($lesson->title) ?> content
        </h1>

        <p class="admin-page-description">
            Each block controls one section of the learner lesson page.
        </p>
    </div>


    <div class="course-management-heading-actions">
        <?= $this->Html->link(
            '<i class="fa-solid fa-plus" aria-hidden="true"></i>' .
                '<span>Add content block</span>',
            [
                'prefix' => 'Admin',
                'controller' => 'LessonBlocks',
                'action' => 'add',
                $course->id,
                $lesson->id,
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
            <h2 class="admin-panel-title">Content blocks</h2>

            <p class="admin-panel-description">
                Edit, reorder or delete lesson content.
            </p>
        </div>

        <span class="course-management-count">
            <?= count($blockList) ?>
            <?= count($blockList) === 1 ? 'block' : 'blocks' ?>
        </span>
    </div>

    <?php if ($blockList === []): ?>
        <div class="admin-empty-state">
            <i class="fa-solid fa-cubes" aria-hidden="true"></i>
            <strong>No content blocks yet</strong>
            <p>Add the first block to begin writing this lesson.</p>
        </div>
    <?php else: ?>
        <div class="admin-panel-body">
            <ol class="course-management-lesson-list">
                <?php foreach ($blockList as $block): ?>
                    <li class="course-management-lesson-card">
                        <span class="course-management-order">
                            <?= h((string)$block->display_order) ?>
                        </span>

                        <div class="course-management-lesson-copy">
                            <div class="course-management-lesson-heading">
                                <h3>
                                    <?= h(
                                        $block->title ?: ($blockTypes[$block->block_type] ??
                                                ucfirst($block->block_type))
                                    ) ?>
                                </h3>

                                <span class="admin-status">
                                    <?= h(
                                        $blockTypes[$block->block_type] ??
                                            $block->block_type
                                    ) ?>
                                </span>
                            </div>

                            <div class="course-management-item-actions">
                                <?= $this->Html->link(
                                    '<i class="fa-solid fa-pen" aria-hidden="true"></i>' .
                                        '<span>Edit</span>',
                                    [
                                        'prefix' => 'Admin',
                                        'controller' => 'LessonBlocks',
                                        'action' => 'edit',
                                        $course->id,
                                        $lesson->id,
                                        $block->id,
                                    ],
                                    [
                                        'class' =>
                                        'btn btn-sm btn-outline-primary ' .
                                            'course-management-edit-button',
                                        'escape' => false,
                                    ]
                                ) ?>

                                <?= $this->Form->postLink(
                                    '<i class="fa-solid fa-trash" aria-hidden="true"></i><span>Delete</span>',
                                    [
                                        'prefix' => 'Admin',
                                        'controller' => 'LessonBlocks',
                                        'action' => 'delete',
                                        $course->id,
                                        $lesson->id,
                                        $block->id,
                                    ],
                                    [
                                        'class' =>
                                        'btn btn-sm ' .
                                            'btn-outline-danger',
                                        'confirm' =>
                                        'Delete this content block? ' .
                                            'This cannot be undone.',
                                            'escape' => false,
                                    ]
                                ) ?>
                            </div>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ol>
        </div>
    <?php endif; ?>
</section>