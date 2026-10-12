<?php
$this->assign('title', 'Edit quiz question');
$this->set('activeNav', 'admin');
$this->set('activeAdminNav', 'courses');
?>

    <header class="admin-page-heading">
        <div class="admin-page-heading-copy">
            <?= $this->Html->link(
                '← Manage questions',
                [
                    'prefix' => 'Admin',
                    'controller' => 'QuizQuestions',
                    'action' => 'index',
                    $course->id,
                    $quiz->id,
                ],
                ['class' => 'course-management-back-link']
            ) ?>

            <span class="admin-page-eyebrow">
            <i class="fa-solid fa-pen" aria-hidden="true"></i>
            <?= h($quiz->title) ?>
        </span>

            <h1 class="admin-page-title">Edit question</h1>
        </div>
    </header>

<?= $this->element('admin/quiz_question_form', [
    'course' => $course,
    'quiz' => $quiz,
    'question' => $question,
    'positionOptions' => $positionOptions,
    'selectedPosition' => $selectedPosition,
    'optionValues' => $optionValues,
    'correctOption' => $correctOption,
    'submitLabel' => 'Save changes',
]) ?>
