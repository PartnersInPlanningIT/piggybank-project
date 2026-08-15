<?php
/**
 * @var \App\Model\Entity\Course $course
 */
?>
<div class="course-card">
    <h3><?= h($course->title) ?></h3>
    <p><?= h($course->short_description) ?></p>
    <div class="card-footer">
        <span class="difficulty"><?= h($course->difficulty) ?></span>
        <span class="badge">FREE</span>
    </div>
</div>
