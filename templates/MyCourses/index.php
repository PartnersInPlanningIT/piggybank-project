<?php
/**
 * @var \App\View\AppView $this
 * @var list<array<string, mixed>> $courseCards
 * @var array<string, int> $courseCounts
 * @var array<string, string> $statusOptions
 * @var array<string, string> $sortOptions
 * @var string $status
 * @var string $sort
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
                    <p>View all your enrolled courses, or find those in progress and completed.</p>
                </div>
                <span class="dashboard-section-count">
                    <?= count($courseCards) ?>
                    <?php if ($status !== 'enrolled') : ?>
                        of <?= $courseCounts['enrolled'] ?>
                    <?php endif; ?>
                    <?= $courseCounts['enrolled'] === 1 ? 'course' : 'courses' ?>
                </span>
            </div>
            <div class="my-courses-toolbar">
                <nav class="my-courses-filters" aria-label="Filter courses by status">
                    <?php foreach ($statusOptions as $value => $label) : ?>
                        <?= $this->Html->link(
                            h($label) . ' <span class="my-courses-filter-count">' . $courseCounts[$value] . '</span>',
                            ['action' => 'index', '?' => ['status' => $value, 'sort' => $sort]],
                            [
                                'class' => 'my-courses-filter',
                                'aria-current' => $status === $value ? 'page' : null,
                                'escapeTitle' => false,
                            ],
                        ) ?>
                    <?php endforeach; ?>
                </nav>
                <?= $this->Form->create(null, [
                    'type' => 'get',
                    'url' => ['action' => 'index'],
                    'class' => 'my-courses-sort',
                ]) ?>
                    <?= $this->Form->hidden('status', ['value' => $status]) ?>
                    <label for="my-courses-sort">Sort by</label>
                    <?= $this->Form->select('sort', $sortOptions, ['id' => 'my-courses-sort', 'value' => $sort]) ?>
                    <?= $this->Form->button('Apply', [
                        'type' => 'submit',
                        'class' => 'dashboard-button dashboard-button--secondary',
                    ]) ?>
                <?= $this->Form->end() ?>
            </div>
            <?php if ($courseCards !== []) : ?>
                <div class="my-courses-list" role="region" aria-label="<?= h($statusOptions[$status]) ?> courses" tabindex="0">
                    <?= $this->element('learner/course_cards', compact('courseCards')) ?>
                </div>
            <?php elseif ($courseCounts['enrolled'] > 0) : ?>
                <div class="dashboard-content-empty my-courses-filter-empty" role="status">
                    <div class="dashboard-empty-icon" aria-hidden="true">📚</div>
                    <h2><?= $status === 'completed' ? 'No completed courses yet' : 'No courses in progress' ?></h2>
                    <p>
                        <?= $status === 'completed'
                            ? 'Keep learning! Your completed courses will appear here.'
                            : 'Start one of your enrolled courses to see it here.' ?>
                    </p>
                    <?= $this->Html->link('View enrolled courses', [
                        'action' => 'index', '?' => ['status' => 'enrolled', 'sort' => $sort],
                    ], ['class' => 'dashboard-button dashboard-button--secondary']) ?>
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
