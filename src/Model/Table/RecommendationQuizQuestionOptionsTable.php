<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * RecommendationQuizQuestionOptions Model
 *
 * @property \App\Model\Table\RecommendationQuizQuestionsTable&\Cake\ORM\Association\BelongsTo $Questions
 *
 * @method \App\Model\Entity\RecommendationQuizQuestionOption newEmptyEntity()
 * @method \App\Model\Entity\RecommendationQuizQuestionOption newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\RecommendationQuizQuestionOption> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\RecommendationQuizQuestionOption get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\RecommendationQuizQuestionOption findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\RecommendationQuizQuestionOption patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\RecommendationQuizQuestionOption> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\RecommendationQuizQuestionOption|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\RecommendationQuizQuestionOption saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\RecommendationQuizQuestionOption>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\RecommendationQuizQuestionOption>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\RecommendationQuizQuestionOption>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\RecommendationQuizQuestionOption> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\RecommendationQuizQuestionOption>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\RecommendationQuizQuestionOption>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\RecommendationQuizQuestionOption>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\RecommendationQuizQuestionOption> deleteManyOrFail(iterable $entities, array $options = [])
 */
class RecommendationQuizQuestionOptionsTable extends Table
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

        $this->setTable('recommendation_quiz_question_options');
        $this->setDisplayField('option_text');
        $this->setPrimaryKey(['option_id', 'question_id']);

        $this->belongsTo('Questions', [
            'foreignKey' => 'question_id',
            'className' => 'RecommendationQuizQuestions',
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
            ->scalar('option_text')
            ->maxLength('option_text', 180)
            ->requirePresence('option_text', 'create')
            ->notEmptyString('option_text');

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
        $rules->add($rules->existsIn(['question_id'], 'Questions'), ['errorField' => 'question_id']);

        return $rules;
    }
}
