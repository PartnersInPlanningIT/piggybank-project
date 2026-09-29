<?php
declare(strict_types=1);

namespace App\Controller\Admin;

use App\Service\LearnerAnalyticsService;
use Cake\Datasource\ConnectionManager;

/**
 * Administrator reporting for learner quiz results and course progress.
 */
class LearnersController extends AppController
{
    /**
     * Display the read-only learner results feature within the admin area.
     */
    public function index(): void
    {
        $this->request->allowMethod(['get']);

        $courseId = $this->positiveIntegerQuery('course');
        $topicId = $this->positiveIntegerQuery('topic');

        $service = new LearnerAnalyticsService(ConnectionManager::get('default'));
        $report = $service->report($courseId, $topicId);

        $this->set([
            'activeNav' => 'admin',
            'activeAdminNav' => 'learners',
            'analyticsReady' => $report['ready'],
            'missingTables' => $report['missing_tables'],
            'filters' => $report['filters'],
            'courses' => $report['courses'],
            'topics' => $report['topics'],
            'summary' => $report['summary'],
            'learnerResults' => $report['learner_results'],
            'lowScoringQuestions' => $report['low_scoring_questions'],
            'lowScoreThreshold' => LearnerAnalyticsService::LOW_SCORE_THRESHOLD,
        ]);
    }

    /**
     * Read a strictly positive integer query parameter.
     */
    private function positiveIntegerQuery(string $name): ?int
    {
        $value = $this->request->getQuery($name);

        return is_string($value) && ctype_digit($value) && (int)$value > 0
            ? (int)$value
            : null;
    }
}
