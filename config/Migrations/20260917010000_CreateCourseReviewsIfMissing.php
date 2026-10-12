<?php
declare(strict_types=1);

use Migrations\BaseMigration;

/**
 * Supply the existing course review schema for migration-built databases.
 */
class CreateCourseReviewsIfMissing extends BaseMigration
{
    /** Create the table only when it is absent. */
    public function up(): void
    {
        if ($this->hasTable('course_reviews')) {
            return;
        }

        $keyType = $this->getAdapter()->getAdapterType() === 'sqlite'
            ? 'integer'
            : 'biginteger';

        $this->table('course_reviews', ['id' => false, 'engine' => 'InnoDB'])
            ->addColumn('id', $keyType, [
                'autoIncrement' => true,
                'null' => false,
                'signed' => false,
            ])
            ->addPrimaryKey('id')
            ->addColumn('user_id', 'char', ['limit' => 36, 'null' => false])
            ->addColumn('course_id', $keyType, ['null' => false, 'signed' => false])
            ->addColumn('rating', 'integer', ['null' => false, 'signed' => false])
            ->addColumn('review_text', 'text', ['default' => null, 'null' => true])
            ->addColumn('status', 'string', [
                'limit' => 20,
                'default' => 'pending',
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
            ->addIndex(['user_id', 'course_id'], [
                'name' => 'uq_course_reviews_user_course',
                'unique' => true,
            ])
            ->addIndex(['course_id', 'status', 'created'], [
                'name' => 'idx_course_reviews_course_status',
            ])
            ->addForeignKey('user_id', 'users', 'id', [
                'constraint' => 'fk_course_reviews_user',
                'delete' => 'CASCADE',
                'update' => 'RESTRICT',
            ])
            ->addForeignKey('course_id', 'courses', 'id', [
                'constraint' => 'fk_course_reviews_course',
                'delete' => 'RESTRICT',
                'update' => 'RESTRICT',
            ])
            ->addCheckConstraint('rating BETWEEN 1 AND 5', [
                'name' => 'chk_course_reviews_rating',
            ])
            ->addCheckConstraint("status IN ('pending', 'published', 'rejected')", [
                'name' => 'chk_course_reviews_status',
            ])
            ->create();
    }

    /** Retain feedback on rollback. */
    public function down(): void
    {
    }
}
