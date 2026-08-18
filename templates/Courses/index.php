<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Course> $courses
 * @var string|null $userId
 */

$this->Html->css('courses', ['block' => true]);
$this->set('activeNav', 'courses');

$courseCount = count($courses);
$search = $this->request->getQuery('search');
$tag = $this->request->getQuery('tag');
?>

<?php if ($this->request->getQuery('courseUnavailable')): ?>
    <?= $this->element('flash/toast', [
        'message' => 'This course does not have any lessons available yet.',
        'params' => [
            'delay' => 6000,
        ],
        'type' => 'warning',
    ]) ?>
<?php endif; ?>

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
                    <?= $this->Form->create(null, ['type' => 'get', 'valueSources' => 'query']) ?>
                        <span class="search-icon" aria-hidden="true">
                            <?= $this->element('icons/search') ?>
                        </span>

                        <?= $this->Form->control('search', [
                            'label' => false,
                            'class' => 'form-control',
                            'placeholder' => 'Search courses...',
                            'aria-label' => 'Search courses',
                            'value' => $search,
                            'templates' => ['inputContainer' => '{{content}}']
                        ]) ?>
                    <?= $this->Form->end() ?>
                </div>
            </div>

            <div class="course-filters">
                <?= $this->Html->link(
                    __('All courses'),
                    ['action' => 'index'],
                    ['class' => 'course-filter' . (empty($tag) ? ' active' : '')]
                ) ?>

                <?php foreach ($tags as $t): ?>
                    <?= $this->Html->link(
                        '<span>' . h($t->name) . '</span>',
                        ['action' => 'index', '?' => ['tag' => $t->slug]],
                        ['class' => 'course-filter' . ($tag === $t->slug ? ' active' : ''), 'escape' => false]
                    ) ?>
                <?php endforeach; ?>
            </div>

            <div id="loading-state">
                <p>🎯 Finding the right money skills for you<span class="dots"></span></p>
            </div>

            <div id="course-grid" class="course-grid courses-page-grid">
                <!-- Course grid rendering logic -->

                <?php if ($courseCount > 0): ?>

                    <?php foreach ($courses as $course): ?>

                        <?= $this->element('course_card', [
                            'course' => $course,
                            'userId' => $userId,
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
                        <strong id="course-count-value"><?= h($courseCount) ?></strong>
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

<style>
    #course-grid { transition: opacity 0.3s ease; }
    #loading-state { display: none; text-align: center; padding: 2rem; }
    .dots::after { content: '.'; animation: blink 1.5s infinite; }
    @keyframes blink { 0% { content: '.'; } 33% { content: '..'; } 66% { content: '...'; } }
</style>

<script>

    /*
     * =========================================================
     * COURSE FILTERING
     * Handles both:
     * - Tag filters
     * - Search
     * =========================================================
     */

    const courseGrid = document.getElementById('course-grid');
    const loadingState = document.getElementById('loading-state');
    const courseCount = document.getElementById('course-count-value');
    const searchForm = document.querySelector('.course-search form');

    /*
     * ---------------------------------------------------------
     * Load filtered courses
     * ---------------------------------------------------------
     */
    async function loadCourses(url, activeFilter = null) {

        if (!courseGrid || !loadingState) {
            console.error('Course filtering elements could not be found.');
            return;
        }

        courseGrid.style.opacity = '0.5';
        loadingState.style.display = 'block';

        try {

            const response = await fetch(url);

            if (!response.ok) {
                throw new Error('Failed to load courses.');
            }

            const text = await response.text();

            const parser = new DOMParser();
            const doc = parser.parseFromString(text, 'text/html');

            const newGrid = doc.getElementById('course-grid');
            const newCount = doc.getElementById('course-count-value');

            if (newGrid) {
                courseGrid.innerHTML = newGrid.innerHTML;
            }

            /*
             * Update the course count.
             */
            if (newCount && courseCount) {
                courseCount.textContent = newCount.textContent;
            }

            /*
             * -------------------------------------------------
             * Update active tag
             * -------------------------------------------------
             */
            const urlObject = new URL(url, window.location.origin);
            const selectedTag = urlObject.searchParams.get('tag');

            document.querySelectorAll('.course-filter').forEach(filter => {

                filter.classList.remove('active');
                filter.removeAttribute('aria-current');

                const filterUrl = new URL(
                    filter.href,
                    window.location.origin
                );

                const filterTag = filterUrl.searchParams.get('tag');


                if (
                    (!selectedTag && !filterTag) ||
                    (selectedTag && filterTag === selectedTag)
                ) {
                    filter.classList.add('active');
                    filter.setAttribute('aria-current', 'page');
                }
            });


            history.pushState(null, '', url);

        } catch (error) {

            console.error('Error fetching courses:', error);

        } finally {

            courseGrid.style.opacity = '1';
            loadingState.style.display = 'none';
        }
    }


    /*
     * =========================================================
     * TAG FILTERS
     * =========================================================
     */

    document.querySelectorAll('.course-filter').forEach(filter => {

        filter.addEventListener('click', function (event) {

            event.preventDefault();


            const url = this.href;


            loadCourses(url);
        });
    });


    /*
 * =========================================================
 * SEARCH
 * =========================================================
 */

    if (searchForm) {

        searchForm.addEventListener('submit', function (event) {

            event.preventDefault();

            const searchInput = searchForm.querySelector(
                'input[name="search"]'
            );


            if (!searchInput) {
                console.error('Search input could not be found.');
                return;
            }

            const searchValue = searchInput.value.trim();


            const url = new URL(
                window.location.href
            );

            /*
             * -------------------------------------------------
             * SEARCH ALWAYS SEARCHES ALL COURSES
             * -------------------------------------------------
             */
            url.searchParams.delete('tag');


            if (searchValue) {
                url.searchParams.set('search', searchValue);
            } else {
                url.searchParams.delete('search');
            }


            url.searchParams.delete('page');


            loadCourses(url.toString());
        });
    }
</script>
