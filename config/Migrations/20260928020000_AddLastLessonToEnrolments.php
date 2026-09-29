<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class AddLastLessonToEnrolments extends BaseMigration
{
    /** Store the actual last lesson instead of inferring it from completion status. */
    public function change(): void
    {
        $type = $this->getAdapter()->getAdapterType() === 'sqlite' ? 'integer' : 'biginteger';
        $this->table('enrolments')
            ->addColumn('last_lesson_id', $type, ['null' => true, 'default' => null, 'signed' => false])
            ->addIndex(['last_lesson_id'], ['name' => 'idx_enrolments_last_lesson'])
            ->addForeignKey('last_lesson_id', 'lessons', 'id', [
                'constraint' => 'fk_enrolments_last_lesson', 'delete' => 'SET_NULL', 'update' => 'RESTRICT',
            ])->update();
    }
}
