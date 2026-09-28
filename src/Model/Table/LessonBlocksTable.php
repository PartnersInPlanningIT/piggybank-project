<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * LessonBlocks Model
 *
 * @property \App\Model\Table\LessonsTable&\Cake\ORM\Association\BelongsTo $Lessons
 *
 * @method \App\Model\Entity\LessonBlock newEmptyEntity()
 * @method \App\Model\Entity\LessonBlock newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\LessonBlock> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\LessonBlock get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\LessonBlock findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\LessonBlock patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\LessonBlock> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\LessonBlock|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\LessonBlock saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\LessonBlock>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\LessonBlock>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\LessonBlock>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\LessonBlock> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\LessonBlock>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\LessonBlock>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\LessonBlock>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\LessonBlock> deleteManyOrFail(iterable $entities, array $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class LessonBlocksTable extends Table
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

        $this->setTable('lesson_blocks');
        $this->setDisplayField('title');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');
        $this->addBehavior('LearningNotifications');

        $this->belongsTo('Lessons', [
            'foreignKey' => 'lesson_id',
            'joinType' => 'INNER',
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
            ->notEmptyString('lesson_id');

        $validator
            ->scalar('block_type')
            ->maxLength('block_type', 20)
            ->notEmptyString('block_type');

        $validator
            ->scalar('title')
            ->maxLength('title', 180)
            ->allowEmptyString('title');

        $validator
            ->scalar('body')
            ->maxLength('body', 4294967295)
            ->allowEmptyString('body');

        $validator
            ->scalar('media_url')
            ->maxLength('media_url', 500)
            ->allowEmptyString('media_url');

        $validator
            ->scalar('media_alt_text')
            ->maxLength('media_alt_text', 255)
            ->allowEmptyString('media_alt_text');

        $validator
            ->requirePresence('display_order', 'create')
            ->notEmptyString('display_order');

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
        $rules->add($rules->isUnique(['lesson_id', 'display_order']), ['errorField' => 'lesson_id', 'message' => __('This combination of lesson_id and display_order already exists')]);
        $rules->add($rules->isUnique(['id', 'lesson_id']), ['errorField' => 'id', 'message' => __('This combination of id and lesson_id already exists')]);
        $rules->add($rules->existsIn(['lesson_id'], 'Lessons'), ['errorField' => 'lesson_id']);

        return $rules;
    }
}
