<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Course $feedbackCourse
 * @var \App\Model\Entity\CourseReview|null $review
 */
?>
<article class="dashboard-feedback-card <?= $review ? 'is-submitted' : 'is-awaiting' ?>">
    <div class="dashboard-feedback-card-heading">
        <h3><?= h((string)$feedbackCourse->title) ?></h3>
        <?php if ($review) : ?>
            <span class="dashboard-feedback-rating" role="img"
                aria-label="<?= h((string)$review->rating) ?> out of 5 stars">
                <span aria-hidden="true">
                    <?= str_repeat('★', (int)$review->rating) ?>
                    <?= str_repeat('☆', 5 - (int)$review->rating) ?>
                </span>
                <?= h((string)$review->rating) ?>/5
            </span>
        <?php else : ?>
            <span class="dashboard-feedback-rating dashboard-feedback-rating-empty" aria-hidden="true">☆☆☆☆☆</span>
        <?php endif; ?>
    </div>

    <p class="dashboard-feedback-status">
        <span aria-hidden="true"><?= $review ? '✓' : '✦' ?></span>
        <?= $review ? 'Feedback submitted' : 'Feedback not submitted' ?>
    </p>

    <?php if ($review && trim((string)$review->review_text) !== '') : ?>
        <p class="dashboard-feedback-comment"><?= h($review->review_text) ?></p>
    <?php elseif (!$review) : ?>
        <p class="dashboard-feedback-prompt">Your perspective can help make this course even better.</p>
    <?php endif; ?>

    <div class="dashboard-feedback-card-footer">
        <?php if ($review) : ?>
            <time datetime="<?= h($review->created->format('Y-m-d')) ?>">
                Submitted <?= h($review->created->format('j M Y')) ?>
            </time>
        <?php else : ?>
            <span>Share your experience with this course.</span>
        <?php endif; ?>
        <?= $this->Html->link(($review ? 'View/edit feedback' : 'Submit feedback') . ' <span aria-hidden="true">→</span>', [
            'controller' => 'CourseFeedback',
            'action' => 'edit',
            $feedbackCourse->slug,
        ], ['escape' => false]) ?>
    </div>
</article>
