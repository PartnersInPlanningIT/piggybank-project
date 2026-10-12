<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * CourseReviews Model
 *
 * @property \App\Model\Table\UsersTable&\Cake\ORM\Association\BelongsTo $Users
 * @property \App\Model\Table\CoursesTable&\Cake\ORM\Association\BelongsTo $Courses
 * @method \App\Model\Entity\CourseReview newEmptyEntity()
 * @method \App\Model\Entity\CourseReview newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\CourseReview> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\CourseReview get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\CourseReview findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\CourseReview patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\CourseReview> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\CourseReview|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\CourseReview saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\CourseReview>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\CourseReview>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\CourseReview>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\CourseReview> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\CourseReview>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\CourseReview>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\CourseReview>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\CourseReview> deleteManyOrFail(iterable $entities, array $options = [])
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class CourseReviewsTable extends Table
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

        $this->setTable('course_reviews');
        $this->setDisplayField('status');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');
        $this->addBehavior('LearningNotifications');

        $this->belongsTo('Users', [
            'foreignKey' => 'user_id',
            'joinType' => 'INNER',
        ]);
        $this->belongsTo('Courses', [
            'foreignKey' => 'course_id',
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
            ->uuid('user_id')
            ->notEmptyString('user_id');

        $validator
            ->notEmptyString('course_id');

        $validator
            ->requirePresence('rating', 'create')
            ->notEmptyString('rating')
            ->add('rating', 'validRating', [
                'rule' => static fn($value): bool => preg_match('/^[1-5]$/', (string)$value) === 1,
                'message' => 'Choose a rating from 1 to 5 stars.',
            ]);

        $validator
            ->scalar('review_text')
            ->maxLength('review_text', 2000)
            ->allowEmptyString('review_text');

        $validator
            ->scalar('status')
            ->maxLength('status', 20)
            ->notEmptyString('status');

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
            'message' => __('Feedback has already been given for this course.'),
        ]);
        $rules->add($rules->existsIn(['user_id'], 'Users'), ['errorField' => 'user_id']);
        $rules->add($rules->existsIn(['course_id'], 'Courses'), ['errorField' => 'course_id']);

        return $rules;
    }
}
