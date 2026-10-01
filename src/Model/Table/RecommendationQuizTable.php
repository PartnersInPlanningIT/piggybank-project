<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * RecommendationQuiz Model
 *
 * @method \App\Model\Entity\RecommendationQuiz newEmptyEntity()
 * @method \App\Model\Entity\RecommendationQuiz newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\RecommendationQuiz> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\RecommendationQuiz get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\RecommendationQuiz findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\RecommendationQuiz patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\RecommendationQuiz> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\RecommendationQuiz|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\RecommendationQuiz saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\RecommendationQuiz>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\RecommendationQuiz>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\RecommendationQuiz>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\RecommendationQuiz> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\RecommendationQuiz>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\RecommendationQuiz>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\RecommendationQuiz>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\RecommendationQuiz> deleteManyOrFail(iterable $entities, array $options = [])
 */
class RecommendationQuizTable extends Table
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

        $this->setTable('recommendation_quiz');
        $this->setDisplayField('title');
        $this->setPrimaryKey('id');

        $this->hasMany('RecommendationQuizQuestions', [
            'foreignKey' => 'quiz_id',
            'sort' => ['RecommendationQuizQuestions.id' => 'ASC'],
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
            ->scalar('title')
            ->maxLength('title', 180)
            ->requirePresence('title', 'create')
            ->notEmptyString('title');

        return $validator;
    }
}
