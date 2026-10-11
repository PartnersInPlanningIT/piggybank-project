<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Course $course
 * @var \App\Model\Entity\Lesson $lesson
 * @var \App\Model\Entity\LessonBlock $block
 * @var array<string, string> $blockTypes
 * @var array<int, string> $positionOptions
 * @var int $selectedPosition
 * @var array<string, mixed> $formData
 */

$this->assign('title', 'Add content block');
$this->set('activeNav', 'admin');
$this->set('activeAdminNav', 'courses');
?>

    <header class="admin-page-heading">
        <div class="admin-page-heading-copy">
            <?= $this->Html->link(
                '← Manage content blocks',
                [
                    'prefix' => 'Admin',
                    'controller' => 'LessonBlocks',
                    'action' => 'index',
                    $course->id,
                    $lesson->id,
                ],
                [
                    'class' => 'course-management-back-link',
                ]
            ) ?>

            <span class="admin-page-eyebrow">
            <i class="fa-solid fa-plus" aria-hidden="true"></i>
            <?= h($course->title) ?> - <?= h($lesson->title) ?>
        </span>

            <h1 class="admin-page-title">
                Add content block
            </h1>

            <p class="admin-page-description">
                Choose how this section should appear on the learner
                lesson page.
            </p>
        </div>
    </header>

<?= $this->element('admin/lesson_block_form', [
    'course' => $course,
    'lesson' => $lesson,
    'block' => $block,
    'blockTypes' => $blockTypes,
    'positionOptions' => $positionOptions,
    'selectedPosition' => $selectedPosition,
    'formData' => $formData,
    'submitLabel' => 'Save content block',
]) ?>
