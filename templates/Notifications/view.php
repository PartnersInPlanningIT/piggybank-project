<?php $this->assign('title', $notification->title); $this->Html->css('notifications', ['block' => true]); ?>
<div class="notifications-workspace">
    <p><?= $this->Html->link('← All notifications', ['action' => 'index']) ?></p>
    <article class="notification-panel">
        <p class="notification-eyebrow">FROM YOUR LEARNING TEAM</p>
        <h1><?= h($notification->title) ?></h1>
        <time><?= h($notification->created->format('d M Y, H:i')) ?></time>
        <div class="notification-message"><?= h($notification->body) ?></div>
        <?php if ($notification->course && $notification->course->status === 'published') : ?>
            <?= $this->Html->link('View course', ['controller' => 'Courses', 'action' => 'content', $notification->course->slug], ['class' => 'btn btn-primary']) ?>
        <?php endif; ?>
    </article>
</div>
