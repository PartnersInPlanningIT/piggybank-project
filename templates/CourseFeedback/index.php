<?php
/**
 * @var \App\View\AppView $this
 * @var list<\App\Model\Entity\Enrolment> $completedFeedbackCourses
 * @var array<int, \App\Model\Entity\CourseReview> $feedbackByCourseId
 */
$this->assign('title', 'Course feedback');
$this->Html->css('certificates', ['block' => true]);
?>

<section class="dashboard-section dashboard-feedback-section" aria-labelledby="feedback-title">
    <div class="dashboard-shell">
        <div class="dashboard-section-heading">
            <div>
                <p class="dashboard-eyebrow">Your experience</p>
                <h1 id="feedback-title">Course feedback</h1>
                <p>We appreciate your feedback. Your ratings and comments help us improve our courses.</p>
                <p>Choose a completed course below to share your thoughts or update what you have already submitted.</p>
            </div>
        </div>

        <?php if ($completedFeedbackCourses !== []) : ?>
            <div class="dashboard-feedback-grid">
                <?php foreach ($completedFeedbackCourses as $completedEnrolment) : ?>
                    <?php
                    $feedbackCourse = $completedEnrolment->course;
                    $review = $feedbackByCourseId[(int)$feedbackCourse->id] ?? null;
                    ?>
                    <?= $this->element('learner/feedback_card', compact('feedbackCourse', 'review')) ?>
                <?php endforeach; ?>
            </div>
        <?php else : ?>
            <div class="dashboard-content-empty dashboard-feedback-empty" role="status">
                <div class="dashboard-empty-icon" aria-hidden="true">★</div>
                <h2>No completed courses yet</h2>
                <p>Once you complete a course, you can share your experience here.</p>
            </div>
        <?php endif; ?>

        <div class="dashboard-feedback-view-all">
            <?= $this->Html->link(
                'Explore courses',
                [
                    'controller' => 'Courses',
                    'action' => 'index',
                ],
                [
                    'class' => 'achievement-button course-feedback-explore-action',
                ],
            ) ?>
            <?= $this->Html->link(
                'View certificates',
                [
                    'controller' => 'Certificates',
                    'action' => 'index',
                ],
                [
                    'class' => 'achievement-button is-secondary',
                ],
            ) ?>
        </div>
    </div>
</section>
