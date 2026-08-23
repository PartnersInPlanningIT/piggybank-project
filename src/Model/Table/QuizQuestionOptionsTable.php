<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

class QuizQuestionOptionsTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('quiz_question_options');
        $this->setDisplayField('option_text');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('QuizQuestions', [
            'foreignKey' => 'question_id',
            'joinType' => 'INNER',
        ]);

        $this->belongsToMany('QuizResponses', [
            'joinTable' => 'quiz_response_options',
            'foreignKey' => 'option_id',
            'targetForeignKey' => 'response_id',
        ]);
    }

    public function validationDefault(
        Validator $validator
    ): Validator {
        $validator
            ->integer('question_id')
            ->requirePresence('question_id', 'create')
            ->notEmptyString('question_id');

        $validator
            ->scalar('option_text')
            ->requirePresence('option_text', 'create')
            ->notEmptyString('option_text');

        $validator
            ->boolean('is_correct')
            ->notEmptyString('is_correct');

        $validator
            ->scalar('feedback')
            ->allowEmptyString('feedback');

        $validator
            ->integer('display_order')
            ->requirePresence('display_order', 'create')
            ->notEmptyString('display_order');

        return $validator;
    }

    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add(
            $rules->isUnique([
                'question_id',
                'display_order',
            ]),
            ['errorField' => 'display_order']
        );

        $rules->add(
            $rules->existsIn(
                ['question_id'],
                'QuizQuestions'
            ),
            ['errorField' => 'question_id']
        );

        return $rules;
    }
}
