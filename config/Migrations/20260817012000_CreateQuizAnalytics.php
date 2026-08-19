<?php
declare(strict_types=1);

use Migrations\BaseMigration;
use Migrations\Migration\IrreversibleMigrationException;

/**
 * Create the quiz tables required by learner result analytics.
 */
class CreateQuizAnalytics extends BaseMigration
{
    /**
     * Create quiz content, attempts, and responses in dependency order.
     *
     * @return void
     */
    public function up(): void
    {
        $keyType = $this->getAdapter()->getAdapterType() === 'sqlite'
            ? 'integer'
            : 'biginteger';

        if (!$this->hasTable('quizzes')) {
            $this->table('quizzes', [
                'id' => false,
                'engine' => 'InnoDB',
            ])
                ->addColumn('id', $keyType, [
                    'autoIncrement' => true,
                    'null' => false,
                    'signed' => false,
                ])
                ->addPrimaryKey('id')
                ->addColumn('course_id', $keyType, [
                    'default' => null,
                    'null' => true,
                    'signed' => false,
                ])
                ->addColumn('title', 'string', [
                    'limit' => 180,
                    'null' => false,
                ])
                ->addColumn('slug', 'string', [
                    'limit' => 191,
                    'null' => false,
                ])
                ->addColumn('description', 'string', [
                    'default' => null,
                    'limit' => 500,
                    'null' => true,
                ])
                ->addColumn('quiz_type', 'string', [
                    'limit' => 20,
                    'null' => false,
                ])
                ->addColumn('pass_percentage', 'decimal', [
                    'default' => null,
                    'null' => true,
                    'precision' => 5,
                    'scale' => 2,
                ])
                ->addColumn('maximum_attempts', 'smallinteger', [
                    'default' => null,
                    'null' => true,
                    'signed' => false,
                ])
                ->addColumn('shuffle_questions', 'boolean', [
                    'default' => false,
                    'null' => false,
                ])
                ->addColumn('shuffle_options', 'boolean', [
                    'default' => false,
                    'null' => false,
                ])
                ->addColumn('status', 'string', [
                    'default' => 'draft',
                    'limit' => 20,
                    'null' => false,
                ])
                ->addColumn('published_at', 'timestamp', [
                    'default' => null,
                    'null' => true,
                ])
                ->addColumn('created', 'timestamp', [
                    'default' => 'CURRENT_TIMESTAMP',
                    'null' => false,
                ])
                ->addColumn('modified', 'timestamp', [
                    'default' => 'CURRENT_TIMESTAMP',
                    'null' => false,
                    'update' => 'CURRENT_TIMESTAMP',
                ])
                ->addIndex(['slug'], [
                    'name' => 'uq_quizzes_slug',
                    'unique' => true,
                ])
                ->addIndex(['course_id'], [
                    'name' => 'uq_quizzes_course',
                    'unique' => true,
                ])
                ->addIndex(['id', 'course_id'], [
                    'name' => 'uq_quizzes_id_course',
                    'unique' => true,
                ])
                ->addIndex(['quiz_type', 'status'], [
                    'name' => 'idx_quizzes_type_status',
                ])
                ->addForeignKey('course_id', 'courses', 'id', [
                    'constraint' => 'fk_quizzes_course',
                    'delete' => 'CASCADE',
                    'update' => 'RESTRICT',
                ])
                ->addCheckConstraint(
                    "(quiz_type = 'course_final' AND course_id IS NOT NULL) " .
                    "OR (quiz_type = 'recommendation' AND course_id IS NULL)",
                    ['name' => 'chk_quizzes_scope'],
                )
                ->addCheckConstraint(
                    "(quiz_type = 'course_final' " .
                    'AND pass_percentage BETWEEN 0.00 AND 100.00) ' .
                    "OR (quiz_type = 'recommendation' AND pass_percentage IS NULL)",
                    ['name' => 'chk_quizzes_pass_percentage'],
                )
                ->addCheckConstraint(
                    'maximum_attempts IS NULL OR maximum_attempts > 0',
                    ['name' => 'chk_quizzes_maximum_attempts'],
                )
                ->addCheckConstraint(
                    'shuffle_questions IN (0, 1)',
                    ['name' => 'chk_quizzes_shuffle_questions'],
                )
                ->addCheckConstraint(
                    'shuffle_options IN (0, 1)',
                    ['name' => 'chk_quizzes_shuffle_options'],
                )
                ->addCheckConstraint(
                    "status IN ('draft', 'published', 'archived')",
                    ['name' => 'chk_quizzes_status'],
                )
                ->create();
        }

        if (!$this->hasTable('quiz_questions')) {
            $this->table('quiz_questions', [
                'id' => false,
                'engine' => 'InnoDB',
            ])
                ->addColumn('id', $keyType, [
                    'autoIncrement' => true,
                    'null' => false,
                    'signed' => false,
                ])
                ->addPrimaryKey('id')
                ->addColumn('quiz_id', $keyType, [
                    'null' => false,
                    'signed' => false,
                ])
                ->addColumn('prompt', 'text', [
                    'null' => false,
                ])
                ->addColumn('question_type', 'string', [
                    'default' => 'single_choice',
                    'limit' => 20,
                    'null' => false,
                ])
                ->addColumn('points', 'decimal', [
                    'default' => '1.00',
                    'null' => false,
                    'precision' => 7,
                    'scale' => 2,
                ])
                ->addColumn('feedback', 'text', [
                    'default' => null,
                    'null' => true,
                ])
                ->addColumn('display_order', 'smallinteger', [
                    'null' => false,
                    'signed' => false,
                ])
                ->addColumn('is_required', 'boolean', [
                    'default' => true,
                    'null' => false,
                ])
                ->addColumn('created', 'timestamp', [
                    'default' => 'CURRENT_TIMESTAMP',
                    'null' => false,
                ])
                ->addColumn('modified', 'timestamp', [
                    'default' => 'CURRENT_TIMESTAMP',
                    'null' => false,
                    'update' => 'CURRENT_TIMESTAMP',
                ])
                ->addIndex(['quiz_id', 'display_order'], [
                    'name' => 'uq_quiz_questions_order',
                    'unique' => true,
                ])
                ->addIndex(['id', 'quiz_id'], [
                    'name' => 'uq_quiz_questions_id_quiz',
                    'unique' => true,
                ])
                ->addForeignKey('quiz_id', 'quizzes', 'id', [
                    'constraint' => 'fk_quiz_questions_quiz',
                    'delete' => 'CASCADE',
                    'update' => 'RESTRICT',
                ])
                ->addCheckConstraint(
                    "question_type IN ('single_choice', 'multiple_choice', " .
                    "'true_false', 'short_text')",
                    ['name' => 'chk_quiz_questions_type'],
                )
                ->addCheckConstraint(
                    'points >= 0.00',
                    ['name' => 'chk_quiz_questions_points'],
                )
                ->addCheckConstraint(
                    'is_required IN (0, 1)',
                    ['name' => 'chk_quiz_questions_required'],
                )
                ->create();
        }

        if (!$this->hasTable('quiz_question_options')) {
            $this->table('quiz_question_options', [
                'id' => false,
                'engine' => 'InnoDB',
            ])
                ->addColumn('id', $keyType, [
                    'autoIncrement' => true,
                    'null' => false,
                    'signed' => false,
                ])
                ->addPrimaryKey('id')
                ->addColumn('question_id', $keyType, [
                    'null' => false,
                    'signed' => false,
                ])
                ->addColumn('option_text', 'text', [
                    'null' => false,
                ])
                ->addColumn('is_correct', 'boolean', [
                    'default' => false,
                    'null' => false,
                ])
                ->addColumn('feedback', 'text', [
                    'default' => null,
                    'null' => true,
                ])
                ->addColumn('display_order', 'smallinteger', [
                    'null' => false,
                    'signed' => false,
                ])
                ->addColumn('created', 'timestamp', [
                    'default' => 'CURRENT_TIMESTAMP',
                    'null' => false,
                ])
                ->addColumn('modified', 'timestamp', [
                    'default' => 'CURRENT_TIMESTAMP',
                    'null' => false,
                    'update' => 'CURRENT_TIMESTAMP',
                ])
                ->addIndex(['question_id', 'display_order'], [
                    'name' => 'uq_quiz_question_options_order',
                    'unique' => true,
                ])
                ->addIndex(['id', 'question_id'], [
                    'name' => 'uq_quiz_question_options_id_question',
                    'unique' => true,
                ])
                ->addIndex(['question_id', 'is_correct'], [
                    'name' => 'idx_quiz_question_options_correct',
                ])
                ->addForeignKey('question_id', 'quiz_questions', 'id', [
                    'constraint' => 'fk_quiz_question_options_question',
                    'delete' => 'CASCADE',
                    'update' => 'RESTRICT',
                ])
                ->addCheckConstraint(
                    'is_correct IN (0, 1)',
                    ['name' => 'chk_quiz_question_options_correct'],
                )
                ->create();
        }

        if (!$this->hasTable('quiz_attempts')) {
            $this->table('quiz_attempts', [
                'id' => false,
                'engine' => 'InnoDB',
            ])
                ->addColumn('id', $keyType, [
                    'autoIncrement' => true,
                    'null' => false,
                    'signed' => false,
                ])
                ->addPrimaryKey('id')
                ->addColumn('quiz_id', $keyType, [
                    'null' => false,
                    'signed' => false,
                ])
                ->addColumn('course_id', $keyType, [
                    'default' => null,
                    'null' => true,
                    'signed' => false,
                ])
                ->addColumn('enrolment_id', $keyType, [
                    'default' => null,
                    'null' => true,
                    'signed' => false,
                ])
                ->addColumn('user_id', 'char', [
                    'default' => null,
                    'limit' => 36,
                    'null' => true,
                ])
                ->addColumn('visitor_token', 'char', [
                    'default' => null,
                    'limit' => 36,
                    'null' => true,
                ])
                ->addColumn('attempt_number', 'smallinteger', [
                    'null' => false,
                    'signed' => false,
                ])
                ->addColumn('quiz_title_snapshot', 'string', [
                    'limit' => 180,
                    'null' => false,
                ])
                ->addColumn('pass_percentage_snapshot', 'decimal', [
                    'default' => null,
                    'null' => true,
                    'precision' => 5,
                    'scale' => 2,
                ])
                ->addColumn('status', 'string', [
                    'default' => 'in_progress',
                    'limit' => 20,
                    'null' => false,
                ])
                ->addColumn('question_count', 'smallinteger', [
                    'default' => null,
                    'null' => true,
                    'signed' => false,
                ])
                ->addColumn('correct_count', 'smallinteger', [
                    'default' => null,
                    'null' => true,
                    'signed' => false,
                ])
                ->addColumn('possible_points', 'decimal', [
                    'default' => null,
                    'null' => true,
                    'precision' => 9,
                    'scale' => 2,
                ])
                ->addColumn('earned_points', 'decimal', [
                    'default' => null,
                    'null' => true,
                    'precision' => 9,
                    'scale' => 2,
                ])
                ->addColumn('score_percentage', 'decimal', [
                    'default' => null,
                    'null' => true,
                    'precision' => 5,
                    'scale' => 2,
                ])
                ->addColumn('passed', 'boolean', [
                    'default' => null,
                    'null' => true,
                ])
                ->addColumn('started_at', 'timestamp', [
                    'default' => 'CURRENT_TIMESTAMP',
                    'null' => false,
                ])
                ->addColumn('submitted_at', 'timestamp', [
                    'default' => null,
                    'null' => true,
                ])
                ->addColumn('modified', 'timestamp', [
                    'default' => 'CURRENT_TIMESTAMP',
                    'null' => false,
                    'update' => 'CURRENT_TIMESTAMP',
                ])
                ->addIndex(['id', 'quiz_id'], [
                    'name' => 'uq_quiz_attempts_id_quiz',
                    'unique' => true,
                ])
                ->addIndex(['quiz_id', 'enrolment_id', 'attempt_number'], [
                    'name' => 'uq_quiz_attempts_enrolment_number',
                    'unique' => true,
                ])
                ->addIndex(['quiz_id', 'user_id', 'attempt_number'], [
                    'name' => 'uq_quiz_attempts_user_number',
                    'unique' => true,
                ])
                ->addIndex(['quiz_id', 'visitor_token', 'attempt_number'], [
                    'name' => 'uq_quiz_attempts_visitor_number',
                    'unique' => true,
                ])
                ->addIndex(['enrolment_id', 'status', 'started_at'], [
                    'name' => 'idx_quiz_attempts_enrolment_status',
                ])
                ->addIndex(['user_id', 'status', 'started_at'], [
                    'name' => 'idx_quiz_attempts_user_status',
                ])
                ->addIndex(['visitor_token', 'started_at'], [
                    'name' => 'idx_quiz_attempts_visitor',
                ])
                ->addIndex(['quiz_id', 'course_id'], [
                    'name' => 'idx_quiz_attempts_quiz_course',
                ])
                ->addForeignKey('quiz_id', 'quizzes', 'id', [
                    'constraint' => 'fk_quiz_attempts_quiz',
                    'delete' => 'RESTRICT',
                    'update' => 'RESTRICT',
                ])
                ->addForeignKey(
                    ['quiz_id', 'course_id'],
                    'quizzes',
                    ['id', 'course_id'],
                    [
                        'constraint' => 'fk_quiz_attempts_quiz_course',
                        'delete' => 'RESTRICT',
                        'update' => 'RESTRICT',
                    ],
                )
                ->addForeignKey(
                    ['enrolment_id', 'course_id'],
                    'enrolments',
                    ['id', 'course_id'],
                    [
                        'constraint' => 'fk_quiz_attempts_enrolment_course',
                        'delete' => 'CASCADE',
                        'update' => 'RESTRICT',
                    ],
                )
                ->addForeignKey('user_id', 'users', 'id', [
                    'constraint' => 'fk_quiz_attempts_user',
                    'delete' => 'CASCADE',
                    'update' => 'RESTRICT',
                ])
                ->addCheckConstraint(
                    '(course_id IS NOT NULL AND enrolment_id IS NOT NULL ' .
                    'AND user_id IS NULL AND visitor_token IS NULL) OR ' .
                    '(course_id IS NULL AND enrolment_id IS NULL AND ' .
                    '((user_id IS NOT NULL AND visitor_token IS NULL) OR ' .
                    '(user_id IS NULL AND visitor_token IS NOT NULL)))',
                    ['name' => 'chk_quiz_attempts_actor_scope'],
                )
                ->addCheckConstraint(
                    'attempt_number > 0',
                    ['name' => 'chk_quiz_attempts_number'],
                )
                ->addCheckConstraint(
                    "status IN ('in_progress', 'submitted', 'abandoned')",
                    ['name' => 'chk_quiz_attempts_status'],
                )
                ->addCheckConstraint(
                    '(question_count IS NULL AND correct_count IS NULL) OR ' .
                    '(question_count IS NOT NULL AND correct_count IS NOT NULL ' .
                    'AND correct_count <= question_count)',
                    ['name' => 'chk_quiz_attempts_counts'],
                )
                ->addCheckConstraint(
                    '(possible_points IS NULL AND earned_points IS NULL) OR ' .
                    '(possible_points IS NOT NULL AND earned_points IS NOT NULL ' .
                    'AND possible_points >= 0.00 AND earned_points >= 0.00 ' .
                    'AND earned_points <= possible_points)',
                    ['name' => 'chk_quiz_attempts_points'],
                )
                ->addCheckConstraint(
                    'score_percentage IS NULL ' .
                    'OR score_percentage BETWEEN 0.00 AND 100.00',
                    ['name' => 'chk_quiz_attempts_score'],
                )
                ->addCheckConstraint(
                    '(course_id IS NOT NULL AND pass_percentage_snapshot ' .
                    'BETWEEN 0.00 AND 100.00) OR ' .
                    '(course_id IS NULL AND pass_percentage_snapshot IS NULL)',
                    ['name' => 'chk_quiz_attempts_pass_mark'],
                )
                ->addCheckConstraint(
                    'passed IS NULL OR passed IN (0, 1)',
                    ['name' => 'chk_quiz_attempts_passed'],
                )
                ->addCheckConstraint(
                    "status <> 'submitted' OR (submitted_at IS NOT NULL " .
                    'AND question_count IS NOT NULL AND correct_count IS NOT NULL ' .
                    'AND possible_points IS NOT NULL AND earned_points IS NOT NULL ' .
                    'AND score_percentage IS NOT NULL ' .
                    'AND (pass_percentage_snapshot IS NULL OR passed IS NOT NULL))',
                    ['name' => 'chk_quiz_attempts_submitted'],
                )
                ->create();
        }

        if (!$this->hasTable('quiz_responses')) {
            $this->table('quiz_responses', [
                'id' => false,
                'engine' => 'InnoDB',
            ])
                ->addColumn('id', $keyType, [
                    'autoIncrement' => true,
                    'null' => false,
                    'signed' => false,
                ])
                ->addPrimaryKey('id')
                ->addColumn('attempt_id', $keyType, [
                    'null' => false,
                    'signed' => false,
                ])
                ->addColumn('question_id', $keyType, [
                    'null' => false,
                    'signed' => false,
                ])
                ->addColumn('quiz_id', $keyType, [
                    'null' => false,
                    'signed' => false,
                ])
                ->addColumn('question_prompt_snapshot', 'text', [
                    'null' => false,
                ])
                ->addColumn('question_type_snapshot', 'string', [
                    'limit' => 20,
                    'null' => false,
                ])
                ->addColumn('correct_answer_snapshot', 'text', [
                    'default' => null,
                    'null' => true,
                ])
                ->addColumn('answer_text', 'text', [
                    'default' => null,
                    'null' => true,
                ])
                ->addColumn('is_correct', 'boolean', [
                    'default' => null,
                    'null' => true,
                ])
                ->addColumn('points_awarded', 'decimal', [
                    'default' => null,
                    'null' => true,
                    'precision' => 7,
                    'scale' => 2,
                ])
                ->addColumn('feedback_snapshot', 'text', [
                    'default' => null,
                    'null' => true,
                ])
                ->addColumn('feedback_shown', 'boolean', [
                    'default' => false,
                    'null' => false,
                ])
                ->addColumn('answered_at', 'timestamp', [
                    'default' => null,
                    'null' => true,
                ])
                ->addColumn('created', 'timestamp', [
                    'default' => 'CURRENT_TIMESTAMP',
                    'null' => false,
                ])
                ->addColumn('modified', 'timestamp', [
                    'default' => 'CURRENT_TIMESTAMP',
                    'null' => false,
                    'update' => 'CURRENT_TIMESTAMP',
                ])
                ->addIndex(['attempt_id', 'question_id'], [
                    'name' => 'uq_quiz_responses_attempt_question',
                    'unique' => true,
                ])
                ->addIndex(['id', 'question_id'], [
                    'name' => 'uq_quiz_responses_id_question',
                    'unique' => true,
                ])
                ->addIndex(['attempt_id', 'quiz_id'], [
                    'name' => 'idx_quiz_responses_attempt_quiz',
                ])
                ->addIndex(['question_id', 'quiz_id'], [
                    'name' => 'idx_quiz_responses_question_quiz',
                ])
                ->addForeignKey(
                    ['attempt_id', 'quiz_id'],
                    'quiz_attempts',
                    ['id', 'quiz_id'],
                    [
                        'constraint' => 'fk_quiz_responses_attempt_quiz',
                        'delete' => 'CASCADE',
                        'update' => 'RESTRICT',
                    ],
                )
                ->addForeignKey(
                    ['question_id', 'quiz_id'],
                    'quiz_questions',
                    ['id', 'quiz_id'],
                    [
                        'constraint' => 'fk_quiz_responses_question_quiz',
                        'delete' => 'RESTRICT',
                        'update' => 'RESTRICT',
                    ],
                )
                ->addCheckConstraint(
                    "question_type_snapshot IN ('single_choice', 'multiple_choice', " .
                    "'true_false', 'short_text')",
                    ['name' => 'chk_quiz_responses_type'],
                )
                ->addCheckConstraint(
                    'is_correct IS NULL OR is_correct IN (0, 1)',
                    ['name' => 'chk_quiz_responses_correct'],
                )
                ->addCheckConstraint(
                    'points_awarded IS NULL OR points_awarded >= 0.00',
                    ['name' => 'chk_quiz_responses_points'],
                )
                ->addCheckConstraint(
                    'feedback_shown IN (0, 1)',
                    ['name' => 'chk_quiz_responses_feedback_shown'],
                )
                ->create();
        }

        if (!$this->hasTable('quiz_response_options')) {
            $this->table('quiz_response_options', [
                'id' => false,
                'engine' => 'InnoDB',
            ])
                ->addColumn('response_id', $keyType, [
                    'null' => false,
                    'signed' => false,
                ])
                ->addColumn('option_id', $keyType, [
                    'null' => false,
                    'signed' => false,
                ])
                ->addColumn('question_id', $keyType, [
                    'null' => false,
                    'signed' => false,
                ])
                ->addColumn('option_text_snapshot', 'text', [
                    'null' => false,
                ])
                ->addColumn('was_correct_snapshot', 'boolean', [
                    'null' => false,
                ])
                ->addColumn('created', 'timestamp', [
                    'default' => 'CURRENT_TIMESTAMP',
                    'null' => false,
                ])
                ->addPrimaryKey(['response_id', 'option_id'])
                ->addIndex(['option_id', 'question_id'], [
                    'name' => 'idx_quiz_response_options_option_question',
                ])
                ->addForeignKey(
                    ['response_id', 'question_id'],
                    'quiz_responses',
                    ['id', 'question_id'],
                    [
                        'constraint' => 'fk_quiz_response_options_response_question',
                        'delete' => 'CASCADE',
                        'update' => 'RESTRICT',
                    ],
                )
                ->addForeignKey(
                    ['option_id', 'question_id'],
                    'quiz_question_options',
                    ['id', 'question_id'],
                    [
                        'constraint' => 'fk_quiz_response_options_option_question',
                        'delete' => 'RESTRICT',
                        'update' => 'RESTRICT',
                    ],
                )
                ->addCheckConstraint(
                    'was_correct_snapshot IN (0, 1)',
                    ['name' => 'chk_quiz_response_options_correct'],
                )
                ->create();
        }
    }

    /**
     * Protect quiz data that may pre-date this compatibility migration.
     *
     * The project can be installed from the complete SQL schema, where these
     * tables already exist and up() intentionally leaves them untouched. A
     * rollback cannot reliably distinguish those tables from ones it created,
     * so destructive automatic rollback is deliberately disabled.
     *
     * @return void
     * @throws \Migrations\Migration\IrreversibleMigrationException Always.
     */
    public function down(): void
    {
        throw new IrreversibleMigrationException(
            'Quiz analytics tables may contain data created before this migration.',
        );
    }
}
