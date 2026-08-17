<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * LessonProgress Model
 *
 * @property \App\Model\Table\EnrolmentsTable&\Cake\ORM\Association\BelongsTo $Enrolments
 * @property \App\Model\Table\LessonsTable&\Cake\ORM\Association\BelongsTo $Lessons
 * @property \App\Model\Table\CoursesTable&\Cake\ORM\Association\BelongsTo $Courses
 * @property \App\Model\Table\LessonBlocksTable&\Cake\ORM\Association\BelongsTo $ResumeBlocks
 *
 * @method \App\Model\Entity\LessonProgress newEmptyEntity()
 * @method \App\Model\Entity\LessonProgress newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\LessonProgress> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\LessonProgress get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\LessonProgress findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\LessonProgress patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\LessonProgress> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\LessonProgress|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\LessonProgress saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\LessonProgress>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\LessonProgres>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\LessonProgress>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\LessonProgres> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\LessonProgress>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\LessonProgres>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\LessonProgress>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\LessonProgres> deleteManyOrFail(iterable $entities, array $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class LessonProgressTable extends Table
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

        $this->setTable('lesson_progress');
        $this->setDisplayField('status');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Enrolments', [
            'foreignKey' => 'enrolment_id',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('Lessons', [
            'foreignKey' => 'lesson_id',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('Courses', [
            'foreignKey' => 'course_id',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('ResumeBlocks', [
            'foreignKey' => 'resume_block_id',
            'className' => 'LessonBlocks',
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
            ->notEmptyString('enrolment_id');

        $validator
            ->notEmptyString('lesson_id');

        $validator
            ->notEmptyString('course_id');

        $validator
            ->scalar('status')
            ->maxLength('status', 20)
            ->notEmptyString('status');

        $validator
            ->allowEmptyString('resume_block_id');

        $validator
            ->nonNegativeInteger('resume_offset_seconds')
            ->notEmptyString('resume_offset_seconds');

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
        $rules->add($rules->isUnique(['enrolment_id', 'lesson_id']), ['errorField' => 'enrolment_id', 'message' => __('This combination of enrolment_id and lesson_id already exists')]);
        $rules->add($rules->existsIn(['enrolment_id'], 'Enrolments'), ['errorField' => 'enrolment_id']);
        $rules->add($rules->existsIn(['lesson_id'], 'Lessons'), ['errorField' => 'lesson_id']);
        $rules->add($rules->existsIn(['course_id'], 'Courses'), ['errorField' => 'course_id']);
        $rules->add($rules->existsIn(['resume_block_id'], 'ResumeBlocks'), ['errorField' => 'resume_block_id']);

        return $rules;
    }
}
