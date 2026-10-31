<?php
/**
 * @var \App\View\AppView $this
 * @var bool $analyticsReady
 * @var array<string> $missingTables
 * @var object|array $summary
 * @var iterable<array|object> $courseInsights
 * @var iterable<array|object> $recentActivity
 * @var iterable<array|object>|array<string, string> $courses
 * @var object|array $filters
 * @var iterable<array|object>|array<string, string> $periodOptions
 */

$this->assign('title', 'Course insights');
$this->set('activeNav', 'admin');
$this->set('activeAdminNav', 'insights');

$toArray = static function (mixed $value): array {
    if (is_array($value)) {
        return $value;
    }
    if ($value instanceof Traversable) {
        return iterator_to_array($value);
    }

    return [];
};

$valueOf = static function (mixed $row, string $key, mixed $default = null): mixed {
    if (is_array($row)) {
        return $row[$key] ?? $default;
    }
    if ($row instanceof ArrayAccess && isset($row[$key])) {
        return $row[$key];
    }
    if (is_object($row) && method_exists($row, 'get')) {
        return $row->get($key) ?? $default;
    }
    if (is_object($row) && isset($row->{$key})) {
        return $row->{$key};
    }

    return $default;
};

$asNumber = static fn(mixed $value): float => is_numeric($value) ? (float)$value : 0.0;
$formatCount = static fn(mixed $value): string => number_format((int)$value);
$formatPercent = static function (mixed $value): string {
    $formatted = number_format((float)$value, 1, '.', '');

    return rtrim(rtrim($formatted, '0'), '.') . '%';
};
$progressValue = static fn(mixed $value): float => min(100.0, max(0.0, (float)$value));
$formatDate = static function (mixed $value): string {
    if ($value === null || $value === '') {
        return 'No activity';
    }
    if ($value instanceof DateTimeInterface) {
        return $value->format('d M Y, H:i');
    }

    try {
        return (new DateTimeImmutable((string)$value))->format('d M Y, H:i');
    } catch (Throwable) {
        return (string)$value;
    }
};
$statusKey = static function (mixed $status): string {
    $normalised = strtolower(trim((string)$status));

    return preg_replace('/[^a-z0-9]+/', '-', $normalised) ?: 'unknown';
};
$statusLabel = static function (mixed $status): string {
    $normalised = trim((string)$status);

    return $normalised === '' ? 'Unknown' : ucwords(str_replace('_', ' ', $normalised));
};

$analyticsReady = (bool)($analyticsReady ?? false);
$missingTables = $toArray($missingTables ?? []);
$summary = $summary ?? [];
$courseRows = $toArray($courseInsights ?? []);
$activityRows = $toArray($recentActivity ?? []);
$courseFilterRows = $toArray($courses ?? []);
$periodFilterRows = $toArray($periodOptions ?? []);
$filters = $filters ?? [];

$periodSelectOptions = [];
foreach ($periodFilterRows as $optionValue => $optionLabel) {
    if (is_scalar($optionLabel) || $optionLabel === null) {
        $periodSelectOptions[(string)$optionValue] = (string)$optionLabel;
        continue;
    }

    $value = $valueOf($optionLabel, 'value', $optionValue);
    $label = $valueOf($optionLabel, 'label', $value);
    $periodSelectOptions[(string)$value] = (string)$label;
}

$courseSelectOptions = [];
foreach ($courseFilterRows as $courseKey => $course) {
    if (is_scalar($course) || $course === null) {
        $courseSelectOptions[(string)$courseKey] = (string)$course;
        continue;
    }

    $courseId = $valueOf($course, 'id');
    $courseTitle = $valueOf($course, 'title');
    if ($courseId !== null && $courseTitle !== null) {
        $courseSelectOptions[(string)$courseId] = (string)$courseTitle;
    }
}

$selectedPeriod = (string)$valueOf($filters, 'period', array_key_first($periodSelectOptions) ?? '');
$selectedCourse = (string)$valueOf(
    $filters,
    'course',
    $valueOf($filters, 'course_id', ''),
);

$totalEnrolments = $asNumber($valueOf($summary, 'total_enrolments', 0));
$participatingLearners = $asNumber($valueOf($summary, 'participating_learners', 0));
$completions = $asNumber($valueOf($summary, 'completions', 0));
$completionRate = $asNumber($valueOf($summary, 'completion_rate', 0));
$notStarted = $asNumber($valueOf($summary, 'not_started', 0));
$inProgress = $asNumber($valueOf($summary, 'in_progress', 0));
$completed = $asNumber($valueOf($summary, 'completed', 0));
$withdrawn = $asNumber($valueOf($summary, 'withdrawn', 0));
$journeyTotal = $totalEnrolments + $withdrawn;
$journeyMaximum = max(1.0, $journeyTotal);

$journeySteps = [
    ['label' => 'Not started', 'key' => 'not-started', 'count' => $notStarted],
    ['label' => 'In progress', 'key' => 'in-progress', 'count' => $inProgress],
    ['label' => 'Completed', 'key' => 'completed', 'count' => $completed],
    ['label' => 'Withdrawn', 'key' => 'withdrawn', 'count' => $withdrawn],
];
?>

<header class="admin-page-heading">
    <div class="admin-page-heading-copy">
        <span class="admin-page-eyebrow">
            <i class="fa-solid fa-chart-line" aria-hidden="true"></i>
            Course insights
        </span>
        <h1 class="admin-page-title">Course participation &amp; completion</h1>
        <p class="admin-page-description">
            Understand how learners are joining courses, moving through them, and reaching completion.
        </p>
    </div>
</header>

<?php if (!$analyticsReady) : ?>
    <section class="admin-state-card" aria-labelledby="analytics-unavailable-title">
        <span class="admin-state-icon" aria-hidden="true">
            <i class="fa-solid fa-database"></i>
        </span>
        <h2 id="analytics-unavailable-title" class="admin-state-title">Course insights are not available yet</h2>
        <p class="admin-state-copy">
            The analytics data source is not ready. Complete the database setup, then return to this page.
        </p>
        <?php if ($missingTables !== []) : ?>
            <p class="admin-state-copy">The following required tables or views could not be found:</p>
            <ul class="admin-missing-table-list" aria-label="Missing database tables or views">
                <?php foreach ($missingTables as $table) : ?>
                    <li><code><?= h((string)$table) ?></code></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </section>
<?php else : ?>
    <section class="admin-filter-panel" aria-label="Insight filters">
        <?= $this->Form->create(null, [
            'type' => 'get',
            'url' => '/admin/insights',
            'class' => 'admin-filter-form',
            'valueSources' => ['query'],
        ]) ?>
            <div class="admin-filter-field">
                <label for="insights-period">Enrolment period</label>
                <?= $this->Form->select('period', $periodSelectOptions, [
                    'id' => 'insights-period',
                    'class' => 'form-select',
                    'value' => $selectedPeriod,
                    'empty' => false,
                ]) ?>
            </div>
            <div class="admin-filter-field">
                <label for="insights-course">Course</label>
                <?= $this->Form->select('course', $courseSelectOptions, [
                    'id' => 'insights-course',
                    'class' => 'form-select',
                    'value' => $selectedCourse,
                    'empty' => 'All courses',
                ]) ?>
            </div>
            <div class="admin-filter-actions">
                <?= $this->Form->button('Apply filters', ['class' => 'btn btn-primary btn-sm']) ?>
                <?= $this->Html->link('Reset', '/admin/insights', ['class' => 'btn btn-secondary btn-sm']) ?>
            </div>
        <?= $this->Form->end() ?>
    </section>

    <section class="admin-kpi-grid" aria-label="Participation summary">
        <article class="admin-kpi-card">
            <div class="admin-kpi-heading">
                <p class="admin-kpi-label">Active enrolments</p>
                <span class="admin-kpi-icon" aria-hidden="true"><i class="fa-solid fa-book-open-reader"></i></span>
            </div>
            <div class="admin-kpi-value"><?= h($formatCount($totalEnrolments)) ?></div>
            <p class="admin-kpi-meta">Withdrawn enrolments are shown separately</p>
        </article>

        <article class="admin-kpi-card">
            <div class="admin-kpi-heading">
                <p class="admin-kpi-label">Participating learners</p>
                <span class="admin-kpi-icon" aria-hidden="true"><i class="fa-solid fa-users"></i></span>
            </div>
            <div class="admin-kpi-value"><?= h($formatCount($participatingLearners)) ?></div>
            <p class="admin-kpi-meta">
                <?= $selectedCourse !== ''
                    ? 'Learners with an in-progress or completed enrolment in this course.'
                    : 'Unique learners with at least one in-progress or completed course enrolment.' ?>
            </p>
        </article>

        <article class="admin-kpi-card">
            <div class="admin-kpi-heading">
                <p class="admin-kpi-label">Completions</p>
                <span class="admin-kpi-icon" aria-hidden="true"><i class="fa-solid fa-circle-check"></i></span>
            </div>
            <div class="admin-kpi-value"><?= h($formatCount($completions)) ?></div>
            <p class="admin-kpi-meta">Completed course enrolments</p>
        </article>

        <article class="admin-kpi-card">
            <div class="admin-kpi-heading">
                <p class="admin-kpi-label">Completion rate</p>
                <span class="admin-kpi-icon" aria-hidden="true"><i class="fa-solid fa-flag-checkered"></i></span>
            </div>
            <div class="admin-kpi-value"><?= h($formatPercent($completionRate)) ?></div>
            <p class="admin-kpi-meta">Share of enrolments completed</p>
        </article>
    </section>

    <div class="admin-dashboard-grid">
        <section class="admin-panel" aria-labelledby="learner-journey-title">
            <header class="admin-panel-header">
                <div>
                    <h2 id="learner-journey-title" class="admin-panel-title">Learner journey</h2>
                    <p class="admin-panel-description">Current status of enrolments matching the selected filters.</p>
                </div>
            </header>
            <div class="admin-panel-body">
                <?php if ($journeyTotal <= 0) : ?>
                    <div class="admin-empty-state">
                        <i class="fa-solid fa-route" aria-hidden="true"></i>
                        <strong>No enrolments match these filters</strong>
                        <p>Adjust the enrolment period or course to view learner progress.</p>
                    </div>
                <?php else : ?>
                    <ol class="admin-funnel-list">
                        <?php foreach ($journeySteps as $step) : ?>
                            <?php $share = $step['count'] / $journeyMaximum * 100; ?>
                            <li class="admin-funnel-step">
                                <span class="admin-funnel-label">
                                    <span class="admin-funnel-dot is-<?= h($step['key']) ?>" aria-hidden="true"></span>
                                    <?= h($step['label']) ?>
                                </span>
                                <progress
                                    class="admin-funnel-progress"
                                    max="<?= h((string)$journeyMaximum) ?>"
                                    value="<?= h((string)$step['count']) ?>"
                                    aria-label="<?= h($step['label']) ?>: <?= h($formatCount($step['count'])) ?> of <?= h($formatCount($journeyTotal)) ?> enrolments"
                                ></progress>
                                <span class="admin-funnel-value">
                                    <span class="admin-funnel-count"><?= h($formatCount($step['count'])) ?></span>
                                    <span class="admin-funnel-share"><?= h($formatPercent($share)) ?></span>
                                </span>
                            </li>
                        <?php endforeach; ?>
                    </ol>
                <?php endif; ?>
            </div>
        </section>

        <section class="admin-panel" aria-labelledby="course-performance-title">
            <header class="admin-panel-header">
                <div>
                    <h2 id="course-performance-title" class="admin-panel-title">Course performance</h2>
                    <p class="admin-panel-description">Participation and progress for each course in the selected period.</p>
                </div>
            </header>
            <?php if ($courseRows === []) : ?>
                <div class="admin-empty-state">
                    <i class="fa-solid fa-chart-column" aria-hidden="true"></i>
                    <strong>No course performance data</strong>
                    <p>No course enrolments match the selected filters.</p>
                </div>
            <?php else : ?>
                <div class="admin-panel-body admin-panel-body-flush admin-table-scroll table-responsive">
                    <table class="admin-data-table">
                        <caption class="visually-hidden">Course participation and completion performance</caption>
                        <thead>
                            <tr>
                                <th scope="col">Course</th>
                                <th scope="col">Status</th>
                                <th scope="col">Enrolments</th>
                                <th scope="col">Learners</th>
                                <th scope="col">Completed</th>
                                <th scope="col">Completion rate</th>
                                <th scope="col">Average progress</th>
                                <th scope="col">Last activity</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($courseRows as $course) : ?>
                                <?php
                                $courseStatus = $valueOf($course, 'status', '');
                                $courseCompletionRate = $asNumber($valueOf($course, 'completion_rate', 0));
                                $averageProgress = $asNumber($valueOf($course, 'average_progress', 0));
                                ?>
                                <tr>
                                    <td>
                                        <span class="admin-table-primary"><?= h((string)$valueOf($course, 'title', 'Untitled course')) ?></span>
                                    </td>
                                    <td>
                                        <span class="admin-status is-<?= h($statusKey($courseStatus)) ?>">
                                            <?= h($statusLabel($courseStatus)) ?>
                                        </span>
                                    </td>
                                    <td><?= h($formatCount($valueOf($course, 'enrollment_count', 0))) ?></td>
                                    <td><?= h($formatCount($valueOf($course, 'participating_learners', 0))) ?></td>
                                    <td>
                                        <span class="admin-table-primary"><?= h($formatCount($valueOf($course, 'completions', 0))) ?></span>
                                        <?php if ($asNumber($valueOf($course, 'withdrawn_count', 0)) > 0) : ?>
                                            <span class="admin-table-secondary">
                                                <?= h($formatCount($valueOf($course, 'withdrawn_count', 0))) ?> withdrawn
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="admin-progress-cell">
                                            <progress class="admin-progress" max="100" value="<?= h((string)$progressValue($courseCompletionRate)) ?>">
                                                <?= h($formatPercent($courseCompletionRate)) ?>
                                            </progress>
                                            <span class="admin-progress-value"><?= h($formatPercent($courseCompletionRate)) ?></span>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="admin-progress-cell">
                                            <progress class="admin-progress" max="100" value="<?= h((string)$progressValue($averageProgress)) ?>">
                                                <?= h($formatPercent($averageProgress)) ?>
                                            </progress>
                                            <span class="admin-progress-value"><?= h($formatPercent($averageProgress)) ?></span>
                                        </div>
                                    </td>
                                    <td class="text-nowrap"><?= h($formatDate($valueOf($course, 'last_activity'))) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </section>

        <section class="admin-panel" aria-labelledby="recent-activity-title">
            <header class="admin-panel-header">
                <div>
                    <h2 id="recent-activity-title" class="admin-panel-title">Recent learner activity</h2>
                    <p class="admin-panel-description">Most recent course activity for learners matching the filters.</p>
                </div>
            </header>
            <?php if ($activityRows === []) : ?>
                <div class="admin-empty-state">
                    <i class="fa-solid fa-clock-rotate-left" aria-hidden="true"></i>
                    <strong>No recent learner activity</strong>
                    <p>Activity will appear here after learners begin engaging with courses.</p>
                </div>
            <?php else : ?>
                <div class="admin-panel-body admin-panel-body-flush admin-table-scroll table-responsive">
                    <table class="admin-data-table">
                        <caption class="visually-hidden">Recent learner course activity</caption>
                        <thead>
                            <tr>
                                <th scope="col">Learner</th>
                                <th scope="col">Course</th>
                                <th scope="col">Status</th>
                                <th scope="col">Progress</th>
                                <th scope="col">Last activity</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($activityRows as $activity) : ?>
                                <?php
                                $activityStatus = $valueOf($activity, 'status', '');
                                $activityProgress = $asNumber($valueOf($activity, 'progress_percentage', 0));
                                ?>
                                <tr>
                                    <td>
                                        <span class="admin-table-primary"><?= h((string)$valueOf($activity, 'learner_name', 'Unknown learner')) ?></span>
                                        <?php if ((string)$valueOf($activity, 'email', '') !== '') : ?>
                                            <span class="admin-table-secondary"><?= h((string)$valueOf($activity, 'email')) ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= h((string)$valueOf($activity, 'course_title', 'Untitled course')) ?></td>
                                    <td>
                                        <span class="admin-status is-<?= h($statusKey($activityStatus)) ?>">
                                            <?= h($statusLabel($activityStatus)) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="admin-progress-cell">
                                            <progress class="admin-progress" max="100" value="<?= h((string)$progressValue($activityProgress)) ?>">
                                                <?= h($formatPercent($activityProgress)) ?>
                                            </progress>
                                            <span class="admin-progress-value"><?= h($formatPercent($activityProgress)) ?></span>
                                        </div>
                                    </td>
                                    <td class="text-nowrap"><?= h($formatDate($valueOf($activity, 'last_activity'))) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </section>
    </div>
<?php endif; ?>
