<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Table;
use Cake\Validation\Validator;

class NotificationsTable extends Table
{
    /** Configure message ownership and related course associations. */
    public function initialize(array $config): void
    {
        parent::initialize($config);
        $this->addBehavior('Timestamp');
        $this->belongsTo('Courses');
        $this->belongsTo('Senders', ['className' => 'Users', 'foreignKey' => 'sender_id']);
        $this->hasMany('NotificationRecipients');
    }

    /** Validate notification text and supported audience types. */
    public function validationDefault(Validator $validator): Validator
    {
        return $validator
            ->scalar('title')->requirePresence('title', 'create')->notEmptyString('title')->maxLength('title', 180)
            ->scalar('body')->requirePresence('body', 'create')->notEmptyString('body')->maxLength('body', 10000)
            ->inList('audience', ['all', 'course', 'selected']);
    }
}
