<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Course> $courses
 */

$this->Html->css('courses', ['block' => true]);
$this->set('activeNav', 'courses');

$courseCount = count($courses);
?>

<div class="courses-page">

    <section class="courses-hero">
        <div class="container courses-hero-grid">

            <div class="courses-hero-content">
                <div class="badge badge-teal">
                    Course Catalogue
                </div>

                <h1 class="title-primary">
                    Financial learning
                    <em class="text-italic-accent">for everyone.</em>
                </h1>

                <p class="courses-hero-subtitle">
                    Practical, beginner-friendly courses covering everything
                    from budgeting to superannuation — no jargon, just real skills.
                </p>
            </div>

            <div class="courses-hero-visual">
                <div class="hero-course-shape shape-one"></div>
                <div class="hero-course-shape shape-two"></div>

                <div class="course-hero-card">

                    <div class="course-hero-card-top">
                        <span class="course-hero-badge">
                            FREE
                        </span>

                        <span class="course-hero-icon">
                            💰
                        </span>
                    </div>

                    <div class="course-hero-card-content">
                        <span class="eyebrow">
                            Start here
                        </span>

                        <h3>
                            Build your money confidence.
                        </h3>

                        <p>
                            Learn budgeting, saving, spending and more
                            through practical, easy-to-follow lessons.
                        </p>

                        <div class="mini-progress">
                            <span></span>
                        </div>

                        <div class="mini-progress-label">
                            <span>Your learning journey</span>
                            <strong>100% free</strong>
                        </div>
                    </div>

                </div>

                <div class="floating-course-stat floating-course-stat-one">
                    <span class="floating-icon">
                        📚
                    </span>

                    <div>
                        <strong>Learn at your pace</strong>
                        <small>Short, practical lessons</small>
                    </div>
                </div>

                <div class="floating-course-stat floating-course-stat-two">
                    <span class="floating-icon">
                        ✨
                    </span>

                    <div>
                        <strong>Made for real life</strong>
                        <small>Skills you can use today</small>
                    </div>
                </div>

            </div>

        </div>
    </section>

    <section class="section-padding courses-discovery" id="courses">
        <div class="container">

            <div class="section-header-flex courses-heading">
                <div>
                    <div class="badge badge-teal">
                        Explore & learn
                    </div>

                    <h2 class="title-secondary">
                        Find your next
                        <em class="text-italic-accent">money skill.</em>
                    </h2>

                    <p class="text-muted section-subtitle">
                        Start with the basics or jump straight into a topic
                        you're curious about.
                    </p>
                </div>
            </div>

            <div class="course-search-panel">
                <div class="course-search">

                    <span class="search-icon" aria-hidden="true">
                        <?= $this->element('icons/search') ?>
                    </span>

                    <input
                        type="text"
                        class="form-control"
                        placeholder="Search courses..."
                        aria-label="Search courses"
                    >

                </div>
            </div>

            <div class="course-filters">
                <button class="course-filter active" type="button">
                    <span>All courses</span>
                </button>

                <button class="course-filter" type="button">
                    <span class="filter-icon">💳</span>
                    <span>Budgeting</span>
                </button>

                <button class="course-filter" type="button">
                    <span class="filter-icon">🐷</span>
                    <span>Saving</span>
                </button>

                <button class="course-filter" type="button">
                    <span class="filter-icon">🎯</span>
                    <span>Superannuation</span>
                </button>

                <button class="course-filter" type="button">
                    <span class="filter-icon">📈</span>
                    <span>Investing</span>
                </button>
            </div>

            <div class="course-grid courses-page-grid">

                <?php if ($courseCount > 0): ?>

                    <?php foreach ($courses as $course): ?>

                        <?= $this->element('course_card', [
                            'course' => $course
                        ]) ?>

                    <?php endforeach; ?>

                <?php else: ?>

                    <div class="courses-empty">
                        <div class="courses-empty-icon">
                            📚
                        </div>

                        <h3>No courses found yet.</h3>

                        <p class="text-muted">
                            Check back soon for new financial learning
                            opportunities.
                        </p>
                    </div>

                <?php endif; ?>

            </div>

            <div class="course-info-bar">

                <div class="course-info-item">
                    <div class="course-info-icon">
                        📚
                    </div>

                    <div>
                        <strong><?= h($courseCount) ?></strong>
                        <span>Courses available</span>
                    </div>
                </div>

                <div class="course-info-divider"></div>

                <div class="course-info-item">
                    <div class="course-info-icon">
                        💡
                    </div>

                    <div>
                        <strong>Real-world</strong>
                        <span>Skills you can use</span>
                    </div>
                </div>

                <div class="course-info-divider"></div>

                <div class="course-info-item">
                    <div class="course-info-icon">
                        ⏱
                    </div>

                    <div>
                        <strong>Learn at your pace</strong>
                        <span>Short, practical lessons</span>
                    </div>
                </div>

                <div class="course-info-divider"></div>

                <div class="course-info-item">
                    <div class="course-info-icon">
                        ✨
                    </div>

                    <div>
                        <strong>100% free</strong>
                        <span>Always accessible</span>
                    </div>
                </div>

            </div>

        </div>
    </section>

    <section class="courses-cta-wrapper" id="course-quiz">
        <div class="container">
            <?= $this->element('cta_quiz') ?>
        </div>
    </section>

</div>
