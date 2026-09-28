<?php
/**
 * @var \App\View\AppView $this
 * @var list<array<string, mixed>> $courseCards
 */
$this->assign('title', 'My courses');
$this->Html->script('my-courses', ['block' => true, 'defer' => true]);
$this->set('activeNav', 'dashboard');
?>
<div class="dashboard-page">
    <section class="dashboard-section dashboard-courses-section" aria-labelledby="my-courses-title">
        <div class="dashboard-shell">
            <div class="dashboard-section-heading">
                <div>
                    <p class="dashboard-eyebrow">My learning</p>
                    <h1 id="my-courses-title">My courses</h1>
                    <p>All your enrolled courses, from your first lesson to completion. Most recent activity first.</p>
                </div>
                <span class="dashboard-section-count">
                    <?= count($courseCards) ?> <?= count($courseCards) === 1 ? 'course' : 'courses' ?>
                </span>
            </div>
            <?php if ($courseCards !== []) : ?>
                <div class="my-courses-list" role="region" aria-label="Enrolled courses" tabindex="0">
                    <?= $this->element('learner/course_cards', compact('courseCards')) ?>
                </div>
            <?php else : ?>
                <?= $this->element('learner/course_cards', compact('courseCards')) ?>
            <?php endif; ?>
            <div class="dashboard-course-list-link">
                <?= $this->Html->link('My certificates', ['controller' => 'Certificates', 'action' => 'index'], [
                    'class' => 'dashboard-button dashboard-button--secondary',
                ]) ?>
                <?= $this->Html->link('Browse courses', ['controller' => 'Courses', 'action' => 'index'], [
                    'class' => 'dashboard-button dashboard-button--secondary',
                ]) ?>
            </div>
        </div>
    </section>
</div>
