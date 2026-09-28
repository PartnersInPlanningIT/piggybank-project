<?php $this->assign('title', $notification->title); $this->Html->css('notifications', ['block' => true]); ?>
<div class="notifications-workspace">
    <p><?= $this->Html->link('← All notifications', ['action' => 'index']) ?></p>
    <article class="notification-panel">
        <p class="notification-eyebrow"><?= h(strtoupper(str_replace('_', ' ', $notification->kind ?? 'announcement'))) ?></p>
        <h1><?= h($notification->title) ?></h1>
        <time><?= h($notification->created->format('d M Y, H:i')) ?></time>
        <div class="notification-message"><?= h($notification->body) ?></div>
        <div class="notification-actions">
        <?= $this->Form->postLink('Mark as unread', ['action' => 'mark', $recipient->id], ['data' => ['state' => 'unread'], 'class' => 'btn btn-secondary']) ?>
        <?php if ($notification->course && $notification->course->status === 'published') : ?>
            <?= $this->Html->link('View course', ['controller' => 'Courses', 'action' => 'content', $notification->course->slug], ['class' => 'btn btn-primary']) ?>
        <?php endif; ?>
        <?php if ($notification->kind === 'certificate') : ?><?= $this->Html->link('My learning dashboard', ['controller' => 'Dashboard', 'action' => 'index'], ['class' => 'btn btn-primary']) ?><?php endif; ?>
        </div>
    </article>
</div>
