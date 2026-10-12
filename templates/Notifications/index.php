<?php
$this->assign('title', 'My notifications');
$this->Html->css('notifications', ['block' => true]);
$this->Html->script('notification-inbox', ['block' => true, 'defer' => true]);
?>
<div class="notifications-workspace">
    <header class="notification-page-heading">
        <div>
            <p class="notification-eyebrow">MY LEARNING</p>
            <h1>Notifications</h1>
            <p>Updates and messages from your learning team.</p>
        </div>
        <?= $this->Html->link('Email preferences', ['controller' => 'Settings', 'action' => 'index', '#' => 'notification-preferences'], ['class' => 'btn btn-secondary']) ?>
    </header>
    <section class="notification-overview" aria-label="Notification summary">
        <div class="notification-overview-icon" aria-hidden="true">&#9993;</div>
        <div><strong><?= $unreadCount ? h((string)$unreadCount) . ' unread notification' . ($unreadCount === 1 ? '' : 's') : 'You’re all caught up' ?></strong>
            <p>Course updates, certificates and replies — all in one place.</p>
        </div>
        <?php if ($unreadCount > 0) : ?><?= $this->Form->postLink('Mark all as read', ['action' => 'markAll'], ['class' => 'btn btn-primary']) ?><?php endif; ?>
    </section>
    <nav class="notification-filters" aria-label="Filter notifications">
        <?= $this->Html->link('All notifications (' . $totalCount . ')', ['action' => 'index'], ['class' => !$unreadOnly ? 'is-active' : '', 'aria-current' => !$unreadOnly ? 'page' : null]) ?>
        <?= $this->Html->link('Unread (' . $unreadCount . ')', ['action' => 'index', '?' => ['filter' => 'unread']], ['class' => $unreadOnly ? 'is-active' : '', 'aria-current' => $unreadOnly ? 'page' : null]) ?>
    </nav>
    <?php if ($totalCount > $unreadCount) : ?>
        <p class="notification-help"><?= $this->Form->postLink('Mark all as unread', ['action' => 'markAll'], ['data' => ['state' => 'unread']]) ?></p>
    <?php endif; ?>
    <section class="notification-panel notification-inbox" aria-label="Notifications">
        <?php if (count($notifications) === 0) : ?><div class="notification-empty">
                <h2><?= $unreadOnly ? 'You’re all caught up' : 'No notifications yet' ?></h2>
                <p><?= $unreadOnly ? 'You have no unread notifications.' : 'Messages from your learning team will appear here.' ?></p>
            </div><?php endif; ?>
        <?php if (count($notifications) > 0) : ?>
            <div class="notification-inbox-list" role="region" aria-label="Notification list" tabindex="0">
                <?php foreach ($notifications as $item) : ?>
                    <article class="notification-list-item <?= $item->read_at === null ? 'is-unread' : '' ?>">
                        <div><span class="notification-kind"><?= h(ucwords(str_replace('_', ' ', $item->notification->kind ?? 'announcement'))) ?></span> <span class="notification-status"><?= $item->read_at === null ? 'Unread' : 'Read' ?></span>
                            <h2><?= $this->Html->link($item->notification->title, ['action' => 'view', $item->id]) ?></h2>
                            <p><?= h(mb_strimwidth($item->notification->body, 0, 180, '…')) ?></p>
                            <time><?= h($item->notification->created->format('d M Y, H:i')) ?></time>
                        </div>
                        <?= $this->Form->postLink($item->read_at === null ? 'Mark as read' : 'Mark as unread', ['action' => 'mark', $item->id], ['data' => ['state' => $item->read_at === null ? 'read' : 'unread', 'filter' => $unreadOnly ? 'unread' : 'all'], 'class' => 'btn btn-secondary btn-sm', 'aria-label' => ($item->read_at === null ? 'Mark as read: ' : 'Mark as unread: ') . $item->notification->title]) ?>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        <?= $this->element('notification_pagination') ?>
    </section>
</div>