<?php

$unreadCount = $notificationUnreadCount ?? 0;

?>
<details class="notification-bell">
    <summary aria-label="Notifications, <?= h((string)$unreadCount) ?> unread">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
            <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9M10 21h4" />
        </svg>
        <?php if ($unreadCount > 0) : ?><span class="notification-count"><?= $unreadCount > 99 ? '99+' : h((string)$unreadCount) ?></span><?php endif; ?>
    </summary>
    <div class="notification-dropdown">
        <strong>Notifications</strong>
        <div class="notification-dropdown-list" role="region" aria-label="Recent notifications" tabindex="0">
            <?php foreach ($recentNotifications ?? [] as $item) : ?>
                <a class="notification-preview <?= $item->read_at === null ? 'is-unread' : '' ?>" href="<?= h($this->Url->build(['prefix' => false, 'controller' => 'Notifications', 'action' => 'view', $item->id])) ?>">
                    <span><?= h($item->notification->title) ?></span>
                    <small><?= h($item->notification->created->format('d M Y, H:i')) ?><?= $item->read_at === null ? ' · Unread' : '' ?></small>
                </a>
            <?php endforeach; ?>
            <?php if (empty($recentNotifications) || count($recentNotifications) === 0) : ?><p>No unread notifications.</p><?php endif; ?>
        </div>
        <?= $this->Html->link('View all notifications', ['prefix' => false, 'controller' => 'Notifications', 'action' => 'index'], ['class' => 'notification-all']) ?>
    </div>
</details>