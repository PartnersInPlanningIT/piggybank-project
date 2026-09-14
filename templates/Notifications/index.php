<?php $this->assign('title', 'My notifications'); $this->Html->css('notifications', ['block' => true]); ?>
<div class="notifications-workspace">
    <header class="notification-page-heading"><div><p class="notification-eyebrow">MY LEARNING</p><h1>Notifications</h1><p>Updates and messages from your learning team.</p></div>
        <?= $this->Form->postLink('Mark all as read', ['action' => 'markAll'], ['class' => 'btn btn-secondary']) ?>
    </header>
    <nav class="notification-filters" aria-label="Filter notifications">
        <?= $this->Html->link('All notifications', ['action' => 'index'], ['class' => !$unreadOnly ? 'is-active' : '', 'aria-current' => !$unreadOnly ? 'page' : null]) ?>
        <?= $this->Html->link('Unread', ['action' => 'index', '?' => ['filter' => 'unread']], ['class' => $unreadOnly ? 'is-active' : '', 'aria-current' => $unreadOnly ? 'page' : null]) ?>
    </nav>
    <section class="notification-panel">
        <?php if (count($notifications) === 0) : ?><div class="notification-empty"><h2><?= $unreadOnly ? 'You’re all caught up' : 'No notifications yet' ?></h2><p><?= $unreadOnly ? 'You have no unread notifications.' : 'Messages from your learning team will appear here.' ?></p></div><?php endif; ?>
        <?php foreach ($notifications as $item) : ?>
            <article class="notification-list-item <?= $item->read_at === null ? 'is-unread' : '' ?>">
                <div><span class="notification-status"><?= $item->read_at === null ? 'Unread' : 'Read' ?></span><h2><?= $this->Html->link($item->notification->title, ['action' => 'view', $item->id]) ?></h2>
                    <p><?= h(mb_strimwidth($item->notification->body, 0, 180, '…')) ?></p>
                    <time><?= h($item->notification->created->format('d M Y, H:i')) ?></time></div>
                <?= $this->Form->postLink($item->read_at === null ? 'Mark as read' : 'Mark as unread', ['action' => 'mark', $item->id], ['data' => ['state' => $item->read_at === null ? 'read' : 'unread'], 'class' => 'btn btn-secondary btn-sm']) ?>
            </article>
        <?php endforeach; ?>
        <?= $this->element('notification_pagination') ?>
    </section>
</div>
