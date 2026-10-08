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
            '← Manage lessons',
            [
                'prefix' => 'Admin',
                'controller' => 'Lessons',
                'action' => 'index',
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

<section class="admin-panel course-management-section">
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
                '<i class="fa-solid fa-pen" aria-hidden="true"></i>' .
                '<span>Edit</span>',
                [
                    'prefix' => 'Admin',
                    'controller' => 'LessonBlocks',
                    'action' => 'index',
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
                'class' => 'btn btn-sm btn-primary',
                'escape' => false,
            ]
        ) ?>
        </div>
    </div>

    <?php if ($blocks === []): ?>
        <div class="admin-empty-state">
            <i class="fa-solid fa-cubes" aria-hidden="true"></i>
            <strong>No content blocks yet</strong>
            <p>Add content to build the learner lesson page.</p>
        </div>
    <?php else: ?>
        <div class="admin-panel-body">
            <ol class="course-management-question-preview">
                <?php foreach ($blocks as $block): ?>
                    <?php
                    $blockType = ucwords(str_replace(
                        '_',
                        ' ',
                        (string)$block->block_type
                    ));

                    $blockTitle = trim((string)$block->title);

                    if ($blockTitle === '') {
                        $blockTitle = $blockType . ' block';
                    }
                    ?>

                    <li>
                    <span class="course-management-order">
                        <?= h((string)$block->display_order) ?>
                    </span>

                        <span class="course-management-preview-copy">
                        <strong><?= h($blockTitle) ?></strong>

                        <small><?= h($blockType) ?></small>
                    </span>
                    </li>
                <?php endforeach; ?>
            </ol>
        </div>
    <?php endif; ?>
</section>
