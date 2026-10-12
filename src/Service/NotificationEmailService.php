<?php
declare(strict_types=1);

namespace App\Service;

use Cake\I18n\DateTime;
use Cake\Log\Log;
use Cake\Mailer\Mailer;
use Cake\ORM\Locator\LocatorAwareTrait;
use Cake\Routing\Router;
use Throwable;

/** Send generic alerts only: message text, names and course details never enter email. */
class NotificationEmailService
{
    use LocatorAwareTrait;

    /** Drain due outbox entries while respecting current preferences and delivery limits. */
    public function deliverPending(int $limit = 50): int
    {
        $table = $this->fetchTable('NotificationRecipients');
        $pending = $table->find()->where(['email_status' => 'pending', 'OR' => [
            'email_attempted_at IS' => null, 'email_attempted_at <=' => new DateTime('-1 hour'),
        ]])
            ->contain(['Users'])->orderBy(['NotificationRecipients.id' => 'ASC'])->limit($limit)->all();
        $sent = 0;
        foreach ($pending as $recipient) {
            if (!$recipient->user || $recipient->user->role !== 'learner' || !$recipient->user->notification_emails) {
                $table->updateAll(['email_status' => 'skipped'], ['id' => $recipient->id, 'email_status' => 'pending']);
                continue;
            }
            if (!(new NotificationRateLimiter())->take('email:' . $recipient->user_id, 5, 3600)) {
                $table->updateAll(['email_attempted_at' => new DateTime()], [
                    'id' => $recipient->id, 'email_status' => 'pending',
                ]);
                continue;
            }
            // Claim once before contacting SMTP: concurrent workers cannot duplicate delivery.
            if (
                !$table->updateAll(['email_status' => 'sending', 'email_attempted_at' => new DateTime()], [
                'id' => $recipient->id, 'email_status' => 'pending',
                ])
            ) {
                continue;
            }
            try {
                $url = Router::url('/notifications', true);
                (new Mailer('default'))->setTo($recipient->user->email)
                    ->setSubject('You have a new learning notification')
                    ->setEmailFormat('text')
                    ->deliver("A new notification is available in your account.\n\nSign in to read it: " . $url .
                        "\n\nYou can change notification emails in Account settings.");
                $table->updateAll(['email_status' => 'sent'], ['id' => $recipient->id]);
                $sent++;
            } catch (Throwable $exception) {
                $table->updateAll(['email_status' => 'failed'], ['id' => $recipient->id]);
                Log::error(
                    'Notification email delivery failed for recipient record ' . $recipient->id .
                    ' (' . $exception::class . ')',
                );
            }
        }

        return $sent;
    }
}
