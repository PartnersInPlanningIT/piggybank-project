<?php
/**
 * Learner dashboard.
 *
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\User $learner
 * @var list<array<string, mixed>> $courseCards
 * @var int $completedCourseCount
 * @var int $courseCount
 * @var int $overallProgressPercentage
 * @var array<string, mixed>|null $featuredCourse
 * @var list<array<string, mixed>> $certificates
 * @var list<\App\Model\Entity\CourseReview> $feedbackGiven
 * @var \DateTimeInterface|null $learningSince
 */

$this->assign('title', 'My learning dashboard');
$this->set('activeNav', 'dashboard');

$courseCards = $courseCards ?? [];
$certificates = $certificates ?? [];
$feedbackGiven = $feedbackGiven ?? [];
$featuredCourse = $featuredCourse ?? null;
$recentCourses = $recentCourses ?? [];
$completedCourseCount = max(0, (int)($completedCourseCount ?? 0));
$courseCount = max(0, (int)($courseCount ?? count($courseCards)));
$overallProgressPercentage = min(
    100,
    max(0, (int)($overallProgressPercentage ?? 0)),
);

$learnerName = trim((string)($learner->full_name ?? ''));

if ($learnerName === '') {
    $learnerName = trim(sprintf(
        '%s %s',
        (string)($learner->first_name ?? ''),
        (string)($learner->last_name ?? ''),
    ));
}

if ($learnerName === '') {
    $learnerName = 'Learner';
}

$welcomeName = trim((string)($learner->display_name ?? ''));
$welcomeName = $welcomeName !== ''
    ? $welcomeName
    : trim((string)($learner->first_name ?? ''));
$welcomeName = $welcomeName !== '' ? $welcomeName : $learnerName;
$learnerEmail = trim((string)($learner->email ?? ''));
$avatarPath = trim((string)($learner->avatar_path ?? ''));
$profilePhotoUrl = $learner->profile_photo_file_id !== null
    ? $this->Url->build('/settings/profile-photo')
    : $avatarPath;

$nameParts = preg_split('/\s+/u', $learnerName) ?: [];
$initials = '';

foreach (array_slice(array_filter($nameParts), 0, 2) as $namePart) {
    $initials .= mb_strtoupper(mb_substr((string)$namePart, 0, 1));
}

$initials = $initials !== '' ? $initials : 'L';

$formatDate = static function (mixed $date, string $format): string {
    if ($date instanceof DateTimeInterface) {
        return $date->format($format);
    }

    return '';
};

$normaliseAccent = static function (mixed $colour): string {
    $colour = trim((string)$colour);

    return preg_match('/^#[0-9a-f]{3}([0-9a-f]{3})?$/i', $colour) === 1
        ? $colour
        : '#5a54a0';
};

$normaliseState = static function (mixed $state): string {
    $state = (string)$state;

    return in_array($state, ['available', 'in_progress', 'completed'], true)
        ? $state
        : 'available';
};

$learningSinceLabel = $formatDate($learningSince ?? null, 'j F Y');
$learningSinceMachine = $formatDate($learningSince ?? null, 'Y-m-d');
?>

    <section class="dashboard-hero" aria-labelledby="dashboard-title">
        <div class="dashboard-shell">
            <div class="dashboard-heading">
                <p class="dashboard-eyebrow">My learning</p>
                <h1 id="dashboard-title">
                    Welcome back, <?= h($welcomeName) ?>.
                </h1>
                <p class="dashboard-heading-copy">
                    See how far you have come and choose the next money skill to build.
                </p>
            </div>

            <div class="dashboard-summary-grid">
                <article class="dashboard-summary-card dashboard-profile-card" aria-labelledby="profile-card-title">
                    <div class="dashboard-profile-main">
                        <div class="dashboard-avatar">
                            <?php if ($profilePhotoUrl !== '') : ?>
                                <?= $this->Html->image($profilePhotoUrl, [
                                    'alt' => $learnerName . ' profile photo',
                                    'class' => 'dashboard-avatar-image',
                                ]) ?>
                            <?php else : ?>
                                <span aria-hidden="true"><?= h($initials) ?></span>
                            <?php endif; ?>
                        </div>

                        <div class="dashboard-profile-copy">
                            <p class="dashboard-card-kicker">Your profile</p>
                            <h2 id="profile-card-title"><?= h($learnerName) ?></h2>
                            <?php if ($learnerEmail !== '') : ?>
                                <p><?= h($learnerEmail) ?></p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <dl class="dashboard-profile-facts">
                        <div>
                            <dd>
                                <?php if ($learningSinceLabel !== '') : ?>
                                    <time datetime="<?= h($learningSinceMachine) ?>">
                                        Learning since <?= h($learningSinceLabel) ?>
                                    </time>
                                <?php else : ?>
                                    Not enrolled yet
                                <?php endif; ?>
                            </dd>
                        </div>
                    </dl>
                </article>

                <article class="dashboard-summary-card dashboard-overall-card" aria-labelledby="overall-progress-title">
                    <div class="dashboard-overall-copy">
                        <p class="dashboard-card-kicker">Overall progress</p>
                        <h2 id="overall-progress-title">
                            <strong><?= h((string)$completedCourseCount) ?></strong>
                            <span>of <?= h((string)$courseCount) ?> enrolled courses completed</span>
                        </h2>
                        <p>
                            Track how many of your enrolled courses you have completed.
                        </p>
                    </div>

                    <div
                        class="dashboard-progress-ring"
                        style="--dashboard-progress: <?= h((string)$overallProgressPercentage) ?>"
                        aria-hidden="true"
                    >
                        <span><?= h((string)$overallProgressPercentage) ?>%</span>
                    </div>

                    <div class="dashboard-overall-progress">
                        <progress
                            value="<?= h((string)$overallProgressPercentage) ?>"
                            max="100"
                            aria-label="Enrolled course completion: <?= h((string)$overallProgressPercentage) ?> percent"
                        >
                            <?= h((string)$overallProgressPercentage) ?>%
                        </progress>
                        <span><?= h((string)$overallProgressPercentage) ?>% complete</span>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <section
        class="dashboard-section dashboard-resume-section"
        aria-labelledby="continue-learning-title"
    >
        <div class="dashboard-shell">
            <?php if ($featuredCourse !== null && !empty($featuredCourse['course'])) : ?>
                <?php
                $featured = $featuredCourse['course'];
                $featuredEnrolment = $featuredCourse['enrolment'] ?? null;
                $featuredProgress = min(
                    100,
                    max(0, (int)($featuredCourse['progress_percentage'] ?? 0)),
                );
                $featuredCompletedLessons = max(
                    0,
                    (int)($featuredCourse['completed_lesson_count'] ?? 0),
                );
                $featuredLessonCount = max(
                    0,
                    (int)($featuredCourse['lesson_count'] ?? 0),
                );
                $featuredState = $normaliseState($featuredCourse['state'] ?? 'in_progress');
                $featuredStateLabel = trim((string)($featuredCourse['state_label'] ?? ''));
                $featuredStateLabel = $featuredStateLabel !== ''
                    ? $featuredStateLabel
                    : 'In progress';
                $featuredLastAccessed = $featuredEnrolment->last_accessed_at ?? null;
                $featuredLastAccessedLabel = $formatDate($featuredLastAccessed, 'j M Y');
                $featuredLastAccessedMachine = $formatDate($featuredLastAccessed, 'Y-m-d');
                $featuredProgressLabel = sprintf(
                    '%s: %d percent complete',
                    (string)$featured->title,
                    $featuredProgress,
                );
                ?>

                <article class="dashboard-resume-card" aria-labelledby="continue-learning-title">
                    <div class="dashboard-resume-visual" aria-hidden="true">
                        <div class="dashboard-resume-icon">
                            <svg viewBox="0 0 64 64" role="img">
                                <path d="M18 12.5h24a6 6 0 0 1 6 6v33H21a7 7 0 0 1-7-7v-28a4 4 0 0 1 4-4Z" />
                                <path d="M21 45.5h27M23 22h16M23 30h12" />
                            </svg>
                        </div>
                    </div>

                    <div class="dashboard-resume-content">
                        <div class="dashboard-resume-meta">
                            <span class="dashboard-state dashboard-state--<?= h($featuredState) ?>">
                                <?= h($featuredStateLabel) ?>
                            </span>
                            <?php if ($featuredLastAccessedLabel !== '') : ?>
                                <span>
                                    Last opened
                                    <time datetime="<?= h($featuredLastAccessedMachine) ?>">
                                        <?= h($featuredLastAccessedLabel) ?>
                                    </time>
                                </span>
                            <?php endif; ?>
                        </div>

                        <p class="dashboard-card-kicker dashboard-card-kicker--light">Continue learning</p>
                        <h2 id="continue-learning-title"><?= h((string)$featured->title) ?></h2>

                        <p class="dashboard-resume-lesson">
                            <?= $featuredCourse['has_learning_activity']
                                ? 'Pick up where you left off:' : 'Your first lesson:' ?>
                            <strong><?= h($featuredCourse['resume_lesson']->title) ?></strong>
                        </p>

                        <?php if (!empty($featured->short_description)) : ?>
                            <p class="dashboard-resume-description">
                                <?= h((string)$featured->short_description) ?>
                            </p>
                        <?php endif; ?>

                        <div class="dashboard-resume-progress">
                            <div>
                                <span><?= h((string)$featuredProgress) ?>% complete</span>
                                <span>
                                    <?= h((string)$featuredCompletedLessons) ?> of
                                    <?= h((string)$featuredLessonCount) ?> lessons
                                </span>
                            </div>
                            <progress
                                value="<?= h((string)$featuredProgress) ?>"
                                max="100"
                                aria-label="<?= h($featuredProgressLabel) ?>"
                            >
                                <?= h((string)$featuredProgress) ?>%
                            </progress>
                        </div>

                        <div class="dashboard-resume-actions">
                            <?= $this->Html->link(
                                ($featuredCourse['has_learning_activity'] ? 'Resume' : 'Start learning')
                                    . ' <span aria-hidden="true">→</span>',
                                [
                                    'controller' => 'Courses',
                                    'action' => 'content',
                                    $featured->slug,
                                    $featuredCourse['resume_lesson']->slug,
                                ],
                                [
                                    'class' => 'dashboard-button dashboard-button--resume',
                                    'escape' => false,
                                    'aria-label' => ($featuredCourse['has_learning_activity'] ? 'Resume ' : 'Start ')
                                        . (string)$featured->title,
                                ],
                            ) ?>
                            <?= $this->Html->link('View all my courses', '#my-courses', [
                                'class' => 'dashboard-resume-other-link',
                            ]) ?>
                        </div>
                    </div>
                </article>
                <?php if ($recentCourses !== []) : ?>
                    <nav class="dashboard-recent-courses" aria-label="Other courses to continue">
                        <h3>Other courses to continue</h3>
                        <div class="dashboard-recent-course-grid">
                            <?php foreach ($recentCourses as $recent) : ?>
                                <?= $this->Html->link(
                                    '<strong>' . h($recent['course']->title) . '</strong><span>'
                                        . h($recent['resume_lesson']->title) . '</span>',
                                    [
                                        'controller' => 'Courses', 'action' => 'content',
                                        $recent['course']->slug, $recent['resume_lesson']->slug,
                                    ],
                                    ['class' => 'dashboard-recent-course', 'escape' => false],
                                ) ?>
                            <?php endforeach; ?>
                        </div>
                    </nav>
                <?php endif; ?>
            <?php else : ?>
                <div class="dashboard-resume-empty" role="status">
                    <div class="dashboard-empty-icon" aria-hidden="true">↗</div>
                    <div>
                        <p class="dashboard-card-kicker">Your next step</p>
                        <h2 id="continue-learning-title">
                            <?= $courseCount > 0 ? 'Choose your next course' : 'Enrol in your first course' ?>
                        </h2>
                        <p>Explore the catalogue and begin with the money skill that matters most to you.</p>
                    </div>
                    <?= $this->Html->link(
                        'Browse courses',
                        ['controller' => 'Courses', 'action' => 'index'],
                        ['class' => 'dashboard-button dashboard-button--primary'],
                    ) ?>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <section
        class="dashboard-section dashboard-courses-section"
        id="my-courses"
        aria-labelledby="my-courses-title"
    >
        <div class="dashboard-shell">
            <div class="dashboard-section-heading">
                <div>
                    <p class="dashboard-eyebrow">Course overview</p>
                    <h2 id="my-courses-title">My courses</h2>
                    <p>Your enrolled courses and learning progress, all in one place.</p>
                </div>
                <span class="dashboard-section-count">
                    <?= h((string)$courseCount) ?> <?= $courseCount === 1 ? 'course' : 'courses' ?>
                </span>
            </div>

            <?php if ($courseCards !== []) : ?>
                <div class="dashboard-course-grid">
                    <?php foreach ($courseCards as $index => $card) : ?>
                        <?php
                        $course = $card['course'];
                        $state = $normaliseState($card['state'] ?? 'available');
                        $stateLabel = trim((string)($card['state_label'] ?? ''));
                        $stateLabel = $stateLabel !== ''
                            ? $stateLabel
                            : match ($state) {
                                'completed' => 'Completed',
                                'in_progress' => 'In progress',
                                default => 'Ready to start',
                            };
                        $lessonCount = max(0, (int)($card['lesson_count'] ?? 0));
                        $completedLessonCount = max(
                            0,
                            min($lessonCount, (int)($card['completed_lesson_count'] ?? 0)),
                        );
                        $progressPercentage = min(
                            100,
                            max(0, (int)($card['progress_percentage'] ?? 0)),
                        );
                        $accent = $normaliseAccent($course->theme_colour ?? null);
                        $courseKey = preg_replace(
                            '/[^a-z0-9_-]+/i',
                            '-',
                            (string)($course->id ?? $index),
                        );
                        $courseTitleId = 'dashboard-course-title-' . $courseKey;
                        $courseProgressLabel = sprintf(
                            '%s: %d percent complete',
                            (string)$course->title,
                            $progressPercentage,
                        );
                        $courseAction = $state === 'completed'
                            ? 'Review'
                            : (($card['enrolment']->status ?? '') === 'not_started' ? 'Start' : 'Continue');
                        $courseActionLabel = sprintf(
                            '%s %s',
                            $courseAction,
                            (string)$course->title,
                        );
                        ?>

                        <article
                            class="dashboard-course-card dashboard-course-card--<?= h($state) ?>"
                            style="--course-accent: <?= h($accent) ?>"
                            aria-labelledby="<?= h($courseTitleId) ?>"
                        >
                            <div class="dashboard-course-visual">
                                <span class="dashboard-state dashboard-state--<?= h($state) ?>">
                                    <?= h($stateLabel) ?>
                                </span>
                                <span class="dashboard-course-icon" aria-hidden="true">
                                    <svg viewBox="0 0 48 48">
                                        <path d="M10 10h21a6 6 0 0 1 6 6v25H16a6 6 0 0 1-6-6V10Z" />
                                        <path d="M16 16h15M16 23h11M16 34h21" />
                                    </svg>
                                </span>
                            </div>

                            <div class="dashboard-course-body">
                                <h2 id="<?= h($courseTitleId) ?>"><?= h((string)$course->title) ?></h2>

                                <?php if (!empty($course->short_description)) : ?>
                                    <p class="dashboard-course-description">
                                        <?= h((string)$course->short_description) ?>
                                    </p>
                                <?php endif; ?>

                                <div class="dashboard-course-progress">
                                    <div>
                                        <span><?= h((string)$progressPercentage) ?>% complete</span>
                                        <span>
                                            <?php if ($lessonCount > 0) : ?>
                                                <?= h((string)$completedLessonCount) ?> /
                                                <?= h((string)$lessonCount) ?> lessons
                                            <?php else : ?>
                                                Lessons coming soon
                                            <?php endif; ?>
                                        </span>
                                    </div>
                                    <progress
                                        value="<?= h((string)$progressPercentage) ?>"
                                        max="100"
                                        aria-label="<?= h($courseProgressLabel) ?>"
                                    >
                                        <?= h((string)$progressPercentage) ?>%
                                    </progress>
                                </div>

                                <div class="dashboard-course-footer">
                                    <?php if ($lessonCount === 0) : ?>
                                        <span
                                            class="dashboard-button dashboard-button--disabled"
                                            aria-disabled="true"
                                        >
                                            Coming soon
                                        </span>
                                    <?php else : ?>
                                        <?= $this->Html->link(
                                            $courseAction . ' course <span aria-hidden="true">→</span>',
                                            [
                                                'controller' => 'Courses',
                                                'action' => 'content',
                                                $course->slug,
                                                $card['resume_lesson']->slug ?? null,
                                            ],
                                            [
                                                'class' =>
                                                    'dashboard-button dashboard-button--secondary ' .
                                                    'dashboard-button--full',
                                                'escape' => false,
                                                'aria-label' => $courseActionLabel,
                                            ],
                                        ) ?>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php else : ?>
                <div class="dashboard-content-empty" role="status">
                    <div class="dashboard-empty-icon" aria-hidden="true">📚</div>
                    <h3>No enrolled courses yet</h3>
                    <p>Browse Courses and select “Enrol in course”. Your courses will then appear here.</p>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <section
        id="feedback-given"
        class="dashboard-section dashboard-feedback-section"
        aria-labelledby="feedback-given-title"
    >
        <div class="dashboard-shell">
            <div class="dashboard-section-heading">
                <div>
                    <p class="dashboard-eyebrow">Your experience</p>
                    <h2 id="feedback-given-title">Recent feedback</h2>
                    <p>Your latest ratings and comments for completed courses.</p>
                </div>
                <?php if ($feedbackGiven !== []) : ?>
                    <span class="dashboard-section-count">
                        <?= h((string)count($feedbackGiven)) ?>
                        <?= count($feedbackGiven) === 1 ? 'course rated' : 'courses rated' ?>
                    </span>
                <?php endif; ?>
            </div>

            <?php if ($feedbackGiven !== []) : ?>
                <div class="dashboard-feedback-grid">
                    <?php foreach (array_slice($feedbackGiven, 0, 2) as $review) : ?>
                        <?php
                        $feedbackCourse = $review->course;
                        ?>
                        <?= $this->element('learner/feedback_card', compact('feedbackCourse', 'review')) ?>
                    <?php endforeach; ?>
                </div>
            <?php else : ?>
                <div class="dashboard-content-empty dashboard-feedback-empty" role="status">
                    <div class="dashboard-empty-icon" aria-hidden="true">★</div>
                    <h3><?= $completedCourseCount > 0 ? 'No feedback given yet' : 'No completed courses yet' ?></h3>
                    <p><?= $completedCourseCount > 0
                        ? 'You have not shared feedback yet. Your completed courses are ready on the Feedback page.'
                        : 'Once you complete a course, you can share your experience here.' ?></p>
                </div>
            <?php endif; ?>

            <div class="dashboard-feedback-view-all">
                <?= $this->Html->link('View all feedback', '/feedback', [
                    'class' => 'btn btn-outline-primary',
                ]) ?>
            </div>
        </div>
    </section>

    <section
        class="dashboard-section dashboard-certificates-section"
        aria-labelledby="certificates-title"
    >
        <div class="dashboard-shell">
            <div class="dashboard-section-heading">
                <div>
                    <p class="dashboard-eyebrow">Your achievements</p>
                    <h2 id="certificates-title">Certificates</h2>
                    <p>Keep a record of the courses you have successfully completed.</p>
                    <?= $this->Html->link('View all certificates', ['controller' => 'Certificates', 'action' => 'index']) ?>
                </div>
                <?php if ($certificates !== []) : ?>
                    <span class="dashboard-section-count">
                        <?= h((string)count($certificates)) ?> earned
                    </span>
                <?php endif; ?>
            </div>

            <?php if ($certificates !== []) : ?>
                <div class="dashboard-certificate-grid">
                    <?php foreach ($certificates as $item) : ?>
                        <?php
                        $certificateCourse = $item['course'];
                        $certificate = $item['certificate'];
                        $certificateCode = trim((string)($certificate->certificate_code ?? ''));
                        $issuedLabel = $formatDate($certificate->issued_at ?? null, 'j F Y');
                        $issuedMachine = $formatDate($certificate->issued_at ?? null, 'Y-m-d');
                        ?>

                        <article class="dashboard-certificate-card">
                            <div class="dashboard-certificate-medal" aria-hidden="true">
                                <svg viewBox="0 0 64 64">
                                    <path d="m21 38-5 18 16-7 16 7-5-18" />
                                    <circle cx="32" cy="25" r="17" />
                                    <path d="m25 25 5 5 10-11" />
                                </svg>
                            </div>
                            <div class="dashboard-certificate-copy">
                                <p class="dashboard-card-kicker">Course certificate</p>
                                <h3><?= $this->Html->link((string)$certificateCourse->title, ['controller' => 'Certificates', 'action' => 'view', $certificate->id]) ?></h3>
                                <dl>
                                    <?php if ($certificateCode !== '') : ?>
                                        <div>
                                            <dt>Certificate code</dt>
                                            <dd><code><?= h($certificateCode) ?></code></dd>
                                        </div>
                                    <?php endif; ?>
                                    <?php if ($issuedLabel !== '') : ?>
                                        <div>
                                            <dt>Issued</dt>
                                            <dd>
                                                <time datetime="<?= h($issuedMachine) ?>">
                                                    <?= h($issuedLabel) ?>
                                                </time>
                                            </dd>
                                        </div>
                                    <?php endif; ?>
                                </dl>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php else : ?>
                <div class="dashboard-content-empty dashboard-certificate-empty" role="status">
                    <div class="dashboard-empty-icon" aria-hidden="true">🏅</div>
                    <h3>Your first certificate is waiting</h3>
                    <p>Complete a course and pass its final quiz to earn a certificate.</p>
                </div>
            <?php endif; ?>
        </div>
    </section>
