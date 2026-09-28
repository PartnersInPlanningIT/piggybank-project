# Notifications

Run `php bin/cake.php migrations migrate` before serving this version. Existing messages are preserved.
The migration adds email preferences (off by default), event categories, an email outbox, feedback replies
and persistent rate counters. The creation migration supports databases with previously imported notification tables.

## Learners and administrators

The header bell and `/notifications` show only the authenticated learner's messages. The inbox includes total
and unread counts, categories, all/unread filters, and individual or bulk read/unread actions.
Opening an owned message marks it read. Explicit read-state actions require POST and CSRF protection.
Every list, detail and state query is scoped to the authenticated recipient.

Learners opt into or out of notification emails in `/settings`. In-app messages remain enabled.
Account security emails and direct enquiry correspondence are separate from generic notification alerts.

Administrators compose plain-text messages for all learners, non-withdrawn course enrolments or selected learners
searchable by name/email at `/admin/notifications`. Preview freezes recipients and preserves the draft when returning
to compose. Confirmation checks that recipients are still learners. A preview UUID prevents duplicate sends.
The selected-learner picker starts empty and searches on the server after two characters, returning at most 20
matches per query. Refine the name or email when there are more matches. Selected recipients remain in a separate
list across searches and can be removed individually. The search endpoint requires an administrator session.
History includes automatic notifications, recipient read status and email delivery status.
`/admin/feedback` supports private replies delivered only to the review's author.

## Automatic events

Model hooks record notifications and outbox entries inside the source transaction:

- Published course details, lessons and lesson blocks: notify non-withdrawn enrolled learners.
  Repeated edits coalesce into one course alert per hour.
- Newly issued certificate: notify its enrolment owner, once per certificate.
- Saved enquiry reply: notify the enquiry's authenticated account owner. Anonymous enquiries do not generate
  account notifications; email addresses are never used to infer account ownership.
- Saved feedback reply: notify the review author.

Identical replies to the same enquiry/review are deduplicated. Events predating installation are not backfilled.

## Email delivery and limits

Emails have a fixed generic subject and sign-in link, with one recipient per email. They never contain notification
titles/bodies, learner names, course details, scores or enquiry/feedback text. Preferences are checked when queueing
and immediately before sending.

Successful authenticated POST requests drain up to 10 queued emails. To deliver deferred alerts when no one is
using the site, run the following every minute using the deployment scheduler:

```sh
php bin/cake.php send_notification_emails
```

The command drains up to 50 due entries. Configure `Email.default` and a trusted `App.fullBaseUrl`
(`APP_FULL_BASE_URL`) for absolute sign-in links. This change does not install a scheduler.

Persistent atomic counters allow 5 manual notifications per administrator per minute, 5 enquiry replies and
5 feedback replies per administrator per minute, and 5 notification emails per learner per hour.
Excess emails stay pending and are deferred for an hour. Course update alerts are limited to one per course per hour.
Counters use fixed time windows.

Workers claim entries before SMTP to prevent duplicate delivery. `failed` indicates a delivery exception;
`sending` can indicate an interrupted worker. Neither is automatically retried because SMTP might already have
accepted the message. Check transport logs before manually requeueing an entry. In-app messages remain available
when email fails. Logs identify recipient record IDs, not message text.

## Verification

Use a separate database via `DATABASE_TEST_URL`, never the application database.

```sh
php vendor/phpunit/phpunit/phpunit tests/TestCase/Controller/NotificationsControllerTest.php
```

Tests cover ownership, XSS escaping, POST-only actions, preview confirmation, idempotency, recipient role changes,
automatic events, transaction rollback, opt-in/out, generic email content and send/deferred-delivery limits.
Email tests replace SMTP with CakePHP's in-memory test transport.
