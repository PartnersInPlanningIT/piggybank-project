<?php

declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * RecommendationQuizQuestions Model
 *
 * @property \App\Model\Table\QuizzesTable&\Cake\ORM\Association\BelongsTo $Quizzes
 *
 * @method \App\Model\Entity\RecommendationQuizQuestion newEmptyEntity()
 * @method \App\Model\Entity\RecommendationQuizQuestion newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\RecommendationQuizQuestion> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\RecommendationQuizQuestion get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\RecommendationQuizQuestion findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\RecommendationQuizQuestion patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\RecommendationQuizQuestion> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\RecommendationQuizQuestion|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\RecommendationQuizQuestion saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\RecommendationQuizQuestion>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\RecommendationQuizQuestion>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\RecommendationQuizQuestion>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\RecommendationQuizQuestion> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\RecommendationQuizQuestion>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\RecommendationQuizQuestion>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\RecommendationQuizQuestion>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\RecommendationQuizQuestion> deleteManyOrFail(iterable $entities, array $options = [])
 */
class RecommendationQuizQuestionsTable extends Table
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

        $this->setTable('recommendation_quiz_questions');
        $this->setDisplayField('text');
        $this->setPrimaryKey('id');

        $this->belongsTo('Quizzes', [
            'foreignKey' => 'quiz_id',
        ]);

        $this->hasMany('RecommendationQuizQuestionOptions', [
            'foreignKey' => 'question_id',
            // 'sort' => ['RecommendationQuizQuestionOptions.option_id' => 'ASC'],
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
            ->allowEmptyString('quiz_id');

        $validator
            ->scalar('text')
            ->maxLength('text', 180)
            ->requirePresence('text', 'create')
            ->notEmptyString('text');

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
        $rules->add($rules->existsIn(['quiz_id'], 'Quizzes'), ['errorField' => 'quiz_id']);

        return $rules;
    }
}
