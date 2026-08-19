<?php
declare(strict_types=1);

namespace App\Controller\Admin;

use App\Service\AdminAnalyticsService;
use Cake\Datasource\ConnectionManager;

/**
 * Administrator course participation and completion reporting.
 */
class InsightsController extends AppController
{
    /**
     * Display the read-only course participation dashboard.
     */
    public function index(): void
    {
        $this->request->allowMethod(['get']);

        $periodQuery = $this->request->getQuery('period');
        $period = is_string($periodQuery) ? $periodQuery : 'all';

        $courseQuery = $this->request->getQuery('course');
        $courseId = is_string($courseQuery) && ctype_digit($courseQuery) && (int)$courseQuery > 0
            ? (int)$courseQuery
            : null;

        $service = new AdminAnalyticsService(ConnectionManager::get('default'));
        $dashboard = $service->dashboard($period, $courseId);

        $this->set([
            'activeNav' => 'admin',
            'activeAdminNav' => 'insights',
            'analyticsReady' => $dashboard['ready'],
            'missingTables' => $dashboard['missing_tables'],
            'filters' => $dashboard['filters'],
            'periodOptions' => AdminAnalyticsService::PERIOD_OPTIONS,
            'courses' => $dashboard['courses'],
            'summary' => $dashboard['summary'],
            'courseInsights' => $dashboard['course_insights'],
            'recentActivity' => $dashboard['recent_activity'],
        ]);
    }
}
