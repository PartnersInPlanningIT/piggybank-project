<?php
declare(strict_types=1);

namespace App\Service;

use Cake\Database\Connection;
use Cake\I18n\DateTime;

/**
 * Builds the read-only reporting data used by the administrator insights page.
 */
class AdminAnalyticsService
{
    /**
     * Enrolment cohort filters exposed by the dashboard.
     *
     * @var array<string, string>
     */
    public const PERIOD_OPTIONS = [
        'all' => 'All time',
        '30' => 'Last 30 days',
        '90' => 'Last 90 days',
    ];

    /**
     * Tables required for course participation reporting.
     *
     * @var array<string>
     */
    private const REQUIRED_TABLES = [
        'users',
        'courses',
        'lessons',
        'enrolments',
        'lesson_progress',
    ];

    /**
     * @param \Cake\Database\Connection $connection Reporting datasource.
     */
    public function __construct(private readonly Connection $connection)
    {
    }

    /**
     * Return a complete dashboard payload, including safe empty states.
     *
     * The date filter describes the enrolment cohort: an enrolment is included
     * when its enrolled_at value falls within the selected period.
     *
     * @return array<string, mixed>
     */
    public function dashboard(string $period = 'all', ?int $courseId = null): array
    {
        $period = array_key_exists($period, self::PERIOD_OPTIONS) ? $period : 'all';
        $missingTables = $this->missingTables();
        if ($missingTables !== []) {
            return [
                'ready' => false,
                'missing_tables' => $missingTables,
                'filters' => ['period' => $period, 'course' => null],
                'courses' => [],
                'summary' => $this->emptySummary(),
                'course_insights' => [],
                'recent_activity' => [],
            ];
        }

        $courses = $this->courses();
        $availableCourseIds = array_map(
            static fn(array $course): int => (int)$course['id'],
            $courses,
        );
        if ($courseId !== null && !in_array($courseId, $availableCourseIds, true)) {
            $courseId = null;
        }

        $since = $period === 'all'
            ? null
            : DateTime::now()->subDays((int)$period)->startOfDay()->format('Y-m-d H:i:s');

        return [
            'ready' => true,
            'missing_tables' => [],
            'filters' => ['period' => $period, 'course' => $courseId],
            'courses' => $courses,
            'summary' => $this->summary($since, $courseId),
            'course_insights' => $this->courseInsights($since, $courseId),
            'recent_activity' => $this->recentActivity($since, $courseId),
        ];
    }

    /**
     * @return array<string>
     */
    private function missingTables(): array
    {
        $available = array_map(
            'strtolower',
            $this->connection->getSchemaCollection()->listTables(),
        );

        return array_values(array_diff(self::REQUIRED_TABLES, $available));
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function courses(): array
    {
        $rows = $this->connection->execute(
            'SELECT id, title, status FROM courses ORDER BY title ASC',
        )->fetchAll('assoc');

        return array_map(static function (array $row): array {
            return [
                'id' => (int)$row['id'],
                'title' => (string)$row['title'],
                'status' => (string)$row['status'],
            ];
        }, $rows);
    }

    /**
     * @return array<string, int|float>
     */
    private function summary(?string $since, ?int $courseId): array
    {
        [$where, $params, $types] = $this->enrolmentWhere($since, $courseId);
        $sql = <<<SQL
SELECT
    COUNT(CASE WHEN e.status <> 'withdrawn' THEN 1 END) AS total_enrolments,
    COUNT(DISTINCT CASE WHEN e.status <> 'withdrawn' THEN e.user_id END) AS enrolled_learners,
    COUNT(DISTINCT CASE WHEN e.status IN ('in_progress', 'completed') THEN e.user_id END)
        AS participating_learners,
    COUNT(CASE WHEN e.status = 'not_started' THEN 1 END) AS not_started,
    COUNT(CASE WHEN e.status = 'in_progress' THEN 1 END) AS in_progress,
    COUNT(CASE WHEN e.status = 'completed' THEN 1 END) AS completed,
    COUNT(CASE WHEN e.status = 'withdrawn' THEN 1 END) AS withdrawn
FROM enrolments e
{$where}
SQL;
        $row = $this->connection->execute($sql, $params, $types)->fetch('assoc');
        if (!is_array($row)) {
            return $this->emptySummary();
        }

        $total = (int)$row['total_enrolments'];
        $enrolledLearners = (int)$row['enrolled_learners'];
        $participatingLearners = (int)$row['participating_learners'];
        $completed = (int)$row['completed'];

        return [
            'total_enrolments' => $total,
            'enrolled_learners' => $enrolledLearners,
            'participating_learners' => $participatingLearners,
            'participation_rate' => $this->percentage($participatingLearners, $enrolledLearners),
            'completions' => $completed,
            'completion_rate' => $this->percentage($completed, $total),
            'not_started' => (int)$row['not_started'],
            'in_progress' => (int)$row['in_progress'],
            'completed' => $completed,
            'withdrawn' => (int)$row['withdrawn'],
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function courseInsights(?string $since, ?int $courseId): array
    {
        [$joinFilters, $params, $types] = $this->enrolmentJoinFilters($since);
        $courseWhere = '';
        if ($courseId !== null) {
            $courseWhere = 'WHERE c.id = :course_id';
            $params['course_id'] = $courseId;
            $types['course_id'] = 'integer';
        }

        $sql = <<<SQL
SELECT
    c.id,
    c.title,
    c.status,
    COUNT(DISTINCT CASE WHEN e.status <> 'withdrawn' THEN e.id END) AS enrollment_count,
    COUNT(DISTINCT CASE WHEN e.status IN ('in_progress', 'completed') THEN e.user_id END)
        AS participating_learners,
    COUNT(DISTINCT CASE WHEN e.status = 'completed' THEN e.id END) AS completions,
    COUNT(DISTINCT CASE WHEN e.status = 'withdrawn' THEN e.id END) AS withdrawn_count,
    COUNT(DISTINCT CASE
        WHEN e.status <> 'withdrawn' AND lp.status = 'completed' THEN lp.id
    END) AS completed_lesson_records,
    COUNT(DISTINCT CASE WHEN l.status = 'published' THEN l.id END) AS published_lesson_count,
    MAX(COALESCE(e.last_accessed_at, e.completed_at, e.started_at, e.enrolled_at)) AS last_activity
FROM courses c
LEFT JOIN enrolments e ON e.course_id = c.id{$joinFilters}
LEFT JOIN lessons l ON l.course_id = c.id AND l.status = 'published'
LEFT JOIN lesson_progress lp
    ON lp.enrolment_id = e.id
    AND lp.lesson_id = l.id
    AND lp.status = 'completed'
{$courseWhere}
GROUP BY c.id, c.title, c.status
ORDER BY enrollment_count DESC, c.title ASC
SQL;
        $rows = $this->connection->execute($sql, $params, $types)->fetchAll('assoc');

        return array_map(function (array $row): array {
            $enrolments = (int)$row['enrollment_count'];
            $completions = (int)$row['completions'];
            $publishedLessons = (int)$row['published_lesson_count'];
            $progressDenominator = $enrolments * $publishedLessons;

            return [
                'id' => (int)$row['id'],
                'title' => (string)$row['title'],
                'status' => (string)$row['status'],
                'enrollment_count' => $enrolments,
                'participating_learners' => (int)$row['participating_learners'],
                'completions' => $completions,
                'withdrawn_count' => (int)$row['withdrawn_count'],
                'completion_rate' => $this->percentage($completions, $enrolments),
                'average_progress' => $this->percentage(
                    (int)$row['completed_lesson_records'],
                    $progressDenominator,
                ),
                'last_activity' => $row['last_activity'] !== null
                    ? (string)$row['last_activity']
                    : null,
            ];
        }, $rows);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function recentActivity(?string $since, ?int $courseId): array
    {
        [$where, $params, $types] = $this->enrolmentWhere($since, $courseId);
        $sql = <<<SQL
SELECT
    e.id,
    u.first_name,
    u.last_name,
    u.email,
    c.title AS course_title,
    e.status,
    COUNT(DISTINCT l.id) AS published_lesson_count,
    COUNT(DISTINCT CASE WHEN lp.status = 'completed' THEN lp.id END) AS completed_lessons,
    COALESCE(e.last_accessed_at, e.completed_at, e.started_at, e.enrolled_at) AS last_activity
FROM enrolments e
INNER JOIN users u ON u.id = e.user_id
INNER JOIN courses c ON c.id = e.course_id
LEFT JOIN lessons l ON l.course_id = c.id AND l.status = 'published'
LEFT JOIN lesson_progress lp
    ON lp.enrolment_id = e.id
    AND lp.lesson_id = l.id
    AND lp.status = 'completed'
{$where}
GROUP BY
    e.id,
    u.first_name,
    u.last_name,
    u.email,
    c.title,
    e.status,
    e.last_accessed_at,
    e.completed_at,
    e.started_at,
    e.enrolled_at
ORDER BY last_activity DESC
LIMIT 10
SQL;
        $rows = $this->connection->execute($sql, $params, $types)->fetchAll('assoc');

        return array_map(function (array $row): array {
            $name = trim((string)$row['first_name'] . ' ' . (string)$row['last_name']);
            $progress = $this->percentage(
                (int)$row['completed_lessons'],
                (int)$row['published_lesson_count'],
            );

            return [
                'learner_name' => $name !== '' ? $name : (string)$row['email'],
                'email' => (string)$row['email'],
                'course_title' => (string)$row['course_title'],
                'status' => (string)$row['status'],
                'progress_percentage' => $progress,
                'last_activity' => (string)$row['last_activity'],
            ];
        }, $rows);
    }

    /**
     * @return array{0: string, 1: array<string, mixed>, 2: array<string, string>}
     */
    private function enrolmentWhere(?string $since, ?int $courseId): array
    {
        $conditions = [];
        $params = [];
        $types = [];

        if ($since !== null) {
            $conditions[] = 'e.enrolled_at >= :since';
            $params['since'] = $since;
            $types['since'] = 'datetime';
        }
        if ($courseId !== null) {
            $conditions[] = 'e.course_id = :course_id';
            $params['course_id'] = $courseId;
            $types['course_id'] = 'integer';
        }

        $where = $conditions === [] ? '' : 'WHERE ' . implode(' AND ', $conditions);

        return [$where, $params, $types];
    }

    /**
     * @return array{0: string, 1: array<string, mixed>, 2: array<string, string>}
     */
    private function enrolmentJoinFilters(?string $since): array
    {
        if ($since === null) {
            return ['', [], []];
        }

        return [
            ' AND e.enrolled_at >= :since',
            ['since' => $since],
            ['since' => 'datetime'],
        ];
    }

    /**
     * @return array<string, int|float>
     */
    private function emptySummary(): array
    {
        return [
            'total_enrolments' => 0,
            'enrolled_learners' => 0,
            'participating_learners' => 0,
            'participation_rate' => 0.0,
            'completions' => 0,
            'completion_rate' => 0.0,
            'not_started' => 0,
            'in_progress' => 0,
            'completed' => 0,
            'withdrawn' => 0,
        ];
    }

    /**
     * Calculate a bounded percentage while protecting zero-value cohorts.
     */
    private function percentage(int $numerator, int $denominator): float
    {
        if ($denominator < 1) {
            return 0.0;
        }

        return round(min(100, $numerator / $denominator * 100), 1);
    }
}
