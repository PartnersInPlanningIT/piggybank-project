<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Course $course
 * @var \App\Model\Entity\Lesson $lesson
 * @var array<int, string> $positionOptions
 * @var int $selectedPosition
 */

$this->assign('title', 'Add lesson');
$this->set('activeNav', 'admin');
$this->set('activeAdminNav', 'courses');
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
            <i class="fa-solid fa-plus" aria-hidden="true"></i>
            <?= h($course->title) ?>
        </span>

            <h1 class="admin-page-title">Add lesson</h1>

            <p class="admin-page-description">
                Add the lesson details first. Structured content blocks can
                be added afterwards.
            </p>
        </div>
    </header>

<?= $this->element('admin/lesson_form', [
    'course' => $course,
    'lesson' => $lesson,
    'positionOptions' => $positionOptions,
    'selectedPosition' => $selectedPosition,
    'submitLabel' => 'Save lesson',
]) ?>
