<?php

$this->assign('title', 'Preview notification');
$this->Html->css('notifications', ['block' => true]);
$this->Html->script('notifications', ['block' => true, 'defer' => true]);

$this->set('activeNav', 'admin');
$this->set('activeAdminNav', 'notifications');

?>

<header class="notification-page-heading">
    <div>
        <p class="notification-eyebrow">REVIEW BEFORE SENDING</p>
        <h1>Preview notification</h1>
        <p>This message will appear in <?= h((string)$draft['recipient_count']) ?> learner notification bells.</p>
    </div>
</header>

<section class="notification-panel">
    <h2><?= h($draft['title']) ?></h2>
    <div class="notification-message"><?= h($draft['body']) ?></div>
    <?php if ($draft['course_title']) : ?><p>Related course: <strong><?= h($draft['course_title']) ?></strong></p><?php endif; ?>
</section>

<section class="notification-panel">
    <h2>Recipients (<?= h((string)$draft['recipient_count']) ?>)</h2>
    <p><?= h($draft['audience_label']) ?></p>
    <details>
        <summary>View recipient list</summary>
        <ul class="notification-recipient-preview"><?php foreach ($draft['recipients'] as $recipient) : ?><li><?= h($recipient['label']) ?></li><?php endforeach; ?></ul>
    </details>
    <div class="notification-actions">
        <?= $this->Form->create(null, ['url' => ['action' => 'send'], 'data-notification-send' => true]) ?>
        <?= $this->Form->hidden('draft_id', ['value' => $draft['id']]) ?>
        <?= $this->Form->button('Send to ' . $draft['recipient_count'] . ' learners', ['class' => 'btn btn-primary']) ?>
        <?= $this->Form->end() ?>
        <?= $this->Html->link('Back to compose', ['action' => 'index'], ['class' => 'btn btn-secondary']) ?>
    </div>
</section>