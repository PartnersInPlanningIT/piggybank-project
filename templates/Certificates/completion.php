<?php
$this->assign('title', __('Course completed'));
$this->Html->css('certificates', ['block' => true]);
$completedAt = $enrolment->completed_at ?? $certificate?->issued_at;
$hasFeedback = $hasFeedback ?? false;
?>
<div class="achievement-page">
    <section class="completion-card" aria-labelledby="completion-title">
        <span class="achievement-seal" aria-hidden="true">✓</span>
        <p class="achievement-eyebrow">YOUR LEARNING ACHIEVEMENT</p>
        <h1 id="completion-title">Course completed!</h1>
        <p class="achievement-intro">
            You completed all course lessons and passed the final quiz. Well done on your achievement.
        </p>
        <h2><?= h($enrolment->course->title) ?></h2>
        <p>Completed on <strong><?= h($completedAt?->format('j F Y')) ?></strong></p>
        <div class="achievement-actions">
            <?php if ($certificate) : ?>
                <?= $this->Html->link(
                    __('View certificate'),
                    ['action' => 'view', $certificate->id],
                    ['class' => 'achievement-button'],
                ) ?>
            <?php else : ?>
                <?= $this->Form->postLink(
                    __('Get my certificate'),
                    ['action' => 'generate', $enrolment->course->slug],
                    ['class' => 'achievement-button'],
                ) ?>
            <?php endif; ?>
            <?= $this->Html->link(
                __('My courses'),
                ['controller' => 'MyCourses', 'action' => 'index'],
                ['class' => 'achievement-button is-secondary'],
            ) ?>
            <?= $this->Html->link(
                $hasFeedback ? __('View feedback') : __('Leave feedback'),
                [
                    'controller' => 'CourseFeedback',
                    'action' => 'edit',
                    $enrolment->course->slug,
                ],
                ['class' => 'achievement-button is-secondary'],
            ) ?>
        </div>
    </section>
</div>
