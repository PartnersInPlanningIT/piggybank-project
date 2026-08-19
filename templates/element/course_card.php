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

$enrolment = $enrolmentsLoaded
    ? ($course->enrolments[0] ?? null)
    : null;

$courseState = null;
$courseStateClass = null;

if ($userId && $enrolmentsLoaded) {
    if (!$enrolment) {
        $courseState = 'Begin now';
        $courseStateClass = 'available';
    } elseif ($enrolment->status === 'completed') {
        $courseState = 'Completed ✓';
        $courseStateClass = 'completed';
    } else {
        $courseState = 'In progress';
        $courseStateClass = 'in-progress';
    }
}
?>

<?= $this->Form->create(null, [
    'url' => $courseUrl,
    'class' => 'course-card-form',
]) ?>

<button
    type="submit"
    class="course-card course-card-button"
    aria-label="<?= h('Open ' . $course->title) ?>"
>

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

        </div>

</button>

<?= $this->Form->end() ?>
