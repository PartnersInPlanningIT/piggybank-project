<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Table;

class NotificationRateLimitsTable extends Table
{
    /** Key counters by their sender, recipient or event scope. */
    public function initialize(array $config): void
    {
        parent::initialize($config);
        $this->setPrimaryKey('scope');
    }
}
