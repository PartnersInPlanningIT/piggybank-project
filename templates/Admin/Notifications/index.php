<?php
$this->assign('title', 'Notifications');
$this->Html->css('notifications', ['block' => true]);
$this->Html->script('notifications', ['block' => true, 'defer' => true]);

$this->set('activeNav', 'admin');
$this->set('activeAdminNav', 'notifications');
?>

<header class="admin-page-heading">
    <div class="admin-page-heading-copy">
        <span class="admin-page-eyebrow">
            <i class="fa-solid fa-bell" aria-hidden="true"></i>
            Notification management
        </span>
        <h1 class="admin-page-title">Notifications</h1>
        <p class="admin-page-description">
            Keep learners informed with a message in their notification bell.
        </p>
    </div>
</header>

<div class="notification-admin-grid">
    <section class="notification-panel" aria-labelledby="compose-heading">
        <h2 id="compose-heading">Create a notification</h2>
        <p class="notification-help">Write your message, choose your audience, then review before sending.</p>
        <?= $this->Form->create($formData, ['id' => 'notification-compose', 'type' => 'post']) ?>
        <?= $this->Form->control('title', ['label' => 'Title', 'required' => true, 'maxlength' => 180, 'placeholder' => 'Give your update a clear, short title', 'data-counter' => 'notification-title-count', 'aria-describedby' => 'notification-title-count']) ?>
        <p class="notification-help notification-character-count" id="notification-title-count"></p>
        <?= $this->Form->control('body', ['type' => 'textarea', 'label' => 'Message', 'required' => true, 'maxlength' => 10000, 'rows' => 6, 'placeholder' => 'What would you like learners to know?', 'data-counter' => 'notification-body-count', 'aria-describedby' => 'notification-body-count']) ?>
        <p class="notification-help notification-character-count" id="notification-body-count"></p>
        <?= $this->Form->control('audience', ['label' => 'Send to', 'options' => ['all' => 'All learners', 'course' => 'Learners enrolled in a course', 'selected' => 'Selected learners'], 'id' => 'notification-audience']) ?>
        <div data-audience="course">
            <?= $this->Form->control('audience_course_id', ['label' => 'Recipient course', 'options' => $courses, 'empty' => 'Choose a course']) ?>
            <p class="notification-help">Learners who have withdrawn from this course are excluded.</p>
        </div>
        <fieldset data-audience="selected">
            <legend>Select learners</legend>
            <label for="notification-search">Search by name or email</label>
            <input id="notification-search" type="search" placeholder="Type at least 2 characters…" autocomplete="off" maxlength="100"
                aria-describedby="notification-search-status" data-search-url="<?= h($this->Url->build(['action' => 'learners'])) ?>">
            <p id="notification-search-status" class="notification-help" role="status">Type at least 2 characters to find learners.</p>
            <div id="notification-search-results" class="notification-learner-list" aria-label="Search results"></div>
            <h3 class="notification-selected-heading">Selected learners</h3>
            <p id="notification-selection-count" class="notification-help" aria-live="polite"><?= count($learners) ?> learners selected</p>
            <div id="notification-selected-learners" class="notification-learner-list">
                <?php foreach ($learners as $learner) : ?>
                    <?php $label = $learner->first_name . ' ' . $learner->last_name . ' (' . $learner->email . ')'; ?>
                    <div class="notification-learner" data-selected-id="<?= h($learner->id) ?>">
                        <input type="hidden" name="learner_ids[]" value="<?= h($learner->id) ?>">
                        <span><?= h($label) ?></span>
                        <button type="button" class="notification-learner-action" data-remove-learner aria-label="<?= h('Remove ' . $label) ?>">Remove</button>
                    </div>
                <?php endforeach; ?>
            </div>
            <noscript>Enable JavaScript to search for and select individual learners.</noscript>
        </fieldset>
        <?= $this->Form->control('course_id', ['label' => 'Related course (optional)', 'options' => $linkedCourses, 'empty' => 'No course link']) ?>
        <p class="notification-help">Adds a “View course” button. This does not enrol recipients in the course.</p>
        <?= $this->Form->button('Preview notification', ['class' => 'btn btn-primary']) ?>
        <?= $this->Form->end() ?>
    </section>
    <aside class="notification-compose-guide notification-panel">
        <p class="notification-eyebrow">HOW IT WORKS</p>
        <h2>A thoughtful update goes a long way.</h2>
        <ol>
            <li><strong>Write a clear message</strong>
                <p>Keep it useful and include the next step.</p>
            </li>
            <li><strong>Choose who needs it</strong>
                <p>Reach all learners, a course or selected people.</p>
            </li>
            <li><strong>Review and send</strong>
                <p>Check the exact recipient list before delivery.</p>
            </li>
        </ol>
        <div class="notification-guide-note"><strong>Private by design</strong>
            <p>Only selected recipients can read a notification. Learners who opt in receive a generic email alert.</p>
        </div>
        <p class="notification-help">Automatic course, certificate and reply notifications also appear in the history below.</p>
    </aside>
</div>

<section class="notification-panel" aria-labelledby="history-heading">
    <div class="notification-section-heading">
        <h2 id="history-heading">Sent notifications</h2><span class="notification-kind"><?= h((string)$sentCount) ?> sent</span>
    </div>
    <?php if (count($history) === 0) : ?><p>No notifications sent yet.</p><?php endif; ?>
    <?php if (count($history) > 0) : ?>
        <div class="notification-history-list" role="region" aria-label="Sent notification history" tabindex="0">
            <?php foreach ($history as $item) : ?>
                <article class="notification-history-item">
                    <div><span class="notification-kind"><?= h(ucwords(str_replace('_', ' ', $item->kind ?? 'announcement'))) ?></span>
                        <h3><?= $this->Html->link($item->title, ['action' => 'view', $item->id]) ?></h3>
                        <p><?= h($item->audience_label) ?> · <?= h((string)$item->recipient_count) ?> recipients</p>
                    </div>
                    <time><?= h($item->created->format('d M Y, H:i')) ?></time>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
    <?= $this->element('notification_pagination') ?>
</section>