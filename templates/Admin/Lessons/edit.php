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
                'Manage content blocks',
                [
                    'prefix' => 'Admin',
                    'controller' => 'LessonBlocks',
                    'action' => 'index',
                    $course->id,
                    $lesson->id,
                ],
                [
                    'class' => 'btn btn-sm btn-outline-primary',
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
            <p class="course-management-form-note">
                This lesson contains <?= count($blocks) ?>
                <?= count($blocks) === 1 ? 'content block' : 'content blocks' ?>.
                Use Manage content blocks to edit or reorder them.
            </p>
        </div>
    <?php endif; ?>
</section>
