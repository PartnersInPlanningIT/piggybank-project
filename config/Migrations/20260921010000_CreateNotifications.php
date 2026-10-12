<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class CreateNotifications extends BaseMigration
{
    /** Create shared messages and per-learner read state. */
    public function change(): void
    {
        if (!$this->hasTable('notifications')) {
            $this->table('notifications', ['id' => false, 'primary_key' => ['id']])
            ->addColumn('id', 'uuid')
            ->addColumn('sender_id', 'uuid')
            ->addColumn('title', 'string', ['limit' => 180])
            ->addColumn('body', 'text')
            ->addColumn('audience', 'string', ['limit' => 20])
            ->addColumn('audience_label', 'string', ['limit' => 255])
            ->addColumn('course_id', 'biginteger', ['null' => true, 'signed' => false])
            ->addColumn('recipient_count', 'integer')
            ->addColumn('created', 'datetime')
            ->addIndex(['created'])
            ->create();
        }

        if (!$this->hasTable('notification_recipients')) {
            $this->table('notification_recipients')
            ->addColumn('notification_id', 'uuid')
            ->addColumn('user_id', 'uuid')
            ->addColumn('read_at', 'datetime', ['null' => true, 'default' => null])
            ->addIndex(['notification_id', 'user_id'], ['unique' => true])
            ->addIndex(['user_id', 'read_at'])
            ->addForeignKey('notification_id', 'notifications', 'id', ['delete' => 'CASCADE'])
            ->create();
        }
    }
}
