<?php

/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Course> $courses
 * @var int $courseCount
 * @var int $lessonCount
 */

$courses = $courses ?? [];
$courseCount = $courseCount ?? count($courses);
$lessonCount = $lessonCount ?? 0;
$isLoggedIn = $this->Identity->isLoggedIn();

$this->assign('title', 'The Piggy Bank Project');
$this->Html->css('courses', ['block' => true]);
?>

<!-- TODO: Turn inline svgs into own files to make code more reusable; also adjust styling for auth sections -->

<!-- HERO -->
<section class="hero-section container grid-2" id="content" aria-label="Hero section with introduction to the Piggy Bank Project">
    <!-- TEXT BLOCK (Appears on Top on Mobile) -->
    <div>
        <div class="badge badge-teal">Free financial education</div>
        <h1 class="title-primary">
            Learn money <em class="text-italic-accent">skills for life.</em>
        </h1>
        <p class="text-muted hero-subtitle">
            Engaging, practical online courses that help young adults, families and retirees build confidence with money.
        </p>
        <div class="hero-actions">
            <?= $this->Html->link('Browse courses', '/courses', ['class' => 'btn btn-primary']) ?>
            <!-- TODO: Decide if this should say "Create an account", or if it should check if the user is logged in and say "Start learning" or "Create an account" accordingly. For now, just linking to register page. -->
            <?php if (!$isLoggedIn) : ?>
                <?= $this->Html->link('Start learning', ['controller' => 'Auth', 'action' => 'register'], ['class' => 'btn btn-secondary']) ?>
            <?php endif; ?>
        </div>

        <div class="grid-3">
            <div class="feature-card">
                <div class="feature-icon">🖥️</div>
                <div class="feature-title">Interactive lessons</div>
                <div class="text-muted">Engaging and easy-to-follow content</div>
            </div>
            <div class="feature-card">
                <div class="feature-icon">🛠️</div>
                <div class="feature-title">Real-world skills</div>
                <div class="text-muted">Practical tools for everyday life</div>
            </div>
            <div class="feature-card">
                <div class="feature-icon">🏅</div>
                <div class="feature-title">Certificates</div>
                <div class="text-muted">Earn achievements as you learn</div>
            </div>
        </div>
    </div>

    <!-- VISUAL BLOCK (Appears on Bottom on Mobile via Grid order) -->
    <div class="hero-visual">
        <div class="hero-image-wrapper">
            <?= $this->Html->image('piggy-bank.jpg', ['alt' => 'Child putting coins into a piggy bank, learning to save']) ?>
        </div>

        <div class="floating-badge bottom-left">
            <div class="floating-badge-icon">💰</div>
            <div>
                <div class="badge-value">100%</div>
                <div class="text-muted mt-xs">Always free</div>
            </div>
        </div>

        <div class="floating-badge top-right">
            <div class="floating-badge-icon">💎</div>
            <div>
                <div class="badge-value">Premium</div>
                <div class="text-muted mt-xs">Learning content</div>
            </div>
        </div>
    </div>
</section>

<!-- STATS BAR -->
<section class="stats-bar">
    <div class="container grid-4 stats-container">
        <div class="stat-item">
            <div class="stat-number">
                <?= h((string)$courseCount) ?>
            </div>

            <div class="stat-label">
                Courses
            </div>
        </div>

        <div class="stat-item">
            <div class="stat-number">
                <?= h((string)$lessonCount) ?>
            </div>

            <div class="stat-label">
                Lessons
            </div>
        </div>
        <div class="stat-item">
            <div class="stat-number">100%</div>
            <div class="stat-label">Free Access</div>
        </div>
        <div class="stat-item">
            <div class="stat-number">2026</div>
            <div class="stat-label">Launched</div>
        </div>
    </div>
</section>

<!-- WHAT YOU'LL LEARN (CURRICULUM) -->
<!-- TODO: Update to match actual courses -->
<section class="section-padding container">
    <div class="section-header">
        <div class="badge badge-teal">Curriculum</div>
        <h2 class="title-secondary">What you'll learn</h2>
        <p class="text-muted section-subtitle">Practical financial topics. <em class="text-italic-accent">Real life skills.</em></p>
    </div>

    <div class="grid-4">
        <div class="card">
            <div class="card-number">1</div>
            <div class="card-icon">📊</div>
            <h3 class="card-title">Budgeting</h3>
            <p class="card-text">Understand needs vs. wants and plan with confidence.</p>
        </div>
        <div class="card">
            <div class="card-number">2</div>
            <div class="card-icon">🏦</div>
            <h3 class="card-title">Saving</h3>
            <p class="card-text">Build saving habits and watch your money grow.</p>
        </div>
        <div class="card">
            <div class="card-number">3</div>
            <div class="card-icon">💳</div>
            <h3 class="card-title">Smart Spending</h3>
            <p class="card-text">Make thoughtful choices and get the best value.</p>
        </div>
        <div class="card">
            <div class="card-number">4</div>
            <div class="card-icon">🎯</div>
            <h3 class="card-title">Goal Setting</h3>
            <p class="card-text">Set goals, stay motivated and achieve more.</p>
        </div>
    </div>
</section>

<!-- COURSES (Scrollable Version) -->
<section class="section-less-padding" style="background: var(--bg-light);">
    <div class="container">
        <div class="section-header-flex">
            <div>
                <div class="badge badge-teal" style="margin-top: var(--spacing-xl);">All courses</div>
                <h2 class="title-secondary" style="margin-bottom: 0;">
                    Financial Learning
                    <em class="text-italic-accent">for everyone.</em>
                </h2>
            </div>
            <a href="/courses" class="link-teal">
                Browse all courses
                <svg width="16" height="16" viewBox="0 0 16 16" fill="none">
                    <path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </a>
        </div>

        <!-- Replaced .grid-4 with .scrollable-row -->
        <div class="scrollable-row courses-grid">
            <?php foreach ($courses as $course): ?>
                <?= $this->element('course_card', ['course' => $course]) ?>
            <?php endforeach; ?>

        </div>
    </div>
</section>

<!-- WHO IT'S FOR (AUDIENCES) -->
<section class="section-padding container">
    <div class="section-header">
        <div class="badge badge-teal">Audiences</div>

        <h2 class="title-secondary">
            Who it's for
        </h2>

        <p class="text-muted section-subtitle">
            Practical financial learning for
            <em class="text-italic-accent">every stage of life.</em>
        </p>
    </div>

    <div class="grid-3">
        <div class="card">
            <div class="card-icon" aria-hidden="true">🌱</div>

            <h3 class="card-title">
                Young Adults
            </h3>

            <p class="card-text">
                Build confidence with budgeting, saving, everyday
                expenses and taking the first steps towards financial
                independence.
            </p>
        </div>

        <div class="card">
            <div class="card-icon" aria-hidden="true">👨‍👩‍👧</div>

            <h3 class="card-title">
                Families
            </h3>

            <p class="card-text">
                Plan household spending, prepare for unexpected costs
                and work towards shared short-term and long-term
                financial goals.
            </p>
        </div>

        <div class="card">
            <div class="card-icon" aria-hidden="true">🌤️</div>

            <h3 class="card-title">
                Retirees
            </h3>

            <p class="card-text">
                Understand retirement finances, superannuation and
                practical ways to manage money with confidence during
                retirement.
            </p>
        </div>
    </div>
</section>

<!-- CTA BANNER -->
<!-- opening tag commented out?= $this->element('cta_quiz') ?> -->
