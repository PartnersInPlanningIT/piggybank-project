<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Table;
use Cake\Validation\Validator;

class QuizResponseOptionsTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('quiz_response_options');

        // This table has no separate id column.
        $this->setPrimaryKey(['response_id', 'option_id']);

        $this->belongsTo('QuizResponses', [
            'foreignKey' => 'response_id',
            'joinType' => 'INNER',
        ]);

        $this->belongsTo('QuizQuestionOptions', [
            'foreignKey' => 'option_id',
            'joinType' => 'INNER',
        ]);

        $this->belongsTo('QuizQuestions', [
            'foreignKey' => 'question_id',
            'joinType' => 'INNER',
        ]);
    }

    public function validationDefault(Validator $validator): Validator
    {
        return $validator;
    }
}
