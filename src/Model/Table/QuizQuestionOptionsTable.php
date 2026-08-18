<?php
declare(strict_types=1);

namespace App\Model\Table;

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

    public function validationDefault(Validator $validator): Validator
    {
        return $validator;
    }
}
