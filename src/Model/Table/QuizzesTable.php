<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

class QuizzesTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('quizzes');
        $this->setDisplayField('title');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Courses', [
            'foreignKey' => 'course_id',
            'joinType' => 'INNER',
        ]);

        $this->hasMany('QuizQuestions', [
            'foreignKey' => 'quiz_id',
            'sort' => ['QuizQuestions.display_order' => 'ASC'],
        ]);

        $this->hasMany('QuizAttempts', [
            'foreignKey' => 'quiz_id',
        ]);
    }

    public function validationDefault(
        Validator $validator
    ): Validator {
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
            ->scalar('description')
            ->maxLength('description', 500)
            ->allowEmptyString('description');

        $validator
            ->scalar('quiz_type')
            ->inList('quiz_type', ['course_final'])
            ->requirePresence('quiz_type', 'create')
            ->notEmptyString('quiz_type');

        $validator
            ->decimal('pass_percentage')
            ->range(
                'pass_percentage',
                [0, 100],
                'Pass percentage must be between 0 and 100'
            )
            ->requirePresence('pass_percentage', 'create')
            ->notEmptyString('pass_percentage');

        $validator
            ->integer('maximum_attempts')
            ->greaterThan(
                'maximum_attempts',
                0,
                'Maximum attempts must be greater than zero'
            )
            ->allowEmptyString('maximum_attempts');

        $validator
            ->boolean('shuffle_questions')
            ->notEmptyString('shuffle_questions');

        $validator
            ->boolean('shuffle_options')
            ->notEmptyString('shuffle_options');

        $validator
            ->scalar('status')
            ->inList('status', [
                'draft',
                'published',
                'archived',
            ])
            ->requirePresence('status', 'create')
            ->notEmptyString('status');

        $validator
            ->dateTime('published_at')
            ->allowEmptyDateTime('published_at');

        return $validator;
    }

    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add(
            $rules->isUnique(['course_id']),
            ['errorField' => 'course_id']
        );

        $rules->add(
            $rules->isUnique(['slug']),
            ['errorField' => 'title']
        );

        $rules->add(
            $rules->existsIn(['course_id'], 'Courses'),
            ['errorField' => 'course_id']
        );

        return $rules;
    }
}
