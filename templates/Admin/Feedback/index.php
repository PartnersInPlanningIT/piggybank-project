<?php
/**
 * Minimal presentation for the phase 1 read-only endpoint.
 * The admin feedback interface and filters are built in phase 2.
 *
 * @var \App\View\AppView $this
 * @var list<\App\Model\Entity\CourseReview> $feedback
 */
$this->assign('title', 'Learner feedback');
?>
<h1>Learner feedback</h1>
<?php foreach ($feedback as $review) : ?>
    <article>
        <h2><?= h($review->course->title) ?></h2>
        <p><?= h($review->user->full_name) ?> · <?= h((string)$review->rating) ?>/5</p>
        <p><?= h((string)$review->review_text) ?></p>
        <time datetime="<?= h($review->created->format('Y-m-d')) ?>">
            <?= h($review->created->format('j M Y')) ?>
        </time>
    </article>
<?php endforeach; ?>
