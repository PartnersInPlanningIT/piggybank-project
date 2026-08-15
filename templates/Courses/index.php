<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Course> $courses
 */
$this->Html->css('courses', ['block' => true]);
?>
<div class="courses-index content">
    <!-- Page Intro -->
    <section class="page-intro">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Courses</li>
            </ol>
        </nav>
        <h1>Financial Learning for everyone.</h1>
        <p>Explore our courses to build your financial future.</p>
        
        <!-- Placeholder for metrics -->
        <div class="course-metrics">
            <span><?= h(count($courses)) ?> Published Courses</span>
            <span>100% ALL FREE</span>
        </div>
    </section>

    <!-- Search & Filters -->
    <section class="course-controls">
        <input type="text" placeholder="Search courses...">
        <div class="filters">
            <select>
                <option>All Courses</option>
                <!-- Categories will be populated here in phase 3 -->
            </select>
            <select>
                <option>All Difficulties</option>
                <option>Beginner</option>
                <option>Intermediate</option>
                <option>Advanced</option>
            </select>
        </div>
    </section>

    <!-- Course Grid -->
    <section class="course-grid">
        <?php if (count($courses) > 0): ?>
            <?php foreach ($courses as $course): ?>
                <?= $this->element('course_card', ['course' => $course]) ?>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No courses found.</p>
        <?php endif; ?>
    </section>

    <!-- Not Sure Where to Start CTA -->
    <?= $this->element('cta_quiz') ?>
</div>
