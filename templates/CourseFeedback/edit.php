<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Course $course
 * @var \App\Model\Entity\CourseReview $review
 * @var \App\Model\Entity\Certificate|null $certificate
 */
$this->assign('title', 'Feedback for ' . $course->title);
$this->Html->css('course-feedback', ['block' => true]);

$isEditing = !$review->isNew();
$selectedRating = (int)($review->rating ?? 0);
$ratingError = $review->getError('rating');
?>

<div class="course-feedback-page">
    <?= $this->Html->link('← Back to feedback', '/feedback', [
        'class' => 'course-feedback-back',
    ]) ?>

    <header class="course-feedback-heading">
        <p class="course-feedback-eyebrow">Course feedback</p>
        <h1>Feedback for <?= h($course->title) ?></h1>
        <p>
            <?= $isEditing
                ? 'You can update your rating or comment whenever you like.'
                : 'Tell us how this course worked for you.' ?>
        </p>
    </header>

    <section class="course-feedback-card" aria-labelledby="course-feedback-form-title">
        <div class="course-feedback-card-heading">
            <span class="course-feedback-icon" aria-hidden="true">★</span>
            <div>
                <h2 id="course-feedback-form-title">
                    <?= $isEditing ? 'Your feedback' : 'Share your experience' ?>
                </h2>
                <p>Only the course administrators can see your feedback.</p>
            </div>
        </div>

        <?php if ($isEditing && $review->created !== null) : ?>
            <p class="course-feedback-saved">
                Feedback given on <?= h($review->created->format('j F Y')) ?>
            </p>
        <?php endif; ?>

        <?= $this->Form->create($review, ['class' => 'course-feedback-form']) ?>
        <fieldset class="course-feedback-rating" <?= $ratingError ? 'aria-describedby="rating-error"' : '' ?>>
            <legend>How would you rate this course? <span aria-hidden="true">*</span></legend>
            <div class="course-feedback-rating-options">
                <?php for ($rating = 1; $rating <= 5; $rating++) : ?>
                    <div class="course-feedback-rating-choice">
                        <input
                            type="radio"
                            name="rating"
                            id="rating-<?= $rating ?>"
                            value="<?= $rating ?>"
                            <?= $selectedRating === $rating ? 'checked' : '' ?>
                            required
                        >
                        <label for="rating-<?= $rating ?>">
                            <span aria-hidden="true">★</span>
                            <?= $rating ?> <?= $rating === 1 ? 'star' : 'stars' ?>
                        </label>
                    </div>
                <?php endfor; ?>
            </div>
            <?php if ($ratingError) : ?>
                <p id="rating-error" class="course-feedback-error">
                    <?= h((string)reset($ratingError)) ?>
                </p>
            <?php endif; ?>
        </fieldset>

        <?= $this->Form->control('review_text', [
            'type' => 'textarea',
            'label' => 'Written feedback (optional)',
            'class' => 'course-feedback-comment',
            'maxlength' => 2000,
            'rows' => 5,
            'placeholder' => 'What helped you learn? What could we improve?',
        ]) ?>

        <div class="course-feedback-actions">
            <?= $this->Html->link('Cancel', '/feedback', [
                'class' => 'btn btn-secondary',
            ]) ?>
            <?= $this->Form->button($isEditing ? 'Save changes' : 'Submit feedback', [
                'type' => 'submit',
                'class' => 'btn btn-primary',
            ]) ?>
        </div>
        <?= $this->Form->end() ?>
        <?php if ($isEditing) : ?>
            <div class="course-feedback-delete">
                <?= $this->Form->postLink('Delete feedback', [
                    'controller' => 'CourseFeedback',
                    'action' => 'delete',
                    $course->slug,
                ], [
                    'class' => 'btn btn-sm btn-outline-danger',
                    'confirm' => 'Delete your feedback for this course? This cannot be undone.',
                ]) ?>
            </div>
        <?php endif; ?>
    </section>

    <?php if ($certificate !== null) : ?>
        <div class="course-feedback-certificate-action">
            <?= $this->Html->link(
                'View certificate',
                [
                    'controller' => 'Certificates',
                    'action' => 'view',
                    $certificate->id,
                ],
                ['class' => 'btn btn-outline-primary'],
            ) ?>
        </div>
    <?php endif; ?>
</div>
