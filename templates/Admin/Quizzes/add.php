<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Course $course
 * @var \App\Model\Entity\Quiz $quiz
 */

$this->assign('title', 'Create final quiz');
$this->set('activeNav', 'admin');
$this->set('activeAdminNav', 'courses');
?>

    <header class="admin-page-heading">
        <div class="admin-page-heading-copy">
            <?= $this->Html->link(
                '← Quiz management',
                [
                    'prefix' => 'Admin',
                    'controller' => 'Quizzes',
                    'action' => 'index',
                    $course->id,
                ],
                ['class' => 'course-management-back-link']
            ) ?>

            <span class="admin-page-eyebrow">
            <i class="fa-solid fa-plus" aria-hidden="true"></i>
            <?= h($course->title) ?>
        </span>

            <h1 class="admin-page-title">Create final quiz</h1>
        </div>
    </header>

<?= $this->element('admin/quiz_form', [
    'course' => $course,
    'quiz' => $quiz,
    'submitLabel' => 'Create quiz',
    'publishDisabled' => true, // Disable status selection on quiz creation (must be draft initially) - quiz must have at least one question before it can be published
]) ?>
