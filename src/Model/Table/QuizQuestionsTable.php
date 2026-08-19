<?php
declare(strict_types=1);

namespace App\Model\Table;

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

    public function validationDefault(Validator $validator): Validator
    {
        return $validator;
    }
}
