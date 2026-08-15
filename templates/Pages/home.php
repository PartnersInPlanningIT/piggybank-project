<?php
$this->assign('title', 'The Piggy Bank Project');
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
            Fun, practical online courses that help kids, teens and families build confidence with money.
        </p>
        <div class="hero-actions">
            <?= $this->Html->link('Explore courses', ['controller' => 'Auth', 'action' => 'register'], ['class' => 'btn btn-primary']) ?>
            <?= $this->Html->link('Start learning', ['controller' => 'Auth', 'action' => 'register'], ['class' => 'btn btn-secondary']) ?>
        </div>

        <div class="grid-3">
            <div class="feature-card">
                <div class="feature-icon">🖥️</div>
                <div class="feature-title">Interactive lessons</div>
                <div class="text-muted">Engaging and age-appropriate content</div>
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
            <div class="stat-number">4</div>
            <div class="stat-label">Core Modules</div>
        </div>
        <div class="stat-item">
            <div class="stat-number">24</div>
            <div class="stat-label">Lessons</div>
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

<!-- WHAT YOU'LL LEARN (COURSES) -->
<section class="section-padding container">
    <div class="section-header">
        <div class="badge badge-teal">Curriculum</div>
        <h2 class="title-secondary">What you'll learn</h2>
        <p class="text-muted section-subtitle">Four essential modules. <em class="text-italic-accent">Real life skills.</em></p>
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
            <a href="#" class="link-teal">
                Browse all courses
                <svg width="16" height="16" viewBox="0 0 16 16" fill="none">
                    <path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </a>
        </div>

        <!-- Replaced .grid-4 with .scrollable-row -->
        <div class="scrollable-row courses-grid">
            <!-- Course Card 1 -->
            <div class="course-card">
                <div class="course-card-header" style="background: linear-gradient(135deg, #7B6FC4 0%, #5A54A0 100%);">
                    <div class="course-card-badge">FREE</div>
                    <svg width="48" height="48" viewBox="0 0 48 48" fill="none">
                        <rect x="8" y="10" width="32" height="28" rx="3" stroke="white" stroke-width="2.5" />
                        <line x1="8" y1="18" x2="40" y2="18" stroke="white" stroke-width="2.5" />
                        <line x1="16" y1="10" x2="16" y2="18" stroke="white" stroke-width="2.5" />
                        <line x1="32" y1="10" x2="32" y2="18" stroke="white" stroke-width="2.5" />
                        <rect x="14" y="24" width="8" height="6" rx="1" fill="white" opacity="0.6" />
                        <rect x="26" y="24" width="8" height="6" rx="1" fill="white" opacity="0.4" />
                    </svg>
                </div>
                <div class="course-card-body">
                    <h3 class="course-title">Budgeting Basics</h3>
                    <p class="course-desc">Take control of your money with a simple, stress-free budget.</p>
                    <div class="course-tags">
                        <span class="course-tag">Tracking Expenses</span>
                        <span class="course-tag">Needs vs Wants</span>
                    </div>
                    <div class="course-rating">
                        <svg width="14" height="14" viewBox="0 0 14 14" fill="var(--teal)"><path d="M7 1l1.8 3.6L13 5.3l-3 2.9.7 4.1L7 10.2l-3.7 2.1.7-4.1-3-2.9 4.2-.7z" /></svg>
                        <svg width="14" height="14" viewBox="0 0 14 14" fill="var(--teal)"><path d="M7 1l1.8 3.6L13 5.3l-3 2.9.7 4.1L7 10.2l-3.7 2.1.7-4.1-3-2.9 4.2-.7z" /></svg>
                        <svg width="14" height="14" viewBox="0 0 14 14" fill="var(--teal)"><path d="M7 1l1.8 3.6L13 5.3l-3 2.9.7 4.1L7 10.2l-3.7 2.1.7-4.1-3-2.9 4.2-.7z" /></svg>
                        <svg width="14" height="14" viewBox="0 0 14 14" fill="var(--teal)"><path d="M7 1l1.8 3.6L13 5.3l-3 2.9.7 4.1L7 10.2l-3.7 2.1.7-4.1-3-2.9 4.2-.7z" /></svg>
                        <svg width="14" height="14" viewBox="0 0 14 14" fill="var(--teal)"><path d="M7 1l1.8 3.6L13 5.3l-3 2.9.7 4.1L7 10.2l-3.7 2.1.7-4.1-3-2.9 4.2-.7z" /></svg>
                        <span class="rating-score">4.9</span>
                        <span class="rating-count">(102)</span>
                    </div>
                    <div class="course-meta">
                        <span>⏱ 12 hours</span>
                        <span>📖 6 lessons</span>
                    </div>
                </div>
            </div>


             <div class="course-card">
                <div class="course-card-header" style="background: linear-gradient(135deg, #7B6FC4 0%, #5A54A0 100%);">
                    <div class="course-card-badge">FREE</div>
                    <svg width="48" height="48" viewBox="0 0 48 48" fill="none">
                        <rect x="8" y="10" width="32" height="28" rx="3" stroke="white" stroke-width="2.5" />
                        <line x1="8" y1="18" x2="40" y2="18" stroke="white" stroke-width="2.5" />
                        <line x1="16" y1="10" x2="16" y2="18" stroke="white" stroke-width="2.5" />
                        <line x1="32" y1="10" x2="32" y2="18" stroke="white" stroke-width="2.5" />
                        <rect x="14" y="24" width="8" height="6" rx="1" fill="white" opacity="0.6" />
                        <rect x="26" y="24" width="8" height="6" rx="1" fill="white" opacity="0.4" />
                    </svg>
                </div>
                <div class="course-card-body">
                    <h3 class="course-title">Budgeting Basics</h3>
                    <p class="course-desc">Take control of your money with a simple, stress-free budget.</p>
                    <div class="course-tags">
                        <span class="course-tag">Tracking Expenses</span>
                        <span class="course-tag">Needs vs Wants</span>
                    </div>
                    <div class="course-rating">
                        <svg width="14" height="14" viewBox="0 0 14 14" fill="var(--teal)"><path d="M7 1l1.8 3.6L13 5.3l-3 2.9.7 4.1L7 10.2l-3.7 2.1.7-4.1-3-2.9 4.2-.7z" /></svg>
                        <svg width="14" height="14" viewBox="0 0 14 14" fill="var(--teal)"><path d="M7 1l1.8 3.6L13 5.3l-3 2.9.7 4.1L7 10.2l-3.7 2.1.7-4.1-3-2.9 4.2-.7z" /></svg>
                        <svg width="14" height="14" viewBox="0 0 14 14" fill="var(--teal)"><path d="M7 1l1.8 3.6L13 5.3l-3 2.9.7 4.1L7 10.2l-3.7 2.1.7-4.1-3-2.9 4.2-.7z" /></svg>
                        <svg width="14" height="14" viewBox="0 0 14 14" fill="var(--teal)"><path d="M7 1l1.8 3.6L13 5.3l-3 2.9.7 4.1L7 10.2l-3.7 2.1.7-4.1-3-2.9 4.2-.7z" /></svg>
                        <svg width="14" height="14" viewBox="0 0 14 14" fill="var(--teal)"><path d="M7 1l1.8 3.6L13 5.3l-3 2.9.7 4.1L7 10.2l-3.7 2.1.7-4.1-3-2.9 4.2-.7z" /></svg>
                        <span class="rating-score">4.9</span>
                        <span class="rating-count">(102)</span>
                    </div>
                    <div class="course-meta">
                        <span>⏱ 12 hours</span>
                        <span>📖 6 lessons</span>
                    </div>
                </div>
            </div>

             <div class="course-card">
                <div class="course-card-header" style="background: linear-gradient(135deg, #7B6FC4 0%, #5A54A0 100%);">
                    <div class="course-card-badge">FREE</div>
                    <svg width="48" height="48" viewBox="0 0 48 48" fill="none">
                        <rect x="8" y="10" width="32" height="28" rx="3" stroke="white" stroke-width="2.5" />
                        <line x1="8" y1="18" x2="40" y2="18" stroke="white" stroke-width="2.5" />
                        <line x1="16" y1="10" x2="16" y2="18" stroke="white" stroke-width="2.5" />
                        <line x1="32" y1="10" x2="32" y2="18" stroke="white" stroke-width="2.5" />
                        <rect x="14" y="24" width="8" height="6" rx="1" fill="white" opacity="0.6" />
                        <rect x="26" y="24" width="8" height="6" rx="1" fill="white" opacity="0.4" />
                    </svg>
                </div>
                <div class="course-card-body">
                    <h3 class="course-title">Budgeting Basics</h3>
                    <p class="course-desc">Take control of your money with a simple, stress-free budget.</p>
                    <div class="course-tags">
                        <span class="course-tag">Tracking Expenses</span>
                        <span class="course-tag">Needs vs Wants</span>
                    </div>
                    <div class="course-rating">
                        <svg width="14" height="14" viewBox="0 0 14 14" fill="var(--teal)"><path d="M7 1l1.8 3.6L13 5.3l-3 2.9.7 4.1L7 10.2l-3.7 2.1.7-4.1-3-2.9 4.2-.7z" /></svg>
                        <svg width="14" height="14" viewBox="0 0 14 14" fill="var(--teal)"><path d="M7 1l1.8 3.6L13 5.3l-3 2.9.7 4.1L7 10.2l-3.7 2.1.7-4.1-3-2.9 4.2-.7z" /></svg>
                        <svg width="14" height="14" viewBox="0 0 14 14" fill="var(--teal)"><path d="M7 1l1.8 3.6L13 5.3l-3 2.9.7 4.1L7 10.2l-3.7 2.1.7-4.1-3-2.9 4.2-.7z" /></svg>
                        <svg width="14" height="14" viewBox="0 0 14 14" fill="var(--teal)"><path d="M7 1l1.8 3.6L13 5.3l-3 2.9.7 4.1L7 10.2l-3.7 2.1.7-4.1-3-2.9 4.2-.7z" /></svg>
                        <svg width="14" height="14" viewBox="0 0 14 14" fill="var(--teal)"><path d="M7 1l1.8 3.6L13 5.3l-3 2.9.7 4.1L7 10.2l-3.7 2.1.7-4.1-3-2.9 4.2-.7z" /></svg>
                        <span class="rating-score">4.9</span>
                        <span class="rating-count">(102)</span>
                    </div>
                    <div class="course-meta">
                        <span>⏱ 12 hours</span>
                        <span>📖 6 lessons</span>
                    </div>
                </div>
            </div>

             <div class="course-card">
                <div class="course-card-header" style="background: linear-gradient(135deg, #7B6FC4 0%, #5A54A0 100%);">
                    <div class="course-card-badge">FREE</div>
                    <svg width="48" height="48" viewBox="0 0 48 48" fill="none">
                        <rect x="8" y="10" width="32" height="28" rx="3" stroke="white" stroke-width="2.5" />
                        <line x1="8" y1="18" x2="40" y2="18" stroke="white" stroke-width="2.5" />
                        <line x1="16" y1="10" x2="16" y2="18" stroke="white" stroke-width="2.5" />
                        <line x1="32" y1="10" x2="32" y2="18" stroke="white" stroke-width="2.5" />
                        <rect x="14" y="24" width="8" height="6" rx="1" fill="white" opacity="0.6" />
                        <rect x="26" y="24" width="8" height="6" rx="1" fill="white" opacity="0.4" />
                    </svg>
                </div>
                <div class="course-card-body">
                    <h3 class="course-title">Budgeting Basics</h3>
                    <p class="course-desc">Take control of your money with a simple, stress-free budget.</p>
                    <div class="course-tags">
                        <span class="course-tag">Tracking Expenses</span>
                        <span class="course-tag">Needs vs Wants</span>
                    </div>
                    <div class="course-rating">
                        <svg width="14" height="14" viewBox="0 0 14 14" fill="var(--teal)"><path d="M7 1l1.8 3.6L13 5.3l-3 2.9.7 4.1L7 10.2l-3.7 2.1.7-4.1-3-2.9 4.2-.7z" /></svg>
                        <svg width="14" height="14" viewBox="0 0 14 14" fill="var(--teal)"><path d="M7 1l1.8 3.6L13 5.3l-3 2.9.7 4.1L7 10.2l-3.7 2.1.7-4.1-3-2.9 4.2-.7z" /></svg>
                        <svg width="14" height="14" viewBox="0 0 14 14" fill="var(--teal)"><path d="M7 1l1.8 3.6L13 5.3l-3 2.9.7 4.1L7 10.2l-3.7 2.1.7-4.1-3-2.9 4.2-.7z" /></svg>
                        <svg width="14" height="14" viewBox="0 0 14 14" fill="var(--teal)"><path d="M7 1l1.8 3.6L13 5.3l-3 2.9.7 4.1L7 10.2l-3.7 2.1.7-4.1-3-2.9 4.2-.7z" /></svg>
                        <svg width="14" height="14" viewBox="0 0 14 14" fill="var(--teal)"><path d="M7 1l1.8 3.6L13 5.3l-3 2.9.7 4.1L7 10.2l-3.7 2.1.7-4.1-3-2.9 4.2-.7z" /></svg>
                        <span class="rating-score">4.9</span>
                        <span class="rating-count">(102)</span>
                    </div>
                    <div class="course-meta">
                        <span>⏱ 12 hours</span>
                        <span>📖 6 lessons</span>
                    </div>
                </div>
            </div>

             <div class="course-card">
                <div class="course-card-header" style="background: linear-gradient(135deg, #7B6FC4 0%, #5A54A0 100%);">
                    <div class="course-card-badge">FREE</div>
                    <svg width="48" height="48" viewBox="0 0 48 48" fill="none">
                        <rect x="8" y="10" width="32" height="28" rx="3" stroke="white" stroke-width="2.5" />
                        <line x1="8" y1="18" x2="40" y2="18" stroke="white" stroke-width="2.5" />
                        <line x1="16" y1="10" x2="16" y2="18" stroke="white" stroke-width="2.5" />
                        <line x1="32" y1="10" x2="32" y2="18" stroke="white" stroke-width="2.5" />
                        <rect x="14" y="24" width="8" height="6" rx="1" fill="white" opacity="0.6" />
                        <rect x="26" y="24" width="8" height="6" rx="1" fill="white" opacity="0.4" />
                    </svg>
                </div>
                <div class="course-card-body">
                    <h3 class="course-title">Budgeting Basics</h3>
                    <p class="course-desc">Take control of your money with a simple, stress-free budget.</p>
                    <div class="course-tags">
                        <span class="course-tag">Tracking Expenses</span>
                        <span class="course-tag">Needs vs Wants</span>
                    </div>
                    <div class="course-rating">
                        <svg width="14" height="14" viewBox="0 0 14 14" fill="var(--teal)"><path d="M7 1l1.8 3.6L13 5.3l-3 2.9.7 4.1L7 10.2l-3.7 2.1.7-4.1-3-2.9 4.2-.7z" /></svg>
                        <svg width="14" height="14" viewBox="0 0 14 14" fill="var(--teal)"><path d="M7 1l1.8 3.6L13 5.3l-3 2.9.7 4.1L7 10.2l-3.7 2.1.7-4.1-3-2.9 4.2-.7z" /></svg>
                        <svg width="14" height="14" viewBox="0 0 14 14" fill="var(--teal)"><path d="M7 1l1.8 3.6L13 5.3l-3 2.9.7 4.1L7 10.2l-3.7 2.1.7-4.1-3-2.9 4.2-.7z" /></svg>
                        <svg width="14" height="14" viewBox="0 0 14 14" fill="var(--teal)"><path d="M7 1l1.8 3.6L13 5.3l-3 2.9.7 4.1L7 10.2l-3.7 2.1.7-4.1-3-2.9 4.2-.7z" /></svg>
                        <svg width="14" height="14" viewBox="0 0 14 14" fill="var(--teal)"><path d="M7 1l1.8 3.6L13 5.3l-3 2.9.7 4.1L7 10.2l-3.7 2.1.7-4.1-3-2.9 4.2-.7z" /></svg>
                        <span class="rating-score">4.9</span>
                        <span class="rating-count">(102)</span>
                    </div>
                    <div class="course-meta">
                        <span>⏱ 12 hours</span>
                        <span>📖 6 lessons</span>
                    </div>
                </div>
            </div>

             <div class="course-card">
                <div class="course-card-header" style="background: linear-gradient(135deg, #7B6FC4 0%, #5A54A0 100%);">
                    <div class="course-card-badge">FREE</div>
                    <svg width="48" height="48" viewBox="0 0 48 48" fill="none">
                        <rect x="8" y="10" width="32" height="28" rx="3" stroke="white" stroke-width="2.5" />
                        <line x1="8" y1="18" x2="40" y2="18" stroke="white" stroke-width="2.5" />
                        <line x1="16" y1="10" x2="16" y2="18" stroke="white" stroke-width="2.5" />
                        <line x1="32" y1="10" x2="32" y2="18" stroke="white" stroke-width="2.5" />
                        <rect x="14" y="24" width="8" height="6" rx="1" fill="white" opacity="0.6" />
                        <rect x="26" y="24" width="8" height="6" rx="1" fill="white" opacity="0.4" />
                    </svg>
                </div>
                <div class="course-card-body">
                    <h3 class="course-title">Budgeting Basics</h3>
                    <p class="course-desc">Take control of your money with a simple, stress-free budget.</p>
                    <div class="course-tags">
                        <span class="course-tag">Tracking Expenses</span>
                        <span class="course-tag">Needs vs Wants</span>
                    </div>
                    <div class="course-rating">
                        <svg width="14" height="14" viewBox="0 0 14 14" fill="var(--teal)"><path d="M7 1l1.8 3.6L13 5.3l-3 2.9.7 4.1L7 10.2l-3.7 2.1.7-4.1-3-2.9 4.2-.7z" /></svg>
                        <svg width="14" height="14" viewBox="0 0 14 14" fill="var(--teal)"><path d="M7 1l1.8 3.6L13 5.3l-3 2.9.7 4.1L7 10.2l-3.7 2.1.7-4.1-3-2.9 4.2-.7z" /></svg>
                        <svg width="14" height="14" viewBox="0 0 14 14" fill="var(--teal)"><path d="M7 1l1.8 3.6L13 5.3l-3 2.9.7 4.1L7 10.2l-3.7 2.1.7-4.1-3-2.9 4.2-.7z" /></svg>
                        <svg width="14" height="14" viewBox="0 0 14 14" fill="var(--teal)"><path d="M7 1l1.8 3.6L13 5.3l-3 2.9.7 4.1L7 10.2l-3.7 2.1.7-4.1-3-2.9 4.2-.7z" /></svg>
                        <svg width="14" height="14" viewBox="0 0 14 14" fill="var(--teal)"><path d="M7 1l1.8 3.6L13 5.3l-3 2.9.7 4.1L7 10.2l-3.7 2.1.7-4.1-3-2.9 4.2-.7z" /></svg>
                        <span class="rating-score">4.9</span>
                        <span class="rating-count">(102)</span>
                    </div>
                    <div class="course-meta">
                        <span>⏱ 12 hours</span>
                        <span>📖 6 lessons</span>
                    </div>
                </div>
            </div>

            <!-- Repeat .course-card elements here as needed -->

        </div>
    </div>
</section>

<!-- WHO IT'S FOR (AUDIENCES) -->
<section class="section-padding container">
    <div class="section-header">
        <div class="badge badge-teal">Audiences</div>
        <h2 class="title-secondary">Who it's for</h2>
        <p class="text-muted section-subtitle">Tailored learning for every stage of <em class="text-italic-accent">growing up.</em></p>
    </div>

    <div class="grid-3">
        <div class="card">
            <div class="card-icon">🧒</div>
            <h3 class="card-title">Kids (6-12)</h3>
            <p class="card-text">Fun, gamified lessons to introduce basic money concepts like identifying coins, understanding value, and starting to save.</p>
        </div>
        <div class="card">
            <div class="card-icon">🧑‍🎓</div>
            <h3 class="card-title">Teens (13-17)</h3>
            <p class="card-text">Practical skills for first jobs, managing debit cards, avoiding debt, and setting long-term financial goals.</p>
        </div>
        <div class="card">
            <div class="card-icon">👨‍👩‍👧</div>
            <h3 class="card-title">Parents & Families</h3>
            <p class="card-text">Resources and conversation starters to help guide your children's financial education at home.</p>
        </div>
    </div>
</section>

<!-- CTA BANNER (TODO: Continue this in Iteration 2) -->
<section class="container cta-section">
    <div class="cta-banner">
        <div class="cta-content">
            <h2 class="cta-title">Not sure where to start?</h2>
            <p class="cta-text">Take our free 2-minute quiz and we'll recommend the best course for your situation.</p>
        </div>
        <div class="cta-actions">
            <button class="btn btn-white">Take the quiz →</button>
            <button class="btn btn-outline-white">Browse all</button>
        </div>
    </div>
</section>