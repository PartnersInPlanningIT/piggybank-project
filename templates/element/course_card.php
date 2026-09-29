<?php
/**
 * @var \App\Model\Entity\Course $course
 * @var string|null $userId
 */

$courseUrl = $this->Url->build([
    'controller' => 'Courses',
    'action' => 'enrol',
    $course->slug,
]);

/*
 * Some pages pass userId explicitly. Fall back to the current
 * request identity when this reusable element is rendered elsewhere.
 */
$userId = $userId
    ?? $this->getRequest()
        ->getAttribute('identity')
        ?->getIdentifier();

$enrolmentsLoaded = $course->has('enrolments');
$isLearner = $this->getRequest()->getAttribute('identity')?->get('role')
    === \App\Model\Entity\User::ROLE_LEARNER;

$enrolment = $enrolmentsLoaded
    ? ($course->enrolments[0] ?? null)
    : null;

$courseState = null;
$courseStateClass = null;

if ($userId && $enrolmentsLoaded) {
    if (!$enrolment) {
        $courseState = 'Not enrolled';
        $courseStateClass = 'available';
    } elseif ($enrolment->status === 'completed') {
        $courseState = 'Completed ✓';
        $courseStateClass = 'completed';
    } elseif ($enrolment->status === 'not_started') {
        $courseState = 'Enrolled';
        $courseStateClass = 'available';
    } else {
        $courseState = 'In progress';
        $courseStateClass = 'in-progress';
    }
}
?>

<div class="course-card-form">
<article class="course-card course-card-button">

        <div class="course-card-header course-card-header-gradient">

            <?php if ($course->is_free): ?>
                <div class="course-card-badge course-card-badge-bright">
                    FREE
                </div>
            <?php endif; ?>

            <svg
                width="48"
                height="48"
                viewBox="0 0 48 48"
                fill="none"
                aria-hidden="true"
            >
                <rect
                    x="8"
                    y="10"
                    width="32"
                    height="28"
                    rx="3"
                    stroke="white"
                    stroke-width="2.5"
                />

                <line
                    x1="8"
                    y1="18"
                    x2="40"
                    y2="18"
                    stroke="white"
                    stroke-width="2.5"
                />

                <line
                    x1="16"
                    y1="10"
                    x2="16"
                    y2="18"
                    stroke="white"
                    stroke-width="2.5"
                />

                <line
                    x1="32"
                    y1="10"
                    x2="32"
                    y2="18"
                    stroke="white"
                    stroke-width="2.5"
                />

                <rect
                    x="14"
                    y="24"
                    width="8"
                    height="6"
                    rx="1"
                    fill="white"
                    opacity="0.6"
                />

                <rect
                    x="26"
                    y="24"
                    width="8"
                    height="6"
                    rx="1"
                    fill="white"
                    opacity="0.4"
                />
            </svg>

        </div>


        <div class="course-card-body">

            <h3 class="course-title">
                <?= h($course->title) ?>
            </h3>

            <p class="course-desc">
                <?= h($course->short_description) ?>
            </p>


            <div class="course-tags">

                <?php foreach ($course->tags as $tag): ?>

                    <span class="course-tag">
                        <?= h($tag->name) ?>
                    </span>

                <?php endforeach; ?>

            </div>


            <div class="course-meta">

                <span>
                    <?= $this->element('icons/star') ?>
                    Beginner-friendly
                </span>

            </div>


            <div class="course-meta">

                <span>
                    ⏱️ Self-paced
                </span>

                <span>
                    📖 <?= count($course->lessons ?? []) ?> lessons
                </span>

            </div>

            <?php if ($courseState): ?>

                <div class="course-card-status-row">
        <span class="
            course-card-status
            course-card-status-<?= h($courseStateClass) ?>
        ">
            <?= h($courseState) ?>
        </span>
                </div>

            <?php endif; ?>

            <div class="course-card-actions">
                <?php if ($isLearner && !$enrolment): ?>
                    <?= $this->Form->create(null, ['url' => $courseUrl]) ?>
                    <?= $this->Form->button(empty($course->lessons) ? 'Coming soon' : 'Enrol in course', [
                        'type' => 'submit',
                        'class' => 'btn btn-primary',
                        'disabled' => empty($course->lessons),
                        'aria-label' => 'Enrol in ' . $course->title,
                    ]) ?>
                    <?= $this->Form->end() ?>
                <?php elseif ($isLearner && $enrolment): ?>
                    <?= $this->Html->link(match ($enrolment->status) {
                        'completed' => 'Review course',
                        'not_started' => 'Start course',
                        default => 'Continue course',
                    }, ['controller' => 'Courses', 'action' => 'content', $course->slug], [
                        'class' => 'btn btn-primary',
                    ]) ?>
                <?php elseif (!$userId): ?>
                    <?= $this->Html->link('Log in to enrol', [
                        'controller' => 'Auth',
                        'action' => 'login',
                        '?' => ['redirect' => $this->Url->build(['controller' => 'Courses', 'action' => 'index'])],
                    ], ['class' => 'btn btn-secondary']) ?>
                <?php endif; ?>
            </div>

        </div>

</article>
</div>
