<?php
declare(strict_types=1);

namespace App\Model\Table;

use App\Model\Entity\Enrolment;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Enrolments Model
 *
 * @property \App\Model\Table\UsersTable&\Cake\ORM\Association\BelongsTo $Users
 * @property \App\Model\Table\CoursesTable&\Cake\ORM\Association\BelongsTo $Courses
 * @property \App\Model\Table\CertificatesTable&\Cake\ORM\Association\HasOne $Certificates
 * @property \App\Model\Table\EnrolmentProgressSummaryTable&\Cake\ORM\Association\HasMany $EnrolmentProgressSummary
 * @property \App\Model\Table\LessonProgressTable&\Cake\ORM\Association\HasMany $LessonProgress
 * @property \App\Model\Table\QuizAttemptsTable&\Cake\ORM\Association\HasMany $QuizAttempts
 * @method \App\Model\Entity\Enrolment newEmptyEntity()
 * @method \App\Model\Entity\Enrolment newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\Enrolment> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Enrolment get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\Enrolment findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\Enrolment patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\Enrolment> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\Enrolment|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\Enrolment saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\Enrolment>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Enrolment>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Enrolment>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Enrolment> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Enrolment>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Enrolment>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Enrolment>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Enrolment> deleteManyOrFail(iterable $entities, array $options = [])
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class EnrolmentsTable extends Table
{
    /**
     * Initialize method
     *
     * @param array<string, mixed> $config The configuration for the Table.
     * @return void
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('enrolments');
        $this->setDisplayField('status');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Users', [
            'foreignKey' => 'user_id',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('Courses', [
            'foreignKey' => 'course_id',
            'joinType' => 'INNER',
        ]);
        $this->hasOne('Certificates', [
            'foreignKey' => 'enrolment_id',
        ]);
        $this->hasMany('EnrolmentProgressSummary', [
            'foreignKey' => 'enrolment_id',
        ]);
        $this->hasMany('LessonProgress', [
            'dependent' => true,
            'foreignKey' => 'enrolment_id',
        ]);
        $this->hasMany('QuizAttempts', [
            'foreignKey' => 'enrolment_id',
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
            ->requirePresence('user_id', 'create')
            ->notEmptyString('user_id');

        $validator
            ->integer('course_id')
            ->requirePresence('course_id', 'create')
            ->notEmptyString('course_id');

        $validator
            ->scalar('status')
            ->maxLength('status', 20)
            ->inList('status', [
                Enrolment::STATUS_NOT_STARTED,
                Enrolment::STATUS_IN_PROGRESS,
                Enrolment::STATUS_COMPLETED,
                Enrolment::STATUS_WITHDRAWN,
            ])
            ->requirePresence('status', 'create')
            ->notEmptyString('status');

        $validator
            ->dateTime('enrolled_at')
            ->notEmptyDateTime('enrolled_at');

        $validator
            ->dateTime('started_at')
            ->allowEmptyDateTime('started_at');

        $validator
            ->dateTime('last_accessed_at')
            ->allowEmptyDateTime('last_accessed_at');

        $validator
            ->dateTime('completed_at')
            ->allowEmptyDateTime('completed_at');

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
        $rules->add($rules->isUnique(['user_id', 'course_id']), [
            'errorField' => 'user_id',
            'message' => __('This combination of user_id and course_id already exists'),
        ]);
        $rules->add($rules->isUnique(['id', 'course_id']), [
            'errorField' => 'id',
            'message' => __('This combination of id and course_id already exists'),
        ]);
        $rules->add($rules->existsIn(['user_id'], 'Users'), ['errorField' => 'user_id']);
        $rules->add($rules->existsIn(['course_id'], 'Courses'), ['errorField' => 'course_id']);

        return $rules;
    }
}
