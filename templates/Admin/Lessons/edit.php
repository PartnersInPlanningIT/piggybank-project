<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Course $course
 * @var \App\Model\Entity\Lesson $lesson
 * @var array<int, string> $positionOptions
 * @var int $selectedPosition
 */

$this->assign('title', 'Edit ' . $lesson->title);
$this->set('activeNav', 'admin');
$this->set('activeAdminNav', 'courses');

$blocks = $lesson->lesson_blocks ?? [];
?>

<header class="admin-page-heading">
    <div class="admin-page-heading-copy">
        <?= $this->Html->link(
            '← Manage course',
            [
                'prefix' => 'Admin',
                'controller' => 'Courses',
                'action' => 'view',
                '#' => 'course-lessons',
                $course->id,
            ],
            [
                'class' => 'course-management-back-link',
            ]
        ) ?>

        <span class="admin-page-eyebrow">
            <i class="fa-solid fa-pen" aria-hidden="true"></i>
            <?= h($course->title) ?>
        </span>

        <h1 class="admin-page-title">
            Edit <?= h($lesson->title) ?>
        </h1>

        <p class="admin-page-description">
            Update this lesson’s details and review its content blocks.
        </p>
    </div>
</header>

<?= $this->element('admin/lesson_form', [
    'course' => $course,
    'lesson' => $lesson,
    'positionOptions' => $positionOptions,
    'selectedPosition' => $selectedPosition,
    'submitLabel' => 'Save changes',
]) ?>

<section class="admin-panel course-management-section" id="lesson-content-blocks">
    <div class="admin-panel-header">
        <div>
            <h2 class="admin-panel-title">Content blocks</h2>

            <p class="admin-panel-description">
                Each block controls one part of the lesson page.
            </p>
        </div>

        <div class="course-management-section-actions">
            <span class="course-management-count">
                <?= count($blocks) ?>
                <?= count($blocks) === 1 ? 'block' : 'blocks' ?>
            </span>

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
                'class' => 'btn btn-sm btn-secondary',
                'escape' => false,
            ]
        ) ?>
        </div>
    </div>

    <?php if ($blocks === []): ?>
        <div class="admin-empty-state">
            <i class="fa-solid fa-cubes" aria-hidden="true"></i>
            <strong>No content blocks yet</strong>
            <p>Add the first block to begin writing this lesson.</p>
        </div>
    <?php else: ?>
        <div class="admin-panel-body">
            <ol class="course-management-lesson-list">
                <?php foreach ($blocks as $block): ?>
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
