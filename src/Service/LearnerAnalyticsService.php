<?php
declare(strict_types=1);

namespace App\Service;

use Cake\Database\Connection;

/**
 * Builds administrator reporting for learner results and learning progress.
 */
class LearnerAnalyticsService
{
    /** Questions below this correct-response rate are highlighted for review. */
    public const LOW_SCORE_THRESHOLD = 70;

    /**
     * Tables required by the learner reporting queries.
     *
     * @var array<string>
     */
    private const REQUIRED_TABLES = [
        'users',
        'course_categories',
        'courses',
        'tags',
        'courses_tags',
        'lessons',
        'enrolments',
        'lesson_progress',
        'quiz_attempts',
        'quiz_responses',
    ];

    /**
     * @param \Cake\Database\Connection $connection Reporting datasource.
     */
    public function __construct(private readonly Connection $connection)
    {
    }

    /**
     * Return the complete admin learner-report payload.
     *
     * Topics match both a course's primary category and its tags with the same
     * topic slug, so courses covering multiple topics stay in the report.
     *
     * @return array<string, mixed>
     */
    public function report(?int $courseId = null, ?int $topicId = null): array
    {
        $missingTables = $this->missingTables();
        if ($missingTables !== []) {
            return [
                'ready' => false,
                'missing_tables' => $missingTables,
                'filters' => ['course' => null, 'topic' => null],
                'courses' => [],
                'topics' => [],
                'summary' => $this->emptySummary(),
                'learner_results' => [],
                'low_scoring_questions' => [],
            ];
        }

        $courses = $this->courses();
        $topics = $this->topics();
        $courseId = $this->validatedId($courseId, $courses);
        $topicId = $this->validatedId($topicId, $topics);

        return [
            'ready' => true,
            'missing_tables' => [],
            'filters' => ['course' => $courseId, 'topic' => $topicId],
            'courses' => $courses,
            'topics' => $topics,
            'summary' => $this->summary($courseId, $topicId),
            'learner_results' => $this->learnerResults($courseId, $topicId),
            'low_scoring_questions' => $this->lowScoringQuestions($courseId, $topicId),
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
     * @return array<int, array{id: int, title: string, topic_id: int}>
     */
    private function courses(): array
    {
        $rows = $this->connection->execute(
            'SELECT id, title, category_id AS topic_id FROM courses ORDER BY title ASC',
        )->fetchAll('assoc');

        return array_map(static fn(array $row): array => [
            'id' => (int)$row['id'],
            'title' => (string)$row['title'],
            'topic_id' => (int)$row['topic_id'],
        ], $rows);
    }

    /**
     * @return array<int, array{id: int, title: string}>
     */
    private function topics(): array
    {
        $rows = $this->connection->execute(
            'SELECT id, name AS title FROM course_categories ORDER BY display_order ASC, name ASC',
        )->fetchAll('assoc');

        return array_map(static fn(array $row): array => [
            'id' => (int)$row['id'],
            'title' => (string)$row['title'],
        ], $rows);
    }

    /**
     * @param array<int, array<string, mixed>> $options Available filter options.
     */
    private function validatedId(?int $selectedId, array $options): ?int
    {
        if ($selectedId === null) {
            return null;
        }

        $availableIds = array_map(
            static fn(array $option): int => (int)$option['id'],
            $options,
        );

        return in_array($selectedId, $availableIds, true) ? $selectedId : null;
    }

    /**
     * @return array<string, int|float|null>
     */
    private function summary(?int $courseId, ?int $topicId): array
    {
        [$filters, $params, $types] = $this->filterConditions($courseId, $topicId);
        $sql = <<<SQL
SELECT
    COUNT(DISTINCT e.user_id) AS learner_count,
    COUNT(DISTINCT e.id) AS enrolment_count,
    COUNT(DISTINCT CASE WHEN e.status = 'completed' THEN e.id END) AS completed_count,
    COUNT(DISTINCT CASE WHEN qa.status = 'submitted' THEN qa.id END) AS quiz_attempt_count,
    AVG(CASE WHEN qa.status = 'submitted' THEN qa.score_percentage END) AS average_score
FROM enrolments e
INNER JOIN users u ON u.id = e.user_id AND u.role = 'learner'
INNER JOIN courses c ON c.id = e.course_id
LEFT JOIN quiz_attempts qa ON qa.enrolment_id = e.id
WHERE e.status <> 'withdrawn'{$filters}
SQL;
        $row = $this->connection->execute($sql, $params, $types)->fetch('assoc');
        if (!is_array($row)) {
            return $this->emptySummary();
        }

        $enrolments = (int)$row['enrolment_count'];
        $completed = (int)$row['completed_count'];

        return [
            'learner_count' => (int)$row['learner_count'],
            'enrolment_count' => $enrolments,
            'completed_count' => $completed,
            'completion_rate' => $this->percentage($completed, $enrolments),
            'quiz_attempt_count' => (int)$row['quiz_attempt_count'],
            'average_score' => $row['average_score'] === null
                ? null
                : round((float)$row['average_score'], 1),
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function learnerResults(?int $courseId, ?int $topicId): array
    {
        [$filters, $params, $types] = $this->filterConditions($courseId, $topicId);
        $sql = <<<SQL
SELECT
    e.id AS enrolment_id,
    u.first_name,
    u.last_name,
    u.email,
    c.title AS course_title,
    cc.name AS topic_title,
    e.status AS completion_status,
    COUNT(DISTINCT CASE WHEN l.status = 'published' THEN l.id END) AS lesson_count,
    COUNT(DISTINCT CASE WHEN lp.status = 'completed' THEN lp.lesson_id END) AS completed_lessons,
    COUNT(DISTINCT CASE WHEN qa.status = 'submitted' THEN qa.id END) AS attempt_count,
    MAX(CASE WHEN qa.status = 'submitted' THEN qa.score_percentage END) AS best_score,
    MAX(CASE WHEN qa.status = 'submitted' THEN qa.submitted_at END) AS latest_quiz_activity,
    COALESCE(e.last_accessed_at, e.completed_at, e.started_at, e.enrolled_at) AS course_activity
FROM enrolments e
INNER JOIN users u ON u.id = e.user_id AND u.role = 'learner'
INNER JOIN courses c ON c.id = e.course_id
INNER JOIN course_categories cc ON cc.id = c.category_id
LEFT JOIN lessons l ON l.course_id = c.id AND l.status = 'published'
LEFT JOIN lesson_progress lp
    ON lp.enrolment_id = e.id
    AND lp.lesson_id = l.id
    AND lp.status = 'completed'
LEFT JOIN quiz_attempts qa ON qa.enrolment_id = e.id
WHERE e.status <> 'withdrawn'{$filters}
GROUP BY
    e.id,
    u.first_name,
    u.last_name,
    u.email,
    c.title,
    cc.name,
    e.status,
    e.last_accessed_at,
    e.completed_at,
    e.started_at,
    e.enrolled_at
ORDER BY latest_quiz_activity DESC, course_activity DESC, u.last_name ASC, u.first_name ASC, c.title ASC
SQL;
        $rows = $this->connection->execute($sql, $params, $types)->fetchAll('assoc');

        return array_map(function (array $row): array {
            $lessonCount = (int)$row['lesson_count'];
            $completedLessons = (int)$row['completed_lessons'];
            $name = trim((string)$row['first_name'] . ' ' . (string)$row['last_name']);
            $activityCandidates = array_values(array_filter(
                [$row['latest_quiz_activity'], $row['course_activity']],
                static fn(mixed $value): bool => $value !== null && $value !== '',
            ));

            return [
                'enrolment_id' => (int)$row['enrolment_id'],
                'learner_name' => $name !== '' ? $name : (string)$row['email'],
                'email' => (string)$row['email'],
                'course_title' => (string)$row['course_title'],
                'topic_title' => (string)$row['topic_title'],
                'completion_status' => (string)$row['completion_status'],
                'lesson_count' => $lessonCount,
                'completed_lessons' => $completedLessons,
                'progress_percentage' => $this->percentage($completedLessons, $lessonCount),
                'attempt_count' => (int)$row['attempt_count'],
                'best_score' => $row['best_score'] === null
                    ? null
                    : round((float)$row['best_score'], 1),
                'last_activity' => $activityCandidates === []
                    ? null
                    : (string)max($activityCandidates),
            ];
        }, $rows);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function lowScoringQuestions(?int $courseId, ?int $topicId): array
    {
        [$filters, $params, $types] = $this->filterConditions($courseId, $topicId);
        $params['threshold'] = self::LOW_SCORE_THRESHOLD;
        $types['threshold'] = 'integer';

        $sql = <<<SQL
SELECT
    qr.question_id,
    qr.question_prompt_snapshot AS question_prompt,
    c.title AS course_title,
    cc.name AS topic_title,
    COUNT(qr.id) AS response_count,
    SUM(CASE WHEN qr.is_correct = 1 THEN 1 ELSE 0 END) AS correct_count
FROM quiz_responses qr
INNER JOIN quiz_attempts qa ON qa.id = qr.attempt_id AND qa.status = 'submitted'
INNER JOIN enrolments e ON e.id = qa.enrolment_id
INNER JOIN users u ON u.id = e.user_id AND u.role = 'learner'
INNER JOIN courses c ON c.id = e.course_id
INNER JOIN course_categories cc ON cc.id = c.category_id
WHERE qr.is_correct IS NOT NULL AND e.status <> 'withdrawn'{$filters}
GROUP BY qr.question_id, qr.question_prompt_snapshot, c.title, cc.name
HAVING (100.0 * SUM(CASE WHEN qr.is_correct = 1 THEN 1 ELSE 0 END) / COUNT(qr.id)) < :threshold
ORDER BY
    (1.0 * SUM(CASE WHEN qr.is_correct = 1 THEN 1 ELSE 0 END) / COUNT(qr.id)) ASC,
    response_count DESC,
    c.title ASC
SQL;
        $rows = $this->connection->execute($sql, $params, $types)->fetchAll('assoc');

        return array_map(function (array $row): array {
            $responses = (int)$row['response_count'];
            $correct = (int)$row['correct_count'];

            return [
                'question_id' => (int)$row['question_id'],
                'question_prompt' => (string)$row['question_prompt'],
                'course_title' => (string)$row['course_title'],
                'topic_title' => (string)$row['topic_title'],
                'response_count' => $responses,
                'correct_count' => $correct,
                'correct_rate' => $this->percentage($correct, $responses),
            ];
        }, $rows);
    }

    /**
     * Build filters shared by enrolment-backed reporting queries.
     *
     * @return array{0: string, 1: array<string, mixed>, 2: array<string, string>}
     */
    private function filterConditions(?int $courseId, ?int $topicId): array
    {
        $conditions = [];
        $params = [];
        $types = [];

        if ($courseId !== null) {
            $conditions[] = 'c.id = :course_id';
            $params['course_id'] = $courseId;
            $types['course_id'] = 'integer';
        }
        if ($topicId !== null) {
            $conditions[] = <<<SQL
(
    c.category_id = :topic_id
    OR EXISTS (
        SELECT 1
        FROM courses_tags ct
        INNER JOIN tags t ON t.id = ct.tag_id
        INNER JOIN course_categories topic ON topic.slug = t.slug
        WHERE ct.course_id = c.id AND topic.id = :tag_topic_id
    )
)
SQL;
            $params['topic_id'] = $topicId;
            $types['topic_id'] = 'integer';
            $params['tag_topic_id'] = $topicId;
            $types['tag_topic_id'] = 'integer';
        }

        return [
            $conditions === [] ? '' : ' AND ' . implode(' AND ', $conditions),
            $params,
            $types,
        ];
    }

    /**
     * @return array<string, int|float|null>
     */
    private function emptySummary(): array
    {
        return [
            'learner_count' => 0,
            'enrolment_count' => 0,
            'completed_count' => 0,
            'completion_rate' => 0.0,
            'quiz_attempt_count' => 0,
            'average_score' => null,
        ];
    }

    /** Calculate a bounded percentage while protecting empty cohorts. */
    private function percentage(int $numerator, int $denominator): float
    {
        if ($denominator < 1) {
            return 0.0;
        }

        return round(min(100, $numerator / $denominator * 100), 1);
    }
}
