<?php
/**
 * Minimal working form; the learner-facing design follows in milestone 2.
 *
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Course $course
 * @var \App\Model\Entity\CourseReview $review
 */
$this->assign('title', 'Feedback for ' . $course->title);
?>
<main class="dashboard-shell">
    <h1>Feedback for <?= h($course->title) ?></h1>
    <?= $this->Form->create($review) ?>
    <?= $this->Form->control('rating', [
        'type' => 'select',
        'label' => 'Rating',
        'options' => [1 => '1 star', 2 => '2 stars', 3 => '3 stars', 4 => '4 stars', 5 => '5 stars'],
        'empty' => 'Choose a rating',
        'required' => true,
    ]) ?>
    <?= $this->Form->control('review_text', [
        'type' => 'textarea',
        'label' => 'Comment (optional)',
        'maxlength' => 2000,
    ]) ?>
    <?= $this->Form->button('Save feedback', ['type' => 'submit']) ?>
    <?= $this->Form->end() ?>
</main>
