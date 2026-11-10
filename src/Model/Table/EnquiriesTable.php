<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Enquiries Model
 *
 * @property \App\Model\Table\UsersTable&\Cake\ORM\Association\BelongsTo $Users
 * @property \App\Model\Table\UsersTable&\Cake\ORM\Association\BelongsTo $AssignedAdmins
 * @method \App\Model\Entity\Enquiry newEmptyEntity()
 * @method \App\Model\Entity\Enquiry newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\Enquiry> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Enquiry get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\Enquiry findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\Enquiry patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\Enquiry> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\Enquiry|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\Enquiry saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\Enquiry>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Enquiry>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Enquiry>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Enquiry> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Enquiry>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Enquiry>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Enquiry>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Enquiry> deleteManyOrFail(iterable $entities, array $options = [])
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class EnquiriesTable extends Table
{
    public const MAX_MESSAGE_LENGTH = 16000;

    public const STATUS_NEW = 'new';

    public const STATUS_IN_PROGRESS = 'in_progress';

    public const STATUS_RESOLVED = 'resolved';

    public const STATUS_SPAM = 'spam';

    /**
     * Human-readable enquiry statuses for form controls and filters.
     *
     * @var array<string, string>
     */
    public const STATUS_OPTIONS = [
        self::STATUS_NEW => 'New',
        self::STATUS_IN_PROGRESS => 'In progress',
        self::STATUS_RESOLVED => 'Resolved',
        self::STATUS_SPAM => 'Spam',
    ];

    /**
     * Initialize method
     *
     * @param array<string, mixed> $config The configuration for the Table.
     * @return void
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('enquiries');
        $this->setDisplayField('full_name');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');
        $this->addBehavior('LearningNotifications');

        $this->belongsTo('Users', [
            'foreignKey' => 'user_id',
        ]);
        $this->belongsTo('AssignedAdmins', [
            'foreignKey' => 'assigned_admin_id',
            'className' => 'Users',
        ]);
    }

    /**
     * Default validation rules.
     *
     * @param \Cake\Validation\Validator $validator Validator instance.
     * @return \Cake\Validation\Validator
     */
    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->uuid('user_id')
            ->allowEmptyString('user_id');

        $validator
            ->scalar('full_name')
            ->maxLength('full_name', 180)
            ->requirePresence('full_name', 'create')
            ->notEmptyString('full_name');

        $validator
            ->scalar('email')
            ->email('email', false, 'Enter a valid email address.')
            ->add('email', 'validDomainStructure', [
                'rule' => static function ($value): bool {
                    $domain = strtolower((string)substr(strrchr((string)$value, '@') ?: '', 1));
                    $labels = explode('.', $domain);

                    if (count($labels) < 2 || count($labels) > 6) {
                        return false;
                    }

                    foreach ($labels as $label) {
                        if (preg_match('/^[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?$/', $label) !== 1) {
                            return false;
                        }
                    }

                    return count($labels) === count(array_unique($labels))
                        && preg_match('/^[a-z]{2,24}$/', (string)end($labels)) === 1;
                },
                'message' => 'Enter a valid email address.',
            ])
            ->maxLength('email', 254)
            ->requirePresence('email', 'create')
            ->notEmptyString('email', 'Enter your email address.');

        $validator
            ->scalar('subject')
            ->maxLength('subject', 180)
            ->requirePresence('subject', 'create')
            ->notEmptyString('subject');

        $validator
            ->scalar('message')
            ->maxLength(
                'message',
                self::MAX_MESSAGE_LENGTH,
                'Your message must be no more than 16,000 characters.',
            )
            ->requirePresence('message', 'create')
            ->notEmptyString('message');

        $validator
            ->scalar('status')
            ->maxLength('status', 20)
            ->inList('status', array_keys(self::STATUS_OPTIONS))
            ->notEmptyString('status');

        $validator
            ->uuid('assigned_admin_id')
            ->allowEmptyString('assigned_admin_id');

        $validator
            ->dateTime('resolved_at')
            ->allowEmptyDateTime('resolved_at');

        $validator
            ->dateTime('confirmation_sent_at')
            ->allowEmptyDateTime('confirmation_sent_at');

        $validator
            ->scalar('reply_subject')
            ->maxLength('reply_subject', 255)
            ->allowEmptyString('reply_subject');

        $validator
            ->scalar('reply_message')
            ->allowEmptyString('reply_message');

        $validator
            ->scalar('reply_from_email')
            ->email('reply_from_email')
            ->maxLength('reply_from_email', 254)
            ->allowEmptyString('reply_from_email');

        $validator
            ->dateTime('replied_at')
            ->allowEmptyDateTime('replied_at');

        return $validator;
    }

    /**
     * Returns a rules checker object that will be used for validating
     * application integrity.
     *
     * @param \Cake\ORM\RulesChecker $rules The rules object to be modified.
     * @return \Cake\ORM\RulesChecker
     */
    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add($rules->existsIn(['user_id'], 'Users'), ['errorField' => 'user_id']);
        $rules->add($rules->existsIn(['assigned_admin_id'], 'AssignedAdmins'), ['errorField' => 'assigned_admin_id']);

        return $rules;
    }
}
