<?php
declare(strict_types=1);

use Migrations\BaseMigration;

/**
 * Create enrolment and lesson progress tables for course analytics.
 */
class CreateLearningProgressForAnalytics extends BaseMigration
{
    /**
     * Create enrolments and lesson progress in dependency order.
     *
     * @return void
     */
    public function up(): void
    {
        $keyType = $this->getAdapter()->getAdapterType() === 'sqlite'
            ? 'integer'
            : 'biginteger';

        $this->table('enrolments', [
            'id' => false,
            'engine' => 'InnoDB',
        ])
            ->addColumn('id', $keyType, [
                'autoIncrement' => true,
                'null' => false,
                'signed' => false,
            ])
            ->addPrimaryKey('id')
            ->addColumn('user_id', 'char', [
                'limit' => 36,
                'null' => true,
            ])
            ->addColumn('course_id', $keyType, [
                'null' => false,
                'signed' => false,
            ])
            ->addColumn('status', 'string', [
                'default' => 'not_started',
                'limit' => 20,
                'null' => false,
            ])
            ->addColumn('enrolled_at', 'timestamp', [
                'default' => 'CURRENT_TIMESTAMP',
                'null' => false,
            ])
            ->addColumn('started_at', 'timestamp', [
                'default' => null,
                'null' => true,
            ])
            ->addColumn('last_accessed_at', 'timestamp', [
                'default' => null,
                'null' => true,
            ])
            ->addColumn('completed_at', 'timestamp', [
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
            ->addIndex(['user_id', 'course_id'], [
                'name' => 'uq_enrolments_user_course',
                'unique' => true,
            ])
            ->addIndex(['id', 'course_id'], [
                'name' => 'uq_enrolments_id_course',
                'unique' => true,
            ])
            ->addIndex(['user_id', 'status'], [
                'name' => 'idx_enrolments_user_status',
            ])
            ->addIndex(['course_id', 'status'], [
                'name' => 'idx_enrolments_course_status',
            ])
            ->addForeignKey('user_id', 'users', 'id', [
                'constraint' => 'fk_enrolments_user',
                'delete' => 'SET_NULL',
                'update' => 'RESTRICT',
            ])
            ->addForeignKey('course_id', 'courses', 'id', [
                'constraint' => 'fk_enrolments_course',
                'delete' => 'RESTRICT',
                'update' => 'RESTRICT',
            ])
            ->create();

        $this->table('lesson_progress', [
            'id' => false,
            'engine' => 'InnoDB',
        ])
            ->addColumn('id', $keyType, [
                'autoIncrement' => true,
                'null' => false,
                'signed' => false,
            ])
            ->addPrimaryKey('id')
            ->addColumn('enrolment_id', $keyType, [
                'null' => false,
                'signed' => false,
            ])
            ->addColumn('lesson_id', $keyType, [
                'null' => false,
                'signed' => false,
            ])
            ->addColumn('course_id', $keyType, [
                'null' => false,
                'signed' => false,
            ])
            ->addColumn('status', 'string', [
                'default' => 'not_started',
                'limit' => 20,
                'null' => false,
            ])
            ->addColumn('resume_block_id', $keyType, [
                'default' => null,
                'null' => true,
                'signed' => false,
            ])
            ->addColumn('resume_offset_seconds', 'integer', [
                'default' => 0,
                'null' => false,
                'signed' => false,
            ])
            ->addColumn('started_at', 'timestamp', [
                'default' => null,
                'null' => true,
            ])
            ->addColumn('last_accessed_at', 'timestamp', [
                'default' => null,
                'null' => true,
            ])
            ->addColumn('completed_at', 'timestamp', [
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
            ->addIndex(['enrolment_id', 'lesson_id'], [
                'name' => 'uq_lesson_progress_enrolment_lesson',
                'unique' => true,
            ])
            ->addIndex(['enrolment_id', 'status'], [
                'name' => 'idx_lesson_progress_enrolment_status',
            ])
            ->addIndex(['lesson_id'], [
                'name' => 'idx_lesson_progress_lesson',
            ])
            ->addIndex(['resume_block_id', 'lesson_id'], [
                'name' => 'idx_lesson_progress_resume',
            ])
            ->addForeignKey(
                ['enrolment_id', 'course_id'],
                'enrolments',
                ['id', 'course_id'],
                [
                    'constraint' => 'fk_lesson_progress_enrolment_course',
                    'delete' => 'CASCADE',
                    'update' => 'RESTRICT',
                ],
            )
            ->addForeignKey(
                ['lesson_id', 'course_id'],
                'lessons',
                ['id', 'course_id'],
                [
                    'constraint' => 'fk_lesson_progress_lesson_course',
                    'delete' => 'CASCADE',
                    'update' => 'RESTRICT',
                ],
            )
            ->create();
    }

    /**
     * Drop learning progress tables in reverse dependency order.
     *
     * @return void
     */
    public function down(): void
    {
        $this->table('lesson_progress')->drop()->save();
        $this->table('enrolments')->drop()->save();
    }
}
