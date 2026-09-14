<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Table;

class NotificationRecipientsTable extends Table
{
    /** Connect per-learner read state to its shared message. */
    public function initialize(array $config): void
    {
        parent::initialize($config);
        $this->belongsTo('Notifications');
        $this->belongsTo('Users');
    }
}
