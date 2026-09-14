<?php
$this->assign('title', 'Notifications');
$this->Html->css('notifications', ['block' => true]);
$this->Html->script('notifications', ['block' => true, 'defer' => true]);
?>
<div class="notifications-workspace">
    <header class="notification-page-heading"><div><p class="notification-eyebrow">LEARNER COMMUNICATIONS</p><h1>Notifications</h1><p>Keep learners informed with a message in their notification bell.</p></div></header>
    <section class="notification-panel" aria-labelledby="compose-heading">
        <h2 id="compose-heading">Create a notification</h2>
        <?= $this->Form->create($formData, ['id' => 'notification-compose', 'type' => 'post']) ?>
        <?= $this->Form->control('title', ['label' => 'Title', 'required' => true, 'maxlength' => 180]) ?>
        <?= $this->Form->control('body', ['type' => 'textarea', 'label' => 'Message', 'required' => true, 'maxlength' => 10000, 'rows' => 5]) ?>
        <?= $this->Form->control('audience', ['label' => 'Send to', 'options' => ['all' => 'All learners', 'course' => 'Learners enrolled in a course', 'selected' => 'Selected learners'], 'id' => 'notification-audience']) ?>
        <div data-audience="course">
            <?= $this->Form->control('audience_course_id', ['label' => 'Recipient course', 'options' => $courses, 'empty' => 'Choose a course']) ?>
            <p class="notification-help">Learners who have withdrawn from this course are excluded.</p>
        </div>
        <fieldset data-audience="selected">
            <legend>Select learners</legend>
            <label for="notification-search">Search by name or email</label>
            <input id="notification-search" type="search" placeholder="Type a name or email…" autocomplete="off">
            <p id="notification-selection-count" class="notification-help" aria-live="polite"></p>
            <div class="notification-learner-list">
                <?php foreach ($learners as $learner) : ?>
                    <?php $label = $learner->first_name . ' ' . $learner->last_name . ' (' . $learner->email . ')'; ?>
                    <label class="notification-learner" data-learner-label="<?= h(mb_strtolower($label)) ?>">
                        <input type="checkbox" name="learner_ids[]" value="<?= h($learner->id) ?>" <?= in_array($learner->id, (array)$this->getRequest()->getData('learner_ids', $formData->learner_ids ?? []), true) ? 'checked' : '' ?>>
                        <span><?= h($label) ?></span>
                    </label>
                <?php endforeach; ?>
            </div>
            <p id="notification-no-matches" hidden>No matching learners.</p>
        </fieldset>
        <?= $this->Form->control('course_id', ['label' => 'Related course (optional)', 'options' => $linkedCourses, 'empty' => 'No course link']) ?>
        <p class="notification-help">Adds a “View course” button. This does not enrol recipients in the course.</p>
        <?= $this->Form->button('Preview notification', ['class' => 'btn btn-primary']) ?>
        <?= $this->Form->end() ?>
    </section>
    <section class="notification-panel" aria-labelledby="history-heading">
        <h2 id="history-heading">Sent notifications</h2>
        <?php if (count($history) === 0) : ?><p>No notifications sent yet.</p><?php endif; ?>
        <?php foreach ($history as $item) : ?>
            <article class="notification-history-item">
                <div><h3><?= $this->Html->link($item->title, ['action' => 'view', $item->id]) ?></h3><p><?= h($item->audience_label) ?> · <?= h((string)$item->recipient_count) ?> recipients</p></div>
                <time><?= h($item->created->format('d M Y, H:i')) ?></time>
            </article>
        <?php endforeach; ?>
        <?= $this->element('notification_pagination') ?>
    </section>
</div>
