<?php
declare(strict_types=1);

namespace App\Service;

use Cake\Database\Exception\UniqueConstraintViolationException;
use Cake\ORM\Locator\LocatorAwareTrait;

/** Persistent, atomic limits shared by web requests and mail workers. */
class NotificationRateLimiter
{
    use LocatorAwareTrait;

    /** Atomically reserve one action in a fixed time window. */
    public function take(string $scope, int $limit, int $seconds): bool
    {
        $table = $this->fetchTable('NotificationRateLimits');
        $window = intdiv(time(), $seconds) * $seconds;
        if (!$table->exists(['scope' => $scope])) {
            try {
                $table->getConnection()->insert('notification_rate_limits', [
                    'scope' => $scope, 'window_start' => $window, 'attempts' => 0,
                ]);
            } catch (UniqueConstraintViolationException) {
                // Another request created the same counter.
            }
        }
        $table->updateAll(['window_start' => $window, 'attempts' => 0], [
            'scope' => $scope, 'window_start <' => $window,
        ]);
        $query = $table->updateQuery();

        return $query->set(['attempts' => $query->expr('attempts + 1')])
            ->where(['scope' => $scope, 'window_start' => $window, 'attempts <' => $limit])
            ->execute()->rowCount() === 1;
    }
}
