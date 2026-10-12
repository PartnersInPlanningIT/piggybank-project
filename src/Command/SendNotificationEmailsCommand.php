<?php
declare(strict_types=1);

namespace App\Command;

use App\Service\NotificationEmailService;
use Cake\Command\Command;
use Cake\Console\Arguments;
use Cake\Console\ConsoleIo;

class SendNotificationEmailsCommand extends Command
{
    /** Process pending notification alerts, including deferred deliveries. */
    public function execute(Arguments $args, ConsoleIo $io): ?int
    {
        $sent = (new NotificationEmailService())->deliverPending();
        $io->out($sent . ' notification emails sent.');

        return static::CODE_SUCCESS;
    }
}
