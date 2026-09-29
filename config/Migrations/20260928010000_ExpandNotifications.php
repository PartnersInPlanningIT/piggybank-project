<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class ExpandNotifications extends BaseMigration
{
    /** Add preferences, event metadata, reply storage and persistent delivery counters. */
    public function change(): void
    {
        $this->table('users')
            ->addColumn('notification_emails', 'boolean', ['default' => false])->update();
        $this->table('notifications')
            ->changeColumn('sender_id', 'uuid', ['null' => true])
            ->addColumn('kind', 'string', ['limit' => 30, 'default' => 'announcement'])
            ->addColumn('event_key', 'string', ['limit' => 190, 'null' => true])
            ->addIndex(['event_key'], ['unique' => true])->update();
        $this->table('notification_recipients')
            ->addColumn('email_status', 'string', ['limit' => 20, 'default' => 'skipped'])
            ->addColumn('email_attempted_at', 'datetime', ['null' => true])
            ->addIndex(['email_status'])->update();
        $this->table('course_reviews')
            ->addColumn('admin_reply', 'text', ['null' => true])
            ->addColumn('replied_at', 'datetime', ['null' => true])->update();
        $this->table('notification_rate_limits', ['id' => false, 'primary_key' => ['scope']])
            ->addColumn('scope', 'string', ['limit' => 190])
            ->addColumn('window_start', 'biginteger')
            ->addColumn('attempts', 'integer', ['default' => 0])->create();
    }
}
