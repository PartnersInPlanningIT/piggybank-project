<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Table;
use Cake\Validation\Validator;

class QuizResponsesTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('quiz_responses');
        $this->setPrimaryKey('id');

        $this->belongsTo('QuizAttempts', [
            'foreignKey' => 'attempt_id',
            'joinType' => 'INNER',
        ]);

        $this->belongsTo('QuizQuestions', [
            'foreignKey' => 'question_id',
            'joinType' => 'INNER',
        ]);

        $this->belongsTo('Quizzes', [
            'foreignKey' => 'quiz_id',
            'joinType' => 'INNER',
        ]);

        $this->hasMany('QuizResponseOptions', [
            'foreignKey' => 'response_id',
            'dependent' => true,
            'cascadeCallbacks' => true,
        ]);

        $this->belongsToMany('SelectedOptions', [
            'className' => 'QuizQuestionOptions',
            'joinTable' => 'quiz_response_options',
            'foreignKey' => 'response_id',
            'targetForeignKey' => 'option_id',
        ]);
    }

    public function validationDefault(Validator $validator): Validator
    {
        return $validator;
    }
}
