<?php
/**
 * Read-only learner course feedback.
 *
 * @var \App\View\AppView $this
 * @var list<\App\Model\Entity\CourseReview> $feedback
 * @var list<\App\Model\Entity\Course> $courses
 * @var int|null $selectedCourseId
 * @var int|null $selectedRating
 */
$this->assign('title', 'Learner feedback');
$this->Html->css('admin-feedback', ['block' => true]);
$this->set('activeNav', 'admin');
$this->set('activeAdminNav', 'feedback');

$courseOptions = [];
foreach ($courses as $course) {
    $courseOptions[(string)$course->id] = (string)$course->title;
}
$ratingOptions = [5 => '5 stars', 4 => '4 stars', 3 => '3 stars', 2 => '2 stars', 1 => '1 star'];
$selectedCourseTitle = $selectedCourseId !== null
    ? ($courseOptions[(string)$selectedCourseId] ?? null)
    : null;
$hasFilters = $selectedCourseId !== null || $selectedRating !== null;
?>

<header class="admin-page-heading">
    <div class="admin-page-heading-copy">
        <span class="admin-page-eyebrow">
            <i class="fa-solid fa-star" aria-hidden="true"></i>
            Learner experience
        </span>
        <h1 class="admin-page-title">Feedback</h1>
        <p class="admin-page-description">
            Read ratings and comments from learners to see what is working well and what could improve.
        </p>
    </div>
</header>

<section class="admin-filter-panel" aria-label="Feedback filters">
    <?= $this->Form->create(null, [
        'type' => 'get',
        'url' => '/admin/feedback',
        'class' => 'admin-filter-form',
    ]) ?>
    <div class="admin-filter-field">
        <label for="feedback-course-filter">Course</label>
        <?= $this->Form->select('course', $courseOptions, [
            'id' => 'feedback-course-filter',
            'class' => 'form-select',
            'value' => $selectedCourseId,
            'empty' => 'All courses',
        ]) ?>
    </div>
    <div class="admin-filter-field">
        <label for="feedback-rating-filter">Rating</label>
        <?= $this->Form->select('rating', $ratingOptions, [
            'id' => 'feedback-rating-filter',
            'class' => 'form-select',
            'value' => $selectedRating,
            'empty' => 'All ratings',
        ]) ?>
    </div>
    <div class="admin-filter-actions">
        <?= $this->Form->button('Apply filters', ['class' => 'btn btn-primary btn-sm']) ?>
        <?= $this->Html->link('Reset', '/admin/feedback', ['class' => 'btn btn-secondary btn-sm']) ?>
    </div>
    <?= $this->Form->end() ?>
</section>

<section class="admin-panel" aria-labelledby="feedback-list-title">
    <header class="admin-panel-header">
        <div>
            <h2 id="feedback-list-title" class="admin-panel-title">Learner feedback</h2>
            <p class="admin-panel-description">Newest submissions appear first. Feedback is visible only to administrators.</p>
        </div>
        <span class="admin-feedback-count">
            <?= h((string)count($feedback)) ?>
            <?= count($feedback) === 1 ? 'entry' : 'entries' ?>
        </span>
    </header>

    <?php if ($feedback === []) : ?>
        <div class="admin-empty-state">
            <i class="fa-regular fa-star" aria-hidden="true"></i>
            <strong><?= $selectedCourseTitle !== null && $selectedRating === null
                ? 'No feedback for ' . h($selectedCourseTitle)
                : ($hasFilters ? 'No feedback matches these filters' : 'No feedback yet') ?></strong>
            <p><?= $hasFilters
                ? 'Try another course or rating, or reset the filters.'
                : 'Learner ratings and comments will appear here after they submit feedback.' ?></p>
        </div>
    <?php else : ?>
        <div class="admin-feedback-list">
            <?php foreach ($feedback as $review) : ?>
                <article class="admin-feedback-item">
                    <div class="admin-feedback-item-heading">
                        <div>
                            <h3><?= h((string)$review->course->title) ?></h3>
                            <p>From <?= h((string)$review->user->full_name) ?></p>
                        </div>
                        <span class="admin-feedback-rating" role="img"
                            aria-label="<?= h((string)$review->rating) ?> out of 5 stars">
                            <span aria-hidden="true">
                                <?= str_repeat('★', (int)$review->rating) ?><?= str_repeat('☆', 5 - (int)$review->rating) ?>
                            </span>
                            <?= h((string)$review->rating) ?>/5
                        </span>
                    </div>
                    <?php if (trim((string)$review->review_text) !== '') : ?>
                        <p class="admin-feedback-comment"><?= h((string)$review->review_text) ?></p>
                    <?php else : ?>
                        <p class="admin-feedback-comment admin-feedback-comment-empty">No written comment provided.</p>
                    <?php endif; ?>
                    <time class="admin-feedback-date" datetime="<?= h($review->created->format('Y-m-d')) ?>">
                        Submitted <?= h($review->created->format('j M Y')) ?>
                    </time>
                    <details class="mt-3">
                        <summary><?= $review->admin_reply ? 'View or update reply' : 'Reply privately to learner' ?></summary>
                        <?php if ($review->admin_reply) : ?><p class="admin-feedback-comment"><?= h($review->admin_reply) ?></p><?php endif; ?>
                        <?= $this->Form->create(null, ['url' => ['action' => 'reply', $review->id]]) ?>
                        <?= $this->Form->control('admin_reply', ['type' => 'textarea', 'id' => 'feedback-reply-' . $review->id, 'label' => 'Your reply', 'value' => $review->admin_reply, 'required' => true, 'maxlength' => 10000, 'rows' => 3, 'class' => 'form-control']) ?>
                        <p class="small text-muted">Only this learner will receive the reply in their notifications.</p>
                        <?= $this->Form->button('Send reply', ['class' => 'btn btn-primary btn-sm']) ?>
                        <?= $this->Form->end() ?>
                    </details>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
