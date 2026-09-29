<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

class QuizQuestionsTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('quiz_questions');
        $this->setDisplayField('prompt');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Quizzes', [
            'foreignKey' => 'quiz_id',
            'joinType' => 'INNER',
        ]);

        $this->hasMany('QuizQuestionOptions', [
            'foreignKey' => 'question_id',
            'sort' => ['QuizQuestionOptions.display_order' => 'ASC'],
        ]);

        $this->hasMany('QuizResponses', [
            'foreignKey' => 'question_id',
        ]);
    }

    public function validationDefault(
        Validator $validator
    ): Validator {
        $validator
            ->integer('quiz_id')
            ->requirePresence('quiz_id', 'create')
            ->notEmptyString('quiz_id');

        $validator
            ->scalar('prompt')
            ->requirePresence('prompt', 'create')
            ->notEmptyString('prompt');

        $validator
            ->scalar('question_type')
            ->inList('question_type', ['single_choice'])
            ->requirePresence('question_type', 'create')
            ->notEmptyString('question_type');

        $validator
            ->decimal('points')
            ->greaterThanOrEqual(
                'points',
                0,
                'Points cannot be negative'
            )
            ->requirePresence('points', 'create')
            ->notEmptyString('points');

        $validator
            ->scalar('feedback')
            ->allowEmptyString('feedback');

        $validator
            ->integer('display_order')
            ->requirePresence('display_order', 'create')
            ->notEmptyString('display_order');

        $validator
            ->boolean('is_required')
            ->notEmptyString('is_required');

        return $validator;
    }

    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add(
            $rules->isUnique(['quiz_id', 'display_order']),
            ['errorField' => 'display_order']
        );

        $rules->add(
            $rules->existsIn(['quiz_id'], 'Quizzes'),
            ['errorField' => 'quiz_id']
        );

        return $rules;
    }
}
