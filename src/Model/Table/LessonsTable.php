<?php
declare(strict_types=1);

namespace App\Model\Table;

use App\Model\Entity\Lesson;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Lessons Model
 *
 * @property \App\Model\Table\CoursesTable&\Cake\ORM\Association\BelongsTo $Courses
 * @property \App\Model\Table\LessonBlocksTable&\Cake\ORM\Association\HasMany $LessonBlocks
 * @property \App\Model\Table\LessonProgressTable&\Cake\ORM\Association\HasMany $LessonProgress
 * @method \App\Model\Entity\Lesson newEmptyEntity()
 * @method \App\Model\Entity\Lesson newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\Lesson> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Lesson get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\Lesson findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\Lesson patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\Lesson> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\Lesson|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\Lesson saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\Lesson>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Lesson>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Lesson>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Lesson> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Lesson>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Lesson>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Lesson>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Lesson> deleteManyOrFail(iterable $entities, array $options = [])
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class LessonsTable extends Table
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

        $this->setTable('lessons');
        $this->setDisplayField('title');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');
        $this->addBehavior('LearningNotifications');

        $this->belongsTo('Courses', [
            'foreignKey' => 'course_id',
            'joinType' => 'INNER',
        ]);
        $this->hasMany('LessonBlocks', [
            'foreignKey' => 'lesson_id',
            'sort' => ['LessonBlocks.display_order' => 'ASC'],
        ]);
        $this->hasMany('LessonProgress', [
            'dependent' => true,
            'foreignKey' => 'lesson_id',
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
            ->integer('course_id')
            ->requirePresence('course_id', 'create')
            ->notEmptyString('course_id');

        $validator
            ->scalar('title')
            ->maxLength('title', 180)
            ->requirePresence('title', 'create')
            ->notEmptyString('title');

        $validator
            ->scalar('slug')
            ->maxLength('slug', 191)
            ->requirePresence('slug', 'create')
            ->notEmptyString('slug');

        $validator
            ->scalar('summary')
            ->maxLength('summary', 500)
            ->allowEmptyString('summary');

        $validator
            ->notEmptyString('estimated_minutes');

        $validator
            ->requirePresence('display_order', 'create')
            ->notEmptyString('display_order');

        $validator
            ->boolean('is_preview')
            ->notEmptyString('is_preview');

        $validator
            ->scalar('status')
            ->maxLength('status', 20)
            ->inList('status', [
                Lesson::STATUS_DRAFT,
                Lesson::STATUS_PUBLISHED,
                Lesson::STATUS_ARCHIVED,
            ])
            ->requirePresence('status', 'create')
            ->notEmptyString('status');

        $validator

            ->dateTime('published_at')
            ->allowEmptyDateTime('published_at');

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
        $rules->add($rules->isUnique(['course_id', 'slug']), [
            'errorField' => 'slug',
            'message' => __('This combination of course_id and slug already exists'),
        ]);
        $rules->add($rules->isUnique(['course_id', 'display_order']), [
            'errorField' => 'display_order',
            'message' => __('This combination of course_id and display_order already exists'),
        ]);
        $rules->add($rules->isUnique(['id', 'course_id']), [
            'errorField' => 'id',
            'message' => __('This combination of id and course_id already exists'),
        ]);
        $rules->add($rules->existsIn(['course_id'], 'Courses'), ['errorField' => 'course_id']);

        return $rules;
    }
}
