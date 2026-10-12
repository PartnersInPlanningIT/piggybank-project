<?php
$this->assign('title', 'Sent notification');
$this->Html->css('notifications', ['block' => true]);

$this->set('activeNav', 'admin');
$this->set('activeAdminNav', 'notifications');

?>

<?= $this->Html->link(
    '<i class="fa-solid fa-arrow-left" aria-hidden="true"></i><span>All notifications</span>',
    '/admin/notifications',
    [
        'class' => 'enquiry-back-link',
        'escape' => false,
    ],
) ?>

    <section class="notification-panel">
        <p class="notification-eyebrow">SENT <?= h($notification->created->format('d M Y, H:i')) ?></p>
        <h1><?= h($notification->title) ?></h1>
        <p><?= h($notification->audience_label) ?> · <?= h((string)$notification->recipient_count) ?> recipients</p>
        <div class="notification-message"><?= h($notification->body) ?></div>
        <?php if ($notification->course) : ?><p>Related course: <?= h($notification->course->title) ?></p><?php endif; ?>
    </section>
    <section class="notification-overview" aria-label="Read status"><div><strong><?= h((string)$readCount) ?> of <?= h((string)$notification->recipient_count) ?> read</strong><p>Read status updates when a learner opens or marks the message as read.</p></div></section>
    <section class="notification-panel"><h2>Recipients</h2>
        <?php foreach ($recipients as $recipient) : ?>
            <div class="notification-history-item"><span><?= $recipient->user ? h($recipient->user->first_name . ' ' . $recipient->user->last_name . ' (' . $recipient->user->email . ')') : 'Deleted learner' ?></span><span class="notification-kind"><?= $recipient->read_at ? 'Read' : 'Unread' ?></span><span class="notification-help">Email: <?= h($recipient->email_status) ?></span></div>
        <?php endforeach; ?>
        <?= $this->element('notification_pagination') ?>
    </section>
