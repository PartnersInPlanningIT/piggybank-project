# Learner notifications

Run `php bin/cake.php migrations migrate` before serving the updated application.
The migration adds `notifications` and `notification_recipients` without changing existing learning data.

Administrators use `/admin/notifications` to compose a plain-text message, preview the exact recipient list,
and send it to all learners, non-withdrawn members of a course, or selected learners searchable by name/email.
An optional published course can be linked. Linking does not enrol the recipient in that course.
Returning from preview preserves the draft. A newer preview replaces the previous draft in that session.

Sending saves the notification and all recipients in a database transaction. The preview's unique ID prevents
duplicate delivery when a confirmed draft is retried. Sent messages and recipient counts remain in admin history.
No emails or automatic event notifications are sent.

Learners see a bell in the public header and course header and can open `/notifications` from their sidebar.
The bell refreshes on page navigation. Opening a message marks it read; list actions support read/unread and
marking all as read. Every learner query and update is scoped to the authenticated recipient.

Focused verification:

```sh
php vendor/phpunit/phpunit/phpunit tests/TestCase/Controller/NotificationsControllerTest.php tests/TestCase/Controller/DashboardControllerTest.php
```

Use a separate test database via `DATABASE_TEST_URL`; never point this at the application database.
