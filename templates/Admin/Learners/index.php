<?php
/**
 * @var \App\View\AppView $this
 * @var bool $analyticsReady
 * @var array<string> $missingTables
 * @var object|array $filters
 * @var iterable<array|object> $courses
 * @var iterable<array|object> $topics
 * @var object|array $summary
 * @var iterable<array|object> $learnerResults
 * @var iterable<array|object> $lowScoringQuestions
 * @var int $lowScoreThreshold
 */

$this->assign('title', 'Learner results & progress');
$this->set('activeNav', 'admin');
$this->set('activeAdminNav', 'learners');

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
$scoreClass = static function (mixed $score): string {
    if ($score === null || $score === '') {
        return 'is-none';
    }

    $numericScore = (float)$score;
    if ($numericScore < 50) {
        return 'is-low';
    }
    if ($numericScore < 70) {
        return 'is-medium';
    }

    return 'is-high';
};

$analyticsReady = (bool)($analyticsReady ?? false);
$missingTables = $toArray($missingTables ?? []);
$filters = $filters ?? [];
$courseRows = $toArray($courses ?? []);
$topicRows = $toArray($topics ?? []);
$summary = $summary ?? [];
$resultRows = $toArray($learnerResults ?? []);
$questionRows = $toArray($lowScoringQuestions ?? []);
$lowScoreThreshold = (int)($lowScoreThreshold ?? 70);

$courseOptions = [];
foreach ($courseRows as $course) {
    $courseOptions[(string)$valueOf($course, 'id')] = (string)$valueOf($course, 'title', 'Untitled course');
}

$topicOptions = [];
foreach ($topicRows as $topic) {
    $topicOptions[(string)$valueOf($topic, 'id')] = (string)$valueOf($topic, 'title', 'Untitled topic');
}

$selectedCourse = (string)$valueOf($filters, 'course', '');
$selectedTopic = (string)$valueOf($filters, 'topic', '');
$learnerCount = $valueOf($summary, 'learner_count', 0);
$attemptCount = $valueOf($summary, 'quiz_attempt_count', 0);
$averageScore = $valueOf($summary, 'average_score');
$completionRate = $valueOf($summary, 'completion_rate', 0);
?>

<header class="admin-page-heading">
    <div class="admin-page-heading-copy">
        <span class="admin-page-eyebrow">
            <i class="fa-solid fa-user-graduate" aria-hidden="true"></i>
            Admin reporting
        </span>
        <h1 class="admin-page-title">Quiz results &amp; course progress</h1>
        <p class="admin-page-description">
            Compare learner performance, monitor course completion, and find questions that may need improvement.
        </p>
    </div>
</header>

<?php if (!$analyticsReady) : ?>
    <section class="admin-state-card" aria-labelledby="learner-analytics-unavailable-title">
        <span class="admin-state-icon" aria-hidden="true">
            <i class="fa-solid fa-database"></i>
        </span>
        <h2 id="learner-analytics-unavailable-title" class="admin-state-title">
            Learner analytics are not available yet
        </h2>
        <p class="admin-state-copy">
            Complete the learning and quiz database setup, then return to this page.
        </p>
        <?php if ($missingTables !== []) : ?>
            <p class="admin-state-copy">The following required tables could not be found:</p>
            <ul class="admin-missing-table-list" aria-label="Missing database tables">
                <?php foreach ($missingTables as $table) : ?>
                    <li><code><?= h((string)$table) ?></code></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </section>
<?php else : ?>
    <section class="admin-filter-panel" aria-label="Learner result filters">
        <?= $this->Form->create(null, [
            'type' => 'get',
            'url' => '/admin/learners',
            'class' => 'admin-filter-form',
            'valueSources' => ['query'],
        ]) ?>
            <div class="admin-filter-field">
                <label for="learner-topic">Topic</label>
                <?= $this->Form->select('topic', $topicOptions, [
                    'id' => 'learner-topic',
                    'class' => 'form-select',
                    'value' => $selectedTopic,
                    'empty' => 'All topics',
                ]) ?>
            </div>
            <div class="admin-filter-field">
                <label for="learner-course">Course</label>
                <?= $this->Form->select('course', $courseOptions, [
                    'id' => 'learner-course',
                    'class' => 'form-select',
                    'value' => $selectedCourse,
                    'empty' => 'All courses',
                ]) ?>
            </div>
            <div class="admin-filter-actions">
                <?= $this->Form->button('Apply filters', ['class' => 'btn btn-primary btn-sm']) ?>
                <?= $this->Html->link('Reset', '/admin/learners', ['class' => 'btn btn-secondary btn-sm']) ?>
            </div>
        <?= $this->Form->end() ?>
    </section>

    <section class="admin-kpi-grid" aria-label="Learner performance summary">
        <article class="admin-kpi-card">
            <div class="admin-kpi-heading">
                <p class="admin-kpi-label">Learners</p>
                <span class="admin-kpi-icon" aria-hidden="true"><i class="fa-solid fa-users"></i></span>
            </div>
            <div class="admin-kpi-value"><?= h($formatCount($learnerCount)) ?></div>
            <p class="admin-kpi-meta">Learners in the selected course scope</p>
        </article>

        <article class="admin-kpi-card">
            <div class="admin-kpi-heading">
                <p class="admin-kpi-label">Quiz attempts</p>
                <span class="admin-kpi-icon" aria-hidden="true"><i class="fa-solid fa-list-check"></i></span>
            </div>
            <div class="admin-kpi-value"><?= h($formatCount($attemptCount)) ?></div>
            <p class="admin-kpi-meta">Submitted attempts only</p>
        </article>

        <article class="admin-kpi-card">
            <div class="admin-kpi-heading">
                <p class="admin-kpi-label">Average quiz score</p>
                <span class="admin-kpi-icon" aria-hidden="true"><i class="fa-solid fa-chart-simple"></i></span>
            </div>
            <div class="admin-kpi-value">
                <?= $averageScore === null ? '&mdash;' : h($formatPercent($averageScore)) ?>
            </div>
            <p class="admin-kpi-meta">Across submitted attempts</p>
        </article>

        <article class="admin-kpi-card">
            <div class="admin-kpi-heading">
                <p class="admin-kpi-label">Course completion</p>
                <span class="admin-kpi-icon" aria-hidden="true"><i class="fa-solid fa-flag-checkered"></i></span>
            </div>
            <div class="admin-kpi-value"><?= h($formatPercent($completionRate)) ?></div>
            <p class="admin-kpi-meta">Completed enrolments in scope</p>
        </article>
    </section>

    <div class="admin-dashboard-grid learner-results-grid">
        <section class="admin-panel" aria-labelledby="learner-results-title">
            <header class="admin-panel-header">
                <div>
                    <h2 id="learner-results-title" class="admin-panel-title">Learner results &amp; progress</h2>
                    <p class="admin-panel-description">
                        Best submitted score, attempt count, completion status, and course content progress.
                    </p>
                </div>
                <span class="learner-panel-count"><?= h($formatCount(count($resultRows))) ?> results</span>
            </header>

            <?php if ($resultRows === []) : ?>
                <div class="admin-empty-state">
                    <i class="fa-solid fa-user-clock" aria-hidden="true"></i>
                    <strong>No learner results match these filters</strong>
                    <p>Choose another course or topic, or wait for learners to enrol.</p>
                </div>
            <?php else : ?>
                <div class="admin-panel-body admin-panel-body-flush admin-table-scroll table-responsive">
                    <table class="admin-data-table learner-results-table">
                        <caption class="visually-hidden">
                            Learner quiz results, completion status, and course content progress
                        </caption>
                        <thead>
                            <tr>
                                <th scope="col">Learner</th>
                                <th scope="col">Course / topic</th>
                                <th scope="col">Completion</th>
                                <th scope="col">Content progress</th>
                                <th scope="col">Best score</th>
                                <th scope="col">Attempts</th>
                                <th scope="col">Last activity</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($resultRows as $result) : ?>
                                <?php
                                $status = $valueOf($result, 'completion_status', 'unknown');
                                $progress = $valueOf($result, 'progress_percentage', 0);
                                $score = $valueOf($result, 'best_score');
                                ?>
                                <tr>
                                    <td>
                                        <span class="admin-table-primary">
                                            <?= h((string)$valueOf($result, 'learner_name', 'Unknown learner')) ?>
                                        </span>
                                        <span class="admin-table-secondary">
                                            <?= h((string)$valueOf($result, 'email', '')) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="admin-table-primary">
                                            <?= h((string)$valueOf($result, 'course_title', 'Untitled course')) ?>
                                        </span>
                                        <span class="admin-table-secondary">
                                            <?= h((string)$valueOf($result, 'topic_title', 'Uncategorised')) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="admin-status is-<?= h($statusKey($status)) ?>">
                                            <?= h($statusLabel($status)) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="learner-progress-detail">
                                            <div class="admin-progress-cell">
                                                <progress
                                                    class="admin-progress"
                                                    max="100"
                                                    value="<?= h((string)$progressValue($progress)) ?>"
                                                >
                                                    <?= h($formatPercent($progress)) ?>
                                                </progress>
                                                <span class="admin-progress-value">
                                                    <?= h($formatPercent($progress)) ?>
                                                </span>
                                            </div>
                                            <span class="admin-table-secondary">
                                                <?= h($formatCount($valueOf($result, 'completed_lessons', 0))) ?> of
                                                <?= h($formatCount($valueOf($result, 'lesson_count', 0))) ?> lessons
                                            </span>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="learner-score <?= h($scoreClass($score)) ?>">
                                            <?= $score === null ? 'No score' : h($formatPercent($score)) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="learner-attempt-count">
                                            <?= h($formatCount($valueOf($result, 'attempt_count', 0))) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <time class="learner-last-activity">
                                            <?= h($formatDate($valueOf($result, 'last_activity'))) ?>
                                        </time>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </section>

        <section class="admin-panel" aria-labelledby="low-scoring-questions-title">
            <header class="admin-panel-header">
                <div>
                    <h2 id="low-scoring-questions-title" class="admin-panel-title">Questions needing review</h2>
                    <p class="admin-panel-description">
                        Questions answered correctly by fewer than <?= h((string)$lowScoreThreshold) ?>% of learners.
                    </p>
                </div>
                <span class="learner-review-threshold">
                    <i class="fa-solid fa-triangle-exclamation" aria-hidden="true"></i>
                    Below <?= h((string)$lowScoreThreshold) ?>%
                </span>
            </header>

            <?php if ($questionRows === []) : ?>
                <div class="admin-empty-state">
                    <i class="fa-solid fa-circle-check" aria-hidden="true"></i>
                    <strong>No low-scoring questions in this view</strong>
                    <p>Questions will appear after submitted responses fall below the review threshold.</p>
                </div>
            <?php else : ?>
                <div class="admin-panel-body admin-panel-body-flush admin-table-scroll table-responsive">
                    <table class="admin-data-table learner-question-table">
                        <caption class="visually-hidden">Questions with a low correct-response rate</caption>
                        <thead>
                            <tr>
                                <th scope="col">Question</th>
                                <th scope="col">Course / topic</th>
                                <th scope="col">Responses</th>
                                <th scope="col">Correct response rate</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($questionRows as $question) : ?>
                                <?php $correctRate = $valueOf($question, 'correct_rate', 0); ?>
                                <tr>
                                    <td>
                                        <span class="admin-table-primary learner-question-prompt">
                                            <?= h((string)$valueOf(
                                                $question,
                                                'question_prompt',
                                                'Untitled question',
                                            )) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="admin-table-primary">
                                            <?= h((string)$valueOf($question, 'course_title', 'Untitled course')) ?>
                                        </span>
                                        <span class="admin-table-secondary">
                                            <?= h((string)$valueOf($question, 'topic_title', 'Uncategorised')) ?>
                                        </span>
                                    </td>
                                    <td><?= h($formatCount($valueOf($question, 'response_count', 0))) ?></td>
                                    <td>
                                        <div class="admin-progress-cell learner-question-rate">
                                            <progress
                                                class="admin-progress is-low"
                                                max="100"
                                                value="<?= h((string)$progressValue($correctRate)) ?>"
                                            >
                                                <?= h($formatPercent($correctRate)) ?>
                                            </progress>
                                            <span class="learner-score is-low">
                                                <?= h($formatPercent($correctRate)) ?>
                                            </span>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </section>
    </div>
<?php endif; ?>
