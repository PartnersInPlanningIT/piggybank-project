<?php
declare(strict_types=1);

use Migrations\BaseMigration;

/**
 * Create the course catalogue tables required by participation analytics.
 */
class CreateCourseCatalogueForAnalytics extends BaseMigration
{
    /**
     * Create course categories, courses, and lessons in dependency order.
     *
     * @return void
     */
    public function up(): void
    {
        $keyType = $this->getAdapter()->getAdapterType() === 'sqlite'
            ? 'integer'
            : 'biginteger';

        $this->table('course_categories', [
            'id' => false,
            'engine' => 'InnoDB',
        ])
            ->addColumn('id', $keyType, [
                'autoIncrement' => true,
                'null' => false,
                'signed' => false,
            ])
            ->addPrimaryKey('id')
            ->addColumn('name', 'string', [
                'limit' => 100,
                'null' => false,
            ])
            ->addColumn('slug', 'string', [
                'limit' => 100,
                'null' => false,
            ])
            ->addColumn('description', 'string', [
                'default' => null,
                'limit' => 500,
                'null' => true,
            ])
            ->addColumn('display_order', 'smallinteger', [
                'default' => 0,
                'null' => false,
                'signed' => false,
            ])
            ->addColumn('is_active', 'boolean', [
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
            ->addIndex(['name'], [
                'name' => 'uq_course_categories_name',
                'unique' => true,
            ])
            ->addIndex(['slug'], [
                'name' => 'uq_course_categories_slug',
                'unique' => true,
            ])
            ->addIndex(['is_active', 'display_order'], [
                'name' => 'idx_course_categories_listing',
            ])
            ->create();

        $this->table('courses', [
            'id' => false,
            'engine' => 'InnoDB',
        ])
            ->addColumn('id', $keyType, [
                'autoIncrement' => true,
                'null' => false,
                'signed' => false,
            ])
            ->addPrimaryKey('id')
            ->addColumn('category_id', $keyType, [
                'null' => false,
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
            ->addColumn('short_description', 'string', [
                'limit' => 500,
                'null' => false,
            ])
            ->addColumn('description', 'text', [
                'default' => null,
                'null' => true,
            ])
            ->addColumn('difficulty', 'string', [
                'default' => 'beginner',
                'limit' => 20,
                'null' => false,
            ])
            ->addColumn('is_free', 'boolean', [
                'default' => true,
                'null' => false,
            ])
            ->addColumn('status', 'string', [
                'default' => 'draft',
                'limit' => 20,
                'null' => false,
            ])
            ->addColumn('thumbnail_path', 'string', [
                'default' => null,
                'limit' => 255,
                'null' => true,
            ])
            ->addColumn('icon_name', 'string', [
                'default' => null,
                'limit' => 100,
                'null' => true,
            ])
            ->addColumn('theme_colour', 'string', [
                'default' => null,
                'limit' => 20,
                'null' => true,
            ])
            ->addColumn('display_order', 'smallinteger', [
                'default' => 0,
                'null' => false,
                'signed' => false,
            ])
            ->addColumn('published_at', 'timestamp', [
                'default' => null,
                'null' => true,
            ])
            ->addColumn('created_by', 'char', [
                'default' => null,
                'limit' => 36,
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
                'name' => 'uq_courses_slug',
                'unique' => true,
            ])
            ->addIndex(['status', 'category_id', 'difficulty', 'display_order'], [
                'name' => 'idx_courses_catalogue',
            ])
            ->addIndex(['published_at'], [
                'name' => 'idx_courses_published_at',
            ])
            ->addIndex(['created_by'], [
                'name' => 'idx_courses_created_by',
            ])
            ->addForeignKey('category_id', 'course_categories', 'id', [
                'constraint' => 'fk_courses_category',
                'delete' => 'RESTRICT',
                'update' => 'RESTRICT',
            ])
            ->addForeignKey('created_by', 'users', 'id', [
                'constraint' => 'fk_courses_created_by',
                'delete' => 'SET_NULL',
                'update' => 'RESTRICT',
            ])
            ->create();

        $this->table('lessons', [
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
                'null' => false,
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
            ->addColumn('summary', 'string', [
                'default' => null,
                'limit' => 500,
                'null' => true,
            ])
            ->addColumn('estimated_minutes', 'smallinteger', [
                'default' => 0,
                'null' => false,
                'signed' => false,
            ])
            ->addColumn('display_order', 'smallinteger', [
                'null' => false,
                'signed' => false,
            ])
            ->addColumn('is_preview', 'boolean', [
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
            ->addIndex(['course_id', 'slug'], [
                'name' => 'uq_lessons_course_slug',
                'unique' => true,
            ])
            ->addIndex(['course_id', 'display_order'], [
                'name' => 'uq_lessons_course_order',
                'unique' => true,
            ])
            ->addIndex(['id', 'course_id'], [
                'name' => 'uq_lessons_id_course',
                'unique' => true,
            ])
            ->addIndex(['course_id', 'status', 'display_order'], [
                'name' => 'idx_lessons_listing',
            ])
            ->addForeignKey('course_id', 'courses', 'id', [
                'constraint' => 'fk_lessons_course',
                'delete' => 'CASCADE',
                'update' => 'RESTRICT',
            ])
            ->create();
    }

    /**
     * Drop course catalogue tables in reverse dependency order.
     *
     * @return void
     */
    public function down(): void
    {
        $this->table('lessons')->drop()->save();
        $this->table('courses')->drop()->save();
        $this->table('course_categories')->drop()->save();
    }
}
