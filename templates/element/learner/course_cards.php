<?php
/**
 * @var \App\View\AppView $this
 * @var list<array<string, mixed>> $courseCards
 */
$normaliseAccent = static function (mixed $colour): string {
    $colour = trim((string)$colour);

    return preg_match('/^#[0-9a-f]{3}([0-9a-f]{3})?$/i', $colour) === 1
        ? $colour
        : '#5a54a0';
};

$normaliseState = static function (mixed $state): string {
    $state = (string)$state;

    return in_array($state, ['available', 'in_progress', 'completed'], true)
        ? $state
        : 'available';
};

?>
<?php if ($courseCards !== []) : ?>
    <div class="dashboard-course-grid">
        <?php foreach ($courseCards as $index => $card) : ?>
            <?php
            $course = $card['course'];
            $state = $normaliseState($card['state'] ?? 'available');
            $stateLabel = trim((string)($card['state_label'] ?? ''));
            $stateLabel = $stateLabel !== ''
                ? $stateLabel
                : match ($state) {
                    'completed' => 'Completed',
                    'in_progress' => 'In progress',
                    default => 'Ready to start',
                };
            $lessonCount = max(0, (int)($card['lesson_count'] ?? 0));
            $completedLessonCount = max(
                0,
                min($lessonCount, (int)($card['completed_lesson_count'] ?? 0)),
            );
            $progressPercentage = min(
                100,
                max(0, (int)($card['progress_percentage'] ?? 0)),
            );
            $accent = $normaliseAccent($course->theme_colour ?? null);
            $courseKey = preg_replace(
                '/[^a-z0-9_-]+/i',
                '-',
                (string)($course->id ?? $index),
            );
            $courseTitleId = 'dashboard-course-title-' . $courseKey;
            $courseProgressLabel = sprintf(
                '%s: %d percent complete',
                (string)$course->title,
                $progressPercentage,
            );
            $courseAction = $state === 'completed'
                ? 'Review'
                : (($card['enrolment']->status ?? '') === 'not_started' ? 'Start' : 'Continue');
            $courseActionLabel = sprintf(
                '%s %s',
                $courseAction,
                (string)$course->title,
            );
            ?>

            <article
                class="dashboard-course-card dashboard-course-card--<?= h($state) ?>"
                style="--course-accent: <?= h($accent) ?>"
                aria-labelledby="<?= h($courseTitleId) ?>"
            >
                <div class="dashboard-course-visual">
                    <span class="dashboard-state dashboard-state--<?= h($state) ?>">
                        <?= h($stateLabel) ?>
                    </span>
                    <span class="dashboard-course-icon" aria-hidden="true">
                        <svg viewBox="0 0 48 48">
                            <path d="M10 10h21a6 6 0 0 1 6 6v25H16a6 6 0 0 1-6-6V10Z" />
                            <path d="M16 16h15M16 23h11M16 34h21" />
                        </svg>
                    </span>
                </div>

                <div class="dashboard-course-body">
                    <h2 id="<?= h($courseTitleId) ?>"><?= h((string)$course->title) ?></h2>

                    <?php if (!empty($course->short_description)) : ?>
                        <p class="dashboard-course-description">
                            <?= h((string)$course->short_description) ?>
                        </p>
                    <?php endif; ?>

                    <div class="dashboard-course-progress">
                        <div>
                            <span><?= h((string)$progressPercentage) ?>% complete</span>
                            <span>
                                <?php if ($lessonCount > 0) : ?>
                                    <?= h((string)$completedLessonCount) ?> /
                                    <?= h((string)$lessonCount) ?> lessons
                                <?php else : ?>
                                    Lessons coming soon
                                <?php endif; ?>
                            </span>
                        </div>
                        <progress
                            value="<?= h((string)$progressPercentage) ?>"
                            max="100"
                            aria-label="<?= h($courseProgressLabel) ?>"
                        >
                            <?= h((string)$progressPercentage) ?>%
                        </progress>
                    </div>

                    <div class="dashboard-course-footer">
                        <?php if ($state === 'completed') : ?>
                            <?= $this->Html->link('View achievement', ['controller' => 'Certificates', 'action' => 'completion', $course->slug], ['class' => 'dashboard-button dashboard-button--secondary dashboard-button--full']) ?>
                        <?php endif; ?>
                        <?php if (!$card['is_available'] || $lessonCount === 0) : ?>
                            <span
                                class="dashboard-button dashboard-button--disabled"
                                aria-disabled="true"
                            >
                                <?= $card['is_available'] ? 'Coming soon' : 'Currently unavailable' ?>
                            </span>
                        <?php else : ?>
                            <?= $this->Html->link(
                                $courseAction . ' course <span aria-hidden="true">→</span>',
                                [
                                    'controller' => 'Courses',
                                    'action' => 'content',
                                    $course->slug,
                                    $card['resume_lesson']->slug ?? null,
                                ],
                                [
                                    'class' =>
                                        'dashboard-button dashboard-button--secondary ' .
                                        'dashboard-button--full',
                                    'escape' => false,
                                    'aria-label' => $courseActionLabel,
                                ],
                            ) ?>
                        <?php endif; ?>
                    </div>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
<?php else : ?>
    <div class="dashboard-content-empty" role="status">
        <div class="dashboard-empty-icon" aria-hidden="true">📚</div>
        <h3>No enrolled courses yet</h3>
        <p>Browse Courses and select “Enrol in course”. Your courses will then appear here.</p>
    </div>
<?php endif; ?>
